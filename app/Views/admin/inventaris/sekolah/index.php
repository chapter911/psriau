<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-3 py-2">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="fas fa-check-circle mr-2"></i><?= esc(session()->getFlashdata('success')); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= esc(session()->getFlashdata('error')); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <!-- KPI Summary Row -->
    <div class="row mb-3">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm mb-3" style="border-radius: 10px; border-left: 4px solid #007bff;">
                <span class="info-box-icon bg-primary elevation-1" style="border-radius: 8px;"><i class="fas fa-layer-group"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted font-weight-bold">Total Nilai Kontrak Fisik (ATR)</span>
                    <span class="info-box-number text-dark" style="font-size: 1.15rem;">Rp <?= number_format($stats['total_fisik'] ?? 0, 0, ',', '.'); ?></span>
                    <small class="text-muted"><?= (int) ($stats['total_paket'] ?? count($allPakets)); ?> Paket Rehabilitasi Madrasah</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm mb-3" style="border-radius: 10px; border-left: 4px solid #17a2b8;">
                <span class="info-box-icon bg-info elevation-1" style="border-radius: 8px;"><i class="fas fa-user-tie"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted font-weight-bold">Konsultan MK / Supervisi</span>
                    <span class="info-box-number text-dark" style="font-size: 1.15rem;">Rp <?= number_format($stats['total_mk'] ?? 0, 0, ',', '.'); ?></span>
                    <small class="text-muted">Total <?= (int) ($stats['total_paket'] ?? count($allPakets)); ?> Paket PHTC</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm mb-3" style="border-radius: 10px; border-left: 4px solid #ffc107;">
                <span class="info-box-icon bg-warning elevation-1 text-white" style="border-radius: 8px;"><i class="fas fa-chair"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted font-weight-bold">Pengadaan Meubelair (ASP)</span>
                    <span class="info-box-number text-dark" style="font-size: 1.15rem;">Rp <?= number_format($stats['total_asp'] ?? 0, 0, ',', '.'); ?></span>
                    <small class="text-muted"><?= number_format($stats['total_asp_unit'] ?? 0, 0, ',', '.'); ?> Unit Peralatan &amp; Mesin</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm mb-3" style="border-radius: 10px; border-left: 4px solid #28a745;">
                <span class="info-box-icon bg-success elevation-1" style="border-radius: 8px;"><i class="fas fa-calculator"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted font-weight-bold">Total Nilai Investasi BMN</span>
                    <span class="info-box-number text-success font-weight-bold" style="font-size: 1.15rem;">Rp <?= number_format($stats['total_gabungan'] ?? 0, 0, ',', '.'); ?></span>
                    <small class="text-muted">Akumulasi Fisik ATR + ASP</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card Container with Tabs -->
    <div class="card shadow-sm" style="border: 1px solid #e9eef5; border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-white p-3" style="border-bottom: 1px solid #e9eef5;">
            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
                <div>
                    <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.2rem; line-height: 1.5;">
                        <i class="fas fa-file-invoice text-primary mr-2"></i>Rincian Hasil Penelitian Barang Milik Negara (BMN) - PHTC Provinsi Riau
                    </h3>
                    <small class="text-muted d-block mt-1">
                        Struktur Tab &amp; Tabel Mengikuti Format Asli Berkas Penelitian BMN &mdash; Mendukung Input &amp; Edit Paket, Madrasah, serta Barang ASP
                    </small>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <?php if (! empty($can_add)): ?>
                        <button type="button" class="btn btn-primary btn-sm shadow-sm" style="border-radius: 6px; font-weight: 600;" onclick="openModalPaket()">
                            <i class="fas fa-plus mr-1"></i> Paket
                        </button>
                        <button type="button" class="btn btn-info btn-sm shadow-sm" style="border-radius: 6px; font-weight: 600;" onclick="openModalSekolah()">
                            <i class="fas fa-school mr-1"></i> + Madrasah
                        </button>
                        <button type="button" class="btn btn-warning btn-sm shadow-sm text-dark" style="border-radius: 6px; font-weight: 600;" onclick="openModalAsp()">
                            <i class="fas fa-chair mr-1"></i> + Barang ASP
                        </button>
                    <?php endif; ?>
                    <?php if ($can_export): ?>
                        <a href="<?= site_url('admin/inventaris/sekolah/export-excel'); ?>" class="btn btn-success btn-sm shadow-sm" style="border-radius: 6px; font-weight: 600;">
                            <i class="fas fa-file-excel mr-1"></i> Excel
                        </a>
                        <a href="<?= site_url('admin/inventaris/sekolah/cetak-pdf'); ?>" target="_blank" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 6px; font-weight: 600;">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab Bar 1: Sheet Asli Penelitian BMN -->
            <div class="mt-3">
                <div class="d-flex align-items-center mb-1">
                    <span class="badge badge-primary px-2 py-1 mr-2" style="font-size: 0.75rem;"><i class="fas fa-file-alt mr-1"></i> FORMAT ASLI DOKUMEN</span>
                    <span class="text-muted small font-weight-bold">Pilih Sheet Berkas Penelitian BMN:</span>
                </div>
                <ul class="nav nav-pills" style="gap: 5px; flex-wrap: wrap;">
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($activeTab, ['riau-all', 'rekap'], true) ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                           href="<?= site_url('admin/inventaris/sekolah?tab=riau-all'); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                            <i class="fas fa-table mr-1"></i> Riau All
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeTab === 'rekap-phtc') ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                           href="<?= site_url('admin/inventaris/sekolah?tab=rekap-phtc'); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                            <i class="fas fa-chart-pie mr-1"></i> Rekap PHTC
                        </a>
                    </li>
                    <?php foreach ($allPakets as $tp): $pNo = (int) $tp['no_paket']; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($activeTab === 'riau-' . $pNo) ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                               href="<?= site_url('admin/inventaris/sekolah?tab=riau-' . $pNo); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                                <i class="fas fa-file-alt mr-1"></i> Riau <?= $pNo; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Tab Bar 2: Integrasi Acuan Dokumen (DED & RAB) & Master -->
            <div class="mt-2 pt-2 border-top">
                <div class="d-flex align-items-center mb-1">
                    <span class="badge badge-secondary px-2 py-1 mr-2" style="font-size: 0.75rem;"><i class="fas fa-folder mr-1"></i> INTEGRASI ACUAN</span>
                    <span class="text-muted small font-weight-bold">Dokumen Acuan &amp; Data Master:</span>
                </div>
                <ul class="nav nav-pills" style="gap: 5px; flex-wrap: wrap;">
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($activeTab, ['madrasah', 'acuan-dokumen'], true) ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                           href="<?= site_url('admin/inventaris/sekolah?tab=acuan-dokumen'); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                            <i class="fas fa-folder-open mr-1"></i> Acuan Dokumen &amp; Unit Madrasah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeTab === 'asp') ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                           href="<?= site_url('admin/inventaris/sekolah?tab=asp'); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                            <i class="fas fa-chair mr-1"></i> Katalog Lengkap Meubelair (<?= number_format($stats['total_asp_unit'] ?? 0, 0, ',', '.'); ?> Unit)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeTab === 'master') ? 'active font-weight-bold shadow-sm' : 'text-dark bg-light'; ?>" 
                           href="<?= site_url('admin/inventaris/sekolah?tab=master'); ?>" style="border-radius: 6px; font-size: 0.88rem;">
                            <i class="fas fa-school mr-1"></i> Master Sekolah Binaan
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="card-body p-3">

            <!-- ============================================================== -->
            <!-- TAB: RIAU ALL (Format Dokumen Asli Sheet Riau All) -->
            <!-- ============================================================== -->
            <?php if (in_array($activeTab, ['riau-all', 'rekap'], true)): ?>
                
                <div class="p-3 mb-3 bg-light border" style="border-radius: 8px;">
                    <h5 class="font-weight-bold text-dark mb-1 text-center" style="letter-spacing: 0.5px;">
                        RINCIAN HASIL PENELITIAN BARANG MILIK NEGARA
                    </h5>
                    <div class="text-center font-weight-bold text-primary mb-1">Riau</div>
                    <div class="text-center small font-weight-bold text-secondary text-uppercase">
                        PEKERJAAN REHABILITASI DAN RENOVASI MADRASAH (PHTC)
                    </div>
                </div>

                <div class="table-responsive mb-4" style="border: 1px solid #c0c0c0; border-radius: 6px;">
                    <table class="table table-bordered table-sm m-0" style="font-size: 0.84rem; min-width: 1400px;">
                        <thead style="background-color: #1F4E79; color: #ffffff;">
                            <tr class="text-center align-middle">
                                <th style="width: 40px;">No</th>
                                <th style="min-width: 280px;">Uraian</th>
                                <th style="width: 85px;">Tahun</th>
                                <th style="width: 160px;">Jenis BMN</th>
                                <th style="width: 95px;">Kode BMN</th>
                                <th style="width: 80px;">Merk/Type</th>
                                <th style="width: 50px;">Baik</th>
                                <th style="width: 45px;">RR</th>
                                <th style="width: 45px;">RB</th>
                                <th style="width: 60px;">Satuan</th>
                                <th style="width: 75px;">Jumlah Barang/Luas</th>
                                <th class="text-right" style="width: 130px;">Harga Satuan Kontrak Fisik (Rp)</th>
                                <th class="text-right" style="width: 135px;">Total Nilai Kontrak Fisik (Rp)</th>
                                <th style="width: 60px;">DED</th>
                                <th class="text-right" style="width: 110px;">MK/Supervisi</th>
                                <th style="width: 95px;">Nilai Perolehan</th>
                                <th style="width: 115px;">Keterangan / Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalAtr = 0;
                                foreach ($allPakets as $p): 
                                    $totalAtr += (float) $p['nilai_kontrak_fisik'];
                                    $paketJson = htmlspecialchars(json_encode($p, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                            ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= esc($p['no_paket']); ?></td>
                                    <td>
                                        <a href="<?= site_url('admin/inventaris/sekolah?tab=riau-' . (int) $p['no_paket']); ?>" class="text-dark">
                                            <strong><?= esc(strtoupper((string) ($p['nama_paket'] ?? ('REHABILITASI DAN RENOVASI MADRASAH PHTC PROVINSI RIAU ' . $p['no_paket'])))); ?></strong>
                                        </a>
                                        <div class="small text-muted">
                                            <i class="fas fa-map-marker-alt text-danger mr-1"></i><?= esc($p['wilayah']); ?>
                                            <span class="badge badge-light border ml-1"><?= (int) ($p['jumlah_madrasah'] ?? 0); ?> Madrasah</span>
                                            <span class="badge badge-info ml-1"><?= number_format((int) ($p['jumlah_asp_unit'] ?? 0), 0, ',', '.'); ?> Unit ASP</span>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= esc($p['tahun_anggaran']); ?></td>
                                    <td class="small"><?= esc($p['jenis_bmn']); ?></td>
                                    <td class="text-center font-monospace small"><code><?= esc($p['kode_bmn']); ?></code></td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">1</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">Unit</td>
                                    <td class="text-center font-weight-bold">1</td>
                                    <td class="text-right"><?= number_format($p['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td class="text-right font-weight-bold"><?= number_format($p['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-right text-info"><?= number_format($p['nilai_mk_supervisi'], 0, ',', '.'); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-nowrap">
                                        <?php if (! empty($can_edit)): ?>
                                            <button type="button" class="btn btn-xs btn-outline-primary mr-1" title="Edit Paket" onclick='openModalPaket(<?= $paketJson; ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if (! empty($can_delete)): ?>
                                            <button type="button" class="btn btn-xs btn-outline-danger" title="Hapus Paket" onclick="confirmDeleteInventaris('<?= site_url('admin/inventaris/sekolah/paket/' . (int) $p['id'] . '/hapus'); ?>', 'Hapus Paket <?= esc($p['nama_paket'], 'js'); ?> beserta seluruh madrasah &amp; ASP di dalamnya?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if (empty($can_edit) && empty($can_delete)): ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Baris Subtotal Jumlah ATR -->
                            <tr style="background-color: #D9E1F2; font-weight: bold;">
                                <td colspan="10" class="text-left font-weight-bold pl-3">Jumlah ATR</td>
                                <td class="text-center"><?= count($allPakets); ?></td>
                                <td class="text-right">-</td>
                                <td class="text-right"><?= number_format($totalAtr, 0, ',', '.'); ?></td>
                                <td colspan="4"></td>
                            </tr>

                            <!-- Baris Jumlah Peralatan Mesin (ASP) -->
                            <tr style="background-color: #D9E1F2; font-weight: bold;">
                                <td colspan="10" class="text-left font-weight-bold pl-3">Jumlah Peralatan Mesin (ASP)</td>
                                <td class="text-center">0</td>
                                <td class="text-right">-</td>
                                <td class="text-right">0</td>
                                <td colspan="4"></td>
                            </tr>

                            <!-- Baris TOTAL ATR + PM -->
                            <tr style="background-color: #B4C6E7; font-weight: bold; font-size: 0.88rem;">
                                <td colspan="10" class="text-left font-weight-bold pl-3">TOTAL ATR + PM</td>
                                <td class="text-center"><?= count($allPakets); ?></td>
                                <td class="text-right">-</td>
                                <td class="text-right text-primary font-weight-bold"><?= number_format($totalAtr, 0, ',', '.'); ?></td>
                                <td colspan="4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <!-- ============================================================== -->
            <!-- TAB: REKAP PHTC (Format Dokumen Asli Sheet Rekap PHTC) -->
            <!-- ============================================================== -->
            <?php elseif ($activeTab === 'rekap-phtc'): ?>

                <div class="p-3 mb-3 bg-light border" style="border-radius: 8px;">
                    <h5 class="font-weight-bold text-dark mb-1 text-center" style="letter-spacing: 0.5px;">
                        REKAPITULASI BMN PHTC PROVINSI RIAU
                    </h5>
                    <div class="text-center small font-weight-bold text-secondary text-uppercase">
                        Akumulasi Fisik ATR, Peralatan &amp; Mesin (ASP Meubelair), dan Total BMN per Lokasi Kegiatan
                    </div>
                </div>

                <div class="table-responsive mb-4" style="border: 1px solid #c0c0c0; border-radius: 6px;">
                    <table class="table table-bordered table-hover table-sm m-0" style="font-size: 0.88rem;">
                        <thead style="background-color: #1F4E79; color: #ffffff;">
                            <tr class="text-center align-middle">
                                <th style="width: 50px;">No</th>
                                <th>Lokasi</th>
                                <th class="text-right" style="width: 220px;">Jumlah ATR (Rp)</th>
                                <th class="text-right" style="width: 220px;">Jumlah ASP (Rp)</th>
                                <th class="text-right" style="width: 240px;">Total ATR + PM (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalAtrLok = 0; 
                                $totalAspLok = 0; 
                                $totalGabLok = 0;
                                foreach ($allPakets as $p): 
                                    $totalAtrLok += (float) $p['nilai_kontrak_fisik'];
                                    $totalAspLok += (float) $p['total_asp_nilai'];
                                    $totalGabLok += (float) $p['total_gabungan'];
                            ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= esc($p['no_paket']); ?></td>
                                    <td>
                                        <strong><?= esc($p['wilayah']); ?></strong>
                                        <span class="badge badge-light border ml-2">Paket <?= esc($p['no_paket']); ?></span>
                                    </td>
                                    <td class="text-right"><?= number_format($p['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td class="text-right"><?= number_format($p['total_asp_nilai'], 0, ',', '.'); ?></td>
                                    <td class="text-right font-weight-bold text-success"><?= number_format($p['total_gabungan'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Baris Total Rekapitulasi -->
                            <tr style="background-color: #B4C6E7; font-weight: bold; font-size: 0.95rem;">
                                <td colspan="2" class="text-center font-weight-bold">TOTAL</td>
                                <td class="text-right font-weight-bold"><?= number_format($totalAtrLok, 0, ',', '.'); ?></td>
                                <td class="text-right font-weight-bold"><?= number_format($totalAspLok, 0, ',', '.'); ?></td>
                                <td class="text-right font-weight-bold text-primary"><?= number_format($totalGabLok, 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <!-- ============================================================== -->
            <!-- TAB: RIAU 1 S/D 9 (Format Dokumen Asli Sheet Riau 1..9) -->
            <!-- ============================================================== -->
            <?php elseif (preg_match('/^riau-(\d+)$/', $activeTab, $mTab)): ?>
                <?php 
                    $curPaketNo = (int) $mTab[1];
                    $curPaket = $paketByNo[$curPaketNo] ?? null;
                    $curSekolah = $sekolahByNo[$curPaketNo] ?? [];
                    $curAsp = $aspByNo[$curPaketNo] ?? [];
                ?>

                <?php if ($curPaket):
                    $curPaketJson = htmlspecialchars(json_encode($curPaket, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                    $totalUnitSekolah = 0;
                    foreach ($curSekolah as $sx) {
                        $totalUnitSekolah += (int) ($sx['jumlah_aset_unit'] ?? 0);
                    }
                ?>
                    <div class="p-3 mb-3 bg-light border d-flex flex-wrap justify-content-between align-items-center" style="border-radius: 8px; gap: 10px;">
                        <div class="flex-grow-1 text-center">
                            <h5 class="font-weight-bold text-dark mb-1" style="letter-spacing: 0.5px;">
                                RINCIAN HASIL PENELITIAN BARANG MILIK NEGARA
                            </h5>
                            <div class="font-weight-bold text-primary mb-1">
                                <?= esc($curPaket['wilayah']); ?>
                            </div>
                            <div class="small font-weight-bold text-secondary text-uppercase">
                                <?= esc($curPaket['nama_paket'] ?? ('PEKERJAAN REHABILITASI DAN RENOVASI MADRASAH (PHTC) - PAKET ' . $curPaketNo)); ?>
                            </div>
                        </div>
                        <?php if (! empty($can_add) || ! empty($can_edit)): ?>
                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                <?php if (! empty($can_edit)): ?>
                                    <button type="button" class="btn btn-outline-primary btn-xs" onclick='openModalPaket(<?= $curPaketJson; ?>)'>
                                        <i class="fas fa-edit mr-1"></i> Edit Paket
                                    </button>
                                <?php endif; ?>
                                <?php if (! empty($can_add)): ?>
                                    <button type="button" class="btn btn-info btn-xs" onclick="openModalSekolah(null, <?= (int) $curPaket['id']; ?>)">
                                        <i class="fas fa-plus mr-1"></i> Madrasah
                                    </button>
                                    <button type="button" class="btn btn-warning btn-xs text-dark" onclick="openModalAsp(null, <?= (int) $curPaket['id']; ?>)">
                                        <i class="fas fa-plus mr-1"></i> Barang ASP
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="table-responsive mb-4" style="border: 1px solid #c0c0c0; border-radius: 6px;">
                        <table class="table table-bordered table-sm m-0" style="font-size: 0.84rem; min-width: 1400px;">
                            <thead style="background-color: #1F4E79; color: #ffffff;">
                                <tr class="text-center align-middle">
                                    <th style="width: 40px;">No</th>
                                    <th style="min-width: 280px;">Uraian</th>
                                    <th style="width: 85px;">Tahun</th>
                                    <th style="width: 160px;">Jenis BMN</th>
                                    <th style="width: 95px;">Kode BMN</th>
                                    <th style="width: 180px;">Merk/Type</th>
                                    <th style="width: 50px;">Baik</th>
                                    <th style="width: 45px;">RR</th>
                                    <th style="width: 45px;">RB</th>
                                    <th style="width: 60px;">Satuan</th>
                                    <th style="width: 90px;">Jumlah Barang/Unit</th>
                                    <th class="text-right" style="width: 130px;">Harga Satuan Kontrak Fisik (Rp)</th>
                                    <th class="text-right" style="width: 135px;">Total Nilai Kontrak Fisik (Rp)</th>
                                    <th style="width: 60px;">DED</th>
                                    <th class="text-right" style="width: 110px;">MK/Supervisi</th>
                                    <th style="width: 95px;">Nilai Perolehan</th>
                                    <th style="width: 130px;">Keterangan / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Baris 1: Item Paket ATR -->
                                <tr>
                                    <td class="text-center font-weight-bold">1</td>
                                    <td>
                                        <strong><?= esc($curPaket['nama_paket'] ?? ('Rehabilitasi Dan Renovasi Madrasah PHTC Provinsi Riau ' . $curPaketNo)); ?></strong>
                                    </td>
                                    <td class="text-center"><?= esc($curPaket['tahun_anggaran']); ?></td>
                                    <td class="small"><?= esc($curPaket['jenis_bmn']); ?></td>
                                    <td class="text-center font-monospace small"><code><?= esc($curPaket['kode_bmn']); ?></code></td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">1</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">Unit</td>
                                    <td class="text-center font-weight-bold">1</td>
                                    <td class="text-right"><?= number_format($curPaket['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td class="text-right font-weight-bold"><?= number_format($curPaket['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-right text-info"><?= number_format($curPaket['nilai_mk_supervisi'], 0, ',', '.'); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-nowrap">
                                        <?php if (! empty($can_edit)): ?>
                                            <button type="button" class="btn btn-xs btn-outline-primary" title="Edit Paket" onclick='openModalPaket(<?= $curPaketJson; ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Sub-baris Madrasah Sasaran -->
                                <?php foreach ($curSekolah as $s):
                                    $sJson = htmlspecialchars(json_encode($s, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                                    $unitSek = (int) ($s['jumlah_aset_unit'] ?? 0);
                                ?>
                                    <tr style="background-color: #fafbfc;">
                                        <td></td>
                                        <td style="padding-left: 28px;">
                                            <i class="fas fa-school text-primary mr-1"></i>
                                            <?= esc($s['nama_sekolah']); ?>
                                            <span class="text-muted small ml-1">(<?= esc($s['kabupaten']); ?>)</span>
                                        </td>
                                        <td colspan="8"></td>
                                        <td class="text-center font-weight-bold">
                                            <?php if ($unitSek > 0): ?>
                                                <span class="badge badge-info px-2"><?= number_format($unitSek, 0, ',', '.'); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td colspan="5"></td>
                                        <td class="text-center text-nowrap">
                                            <?php if ($s['status_sekolah'] === 'Negeri'): ?>
                                                <span class="badge badge-success px-2">Negeri</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary px-2">Swasta</span>
                                            <?php endif; ?>
                                            <?php if (! empty($can_edit)): ?>
                                                <button type="button" class="btn btn-xs btn-outline-primary ml-1" title="Edit Madrasah" onclick='openModalSekolah(<?= $sJson; ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (! empty($can_delete)): ?>
                                                <button type="button" class="btn btn-xs btn-outline-danger" title="Hapus Madrasah" onclick="confirmDeleteInventaris('<?= site_url('admin/inventaris/sekolah/madrasah/' . (int) $s['id'] . '/hapus'); ?>', 'Hapus madrasah <?= esc($s['nama_sekolah'], 'js'); ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if ($totalUnitSekolah > 0): ?>
                                    <tr style="background-color: #edf2ff; font-weight: bold;">
                                        <td colspan="10" class="text-right pr-3 small text-primary">Total Alokasi Unit Aset per Sekolah (<?= count($curSekolah); ?> Madrasah)</td>
                                        <td class="text-center text-primary"><?= number_format($totalUnitSekolah, 0, ',', '.'); ?></td>
                                        <td colspan="6"></td>
                                    </tr>
                                <?php endif; ?>

                                <!-- Baris Subtotal Jumlah ATR -->
                                <tr style="background-color: #D9E1F2; font-weight: bold;">
                                    <td colspan="10" class="text-left font-weight-bold pl-3">Jumlah ATR</td>
                                    <td class="text-center font-weight-bold">1</td>
                                    <td class="text-right">-</td>
                                    <td class="text-right font-weight-bold"><?= number_format($curPaket['nilai_kontrak_fisik'], 0, ',', '.'); ?></td>
                                    <td colspan="4"></td>
                                </tr>

                                <!-- Baris-baris Peralatan & Mesin (ASP) -->
                                <?php 
                                    $noAsp = 2;
                                    $totalVolAsp = 0;
                                    $totalNilaiAsp = 0;
                                    foreach ($curAsp as $a): 
                                        $totalVolAsp += (int) $a['jumlah'];
                                        $totalNilaiAsp += (float) $a['total_nilai'];
                                        $aJson = htmlspecialchars(json_encode($a, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                                ?>
                                    <tr>
                                        <td class="text-center font-weight-bold"><?= $noAsp++; ?></td>
                                        <td><strong><?= esc($a['nama_barang']); ?></strong></td>
                                        <td class="text-center"><?= esc($a['tahun']); ?></td>
                                        <td class="small"><?= esc($a['jenis_bmn']); ?></td>
                                        <td class="text-center font-monospace small"><code><?= esc($a['kode_bmn']); ?></code></td>
                                        <td class="small"><?= esc($a['merk_tipe']); ?></td>
                                        <td class="text-center"><?= esc($a['kondisi_baik']); ?></td>
                                        <td class="text-center">0</td>
                                        <td class="text-center">0</td>
                                        <td class="text-center"><?= esc($a['satuan']); ?></td>
                                        <td class="text-center font-weight-bold"><?= number_format($a['jumlah'], 0, ',', '.'); ?></td>
                                        <td class="text-right"><?= number_format($a['harga_satuan'], 0, ',', '.'); ?></td>
                                        <td class="text-right font-weight-bold"><?= number_format($a['total_nilai'], 0, ',', '.'); ?></td>
                                        <td class="text-center text-muted">-</td>
                                        <td class="text-center text-muted">-</td>
                                        <td class="text-center text-muted">-</td>
                                        <td class="text-center text-nowrap">
                                            <?php if (! empty($can_edit)): ?>
                                                <button type="button" class="btn btn-xs btn-outline-primary mr-1" title="Edit Barang ASP" onclick='openModalAsp(<?= $aJson; ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (! empty($can_delete)): ?>
                                                <button type="button" class="btn btn-xs btn-outline-danger" title="Hapus Barang ASP" onclick="confirmDeleteInventaris('<?= site_url('admin/inventaris/sekolah/asp/' . (int) $a['id'] . '/hapus'); ?>', 'Hapus barang ASP <?= esc($a['nama_barang'], 'js'); ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (empty($can_edit) && empty($can_delete)): ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <!-- Baris Subtotal Jumlah Peralatan Mesin (ASP) -->
                                <tr style="background-color: #D9E1F2; font-weight: bold;">
                                    <td colspan="10" class="text-left font-weight-bold pl-3">Jumlah Peralatan Mesin (ASP)</td>
                                    <td class="text-center font-weight-bold"><?= number_format($totalVolAsp, 0, ',', '.'); ?></td>
                                    <td class="text-right">-</td>
                                    <td class="text-right font-weight-bold text-dark"><?= number_format($totalNilaiAsp, 0, ',', '.'); ?></td>
                                    <td colspan="4"></td>
                                </tr>

                                <!-- Baris TOTAL ATR + PM -->
                                <tr style="background-color: #B4C6E7; font-weight: bold; font-size: 0.88rem;">
                                    <td colspan="10" class="text-left font-weight-bold pl-3">TOTAL ATR + PM</td>
                                    <td class="text-center font-weight-bold"><?= number_format(1 + $totalVolAsp, 0, ',', '.'); ?></td>
                                    <td class="text-right">-</td>
                                    <td class="text-right font-weight-bold text-primary"><?= number_format((float) $curPaket['nilai_kontrak_fisik'] + $totalNilaiAsp, 0, ',', '.'); ?></td>
                                    <td colspan="4"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            <!-- ============================================================== -->
            <!-- TAB: ACUAN DOKUMEN (DED & RAB FISIK FINAL) -->
            <!-- ============================================================== -->
            <?php elseif (in_array($activeTab, ['madrasah', 'acuan-dokumen'], true)): ?>
                
                <div class="card bg-light border-0 shadow-sm mb-3" style="border-radius: 8px;">
                    <div class="card-body py-2 px-3">
                        <form method="get" action="<?= site_url('admin/inventaris/sekolah'); ?>">
                            <input type="hidden" name="tab" value="acuan-dokumen">
                            <div class="row align-items-end">
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-cube mr-1"></i> Paket PHTC</label>
                                    <select name="paket_id" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Paket</option>
                                        <?php foreach ($allPakets as $p): ?>
                                            <option value="<?= esc($p['id']); ?>" <?= ($filterPaketId == $p['id']) ? 'selected' : ''; ?>>
                                                Paket <?= esc($p['no_paket']); ?> - <?= esc($p['nama_paket']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-filter mr-1"></i> Status Sekolah</label>
                                    <select name="status" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Status</option>
                                        <option value="Negeri" <?= ($filterStatus === 'Negeri') ? 'selected' : ''; ?>>Negeri</option>
                                        <option value="Swasta" <?= ($filterStatus === 'Swasta') ? 'selected' : ''; ?>>Swasta</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-map-marker-alt mr-1"></i> Kabupaten / Kota</label>
                                    <select name="kabupaten" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Kabupaten</option>
                                        <?php foreach ($kabupatenOptions as $kab): ?>
                                            <option value="<?= esc($kab); ?>" <?= ($filterKabupaten === $kab) ? 'selected' : ''; ?>><?= esc($kab); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-search mr-1"></i> Cari Nama Madrasah</label>
                                    <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Nama madrasah..." value="<?= esc($keyword); ?>" style="border-radius: 6px;">
                                </div>
                                <div class="col-md-1 col-sm-12 text-right">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive" style="border: 1px solid #e9eef5; border-radius: 8px;">
                    <table class="table table-bordered table-hover w-100 m-0" style="font-size: 0.88rem;">
                        <thead class="thead-light">
                            <tr class="text-center align-middle">
                                <th style="width: 45px;">No</th>
                                <th style="width: 95px;">Paket</th>
                                <th>Nama Madrasah / Sekolah</th>
                                <th style="width: 85px;">Status</th>
                                <th style="width: 145px;">Kabupaten / Kota</th>
                                <th class="text-right" style="width: 110px;">Jumlah Unit Aset</th>
                                <th class="text-right" style="width: 150px;">Nilai Fisik ATR (Rp)</th>
                                <th>Acuan Dokumen DED</th>
                                <th>Acuan Dokumen RAB Fisik</th>
                                <?php if (! empty($can_edit) || ! empty($can_delete)): ?>
                                    <th style="width: 90px;">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sekolahList)): ?>
                                <tr>
                                    <td colspan="<?= (! empty($can_edit) || ! empty($can_delete)) ? 10 : 9; ?>" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Tidak ada data madrasah sasaran yang sesuai dengan filter.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php
                                    $no = 1;
                                    $totUnitMadrasah = 0;
                                    $totRabMadrasah = 0;
                                    foreach ($sekolahList as $s):
                                        $unitSek = (int) ($s['jumlah_aset_unit'] ?? 0);
                                        $totUnitMadrasah += $unitSek;
                                        $totRabMadrasah += (float) ($s['nilai_rab_fisik'] ?? 0);
                                        $sJson = htmlspecialchars(json_encode($s, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-light border">Paket <?= esc($s['no_paket']); ?></span>
                                        </td>
                                        <td>
                                            <strong class="text-dark"><?= esc($s['nama_sekolah']); ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($s['status_sekolah'] === 'Negeri'): ?>
                                                <span class="badge badge-success px-2">Negeri</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary px-2">Swasta</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= esc($s['kabupaten']); ?></td>
                                        <td class="text-right font-weight-bold">
                                            <?php if ($unitSek > 0): ?>
                                                <span class="badge badge-info px-2 py-1" style="font-size: 0.85rem;"><?= number_format($unitSek, 0, ',', '.'); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">0</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            <?php if (!empty($s['nilai_rab_fisik']) && $s['nilai_rab_fisik'] > 0): ?>
                                                Rp <?= number_format($s['nilai_rab_fisik'], 0, ',', '.'); ?>
                                            <?php else: ?>
                                                <span class="text-muted small">Alokasi Paket</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($s['acuan_ded'])): ?>
                                                <span class="badge badge-info px-2 py-1" style="font-size: 0.82rem; font-weight: 500;">
                                                    <i class="fas fa-file-pdf mr-1"></i><?= esc($s['acuan_ded']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-warning px-2 py-1"><i class="fas fa-exclamation-triangle mr-1"></i>Belum Ada DED</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($s['acuan_rab_fisik'])): ?>
                                                <span class="badge badge-primary px-2 py-1" style="font-size: 0.82rem; font-weight: 500;">
                                                    <i class="fas fa-file-excel mr-1"></i><?= esc($s['acuan_rab_fisik']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-light border px-2 py-1 text-muted">
                                                    <i class="fas fa-file-alt mr-1"></i>BoQ Tender Kontrak
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if (! empty($can_edit) || ! empty($can_delete)): ?>
                                            <td class="text-center text-nowrap">
                                                <?php if (! empty($can_edit)): ?>
                                                    <button type="button" class="btn btn-xs btn-outline-primary mr-1" title="Edit Madrasah" onclick='openModalSekolah(<?= $sJson; ?>)'>
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (! empty($can_delete)): ?>
                                                    <button type="button" class="btn btn-xs btn-outline-danger" title="Hapus Madrasah" onclick="confirmDeleteInventaris('<?= site_url('admin/inventaris/sekolah/madrasah/' . (int) $s['id'] . '/hapus'); ?>', 'Hapus madrasah <?= esc($s['nama_sekolah'], 'js'); ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #D9E1F2; font-weight: bold;">
                                    <td colspan="5" class="text-right">TOTAL (<?= count($sekolahList); ?> Madrasah)</td>
                                    <td class="text-right text-primary"><?= number_format($totUnitMadrasah, 0, ',', '.'); ?></td>
                                    <td class="text-right"><?= $totRabMadrasah > 0 ? ('Rp ' . number_format($totRabMadrasah, 0, ',', '.')) : '-'; ?></td>
                                    <td colspan="<?= (! empty($can_edit) || ! empty($can_delete)) ? 3 : 2; ?>"></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <!-- ============================================================== -->
            <!-- TAB: KATALOG MEUBELAIR (ASP) LENGKAP -->
            <!-- ============================================================== -->
            <?php elseif ($activeTab === 'asp'): ?>
                
                <div class="card bg-light border-0 shadow-sm mb-3" style="border-radius: 8px;">
                    <div class="card-body py-2 px-3">
                        <form method="get" action="<?= site_url('admin/inventaris/sekolah'); ?>">
                            <input type="hidden" name="tab" value="asp">
                            <div class="row align-items-end">
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-cube mr-1"></i> Filter Paket</label>
                                    <select name="paket_id" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Paket</option>
                                        <?php foreach ($allPakets as $p): ?>
                                            <option value="<?= esc($p['id']); ?>" <?= ($filterPaketId == $p['id']) ? 'selected' : ''; ?>>
                                                Paket <?= esc($p['no_paket']); ?> - <?= esc($p['nama_paket']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-tag mr-1"></i> Jenis Barang Meubelair</label>
                                    <select name="barang" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Jenis Meubelair</option>
                                        <?php foreach ($barangOptions as $b): ?>
                                            <option value="<?= esc($b); ?>" <?= ($filterBarang === $b) ? 'selected' : ''; ?>><?= esc($b); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-5 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-search mr-1"></i> Cari Merk / Kode BMN</label>
                                    <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Ketik merk/spesifikasi/kode..." value="<?= esc($keyword); ?>" style="border-radius: 6px;">
                                </div>
                                <div class="col-md-1 col-sm-12 text-right">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive" style="border: 1px solid #e9eef5; border-radius: 8px;">
                    <table class="table table-bordered table-hover w-100 m-0" style="font-size: 0.88rem;">
                        <thead class="thead-light">
                            <tr class="text-center align-middle">
                                <th style="width: 45px;">No</th>
                                <th style="width: 90px;">Paket</th>
                                <th>Uraian Barang BMN</th>
                                <th style="width: 80px;">Tahun</th>
                                <th style="width: 140px;">Jenis BMN</th>
                                <th style="width: 100px;">Kode BMN</th>
                                <th>Merk / Tipe Spesifikasi</th>
                                <th style="width: 65px;">Kondisi</th>
                                <th style="width: 65px;">Satuan</th>
                                <th class="text-right" style="width: 90px;">Volume</th>
                                <th class="text-right" style="width: 130px;">Harga Satuan (Rp)</th>
                                <th class="text-right" style="width: 140px;">Total Nilai (Rp)</th>
                                <?php if (! empty($can_edit) || ! empty($can_delete)): ?>
                                    <th style="width: 90px;">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($aspList)): ?>
                                <tr>
                                    <td colspan="<?= (! empty($can_edit) || ! empty($can_delete)) ? 13 : 12; ?>" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Tidak ada data meubelair yang sesuai dengan filter.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                    $no = 1; 
                                    $totVol = 0; 
                                    $totVal = 0; 
                                    foreach ($aspList as $a): 
                                        $totVol += (int) $a['jumlah'];
                                        $totVal += (float) $a['total_nilai'];
                                        $aJson = htmlspecialchars(json_encode($a, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td class="text-center"><span class="badge badge-light border">Paket <?= esc($a['no_paket']); ?></span></td>
                                        <td><strong><?= esc($a['nama_barang']); ?></strong></td>
                                        <td class="text-center"><?= esc($a['tahun']); ?></td>
                                        <td class="small"><?= esc($a['jenis_bmn']); ?></td>
                                        <td class="text-center font-monospace small"><code><?= esc($a['kode_bmn']); ?></code></td>
                                        <td class="small"><?= esc($a['merk_tipe']); ?></td>
                                        <td class="text-center"><span class="badge badge-success">Baik (<?= esc($a['kondisi_baik']); ?>)</span></td>
                                        <td class="text-center"><?= esc($a['satuan']); ?></td>
                                        <td class="text-right font-weight-bold"><?= number_format($a['jumlah'], 0, ',', '.'); ?></td>
                                        <td class="text-right"><?= number_format($a['harga_satuan'], 0, ',', '.'); ?></td>
                                        <td class="text-right font-weight-bold text-dark"><?= number_format($a['total_nilai'], 0, ',', '.'); ?></td>
                                        <?php if (! empty($can_edit) || ! empty($can_delete)): ?>
                                            <td class="text-center text-nowrap">
                                                <?php if (! empty($can_edit)): ?>
                                                    <button type="button" class="btn btn-xs btn-outline-primary mr-1" title="Edit Barang ASP" onclick='openModalAsp(<?= $aJson; ?>)'>
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (! empty($can_delete)): ?>
                                                    <button type="button" class="btn btn-xs btn-outline-danger" title="Hapus Barang ASP" onclick="confirmDeleteInventaris('<?= site_url('admin/inventaris/sekolah/asp/' . (int) $a['id'] . '/hapus'); ?>', 'Hapus barang ASP <?= esc($a['nama_barang'], 'js'); ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #B4C6E7; font-weight: bold;">
                                    <td colspan="9" class="text-center">TOTAL KESELURUHAN PERALATAN &amp; MESIN (ASP)</td>
                                    <td class="text-right"><?= number_format($totVol, 0, ',', '.'); ?></td>
                                    <td></td>
                                    <td class="text-right text-primary"><?= number_format($totVal, 0, ',', '.'); ?></td>
                                    <?php if (! empty($can_edit) || ! empty($can_delete)): ?>
                                        <td></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <!-- ============================================================== -->
            <!-- TAB: MASTER SEKOLAH BINAAN -->
            <!-- ============================================================== -->
            <?php elseif ($activeTab === 'master'): ?>
                
                <div class="card bg-light border-0 shadow-sm mb-3" style="border-radius: 8px;">
                    <div class="card-body py-2 px-3">
                        <form method="get" action="<?= site_url('admin/inventaris/sekolah'); ?>">
                            <input type="hidden" name="tab" value="master">
                            <div class="row align-items-end">
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-cube mr-1"></i> Paket Proyek</label>
                                    <select name="paket_id" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Paket</option>
                                        <?php foreach ($pakets as $p): ?>
                                            <option value="<?= esc($p['id']); ?>" <?= ($filterPaketId == $p['id']) ? 'selected' : ''; ?>>
                                                <?= esc($p['nama_paket']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-map-marker-alt mr-1"></i> Kabupaten</label>
                                    <select name="kabupaten" class="form-control form-control-sm" style="border-radius: 6px;">
                                        <option value="">Semua Kabupaten</option>
                                        <?php foreach ($kabupatenOptions as $kab): ?>
                                            <option value="<?= esc($kab); ?>" <?= ($filterKabupaten === $kab) ? 'selected' : ''; ?>><?= esc($kab); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-5 col-sm-6 mb-2 mb-md-0">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-search mr-1"></i> Cari Sekolah / NPSN</label>
                                    <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Nama sekolah / NPSN..." value="<?= esc($keyword); ?>" style="border-radius: 6px;">
                                </div>
                                <div class="col-md-1 col-sm-12 text-right">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive" style="border: 1px solid #e9eef5; border-radius: 8px;">
                    <table class="table table-bordered table-hover w-100 m-0" style="font-size: 0.88rem;">
                        <thead class="thead-light">
                            <tr class="text-center align-middle">
                                <th style="width: 45px;">No</th>
                                <th style="width: 110px;">NPSN</th>
                                <th style="width: 110px;">NSM</th>
                                <th>Nama Sekolah / Madrasah</th>
                                <th style="width: 80px;">Jenjang</th>
                                <th style="width: 140px;">Kabupaten / Kota</th>
                                <th style="width: 140px;">Kecamatan</th>
                                <th style="width: 160px;">Paket Proyek</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($masterItems)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Tidak ada data sekolah master yang ditemukan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($masterItems as $m): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td class="text-center font-monospace"><code><?= esc($m['npsn'] ?? '-'); ?></code></td>
                                        <td class="text-center font-monospace"><code><?= esc($m['nsm'] ?? '-'); ?></code></td>
                                        <td><strong><?= esc($m['nama']); ?></strong></td>
                                        <td class="text-center"><span class="badge badge-info"><?= esc($m['jenis'] ?? '-'); ?></span></td>
                                        <td><?= esc($m['kabupaten'] ?? '-'); ?></td>
                                        <td><?= esc($m['kecamatan'] ?? '-'); ?></td>
                                        <td class="small"><?= esc($m['nama_paket'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<!-- ====================================================================== -->
<!-- MODAL 1: TAMBAH / EDIT PAKET PHTC -->
<!-- ====================================================================== -->
<div class="modal fade" id="modalPaket" tabindex="-1" role="dialog" aria-labelledby="modalPaketLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="post" action="<?= site_url('admin/inventaris/sekolah/paket/simpan'); ?>" class="modal-content">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" id="paket_id_input" value="">
            <input type="hidden" name="return_tab" value="<?= esc($activeTab); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalPaketLabel">
                    <i class="fas fa-layer-group mr-2"></i>Tambah Paket PHTC
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">No. Paket <span class="text-danger">*</span></label>
                        <input type="number" min="1" name="no_paket" id="paket_no_paket" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-9 form-group">
                        <label class="small font-weight-bold">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="nama_paket" id="paket_nama_paket" class="form-control form-control-sm" placeholder="Rehabilitasi Dan Renovasi Madrasah PHTC Provinsi Riau ..." required>
                    </div>
                    <div class="col-md-8 form-group">
                        <label class="small font-weight-bold">Wilayah (Kabupaten / Kota)</label>
                        <input type="text" name="wilayah" id="paket_wilayah" class="form-control form-control-sm" placeholder="Kab. Pelalawan, Kab. Inhu, Kota Dumai...">
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Tahun Anggaran</label>
                        <input type="text" name="tahun_anggaran" id="paket_tahun_anggaran" class="form-control form-control-sm" value="2025-2026">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Jenis BMN</label>
                        <input type="text" name="jenis_bmn" id="paket_jenis_bmn" class="form-control form-control-sm" value="Tanah dan Bangunan dalam proses">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Kode BMN</label>
                        <input type="text" name="kode_bmn" id="paket_kode_bmn" class="form-control form-control-sm" value="1010901001">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nilai Kontrak Fisik ATR (Rp)</label>
                        <input type="text" name="nilai_kontrak_fisik" id="paket_nilai_fisik" class="form-control form-control-sm" placeholder="Contoh: 12700000000">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nilai MK / Supervisi (Rp)</label>
                        <input type="text" name="nilai_mk_supervisi" id="paket_nilai_mk" class="form-control form-control-sm" placeholder="Contoh: 591357000">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Penyedia Jasa</label>
                        <input type="text" name="penyedia_jasa" id="paket_penyedia_jasa" class="form-control form-control-sm" placeholder="PT / CV ...">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Status Adendum</label>
                        <input type="text" name="status_adendum" id="paket_status_adendum" class="form-control form-control-sm" value="Kontrak Fisik Definitif">
                    </div>
                    <div class="col-md-12 form-group mb-0">
                        <label class="small font-weight-bold">Acuan RAB Fisik</label>
                        <input type="text" name="acuan_rab_fisik" id="paket_acuan_rab" class="form-control form-control-sm" placeholder="Nama berkas RAB / BoQ...">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Paket</button>
            </div>
        </form>
    </div>
</div>

<!-- ====================================================================== -->
<!-- MODAL 2: TAMBAH / EDIT MADRASAH / SEKOLAH SASARAN -->
<!-- ====================================================================== -->
<div class="modal fade" id="modalSekolah" tabindex="-1" role="dialog" aria-labelledby="modalSekolahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="post" action="<?= site_url('admin/inventaris/sekolah/madrasah/simpan'); ?>" class="modal-content">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" id="sek_id_input" value="">
            <input type="hidden" name="return_tab" value="<?= esc($activeTab); ?>">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold" id="modalSekolahLabel">
                    <i class="fas fa-school mr-2"></i>Tambah Madrasah / Sekolah Sasaran
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Paket PHTC <span class="text-danger">*</span></label>
                        <select name="paket_id" id="sek_paket_id" class="form-control form-control-sm" required>
                            <option value="">-- Pilih Paket --</option>
                            <?php foreach ($allPakets as $p): ?>
                                <option value="<?= (int) $p['id']; ?>">Paket <?= esc($p['no_paket']); ?> - <?= esc($p['nama_paket']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nama Madrasah / Sekolah <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sekolah" id="sek_nama_sekolah" class="form-control form-control-sm" placeholder="Contoh: MAS Madinatun Najah" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Status Sekolah <span class="text-danger">*</span></label>
                        <select name="status_sekolah" id="sek_status_sekolah" class="form-control form-control-sm">
                            <option value="Swasta">Swasta</option>
                            <option value="Negeri">Negeri</option>
                        </select>
                    </div>
                    <div class="col-md-8 form-group">
                        <label class="small font-weight-bold">Kabupaten / Kota</label>
                        <input type="text" name="kabupaten" id="sek_kabupaten" class="form-control form-control-sm" placeholder="Contoh: Kab. Indragiri Hulu">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold text-primary">Jumlah Unit Aset / ASP per Sekolah</label>
                        <input type="number" min="0" name="jumlah_aset_unit" id="sek_jumlah_aset_unit" class="form-control form-control-sm" value="0" placeholder="Contoh: 427">
                        <small class="text-muted">Angka alokasi jumlah unit meubelair / aset BMN untuk sekolah ini.</small>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nilai RAB Fisik ATR (Rp)</label>
                        <input type="text" name="nilai_rab_fisik" id="sek_nilai_rab_fisik" class="form-control form-control-sm" value="0" placeholder="Opsional (0 = Alokasi Paket)">
                    </div>
                    <div class="col-md-6 form-group mb-0">
                        <label class="small font-weight-bold">Acuan Dokumen DED</label>
                        <input type="text" name="acuan_ded" id="sek_acuan_ded" class="form-control form-control-sm" placeholder="Contoh: DED+MAS+MADINATUN+NAJAH">
                    </div>
                    <div class="col-md-6 form-group mb-0">
                        <label class="small font-weight-bold">Acuan Dokumen RAB Fisik</label>
                        <input type="text" name="acuan_rab_fisik" id="sek_acuan_rab_fisik" class="form-control form-control-sm" placeholder="Opsional">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info btn-sm font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Madrasah</button>
            </div>
        </form>
    </div>
</div>

<!-- ====================================================================== -->
<!-- MODAL 3: TAMBAH / EDIT BARANG ASP (PERALATAN & MESIN / MEUBELAIR) -->
<!-- ====================================================================== -->
<div class="modal fade" id="modalAsp" tabindex="-1" role="dialog" aria-labelledby="modalAspLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="post" action="<?= site_url('admin/inventaris/sekolah/asp/simpan'); ?>" class="modal-content">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" id="asp_id_input" value="">
            <input type="hidden" name="return_tab" value="<?= esc($activeTab); ?>">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title font-weight-bold" id="modalAspLabel">
                    <i class="fas fa-chair mr-2"></i>Tambah Barang Peralatan &amp; Mesin (ASP)
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Paket PHTC <span class="text-danger">*</span></label>
                        <select name="paket_id" id="asp_paket_id" class="form-control form-control-sm" required>
                            <option value="">-- Pilih Paket --</option>
                            <?php foreach ($allPakets as $p): ?>
                                <option value="<?= (int) $p['id']; ?>">Paket <?= esc($p['no_paket']); ?> - <?= esc($p['nama_paket']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">No. Urut</label>
                        <input type="number" min="1" name="no_urut" id="asp_no_urut" class="form-control form-control-sm" placeholder="Auto">
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Tahun</label>
                        <input type="text" name="tahun" id="asp_tahun" class="form-control form-control-sm" value="2026">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nama / Uraian Barang BMN <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" id="asp_nama_barang" class="form-control form-control-sm" placeholder="Contoh: Meja Siswa (Tipe B)" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">Jenis BMN</label>
                        <input type="text" name="jenis_bmn" id="asp_jenis_bmn" class="form-control form-control-sm" placeholder="Meja Besi/Metal">
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">Kode BMN</label>
                        <input type="text" name="kode_bmn" id="asp_kode_bmn" class="form-control form-control-sm" placeholder="3050201002">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Merk / Tipe Spesifikasi</label>
                        <input type="text" name="merk_tipe" id="asp_merk_tipe" class="form-control form-control-sm" placeholder="Contoh: YOOM - MEJA SISWA MS 24">
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">Kondisi Baik</label>
                        <input type="number" min="0" name="kondisi_baik" id="asp_kondisi_baik" class="form-control form-control-sm" value="1">
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">Satuan</label>
                        <input type="text" name="satuan" id="asp_satuan" class="form-control form-control-sm" value="Unit">
                    </div>
                    <div class="col-md-4 form-group mb-0">
                        <label class="small font-weight-bold">Volume / Jumlah <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="jumlah" id="asp_jumlah" class="form-control form-control-sm" value="0" oninput="hitungTotalAsp()">
                    </div>
                    <div class="col-md-4 form-group mb-0">
                        <label class="small font-weight-bold">Harga Satuan (Rp)</label>
                        <input type="text" name="harga_satuan" id="asp_harga_satuan" class="form-control form-control-sm" value="0" oninput="hitungTotalAsp()">
                    </div>
                    <div class="col-md-4 form-group mb-0">
                        <label class="small font-weight-bold">Total Nilai (Rp)</label>
                        <input type="text" name="total_nilai" id="asp_total_nilai" class="form-control form-control-sm font-weight-bold" value="0">
                        <small class="text-muted">Otomatis = Volume &times; Harga Satuan</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning btn-sm font-weight-bold text-dark"><i class="fas fa-save mr-1"></i> Simpan Barang ASP</button>
            </div>
        </form>
    </div>
</div>

<!-- Form Tersembunyi untuk Hapus Data -->
<form method="post" id="formDeleteInventaris" action="" style="display:none;">
    <?= csrf_field(); ?>
    <input type="hidden" name="return_tab" value="<?= esc($activeTab); ?>">
</form>

<script>
function openModalPaket(data) {
    if (data && data.id) {
        $('#modalPaketLabel').html('<i class="fas fa-edit mr-2"></i>Edit Paket PHTC');
        $('#paket_id_input').val(data.id);
        $('#paket_no_paket').val(data.no_paket || '');
        $('#paket_nama_paket').val(data.nama_paket || '');
        $('#paket_wilayah').val(data.wilayah || '');
        $('#paket_tahun_anggaran').val(data.tahun_anggaran || '2025-2026');
        $('#paket_jenis_bmn').val(data.jenis_bmn || 'Tanah dan Bangunan dalam proses');
        $('#paket_kode_bmn').val(data.kode_bmn || '1010901001');
        $('#paket_nilai_fisik').val(Math.round(parseFloat(data.nilai_kontrak_fisik || 0)));
        $('#paket_nilai_mk').val(Math.round(parseFloat(data.nilai_mk_supervisi || 0)));
        $('#paket_penyedia_jasa').val(data.penyedia_jasa || '');
        $('#paket_status_adendum').val(data.status_adendum || 'Kontrak Fisik Definitif');
        $('#paket_acuan_rab').val(data.acuan_rab_fisik || '');
    } else {
        $('#modalPaketLabel').html('<i class="fas fa-layer-group mr-2"></i>Tambah Paket PHTC');
        $('#paket_id_input').val('');
        $('#paket_no_paket').val(<?= count($allPakets) + 1; ?>);
        $('#paket_nama_paket').val('');
        $('#paket_wilayah').val('');
        $('#paket_tahun_anggaran').val('2025-2026');
        $('#paket_jenis_bmn').val('Tanah dan Bangunan dalam proses');
        $('#paket_kode_bmn').val('1010901001');
        $('#paket_nilai_fisik').val('0');
        $('#paket_nilai_mk').val('0');
        $('#paket_penyedia_jasa').val('');
        $('#paket_status_adendum').val('Kontrak Fisik Definitif');
        $('#paket_acuan_rab').val('');
    }
    $('#modalPaket').modal('show');
}

function openModalSekolah(data, defaultPaketId) {
    if (data && data.id) {
        $('#modalSekolahLabel').html('<i class="fas fa-edit mr-2"></i>Edit Madrasah / Sekolah');
        $('#sek_id_input').val(data.id);
        $('#sek_paket_id').val(data.paket_id || '');
        $('#sek_nama_sekolah').val(data.nama_sekolah || '');
        $('#sek_status_sekolah').val(data.status_sekolah || 'Swasta');
        $('#sek_kabupaten').val(data.kabupaten || '');
        $('#sek_jumlah_aset_unit').val(parseInt(data.jumlah_aset_unit || 0, 10));
        $('#sek_nilai_rab_fisik').val(Math.round(parseFloat(data.nilai_rab_fisik || 0)));
        $('#sek_acuan_ded').val(data.acuan_ded || '');
        $('#sek_acuan_rab_fisik').val(data.acuan_rab_fisik || '');
    } else {
        $('#modalSekolahLabel').html('<i class="fas fa-school mr-2"></i>Tambah Madrasah / Sekolah Sasaran');
        $('#sek_id_input').val('');
        $('#sek_paket_id').val(defaultPaketId || '');
        $('#sek_nama_sekolah').val('');
        $('#sek_status_sekolah').val('Swasta');
        $('#sek_kabupaten').val('');
        $('#sek_jumlah_aset_unit').val('0');
        $('#sek_nilai_rab_fisik').val('0');
        $('#sek_acuan_ded').val('');
        $('#sek_acuan_rab_fisik').val('');
    }
    $('#modalSekolah').modal('show');
}

function openModalAsp(data, defaultPaketId) {
    if (data && data.id) {
        $('#modalAspLabel').html('<i class="fas fa-edit mr-2"></i>Edit Barang Peralatan &amp; Mesin (ASP)');
        $('#asp_id_input').val(data.id);
        $('#asp_paket_id').val(data.paket_id || '');
        $('#asp_no_urut').val(data.no_urut || '');
        $('#asp_tahun').val(data.tahun || '2026');
        $('#asp_nama_barang').val(data.nama_barang || '');
        $('#asp_jenis_bmn').val(data.jenis_bmn || '');
        $('#asp_kode_bmn').val(data.kode_bmn || '');
        $('#asp_merk_tipe').val(data.merk_tipe || '');
        $('#asp_kondisi_baik').val(data.kondisi_baik || 1);
        $('#asp_satuan').val(data.satuan || 'Unit');
        $('#asp_jumlah').val(parseInt(data.jumlah || 0, 10));
        $('#asp_harga_satuan').val(Math.round(parseFloat(data.harga_satuan || 0)));
        $('#asp_total_nilai').val(Math.round(parseFloat(data.total_nilai || 0)));
    } else {
        $('#modalAspLabel').html('<i class="fas fa-chair mr-2"></i>Tambah Barang Peralatan &amp; Mesin (ASP)');
        $('#asp_id_input').val('');
        $('#asp_paket_id').val(defaultPaketId || '');
        $('#asp_no_urut').val('');
        $('#asp_tahun').val('2026');
        $('#asp_nama_barang').val('');
        $('#asp_jenis_bmn').val('');
        $('#asp_kode_bmn').val('');
        $('#asp_merk_tipe').val('');
        $('#asp_kondisi_baik').val('1');
        $('#asp_satuan').val('Unit');
        $('#asp_jumlah').val('0');
        $('#asp_harga_satuan').val('0');
        $('#asp_total_nilai').val('0');
    }
    $('#modalAsp').modal('show');
}

function hitungTotalAsp() {
    var vol = parseFloat(String($('#asp_jumlah').val() || '0').replace(/[^0-9.]/g, '')) || 0;
    var harga = parseFloat(String($('#asp_harga_satuan').val() || '0').replace(/[^0-9.]/g, '')) || 0;
    $('#asp_total_nilai').val(Math.round(vol * harga));
}

function confirmDeleteInventaris(url, message) {
    if (confirm(message || 'Yakin ingin menghapus data ini?')) {
        var form = document.getElementById('formDeleteInventaris');
        form.action = url;
        form.submit();
    }
}
</script>
<?= $this->endSection(); ?>
