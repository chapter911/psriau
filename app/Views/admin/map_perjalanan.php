<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= esc(media_url('assets/leaflet/leaflet.css')); ?>">
<style>
    .itinerary-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .itinerary-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }
    #mapItinerary {
        width: 100%;
        height: 74vh;
        min-height: 540px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
    }
    .custom-div-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #fff;
        font-weight: bold;
        font-size: 11px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.35);
        border: 2px solid #fff;
    }
    .basecamp-icon {
        background: #dc2626;
        border: 2px solid #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        box-shadow: 0 0 12px rgba(220,38,38,0.7);
    }
    .hub-icon {
        background: #0284c7;
        border: 2px solid #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        box-shadow: 0 2px 8px rgba(2,132,199,0.5);
    }
    .transport-pill-icon {
        background: #ffffff;
        border: 1.5px solid #0f172a;
        border-radius: 20px;
        padding: 2px 7px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 3px 8px rgba(0,0,0,0.25);
        white-space: nowrap;
        pointer-events: auto;
        cursor: pointer;
    }
    .transport-pill-icon i {
        font-size: 12px;
    }
    .transport-pill-car {
        color: #1e40af;
        border-color: #1e40af;
    }
    .transport-pill-ship {
        color: #c2410c;
        border-color: #c2410c;
        background: #fff7ed;
    }
    .transport-pill-boat {
        color: #0e7490;
        border-color: #0e7490;
        background: #ecfeff;
    }
    .timeline-item {
        cursor: pointer;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
        padding: 8px 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .timeline-item:hover {
        background-color: #f8fafc;
        border-left-color: #3b82f6;
    }
    .timeline-item.active {
        background-color: #eff6ff;
        border-left-color: #1d4ed8;
    }
    .legend-indicator {
        display: inline-block;
        width: 22px;
        height: 4px;
        margin-right: 6px;
        vertical-align: middle;
        border-radius: 2px;
    }
    .rab-edit-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px 6px 12px;
        margin-bottom: 10px;
    }
    .rab-edit-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #modalEditPekanRab .select2-container--open,
    #modalEditGlobalRab .select2-container--open {
        z-index: 1090 !important;
    }
    #modalEditPekanRab .select2-dropdown,
    #modalEditGlobalRab .select2-dropdown {
        z-index: 1095 !important;
        background: #ffffff !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.18);
    }
</style>

<div class="content-header pt-2 pb-1 px-2">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
            <div>
                <p class="text-muted small m-0" id="subtitleJadwal">
                    <i class="fas fa-route text-primary mr-1"></i> Rute Spasial (OSRM), Koridor RORO/Speedboat &amp; RAB Perjalanan Dinas &mdash; Mulai 14 Des 2026 dari Indragiri Hilir (Akhir Tahun Tetap Kerja)
                </p>
            </div>
            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                <a href="<?= site_url('admin/map'); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-school mr-1"></i> Sebaran Sekolah
                </a>
                <div class="btn-group btn-group-sm" role="group" aria-label="Orientasi Export">
                    <button type="button" class="btn btn-dark active js-orient-btn" data-orientation="landscape" title="Export Landscape A4">
                        <i class="fas fa-arrows-alt-h mr-1"></i> Landscape
                    </button>
                    <button type="button" class="btn btn-outline-dark js-orient-btn" data-orientation="portrait" title="Export Portrait A4">
                        <i class="fas fa-arrows-alt-v mr-1"></i> Portrait
                    </button>
                </div>
                <button type="button" class="btn btn-primary btn-sm js-preview-export" title="Lihat Preview Dokumen Sebelum Unduh">
                    <i class="fas fa-eye mr-1"></i> Preview
                </button>
                <a href="<?= site_url('admin/dashboard/map-perjalanan-export-excel?orientation=landscape'); ?>" class="btn btn-success btn-sm js-export-excel">
                    <i class="fas fa-file-excel mr-1"></i> Excel
                </a>
                <a href="<?= site_url('admin/dashboard/map-perjalanan-export-pdf?orientation=landscape'); ?>" class="btn btn-danger btn-sm js-export-pdf">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content pb-4">
    <div class="container-fluid">
        <!-- Metric Cards -->
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="info-box bg-light elevation-1">
                    <span class="info-box-icon bg-info"><i class="fas fa-calendar-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">Durasi Pelaksanaan</span>
                        <span class="info-box-number" style="font-size: 1.05rem;" id="metricDurasi">8 Pekan Dinas</span>
                        <small class="text-success font-weight-bold" id="metricPeriode">14 Des 2026 – 04 Feb 2027</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box bg-light elevation-1">
                    <span class="info-box-icon bg-primary"><i class="fas fa-school"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">Sekolah Sasaran</span>
                        <span class="info-box-number" style="font-size: 1.05rem;" id="metricSekolah">30 Sekolah</span>
                        <small class="text-muted">PHTC Riau 2, 5, 6, 7, 8</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box bg-light elevation-1">
                    <span class="info-box-icon bg-success"><i class="fas fa-boxes"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">Estimasi Aset BMN</span>
                        <span class="info-box-number" style="font-size: 1.05rem;" id="metricAset">11.479 Aset</span>
                        <small class="text-muted">Target Labelisasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box bg-light elevation-1">
                    <span class="info-box-icon bg-warning text-white"><i class="fas fa-calculator"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">Estimasi Total RAB</span>
                        <span class="info-box-number" style="font-size: 1.05rem;" id="metricRabTotal">Rp 95.108.000</span>
                        <small class="text-primary font-weight-bold" id="metricRabMeta">4 Tim Inti • 2 Org/Kamar</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Kontrol Peta -->
        <div class="card itinerary-card mb-3">
            <div class="card-body py-2 px-3">
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small text-muted font-weight-bold mb-1">Filter Bulan:</label>
                        <select id="selectBulan" class="form-control form-control-sm">
                            <option value="all">Semua Bulan (Des 2026 – Feb 2027)</option>
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-5 mb-2 mb-lg-0">
                        <label class="small text-muted font-weight-bold mb-1">Filter Pekan / Koridor:</label>
                        <select id="selectPekan" class="form-control form-control-sm">
                            <option value="all">Tampilkan Semua Pekan (1 s/d 8)</option>
                        </select>
                    </div>
                    <div class="col-lg-5 col-md-12 d-flex align-items-center justify-content-lg-end flex-wrap pt-1" style="gap: 10px;">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="toggleRoadRouting" checked>
                            <label class="custom-control-label small font-weight-bold text-dark" for="toggleRoadRouting">
                                <i class="fas fa-road text-secondary mr-1"></i> Garis Jalan
                            </label>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="toggleTransportBadges" checked>
                            <label class="custom-control-label small" for="toggleTransportBadges">
                                <i class="fas fa-car-side text-primary mr-1"></i> Moda
                            </label>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="toggleHubs" checked>
                            <label class="custom-control-label small" for="toggleHubs">
                                <i class="fas fa-anchor text-info mr-1"></i> Pelabuhan
                            </label>
                        </div>
                        <button id="btnResetView" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map & Itinerary List Container -->
        <div class="row">
            <div class="col-lg-8 mb-3">
                <div class="card itinerary-card h-100">
                    <div class="card-body p-2 position-relative">
                        <div id="mapItinerary"></div>

                        <!-- Mini Floating Legend -->
                        <div class="p-2 border rounded bg-white mt-2 small d-flex flex-wrap align-items-center justify-content-between">
                            <div>
                                <span class="font-weight-bold mr-2 text-dark"><i class="fas fa-info-circle text-primary mr-1"></i> Legenda Moda Transportasi:</span>
                                <span class="mr-3">
                                    <span class="legend-indicator" style="background: #1e40af;"></span>
                                    <i class="fas fa-car-side text-primary mr-1"></i> <strong>Jalur Darat / Tol</strong> (Kendaraan Sewa)
                                </span>
                                <span class="mr-3">
                                    <span class="legend-indicator" style="background: #c2410c; border-top: 2px dashed #c2410c; height: 0;"></span>
                                    <i class="fas fa-ship text-warning mr-1"></i> <strong>Kapal RORO KMP</strong> (Kendaraan Masuk Kapal)
                                </span>
                                <span class="mr-3">
                                    <span class="legend-indicator" style="background: #0e7490; border-top: 2px dotted #0e7490; height: 0;"></span>
                                    <i class="fas fa-water text-info mr-1"></i> <strong>Speedboat</strong> (Penyeberangan Perairan)
                                </span>
                            </div>
                            <div class="text-muted">
                                <span class="mr-2"><i class="fas fa-building text-danger mr-1"></i> Basecamp Pekanbaru</span>
                                <span><i class="fas fa-anchor text-info mr-1"></i> Pelabuhan Transit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Rincian Itinerary -->
            <div class="col-lg-4 mb-3">
                <div class="card itinerary-card h-100">
                    <div class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-list-ol mr-1 text-primary"></i> Rincian Tim &amp; Kunjungan</h6>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <button type="button" class="btn btn-success btn-xs font-weight-bold js-open-add-trip" title="Tambah Tim / Kunjungan Baru">
                                <i class="fas fa-plus mr-1"></i> Tambah Tim
                            </button>
                            <span id="badgeCount" class="badge badge-primary">0 Titik</span>
                        </div>
                    </div>
                    <div class="card-body p-0" style="max-height: 70vh; overflow-y: auto;" id="timelineContainer">
                        <div class="p-3 text-center text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data rute &amp; jalan...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Ringkasan & Rincian RAB Perjalanan Dinas -->
        <div class="card itinerary-card mt-2" id="rabSectionCard">
            <div class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h6 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-file-invoice-dollar text-success mr-1"></i> Rencana Anggaran Biaya (RAB) Perjalanan Dinas Labelisasi BMN
                    </h6>
                    <small class="text-muted" id="rabParamInfo">Memuat parameter SBM Provinsi Riau...</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex align-items-center flex-wrap" style="gap: 6px;">
                    <button type="button" class="btn btn-success btn-sm font-weight-bold js-open-add-trip" id="btnAddTrip" title="Buat Tim / Kunjungan Baru (Bisa Paralel)">
                        <i class="fas fa-plus mr-1"></i> Tambah Tim
                    </button>
                    <button type="button" class="btn btn-warning btn-sm font-weight-bold" id="btnOpenGlobalRabModal" title="Edit Tarif SBM, Periode Global & Tim Default">
                        <i class="fas fa-sliders-h mr-1"></i> Pengaturan RAB
                    </button>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Orientasi Export RAB">
                        <button type="button" class="btn btn-dark active js-orient-btn" data-orientation="landscape" title="Export Landscape A4">
                            <i class="fas fa-arrows-alt-h mr-1"></i> Landscape
                        </button>
                        <button type="button" class="btn btn-outline-dark js-orient-btn" data-orientation="portrait" title="Export Portrait A4">
                            <i class="fas fa-arrows-alt-v mr-1"></i> Portrait
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm js-preview-export" title="Lihat Preview Dokumen Sebelum Unduh">
                        <i class="fas fa-eye mr-1"></i> Preview
                    </button>
                    <a href="<?= site_url('admin/dashboard/map-perjalanan-export-excel?orientation=landscape'); ?>" class="btn btn-outline-success btn-sm js-export-excel">
                        <i class="fas fa-file-excel mr-1"></i> Unduh Excel (1 File)
                    </a>
                    <a href="<?= site_url('admin/dashboard/map-perjalanan-export-pdf?orientation=landscape'); ?>" class="btn btn-outline-danger btn-sm js-export-pdf">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh PDF (1 File)
                    </a>
                </div>
            </div>
            <div class="card-body p-3">
                <div class="alert alert-light border small mb-2 py-2 px-3" id="rabCatatanJadwal">
                    <i class="fas fa-info-circle text-info mr-1"></i> Memuat catatan jadwal...
                </div>

                <!-- Peringatan Kelengkapan Sekolah & Bentrok Personil Antar Tim -->
                <div id="scheduleAlertsBox" class="alert alert-warning border small mb-3 py-2 px-3 d-none"></div>

                <!-- 4 Ringkasan Komponen RAB -->
                <div class="row mb-3">
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-2 border rounded bg-light h-100">
                            <div class="small text-muted">Uang Harian (SBM Riau)</div>
                            <div class="font-weight-bold text-dark" style="font-size: 1.05rem;" id="rabCardHarian">Rp 0</div>
                            <div class="small text-muted" id="rabCardHarianSub">-</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-2 border rounded bg-light h-100">
                            <div class="small text-muted">Penginapan (2 Org / 1 Kamar)</div>
                            <div class="font-weight-bold text-dark" style="font-size: 1.05rem;" id="rabCardPenginapan">Rp 0</div>
                            <div class="small text-muted" id="rabCardPenginapanSub">-</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-2 border rounded bg-light h-100">
                            <div class="small text-muted">Transport, Sewa &amp; Travel</div>
                            <div class="font-weight-bold text-dark" style="font-size: 1.05rem;" id="rabCardTransport">Rp 0</div>
                            <div class="small text-muted" id="rabCardTransportSub">Sewa Kendaraan, Travel, BBM, Tol, Speedboat/RORO</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-2 border rounded h-100" style="background: #ecfdf5; border-color: #10b981 !important;">
                            <div class="small text-success font-weight-bold">Total Estimasi RAB</div>
                            <div class="font-weight-bold text-success" style="font-size: 1.15rem;" id="rabCardGrandTotal">Rp 0</div>
                            <div class="small text-muted" id="rabCardGrandSub">Seluruh Tim Terpilih</div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Rincian RAB per Tim -->
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 12px;">
                        <thead class="thead-light">
                            <tr>
                                <th style="min-width: 185px;">Tim, Wilayah &amp; Anggota</th>
                                <th style="min-width: 110px;">Periode</th>
                                <th class="text-center" style="width: 75px;">Hari / Malam</th>
                                <th class="text-right" style="min-width: 100px;">Uang Harian</th>
                                <th class="text-right" style="min-width: 100px;">Penginapan</th>
                                <th class="text-right" style="min-width: 105px;">Sewa / Travel</th>
                                <th class="text-right" style="min-width: 90px;">BBM &amp; Tol</th>
                                <th class="text-right" style="min-width: 105px;">Speedboat / RORO</th>
                                <th class="text-right" style="min-width: 110px;">Subtotal RAB</th>
                                <th style="min-width: 200px;">Rincian Transportasi &amp; Logistik</th>
                                <th class="text-center" style="width: 96px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="rabTableBody">
                            <tr><td colspan="11" class="text-center text-muted py-3">Memuat rincian RAB...</td></tr>
                        </tbody>
                        <tfoot id="rabTableFoot" class="font-weight-bold" style="background: #f8fafc;">
                        </tfoot>
                    </table>
                </div>

                <!-- Info Kelanjutan Pelaksanaan (otomatis tampil saat filter bulan/pekan) -->
                <div id="rabKelanjutanBox" class="alert alert-warning border small mt-3 mb-0 py-2 px-3 d-none"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Export (Pilih Bulan/Periode + PDF Inline + Switch Landscape/Portrait + Unduh Excel/PDF) -->
<div class="modal fade" id="modalPreviewExport" tabindex="-1" role="dialog" aria-labelledby="modalPreviewExportLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 94vw;">
        <div class="modal-content">
            <div class="modal-header py-2 px-3 bg-light d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                    <h6 class="modal-title font-weight-bold text-dark m-0" id="modalPreviewExportLabel">
                        <i class="fas fa-eye text-primary mr-1"></i> Preview &amp; Export
                    </h6>
                    <div class="btn-group btn-group-sm" role="group" id="previewBulanBtnGroup" aria-label="Pilih Bulan Export">
                        <button type="button" class="btn btn-primary active js-preview-bulan-btn" data-bulan="all">Semua</button>
                    </div>
                    <span class="badge badge-info" id="previewFilterBadge">Semua Pekan</span>
                </div>
                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Orientasi Preview">
                        <button type="button" class="btn btn-dark active js-orient-btn" data-orientation="landscape">
                            <i class="fas fa-arrows-alt-h mr-1"></i> Landscape
                        </button>
                        <button type="button" class="btn btn-outline-dark js-orient-btn" data-orientation="portrait">
                            <i class="fas fa-arrows-alt-v mr-1"></i> Portrait
                        </button>
                    </div>
                    <a href="<?= site_url('admin/dashboard/map-perjalanan-export-excel?orientation=landscape'); ?>" class="btn btn-success btn-sm js-export-excel">
                        <i class="fas fa-file-excel mr-1"></i> Unduh Excel
                    </a>
                    <a href="<?= site_url('admin/dashboard/map-perjalanan-export-pdf?orientation=landscape'); ?>" class="btn btn-danger btn-sm js-export-pdf">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                    </a>
                    <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-0 position-relative" style="height: 80vh; background: #525659;">
                <div id="previewLoadingOverlay" class="position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="top: 0; left: 0; background: rgba(15, 23, 42, 0.75); z-index: 5;">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                    <div class="small">Menyiapkan preview PDF...</div>
                </div>
                <iframe id="iframePreviewPdf" title="Preview PDF Jadwal dan RAB" style="width: 100%; height: 100%; border: 0; display: block;"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Tim & Rincian RAB -->
<div class="modal fade" id="modalEditPekanRab" tabindex="-1" role="dialog" aria-labelledby="modalEditPekanRabLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 980px;">
        <div class="modal-content">
            <form id="formEditPekanRab">
                <div class="modal-header py-2 px-3 bg-light">
                    <h6 class="modal-title font-weight-bold text-dark" id="modalEditPekanRabLabel">
                        <i class="fas fa-users text-primary mr-1"></i> Edit Tim &amp; Rincian RAB
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" name="mode" value="trip_save">
                    <input type="hidden" name="trip_id" id="editTripId" value="">
                    <input type="hidden" name="pekan_id" id="editPekanId" value="">
                    <input type="hidden" name="orig_id" id="editPekanOrigId" value="">
                    <input type="hidden" name="has_transport_items" value="1">

                    <div class="rab-edit-section">
                        <div class="rab-edit-section-title">
                            <span><i class="fas fa-users text-primary mr-1"></i> 1. Identitas Tim, Jadwal &amp; Anggota</span>
                            <span class="badge badge-primary" id="editPekanPersonilBadge">4 Personil • 2 Kamar</span>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold mb-1">Nama Tim / Wilayah Kunjungan</label>
                                <input type="text" class="form-control form-control-sm" name="nama_tim" id="editTripNama" placeholder="mis. Tim 1: Indragiri Hilir / Mandah" required>
                            </div>
                            <div class="form-group col-md-4 col-8 mb-2">
                                <label class="small font-weight-bold mb-1">Tipe Rute / Moda Peta</label>
                                <select class="form-control form-control-sm no-select2" name="route_type" id="editTripRouteType">
                                    <option value="darat">Jalur Darat (Mobil / Travel)</option>
                                    <option value="inhil">Indragiri Hilir (Darat + Speedboat)</option>
                                    <option value="meranti">Kep. Meranti (Darat + Speedboat + Lokal)</option>
                                    <option value="dumai_rupat">Dumai &amp; Rupat (Tol + Kapal RORO)</option>
                                    <option value="bengkalis">Pulau Bengkalis (Tol + Kapal RORO)</option>
                                </select>
                            </div>
                            <div class="form-group col-md-2 col-4 mb-2">
                                <label class="small font-weight-bold mb-1">Warna Peta</label>
                                <input type="color" class="form-control form-control-sm p-1" name="color" id="editTripColor" value="#1E88E5" style="height: 31px;">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-2 col-6 mb-2">
                                <label class="small font-weight-bold mb-1">Tanggal Mulai</label>
                                <input type="date" class="form-control form-control-sm" name="tgl_mulai" id="editTripTglMulai" required>
                            </div>
                            <div class="form-group col-md-2 col-6 mb-2">
                                <label class="small font-weight-bold mb-1">Tanggal Selesai</label>
                                <input type="date" class="form-control form-control-sm" name="tgl_selesai" id="editTripTglSelesai" required>
                            </div>
                            <div class="form-group col-md-3 col-12 mb-2">
                                <label class="small font-weight-bold mb-1">Label Periode</label>
                                <input type="text" class="form-control form-control-sm" name="periode" id="editPekanPeriode" placeholder="otomatis dari tanggal" required>
                            </div>
                            <div class="form-group col-md-1 col-4 mb-2" style="min-width: 72px;">
                                <label class="small font-weight-bold mb-1">Hari</label>
                                <input type="number" min="0" step="1" class="form-control form-control-sm js-pekan-calc" name="hari_dinas" id="editPekanHari" required>
                            </div>
                            <div class="form-group col-md-2 col-4 mb-2">
                                <label class="small font-weight-bold mb-1">Malam Inap</label>
                                <input type="number" min="0" step="1" class="form-control form-control-sm js-pekan-calc" name="malam_inap" id="editPekanMalam" required>
                            </div>
                            <div class="form-group col-md-2 col-4 mb-2">
                                <label class="small font-weight-bold mb-1" for="editPekanKamar" title="Kosongkan untuk hitung otomatis (2 org/kamar). Isi manual bila membawa pihak luar yang tidak terdaftar.">Jumlah Kamar</label>
                                <input type="number" min="0" step="1" class="form-control form-control-sm js-pekan-calc" name="jumlah_kamar_manual" id="editPekanKamar" placeholder="Otomatis">
                            </div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="small font-weight-bold mb-1" for="editPekanAnggota">Anggota Tim yang Berangkat (Multi-Select — bebas berbeda tiap tim)</label>
                            <select class="form-control form-control-sm no-select2" name="anggota[]" id="editPekanAnggota" multiple></select>
                            <small class="text-muted" style="font-size: 11px;">Pilih pegawai dari daftar (atau ketik nama baru lalu Enter). Uang Harian &amp; Penginapan (2 org/kamar) otomatis menyesuaikan jumlah anggota tim ini. <b>Jumlah Kamar</b> dapat diisi manual (mis. membawa pihak luar yang tidak terdaftar); kosongkan untuk kembali otomatis.</small>
                        </div>
                    </div>

                    <div class="rab-edit-section">
                        <div class="rab-edit-section-title">
                            <span><i class="fas fa-school text-info mr-1"></i> 2. Sekolah Sasaran &amp; Jadwal Kunjungan</span>
                            <span class="badge badge-info" id="editTripSekolahCountBadge">0 Sekolah</span>
                        </div>
                        <div class="form-group mb-2">
                            <select class="form-control form-control-sm no-select2" id="editTripSekolahSelect" multiple></select>
                            <small class="text-muted" style="font-size: 11px;">Pilih satu atau beberapa sekolah yang akan dikunjungi tim ini, lalu atur tanggal kunjungan &amp; status inapnya di tabel bawah.</small>
                        </div>
                        <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                            <table class="table table-sm table-bordered mb-1 bg-white" id="tblEditSekolahJadwal" style="font-size: 12px;">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 36%;">Nama Sekolah / Madrasah</th>
                                        <th style="width: 36%;">Hari &amp; Tanggal Kunjungan</th>
                                        <th style="width: 28%;">Akomodasi / Status Inap</th>
                                    </tr>
                                </thead>
                                <tbody id="editSekolahJadwalBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rab-edit-section">
                        <div class="rab-edit-section-title">
                            <span><i class="fas fa-list-ul text-success mr-1"></i> 3. Rincian Biaya Transportasi &amp; Logistik</span>
                            <button type="button" class="btn btn-success btn-xs" id="btnAddTransportRow">
                                <i class="fas fa-plus mr-1"></i> Tambah Item
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-1 bg-white" id="tblEditTransportItems" style="font-size: 12px;">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 17%;">Kategori</th>
                                        <th style="width: 28%;">Uraian / Keterangan</th>
                                        <th class="text-center" style="width: 10%;">Qty / Org</th>
                                        <th class="text-center" style="width: 10%;">Kali / Hr</th>
                                        <th class="text-right" style="width: 16%;">Harga (Rp)</th>
                                        <th class="text-right" style="width: 14%;">Subtotal</th>
                                        <th class="text-center" style="width: 5%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="editTransportItemsBody"></tbody>
                                <tfoot>
                                    <tr style="background: #f1f5f9;">
                                        <td colspan="5" class="text-right font-weight-bold">Total Transportasi &amp; Logistik</td>
                                        <td class="text-right font-weight-bold text-primary" id="editTransportItemsTotal">Rp 0</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="table-responsive" id="editPekanLivePreview">
                        <table class="table table-sm table-bordered mb-0 bg-white" style="font-size: 12px;">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 30%;">Ringkasan Komponen RAB Tim Ini</th>
                                    <th>Rincian Perhitungan</th>
                                    <th class="text-right" style="width: 24%;">Jumlah (Rp)</th>
                                </tr>
                            </thead>
                            <tbody id="editPekanLiveBreakdown"></tbody>
                            <tfoot>
                                <tr style="background: #ecfdf5;">
                                    <td colspan="2" class="font-weight-bold text-dark text-right">Estimasi Subtotal Tim Ini</td>
                                    <td class="text-right font-weight-bold text-success" style="font-size: 13px;" id="editPekanLiveTotal">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-danger btn-sm d-none" id="btnDeleteTrip">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus Tim Ini
                    </button>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-outline-secondary btn-sm mr-1" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnSavePekanRab">
                            <i class="fas fa-save mr-1"></i> Simpan Tim &amp; RAB
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pengaturan Global RAB (Tarif SBM, Personil, Kamar, Tarif Sewa Kendaraan) -->
<div class="modal fade" id="modalEditGlobalRab" tabindex="-1" role="dialog" aria-labelledby="modalEditGlobalRabLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formEditGlobalRab">
                <div class="modal-header py-2 px-3 bg-light">
                    <h6 class="modal-title font-weight-bold text-dark" id="modalEditGlobalRabLabel">
                        <i class="fas fa-sliders-h text-warning mr-1"></i> Pengaturan Global RAB &amp; Standar Tarif
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" name="mode" value="global">

                    <div class="form-row">
                        <div class="form-group col-md-3 col-6">
                            <label class="small font-weight-bold mb-1">Jumlah Personil</label>
                            <input type="number" min="1" step="1" class="form-control form-control-sm" name="jumlah_personil" id="editGlobalPersonil" required>
                        </div>
                        <div class="form-group col-md-3 col-6">
                            <label class="small font-weight-bold mb-1">Jumlah Kamar / Malam</label>
                            <input type="number" min="1" step="1" class="form-control form-control-sm" name="jumlah_kamar" id="editGlobalKamar" required>
                            <small class="text-muted">Mis. 4 org = 2 kamar</small>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold mb-1">Tarif Sewa Kendaraan / Hari (Rp)</label>
                            <input type="number" min="0" step="1" class="form-control form-control-sm" name="tarif_sewa_kendaraan" id="editGlobalSewa" placeholder="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold mb-1">Uang Harian / OH (Rp)</label>
                            <input type="number" min="0" step="1" class="form-control form-control-sm" name="tarif_harian" id="editGlobalHarian" placeholder="0">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold mb-1">Penginapan / Kamar / Mlm (Rp)</label>
                            <input type="number" min="0" step="1" class="form-control form-control-sm" name="tarif_penginapan" id="editGlobalPenginapan" placeholder="0">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold mb-1">Transport Lokal / OK (Rp)</label>
                            <input type="number" min="0" step="1" class="form-control form-control-sm" name="tarif_transport_lokal" id="editGlobalLokal" placeholder="0">
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold mb-1" for="editGlobalPeriodeGlobal">Periode Global Pelaksanaan</label>
                        <input type="text" class="form-control form-control-sm" name="periode_global" id="editGlobalPeriodeGlobal" placeholder="mis. 14 Des 2026 – 10 Feb 2027">
                    </div>

                    <div class="form-group mb-0">
                        <label class="small font-weight-bold mb-1" for="editGlobalTim">Daftar Tim Pelaksana Default (Multi-Select)</label>
                        <select class="form-control form-control-sm no-select2" name="tim_inti[]" id="editGlobalTim" multiple></select>
                        <small class="text-muted">Digunakan sebagai tim default semua pekan (dapat disesuaikan per pekan lewat tombol Edit).</small>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-danger btn-sm" id="btnResetRabDefault">
                        <i class="fas fa-history mr-1"></i> Reset ke Default
                    </button>
                    <div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mr-1" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnSaveGlobalRab">
                            <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tukar Jadwal Antar Pekan -->
<div class="modal fade" id="modalSwapPekan" tabindex="-1" role="dialog" aria-labelledby="modalSwapPekanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formSwapPekan">
                <div class="modal-header py-2 px-3 bg-light">
                    <h6 class="modal-title font-weight-bold text-dark" id="modalSwapPekanLabel">
                        <i class="fas fa-exchange-alt text-info mr-1"></i> Tukar Jadwal Antar Pekan
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" name="mode" value="swap">
                    <div class="alert alert-light border small py-2 px-3 mb-3">
                        <i class="fas fa-info-circle text-info mr-1"></i>
                        Pilih dua pekan yang ingin ditukar slot jadwalnya. <strong>Periode, bulan, dan tanggal kunjungan tiap sekolah</strong> akan menyesuaikan hari kerja pada slot baru (tetap melewati Libur Nasional, Cuti Bersama &amp; Sabtu–Minggu), sedangkan <strong>rincian RAB &amp; anggota</strong> ikut berpindah mengikuti wilayahnya.
                    </div>
                    <div class="form-row align-items-center">
                        <div class="form-group col-md-5 mb-2">
                            <label class="small font-weight-bold mb-1" for="swapPekanA">Pekan Pertama</label>
                            <select class="form-control form-control-sm no-select2" name="pekan_a" id="swapPekanA" required></select>
                        </div>
                        <div class="col-md-2 text-center mb-2 pt-md-3">
                            <span class="badge badge-info px-3 py-2" style="font-size: 13px;">
                                <i class="fas fa-exchange-alt"></i>
                            </span>
                        </div>
                        <div class="form-group col-md-5 mb-2">
                            <label class="small font-weight-bold mb-1" for="swapPekanB">Pekan Kedua</label>
                            <select class="form-control form-control-sm no-select2" name="pekan_b" id="swapPekanB" required></select>
                        </div>
                    </div>
                    <div id="swapPreviewBox" class="alert alert-info py-2 px-3 small mb-0 mt-1"></div>
                </div>
                <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-warning btn-sm d-none" id="btnResetSwapOrder">
                        <i class="fas fa-undo mr-1"></i> Kembalikan Urutan Default
                    </button>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-outline-secondary btn-sm mr-1" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info btn-sm font-weight-bold" id="btnSubmitSwapPekan">
                            <i class="fas fa-exchange-alt mr-1"></i> Tukar Jadwal Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= esc(media_url('assets/leaflet/leaflet.js')); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pusat Default Provinsi Riau
    const defaultCenter = [0.90, 101.90];
    const map = L.map('mapItinerary', {
        zoomControl: true
    }).setView(defaultCenter, 8);

    // Layer Basemap OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors | Satker PPS Riau'
    }).addTo(map);

    let basecampMarker = null;
    let markersLayer = L.layerGroup().addTo(map);
    let routesLayer = L.layerGroup().addTo(map);
    let badgesLayer = L.layerGroup().addTo(map);
    let hubsLayer = L.layerGroup().addTo(map);

    let allData = null;
    let currentFilteredBulan = 'all';
    let currentFilteredPekan = 'all';
    let followRoads = true;

    // Cache rute jalan OSRM agar tidak berulang kali request
    const osrmRouteCache = {};

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function getFilteredPekan(pekanList, bulanFilter, pekanFilter) {
        return (pekanList || []).filter(p => {
            if (bulanFilter && bulanFilter !== 'all' && p.bulan !== bulanFilter) {
                return false;
            }
            if (pekanFilter && pekanFilter !== 'all' && String(p.id) !== String(pekanFilter)) {
                return false;
            }
            return true;
        });
    }

    function refreshSelect2(el) {
        if (window.jQuery && window.jQuery(el).hasClass('select2-hidden-accessible')) {
            window.jQuery(el).trigger('change.select2');
        }
    }

    function populatePekanOptions(data, bulanFilter) {
        const selectEl = document.getElementById('selectPekan');
        const list = getFilteredPekan(data.pekan || [], bulanFilter, 'all');
        const totalSekolah = list.reduce((acc, p) => acc + (p.total_sekolah || 0), 0);
        const allLabel = (bulanFilter && bulanFilter !== 'all')
            ? `Semua Tim di Bulan Ini (${list.length} Tim • ${totalSekolah} Sekolah)`
            : `Tampilkan Semua Tim (${list.length} Tim) - ${totalSekolah} Sekolah`;

        selectEl.innerHTML = `<option value="all">${allLabel}</option>`;
        list.forEach(p => {
            const opt = document.createElement('option');
            opt.value = String(p.id);
            opt.textContent = `${p.label} (${p.periode})`;
            selectEl.appendChild(opt);
        });
        selectEl.value = 'all';
        refreshSelect2(selectEl);
    }

    function populateHeaderAndFilter(data) {
        if (data.periode_global) {
            document.getElementById('metricPeriode').innerText = data.periode_global;
        }
        document.getElementById('metricDurasi').innerText = `${data.total_pekan || 0} Tim / Kunjungan`;
        document.getElementById('metricSekolah').innerText = `${data.total_sekolah || 0} Sekolah`;
        document.getElementById('metricAset').innerText = `${Number(data.total_aset || 0).toLocaleString('id-ID')} Aset`;
        if (data.rab_summary) {
            document.getElementById('metricRabTotal').innerText = formatRupiah(data.rab_summary.grand_total);
        }
        if (data.rab_config) {
            document.getElementById('metricRabMeta').innerText = `Default ${data.rab_config.jumlah_personil} Org • 2 Org/Kamar`;
        }

        const selectBulanEl = document.getElementById('selectBulan');
        selectBulanEl.innerHTML = `<option value="all">Semua Bulan (${data.periode_global || 'Des 2026 – Feb 2027'})</option>`;
        (data.bulan_options || []).forEach(b => {
            const countPekan = (data.pekan || []).filter(p => p.bulan === b.kode).length;
            const opt = document.createElement('option');
            opt.value = b.kode;
            opt.textContent = `${b.label} (${countPekan} Tim)`;
            selectBulanEl.appendChild(opt);
        });
        selectBulanEl.value = 'all';
        refreshSelect2(selectBulanEl);

        // Bangun tombol cepat pilih bulan di dalam Modal Preview Export
        const previewBulanGroup = document.getElementById('previewBulanBtnGroup');
        if (previewBulanGroup) {
            previewBulanGroup.innerHTML = '<button type="button" class="btn btn-primary active js-preview-bulan-btn" data-bulan="all">Semua</button>';
            (data.bulan_options || []).forEach(b => {
                const shortLabel = b.label.replace('Desember', 'Des').replace('Januari', 'Jan').replace('Februari', 'Feb');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-outline-primary js-preview-bulan-btn';
                btn.setAttribute('data-bulan', b.kode);
                btn.textContent = shortLabel;
                previewBulanGroup.appendChild(btn);
            });
            previewBulanGroup.querySelectorAll('.js-preview-bulan-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const bVal = this.getAttribute('data-bulan') || 'all';
                    const selBulan = document.getElementById('selectBulan');
                    selBulan.value = bVal;
                    refreshSelect2(selBulan);
                    onBulanChanged(bVal);
                    syncPreviewBulanButtons(bVal);
                    loadPreviewPdf();
                });
            });
        }

        populatePekanOptions(data, 'all');
    }

    function syncPreviewBulanButtons(bulanVal) {
        document.querySelectorAll('.js-preview-bulan-btn').forEach(b => {
            const isActive = (b.getAttribute('data-bulan') === (bulanVal || 'all'));
            b.classList.toggle('btn-primary', isActive);
            b.classList.toggle('active', isActive);
            b.classList.toggle('btn-outline-primary', !isActive);
        });
    }

    // Fetch data rencana perjalanan dari backend
    fetch('<?= site_url("admin/dashboard/map-perjalanan-data"); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'ok') {
                alert('Gagal memuat data perjalanan.');
                return;
            }
            allData = data;
            populateHeaderAndFilter(data);
            renderBasecamp(data.basecamp);
            renderTransitHubs(data.transit_hubs);
            renderAllViews();
        })
        .catch(err => {
            console.error('Error fetching itinerary data:', err);
        });

    function renderBasecamp(bc) {
        if (!bc) return;
        const icon = L.divIcon({
            className: 'basecamp-icon',
            html: '<i class="fas fa-building"></i>',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });

        basecampMarker = L.marker([bc.latitude, bc.longitude], { icon: icon })
            .bindPopup(`
                <div style="min-width: 230px; font-family: inherit;">
                    <div style="font-weight: bold; color: #dc2626; margin-bottom: 4px;">
                        <i class="fas fa-building mr-1"></i> ${bc.nama}
                    </div>
                    <div style="font-size: 11px; color: #555; margin-bottom: 6px;">${bc.lokasi}</div>
                    <span class="badge badge-danger">Homebase Satker PPS Riau</span>
                    <hr style="margin: 6px 0;">
                    <small class="text-muted"><i class="fas fa-car mr-1 text-primary"></i> Titik awal keberangkatan & kepulangan akhir pekan di Pekanbaru.</small>
                </div>
            `);
        basecampMarker.addTo(map);
    }

    function renderTransitHubs(hubs) {
        if (!hubs) return;
        hubsLayer.clearLayers();

        Object.keys(hubs).forEach(key => {
            const h = hubs[key];
            const isRoro = (h.tipe === 'pelabuhan_roro');
            const iconHtml = `<i class="${h.icon}"></i>`;
            const icon = L.divIcon({
                className: 'hub-icon',
                html: iconHtml,
                iconSize: [26, 26],
                iconAnchor: [13, 13]
            });

            const marker = L.marker([h.latitude, h.longitude], { icon: icon })
                .bindPopup(`
                    <div style="min-width: 220px; font-family: inherit;">
                        <span class="badge ${isRoro ? 'badge-warning text-dark' : 'badge-info'} mb-1">
                            <i class="${h.icon} mr-1"></i> ${isRoro ? 'Pelabuhan Kapal RORO' : 'Pelabuhan Speedboat / Muara'}
                        </span>
                        <h6 style="font-weight: bold; margin: 4px 0; color: #0f172a;">${h.nama}</h6>
                        <div style="font-size: 12px; color: #475569; margin-top: 4px;">${h.keterangan}</div>
                    </div>
                `);
            hubsLayer.addLayer(marker);
        });
    }

    // Peta jalur koridor utama & waypoint navigasi air Riau
    const CORRIDORS = {
        pekanbaru_bangkinang: [
            [0.507068, 101.447779],
            [0.4420, 101.3250],
            [0.3700, 101.3100],
            [0.3620, 101.2400],
            [0.3400, 101.0350]
        ],
        pekanbaru_dumai: [
            [0.507068, 101.447779],
            [0.6120, 101.4180], // GT Muara Fajar
            [0.7200, 101.4300], // Minas
            [0.9650, 101.2400], // Kandis
            [1.1800, 101.2600], // Pinggir / Duri Selatan
            [1.3300, 101.2150], // Bathin Solapan
            [1.5200, 101.3700], // GT Bukit Kapur Dumai
            [1.6700, 101.4400]  // Dumai Kota
        ],
        pekanbaru_teluk_kuantan: [
            [0.507068, 101.447779],
            [0.4500, 101.4500], // Marpoyan
            [0.3550, 101.4850], // Simpang Beringin
            [-0.0050, 101.3200], // Lipat Kain
            [-0.2450, 101.3500], // Muara Lembu
            [-0.3973, 101.3491]  // Singingi
        ],
        pekanbaru_rohul: [
            [0.507068, 101.447779],
            [0.4800, 101.3500], // Garuda Sakti
            [0.5500, 101.0700], // Petapahan
            [0.6700, 100.8600], // Suram
            [0.5900, 100.6000], // Tandun
            [0.7100, 100.5250], // Ujung Batu
            [0.8650, 100.3050], // Pasir Pengaraian
            [1.0280, 100.4685]  // Kepenuhan Hulu
        ],
        pekanbaru_buton: [
            [0.507068, 101.447779],
            [0.6120, 101.4180],
            [0.6650, 101.6200], // Perawang
            [0.7100, 101.7800], // Km 11 Siak
            [0.7950, 102.0450], // Kota Siak
            [0.9125, 102.2965]  // Pelabuhan Buton
        ],
        pekanbaru_tembilahan: [
            [0.507068, 101.447779],
            [0.4300, 101.5500],
            [0.4000, 101.8600], // Pangkalan Kerinci
            [0.1700, 102.0800], // Sorek
            [-0.4000, 102.3200], // Simpang Japura
            [-0.3700, 102.5400], // Rengat
            [-0.3200, 103.1550]  // Pelabuhan Tembilahan
        ],
        pekanbaru_pakning: [
            [0.507068, 101.447779],
            [0.6120, 101.4180],
            [0.9650, 101.2400], // Tol Kandis
            [1.2800, 101.3600], // Simpang Kulim Duri
            [1.2300, 101.7600], // Siak Kecil
            [1.3000, 102.0500], // Bukit Batu
            [1.3435, 102.1558]  // Pelabuhan Sei Pakning
        ],
        // Waypoint air (nautical waypoints)
        air_dumai_rupat: [
            [1.6854, 101.4289], // Pelabuhan Dumai
            [1.6820, 101.4420], // Perairan Selat Rupat
            [1.6738, 101.4552]  // Pelabuhan Tanjung Kapal
        ],
        air_pakning_bengkalis: [
            [1.3435, 102.1558], // Pelabuhan Sei Pakning
            [1.4050, 102.1220], // Selat Bengkalis tengah
            [1.4746, 102.0864]  // Pelabuhan Air Putih
        ],
        air_buton_selatpanjang: [
            [0.9125, 102.2965], // Pelabuhan Buton
            [0.9350, 102.3900], // Selat Lalang
            [0.9850, 102.5400], // Selat Asam Barat
            [1.0125, 102.7150]  // Pelabuhan Selatpanjang
        ],
        air_selatpanjang_rangsang: [
            [1.0125, 102.7150], // Pelabuhan Selatpanjang
            [1.0280, 102.7180], // Selat Air Hitam
            [1.0450, 102.7200]  // Dermaga Peranggas
        ],
        air_tembilahan_mandah: [
            [-0.3200, 103.1550], // Pelabuhan Tembilahan
            [-0.2400, 103.2600], // Muara Sungai Indragiri
            [-0.1000, 103.4100], // Tanjung Pasir Muara Mandah
            [0.0150, 103.4900]   // Dermaga Khairiah Mandah
        ]
    };

    // Helper: Query OSRM untuk mendapatkan garis jalan raya sebenarnya
    async function getRoadGeometry(start, end) {
        const cacheKey = `${Number(start[0]).toFixed(4)},${Number(start[1]).toFixed(4)}_${Number(end[0]).toFixed(4)},${Number(end[1]).toFixed(4)}`;
        if (osrmRouteCache[cacheKey]) {
            return osrmRouteCache[cacheKey];
        }

        const fallback = [start, end];
        const url = `https://router.project-osrm.org/route/v1/driving/${start[1]},${start[0]};${end[1]},${end[0]}?overview=simplified&geometries=geojson`;

        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 3500);
            const res = await fetch(url, { signal: controller.signal });
            clearTimeout(timeoutId);

            if (res.ok) {
                const data = await res.json();
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const latLngs = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                    osrmRouteCache[cacheKey] = latLngs;
                    return latLngs;
                }
            }
        } catch (e) {
            // Silently fallback without console error
        }

        osrmRouteCache[cacheKey] = fallback;
        return fallback;
    }

    // Konstruksi logistik riil per pekan (pergi, transit antarmoda, kembali)
    function buildPekanLegs(p, allData) {
        const legs = [];
        const basecamp = allData.basecamp;
        const hubs = allData.transit_hubs;
        const schools = p.sekolah || [];
        if (!basecamp || schools.length === 0) return legs;

        const basecampCoord = [basecamp.latitude, basecamp.longitude];
        const routeType = p.route_type || 'darat';

        if (routeType === 'darat') {
            // Jalur Darat Langsung (Kampar, Kampar Kiri & Kuansing, Rokan Hulu)
            let prevCoord = basecampCoord;
            let prevName = basecamp.nama;
            schools.forEach(s => {
                legs.push({
                    fromName: prevName,
                    toName: s.nama,
                    fromCoord: prevCoord,
                    toCoord: [s.latitude, s.longitude],
                    mode: 'mobil',
                    isWater: false
                });
                prevCoord = [s.latitude, s.longitude];
                prevName = s.nama;
            });
            legs.push({
                fromName: prevName,
                toName: basecamp.nama,
                fromCoord: prevCoord,
                toCoord: basecampCoord,
                mode: 'mobil',
                isWater: false
            });
        } else if (routeType === 'dumai_rupat') {
            // Dumai & Pulau Rupat (Tol Permai + RORO KMP)
            const dumaiSchool = schools.find(s => !s.kabupaten.includes('Rupat') && !s.kecamatan.includes('Rupat')) || schools[0];
            const rupatSchool = schools.find(s => s.kabupaten.includes('Rupat') || s.kecamatan.includes('Rupat')) || schools[1] || dumaiSchool;

            // 1. Basecamp -> Sekolah Dumai (Tol Permai)
            legs.push({
                fromName: basecamp.nama,
                toName: dumaiSchool.nama,
                fromCoord: basecampCoord,
                toCoord: [dumaiSchool.latitude, dumaiSchool.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 2. Sekolah Dumai -> Pelabuhan Sri Junjungan Dumai
            legs.push({
                fromName: dumaiSchool.nama,
                toName: hubs.pelabuhan_dumai.nama,
                fromCoord: [dumaiSchool.latitude, dumaiSchool.longitude],
                toCoord: [hubs.pelabuhan_dumai.latitude, hubs.pelabuhan_dumai.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 3. Pelabuhan Dumai -> Pelabuhan Rupat (Kapal RORO KMP Selat Rupat)
            legs.push({
                fromName: hubs.pelabuhan_dumai.nama,
                toName: hubs.pelabuhan_rupat.nama,
                fromCoord: [hubs.pelabuhan_dumai.latitude, hubs.pelabuhan_dumai.longitude],
                toCoord: [hubs.pelabuhan_rupat.latitude, hubs.pelabuhan_rupat.longitude],
                mode: 'roro',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_dumai_rupat
            });
            // 4. Pelabuhan Rupat -> Sekolah Rupat
            legs.push({
                fromName: hubs.pelabuhan_rupat.nama,
                toName: rupatSchool.nama,
                fromCoord: [hubs.pelabuhan_rupat.latitude, hubs.pelabuhan_rupat.longitude],
                toCoord: [rupatSchool.latitude, rupatSchool.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 5. Sekolah Rupat -> Pelabuhan Rupat
            legs.push({
                fromName: rupatSchool.nama,
                toName: hubs.pelabuhan_rupat.nama,
                fromCoord: [rupatSchool.latitude, rupatSchool.longitude],
                toCoord: [hubs.pelabuhan_rupat.latitude, hubs.pelabuhan_rupat.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 6. Pelabuhan Rupat -> Pelabuhan Dumai (Kapal RORO Balik)
            legs.push({
                fromName: hubs.pelabuhan_rupat.nama,
                toName: hubs.pelabuhan_dumai.nama,
                fromCoord: [hubs.pelabuhan_rupat.latitude, hubs.pelabuhan_rupat.longitude],
                toCoord: [hubs.pelabuhan_dumai.latitude, hubs.pelabuhan_dumai.longitude],
                mode: 'roro',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_dumai_rupat.slice().reverse()
            });
            // 7. Pelabuhan Dumai -> Basecamp (Tol Permai Balik)
            legs.push({
                fromName: hubs.pelabuhan_dumai.nama,
                toName: basecamp.nama,
                fromCoord: [hubs.pelabuhan_dumai.latitude, hubs.pelabuhan_dumai.longitude],
                toCoord: basecampCoord,
                mode: 'mobil',
                isWater: false
            });
        } else if (routeType === 'meranti') {
            // Kepulauan Meranti (Buton + Speedboat + Pompong + Bentor)
            const tebingSchool = schools.find(s => s.kecamatan.includes('Tebing')) || schools[0];
            const rangsangSchool = schools.find(s => s.kecamatan.includes('Rangsang')) || schools[1] || tebingSchool;

            // 1. Basecamp -> Pelabuhan Buton Siak (Darat)
            legs.push({
                fromName: basecamp.nama,
                toName: hubs.pelabuhan_buton.nama,
                fromCoord: basecampCoord,
                toCoord: [hubs.pelabuhan_buton.latitude, hubs.pelabuhan_buton.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 2. Pelabuhan Buton -> Pelabuhan Selatpanjang (Speedboat Selat)
            legs.push({
                fromName: hubs.pelabuhan_buton.nama,
                toName: hubs.pelabuhan_selatpanjang.nama,
                fromCoord: [hubs.pelabuhan_buton.latitude, hubs.pelabuhan_buton.longitude],
                toCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                mode: 'speedboat',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_buton_selatpanjang
            });
            // 3. Pelabuhan Selatpanjang -> Sekolah Tebing Tinggi
            legs.push({
                fromName: hubs.pelabuhan_selatpanjang.nama,
                toName: tebingSchool.nama,
                fromCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                toCoord: [tebingSchool.latitude, tebingSchool.longitude],
                mode: 'bentor',
                isWater: false
            });
            legs.push({
                fromName: tebingSchool.nama,
                toName: hubs.pelabuhan_selatpanjang.nama,
                fromCoord: [tebingSchool.latitude, tebingSchool.longitude],
                toCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                mode: 'bentor',
                isWater: false
            });
            // 4. Pelabuhan Selatpanjang -> Dermaga Peranggas Rangsang (Pompong)
            legs.push({
                fromName: hubs.pelabuhan_selatpanjang.nama,
                toName: hubs.pelabuhan_rangsang.nama,
                fromCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                toCoord: [hubs.pelabuhan_rangsang.latitude, hubs.pelabuhan_rangsang.longitude],
                mode: 'pompong',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_selatpanjang_rangsang
            });
            // 5. Dermaga Peranggas -> MAN 2 Rangsang Barat
            legs.push({
                fromName: hubs.pelabuhan_rangsang.nama,
                toName: rangsangSchool.nama,
                fromCoord: [hubs.pelabuhan_rangsang.latitude, hubs.pelabuhan_rangsang.longitude],
                toCoord: [rangsangSchool.latitude, rangsangSchool.longitude],
                mode: 'bentor',
                isWater: false
            });
            legs.push({
                fromName: rangsangSchool.nama,
                toName: hubs.pelabuhan_rangsang.nama,
                fromCoord: [rangsangSchool.latitude, rangsangSchool.longitude],
                toCoord: [hubs.pelabuhan_rangsang.latitude, hubs.pelabuhan_rangsang.longitude],
                mode: 'bentor',
                isWater: false
            });
            // 6. Dermaga Peranggas -> Pelabuhan Selatpanjang (Pompong Balik)
            legs.push({
                fromName: hubs.pelabuhan_rangsang.nama,
                toName: hubs.pelabuhan_selatpanjang.nama,
                fromCoord: [hubs.pelabuhan_rangsang.latitude, hubs.pelabuhan_rangsang.longitude],
                toCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                mode: 'pompong',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_selatpanjang_rangsang.slice().reverse()
            });
            // 7. Pelabuhan Selatpanjang -> Pelabuhan Buton (Speedboat Balik)
            legs.push({
                fromName: hubs.pelabuhan_selatpanjang.nama,
                toName: hubs.pelabuhan_buton.nama,
                fromCoord: [hubs.pelabuhan_selatpanjang.latitude, hubs.pelabuhan_selatpanjang.longitude],
                toCoord: [hubs.pelabuhan_buton.latitude, hubs.pelabuhan_buton.longitude],
                mode: 'speedboat',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_buton_selatpanjang.slice().reverse()
            });
            // 8. Pelabuhan Buton -> Basecamp (Darat Pulang)
            legs.push({
                fromName: hubs.pelabuhan_buton.nama,
                toName: basecamp.nama,
                fromCoord: [hubs.pelabuhan_buton.latitude, hubs.pelabuhan_buton.longitude],
                toCoord: basecampCoord,
                mode: 'mobil',
                isWater: false
            });
        } else if (routeType === 'inhil') {
            // Indragiri Hilir / Mandah
            // 1. Basecamp -> Pelabuhan Tembilahan (Darat Lintas Timur)
            legs.push({
                fromName: basecamp.nama,
                toName: hubs.pelabuhan_tembilahan.nama,
                fromCoord: basecampCoord,
                toCoord: [hubs.pelabuhan_tembilahan.latitude, hubs.pelabuhan_tembilahan.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 2. Pelabuhan Tembilahan -> Dermaga Khairiah Mandah (Speedboat Sungai Mandah)
            legs.push({
                fromName: hubs.pelabuhan_tembilahan.nama,
                toName: hubs.pelabuhan_mandah.nama,
                fromCoord: [hubs.pelabuhan_tembilahan.latitude, hubs.pelabuhan_tembilahan.longitude],
                toCoord: [hubs.pelabuhan_mandah.latitude, hubs.pelabuhan_mandah.longitude],
                mode: 'speedboat',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_tembilahan_mandah
            });
            // 3. Sekolah di Mandah (MAN 3 & MIN 2)
            let prevMandahCoord = [hubs.pelabuhan_mandah.latitude, hubs.pelabuhan_mandah.longitude];
            let prevMandahName = hubs.pelabuhan_mandah.nama;
            schools.forEach(s => {
                legs.push({
                    fromName: prevMandahName,
                    toName: s.nama,
                    fromCoord: prevMandahCoord,
                    toCoord: [s.latitude, s.longitude],
                    mode: 'pompong',
                    isWater: false
                });
                prevMandahCoord = [s.latitude, s.longitude];
                prevMandahName = s.nama;
            });
            // 4. Dari sekolah terakhir balik ke Dermaga Khairiah Mandah
            legs.push({
                fromName: prevMandahName,
                toName: hubs.pelabuhan_mandah.nama,
                fromCoord: prevMandahCoord,
                toCoord: [hubs.pelabuhan_mandah.latitude, hubs.pelabuhan_mandah.longitude],
                mode: 'pompong',
                isWater: false
            });
            // 5. Dermaga Khairiah Mandah -> Pelabuhan Tembilahan (Speedboat Air Balik)
            legs.push({
                fromName: hubs.pelabuhan_mandah.nama,
                toName: hubs.pelabuhan_tembilahan.nama,
                fromCoord: [hubs.pelabuhan_mandah.latitude, hubs.pelabuhan_mandah.longitude],
                toCoord: [hubs.pelabuhan_tembilahan.latitude, hubs.pelabuhan_tembilahan.longitude],
                mode: 'speedboat',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_tembilahan_mandah.slice().reverse()
            });
            // 6. Pelabuhan Tembilahan -> Basecamp (Darat Pulang Lintas Timur)
            legs.push({
                fromName: hubs.pelabuhan_tembilahan.nama,
                toName: basecamp.nama,
                fromCoord: [hubs.pelabuhan_tembilahan.latitude, hubs.pelabuhan_tembilahan.longitude],
                toCoord: basecampCoord,
                mode: 'mobil',
                isWater: false
            });
        } else if (routeType === 'bengkalis') {
            // Pulau Bengkalis (Kota Bengkalis & Bantan/Muntai)
            // 1. Basecamp -> Pelabuhan Roro Sei Pakning (Tol Permai)
            legs.push({
                fromName: basecamp.nama,
                toName: hubs.pelabuhan_pakning.nama,
                fromCoord: basecampCoord,
                toCoord: [hubs.pelabuhan_pakning.latitude, hubs.pelabuhan_pakning.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 2. Pelabuhan Sei Pakning -> Pelabuhan Air Putih (Kapal RORO KMP Selat Bengkalis)
            legs.push({
                fromName: hubs.pelabuhan_pakning.nama,
                toName: hubs.pelabuhan_air_putih.nama,
                fromCoord: [hubs.pelabuhan_pakning.latitude, hubs.pelabuhan_pakning.longitude],
                toCoord: [hubs.pelabuhan_air_putih.latitude, hubs.pelabuhan_air_putih.longitude],
                mode: 'roro',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_pakning_bengkalis
            });
            // 3. Sekolah di dalam Pulau Bengkalis (Mobil Dinas)
            let prevBengkalisCoord = [hubs.pelabuhan_air_putih.latitude, hubs.pelabuhan_air_putih.longitude];
            let prevBengkalisName = hubs.pelabuhan_air_putih.nama;
            schools.forEach(s => {
                legs.push({
                    fromName: prevBengkalisName,
                    toName: s.nama,
                    fromCoord: prevBengkalisCoord,
                    toCoord: [s.latitude, s.longitude],
                    mode: 'mobil',
                    isWater: false
                });
                prevBengkalisCoord = [s.latitude, s.longitude];
                prevBengkalisName = s.nama;
            });
            // 4. Dari sekolah terakhir balik ke Pelabuhan Air Putih
            legs.push({
                fromName: prevBengkalisName,
                toName: hubs.pelabuhan_air_putih.nama,
                fromCoord: prevBengkalisCoord,
                toCoord: [hubs.pelabuhan_air_putih.latitude, hubs.pelabuhan_air_putih.longitude],
                mode: 'mobil',
                isWater: false
            });
            // 5. Pelabuhan Air Putih -> Pelabuhan Sei Pakning (Kapal RORO KMP Balik)
            legs.push({
                fromName: hubs.pelabuhan_air_putih.nama,
                toName: hubs.pelabuhan_pakning.nama,
                fromCoord: [hubs.pelabuhan_air_putih.latitude, hubs.pelabuhan_air_putih.longitude],
                toCoord: [hubs.pelabuhan_pakning.latitude, hubs.pelabuhan_pakning.longitude],
                mode: 'roro',
                isWater: true,
                nauticalWaypoints: CORRIDORS.air_pakning_bengkalis.slice().reverse()
            });
            // 6. Pelabuhan Sei Pakning -> Basecamp (Tol Permai Pulang)
            legs.push({
                fromName: hubs.pelabuhan_pakning.nama,
                toName: basecamp.nama,
                fromCoord: [hubs.pelabuhan_pakning.latitude, hubs.pelabuhan_pakning.longitude],
                toCoord: basecampCoord,
                mode: 'mobil',
                isWater: false
            });
        }

        return legs;
    }

    async function renderMapData(pekanList) {
        markersLayer.clearLayers();
        routesLayer.clearLayers();
        badgesLayer.clearLayers();

        const bounds = L.latLngBounds();
        if (allData && allData.basecamp) {
            bounds.extend([allData.basecamp.latitude, allData.basecamp.longitude]);
        }

        let totalRendered = 0;

        for (const p of pekanList) {

            // Render Marker Sekolah
            p.sekolah.forEach(s => {
                totalRendered++;
                const latLng = [s.latitude, s.longitude];
                bounds.extend(latLng);

                // Custom Div Marker Sekolah
                const markerHtml = `
                    <div class="custom-div-icon" style="background-color: ${p.color}; width: 28px; height: 28px;">
                        P${p.id}
                    </div>
                `;
                const customIcon = L.divIcon({
                    className: 'custom-leaflet-icon',
                    html: markerHtml,
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });

                const isWaterSchool = (p.route_type === 'inhil' || p.route_type === 'meranti' || p.route_type === 'bengkalis' || (p.route_type === 'dumai_rupat' && (s.kabupaten.includes('Rupat') || s.kecamatan.includes('Rupat'))));
                const transportBadgeHtml = isWaterSchool
                    ? `<span class="badge badge-warning text-dark"><i class="fas fa-ship mr-1"></i> ${p.moda}</span>`
                    : `<span class="badge badge-primary"><i class="fas fa-car-side mr-1"></i> ${p.moda}</span>`;

                const popupHtml = `
                    <div style="min-width: 250px; font-family: inherit;">
                        <span class="itinerary-badge" style="background: ${p.color}; color: #fff;">Pekan ${p.id}</span>
                        <span class="badge badge-secondary ml-1">${s.nama_paket}</span>
                        <h6 style="font-weight: bold; margin: 6px 0 2px; color: #0f172a;">${s.nama}</h6>
                        <div style="font-size: 11px; color: #64748b; margin-bottom: 6px;">
                            <i class="fas fa-map-marker-alt mr-1"></i> ${s.kecamatan}, Kab. ${s.kabupaten}
                        </div>
                        <table style="width: 100%; font-size: 12px; line-height: 1.4;">
                            <tr><td style="color: #64748b; width: 35%;">Jadwal</td><td>: <strong>${s.jadwal_tgl}</strong></td></tr>
                            <tr><td style="color: #64748b;">Target Aset</td><td>: <strong>${Number(s.estimasi_aset).toLocaleString('id-ID')} unit</strong></td></tr>
                            <tr><td style="color: #64748b;">Akomodasi</td><td>: <span class="badge badge-light border">${s.status_inap}</span></td></tr>
                            <tr><td style="color: #64748b;">Moda</td><td>: ${transportBadgeHtml}</td></tr>
                        </table>
                    </div>
                `;

                const marker = L.marker(latLng, { icon: customIcon }).bindPopup(popupHtml);
                marker.npsn = s.npsn;
                markersLayer.addLayer(marker);
            });

            // Susun ruas logistik (legs) terstruktur
            const legs = buildPekanLegs(p, allData);

            for (const leg of legs) {
                if (leg.isWater) {
                    // Jalur Penyeberangan Air (Nautical Line)
                    const waterCoords = leg.nauticalWaypoints || [leg.fromCoord, leg.toCoord];
                    const waterLine = L.polyline(waterCoords, {
                        color: p.color,
                        weight: 4,
                        opacity: 0.9,
                        dashArray: '8, 8'
                    });
                    waterLine.bindTooltip(`🚢 Jalur Air/Penyeberangan: ${leg.fromName} ➔ ${leg.toName}`, { sticky: true });
                    routesLayer.addLayer(waterLine);

                    // Badge Ikon Air di tengah perairan
                    const midIndex = Math.floor(waterCoords.length / 2);
                    const midCoord = waterCoords[midIndex];

                    let pillClass = 'transport-pill-ship';
                    let pillIcon = 'fa-ship';
                    let pillText = 'Kapal RORO';

                    if (leg.mode === 'speedboat' || leg.mode === 'pompong') {
                        pillIcon = 'fa-ferry';
                        pillText = 'Speedboat';
                    }

                    const shipPillIcon = L.divIcon({
                        className: 'transport-pill-wrapper',
                        html: `<div class="transport-pill-icon ${pillClass}"><i class="fas ${pillIcon}"></i> ${pillText}</div>`,
                        iconSize: [110, 24],
                        iconAnchor: [55, 12]
                    });
                    const pillMarker = L.marker(midCoord, { icon: shipPillIcon })
                        .bindPopup(`<strong>Penyeberangan Laut / Muara</strong><br>${leg.fromName} ➔ ${leg.toName}<br>Moda: ${pillText}`);
                    badgesLayer.addLayer(pillMarker);

                } else {
                    // Jalur Darat
                    let roadCoords = [leg.fromCoord, leg.toCoord];
                    if (followRoads) {
                        roadCoords = await getRoadGeometry(leg.fromCoord, leg.toCoord);
                    }

                    const roadLine = L.polyline(roadCoords, {
                        color: p.color,
                        weight: 4,
                        opacity: 0.8
                    });
                    roadLine.bindTooltip(`🚗 Jalur Darat: ${leg.fromName} ➔ ${leg.toName}`, { sticky: true });
                    routesLayer.addLayer(roadLine);

                    // Pasang Ikon Kendaraan di tengah rute jika ruas signifikan
                    if (roadCoords.length > 5 || (!followRoads && Math.hypot(leg.fromCoord[0] - leg.toCoord[0], leg.fromCoord[1] - leg.toCoord[1]) > 0.1)) {
                        const midIndex = Math.floor(roadCoords.length / 2);
                        const midPoint = roadCoords[midIndex];

                        const isBentor = (leg.mode === 'bentor');
                        const carPillIcon = L.divIcon({
                            className: 'transport-pill-wrapper',
                            html: `<div class="transport-pill-icon transport-pill-car"><i class="fas ${isBentor ? 'fa-motorcycle' : 'fa-car-side'}"></i> ${isBentor ? 'Transport Lokal' : 'Kendaraan Sewa'}</div>`,
                            iconSize: [115, 24],
                            iconAnchor: [57, 12]
                        });
                        const carMarker = L.marker(midPoint, { icon: carPillIcon })
                            .bindPopup(`<strong>Rute Jalan Darat</strong><br>Moda: ${isBentor ? 'Transport Lokal' : 'Kendaraan Sewa'}<br>Dari: ${leg.fromName}<br>Menuju: ${leg.toName}`);
                        badgesLayer.addLayer(carMarker);
                    }
                }
            }
        }

        document.getElementById('badgeCount').innerText = `${totalRendered} Titik`;

        if (bounds.isValid()) {
            map.fitBounds(bounds, { padding: [40, 40] });
        }
    }

    function renderTimeline(pekanList) {
        const container = document.getElementById('timelineContainer');
        container.innerHTML = '';

        pekanList.forEach(p => {

            const isWater = (p.route_type && p.route_type !== 'darat');
            const transportIconClass = isWater ? 'fa-ship text-warning' : 'fa-car-side text-primary';
            const rabSubtotalHtml = p.rab
                ? `<span class="badge badge-success ml-1" title="Estimasi RAB Pekan ${p.id}">${formatRupiah(p.rab.subtotal)}</span>`
                : '';
            const anggotaList = (p.rab && Array.isArray(p.rab.anggota) ? p.rab.anggota : (Array.isArray(p.anggota) ? p.anggota : []));
            const anggotaTimelineHtml = anggotaList.length > 0
                ? `<div style="font-weight: normal; font-size: 10px; color: #0f766e; margin-top: 2px;"><i class="fas fa-users mr-1"></i> Tim (${anggotaList.length} org): ${anggotaList.map(escapeHtml).join(', ')}</div>`
                : '';

            // Header Tim
            const headerDiv = document.createElement('div');
            headerDiv.style.background = '#f8fafc';
            headerDiv.style.borderLeft = `4px solid ${p.color}`;
            headerDiv.style.padding = '8px 12px';
            headerDiv.style.fontWeight = 'bold';
            headerDiv.style.fontSize = '12px';
            headerDiv.innerHTML = `
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                    <span style="color: ${p.color};">${escapeHtml(p.label)}</span>
                    <div class="d-flex align-items-center" style="gap: 4px;">
                        <span class="badge badge-light border">${escapeHtml(p.periode)}</span>
                        ${rabSubtotalHtml}
                        <button type="button" class="btn btn-outline-primary btn-xs py-0 px-1 js-edit-timeline-trip" data-trip-id="${p.id}" title="Edit Tim & RAB">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-xs py-0 px-1 js-delete-timeline-trip" data-trip-id="${p.id}" title="Hapus Tim">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <div style="font-weight: normal; font-size: 11px; color: #475569; margin-top: 3px;">
                    <i class="fas ${transportIconClass} mr-1"></i> ${escapeHtml(p.moda)}
                </div>
                <div style="font-weight: normal; font-size: 10px; color: #64748b; margin-top: 2px;">
                    <i class="fas fa-route mr-1"></i> Koridor: ${escapeHtml(p.koridor)}
                </div>
                ${anggotaTimelineHtml}
            `;
            const editBtn = headerDiv.querySelector('.js-edit-timeline-trip');
            if (editBtn) {
                editBtn.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    openEditPekanModal(p.id);
                });
            }
            const delBtn = headerDiv.querySelector('.js-delete-timeline-trip');
            if (delBtn) {
                delBtn.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    deleteTripById(p.id, p.label, delBtn);
                });
            }
            container.appendChild(headerDiv);

            p.sekolah.forEach(s => {
                const item = document.createElement('div');
                item.className = 'timeline-item';
                item.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start">
                        <strong style="font-size: 12px; color: #1e293b;">${s.nama}</strong>
                        <span class="badge badge-info" style="font-size: 10px;">${s.estimasi_aset} Aset</span>
                    </div>
                    <div style="font-size: 11px; color: #64748b;">${s.kecamatan}, ${s.kabupaten}</div>
                    <div style="font-size: 11px; color: #0284c7; margin-top: 2px;">
                        <i class="far fa-calendar-alt mr-1"></i> ${s.jadwal_tgl}
                    </div>
                `;

                item.addEventListener('click', () => {
                    document.querySelectorAll('.timeline-item').forEach(el => el.classList.remove('active'));
                    item.classList.add('active');

                    // Cari marker di peta dan buka popup
                    markersLayer.eachLayer(layer => {
                        if (layer.npsn === s.npsn) {
                            map.setView([s.latitude, s.longitude], 13);
                            layer.openPopup();
                        }
                    });
                });

                container.appendChild(item);
            });
        });
    }

    const csrfTokenName = '<?= csrf_token(); ?>';
    let csrfTokenValue = <?= json_encode(csrf_hash(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    const rabSaveUrl = '<?= site_url("admin/dashboard/map-perjalanan-rab-save"); ?>';
    const rabResetUrl = '<?= site_url("admin/dashboard/map-perjalanan-rab-reset"); ?>';

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function populateMemberMultiSelect(selectId, modalSelector, selectedList) {
        const selectEl = document.getElementById(selectId);
        if (!selectEl) return;

        const selected = Array.isArray(selectedList)
            ? selectedList.map(v => String(v || '').trim()).filter(Boolean)
            : [];
        const optionsMap = new Map();

        ((allData && allData.pegawai_options) || []).forEach(opt => {
            const nm = typeof opt === 'string' ? opt.trim() : String(opt.nama || '').trim();
            const jenis = typeof opt === 'object' && opt && opt.jenis_pegawai ? String(opt.jenis_pegawai).trim() : '';
            if (nm && !optionsMap.has(nm)) {
                optionsMap.set(nm, jenis);
            }
        });
        selected.forEach(nm => {
            if (!optionsMap.has(nm)) {
                optionsMap.set(nm, '');
            }
        });

        selectEl.innerHTML = '';
        optionsMap.forEach((jenis, nm) => {
            const opt = document.createElement('option');
            opt.value = nm;
            opt.textContent = jenis ? `${nm} (${jenis})` : nm;
            if (selected.includes(nm)) {
                opt.selected = true;
            }
            selectEl.appendChild(opt);
        });

        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
            const $el = window.jQuery(selectEl);
            if ($el.data('select2')) {
                $el.select2('destroy');
            }
            $el.select2({
                theme: 'bootstrap4',
                width: '100%',
                tags: true,
                placeholder: 'Pilih atau ketik nama anggota...',
                closeOnSelect: false,
                dropdownParent: window.jQuery(modalSelector)
            });
            $el.val(selected).trigger('change.select2');
        }
    }

    function renderRab(data, filteredPekan) {
        if (!data || !data.pekan) return;
        const cfg = data.rab_config || {};
        const personil = cfg.jumlah_personil || 4;
        const kamar = cfg.jumlah_kamar || Math.ceil(personil / 2);
        const timNames = (cfg.tim_inti || []).join(', ');

        document.getElementById('rabParamInfo').innerHTML =
            `<strong>Default ${personil} Personil</strong> (${escapeHtml(timNames)}) • ` +
            `Harian ${formatRupiah(cfg.tarif_harian)}/OH • Penginapan ${formatRupiah(cfg.tarif_penginapan)}/kmr/mlm (${kamar} kmr) • ` +
            `Sewa Kendaraan ${formatRupiah(cfg.tarif_sewa_kendaraan)}/hr • Lokal ${formatRupiah(cfg.tarif_transport_lokal)}/OK`;

        if (data.catatan_jadwal) {
            document.getElementById('rabCatatanJadwal').innerHTML =
                `<i class="fas fa-info-circle text-info mr-1"></i> <strong>Ketentuan Jadwal &amp; Anggaran:</strong> ${data.catatan_jadwal}`;
        }

        // Tampilkan status kelengkapan sekolah & bentrok anggota antar tim
        const alertBox = document.getElementById('scheduleAlertsBox');
        if (alertBox) {
            const alerts = data.schedule_alerts || {};
            const unass = alerts.unassigned_schools || [];
            const dups = alerts.duplicate_schools || [];
            const confs = alerts.member_conflicts || [];
            const lines = [];
            if (confs.length > 0) {
                lines.push(`<div class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i> <strong>Bentrok Jadwal Personil (${confs.length}):</strong> ${confs.map(escapeHtml).join(' • ')}</div>`);
            }
            if (unass.length > 0) {
                lines.push(`<div><i class="fas fa-school text-warning mr-1"></i> <strong>Sekolah Belum Terjadwal (${unass.length}):</strong> ${unass.map(escapeHtml).join(', ')}</div>`);
            }
            if (dups.length > 0) {
                lines.push(`<div><i class="fas fa-clone text-info mr-1"></i> <strong>Sekolah di Lebih dari 1 Tim (${dups.length}):</strong> ${dups.map(escapeHtml).join(' • ')}</div>`);
            }
            if (lines.length > 0) {
                alertBox.classList.remove('d-none');
                alertBox.innerHTML = lines.join('');
            } else {
                alertBox.classList.add('d-none');
                alertBox.innerHTML = '';
            }
        }

        const tbody = document.getElementById('rabTableBody');
        const tfoot = document.getElementById('rabTableFoot');
        tbody.innerHTML = '';

        let sumHari = 0, sumMalam = 0, sumOh = 0, sumKamarMalam = 0, sumHariSewa = 0, sumHarian = 0, sumInap = 0, sumSewa = 0, sumTravel = 0, sumBbmTol = 0, sumAirLokal = 0, sumTotal = 0;

        filteredPekan.forEach(p => {
            const r = p.rab || {};
            const anggotaList = Array.isArray(r.anggota) ? r.anggota : (Array.isArray(p.anggota) ? p.anggota : (cfg.tim_inti || []));
            const personilPekan = Number(r.jumlah_personil ?? (anggotaList.length || personil));
            const kamarPekan = Number(r.jumlah_kamar ?? Math.ceil(personilPekan / 2));
            const sewaVal = r.sewa_kendaraan || 0;
            const travelVal = r.travel_total || 0;
            const sewaTravel = sewaVal + travelVal;
            const bbmTol = (r.bbm || 0) + (r.tol || 0);
            const airLokal = (r.penyeberangan || 0) + (r.transport_lokal || 0);

            const sewaTravelSubParts = [];
            if ((r.hari_sewa || 0) > 0) {
                sewaTravelSubParts.push(`${r.hari_sewa} hr sewa`);
            }
            if ((r.travel_kali || 0) > 0 && travelVal > 0) {
                sewaTravelSubParts.push(`Travel ${r.travel_kali}x`);
            }
            const sewaTravelSub = sewaTravelSubParts.length > 0 ? sewaTravelSubParts.join(' • ') : '0 hari';

            sumHari += (r.hari_dinas || 0);
            sumMalam += (r.malam_inap || 0);
            sumOh += (personilPekan * (r.hari_dinas || 0));
            sumKamarMalam += (kamarPekan * (r.malam_inap || 0));
            sumHariSewa += (r.hari_sewa || 0);
            sumHarian += (r.uang_harian || 0);
            sumInap += (r.penginapan || 0);
            sumSewa += sewaVal;
            sumTravel += travelVal;
            sumBbmTol += bbmTol;
            sumAirLokal += airLokal;
            sumTotal += (r.subtotal || 0);

            const anggotaHtml = anggotaList.length > 0
                ? `<div class="text-primary mt-1" style="font-size:10px; line-height:1.35;"><i class="fas fa-users mr-1"></i> <strong>${personilPekan} org:</strong> ${anggotaList.map(escapeHtml).join(', ')}</div>`
                : '';

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <span class="badge mr-1" style="background:${p.color}; color:#fff;">T${p.id}</span>
                    <strong>${escapeHtml(p.label.replace(/^(?:Pekan|Tim) \d+:\s*/, ''))}</strong>
                    <div class="text-muted" style="font-size:10px;">${p.total_sekolah} sekolah • ${Number(p.total_aset).toLocaleString('id-ID')} aset</div>
                    ${anggotaHtml}
                </td>
                <td>${escapeHtml(p.periode)}</td>
                <td class="text-center"><strong>${r.hari_dinas || 0}</strong> hr / <strong>${r.malam_inap || 0}</strong> mlm</td>
                <td class="text-right">${formatRupiah(r.uang_harian)}</td>
                <td class="text-right">${formatRupiah(r.penginapan)}</td>
                <td class="text-right">
                    ${formatRupiah(sewaTravel)}
                    <div class="text-muted" style="font-size:10px;">${sewaTravelSub}</div>
                </td>
                <td class="text-right">${formatRupiah(bbmTol)}</td>
                <td class="text-right">${formatRupiah(airLokal)}</td>
                <td class="text-right font-weight-bold text-success">${formatRupiah(r.subtotal)}</td>
                <td class="text-muted" style="font-size:11px; line-height:1.45;">${String(r.ket_transport || '-').replace(/\n/g, '<br>')}</td>
                <td class="text-center text-nowrap">
                    <div class="d-inline-flex align-items-center" style="gap: 4px;">
                        <button type="button" class="btn btn-outline-primary btn-xs js-edit-pekan-rab" data-pekan-id="${p.id}" title="Edit Tim & RAB">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-xs js-delete-trip-rab" data-trip-id="${p.id}" data-trip-label="${escapeHtml(p.label)}" title="Hapus Tim & RAB">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(tr);
        });

        const totalTransport = sumSewa + sumTravel + sumBbmTol + sumAirLokal;
        const footSewaSubParts = [`${sumHariSewa} hr sewa`];
        if (sumTravel > 0) {
            footSewaSubParts.push(`Travel ${formatRupiah(sumTravel)}`);
        }
        tfoot.innerHTML = `
            <tr>
                <td colspan="2" class="text-right">TOTAL (${filteredPekan.length} Tim Terpilih)</td>
                <td class="text-center">${sumHari} hr / ${sumMalam} mlm</td>
                <td class="text-right">${formatRupiah(sumHarian)}</td>
                <td class="text-right">${formatRupiah(sumInap)}</td>
                <td class="text-right">${formatRupiah(sumSewa + sumTravel)}<div class="text-muted font-weight-normal" style="font-size:10px;">${footSewaSubParts.join(' • ')}</div></td>
                <td class="text-right">${formatRupiah(sumBbmTol)}</td>
                <td class="text-right">${formatRupiah(sumAirLokal)}</td>
                <td class="text-right text-success" style="font-size:13px;">${formatRupiah(sumTotal)}</td>
                <td colspan="2" class="text-muted" style="font-size:11px;">Total Transport, Sewa &amp; Travel: ${formatRupiah(totalTransport)}</td>
            </tr>
        `;

        document.getElementById('rabCardHarian').innerText = formatRupiah(sumHarian);
        document.getElementById('rabCardHarianSub').innerText = `${sumHari} hari dinas • ${sumOh} OH`;

        document.getElementById('rabCardPenginapan').innerText = formatRupiah(sumInap);
        document.getElementById('rabCardPenginapanSub').innerText = `${sumMalam} malam inap • ${sumKamarMalam} kamar-malam`;

        document.getElementById('rabCardTransport').innerText = formatRupiah(totalTransport);
        const cardTransportParts = [`Sewa ${formatRupiah(sumSewa)}`];
        if (sumTravel > 0) {
            cardTransportParts.push(`Travel ${formatRupiah(sumTravel)}`);
        }
        cardTransportParts.push(`BBM/Tol ${formatRupiah(sumBbmTol)}`);
        cardTransportParts.push(`Speedboat/RORO ${formatRupiah(sumAirLokal)}`);
        document.getElementById('rabCardTransportSub').innerText = cardTransportParts.join(' • ');

        document.getElementById('rabCardGrandTotal').innerText = formatRupiah(sumTotal);
        let scopeText = `Total ${filteredPekan.length} Tim (${sumOh} OH)`;
        if (currentFilteredPekan !== 'all') {
            scopeText = `Filter Tim ${currentFilteredPekan} (${sumOh} OH)`;
        } else if (currentFilteredBulan !== 'all') {
            const bOpt = (data.bulan_options || []).find(b => b.kode === currentFilteredBulan);
            scopeText = `Filter ${bOpt ? bOpt.label : currentFilteredBulan} (${filteredPekan.length} Tim)`;
        }
        document.getElementById('rabCardGrandSub').innerText = scopeText;

        // Tampilkan info kelanjutan di bawah tabel RAB jika masih ada pekan lanjutan
        const kelBox = document.getElementById('rabKelanjutanBox');
        if (kelBox) {
            const maxId = filteredPekan.reduce((m, p) => Math.max(m, Number(p.id || 0)), 0);
            const nextPekans = (data.pekan || []).filter(p => Number(p.id) > maxId);
            if (maxId > 0 && nextPekans.length > 0) {
                const nextSek = nextPekans.reduce((a, p) => a + Number(p.total_sekolah || 0), 0);
                const nextAset = nextPekans.reduce((a, p) => a + Number(p.total_aset || 0), 0);
                const nextMonths = [...new Set(nextPekans.map(p => p.bulan_label))].join(' & ');
                const listHtml = nextPekans.map(p =>
                    `<li><strong>${escapeHtml(p.label)} (${escapeHtml(p.bulan_label)} — ${escapeHtml(p.periode)}):</strong> ${p.total_sekolah} sekolah, ${Number(p.total_aset).toLocaleString('id-ID')} aset</li>`
                ).join('');
                kelBox.classList.remove('d-none', 'alert-success');
                kelBox.classList.add('alert-warning');
                kelBox.innerHTML = `
                    <div><i class="fas fa-forward text-warning mr-1"></i> <strong>Info Kelanjutan Pelaksanaan:</strong> Masih terdapat <strong>${nextPekans.length} tim lanjutan</strong> (${nextSek} sekolah, ${nextAset.toLocaleString('id-ID')} aset BMN) pada <strong>${nextMonths}</strong>:</div>
                    <ul class="mb-0 mt-1 pl-3">${listHtml}</ul>
                `;
            } else if (currentFilteredBulan !== 'all' || currentFilteredPekan !== 'all') {
                kelBox.classList.remove('d-none', 'alert-warning');
                kelBox.classList.add('alert-success');
                kelBox.innerHTML = `<i class="fas fa-check-circle text-success mr-1"></i> <strong>Tahap Akhir:</strong> Tidak ada tim lanjutan setelah periode ini.`;
            } else {
                kelBox.classList.add('d-none');
            }
        }

        syncPreviewBulanButtons(currentFilteredBulan);

        // Bind tombol Edit & Hapus per tim
        tbody.querySelectorAll('.js-edit-pekan-rab').forEach(btn => {
            btn.addEventListener('click', function() {
                const pId = this.getAttribute('data-pekan-id');
                openEditPekanModal(pId);
            });
        });
        tbody.querySelectorAll('.js-delete-trip-rab').forEach(btn => {
            btn.addEventListener('click', function() {
                const tId = this.getAttribute('data-trip-id');
                const tLabel = this.getAttribute('data-trip-label') || ('Tim ' + tId);
                deleteTripById(tId, tLabel, this);
            });
        });
    }

    async function deleteTripById(tripId, tripLabel, btnEl) {
        if (!tripId) return;
        if (!confirm(`Hapus "${tripLabel}" beserta rincian RAB-nya?`)) return;
        const origHtml = btnEl ? btnEl.innerHTML : '';
        if (btnEl) {
            btnEl.disabled = true;
            btnEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        try {
            const fd = new FormData();
            fd.append('mode', 'trip_delete');
            fd.append('trip_id', String(tripId));
            fd.append(csrfTokenName, csrfTokenValue);
            const res = await fetch(rabSaveUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const json = await res.json();
            if (json.csrf_hash) csrfTokenValue = json.csrf_hash;
            if (res.ok && json.status === 'ok' && json.data) {
                applyUpdatedPayload(json.data);
            } else {
                alert(json.message || 'Gagal menghapus jadwal tim.');
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan koneksi saat menghapus tim.');
        } finally {
            if (btnEl) {
                btnEl.disabled = false;
                btnEl.innerHTML = origHtml;
            }
        }
    }

    const TRANSPORT_CAT_OPTIONS = [
        { value: 'sewa', label: 'Sewa Kendaraan' },
        { value: 'travel', label: 'Travel' },
        { value: 'bbm', label: 'BBM' },
        { value: 'tol', label: 'Tol' },
        { value: 'penyeberangan', label: 'Speedboat / RORO' },
        { value: 'lokal', label: 'Transport Lokal' },
        { value: 'lainnya', label: 'Lainnya' },
    ];

    function getSelectedPekanMembers() {
        const el = document.getElementById('editPekanAnggota');
        if (!el) return [];
        if (window.jQuery) {
            const vals = window.jQuery(el).val();
            return Array.isArray(vals) ? vals.map(v => String(v || '').trim()).filter(Boolean) : [];
        }
        return Array.from(el.selectedOptions || []).map(o => String(o.value || '').trim()).filter(Boolean);
    }

    function addTransportItemRow(item, shouldFocus) {
        const tbody = document.getElementById('editTransportItemsBody');
        if (!tbody) return;
        const cfg = (allData && allData.rab_config) || {};
        const selectedMembers = getSelectedPekanMembers();
        const curPersonil = selectedMembers.length > 0 ? selectedMembers.length : Number(cfg.jumlah_personil ?? 4);

        const cat = (item && item.kategori) ? String(item.kategori) : 'travel';
        const uraian = (item && item.uraian !== undefined) ? String(item.uraian) : '';
        const qty = (item && item.qty !== undefined) ? Number(item.qty) : (cat === 'travel' || cat === 'lokal' ? curPersonil : 1);
        const kali = (item && item.kali !== undefined) ? Number(item.kali) : 1;
        const harga = (item && item.harga !== undefined) ? Number(item.harga) : 0;

        const catOptsHtml = TRANSPORT_CAT_OPTIONS.map(o =>
            `<option value="${o.value}"${o.value === cat ? ' selected' : ''}>${o.label}</option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="p-1">
                <select name="item_kategori[]" class="form-control form-control-sm no-select2 js-tr-cat">
                    ${catOptsHtml}
                </select>
            </td>
            <td class="p-1">
                <input type="text" name="item_uraian[]" class="form-control form-control-sm js-tr-uraian" value="${escapeHtml(uraian)}" placeholder="mis. Travel Pku - Dumai PP">
            </td>
            <td class="p-1">
                <input type="number" min="0" step="1" name="item_qty[]" class="form-control form-control-sm text-center js-tr-calc js-tr-qty" value="${qty}">
            </td>
            <td class="p-1">
                <input type="number" min="0" step="1" name="item_kali[]" class="form-control form-control-sm text-center js-tr-calc js-tr-kali" value="${kali}">
            </td>
            <td class="p-1">
                <input type="number" min="0" step="1" name="item_harga[]" class="form-control form-control-sm text-right js-tr-calc js-tr-harga" value="${harga}" placeholder="0">
            </td>
            <td class="p-1 align-middle text-right font-weight-bold js-tr-sub">Rp 0</td>
            <td class="p-1 align-middle text-center">
                <button type="button" class="btn btn-outline-danger btn-xs js-tr-remove" title="Hapus baris">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;

        const catSelect = tr.querySelector('.js-tr-cat');
        const uraianInp = tr.querySelector('.js-tr-uraian');
        const qtyInp = tr.querySelector('.js-tr-qty');
        const kaliInp = tr.querySelector('.js-tr-kali');
        const hargaInp = tr.querySelector('.js-tr-harga');

        catSelect.addEventListener('change', function() {
            const c = this.value;
            const membersNow = getSelectedPekanMembers();
            const pNow = membersNow.length > 0 ? membersNow.length : Number(cfg.jumlah_personil ?? 4);
            if (!uraianInp.value.trim()) {
                const found = TRANSPORT_CAT_OPTIONS.find(o => o.value === c);
                if (found) uraianInp.placeholder = 'mis. ' + found.label;
            }
            if (c === 'sewa') {
                qtyInp.value = 1;
                if (Number(hargaInp.value || 0) === 0) {
                    hargaInp.value = Number(cfg.tarif_sewa_kendaraan ?? 950000);
                }
            } else if (c === 'travel') {
                qtyInp.value = pNow;
                if (Number(kaliInp.value || 0) === 0) kaliInp.value = 2;
            } else if (c === 'lokal') {
                qtyInp.value = pNow;
                if (Number(hargaInp.value || 0) === 0) {
                    hargaInp.value = Number(cfg.tarif_transport_lokal ?? 99000);
                }
            } else {
                qtyInp.value = 1;
                kaliInp.value = 1;
            }
            updateEditPekanLiveTotal();
        });

        tr.querySelectorAll('.js-tr-calc').forEach(inp => {
            inp.addEventListener('input', updateEditPekanLiveTotal);
        });

        tr.querySelector('.js-tr-remove').addEventListener('click', function() {
            tr.remove();
            updateEditPekanLiveTotal();
        });

        tbody.appendChild(tr);
        updateEditPekanLiveTotal();
        if (shouldFocus && uraianInp) {
            uraianInp.focus();
        }
    }

    function updateEditPekanLiveTotal() {
        if (!allData) return;
        const cfg = allData.rab_config || {};
        const globalPersonil = Number(cfg.jumlah_personil ?? 4);
        const globalKamar = Number(cfg.jumlah_kamar ?? 2);
        const selectedMembers = getSelectedPekanMembers();
        const personil = selectedMembers.length > 0 ? selectedMembers.length : globalPersonil;
        const kamarAuto = (selectedMembers.length > 0 && personil !== globalPersonil)
            ? Math.ceil(personil / 2)
            : globalKamar;
        const kamarInp = document.getElementById('editPekanKamar');
        const kamarManual = kamarInp ? Math.max(0, parseInt(kamarInp.value || '0', 10) || 0) : 0;
        const kamar = kamarManual > 0 ? kamarManual : kamarAuto;
        if (kamarInp) {
            kamarInp.placeholder = `Otomatis (${kamarAuto})`;
        }

        const badgeEl = document.getElementById('editPekanPersonilBadge');
        if (badgeEl) {
            badgeEl.innerText = `${personil} Personil • ${kamar} Kamar${kamarManual > 0 ? ' (manual)' : ''}`;
        }

        const tHarian = Number(cfg.tarif_harian ?? 370000);
        const tInap = Number(cfg.tarif_penginapan ?? 852000);

        const hari = Math.max(0, Number(document.getElementById('editPekanHari').value || 0));
        const malam = Math.max(0, Number(document.getElementById('editPekanMalam').value || 0));

        const harianTotal = personil * hari * tHarian;
        const inapTotal = kamar * malam * tInap;

        let transportTotal = 0;
        let itemCount = 0;
        const rows = document.querySelectorAll('#editTransportItemsBody tr');
        rows.forEach(tr => {
            const q = Math.max(0, Number(tr.querySelector('.js-tr-qty')?.value || 0));
            const k = Math.max(0, Number(tr.querySelector('.js-tr-kali')?.value || 0));
            const h = Math.max(0, Number(tr.querySelector('.js-tr-harga')?.value || 0));
            const rowSub = q * k * h;
            const subCell = tr.querySelector('.js-tr-sub');
            if (subCell) {
                subCell.innerText = formatRupiah(rowSub);
            }
            transportTotal += rowSub;
            if (rowSub > 0) itemCount++;
        });

        const trTotalEl = document.getElementById('editTransportItemsTotal');
        if (trTotalEl) {
            trTotalEl.innerText = formatRupiah(transportTotal);
        }

        const sub = harianTotal + inapTotal + transportTotal;

        const breakdownRows = [
            `<tr><td>Uang Harian</td><td class="text-muted">${personil} org × ${hari} hr × ${formatRupiah(tHarian)}</td><td class="text-right font-weight-bold">${formatRupiah(harianTotal)}</td></tr>`,
            `<tr><td>Penginapan</td><td class="text-muted">${kamar} kmr${kamarManual > 0 ? ' (manual)' : ''} × ${malam} mlm × ${formatRupiah(tInap)}</td><td class="text-right font-weight-bold">${formatRupiah(inapTotal)}</td></tr>`,
            `<tr><td>Transportasi &amp; Logistik</td><td class="text-muted">${itemCount} item rincian pada tabel di atas</td><td class="text-right font-weight-bold">${formatRupiah(transportTotal)}</td></tr>`,
        ];

        const bdEl = document.getElementById('editPekanLiveBreakdown');
        if (bdEl) {
            bdEl.innerHTML = breakdownRows.join('');
        }
        document.getElementById('editPekanLiveTotal').innerText = formatRupiah(sub);
    }

    function formatIsoToIndoDate(isoStr) {
        if (!isoStr || !/^\d{4}-\d{2}-\d{2}$/.test(isoStr)) return '';
        const parts = isoStr.split('-').map(Number);
        const dt = new Date(parts[0], parts[1] - 1, parts[2]);
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dd = String(parts[2]).padStart(2, '0');
        return `${days[dt.getDay()]}, ${dd} ${months[parts[1] - 1]} ${parts[0]}`;
    }

    function formatPeriodeRangeJs(startIso, endIso) {
        if (!startIso || !/^\d{4}-\d{2}-\d{2}$/.test(startIso)) return '';
        if (!endIso || !/^\d{4}-\d{2}-\d{2}$/.test(endIso) || endIso < startIso) endIso = startIso;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const p1 = startIso.split('-').map(Number);
        const p2 = endIso.split('-').map(Number);
        const d1 = String(p1[2]).padStart(2, '0');
        const d2 = String(p2[2]).padStart(2, '0');
        const m1 = months[p1[1] - 1] || '';
        const m2 = months[p2[1] - 1] || '';
        if (p1[0] === p2[0] && p1[1] === p2[1]) {
            return `${d1} - ${d2} ${m2} ${p2[0]}`;
        }
        if (p1[0] === p2[0]) {
            return `${d1} ${m1} - ${d2} ${m2} ${p2[0]}`;
        }
        return `${d1} ${m1} ${p1[0]} - ${d2} ${m2} ${p2[0]}`;
    }

    let currentSekolahMetaMap = {};

    function appendSekolahJadwalRow(s) {
        const sekTbody = document.getElementById('editSekolahJadwalBody');
        if (!sekTbody) return;
        const tr = document.createElement('tr');
        tr.setAttribute('data-npsn', String(s.npsn));
        tr.innerHTML = `
            <td class="p-1 align-middle">
                <input type="hidden" name="sekolah_npsn[]" value="${escapeHtml(s.npsn)}">
                <div class="font-weight-bold text-dark" style="line-height:1.2;">${escapeHtml(s.nama)}</div>
                <div class="text-muted" style="font-size:10px;">${escapeHtml(s.kecamatan || '')}, ${escapeHtml(s.kabupaten || '')}</div>
            </td>
            <td class="p-1 align-middle">
                <div class="input-group input-group-sm">
                    <input type="text" name="sekolah_tgl[]" class="form-control form-control-sm js-sek-tgl-text" value="${escapeHtml(s.jadwal_tgl || '')}" placeholder="mis. Jumat, 18 Des 2026">
                    <div class="input-group-append">
                        <input type="date" class="form-control form-control-sm js-sek-tgl-picker" style="width: 34px; padding: 0 2px; cursor: pointer;" title="Pilih tanggal dari kalender">
                    </div>
                </div>
            </td>
            <td class="p-1 align-middle">
                <input type="text" name="sekolah_inap[]" class="form-control form-control-sm" value="${escapeHtml(s.status_inap || '')}" placeholder="mis. Inap / PP Pekanbaru">
            </td>
        `;
        const txtInp = tr.querySelector('.js-sek-tgl-text');
        const dateInp = tr.querySelector('.js-sek-tgl-picker');
        if (dateInp && txtInp) {
            dateInp.addEventListener('change', function() {
                const formatted = formatIsoToIndoDate(this.value);
                if (formatted) txtInp.value = formatted;
            });
        }
        sekTbody.appendChild(tr);
    }

    function syncSekolahJadwalRowsFromSelect() {
        const selectEl = document.getElementById('editTripSekolahSelect');
        const sekTbody = document.getElementById('editSekolahJadwalBody');
        if (!selectEl || !sekTbody) return;

        // Simpan nilai inputan yang sedang ada agar tidak hilang saat menambah/mengurangi sekolah
        sekTbody.querySelectorAll('tr[data-npsn]').forEach(tr => {
            const nKey = tr.getAttribute('data-npsn');
            const tVal = tr.querySelector('input[name="sekolah_tgl[]"]')?.value || '';
            const iVal = tr.querySelector('input[name="sekolah_inap[]"]')?.value || '';
            if (nKey) {
                currentSekolahMetaMap[nKey] = { tgl: tVal, inap: iVal };
            }
        });

        const selectedNpsns = window.jQuery
            ? (window.jQuery(selectEl).val() || [])
            : Array.from(selectEl.selectedOptions || []).map(o => o.value);

        const catalog = (allData && allData.all_schools) || [];
        const defaultTgl = formatIsoToIndoDate(document.getElementById('editTripTglMulai')?.value || '');

        sekTbody.innerHTML = '';
        selectedNpsns.forEach(nKey => {
            const catItem = catalog.find(c => String(c.npsn) === String(nKey));
            if (!catItem) return;
            const prev = currentSekolahMetaMap[String(nKey)] || {};
            appendSekolahJadwalRow({
                npsn: catItem.npsn,
                nama: catItem.nama,
                kecamatan: catItem.kecamatan,
                kabupaten: catItem.kabupaten,
                jadwal_tgl: prev.tgl || defaultTgl,
                status_inap: prev.inap || catItem.default_inap || 'Inap Lokasi'
            });
        });

        const cntBadge = document.getElementById('editTripSekolahCountBadge');
        if (cntBadge) {
            cntBadge.innerText = `${selectedNpsns.length} Sekolah`;
        }
    }

    function populateSchoolMultiSelect(selectedNpsns, currentTripId) {
        const selectEl = document.getElementById('editTripSekolahSelect');
        if (!selectEl) return;

        // Petakan sekolah mana sudah dipakai tim lain untuk info bantu di dropdown
        const usedByMap = {};
        ((allData && allData.pekan) || []).forEach(t => {
            if (String(t.id) === String(currentTripId)) return;
            (t.sekolah || []).forEach(s => {
                if (!usedByMap[s.npsn]) usedByMap[s.npsn] = [];
                usedByMap[s.npsn].push(`T${t.id}`);
            });
        });

        const selectedSet = new Set((selectedNpsns || []).map(String));
        selectEl.innerHTML = '';

        // Kelompokkan sekolah berdasarkan Kabupaten/Kota
        const groupedByKab = new Map();
        ((allData && allData.all_schools) || []).forEach(sc => {
            const kab = String(sc.kabupaten || 'Lainnya').trim();
            if (!groupedByKab.has(kab)) {
                groupedByKab.set(kab, []);
            }
            groupedByKab.get(kab).push(sc);
        });

        groupedByKab.forEach((schools, kab) => {
            const og = document.createElement('optgroup');
            og.label = kab;
            schools.forEach(sc => {
                const opt = document.createElement('option');
                opt.value = String(sc.npsn);
                const kec = String(sc.kecamatan || '-').trim();
                const usedTag = usedByMap[sc.npsn] ? ` [di ${usedByMap[sc.npsn].join(', ')}]` : ' [Belum Terjadwal]';
                opt.textContent = `${sc.nama} — Kec. ${kec}, ${kab}${usedTag}`;
                opt.setAttribute('data-search', `${sc.nama || ''} ${kec} ${kab} ${sc.npsn || ''} ${sc.nama_paket || ''} ${usedTag}`.toLowerCase());
                if (selectedSet.has(String(sc.npsn))) {
                    opt.selected = true;
                }
                og.appendChild(opt);
            });
            selectEl.appendChild(og);
        });

        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
            const $el = window.jQuery(selectEl);
            if ($el.data('select2')) {
                $el.select2('destroy');
            }
            $el.select2({
                theme: 'bootstrap4',
                width: '100%',
                placeholder: 'Cari nama sekolah, kecamatan, kabupaten, atau NPSN...',
                closeOnSelect: false,
                dropdownParent: window.jQuery('#modalEditPekanRab'),
                matcher: function(params, data) {
                    const term = (params.term || '').trim().toLowerCase();
                    if (!term) return data;
                    const tokens = term.split(/\s+/).filter(Boolean);

                    // Tangani optgroup (rekursif ke children)
                    if (Array.isArray(data.children)) {
                        const matchedChildren = [];
                        data.children.forEach(child => {
                            const hay = ((child.element && child.element.getAttribute('data-search')) || child.text || '').toLowerCase();
                            if (tokens.every(tk => hay.includes(tk))) {
                                matchedChildren.push(child);
                            }
                        });
                        if (matchedChildren.length > 0) {
                            const copy = Object.assign({}, data);
                            copy.children = matchedChildren;
                            return copy;
                        }
                        return null;
                    }

                    const hay = ((data.element && data.element.getAttribute('data-search')) || data.text || '').toLowerCase();
                    return tokens.every(tk => hay.includes(tk)) ? data : null;
                }
            });
            $el.val(Array.from(selectedSet)).trigger('change.select2');
        }
    }

    function openEditPekanModal(pekanId) {
        if (!allData) return;
        const cfg = allData.rab_config || {};
        const isCreate = (pekanId === null || pekanId === undefined || pekanId === '');
        const p = isCreate ? null : (allData.pekan || []).find(item => String(item.id) === String(pekanId));
        if (!isCreate && !p) return;

        const r = p ? (p.rab || {}) : {};
        const nextNum = (allData.pekan || []).length + 1;
        const palette = ['#D81B60', '#1E88E5', '#00ACC1', '#43A047', '#8E24AA', '#FB8C00', '#3949AB', '#E53935', '#00897B', '#F4511E'];

        const titleEl = document.getElementById('modalEditPekanRabLabel');
        if (titleEl) {
            titleEl.innerHTML = isCreate
                ? '<i class="fas fa-plus-circle text-success mr-1"></i> Tambah Tim / Kunjungan Baru'
                : `<i class="fas fa-edit text-primary mr-1"></i> Edit Tim &amp; Rincian RAB`;
        }

        const delBtn = document.getElementById('btnDeleteTrip');
        if (delBtn) {
            delBtn.classList.toggle('d-none', isCreate);
        }

        document.getElementById('editTripId').value = p ? p.id : '';
        document.getElementById('editPekanId').value = p ? p.id : '';
        const origIdEl = document.getElementById('editPekanOrigId');
        if (origIdEl) origIdEl.value = p ? (p.orig_id ?? p.id) : '';

        document.getElementById('editTripNama').value = p ? (p.label || '') : `Tim ${nextNum}: `;
        document.getElementById('editTripRouteType').value = p ? (p.route_type || 'darat') : 'darat';
        document.getElementById('editTripColor').value = p ? (p.color || '#1E88E5') : palette[(nextNum - 1) % palette.length];

        const tMulai = p && p.tgl_mulai ? p.tgl_mulai : '2026-12-14';
        const tSelesai = p && p.tgl_selesai ? p.tgl_selesai : '2026-12-16';
        document.getElementById('editTripTglMulai').value = tMulai;
        document.getElementById('editTripTglSelesai').value = tSelesai;
        document.getElementById('editPekanPeriode').value = p ? (p.periode || '') : formatPeriodeRangeJs(tMulai, tSelesai);
        document.getElementById('editPekanHari').value = p ? (r.hari_dinas ?? 0) : 3;
        document.getElementById('editPekanMalam').value = p ? (r.malam_inap ?? 0) : 2;
        const kamarManualInit = p ? Number(r.jumlah_kamar_manual || 0) : 0;
        document.getElementById('editPekanKamar').value = kamarManualInit > 0 ? kamarManualInit : '';

        const anggotaInit = p
            ? (Array.isArray(r.anggota) && r.anggota.length > 0 ? r.anggota : (Array.isArray(p.anggota) && p.anggota.length > 0 ? p.anggota : (cfg.tim_inti || [])))
            : (cfg.tim_inti || []);
        populateMemberMultiSelect('editPekanAnggota', '#modalEditPekanRab', anggotaInit);

        // Siapkan map jadwal sekolah eksisting
        currentSekolahMetaMap = {};
        const selectedNpsns = [];
        if (p && Array.isArray(p.sekolah)) {
            p.sekolah.forEach(s => {
                selectedNpsns.push(String(s.npsn));
                currentSekolahMetaMap[String(s.npsn)] = {
                    tgl: s.jadwal_tgl || '',
                    inap: s.status_inap || ''
                };
            });
        }
        populateSchoolMultiSelect(selectedNpsns, p ? p.id : '');
        syncSekolahJadwalRowsFromSelect();

        const tbody = document.getElementById('editTransportItemsBody');
        if (tbody) {
            tbody.innerHTML = '';
            const items = p && Array.isArray(r.transport_items) ? r.transport_items : [];
            items.forEach(it => addTransportItemRow(it, false));
        }

        updateEditPekanLiveTotal();
        if (window.jQuery) {
            window.jQuery('#modalEditPekanRab').modal('show');
        }
    }

    // Auto-hitung periode & hari dinas saat tanggal mulai/selesai diubah
    function onTripDateRangeChanged() {
        const sVal = document.getElementById('editTripTglMulai')?.value || '';
        const eEl = document.getElementById('editTripTglSelesai');
        if (!sVal || !eEl) return;
        if (!eEl.value || eEl.value < sVal) {
            eEl.value = sVal;
        }
        const eVal = eEl.value;
        document.getElementById('editPekanPeriode').value = formatPeriodeRangeJs(sVal, eVal);
        const d1 = new Date(sVal + 'T00:00:00');
        const d2 = new Date(eVal + 'T00:00:00');
        const diffDays = Math.max(1, Math.round((d2 - d1) / 86400000) + 1);
        document.getElementById('editPekanHari').value = diffDays;
        document.getElementById('editPekanMalam').value = Math.max(0, diffDays - 1);
        updateEditPekanLiveTotal();
    }

    const tMulaiEl = document.getElementById('editTripTglMulai');
    const tSelesaiEl = document.getElementById('editTripTglSelesai');
    if (tMulaiEl) tMulaiEl.addEventListener('change', onTripDateRangeChanged);
    if (tSelesaiEl) tSelesaiEl.addEventListener('change', onTripDateRangeChanged);

    document.querySelectorAll('.js-open-add-trip').forEach(btn => {
        btn.addEventListener('click', function() {
            openEditPekanModal(null);
        });
    });

    const btnDeleteTripEl = document.getElementById('btnDeleteTrip');
    if (btnDeleteTripEl) {
        btnDeleteTripEl.addEventListener('click', async function() {
            const tid = document.getElementById('editTripId')?.value;
            if (!tid) return;
            if (!confirm('Hapus jadwal tim ini beserta rincian RAB-nya?')) return;
            const btn = this;
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menghapus...';
            try {
                const fd = new FormData();
                fd.append('mode', 'trip_delete');
                fd.append('trip_id', tid);
                fd.append(csrfTokenName, csrfTokenValue);
                const res = await fetch(rabSaveUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                });
                const json = await res.json();
                if (json.csrf_hash) csrfTokenValue = json.csrf_hash;
                if (res.ok && json.status === 'ok' && json.data) {
                    applyUpdatedPayload(json.data);
                    if (window.jQuery) window.jQuery('#modalEditPekanRab').modal('hide');
                } else {
                    alert(json.message || 'Gagal menghapus tim.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
        });
    }

    const btnAddTransportRowEl = document.getElementById('btnAddTransportRow');
    if (btnAddTransportRowEl) {
        btnAddTransportRowEl.addEventListener('click', function() {
            const cfg = (allData && allData.rab_config) || {};
            const members = getSelectedPekanMembers();
            const curPersonil = members.length > 0 ? members.length : Number(cfg.jumlah_personil ?? 4);
            addTransportItemRow({
                kategori: 'travel',
                uraian: '',
                qty: curPersonil,
                kali: 2,
                harga: 0
            }, true);
        });
    }

    document.querySelectorAll('.js-pekan-calc').forEach(inp => {
        inp.addEventListener('input', updateEditPekanLiveTotal);
    });

    if (window.jQuery) {
        window.jQuery('#editPekanAnggota').on('change', updateEditPekanLiveTotal);
        window.jQuery('#editTripSekolahSelect').on('change', syncSekolahJadwalRowsFromSelect);
        window.jQuery('#editGlobalTim').on('change', function() {
            const vals = window.jQuery(this).val();
            if (Array.isArray(vals) && vals.length > 0) {
                document.getElementById('editGlobalPersonil').value = vals.length;
                document.getElementById('editGlobalKamar').value = Math.ceil(vals.length / 2);
            }
        });
    } else {
        document.getElementById('editPekanAnggota').addEventListener('change', updateEditPekanLiveTotal);
        document.getElementById('editTripSekolahSelect').addEventListener('change', syncSekolahJadwalRowsFromSelect);
    }

    function updateSwapPreview() {
        const selA = document.getElementById('swapPekanA');
        const selB = document.getElementById('swapPekanB');
        const box = document.getElementById('swapPreviewBox');
        const btn = document.getElementById('btnSubmitSwapPekan');
        if (!selA || !selB || !box || !allData) return;

        const idA = String(selA.value);
        const idB = String(selB.value);
        const pA = (allData.pekan || []).find(item => String(item.id) === idA);
        const pB = (allData.pekan || []).find(item => String(item.id) === idB);

        if (!pA || !pB || idA === idB) {
            box.className = 'alert alert-warning py-2 px-3 small mb-0 mt-1';
            box.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Pilih dua pekan yang berbeda untuk ditukar.';
            if (btn) btn.disabled = true;
            return;
        }

        const nameA = pA.label.replace(/^Pekan \d+:\s*/, '');
        const nameB = pB.label.replace(/^Pekan \d+:\s*/, '');
        box.className = 'alert alert-info py-2 px-3 small mb-0 mt-1';
        box.innerHTML = `
            <div><strong>Hasil Penukaran:</strong></div>
            <div class="mt-1">&bull; <strong>Pekan ${pA.id}</strong> (${escapeHtml(pA.bulan_label)}): <strong>${escapeHtml(nameB)}</strong></div>
            <div>&bull; <strong>Pekan ${pB.id}</strong> (${escapeHtml(pB.bulan_label)}): <strong>${escapeHtml(nameA)}</strong></div>
        `;
        if (btn) btn.disabled = false;
    }

    const btnOpenSwapModalEl = document.getElementById('btnOpenSwapModal');
    if (btnOpenSwapModalEl) {
        btnOpenSwapModalEl.addEventListener('click', function() {
            if (!allData || !Array.isArray(allData.pekan)) return;
            const selA = document.getElementById('swapPekanA');
            const selB = document.getElementById('swapPekanB');
            const resetBtn = document.getElementById('btnResetSwapOrder');

            const optsHtml = allData.pekan.map(p =>
                `<option value="${p.id}">${escapeHtml(p.label)} (${escapeHtml(p.periode)})</option>`
            ).join('');
            selA.innerHTML = optsHtml;
            selB.innerHTML = optsHtml;
            if (allData.pekan.length >= 2) {
                selA.value = String(allData.pekan[0].id);
                selB.value = String(allData.pekan[1].id);
            }
            if (resetBtn) {
                resetBtn.classList.toggle('d-none', !allData.is_order_swapped);
            }
            updateSwapPreview();
            if (window.jQuery) {
                window.jQuery('#modalSwapPekan').modal('show');
            }
        });
    }

    const swapAEl = document.getElementById('swapPekanA');
    const swapBEl = document.getElementById('swapPekanB');
    if (swapAEl) swapAEl.addEventListener('change', updateSwapPreview);
    if (swapBEl) swapBEl.addEventListener('change', updateSwapPreview);

    const formSwapPekanEl = document.getElementById('formSwapPekan');
    if (formSwapPekanEl) {
        formSwapPekanEl.addEventListener('submit', function(e) {
            e.preventDefault();
            submitRabForm(this, 'btnSubmitSwapPekan', '#modalSwapPekan');
        });
    }

    const btnResetSwapOrderEl = document.getElementById('btnResetSwapOrder');
    if (btnResetSwapOrderEl) {
        btnResetSwapOrderEl.addEventListener('click', async function() {
            if (!confirm('Kembalikan urutan jadwal 8 pekan ke urutan default?')) return;
            const btn = this;
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
            try {
                const fd = new FormData();
                fd.append('mode', 'reset_order');
                fd.append(csrfTokenName, csrfTokenValue);
                const res = await fetch(rabSaveUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                });
                const json = await res.json();
                if (json.csrf_hash) csrfTokenValue = json.csrf_hash;
                if (res.ok && json.status === 'ok' && json.data) {
                    applyUpdatedPayload(json.data);
                    if (window.jQuery) window.jQuery('#modalSwapPekan').modal('hide');
                } else {
                    alert(json.message || 'Gagal mengembalikan urutan jadwal.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
        });
    }

    document.getElementById('btnOpenGlobalRabModal').addEventListener('click', function() {
        if (!allData || !allData.rab_config) return;
        const cfg = allData.rab_config;
        document.getElementById('editGlobalPersonil').value = cfg.jumlah_personil ?? 4;
        document.getElementById('editGlobalKamar').value = cfg.jumlah_kamar ?? 2;
        document.getElementById('editGlobalSewa').value = cfg.tarif_sewa_kendaraan ?? 950000;
        document.getElementById('editGlobalHarian').value = cfg.tarif_harian ?? 370000;
        document.getElementById('editGlobalPenginapan').value = cfg.tarif_penginapan ?? 852000;
        document.getElementById('editGlobalLokal').value = cfg.tarif_transport_lokal ?? 99000;
        const pgEl = document.getElementById('editGlobalPeriodeGlobal');
        if (pgEl) {
            pgEl.value = allData.periode_global || '14 Des 2026 – 04 Feb 2027';
        }
        populateMemberMultiSelect('editGlobalTim', '#modalEditGlobalRab', cfg.tim_inti || []);
        if (window.jQuery) {
            window.jQuery('#modalEditGlobalRab').modal('show');
        }
    });

    function applyUpdatedPayload(newData) {
        allData = newData;
        const savedBulan = currentFilteredBulan;
        const savedPekan = currentFilteredPekan;
        populateHeaderAndFilter(allData);
        const selectBulanEl = document.getElementById('selectBulan');
        if (selectBulanEl && [...selectBulanEl.options].some(o => o.value === String(savedBulan))) {
            selectBulanEl.value = String(savedBulan);
            currentFilteredBulan = String(savedBulan);
            refreshSelect2(selectBulanEl);
        } else {
            currentFilteredBulan = 'all';
        }
        populatePekanOptions(allData, currentFilteredBulan);
        const selectPekanEl = document.getElementById('selectPekan');
        if (selectPekanEl && [...selectPekanEl.options].some(o => o.value === String(savedPekan))) {
            selectPekanEl.value = String(savedPekan);
            currentFilteredPekan = String(savedPekan);
            refreshSelect2(selectPekanEl);
        } else {
            currentFilteredPekan = 'all';
        }
        renderAllViews();
    }

    async function submitRabForm(formEl, submitBtnId, modalId) {
        const btn = document.getElementById(submitBtnId);
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';

        try {
            const fd = new FormData(formEl);
            fd.append(csrfTokenName, csrfTokenValue);

            const res = await fetch(rabSaveUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const json = await res.json();
            if (json.csrf_hash) {
                csrfTokenValue = json.csrf_hash;
            }
            if (!res.ok || json.status !== 'ok') {
                alert(json.message || 'Gagal menyimpan perubahan RAB.');
                return;
            }
            if (json.data) {
                applyUpdatedPayload(json.data);
            }
            if (window.jQuery) {
                window.jQuery(modalId).modal('hide');
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan koneksi saat menyimpan RAB.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    }

    document.getElementById('formEditPekanRab').addEventListener('submit', function(e) {
        e.preventDefault();
        submitRabForm(this, 'btnSavePekanRab', '#modalEditPekanRab');
    });

    document.getElementById('formEditGlobalRab').addEventListener('submit', function(e) {
        e.preventDefault();
        submitRabForm(this, 'btnSaveGlobalRab', '#modalEditGlobalRab');
    });

    document.getElementById('btnResetRabDefault').addEventListener('click', async function() {
        if (!confirm('Kembalikan seluruh pengaturan & rincian RAB ke nilai default?')) return;
        const btn = this;
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mereset...';

        try {
            const fd = new FormData();
            fd.append(csrfTokenName, csrfTokenValue);
            const res = await fetch(rabResetUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const json = await res.json();
            if (json.csrf_hash) {
                csrfTokenValue = json.csrf_hash;
            }
            if (json.status === 'ok' && json.data) {
                applyUpdatedPayload(json.data);
                if (window.jQuery) {
                    window.jQuery('#modalEditGlobalRab').modal('hide');
                }
            } else {
                alert(json.message || 'Gagal mereset RAB.');
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat mereset RAB.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    });

    const baseExportExcelUrl = '<?= site_url("admin/dashboard/map-perjalanan-export-excel"); ?>';
    const baseExportPdfUrl = '<?= site_url("admin/dashboard/map-perjalanan-export-pdf"); ?>';
    let currentExportOrientation = 'landscape';

    function buildExportQuery(extraParams) {
        const params = new URLSearchParams();
        if (currentFilteredBulan && currentFilteredBulan !== 'all') {
            params.set('bulan', currentFilteredBulan);
        }
        if (currentFilteredPekan && currentFilteredPekan !== 'all') {
            params.set('pekan', currentFilteredPekan);
        }
        params.set('orientation', currentExportOrientation || 'landscape');
        if (extraParams) {
            Object.keys(extraParams).forEach(k => params.set(k, extraParams[k]));
        }
        return '?' + params.toString();
    }

    function syncExportLinks() {
        const query = buildExportQuery();

        document.querySelectorAll('.js-export-excel').forEach(el => {
            el.setAttribute('href', baseExportExcelUrl + query);
        });
        document.querySelectorAll('.js-export-pdf').forEach(el => {
            el.setAttribute('href', baseExportPdfUrl + query);
        });
    }

    function loadPreviewPdf() {
        const iframe = document.getElementById('iframePreviewPdf');
        const overlay = document.getElementById('previewLoadingOverlay');
        const badge = document.getElementById('previewFilterBadge');

        if (badge) {
            const parts = [];
            if (currentFilteredBulan && currentFilteredBulan !== 'all' && allData) {
                const bOpt = (allData.bulan_options || []).find(b => b.kode === currentFilteredBulan);
                parts.push(bOpt ? bOpt.label : currentFilteredBulan);
            }
            if (currentFilteredPekan && currentFilteredPekan !== 'all') {
                parts.push('Pekan ' + currentFilteredPekan);
            }
            const scopeLabel = parts.length > 0 ? parts.join(' • ') : 'Semua Pekan';
            badge.innerText = `${scopeLabel} (${currentExportOrientation === 'portrait' ? 'Portrait' : 'Landscape'})`;
        }

        if (overlay) {
            overlay.classList.remove('d-none');
            overlay.classList.add('d-flex');
        }
        if (iframe) {
            iframe.src = baseExportPdfUrl + buildExportQuery({ inline: '1', _t: String(Date.now()) });
        }
    }

    const previewIframeEl = document.getElementById('iframePreviewPdf');
    if (previewIframeEl) {
        previewIframeEl.addEventListener('load', function() {
            const overlay = document.getElementById('previewLoadingOverlay');
            if (overlay) {
                overlay.classList.remove('d-flex');
                overlay.classList.add('d-none');
            }
        });
    }

    document.querySelectorAll('.js-preview-export').forEach(btn => {
        btn.addEventListener('click', function() {
            syncExportLinks();
            loadPreviewPdf();
            if (window.jQuery) {
                window.jQuery('#modalPreviewExport').modal('show');
            }
        });
    });

    function renderAllViews() {
        if (!allData) return;
        const filteredPekan = getFilteredPekan(allData.pekan, currentFilteredBulan, currentFilteredPekan);
        syncExportLinks();
        renderMapData(filteredPekan);
        renderTimeline(filteredPekan);
        renderRab(allData, filteredPekan);
    }

    // Segmented Toggle Orientasi (Landscape / Portrait)
    document.querySelectorAll('.js-orient-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const val = this.getAttribute('data-orientation') === 'portrait' ? 'portrait' : 'landscape';
            currentExportOrientation = val;
            document.querySelectorAll('.js-orient-btn').forEach(b => {
                const isActive = (b.getAttribute('data-orientation') === val);
                b.classList.toggle('btn-dark', isActive);
                b.classList.toggle('active', isActive);
                b.classList.toggle('btn-outline-dark', !isActive);
            });
            syncExportLinks();
            const modalEl = document.getElementById('modalPreviewExport');
            if (modalEl && modalEl.classList.contains('show')) {
                loadPreviewPdf();
            }
        });
    });

    function onBulanChanged(val) {
        currentFilteredBulan = val || 'all';
        currentFilteredPekan = 'all';
        if (allData) {
            populatePekanOptions(allData, currentFilteredBulan);
            renderAllViews();
        }
    }

    function onPekanChanged(val) {
        currentFilteredPekan = val || 'all';
        renderAllViews();
    }

    // Filter Change Events (support native & jQuery/Select2)
    if (window.jQuery) {
        window.jQuery('#selectBulan').on('change', function() {
            onBulanChanged(this.value);
        });
        window.jQuery('#selectPekan').on('change', function() {
            onPekanChanged(this.value);
        });
    } else {
        document.getElementById('selectBulan').addEventListener('change', function(e) {
            onBulanChanged(e.target.value);
        });
        document.getElementById('selectPekan').addEventListener('change', function(e) {
            onPekanChanged(e.target.value);
        });
    }

    // Toggle Garis Jalan Raya (OSRM)
    document.getElementById('toggleRoadRouting').addEventListener('change', function(e) {
        followRoads = e.target.checked;
        if (allData) {
            const filteredPekan = getFilteredPekan(allData.pekan, currentFilteredBulan, currentFilteredPekan);
            renderMapData(filteredPekan);
        }
    });

    // Toggle Badges Ikon Transportasi (Mobil / Kapal)
    document.getElementById('toggleTransportBadges').addEventListener('change', function(e) {
        if (e.target.checked) {
            map.addLayer(badgesLayer);
        } else {
            map.removeLayer(badgesLayer);
        }
    });

    // Toggle Pelabuhan Transit Hubs
    document.getElementById('toggleHubs').addEventListener('change', function(e) {
        if (e.target.checked) {
            map.addLayer(hubsLayer);
        } else {
            map.removeLayer(hubsLayer);
        }
    });

    // Reset View Button
    document.getElementById('btnResetView').addEventListener('click', function() {
        currentFilteredBulan = 'all';
        currentFilteredPekan = 'all';
        const selectBulanEl = document.getElementById('selectBulan');
        selectBulanEl.value = 'all';
        refreshSelect2(selectBulanEl);
        if (allData) {
            populatePekanOptions(allData, 'all');
            renderAllViews();
        }
    });
});
</script>
<?= $this->endSection(); ?>
