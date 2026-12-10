<?php
helper('custom');
helper('pdf_helper');

$data = $data ?? [];
$v2 = is_array($data['laporan_v2'] ?? null) ? $data['laporan_v2'] : [];

$nomorSpt = trim((string) ($data['nomor_surat_tugas'] ?? ''));
$kotaTujuan = trim((string) ($data['kota_tujuan'] ?? ''));
$periodeMulaiRaw = trim((string) ($data['periode_mulai'] ?? ''));
$periodeSelesaiRaw = trim((string) ($data['periode_selesai'] ?? ''));

$formatPeriodeRingkas = static function (string $mulai, string $selesai): string {
    if ($mulai === '' && $selesai === '') {
        return '-';
    }
    if ($mulai !== '' && ($selesai === '' || $mulai === $selesai)) {
        return tanggal_indonesia($mulai);
    }
    $ts1 = strtotime($mulai);
    $ts2 = strtotime($selesai);
    if ($ts1 !== false && $ts2 !== false && date('Y-m', $ts1) === date('Y-m', $ts2)) {
        $day1 = date('j', $ts1);
        return $day1 . ' s.d. ' . tanggal_indonesia($selesai);
    }
    return tanggal_indonesia($mulai) . ' s.d. ' . tanggal_indonesia($selesai);
};

$periodeText = $formatPeriodeRingkas($periodeMulaiRaw, $periodeSelesaiRaw);
$periodeDenganLama = $periodeText;
if ($periodeMulaiRaw !== '') {
    $tsMulai = strtotime($periodeMulaiRaw);
    $tsSelesai = $periodeSelesaiRaw !== '' ? strtotime($periodeSelesaiRaw) : $tsMulai;
    if ($tsMulai !== false && $tsSelesai !== false && $tsSelesai >= $tsMulai) {
        $jumlahHari = (int) round(($tsSelesai - $tsMulai) / 86400) + 1;
        $periodeDenganLama = $periodeText . ' (' . $jumlahHari . ' Hari)';
    }
}
$kotaLaporan = trim((string) ($v2['kota_laporan'] ?? 'Pekanbaru'));
if ($kotaLaporan === '') {
    $kotaLaporan = 'Pekanbaru';
}
$tanggalLaporanRaw = trim((string) ($v2['tanggal_laporan'] ?? ''));
$tanggalLaporanText = $tanggalLaporanRaw !== ''
    ? tanggal_indonesia($tanggalLaporanRaw)
    : tanggal_indonesia($periodeSelesaiRaw !== '' ? $periodeSelesaiRaw : date('Y-m-d'));

$keteranganTabel = trim((string) ($v2['keterangan_tabel'] ?? ''));
if ($keteranganTabel === '') {
    $keteranganTabel = 'Dokumentasi terlampir';
}

$pelaksana = is_array($data['pelaksana'] ?? null) ? $data['pelaksana'] : [];
$creatorPegawai = is_array($data['creator_pegawai'] ?? null) ? $data['creator_pegawai'] : [];
if ($pelaksana === [] && ! empty($creatorPegawai['nama'])) {
    $pelaksana = [$creatorPegawai];
}

$photos = is_array($data['foto_dokumentasi'] ?? null) ? $data['foto_dokumentasi'] : [];

$resolvePhotoSrc = static function ($photo): string {
    $candidates = [];
    if (is_array($photo)) {
        foreach (['file_path', 'data_uri', 'src', 'url', 'path'] as $key) {
            $value = trim((string) ($photo[$key] ?? ''));
            if ($value !== '') {
                $candidates[] = $value;
            }
        }
    } elseif (is_string($photo)) {
        $value = trim($photo);
        if ($value !== '') {
            $candidates[] = $value;
        }
    }

    foreach ($candidates as $candidate) {
        if (str_starts_with($candidate, 'data:')) {
            return $candidate;
        }

        $cleanPath = $candidate;
        if (preg_match('#^https?://[^/]+/(.*)$#i', $candidate, $m)) {
            $cleanPath = $m[1];
        }

        $trimmed = ltrim($cleanPath, '/\\');
        $paths = [$candidate, $cleanPath, $trimmed];
        foreach (['FCPATH', 'WRITEPATH', 'ROOTPATH'] as $c) {
            if (defined($c)) {
                $paths[] = rtrim(constant($c), '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $trimmed);
            }
        }

        foreach (array_unique($paths) as $p) {
            if (! is_file($p)) {
                continue;
            }
            $bin = @file_get_contents($p);
            if ($bin === false || $bin === '') {
                continue;
            }
            $mime = function_exists('mime_content_type') ? @mime_content_type($p) : '';
            if ($mime === '' && function_exists('finfo_open')) {
                $f = @finfo_open(FILEINFO_MIME_TYPE);
                if ($f !== false) {
                    $mime = (string) @finfo_file($f, $p);
                    @finfo_close($f);
                }
            }
            if ($mime === '') {
                $mime = 'image/jpeg';
            }

            return 'data:' . $mime . ';base64,' . base64_encode($bin);
        }
    }

    return '';
};

/**
 * Format satu baris isi bagian menjadi HTML rapi (hanging indent untuk list,
 * alignment titik dua untuk pasangan Key : Value, atau paragraf justify).
 */
$formatContentItem = static function (string $line): string {
    // Pasangan Key : Value (mis. Hari/Tanggal : ..., Waktu : ..., Tempat : ...)
    if (preg_match('/^(?:[-•]\s*)?([A-Za-z\/ ]{2,24}?)\s*:\s+(.+)$/u', $line, $m)) {
        $label = trim($m[1]);
        $val = trim($m[2]);
        // Pastikan bukan kalimat panjang biasa yang kebetulan mengandung ":"
        if (mb_strlen($label) <= 22 && str_word_count($label) <= 3) {
            return '<table class="kv-table"><tr>'
                . '<td class="kv-dash">-</td>'
                . '<td class="kv-label">' . esc($label) . '</td>'
                . '<td class="kv-colon">:</td>'
                . '<td class="kv-val">' . esc($val) . '</td>'
                . '</tr></table>';
        }
    }

    // Item bernomor: "1. ...", "2. ..."
    if (preg_match('/^(\d+\.)\s+(.+)$/u', $line, $m)) {
        return '<table class="list-table"><tr>'
            . '<td class="list-marker">' . esc($m[1]) . '</td>'
            . '<td class="list-text">' . esc(trim($m[2])) . '</td>'
            . '</tr></table>';
    }

    // Item bullet/strip: "- ...", "• ..."
    if (preg_match('/^([-•])\s+(.+)$/u', $line, $m)) {
        return '<table class="list-table"><tr>'
            . '<td class="list-marker-dash">-</td>'
            . '<td class="list-text">' . esc(trim($m[2])) . '</td>'
            . '</tr></table>';
    }

    // Sub-judul pendek berakhiran titik dua (mis. "Tujuannya yaitu:", "Hasil Kegiatan:")
    if (str_ends_with($line, ':') && mb_strlen($line) <= 60) {
        return '<div class="sub-label">' . esc($line) . '</div>';
    }

    return '<div class="para-text">' . esc($line) . '</div>';
};

$formatHariTanggal = static function (string $mulai, string $selesai) use ($formatPeriodeRingkas): string {
    $hariMap = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => "Jum'at",
        6 => 'Sabtu',
    ];
    $periode = $formatPeriodeRingkas($mulai, $selesai);
    if ($periode === '-') {
        return '-';
    }
    $ts1 = $mulai !== '' ? strtotime($mulai) : false;
    $ts2 = $selesai !== '' ? strtotime($selesai) : false;
    if ($ts1 !== false && ($ts2 === false || $mulai === $selesai)) {
        return ($hariMap[(int) date('w', $ts1)] ?? '') . ', ' . $periode;
    }
    if ($ts1 !== false && $ts2 !== false) {
        $h1 = $hariMap[(int) date('w', $ts1)] ?? '';
        $h2 = $hariMap[(int) date('w', $ts2)] ?? '';
        return $h1 . ' s.d. ' . $h2 . ', ' . $periode;
    }
    return $periode;
};

$hariTanggalHeader = $formatHariTanggal($periodeMulaiRaw, $periodeSelesaiRaw);

$waktuTempatVal = trim((string) ($v2['waktu_tempat'] ?? ''));
if ($waktuTempatVal === '' && ($periodeMulaiRaw !== '' || $kotaTujuan !== '')) {
    $autoLines = [];
    if ($periodeMulaiRaw !== '' || $periodeSelesaiRaw !== '') {
        $autoLines[] = 'Hari/Tanggal : ' . $formatHariTanggal($periodeMulaiRaw, $periodeSelesaiRaw);
        $autoLines[] = 'Waktu : 08.00 s.d. selesai';
    }
    if ($kotaTujuan !== '') {
        $autoLines[] = 'Tempat : ' . $kotaTujuan;
    }
    $waktuTempatVal = implode("\n", $autoLines);
}

$sections = [
    ['roman' => 'I.',   'title' => 'DASAR PELAKSANAAN', 'value' => (string) ($v2['dasar_pelaksanaan'] ?? '')],
    ['roman' => 'II.',  'title' => 'MAKSUD DAN TUJUAN', 'value' => (string) ($v2['maksud_tujuan'] ?? ($data['tujuan'] ?? ''))],
    ['roman' => 'III.', 'title' => 'WAKTU DAN TEMPAT',  'value' => $waktuTempatVal],
    ['roman' => 'IV.',  'title' => 'PESERTA',           'value' => (string) ($v2['peserta'] ?? '')],
    ['roman' => 'V.',   'title' => 'URAIAN KEGIATAN',   'value' => (string) ($v2['uraian_kegiatan'] ?? ($data['laporan_hasil'] ?? ''))],
    ['roman' => 'VI.',  'title' => 'KESIMPULAN',        'value' => (string) ($v2['kesimpulan'] ?? '')],
];

/**
 * Pecah seluruh isi laporan menjadi banyak baris <tr> kecil agar DomPDF dapat
 * melakukan page break antar baris secara mulus (menghindari bug clipping/halaman kosong
 * pada satu <tr> yang lebih tinggi dari 1 halaman).
 */
$tableRows = [];
$sectionIndex = 0;

foreach ($sections as $sec) {
    $raw = trim($sec['value']);
    if ($raw === '') {
        continue;
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw);
    $headingHtml = '<div class="section-heading">' . esc($sec['roman'] . ' ' . $sec['title']) . '</div>';

    // Kumpulkan baris-baris non-kosong beserta penanda jarak paragraf sebelumnya
    $items = [];
    $pendingGap = false;
    foreach ($lines as $line) {
        $trimmed = trim((string) $line);
        if ($trimmed === '') {
            if ($items !== []) {
                $pendingGap = true;
            }
            continue;
        }
        $items[] = [
            'text' => $trimmed,
            'gap'  => $pendingGap,
        ];
        $pendingGap = false;
    }

    if ($items === []) {
        continue;
    }

    $isShortLabel = static function (string $text): bool {
        return str_ends_with($text, ':') && mb_strlen($text) <= 60;
    };

    // Gabungkan judul bagian dengan baris pertama (dan baris kedua jika baris pertama hanya sub-label berakhiran ":")
    // agar judul bagian & sub-label tidak pernah terpisah di dasar halaman
    $firstItem = array_shift($items);
    $firstRowHtml = $headingHtml . '<div class="section-item-wrap">' . $formatContentItem($firstItem['text']) . '</div>';
    if ($isShortLabel($firstItem['text']) && $items !== []) {
        $secondItem = array_shift($items);
        $gapClass = $secondItem['gap'] ? ' sub-item-gap' : '';
        $firstRowHtml .= '<div class="section-item-wrap' . $gapClass . '">' . $formatContentItem($secondItem['text']) . '</div>';
    }
    $tableRows[] = [
        'html'        => $firstRowHtml,
        'extra_top'   => $sectionIndex > 0 ? 'sec-top' : 'first-top',
    ];

    $itemCount = count($items);
    for ($k = 0; $k < $itemCount; $k++) {
        $item = $items[$k];
        $rowHtml = '<div class="section-item-wrap">' . $formatContentItem($item['text']) . '</div>';
        if ($isShortLabel($item['text']) && isset($items[$k + 1])) {
            $nextItem = $items[$k + 1];
            $gapClass = $nextItem['gap'] ? ' sub-item-gap' : '';
            $rowHtml .= '<div class="section-item-wrap' . $gapClass . '">' . $formatContentItem($nextItem['text']) . '</div>';
            $k++;
        }
        $tableRows[] = [
            'html'      => $rowHtml,
            'extra_top' => $item['gap'] ? 'para-gap' : '',
        ];
    }

    $sectionIndex++;
}

if ($tableRows === []) {
    $tableRows[] = [
        'html'      => '<div class="para-text">-</div>',
        'extra_top' => 'first-top',
    ];
}

$resolvedPhotos = [];
foreach ($photos as $photo) {
    $src = $resolvePhotoSrc($photo);
    if ($src !== '') {
        $resolvedPhotos[] = [
            'src'        => $src,
            'keterangan' => is_array($photo) ? trim((string) ($photo['keterangan'] ?? '')) : '',
        ];
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 1.6cm 1.5cm 1.6cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .doc-title {
            text-align: center;
            font-weight: 700;
            font-size: 11.5pt;
            margin: 0 0 10px 0;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .meta-table td {
            padding: 1px 0;
            vertical-align: top;
            font-size: 10pt;
            line-height: 1.3;
        }

        .meta-label {
            width: 39%;
        }

        .meta-colon {
            width: 3%;
            text-align: center;
        }

        .meta-value {
            width: 58%;
        }

        .intro-text {
            margin: 4px 0 8px 0;
            text-align: justify;
        }

        /* Tabel Utama: multi-row agar DomPDF memecah halaman dengan mulus */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .report-table thead tr.border-cap td {
            border-top: 1px solid #000;
            border-left: none;
            border-right: none;
            border-bottom: none;
            padding: 0;
            height: 0;
            font-size: 0;
            line-height: 0;
        }

        .report-table tfoot tr.border-cap td {
            border-bottom: 1px solid #000;
            border-left: none;
            border-right: none;
            border-top: none;
            padding: 0;
            height: 0;
            font-size: 0;
            line-height: 0;
        }

        .report-table tr.header-row td {
            border: 1px solid #000;
            padding: 3.5px 6px;
            text-align: center;
            font-weight: 400;
            background-color: #ffffff;
            vertical-align: middle;
        }

        .report-table tr.data-row td {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-top: none;
            border-bottom: none;
            padding: 1px 6px;
            vertical-align: top;
        }

        .report-table tr.data-row.first-row td {
            border-top: 1px solid #000;
            padding-top: 4px;
        }

        .report-table tr.data-row.last-row td {
            border-bottom: 1px solid #000;
            padding-bottom: 6px;
        }

        .report-table tr.data-row.sec-top td.col-uraian {
            padding-top: 7px;
        }

        .report-table tr.data-row.para-gap td.col-uraian {
            padding-top: 4.5px;
        }

        .col-no {
            width: 6.5%;
            text-align: center;
        }

        .col-uraian {
            width: 76.5%;
            text-align: justify;
        }

        .col-ket {
            width: 17%;
            text-align: left;
        }

        .section-heading {
            font-weight: 700;
            margin: 0 0 3px 0;
            text-align: left;
        }

        .section-item-wrap {
            padding-left: 10px;
        }

        .sub-item-gap {
            margin-top: 3px;
        }

        .para-text {
            text-align: justify;
            margin: 0;
        }

        .sub-label {
            text-align: left;
            margin: 0;
        }

        /* Inner tables untuk list & key-value (tanpa border) */
        .list-table,
        .kv-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .list-table td,
        .kv-table td {
            border: none !important;
            padding: 0 !important;
            vertical-align: top;
            line-height: 1.3;
        }

        .list-marker {
            width: 20px;
            text-align: left;
        }

        .list-marker-dash {
            width: 14px;
            text-align: left;
        }

        .list-text {
            text-align: justify;
        }

        .kv-dash {
            width: 14px;
            text-align: left;
        }

        .kv-label {
            width: 98px;
            text-align: left;
            white-space: nowrap;
        }

        .kv-colon {
            width: 12px;
            text-align: center;
        }

        .kv-val {
            text-align: left;
        }

        /* Blok Tanda Tangan sesuai format DOCX (kanan, tabel berborder 2 kolom) */
        .sign-wrapper {
            margin-top: 12px;
            page-break-inside: avoid;
        }

        .sign-header {
            text-align: center;
            margin-bottom: 4px;
            line-height: 1.4;
        }

        .sign-table {
            width: 70%;
            margin-left: 30%;
            border-collapse: collapse;
        }

        .sign-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            height: 38px;
            vertical-align: middle;
        }

        .sign-name-col {
            width: 65%;
            vertical-align: middle;
        }

        .sign-line-col {
            width: 35%;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .sign-name {
            font-weight: 400;
            line-height: 1.3;
        }

        .sign-nip {
            line-height: 1.3;
        }

        .page-break {
            page-break-before: always;
        }

        /* Halaman Dokumentasi Kegiatan */
        .doc-photos-title {
            text-align: center;
            font-weight: 700;
            font-size: 11.5pt;
            margin: 0 0 10px 0;
            text-transform: uppercase;
        }

        .photo-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .photo-grid td {
            width: 50%;
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }

        .photo-grid img {
            max-width: 100%;
            max-height: 215px;
            width: auto;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .photo-caption {
            font-size: 9pt;
            color: #222;
            margin-top: 4px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="doc-title">LAPORAN PELAKSANAAN PERJALANAN DINAS</div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Surat Tugas</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($nomorSpt !== '' ? $nomorSpt : '-'); ?></td>
        </tr>
        <tr>
            <td class="meta-label">Periode Perjalanan Dinas</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($periodeDenganLama); ?></td>
        </tr>
        <tr>
            <td class="meta-label">Kota Tujuan Perjalanan Dinas</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($kotaTujuan !== '' ? $kotaTujuan : '-'); ?></td>
        </tr>
        <tr>
            <td class="meta-label">Hari/ Tanggal</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($hariTanggalHeader); ?></td>
        </tr>
    </table>

    <div class="intro-text">
        Berdasarkan Surat Tugas Nomor <?= esc($nomorSpt !== '' ? $nomorSpt : '.......................'); ?> bersama ini kami sampaikan laporan pelaksanaan perjalanan dinas sebagai berikut:
    </div>

    <table class="report-table">
        <thead>
            <tr class="border-cap">
                <td colspan="3"></td>
            </tr>
        </thead>
        <tfoot>
            <tr class="border-cap">
                <td colspan="3"></td>
            </tr>
        </tfoot>
        <tbody>
            <tr class="header-row">
                <td class="col-no">No</td>
                <td class="col-uraian" style="text-align:center;">Uraian Kegiatan</td>
                <td class="col-ket" style="text-align:center;">Ket</td>
            </tr>
            <?php
            $totalRows = count($tableRows);
            foreach ($tableRows as $idx => $r):
                $rowClasses = ['data-row'];
                if ($idx === 0) {
                    $rowClasses[] = 'first-row';
                }
                if ($idx === $totalRows - 1) {
                    $rowClasses[] = 'last-row';
                }
                if ($r['extra_top'] !== '' && $idx > 0) {
                    $rowClasses[] = $r['extra_top'];
                }
            ?>
            <tr class="<?= implode(' ', $rowClasses); ?>">
                <td class="col-no"><?= $idx === 0 ? '1.' : '&nbsp;'; ?></td>
                <td class="col-uraian"><?= $r['html']; ?></td>
                <td class="col-ket"><?= $idx === 0 ? esc($keteranganTabel) : '&nbsp;'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="sign-wrapper">
        <div class="sign-header">
            <div><?= esc($kotaLaporan . ', ' . $tanggalLaporanText); ?></div>
            <div>Pelaksana SPD,</div>
        </div>

        <table class="sign-table">
            <?php foreach ($pelaksana as $person): ?>
                <tr>
                    <td class="sign-name-col">
                        <div class="sign-name"><?= esc((string) ($person['nama'] ?? '-')); ?></div>
                        <?php if (should_show_nip($person) && ! empty($person['nip'])): ?>
                            <div class="sign-nip">NIP. <?= esc((string) $person['nip']); ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="sign-line-col">.........................</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if ($resolvedPhotos !== []): ?>
        <div class="page-break"></div>
        <div class="doc-photos-title">DOKUMENTASI KEGIATAN</div>
        <table class="photo-grid">
            <?php $chunks = array_chunk($resolvedPhotos, 2); ?>
            <?php foreach ($chunks as $pair): ?>
                <tr>
                    <?php foreach ($pair as $item): ?>
                        <td>
                            <img src="<?= $item['src']; ?>" alt="Dokumentasi Kegiatan">
                            <?php if ($item['keterangan'] !== ''): ?>
                                <div class="photo-caption"><?= esc($item['keterangan']); ?></div>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <?php if (count($pair) === 1): ?>
                        <td>&nbsp;</td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
