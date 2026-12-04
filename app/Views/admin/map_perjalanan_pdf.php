<?php $isPortrait = (($orientation ?? 'landscape') === 'portrait'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Perjalanan &amp; RAB Labelisasi Aset BMN - Satker PPS Riau</title>
    <style>
        @page {
            size: A4 <?= $isPortrait ? 'portrait' : 'landscape' ?>;
            margin: <?= $isPortrait ? '10mm 8mm 12mm 8mm' : '12mm 12mm 14mm 12mm' ?>;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: <?= $isPortrait ? '7.5px' : '9px' ?>;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 2px 0;
            font-size: <?= $isPortrait ? '12.5px' : '14px' ?>;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: <?= $isPortrait ? '9.2px' : '10.5px' ?>;
            color: #334155;
            font-weight: normal;
        }
        .meta-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 8px;
            margin-bottom: 10px;
            font-size: <?= $isPortrait ? '7.5px' : '8.5px' ?>;
            line-height: 1.45;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .summary-table td {
            width: 25%;
            border: 1px solid #cbd5e1;
            padding: <?= $isPortrait ? '5px 6px' : '6px 8px' ?>;
            background: #ffffff;
            vertical-align: top;
        }
        .summary-table td.highlight {
            background: #ecfdf5;
            border-color: #10b981;
        }
        .summary-label {
            font-size: <?= $isPortrait ? '7px' : '8px' ?>;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: <?= $isPortrait ? '10px' : '12px' ?>;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        .summary-table td.highlight .summary-value {
            color: #047857;
        }
        .summary-sub {
            font-size: <?= $isPortrait ? '6.8px' : '7.5px' ?>;
            color: #64748b;
            margin-top: 2px;
        }
        h3.section-title {
            font-size: <?= $isPortrait ? '9.2px' : '10.5px' ?>;
            color: #0f172a;
            margin: 10px 0 5px 0;
            padding: 4px 7px;
            background: #e2e8f0;
            border-left: 4px solid #1d4ed8;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed;
            word-wrap: break-word;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: <?= $isPortrait ? '3px 3.5px' : '4px 5px' ?>;
            vertical-align: top;
        }
        table.data-table thead th {
            background: #1e293b;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            font-size: <?= $isPortrait ? '7.2px' : '8.2px' ?>;
        }
        table.data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        table.data-table tfoot td {
            background: #e2e8f0;
            font-weight: bold;
            border-top: 2px solid #0f172a;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .font-bold { font-weight: bold; }
        .text-success { color: #047857; }
        .text-muted { color: #64748b; }
        .badge-pekan {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.8px;
        }
        .page-break {
            page-break-before: always;
        }
        .footer-note {
            margin-top: 8px;
            font-size: 7.8px;
            color: #64748b;
        }
    </style>
</head>
<body>
<?php
$rp = static function ($n): string {
    return 'Rp ' . number_format((int) $n, 0, ',', '.');
};
$cfg = $payload['rab_config'] ?? [];
$sum = $payload['rab_summary'] ?? [];
$pekanList = $payload['pekan'] ?? [];
$personil = (int) ($cfg['jumlah_personil'] ?? 4);
$timStr = implode(', ', $cfg['tim_inti'] ?? []);
$bulanLabelMap = [];
foreach (($payload['bulan_options'] ?? []) as $bo) {
    $bulanLabelMap[$bo['kode']] = $bo['label'];
}
$filterParts = [];
if (! empty($filterBulan)) {
    $filterParts[] = 'Bulan ' . ($bulanLabelMap[$filterBulan] ?? $filterBulan);
}
if ($filterPekanId !== null) {
    $filterParts[] = 'Tim ' . $filterPekanId;
}
$filterLabel = $filterParts !== [] ? ('Filter: ' . implode(' • ', $filterParts)) : 'Seluruh Tim (' . count($pekanList) . ' Tim / Kunjungan)';
?>

    <div class="header">
        <h1>Rencana Jadwal Perjalanan Dinas &amp; RAB Labelisasi Aset BMN</h1>
        <h2>Satuan Kerja Pelaksanaan Prasarana Strategis Provinsi Riau &mdash; Periode <?= esc($payload['periode_global'] ?? '14 Des 2026 - 04 Feb 2027') ?> (<?= esc($filterLabel) ?>)</h2>
    </div>

    <div class="meta-box">
        <strong>Tim Pelaksana Default:</strong> <?= $personil ?> Personil (<?= esc($timStr) ?>) &bull;
        <strong>Golongan/Eselon:</strong> <?= esc($cfg['golongan'] ?? 'Eselon IV / Gol. III-II-I') ?> &bull;
        <strong>Standar Biaya:</strong>
        Uang Harian <?= $rp($cfg['tarif_harian'] ?? 370000) ?>/OH,
        Penginapan <?= $rp($cfg['tarif_penginapan'] ?? 852000) ?>/kamar/mlm (2 org/kmr),
        Sewa Kendaraan <?= $rp($cfg['tarif_sewa_kendaraan'] ?? 950000) ?>/hr,
        Transport Lokal <?= $rp($cfg['tarif_transport_lokal'] ?? 99000) ?>/OK.<br>
        <strong>Ketentuan Jadwal:</strong> <?= esc($payload['catatan_jadwal'] ?? '') ?>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Uang Harian (SBM Riau)</div>
                <div class="summary-value"><?= $rp($sum['total_uang_harian'] ?? 0) ?></div>
                <div class="summary-sub"><?= (int) ($sum['total_hari'] ?? 0) ?> hari dinas &bull; <?= (int) ($sum['total_oh'] ?? ($personil * (int) ($sum['total_hari'] ?? 0))) ?> OH</div>
            </td>
            <td>
                <?php $kamar = (int) ($cfg['jumlah_kamar'] ?? 2); ?>
                <div class="summary-label">Penginapan (2 Org / 1 Kamar)</div>
                <div class="summary-value"><?= $rp($sum['total_penginapan'] ?? 0) ?></div>
                <div class="summary-sub"><?= (int) ($sum['total_malam'] ?? 0) ?> malam inap &bull; <?= (int) ($sum['total_kamar_malam'] ?? ($kamar * (int) ($sum['total_malam'] ?? 0))) ?> kamar-malam</div>
            </td>
            <td>
                <div class="summary-label">Transport, Sewa &amp; Travel</div>
                <div class="summary-value"><?= $rp($sum['total_transport'] ?? 0) ?></div>
                <div class="summary-sub">
                    Sewa <?= $rp($sum['total_sewa_kendaraan'] ?? 0) ?><?php if (((int) ($sum['total_travel'] ?? 0)) > 0): ?> &bull; Travel <?= $rp($sum['total_travel'] ?? 0) ?><?php endif; ?> &bull;
                    BBM/Tol <?= $rp(((int) ($sum['total_bbm'] ?? 0)) + ((int) ($sum['total_tol'] ?? 0))) ?> &bull;
                    Speedboat/RORO/Lokal <?= $rp(((int) ($sum['total_penyeberangan'] ?? 0)) + ((int) ($sum['total_lokal'] ?? 0))) ?>
                </div>
            </td>
            <td class="highlight">
                <div class="summary-label">Grand Total Estimasi RAB</div>
                <div class="summary-value"><?= $rp($sum['grand_total'] ?? 0) ?></div>
                <div class="summary-sub"><?= (int) ($payload['total_sekolah'] ?? 0) ?> Sekolah &bull; <?= number_format((int) ($payload['total_aset'] ?? 0), 0, ',', '.') ?> Aset BMN</div>
            </td>
        </tr>
    </table>

    <h3 class="section-title">I. Rekapitulasi RAB Perjalanan Dinas per Tim / Kunjungan</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Tim, Wilayah &amp; Anggota</th>
                <th style="width: 9%;">Periode</th>
                <th class="text-center" style="width: 6%;">Hr/Mlm</th>
                <th class="text-right" style="width: 9%;">Uang Harian</th>
                <th class="text-right" style="width: 9%;">Penginapan</th>
                <th class="text-right" style="width: 9%;">Sewa / Travel</th>
                <th class="text-right" style="width: 8%;">BBM &amp; Tol</th>
                <th class="text-right" style="width: 9%;">Speedboat/RORO</th>
                <th class="text-right" style="width: 10%;">Subtotal RAB</th>
                <th style="width: 15%;">Rincian Transportasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pekanList as $p):
                $r = $p['rab'] ?? [];
                $anggotaList = is_array($r['anggota'] ?? null) ? $r['anggota'] : ($p['anggota'] ?? []);
                $personilPekan = (int) ($r['jumlah_personil'] ?? ($anggotaList !== [] ? count($anggotaList) : $personil));
                $sewaTravel = ((int) ($r['sewa_kendaraan'] ?? 0)) + ((int) ($r['travel_total'] ?? 0));
                $bbmTol = ((int) ($r['bbm'] ?? 0)) + ((int) ($r['tol'] ?? 0));
                $airLokal = ((int) ($r['penyeberangan'] ?? 0)) + ((int) ($r['transport_lokal'] ?? 0));
            ?>
            <tr>
                <td>
                    <span class="badge-pekan" style="background: <?= esc($p['color'] ?? '#1d4ed8') ?>;">T<?= (int) $p['id'] ?></span>
                    <strong><?= esc(preg_replace('/^(?:Pekan|Tim) \d+:\s*/', '', (string) ($p['label'] ?? ''))) ?></strong><br>
                    <span class="text-muted"><?= (int) ($p['total_sekolah'] ?? 0) ?> sekolah &bull; <?= number_format((int) ($p['total_aset'] ?? 0), 0, ',', '.') ?> aset</span>
                    <?php if ($anggotaList !== []): ?>
                        <br><span style="color: #1e3a8a;"><strong>Tim (<?= $personilPekan ?> org):</strong> <?= esc(implode(', ', $anggotaList)) ?></span>
                    <?php endif; ?>
                </td>
                <td><?= esc($p['periode'] ?? '') ?></td>
                <td class="text-center"><strong><?= (int) ($r['hari_dinas'] ?? 0) ?></strong> hr / <strong><?= (int) ($r['malam_inap'] ?? 0) ?></strong> mlm</td>
                <td class="text-right"><?= $rp($r['uang_harian'] ?? 0) ?></td>
                <td class="text-right"><?= $rp($r['penginapan'] ?? 0) ?></td>
                <td class="text-right"><?= $rp($sewaTravel) ?></td>
                <td class="text-right"><?= $rp($bbmTol) ?></td>
                <td class="text-right"><?= $rp($airLokal) ?></td>
                <td class="text-right font-bold text-success"><?= $rp($r['subtotal'] ?? 0) ?></td>
                <td class="text-muted"><?= nl2br(esc($r['ket_transport'] ?? '-')) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">TOTAL (<?= count($pekanList) ?> Tim)</td>
                <td class="text-center"><?= (int) ($sum['total_hari'] ?? 0) ?> hr / <?= (int) ($sum['total_malam'] ?? 0) ?> mlm</td>
                <td class="text-right"><?= $rp($sum['total_uang_harian'] ?? 0) ?></td>
                <td class="text-right"><?= $rp($sum['total_penginapan'] ?? 0) ?></td>
                <td class="text-right"><?= $rp(((int) ($sum['total_sewa_kendaraan'] ?? 0)) + ((int) ($sum['total_travel'] ?? 0))) ?></td>
                <td class="text-right"><?= $rp(((int) ($sum['total_bbm'] ?? 0)) + ((int) ($sum['total_tol'] ?? 0))) ?></td>
                <td class="text-right"><?= $rp(((int) ($sum['total_penyeberangan'] ?? 0)) + ((int) ($sum['total_lokal'] ?? 0))) ?></td>
                <td class="text-right text-success"><?= $rp($sum['grand_total'] ?? 0) ?></td>
                <td class="text-muted">Total Transport: <?= $rp($sum['total_transport'] ?? 0) ?></td>
            </tr>
        </tfoot>
    </table>

    <?php
    $kel = $payload['kelanjutan'] ?? [];
    $adaLanjutan = ! empty($kel['ada_lanjutan']);
    ?>
    <div style="border: 1px solid <?= $adaLanjutan ? '#f59e0b' : '#10b981' ?>; background: <?= $adaLanjutan ? '#fffbeb' : '#ecfdf5' ?>; border-radius: 4px; padding: 6px 8px; margin-bottom: 8px; font-size: <?= $isPortrait ? '7.3px' : '8.2px' ?>; line-height: 1.45;">
        <strong style="color: <?= $adaLanjutan ? '#b45309' : '#047857' ?>;">
            <?= $adaLanjutan ? 'INFORMASI KELANJUTAN PELAKSANAAN:' : 'STATUS PENYELESAIAN:' ?>
        </strong>
        <?= esc($kel['ringkasan'] ?? '') ?>
        <?php if ($adaLanjutan && ! empty($kel['daftar'])): ?>
            <ul style="margin: 4px 0 0 14px; padding: 0;">
                <?php foreach ($kel['daftar'] as $nxt): ?>
                    <li>
                        <strong><?= esc($nxt['label']) ?> (<?= esc($nxt['bulan_label']) ?> &mdash; <?= esc($nxt['periode']) ?>):</strong>
                        <?= (int) $nxt['total_sekolah'] ?> sekolah, <?= number_format((int) $nxt['total_aset'], 0, ',', '.') ?> aset BMN
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div style="border: 1px solid #fecaca; background: #fef2f2; border-radius: 4px; padding: 5px 8px; margin-bottom: 6px; font-size: <?= $isPortrait ? '7px' : '7.8px' ?>; line-height: 1.4;">
        <strong style="color: #991b1b;">Hari Libur Nasional &amp; Cuti Bersama (Tidak Masuk):</strong>
        <?= esc(implode(' • ', $payload['hari_libur'] ?? [])) ?>.<br>
        <strong>Sabtu &amp; Minggu:</strong> Tentatif (menyesuaikan kebutuhan lapangan; jadwal utama pada hari kerja Senin–Jumat).
    </div>

    <div class="page-break"></div>

    <div class="header">
        <h1>Jadwal Rinci Kunjungan Sekolah &amp; Madrasah Sasaran</h1>
        <h2>Monitoring &amp; Labelisasi Aset BMN &mdash; Satker PPS Provinsi Riau (<?= esc($payload['periode_global'] ?? '') ?>)</h2>
    </div>

    <h3 class="section-title">II. Daftar Rinci Titik Kunjungan Sekolah per Tim</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 3%;">No</th>
                <th style="width: 10%;">Tim &amp; Periode</th>
                <th style="width: 11%;">Hari &amp; Tanggal</th>
                <th style="width: 8%;">Paket</th>
                <th style="width: 7%;">NPSN</th>
                <th style="width: 17%;">Nama Sekolah / Madrasah</th>
                <th style="width: 11%;">Kecamatan / Kab.</th>
                <th class="text-right" style="width: 6%;">Aset</th>
                <th style="width: 14%;">Tim Berangkat</th>
                <th style="width: 13%;">Akomodasi &amp; Moda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $totalAsetTable = 0;
            foreach ($pekanList as $p):
                $pAnggota = is_array($p['rab']['anggota'] ?? null) ? $p['rab']['anggota'] : ($p['anggota'] ?? []);
                $pPersonil = (int) ($p['rab']['jumlah_personil'] ?? ($pAnggota !== [] ? count($pAnggota) : $personil));
                foreach (($p['sekolah'] ?? []) as $s):
                    $totalAsetTable += (int) ($s['estimasi_aset'] ?? 0);
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                    <span class="badge-pekan" style="background: <?= esc($p['color'] ?? '#1d4ed8') ?>;">Tim <?= (int) $p['id'] ?></span><br>
                    <span class="text-muted"><?= esc($p['periode'] ?? '') ?></span>
                </td>
                <td><strong><?= esc($s['jadwal_tgl'] ?? '-') ?></strong></td>
                <td><?= esc($s['nama_paket'] ?? '-') ?></td>
                <td><?= esc($s['npsn'] ?? '-') ?></td>
                <td><strong><?= esc($s['nama'] ?? '-') ?></strong></td>
                <td><?= esc(($s['kecamatan'] ?? '-') . ', ' . ($s['kabupaten'] ?? '-')) ?></td>
                <td class="text-right font-bold"><?= number_format((int) ($s['estimasi_aset'] ?? 0), 0, ',', '.') ?></td>
                <td style="color: #1e3a8a;">
                    <?php if ($pAnggota !== []): ?>
                        <strong><?= $pPersonil ?> org:</strong> <?= esc(implode(', ', $pAnggota)) ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= esc($s['status_inap'] ?? '-') ?></strong><br>
                    <span class="text-muted"><?= esc($p['moda'] ?? '-') ?></span>
                </td>
            </tr>
            <?php
                endforeach;
            endforeach;
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right">TOTAL SEKOLAH: <?= $no - 1 ?> Sekolah / Madrasah</td>
                <td class="text-right"><?= number_format($totalAsetTable, 0, ',', '.') ?></td>
                <td colspan="2">Tuntas Pra-Ramadan 1448 H</td>
            </tr>
        </tfoot>
    </table>

    <?php $calendarMonths = $payload['calendar_months'] ?? []; ?>
    <?php if ($calendarMonths !== []): ?>
    <div class="page-break"></div>

    <div class="header">
        <h1>Kalender Informatif Jadwal Perjalanan &amp; Penugasan Tim</h1>
        <h2>Monitoring &amp; Labelisasi Aset BMN &mdash; Satker PPS Provinsi Riau (<?= esc($payload['periode_global'] ?? '') ?>)</h2>
    </div>

    <div class="meta-box" style="margin-bottom: 8px;">
        <strong>Legenda Tim:</strong>
        <?php foreach ($pekanList as $lp): ?>
            <span class="badge-pekan" style="background: <?= esc($lp['color'] ?? '#1d4ed8') ?>; margin-right: 4px; margin-bottom: 2px;">
                T<?= (int) $lp['id'] ?>: <?= esc(preg_replace('/^(?:Pekan|Tim) \d+:\s*/', '', (string) ($lp['label'] ?? ''))) ?>
            </span>
        <?php endforeach; ?>
        <br>
        <span style="display: inline-block; padding: 1px 5px; background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; border-radius: 3px; font-weight: bold; margin-top: 3px;">Merah: Libur Nasional / Cuti Bersama</span>
        <span style="display: inline-block; padding: 1px 5px; background: #f8fafc; border: 1px solid #cbd5e1; color: #475569; border-radius: 3px; margin-left: 4px;">Abu-abu: Sabtu/Minggu (Tentatif)</span>
    </div>

    <?php foreach ($calendarMonths as $mIdx => $calMonth): ?>
        <?php if ($mIdx > 0 && $isPortrait): ?>
            <div class="page-break"></div>
        <?php endif; ?>
        <h3 class="section-title" style="margin-top: <?= $mIdx > 0 ? '8px' : '4px' ?>;">
            III.<?= $mIdx + 1 ?> Kalender Pelaksanaan &mdash; <?= esc($calMonth['label'] ?? '') ?>
        </h3>
        <table class="data-table" style="margin-bottom: 8px;">
            <thead>
                <tr>
                    <th class="text-center" style="width: 14.28%;">Senin</th>
                    <th class="text-center" style="width: 14.28%;">Selasa</th>
                    <th class="text-center" style="width: 14.28%;">Rabu</th>
                    <th class="text-center" style="width: 14.28%;">Kamis</th>
                    <th class="text-center" style="width: 14.28%;">Jumat</th>
                    <th class="text-center" style="width: 14.28%; background: #475569;">Sabtu</th>
                    <th class="text-center" style="width: 14.32%; background: #991b1b;">Minggu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($calMonth['weeks'] ?? []) as $weekRow): ?>
                <tr>
                    <?php foreach ($weekRow as $cell): ?>
                        <?php if ($cell === null): ?>
                            <td style="background: #f1f5f9; height: <?= $isPortrait ? '42px' : '48px' ?>;"></td>
                        <?php else:
                            $bg = '#ffffff';
                            $dayColor = '#0f172a';
                            if (! empty($cell['holiday'])) {
                                $bg = '#fee2e2';
                                $dayColor = '#991b1b';
                            } elseif (! empty($cell['is_sun'])) {
                                $bg = '#fef2f2';
                                $dayColor = '#b91c1c';
                            } elseif (! empty($cell['is_sat'])) {
                                $bg = '#f8fafc';
                                $dayColor = '#475569';
                            } elseif (! empty($cell['events'])) {
                                $bg = '#f8fafc';
                            }
                        ?>
                        <td style="background: <?= $bg ?>; height: <?= $isPortrait ? '44px' : '50px' ?>; padding: 3px 4px; vertical-align: top;">
                            <div style="font-weight: bold; font-size: <?= $isPortrait ? '7.8px' : '8.8px' ?>; color: <?= $dayColor ?>; margin-bottom: 2px;">
                                <?= (int) $cell['day'] ?>
                                <?php if (! empty($cell['is_sat']) && empty($cell['holiday']) && empty($cell['events'])): ?>
                                    <span style="font-weight: normal; font-size: 6px; color: #94a3b8;">(Tentatif)</span>
                                <?php endif; ?>
                            </div>
                            <?php if (! empty($cell['holiday'])): ?>
                                <div style="background: #fecaca; color: #991b1b; padding: 1px 3px; border-radius: 2px; font-size: <?= $isPortrait ? '6.2px' : '7px' ?>; font-weight: bold; margin-bottom: 2px;">
                                    LIBUR: <?= esc($cell['holiday']) ?>
                                </div>
                            <?php endif; ?>
                            <?php foreach (($cell['events'] ?? []) as $ev): ?>
                                <div style="border-left: 3px solid <?= esc($ev['color'] ?? '#1d4ed8') ?>; background: #ffffff; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; padding: 2px 3px; margin-bottom: 2px; font-size: <?= $isPortrait ? '6.1px' : '6.9px' ?>; line-height: 1.25;">
                                    <div style="font-weight: bold; color: <?= esc($ev['color'] ?? '#1d4ed8') ?>;">
                                        T<?= (int) $ev['trip_id'] ?>: <?= esc($ev['short_title']) ?> (<?= (int) $ev['personil'] ?> org)
                                    </div>
                                    <?php if (! empty($ev['schools'])): ?>
                                        <div style="color: #334155;">
                                            <?php foreach ($ev['schools'] as $scName): ?>
                                                &bull; <?= esc($scName) ?><br>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </td>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
    <?php endif; ?>

    <div class="footer-note">
        Dicetak otomatis dari Sistem Informasi Satker PPS Riau (<?= esc(site_url('admin/map/perjalanan')) ?>) pada <?= date('d/m/Y H:i') ?> WIB.
    </div>
</body>
</html>
