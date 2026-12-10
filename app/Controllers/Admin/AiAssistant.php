<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\GeminiService;
use App\Models\AppSettingModel;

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

        // Catat jawaban AI ke database
        $this->saveChatMessage(
            $sessionKey,
            'assistant',
            (string) $result['text'],
            $source,
            (string) ($result['model'] ?? ''),
            (int) ($result['total_tokens'] ?? 0),
            $pageUrl
        );

        $history   = session()->get('ai_chat_history') ?? [];
        $history[] = ['role' => 'user', 'text' => $message, 'time' => date('H:i')];
        $history[] = ['role' => 'assistant', 'text' => $result['text'], 'time' => date('H:i')];
        if (count($history) > 30) {
            $history = array_slice($history, -30);
        }
        session()->set('ai_chat_history', $history);

        return $this->response->setJSON([
            'status'       => 'ok',
            'reply'        => $result['text'],
            'actions'      => $this->detectSuggestedActions($message . ' ' . $result['text']),
            'model'        => $result['model'],
            'total_tokens' => $result['total_tokens'],
            'time'         => date('H:i'),
            'csrfHash'     => csrf_hash(),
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
}
