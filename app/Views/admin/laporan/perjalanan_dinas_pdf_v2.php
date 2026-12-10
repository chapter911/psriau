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

$renderMultiline = static function (string $text): string {
    $text = trim($text);
    if ($text === '') {
        return '-';
    }
    $lines = preg_split('/\r\n|\r|\n/', $text);
    $html = '';
    foreach ($lines as $line) {
        $trimmed = trim((string) $line);
        if ($trimmed === '') {
            $html .= '<div class="spacer-line"></div>';
        } else {
            $html .= '<div class="content-line">' . esc($trimmed) . '</div>';
        }
    }
    return $html;
};

$sections = [
    ['roman' => 'I.',   'title' => 'DASAR PELAKSANAAN', 'value' => (string) ($v2['dasar_pelaksanaan'] ?? '')],
    ['roman' => 'II.',  'title' => 'MAKSUD DAN TUJUAN', 'value' => (string) ($v2['maksud_tujuan'] ?? ($data['tujuan'] ?? ''))],
    ['roman' => 'III.', 'title' => 'WAKTU DAN TEMPAT',  'value' => (string) ($v2['waktu_tempat'] ?? '')],
    ['roman' => 'IV.',  'title' => 'PESERTA',           'value' => (string) ($v2['peserta'] ?? '')],
    ['roman' => 'V.',   'title' => 'URAIAN KEGIATAN',   'value' => (string) ($v2['uraian_kegiatan'] ?? ($data['laporan_hasil'] ?? ''))],
    ['roman' => 'VI.',  'title' => 'KESIMPULAN',        'value' => (string) ($v2['kesimpulan'] ?? '')],
];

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
            margin: 1.8cm 1.8cm 1.8cm 1.8cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .doc-title {
            text-align: center;
            font-weight: 700;
            font-size: 12pt;
            letter-spacing: 0.3px;
            margin: 0 0 14px 0;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 10.5pt;
        }

        .meta-label {
            width: 34%;
        }

        .meta-colon {
            width: 3%;
            text-align: center;
        }

        .meta-value {
            width: 63%;
        }

        .intro-text {
            margin: 8px 0 10px 0;
            text-align: justify;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 16px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 7px 8px;
            vertical-align: top;
        }

        .report-table th {
            text-align: center;
            font-weight: 700;
            background-color: #f3f4f6;
        }

        .col-no {
            width: 6%;
            text-align: center;
        }

        .col-uraian {
            width: 74%;
            text-align: justify;
        }

        .col-ket {
            width: 20%;
            text-align: center;
        }

        .section-block {
            margin-bottom: 10px;
        }

        .section-block:last-child {
            margin-bottom: 0;
        }

        .section-heading {
            font-weight: 700;
            margin-bottom: 3px;
        }

        .section-body {
            padding-left: 16px;
            text-align: justify;
        }

        .content-line {
            margin-bottom: 3px;
        }

        .spacer-line {
            height: 6px;
        }

        .sign-wrapper {
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .sign-header {
            margin-bottom: 10px;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sign-table td {
            padding: 14px 4px 10px 0;
            vertical-align: bottom;
        }

        .sign-name-col {
            width: 60%;
        }

        .sign-line-col {
            width: 40%;
            text-align: left;
            padding-left: 20px;
        }

        .sign-name {
            font-weight: 700;
        }

        .page-break {
            page-break-before: always;
        }

        .doc-photos-title {
            text-align: center;
            font-weight: 700;
            font-size: 12pt;
            margin: 0 0 14px 0;
            text-transform: uppercase;
        }

        .photo-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .photo-grid td {
            width: 50%;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        .photo-grid img {
            max-width: 100%;
            max-height: 190px;
            width: auto;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .photo-caption {
            font-size: 9pt;
            color: #222;
            margin-top: 5px;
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
            <td class="meta-value"><?= esc($periodeText); ?></td>
        </tr>
        <tr>
            <td class="meta-label">Kota Tujuan Perjalanan Dinas</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($kotaTujuan !== '' ? $kotaTujuan : '-'); ?></td>
        </tr>
        <tr>
            <td class="meta-label">Hari/ Tanggal</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><?= esc($periodeText); ?></td>
        </tr>
    </table>

    <div class="intro-text">
        Berdasarkan Surat Tugas Nomor <?= esc($nomorSpt !== '' ? $nomorSpt : '.......................'); ?> bersama ini kami sampaikan laporan pelaksanaan perjalanan dinas sebagai berikut:
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-uraian" style="text-align:center;">Uraian Kegiatan</th>
                <th class="col-ket">Ket</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="col-no">1.</td>
                <td class="col-uraian">
                    <?php foreach ($sections as $sec): ?>
                        <?php if (trim($sec['value']) !== ''): ?>
                            <div class="section-block">
                                <div class="section-heading"><?= esc($sec['roman'] . ' ' . $sec['title']); ?></div>
                                <div class="section-body"><?= $renderMultiline($sec['value']); ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </td>
                <td class="col-ket"><?= esc($keteranganTabel); ?></td>
            </tr>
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
                            <div>NIP. <?= esc((string) $person['nip']); ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="sign-line-col">...........................................</td>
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
