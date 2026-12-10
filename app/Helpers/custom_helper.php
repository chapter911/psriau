<?php

/**
 * Custom Helper Functions untuk Export dan Utility.
 */

if (! function_exists('terbilang_rupiah')) {
    /**
     * Mengubah angka menjadi terbilang mata uang Rupiah.
     */
    function terbilang_rupiah($number)
    {
        return terbilang_angka((int) $number) . ' Rupiah';
    }
}

if (! function_exists('terbilang_angka')) {
    /**
     * Mengubah angka menjadi terbilang dalam bahasa Indonesia.
     */
    function terbilang_angka($number)
    {
        $number = abs((int) $number);
        $words = [
            0 => '',
            1 => 'satu',
            2 => 'dua',
            3 => 'tiga',
            4 => 'empat',
            5 => 'lima',
            6 => 'enam',
            7 => 'tujuh',
            8 => 'delapan',
            9 => 'sembilan',
            10 => 'sepuluh',
            11 => 'sebelas',
            12 => 'dua belas',
            13 => 'tiga belas',
            14 => 'empat belas',
            15 => 'lima belas',
            16 => 'enam belas',
            17 => 'tujuh belas',
            18 => 'delapan belas',
            19 => 'sembilan belas',
            20 => 'dua puluh',
            30 => 'tiga puluh',
            40 => 'empat puluh',
            50 => 'lima puluh',
            60 => 'enam puluh',
            70 => 'tujuh puluh',
            80 => 'delapan puluh',
            90 => 'sembilan puluh',
            100 => 'seratus',
            1000 => 'seribu',
            1000000 => 'satu juta',
            1000000000 => 'satu miliar',
            1000000000000 => 'satu triliun',
        ];

        if ($number === 0) {
            return 'nol';
        }

        $hyphen = ' ';
        $conjunction = ' ';
        if ($number < 21) {
            $word = $words[$number];
        } elseif ($number < 100) {
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $word = $words[$tens];
            if ($units) {
                $word .= $hyphen . $words[$units];
            }
        } elseif ($number < 1000) {
            $hundreds = (int) ($number / 100);
            $remainder = $number % 100;
            if ($hundreds === 1) {
                $word = 'seratus';
            } else {
                $word = $words[$hundreds] . ' ratus';
            }
            if ($remainder) {
                $word .= $conjunction . terbilang_angka($remainder);
            }
        } elseif ($number < 1000000) {
            $thousands = (int) ($number / 1000);
            $remainder = $number % 1000;
            if ($thousands === 1) {
                $word = 'seribu';
            } else {
                $word = terbilang_angka($thousands) . ' ribu';
            }
            if ($remainder) {
                $word .= $conjunction . terbilang_angka($remainder);
            }
        } elseif ($number < 1000000000) {
            $millions = (int) ($number / 1000000);
            $remainder = $number % 1000000;
            if ($millions === 1) {
                $word = 'satu juta';
            } else {
                $word = terbilang_angka($millions) . ' juta';
            }
            if ($remainder) {
                $word .= $conjunction . terbilang_angka($remainder);
            }
        } elseif ($number < 1000000000000) {
            $billions = (int) ($number / 1000000000);
            $remainder = $number % 1000000000;
            if ($billions === 1) {
                $word = 'satu miliar';
            } else {
                $word = terbilang_angka($billions) . ' miliar';
            }
            if ($remainder) {
                $word .= $conjunction . terbilang_angka($remainder);
            }
        } else {
            $trillions = (int) ($number / 1000000000000);
            $remainder = $number % 1000000000000;
            if ($trillions === 1) {
                $word = 'satu triliun';
            } else {
                $word = terbilang_angka($trillions) . ' triliun';
            }
            if ($remainder) {
                $word .= $conjunction . terbilang_angka($remainder);
            }
        }

        return $word;
    }
}

if (! function_exists('tanggal_indonesia')) {
    /**
     * Mengubah tanggal ke format Indonesia.
     */
    function tanggal_indonesia($date)
    {
        if (empty($date)) {
            return '';
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $split = explode('-', (string) $date);
        if (count($split) === 3) {
            return $split[2] . ' ' . $bulan[(int) $split[1]] . ' ' . $split[0];
        }

        return (string) $date;
    }
}

if (! function_exists('rupiah')) {
    /**
     * Format mata uang Rupiah.
     */
    function rupiah($nominal)
    {
        return 'Rp. ' . number_format((float) $nominal, 0, ',', '.');
    }
}

if (! function_exists('angka_ribuan_id')) {
    /**
     * Format angka ribuan Indonesia tanpa desimal.
     */
    function angka_ribuan_id($nominal): string
    {
        return number_format((float) $nominal, 0, ',', '.');
    }
}

if (! function_exists('tanggal_lengkap_indonesia')) {
    /**
     * Format tanggal lengkap Indonesia dengan hari.
     */
    function tanggal_lengkap_indonesia($date)
    {
        if (empty($date)) {
            return '';
        }

        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $timestamp = strtotime((string) $date);
        if ($timestamp === false) {
            return (string) $date;
        }

        $dayName = $hari[date('l', $timestamp)] ?? '';
        $split = explode('-', date('Y-m-d', $timestamp));

        return $dayName . ', ' . $split[2] . ' ' . $bulan[(int) $split[1]] . ' ' . $split[0];
    }
}

if (! function_exists('kop_surat_url')) {
    /**
     * Ambil file kop surat aktif atau sesuai tahun/tanggal pembuatan dokumen (2025 = kop lama, 2026 = kop baru).
     */
    function kop_surat_url(?int $kopSuratId = null, ?string $dateOrYear = null): string
    {
        try {
            $db = db_connect();
            $row = null;

            if ($kopSuratId !== null && $kopSuratId > 0) {
                if ($db->tableExists('kop_surat')) {
                    $row = $db->table('kop_surat')
                        ->where('id', $kopSuratId)
                        ->where('image_url IS NOT NULL')
                        ->where("TRIM(image_url) != ''")
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                }
                // Jika tidak ditemukan di kop_surat, cari di cfg_inventaris_kop_surat
                if (! is_array($row) && $db->tableExists('cfg_inventaris_kop_surat')) {
                    $row = $db->table('cfg_inventaris_kop_surat')
                        ->where('id', $kopSuratId)
                        ->where('image_url IS NOT NULL')
                        ->where("TRIM(image_url) != ''")
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                }
            }

            if (! is_array($row) && $dateOrYear !== null && trim($dateOrYear) !== '' && $db->tableExists('cfg_inventaris_kop_surat')) {
                $trimmed = trim($dateOrYear);
                $dateNormalized = preg_match('/^\d{4}$/', $trimmed) ? ($trimmed . '-06-15') : substr($trimmed, 0, 10);
                $row = $db->table('cfg_inventaris_kop_surat')
                    ->groupStart()
                        ->where('berlaku_dari <=', $dateNormalized)
                        ->orWhere('berlaku_dari IS NULL')
                        ->orWhere('berlaku_dari', '')
                    ->groupEnd()
                    ->groupStart()
                        ->where('berlaku_sampai >=', $dateNormalized)
                        ->orWhere('berlaku_sampai IS NULL')
                        ->orWhere('berlaku_sampai', '')
                    ->groupEnd()
                    ->orderBy('berlaku_dari', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            if (! is_array($row) && $db->tableExists('kop_surat')) {
                $row = $db->table('kop_surat')
                    ->where('is_active', 1)
                    ->where('image_url IS NOT NULL')
                    ->where("TRIM(image_url) != ''")
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            if (! is_array($row) && $db->tableExists('cfg_inventaris_kop_surat')) {
                $row = $db->table('cfg_inventaris_kop_surat')
                    ->where('is_active', 1)
                    ->where('image_url IS NOT NULL')
                    ->where("TRIM(image_url) != ''")
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            if (! is_array($row) && $db->tableExists('kop_surat')) {
                $row = $db->table('kop_surat')
                    ->where('image_url IS NOT NULL')
                    ->where("TRIM(image_url) != ''")
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            if (is_array($row) && ! empty($row['image_url'])) {
                return (string) $row['image_url'];
            }
        } catch (\Throwable $e) {
            return '';
        }

        return '';
    }
}

if (! function_exists('kop_surat_img_tag')) {
    /**
     * Render tag img kop surat aktif atau sesuai tahun/tanggal pembuatan dokumen.
     */
    function kop_surat_img_tag(string $class = '', string $style = '', string $alt = 'Kop Surat', ?int $kopSuratId = null, ?string $dateOrYear = null): string
    {
        $url = kop_surat_url($kopSuratId, $dateOrYear);
        if ($url === '') {
            return '';
        }

        $cleanUrl = ltrim($url, '/');
        if (preg_match('#^https?://[^/]+/(.*)$#i', $url, $m)) {
            $cleanUrl = ltrim($m[1], '/');
        }

        $localPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $cleanUrl);
        $src = '';
        if (is_file($localPath)) {
            $mime = 'image/png';
            $detectedMime = @mime_content_type($localPath);
            if (is_string($detectedMime) && $detectedMime !== '') {
                $mime = $detectedMime;
            }

            $binary = @file_get_contents($localPath);
            if ($binary !== false && $binary !== '') {
                // Hindari request ke localhost saat render Dompdf.
                $src = 'data:' . $mime . ';base64,' . base64_encode($binary);
            }
        }

        if ($src === '') {
            $src = function_exists('media_url') ? media_url($url) : base_url($cleanUrl);
        }

        if ($src === '') {
            return '';
        }

        $attributes = [
            'src' => $src,
            'alt' => $alt,
        ];

        if ($class !== '') {
            $attributes['class'] = $class;
        }

        $html = '<img';
        foreach ($attributes as $name => $value) {
            $html .= ' ' . $name . '="' . esc($value, 'attr') . '"';
        }

        if ($style !== '') {
            $html .= ' style="' . esc($style, 'attr') . '"';
        }

        $html .= '>';

        return $html;
    }
}

if (! function_exists('inventaris_kop_surat_url')) {
    /**
     * Ambil path/URL kop surat untuk dokumen modul inventarisasi (prioritas cfg_inventaris_kop_surat).
     */
    function inventaris_kop_surat_url(?int $kopSuratId = null, ?string $date = null): string
    {
        try {
            $db = db_connect();
            $row = null;

            // 1. Jika ID spesifik dipilih
            if ($kopSuratId !== null && $kopSuratId > 0) {
                if ($db->tableExists('cfg_inventaris_kop_surat')) {
                    $row = $db->table('cfg_inventaris_kop_surat')
                        ->where('id', $kopSuratId)
                        ->where('image_url IS NOT NULL')
                        ->where("TRIM(image_url) != ''")
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                }
                if (! is_array($row) && $db->tableExists('kop_surat')) {
                    $row = $db->table('kop_surat')
                        ->where('id', $kopSuratId)
                        ->where('image_url IS NOT NULL')
                        ->where("TRIM(image_url) != ''")
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                }
            }

            // 2. Jika ID tidak ada, cari berdasarkan tanggal pinjam / berlaku (2025 = kop lama, 2026 = kop baru)
            if (! is_array($row) && ! empty($date) && $db->tableExists('cfg_inventaris_kop_surat')) {
                $row = $db->table('cfg_inventaris_kop_surat')
                    ->groupStart()
                        ->where('berlaku_dari <=', $date)
                        ->orWhere('berlaku_dari IS NULL')
                        ->orWhere('berlaku_dari', '')
                    ->groupEnd()
                    ->groupStart()
                        ->where('berlaku_sampai >=', $date)
                        ->orWhere('berlaku_sampai IS NULL')
                        ->orWhere('berlaku_sampai', '')
                    ->groupEnd()
                    ->orderBy('berlaku_dari', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            // 3. Fallback: kop aktif terbaru di cfg_inventaris_kop_surat
            if (! is_array($row) && $db->tableExists('cfg_inventaris_kop_surat')) {
                $row = $db->table('cfg_inventaris_kop_surat')
                    ->where('is_active', 1)
                    ->where('image_url IS NOT NULL')
                    ->where("TRIM(image_url) != ''")
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            // 4. Fallback terakhir: tabel kop_surat master umum
            if (! is_array($row) && $db->tableExists('kop_surat')) {
                $row = $db->table('kop_surat')
                    ->where('is_active', 1)
                    ->where('image_url IS NOT NULL')
                    ->where("TRIM(image_url) != ''")
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }

            if (is_array($row) && ! empty($row['image_url'])) {
                return (string) $row['image_url'];
            }
        } catch (\Throwable $e) {
            return '';
        }

        return '';
    }
}

if (! function_exists('inventaris_kop_surat_img_tag')) {
    /**
     * Render tag <img> kop surat untuk dokumen modul inventarisasi (Base64 data URI aman untuk Dompdf).
     */
    function inventaris_kop_surat_img_tag(?int $kopSuratId = null, ?string $date = null, string $style = 'width: 100%; max-height: 105px; object-fit: contain;', string $alt = 'Kop Surat Instansi', string $class = ''): string
    {
        $url = inventaris_kop_surat_url($kopSuratId, $date);
        if ($url === '') {
            return '';
        }

        $cleanUrl = ltrim($url, '/');
        if (preg_match('#^https?://[^/]+/(.*)$#i', $url, $m)) {
            $cleanUrl = ltrim($m[1], '/');
        }

        $localPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $cleanUrl);
        $src = '';
        if (is_file($localPath)) {
            $mime = 'image/png';
            $detectedMime = @mime_content_type($localPath);
            if (is_string($detectedMime) && $detectedMime !== '') {
                $mime = $detectedMime;
            }

            $binary = @file_get_contents($localPath);
            if ($binary !== false && $binary !== '') {
                // Hindari request ke localhost saat render Dompdf
                $src = 'data:' . $mime . ';base64,' . base64_encode($binary);
            }
        }

        if ($src === '') {
            $src = function_exists('media_url') ? media_url($url) : base_url($cleanUrl);
        }

        if ($src === '') {
            return '';
        }

        $attributes = [
            'src' => $src,
            'alt' => $alt,
        ];

        if ($class !== '') {
            $attributes['class'] = $class;
        }

        $html = '<img';
        foreach ($attributes as $name => $value) {
            $html .= ' ' . $name . '="' . esc($value, 'attr') . '"';
        }

        if ($style !== '') {
            $html .= ' style="' . esc($style, 'attr') . '"';
        }

        $html .= '>';

        return $html;
    }
}

if (! function_exists('media_url')) {
    /**
     * Build a URL for files stored under public/.
     */
    function media_url(string $path): string
    {
        $path = trim($path);
        if ($path === '' || str_starts_with($path, 'data:')) {
            return $path;
        }

        $isPrivateHost = static function (string $host): bool {
            $host = strtolower(trim($host, "[] \t\n\r\0\x0B"));
            if ($host === '' || $host === 'localhost' || $host === '::1' || $host === '0.0.0.0' || str_ends_with($host, '.local')) {
                return true;
            }
            if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
            }
            return false;
        };

        $currentHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if ($currentHost !== '' && str_contains($currentHost, ':') && ! str_starts_with($currentHost, '[')) {
            $currentHost = explode(':', $currentHost, 2)[0];
        }
        $isHttpsRequest = (
            (! empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443
        );

        if (preg_match('#^(https?:)?//#i', $path)) {
            $normalizedForParse = str_starts_with($path, '//') ? ('https:' . $path) : $path;
            $parts = @parse_url($normalizedForParse);
            $urlHost = is_array($parts) ? strtolower((string) ($parts['host'] ?? '')) : '';

            // Jika sedang diakses lewat domain publik, ubah URL localhost/IP privat agar tidak memicu prompt Local Network Access
            if ($currentHost !== '' && ! $isPrivateHost($currentHost) && $urlHost !== '' && $isPrivateHost($urlHost)) {
                $relPath = ltrim((string) ($parts['path'] ?? ''), '/');
                $query = isset($parts['query']) && $parts['query'] !== '' ? ('?' . $parts['query']) : '';
                $candidate = base_url($relPath) . $query;
                $candHost = strtolower((string) (parse_url($candidate, PHP_URL_HOST) ?? ''));
                if ($candHost !== '' && $isPrivateHost($candHost)) {
                    return '/' . $relPath . $query;
                }
                return $candidate;
            }

            // Upgrade http:// -> https:// jika host sama dan halaman diakses lewat HTTPS
            if ($isHttpsRequest && str_starts_with(strtolower($path), 'http://') && $currentHost !== '' && $urlHost === $currentHost) {
                return 'https://' . substr($path, 7);
            }

            return $path;
        }

        $resolved = base_url(ltrim($path, '/'));
        if ($currentHost !== '' && ! $isPrivateHost($currentHost)) {
            $resolvedHost = strtolower((string) (parse_url($resolved, PHP_URL_HOST) ?? ''));
            if ($resolvedHost !== '' && $isPrivateHost($resolvedHost)) {
                return '/' . ltrim($path, '/');
            }
            if ($isHttpsRequest && str_starts_with(strtolower($resolved), 'http://') && $resolvedHost === $currentHost) {
                return 'https://' . substr($resolved, 7);
            }
        }

        return $resolved;
    }
}

if (! function_exists('normalize_syarat_umum_html')) {
    /**
     * Normalisasi HTML syarat umum agar paragraf menjadi rapat dan aman untuk export.
     */
    function normalize_syarat_umum_html($html): string
    {
        $text = is_string($html) ? $html : '';

        if ($text === '') {
            return '';
        }

        $text = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $text) ?? $text;
        $text = str_replace('&nbsp;', ' ', $text);
        $text = preg_replace('#<p\b[^>]*>#i', '', $text) ?? $text;
        $text = preg_replace('#</p>#i', '<br>', $text) ?? $text;
        $text = preg_replace('#(<br\s*/?>\s*){2,}#i', '<br>', $text) ?? $text;
        $text = preg_replace('#^(?:<br\s*/?>\s*)+#i', '', $text) ?? $text;
        $text = preg_replace('#(?:<br\s*/?>\s*)+$#i', '', $text) ?? $text;

        return trim($text);
    }
}

if (! function_exists('bulan_tahun_indonesia')) {
    /**
     * Format tanggal menjadi "Bulan Tahun" dalam bahasa Indonesia.
     */
    function bulan_tahun_indonesia($date)
    {
        if (empty($date)) {
            return '';
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $timestamp = strtotime((string) $date);
        if ($timestamp === false) {
            return (string) $date;
        }

        return $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }
}

if (! function_exists('formatBytes')) {
    /**
     * Format bytes to human readable format (KB, MB, GB, etc).
     */
    function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

if (! function_exists('sanitizeFileName')) {
    /**
     * Sanitize string untuk digunakan sebagai nama folder/file
     *
     * - Menghapus karakter yang tidak diizinkan: / \ : * ? " < > |
     * - Mengganti multiple spasi dengan single spasi
     * - Trim whitespace
     * - Membatasi panjang maksimal
     *
     * @param string $name Nama yang akan disanitasi
     * @param int $maxLength Maksimal panjang nama (default 100)
     * @return string Nama yang sudah disanitasi
     */
    function sanitizeFileName(string $name, int $maxLength = 100): string
    {
        if (empty($name)) {
            return 'unnamed';
        }

        // Hapus karakter yang tidak diizinkan di nama file/folder
        $name = preg_replace('/[\/\\\\:*?"<>|]/', '', $name);

        // Ganti multiple spasi dengan single spasi
        $name = preg_replace('/\s+/', ' ', $name);

        // Trim whitespace
        $name = trim($name);

        // Ganti karakter titik di awal atau akhir (mencegah masalah)
        $name = preg_replace('/^\.+|\.+$/', '', $name);

        // Jika kosong setelah sanitasi, gunakan placeholder
        if (empty($name)) {
            return 'unnamed';
        }

        // Batasi panjang
        if (mb_strlen($name) > $maxLength) {
            $name = mb_substr($name, 0, $maxLength);
            // Trim lagi karena mungkin pemotongan memotong di tengah kata
            $name = trim($name);
        }

        return $name;
    }
}

if (! function_exists('sanitizeFolderName')) {
    /**
     * Sanitize path components untuk folder hierarchy
     * Sama seperti sanitizeFileName tapi dengan batas yang lebih panjang
     *
     * @param string $name Nama yang akan disanitasi
     * @return string Nama yang sudah disanitasi
     */
    function sanitizeFolderName(string $name): string
    {
        return sanitizeFileName($name, 100);
    }
}

if (! function_exists('should_show_nip')) {
    /**
     * Menentukan apakah NIP pegawai boleh ditampilkan pada export/cetak.
     * NIP hanya ditampilkan untuk PNS, CPNS, atau PPPK yang memiliki NIP angka valid.
     *
     * @param array|string|int|null $person Array data pegawai atau NIP / ID pegawai.
     * @return bool
     */
    function should_show_nip($person): bool
    {
        if (empty($person)) {
            return false;
        }

        static $cacheMap = [];

        $jenisPegawai = null;
        $id = null;
        $nip = null;

        if (is_array($person)) {
            if (isset($person['jenis_pegawai']) && trim((string) $person['jenis_pegawai']) !== '') {
                $jenisPegawai = strtolower(trim((string) $person['jenis_pegawai']));
            }
            if (isset($person['id']) && is_numeric($person['id']) && (int) $person['id'] > 0) {
                $id = (int) $person['id'];
            }
            if (isset($person['nip']) && trim((string) $person['nip']) !== '') {
                $nip = trim((string) $person['nip']);
            }
        } elseif (is_numeric($person) && (int) $person > 0) {
            $id = (int) $person;
        } elseif (is_string($person) && trim($person) !== '') {
            $nip = trim($person);
        }

        // Check if NIP is non-numeric placeholder (e.g. NIPFAZLAN, NON PNS, -, N/A)
        if ($nip !== null) {
            $cleanNip = preg_replace('/[\s\.\-]+/', '', $nip);
            if (! preg_match('/^\d{8,20}$/', $cleanNip)) {
                return false;
            }
        }

        if ($jenisPegawai !== null) {
            return in_array($jenisPegawai, ['pns', 'cpns', 'pppk'], true);
        }

        $cacheKey = $id ? 'id_' . $id : ($nip ? 'nip_' . $nip : null);
        if ($cacheKey !== null && isset($cacheMap[$cacheKey])) {
            return $cacheMap[$cacheKey];
        }

        if ($cacheKey !== null) {
            try {
                $db = db_connect();
                if ($db->tableExists('mst_pegawai')) {
                    $builder = $db->table('mst_pegawai')->select('jenis_pegawai, nip');
                    if ($id !== null) {
                        $builder->where('id', $id);
                    } else {
                        $builder->where('nip', $nip);
                    }
                    $row = $builder->get()->getRowArray();
                    if (is_array($row)) {
                        $dbNip = trim((string) ($row['nip'] ?? ''));
                        if ($dbNip !== '') {
                            $cleanDbNip = preg_replace('/[\s\.\-]+/', '', $dbNip);
                            if (! preg_match('/^\d{8,20}$/', $cleanDbNip)) {
                                $cacheMap[$cacheKey] = false;
                                return false;
                            }
                        }
                        if (isset($row['jenis_pegawai']) && trim((string) $row['jenis_pegawai']) !== '') {
                            $jp = strtolower(trim((string) $row['jenis_pegawai']));
                            $isAsn = in_array($jp, ['pns', 'cpns', 'pppk'], true);
                            $cacheMap[$cacheKey] = $isAsn;
                            return $isAsn;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Ignore DB error
            }
        }

        if ($cacheKey !== null) {
            $cacheMap[$cacheKey] = false;
        }

        return false;
    }
}

if (! function_exists('clean_inventaris_text')) {
    /**
     * Membersihkan teks nama aset/barang atau merk/tipe dari duplikasi berulang (contoh: "X X" -> "X")
     * Kebal terhadap spasi berlebih, non-breaking space (0xA0), dan tanda pemisah.
     */
    function clean_inventaris_text(?string $str): string
    {
        if ($str === null) {
            return '';
        }

        // Ganti non-breaking space (0xA0) dan bersihkan spasi berlebih
        $str = preg_replace('/\x{00a0}+/u', ' ', $str);
        $str = trim(preg_replace('/\s+/', ' ', $str));

        if ($str === '') {
            return '';
        }

        // 1. Duplikasi persis dua bagian identik (misal: "X X" atau "X - X" atau "X / X" atau "XX")
        $len = strlen($str);
        if ($len >= 6) {
            $half = (int) ($len / 2);
            // Kasus ganjil dengan pemisah 1 karakter di tengah: e.g. "X X"
            if ($len % 2 !== 0 && substr($str, 0, $half) === substr($str, $half + 1)) {
                $str = trim(substr($str, 0, $half));
            }
            // Kasus genap tanpa pemisah: e.g. "XX"
            elseif ($len % 2 === 0 && substr($str, 0, $half) === substr($str, $half)) {
                $str = trim(substr($str, 0, $half));
            }
        }

        // 2. Regex untuk duplikasi dengan tanda pemisah (spasi, strip, garis miring, titik koma)
        if (preg_match('/^(.{3,})\s*[\s\-\/;]+\s*\1$/i', $str, $matches)) {
            $str = trim($matches[1]);
        }

        // 3. Duplikasi kata/prefix awalan yang berulang (misal: "SAMSUNG SAMSUNG GALAXY" -> "SAMSUNG GALAXY")
        if (preg_match('/^([a-zA-Z0-9\-\.]{3,})\s+\1\b\s*(.*)$/i', $str, $matches)) {
            $str = trim($matches[1] . ' ' . $matches[2]);
        }

        return $str;
    }
}

if (! function_exists('format_inventaris_merk')) {
    /**
     * Mengembalikan merk/tipe yang rapi tanpa menduplikasi nama barang jika sudah sama atau tercakup
     */
    function format_inventaris_merk(?string $namaBarang, ?string $merkTipe): string
    {
        $nama = clean_inventaris_text($namaBarang);
        $merk = clean_inventaris_text($merkTipe);

        if ($merk === '' || $merk === '-') {
            return '-';
        }

        // Jika merk/tipe sama persis dengan nama barang (case-insensitive)
        if (strcasecmp($nama, $merk) === 0) {
            return '-';
        }

        // Jika nama barang sudah mengandung seluruh string merk/tipe
        if (stripos($nama, $merk) !== false) {
            return '-';
        }

        return $merk;
    }
}

if (! function_exists('format_nup_range_summary')) {
    /**
     * Memformat array NUP (misal [1,2,3,4,5, 11,12, 15,16,17]) menjadi representasi rentang ringkas
     * contoh: "1-5, 11-12 & 15-17" atau "1-35" atau "1-12 & 15-36" atau "1-2".
     */
    function format_nup_range_summary(array $nups, string $separator = '-'): string
    {
        $nums = [];
        foreach ($nups as $n) {
            $val = trim((string) $n);
            if ($val === '') {
                continue;
            }
            if (is_numeric($val)) {
                $nums[] = (int) $val;
            } elseif (preg_match('/^(\d+)\s*[-–—]\s*(\d+)$/u', $val, $m)) {
                $start = min((int) $m[1], (int) $m[2]);
                $end   = max((int) $m[1], (int) $m[2]);
                for ($i = $start; $i <= $end; $i++) {
                    $nums[] = $i;
                }
            } elseif (strpos($val, ',') !== false) {
                foreach (explode(',', $val) as $part) {
                    $part = trim($part);
                    if (is_numeric($part)) {
                        $nums[] = (int) $part;
                    }
                }
            }
        }

        if (empty($nums)) {
            $cleanNups = [];
            foreach (array_unique($nups) as $un) {
                $cleanNups[] = preg_replace('/\s*[-–—]\s*/', $separator, trim((string) $un));
            }
            return ! empty($cleanNups) ? implode(', ', $cleanNups) : '-';
        }

        $nums = array_values(array_unique($nums));
        sort($nums, SORT_NUMERIC);

        $ranges = [];
        $start = $nums[0];
        $prev  = $nums[0];

        for ($i = 1, $len = count($nums); $i < $len; $i++) {
            if ($nums[$i] === $prev + 1) {
                $prev = $nums[$i];
            } else {
                $ranges[] = ($start === $prev) ? (string) $start : ($start . $separator . $prev);
                $start = $nums[$i];
                $prev  = $nums[$i];
            }
        }
        $ranges[] = ($start === $prev) ? (string) $start : ($start . $separator . $prev);

        if (count($ranges) === 1) {
            return $ranges[0];
        }
        if (count($ranges) === 2) {
            return $ranges[0] . ' & ' . $ranges[1];
        }

        return implode(', ', array_slice($ranges, 0, -1)) . ' & ' . end($ranges);
    }
}


