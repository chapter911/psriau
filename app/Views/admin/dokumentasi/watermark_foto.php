<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= esc(media_url('assets/leaflet/leaflet.css')); ?>">

<!-- HEADER SECTION -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card shadow-sm border-0 header-banner-card">
            <div class="card-body p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div class="mb-2 mb-md-0">
                    <div class="d-flex align-items-center">
                        <div class="header-icon-box mr-3">
                            <i class="fas fa-camera-retro"></i>
                        </div>
                        <div>
                            <h3 class="font-weight-bold text-dark mb-1 h5 h4-md">
                                Watermark Foto Lapangan <span class="badge badge-primary font-weight-normal ml-2">TimeMark Studio</span>
                            </h3>
                            <p class="text-muted small mb-0">
                                Sematkan stempel waktu, tanggal, lokasi GPS, dan identitas instansi secara profesional dengan dukungan batch upload &amp; ZIP.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge badge-light border text-dark px-3 py-2 shadow-xs mr-2">
                        <i class="fas fa-shield-alt text-primary mr-1"></i> Hak Akses: <?= !empty($permissions['add']) || !empty($permissions['edit']) ? 'Pemroses Aktif' : 'Hanya Lihat' ?>
                    </span>
                    <a href="<?= site_url('/admin/tutorial'); ?>" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-question-circle mr-1"></i> Tutorial
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="watermarkForm" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row">
        <!-- =================================================================== -->
        <!-- KOLOM KIRI: WIZARD STEP CONTROL PANEL (OPSI 1)                     -->
        <!-- =================================================================== -->
        <div class="col-lg-6 col-xl-6 mb-4">
            <div class="card shadow-sm border-0 studio-control-card">
                <!-- WIZARD STEP NAVIGATION TABS -->
                <div class="card-header bg-white border-bottom p-2 p-md-3">
                    <div class="wizard-steps-nav d-flex" role="tablist">
                        <button type="button" class="wizard-step-btn flex-fill btn btn-sm active" data-step="1" id="tabBtnStep1">
                            <span class="step-num mr-1">1</span>
                            <span class="step-label">Foto &amp; Format</span>
                        </button>
                        <button type="button" class="wizard-step-btn flex-fill btn btn-sm text-muted" data-step="2" id="tabBtnStep2">
                            <span class="step-num mr-1">2</span>
                            <span class="step-label">Waktu &amp; Lokasi</span>
                        </button>
                        <button type="button" class="wizard-step-btn flex-fill btn btn-sm text-muted" data-step="3" id="tabBtnStep3">
                            <span class="step-num mr-1">3</span>
                            <span class="step-label">Logo &amp; Proses</span>
                        </button>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <!-- ======================================================= -->
                    <!-- LANGKAH 1: PILIH FORMAT & UNGGAH FOTO                   -->
                    <!-- ======================================================= -->
                    <div class="wizard-step-pane active" id="wizardStepPane1">
                        <!-- 1.1 Format Template TimeMark -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold text-dark small mb-0">
                                <i class="fas fa-palette text-primary mr-1"></i> Pilih Format Watermark:
                            </label>
                            <span class="badge badge-light border text-muted" id="activeTemplateBadge">Marki Minimalis</span>
                        </div>

                        <div class="row mb-2">
                            <!-- Template 1: Marki (Default) -->
                            <div class="col-md-4 col-12 mb-2">
                                <label class="template-card active w-100 p-2 border rounded text-left cursor-pointer position-relative mb-0 shadow-xs h-100" data-val="marki">
                                    <input type="radio" name="template" value="marki" checked class="d-none">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="font-weight-bold text-primary small"><i class="fas fa-bolt mr-1"></i> Marki</span>
                                        <span class="badge badge-primary check-badge"><i class="fas fa-check"></i></span>
                                    </div>
                                    <div class="template-mini-preview bg-dark text-white p-2 rounded small">
                                        <div class="font-weight-bold text-white" style="font-size: 14px; line-height: 1.05;">09:00</div>
                                        <div class="text-light" style="font-size: 8.5px; border-bottom: 1.5px solid #fff; padding-bottom: 2px; margin-bottom: 3px;">Sabtu 12-12-2026</div>
                                        <div class="text-truncate text-white" style="font-size: 8.5px;"><i class="fas fa-map-marker-alt mr-1"></i>Pekanbaru, Riau</div>
                                        <div class="text-truncate text-light" style="font-size: 8px;"><i class="fas fa-map mr-1"></i>0.5071°N, 101.4478°E</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="badge badge-success text-white font-weight-bold" style="font-size: 8px;">DEFAULT</span>
                                        <small class="text-muted" style="font-size: 10px;">Minimalis bersih</small>
                                    </div>
                                </label>
                            </div>

                            <!-- Template 2: Timemark -->
                            <div class="col-md-4 col-12 mb-2">
                                <label class="template-card w-100 p-2 border rounded text-left cursor-pointer position-relative mb-0 shadow-xs h-100" data-val="timemark">
                                    <input type="radio" name="template" value="timemark" class="d-none">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="font-weight-bold text-dark small"><i class="fas fa-clock mr-1"></i> Timemark</span>
                                        <span class="badge badge-primary check-badge d-none"><i class="fas fa-check"></i></span>
                                    </div>
                                    <div class="template-mini-preview bg-dark text-white p-2 rounded small">
                                        <div class="d-inline-flex align-items-center bg-white rounded px-1 py-0 mb-1" style="line-height: 1.15;">
                                            <span style="display:inline-block;width:3px;height:10px;background:#f5b819;border-radius:2px;margin-right:4px;"></span>
                                            <span class="font-weight-bold" style="color:#0d234a;font-size:11.5px;">18:41</span>
                                        </div>
                                        <div style="border-left: 2.5px solid #f5b819; padding-left: 5px;">
                                            <div class="font-weight-bold text-white text-truncate" style="font-size: 8.5px;">Minggu, 13 Desember 2026</div>
                                            <div class="text-light text-truncate" style="font-size: 8px;">Pekanbaru, Riau</div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="badge badge-info text-white" style="font-size: 8px;">MODERN</span>
                                        <small class="text-muted" style="font-size: 10px;">Pill jam &amp; bar kiri</small>
                                    </div>
                                </label>
                            </div>

                            <!-- Template 3: Klasik PU -->
                            <div class="col-md-4 col-12 mb-2">
                                <label class="template-card w-100 p-2 border rounded text-left cursor-pointer position-relative mb-0 shadow-xs h-100" data-val="classic">
                                    <input type="radio" name="template" value="classic" class="d-none">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="font-weight-bold text-dark small"><i class="fas fa-signature mr-1"></i> Klasik PU</span>
                                        <span class="badge badge-primary check-badge d-none"><i class="fas fa-check"></i></span>
                                    </div>
                                    <div class="template-mini-preview bg-dark text-white p-2 rounded small">
                                        <div class="d-inline-block bg-white rounded-pill px-2 mb-1 font-weight-bold" style="color:#0c356a;font-size:6.5px;line-height:1.35;">KEMENTERIAN PU</div>
                                        <div class="d-flex align-items-center">
                                            <span class="font-weight-bold text-white" style="font-size: 12px; line-height: 1;">15:06</span>
                                            <span style="display:inline-block;width:2px;height:12px;background:#fdb813;margin:0 5px;"></span>
                                            <span class="text-white" style="font-size: 7.5px; line-height: 1.05;">27/10/2026<br>Selasa</span>
                                        </div>
                                        <div class="text-truncate text-white mt-1" style="font-size: 8px;"><i class="fas fa-map-marker-alt text-warning mr-1"></i>Kota Pekanbaru</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 8px;">RESMI PU</span>
                                        <small class="text-muted" style="font-size: 10px;">Kapsul instansi</small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 1.1b Opsi Tambahan: Tampilkan Mini Peta GPS -->
                        <div class="bg-light border rounded p-2 px-3 mb-3 d-flex justify-content-between align-items-center shadow-xs">
                            <div class="pr-2">
                                <div class="small font-weight-bold text-dark">
                                    <i class="fas fa-map-marked-alt text-success mr-1"></i> Tampilkan Mini Peta Lokasi GPS
                                </div>
                                <small class="text-muted d-block" style="font-size: 10.5px;">
                                    Sematkan kotak peta titik koordinat GPS dengan pin merah di pojok kanan bawah foto.
                                </small>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="showMiniMap" name="show_minimap" value="1">
                                <label class="custom-control-label font-weight-bold small text-success" for="showMiniMap" style="cursor: pointer;">Aktif</label>
                            </div>
                        </div>

                        <!-- 1.2 Area Unggah Foto / File ZIP -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold text-dark small mb-0">
                                <i class="fas fa-cloud-upload-alt text-primary mr-1"></i> Unggah Foto Dokumentasi:
                            </label>
                            <span class="badge badge-secondary" id="fileCountBadge">Belum ada file</span>
                        </div>

                        <div class="upload-dropzone border border-dashed rounded p-3 text-center cursor-pointer mb-2" id="dropzoneArea">
                            <div class="dropzone-icon mb-2">
                                <i class="fas fa-images fa-2x text-primary"></i>
                            </div>
                            <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 0.95rem;">Tarik &amp; Lepas Foto atau Folder ke Sini</h6>
                            <p class="text-muted small mb-2" style="font-size: 11px;">
                                Format didukung: <strong>JPG, PNG, WebP, iPhone (HEIC/HEIF)</strong>, arsip <strong>.ZIP</strong>, atau <strong>pilih folder langsung</strong>
                            </p>
                            <div class="d-flex justify-content-center align-items-center flex-wrap">
                                <button type="button" class="btn btn-outline-primary btn-sm px-3 shadow-xs m-1" onclick="$('#fileInput').click()">
                                    <i class="fas fa-images mr-1"></i> Pilih Berkas Foto
                                </button>
                                <button type="button" class="btn btn-outline-info btn-sm px-3 shadow-xs m-1" id="btnPilihFolder" onclick="$('#folderInput').click()">
                                    <i class="fas fa-folder-open mr-1"></i> Pilih Satu Folder
                                </button>
                            </div>
                            <input type="file" id="fileInput" name="foto_upload[]" multiple accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.HEIC,.heif,.HEIF,.zip" class="d-none">
                            <input type="file" id="folderInput" webkitdirectory directory multiple class="d-none">
                        </div>

                        <div id="fileSelectedList" class="card bg-white border p-2 mb-2 shadow-xs" style="display: none;"></div>
                        <div id="largeFileAlert" class="alert alert-warning py-2 px-3 small text-dark mb-3 shadow-xs" style="display: none;"></div>

                        <!-- Navigasi Langkah 1 -->
                        <div class="d-flex justify-content-end mt-3 pt-2 border-top">
                            <button type="button" class="btn btn-primary px-4 font-weight-bold btn-next-step" data-target="2">
                                Lanjut: Waktu &amp; Lokasi <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ======================================================= -->
                    <!-- LANGKAH 2: PENGATURAN WAKTU, LOKASI & METADATA EXIF    -->
                    <!-- ======================================================= -->
                    <div class="wizard-step-pane d-none" id="wizardStepPane2">
                        <!-- Alert Status EXIF Auto-Detect -->
                        <div class="alert alert-info py-2 px-3 small mb-3 border-0 shadow-xs" id="exifStatusAlert">
                            <i class="fas fa-magic mr-1"></i> <strong>Deteksi Otomatis:</strong> Sistem membaca tanggal, jam, dan lokasi GPS dari EXIF file foto. Anda dapat menyesuaikan atau mengubah tanggal, jam, alamat, atau koordinat di bawah ini.
                        </div>

                        <!-- 2.1 Pengaturan Tanggal & Waktu Foto -->
                        <div class="card bg-light border-0 rounded-lg p-3 mb-3 shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-weight-bold text-dark small">
                                    <i class="fas fa-calendar-alt text-warning mr-1"></i> Tanggal &amp; Waktu Foto
                                </span>
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-info btn-xs mr-2 font-weight-bold d-none" id="btnTimeFromExif" title="Kembalikan tanggal & jam sesuai EXIF foto">
                                        <i class="fas fa-undo mr-1"></i> Pulihkan Waktu EXIF (Semua)
                                    </button>
                                </div>
                            </div>

                            <!-- Baris Input Tanggal & Jam dengan Opsi Independen -->
                            <div class="row mb-2">
                                <!-- Kolom Pengaturan Tanggal -->
                                <div class="col-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="manualDate" class="small font-weight-bold text-dark mb-0" style="font-size: 11px;">
                                            <i class="far fa-calendar-alt text-primary mr-1"></i> Tanggal Foto:
                                        </label>
                                        <button type="button" class="btn btn-link btn-xs p-0 text-info d-none font-weight-bold" id="btnRestoreDateExif" title="Kembalikan tanggal asli EXIF" style="font-size: 10px;">
                                            <i class="fas fa-undo mr-1"></i>EXIF
                                        </button>
                                    </div>
                                    <input type="date" class="form-control form-control-sm" id="manualDate" name="manual_date" value="<?= date('Y-m-d') ?>">
                                    <div class="custom-control custom-switch mt-1 pt-1 bg-white px-2 py-1 rounded border">
                                        <input type="checkbox" class="custom-control-input" id="useExifDate" name="use_exif_date" value="1" checked>
                                        <label class="custom-control-label small font-weight-bold text-muted" for="useExifDate" id="labelUseExifDate" style="font-size: 10.5px; cursor: pointer;">
                                            Gunakan Tanggal EXIF
                                        </label>
                                    </div>
                                </div>

                                <!-- Kolom Pengaturan Jam -->
                                <div class="col-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="manualTime" class="small font-weight-bold text-dark mb-0" style="font-size: 11px;">
                                            <i class="far fa-clock text-warning mr-1"></i> Jam Foto:
                                        </label>
                                        <div class="d-flex align-items-center">
                                            <button type="button" class="btn btn-link btn-xs p-0 text-info mr-2 d-none font-weight-bold" id="btnRestoreTimeExif" title="Kembalikan jam asli EXIF" style="font-size: 10px;">
                                                <i class="fas fa-undo mr-1"></i>EXIF
                                            </button>
                                            <button type="button" class="btn btn-link btn-xs p-0 text-primary font-weight-bold" id="btnNow" title="Set ke jam sekarang" style="font-size: 10px;">
                                                <i class="fas fa-clock mr-1"></i>Sekarang
                                            </button>
                                        </div>
                                    </div>
                                    <input type="time" class="form-control form-control-sm" id="manualTime" name="manual_time" value="<?= date('H:i') ?>">
                                    <div class="custom-control custom-switch mt-1 pt-1 bg-white px-2 py-1 rounded border">
                                        <input type="checkbox" class="custom-control-input" id="useExifTime" name="use_exif_time" value="1" checked>
                                        <label class="custom-control-label small font-weight-bold text-muted" for="useExifTime" id="labelUseExifTime" style="font-size: 10.5px; cursor: pointer;">
                                            Gunakan Jam EXIF
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Kotak Acuan Rentang Waktu Foto (Awal & Akhir) -->
                            <div class="bg-white border rounded p-2 mb-2 shadow-xs d-none" id="batchTimeReferenceBox" style="font-size: 11px;">
                                <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-history text-info mr-1"></i> Acuan Rentang Waktu Foto
                                    </span>
                                    <span class="badge badge-info" id="refScanStatusBadge">Memindai EXIF...</span>
                                </div>
                                <div class="row no-gutters text-left">
                                    <div class="col-6 pr-1">
                                        <div class="text-muted" style="font-size: 10px;">Foto Paling Awal:</div>
                                        <div class="font-weight-bold text-primary" id="refEarliestTime">-</div>
                                        <div class="text-muted text-truncate" id="refEarliestFile" style="font-size: 10px;"></div>
                                    </div>
                                    <div class="col-6 pl-1 border-left">
                                        <div class="text-muted" style="font-size: 10px;">Foto Paling Akhir:</div>
                                        <div class="font-weight-bold text-danger" id="refLatestTime">-</div>
                                        <div class="text-muted text-truncate" id="refLatestFile" style="font-size: 10px;"></div>
                                    </div>
                                </div>
                                <div class="mt-1 pt-1 border-top d-flex justify-content-between align-items-center flex-wrap">
                                    <span class="text-dark">
                                        <i class="fas fa-arrow-right text-success mr-1"></i> <strong>Estimasi Hasil:</strong>
                                        <span id="refResultRangePreview" class="text-success font-weight-bold">-</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Banner Status Mode Waktu yang Dipilih -->
                            <div class="alert alert-light border py-1 px-2 small mb-2 text-muted" id="dateTimeModeStatus" style="font-size: 11px;">
                                <i class="fas fa-info-circle text-info mr-1"></i>
                                <span id="dateTimeModeStatusText">Tanggal &amp; Jam disinkronkan dari EXIF asli foto masing-masing.</span>
                            </div>

                            <!-- Pengaturan Urutan Jam Manual (Muncul saat Gunakan Jam EXIF dimatikan) -->
                            <div class="bg-white border border-warning rounded p-2 mb-2 d-none" id="manualTimeSequenceBox" style="font-size: 11px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-sort-amount-down text-warning mr-1"></i> Mode Urutan Jam Manual
                                    </span>
                                    <span class="badge badge-light border text-muted" style="font-size: 9.5px;">Urut: EXIF Awal &rarr; Akhir (fallback Nama File)</span>
                                </div>

                                <div class="custom-control custom-radio mb-1">
                                    <input type="radio" id="seqModeRelative" name="manual_time_mode" value="relative" class="custom-control-input" checked>
                                    <label class="custom-control-label font-weight-bold text-dark" for="seqModeRelative" style="cursor: pointer;">
                                        Geser Relatif (Ikuti Jeda EXIF Asli)
                                        <span class="badge badge-success ml-1" style="font-size: 9px;">Rekomendasi</span>
                                    </label>
                                    <div class="text-muted" style="font-size: 10px;">Foto paling awal mulai dari <strong>Jam Manual</strong>, foto selanjutnya mengikuti selisih waktu asli EXIF (otomatis berlanjut jika tanpa EXIF).</div>
                                </div>

                                <div class="custom-control custom-radio mb-1">
                                    <input type="radio" id="seqModeInterval" name="manual_time_mode" value="interval" class="custom-control-input">
                                    <label class="custom-control-label font-weight-bold text-dark" for="seqModeInterval" style="cursor: pointer;">
                                        Berurutan dengan Interval (Tetap / Acak)
                                    </label>
                                    <div class="text-muted" style="font-size: 10px;">Cocok untuk foto tanpa EXIF atau jika ingin mengatur jarak menit antar foto secara manual.</div>
                                </div>

                                <!-- Detail Pengaturan Interval -->
                                <div class="bg-light rounded p-2 mt-1 mb-2 border d-none" id="intervalSettingsSubBox">
                                    <div class="form-row align-items-center">
                                        <div class="col-5">
                                            <label for="intervalModeSelect" class="small text-muted mb-0" style="font-size: 10px;">Jenis Jeda:</label>
                                            <select class="form-control form-control-sm" id="intervalModeSelect" name="interval_mode">
                                                <option value="fixed" selected>Interval Tetap</option>
                                                <option value="random">Acak Natural</option>
                                            </select>
                                        </div>
                                        <div class="col-7" id="intervalFixedGroup">
                                            <label for="intervalMinutes" class="small text-muted mb-0" style="font-size: 10px;">Tambah per Foto:</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" class="form-control" id="intervalMinutes" name="interval_minutes" value="2" min="1" max="180">
                                                <div class="input-group-append"><span class="input-group-text">Menit</span></div>
                                            </div>
                                        </div>
                                        <div class="col-7 d-none" id="intervalRandomGroup">
                                            <label class="small text-muted mb-0" style="font-size: 10px;">Rentang Acak (Menit):</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" class="form-control" id="intervalMin" name="interval_min" value="1" min="1" max="120" title="Minimal menit">
                                                <div class="input-group-prepend input-group-append"><span class="input-group-text">s/d</span></div>
                                                <input type="number" class="form-control" id="intervalMax" name="interval_max" value="3" min="1" max="180" title="Maksimal menit">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="custom-control custom-radio">
                                    <input type="radio" id="seqModeFixed" name="manual_time_mode" value="fixed" class="custom-control-input">
                                    <label class="custom-control-label text-muted" for="seqModeFixed" style="cursor: pointer;">
                                        Sama Semua (Jam Identik untuk Seluruh Foto)
                                    </label>
                                </div>
                            </div>

                            <!-- Tombol Cepat Offset Jam -->
                            <label class="font-weight-bold small text-dark mb-1">
                                Penyesuaian Offset Jam:
                                <span class="badge badge-info ml-1" id="currentOffsetBadge">+0 Jam</span>
                            </label>
                            <div class="btn-group btn-group-toggle w-100 mb-2 flex-wrap shadow-xs" data-toggle="buttons">
                                <label class="btn btn-outline-danger btn-sm flex-fill">
                                    <input type="radio" name="quick_offset" value="-3"> -3 Jam
                                </label>
                                <label class="btn btn-outline-danger btn-sm flex-fill">
                                    <input type="radio" name="quick_offset" value="-2"> -2 Jam
                                </label>
                                <label class="btn btn-outline-secondary btn-sm flex-fill">
                                    <input type="radio" name="quick_offset" value="-1"> -1 Jam
                                </label>
                                <label class="btn btn-outline-secondary btn-sm active flex-fill">
                                    <input type="radio" name="quick_offset" value="0" checked> Asli (+0j)
                                </label>
                                <label class="btn btn-outline-secondary btn-sm flex-fill">
                                    <input type="radio" name="quick_offset" value="1"> +1 Jam
                                </label>
                                <label class="btn btn-outline-secondary btn-sm flex-fill">
                                    <input type="radio" name="quick_offset" value="2"> +2 Jam
                                </label>
                                <label class="btn btn-outline-primary btn-sm flex-fill font-weight-bold">
                                    <input type="radio" name="quick_offset" value="3"> +3 Jam
                                </label>
                                <label class="btn btn-outline-primary btn-sm flex-fill font-weight-bold">
                                    <input type="radio" name="quick_offset" value="5"> +5 Jam
                                </label>
                            </div>

                            <!-- Custom Offset Inputs -->
                            <div class="row">
                                <div class="col-6 mb-1">
                                    <label for="offsetHours" class="small text-muted mb-0" style="font-size: 11px;">Offset Jam Manual</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="offsetHours" name="offset_hours" value="0" step="1">
                                        <div class="input-group-append"><span class="input-group-text">Jam</span></div>
                                    </div>
                                </div>
                                <div class="col-6 mb-1">
                                    <label for="offsetMinutes" class="small text-muted mb-0" style="font-size: 11px;">Offset Menit</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="offsetMinutes" name="offset_minutes" value="0" step="1" min="-59" max="59">
                                        <div class="input-group-append"><span class="input-group-text">Mnt</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2.2 Lokasi Kegiatan, Koordinat & Catatan -->
                        <div class="card bg-light border-0 rounded-lg p-3 mb-3 shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-weight-bold text-dark small">
                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i> Lokasi Kegiatan &amp; Koordinat GPS
                                </span>
                                <div>
                                    <button type="button" class="btn btn-outline-info btn-xs font-weight-bold d-none" id="btnGpsFromExif" title="Kembalikan koordinat sesuai EXIF foto">
                                        <i class="fas fa-satellite-dish mr-1"></i> Pulihkan GPS EXIF
                                    </button>
                                </div>
                            </div>

                            <!-- Opsi Ambil Lokasi dari EXIF -->
                            <div class="custom-control custom-switch mb-2 bg-white p-2 rounded border">
                                <input type="checkbox" class="custom-control-input" id="useExifLocation" name="use_exif_location" value="1" checked>
                                <label class="custom-control-label font-weight-bold text-dark small" for="useExifLocation">
                                    <i class="fas fa-satellite-dish text-primary mr-1"></i> Utamakan Koordinat GPS dari EXIF Foto
                                </label>
                                <small class="d-block text-muted" style="font-size: 10px;">
                                    Jika aktif dan file foto memiliki koordinat GPS, stempel lokasi otomatis mengikuti GPS asli foto.
                                </small>
                            </div>

                            <!-- Pilih Lokasi dari Daftar Sekolah (Dropdown Select2) -->
                            <div class="form-group mb-2">
                                <label for="sekolahLokasiSelect" class="small font-weight-bold text-dark mb-1">
                                    <i class="fas fa-school text-primary mr-1"></i> Pilih dari Daftar Sekolah (Opsional):
                                </label>
                                <select class="form-control form-control-sm select2" id="sekolahLokasiSelect" data-placeholder="-- Cari & Pilih Sekolah (atau isi manual di bawah) --" data-allow-clear="true" style="width: 100%;">
                                    <option value=""></option>
                                    <?php foreach ($sekolahList ?? [] as $sek): ?>
                                        <?php
                                            $sekNama = trim((string) ($sek['nama'] ?? ''));
                                            if ($sekNama === '') continue;
                                            $sekNpsn = trim((string) ($sek['npsn'] ?? ''));
                                            $sekKec  = trim((string) ($sek['kecamatan'] ?? ''));
                                            $sekKab  = trim((string) ($sek['kabupaten'] ?? ''));
                                            $sekLat  = trim((string) ($sek['latitude'] ?? ''));
                                            $sekLng  = trim((string) ($sek['longitude'] ?? ''));
                                            $wilParts = array_filter([$sekKec, $sekKab], static fn ($v) => $v !== '' && $v !== '-');
                                            $label = $sekNama;
                                            if ($sekNpsn !== '') {
                                                $label .= ' (' . $sekNpsn . ')';
                                            }
                                            if (! empty($wilParts)) {
                                                $label .= ' — ' . implode(', ', $wilParts);
                                            }
                                        ?>
                                        <option value="<?= esc($sekNpsn !== '' ? $sekNpsn : $sekNama); ?>"
                                                data-nama="<?= esc($sekNama); ?>"
                                                data-kecamatan="<?= esc($sekKec); ?>"
                                                data-kabupaten="<?= esc($sekKab); ?>"
                                                data-lat="<?= esc($sekLat); ?>"
                                                data-lng="<?= esc($sekLng); ?>">
                                            <?= esc($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted d-block mt-1" style="font-size: 10px;">
                                    Memilih sekolah otomatis mengisi Nama Lokasi / Alamat serta Koordinat GPS sekolah (jika tersedia).
                                </small>
                            </div>

                            <!-- Input Lokasi dengan Tombol Buka Peta & GPS Saya -->
                            <div class="form-group mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="lokasi" class="small font-weight-bold text-dark mb-0">Nama Lokasi / Alamat:</label>
                                    <button type="button" class="btn btn-link btn-xs p-0 text-success font-weight-bold" id="btnGpsQuickFromForm" title="Ambil GPS perangkat Anda saat ini">
                                        <i class="fas fa-location-arrow mr-1"></i> GPS Saya
                                    </button>
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Otomatis dari EXIF, atau ketik nama lokasi / pilih peta">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-primary" id="btnBukaPetaModal" title="Pilih Lokasi dari Peta">
                                            <i class="fas fa-map-marked-alt mr-1"></i> Buka Peta
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-2">
                                    <label for="koordinat" class="small font-weight-bold text-dark mb-1">Koordinat GPS (Lat, Lng):</label>
                                    <input type="text" class="form-control form-control-sm" id="koordinat" name="koordinat" placeholder="Contoh: 0.5071, 101.4478">
                                    <small class="text-muted" style="font-size: 10px;">Format desimal atau derajat (bisa diedit bebas)</small>
                                </div>
                                <div class="col-md-6 form-group mb-2">
                                    <label for="catatan" class="small font-weight-bold text-dark mb-1">Catatan Kegiatan / Proyek:</label>
                                    <input type="text" class="form-control form-control-sm" id="catatan" name="catatan" placeholder="Contoh: Rehabilitasi Gedung Balai">
                                    <small class="text-muted" style="font-size: 10px;">Disematkan pada watermark dan metadata foto</small>
                                </div>
                            </div>

                            <!-- Opsi Variasikan Titik Koordinat GPS per Foto (Radius 25~50m) -->
                            <div class="bg-white border rounded p-2 px-3 mt-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="pr-2">
                                        <span class="font-weight-bold text-dark small d-block">
                                            <i class="fas fa-random text-primary mr-1"></i> Variasikan Koordinat GPS per Foto
                                        </span>
                                        <small class="text-muted d-block" style="font-size: 10px;">
                                            Menggeser titik koordinat tiap foto secara acak agar tidak identik, tetap di dalam radius aman dari titik acuan.
                                        </small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="gpsJitterEnabled" name="gps_jitter" value="1">
                                        <label class="custom-control-label font-weight-bold small text-primary" for="gpsJitterEnabled" style="cursor: pointer;">Aktif</label>
                                    </div>
                                </div>
                                <div id="gpsJitterSettingsBox" class="pt-2 mt-2 border-top" style="display: none;">
                                    <div class="form-row align-items-center">
                                        <div class="col-7">
                                            <label for="gpsJitterRange" class="small font-weight-bold text-dark mb-0" style="font-size: 11px;">
                                                <i class="fas fa-bullseye text-danger mr-1"></i> Jarak Geser Acak dari Titik:
                                            </label>
                                        </div>
                                        <div class="col-5">
                                            <select class="form-control form-control-sm font-weight-bold text-dark" id="gpsJitterRange" name="gps_jitter_range">
                                                <option value="10-25">10 – 25 Meter</option>
                                                <option value="25-50" selected>25 – 50 Meter (Rekomendasi)</option>
                                                <option value="50-100">50 – 100 Meter</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2.3 Pengelompokan Berdasarkan Lokasi Koordinat (GPS Clustering) -->
                        <div class="card border border-info bg-white rounded-lg p-3 mb-3 shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-weight-bold text-dark small">
                                    <i class="fas fa-layer-group text-info mr-1"></i> Kelompokkan Hasil Berdasarkan Lokasi Koordinat (GPS Clustering)
                                </span>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="groupByCoords" name="group_by_coords" value="1">
                                    <label class="custom-control-label font-weight-bold small text-info" for="groupByCoords" style="cursor: pointer;">Aktifkan</label>
                                </div>
                            </div>
                            <p class="small text-muted mb-2" style="font-size: 11px;">
                                Otomatis memisahkan foto-foto survei ke dalam <strong>sub-folder lokasi terpisah</strong> di dalam file ZIP dan galeri berdasarkan kedekatan koordinat GPS (misal: <em>Lokasi_01_Pekanbaru/</em>, <em>Lokasi_02_Siak/</em>, <em>Tanpa_Koordinat_GPS/</em>).
                            </p>

                            <div id="clusteringSettingsBox" style="display: none;" class="pt-2 border-top">
                                <label for="clusterRadius" class="small font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                    <i class="fas fa-ruler-combined text-primary mr-1"></i> Radius Toleransi Titik Lokasi:
                                </label>
                                <div class="row align-items-center">
                                    <div class="col-8">
                                        <select class="form-control form-control-sm" id="clusterRadius" name="cluster_radius">
                                            <option value="50">50 Meter (Titik Akurat / Spot Sama)</option>
                                            <option value="100" selected>100 Meter (Area Survei / Lapangan - Standar)</option>
                                            <option value="250">250 Meter (Kawasan / Segmen Pekerjaan)</option>
                                            <option value="500">500 Meter (Zona Proyek / Blok)</option>
                                            <option value="1000">1.000 Meter (1 Km / Radius Kelurahan)</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <span class="badge badge-light border text-info w-100 py-1 text-center font-weight-bold" id="clusterRadiusBadge">Radius 100m</span>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 10px;">
                                    <i class="fas fa-info-circle text-info mr-1"></i> Foto dengan selisih jarak GPS di bawah radius ini akan disatukan dalam folder lokasi yang sama.
                                </small>

                                <div class="form-group mt-3 mb-1 pt-2 border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="wmGroupingMode" class="small font-weight-bold text-dark mb-0" style="font-size: 11px;">
                                            <i class="fas fa-sitemap text-primary mr-1"></i> Format Hierarki Folder ZIP:
                                        </label>
                                        <span class="badge badge-primary px-2 py-0 font-weight-bold" id="wmGroupingModeBadge" style="font-size: 10px;">Standar (2 Tingkat)</span>
                                    </div>
                                    <select class="form-control form-control-sm font-weight-bold text-dark" id="wmGroupingMode" name="grouping_mode">
                                        <option value="kab_kec" selected>Kabupaten &rsaquo; Kecamatan (Standar Rekomendasi)</option>
                                        <option value="kab_kec_kel">Kabupaten &rsaquo; Kecamatan &rsaquo; Kelurahan / Desa (3 Tingkat - Sangat Detail)</option>
                                        <option value="kab_kec_spot">Kabupaten &rsaquo; Kecamatan &rsaquo; Spot Radius GPS (3 Tingkat - Berdasarkan STA / Titik)</option>
                                        <option value="kab">Kabupaten / Kota Saja (1 Tingkat - Ringkas)</option>
                                    </select>
                                    <small id="wmGroupingModeHelp" class="text-primary d-block mt-1" style="font-size: 10px;">
                                        <i class="fas fa-info-circle mr-1"></i> Struktur: <code>Kabupaten_Kampar/Kecamatan_Tambang/foto.jpg</code>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- 2.4 Penulisan & Sinkronisasi Metadata EXIF Berkas Foto -->
                        <div class="card border border-primary-light bg-white rounded-lg p-3 mb-3 shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-weight-bold text-dark small">
                                    <i class="fas fa-tags text-primary mr-1"></i> Tulis &amp; Sinkronkan Metadata EXIF ke Berkas Foto
                                </span>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="updateExif" name="update_exif" value="1" checked>
                                    <label class="custom-control-label font-weight-bold small text-primary" for="updateExif">Tulis ke File</label>
                                </div>
                            </div>
                            <p class="small text-muted mb-2" style="font-size: 11px;">
                                Setiap perubahan tanggal, jam, koordinat GPS, dan catatan kegiatan di atas akan <strong>otomatis ditulis langsung ke metadata internal file JPEG</strong> (tag EXIF DateTimeOriginal, GPSLatitude, GPSLongitude, ImageDescription) saat foto disimpan atau diunduh.
                            </p>
                            <div class="p-2 bg-light rounded border small" style="font-size: 11px;" id="exifLiveSummaryBox">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted font-weight-bold"><i class="fas fa-info-circle mr-1 text-primary"></i> Pratinjau Metadata yang Akan Disimpan:</span>
                                    <span class="badge badge-success" id="metaExifStatusBadge"><i class="fas fa-check-circle mr-1"></i> Sinkronisasi EXIF Aktif</span>
                                </div>
                                <div class="text-truncate mb-1"><i class="fas fa-calendar-alt text-secondary mr-1"></i> <strong>EXIF Waktu:</strong> <span id="metaExifTimeSummary" class="text-dark font-weight-bold">-</span></div>
                                <div class="text-truncate mb-1"><i class="fas fa-map-marker-alt text-danger mr-1"></i> <strong>EXIF GPS:</strong> <span id="metaExifGpsSummary" class="text-dark font-weight-bold">-</span></div>
                                <div class="text-truncate"><i class="fas fa-file-alt text-info mr-1"></i> <strong>EXIF Deskripsi:</strong> <span id="metaExifDescSummary" class="text-dark font-weight-bold">-</span></div>
                            </div>
                        </div>

                        <!-- Navigasi Langkah 2 -->
                        <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                            <button type="button" class="btn btn-outline-secondary px-3 btn-prev-step" data-target="1">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </button>
                            <button type="button" class="btn btn-primary px-4 font-weight-bold btn-next-step" data-target="3">
                                Lanjut: Simpan &amp; Proses <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ======================================================= -->
                    <!-- LANGKAH 3: LOGO KUSTOM & PROSES WATERMARK               -->
                    <!-- ======================================================= -->
                    <div class="wizard-step-pane d-none" id="wizardStepPane3">
                        <!-- 3.1 Logo Kustom Instansi (Opsional) -->
                        <div class="card bg-light border-0 rounded-lg p-3 mb-3">
                            <label for="logo" class="small font-weight-bold text-dark mb-1">
                                <i class="fas fa-shield-alt text-info mr-1"></i> Logo Instansi Kustom (Opsional):
                            </label>
                            <div class="custom-file mb-1">
                                <input type="file" class="custom-file-input" id="logo" name="logo" accept="image/png,image/jpeg,image/webp">
                                <label class="custom-file-label small" for="logo">Pilih logo instansi (PNG/JPG)...</label>
                            </div>
                            <small class="text-muted" style="font-size: 11px;">
                                Pada format <strong>Marki</strong> &amp; <strong>Timemark</strong>, tampilan default bersih tanpa logo (logo hanya muncul jika Anda mengunggahnya di sini). Pada <strong>Klasik PU</strong>, otomatis memakai logo resmi Kementerian PU jika dikosongkan.
                            </small>
                        </div>

                        <!-- 3.2 Ringkasan Konfigurasi Sebelum Proses -->
                        <div class="card border rounded-lg p-3 mb-3 shadow-none bg-white">
                            <h6 class="font-weight-bold text-dark small mb-2"><i class="fas fa-clipboard-check text-success mr-1"></i> Ringkasan Pengaturan Watermark:</h6>
                            <div class="row small text-muted">
                                <div class="col-6 mb-1">Format: <strong class="text-dark" id="summaryTemplate">Marki Minimalis</strong></div>
                                <div class="col-6 mb-1">Ukuran: <strong class="text-success">Proporsional Otomatis</strong></div>
                                <div class="col-6 mb-1">Mini Peta GPS: <strong class="text-dark" id="summaryMiniMap">Nonaktif</strong></div>
                                <div class="col-6 mb-1">File Terpilih: <strong class="text-dark" id="summaryFiles">0 Berkas</strong></div>
                                <div class="col-6 mb-1">Mode Waktu: <strong class="text-dark" id="summaryWaktuMode">EXIF Kamera Asli</strong></div>
                                <div class="col-12 mb-1">Penyesuaian Jam: <strong class="text-dark" id="summaryOffset">+0 Jam</strong></div>
                                <div class="col-12 mb-1">Kelompok Koordinat: <strong class="text-dark" id="summaryCluster">Nonaktif (Folder Standar)</strong></div>
                                <div class="col-12 mb-1">Variasi Koordinat GPS: <strong class="text-dark" id="summaryGpsJitter">Nonaktif (Titik Tetap)</strong></div>
                                <div class="col-12 mb-1">Tulis EXIF Berkas: <strong class="text-success" id="summaryExif">Ya (Tanggal, GPS &amp; Catatan)</strong></div>
                            </div>
                        </div>

                        <!-- Tombol Submit Utama -->
                        <div class="form-group mb-2">
                            <button type="submit" class="btn btn-primary btn-lg btn-block shadow font-weight-bold py-3" id="btnProses">
                                <i class="fas fa-stamp mr-2"></i> Proses Watermark Sekarang
                            </button>
                        </div>

                        <!-- Navigasi Langkah 3 -->
                        <div class="d-flex justify-content-start mt-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3 btn-prev-step" data-target="2">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Waktu &amp; Lokasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- =================================================================== -->
        <!-- KOLOM KANAN: LIVE SIMULATOR & HASIL AKHIR (OPSI 2: YA)             -->
        <!-- =================================================================== -->
        <div class="col-lg-6 col-xl-6 mb-4">
            <div class="card shadow-sm border-0 sticky-top studio-preview-card" style="top: 20px; z-index: 10;">
                <!-- HEADER TAB KANAN: DUAL VIEW (SIMULASI LIVE vs HASIL PEMROSESAN) -->
                <div class="card-header bg-white border-bottom p-2 p-md-3 d-flex justify-content-between align-items-center">
                    <div class="btn-group btn-group-sm p-1 bg-light rounded-pill" role="group">
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 font-weight-bold" id="btnTabSimulator">
                            <i class="fas fa-eye mr-1"></i> Simulasi Live <span class="badge badge-light text-primary ml-1" style="font-size: 9px;">Real-time</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-light rounded-pill px-3 font-weight-bold text-muted" id="btnTabResult">
                            <i class="fas fa-check-circle mr-1"></i> Hasil Akhir <span class="badge badge-secondary ml-1 d-none" id="resultCountBadge">0</span>
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-xs py-1 px-2" id="btnResetAll" style="display: none;">
                        <i class="fas fa-redo mr-1"></i> Reset
                    </button>
                </div>

                <div class="card-body p-3">
                    <!-- VIEW 1: LIVE INTERACTIVE WATERMARK SIMULATOR -->
                    <div id="liveSimulatorSection">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small font-weight-bold text-dark">
                                <i class="fas fa-satellite-dish text-success mr-1"></i> Kanvas Simulasi Pratinjau:
                            </span>
                            <span class="badge badge-success px-2 py-1" style="font-size: 10px;">
                                <i class="fas fa-bolt mr-1"></i> Sinkronisasi Otomatis
                            </span>
                        </div>

                        <!-- LIVE CANVAS CONTAINER -->
                        <div class="simulator-viewport rounded shadow-sm position-relative overflow-hidden mb-2" id="simulatorViewport">
                            <!-- Background Image (Sample or Uploaded) -->
                            <div class="simulator-canvas-bg" id="simulatorCanvasBg"></div>

                            <!-- Live Mockup Overlay -->
                            <div class="simulator-overlay-wrapper" id="simulatorOverlayWrapper">
                                <!-- TEMPLATE OVERLAY 1: MARKI (DEFAULT) -->
                                <div class="sim-template-box sim-marki" id="simMarkiOverlay">
                                    <img id="simMarkiCustomLogo" src="" alt="Custom Logo" class="sim-custom-logo-above d-none mb-1">
                                    <div class="sim-marki-clock" id="simMarkiClock">15:06</div>
                                    <div class="sim-marki-date" id="simMarkiDate">Minggu 20-12-2026</div>
                                    <div class="sim-marki-divider"></div>
                                    <div class="sim-marki-meta-row">
                                        <span class="sim-marki-icon"><i class="fas fa-map-marker-alt"></i></span>
                                        <span id="simMarkiLocation">Kota Pekanbaru, Riau</span>
                                    </div>
                                    <div class="sim-marki-meta-row">
                                        <span class="sim-marki-icon"><i class="fas fa-map"></i></span>
                                        <span id="simMarkiCoords">0.507068°N, 101.447779°E</span>
                                    </div>
                                    <div class="sim-marki-meta-row d-none" id="simMarkiNotesRow">
                                        <span class="sim-marki-icon"><i class="fas fa-file-alt"></i></span>
                                        <span id="simMarkiNotes"></span>
                                    </div>
                                </div>

                                <!-- TEMPLATE OVERLAY 2: TIMEMARK KAMERA (BERSIH) -->
                                <div class="sim-template-box sim-timemark d-none" id="simTimemarkOverlay">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="sim-tm-pill">
                                            <span class="sim-tm-pill-bar"></span>
                                            <span class="sim-tm-pill-clock" id="simTimemarkClock">15:06</span>
                                        </div>
                                        <img id="simTimemarkCustomLogo" src="" alt="Custom Logo" class="sim-custom-logo-side d-none ml-2">
                                    </div>
                                    <div class="sim-tm-body">
                                        <div class="sim-tm-date" id="simTimemarkDate">Minggu, 20 Desember 2026</div>
                                        <div class="sim-tm-addr" id="simTimemarkLocation">Kota Pekanbaru, Riau</div>
                                        <div class="sim-tm-addr" id="simTimemarkCoords">0.507068° N, 101.447779° E</div>
                                        <div class="sim-tm-addr d-none" id="simTimemarkNotesRow">Catatan: <span id="simTimemarkNotes"></span></div>
                                    </div>
                                </div>

                                <!-- TEMPLATE OVERLAY 3: CLASSIC PU (SESUAI HASIL RENDER GD ASLI) -->
                                <div class="sim-template-box sim-classic d-none" id="simClassicOverlay">
                                    <div class="sim-classic-capsule mb-2">
                                        <?php if (! empty($defaultLogoUrl)): ?>
                                            <img id="simClassicLogoImg" src="<?= esc($defaultLogoUrl); ?>" alt="Logo PU" class="sim-classic-capsule-logo">
                                        <?php else: ?>
                                            <img id="simClassicLogoImg" src="" alt="Logo PU" class="sim-classic-capsule-logo d-none">
                                            <span id="simClassicLogoFallback" class="sim-classic-capsule-icon"><i class="fas fa-landmark"></i></span>
                                        <?php endif; ?>
                                        <div class="sim-classic-capsule-text">
                                            <div>KEMENTERIAN</div>
                                            <div>PEKERJAAN UMUM</div>
                                        </div>
                                    </div>
                                    <div class="sim-classic-middle d-flex align-items-center mb-2">
                                        <div class="sim-classic-clock" id="simClassicClock">15:06</div>
                                        <div class="sim-classic-vbar"></div>
                                        <div class="sim-classic-date-stack">
                                            <div id="simClassicDate">20/12/2026</div>
                                            <div id="simClassicDay">Minggu</div>
                                        </div>
                                    </div>
                                    <div class="sim-classic-lines">
                                        <div class="sim-classic-line-first">
                                            <i class="fas fa-map-marker-alt sim-classic-pin"></i>
                                            <div id="simClassicLocation">Kota Pekanbaru, Riau</div>
                                        </div>
                                        <div class="sim-classic-line-sub" id="simClassicCoords">0.507068° N, 101.447779° E</div>
                                        <div class="sim-classic-line-sub d-none" id="simClassicNotesRow">Catatan: <span id="simClassicNotes"></span></div>
                                    </div>
                                </div>

                                <!-- MINI PETA OVERLAY (KANAN BAWAH) -->
                                <div class="sim-minimap-box d-none" id="simMiniMapBox">
                                    <div class="sim-minimap-tiles" id="simMiniMapTiles"></div>
                                    <div class="sim-minimap-pin">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted" style="font-size: 11px;">
                                <i class="fas fa-info-circle text-info mr-1"></i> Simulasi render live. Saat diproses, server akan merender font resolusi tinggi asli kamera.
                            </small>
                            <span class="badge badge-light border text-muted" id="simBackgroundInfo">Foto Sampel</span>
                        </div>
                    </div>

                    <!-- VIEW 2: HASIL PEMROSESAN (HIDDEN BY DEFAULT UNTIL PROCESSED) -->
                    <div id="resultSection" style="display: none;">
                        <!-- LOADING STATE & PROGRESS BAR (DETAIL REAL-TIME MONITOR) -->
                        <div id="loadingContainer" class="py-3" style="display: none;">
                            <!-- Header Status & Stopwatch -->
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <div>
                                    <h6 class="font-weight-bold text-dark mb-0" id="loadingTitleText">
                                        <i class="fas fa-spinner fa-spin text-primary mr-2"></i>Sedang Memproses Watermark Foto...
                                    </h6>
                                    <span class="badge badge-info badge-pill mt-1" id="wmLoadingStageBadge">Tahap 1 dari 1 Batch</span>
                                </div>
                                <div class="text-right">
                                    <span class="badge badge-light border px-2 py-1 font-monospace text-muted" id="wmTimerElapsedText">
                                        <i class="fas fa-stopwatch mr-1"></i>00:00
                                    </span>
                                </div>
                            </div>

                            <!-- 4 Stat Metrics Cards -->
                            <div class="row mb-3">
                                <div class="col-6 col-md-3 mb-2 mb-md-0">
                                    <div class="bg-light border rounded p-2 text-center shadow-xs">
                                        <div class="text-muted" style="font-size: 10px; text-transform: uppercase;">Total Foto</div>
                                        <div class="font-weight-bold text-dark h6 mb-0" id="wmStatTotalFoto">0</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 mb-2 mb-md-0">
                                    <div class="bg-light border rounded p-2 text-center shadow-xs" style="border-left: 3px solid #28a745 !important;">
                                        <div class="text-muted" style="font-size: 10px; text-transform: uppercase;">Terproses</div>
                                        <div class="font-weight-bold text-success h6 mb-0" id="wmStatProcessedFoto">0</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="bg-light border rounded p-2 text-center shadow-xs" style="border-left: 3px solid #fd7e14 !important;">
                                        <div class="text-muted" style="font-size: 10px; text-transform: uppercase;">Sisa Antrean</div>
                                        <div class="font-weight-bold text-warning h6 mb-0" id="wmStatRemainingFoto">0</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="bg-light border rounded p-2 text-center shadow-xs" style="border-left: 3px solid #0284c7 !important;">
                                        <div class="text-muted" style="font-size: 10px; text-transform: uppercase;">Wilayah Terdeteksi</div>
                                        <div class="font-weight-bold text-primary h6 mb-0" id="wmStatWilayahDitemukan">0</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Geocoding / Location Recognition Progress Banner -->
                            <div class="alert alert-light border d-flex align-items-center py-2 px-3 mb-3 shadow-xs" style="background-color: #f0fdf4; border-left: 4px solid #16a34a !important;">
                                <div class="mr-3 text-success">
                                    <i class="fas fa-map-marked-alt fa-2x fa-pulse"></i>
                                </div>
                                <div class="text-truncate flex-grow-1">
                                    <div class="small font-weight-bold text-dark mb-0">
                                        <span class="badge badge-success mr-1">Progress Lokasi Watermark</span> Identifikasi Nama Wilayah:
                                    </div>
                                    <div class="small text-primary text-truncate font-monospace mt-1" id="wmLiveGeocodeStatusText">
                                        Menunggu pembacaan koordinat GPS berkas...
                                    </div>
                                </div>
                                <div class="ml-2 text-right d-none d-sm-block">
                                    <span class="badge badge-primary font-weight-bold" id="wmBadgeTotalWilayah">0 Wilayah</span>
                                </div>
                            </div>

                            <!-- Progress Bar & Percentage -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small font-weight-bold text-dark" id="uploadProgressText">Menyiapkan pengunggahan berkas...</span>
                                    <span class="small font-weight-bold text-primary" id="wmProgressPercentText">0%</span>
                                </div>
                                <div class="progress" style="height: 18px; border-radius: 9px; background-color: #e9ecef;">
                                    <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary font-weight-bold" role="progressbar" style="width: 0%; font-size: 11px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                            </div>

                            <!-- Live Activity Log Console -->
                            <div class="card border mb-2 shadow-none">
                                <div class="card-header py-1 px-3 bg-light d-flex justify-content-between align-items-center">
                                    <span class="small font-weight-bold text-dark" style="font-size: 11.5px;">
                                        <i class="fas fa-terminal text-secondary mr-1"></i> Log Aktivitas Watermark:
                                    </span>
                                    <span class="badge badge-secondary badge-pill" style="font-size: 9.5px;" id="wmLogItemCount">0 item</span>
                                </div>
                                <div class="card-body p-2" id="wmProcessingLogBox" style="background-color: #0f172a; color: #38bdf8; height: 150px; overflow-y: auto; font-family: monospace; font-size: 11px; line-height: 1.5; border-radius: 0 0 4px 4px;">
                                    <div class="text-muted">[00:00] Menyiapkan antrean pemrosesan foto...</div>
                                </div>
                            </div>

                            <div class="text-center">
                                <small class="text-muted" style="font-size: 11px;">
                                    <i class="fas fa-info-circle mr-1"></i> Pemrosesan batch dipecah menjadi 5 foto per tahap untuk performa optimal.
                                </small>
                            </div>
                        </div>

                        <!-- EMPTY PLACEHOLDER -->
                        <div id="placeholderContainer" class="text-center py-5 text-muted">
                            <div class="my-4">
                                <i class="fas fa-images fa-4x text-black-50 mb-3"></i>
                                <h6 class="font-weight-bold text-secondary">Belum Ada Foto Diproses</h6>
                                <p class="small text-muted mb-0">Atur form di kolom kiri lalu klik tombol <strong>Proses Watermark Sekarang</strong>.</p>
                            </div>
                        </div>

                        <!-- HASIL BATCH / ZIP CONTAINER -->
                        <div id="batchResultContainer" style="display: none;">
                            <div class="alert alert-success d-flex align-items-center justify-content-between p-2 px-3 mb-2">
                                <div>
                                    <h6 class="font-weight-bold mb-0 small">
                                        <i class="fas fa-check-circle mr-1"></i> <span id="batchCountText">0</span> Foto Berhasil Diproses!
                                        <span id="batchClusterInfoBadge" class="badge badge-primary ml-1 d-none font-weight-normal" style="font-size: 10.5px;"></span>
                                    </h6>
                                    <small class="text-dark d-block mt-1" style="font-size: 11px;">
                                        Klik gambar untuk <strong>Preview penuh</strong>, lalu <strong>centang</strong> foto yang ingin diunduh.
                                    </small>
                                </div>
                            </div>

                            <!-- TOOLBAR PILIH / CENTANG & EDIT FOTO SEBELUM DOWNLOAD -->
                            <div class="bg-light border rounded p-2 mb-2 d-flex flex-wrap justify-content-between align-items-center shadow-xs">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary font-weight-bold py-1 px-2" id="btnSelectAllResults">
                                        <i class="fas fa-check-double mr-1"></i> Pilih Semua
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary py-1 px-2" id="btnUnselectAllResults">
                                        <i class="far fa-square mr-1"></i> Batal Semua
                                    </button>
                                </div>
                                <div class="d-flex align-items-center mt-1 mt-sm-0">
                                    <button type="button" class="btn btn-warning btn-sm font-weight-bold py-1 px-2 mr-2" id="btnEditSelectedResults" title="Edit jam, tanggal, lokasi, atau format foto yang dicentang">
                                        <i class="fas fa-edit mr-1"></i> Edit Terpilih
                                    </button>
                                    <span class="badge badge-success px-2 py-1 font-weight-bold" id="selectedResultCountBadge" style="font-size: 11px;">
                                        0 / 0 Foto Dipilih
                                    </span>
                                </div>
                            </div>

                            <!-- TOMBOL DOWNLOAD SELEKTIF / BATCH ZIP -->
                            <div class="mb-3" id="batchZipDownloadAction" style="display: none;">
                                <button type="button" id="btnDownloadSelectedResults" class="btn btn-success btn-block btn-lg font-weight-bold shadow-sm">
                                    <i class="fas fa-download mr-2"></i> <span id="btnDownloadSelectedText">Download Foto Terpilih</span>
                                </button>
                            </div>

                            <!-- GALLERY GRID MINI PREVIEWS + CHECKBOX -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="font-weight-bold small text-dark mb-0">Galeri Preview &amp; Pilihan Foto:</label>
                                <span class="badge badge-light border text-muted"><i class="fas fa-search-plus mr-1"></i>Klik foto = Preview | Kotak kiri = Centang</span>
                            </div>
                            <div class="row" id="batchGalleryGrid" style="max-height: 480px; overflow-y: auto;"></div>
                        </div>

                        <!-- HASIL SINGLE CONTAINER -->
                        <div id="singleResultContainer" style="display: none;">
                            <div class="position-relative text-center mb-2">
                                <img id="singlePreviewImage" src="" alt="Watermark Preview" class="img-fluid rounded shadow border cursor-pointer" style="max-height: 380px; object-fit: contain;" title="Klik untuk preview ukuran penuh">
                                <button type="button" class="btn btn-dark btn-xs position-absolute shadow-sm" id="btnPreviewSingleZoom" style="top: 8px; right: 8px; opacity: 0.88;">
                                    <i class="fas fa-search-plus mr-1"></i> Preview Penuh
                                </button>
                            </div>

                            <div class="bg-light border rounded p-2 px-3 mb-3 d-flex justify-content-between align-items-center shadow-xs">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="chkSingleSelectDownload" checked>
                                    <label class="custom-control-label small font-weight-bold text-dark" for="chkSingleSelectDownload" style="cursor: pointer;">
                                        Centang foto ini untuk diunduh
                                    </label>
                                </div>
                                <span class="badge badge-light border text-muted text-truncate ml-2" id="singleResultFileNameBadge" style="max-width: 170px;">foto.jpg</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-success font-weight-bold flex-fill mr-2 py-2" id="btnDownloadSingle">
                                    <i class="fas fa-download mr-1"></i> <span id="btnDownloadSingleText">Download Foto Terpilih</span>
                                </button>
                                <button type="button" class="btn btn-warning font-weight-bold mr-2 py-2 px-3" id="btnEditSingleResult" title="Edit jam, tanggal, lokasi, atau format foto ini">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>
                                <button type="button" class="btn btn-outline-secondary py-2" id="btnResetSingle">
                                    <i class="fas fa-redo mr-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- MODAL IMAGE ZOOM VIEWER (DENGAN NAVIGASI PREV/NEXT & CENTANG LANGSUNG) -->
<div class="modal fade" id="modalZoomPhoto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2 bg-dark text-white align-items-center">
                <div class="d-flex align-items-center text-truncate pr-2">
                    <span class="badge badge-primary mr-2 d-none" id="modalZoomCounterBadge">1 / 1</span>
                    <h6 class="modal-title font-weight-bold text-truncate mb-0" id="modalZoomTitle">Detail Foto Watermark</h6>
                </div>
                <button type="button" class="close text-white ml-auto" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-2 bg-dark position-relative">
                <button type="button" class="btn btn-light btn-sm modal-nav-btn modal-nav-prev d-none" id="btnModalPrevPhoto" title="Foto Sebelumnya (&larr;)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <img id="modalZoomImg" src="" alt="Zoom" class="img-fluid rounded" style="max-height: 76vh;">
                <button type="button" class="btn btn-light btn-sm modal-nav-btn modal-nav-next d-none" id="btnModalNextPhoto" title="Foto Berikutnya (&rarr;)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="modal-footer py-2 bg-dark text-white d-flex flex-wrap justify-content-between align-items-center border-top border-secondary">
                <div class="d-flex flex-column text-left mr-2 mb-1 mb-sm-0">
                    <div class="custom-control custom-checkbox" id="modalResultSelectWrap">
                        <input type="checkbox" class="custom-control-input" id="modalZoomSelectCheckbox" checked>
                        <label class="custom-control-label small font-weight-bold text-warning" for="modalZoomSelectCheckbox" style="cursor: pointer;">
                            Centang foto ini untuk ikut diunduh
                        </label>
                    </div>
                    <span class="small text-muted mt-1" id="modalZoomMeta" style="font-size: 11px;"></span>
                </div>
                <div class="d-flex align-items-center">
                    <button type="button" id="btnModalEditResultPhoto" class="btn btn-warning btn-sm font-weight-bold mr-2">
                        <i class="fas fa-edit mr-1"></i> Edit Foto Ini
                    </button>
                    <a href="#" id="modalZoomDownload" class="btn btn-outline-light btn-sm font-weight-bold" download>
                        <i class="fas fa-download mr-1"></i> Unduh Satuan Ini
                    </a>
                    <div id="modalInputFooterActions" class="d-none">
                        <button type="button" class="btn btn-outline-info btn-sm font-weight-bold mr-1" id="btnModalUseInSimulator">
                            <i class="fas fa-eye mr-1"></i> Pakai di Simulasi
                        </button>
                        <button type="button" class="btn btn-danger btn-sm font-weight-bold" id="btnModalRemoveInputPhoto">
                            <i class="fas fa-times-circle mr-1"></i> Batalkan Foto Ini
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT MANUAL FOTO HASIL WATERMARK -->
<div class="modal fade" id="modalEditResultPhoto" tabindex="-1" role="dialog" aria-labelledby="modalEditResultPhotoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark py-2">
                <h6 class="modal-title font-weight-bold" id="modalEditResultPhotoTitle">
                    <i class="fas fa-edit mr-1"></i> Edit Manual Foto Hasil Watermark
                </h6>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <div class="alert alert-light border py-2 px-3 small mb-3">
                    <strong>Target Edit:</strong> <span id="editResultTargetLabel" class="text-primary font-weight-bold">-</span>
                </div>

                <div class="form-row">
                    <div class="col-6 form-group mb-2">
                        <label for="editResultTime" class="small font-weight-bold text-dark mb-1">
                            <i class="far fa-clock text-warning mr-1"></i> Jam Watermark:
                        </label>
                        <input type="time" class="form-control form-control-sm" id="editResultTime">
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for="editResultDate" class="small font-weight-bold text-dark mb-1">
                            <i class="far fa-calendar-alt text-primary mr-1"></i> Tanggal Watermark:
                        </label>
                        <input type="date" class="form-control form-control-sm" id="editResultDate">
                    </div>
                </div>

                <div class="form-group mb-2 d-none" id="editResultTimeSeqGroup">
                    <label for="editResultTimeSeqMode" class="small font-weight-bold text-dark mb-1">
                        <i class="fas fa-sort-numeric-down text-info mr-1"></i> Mode Jam untuk Banyak Foto:
                    </label>
                    <select class="form-control form-control-sm" id="editResultTimeSeqMode">
                        <option value="same" selected>Sama Semua (Gunakan Jam di Atas)</option>
                        <option value="increment_1m">Berurutan (+1 Menit per Foto)</option>
                    </select>
                </div>

                <div class="form-row align-items-center mb-2">
                    <div class="col-7 form-group mb-0">
                        <label for="editResultTemplate" class="small font-weight-bold text-dark mb-1">
                            <i class="fas fa-palette text-primary mr-1"></i> Format Watermark:
                        </label>
                        <select class="form-control form-control-sm" id="editResultTemplate">
                            <option value="marki">Marki Minimalis</option>
                            <option value="timemark">Timemark Kamera</option>
                            <option value="classic">Klasik PU</option>
                        </select>
                    </div>
                    <div class="col-5 pt-3">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="editResultMiniMap" value="1">
                            <label class="custom-control-label small font-weight-bold text-success" for="editResultMiniMap" style="cursor: pointer;">
                                Mini Peta GPS
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label for="editResultSekolahSelect" class="small font-weight-bold text-dark mb-1">
                        <i class="fas fa-school text-primary mr-1"></i> Pilih dari Daftar Sekolah (Opsional):
                    </label>
                    <select class="form-control form-control-sm select2" id="editResultSekolahSelect" data-placeholder="-- Cari & Pilih Sekolah --" data-allow-clear="true" style="width: 100%;">
                        <option value=""></option>
                        <?php foreach ($sekolahList ?? [] as $sek): ?>
                            <?php
                                $sekNama = trim((string) ($sek['nama'] ?? ''));
                                if ($sekNama === '') continue;
                                $sekNpsn = trim((string) ($sek['npsn'] ?? ''));
                                $sekKec  = trim((string) ($sek['kecamatan'] ?? ''));
                                $sekKab  = trim((string) ($sek['kabupaten'] ?? ''));
                                $sekLat  = trim((string) ($sek['latitude'] ?? ''));
                                $sekLng  = trim((string) ($sek['longitude'] ?? ''));
                                $wilParts = array_filter([$sekKec, $sekKab], static fn ($v) => $v !== '' && $v !== '-');
                                $label = $sekNama . ($sekNpsn !== '' ? ' (' . $sekNpsn . ')' : '') . (! empty($wilParts) ? ' — ' . implode(', ', $wilParts) : '');
                            ?>
                            <option value="<?= esc($sekNpsn !== '' ? $sekNpsn : $sekNama); ?>"
                                    data-nama="<?= esc($sekNama); ?>"
                                    data-kecamatan="<?= esc($sekKec); ?>"
                                    data-kabupaten="<?= esc($sekKab); ?>"
                                    data-lat="<?= esc($sekLat); ?>"
                                    data-lng="<?= esc($sekLng); ?>">
                                <?= esc($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label for="editResultLocation" class="small font-weight-bold text-dark mb-1">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> Lokasi / Alamat:
                    </label>
                    <input type="text" class="form-control form-control-sm" id="editResultLocation" placeholder="Kosongkan untuk mengikuti lokasi EXIF asli">
                </div>

                <div class="form-row">
                    <div class="col-6 form-group mb-2">
                        <label for="editResultCoords" class="small font-weight-bold text-dark mb-1">Koordinat GPS:</label>
                        <input type="text" class="form-control form-control-sm" id="editResultCoords" placeholder="0.5071, 101.4478">
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for="editResultNotes" class="small font-weight-bold text-dark mb-1">Catatan:</label>
                        <input type="text" class="form-control form-control-sm" id="editResultNotes" placeholder="Opsional...">
                    </div>
                </div>

                <small class="text-muted d-block mt-1" style="font-size: 11px;">
                    <i class="fas fa-info-circle text-info mr-1"></i> Foto akan dirender ulang langsung dari berkas asli tanpa menurunkan kualitas, dan otomatis memperbarui file unduhan ZIP.
                </small>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-sm font-weight-bold px-3" id="btnApplyEditResultPhoto">
                    <i class="fas fa-magic mr-1"></i> Terapkan &amp; Render Ulang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL MAP PICKER (POPUP PETA LEAFLET DENGAN DESAIN BERSIH) -->
<div class="modal fade" id="modalPilihPeta" tabindex="-1" role="dialog" aria-labelledby="modalPilihPetaTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="max-width: 880px;">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold" id="modalPilihPetaTitle" style="font-size: 1.05rem;">
                    <i class="fas fa-map-marked-alt mr-2"></i> Pilih Lokasi &amp; Koordinat dari Peta Interaktif
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <!-- Search & GPS Row -->
                <div class="row mb-2">
                    <div class="col-md-8 mb-2 mb-md-0">
                        <div class="input-group input-group-sm">
                            <input type="text" id="mapSearchInput" class="form-control" placeholder="Ketik nama jalan, kantor, atau tempat di Riau/Indonesia...">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary" id="btnSearchMap">
                                    <i class="fas fa-search mr-1"></i> Cari Tempat
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <div class="btn-group btn-group-sm w-100" role="group">
                            <button type="button" class="btn btn-outline-info" id="btnGpsFromExif" style="display:none;" title="Arahkan peta ke koordinat EXIF foto">
                                <i class="fas fa-camera mr-1"></i> EXIF Foto
                            </button>
                            <button type="button" class="btn btn-outline-success" id="btnGpsCurrentLocation" title="Deteksi posisi GPS perangkat">
                                <i class="fas fa-location-arrow mr-1"></i> Lokasi Saya
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Leaflet Map Container -->
                <div id="mapPickerContainer" style="height: 380px; width: 100%; border-radius: 8px; border: 1px solid #ced4da; position: relative;"></div>

                <!-- Info Box Terpilih -->
                <div class="card bg-light border mt-2 mb-0 p-2 shadow-none">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <small class="text-muted d-block" style="font-size: 11px;">Alamat / Tempat Terpilih:</small>
                            <span class="font-weight-bold text-dark small text-truncate d-block" id="selectedAddressText">Klik atau geser penanda pin pada peta</span>
                        </div>
                        <div class="col-md-5 text-md-right mt-1 mt-md-0">
                            <small class="text-muted d-block" style="font-size: 11px;">Koordinat GPS:</small>
                            <code class="font-weight-bold text-primary" id="selectedCoordsText">0.507068° N, 101.447779° E</code>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <span class="small font-weight-bold text-dark"><i class="fas fa-pen-fancy mr-1 text-secondary"></i> Format Teks ke Formulir:</span>
                        <div class="d-flex align-items-center mt-1 mt-sm-0">
                            <div class="custom-control custom-radio mr-3">
                                <input type="radio" id="mapFormatCoords" name="map_text_format" class="custom-control-input" value="coords" checked>
                                <label class="custom-control-label small font-weight-bold text-primary" for="mapFormatCoords">
                                    <i class="fas fa-crosshairs mr-1"></i> Koordinat Saja
                                </label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="mapFormatAddress" name="map_text_format" class="custom-control-input" value="address">
                                <label class="custom-control-label small text-dark" for="mapFormatAddress">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Nama Alamat Lengkap
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light d-flex justify-content-between">
                <span class="small text-muted">
                    <i class="fas fa-info-circle mr-1 text-info"></i> Geser pin penanda atau klik langsung pada peta.
                </span>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold px-3" id="btnTerapkanLokasiPeta">
                        <i class="fas fa-check mr-1"></i> Gunakan Lokasi Ini
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header Card */
.header-banner-card {
    border-radius: 12px;
    background: #ffffff;
    border-top: 4px solid var(--app-primary, #0A66C2) !important;
}
.header-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(10, 102, 194, 0.1);
    color: var(--app-primary, #0A66C2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

/* Wizard Step Navigation */
.studio-control-card, .studio-preview-card {
    border-radius: 12px;
}
.wizard-steps-nav {
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    gap: 4px;
}
.wizard-step-btn {
    border-radius: 8px;
    font-weight: 600;
    font-size: 12px;
    padding: 6px 10px;
    transition: all 0.2s ease;
    border: none;
    color: #64748b;
    background: transparent;
}
.wizard-step-btn.active {
    background: #ffffff !important;
    color: var(--app-primary, #0A66C2) !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}
.wizard-step-btn .step-num {
    display: inline-block;
    width: 18px;
    height: 18px;
    line-height: 18px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #475569;
    font-size: 11px;
    text-align: center;
}
.wizard-step-btn.active .step-num {
    background: var(--app-primary, #0A66C2);
    color: #ffffff;
}

/* Template Cards */
.template-card {
    transition: all 0.2s ease-in-out;
    background-color: #fff;
    border-color: #e2e8f0 !important;
}
.template-card:hover {
    border-color: var(--app-primary, #0A66C2) !important;
    transform: translateY(-2px);
}
.template-card.active {
    border-color: var(--app-primary, #0A66C2) !important;
    border-width: 2px !important;
    background-color: #f0f7ff;
    box-shadow: 0 4px 10px rgba(10, 102, 194, 0.12);
}

.cursor-pointer {
    cursor: pointer;
}
.border-dashed {
    border-style: dashed !important;
    border-width: 2px !important;
}
.upload-dropzone {
    background-color: #f8fafc;
    border-color: #cbd5e1;
    transition: all 0.2s ease;
}
.upload-dropzone:hover, .upload-dropzone.bg-white {
    background-color: #f0f7ff !important;
    border-color: var(--app-primary, #0A66C2) !important;
}

/* Live Simulator Canvas */
.simulator-viewport {
    width: 100%;
    height: 380px;
    background-color: #1e293b;
    position: relative;
    border: 1px solid #334155;
}
.simulator-canvas-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url('https://images.unsplash.com/photo-1541888946425-d0fbb186156f?q=80&w=1200&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    filter: brightness(0.92);
}
.simulator-overlay-wrapper {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 16px;
    background: linear-gradient(180deg, rgba(0,0,0,0) 54%, rgba(0,0,0,0.62) 100%);
}
.sim-template-box {
    animation: fadeInOverlay 0.25s ease;
    transform-origin: bottom left;
    max-width: 88%;
}
.simulator-overlay-wrapper.has-minimap .sim-template-box {
    max-width: calc(100% - 116px);
}
@keyframes fadeInOverlay {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}

.sim-custom-logo-above {
    max-height: 30px;
    max-width: 110px;
    object-fit: contain;
    display: block;
    filter: drop-shadow(0 1px 3px rgba(0,0,0,0.55));
}
.sim-custom-logo-side {
    max-height: 30px;
    max-width: 100px;
    object-fit: contain;
    filter: drop-shadow(0 1px 3px rgba(0,0,0,0.55));
}

/* Template 1: Marki */
.sim-marki {
    color: #ffffff;
    text-shadow: 0 1.5px 3px rgba(0,0,0,0.72);
}
.sim-marki-clock {
    font-size: 38px;
    font-weight: 800;
    line-height: 0.96;
    letter-spacing: -0.5px;
    color: #ffffff;
}
.sim-marki-date {
    font-size: 13px;
    font-weight: 600;
    margin-top: 4px;
    color: #ffffff;
}
.sim-marki-divider {
    height: 2.2px;
    background: #ffffff;
    border-radius: 2px;
    margin: 6px 0 7px 0;
    width: 100%;
    min-width: 170px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.55);
}
.sim-marki-meta-row {
    display: flex;
    align-items: flex-start;
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.38;
    color: #ffffff;
}
.sim-marki-icon {
    width: 17px;
    flex-shrink: 0;
    text-align: center;
    margin-right: 4px;
    opacity: 0.96;
}

/* Template 2: Timemark */
.sim-timemark {
    color: #ffffff;
    text-shadow: 0 1.5px 3px rgba(0,0,0,0.72);
}
.sim-tm-pill {
    display: inline-flex;
    align-items: center;
    background: #ffffff;
    border-radius: 6px;
    padding: 4px 10px 4px 7px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.45);
    text-shadow: none;
}
.sim-tm-pill-bar {
    display: inline-block;
    width: 5px;
    height: 22px;
    background: #f5b819;
    border-radius: 3px;
    margin-right: 8px;
}
.sim-tm-pill-clock {
    font-size: 25px;
    font-weight: 800;
    line-height: 1;
    color: #0d234a;
    letter-spacing: 0.3px;
}
.sim-tm-body {
    border-left: 3px solid #f5b819;
    padding-left: 9px;
}
.sim-tm-date {
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 2px;
    color: #ffffff;
}
.sim-tm-addr {
    font-size: 11px;
    font-weight: 400;
    line-height: 1.35;
    color: #ffffff;
}

/* Template 3: Klasik PU (Sesuai GD renderClassicTemplate) */
.sim-classic {
    color: #ffffff;
    text-shadow: 0 1.5px 3px rgba(0,0,0,0.75);
}
.sim-classic-capsule {
    display: inline-flex;
    align-items: center;
    background: #ffffff;
    border-radius: 999px;
    padding: 4px 12px 4px 7px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.45);
    text-shadow: none;
}
.sim-classic-capsule-logo {
    width: 21px;
    height: 21px;
    object-fit: contain;
    margin-right: 6px;
}
.sim-classic-capsule-icon {
    color: #0c356a;
    font-size: 13px;
    margin-right: 6px;
}
.sim-classic-capsule-text {
    color: #0c356a;
    font-size: 7.5px;
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: 0.2px;
}
.sim-classic-clock {
    font-size: 33px;
    font-weight: 800;
    color: #ffffff;
    line-height: 0.95;
}
.sim-classic-vbar {
    width: 3px;
    height: 29px;
    background: #fdb813;
    margin: 0 9px;
    box-shadow: 1px 1px 2px rgba(0,0,0,0.6);
}
.sim-classic-date-stack {
    font-size: 11.5px;
    font-weight: 600;
    color: #ffffff;
    line-height: 1.25;
}
.sim-classic-lines {
    font-size: 10.5px;
    line-height: 1.38;
    color: #ffffff;
}
.sim-classic-line-first {
    display: flex;
    align-items: flex-start;
}
.sim-classic-pin {
    color: #fdb813;
    width: 14px;
    flex-shrink: 0;
    margin-top: 2px;
    margin-right: 3px;
}
.sim-classic-line-sub {
    padding-left: 17px;
}

/* Mini Peta GPS Overlay (Pojok Kanan Bawah) */
.sim-minimap-box {
    position: absolute;
    right: 16px;
    bottom: 16px;
    width: 96px;
    height: 96px;
    border-radius: 7px;
    border: 2px solid rgba(255,255,255,0.92);
    box-shadow: 0 3px 10px rgba(0,0,0,0.48);
    overflow: hidden;
    background: #eef2e6;
}
.sim-minimap-tiles {
    position: absolute;
    inset: 0;
    opacity: 0.94;
}
.sim-minimap-pin {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -92%);
    color: #e53935;
    font-size: 20px;
    line-height: 1;
    filter: drop-shadow(0 2px 2px rgba(0,0,0,0.45));
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Galeri Hasil Preview & Checkbox */
.result-photo-card {
    transition: all 0.18s ease;
    border: 2px solid #cbd5e1 !important;
    background: #f8fafc;
}
.result-photo-card.is-selected {
    border-color: #16a34a !important;
    background: #f0fdf4;
    box-shadow: 0 2px 8px rgba(22, 163, 74, 0.16);
}
.result-photo-card.is-unselected {
    opacity: 0.60;
    background: #f1f5f9;
}
.result-photo-card.is-unselected:hover {
    opacity: 0.88;
}
.result-card-check-badge {
    position: absolute;
    top: 6px;
    left: 6px;
    z-index: 4;
    background: rgba(255, 255, 255, 0.94);
    border-radius: 5px;
    padding: 2px 6px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.32);
    cursor: pointer;
    line-height: 1;
    display: flex;
    align-items: center;
}
.result-card-check-badge input[type="checkbox"] {
    cursor: pointer;
    width: 15px;
    height: 15px;
    margin: 0;
    accent-color: #16a34a;
}
.result-card-zoom-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    z-index: 4;
    background: rgba(15, 23, 42, 0.78);
    color: #ffffff;
    border: none;
    border-radius: 5px;
    padding: 3px 6px;
    font-size: 11px;
    line-height: 1;
    cursor: pointer;
    transition: background 0.15s ease;
}
.result-card-zoom-btn:hover {
    background: rgba(10, 102, 194, 0.95);
    color: #ffffff;
}
.result-card-edit-btn {
    position: absolute;
    top: 6px;
    right: 32px;
    z-index: 4;
    background: rgba(245, 158, 11, 0.92);
    color: #0f172a;
    border: none;
    border-radius: 5px;
    padding: 3px 6px;
    font-size: 11px;
    line-height: 1;
    cursor: pointer;
    transition: background 0.15s ease;
}
.result-card-edit-btn:hover {
    background: #d97706;
    color: #ffffff;
}
.modal-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    opacity: 0.82;
    box-shadow: 0 2px 8px rgba(0,0,0,0.45);
    display: flex;
    align-items: center;
    justify-content: center;
}
.modal-nav-btn:hover {
    opacity: 1;
}
.modal-nav-prev { left: 12px; }
.modal-nav-next { right: 12px; }

/* Galeri Preview Foto Terpilih (Langkah 1 Sebelum Proses) */
.input-photo-card {
    border: 1.5px solid #cbd5e1;
    border-radius: 7px;
    background: #f8fafc;
    transition: all 0.16s ease;
}
.input-photo-card:hover {
    border-color: var(--app-primary, #0A66C2);
    background: #f0f7ff;
}
.input-card-remove-btn {
    position: absolute;
    top: 4px;
    right: 4px;
    z-index: 4;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: none;
    background: rgba(220, 38, 38, 0.90);
    color: #ffffff;
    font-size: 11px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 1px 4px rgba(0,0,0,0.35);
    transition: transform 0.15s ease, background 0.15s ease;
}
.input-card-remove-btn:hover {
    background: #b91c1c;
    transform: scale(1.08);
}
.input-card-zoom-btn {
    position: absolute;
    top: 4px;
    left: 4px;
    z-index: 4;
    width: 22px;
    height: 22px;
    border-radius: 5px;
    border: none;
    background: rgba(15, 23, 42, 0.75);
    color: #ffffff;
    font-size: 10px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.input-card-zoom-btn:hover {
    background: rgba(10, 102, 194, 0.95);
}
</style>
<?= $this->endSection(); ?>

<?= $this->section('pageScripts'); ?>
<script src="<?= esc(media_url('assets/leaflet/leaflet.js')); ?>"></script>
<script src="<?= esc(media_url('assets/exif/exifr.full.umd.js')); ?>"></script>
<script src="<?= esc(media_url('assets/heic/heic-to.min.js')); ?>"></script>
<script src="<?= esc(media_url('assets/heic/heic2any.min.js')); ?>"></script>
<script src="<?= esc(media_url('assets/adminlte/plugins/jszip/jszip.min.js')); ?>"></script>
<script>
$(function() {
    'use strict';

    // State Variables
    var selectedFiles = [];
    var singleGeneratedUri = null;
    var singleProcessedFileName = null;
    var singleResultItem = null;
    var currentZipDownloadUrl = null;
    var currentBatchToken = null;
    var currentBatchImages = [];
    var activeModalPhotoIndex = -1;
    var activeModalInputIndex = -1;
    var modalPreviewMode = 'result'; // 'input' | 'result'
    var inputPreviewVisibleCount = 24;
    var isDownloadingSelectedZip = false;
    var editTargetItems = [];
    var isReprocessingEdit = false;
    var isProcessing = false;
    var currentStep = 1;

    // Base Date & Time state for Live Simulator
    var baseDate = '<?= date('Y-m-d') ?>';
    var baseTime = '<?= date('H:i') ?>';
    var lastExifDate = null;
    var lastExifTime = null;
    var lastExifCoordinates = null;
    var batchTimeScanState = {
        scanning: false,
        total: 0,
        exifCount: 0,
        earliest: null,
        latest: null,
        anchorTimestamp: null,
        durationMinutes: 0,
        isZip: false
    };
    var batchScanToken = 0;

    // Raw original selected file before any client-side canvas conversion
    var rawOriginalFirstFile = null;

    // Helper cek file HEIC / HEIF
    function isHeic(f) {
        if (!f) return false;
        var name = (f.name || '').toLowerCase();
        return name.endsWith('.heic') || name.endsWith('.heif') || f.type === 'image/heic' || f.type === 'image/heif';
    }

    // Helper format ukuran file (Bytes -> KB / MB / GB)
    function formatFileSize(bytes) {
        if (!bytes || bytes <= 0) return '0 B';
        var units = ['B', 'KB', 'MB', 'GB'];
        var i = Math.floor(Math.log(bytes) / Math.log(1024));
        return (bytes / Math.pow(1024, i)).toFixed(i >= 2 ? 1 : 0) + ' ' + units[i];
    }

    var selectedFolderName = null;

    function escapeHtml(str) {
        if (!str) return '';
        return $('<div>').text(str).html();
    }

    function isSupportedImage(f) {
        if (!f || !f.name) return false;
        var name = f.name.toLowerCase();
        if (name.startsWith('._') || name === '.ds_store' || name === 'thumbs.db') return false;
        return /\.(jpe?g|png|webp|heic|heif|zip)$/i.test(name);
    }

    function readEntryRecursive(entry, path) {
        path = path || '';
        if (entry.isFile) {
            return new Promise(function(resolve) {
                entry.file(function(file) {
                    file.customRelativePath = path + file.name;
                    resolve([file]);
                }, function() {
                    resolve([]);
                });
            });
        } else if (entry.isDirectory) {
            var dirReader = entry.createReader();
            var allEntries = [];
            function readDir() {
                return new Promise(function(resolve) {
                    dirReader.readEntries(function(results) {
                        if (!results || results.length === 0) {
                            resolve(allEntries);
                        } else {
                            allEntries = allEntries.concat(Array.from(results));
                            readDir().then(resolve);
                        }
                    }, function() {
                        resolve(allEntries);
                    });
                });
            }
            return readDir().then(function(childEntries) {
                var promises = childEntries.map(function(child) {
                    return readEntryRecursive(child, path + entry.name + '/');
                });
                return Promise.all(promises).then(function(nested) {
                    var flat = [];
                    nested.forEach(function(arr) { flat = flat.concat(arr); });
                    return flat;
                });
            });
        }
        return Promise.resolve([]);
    }

    // Patch exifr HEIC parser agar mengenali box ftyp iPhone modern (panjang box > 50 & brand compatible)
    if (typeof exifr !== 'undefined' && exifr.fileParsers && exifr.fileParsers.has('heic')) {
        try {
            var heicParser = exifr.fileParsers.get('heic');
            var origHeicCanHandle = heicParser.canHandle;
            heicParser.canHandle = function(buffer, header) {
                if (header === 0) {
                    try {
                        var box = buffer.getString(4, 4);
                        if (box === 'ftyp') {
                            var major = buffer.getString(8, 4);
                            var brands = ['heic', 'heix', 'hevc', 'heim', 'heis', 'hevm', 'hevs', 'mif1', 'msf1', 'miaf'];
                            if (brands.indexOf(major) !== -1) return true;
                            var len = buffer.getUint32 ? buffer.getUint32(0) : buffer.getUint16(2);
                            var maxCheck = Math.min(len || 256, 256);
                            for (var off = 16; off < maxCheck; off += 4) {
                                var brand = buffer.getString(off, 4);
                                if (brands.indexOf(brand) !== -1) return true;
                            }
                        }
                    } catch (e) {}
                }
                return origHeicCanHandle.call(this, buffer, header);
            };
        } catch (e) {
            console.warn('Gagal patching exifr HEIC parser:', e);
        }
    }

    // -------------------------------------------------------------------------
    // 1. WIZARD STEP NAVIGATION (OPSI 1)
    // -------------------------------------------------------------------------
    function goToStep(step) {
        currentStep = parseInt(step, 10);
        $('.wizard-step-btn').removeClass('active').addClass('text-muted');
        $('#tabBtnStep' + currentStep).addClass('active').removeClass('text-muted');

        $('.wizard-step-pane').addClass('d-none').removeClass('active');
        $('#wizardStepPane' + currentStep).removeClass('d-none').addClass('active');

        // Scroll smooth to top of form on mobile
        if ($(window).width() < 768) {
            $('html, body').animate({ scrollTop: $('#watermarkForm').offset().top - 20 }, 250);
        }
        updateSummaryCard();
    }

    $('.wizard-step-btn').on('click', function() {
        var targetStep = $(this).data('step');
        goToStep(targetStep);
    });

    $('.btn-next-step').on('click', function() {
        var target = $(this).data('target');
        goToStep(target);
    });

    $('.btn-prev-step').on('click', function() {
        var target = $(this).data('target');
        goToStep(target);
    });

    // -------------------------------------------------------------------------
    // 2. TEMPLATE CARD & MINI PETA SELECTION
    // -------------------------------------------------------------------------
    var defaultClassicLogoUrl = <?= json_encode($defaultLogoUrl ?? ''); ?>;
    var customLogoPreviewUrl = null;

    var templateLabels = {
        'marki': 'Marki Minimalis',
        'timemark': 'Timemark Kamera',
        'classic': 'Klasik PU'
    };

    $('.template-card').on('click', function() {
        $('.template-card').removeClass('active');
        $('.template-card').find('.check-badge').addClass('d-none');
        $('.template-card').find('.d-flex.align-items-center.justify-content-between.mb-1 > span:first-child')
            .removeClass('text-primary').addClass('text-dark');
        
        $(this).addClass('active');
        $(this).find('input[type="radio"]').prop('checked', true);
        $(this).find('.check-badge').removeClass('d-none');
        $(this).find('.d-flex.align-items-center.justify-content-between.mb-1 > span:first-child')
            .removeClass('text-dark').addClass('text-primary');

        var val = $(this).data('val');
        $('#activeTemplateBadge').text(templateLabels[val] || val);
        $('#summaryTemplate').text(templateLabels[val] || val);

        updateLiveSimulator();
        updateSummaryCard();
    });

    $('#showMiniMap').on('change', function() {
        updateLiveSimulator();
        updateSummaryCard();
    });

    // -------------------------------------------------------------------------
    // 3. DROPZONE & FILE INPUT HANDLING
    // -------------------------------------------------------------------------
    var $dropzone = $('#dropzoneArea');
    var $fileInput = $('#fileInput');
    var $folderInput = $('#folderInput');

    $dropzone.on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $dropzone.addClass('bg-white');
    });

    $dropzone.on('dragleave drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $dropzone.removeClass('bg-white');
    });

    $dropzone.on('drop', function(e) {
        var dt = e.originalEvent.dataTransfer;
        if (!dt) return;

        var items = dt.items;
        if (items && items.length > 0 && typeof items[0].webkitGetAsEntry === 'function') {
            var entryPromises = [];
            var detectedFolder = null;
            for (var i = 0; i < items.length; i++) {
                var entry = items[i].webkitGetAsEntry();
                if (entry) {
                    if (entry.isDirectory && !detectedFolder) {
                        detectedFolder = entry.name;
                    }
                    entryPromises.push(readEntryRecursive(entry, ''));
                }
            }
            Promise.all(entryPromises).then(function(results) {
                var allFiles = [];
                results.forEach(function(arr) { allFiles = allFiles.concat(arr); });
                var validFiles = allFiles.filter(isSupportedImage);
                if (validFiles.length > 0) {
                    handleSelectedFiles(validFiles, detectedFolder);
                } else if (allFiles.length > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Format Tidak Didukung',
                        text: 'Folder atau berkas yang ditarik tidak memuat foto berformat JPG, PNG, WebP, atau HEIC.'
                    });
                } else if (dt.files && dt.files.length > 0) {
                    handleSelectedFiles(dt.files);
                }
            });
            return;
        }

        if (dt.files && dt.files.length > 0) {
            handleSelectedFiles(dt.files);
        }
    });

    $fileInput.on('change', function() {
        if (this.files && this.files.length > 0) {
            var picked = Array.from(this.files);
            $(this).val('');
            handleSelectedFiles(picked, null, true);
        }
    });

    $folderInput.on('change', function() {
        if (this.files && this.files.length > 0) {
            var rawList = Array.from(this.files);
            $(this).val('');
            var validFiles = rawList.filter(isSupportedImage);
            if (validFiles.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Folder Kosong / Tidak Memuat Foto',
                    text: 'Folder yang dipilih tidak memuat berkas foto berformat JPG, PNG, WebP, atau HEIC.'
                });
                return;
            }
            var rootFolder = null;
            if (validFiles[0].webkitRelativePath) {
                rootFolder = validFiles[0].webkitRelativePath.split('/')[0];
            }
            handleSelectedFiles(validFiles, rootFolder, false);
        }
    });

    function convertSingleHeic(file) {
        if (typeof HeicTo === 'function') {
            return HeicTo({ blob: file, type: 'image/jpeg', quality: 0.92 })
                .then(function(blob) {
                    var newName = file.name.replace(/\.(heic|heif)$/i, '.jpg');
                    return new File([blob], newName, { type: 'image/jpeg' });
                });
        }
        if (typeof heic2any === 'function') {
            return heic2any({ blob: file, toType: 'image/jpeg', quality: 0.92, multiple: true })
                .then(function(result) {
                    var singleBlob = Array.isArray(result) ? result[0] : result;
                    var newName = file.name.replace(/\.(heic|heif)$/i, '.jpg');
                    return new File([singleBlob], newName, { type: 'image/jpeg' });
                });
        }
        return Promise.reject(new Error('Decoder HEIC tidak tersedia di peramban.'));
    }

    // -------------------------------------------------------------------------
    // 3.1 CLIENT-SIDE EXIF EXTRACTION (INSTANT & PRESERVES RAW EXIF)
    // -------------------------------------------------------------------------
    function extractExifClientSide(file) {
        if (!file) return;

        // Jika library exifr belum termuat atau file bukan format biasa, langsung alihkan ke server
        if (typeof exifr === 'undefined') {
            extractExifPreview(file);
            return;
        }

        exifr.parse(file, {
            gps: true,
            tiff: true,
            exif: true
        }).then(function(exif) {
            var hasExif = false;
            if (exif) {
                // 1. Tanggal & Jam Asli Foto dari EXIF
                var dtOrig = exif.DateTimeOriginal || exif.CreateDate || exif.ModifyDate;
                if (dtOrig) {
                    var dt = (dtOrig instanceof Date) ? dtOrig : new Date(dtOrig);
                    if (!isNaN(dt.getTime())) {
                        var yyyy = dt.getFullYear();
                        var mm = String(dt.getMonth() + 1).padStart(2, '0');
                        var dd = String(dt.getDate()).padStart(2, '0');
                        var hh = String(dt.getHours()).padStart(2, '0');
                        var ii = String(dt.getMinutes()).padStart(2, '0');

                        lastExifDate = yyyy + '-' + mm + '-' + dd;
                        lastExifTime = hh + ':' + ii;
                        baseDate = lastExifDate;
                        baseTime = lastExifTime;

                        $('#manualDate').val(lastExifDate);
                        $('#manualTime').val(lastExifTime);
                        $('#useExifDate').prop('checked', true);
                        $('#useExifTime').prop('checked', true);
                        $('#btnRestoreDateExif').removeClass('d-none').show();
                        $('#btnRestoreTimeExif').removeClass('d-none').show();
                        $('#btnTimeFromExif').removeClass('d-none').show();
                        updateDateTimeStatusText();
                        hasExif = true;
                    }
                }

                // 2. Koordinat GPS dari EXIF
                if (typeof exif.latitude === 'number' && typeof exif.longitude === 'number') {
                    var lat = exif.latitude;
                    var lng = exif.longitude;
                    var coordsStr = lat.toFixed(6) + ', ' + lng.toFixed(6);
                    lastExifCoordinates = coordsStr;

                    $('#koordinat').val(coordsStr);
                    $('#btnGpsFromExif').removeClass('d-none').show();
                    setMarkerLocation(lat, lng, true);

                    // Otomatis lakukan reverse geocoding untuk mengisi nama alamat/lokasi
                    reverseGeocode(lat, lng, true);
                    hasExif = true;
                }

                // 3. Deskripsi jika tersedia
                if (exif.ImageDescription && (! $('#catatan').val() || $('#catatan').val().trim() === '')) {
                    $('#catatan').val(exif.ImageDescription);
                }
            }

            if (hasExif) {
                var alertHtml = '<i class="fas fa-check-circle text-success mr-1"></i> <strong>EXIF Foto Terdeteksi:</strong> ';
                if (lastExifDate) alertHtml += 'Waktu: ' + lastExifDate + ' ' + (lastExifTime || '') + ' ';
                if (lastExifCoordinates) alertHtml += '| GPS: <code>' + lastExifCoordinates + '</code> ';
                alertHtml += '<span class="text-success font-weight-bold ml-1">(Lokasi &amp; waktu otomatis diisi)</span>';
                $('#exifStatusAlert').removeClass('alert-info alert-warning alert-danger').addClass('alert-success').html(alertHtml).show();
                updateLiveSimulator();
                updateExifSummaryDisplay();
            } else {
                // Client-side tidak menemukan tag GPS/Tanggal, delegasikan ke ekstraksi server yang lebih mendalam
                extractExifPreview(file);
            }
        }).catch(function(err) {
            console.info('Client-side EXIF inspection dilewati (dialihkan ke server fallback):', err && err.message ? err.message : err);
            // Otomatis lakukan server-side inspection menggunakan file asli
            extractExifPreview(file);
        });
    }

    function revokeFilePreviewUrl(f) {
        if (f && f.__previewUrl) {
            try { URL.revokeObjectURL(f.__previewUrl); } catch (e) {}
            f.__previewUrl = null;
        }
    }

    function getOrCreateFilePreviewUrl(f) {
        if (!f) return '';
        if (f.__previewUrl) return f.__previewUrl;
        var lower = (f.name || '').toLowerCase();
        if (lower.endsWith('.zip') || isHeic(f)) return '';
        if ((f.type && f.type.indexOf('image/') === 0) || /\.(jpe?g|png|webp)$/i.test(lower)) {
            f.__previewUrl = URL.createObjectURL(f);
            return f.__previewUrl;
        }
        return '';
    }

    function handleSelectedFiles(filesList, folderName, allowAppend) {
        var incomingRaw = Array.from(filesList);
        var incomingHasZip = incomingRaw.some(function(f) { return f.name && f.name.toLowerCase().endsWith('.zip'); });
        var existingHasZip = selectedFiles.some(function(f) { return f.name && f.name.toLowerCase().endsWith('.zip'); });
        var shouldAppend = !!allowAppend && !folderName && selectedFiles.length > 0 && !incomingHasZip && !existingHasZip;

        if (!shouldAppend) {
            selectedFiles.forEach(revokeFilePreviewUrl);
            inputPreviewVisibleCount = 24;
        }

        var rawFiles = incomingRaw;
        var heicFiles = rawFiles.filter(isHeic);

        if (!shouldAppend && folderName !== undefined) {
            selectedFolderName = folderName;
        }

        // Simpan file foto mentah asli pertama sebelum konversi kanvas browser
        rawOriginalFirstFile = rawFiles.find(function(f) {
            return !f.name.toLowerCase().endsWith('.zip');
        }) || null;

        // Ekstraksi EXIF langsung dari file mentah pertama
        if (rawOriginalFirstFile) {
            extractExifClientSide(rawOriginalFirstFile);
        } else {
            // Jika file yang dipilih adalah berkas arsip .ZIP, ekstrak sampel foto pertama via JSZip untuk EXIF & preview simulator
            var zipFile = rawFiles.find(function(f) {
                return f.name.toLowerCase().endsWith('.zip');
            });

            if (zipFile && typeof JSZip !== 'undefined') {
                if (zipFile.size > 40 * 1024 * 1024) {
                    console.info('Berkas ZIP berukuran besar (' + formatFileSize(zipFile.size) + '). Pembacaan sampel di browser dilewati untuk performa.');
                    $('#simBackgroundInfo').text('Arsip ZIP (' + formatFileSize(zipFile.size) + ') - Diproses di Server');
                } else {
                    JSZip.loadAsync(zipFile).then(function(zip) {
                    var firstImageEntry = null;
                    zip.forEach(function(relativePath, zipEntry) {
                        if (firstImageEntry) return;
                        if (zipEntry.dir) return;
                        if (relativePath.indexOf('__MACOSX') !== -1 || zipEntry.name.indexOf('._') === 0) return;
                        if (/\.(jpe?g|png|webp|heic|heif)$/i.test(zipEntry.name)) {
                            firstImageEntry = zipEntry;
                        }
                    });

                    if (firstImageEntry) {
                        firstImageEntry.async('blob').then(function(blob) {
                            var sampleFile = new File([blob], firstImageEntry.name, {
                                type: firstImageEntry.name.toLowerCase().endsWith('.png') ? 'image/png' : 'image/jpeg'
                            });
                            rawOriginalFirstFile = sampleFile;
                            extractExifClientSide(sampleFile);

                            // Pasang sampel foto dari ZIP ke Simulator Background
                            var sampleUrl = URL.createObjectURL(blob);
                            $('#simulatorCanvasBg').css('background-image', 'url(' + sampleUrl + ')');
                            $('#simBackgroundInfo').text('Sampel ZIP (' + firstImageEntry.name + ')');
                        }).catch(function(err) {
                            console.info('Gagal membaca sampel gambar dari ZIP:', err);
                        });
                    }
                }).catch(function(err) {
                    console.info('Gagal membaca struktur ZIP client-side:', err);
                });
            }
        }
    }

        // Jika terdapat file HEIC (iPhone) dan library decoder tersedia, konversi client-side ke JPEG untuk preview
        if (heicFiles.length > 0 && (typeof HeicTo === 'function' || typeof heic2any === 'function')) {
            $('#fileCountBadge').removeClass('badge-secondary badge-primary badge-success').addClass('badge-warning')
                .html('<i class="fas fa-magic fa-spin mr-1"></i> Mengonversi Format iPhone...');

            var convertPromises = rawFiles.map(function(f) {
                if (isHeic(f)) {
                    // Simpan EXIF timestamp dari berkas HEIC asli sebelum dikonversi ke JPEG
                    var exifPromise = (typeof exifr !== 'undefined')
                        ? exifr.parse(f, { tiff: true, exif: true, gps: false, pick: ['DateTimeOriginal', 'CreateDate', 'ModifyDate'] }).catch(function() { return null; })
                        : Promise.resolve(null);

                    return Promise.all([
                        exifPromise,
                        convertSingleHeic(f).catch(function(err) {
                            console.info('Konversi HEIC client dilewati (dialihkan ke server):', err && err.message ? err.message : err);
                            return f;
                        })
                    ]).then(function(resArr) {
                        var exifRes = resArr[0];
                        var converted = resArr[1];
                        if (exifRes) {
                            var dtO = exifRes.DateTimeOriginal || exifRes.CreateDate || exifRes.ModifyDate;
                            if (dtO) {
                                var parsedDt = (dtO instanceof Date) ? dtO : new Date(dtO);
                                if (!isNaN(parsedDt.getTime())) {
                                    converted.__exifTimestamp = Math.floor(parsedDt.getTime() / 1000);
                                    converted.__hasExifTime = true;
                                    converted.__exifDateObj = parsedDt;
                                }
                            }
                        }
                        if (f.customRelativePath) converted.customRelativePath = f.customRelativePath;
                        return converted;
                    });
                }
                return Promise.resolve(f);
            });

            Promise.all(convertPromises).then(function(processedList) {
                var merged = shouldAppend ? selectedFiles.concat(processedList) : processedList;
                applyFilesList(merged, shouldAppend ? selectedFolderName : folderName);
            });
            return;
        }

        var finalList = shouldAppend ? selectedFiles.concat(rawFiles) : rawFiles;
        applyFilesList(finalList, shouldAppend ? selectedFolderName : folderName);
    }

    function syncSimulatorWithFirstSelectedPhoto() {
        if (selectedFiles.length === 0) {
            $('#simulatorCanvasBg').css('background-image', "url('https://images.unsplash.com/photo-1541888946425-d0fbb186156f?q=80&w=1200&auto=format&fit=crop')");
            $('#simBackgroundInfo').text('Foto Sampel');
            return;
        }
        var firstImg = selectedFiles[0];
        if (firstImg.name && firstImg.name.toLowerCase().endsWith('.zip')) {
            return;
        }
        var pUrl = getOrCreateFilePreviewUrl(firstImg);
        if (pUrl) {
            $('#simulatorCanvasBg').css('background-image', 'url(' + pUrl + ')');
            $('#simBackgroundInfo').text('Foto Anda (' + firstImg.name + ')');
        } else if (isHeic(firstImg)) {
            $('#simBackgroundInfo').text('Foto iPhone HEIC (' + firstImg.name + ')');
        }
    }

    function removeSelectedInputFile(idx) {
        if (idx < 0 || idx >= selectedFiles.length) return;
        var removed = selectedFiles.splice(idx, 1)[0];
        var wasFirst = (idx === 0);
        revokeFilePreviewUrl(removed);

        if (selectedFiles.length === 0) {
            selectedFolderName = null;
            rawOriginalFirstFile = null;
            resetBatchTimeReference();
            $('#fileCountBadge').removeClass('badge-primary badge-success badge-warning badge-info').addClass('badge-secondary').text('Belum ada file');
            $('#summaryFiles').text('0 Berkas');
            $('#fileSelectedList').empty().hide();
            $('#largeFileAlert').hide();
            syncSimulatorWithFirstSelectedPhoto();
            updateSummaryCard();
            if (modalPreviewMode === 'input' && $('#modalZoomPhoto').hasClass('show')) {
                $('#modalZoomPhoto').modal('hide');
            }
            return;
        }

        if (wasFirst) {
            rawOriginalFirstFile = selectedFiles.find(function(f) { return !f.name.toLowerCase().endsWith('.zip'); }) || null;
            if (rawOriginalFirstFile) {
                extractExifClientSide(rawOriginalFirstFile);
            }
        }

        applyFilesList(selectedFiles, selectedFolderName);

        if (modalPreviewMode === 'input' && $('#modalZoomPhoto').hasClass('show')) {
            var nextIdx = Math.min(idx, selectedFiles.length - 1);
            openInputPhotoPreviewModal(nextIdx);
        }
    }

    function clearAllSelectedInputFiles() {
        selectedFiles.forEach(revokeFilePreviewUrl);
        selectedFiles = [];
        selectedFolderName = null;
        rawOriginalFirstFile = null;
        inputPreviewVisibleCount = 24;
        resetBatchTimeReference();
        $('#fileInput').val('');
        $('#folderInput').val('');
        $('#fileCountBadge').removeClass('badge-primary badge-success badge-warning badge-info').addClass('badge-secondary').text('Belum ada file');
        $('#summaryFiles').text('0 Berkas');
        $('#fileSelectedList').empty().hide();
        $('#largeFileAlert').hide();
        syncSimulatorWithFirstSelectedPhoto();
        updateSummaryCard();
    }

    function openInputPhotoPreviewModal(idx) {
        if (!selectedFiles || idx < 0 || idx >= selectedFiles.length) return;
        modalPreviewMode = 'input';
        activeModalInputIndex = idx;
        activeModalPhotoIndex = -1;

        var f = selectedFiles[idx];
        var pUrl = getOrCreateFilePreviewUrl(f);
        var relPath = f.customRelativePath || f.webkitRelativePath || f.name;

        $('#modalResultSelectWrap').addClass('d-none');
        $('#modalZoomDownload').addClass('d-none');
        $('#btnModalEditResultPhoto').addClass('d-none');
        $('#modalInputFooterActions').removeClass('d-none');

        $('#modalZoomCounterBadge').text((idx + 1) + ' / ' + selectedFiles.length).removeClass('d-none');
        if (selectedFiles.length > 1) {
            $('#btnModalPrevPhoto').removeClass('d-none').prop('disabled', idx === 0);
            $('#btnModalNextPhoto').removeClass('d-none').prop('disabled', idx === selectedFiles.length - 1);
        } else {
            $('#btnModalPrevPhoto, #btnModalNextPhoto').addClass('d-none');
        }

        $('#modalZoomTitle').text(f.name);
        var metaStr = 'Ukuran: ' + formatFileSize(f.size || 0);
        if (relPath && relPath !== f.name) {
            metaStr += ' | Lokasi Berkas: ' + relPath;
        }
        $('#modalZoomMeta').text(metaStr);

        if (pUrl) {
            $('#modalZoomImg').attr('src', pUrl).show();
            $('#btnModalUseInSimulator').removeClass('d-none');
        } else {
            $('#modalZoomImg').attr('src', '').hide();
            $('#btnModalUseInSimulator').addClass('d-none');
        }

        if (!$('#modalZoomPhoto').hasClass('show')) {
            $('#modalZoomPhoto').modal('show');
        }
    }

    function renderSelectedInputGrid(wmDupsSkipped, sizeFormatted) {
        var $box = $('#fileSelectedList');
        $box.empty();

        var total = selectedFiles.length;
        if (total === 0) {
            $box.hide();
            return;
        }

        var headerBar = $('<div>').addClass('d-flex flex-wrap justify-content-between align-items-center pb-2 mb-2 border-bottom');
        var leftInfo = $('<div>').addClass('small');
        var folderHtml = selectedFolderName
            ? '<span class="badge badge-info mr-1"><i class="fas fa-folder-open mr-1"></i>' + escapeHtml(selectedFolderName) + '</span>'
            : '';
        var dupHtml = wmDupsSkipped > 0
            ? ' <span class="badge badge-light border text-info ml-1">' + wmDupsSkipped + ' duplikat dilewati</span>'
            : '';
        leftInfo.html(
            '<i class="fas fa-check-circle text-success mr-1"></i> ' +
            folderHtml +
            '<strong class="text-dark">' + total + ' Berkas Siap Diproses</strong> ' +
            '<span class="badge badge-secondary ml-1">' + sizeFormatted + '</span>' +
            dupHtml
        );

        var clearBtn = $('<button>')
            .attr('type', 'button')
            .addClass('btn btn-outline-danger btn-xs font-weight-bold')
            .html('<i class="fas fa-trash-alt mr-1"></i> Batal Semua')
            .on('click', function() {
                clearAllSelectedInputFiles();
            });
        headerBar.append(leftInfo).append(clearBtn);
        $box.append(headerBar);

        var gridWrap = $('<div>').addClass('row no-gutters mx-n1').css({ 'max-height': '290px', 'overflow-y': 'auto' });
        var limit = Math.min(total, inputPreviewVisibleCount);

        for (var i = 0; i < limit; i++) {
            (function(idx) {
                var f = selectedFiles[idx];
                var lower = (f.name || '').toLowerCase();
                var isZipItem = lower.endsWith('.zip');
                var pUrl = getOrCreateFilePreviewUrl(f);
                var relPath = f.customRelativePath || f.webkitRelativePath || '';
                var subFolder = '';
                if (relPath && relPath.indexOf('/') !== -1) {
                    subFolder = relPath.substring(0, relPath.lastIndexOf('/'));
                }

                var col = $('<div>').addClass('col-4 col-sm-3 px-1 mb-2');
                var card = $('<div>').addClass('input-photo-card p-1 text-center position-relative h-100');
                var mediaBox = $('<div>').addClass('position-relative');

                // Tombol batalkan foto tertentu (X)
                var btnRemove = $('<button>')
                    .attr('type', 'button')
                    .addClass('input-card-remove-btn')
                    .attr('title', 'Batalkan / hapus berkas ini')
                    .html('<i class="fas fa-times"></i>')
                    .on('click', function(e) {
                        e.stopPropagation();
                        removeSelectedInputFile(idx);
                    });
                mediaBox.append(btnRemove);

                if (pUrl) {
                    var btnZoom = $('<button>')
                        .attr('type', 'button')
                        .addClass('input-card-zoom-btn')
                        .attr('title', 'Preview foto ini')
                        .html('<i class="fas fa-search-plus"></i>')
                        .on('click', function(e) {
                            e.stopPropagation();
                            openInputPhotoPreviewModal(idx);
                        });
                    mediaBox.append(btnZoom);

                    var imgThumb = $('<img>')
                        .attr('src', pUrl)
                        .attr('alt', f.name)
                        .addClass('img-fluid rounded cursor-pointer')
                        .css({ 'height': '82px', 'width': '100%', 'object-fit': 'cover', 'display': 'block' })
                        .on('click', function() {
                            openInputPhotoPreviewModal(idx);
                        });
                    mediaBox.append(imgThumb);
                } else {
                    var iconCls = isZipItem ? 'fa-file-archive text-warning' : 'fa-file-image text-info';
                    var placeholder = $('<div>')
                        .addClass('d-flex flex-column align-items-center justify-content-center bg-white rounded border cursor-pointer')
                        .css('height', '82px')
                        .html('<i class="fas ' + iconCls + ' fa-2x"></i><small class="text-muted mt-1" style="font-size:9px;">' + (isZipItem ? 'Arsip ZIP' : 'HEIC') + '</small>')
                        .on('click', function() {
                            if (!isZipItem) openInputPhotoPreviewModal(idx);
                        });
                    mediaBox.append(placeholder);
                }

                card.append(mediaBox);

                if (subFolder) {
                    card.append(
                        $('<div>')
                            .addClass('badge badge-light border text-truncate text-secondary w-100 mt-1')
                            .css({ 'font-size': '8.5px', 'padding': '1px 3px' })
                            .attr('title', subFolder)
                            .html('<i class="fas fa-folder text-warning mr-1"></i>' + escapeHtml(subFolder))
                    );
                }

                card.append(
                    $('<div>')
                        .addClass('text-truncate font-weight-bold text-dark mt-1')
                        .css('font-size', '10.5px')
                        .attr('title', f.name)
                        .text(f.name)
                );
                card.append(
                    $('<small>')
                        .addClass('text-muted d-block')
                        .css('font-size', '9.5px')
                        .text(formatFileSize(f.size || 0))
                );

                col.append(card);
                gridWrap.append(col);
            })(i);
        }

        $box.append(gridWrap);

        if (total > limit) {
            var remaining = total - limit;
            var moreWrap = $('<div>').addClass('text-center pt-1 mt-1 border-top');
            var btnMore = $('<button>')
                .attr('type', 'button')
                .addClass('btn btn-link btn-xs font-weight-bold p-0')
                .html('<i class="fas fa-chevron-down mr-1"></i> Tampilkan +' + Math.min(24, remaining) + ' Foto Berikutnya (' + remaining + ' lainnya)')
                .on('click', function() {
                    inputPreviewVisibleCount += 24;
                    renderSelectedInputGrid(wmDupsSkipped, sizeFormatted);
                });
            moreWrap.append(btnMore);
            $box.append(moreWrap);
        }

        $box.fadeIn(120);
    }

    function applyFilesList(files, folderName) {
        var validFiles = [];
        var seenSignatures = {};
        var wmDupsSkipped = 0;

        files.forEach(function(f) {
            if (!f || !f.name) return;
            if (f.name.indexOf('._') === 0 || f.name === '.DS_Store') return;
            var sig = f.name + '__' + f.size + '__' + (f.lastModified || 0);
            if (seenSignatures[sig]) {
                wmDupsSkipped++;
                return;
            }
            seenSignatures[sig] = true;
            validFiles.push(f);
        });

        selectedFiles = validFiles;
        if (folderName !== undefined) {
            selectedFolderName = folderName;
        }
        var total = selectedFiles.length;
        var hasZip = false;
        var fileNames = [];
        var hasRawHeic = false;

        var totalSizeBytes = 0;
        selectedFiles.forEach(function(f) {
            totalSizeBytes += (f.size || 0);
            if (f.name.toLowerCase().endsWith('.zip')) {
                hasZip = true;
            }
            if (isHeic(f)) {
                hasRawHeic = true;
            }
            fileNames.push(f.name);
        });

        var sizeFormatted = formatFileSize(totalSizeBytes);
        var dupBadgeText = wmDupsSkipped > 0 ? ' • ' + wmDupsSkipped + ' duplikat dilewati' : '';

        if (selectedFolderName) {
            $('#fileCountBadge').removeClass('badge-secondary badge-warning badge-primary badge-success').addClass('badge-info').html('<i class="fas fa-folder mr-1"></i> ' + escapeHtml(selectedFolderName) + ' (' + total + ' Foto, ' + sizeFormatted + ')' + dupBadgeText);
            $('#summaryFiles').html('Folder <strong>' + escapeHtml(selectedFolderName) + '</strong> (' + total + ' Foto, ' + sizeFormatted + ')');
        } else if (total === 1 && hasZip) {
            $('#fileCountBadge').removeClass('badge-secondary badge-warning badge-primary badge-success').addClass('badge-warning').html('<i class="fas fa-file-archive mr-1"></i> 1 Arsip ZIP (' + sizeFormatted + ')');
            $('#summaryFiles').text('1 File ZIP (' + sizeFormatted + ')');
        } else if (total === 1 && hasRawHeic) {
            $('#fileCountBadge').removeClass('badge-secondary badge-warning badge-success').addClass('badge-info').html('<i class="fas fa-apple-alt mr-1"></i> 1 Foto HEIC (' + sizeFormatted + ')');
            $('#summaryFiles').text('1 Foto HEIC (' + sizeFormatted + ')');
        } else if (total === 1) {
            $('#fileCountBadge').removeClass('badge-secondary badge-warning badge-success').addClass('badge-primary').html('<i class="fas fa-image mr-1"></i> 1 Foto (' + sizeFormatted + ')');
            $('#summaryFiles').text('1 Foto (' + sizeFormatted + ')');
        } else {
            $('#fileCountBadge').removeClass('badge-secondary badge-warning badge-primary').addClass('badge-success').html('<i class="fas fa-images mr-1"></i> ' + total + ' Foto (' + sizeFormatted + ')' + dupBadgeText);
            $('#summaryFiles').text(total + ' Foto (' + sizeFormatted + ')');
        }

        renderSelectedInputGrid(wmDupsSkipped, sizeFormatted);

        // Peringatan jika total ukuran berkas di atas 100 MB
        if (totalSizeBytes > 100 * 1024 * 1024) {
            $('#largeFileAlert').html(
                '<div class="d-flex align-items-start">' +
                '<i class="fas fa-exclamation-triangle text-warning fa-lg mr-2 mt-1"></i>' +
                '<div>' +
                '<strong>Perhatian Ukuran Berkas Sangat Besar (' + sizeFormatted + '):</strong> ' +
                'Server hosting umumnya membatasi ukuran unggahan per request (100 MB – 250 MB). ' +
                'Mengunggah berkas sebesar <strong>' + sizeFormatted + '</strong> rentan memicu pemutusan koneksi (<em>ERR_HTTP2_PROTOCOL_ERROR</em> / Timeout).<br>' +
                '<strong>Saran Praktis:</strong> Disarankan membagi foto menjadi beberapa file ZIP / batch lebih kecil (misalnya 20–30 foto per batch, sekitar 50–100 MB) agar pemrosesan berjalan cepat dan lancar.' +
                '</div>' +
                '</div>'
            ).fadeIn();
        } else {
            $('#largeFileAlert').hide();
        }

        // Update background of Live Simulator
        if (total >= 1 && !hasZip) {
            syncSimulatorWithFirstSelectedPhoto();
        }

        // Jika EXIF belum terbaca dan ada file mentah asli, panggil fallback server
        if (rawOriginalFirstFile && !lastExifDate && !lastExifCoordinates) {
            extractExifPreview(rawOriginalFirstFile);
        }

        // Pindai rentang waktu (jam paling awal & paling akhir) untuk acuan pengguna
        scanBatchTimeReference(selectedFiles, hasZip);

        updateSummaryCard();
        updateExifSummaryDisplay();
    }

    function formatDateIndoShort(dt) {
        if (!dt || isNaN(dt.getTime())) return '-';
        var dd = String(dt.getDate()).padStart(2, '0');
        var mm = String(dt.getMonth() + 1).padStart(2, '0');
        var yyyy = dt.getFullYear();
        var hh = String(dt.getHours()).padStart(2, '0');
        var ii = String(dt.getMinutes()).padStart(2, '0');
        return dd + '/' + mm + '/' + yyyy + ' ' + hh + ':' + ii + ' WIB';
    }

    function formatTimeOnlyWib(dt) {
        if (!dt || isNaN(dt.getTime())) return '-';
        var hh = String(dt.getHours()).padStart(2, '0');
        var ii = String(dt.getMinutes()).padStart(2, '0');
        return hh + ':' + ii + ' WIB';
    }

    function formatDurationHuman(totalMinutes) {
        var mins = Math.max(0, Math.round(totalMinutes || 0));
        var h = Math.floor(mins / 60);
        var m = mins % 60;
        if (h > 0 && m > 0) return h + 'j ' + m + 'm';
        if (h > 0) return h + ' jam';
        return m + ' menit';
    }

    function resetBatchTimeReference() {
        batchScanToken++;
        batchTimeScanState = {
            scanning: false,
            total: 0,
            exifCount: 0,
            earliest: null,
            latest: null,
            anchorTimestamp: null,
            durationMinutes: 0,
            isZip: false
        };
        $('#batchTimeReferenceBox').addClass('d-none');
        $('#refEarliestTime, #refLatestTime, #refResultRangePreview').text('-');
        $('#refEarliestFile, #refLatestFile').text('');
    }

    function scanBatchTimeReference(files, isZipUpload) {
        var token = ++batchScanToken;
        if (!files || files.length === 0) {
            resetBatchTimeReference();
            return;
        }

        batchTimeScanState = {
            scanning: true,
            total: files.length,
            exifCount: 0,
            earliest: null,
            latest: null,
            anchorTimestamp: null,
            durationMinutes: 0,
            isZip: !!isZipUpload
        };

        $('#batchTimeReferenceBox').removeClass('d-none');
        $('#refScanStatusBadge').removeClass('badge-success badge-warning badge-secondary').addClass('badge-info')
            .html('<i class="fas fa-spinner fa-spin mr-1"></i> Memindai EXIF...');
        $('#refEarliestTime').text('Memindai...');
        $('#refLatestTime').text('Memindai...');
        $('#refEarliestFile, #refLatestFile').text('');
        $('#refResultRangePreview').text('Menghitung...');

        // Kasus Arsip ZIP
        if (isZipUpload && files.length === 1 && files[0].name.toLowerCase().endsWith('.zip')) {
            var zipFile = files[0];
            if (typeof JSZip === 'undefined' || zipFile.size > 40 * 1024 * 1024) {
                batchTimeScanState.scanning = false;
                $('#refScanStatusBadge').removeClass('badge-info').addClass('badge-secondary').text('ZIP Besar (Dipindai di Server)');
                $('#refEarliestTime').text('Otomatis di Server');
                $('#refLatestTime').text('Otomatis di Server');
                $('#refEarliestFile').text('Arsip ' + zipFile.name);
                $('#refLatestFile').text('Urut EXIF Awal → Akhir');
                updateBatchTimeRangePreview();
                return;
            }

            JSZip.loadAsync(zipFile).then(function(zip) {
                if (token !== batchScanToken) return;
                var imgEntries = [];
                zip.forEach(function(relPath, entry) {
                    if (entry.dir) return;
                    if (relPath.indexOf('__MACOSX') !== -1 || entry.name.indexOf('._') === 0) return;
                    if (/\.(jpe?g|png|webp|heic|heif)$/i.test(entry.name)) {
                        imgEntries.push(entry);
                    }
                });
                if (imgEntries.length === 0) {
                    batchTimeScanState.scanning = false;
                    $('#refScanStatusBadge').removeClass('badge-info').addClass('badge-warning').text('Tidak ada foto di ZIP');
                    updateBatchTimeRangePreview();
                    return;
                }
                batchTimeScanState.total = imgEntries.length;

                var scannedEntries = [];
                var idx = 0;
                var concurrency = 6;
                function nextZipBatch() {
                    var chunk = imgEntries.slice(idx, idx + concurrency);
                    idx += concurrency;
                    if (chunk.length === 0) return Promise.resolve();
                    return Promise.all(chunk.map(function(entry) {
                        return entry.async('arraybuffer').then(function(buf) {
                            if (typeof exifr === 'undefined') {
                                return { name: entry.name.split('/').pop(), dt: entry.date || new Date(), hasExif: false };
                            }
                            return exifr.parse(buf, { tiff: true, exif: true, gps: false, pick: ['DateTimeOriginal', 'CreateDate', 'ModifyDate'] })
                                .then(function(ex) {
                                    var dtO = ex && (ex.DateTimeOriginal || ex.CreateDate || ex.ModifyDate);
                                    var d = dtO ? ((dtO instanceof Date) ? dtO : new Date(dtO)) : null;
                                    if (d && !isNaN(d.getTime())) {
                                        return { name: entry.name.split('/').pop(), dt: d, hasExif: true };
                                    }
                                    return { name: entry.name.split('/').pop(), dt: entry.date || new Date(), hasExif: false };
                                }).catch(function() {
                                    return { name: entry.name.split('/').pop(), dt: entry.date || new Date(), hasExif: false };
                                });
                        }).catch(function() {
                            return { name: entry.name.split('/').pop(), dt: entry.date || new Date(), hasExif: false };
                        });
                    })).then(function(resList) {
                        scannedEntries = scannedEntries.concat(resList);
                        return nextZipBatch();
                    });
                }

                nextZipBatch().then(function() {
                    if (token !== batchScanToken) return;
                    finalizeBatchTimeScan(scannedEntries);
                });
            }).catch(function() {
                if (token !== batchScanToken) return;
                batchTimeScanState.scanning = false;
                $('#refScanStatusBadge').removeClass('badge-info').addClass('badge-secondary').text('Dipindai di Server');
                updateBatchTimeRangePreview();
            });
            return;
        }

        // Kasus Foto Satuan / Multi-Foto / Folder
        var scannedItems = [];
        var cursor = 0;
        var batchConcurrency = 8;

        function nextFileBatch() {
            var slice = files.slice(cursor, cursor + batchConcurrency);
            cursor += batchConcurrency;
            if (slice.length === 0) return Promise.resolve();

            return Promise.all(slice.map(function(f) {
                // Jika EXIF sudah disimpan (misal dari HEIC pra-konversi)
                if (f.__hasExifTime && f.__exifDateObj instanceof Date && !isNaN(f.__exifDateObj.getTime())) {
                    return Promise.resolve({ name: f.name, dt: f.__exifDateObj, hasExif: true, fileRef: f });
                }
                if (typeof exifr === 'undefined') {
                    var fb = f.lastModified ? new Date(f.lastModified) : new Date();
                    f.__exifTimestamp = Math.floor(fb.getTime() / 1000);
                    f.__hasExifTime = false;
                    f.__exifDateObj = fb;
                    return Promise.resolve({ name: f.name, dt: fb, hasExif: false, fileRef: f });
                }
                return exifr.parse(f, {
                    tiff: true,
                    exif: true,
                    gps: false,
                    pick: ['DateTimeOriginal', 'CreateDate', 'ModifyDate']
                }).then(function(ex) {
                    var dtO = ex && (ex.DateTimeOriginal || ex.CreateDate || ex.ModifyDate);
                    var d = dtO ? ((dtO instanceof Date) ? dtO : new Date(dtO)) : null;
                    if (d && !isNaN(d.getTime())) {
                        f.__exifTimestamp = Math.floor(d.getTime() / 1000);
                        f.__hasExifTime = true;
                        f.__exifDateObj = d;
                        return { name: f.name, dt: d, hasExif: true, fileRef: f };
                    }
                    var fb = f.lastModified ? new Date(f.lastModified) : new Date();
                    f.__exifTimestamp = Math.floor(fb.getTime() / 1000);
                    f.__hasExifTime = false;
                    f.__exifDateObj = fb;
                    return { name: f.name, dt: fb, hasExif: false, fileRef: f };
                }).catch(function() {
                    var fb = f.lastModified ? new Date(f.lastModified) : new Date();
                    f.__exifTimestamp = Math.floor(fb.getTime() / 1000);
                    f.__hasExifTime = false;
                    f.__exifDateObj = fb;
                    return { name: f.name, dt: fb, hasExif: false, fileRef: f };
                });
            })).then(function(resList) {
                scannedItems = scannedItems.concat(resList);
                return nextFileBatch();
            });
        }

        nextFileBatch().then(function() {
            if (token !== batchScanToken) return;
            finalizeBatchTimeScan(scannedItems);
        });
    }

    function finalizeBatchTimeScan(items) {
        var total = items.length;
        var exifItems = items.filter(function(it) { return it.hasExif; });
        var sourcePool = exifItems.length > 0 ? exifItems : items;

        var earliest = null;
        var latest = null;
        sourcePool.forEach(function(it) {
            if (!earliest || it.dt.getTime() < earliest.dt.getTime()) earliest = it;
            if (!latest || it.dt.getTime() > latest.dt.getTime()) latest = it;
        });

        var durationMin = (earliest && latest)
            ? Math.max(0, Math.round((latest.dt.getTime() - earliest.dt.getTime()) / 60000))
            : 0;

        batchTimeScanState.scanning = false;
        batchTimeScanState.total = total;
        batchTimeScanState.exifCount = exifItems.length;
        batchTimeScanState.earliest = earliest;
        batchTimeScanState.latest = latest;
        batchTimeScanState.anchorTimestamp = earliest ? Math.floor(earliest.dt.getTime() / 1000) : null;
        batchTimeScanState.durationMinutes = durationMin;

        if (earliest) {
            $('#refEarliestTime').text(formatDateIndoShort(earliest.dt));
            $('#refEarliestFile').text(earliest.name + (earliest.hasExif ? '' : ' (filemtime)'));
        }
        if (latest) {
            $('#refLatestTime').text(formatDateIndoShort(latest.dt));
            $('#refLatestFile').text(latest.name + (latest.hasExif ? '' : ' (filemtime)'));
        }

        var badgeText = exifItems.length + '/' + total + ' EXIF';
        if (total > 1) {
            badgeText += ' • Rentang ' + formatDurationHuman(durationMin);
        }
        $('#refScanStatusBadge')
            .removeClass('badge-info badge-warning badge-secondary badge-success')
            .addClass(exifItems.length > 0 ? 'badge-success' : 'badge-warning')
            .text(badgeText);

        // Jika foto paling awal punya EXIF dan user masih di mode default EXIF, jadikan acuan default jam awal
        if (earliest && earliest.hasExif) {
            var d = earliest.dt;
            var eDate = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            var eTime = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
            lastExifDate = eDate;
            lastExifTime = eTime;
            if ($('#useExifDate').is(':checked')) {
                baseDate = eDate;
                $('#manualDate').val(eDate);
            }
            if ($('#useExifTime').is(':checked')) {
                baseTime = eTime;
                $('#manualTime').val(eTime);
            }
        }

        updateBatchTimeRangePreview();
        updateLiveSimulator();
        updateExifSummaryDisplay();
    }

    function updateBatchTimeRangePreview() {
        if ($('#batchTimeReferenceBox').hasClass('d-none')) return;

        var total = batchTimeScanState.total || selectedFiles.length || 0;
        var h = parseInt($('#offsetHours').val(), 10) || 0;
        var m = parseInt($('#offsetMinutes').val(), 10) || 0;
        var offsetMs = ((h * 60) + m) * 60000;

        var isDateExif = $('#useExifDate').is(':checked');
        var isTimeExif = $('#useExifTime').is(':checked');
        var manualDateVal = $('#manualDate').val() || baseDate;
        var manualTimeVal = $('#manualTime').val() || baseTime;
        var seqMode = $('input[name="manual_time_mode"]:checked').val() || 'relative';
        var intervalMode = $('#intervalModeSelect').val() || 'fixed';
        var intervalMinVal = Math.max(1, parseInt($('#intervalMinutes').val(), 10) || 2);
        var randMin = Math.max(1, parseInt($('#intervalMin').val(), 10) || 1);
        var randMax = Math.max(randMin, parseInt($('#intervalMax').val(), 10) || 3);

        var earliestDt = batchTimeScanState.earliest ? new Date(batchTimeScanState.earliest.dt.getTime()) : null;
        var latestDt = batchTimeScanState.latest ? new Date(batchTimeScanState.latest.dt.getTime()) : null;

        function buildDateFromParts(dStr, tStr) {
            var dt = new Date(dStr + 'T' + (tStr && tStr.length === 5 ? tStr + ':00' : (tStr || '08:00:00')));
            return isNaN(dt.getTime()) ? new Date() : dt;
        }

        var estStart = null;
        var estEnd = null;
        var isRangeEstimate = false;

        if (isTimeExif) {
            if (earliestDt && latestDt) {
                estStart = new Date(earliestDt.getTime());
                estEnd = new Date(latestDt.getTime());
                if (!isDateExif && manualDateVal) {
                    var p = manualDateVal.split('-');
                    if (p.length === 3) {
                        estStart.setFullYear(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
                        estEnd.setFullYear(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
                    }
                }
                estStart = new Date(estStart.getTime() + offsetMs);
                estEnd = new Date(estEnd.getTime() + offsetMs);
            }
        } else {
            // Jam manual aktif
            var anchorDateStr = (!isDateExif && manualDateVal)
                ? manualDateVal
                : (earliestDt
                    ? (earliestDt.getFullYear() + '-' + String(earliestDt.getMonth() + 1).padStart(2, '0') + '-' + String(earliestDt.getDate()).padStart(2, '0'))
                    : manualDateVal);
            estStart = new Date(buildDateFromParts(anchorDateStr, manualTimeVal).getTime() + offsetMs);

            if (total <= 1 || seqMode === 'fixed') {
                estEnd = new Date(estStart.getTime());
            } else if (seqMode === 'relative') {
                var spanMs = (earliestDt && latestDt) ? Math.max(0, latestDt.getTime() - earliestDt.getTime()) : 0;
                if (spanMs === 0 && total > 1 && batchTimeScanState.exifCount === 0) {
                    spanMs = (total - 1) * intervalMinVal * 60000;
                }
                estEnd = new Date(estStart.getTime() + spanMs);
            } else if (seqMode === 'interval') {
                if (intervalMode === 'random') {
                    var avgStep = (randMin + randMax) / 2;
                    estEnd = new Date(estStart.getTime() + Math.round((total - 1) * avgStep) * 60000);
                    isRangeEstimate = true;
                } else {
                    estEnd = new Date(estStart.getTime() + ((total - 1) * intervalMinVal * 60000));
                }
            }
        }

        if (!estStart) {
            $('#refResultRangePreview').text('Dihitung otomatis di server');
            return;
        }

        if (!estEnd || total <= 1 || estStart.getTime() === estEnd.getTime()) {
            $('#refResultRangePreview').text(formatDateIndoShort(estStart));
            return;
        }

        var sameDay = (
            estStart.getFullYear() === estEnd.getFullYear() &&
            estStart.getMonth() === estEnd.getMonth() &&
            estStart.getDate() === estEnd.getDate()
        );

        var prefix = isRangeEstimate ? '~' : '';
        if (sameDay) {
            $('#refResultRangePreview').html(
                formatDateIndoShort(estStart) + ' &rarr; ' + prefix + formatTimeOnlyWib(estEnd)
            );
        } else {
            $('#refResultRangePreview').html(
                formatDateIndoShort(estStart) + ' &rarr; ' + prefix + formatDateIndoShort(estEnd) +
                ' <span class="badge badge-warning text-dark ml-1">+Hari</span>'
            );
        }
    }

    function prepareSubmissionFilesAndSequence(rawFiles) {
        var isTimeExif = $('#useExifTime').is(':checked');
        var seqMode = $('input[name="manual_time_mode"]:checked').val() || 'relative';
        var intervalMode = $('#intervalModeSelect').val() || 'fixed';
        var intervalMinutes = Math.max(1, Math.min(180, parseInt($('#intervalMinutes').val(), 10) || 2));
        var intervalMin = Math.max(1, Math.min(120, parseInt($('#intervalMin').val(), 10) || 1));
        var intervalMax = Math.max(intervalMin, Math.min(180, parseInt($('#intervalMax').val(), 10) || 3));

        var ordered = rawFiles.slice();
        var shouldSort = (!isTimeExif && (seqMode === 'relative' || seqMode === 'interval') && ordered.length > 1);

        if (shouldSort) {
            ordered.sort(function(a, b) {
                var aHas = !!a.__hasExifTime;
                var bHas = !!b.__hasExifTime;
                var aTs = typeof a.__exifTimestamp === 'number' ? a.__exifTimestamp : 0;
                var bTs = typeof b.__exifTimestamp === 'number' ? b.__exifTimestamp : 0;

                if (aHas && bHas && aTs !== bTs) {
                    return aTs - bTs;
                }
                if (aHas !== bHas) {
                    return aHas ? -1 : 1;
                }
                return (a.name || '').localeCompare(b.name || '', undefined, { numeric: true, sensitivity: 'base' });
            });
        }

        // Hitung jeda kumulatif per foto (detik) agar konsisten lintas chunk
        var offsets = [];
        var runningSec = 0;
        for (var i = 0; i < ordered.length; i++) {
            if (i === 0) {
                offsets.push(0);
            } else {
                var stepMin = intervalMinutes;
                if (seqMode === 'interval' && intervalMode === 'random') {
                    stepMin = Math.floor(Math.random() * (intervalMax - intervalMin + 1)) + intervalMin;
                }
                runningSec += (stepMin * 60);
                offsets.push(runningSec);
            }
        }

        return {
            files: ordered,
            offsets: offsets,
            manualTimeMode: seqMode,
            intervalMode: intervalMode,
            intervalMinutes: intervalMinutes,
            intervalMin: intervalMin,
            intervalMax: intervalMax,
            anchorTimestamp: batchTimeScanState.anchorTimestamp || ''
        };
    }

    function extractExifPreview(file) {
        if (!file) return;
        var formData = new FormData();
        formData.append('foto', file);
        formData.append('<?= csrf_token() ?>', $('input[name="<?= csrf_token() ?>"]').val());

        $.ajax({
            url: '<?= site_url('/admin/dokumentasi/watermark-foto/extract-meta') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(resp) {
                if (resp.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                }
                if (resp.status === 'ok') {
                    // Jika server menghasilkan thumbnail JPEG (misal untuk HEIC yang didecode server-side)
                    if (resp.preview_data_uri) {
                        $('#simulatorCanvasBg').css('background-image', 'url(' + resp.preview_data_uri + ')');
                        $('#simBackgroundInfo').text('Foto (' + file.name + ')');
                    }
                    if (resp.date) {
                        lastExifDate = resp.date;
                        baseDate = resp.date;
                        $('#manualDate').val(resp.date);
                        $('#useExifDate').prop('checked', true);
                        $('#btnRestoreDateExif').removeClass('d-none').show();
                        $('#btnTimeFromExif').removeClass('d-none').show();
                    }
                    if (resp.time) {
                        lastExifTime = resp.time;
                        baseTime = resp.time;
                        $('#manualTime').val(resp.time);
                        $('#useExifTime').prop('checked', true);
                        $('#btnRestoreTimeExif').removeClass('d-none').show();
                        $('#btnTimeFromExif').removeClass('d-none').show();
                    }
                    updateDateTimeStatusText();
                    if (resp.lat != null && resp.lng != null) {
                        var lat = parseFloat(resp.lat);
                        var lng = parseFloat(resp.lng);
                        var coordsStr = resp.coordinates || (lat.toFixed(6) + ', ' + lng.toFixed(6));
                        lastExifCoordinates = coordsStr;
                        $('#koordinat').val(coordsStr);
                        $('#btnGpsFromExif').removeClass('d-none').show();
                        setMarkerLocation(lat, lng, true);
                        reverseGeocode(lat, lng, true);
                    } else if (resp.coordinates) {
                        lastExifCoordinates = resp.coordinates;
                        $('#koordinat').val(resp.coordinates);
                        $('#btnGpsFromExif').removeClass('d-none').show();
                        var parts = resp.coordinates.split(',');
                        if (parts.length === 2) {
                            var pLat = parseFloat(parts[0]);
                            var pLng = parseFloat(parts[1]);
                            if (!isNaN(pLat) && !isNaN(pLng)) {
                                setMarkerLocation(pLat, pLng, true);
                                reverseGeocode(pLat, pLng, true);
                            }
                        }
                    }
                    if (resp.description && (! $('#catatan').val() || $('#catatan').val().trim() === '')) {
                        $('#catatan').val(resp.description);
                    }

                    if (resp.has_exif) {
                        var statusHtml = '<i class="fas fa-check-circle text-success mr-1"></i> <strong>EXIF Foto Terdeteksi (Server):</strong> ';
                        if (lastExifDate) statusHtml += 'Waktu: ' + lastExifDate + ' ' + (lastExifTime || '') + ' ';
                        if (lastExifCoordinates) statusHtml += '| GPS: <code>' + lastExifCoordinates + '</code> ';
                        statusHtml += '<span class="text-success font-weight-bold ml-1">(Lokasi &amp; waktu otomatis diisi)</span>';
                        $('#exifStatusAlert').removeClass('alert-info alert-warning alert-danger').addClass('alert-success').html(statusHtml).show();
                    } else if (!lastExifDate && !lastExifCoordinates) {
                        $('#exifStatusAlert').removeClass('alert-success alert-danger').addClass('alert-info').html('<i class="fas fa-info-circle mr-1"></i> Foto tidak memiliki metadata EXIF tanggal/GPS. Waktu otomatis diset saat ini, dan Anda dapat memilih lokasi pada peta di bawah.').show();
                    }

                    updateLiveSimulator();
                    updateExifSummaryDisplay();
                }
            },
            error: function() {}
        });
    }

    // -------------------------------------------------------------------------
    // 4. OFFSET WAKTU, METADATA EDITOR & LIVE SIMULATOR UPDATER
    // -------------------------------------------------------------------------
    $('input[name="quick_offset"]').on('change', function() {
        var val = parseInt($(this).val(), 10);
        $('#offsetHours').val(val);
        $('#offsetMinutes').val(0);
        updateOffsetBadge(val, 0);
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateBatchTimeRangePreview();
    });

    $('#offsetHours, #offsetMinutes').on('input change', function() {
        var h = parseInt($('#offsetHours').val(), 10) || 0;
        var m = parseInt($('#offsetMinutes').val(), 10) || 0;
        updateOffsetBadge(h, m);
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateBatchTimeRangePreview();
    });

    // Pengaturan mode urutan jam manual (relative / interval / fixed)
    $('input[name="manual_time_mode"]').on('change', function() {
        var mode = $(this).val();
        if (mode === 'interval') {
            $('#intervalSettingsSubBox').removeClass('d-none').slideDown(120);
        } else {
            $('#intervalSettingsSubBox').slideUp(120);
        }
        updateDateTimeStatusText();
        updateBatchTimeRangePreview();
        updateSummaryCard();
    });

    $('#intervalModeSelect').on('change', function() {
        var iMode = $(this).val();
        if (iMode === 'random') {
            $('#intervalFixedGroup').addClass('d-none');
            $('#intervalRandomGroup').removeClass('d-none');
        } else {
            $('#intervalRandomGroup').addClass('d-none');
            $('#intervalFixedGroup').removeClass('d-none');
        }
        updateDateTimeStatusText();
        updateBatchTimeRangePreview();
        updateSummaryCard();
    });

    $('#intervalMinutes, #intervalMin, #intervalMax').on('input change', function() {
        updateDateTimeStatusText();
        updateBatchTimeRangePreview();
        updateSummaryCard();
    });

    function updateOffsetBadge(h, m) {
        var text = (h >= 0 ? '+' : '') + h + ' Jam';
        if (m !== 0) {
            text += ' ' + (m >= 0 ? '+' : '') + m + ' Mnt';
        }
        $('#currentOffsetBadge').text(text);
        $('#summaryOffset').text(text);
    }

    $('#btnNow').on('click', function() {
        var now = new Date();
        var hh = String(now.getHours()).padStart(2, '0');
        var min = String(now.getMinutes()).padStart(2, '0');
        baseTime = hh + ':' + min;
        $('#manualTime').val(baseTime);
        $('#useExifTime').prop('checked', false);
        updateDateTimeStatusText();
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();

        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 });
        Toast.fire({ icon: 'info', title: 'Jam disetel ke waktu sekarang (Ganti Jam Saja)!' });
    });

    $('#btnRestoreDateExif').on('click', function() {
        if (lastExifDate) {
            baseDate = lastExifDate;
            $('#manualDate').val(lastExifDate);
            $('#useExifDate').prop('checked', true);
            updateDateTimeStatusText();
            updateLiveSimulator();
            updateExifSummaryDisplay();
            updateSummaryCard();

            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 });
            Toast.fire({ icon: 'info', title: 'Tanggal dipulihkan ke tanggal asli EXIF foto!' });
        }
    });

    $('#btnRestoreTimeExif').on('click', function() {
        if (lastExifTime) {
            baseTime = lastExifTime;
            $('#manualTime').val(lastExifTime);
            $('#useExifTime').prop('checked', true);
            updateDateTimeStatusText();
            updateLiveSimulator();
            updateExifSummaryDisplay();
            updateSummaryCard();

            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 });
            Toast.fire({ icon: 'info', title: 'Jam dipulihkan ke jam asli EXIF foto!' });
        }
    });

    $('#btnTimeFromExif').on('click', function() {
        if (lastExifDate) {
            baseDate = lastExifDate;
            $('#manualDate').val(lastExifDate);
            $('#useExifDate').prop('checked', true);
        }
        if (lastExifTime) {
            baseTime = lastExifTime;
            $('#manualTime').val(lastExifTime);
            $('#useExifTime').prop('checked', true);
        }
        $('#offsetHours').val(0);
        $('#offsetMinutes').val(0);
        updateOffsetBadge(0, 0);
        $('input[name="quick_offset"][value="0"]').prop('checked', true).parent().addClass('active').siblings().removeClass('active');
        updateDateTimeStatusText();
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();

        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
        Toast.fire({ icon: 'info', title: 'Tanggal & jam dipulihkan ke waktu asli EXIF foto!' });
    });

    $('#btnGpsFromExif').on('click', function() {
        if (lastExifCoordinates) {
            $('#koordinat').val(lastExifCoordinates);
            var parsed = parseExistingCoords(lastExifCoordinates);
            if (parsed) {
                setMarkerLocation(parsed.lat, parsed.lng, true);
                reverseGeocode(parsed.lat, parsed.lng, true);
            }
            updateLiveSimulator();
            updateExifSummaryDisplay();

            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
            Toast.fire({ icon: 'info', title: 'Koordinat GPS dipulihkan ke GPS asli EXIF foto!' });
        }
    });

    // Pilih lokasi dari dropdown Sekolah
    function formatSekolahLocationText($opt) {
        var nama = ($opt.data('nama') || '').toString().trim();
        var kec = ($opt.data('kecamatan') || '').toString().trim();
        var kab = ($opt.data('kabupaten') || '').toString().trim();
        var parts = [];
        if (nama) parts.push(nama);
        if (kec && kec !== '-') parts.push(kec);
        if (kab && kab !== '-') parts.push(kab);
        return parts.join(', ');
    }

    $('#sekolahLokasiSelect').on('change', function() {
        var val = $(this).val();
        if (!val) return;
        var $opt = $(this).find('option:selected');
        var locStr = formatSekolahLocationText($opt);
        if (locStr) {
            $('#lokasi').val(locStr);
        }

        var lat = parseFloat($opt.data('lat'));
        var lng = parseFloat($opt.data('lng'));
        if (!isNaN(lat) && !isNaN(lng) && (lat !== 0 || lng !== 0)) {
            var formattedCoords = formatCoordinates(lat, lng);
            $('#koordinat').val(formattedCoords);
            setMarkerLocation(lat, lng, true);
        }

        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();
    });

    $('#editResultSekolahSelect').on('change', function() {
        var val = $(this).val();
        if (!val) return;
        var $opt = $(this).find('option:selected');
        var locStr = formatSekolahLocationText($opt);
        if (locStr) {
            $('#editResultLocation').val(locStr);
        }
        var lat = parseFloat($opt.data('lat'));
        var lng = parseFloat($opt.data('lng'));
        if (!isNaN(lat) && !isNaN(lng) && (lat !== 0 || lng !== 0)) {
            $('#editResultCoords').val(formatCoordinates(lat, lng));
        }
    });

    // Perubahan input tanggal foto mandiri (ganti tanggal saja)
    $('#manualDate').on('input change', function() {
        $('#useExifDate').prop('checked', false);
        baseDate = $(this).val() || '<?= date('Y-m-d') ?>';
        updateDateTimeStatusText();
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();
    });

    // Perubahan input jam foto mandiri (ganti jam saja)
    $('#manualTime').on('input change', function() {
        $('#useExifTime').prop('checked', false);
        baseTime = $(this).val() || '<?= date('H:i') ?>';
        updateDateTimeStatusText();
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();
    });

    // Saklar independen Tanggal & Jam EXIF
    $('#useExifDate, #useExifTime').on('change', function() {
        if ($('#useExifDate').is(':checked') && lastExifDate) {
            $('#manualDate').val(lastExifDate);
            baseDate = lastExifDate;
        }
        if ($('#useExifTime').is(':checked') && lastExifTime) {
            $('#manualTime').val(lastExifTime);
            baseTime = lastExifTime;
        }
        updateDateTimeStatusText();
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();
    });

    function updateDateTimeStatusText() {
        var isDateExif = $('#useExifDate').is(':checked');
        var isTimeExif = $('#useExifTime').is(':checked');
        var dVal = $('#manualDate').val() || '';
        var tVal = $('#manualTime').val() || '';
        var seqMode = $('input[name="manual_time_mode"]:checked').val() || 'relative';
        var intervalMode = $('#intervalModeSelect').val() || 'fixed';
        var intervalMinVal = Math.max(1, parseInt($('#intervalMinutes').val(), 10) || 2);
        var randMin = Math.max(1, parseInt($('#intervalMin').val(), 10) || 1);
        var randMax = Math.max(randMin, parseInt($('#intervalMax').val(), 10) || 3);

        // Tampilkan pengaturan urutan jam manual hanya saat Jam EXIF dimatikan
        if (!isTimeExif) {
            $('#manualTimeSequenceBox').removeClass('d-none');
            if (seqMode === 'interval') {
                $('#intervalSettingsSubBox').removeClass('d-none').show();
            } else {
                $('#intervalSettingsSubBox').hide();
            }
        } else {
            $('#manualTimeSequenceBox').addClass('d-none');
        }

        var seqDesc = '';
        if (!isTimeExif) {
            if (seqMode === 'relative') {
                seqDesc = ' (berurutan mengikuti jeda EXIF asli)';
            } else if (seqMode === 'interval') {
                seqDesc = intervalMode === 'random'
                    ? ' (berurutan acak +' + randMin + '–' + randMax + ' mnt/foto)'
                    : ' (berurutan tetap +' + intervalMinVal + ' mnt/foto)';
            } else {
                seqDesc = ' (jam sama semua)';
            }
        }

        var $box = $('#dateTimeModeStatus');
        var $txt = $('#dateTimeModeStatusText');

        if (isDateExif && isTimeExif) {
            $box.removeClass('alert-warning alert-primary alert-danger').addClass('alert-light');
            $txt.html('<i class="fas fa-magic text-success mr-1"></i> <strong>EXIF Asli:</strong> Tanggal &amp; jam mengikuti data kamera masing-masing foto (+ offset jika diatur).');
            $('#labelUseExifDate').text('Gunakan Tanggal EXIF').removeClass('text-primary text-danger').addClass('text-muted');
            $('#labelUseExifTime').text('Gunakan Jam EXIF').removeClass('text-warning text-danger').addClass('text-muted');
        } else if (!isDateExif && isTimeExif) {
            $box.removeClass('alert-light alert-warning alert-danger').addClass('alert-primary');
            $txt.html('<i class="fas fa-calendar-day text-primary mr-1"></i> <strong>Ganti Tanggal Saja:</strong> Semua foto diubah ke tanggal <strong>' + (dVal || 'manual') + '</strong>, jam tetap mempertahankan jam asli kamera per foto.');
            $('#labelUseExifDate').text('Tanggal Manual').removeClass('text-muted text-danger').addClass('text-primary font-weight-bold');
            $('#labelUseExifTime').text('Gunakan Jam EXIF').removeClass('text-warning text-danger').addClass('text-muted');
        } else if (isDateExif && !isTimeExif) {
            $box.removeClass('alert-light alert-primary alert-danger').addClass('alert-warning');
            $txt.html('<i class="fas fa-clock text-warning mr-1"></i> <strong>Ganti Jam Saja:</strong> Mulai dari jam <strong>' + (tVal || 'manual') + ' WIB</strong>' + seqDesc + ', tanggal mempertahankan EXIF.');
            $('#labelUseExifDate').text('Gunakan Tanggal EXIF').removeClass('text-primary text-danger').addClass('text-muted');
            $('#labelUseExifTime').text('Jam Manual').removeClass('text-muted text-danger').addClass('text-warning font-weight-bold');
        } else {
            $box.removeClass('alert-light alert-primary alert-warning').addClass('alert-danger');
            $txt.html('<i class="fas fa-edit text-danger mr-1"></i> <strong>Ganti Tanggal &amp; Jam:</strong> Mulai tanggal <strong>' + (dVal || 'manual') + '</strong> jam <strong>' + (tVal || 'manual') + ' WIB</strong>' + seqDesc + '.');
            $('#labelUseExifDate').text('Tanggal Manual').removeClass('text-muted text-primary').addClass('text-danger font-weight-bold');
            $('#labelUseExifTime').text('Jam Manual').removeClass('text-muted text-warning').addClass('text-danger font-weight-bold');
        }

        updateBatchTimeRangePreview();
    }

    $('#lokasi, #koordinat, #catatan, #useExifLocation, #updateExif').on('input change', function() {
        updateLiveSimulator();
        updateExifSummaryDisplay();
        updateSummaryCard();
    });

    var daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var monthsIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var monthsFullIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    var lastMiniMapTileKey = '';

    function renderMiniMapSimulatorTiles(lat, lng) {
        var zoom = 15;
        var n = Math.pow(2, zoom);
        var clampedLat = Math.max(-85.0511, Math.min(85.0511, lat));
        var latRad = clampedLat * Math.PI / 180;
        var centerPxX = ((lng + 180) / 360) * n * 256;
        var centerPxY = (1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n * 256;

        var boxSize = 96;
        var scaleRatio = boxSize / 240; // sama dengan crop 240px di server
        var tileDisplaySize = 256 * scaleRatio;

        var key = zoom + ':' + centerPxX.toFixed(1) + ':' + centerPxY.toFixed(1);
        if (key === lastMiniMapTileKey) return;
        lastMiniMapTileKey = key;

        var leftPx = centerPxX - 120;
        var topPx = centerPxY - 120;
        var txMin = Math.floor(leftPx / 256);
        var txMax = Math.floor((leftPx + 239) / 256);
        var tyMin = Math.floor(topPx / 256);
        var tyMax = Math.floor((topPx + 239) / 256);

        var html = '';
        for (var tx = txMin; tx <= txMax; tx++) {
            for (var ty = tyMin; ty <= tyMax; ty++) {
                if (ty < 0 || ty >= n) continue;
                var wrappedTx = ((tx % n) + n) % n;
                var offsetX = ((tx * 256) - leftPx) * scaleRatio;
                var offsetY = ((ty * 256) - topPx) * scaleRatio;
                html += '<img src="https://tile.openstreetmap.org/' + zoom + '/' + wrappedTx + '/' + ty + '.png" ' +
                    'alt="" style="position:absolute;left:' + offsetX.toFixed(2) + 'px;top:' + offsetY.toFixed(2) + 'px;' +
                    'width:' + tileDisplaySize.toFixed(2) + 'px;height:' + tileDisplaySize.toFixed(2) + 'px;max-width:none;">';
            }
        }
        $('#simMiniMapTiles').html(html);
    }

    function updateLiveSimulator() {
        var h = parseInt($('#offsetHours').val(), 10) || 0;
        var m = parseInt($('#offsetMinutes').val(), 10) || 0;
        var isDateExif = $('#useExifDate').is(':checked') && lastExifDate;
        var isTimeExif = $('#useExifTime').is(':checked') && lastExifTime;

        // Hitung effective date & time
        var curDate = (!isDateExif) ? ($('#manualDate').val() || baseDate) : lastExifDate;
        var curTime = (!isTimeExif) ? ($('#manualTime').val() || baseTime) : lastExifTime;
        var calcDate = new Date(curDate + 'T' + (curTime.length === 5 ? curTime + ':00' : curTime));
        if (isNaN(calcDate.getTime())) {
            calcDate = new Date();
        }
        calcDate.setHours(calcDate.getHours() + h);
        calcDate.setMinutes(calcDate.getMinutes() + m);

        var hh = String(calcDate.getHours()).padStart(2, '0');
        var mm = String(calcDate.getMinutes()).padStart(2, '0');
        var dd = String(calcDate.getDate()).padStart(2, '0');
        var mo = String(calcDate.getMonth() + 1).padStart(2, '0');
        var yyyy = calcDate.getFullYear();

        var timeStr = hh + ':' + mm;
        var dayName = daysIndo[calcDate.getDay()] || 'Senin';
        var slashDate = dd + '/' + mo + '/' + yyyy;
        var dashDate = dd + '-' + mo + '-' + yyyy;
        var longIndoDate = calcDate.getDate() + ' ' + (monthsFullIndo[calcDate.getMonth()] || '') + ' ' + yyyy;

        var locInput = ($('#lokasi').val() || '').trim();
        var coordsInput = ($('#koordinat').val() || '').trim();
        var notesRaw = ($('#catatan').val() || '').trim();

        var effectiveCoords = coordsInput !== '' ? coordsInput : (lastExifCoordinates ? lastExifCoordinates : '0.507068° N, 101.447779° E');
        var parsedLatLng = parseExistingCoords(effectiveCoords) || { lat: 0.507068, lng: 101.447779 };
        var cardinalCompact = Math.abs(parsedLatLng.lat).toFixed(6) + '°' + (parsedLatLng.lat >= 0 ? 'N' : 'S') + ',' +
            Math.abs(parsedLatLng.lng).toFixed(6) + '°' + (parsedLatLng.lng >= 0 ? 'E' : 'W');

        var effectiveLoc = locInput !== '' ? locInput : 'Kota Pekanbaru, Riau';

        // Pisahkan nama kabupaten & kecamatan jika format terstruktur
        var kabText = '';
        var kecText = '';
        var mKecKab = effectiveLoc.match(/^(Kecamatan\s+[^,]+),\s*(Kabupaten\s+[^,]+|Kota\s+[^,]+)/i);
        var mKabKec = effectiveLoc.match(/^(Kabupaten\s+[^,]+|Kota\s+[^,]+),\s*(Kecamatan\s+[^,]+)/i);
        if (mKecKab) {
            kecText = mKecKab[1].trim();
            kabText = mKecKab[2].trim();
        } else if (mKabKec) {
            kabText = mKabKec[1].trim();
            kecText = mKabKec[2].trim();
        }

        // Logo kustom (hanya muncul di Marki & Timemark jika diunggah user; Klasik PU fallback ke default PU)
        if (customLogoPreviewUrl) {
            $('#simMarkiCustomLogo').attr('src', customLogoPreviewUrl).removeClass('d-none');
            $('#simTimemarkCustomLogo').attr('src', customLogoPreviewUrl).removeClass('d-none');
            $('#simClassicLogoImg').attr('src', customLogoPreviewUrl).removeClass('d-none');
            $('#simClassicLogoFallback').addClass('d-none');
        } else {
            $('#simMarkiCustomLogo').attr('src', '').addClass('d-none');
            $('#simTimemarkCustomLogo').attr('src', '').addClass('d-none');
            if (defaultClassicLogoUrl) {
                $('#simClassicLogoImg').attr('src', defaultClassicLogoUrl).removeClass('d-none');
                $('#simClassicLogoFallback').addClass('d-none');
            } else {
                $('#simClassicLogoImg').attr('src', '').addClass('d-none');
                $('#simClassicLogoFallback').removeClass('d-none');
            }
        }

        // 1. Marki Template (Default)
        $('#simMarkiClock').text(timeStr);
        $('#simMarkiDate').text(dayName + ' ' + dashDate);
        $('#simMarkiLocation').text((kabText && kecText) ? (kecText + ', ' + kabText) : effectiveLoc);
        $('#simMarkiCoords').text(cardinalCompact);
        if (notesRaw !== '') {
            $('#simMarkiNotes').text(notesRaw);
            $('#simMarkiNotesRow').removeClass('d-none');
        } else {
            $('#simMarkiNotes').text('');
            $('#simMarkiNotesRow').addClass('d-none');
        }

        // 2. Timemark Template
        $('#simTimemarkClock').text(timeStr);
        $('#simTimemarkDate').text(dayName + ', ' + longIndoDate);
        if (kabText && kecText) {
            $('#simTimemarkLocation').html(escapeHtml(kecText) + ',<br>' + escapeHtml(kabText) + ', Riau');
        } else {
            $('#simTimemarkLocation').text(effectiveLoc);
        }
        $('#simTimemarkCoords').text(effectiveCoords);
        if (notesRaw !== '') {
            $('#simTimemarkNotes').text(notesRaw);
            $('#simTimemarkNotesRow').removeClass('d-none');
        } else {
            $('#simTimemarkNotes').text('');
            $('#simTimemarkNotesRow').addClass('d-none');
        }

        // 3. Klasik PU Template (Persis renderClassicTemplate di server)
        $('#simClassicClock').text(timeStr);
        $('#simClassicDate').text(slashDate);
        $('#simClassicDay').text(dayName);
        if (kabText && kecText) {
            $('#simClassicLocation').html(escapeHtml(kabText) + '<div>' + escapeHtml(kecText) + '</div>');
        } else {
            $('#simClassicLocation').text(effectiveLoc);
        }
        $('#simClassicCoords').text(effectiveCoords);
        if (notesRaw !== '') {
            $('#simClassicNotes').text(notesRaw);
            $('#simClassicNotesRow').removeClass('d-none');
        } else {
            $('#simClassicNotes').text('');
            $('#simClassicNotesRow').addClass('d-none');
        }

        // Ganti overlay aktif sesuai radio template
        var selectedTemplate = $('input[name="template"]:checked').val() || 'marki';
        $('.sim-template-box').addClass('d-none');
        if (selectedTemplate === 'marki') $('#simMarkiOverlay').removeClass('d-none');
        else if (selectedTemplate === 'timemark') $('#simTimemarkOverlay').removeClass('d-none');
        else $('#simClassicOverlay').removeClass('d-none');

        // Mini Peta GPS Live Simulator
        var isMiniMapOn = $('#showMiniMap').is(':checked');
        if (isMiniMapOn) {
            $('#simMiniMapBox').removeClass('d-none');
            $('#simulatorOverlayWrapper').addClass('has-minimap');
            renderMiniMapSimulatorTiles(parsedLatLng.lat, parsedLatLng.lng);
        } else {
            $('#simMiniMapBox').addClass('d-none');
            $('#simulatorOverlayWrapper').removeClass('has-minimap');
        }

        updateExifSummaryDisplay();
    }

    function updateExifSummaryDisplay() {
        var isExifEnabled = $('#updateExif').is(':checked');
        if (!isExifEnabled) {
            $('#metaExifStatusBadge').removeClass('badge-success').addClass('badge-secondary').html('<i class="fas fa-ban mr-1"></i> Penulisan EXIF Dinonaktifkan');
            $('#metaExifTimeSummary').html('<span class="text-muted font-italic">Tidak disinkronkan ke berkas</span>');
            $('#metaExifGpsSummary').html('<span class="text-muted font-italic">Tidak disinkronkan ke berkas</span>');
            $('#metaExifDescSummary').html('<span class="text-muted font-italic">Tidak disinkronkan ke berkas</span>');
            $('#summaryExif').removeClass('text-success').addClass('text-muted').text('Tidak (Dinonaktifkan)');
            return;
        }

        $('#metaExifStatusBadge').removeClass('badge-secondary').addClass('badge-success').html('<i class="fas fa-check-circle mr-1"></i> Sinkronisasi EXIF Aktif');
        $('#summaryExif').removeClass('text-muted').addClass('text-success').text('Ya (Tanggal, GPS & Catatan)');

        // Tanggal & Jam yang akan disematkan
        var h = parseInt($('#offsetHours').val(), 10) || 0;
        var m = parseInt($('#offsetMinutes').val(), 10) || 0;
        var curDate = $('#manualDate').val() || baseDate;
        var curTime = $('#manualTime').val() || baseTime;
        var calcDate = new Date(curDate + 'T' + (curTime.length === 5 ? curTime + ':00' : curTime));
        if (isNaN(calcDate.getTime())) calcDate = new Date();
        calcDate.setHours(calcDate.getHours() + h);
        calcDate.setMinutes(calcDate.getMinutes() + m);

        var yyyy = calcDate.getFullYear();
        var mm = String(calcDate.getMonth() + 1).padStart(2, '0');
        var dd = String(calcDate.getDate()).padStart(2, '0');
        var hh = String(calcDate.getHours()).padStart(2, '0');
        var ii = String(calcDate.getMinutes()).padStart(2, '0');
        var exifDtStr = yyyy + ':' + mm + ':' + dd + ' ' + hh + ':' + ii + ':00';
        $('#metaExifTimeSummary').html('<code>' + exifDtStr + '</code> <small class="text-muted">(' + dd + '/' + mm + '/' + yyyy + ' ' + hh + ':' + ii + ' WIB)</small>');

        // GPS
        var coordVal = ($('#koordinat').val() || '').trim();
        if (coordVal) {
            $('#metaExifGpsSummary').html('<code>' + coordVal + '</code>');
        } else if (lastExifCoordinates) {
            $('#metaExifGpsSummary').html('<code>' + lastExifCoordinates + '</code> <small class="text-success">(dari EXIF foto)</small>');
        } else {
            $('#metaExifGpsSummary').html('<span class="text-muted font-italic">0.507068, 101.447779 (Default Kantor)</span>');
        }

        // Deskripsi
        var locVal = ($('#lokasi').val() || '').trim();
        var catVal = ($('#catatan').val() || '').trim();
        var desc = [];
        if (locVal) desc.push('Lokasi: ' + locVal);
        if (catVal) desc.push('Catatan: ' + catVal);
        if (coordVal) desc.push('GPS: ' + coordVal);
        var descStr = desc.length > 0 ? desc.join(' | ') : 'Dokumentasi Lapangan Satker PPS Riau';
        $('#metaExifDescSummary').text(descStr);
    }

    function updateSummaryCard() {
        var tpl = $('input[name="template"]:checked').val() || 'marki';
        $('#summaryTemplate').text(templateLabels[tpl] || tpl);
        var mmOn = $('#showMiniMap').is(':checked');
        $('#summaryMiniMap')
            .text(mmOn ? 'Aktif (Pojok Kanan Bawah)' : 'Nonaktif')
            .toggleClass('text-success', mmOn)
            .toggleClass('text-dark', !mmOn);
        var total = selectedFiles.length;
        var h = parseInt($('#offsetHours').val(), 10) || 0;
        var m = parseInt($('#offsetMinutes').val(), 10) || 0;
        var isDateExif = $('#useExifDate').is(':checked');
        var isTimeExif = $('#useExifTime').is(':checked');
        var seqMode = $('input[name="manual_time_mode"]:checked').val() || 'relative';
        var seqLabel = seqMode === 'relative' ? 'Berurutan EXIF' : (seqMode === 'interval' ? 'Berurutan Interval' : 'Jam Sama');
        var summaryWaktu = 'EXIF Kamera Asli';
        if (!isDateExif && isTimeExif) {
            summaryWaktu = 'Ganti Tanggal Saja (' + ($('#manualDate').val() || '') + ')';
        } else if (isDateExif && !isTimeExif) {
            summaryWaktu = 'Jam Manual ' + ($('#manualTime').val() || '') + ' (' + seqLabel + ')';
        } else if (!isDateExif && !isTimeExif) {
            summaryWaktu = 'Tanggal & Jam Manual (' + seqLabel + ')';
        }
        $('#summaryWaktuMode').text(summaryWaktu);

        var isClustered = $('#groupByCoords').is(':checked');
        if (isClustered) {
            var rVal = $('#clusterRadius').val() || '100';
            $('#summaryCluster').html('<span class="text-info font-weight-bold"><i class="fas fa-layer-group mr-1"></i>Aktif (Radius ' + rVal + 'm)</span>');
        } else {
            $('#summaryCluster').text('Nonaktif (Folder Standar)');
        }

        var isJitterOn = $('#gpsJitterEnabled').is(':checked');
        if (isJitterOn) {
            var jRange = $('#gpsJitterRange').val() || '25-50';
            $('#summaryGpsJitter').html('<span class="text-primary font-weight-bold"><i class="fas fa-random mr-1"></i>Aktif (Radius ' + jRange + 'm)</span>');
        } else {
            $('#summaryGpsJitter').text('Nonaktif (Titik Tetap)');
        }

        updateOffsetBadge(h, m);
    }

    // Toggle switch variasi koordinat GPS per foto
    $('#gpsJitterEnabled').on('change', function() {
        if ($(this).is(':checked')) {
            $('#gpsJitterSettingsBox').slideDown(150);
        } else {
            $('#gpsJitterSettingsBox').slideUp(150);
        }
        updateSummaryCard();
    });

    $('#gpsJitterRange').on('change', function() {
        updateSummaryCard();
    });

    // Toggle switch pengelompokan koordinat GPS
    $('#groupByCoords').on('change', function() {
        if ($(this).is(':checked')) {
            $('#clusteringSettingsBox').slideDown(150);
        } else {
            $('#clusteringSettingsBox').slideUp(150);
        }
        updateSummaryCard();
    });

    $('#clusterRadius').on('change', function() {
        var val = $(this).val();
        $('#clusterRadiusBadge').text('Radius ' + val + 'm');
        updateSummaryCard();
    });

    $('#wmGroupingMode').on('change', function() {
        var mode = $(this).val();
        var $badge = $('#wmGroupingModeBadge');
        var $help = $('#wmGroupingModeHelp');

        if (mode === 'kab_kec_kel') {
            $badge.removeClass().addClass('badge badge-success px-2 py-0 font-weight-bold').text('Detail (3 Tingkat)');
            $help.html('<i class="fas fa-info-circle mr-1"></i> Struktur: <code>Kabupaten_Meranti/Kecamatan_Tasik_Putri_Puyu/Desa_Mengkirau/foto.jpg</code>');
        } else if (mode === 'kab_kec_spot') {
            $badge.removeClass().addClass('badge badge-warning text-dark px-2 py-0 font-weight-bold').text('Spot Radius (3 Tingkat)');
            $help.html('<i class="fas fa-info-circle mr-1"></i> Struktur: <code>Kabupaten_Siak/Kecamatan_Siak/Spot_01_0.9780_101.9961/foto.jpg</code>');
        } else if (mode === 'kab') {
            $badge.removeClass().addClass('badge badge-secondary px-2 py-0 font-weight-bold').text('Ringkas (1 Tingkat)');
            $help.html('<i class="fas fa-info-circle mr-1"></i> Struktur: <code>Kabupaten_Bengkalis/foto.jpg</code>');
        } else {
            $badge.removeClass().addClass('badge badge-primary px-2 py-0 font-weight-bold').text('Standar (2 Tingkat)');
            $help.html('<i class="fas fa-info-circle mr-1"></i> Struktur: <code>Kabupaten_Kampar/Kecamatan_Tambang/foto.jpg</code>');
        }
        updateSummaryCard();
    });

    // Logo label & live simulator preview update
    $('#logo').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Pilih logo instansi (PNG/JPG)...');
        if (customLogoPreviewUrl) {
            URL.revokeObjectURL(customLogoPreviewUrl);
            customLogoPreviewUrl = null;
        }
        if (this.files && this.files[0]) {
            customLogoPreviewUrl = URL.createObjectURL(this.files[0]);
        }
        updateLiveSimulator();
    });

    // -------------------------------------------------------------------------
    // 5. DUAL VIEW SWITCHER: SIMULATOR vs HASIL
    // -------------------------------------------------------------------------
    $('#btnTabSimulator').on('click', function() {
        $('#btnTabSimulator').addClass('btn-primary').removeClass('btn-light text-muted');
        $('#btnTabResult').addClass('btn-light text-muted').removeClass('btn-primary');
        $('#resultSection').hide();
        $('#liveSimulatorSection').fadeIn(150);
    });

    $('#btnTabResult').on('click', function() {
        $('#btnTabResult').addClass('btn-primary').removeClass('btn-light text-muted');
        $('#btnTabSimulator').addClass('btn-light text-muted').removeClass('btn-primary');
        $('#liveSimulatorSection').hide();
        $('#resultSection').fadeIn(150);
    });

    function switchToResultView() {
        $('#btnTabResult').click();
    }

    // -------------------------------------------------------------------------
    // 6. FORM SUBMIT & AJAX PROSES WATERMARK
    // -------------------------------------------------------------------------
    $('#watermarkForm').on('submit', function(e) {
        e.preventDefault();

        if (isProcessing) return;

        if (selectedFiles.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'File Belum Dipilih',
                text: 'Silakan pilih foto atau arsip ZIP pada Langkah 1 terlebih dahulu.'
            });
            goToStep(1);
            return;
        }

        var formData = new FormData();
        var totalSize = 0;
        selectedFiles.forEach(function(f) {
            totalSize += (f.size || 0);
        });

        var isZip = (selectedFiles.length === 1 && selectedFiles[0].name.toLowerCase().endsWith('.zip'));
        var prep = prepareSubmissionFilesAndSequence(selectedFiles);

        // Jika jumlah foto > 5 dan bukan zip, jalankan pemrosesan bertahap / parsial secara otomatis (5 foto per tahap)
        if (prep.files.length > 5 && !isZip) {
            executeUploadChunked(prep.files, 5, prep);
            return;
        }

        if (isZip) {
            formData.append('zip_file', prep.files[0]);
        } else if (prep.files.length === 1) {
            formData.append('foto', prep.files[0]);
            var singleRel = prep.files[0].customRelativePath || prep.files[0].webkitRelativePath || prep.files[0].name;
            formData.append('foto_path', singleRel);
            formData.append('photo_sequence_indices[]', '0');
            formData.append('photo_sequence_offsets[]', '0');
        } else {
            for (var i = 0; i < prep.files.length; i++) {
                formData.append('fotos[]', prep.files[i]);
                var multiRel = prep.files[i].customRelativePath || prep.files[i].webkitRelativePath || prep.files[i].name;
                formData.append('foto_paths[]', multiRel);
                formData.append('photo_sequence_indices[]', String(i));
                formData.append('photo_sequence_offsets[]', String(prep.offsets[i] || 0));
            }
        }

        // Form Fields
        formData.append('template', $('input[name="template"]:checked').val() || 'marki');
        formData.append('show_minimap', $('#showMiniMap').is(':checked') ? '1' : '0');
        formData.append('use_exif_date', $('#useExifDate').is(':checked') ? '1' : '0');
        formData.append('use_exif_time', $('#useExifTime').is(':checked') ? '1' : '0');
        formData.append('use_exif_location', $('#useExifLocation').is(':checked') ? '1' : '0');
        formData.append('update_exif', $('#updateExif').is(':checked') ? '1' : '0');
        formData.append('group_by_coords', $('#groupByCoords').is(':checked') ? '1' : '0');
        formData.append('cluster_radius', $('#clusterRadius').val() || '100');
        formData.append('grouping_mode', $('#wmGroupingMode').val() || 'kab_kec');
        formData.append('offset_hours', $('#offsetHours').val() || '0');
        formData.append('offset_minutes', $('#offsetMinutes').val() || '0');
        formData.append('manual_date', $('#manualDate').val() || '');
        formData.append('manual_time', $('#manualTime').val() || '');
        formData.append('manual_time_mode', prep.manualTimeMode);
        formData.append('interval_mode', prep.intervalMode);
        formData.append('interval_minutes', String(prep.intervalMinutes));
        formData.append('interval_min', String(prep.intervalMin));
        formData.append('interval_max', String(prep.intervalMax));
        if (prep.anchorTimestamp) {
            formData.append('anchor_exif_timestamp', String(prep.anchorTimestamp));
        }
        formData.append('lokasi', $('#lokasi').val() || '');
        formData.append('koordinat', $('#koordinat').val() || '');
        formData.append('gps_jitter', $('#gpsJitterEnabled').is(':checked') ? '1' : '0');
        formData.append('gps_jitter_range', $('#gpsJitterRange').val() || '25-50');
        formData.append('catatan', $('#catatan').val() || '');


        // Logo
        var logoInput = document.getElementById('logo');
        if (logoInput && logoInput.files && logoInput.files.length > 0) {
            formData.append('logo', logoInput.files[0]);
        }

        formData.append('<?= csrf_token() ?>', $('input[name="<?= csrf_token() ?>"]').val());

        // Beralih ke View Hasil & Tampilkan Loading
        // Konfirmasi peringatan jika ukuran berkas sangat besar (> 250 MB)
        if (totalSize > 250 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian: File Sangat Besar',
                html: '<div class="text-left">' +
                      '<p>Total ukuran berkas yang akan diunggah adalah <strong class="text-danger">' + formatFileSize(totalSize) + '</strong>.</p>' +
                      '<p class="small text-muted mb-2">Mengunggah berkas sebesar ini dalam satu permintaan HTTP sangat rentan terputus oleh web server hosting (<code>ERR_HTTP2_PROTOCOL_ERROR</code> / Timeout) jika koneksi internet mengalami fluktuasi atau melampaui batas server.</p>' +
                      '<div class="alert alert-info py-2 px-3 small mb-0">' +
                      '<strong>Saran Terbaik:</strong> Bagi foto menjadi 2 atau 3 file ZIP yang lebih kecil (misal per 20–30 foto). Atau lanjutkan jika server hosting Anda telah dikonfigurasi <code>upload_max_filesize 512M</code>.' +
                      '</div>' +
                      '</div>',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-upload mr-1"></i> Tetap Coba Unggah (' + formatFileSize(totalSize) + ')',
                cancelButtonText: '<i class="fas fa-times mr-1"></i> Batal &amp; Bagi Berkas',
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d'
            }).then(function(result) {
                if (result.isConfirmed) {
                    executeUploadProses(formData, totalSize);
                }
            });
            return;
        }

        executeUploadProses(formData, totalSize);
    });

    function executeUploadProses(formData, totalSize) {
        // Beralih ke View Hasil & Tampilkan Loading
        isProcessing = true;
        switchToResultView();
        var $btn = $('#btnProses');
        var originalBtnHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Sedang Memproses Watermark...');

        $('#placeholderContainer').hide();
        $('#singleResultContainer').hide();
        $('#batchResultContainer').hide();
        $('#loadingTitleText').text('Sedang Mengunggah & Memproses Watermark...');
        $('#uploadProgressBar').css('width', '0%').text('0%').removeClass('bg-success').addClass('bg-primary');
        $('#uploadProgressText').text('Menyiapkan koneksi unggahan...');
        $('#loadingContainer').fadeIn(150);

        $.ajax({
            url: '<?= site_url('/admin/dokumentasi/watermark-foto/proses') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                if (xhr.upload) {
                    xhr.upload.addEventListener('progress', function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = Math.min(100, Math.round((evt.loaded / evt.total) * 100));
                            var loadedFormatted = formatFileSize(evt.loaded);
                            var totalFormatted = formatFileSize(evt.total);
                            $('#uploadProgressBar').css('width', percentComplete + '%').text(percentComplete + '%');

                            if (percentComplete < 100) {
                                $('#loadingTitleText').text('Mengunggah Berkas ke Server (' + percentComplete + '%)...');
                                $('#uploadProgressText').html('<i class="fas fa-arrow-up text-primary mr-1"></i> Mengunggah: <strong>' + percentComplete + '%</strong> (' + loadedFormatted + ' dari ' + totalFormatted + ')');
                            } else {
                                $('#loadingTitleText').text('Sedang Memproses Watermark & EXIF di Server...');
                                $('#uploadProgressBar').removeClass('bg-primary').addClass('bg-success');
                                $('#uploadProgressText').html('<i class="fas fa-cog fa-spin text-success mr-1"></i> Berkas 100% selesai diunggah. Server sedang mengekstrak, merender watermark, dan menyematkan metadata EXIF...');
                            }
                        }
                    }, false);
                }
                return xhr;
            },
            success: function(resp) {
                if (resp.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                }

                if (resp.status === 'ok') {
                    $('#loadingContainer').hide();
                    $('#btnResetAll').show();

                    var countTotal = resp.total_processed || 1;
                    $('#resultCountBadge').text(countTotal).removeClass('d-none');

                    if (resp.mode === 'single' && resp.image_data) {
                        singleGeneratedUri = resp.image_data;
                        currentBatchToken = resp.batch_token || null;
                        singleResultItem = (resp.images && resp.images[0]) ? resp.images[0] : null;
                        if (singleResultItem && singleResultItem.file_name) {
                            singleProcessedFileName = singleResultItem.file_name;
                        } else if (selectedFiles && selectedFiles[0]) {
                            singleProcessedFileName = selectedFiles[0].name.replace(/\.(heic|heif)$/i, '.jpg');
                        }
                        if (singleProcessedFileName) {
                            singleProcessedFileName = singleProcessedFileName.replace(/^watermark[_\-\s]*/i, '');
                        }
                        $('#singlePreviewImage').attr('src', resp.image_data);
                        $('#singleResultFileNameBadge').text(singleProcessedFileName || 'foto.jpg').attr('title', singleProcessedFileName || 'foto.jpg');
                        $('#chkSingleSelectDownload').prop('checked', true).trigger('change');
                        $('#singleResultContainer').fadeIn();

                        // Notifikasi Tunggal (Rule #1: tidak double)
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: resp.message || 'Watermark foto berhasil diproses.',
                            timer: 2500,
                            showConfirmButton: false
                        });
                    } else if (resp.mode === 'batch' || resp.images) {
                        renderBatchResults(resp);
                    }
                } else {
                    $('#loadingContainer').hide();
                    $('#placeholderContainer').show();
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memproses',
                        text: resp.message || 'Terjadi kendala saat memproses watermark.'
                    });
                }
            },
            error: function(xhr, textStatus) {
                $('#loadingContainer').hide();
                $('#placeholderContainer').show();

                if (xhr.status === 403) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Ditolak / Sesi Habis',
                        text: 'Token sesi keamanan tidak valid atau izin ditolak. Halaman akan dimuat ulang.'
                    }).then(function() {
                        window.location.reload();
                    });
                    return;
                }

                var serverMsg = null;
                try {
                    var parsed = JSON.parse(xhr.responseText);
                    if (parsed && parsed.message) serverMsg = parsed.message;
                    if (parsed && parsed.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(parsed.csrf_hash);
                } catch (ex) {}

                // 1. Jika ada balasan JSON eksplisit dari server (misal validasi 422, limit 413, disk space 507, atau exception 500)
                if (serverMsg) {
                    Swal.fire({
                        icon: 'error',
                        title: (xhr.status === 413 || xhr.status === 507) ? 'Peringatan Server' : 'Gagal Memproses',
                        text: serverMsg
                    });
                    return;
                }

                // 2. Penanganan Khusus untuk Kasus Unggahan Terputus (xhr.status === 0 / connection reset / timeout)
                if (xhr.status === 0 || xhr.status === 413 || textStatus === 'timeout') {
                    var sizeInfo = formatFileSize(totalSize);
                    Swal.fire({
                        icon: 'error',
                        title: 'Koneksi Upload Terputus',
                        html: '<div class="text-left">' +
                              '<p class="mb-2">Proses unggah berkas (<strong class="text-danger">' + sizeInfo + '</strong>) terputus oleh web server (<em>ERR_HTTP2_PROTOCOL_ERROR</em> / Connection Reset / Timeout).</p>' +
                              '<div class="alert alert-warning py-2 px-3 small mb-2">' +
                              '<strong>Kemungkinan Penyebab:</strong><br>' +
                              '1. <strong>Kapasitas Hard Disk Server/Lokal Penuh:</strong> Jika ruang disk lokal atau server hampir habis (&lt; 1 GB tersisa), sistem operasi otomatis memutus koneksi saat mengekstrak berkas besar.<br>' +
                              '2. <strong>Batas Ukuran Upload Web Server:</strong> Ukuran file melebihi batas request server hosting (standar PHP / LiteSpeed adalah 100 MB – 250 MB).<br>' +
                              '3. <strong>Koneksi Timeout:</strong> Waktu transfer melebihi batas timeout server.' +
                              '</div>' +
                              '<div class="alert alert-info py-2 px-3 small mb-0">' +
                              '<strong>Solusi yang Sangat Disarankan:</strong><br>' +
                              '1. <strong>Bagi foto menjadi batch kecil:</strong> Pecah berkas ZIP atau pilih foto dalam kelompok 20–30 foto per unggahan (sekitar 50–100 MB).<br>' +
                              '2. <strong>Periksa &amp; Kosongkan Hard Disk:</strong> Kosongkan file sampah (Trash) atau berkas sementara pada komputer Anda agar tersisa minimal 3–5 GB.<br>' +
                              '3. <strong>Konfigurasi cPanel:</strong> Jika di hosting cPanel, buka <em>MultiPHP INI Editor</em> lalu naikkan <code>post_max_size</code> dan <code>upload_max_filesize</code> menjadi 512M.' +
                              '</div>' +
                              '</div>',
                        confirmButtonText: '<i class="fas fa-check mr-1"></i> Mengerti'
                    });
                    return;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan sistem saat memproses foto (Status HTTP: ' + xhr.status + ').'
                });
            },
            complete: function() {
                isProcessing = false;
                $btn.prop('disabled', false).html(originalBtnHtml);
            }
        });
    }

    var wmStopwatchInterval = null;
    var wmElapsedSeconds = 0;
    var wmLogCount = 0;

    function startWmProgressStopwatch() {
        wmElapsedSeconds = 0;
        clearInterval(wmStopwatchInterval);
        $('#wmTimerElapsedText').html('<i class="fas fa-stopwatch mr-1"></i>00:00');
        wmStopwatchInterval = setInterval(function() {
            wmElapsedSeconds++;
            var mm = String(Math.floor(wmElapsedSeconds / 60)).padStart(2, '0');
            var ss = String(wmElapsedSeconds % 60).padStart(2, '0');
            $('#wmTimerElapsedText').html('<i class="fas fa-stopwatch mr-1"></i>' + mm + ':' + ss);
        }, 1000);
    }

    function stopWmProgressStopwatch() {
        clearInterval(wmStopwatchInterval);
    }

    function addWmLogEntry(text, colorClass) {
        wmLogCount++;
        var mm = String(Math.floor(wmElapsedSeconds / 60)).padStart(2, '0');
        var ss = String(wmElapsedSeconds % 60).padStart(2, '0');
        var timeBadge = '<span class="text-secondary">[' + mm + ':' + ss + ']</span> ';
        var cls = colorClass || 'text-info';
        var line = $('<div>').addClass(cls).html(timeBadge + text);
        var $box = $('#wmProcessingLogBox');
        $box.append(line);
        $box.scrollTop($box.prop('scrollHeight'));
        $('#wmLogItemCount').text(wmLogCount + ' item');
    }

    /**
     * Memproses foto secara bertahap / parsial (Chunked Upload).
     * Mencegah timeout, memory limit, dan connection reset saat memproses puluhan/ratusan foto.
     */
    function executeUploadChunked(files, chunkSize, prepMeta) {
        chunkSize = chunkSize || 5;
        var prep = prepMeta || prepareSubmissionFilesAndSequence(files);
        var totalFiles = files.length;
        var totalChunks = Math.ceil(totalFiles / chunkSize);
        var batchId = 'bm_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);

        isProcessing = true;
        switchToResultView();
        var $btn = $('#btnProses');
        var originalBtnHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Memproses Parsial (0/' + totalFiles + ')...');

        $('#placeholderContainer').hide();
        $('#singleResultContainer').hide();
        $('#batchResultContainer').hide();

        // Reset Metric Cards & Console
        wmLogCount = 0;
        var wmDetectedWilayahSet = {};
        $('#wmProcessingLogBox').empty();
        $('#wmStatTotalFoto').text(totalFiles);
        $('#wmStatProcessedFoto').text(0);
        $('#wmStatRemainingFoto').text(totalFiles);
        $('#wmStatWilayahDitemukan').text(0);
        $('#wmBadgeTotalWilayah').text('0 Wilayah');
        $('#wmProgressPercentText').text('0%');
        $('#wmLoadingStageBadge').text('Tahap 1 dari ' + totalChunks + ' Batch');
        $('#loadingTitleText').html('<i class="fas fa-spinner fa-spin text-primary mr-2"></i>Sedang Memproses Watermark Foto...');
        $('#uploadProgressBar').css('width', '2%').text('0%').removeClass('bg-success').addClass('bg-primary');
        $('#uploadProgressText').text('Memulai pemrosesan tahap 1 dari ' + totalChunks + '...');
        $('#wmLiveGeocodeStatusText').html('<i class="fas fa-search-location fa-spin text-primary mr-1"></i> Menyiapkan antrean & koneksi identifikasi wilayah GPS...');
        $('#loadingContainer').fadeIn(150);

        startWmProgressStopwatch();
        addWmLogEntry('Menginisialisasi pemrosesan ' + totalFiles + ' foto dalam ' + totalChunks + ' batch (5 foto/batch)...', 'text-warning');

        var currentChunk = 0;

        function processNextChunk() {
            if (currentChunk >= totalChunks) {
                return;
            }

            var startIdx = currentChunk * chunkSize;
            var endIdx = Math.min(startIdx + chunkSize, totalFiles);
            var chunkSlice = files.slice(startIdx, endIdx);
            var isLast = (currentChunk === totalChunks - 1);

            var chunkFormData = new FormData();
            chunkFormData.append('batch_id', batchId);
            chunkFormData.append('chunk_index', currentChunk);
            chunkFormData.append('total_chunks', totalChunks);
            chunkFormData.append('is_last_chunk', isLast ? '1' : '0');

            // Form parameters
            chunkFormData.append('template', $('input[name="template"]:checked').val() || 'marki');
            chunkFormData.append('show_minimap', $('#showMiniMap').is(':checked') ? '1' : '0');
            chunkFormData.append('use_exif_date', $('#useExifDate').is(':checked') ? '1' : '0');
            chunkFormData.append('use_exif_time', $('#useExifTime').is(':checked') ? '1' : '0');
            chunkFormData.append('use_exif_location', $('#useExifLocation').is(':checked') ? '1' : '0');
            chunkFormData.append('update_exif', $('#updateExif').is(':checked') ? '1' : '0');
            chunkFormData.append('group_by_coords', $('#groupByCoords').is(':checked') ? '1' : '0');
            chunkFormData.append('cluster_radius', $('#clusterRadius').val() || '100');
            chunkFormData.append('grouping_mode', $('#wmGroupingMode').val() || 'kab_kec');
            chunkFormData.append('offset_hours', $('#offsetHours').val() || '0');
            chunkFormData.append('offset_minutes', $('#offsetMinutes').val() || '0');
            chunkFormData.append('manual_date', $('#manualDate').val() || '');
            chunkFormData.append('manual_time', $('#manualTime').val() || '');
            chunkFormData.append('manual_time_mode', prep.manualTimeMode);
            chunkFormData.append('interval_mode', prep.intervalMode);
            chunkFormData.append('interval_minutes', String(prep.intervalMinutes));
            chunkFormData.append('interval_min', String(prep.intervalMin));
            chunkFormData.append('interval_max', String(prep.intervalMax));
            if (prep.anchorTimestamp) {
                chunkFormData.append('anchor_exif_timestamp', String(prep.anchorTimestamp));
            }
            chunkFormData.append('lokasi', $('#lokasi').val() || '');
            chunkFormData.append('koordinat', $('#koordinat').val() || '');
            chunkFormData.append('gps_jitter', $('#gpsJitterEnabled').is(':checked') ? '1' : '0');
            chunkFormData.append('gps_jitter_range', $('#gpsJitterRange').val() || '25-50');
            chunkFormData.append('catatan', $('#catatan').val() || '');

            // Logo on chunk 0
            if (currentChunk === 0) {
                var logoInput = document.getElementById('logo');
                if (logoInput && logoInput.files && logoInput.files.length > 0) {
                    chunkFormData.append('logo', logoInput.files[0]);
                }
            }

            // Append chunk files
            for (var i = 0; i < chunkSlice.length; i++) {
                var globalIdx = startIdx + i;
                chunkFormData.append('fotos[]', chunkSlice[i]);
                var rel = chunkSlice[i].customRelativePath || chunkSlice[i].webkitRelativePath || chunkSlice[i].name;
                chunkFormData.append('foto_paths[]', rel);
                chunkFormData.append('photo_sequence_indices[]', String(globalIdx));
                chunkFormData.append('photo_sequence_offsets[]', String(prep.offsets[globalIdx] || 0));
            }

            // CSRF
            chunkFormData.append('<?= csrf_token() ?>', $('input[name="<?= csrf_token() ?>"]').val());

            var progressPercent = Math.round(((currentChunk) / totalChunks) * 100);
            $('#uploadProgressBar').css('width', Math.max(5, progressPercent) + '%').text(progressPercent + '%');
            $('#wmProgressPercentText').text(progressPercent + '%');
            $('#wmLoadingStageBadge').text('Tahap ' + (currentChunk + 1) + ' dari ' + totalChunks + ' Batch');
            $('#uploadProgressText').text('Tahap ' + (currentChunk + 1) + ' dari ' + totalChunks + ': Mengunggah & memberi watermark foto ' + (startIdx + 1) + '–' + endIdx + ' dari ' + totalFiles + ' foto...');
            $('#wmLiveGeocodeStatusText').html('<i class="fas fa-search-location text-info mr-1"></i> Tahap ' + (currentChunk + 1) + ': Mengidentifikasi nama lokasi & wilayah watermark...');
            $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> Tahap ' + (currentChunk + 1) + '/' + totalChunks + ' (' + endIdx + '/' + totalFiles + ' Foto)...');

            addWmLogEntry('⟳ Memproses Batch ' + (currentChunk + 1) + '/' + totalChunks + ' (' + chunkSlice.length + ' foto)...', 'text-info');

            $.ajax({
                url: '<?= site_url('/admin/dokumentasi/watermark-foto/proses-chunk') ?>',
                type: 'POST',
                data: chunkFormData,
                processData: false,
                contentType: false,
                dataType: 'json',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(resp) {
                    if (resp.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                    }

                    if (resp.status !== 'ok') {
                        isProcessing = false;
                        stopWmProgressStopwatch();
                        $('#loadingContainer').hide();
                        $btn.prop('disabled', false).html(originalBtnHtml);
                        addWmLogEntry('✗ Gagal di Tahap ' + (currentChunk + 1) + ': ' + (resp.message || 'Kesalahan server'), 'text-danger');
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memproses Tahap ' + (currentChunk + 1),
                            text: resp.message || 'Terjadi kesalahan saat memproses batch foto.'
                        });
                        return;
                    }

                    var doneNow = resp.processed_count || (startIdx + chunkSlice.length);
                    $('#wmStatProcessedFoto').text(doneNow);
                    $('#wmStatRemainingFoto').text(Math.max(0, totalFiles - doneNow));

                    if (resp.processed_files && resp.processed_files.length > 0) {
                        resp.processed_files.forEach(function(item) {
                            var fname = typeof item === 'object' ? item.file_name : item;
                            var hasGps = typeof item === 'object' ? item.has_gps : false;
                            var kab = (typeof item === 'object' && item.kabupaten) ? item.kabupaten : null;
                            var kec = (typeof item === 'object' && item.kecamatan) ? item.kecamatan : null;
                            var kel = (typeof item === 'object' && item.kelurahan && item.kelurahan !== '-') ? item.kelurahan : null;
                            var locName = (typeof item === 'object' && item.location) ? item.location : null;
                            var coords = (typeof item === 'object' && item.coordinates) ? item.coordinates : null;

                            if (hasGps && kab && kab !== 'Tanpa Koordinat GPS') {
                                var wKey = kab + '__' + (kec || '') + '__' + (kel || '');
                                wmDetectedWilayahSet[wKey] = true;
                                var countW = Object.keys(wmDetectedWilayahSet).length;
                                $('#wmStatWilayahDitemukan').text(countW);
                                $('#wmBadgeTotalWilayah').text(countW + ' Wilayah');

                                var locChain = escapeHtml(kab);
                                if (kec && kec !== '-') locChain += ' &rsaquo; ' + escapeHtml(kec);
                                if (kel && kel !== '-') locChain += ' &rsaquo; ' + escapeHtml(kel);

                                addWmLogEntry('✓ <span class="text-white font-weight-bold">' + escapeHtml(fname) + '</span><br>' +
                                    '<span class="text-success ml-3"><i class="fas fa-map-marker-alt text-danger mr-1"></i> <strong>' + locChain + '</strong></span>' +
                                    (coords ? ' <span class="text-muted small font-monospace">(' + escapeHtml(coords) + ')</span>' : ''), 'text-light');

                                $('#wmLiveGeocodeStatusText').html('<i class="fas fa-check-circle text-success mr-1"></i> Teridentifikasi: <strong>' + locChain + '</strong> <span class="text-muted">(' + escapeHtml(fname) + ')</span>');
                            } else {
                                addWmLogEntry('✓ <span class="text-white font-weight-bold">' + escapeHtml(fname) + '</span> &mdash; ' +
                                    '<span class="text-info">' + escapeHtml(locName || 'Watermark diterapkan') + '</span>', 'text-light');

                                $('#wmLiveGeocodeStatusText').html('<i class="fas fa-check-circle text-info mr-1"></i> Watermark diterapkan untuk ' + escapeHtml(fname));
                            }
                        });
                    } else {
                        chunkSlice.forEach(function(f) {
                            addWmLogEntry('✓ ' + escapeHtml(f.name) + ' — Watermark berhasil diterapkan', 'text-light');
                        });
                    }

                    if (!resp.is_finished) {
                        currentChunk++;
                        var nextPercent = Math.round(((currentChunk) / totalChunks) * 100);
                        $('#uploadProgressBar').css('width', nextPercent + '%').text(nextPercent + '%');
                        $('#wmProgressPercentText').text(nextPercent + '%');
                        processNextChunk();
                    } else {
                        // Selesai seluruh tahapan!
                        isProcessing = false;
                        stopWmProgressStopwatch();
                        $btn.prop('disabled', false).html(originalBtnHtml);
                        $('#wmStatProcessedFoto').text(totalFiles);
                        $('#wmStatRemainingFoto').text(0);
                        $('#uploadProgressBar').css('width', '100%').text('100%').removeClass('bg-primary').addClass('bg-success');
                        $('#wmProgressPercentText').text('100%');
                        $('#uploadProgressText').text('Selesai! Mengemas berkas galeri hasil...');

                        addWmLogEntry('🎉 Seluruh watermark foto berhasil dibuat & dikelompokkan!', 'text-success font-weight-bold');

                        setTimeout(function() {
                            $('#loadingContainer').hide();
                            renderBatchResults(resp);
                        }, 500);
                    }
                },
                error: function(xhr) {
                    isProcessing = false;
                    stopWmProgressStopwatch();
                    $('#loadingContainer').hide();
                    $btn.prop('disabled', false).html(originalBtnHtml);
                    var errMsg = 'Terjadi kesalahan jaringan atau server saat memproses tahap ' + (currentChunk + 1) + '.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    addWmLogEntry('✗ Putus koneksi pada Batch ' + (currentChunk + 1) + ': ' + errMsg, 'text-danger');
                    Swal.fire({
                        icon: 'error',
                        title: 'Koneksi Terputus di Tahap ' + (currentChunk + 1),
                        html: errMsg
                    });
                }
            });
        }

        processNextChunk();
    }

    /**
     * Buka modal preview resolusi penuh untuk item batch (mendukung navigasi Prev/Next & centang langsung).
     */
    function openBatchPhotoPreviewModal(idx) {
        if (!currentBatchImages || idx < 0 || idx >= currentBatchImages.length) return;
        modalPreviewMode = 'result';
        activeModalInputIndex = -1;
        activeModalPhotoIndex = idx;
        var img = currentBatchImages[idx];
        var thumbSrc = img.data_uri || '';
        var cleanTitle = (img.orig_name || img.file_name || 'foto.jpg').replace(/^watermark[_\-\s]*/i, '');

        $('#modalInputFooterActions').addClass('d-none');
        $('#modalResultSelectWrap').removeClass('d-none');
        $('#modalZoomDownload').removeClass('d-none');
        $('#btnModalEditResultPhoto').removeClass('d-none');
        $('#modalZoomImg').attr('src', thumbSrc).show();
        $('#modalZoomTitle').text(cleanTitle);
        $('#modalZoomCounterBadge').text((idx + 1) + ' / ' + currentBatchImages.length).removeClass('d-none');

        if (currentBatchImages.length > 1) {
            $('#btnModalPrevPhoto').removeClass('d-none').prop('disabled', idx === 0);
            $('#btnModalNextPhoto').removeClass('d-none').prop('disabled', idx === currentBatchImages.length - 1);
        } else {
            $('#btnModalPrevPhoto, #btnModalNextPhoto').addClass('d-none');
        }

        var metaText = 'Waktu: ' + (img.day || '') + ' ' + (img.date || '') + ' ' + (img.time || '');
        if (img.sub_dir) {
            metaText += ' | Folder: ' + img.sub_dir;
        }
        if (img.cluster_name) {
            metaText += ' | ' + img.cluster_name;
        }
        $('#modalZoomMeta').text(metaText);
        $('#modalZoomSelectCheckbox').prop('checked', img._selected !== false);

        var downloadUrl = img.download_url || thumbSrc;
        $('#modalZoomDownload').attr('href', downloadUrl).attr('download', cleanTitle);

        if (img.view_url) {
            var targetIdx = idx;
            var hiRes = new Image();
            hiRes.onload = function() {
                if (activeModalPhotoIndex === targetIdx) {
                    $('#modalZoomImg').attr('src', hiRes.src);
                }
            };
            hiRes.src = img.view_url;
        }

        if (!$('#modalZoomPhoto').hasClass('show')) {
            $('#modalZoomPhoto').modal('show');
        }
    }

    /**
     * Sinkronkan tampilan kartu, counter centang, checkbox per folder, dan tombol download selektif.
     */
    function syncBatchSelectionState() {
        var total = currentBatchImages.length;
        var selectedCount = 0;

        currentBatchImages.forEach(function(img, idx) {
            var isSel = (img._selected !== false);
            if (isSel) selectedCount++;
            var $card = $('#batchGalleryGrid').find('.result-photo-card[data-idx="' + idx + '"]');
            $card.toggleClass('is-selected', isSel).toggleClass('is-unselected', !isSel);
            $card.find('.result-photo-checkbox').prop('checked', isSel);
        });

        // Sinkronkan checkbox header folder lokasi (jika dikelompokkan)
        $('#batchGalleryGrid').find('.cluster-select-checkbox').each(function() {
            var cid = String($(this).data('cluster-id'));
            var groupItems = currentBatchImages.filter(function(im) { return String(im.cluster_id) === cid; });
            var groupSel = groupItems.filter(function(im) { return im._selected !== false; }).length;
            $(this).prop('checked', groupItems.length > 0 && groupSel === groupItems.length);
            this.indeterminate = (groupSel > 0 && groupSel < groupItems.length);
        });

        $('#selectedResultCountBadge')
            .text(selectedCount + ' / ' + total + ' Foto Dipilih')
            .toggleClass('badge-success', selectedCount > 0)
            .toggleClass('badge-secondary', selectedCount === 0);

        var $btnDl = $('#btnDownloadSelectedResults');
        var $btnTxt = $('#btnDownloadSelectedText');
        if (selectedCount === 0) {
            $btnDl.prop('disabled', true).removeClass('btn-success').addClass('btn-secondary');
            $btnTxt.text('Centang Minimal 1 Foto untuk Diunduh');
            $('#btnEditSelectedResults').prop('disabled', true).html('<i class="fas fa-edit mr-1"></i> Edit Terpilih');
        } else if (selectedCount === 1) {
            $btnDl.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
            $btnTxt.text('Download 1 Foto Terpilih');
            $('#btnEditSelectedResults').prop('disabled', false).html('<i class="fas fa-edit mr-1"></i> Edit 1 Foto');
        } else if (selectedCount === total) {
            $btnDl.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
            $btnTxt.text('Download Semua Foto Terpilih (' + total + ' Foto - ZIP)');
            $('#btnEditSelectedResults').prop('disabled', false).html('<i class="fas fa-edit mr-1"></i> Edit (' + selectedCount + ')');
        } else {
            $btnDl.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
            $btnTxt.text('Download ' + selectedCount + ' Foto Terpilih (File ZIP)');
            $('#btnEditSelectedResults').prop('disabled', false).html('<i class="fas fa-edit mr-1"></i> Edit (' + selectedCount + ')');
        }

        if (activeModalPhotoIndex >= 0 && activeModalPhotoIndex < total) {
            $('#modalZoomSelectCheckbox').prop('checked', currentBatchImages[activeModalPhotoIndex]._selected !== false);
        }
    }

    /**
     * Render galeri hasil batch foto dan pengelompokan subfolder lokasi.
     */
    function renderBatchResults(resp) {
        $('#btnResetAll').show();
        currentBatchImages = Array.isArray(resp.images) ? resp.images.map(function(im, i) {
            var copy = $.extend({}, im);
            copy._idx = i;
            copy._selected = true;
            return copy;
        }) : [];

        var countTotal = currentBatchImages.length || resp.total_processed || 1;
        $('#resultCountBadge').text(countTotal).removeClass('d-none');
        $('#batchCountText').text(countTotal);

        currentBatchToken = resp.batch_token || null;
        if (!currentBatchToken && resp.download_zip_url) {
            var mTok = String(resp.download_zip_url).match(/download-batch-zip\/([a-zA-Z0-9_]+)/);
            if (mTok) currentBatchToken = mTok[1];
        }

        if (resp.download_zip_url || currentBatchImages.length > 0) {
            currentZipDownloadUrl = resp.download_zip_url || null;
            $('#batchZipDownloadAction').show();
        } else {
            $('#batchZipDownloadAction').hide();
        }

        var $grid = $('#batchGalleryGrid');
        $grid.empty();

        function renderPhotoCard(img, container) {
            var idx = img._idx;
            var thumbSrc = img.data_uri || '';
            var col = $('<div>').addClass('col-6 col-sm-4 col-md-3 mb-3');
            var card = $('<div>')
                .addClass('result-photo-card is-selected rounded overflow-hidden shadow-xs text-center p-1 position-relative h-100')
                .attr('data-idx', idx);

            var mediaWrap = $('<div>').addClass('position-relative');

            // Checkbox centang pojok kiri atas
            var checkWrap = $('<label>')
                .addClass('result-card-check-badge mb-0')
                .attr('title', 'Centang / batalkan foto ini untuk diunduh')
                .on('click', function(e) {
                    e.stopPropagation();
                });
            var checkInput = $('<input>')
                .attr('type', 'checkbox')
                .addClass('result-photo-checkbox')
                .prop('checked', true)
                .on('change', function() {
                    currentBatchImages[idx]._selected = $(this).is(':checked');
                    syncBatchSelectionState();
                });
            checkWrap.append(checkInput);
            mediaWrap.append(checkWrap);

            // Tombol edit manual foto ini
            var editBtn = $('<button>')
                .attr('type', 'button')
                .addClass('result-card-edit-btn')
                .attr('title', 'Edit jam, tanggal, atau lokasi foto ini')
                .html('<i class="fas fa-edit"></i>')
                .on('click', function(e) {
                    e.stopPropagation();
                    openEditResultModal([currentBatchImages[idx]]);
                });
            mediaWrap.append(editBtn);

            // Tombol preview zoom pojok kanan atas
            var zoomBtn = $('<button>')
                .attr('type', 'button')
                .addClass('result-card-zoom-btn')
                .attr('title', 'Preview foto ukuran penuh')
                .html('<i class="fas fa-search-plus"></i>')
                .on('click', function(e) {
                    e.stopPropagation();
                    openBatchPhotoPreviewModal(idx);
                });
            mediaWrap.append(zoomBtn);

            if (thumbSrc) {
                var imageEl = $('<img>').attr('src', thumbSrc)
                    .attr('alt', img.orig_name || img.file_name)
                    .attr('loading', 'lazy')
                    .addClass('img-fluid rounded cursor-pointer')
                    .css({ 'height': '112px', 'width': '100%', 'object-fit': 'cover', 'display': 'block' })
                    .on('click', function() {
                        openBatchPhotoPreviewModal(idx);
                    });
                mediaWrap.append(imageEl);
            } else {
                mediaWrap.append(
                    $('<div class="py-4 text-muted cursor-pointer"><i class="fas fa-file-image fa-2x"></i></div>').on('click', function() {
                        openBatchPhotoPreviewModal(idx);
                    })
                );
            }
            card.append(mediaWrap);

            if (img.sub_dir) {
                var folderBadge = $('<div>').addClass('badge badge-light border text-truncate text-secondary w-100 mt-1')
                    .css({ 'font-size': '9.5px', 'max-width': '100%', 'padding': '2px 4px' })
                    .attr('title', 'Folder: ' + img.sub_dir)
                    .html('<i class="fas fa-folder text-warning mr-1"></i>' + escapeHtml(img.sub_dir));
                card.append(folderBadge);
            }

            var cleanDisplayName = (img.orig_name || img.file_name).replace(/^watermark[_\-\s]*/i, '');
            var caption = $('<div>').addClass('text-truncate font-weight-bold mt-1 text-dark cursor-pointer')
                .css('font-size', '11px')
                .attr('title', 'Klik untuk centang/batal: ' + cleanDisplayName)
                .text(cleanDisplayName)
                .on('click', function() {
                    currentBatchImages[idx]._selected = !(currentBatchImages[idx]._selected !== false);
                    syncBatchSelectionState();
                });
            card.append(caption);

            var timeText = (img.date && img.time) ? (img.date + ' ' + img.time) : '';
            card.append(
                $('<small>')
                    .addClass('text-muted d-block result-card-time')
                    .css('font-size', '10px')
                    .text(timeText)
            );

            col.append(card);
            container.append(col);
        }

        if (resp.is_grouped && resp.clusters && resp.clusters.length > 0) {
            $('#batchClusterInfoBadge').removeClass('d-none').html('<i class="fas fa-layer-group mr-1"></i> ' + resp.clusters.length + ' Folder Lokasi');

            resp.clusters.forEach(function(cluster) {
                var clusterImgs = currentBatchImages.filter(function(im) {
                    return String(im.cluster_id) === String(cluster.id);
                });
                if (clusterImgs.length === 0) return;

                var isNoGps = (cluster.id === 'no_gps');
                var kabName = isNoGps ? 'Tanpa Koordinat GPS' : (cluster.kabupaten || 'Kabupaten Riau');
                var kecName = isNoGps ? '-' : (cluster.kecamatan || 'Kecamatan');
                var kelName = isNoGps ? '-' : (cluster.kelurahan || '-');

                var headerCol = $('<div>').addClass('col-12 mt-2 mb-2');
                var headerCard = $('<div>').addClass('d-flex flex-column flex-md-row align-items-md-center justify-content-between p-2 rounded border shadow-xs')
                    .css({
                        'border-left': '4px solid ' + (isNoGps ? '#6c757d' : '#0A66C2') + ' !important',
                        'background-color': isNoGps ? '#f8f9fa' : '#f0f7ff'
                    });

                var leftBox = $('<div>').addClass('mr-2 mb-2 mb-md-0');
                var icon = isNoGps ? 'fas fa-map-marker-slash text-secondary' : 'fas fa-map-marked-alt text-danger';

                var locParts = '<span class="text-primary">' + escapeHtml(kabName) + '</span>';
                if (kecName !== '-') {
                    locParts += ' &rsaquo; <span>' + escapeHtml(kecName) + '</span>';
                }
                if (kelName !== '-') {
                    locParts += ' &rsaquo; <span class="text-success font-weight-bold">' + escapeHtml(kelName) + '</span>';
                }

                var titleDiv = $('<div>').addClass('font-weight-bold text-dark small').html(
                    '<i class="' + icon + ' mr-1"></i> ' + locParts
                );
                leftBox.append(titleDiv);

                var metaDiv = $('<div>').addClass('mt-1 d-flex align-items-center flex-wrap');
                metaDiv.append($('<span>').addClass('badge ' + (isNoGps ? 'badge-secondary' : 'badge-warning text-dark') + ' mr-2').html('<i class="fas fa-folder mr-1"></i>' + escapeHtml(cluster.folder_name)));
                if (cluster.coords_text && cluster.coords_text !== '-') {
                    metaDiv.append($('<small>').addClass('text-muted font-monospace').text('(' + cluster.coords_text + ')'));
                }
                leftBox.append(metaDiv);

                var rightBox = $('<div>').addClass('d-flex align-items-center');
                var folderChkId = 'chkCluster_' + String(cluster.id).replace(/[^a-zA-Z0-9_]/g, '_');
                var folderChkWrap = $('<div>').addClass('custom-control custom-checkbox mr-3');
                var folderChkInput = $('<input>')
                    .attr({ type: 'checkbox', id: folderChkId })
                    .addClass('custom-control-input cluster-select-checkbox')
                    .attr('data-cluster-id', cluster.id)
                    .prop('checked', true)
                    .on('change', function() {
                        var checked = $(this).is(':checked');
                        clusterImgs.forEach(function(ci) {
                            ci._selected = checked;
                        });
                        syncBatchSelectionState();
                    });
                var folderChkLabel = $('<label>')
                    .addClass('custom-control-label small font-weight-bold text-dark')
                    .attr('for', folderChkId)
                    .css('cursor', 'pointer')
                    .text('Pilih Folder');
                folderChkWrap.append(folderChkInput).append(folderChkLabel);
                rightBox.append(folderChkWrap);
                rightBox.append($('<span>').addClass('badge badge-primary badge-pill px-3 py-1 font-weight-bold').text(clusterImgs.length + ' Foto'));

                headerCard.append(leftBox).append(rightBox);
                headerCol.append(headerCard);
                $grid.append(headerCol);

                clusterImgs.forEach(function(img) {
                    renderPhotoCard(img, $grid);
                });
            });
        } else {
            $('#batchClusterInfoBadge').addClass('d-none');
            currentBatchImages.forEach(function(img) {
                renderPhotoCard(img, $grid);
            });
        }

        syncBatchSelectionState();
        $('#batchResultContainer').fadeIn();

        // Notifikasi Tunggal (Rule #1: tidak double)
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: resp.message || 'Watermark foto berhasil diproses.',
            timer: 2500,
            showConfirmButton: false
        });
    }

    // -------------------------------------------------------------------------
    // 7. PREVIEW, PILIH / CENTANG & DOWNLOAD (SINGLE MAUPUN SELEKTIF BATCH)
    // -------------------------------------------------------------------------
    $('#btnSelectAllResults').on('click', function() {
        currentBatchImages.forEach(function(im) { im._selected = true; });
        syncBatchSelectionState();
    });

    $('#btnUnselectAllResults').on('click', function() {
        currentBatchImages.forEach(function(im) { im._selected = false; });
        syncBatchSelectionState();
    });

    $('#btnDownloadSelectedResults').on('click', function() {
        if (isDownloadingSelectedZip) return;
        var selectedItems = currentBatchImages.filter(function(im) { return im._selected !== false; });
        if (selectedItems.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada Foto Dicentang',
                text: 'Silakan centang minimal 1 foto pada galeri sebelum mengunduh.'
            });
            return;
        }

        // Jika hanya 1 foto dicentang, unduh langsung berkas satuan tersebut tanpa perlu membuka ZIP
        if (selectedItems.length === 1) {
            var one = selectedItems[0];
            var oneName = (one.orig_name || one.file_name || 'foto.jpg').replace(/^watermark[_\-\s]*/i, '');
            var aOne = document.createElement('a');
            aOne.href = one.download_url || one.view_url || one.data_uri;
            aOne.download = oneName;
            document.body.appendChild(aOne);
            aOne.click();
            document.body.removeChild(aOne);
            return;
        }

        // Jika seluruh foto dicentang dan ZIP lengkap tersedia, langsung unduh
        if (selectedItems.length === currentBatchImages.length && currentZipDownloadUrl) {
            window.location.href = currentZipDownloadUrl;
            return;
        }

        // Subset 2..N-1 foto dicentang -> minta server mengemas ZIP selektif
        if (!currentBatchToken) {
            if (currentZipDownloadUrl) window.location.href = currentZipDownloadUrl;
            return;
        }

        isDownloadingSelectedZip = true;
        var $btn = $(this);
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyiapkan ZIP (' + selectedItems.length + ' Foto Terpilih)...');

        var selData = new FormData();
        selectedItems.forEach(function(im) {
            selData.append('entries[]', im.relative_path || im.file_name);
        });
        selData.append('<?= csrf_token() ?>', $('input[name="<?= csrf_token() ?>"]').val());

        $.ajax({
            url: '<?= site_url('/admin/dokumentasi/watermark-foto/prepare-selected-zip') ?>/' + encodeURIComponent(currentBatchToken),
            type: 'POST',
            data: selData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(resp) {
                isDownloadingSelectedZip = false;
                $btn.prop('disabled', false).html(origHtml);
                syncBatchSelectionState();

                if (resp && resp.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                }

                if (resp && resp.status === 'ok' && resp.download_url) {
                    window.location.href = resp.download_url;
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyiapkan Unduhan',
                        text: (resp && resp.message) ? resp.message : 'Tidak dapat menyiapkan arsip foto terpilih.'
                    });
                }
            },
            error: function(xhr) {
                isDownloadingSelectedZip = false;
                $btn.prop('disabled', false).html(origHtml);
                syncBatchSelectionState();
                if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengunduh Foto Terpilih',
                    text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kendala saat menyiapkan file ZIP terpilih.'
                });
            }
        });
    });

    // Navigasi Prev / Next & Aksi di dalam Modal Preview (Mendukung Mode Input Sebelum Proses & Mode Hasil)
    $('#btnModalPrevPhoto').on('click', function() {
        if (modalPreviewMode === 'input') {
            if (activeModalInputIndex > 0) {
                openInputPhotoPreviewModal(activeModalInputIndex - 1);
            }
        } else if (activeModalPhotoIndex > 0) {
            openBatchPhotoPreviewModal(activeModalPhotoIndex - 1);
        }
    });

    $('#btnModalNextPhoto').on('click', function() {
        if (modalPreviewMode === 'input') {
            if (activeModalInputIndex >= 0 && activeModalInputIndex < selectedFiles.length - 1) {
                openInputPhotoPreviewModal(activeModalInputIndex + 1);
            }
        } else if (activeModalPhotoIndex >= 0 && activeModalPhotoIndex < currentBatchImages.length - 1) {
            openBatchPhotoPreviewModal(activeModalPhotoIndex + 1);
        }
    });

    $(document).on('keydown', function(e) {
        if (!$('#modalZoomPhoto').hasClass('show')) return;
        if (modalPreviewMode === 'input' && activeModalInputIndex >= 0) {
            if (e.key === 'ArrowLeft' && activeModalInputIndex > 0) {
                openInputPhotoPreviewModal(activeModalInputIndex - 1);
            } else if (e.key === 'ArrowRight' && activeModalInputIndex < selectedFiles.length - 1) {
                openInputPhotoPreviewModal(activeModalInputIndex + 1);
            }
        } else if (modalPreviewMode === 'result' && activeModalPhotoIndex >= 0) {
            if (e.key === 'ArrowLeft' && activeModalPhotoIndex > 0) {
                openBatchPhotoPreviewModal(activeModalPhotoIndex - 1);
            } else if (e.key === 'ArrowRight' && activeModalPhotoIndex < currentBatchImages.length - 1) {
                openBatchPhotoPreviewModal(activeModalPhotoIndex + 1);
            }
        }
    });

    $('#btnModalRemoveInputPhoto').on('click', function() {
        if (modalPreviewMode === 'input' && activeModalInputIndex >= 0) {
            removeSelectedInputFile(activeModalInputIndex);
        }
    });

    $('#btnModalUseInSimulator').on('click', function() {
        if (modalPreviewMode === 'input' && activeModalInputIndex >= 0 && activeModalInputIndex < selectedFiles.length) {
            var chosen = selectedFiles[activeModalInputIndex];
            var pUrl = getOrCreateFilePreviewUrl(chosen);
            if (pUrl) {
                $('#simulatorCanvasBg').css('background-image', 'url(' + pUrl + ')');
                $('#simBackgroundInfo').text('Foto Anda (' + chosen.name + ')');
            }
            extractExifClientSide(chosen);
            $('#modalZoomPhoto').modal('hide');
        }
    });

    $('#modalZoomSelectCheckbox').on('change', function() {
        var isChecked = $(this).is(':checked');
        if (activeModalPhotoIndex >= 0 && activeModalPhotoIndex < currentBatchImages.length) {
            currentBatchImages[activeModalPhotoIndex]._selected = isChecked;
            syncBatchSelectionState();
        } else if (singleGeneratedUri) {
            $('#chkSingleSelectDownload').prop('checked', isChecked).trigger('change');
        }
    });

    $('#chkSingleSelectDownload').on('change', function() {
        var isChecked = $(this).is(':checked');
        var $btn = $('#btnDownloadSingle');
        var $txt = $('#btnDownloadSingleText');
        if (isChecked) {
            $btn.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
            $txt.text('Download Foto Terpilih');
        } else {
            $btn.prop('disabled', true).removeClass('btn-success').addClass('btn-secondary');
            $txt.text('Centang Foto Terlebih Dahulu');
        }
    });

    $('#btnDownloadSingle').on('click', function() {
        if (!singleGeneratedUri) return;
        if (!$('#chkSingleSelectDownload').is(':checked')) {
            Swal.fire({
                icon: 'warning',
                title: 'Foto Belum Dicentang',
                text: 'Silakan centang foto terlebih dahulu sebelum mengunduh.'
            });
            return;
        }
        var a = document.createElement('a');
        a.href = singleGeneratedUri;
        var downloadName = singleProcessedFileName || ((selectedFiles && selectedFiles.length === 1) ? selectedFiles[0].name.replace(/\.(heic|heif)$/i, '.jpg') : ('foto_' + new Date().getTime() + '.jpg'));
        downloadName = downloadName.replace(/^watermark[_\-\s]*/i, '');
        a.download = downloadName;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });

    function openSinglePhotoPreviewModal() {
        if (!singleGeneratedUri) return;
        modalPreviewMode = 'result';
        activeModalInputIndex = -1;
        activeModalPhotoIndex = -1;
        var downloadName = singleProcessedFileName || ((selectedFiles && selectedFiles.length === 1) ? selectedFiles[0].name.replace(/\.(heic|heif)$/i, '.jpg') : 'foto.jpg');
        downloadName = downloadName.replace(/^watermark[_\-\s]*/i, '');
        $('#modalInputFooterActions').addClass('d-none');
        $('#modalResultSelectWrap').removeClass('d-none');
        $('#modalZoomDownload').removeClass('d-none');
        $('#btnModalEditResultPhoto').removeClass('d-none');
        $('#modalZoomCounterBadge').addClass('d-none');
        $('#btnModalPrevPhoto, #btnModalNextPhoto').addClass('d-none');
        $('#modalZoomImg').attr('src', singleGeneratedUri).show();
        $('#modalZoomTitle').text(downloadName);
        $('#modalZoomMeta').text('Resolusi kamera penuh');
        $('#modalZoomSelectCheckbox').prop('checked', $('#chkSingleSelectDownload').is(':checked'));
        $('#modalZoomDownload').attr('href', singleGeneratedUri).attr('download', downloadName);
        $('#modalZoomPhoto').modal('show');
    }

    $('#singlePreviewImage, #btnPreviewSingleZoom').on('click', function() {
        openSinglePhotoPreviewModal();
    });

    $('#modalZoomPhoto').on('hidden.bs.modal', function () {
        $('#modalZoomImg').attr('src', '');
        activeModalPhotoIndex = -1;
        activeModalInputIndex = -1;
    });

    function openEditResultModal(items) {
        if (!currentBatchToken) {
            Swal.fire({
                icon: 'info',
                title: 'Tidak Dapat Diedit',
                text: 'Sesi arsip sumber tidak tersedia. Silakan proses ulang foto.'
            });
            return;
        }
        var valid = (items || []).filter(function(it) { return it && (it.relative_path || it.file_name); });
        if (valid.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada Foto Dipilih',
                text: 'Silakan centang minimal 1 foto terlebih dahulu.'
            });
            return;
        }

        editTargetItems = valid;
        var first = valid[0];
        var label = valid.length === 1
            ? (first.orig_name || first.file_name || '1 Foto')
            : (valid.length + ' Foto Terpilih');
        $('#editResultTargetLabel').text(label);

        $('#editResultTime').val(first.time || '');
        $('#editResultDate').val(first.raw_ymd || '');
        $('#editResultTemplate').val(first.template || ($('input[name="template"]:checked').val() || 'marki'));
        $('#editResultMiniMap').prop('checked', !!first.show_minimap);
        $('#editResultSekolahSelect').val('').trigger('change.select2');
        $('#editResultLocation').val(first.location || '');
        $('#editResultCoords').val(first.coordinates || '');
        $('#editResultNotes').val(first.notes !== undefined ? first.notes : ($('#catatan').val() || ''));

        if (valid.length > 1) {
            $('#editResultTimeSeqGroup').removeClass('d-none');
            $('#editResultTimeSeqMode').val('same');
        } else {
            $('#editResultTimeSeqGroup').addClass('d-none');
        }

        $('#modalEditResultPhoto').modal('show');
    }

    $('#btnEditSelectedResults').on('click', function() {
        var selected = currentBatchImages.filter(function(im) { return im._selected !== false; });
        openEditResultModal(selected);
    });

    $('#btnEditSingleResult').on('click', function() {
        if (singleResultItem) {
            openEditResultModal([singleResultItem]);
        }
    });

    $('#btnModalEditResultPhoto').on('click', function() {
        if (modalPreviewMode !== 'result') return;
        if (activeModalPhotoIndex >= 0 && activeModalPhotoIndex < currentBatchImages.length) {
            var item = currentBatchImages[activeModalPhotoIndex];
            $('#modalZoomPhoto').modal('hide');
            openEditResultModal([item]);
        } else if (singleResultItem) {
            $('#modalZoomPhoto').modal('hide');
            openEditResultModal([singleResultItem]);
        }
    });

    $('#btnApplyEditResultPhoto').on('click', function() {
        if (isReprocessingEdit || !currentBatchToken || editTargetItems.length === 0) return;

        isReprocessingEdit = true;
        var $btn = $(this);
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Merender Ulang...');

        var fd = new FormData();
        editTargetItems.forEach(function(it) {
            fd.append('entries[]', it.relative_path || it.file_name);
        });
        fd.append('manual_time', $('#editResultTime').val() || '');
        fd.append('manual_date', $('#editResultDate').val() || '');
        fd.append('time_sequence_mode', $('#editResultTimeSeqMode').val() || 'same');
        fd.append('template', $('#editResultTemplate').val() || 'marki');
        fd.append('show_minimap', $('#editResultMiniMap').is(':checked') ? '1' : '0');
        fd.append('lokasi', $('#editResultLocation').val() || '');
        fd.append('koordinat', $('#editResultCoords').val() || '');
        fd.append('catatan', $('#editResultNotes').val() || '');
        fd.append('update_exif', $('#updateExif').is(':checked') ? '1' : '0');
        fd.append('need_full_uri', singleResultItem && currentBatchImages.length === 0 ? '1' : '0');
        fd.append('<?= csrf_token() ?>', $('input[name="<?= csrf_token() ?>"]').val());

        $.ajax({
            url: '<?= site_url('/admin/dokumentasi/watermark-foto/reprocess-selected') ?>/' + encodeURIComponent(currentBatchToken),
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(resp) {
                isReprocessingEdit = false;
                $btn.prop('disabled', false).html(origHtml);

                if (resp && resp.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                }

                if (!resp || resp.status !== 'ok' || !Array.isArray(resp.updated_items)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Render Ulang',
                        text: (resp && resp.message) ? resp.message : 'Tidak dapat merender ulang foto.'
                    });
                    return;
                }

                // Update state & tampilan untuk setiap foto yang diperbarui
                resp.updated_items.forEach(function(up) {
                    if (singleResultItem && (singleResultItem.relative_path === up.relative_path || currentBatchImages.length === 0)) {
                        $.extend(singleResultItem, up);
                        if (up.full_uri) {
                            singleGeneratedUri = up.full_uri;
                            $('#singlePreviewImage').attr('src', up.full_uri);
                        } else if (up.view_url) {
                            singleGeneratedUri = up.view_url;
                            $('#singlePreviewImage').attr('src', up.view_url);
                        }
                    }

                    currentBatchImages.forEach(function(im, idx) {
                        if (im.relative_path === up.relative_path) {
                            $.extend(im, up);
                            var $card = $('#batchGalleryGrid').find('.result-photo-card[data-idx="' + idx + '"]');
                            if (up.data_uri) {
                                $card.find('img').attr('src', up.data_uri);
                            }
                            $card.find('.result-card-time').text((up.date && up.time) ? (up.date + ' ' + up.time) : '');
                        }
                    });
                });

                $('#modalEditResultPhoto').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Diperbarui!',
                    text: resp.message || 'Watermark foto berhasil diperbarui.',
                    timer: 2200,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                isReprocessingEdit = false;
                $btn.prop('disabled', false).html(origHtml);
                if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                    $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Render Ulang',
                    text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kendala saat merender ulang foto.'
                });
            }
        });
    });

    $('#btnResetAll, #btnResetSingle').on('click', function() {
        selectedFiles.forEach(revokeFilePreviewUrl);
        selectedFiles = [];
        inputPreviewVisibleCount = 24;
        singleGeneratedUri = null;
        singleProcessedFileName = null;
        singleResultItem = null;
        editTargetItems = [];
        currentZipDownloadUrl = null;
        currentBatchToken = null;
        currentBatchImages = [];
        activeModalPhotoIndex = -1;
        activeModalInputIndex = -1;
        $('#useExifDate').prop('checked', true);
        $('#useExifTime').prop('checked', true);
        $('#seqModeRelative').prop('checked', true);
        $('#intervalModeSelect').val('fixed');
        $('#intervalMinutes').val('2');
        $('#intervalMin').val('1');
        $('#intervalMax').val('3');
        $('#intervalRandomGroup').addClass('d-none');
        $('#intervalFixedGroup').removeClass('d-none');
        $('#manualTimeSequenceBox').addClass('d-none');
        resetBatchTimeReference();
        $('#btnRestoreDateExif').addClass('d-none').hide();
        $('#btnRestoreTimeExif').addClass('d-none').hide();
        $('#btnTimeFromExif').addClass('d-none').hide();
        updateDateTimeStatusText();
        $('#fileInput').val('');
        $('#folderInput').val('');
        $('#logo').val('');
        $('#logo').next('.custom-file-label').html('Pilih logo instansi (PNG/JPG)...');
        if (customLogoPreviewUrl) {
            URL.revokeObjectURL(customLogoPreviewUrl);
            customLogoPreviewUrl = null;
        }
        $('#showMiniMap').prop('checked', false);
        updateLiveSimulator();
        updateSummaryCard();
        selectedFolderName = null;
        $('#groupByCoords').prop('checked', false);
        $('#clusteringSettingsBox').hide();
        $('#gpsJitterEnabled').prop('checked', false);
        $('#gpsJitterRange').val('25-50');
        $('#gpsJitterSettingsBox').hide();
        $('#sekolahLokasiSelect').val('').trigger('change.select2');
        $('#summaryCluster').text('Nonaktif (Folder Standar)');
        $('#batchClusterInfoBadge').addClass('d-none');
        $('#fileCountBadge').removeClass('badge-primary badge-success badge-warning badge-info').addClass('badge-secondary').text('Belum ada file');
        $('#fileSelectedList').empty().hide();
        $('#singleResultContainer').hide();
        $('#batchResultContainer').hide();
        $('#loadingContainer').hide();
        $('#placeholderContainer').fadeIn();
        $('#btnResetAll').hide();
        $('#resultCountBadge').addClass('d-none').text('0');

        // Kembalikan background live simulator ke default
        $('#simulatorCanvasBg').css('background-image', "url('https://images.unsplash.com/photo-1541888946425-d0fbb186156f?q=80&w=1200&auto=format&fit=crop')");
        $('#simBackgroundInfo').text('Foto Sampel');

        $('#btnTabSimulator').click();
        goToStep(1);
    });

    // -------------------------------------------------------------------------
    // 8. LEAFLET MAP PICKER MODAL (POPUP PETA INTERAKTIF)
    // -------------------------------------------------------------------------
    var pickerMap = null;
    var pickerMarker = null;
    var currentLat = 0.507068;
    var currentLng = 101.447779;
    var currentSelectedAddress = 'Balai Pelaksanaan Prasarana Permukiman Wilayah Riau';
    var geocodeTimeout = null;

    var customPinIcon = L.divIcon({
        className: 'custom-map-pin',
        html: '<div style="transform: translate(-50%, -100%); line-height: 1;"><i class="fas fa-map-marker-alt text-danger" style="font-size: 34px; filter: drop-shadow(0 3px 5px rgba(0,0,0,0.45));"></i></div>',
        iconSize: [34, 34],
        iconAnchor: [0, 0]
    });

    function formatCoordinates(lat, lng) {
        var latRef = lat >= 0 ? 'N' : 'S';
        var lngRef = lng >= 0 ? 'E' : 'W';
        return Math.abs(lat).toFixed(6) + '° ' + latRef + ', ' + Math.abs(lng).toFixed(6) + '° ' + lngRef;
    }

    function parseExistingCoords(str) {
        if (!str || typeof str !== 'string') return null;
        var fullDms = str.match(/(\d+)\s*°\s*(\d+)\s*['\u2019]\s*([\d\.]+)\s*["\u201D]\s*([NS])[,\s]+(\d+)\s*°\s*(\d+)\s*['\u2019]\s*([\d\.]+)\s*["\u201D]\s*([EW])/i);
        if (fullDms) {
            var dLat = (parseInt(fullDms[1], 10) + parseInt(fullDms[2], 10) / 60 + parseFloat(fullDms[3]) / 3600) * (fullDms[4].toUpperCase() === 'S' ? -1 : 1);
            var dLng = (parseInt(fullDms[5], 10) + parseInt(fullDms[6], 10) / 60 + parseFloat(fullDms[7]) / 3600) * (fullDms[8].toUpperCase() === 'W' ? -1 : 1);
            if (!isNaN(dLat) && !isNaN(dLng)) return { lat: dLat, lng: dLng };
        }
        var dmsMatch = str.match(/([\d\.]+)\s*°?\s*([NS])\s*,\s*([\d\.]+)\s*°?\s*([EW])/i);
        if (dmsMatch) {
            var lat = parseFloat(dmsMatch[1]) * (dmsMatch[2].toUpperCase() === 'S' ? -1 : 1);
            var lng = parseFloat(dmsMatch[3]) * (dmsMatch[4].toUpperCase() === 'W' ? -1 : 1);
            if (!isNaN(lat) && !isNaN(lng)) return { lat: lat, lng: lng };
        }
        var decMatch = str.match(/([-\d\.]+)\s*,\s*([-\d\.]+)/);
        if (decMatch) {
            var lat2 = parseFloat(decMatch[1]);
            var lng2 = parseFloat(decMatch[2]);
            if (!isNaN(lat2) && !isNaN(lng2) && Math.abs(lat2) <= 90 && Math.abs(lng2) <= 180) {
                return { lat: lat2, lng: lng2 };
            }
        }
        return null;
    }

    function initPickerMap() {
        if (pickerMap) return;

        pickerMap = L.map('mapPickerContainer', {
            zoomControl: true,
            preferCanvas: true
        }).setView([currentLat, currentLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(pickerMap);

        pickerMarker = L.marker([currentLat, currentLng], {
            icon: customPinIcon,
            draggable: true
        }).addTo(pickerMap);

        pickerMarker.on('dragend', function() {
            var pos = pickerMarker.getLatLng();
            currentLat = pos.lat;
            currentLng = pos.lng;
            updateCoordsDisplay(currentLat, currentLng);
            reverseGeocode(currentLat, currentLng);
        });

        pickerMap.on('click', function(e) {
            currentLat = e.latlng.lat;
            currentLng = e.latlng.lng;
            pickerMarker.setLatLng([currentLat, currentLng]);
            updateCoordsDisplay(currentLat, currentLng);
            reverseGeocode(currentLat, currentLng);
        });
    }

    function updateCoordsDisplay(lat, lng) {
        $('#selectedCoordsText').text(formatCoordinates(lat, lng));
    }

    function setMarkerLocation(lat, lng, panTo) {
        currentLat = lat;
        currentLng = lng;
        updateCoordsDisplay(lat, lng);
        if (pickerMarker) {
            pickerMarker.setLatLng([lat, lng]);
        }
        if (pickerMap && panTo) {
            pickerMap.setView([lat, lng], Math.max(pickerMap.getZoom(), 15));
        }
    }

    function reverseGeocode(lat, lng, updateInput) {
        if (geocodeTimeout) clearTimeout(geocodeTimeout);
        $('#selectedAddressText').html('<i class="fas fa-spinner fa-spin text-primary"></i> Mengidentifikasi wilayah (Kabupaten &amp; Kecamatan)...');

        geocodeTimeout = setTimeout(function() {
            var url = 'https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&zoom=18&addressdetails=1';
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                timeout: 5000,
                success: function(data) {
                    if (data && data.address) {
                        var a = data.address;
                        var rawKab = a.county || a.city || a.town || a.city_district || a.state_district || '';
                        var rawKec = a.municipality || a.city_district || a.subdistrict || a.suburb || a.township || '';

                        var cleanKab = rawKab.replace(/^(Kabupaten|Kab\.?|Kota)\s+/i, '').trim();
                        var cleanKec = rawKec.replace(/^(Kecamatan|Kec\.?|Distrik)\s+/i, '').trim();

                        var prefixKab = (/kota/i.test(rawKab) && !/kabupaten/i.test(rawKab)) ? 'Kota ' : 'Kabupaten ';
                        var displayKab = cleanKab ? (prefixKab + cleanKab) : (a.state || 'Wilayah Riau');
                        var displayKec = cleanKec ? ('Kecamatan ' + cleanKec) : '';

                        if (displayKec) {
                            currentSelectedAddress = displayKec + ', ' + displayKab;
                        } else {
                            currentSelectedAddress = displayKab;
                        }
                    } else if (data && data.display_name) {
                        currentSelectedAddress = data.display_name;
                    } else {
                        currentSelectedAddress = 'Lokasi Lapangan (' + formatCoordinates(lat, lng) + ')';
                    }
                    $('#selectedAddressText').text(currentSelectedAddress);
                    if (updateInput) {
                        $('#lokasi').val(currentSelectedAddress);
                        updateLiveSimulator();
                        updateExifSummaryDisplay();
                    }
                },
                error: function() {
                    currentSelectedAddress = $('#lokasi').val() || ('Lokasi Koordinat ' + formatCoordinates(lat, lng));
                    $('#selectedAddressText').text(currentSelectedAddress);
                    if (updateInput && (! $('#lokasi').val() || $('#lokasi').val().trim() === '')) {
                        $('#lokasi').val(currentSelectedAddress);
                        updateLiveSimulator();
                        updateExifSummaryDisplay();
                    }
                }
            });
        }, 350);
    }

    function searchMapLocation(query) {
        if (!query || query.trim() === '') return;
        var $btn = $('#btnSearchMap');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        var url = 'https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query) + '&limit=1';
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            timeout: 6000,
            success: function(data) {
                if (data && data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lon = parseFloat(data[0].lon);
                    setMarkerLocation(lat, lon, true);
                    currentSelectedAddress = data[0].display_name;
                    $('#selectedAddressText').text(currentSelectedAddress);
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tidak Ditemukan',
                        text: 'Tempat "' + query + '" tidak ditemukan. Coba gunakan nama jalan atau kota.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pencarian Gagal',
                    text: 'Gagal terhubung ke server peta online.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    }

    // Modal Trigger
    $('#btnBukaPetaModal').on('click', function(e) {
        e.preventDefault();
        $('#modalPilihPeta').modal('show');
    });

    $('#modalPilihPeta').on('shown.bs.modal', function() {
        if (lastExifCoordinates) {
            $('#btnGpsFromExif').show();
        } else {
            $('#btnGpsFromExif').hide();
        }

        var existingCoords = parseExistingCoords($('#koordinat').val() || lastExifCoordinates);
        if (existingCoords) {
            currentLat = existingCoords.lat;
            currentLng = existingCoords.lng;
        }

        initPickerMap();

        if (pickerMap) {
            pickerMap.invalidateSize();
            setMarkerLocation(currentLat, currentLng, true);
        }

        if ($('#lokasi').val() && $('#lokasi').val().trim() !== '') {
            currentSelectedAddress = $('#lokasi').val().trim();
            $('#selectedAddressText').text(currentSelectedAddress);
        } else {
            reverseGeocode(currentLat, currentLng);
        }
    });

    $('#btnGpsFromExif').on('click', function() {
        if (!lastExifCoordinates) return;
        var parsed = parseExistingCoords(lastExifCoordinates);
        if (parsed) {
            setMarkerLocation(parsed.lat, parsed.lng, true);
            reverseGeocode(parsed.lat, parsed.lng);
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'info',
                title: 'Peta diarahkan ke koordinat EXIF foto'
            });
        }
    });

    $('#btnSearchMap').on('click', function() {
        searchMapLocation($('#mapSearchInput').val());
    });
    $('#mapSearchInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            searchMapLocation($(this).val());
        }
    });

    $('#btnGpsCurrentLocation').on('click', function() {
        if (!navigator.geolocation) {
            Swal.fire({ icon: 'warning', title: 'GPS Tidak Didukung', text: 'Perangkat atau browser Anda tidak mendukung fitur lokasi GPS.', timer: 2500, showConfirmButton: false });
            return;
        }
        var $btn = $(this);
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mencari GPS...');

        navigator.geolocation.getCurrentPosition(function(pos) {
            $btn.prop('disabled', false).html(origHtml);
            setMarkerLocation(pos.coords.latitude, pos.coords.longitude, true);
            reverseGeocode(pos.coords.latitude, pos.coords.longitude);
        }, function() {
            $btn.prop('disabled', false).html(origHtml);
            Swal.fire({
                icon: 'info',
                title: 'Akses GPS Diperlukan',
                text: 'Silakan izinkan akses lokasi pada peramban untuk mendeteksi posisi Anda saat ini.',
                timer: 3000,
                showConfirmButton: false
            });
        }, { timeout: 8000, enableHighAccuracy: true });
    });

    // Quick GPS Button directly from Form
    $('#btnGpsQuickFromForm').on('click', function() {
        if (!navigator.geolocation) {
            Swal.fire({ icon: 'warning', title: 'GPS Tidak Didukung', text: 'Perangkat atau browser Anda tidak mendukung fitur lokasi GPS.', timer: 2500, showConfirmButton: false });
            return;
        }
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        navigator.geolocation.getCurrentPosition(function(pos) {
            $btn.prop('disabled', false).html('<i class="fas fa-location-arrow mr-1"></i> GPS Saya');
            var coordsStr = formatCoordinates(pos.coords.latitude, pos.coords.longitude);
            $('#koordinat').val(coordsStr);

            var url = 'https://nominatim.openstreetmap.org/reverse?format=json&lat=' + pos.coords.latitude + '&lon=' + pos.coords.longitude + '&zoom=18&addressdetails=1';
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                timeout: 5000,
                success: function(data) {
                    if (data && data.address) {
                        var a = data.address;
                        var rawKab = a.county || a.city || a.town || a.city_district || a.state_district || '';
                        var rawKec = a.municipality || a.city_district || a.subdistrict || a.suburb || a.township || '';

                        var cleanKab = rawKab.replace(/^(Kabupaten|Kab\.?|Kota)\s+/i, '').trim();
                        var cleanKec = rawKec.replace(/^(Kecamatan|Kec\.?|Distrik)\s+/i, '').trim();

                        var prefixKab = (/kota/i.test(rawKab) && !/kabupaten/i.test(rawKab)) ? 'Kota ' : 'Kabupaten ';
                        var displayKab = cleanKab ? (prefixKab + cleanKab) : (a.state || 'Wilayah Riau');
                        var displayKec = cleanKec ? ('Kecamatan ' + cleanKec) : '';

                        if (displayKec) {
                            $('#lokasi').val(displayKec + ', ' + displayKab);
                        } else {
                            $('#lokasi').val(displayKab);
                        }
                    }
                    updateLiveSimulator();
                },
                error: function() {
                    updateLiveSimulator();
                }
            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: 'Koordinat GPS perangkat berhasil diambil!'
            });
        }, function() {
            $btn.prop('disabled', false).html('<i class="fas fa-location-arrow mr-1"></i> GPS Saya');
            Swal.fire({
                icon: 'info',
                title: 'Akses Lokasi Ditolak',
                text: 'Izinkan akses lokasi pada browser untuk mengambil koordinat.',
                timer: 2500,
                showConfirmButton: false
            });
        }, { timeout: 8000, enableHighAccuracy: true });
    });

    // Terapkan Lokasi Terpilih dari Peta
    $('#btnTerapkanLokasiPeta').on('click', function() {
        var useOnlyCoords = $('#mapFormatCoords').is(':checked');
        var formattedCoords = (currentLat !== null && currentLng !== null) ? formatCoordinates(currentLat, currentLng) : '';

        if (useOnlyCoords && formattedCoords) {
            $('#lokasi').val(formattedCoords);
        } else if (currentSelectedAddress) {
            $('#lokasi').val(currentSelectedAddress);
        } else if (formattedCoords) {
            $('#lokasi').val(formattedCoords);
        }

        if (formattedCoords) {
            $('#koordinat').val(formattedCoords);
        }

        $('#modalPilihPeta').modal('hide');
        updateLiveSimulator();

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        Toast.fire({
            icon: 'success',
            title: useOnlyCoords ? 'Koordinat GPS diterapkan ke teks lokasi!' : 'Lokasi & koordinat peta berhasil diterapkan!'
        });
    });

    // Initial trigger to render live simulator with defaults
    updateLiveSimulator();
    updateSummaryCard();
    updateExifSummaryDisplay();
});
</script>
<?= $this->endSection(); ?>
