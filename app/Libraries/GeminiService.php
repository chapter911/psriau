<?php

namespace App\Libraries;

use App\Models\AppSettingModel;
use Config\Services;

class GeminiService
{
    public const DEFAULT_MODEL = 'gemini-4-hydrogen';

    public const AVAILABLE_MODELS = [
        'gemini-4-hydrogen'     => 'Gemini 4 Hydrogen (Rekomendasi — Cepat & Multimodal)',
        'gemini-4-argon'        => 'Gemini 4 Argon (Penalaran Cepat & Analisis)',
        'gemini-4-neon'         => 'Gemini 4 Neon (Kecerdasan Frontier — Paid Tier)',
        'gemini-3.5-flash-lite' => 'Gemini 3.5 Flash-Lite (Ultra Cepat & Hemat Biaya)',
    ];

    private const API_ENDPOINT = 'https://generativelanguage.googleapis.com/v1/interactions';
    private const API_REVISION = '2026-05-20';

    private string $apiKey = '';
    private string $model  = self::DEFAULT_MODEL;

    public function __construct()
    {
        $this->loadConfiguration();
    }

    private function loadConfiguration(): void
    {
        $envKey   = trim((string) env('GEMINI_API_KEY', ''));
        $envModel = trim((string) env('GEMINI_MODEL', ''));

        $dbKey   = '';
        $dbModel = '';

        try {
            $db = db_connect();
            if ($db->tableExists('app_settings')) {
                $row = (new AppSettingModel())->orderBy('id', 'ASC')->first();
                if (is_array($row)) {
                    $dbKey   = trim((string) ($row['gemini_api_key'] ?? ''));
                    $dbModel = trim((string) ($row['gemini_model'] ?? ''));
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke environment variable bila DB belum siap
        }

        $this->apiKey = $dbKey !== '' ? $dbKey : $envKey;
        $chosenModel  = $dbModel !== '' ? $dbModel : ($envModel !== '' ? $envModel : self::DEFAULT_MODEL);
        $this->model  = array_key_exists($chosenModel, self::AVAILABLE_MODELS) ? $chosenModel : self::DEFAULT_MODEL;
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getMaskedApiKey(): string
    {
        if ($this->apiKey === '') {
            return '';
        }

        $len = strlen($this->apiKey);
        if ($len <= 10) {
            return str_repeat('*', $len);
        }

        return substr($this->apiKey, 0, 6) . str_repeat('*', max(4, $len - 10)) . substr($this->apiKey, -4);
    }

    /**
     * Multi-turn chat menggunakan Gemini Interactions API (stateful via previous_interaction_id).
     *
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    public function chat(
        string $message,
        ?string $previousInteractionId = null,
        string $systemInstruction = '',
        ?string $model = null
    ): array {
        $payload = [
            'model' => $this->resolveModel($model),
            'input' => $message,
        ];

        if ($systemInstruction !== '') {
            $payload['system_instruction'] = $systemInstruction;
        }

        if ($previousInteractionId !== null && trim($previousInteractionId) !== '') {
            $payload['previous_interaction_id'] = trim($previousInteractionId);
        }

        return $this->sendInteractionRequest($payload, 90);
    }

    /**
     * Generasi teks satu arah (untuk pembuatan draf & ringkasan).
     *
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    public function generateText(
        string $prompt,
        string $systemInstruction = '',
        ?string $model = null
    ): array {
        $payload = [
            'model' => $this->resolveModel($model),
            'input' => $prompt,
            'store' => false,
        ];

        if ($systemInstruction !== '') {
            $payload['system_instruction'] = $systemInstruction;
        }

        return $this->sendInteractionRequest($payload, 120);
    }

    /**
     * Analisis dokumen multimodal (PDF, gambar, atau file teks/CSV).
     *
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    public function analyzeDocument(
        string $prompt,
        string $filePath,
        string $mimeType,
        string $systemInstruction = '',
        ?string $model = null
    ): array {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return $this->errorResult('File dokumen tidak ditemukan atau tidak dapat dibaca.', $this->resolveModel($model));
        }

        $rawBytes = @file_get_contents($filePath);
        if ($rawBytes === false || $rawBytes === '') {
            return $this->errorResult('Gagal membaca isi file dokumen.', $this->resolveModel($model));
        }

        $normalizedMime = strtolower(trim(explode(';', $mimeType)[0]));
        $inputBlocks    = [];

        if (str_starts_with($normalizedMime, 'text/') || in_array($normalizedMime, ['application/json', 'application/csv', 'application/xml'], true)) {
            $textContent = mb_substr($rawBytes, 0, 250000);
            $inputBlocks[] = [
                'type' => 'text',
                'text' => "=== ISI DOKUMEN ===\n" . $textContent . "\n=== AKHIR DOKUMEN ===\n\n" . $prompt,
            ];
        } elseif (str_starts_with($normalizedMime, 'image/')) {
            $inputBlocks[] = [
                'type'      => 'image',
                'data'      => base64_encode($rawBytes),
                'mime_type' => $normalizedMime,
            ];
            $inputBlocks[] = [
                'type' => 'text',
                'text' => $prompt,
            ];
        } else {
            // PDF dan dokumen biner lainnya via Interactions API document content block
            $inputBlocks[] = [
                'type'      => 'document',
                'data'      => base64_encode($rawBytes),
                'mime_type' => $normalizedMime !== '' ? $normalizedMime : 'application/pdf',
            ];
            $inputBlocks[] = [
                'type' => 'text',
                'text' => $prompt,
            ];
        }

        $payload = [
            'model' => $this->resolveModel($model),
            'input' => $inputBlocks,
            'store' => false,
        ];

        if ($systemInstruction !== '') {
            $payload['system_instruction'] = $systemInstruction;
        }

        return $this->sendInteractionRequest($payload, 150);
    }

    /**
     * Transkripsi rekaman audio (WebM/MP4/OGG/WAV) ke teks Bahasa Indonesia via Gemini multimodal audio.
     *
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    public function transcribeAudio(string $filePath, string $mimeType, ?string $model = null): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return $this->errorResult('File audio tidak ditemukan atau tidak dapat dibaca.', $this->resolveModel($model));
        }

        $rawBytes = @file_get_contents($filePath);
        if ($rawBytes === false || $rawBytes === '') {
            return $this->errorResult('Rekaman suara kosong. Coba tahan tombol mikrofon sedikit lebih lama sambil berbicara.', $this->resolveModel($model));
        }

        $normalizedMime = strtolower(trim(explode(';', $mimeType)[0]));
        if ($normalizedMime === '' || $normalizedMime === 'application/octet-stream') {
            $normalizedMime = 'audio/webm';
        }
        // Normalisasi video/mp4 atau video/webm dari beberapa browser mobile menjadi audio/*
        if ($normalizedMime === 'video/webm') {
            $normalizedMime = 'audio/webm';
        } elseif ($normalizedMime === 'video/mp4') {
            $normalizedMime = 'audio/mp4';
        }

        $payload = [
            'model' => $this->resolveModel($model),
            'input' => [
                [
                    'type'      => 'audio',
                    'data'      => base64_encode($rawBytes),
                    'mime_type' => $normalizedMime,
                ],
                [
                    'type' => 'text',
                    'text' => 'Transkripsikan rekaman suara Bahasa Indonesia ini secara akurat menjadi teks biasa saja, tanpa penjelasan, tanpa tanda kutip, dan tanpa komentar tambahan. Jika tidak ada ucapan yang terdengar, balas persis dengan: [KOSONG]',
                ],
            ],
            'store' => false,
        ];

        return $this->sendInteractionRequest($payload, 60);
    }

    /**
     * Uji koneksi API Key Gemini.
     *
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    public function testConnection(?string $overrideApiKey = null, ?string $overrideModel = null): array
    {
        if ($overrideApiKey !== null && trim($overrideApiKey) !== '') {
            $this->apiKey = trim($overrideApiKey);
        }

        return $this->generateText(
            'Balas singkat dalam 1 kalimat bahasa Indonesia: Koneksi Gemini API untuk SATKER PS-RIAU berhasil.',
            'Anda adalah asisten uji koneksi. Jawab singkat dan jelas.',
            $overrideModel
        );
    }

    private function resolveModel(?string $model): string
    {
        $candidate = trim((string) $model);
        if ($candidate !== '' && array_key_exists($candidate, self::AVAILABLE_MODELS)) {
            return $candidate;
        }

        return $this->model;
    }

    /**
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    private function sendInteractionRequest(array $payload, int $timeoutSeconds = 90): array
    {
        $usedModel = (string) ($payload['model'] ?? $this->model);

        if (! $this->isConfigured()) {
            return $this->errorResult(
                'GEMINI_API_KEY belum dikonfigurasi. Super Administrator dapat mengaturnya di Pengaturan Gemini AI atau file .env.',
                $usedModel
            );
        }

        try {
            $client = Services::curlrequest([
                'timeout'     => $timeoutSeconds,
                'http_errors' => false,
            ]);

            $response = $client->post(self::API_ENDPOINT, [
                'headers' => [
                    'Content-Type'   => 'application/json',
                    'x-goog-api-key' => $this->apiKey,
                    'Api-Revision'   => self::API_REVISION,
                ],
                'body' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);

            $statusCode = $response->getStatusCode();
            $bodyRaw    = (string) $response->getBody();
            $decoded    = json_decode($bodyRaw, true);

            if ($statusCode < 200 || $statusCode >= 300) {
                $apiMsg = is_array($decoded)
                    ? (string) ($decoded['error']['message'] ?? $decoded['message'] ?? ('HTTP ' . $statusCode))
                    : ('HTTP ' . $statusCode);

                return $this->errorResult('Gemini API error: ' . $apiMsg, $usedModel);
            }

            if (! is_array($decoded)) {
                return $this->errorResult('Respons Gemini API tidak valid.', $usedModel);
            }

            $text          = $this->extractOutputText($decoded);
            $interactionId = isset($decoded['id']) ? (string) $decoded['id'] : null;
            $totalTokens   = (int) ($decoded['usage']['total_tokens'] ?? 0);

            if ($text === '') {
                return $this->errorResult('Gemini tidak mengembalikan teks jawaban. Coba ulangi dengan instruksi yang lebih spesifik.', $usedModel);
            }

            return [
                'ok'             => true,
                'text'           => $text,
                'interaction_id' => $interactionId,
                'total_tokens'   => $totalTokens,
                'model'          => $usedModel,
                'error'          => null,
            ];
        } catch (\Throwable $e) {
            return $this->errorResult('Gagal menghubungi Gemini API: ' . $e->getMessage(), $usedModel);
        }
    }

    private function extractOutputText(array $decoded): string
    {
        if (! empty($decoded['output_text']) && is_string($decoded['output_text'])) {
            return trim($decoded['output_text']);
        }

        $chunks = [];

        // Interactions API steps schema (Api-Revision: 2026-05-20)
        if (! empty($decoded['steps']) && is_array($decoded['steps'])) {
            foreach ($decoded['steps'] as $step) {
                if (($step['type'] ?? '') !== 'model_output') {
                    continue;
                }
                foreach ($step['content'] ?? [] as $part) {
                    if (($part['type'] ?? '') === 'text' && isset($part['text']) && is_string($part['text'])) {
                        $chunks[] = $part['text'];
                    }
                }
            }
        }

        // Fallback outputs array jika tersedia
        if (empty($chunks) && ! empty($decoded['outputs']) && is_array($decoded['outputs'])) {
            foreach ($decoded['outputs'] as $output) {
                if (($output['type'] ?? '') === 'text' && isset($output['text']) && is_string($output['text'])) {
                    $chunks[] = $output['text'];
                }
            }
        }

        return trim(implode("\n\n", $chunks));
    }

    /**
     * @return array{ok:bool, text:string, interaction_id:?string, total_tokens:int, model:string, error:?string}
     */
    private function errorResult(string $message, string $model): array
    {
        return [
            'ok'             => false,
            'text'           => '',
            'interaction_id' => null,
            'total_tokens'   => 0,
            'model'          => $model,
            'error'          => $message,
        ];
    }
}
