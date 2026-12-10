<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\GeminiService;
use App\Models\AppSettingModel;
use App\Models\LupaAbsenModel;
use App\Models\SuratCutiModel;

class AiAssistant extends BaseController
{
    private const MAX_DOC_UPLOAD_BYTES = 15 * 1024 * 1024; // 15 MB

    private function isSuperAdministrator(): bool
    {
        $role = strtolower(trim((string) session()->get('role')));

        return in_array($role, ['super administrator', 'super_administrator', 'super-admin', 'superadmin'], true);
    }

    /**
     * Halaman 1: Asisten AI / Chat Data Satker
     */
    public function chat()
    {
        $gemini     = new GeminiService();
        $sessionKey = $this->getOrCreateChatSessionKey();

        return view('admin/ai/chat', [
            'title'            => 'Asisten AI — Chat Data Satker',
            'pageTitle'        => 'Asisten AI: Chat Data Satker',
            'isConfigured'     => $gemini->isConfigured(),
            'currentModel'     => $gemini->getModel(),
            'availableModels'  => GeminiService::AVAILABLE_MODELS,
            'maskedApiKey'     => $gemini->getMaskedApiKey(),
            'isSuperAdmin'     => $this->isSuperAdministrator(),
            'satkerHighlights' => $this->collectSatkerHighlights(),
            'chatHistory'      => $this->loadSessionMessages($sessionKey),
            'recentSessions'   => $this->loadRecentChatSessions(),
        ]);
    }

    /**
     * AJAX GET: Ambil riwayat pesan sesi aktif (untuk floating avatar widget)
     */
    public function chatHistory()
    {
        $sessionKey = $this->getOrCreateChatSessionKey();
        $messages   = $this->loadSessionMessages($sessionKey);
        $gemini     = new GeminiService();

        return $this->response->setJSON([
            'status'       => 'ok',
            'isConfigured' => $gemini->isConfigured(),
            'model'        => $gemini->getModel(),
            'messages'     => $messages,
            'csrfHash'     => csrf_hash(),
        ]);
    }

    /**
     * AJAX GET: Ambil seluruh isi percakapan berdasarkan session_key
     */
    public function chatSessionDetail(string $sessionKey)
    {
        $cleanKey = preg_replace('/[^a-zA-Z0-9_\-]/', '', $sessionKey);
        if ($cleanKey === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Session key tidak valid.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $db = db_connect();
        if (! $db->tableExists('trn_ai_chat_messages')) {
            return $this->response->setJSON([
                'status'   => 'ok',
                'messages' => [],
                'csrfHash' => csrf_hash(),
            ]);
        }

        $builder = $db->table('trn_ai_chat_messages')
            ->where('session_key', $cleanKey)
            ->orderBy('id', 'ASC');

        // Non-Super Admin hanya boleh membaca percakapan miliknya sendiri
        if (! $this->isSuperAdministrator()) {
            $builder->where('user_id', (int) (session()->get('userId') ?? 0));
        }

        $rows = $builder->get()->getResultArray();

        return $this->response->setJSON([
            'status'   => 'ok',
            'messages' => $rows,
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Hapus riwayat percakapan berdasarkan session_key — KHUSUS SUPER ADMINISTRATOR
     */
    public function chatSessionDelete(string $sessionKey)
    {
        if (! $this->isSuperAdministrator()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Akses ditolak. Hanya Super Administrator yang dapat menghapus riwayat percakapan AI.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $cleanKey = preg_replace('/[^a-zA-Z0-9_\-]/', '', $sessionKey);
        if ($cleanKey === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Session key tidak valid.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $db = db_connect();
        if ($db->tableExists('trn_ai_chat_messages')) {
            $db->table('trn_ai_chat_messages')->where('session_key', $cleanKey)->delete();
        }

        if ((string) session()->get('ai_chat_session_key') === $cleanKey) {
            session()->remove('ai_chat_interaction_id');
            session()->remove('ai_chat_history');
            session()->set('ai_chat_session_key', $this->generateChatSessionKey());
        }

        return $this->response->setJSON([
            'status'   => 'ok',
            'message'  => 'Riwayat percakapan berhasil dihapus.',
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Kirim pesan ke Chat Data Satker (dipakai halaman Chat & Avatar Widget)
     */
    public function chatSend()
    {
        $message = trim((string) $this->request->getPost('message'));
        $source  = trim((string) $this->request->getPost('source'));
        $source  = in_array($source, ['widget', 'page'], true) ? $source : 'page';
        $pageUrl = mb_substr(trim((string) $this->request->getPost('page_url')), 0, 255);

        if ($message === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Pertanyaan tidak boleh kosong.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if (mb_strlen($message) > 4000) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Pertanyaan terlalu panjang (maksimal 4.000 karakter).',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $sessionKey = $this->getOrCreateChatSessionKey();

        // Catat pesan user ke database
        $this->saveChatMessage($sessionKey, 'user', $message, $source, null, 0, $pageUrl);

        $gemini                = new GeminiService();
        $previousInteractionId = session()->get('ai_chat_interaction_id');
        $systemInstruction     = $this->buildSatkerSystemInstruction();

        $result = $gemini->chat(
            $message,
            is_string($previousInteractionId) ? $previousInteractionId : null,
            $systemInstruction
        );

        // Jika previous_interaction_id kedaluwarsa, ulangi tanpa previous_interaction_id
        if (! $result['ok'] && ! empty($previousInteractionId) && stripos((string) $result['error'], 'interaction') !== false) {
            session()->remove('ai_chat_interaction_id');
            $result = $gemini->chat($message, null, $systemInstruction);
        }

        $this->logAiUsage('chat', $result, $message);

        if (! $result['ok']) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => $result['error'] ?? 'Gagal memproses pesan.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if (! empty($result['interaction_id'])) {
            session()->set('ai_chat_interaction_id', $result['interaction_id']);
        }

        // Ekstrak blok aksi terstruktur (jika AI menyiapkan draf input Lupa Absen / Cuti)
        [$cleanReply, $pendingAction] = $this->extractAndEnrichPendingAction((string) $result['text']);

        // Catat jawaban AI ke database
        $this->saveChatMessage(
            $sessionKey,
            'assistant',
            $cleanReply,
            $source,
            (string) ($result['model'] ?? ''),
            (int) ($result['total_tokens'] ?? 0),
            $pageUrl
        );

        $history   = session()->get('ai_chat_history') ?? [];
        $history[] = ['role' => 'user', 'text' => $message, 'time' => date('H:i')];
        $history[] = ['role' => 'assistant', 'text' => $cleanReply, 'time' => date('H:i')];
        if (count($history) > 30) {
            $history = array_slice($history, -30);
        }
        session()->set('ai_chat_history', $history);

        return $this->response->setJSON([
            'status'         => 'ok',
            'reply'          => $cleanReply,
            'pending_action' => $pendingAction,
            'quick_replies'  => $pendingAction === null ? $this->detectQuickReplies($cleanReply) : [],
            'actions'        => $pendingAction === null ? $this->detectSuggestedActions($message . ' ' . $cleanReply) : [],
            'model'          => $result['model'],
            'total_tokens'   => $result['total_tokens'],
            'time'           => date('H:i'),
            'csrfHash'       => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Reset percakapan chat (mulai session_key baru; percakapan lama tetap tersimpan di DB)
     */
    public function chatReset()
    {
        session()->remove('ai_chat_interaction_id');
        session()->remove('ai_chat_history');
        session()->set('ai_chat_session_key', $this->generateChatSessionKey());

        return $this->response->setJSON([
            'status'   => 'ok',
            'message'  => 'Sesi percakapan baru dimulai.',
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Transkripsi rekaman suara (Push-to-Talk Android/iPhone/Desktop) via Gemini Audio
     */
    public function transcribeAudio()
    {
        $file = $this->request->getFile('audio_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Rekaman suara tidak diterima. Coba tahan tombol mikrofon lebih lama sambil berbicara.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Ukuran rekaman suara terlalu besar (maksimal 10 MB).',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $clientMime = trim((string) $this->request->getPost('mime_type'));
        $mimeType   = $clientMime !== '' ? $clientMime : (string) ($file->getClientMimeType() ?: $file->getMimeType());
        $tempPath   = $file->getTempName();

        $gemini = new GeminiService();
        $result = $gemini->transcribeAudio($tempPath, $mimeType);

        if (! $result['ok']) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => $result['error'] ?? 'Gagal mentranskripsikan suara.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $text = trim((string) ($result['text'] ?? ''));
        if ($text === '' || stripos($text, '[KOSONG]') !== false) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Suara tidak terdengar jelas. Dekatkan ke mikrofon lalu tahan tombol sambil berbicara.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'status'   => 'ok',
            'text'     => $text,
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * Halaman 2: Membuat Draf & Ringkasan Otomatis
     */
    public function draf()
    {
        $gemini = new GeminiService();

        return view('admin/ai/draf', [
            'title'           => 'Asisten AI — Draf & Ringkasan Otomatis',
            'pageTitle'       => 'Asisten AI: Draf & Ringkasan Otomatis',
            'isConfigured'    => $gemini->isConfigured(),
            'currentModel'    => $gemini->getModel(),
            'availableModels' => GeminiService::AVAILABLE_MODELS,
            'maskedApiKey'    => $gemini->getMaskedApiKey(),
            'isSuperAdmin'    => $this->isSuperAdministrator(),
        ]);
    }

    /**
     * AJAX POST: Generate draf atau ringkasan otomatis
     */
    public function drafGenerate()
    {
        $template = trim((string) $this->request->getPost('template'));
        $tone     = trim((string) $this->request->getPost('tone'));
        $length   = trim((string) $this->request->getPost('length'));
        $notes    = trim((string) $this->request->getPost('notes'));

        if ($notes === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Mohon masukkan poin-poin, catatan, atau teks sumber yang ingin dibuatkan draf/ringkasannya.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if (mb_strlen($notes) > 25000) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Teks sumber terlalu panjang (maksimal 25.000 karakter).',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $templatePrompts = [
            'laporan_perjadin'  => 'Susun draf Laporan Pelaksanaan Perjalanan Dinas resmi Kementerian Pekerjaan Umum (Satker Pelaksanaan Prasarana Strategis Riau) dengan struktur: I. Pendahuluan / Dasar Pelaksanaan, II. Waktu & Lokasi, III. Hasil Pelaksanaan / Temuan Lapangan, IV. Kesimpulan & Tindak Lanjut.',
            'nota_dinas'        => 'Susun draf Nota Dinas resmi instansi pemerintah (Satker PPS Riau, Kementerian PU) yang rapi, lugas, lengkap dengan struktur: Yth., Dari, Tanggal, Sifat, Lampiran, Hal, Isi Pokok, dan Penutup.',
            'berita_kompu'      => 'Susun draf Berita Website Publik & Caption Media Sosial (KOMPU) Satker PPS Riau yang informatif, positif, komunikatif, dilengkapi usulan Judul Menarik, Lead Paragraf, Isi Berita, serta 1 versi Caption Instagram singkat beserta tagar relevan.',
            'ringkasan_laporan' => 'Buat Ringkasan Eksekutif (Executive Summary) untuk pimpinan (Kasatker/PPK) dari catatan/laporan berikut: soroti capaian utama, angka/progres penting, kendala/risiko, dan rekomendasi tindak lanjut dalam poin-poin yang mudah dipindai.',
            'perbaikan_bahasa'  => 'Perbaiki dan rapikan teks berikut agar sesuai kaidah Bahasa Indonesia baku (EYD) dan tata naskah dinas pemerintahan tanpa mengubah makna aslinya.',
        ];

        $toneMap = [
            'resmi'      => 'Gaya bahasa resmi tata naskah dinas Kementerian PU, baku, sopan, dan objektif.',
            'eksekutif'  => 'Gaya bahasa ringkas eksekutif, padat informasi, langsung ke poin utama untuk pimpinan.',
            'komunikatif'=> 'Gaya bahasa informatif, hangat, dan mudah dipahami masyarakat umum.',
        ];

        $lengthMap = [
            'singkat' => 'Buat versi ringkas (sekitar 150–250 kata).',
            'sedang'  => 'Buat versi standar yang proporsional (sekitar 300–500 kata).',
            'lengkap' => 'Buat versi lengkap dan mendalam (sekitar 600–900 kata).',
        ];

        $taskInstruction = $templatePrompts[$template] ?? $templatePrompts['ringkasan_laporan'];
        $toneInstruction = $toneMap[$tone] ?? $toneMap['resmi'];
        $lenInstruction  = $lengthMap[$length] ?? $lengthMap['sedang'];

        $systemInstruction = implode("\n", [
            'Anda adalah asisten penulis naskah dinas dan analis ringkasan untuk Satuan Kerja Pelaksanaan Prasarana Strategis (Satker PPS) Riau, Kementerian Pekerjaan Umum.',
            'Gunakan Bahasa Indonesia yang baik, benar, dan rapi.',
            'Jangan mengarang angka, tanggal, nomor surat, atau nama pejabat yang tidak disebutkan di teks sumber — gunakan placeholder seperti [Nomor Surat] atau [Tanggal] jika diperlukan.',
            $toneInstruction,
            $lenInstruction,
        ]);

        $prompt = "Tugas:\n{$taskInstruction}\n\nSumber / Poin Masukan:\n{$notes}";

        $gemini = new GeminiService();
        $result = $gemini->generateText($prompt, $systemInstruction);

        $this->logAiUsage('draft', $result, '[' . $template . '] ' . $notes);

        if (! $result['ok']) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => $result['error'] ?? 'Gagal membuat draf.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'status'       => 'ok',
            'output'       => $result['text'],
            'model'        => $result['model'],
            'total_tokens' => $result['total_tokens'],
            'csrfHash'     => csrf_hash(),
        ]);
    }

    /**
     * Halaman 3: Analisis Dokumen — KHUSUS SUPER ADMINISTRATOR
     */
    public function dokumen()
    {
        if (! $this->isSuperAdministrator()) {
            return redirect()->to('/forbidden');
        }

        $gemini = new GeminiService();

        return view('admin/ai/dokumen', [
            'title'           => 'Asisten AI — Analisis Dokumen',
            'pageTitle'       => 'Asisten AI: Analisis Dokumen (Super Administrator)',
            'isConfigured'    => $gemini->isConfigured(),
            'currentModel'    => $gemini->getModel(),
            'availableModels' => GeminiService::AVAILABLE_MODELS,
            'maskedApiKey'    => $gemini->getMaskedApiKey(),
            'isSuperAdmin'    => true,
            'recentLogs'      => $this->getRecentDocumentLogs(),
        ]);
    }

    /**
     * AJAX POST: Analisis dokumen upload — KHUSUS SUPER ADMINISTRATOR
     */
    public function dokumenAnalyze()
    {
        if (! $this->isSuperAdministrator()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Akses ditolak. Fitur Analisis Dokumen hanya tersedia untuk Super Administrator.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $file = $this->request->getFile('document_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Silakan pilih file dokumen yang valid untuk dianalisis.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if ($file->getSize() > self::MAX_DOC_UPLOAD_BYTES) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Ukuran file melebihi batas maksimal 15 MB.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'txt', 'csv', 'json', 'md'];
        $ext               = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, $allowedExtensions, true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => 'Format file belum didukung. Gunakan PDF, JPG, PNG, WEBP, TXT, CSV, atau JSON.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $mode         = trim((string) $this->request->getPost('analysis_mode'));
        $customPrompt = trim((string) $this->request->getPost('custom_prompt'));

        $modePrompts = [
            'ringkasan'   => 'Analisis dokumen ini secara menyeluruh. Sajikan: (1) Jenis & Identitas Dokumen, (2) Ringkasan Eksekutif, (3) Poin-poin Kunci / Angka Penting, dan (4) Tindak Lanjut yang Disarankan.',
            'spj_nota'    => 'Ekstrak data dari kuitansi/nota/dokumen SPJ ini secara terstruktur: Nama Penyedia/Toko, Tanggal Transaksi, Nomor Nota/Faktur (jika ada), Daftar Item beserta Qty & Harga Satuan, Total Nominal, serta catatan jika ada bagian yang kurang jelas atau perlu diverifikasi.',
            'kelengkapan' => 'Periksa kelengkapan dan kesesuaian dokumen kontrak/SIMAK/Swakelola ini. Identifikasi: (1) Informasi Utama Dokumen (nomor, tanggal, pihak terkait, nilai), (2) Kelengkapan Unsur Administratif (tanda tangan, stempel, lampiran, tanggal), dan (3) Potensi Catatan / Kekurangan yang perlu diperbaiki.',
            'kustom'      => 'Analisis dokumen ini sesuai instruksi pengguna berikut.',
        ];

        $basePrompt = $modePrompts[$mode] ?? $modePrompts['ringkasan'];
        $finalPrompt = $customPrompt !== ''
            ? $basePrompt . "\n\nInstruksi Tambahan:\n" . $customPrompt
            : $basePrompt;

        $systemInstruction = implode("\n", [
            'Anda adalah analis dokumen senior untuk Super Administrator Satker Pelaksanaan Prasarana Strategis (Satker PPS) Riau, Kementerian Pekerjaan Umum.',
            'Jawab dalam Bahasa Indonesia yang terstruktur rapi (gunakan heading, poin, atau tabel Markdown bila relevan).',
            'Laporkan hanya fakta yang tertulis/terlihat pada dokumen. Jika ada teks kabur atau informasi tidak ditemukan, nyatakan dengan jelas.',
        ]);

        $tempDir = WRITEPATH . 'uploads/ai_temp';
        if (! is_dir($tempDir)) {
            @mkdir($tempDir, 0755, true);
        }

        $originalName = $file->getClientName();
        $mimeType     = (string) ($file->getMimeType() ?: $file->getClientMimeType());
        $newName      = $file->getRandomName();
        $file->move($tempDir, $newName);
        $savedPath    = $tempDir . DIRECTORY_SEPARATOR . $newName;

        try {
            $gemini = new GeminiService();
            $result = $gemini->analyzeDocument($finalPrompt, $savedPath, $mimeType, $systemInstruction);
        } finally {
            if (is_file($savedPath)) {
                @unlink($savedPath);
            }
        }

        $this->logAiUsage('document', $result, '[' . $mode . '] ' . $originalName . ($customPrompt !== '' ? ' — ' . $customPrompt : ''));

        if (! $result['ok']) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => $result['error'] ?? 'Gagal menganalisis dokumen.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'status'       => 'ok',
            'filename'     => $originalName,
            'output'       => $result['text'],
            'model'        => $result['model'],
            'total_tokens' => $result['total_tokens'],
            'csrfHash'     => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Simpan konfigurasi Gemini API Key & Model (KHUSUS SUPER ADMINISTRATOR)
     */
    public function saveSettings()
    {
        if (! $this->isSuperAdministrator()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Hanya Super Administrator yang dapat mengubah konfigurasi Gemini AI.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $apiKey = trim((string) $this->request->getPost('gemini_api_key'));
        $model  = trim((string) $this->request->getPost('gemini_model'));

        if (! array_key_exists($model, GeminiService::AVAILABLE_MODELS)) {
            $model = GeminiService::DEFAULT_MODEL;
        }

        $db = db_connect();
        if (! $db->tableExists('app_settings') || ! $db->fieldExists('gemini_api_key', 'app_settings')) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => 'Kolom konfigurasi Gemini belum tersedia. Jalankan Merge Database / migrasi terlebih dahulu.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $settingModel = new AppSettingModel();
        $row          = $settingModel->orderBy('id', 'ASC')->first();
        $updateData   = [
            'gemini_model' => $model,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => (int) session()->get('userId'),
        ];

        // Kosongkan input API Key = tetap pakai yang lama; isi baru = perbarui
        if ($apiKey !== '') {
            $updateData['gemini_api_key'] = $apiKey;
        }

        if (is_array($row) && isset($row['id'])) {
            $settingModel->update((int) $row['id'], $updateData);
        }

        $gemini = new GeminiService();

        return $this->response->setJSON([
            'status'       => 'ok',
            'message'      => 'Konfigurasi Gemini AI berhasil disimpan.',
            'isConfigured' => $gemini->isConfigured(),
            'maskedApiKey' => $gemini->getMaskedApiKey(),
            'currentModel' => $gemini->getModel(),
            'csrfHash'     => csrf_hash(),
        ]);
    }

    /**
     * AJAX POST: Uji koneksi Gemini API (KHUSUS SUPER ADMINISTRATOR)
     */
    public function testConnection()
    {
        if (! $this->isSuperAdministrator()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Hanya Super Administrator yang dapat menguji koneksi Gemini AI.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $overrideKey   = trim((string) $this->request->getPost('gemini_api_key'));
        $overrideModel = trim((string) $this->request->getPost('gemini_model'));

        $gemini = new GeminiService();
        $result = $gemini->testConnection(
            $overrideKey !== '' ? $overrideKey : null,
            $overrideModel !== '' ? $overrideModel : null
        );

        if (! $result['ok']) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => $result['error'] ?? 'Uji koneksi gagal.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'status'   => 'ok',
            'message'  => $result['text'],
            'model'    => $result['model'],
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function buildSatkerSystemInstruction(): string
    {
        $highlights = $this->collectSatkerHighlights();
        $userName   = (string) (session()->get('fullName') ?? 'Pengguna');
        $userRole   = (string) (session()->get('role') ?? 'User');
        $today      = date('d F Y H:i') . ' WIB';

        $summaryLines = [
            'Anda adalah Asisten AI resmi untuk portal admin SATKER Pelaksanaan Prasarana Strategis (PPS) Riau, Kementerian Pekerjaan Umum.',
            "Waktu saat ini: {$today}. Pengguna aktif: {$userName} (Role: {$userRole}).",
            'Jawab dengan Bahasa Indonesia yang sopan, akurat, terstruktur, dan ringkas.',
            'Gunakan data ringkasan aktual berikut untuk menjawab pertanyaan tentang kondisi Satker. Jangan mengarang angka yang tidak ada di data berikut; jika pengguna menanyakan detail baris tertentu yang tidak tersedia di ringkasan, arahkan ke menu aplikasi yang tepat.',
            '',
            '=== RINGKASAN DATA AKTUAL SATKER PPS RIAU ===',
            '- Sekolah Terdaftar: ' . $highlights['sekolah_total'] . ' sekolah',
            '- Pegawai Aktif: ' . $highlights['pegawai_total'] . ' personel (PNS: ' . $highlights['pegawai_pns'] . ', PPPK: ' . $highlights['pegawai_pppk'] . ', Non-ASN: ' . $highlights['pegawai_non_asn'] . ')',
            '- Master Paket Pekerjaan: ' . $highlights['paket_total'] . ' paket',
            '- Laporan Pekerjaan: ' . $highlights['laporan_harian'] . ' laporan harian, ' . $highlights['laporan_mingguan'] . ' laporan mingguan',
            '- Paket Swakelola: ' . $highlights['swakelola_paket'] . ' paket',
            '- Inventarisasi BMN Satker: ' . $highlights['bmn_barang'] . ' item barang, ' . $highlights['bmn_pinjam_aktif'] . ' pinjam pakai aktif, ' . $highlights['bmn_tidak_terdata'] . ' aset tidak terdata',
            '- BMN Sekolah Rakyat: ' . $highlights['bmn_sr_barang'] . ' item barang',
            '- Persuratan & Perjadin: ' . $highlights['cuti_total'] . ' pengajuan cuti, ' . $highlights['disposisi_total'] . ' disposisi perjadin',
            '- Pengadaan ATK & Supplies: ' . $highlights['atk_pengadaan'] . ' transaksi pengadaan',
            '=== AKHIR RINGKASAN DATA ===',
            '',
            '=== KEMAMPUAN INPUT DATA OTOMATIS (LUPA ABSEN & SURAT CUTI) ===',
            'Anda dapat membantu pengguna menginput langsung pengajuan Surat Lupa Absen atau Surat Cuti (data pegawai & NIP diambil otomatis dari akun yang login).',
            'Tanggal hari ini dalam format ISO: ' . date('Y-m-d') . ' (kemarin: ' . date('Y-m-d', strtotime('-1 day')) . ', besok: ' . date('Y-m-d', strtotime('+1 day')) . ').',
            '1) Jika pengguna ingin membuat SURAT LUPA ABSEN:',
            '   - Field wajib yang cukup ditanyakan bila belum disebut: tanggal_absen (YYYY-MM-DD) dan jenis_absen ("masuk" atau "pulang").',
            '   - jam_absen WAJIB menggunakan salah satu jam template: "07:30", "08:00", "12:00", "16:00", "16:30", atau "17:00". Jika pengguna tidak menyebut jam, isi otomatis default: "07:30" untuk masuk, "16:00" untuk pulang.',
            '   - alasan_detail WAJIB menggunakan salah satu template resmi: "Lupa Absen Masuk", "Lupa Absen Pulang", "Terlambat Masuk", atau "Pulang Sebelum Waktunya". Jika pengguna tidak menyebut alasan spesifik, isi otomatis default: "Lupa Absen Masuk" untuk masuk, "Lupa Absen Pulang" untuk pulang.',
            '   Jika tanggal_absen atau jenis_absen belum disebut, tanyakan dengan singkat dan ramah.',
            '   Jika tanggal_absen dan jenis_absen sudah jelas, langsung siapkan draf dan AKHIRI jawaban Anda dengan blok persis seperti ini:',
            '```ai_action',
            '{"type":"create_lupa_absen","data":{"tanggal_absen":"YYYY-MM-DD","jenis_absen":"masuk","jam_absen":"07:30","alasan_detail":"Lupa Absen Masuk"}}',
            '```',
            '2) Jika pengguna ingin membuat SURAT CUTI:',
            '   - Field wajib yang perlu diketahui: tanggal_mulai (YYYY-MM-DD) dan tanggal_selesai (YYYY-MM-DD).',
            '   - jenis_cuti: salah satu dari "Cuti Tahunan", "Cuti Besar", "Cuti Sakit", "Cuti Melahirkan", "Cuti Karena Alasan Penting", atau "Cuti di Luar Tanggungan Negara" (jika tidak disebut tapi tanggal sudah jelas, isi default "Cuti Tahunan" karena pengguna bisa mengubahnya di dropdown konfirmasi).',
            '   - alasan_cuti: jika disebut gunakan alasan pengguna; jika belum disebut tapi tanggal sudah jelas, isi default sesuai jenisnya ("Keperluan Keluarga" untuk Cuti Tahunan, "Istirahat / Pemulihan Kesehatan" untuk Cuti Sakit, "Persiapan & Pemulihan Melahirkan" untuk Cuti Melahirkan, atau "Urusan Pribadi / Alasan Penting").',
            '   - Opsional: alamat_selama_cuti, telepon.',
            '   Jika tanggal_mulai atau tanggal_selesai belum disebut, tanyakan dengan singkat (sebutkan bahwa pengguna bisa memilih jenis cuti atau mengetik manual).',
            '   Jika tanggal_mulai dan tanggal_selesai sudah jelas, langsung siapkan draf konfirmasi dan AKHIRI jawaban Anda dengan blok persis seperti ini:',
            '```ai_action',
            '{"type":"create_cuti","data":{"jenis_cuti":"Cuti Tahunan","tanggal_mulai":"YYYY-MM-DD","tanggal_selesai":"YYYY-MM-DD","alasan_cuti":"Keperluan Keluarga","alamat_selama_cuti":"","telepon":""}}',
            '```',
            'PENTING: Hanya keluarkan blok ```ai_action jika tanggal/field wajib untuk aksi tersebut benar-benar sudah jelas dari percakapan.',
        ];

        return implode("\n", $summaryLines);
    }

    /**
     * Kumpulkan statistik agregat non-sensitif secara aman.
     *
     * @return array<string,int>
     */
    private function collectSatkerHighlights(): array
    {
        $stats = [
            'sekolah_total'     => 0,
            'pegawai_total'     => 0,
            'pegawai_pns'       => 0,
            'pegawai_pppk'      => 0,
            'pegawai_non_asn'   => 0,
            'paket_total'       => 0,
            'laporan_harian'    => 0,
            'laporan_mingguan'  => 0,
            'swakelola_paket'   => 0,
            'bmn_barang'        => 0,
            'bmn_pinjam_aktif'  => 0,
            'bmn_tidak_terdata' => 0,
            'bmn_sr_barang'     => 0,
            'cuti_total'        => 0,
            'disposisi_total'   => 0,
            'atk_pengadaan'     => 0,
        ];

        try {
            $db = db_connect();

            $safeCount = static function (string $table, ?callable $where = null) use ($db): int {
                try {
                    if (! $db->tableExists($table)) {
                        return 0;
                    }
                    $builder = $db->table($table);
                    if ($where !== null) {
                        $where($builder);
                    }

                    return (int) $builder->countAllResults();
                } catch (\Throwable $e) {
                    return 0;
                }
            };

            $stats['sekolah_total']    = $safeCount('mst_sekolah');
            $stats['paket_total']      = $safeCount('mst_paket');
            $stats['laporan_harian']   = $safeCount('trn_laporan_harian');
            $stats['laporan_mingguan'] = $safeCount('trn_laporan_mingguan');
            $stats['swakelola_paket']  = $safeCount('trn_swakelola_paket');
            $stats['bmn_barang']       = $safeCount('trn_inventaris_satker');
            $stats['bmn_tidak_terdata']= $safeCount('trn_inventaris_tidak_terdata');
            $stats['bmn_sr_barang']    = $safeCount('trn_bmn_sekolah_rakyat');
            $stats['cuti_total']       = $safeCount('surat_cuti');
            $stats['disposisi_total']  = $safeCount('disposisi_perjalanan_dinas');
            $stats['atk_pengadaan']    = $safeCount('trn_atk_pengadaan');

            if ($db->tableExists('trn_inventaris_pinjam_pakai')) {
                $stats['bmn_pinjam_aktif'] = $safeCount('trn_inventaris_pinjam_pakai', static function ($b) use ($db): void {
                    if ($db->fieldExists('status', 'trn_inventaris_pinjam_pakai')) {
                        $b->whereIn('status', ['Dipinjam', 'dipinjam', 'aktif', 'Aktif']);
                    }
                });
            }

            if ($db->tableExists('mst_pegawai')) {
                $hasStatusAktif = $db->fieldExists('status_aktif', 'mst_pegawai');
                $hasStatusKepeg = $db->fieldExists('status_kepegawaian', 'mst_pegawai');
                $builder        = $db->table('mst_pegawai');
                if ($hasStatusAktif) {
                    $builder->where('status_aktif', 1);
                }
                $rows = $builder->get()->getResultArray();
                $stats['pegawai_total'] = count($rows);
                foreach ($rows as $r) {
                    $st = strtoupper(trim((string) ($hasStatusKepeg ? ($r['status_kepegawaian'] ?? '') : '')));
                    if (str_contains($st, 'PNS')) {
                        $stats['pegawai_pns']++;
                    } elseif (str_contains($st, 'PPPK') || str_contains($st, 'P3K')) {
                        $stats['pegawai_pppk']++;
                    } else {
                        $stats['pegawai_non_asn']++;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan error DB agar halaman tetap tampil
        }

        return $stats;
    }

    private function logAiUsage(string $feature, array $result, string $prompt): void
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('trn_ai_logs')) {
                return;
            }

            $db->table('trn_ai_logs')->insert([
                'user_id'          => (int) (session()->get('userId') ?? 0),
                'user_name'        => (string) (session()->get('fullName') ?? 'User'),
                'user_role'        => (string) (session()->get('role') ?? ''),
                'feature'          => $feature,
                'model'            => (string) ($result['model'] ?? GeminiService::DEFAULT_MODEL),
                'prompt_preview'   => mb_substr(trim($prompt), 0, 500),
                'response_preview' => mb_substr(trim((string) ($result['text'] ?? '')), 0, 500),
                'total_tokens'     => (int) ($result['total_tokens'] ?? 0),
                'status'           => ! empty($result['ok']) ? 'success' : 'error',
                'error_message'    => ! empty($result['error']) ? mb_substr((string) $result['error'], 0, 500) : null,
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan respons user jika logging gagal
        }
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function getRecentDocumentLogs(): array
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('trn_ai_logs')) {
                return [];
            }

            return $db->table('trn_ai_logs')
                ->where('feature', 'document')
                ->orderBy('id', 'DESC')
                ->limit(8)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function generateChatSessionKey(): string
    {
        $userId = (int) (session()->get('userId') ?? 0);

        return 'u' . $userId . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3));
    }

    private function getOrCreateChatSessionKey(): string
    {
        $existing = (string) (session()->get('ai_chat_session_key') ?? '');
        if ($existing !== '') {
            return $existing;
        }

        $newKey = $this->generateChatSessionKey();
        session()->set('ai_chat_session_key', $newKey);

        return $newKey;
    }

    private function saveChatMessage(
        string $sessionKey,
        string $sender,
        string $message,
        string $source = 'page',
        ?string $model = null,
        int $totalTokens = 0,
        string $pageUrl = ''
    ): void {
        try {
            $db = db_connect();
            if (! $db->tableExists('trn_ai_chat_messages')) {
                return;
            }

            $db->table('trn_ai_chat_messages')->insert([
                'session_key'  => $sessionKey,
                'user_id'      => (int) (session()->get('userId') ?? 0),
                'user_name'    => (string) (session()->get('fullName') ?? 'User'),
                'user_role'    => (string) (session()->get('role') ?? ''),
                'source'       => $source,
                'sender'       => $sender,
                'message'      => $message,
                'model'        => $model,
                'total_tokens' => $totalTokens,
                'page_url'     => $pageUrl !== '' ? $pageUrl : null,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan respons chat jika logging gagal
        }
    }

    /**
     * @return array<int,array{role:string,text:string,time:string}>
     */
    private function loadSessionMessages(string $sessionKey): array
    {
        try {
            $db = db_connect();
            if ($db->tableExists('trn_ai_chat_messages')) {
                $rows = $db->table('trn_ai_chat_messages')
                    ->where('session_key', $sessionKey)
                    ->orderBy('id', 'ASC')
                    ->limit(40)
                    ->get()
                    ->getResultArray();

                if (! empty($rows)) {
                    $result = [];
                    foreach ($rows as $row) {
                        $result[] = [
                            'role' => ($row['sender'] ?? 'user') === 'user' ? 'user' : 'assistant',
                            'text' => (string) ($row['message'] ?? ''),
                            'time' => ! empty($row['created_at']) ? date('H:i', strtotime((string) $row['created_at'])) : '',
                        ];
                    }

                    return $result;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke session
        }

        return session()->get('ai_chat_history') ?? [];
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function loadRecentChatSessions(): array
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('trn_ai_chat_messages')) {
                return [];
            }

            $builder = $db->table('trn_ai_chat_messages')
                ->select('session_key, MAX(user_name) AS user_name, MAX(user_role) AS user_role, MAX(source) AS source, COUNT(*) AS message_count, MIN(created_at) AS started_at, MAX(created_at) AS last_at')
                ->groupBy('session_key')
                ->orderBy('last_at', 'DESC')
                ->limit(15);

            if (! $this->isSuperAdministrator()) {
                $builder->where('user_id', (int) (session()->get('userId') ?? 0));
            }

            $sessions = $builder->get()->getResultArray();
            foreach ($sessions as &$sess) {
                $firstUser = $db->table('trn_ai_chat_messages')
                    ->select('message')
                    ->where('session_key', (string) $sess['session_key'])
                    ->where('sender', 'user')
                    ->orderBy('id', 'ASC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
                $sess['first_prompt'] = mb_substr(trim((string) ($firstUser['message'] ?? '-')), 0, 90);
            }
            unset($sess);

            return $sessions;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Deteksi tombol aksi cepat yang relevan dengan percakapan.
     *
     * @return array<int,array{label:string,url:string,icon:string}>
     */
    private function detectSuggestedActions(string $text): array
    {
        $lower   = strtolower($text);
        $actions = [];

        $rules = [
            ['keywords' => ['lupa absen', 'absensi', 'tidak absen'], 'label' => 'Buat Surat Lupa Absen', 'url' => site_url('/admin/surat/lupa-absen'), 'icon' => 'fas fa-user-clock'],
            ['keywords' => ['cuti', 'izin cuti', 'hari libur'], 'label' => 'Buat Surat Cuti', 'url' => site_url('/admin/surat/cuti'), 'icon' => 'fas fa-calendar-minus'],
            ['keywords' => ['disposisi', 'perjalanan dinas', 'perjadin', 'sppd', 'surat tugas', 'nota dinas'], 'label' => 'Buka Perjalanan Dinas', 'url' => site_url('/admin/surat/perjalanan-dinas/disposisi'), 'icon' => 'fas fa-plane-departure'],
            ['keywords' => ['draf', 'ringkasan', 'berita', 'caption'], 'label' => 'Buka Pembuat Draf AI', 'url' => site_url('/admin/ai/draf'), 'icon' => 'fas fa-pen-nib'],
            ['keywords' => ['bmn', 'inventaris', 'pinjam pakai', 'dbr', 'stock opname'], 'label' => 'Buka Inventarisasi BMN', 'url' => site_url('/admin/inventaris/barang'), 'icon' => 'fas fa-boxes'],
            ['keywords' => ['atk', 'supplies', 'spj atk'], 'label' => 'Buka ATK & Supplies', 'url' => site_url('/admin/atk/pengadaan'), 'icon' => 'fas fa-shopping-cart'],
            ['keywords' => ['simak', 'kontrak', 'bast', 'surket'], 'label' => 'Buka Paket & Kontrak', 'url' => site_url('/admin/kontrak/paket'), 'icon' => 'fas fa-file-signature'],
            ['keywords' => ['swakelola'], 'label' => 'Buka Swakelola', 'url' => site_url('/admin/swakelola/paket'), 'icon' => 'fas fa-hands-helping'],
        ];

        foreach ($rules as $rule) {
            foreach ($rule['keywords'] as $kw) {
                if (str_contains($lower, $kw)) {
                    $actions[] = [
                        'label' => $rule['label'],
                        'url'   => $rule['url'],
                        'icon'  => $rule['icon'],
                    ];
                    break;
                }
            }
            if (count($actions) >= 3) {
                break;
            }
        }

        if ($this->isSuperAdministrator() && (str_contains($lower, 'analisis dokumen') || str_contains($lower, 'pdf') || str_contains($lower, 'kuitansi'))) {
            $actions[] = [
                'label' => 'Buka Analisis Dokumen',
                'url'   => site_url('/admin/ai/dokumen'),
                'icon'  => 'fas fa-file-shield',
            ];
        }

        return $actions;
    }

    /**
     * Deteksi tombol pilihan cepat (quick replies) saat AI menanyakan opsi yang belum disebut pengguna.
     *
     * @return array<int,array{label:string,prompt:string}>
     */
    private function detectQuickReplies(string $replyText): array
    {
        $lower = strtolower($replyText);

        if (str_contains($lower, 'jenis cuti')) {
            return [
                ['label' => 'Cuti Tahunan', 'prompt' => 'Cuti Tahunan'],
                ['label' => 'Cuti Sakit', 'prompt' => 'Cuti Sakit'],
                ['label' => 'Cuti Melahirkan', 'prompt' => 'Cuti Melahirkan'],
                ['label' => 'Cuti Karena Alasan Penting', 'prompt' => 'Cuti Karena Alasan Penting'],
                ['label' => 'Cuti Besar', 'prompt' => 'Cuti Besar'],
                ['label' => 'Cuti di Luar Tanggungan Negara', 'prompt' => 'Cuti di Luar Tanggungan Negara'],
            ];
        }

        if (str_contains($lower, 'alasan cuti')) {
            return [
                ['label' => 'Keperluan Keluarga', 'prompt' => 'Alasannya: Keperluan Keluarga'],
                ['label' => 'Istirahat / Pemulihan Kesehatan', 'prompt' => 'Alasannya: Istirahat / Pemulihan Kesehatan'],
                ['label' => 'Urusan Pribadi / Alasan Penting', 'prompt' => 'Alasannya: Urusan Pribadi / Alasan Penting'],
                ['label' => 'Persiapan & Pemulihan Melahirkan', 'prompt' => 'Alasannya: Persiapan & Pemulihan Melahirkan'],
            ];
        }

        if (str_contains($lower, 'masuk atau pulang') || (str_contains($lower, 'jenis absen') && str_contains($lower, 'lupa absen'))) {
            return [
                ['label' => 'Absen Masuk (07:30)', 'prompt' => 'Lupa absen masuk'],
                ['label' => 'Absen Pulang (16:00)', 'prompt' => 'Lupa absen pulang'],
            ];
        }

        return [];
    }

    /**
     * AJAX POST: Eksekusi aksi input langsung (Lupa Absen / Surat Cuti) setelah dikonfirmasi user.
     */
    public function executeAction()
    {
        $type   = trim((string) $this->request->getPost('type'));
        $source = trim((string) $this->request->getPost('source'));
        $source = in_array($source, ['widget', 'page'], true) ? $source : 'widget';

        if ($type === 'create_lupa_absen') {
            return $this->executeCreateLupaAbsen($source);
        }

        if ($type === 'create_cuti') {
            return $this->executeCreateCuti($source);
        }

        return $this->response->setStatusCode(422)->setJSON([
            'status'   => 'error',
            'message'  => 'Jenis aksi AI tidak dikenali.',
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function executeCreateLupaAbsen(string $source)
    {
        if (! $this->hasMenuAddPermission('admin/surat/lupa-absen')) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Anda tidak memiliki izin tambah (FiturAdd) pada menu Surat Lupa Absen sesuai tabel menu_akses.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $pegawai      = $this->getLoggedInPegawaiProfile();
        $nama         = trim((string) ($this->request->getPost('nama') ?: ($pegawai['nama'] ?? session()->get('fullName'))));
        $nip          = trim((string) ($this->request->getPost('nip') ?: ($pegawai['nip'] ?? session()->get('username'))));
        $tanggalAbsen = trim((string) $this->request->getPost('tanggal_absen'));
        $jenisAbsen   = strtolower(trim((string) $this->request->getPost('jenis_absen')));
        $jamAbsen     = $this->resolveTemplateJamAbsen(trim((string) $this->request->getPost('jam_absen')), $jenisAbsen);
        $alasanDetail = $this->resolveTemplateAlasanAbsen(trim((string) $this->request->getPost('alasan_detail')), $jenisAbsen);

        $errors = [];
        if ($nama === '') {
            $errors[] = 'Nama pegawai wajib diisi.';
        }
        if ($nip === '') {
            $errors[] = 'NIP wajib diisi.';
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalAbsen)) {
            $errors[] = 'Format tanggal absen harus YYYY-MM-DD.';
        }
        if (! in_array($jenisAbsen, ['masuk', 'pulang'], true)) {
            $errors[] = 'Jenis absen harus masuk atau pulang.';
        }

        if ($errors !== []) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => implode(' ', $errors),
                'csrfHash' => csrf_hash(),
            ]);
        }

        $kopSuratId = $this->getActiveKopSuratId();
        $username   = trim((string) session()->get('username'));

        $model    = new LupaAbsenModel();
        $insertId = $model->insert([
            'nama'          => $nama,
            'nip'           => $nip,
            'jabatan_id'    => ! empty($pegawai['jabatan_id']) ? (int) $pegawai['jabatan_id'] : null,
            'jabatan'       => (string) ($pegawai['jabatan'] ?? ''),
            'unit_kerja'    => (string) ($pegawai['unit_kerja'] ?? 'Satuan Kerja Pelaksanaan Prasarana Strategis Riau'),
            'tanggal_absen' => $tanggalAbsen,
            'jam_absen'     => $jamAbsen,
            'jenis_absen'   => $jenisAbsen,
            'alasan_detail' => $alasanDetail,
            'nomor_surat'   => null,
            'status'        => 'pending',
            'created_by'    => $username,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
            'kop_surat_id'  => $kopSuratId,
        ]);

        if ($insertId === false) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => 'Gagal menyimpan pengajuan lupa absen ke database.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $confirmMsg = "Pengajuan Surat Lupa Absen berhasil disimpan (#{$insertId}) untuk {$nama} tanggal {$tanggalAbsen} ({$jenisAbsen}, pukul {$jamAbsen}). Status: Pending.";
        $this->saveChatMessage($this->getOrCreateChatSessionKey(), 'assistant', $confirmMsg, $source, 'action:lupa_absen', 0, '/admin/ai/action/execute');

        return $this->response->setJSON([
            'status'   => 'ok',
            'message'  => $confirmMsg,
            'id'       => (int) $insertId,
            'actions'  => [
                ['label' => 'Unduh PDF Lupa Absen', 'url' => site_url('/admin/surat/lupa-absen/' . (int) $insertId . '/pdf'), 'icon' => 'fas fa-file-pdf'],
                ['label' => 'Lihat Daftar Lupa Absen', 'url' => site_url('/admin/surat/lupa-absen'), 'icon' => 'fas fa-list'],
            ],
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function executeCreateCuti(string $source)
    {
        if (! $this->hasMenuAddPermission('admin/surat/cuti')) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'   => 'error',
                'message'  => 'Anda tidak memiliki izin tambah (FiturAdd) pada menu Surat Cuti sesuai tabel menu_akses.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $pegawai        = $this->getLoggedInPegawaiProfile();
        $nama           = trim((string) ($this->request->getPost('nama') ?: ($pegawai['nama'] ?? session()->get('fullName'))));
        $nip            = trim((string) ($this->request->getPost('nip') ?: ($pegawai['nip'] ?? session()->get('username'))));
        $jenisCuti      = trim((string) $this->request->getPost('jenis_cuti'));
        $tanggalMulai   = trim((string) $this->request->getPost('tanggal_mulai'));
        $tanggalSelesai = trim((string) $this->request->getPost('tanggal_selesai'));
        $alasanCuti     = trim((string) $this->request->getPost('alasan_cuti'));
        $alamat         = trim((string) $this->request->getPost('alamat_selama_cuti'));
        $telepon        = trim((string) ($this->request->getPost('telepon') ?: ($pegawai['telepon'] ?? '')));

        $validJenisCuti = [
            'Cuti Tahunan',
            'Cuti Besar',
            'Cuti Sakit',
            'Cuti Melahirkan',
            'Cuti Karena Alasan Penting',
            'Cuti di Luar Tanggungan Negara',
        ];
        if (! in_array($jenisCuti, $validJenisCuti, true)) {
            $jenisCuti = 'Cuti Tahunan';
        }

        $errors = [];
        if ($nama === '') {
            $errors[] = 'Nama pegawai wajib diisi.';
        }
        if ($nip === '') {
            $errors[] = 'NIP wajib diisi.';
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalMulai) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalSelesai)) {
            $errors[] = 'Tanggal mulai dan selesai wajib berformat YYYY-MM-DD.';
        } elseif ($tanggalSelesai < $tanggalMulai) {
            $errors[] = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
        }
        if ($alasanCuti === '') {
            $errors[] = 'Alasan cuti wajib diisi.';
        }

        $workingDays = 0;
        if ($errors === []) {
            $workingDays = $this->calculateWorkingDays($tanggalMulai, $tanggalSelesai);
            if ($workingDays <= 0) {
                $errors[] = 'Periode cuti tidak memiliki hari kerja aktif (berisi akhir pekan/hari libur).';
            }
        }

        if ($errors !== []) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'   => 'error',
                'message'  => implode(' ', $errors),
                'csrfHash' => csrf_hash(),
            ]);
        }

        $username = trim((string) session()->get('username'));
        $model    = new SuratCutiModel();
        $insertId = $model->insert([
            'tanggal_pengajuan'       => date('Y-m-d'),
            'pegawai_id'              => ! empty($pegawai['id']) ? (int) $pegawai['id'] : null,
            'nama'                    => $nama,
            'nip'                     => $nip,
            'jabatan'                 => (string) ($pegawai['jabatan'] ?? ''),
            'masa_kerja'              => (string) ($pegawai['masa_kerja'] ?? ''),
            'unit_kerja'              => (string) ($pegawai['unit_kerja'] ?? 'Satuan Kerja Pelaksanaan Prasarana Strategis Riau'),
            'jenis_cuti'              => $jenisCuti,
            'alasan_cuti'             => $alasanCuti,
            'lama_cuti_jumlah'        => $workingDays,
            'lama_cuti_satuan'        => 'Hari',
            'tanggal_mulai'           => $tanggalMulai,
            'tanggal_selesai'         => $tanggalSelesai,
            'alamat_selama_cuti'      => $alamat,
            'telepon'                 => $telepon,
            'catatan_cuti_n2'         => 0,
            'catatan_cuti_n1'         => 0,
            'catatan_cuti_n'          => 0,
            'catatan_cuti_keterangan' => '',
            'atasan_nama'             => 'Muhammad Yudi Prasetya, ST',
            'atasan_nip'              => '198002142014121002',
            'atasan_jabatan'          => 'Kepala Satuan Kerja Pelaksanaan Prasarana Strategis Riau',
            'pejabat_nama'            => 'Ir. Agung Hari Prabowo, M.T',
            'pejabat_nip'             => '196910301998031005',
            'pejabat_jabatan'         => 'Plt. Sekretariat Direktorat Jenderal Prasarana Strategis',
            'pertimbangan_atasan'     => 'Pending',
            'keputusan_pejabat'       => 'Pending',
            'status'                  => 'pending',
            'created_by'              => $username,
        ]);

        if ($insertId === false) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'   => 'error',
                'message'  => 'Gagal menyimpan pengajuan surat cuti ke database.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $confirmMsg = "Pengajuan {$jenisCuti} berhasil disimpan (#{$insertId}) untuk {$nama} periode {$tanggalMulai} s.d. {$tanggalSelesai} ({$workingDays} hari kerja). Status: Pending.";
        $this->saveChatMessage($this->getOrCreateChatSessionKey(), 'assistant', $confirmMsg, $source, 'action:cuti', 0, '/admin/ai/action/execute');

        return $this->response->setJSON([
            'status'   => 'ok',
            'message'  => $confirmMsg,
            'id'       => (int) $insertId,
            'actions'  => [
                ['label' => 'Unduh PDF Cuti', 'url' => site_url('/admin/surat/cuti/' . (int) $insertId . '/export-pdf'), 'icon' => 'fas fa-file-pdf'],
                ['label' => 'Unduh Word Cuti', 'url' => site_url('/admin/surat/cuti/' . (int) $insertId . '/export-word'), 'icon' => 'fas fa-file-word'],
                ['label' => 'Lihat Daftar Cuti', 'url' => site_url('/admin/surat/cuti'), 'icon' => 'fas fa-list'],
            ],
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * Ekstrak blok ```ai_action ... ``` dari jawaban Gemini dan lengkapi dengan profil pegawai aktif.
     *
     * @return array{0:string, 1:?array<string,mixed>}
     */
    private function extractAndEnrichPendingAction(string $rawReply): array
    {
        if (! preg_match('/```ai_action\s*(\{.*?\})\s*```/s', $rawReply, $matches)) {
            return [$rawReply, null];
        }

        $cleanReply = trim((string) preg_replace('/```ai_action\s*\{.*?\}\s*```/s', '', $rawReply));
        $decoded    = json_decode($matches[1], true);

        if (! is_array($decoded) || empty($decoded['type']) || ! is_array($decoded['data'] ?? null)) {
            return [$cleanReply !== '' ? $cleanReply : $rawReply, null];
        }

        $type    = (string) $decoded['type'];
        $data    = $decoded['data'];
        $pegawai = $this->getLoggedInPegawaiProfile();

        if ($type === 'create_lupa_absen') {
            $jenis = strtolower(trim((string) ($data['jenis_absen'] ?? 'masuk')));
            if (! in_array($jenis, ['masuk', 'pulang'], true)) {
                $jenis = 'masuk';
            }
            $data['nama']          = (string) ($pegawai['nama'] ?? session()->get('fullName') ?? '');
            $data['nip']           = (string) ($pegawai['nip'] ?? session()->get('username') ?? '');
            $data['jenis_absen']   = $jenis;
            $data['jam_absen']     = $this->resolveTemplateJamAbsen((string) ($data['jam_absen'] ?? ''), $jenis);
            $data['alasan_detail'] = $this->resolveTemplateAlasanAbsen((string) ($data['alasan_detail'] ?? ''), $jenis);

            return [
                $cleanReply !== '' ? $cleanReply : 'Draf pengajuan Surat Lupa Absen sudah saya siapkan. Silakan periksa dan klik Simpan jika sudah sesuai:',
                [
                    'type'    => 'create_lupa_absen',
                    'title'   => 'Konfirmasi Pengajuan Surat Lupa Absen',
                    'can_add' => $this->hasMenuAddPermission('admin/surat/lupa-absen'),
                    'data'    => $data,
                ],
            ];
        }

        if ($type === 'create_cuti') {
            $data['nama']    = (string) ($pegawai['nama'] ?? session()->get('fullName') ?? '');
            $data['nip']     = (string) ($pegawai['nip'] ?? session()->get('username') ?? '');
            $data['telepon'] = trim((string) ($data['telepon'] ?? '')) !== '' ? (string) $data['telepon'] : (string) ($pegawai['telepon'] ?? '');
            $start           = (string) ($data['tanggal_mulai'] ?? '');
            $end             = (string) ($data['tanggal_selesai'] ?? '');
            $data['hari_kerja'] = (preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end) && $end >= $start)
                ? $this->calculateWorkingDays($start, $end)
                : 0;

            return [
                $cleanReply !== '' ? $cleanReply : 'Draf pengajuan Surat Cuti sudah saya siapkan. Silakan periksa dan klik Simpan jika sudah sesuai:',
                [
                    'type'    => 'create_cuti',
                    'title'   => 'Konfirmasi Pengajuan Surat Cuti',
                    'can_add' => $this->hasMenuAddPermission('admin/surat/cuti'),
                    'data'    => $data,
                ],
            ];
        }

        return [$cleanReply !== '' ? $cleanReply : $rawReply, null];
    }

    /**
     * Cek izin FiturAdd di tabel menu_akses untuk link menu tertentu.
     */
    private function hasMenuAddPermission(string $menuLink): bool
    {
        if ($this->isSuperAdministrator()) {
            return true;
        }

        try {
            $db = db_connect();
            if (! $db->tableExists('menu_akses')) {
                return false;
            }

            $roleColumn = $db->fieldExists('role_id', 'menu_akses') ? 'role_id' : 'group_id';
            $roleName   = strtolower(trim((string) session()->get('role')));
            $roleId     = null;

            if ($db->tableExists('access_roles') && $roleName !== '') {
                $variants = [$roleName];
                if (str_contains($roleName, 'super')) {
                    $variants[] = 'super administrator';
                    $variants[] = 'super_administrator';
                    $variants[] = 'super-admin';
                    $variants[] = 'superadmin';
                }

                $roleRow = $db->table('access_roles')
                    ->select('id')
                    ->whereIn('LOWER(role_key)', array_values(array_unique($variants)))
                    ->where('is_active', 1)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getRowArray();

                if (! is_array($roleRow) && $db->fieldExists('role_name', 'access_roles')) {
                    $roleRow = $db->table('access_roles')
                        ->select('id')
                        ->whereIn('LOWER(role_name)', array_values(array_unique($variants)))
                        ->where('is_active', 1)
                        ->orderBy('id', 'ASC')
                        ->get()
                        ->getRowArray();
                }

                if (is_array($roleRow) && isset($roleRow['id'])) {
                    $roleId = (int) $roleRow['id'];
                }
            }

            if (! $roleId && $roleName === 'admin') {
                $roleId = 1;
            } elseif (! $roleId && $roleName === 'editor') {
                $roleId = 2;
            }

            if (! $roleId) {
                return false;
            }

            $normLink = strtolower(trim($menuLink, '/'));
            $menuId   = null;
            foreach (['menu_lv3', 'menu_lv2', 'menu_lv1'] as $tbl) {
                if (! $db->tableExists($tbl)) {
                    continue;
                }
                $row = $db->table($tbl)->select('id')->where('LOWER(TRIM(link))', $normLink)->get()->getRowArray();
                if (is_array($row) && isset($row['id'])) {
                    $menuId = (string) $row['id'];
                    break;
                }
            }

            if ($menuId === null) {
                return false;
            }

            $akses = $db->table('menu_akses')
                ->where($roleColumn, $roleId)
                ->where('menu_id', $menuId)
                ->get()
                ->getRowArray();

            return is_array($akses) && (int) ($akses['FiturAdd'] ?? 0) === 1;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Ambil profil pegawai untuk user yang sedang login.
     *
     * @return array<string,mixed>
     */
    private function getLoggedInPegawaiProfile(): array
    {
        $profile = [
            'id'         => null,
            'nama'       => (string) (session()->get('fullName') ?? ''),
            'nip'        => (string) (session()->get('username') ?? ''),
            'jabatan_id' => null,
            'jabatan'    => '',
            'unit_kerja' => 'Satuan Kerja Pelaksanaan Prasarana Strategis Riau',
            'telepon'    => '',
            'masa_kerja' => '',
        ];

        try {
            $db = db_connect();
            if (! $db->tableExists('mst_pegawai')) {
                return $profile;
            }

            $username = trim((string) session()->get('username'));
            $fullName = trim((string) session()->get('fullName'));

            $builder = $db->table('mst_pegawai');
            if ($db->tableExists('mst_jabatan') && $db->fieldExists('jabatan_utama_id', 'mst_pegawai')) {
                $builder->select('mst_pegawai.*, ju.jabatan AS jabatan_label');
                $builder->join('mst_jabatan ju', 'ju.id = mst_pegawai.jabatan_utama_id', 'left');
            } else {
                $builder->select('mst_pegawai.*');
            }

            if ($db->fieldExists('is_active', 'mst_pegawai')) {
                $builder->where('mst_pegawai.is_active', 1);
            }

            $builder->groupStart();
            if ($username !== '') {
                $builder->where('mst_pegawai.nip', $username);
            }
            if ($fullName !== '') {
                $builder->orWhere('LOWER(mst_pegawai.nama)', strtolower($fullName));
            }
            $builder->groupEnd();
            $builder->limit(1);

            $row = $builder->get()->getRowArray();

            if (is_array($row)) {
                $profile['id']         = $row['id'] ?? null;
                $profile['nama']       = trim((string) ($row['nama'] ?? $profile['nama']));
                $profile['nip']        = trim((string) ($row['nip'] ?? $profile['nip']));
                $profile['jabatan_id'] = (int) ($row['jabatan_utama_id'] ?? $row['jabatan_id'] ?? 0) ?: null;
                $profile['jabatan']    = trim((string) ($row['jabatan_label'] ?? $row['jabatan'] ?? $row['nama_jabatan'] ?? ''));
                $profile['telepon']    = trim((string) ($row['no_hp'] ?? $row['telepon'] ?? ''));
                if (! empty($row['unit_kerja'])) {
                    $profile['unit_kerja'] = trim((string) $row['unit_kerja']);
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke data session
        }

        return $profile;
    }

    private function getActiveKopSuratId(): ?int
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('kop_surat')) {
                return null;
            }
            $row = $db->table('kop_surat')->select('id')->orderBy('is_active', 'DESC')->orderBy('id', 'DESC')->get()->getRowArray();

            return is_array($row) && isset($row['id']) ? (int) $row['id'] : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function normalizeJam24(string $raw): ?string
    {
        $clean = str_replace('.', ':', trim($raw));
        if (preg_match('/^([01]?\d|2[0-3]):([0-5]\d)$/', $clean, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }

        return null;
    }

    private function resolveTemplateJamAbsen(string $raw, string $jenisAbsen): string
    {
        $allowed = ['07:30', '08:00', '12:00', '16:00', '16:30', '17:00'];
        $norm    = $this->normalizeJam24($raw);
        if ($norm !== null && in_array($norm, $allowed, true)) {
            return $norm;
        }

        return $jenisAbsen === 'pulang' ? '16:00' : '07:30';
    }

    private function resolveTemplateAlasanAbsen(string $raw, string $jenisAbsen): string
    {
        $allowed = [
            'Lupa Absen Masuk',
            'Lupa Absen Pulang',
            'Terlambat Masuk',
            'Pulang Sebelum Waktunya',
        ];
        $trimmed = trim($raw);
        foreach ($allowed as $tpl) {
            if (strcasecmp($trimmed, $tpl) === 0) {
                return $tpl;
            }
        }

        $lower = strtolower($trimmed);
        if (str_contains($lower, 'terlambat')) {
            return 'Terlambat Masuk';
        }
        if (str_contains($lower, 'sebelum waktu') || str_contains($lower, 'lebih awal')) {
            return 'Pulang Sebelum Waktunya';
        }

        return $jenisAbsen === 'pulang' ? 'Lupa Absen Pulang' : 'Lupa Absen Masuk';
    }

    private function calculateWorkingDays(string $startDate, string $endDate): int
    {
        $holidays = [];
        try {
            $db = db_connect();
            if ($db->tableExists('mst_tanggal_merah')) {
                $rows = $db->table('mst_tanggal_merah')
                    ->select('tanggal')
                    ->where('tanggal >=', $startDate)
                    ->where('tanggal <=', $endDate)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    if (! empty($r['tanggal'])) {
                        $holidays[(string) $r['tanggal']] = true;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Lanjutkan tanpa tanggal merah jika tabel tidak ada
        }

        $count   = 0;
        $current = strtotime($startDate);
        $endTs   = strtotime($endDate);
        $guard   = 0;

        while ($current !== false && $endTs !== false && $current <= $endTs && $guard < 366) {
            $dow  = (int) date('N', $current); // 6=Sabtu, 7=Minggu
            $date = date('Y-m-d', $current);
            if ($dow < 6 && ! isset($holidays[$date])) {
                $count++;
            }
            $current = strtotime('+1 day', $current);
            $guard++;
        }

        return $count;
    }
}
