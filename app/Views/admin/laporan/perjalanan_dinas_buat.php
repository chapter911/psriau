<?= $this->extend(($is_modal ?? false) ? 'layouts/modal_iframe' : 'layouts/admin'); ?>

<?= $this->section('content'); ?>
<?php
    $input = $current_input ?? [];
    $pegawaiOptions = $pegawai_options ?? [];
    $kabupatenOptions = $kabupaten_options ?? [];
    $creatorName = (string) ($creator_name ?? 'system');
    $defaultApproverId = (int) ($default_approver_id ?? 0);
    $selectedPelaksana = array_map('intval', (array) ($input['pelaksana_id'] ?? []));
    $selectedKabupaten = trim((string) ($input['kota_tujuan'] ?? ''));
    $selectedKabupatenExists = false;
    $formAction = (string) ($form_action ?? site_url('admin/surat/perjalanan-dinas/buat'));
    $isEdit = (bool) ($is_edit ?? false);
    $formatVersi = strtolower(trim((string) ($input['format_versi'] ?? ($isEdit ? 'v1' : 'v2')))) === 'v1' ? 'v1' : 'v2';
    $submitLabelPrimary = (string) ($submit_label_primary ?? 'Simpan Final');
    $existingFotoDokumentasi = $existing_foto_dokumentasi ?? [];
    $resolvePhotoSrc = static function ($photo): string {
        // Format baru: file_path berupa URL relatif (/uploads/laporan/...)
        if (is_array($photo)) {
            foreach (['file_path', 'src', 'url', 'path'] as $key) {
                $value = trim((string) ($photo[$key] ?? ''));
                if ($value !== '') return $value;
            }
            // Fallback ke data_uri untuk data lama (base64)
            $dataUri = trim((string) ($photo['data_uri'] ?? ''));
            if ($dataUri !== '') return $dataUri;
        } elseif (is_string($photo)) {
            $value = trim($photo);
            if ($value !== '') return $value;
        }

        return '';
    };
    $formatPegawaiLabel = static function (array $pegawai): string {
        $nama = trim((string) ($pegawai['nama'] ?? $pegawai['display_name'] ?? $pegawai['display_label'] ?? 'Pegawai'));
        $nip = trim((string) ($pegawai['nip'] ?? ''));

        if ($nama === '') {
            $nama = 'Pegawai';
        }

        return $nip !== '' ? ($nama . ' | NIP ' . $nip) : $nama;
    };
?>

<style>
    .trip-form-wrap {
        max-width: 1440px;
        margin: 0 auto;
    }

    .trip-headline {
        font-weight: 700;
        letter-spacing: .2px;
    }

    .trip-card {
        border: 1px solid #e9eef5;
        border-radius: 14px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
    }

    .trip-section-title {
        font-weight: 600;
        color: #1f2937;
    }

    .photo-dropzone {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        transition: border-color .15s ease, box-shadow .15s ease;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    }

    .photo-dropzone.is-dragover {
        border-color: #0A66C2;
        box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.15);
    }

    .photo-dropzone__target {
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        padding: 32px 16px;
        background: #f8fafc;
        color: #64748b;
        font-weight: 500;
        cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease, color .15s ease;
    }

    .photo-dropzone__target:hover,
    .photo-dropzone.is-dragover .photo-dropzone__target {
        border-color: #0A66C2;
        background: #f0f7ff;
        color: #0A66C2;
    }

    #selectedPhotoPreview,
    #existingPhotoList,
    #selectedFilePreview,
    #existingFileList {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
    }

    .selected-photo-card {
        display: flex;
        align-items: center;
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        padding: 10px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .selected-photo-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .selected-photo-card__preview {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        overflow: hidden;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }

    .selected-photo-card__preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .selected-photo-card__meta {
        flex: 1;
        padding: 0 16px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }

    .selected-photo-card__name {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .selected-photo-card__size {
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
    }

    .selected-photo-card__input-wrapper {
        margin-top: 4px;
        width: 100%;
    }

    .selected-photo-card__meta input {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 12px !important;
        padding: 6px 10px !important;
        height: auto !important;
        width: 100% !important;
        box-sizing: border-box !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .selected-photo-card__meta input:focus {
        border-color: #0A66C2 !important;
        box-shadow: 0 0 0 2px rgba(10, 102, 194, 0.15) !important;
        outline: 0;
    }

    .selected-photo-card__remove-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-left: 8px;
        flex-shrink: 0;
    }

    .selected-photo-card__remove {
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 50% !important;
        background: #fee2e2 !important;
        color: #ef4444 !important;
        font-size: 18px !important;
        line-height: 32px !important;
        padding: 0 !important;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .selected-photo-card__remove:hover {
        background: #fecaca !important;
        color: #dc2626 !important;
    }
    
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.2s ease;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #0A66C2 !important;
    }
    
    .nav-tabs .nav-link.active {
        color: #0A66C2 !important;
        border-bottom: 3px solid #0A66C2;
        background: transparent;
    }
    
    /* Custom vertical nav pills styles */
    .nav-pills-custom .nav-link {
        color: #475569;
        font-weight: 600;
        padding: 14px 20px;
        border-radius: 0;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
        text-align: left;
    }
    .nav-pills-custom .nav-link:hover {
        background-color: #f8fafc;
        color: #0A66C2;
    }
    .nav-pills-custom .nav-link.active {
        background-color: #0A66C2 !important;
        color: #ffffff !important;
        border-radius: 4px;
        border-bottom: none;
        box-shadow: 0 4px 6px -1px rgba(10, 102, 194, 0.2);
    }
    .nav-pills-custom .nav-link.tab-locked {
        opacity: 0.75;
        cursor: not-allowed;
    }
    .w-20px {
        width: 24px;
        display: inline-block;
    }
    
    /* Card headers in tab content */
    .tab-pane .trip-section-title {
        font-size: 1.25rem;
        margin-bottom: 1.5rem !important;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    
    .trip-section-title {
        font-size: 1.1rem;
        margin-bottom: 1.5rem !important;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .card.border {
        border-color: #f1f5f9 !important;
        border-radius: 12px;
    }
    
    .form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
    }
    
    .form-control:focus {
        border-color: #0A66C2;
        box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1);
    }
</style>

<div class="trip-form-wrap">
    <div class="card trip-card <?= ($is_modal ?? false) ? 'border-0 shadow-none' : ''; ?>">
        <?php if (!($is_modal ?? false)): ?>
        <div class="card-header d-flex align-items-center bg-white border-bottom-0 pt-4 pb-0">
            <h3 class="card-title mb-0 trip-headline" style="font-size: 1.5rem; color: #1e293b;"><?= $isEdit ? 'Ubah' : 'Buat'; ?> Laporan Perjalanan Dinas</h3>
            <div class="card-tools ml-auto">
                <a href="<?= site_url('admin/surat/perjalanan-dinas'); ?>" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <?php endif; ?>
        <div class="card-body <?= ($is_modal ?? false) ? 'p-0' : ''; ?>">
            <?php 
                $flashSuccessMsg = session()->getFlashdata('message') ?: session()->getFlashdata('success');
                $isSavedInModal = ($is_modal ?? false) && ($flashSuccessMsg || (isset($_GET['saved']) && $_GET['saved'] == '1'));
            ?>
            <?php if ($isSavedInModal): ?>
                <script>
                    (function() {
                        var msg = <?= json_encode($flashSuccessMsg ?: ($isEdit ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil disimpan.')); ?>;
                        if (window.parent && typeof window.parent.closeModalAndReload === 'function') {
                            window.parent.closeModalAndReload(msg);
                        } else if (window.parent && window.parent.jQuery && window.parent.jQuery('#modalEditLaporan').length) {
                            window.parent.jQuery('#modalEditLaporan').modal('hide');
                            if (window.parent.location) {
                                window.parent.location.reload();
                            }
                        }
                    })();
                </script>
            <?php endif; ?>
            <?php if (! empty($form_error)): ?>
                <div class="alert alert-danger"><?= esc($form_error); ?></div>
            <?php endif; ?>

            <form id="perjalananDinasForm" action="<?= esc($formAction, 'attr'); ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>

                <div class="row">
                    <!-- Left Sidebar Tabs -->
                    <div class="col-md-3 mb-4">
                        <div class="nav flex-column nav-pills nav-pills-custom" id="perjalananDinasTab" role="tablist" aria-orientation="vertical" style="position: sticky; top: 20px; z-index: 10;">
                            <a class="nav-link active" id="umum-tab" data-toggle="pill" href="#umum" role="tab" aria-controls="umum" aria-selected="true">
                                <i class="fas fa-info-circle mr-2 w-20px text-center"></i> Umum
                            </a>
                            <a class="nav-link" id="dokumentasi-tab" data-toggle="pill" href="#dokumentasi" role="tab" aria-controls="dokumentasi" aria-selected="false">
                                <i class="fas fa-camera mr-2 w-20px text-center"></i> Dokumentasi Kegiatan
                            </a>
                            <a class="nav-link" id="dokumen-tab" data-toggle="pill" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="false">
                                <i class="fas fa-file-alt mr-2 w-20px text-center"></i> Dokumentasi Tiket & Pendukung
                            </a>
                        </div>
                    </div>
                    
                    <!-- Right Content Area -->
                    <div class="col-md-9">
                        <div class="tab-content" id="perjalananDinasTabContent">
                    <!-- TAB UMUM -->
                    <div class="tab-pane fade show active" id="umum" role="tabpanel" aria-labelledby="umum-tab">
                        <div class="card border shadow-none mb-3">
                            <div class="card-body py-3">
                                <div class="trip-section-title mb-2">Format Laporan</div>
                                <div class="form-row">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="d-block border rounded p-3 mb-0 format-option-card <?= $formatVersi === 'v2' ? 'border-primary bg-light' : ''; ?>" style="cursor:pointer;">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="formatVersiV2" name="format_versi" value="v2" class="custom-control-input format-versi-radio" <?= $formatVersi === 'v2' ? 'checked' : ''; ?>>
                                                <label class="custom-control-label font-weight-bold text-dark" for="formatVersiV2">Format Baru (Terstruktur I–VI)</label>
                                            </div>
                                            <small class="text-muted d-block mt-1 pl-4">Langsung isi Nomor Surat Tugas & 6 bagian laporan, TTD Pelaksana SPD, grid dokumentasi 2 kolom.</small>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="d-block border rounded p-3 mb-0 format-option-card <?= $formatVersi === 'v1' ? 'border-primary bg-light' : ''; ?>" style="cursor:pointer;">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="formatVersiV1" name="format_versi" value="v1" class="custom-control-input format-versi-radio" <?= $formatVersi === 'v1' ? 'checked' : ''; ?>>
                                                <label class="custom-control-label font-weight-bold text-dark" for="formatVersiV1">Format Lama (Standar)</label>
                                            </div>
                                            <small class="text-muted d-block mt-1 pl-4">Format lama dengan Tujuan, Sasaran, Laporan Hasil bebas, dan blok Diketahui Oleh.</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border shadow-none mb-3">
                    <div class="card-body">
                        <div class="trip-section-title mb-2">Penanggung Jawab dan Pelaksana</div>
                        <div class="form-row">
                            <div class="form-group col-lg-12 col-md-12">
                                <label class="font-weight-bold">Nama Pelaksana <span class="text-danger">*</span></label>
                                <?php if ($isEdit && !empty($selectedPelaksana)): ?>
                                    <div class="pelaksana-readonly-wrapper">
                                        <?php foreach ($selectedPelaksana as $pId): ?>
                                            <?php 
                                            $pegawaiMatch = null;
                                            foreach ($pegawaiOptions as $peg) {
                                                if ((int)($peg['id'] ?? 0) === (int)$pId) {
                                                    $pegawaiMatch = $peg;
                                                    break;
                                                }
                                            }
                                            ?>
                                            <?php if ($pegawaiMatch): ?>
                                                <div class="form-control mb-2 bg-light font-weight-bold" style="height: auto; padding: 10px 14px; color: #1e293b; border: 1px solid #cbd5e1; border-radius: 8px;">
                                                    <i class="fas fa-user-check text-success mr-2"></i>
                                                    <?= esc($formatPegawaiLabel((array) $pegawaiMatch)); ?>
                                                </div>
                                                <input type="hidden" name="pelaksana_id[]" value="<?= (int) $pId; ?>">
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                    <small class="text-muted mt-1 d-block"><i class="fas fa-lock mr-1"></i> Daftar pelaksana bersifat tetap (tidak dapat diubah).</small>
                                <?php else: ?>
                                    <select id="pelaksanaSelect" name="pelaksana_id[]" class="form-control select2" multiple required data-placeholder="Pilih Nama Pelaksana...">
                                        <?php foreach ($pegawaiOptions as $pegawai): ?>
                                            <?php $pegawaiId = (int) ($pegawai['id'] ?? 0); ?>
                                            <option value="<?= esc((string) $pegawaiId, 'attr'); ?>" <?= in_array($pegawaiId, $selectedPelaksana, true) ? 'selected' : ''; ?>>
                                                <?= esc($formatPegawaiLabel((array) $pegawai)); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                            <div class="form-group col-lg-12 col-md-12" id="diketahuiOlehGroup" style="<?= $formatVersi === 'v2' ? 'display:none;' : ''; ?>">
                                <label>Diketahui Oleh</label>
                                <select name="diketahui_oleh_id" class="form-control" <?= $formatVersi === 'v1' ? 'required' : ''; ?>>
                                    <option value="">-- Pilih Pegawai --</option>
                                    <?php foreach ($pegawaiOptions as $pegawai): ?>
                                        <?php $pegawaiId = (int) ($pegawai['id'] ?? 0); ?>
                                        <option value="<?= esc((string) $pegawaiId, 'attr'); ?>" <?= $pegawaiId === (int) ($input['diketahui_oleh_id'] ?? $defaultApproverId) ? 'selected' : ''; ?>>
                                            <?= esc((string) ($pegawai['display_label'] ?? 'Pegawai')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Default NIP 198002142014121002.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border shadow-none mb-3">
                    <div class="card-body">
                        <div class="trip-section-title mb-2">Informasi Dasar Perjalanan</div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label>Nomor Surat Tugas</label>
                                <input type="text" id="nomorSuratTugas" name="nomor_surat_tugas" class="form-control" placeholder="Contoh: 283/SPT/GS/7/2026" value="<?= esc((string) ($input['nomor_surat_tugas'] ?? '')); ?>">
                                <small class="text-muted">Dapat diisi langsung sesuai Nomor Surat Tugas yang diterbitkan.</small>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Periode Mulai <span class="text-danger">*</span></label>
                                <input type="date" id="periodeMulai" name="periode_mulai" class="form-control" onfocus="this.showPicker()" value="<?= esc((string) ($input['periode_mulai'] ?? '')); ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Periode Selesai <span class="text-danger">*</span></label>
                                <input type="date" id="periodeSelesai" name="periode_selesai" class="form-control" onfocus="this.showPicker()" value="<?= esc((string) ($input['periode_selesai'] ?? '')); ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label>Kota/Kab. Tujuan Perjalanan Dinas <span class="text-danger">*</span></label>
                                <select id="kotaTujuanSelect" name="kota_tujuan" class="form-control" required>
                                    <option value="">Pilih atau ketik Kota / Kabupaten / Provinsi tujuan...</option>
                                    <?php foreach ($kabupatenOptions as $kabupaten): ?>
                                        <?php
                                            $kabupaten = trim((string) $kabupaten);
                                            $isSelected = $selectedKabupaten !== '' && strcasecmp($selectedKabupaten, $kabupaten) === 0;
                                            if ($isSelected) {
                                                $selectedKabupatenExists = true;
                                            }
                                        ?>
                                        <option value="<?= esc($kabupaten, 'attr'); ?>" <?= $isSelected ? 'selected' : ''; ?>><?= esc($kabupaten); ?></option>
                                    <?php endforeach; ?>
                                    <?php if ($selectedKabupaten !== '' && ! $selectedKabupatenExists): ?>
                                        <option value="<?= esc($selectedKabupaten, 'attr'); ?>" selected><?= esc($selectedKabupaten); ?></option>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted">Bisa pilih dari daftar atau ketik langsung kota/provinsi tujuan (misal: Banten, Jakarta).</small>
                            </div>
                        </div>

                        <div class="form-row" id="v2MetaFields" style="<?= $formatVersi === 'v2' ? '' : 'display:none;'; ?>">
                            <div class="form-group col-md-4 mb-md-0">
                                <label>Kota Laporan (TTD)</label>
                                <input type="text" name="v2_kota_laporan" class="form-control" placeholder="Pekanbaru" value="<?= esc((string) ($input['v2_kota_laporan'] ?? 'Pekanbaru')); ?>">
                            </div>
                            <div class="form-group col-md-4 mb-md-0">
                                <label>Tanggal Laporan (TTD)</label>
                                <input type="date" name="v2_tanggal_laporan" class="form-control" onfocus="this.showPicker()" value="<?= esc((string) ($input['v2_tanggal_laporan'] ?? date('Y-m-d'))); ?>">
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label>Keterangan (Kolom Ket)</label>
                                <input type="text" name="v2_keterangan_tabel" class="form-control" placeholder="Dokumentasi terlampir" value="<?= esc((string) ($input['v2_keterangan_tabel'] ?? 'Dokumentasi terlampir')); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ISI LAPORAN: FORMAT BARU (v2) -->
                <div class="card border shadow-none mb-3" id="v2ContentSection" style="<?= $formatVersi === 'v2' ? '' : 'display:none;'; ?>">
                    <div class="card-body">
                        <div class="trip-section-title mb-3">Isi Laporan Pelaksanaan (Format Baru I–VI)</div>

                        <div class="form-group">
                            <label class="font-weight-bold">I. Dasar Pelaksanaan <span class="text-danger">*</span></label>
                            <textarea id="v2DasarPelaksanaan" name="v2_dasar_pelaksanaan" class="form-control" rows="3" placeholder="Contoh:&#10;1. Undangan ... Nomor: ... Tanggal ...&#10;2. Peraturan Tata Naskah Dinas Kementerian Pekerjaan Umum Nomor: 3 Tahun 2025 Tanggal 3 Desember 2025." <?= $formatVersi === 'v2' ? 'required' : ''; ?>><?= esc((string) ($input['v2_dasar_pelaksanaan'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">II. Maksud dan Tujuan <span class="text-danger">*</span></label>
                            <textarea id="v2MaksudTujuan" name="v2_maksud_tujuan" class="form-control" rows="4" placeholder="Tuliskan maksud pelaksanaan tugas dan poin-poin tujuan kegiatan..." <?= $formatVersi === 'v2' ? 'required' : ''; ?>><?= esc((string) ($input['v2_maksud_tujuan'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="font-weight-bold mb-0">III. Waktu dan Tempat</label>
                                <button type="button" id="btnAutoWaktuTempat" class="btn btn-xs btn-outline-primary" title="Isi otomatis dari Periode dan Kota Tujuan di atas">
                                    <i class="fas fa-magic mr-1"></i>Isi Otomatis
                                </button>
                            </div>
                            <textarea id="v2WaktuTempat" name="v2_waktu_tempat" class="form-control" rows="3" data-auto-generated="<?= trim((string) ($input['v2_waktu_tempat'] ?? '')) === '' ? '1' : '0'; ?>" placeholder="Otomatis terisi dari Periode &amp; Kota Tujuan di atas (dapat diubah manual, mis. nama hotel/lokasi spesifik)"><?= esc((string) ($input['v2_waktu_tempat'] ?? '')); ?></textarea>
                            <small class="text-muted">Otomatis terisi dari Periode &amp; Kota Tujuan di atas. Anda tetap dapat mengeditnya secara manual (misal menambahkan nama hotel atau jam spesifik).</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">IV. Peserta</label>
                            <textarea id="v2Peserta" name="v2_peserta" class="form-control" rows="3" placeholder="Tuliskan daftar/perwakilan peserta kegiatan (1 baris per instansi/perwakilan)..."><?= esc((string) ($input['v2_peserta'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">V. Uraian Kegiatan &amp; Hasil Kegiatan <span class="text-danger">*</span></label>
                            <textarea id="v2UraianKegiatan" name="v2_uraian_kegiatan" class="form-control" rows="6" placeholder="Uraikan pelaksanaan dan hasil kegiatan secara jelas..." <?= $formatVersi === 'v2' ? 'required' : ''; ?>><?= esc((string) ($input['v2_uraian_kegiatan'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold">VI. Kesimpulan &amp; Rencana Tindak Lanjut <span class="text-danger">*</span></label>
                            <textarea id="v2Kesimpulan" name="v2_kesimpulan" class="form-control" rows="5" placeholder="Tuliskan kesimpulan kegiatan serta rencana tindak lanjut..." <?= $formatVersi === 'v2' ? 'required' : ''; ?>><?= esc((string) ($input['v2_kesimpulan'] ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- ISI LAPORAN: FORMAT LAMA (v1) -->
                <div class="card border shadow-none mb-3" id="v1ContentSection" style="<?= $formatVersi === 'v1' ? '' : 'display:none;'; ?>">
                    <div class="card-body">
                        <div class="trip-section-title mb-2">Isi Laporan (Format Lama)</div>

                        <div class="form-group">
                            <label>Tujuan Perjalanan Dinas</label>
                            <textarea name="tujuan" class="form-control" rows="4" <?= $formatVersi === 'v1' ? 'required' : ''; ?>><?= esc((string) ($input['tujuan'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Sasaran Perjalanan Dinas</label>
                            <textarea name="sasaran" class="form-control" rows="4" <?= $formatVersi === 'v1' ? 'required' : ''; ?>><?= esc((string) ($input['sasaran'] ?? '')); ?></textarea>
                        </div>

                        <div class="form-group mb-0">
                            <label>Laporan Hasil Perjalanan Dinas</label>
                            <textarea id="laporanHasil" name="laporan_hasil" class="form-control summernote" rows="6" <?= $formatVersi === 'v1' ? 'required' : ''; ?>><?= esc((string) ($input['laporan_hasil'] ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>

                    </div>
                    <!-- END TAB UMUM -->

                    <!-- TAB DOKUMENTASI KEGIATAN -->
                    <div class="tab-pane fade" id="dokumentasi" role="tabpanel" aria-labelledby="dokumentasi-tab">
                        <div class="card border shadow-none mb-3">
                    <div class="card-body">
                        <div class="trip-section-title mb-2">Foto Dokumentasi</div>
                        <input type="file" id="fotoDokumentasi" name="foto_dokumentasi[]" accept="image/*" multiple class="d-none">
                        <div class="photo-dropzone" id="photoDropzone">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px;">
                                <div>
                                    <strong>Tambah foto dokumentasi</strong>
                                    <div class="text-muted small">Klik tombol atau seret foto ke area ini.</div>
                                </div>
                                <div class="text-right">
                                    <button type="button" class="btn btn-outline-primary" id="btnPickPhotos">Pilih Foto</button>
                                    <div class="small text-muted mt-1" id="photoCounter">0 foto dipilih</div>
                                </div>
                            </div>
                            <div class="photo-dropzone__target text-center text-muted">
                                Drop foto di sini untuk upload cepat.
                            </div>
                            <div class="mt-3" id="selectedPhotoPreview"></div>

                        <?php if (!empty($existingFotoDokumentasi)): ?>
                            <div class="existing-photo-section">
                                <div class="existing-photo-title">Foto dokumentasi tersimpan (<?= count($existingFotoDokumentasi); ?> foto)</div>
                                <div id="existingPhotoList">
                                    <?php foreach ($existingFotoDokumentasi as $fIdx => $foto): ?>
                                        <?php $dataUri = $resolvePhotoSrc($foto); ?>
                                        <?php if ($dataUri !== ''): ?>
                                            <div class="selected-photo-card existing-photo-item" data-existing-index="<?= (int) $fIdx; ?>">
                                                <div class="selected-photo-card__preview">
                                                    <img src="<?= esc($dataUri); ?>" alt="Dokumentasi <?= (int) $fIdx + 1; ?>">
                                                </div>
                                                <div class="selected-photo-card__meta">
                                                    <div class="selected-photo-card__name">Foto Dokumentasi <?= (int) $fIdx + 1; ?></div>
                                                    <div class="selected-photo-card__input-wrapper">
                                                        <input type="text" name="existing_foto_keterangan[<?= (int) $fIdx; ?>]" class="form-control form-control-sm" placeholder="Keterangan foto..." value="<?= esc($foto['keterangan'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="selected-photo-card__remove-wrapper">
                                                    <button type="button" class="btn-remove-existing selected-photo-card__remove" title="Hapus foto ini">&times;</button>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        </div>
                        <small class="text-muted d-block mt-2">Format gambar umum didukung, bisa pilih banyak foto sekaligus. Foto akan dikompresi otomatis agar ukuran file tetap ringan.</small>
                    </div>
                </div>

                    </div>
                    <!-- END TAB DOKUMENTASI KEGIATAN -->

                    <!-- TAB DOKUMEN PENDUKUNG -->
                    <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                        <div class="card border shadow-none mb-3">
                    <div class="card-body">
                        <div class="trip-section-title mb-2">Dokumen Pendukung</div>
                        <input type="file" id="dokumenPendukung" name="dokumen_pendukung[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.txt,.zip,.rar" multiple class="d-none">
                        <div class="photo-dropzone" id="fileDropzone">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px;">
                                <div>
                                    <strong>Tambah dokumen pendukung</strong>
                                    <div class="text-muted small">Klik tombol atau seret file (tiket pesawat, nota, struk bensin, dll) ke area ini.</div>
                                </div>
                                <div class="text-right">
                                    <button type="button" class="btn btn-outline-primary" id="btnPickFiles">Pilih File</button>
                                    <div class="small text-muted mt-1" id="fileCounter">0 file dipilih</div>
                                </div>
                            </div>
                            <div class="photo-dropzone__target text-center text-muted">
                                Drop file di sini untuk upload cepat.
                            </div>
                            <div class="mt-3" id="selectedFilePreview"></div>

                        <?php $existingDocs = $existing_dokumen_pendukung ?? []; ?>
                        <?php if (!empty($existingDocs)): ?>
                            <div class="existing-photo-section">
                                <div class="existing-photo-title">Dokumen pendukung tersimpan (<?= count($existingDocs); ?> file)</div>
                                <div id="existingFileList">
                                    <?php foreach ($existingDocs as $fIdx => $doc): ?>
                                        <?php 
                                            $filePath = trim((string) ($doc['file_path'] ?? ''));
                                            $fileName = trim((string) ($doc['name'] ?? 'File'));
                                            $docUrl = $filePath !== '' ? media_url($filePath) : '';
                                        ?>
                                        <?php if ($docUrl !== ''): ?>
                                            <div class="selected-photo-card existing-photo-item" data-existing-index="<?= (int) $fIdx; ?>">
                                                <div class="selected-photo-card__preview">
                                                    <?php 
                                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)): 
                                                    ?>
                                                        <img src="<?= esc($docUrl); ?>" alt="<?= esc($fileName); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <?php 
                                                            $icon = 'fa-file';
                                                            $color = 'text-secondary';
                                                            if ($ext === 'pdf') { $icon = 'fa-file-pdf'; $color = 'text-danger'; }
                                                            elseif (in_array($ext, ['doc', 'docx'], true)) { $icon = 'fa-file-word'; $color = 'text-primary'; }
                                                            elseif (in_array($ext, ['xls', 'xlsx'], true)) { $icon = 'fa-file-excel'; $color = 'text-success'; }
                                                        ?>
                                                        <i class="fas <?= $icon; ?> <?= $color; ?>" style="font-size: 2.5rem;"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="selected-photo-card__meta">
                                                    <div class="selected-photo-card__name" title="<?= esc($fileName); ?>"><?= esc($fileName); ?></div>
                                                    <div class="selected-photo-card__size"><?= esc(strtoupper($ext)); ?> File</div>
                                                    <div class="selected-photo-card__input-wrapper">
                                                        <input type="text" name="existing_dokumen_transportasi[<?= (int) $fIdx; ?>]" class="form-control form-control-sm mb-1" placeholder="Keterangan / Transportasi (Opsional)..." value="<?= esc($doc['transportasi'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding-left: 8px;">
                                                    <a href="<?= esc($docUrl); ?>" target="_blank" class="btn btn-xs btn-outline-primary px-2 font-weight-bold">Unduh</a>
                                                    <button type="button" class="btn-remove-existing selected-photo-card__remove" title="Hapus file ini">&times;</button>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        </div>
                        <small class="text-muted d-block mt-2">Format dokumen didukung: PDF, gambar (JPG, PNG), Word (DOC, DOCX), Excel (XLS, XLSX), TXT, ZIP, RAR.</small>
                        </div>
                    </div>
                    <!-- END TAB DOKUMEN PENDUKUNG -->
                </div>
                </div> <!-- End row for tabs -->

                <div class="form-group">
                    <label>Dibuat Oleh</label>
                    <input type="text" class="form-control" value="<?= esc($creatorName); ?>" readonly>
                    <?php if (! empty($creator_pegawai)): ?>
                        <small class="text-muted">Tersambung ke pegawai: <?= esc((string) ($creator_pegawai['nama'] ?? '-')); ?> / NIP <?= esc((string) ($creator_pegawai['nip'] ?? '-')); ?> / <?= esc((string) ($creator_pegawai['jabatan'] ?? '-')); ?></small>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Simpan data laporan pelaksanaan perjalanan dinas.
                    </div>
                    <div>
                        <button type="submit" name="save_mode" value="final" class="btn btn-primary"><?= esc($submitLabelPrimary); ?></button>
                    </div>
                </div>
                <input type="hidden" name="removed_foto_indices" id="removedFotoIndices" value="">
                <input type="hidden" name="removed_file_indices" id="removedFileIndices" value="">
            </form>
        </div>
    </div>
</div>
    <!-- CDN includes for jQuery and Summernote (loaded here for compatibility on shared hosting) -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

        <script>
// Shared helper: kompresi gambar di sisi klien sebelum diunggah
window.compressPerjadinImageFile = window.compressPerjadinImageFile || function (file, options) {
    options = options || {};
    var maxDimension = options.maxDimension || 1600;
    var quality = typeof options.quality === 'number' ? options.quality : 0.78;
    var skipThresholdBytes = options.skipThresholdBytes || (300 * 1024);

    if (!file || !file.type || file.type.indexOf('image/') !== 0) {
        return Promise.resolve({ file: file, compressed: false, originalSize: file ? file.size : 0 });
    }

    return new Promise(function (resolve) {
        var image = new Image();
        var objectUrl = URL.createObjectURL(file);

        image.onload = function () {
            var width = image.naturalWidth || image.width || 0;
            var height = image.naturalHeight || image.height || 0;

            if (width <= 0 || height <= 0) {
                URL.revokeObjectURL(objectUrl);
                resolve({ file: file, compressed: false, originalSize: file.size });
                return;
            }

            if (file.size <= skipThresholdBytes && width <= maxDimension && height <= maxDimension) {
                URL.revokeObjectURL(objectUrl);
                resolve({ file: file, compressed: false, originalSize: file.size });
                return;
            }

            var targetWidth = width;
            var targetHeight = height;
            if (width > maxDimension || height > maxDimension) {
                if (width >= height) {
                    targetWidth = maxDimension;
                    targetHeight = Math.max(1, Math.round((height / width) * maxDimension));
                } else {
                    targetHeight = maxDimension;
                    targetWidth = Math.max(1, Math.round((width / height) * maxDimension));
                }
            }

            var canvas = document.createElement('canvas');
            canvas.width = targetWidth;
            canvas.height = targetHeight;

            var ctx = canvas.getContext('2d');
            if (!ctx) {
                URL.revokeObjectURL(objectUrl);
                resolve({ file: file, compressed: false, originalSize: file.size });
                return;
            }

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, targetWidth, targetHeight);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(image, 0, 0, targetWidth, targetHeight);

            canvas.toBlob(function (blob) {
                URL.revokeObjectURL(objectUrl);

                if (!blob || blob.size >= file.size) {
                    resolve({ file: file, compressed: false, originalSize: file.size });
                    return;
                }

                var baseName = (file.name || 'foto').replace(/\.[^.]+$/, '');
                var compressedFile = new File([blob], baseName + '.jpg', {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });

                resolve({
                    file: compressedFile,
                    compressed: true,
                    originalSize: file.size,
                });
            }, 'image/jpeg', quality);
        };

        image.onerror = function () {
            URL.revokeObjectURL(objectUrl);
            resolve({ file: file, compressed: false, originalSize: file.size });
        };

        image.src = objectUrl;
    });
};

(function () {
    var periodeMulai = document.getElementById('periodeMulai');
    var periodeSelesai = document.getElementById('periodeSelesai');
    var fileInput = document.getElementById('fotoDokumentasi');
    var pickButton = document.getElementById('btnPickPhotos');
    var dropzone = document.getElementById('photoDropzone');
    var previewContainer = document.getElementById('selectedPhotoPreview');
    var counter = document.getElementById('photoCounter');
    var selectedItems = [];
    var removedExistingIndices = [];
    var existingList = document.getElementById('existingPhotoList');

    // Hapus foto existing saat diklik
    if (existingList) {
        existingList.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-remove-existing');
            if (!btn) return;
            var item = btn.closest('.existing-photo-item');
            if (!item) return;
            var idx = parseInt(item.getAttribute('data-existing-index'), 10);
            if (!removedExistingIndices.includes(idx)) {
                removedExistingIndices.push(idx);
            }
            item.remove();
            updateRemovedIndices();
        });
    }

    function updateRemovedIndices() {
        var field = document.getElementById('removedFotoIndices');
        if (field) field.value = JSON.stringify(removedExistingIndices);
    }

    function syncPeriodeRules() {
        if (!periodeMulai || !periodeSelesai) {
            return;
        }

        var startValue = periodeMulai.value || '';
        if (startValue !== '') {
            periodeSelesai.min = startValue;
        } else {
            periodeSelesai.removeAttribute('min');
        }

        if (startValue !== '' && (periodeSelesai.value === '' || periodeSelesai.value < startValue)) {
            periodeSelesai.value = startValue;
        }
    }

    function showNotice(message, type) {
        var notice = document.getElementById('photoUploadNotice');
        if (!notice) {
            notice = document.createElement('div');
            notice.id = 'photoUploadNotice';
            notice.className = 'alert alert-info mt-3 mb-0';
            dropzone.appendChild(notice);
        }

        notice.className = type === 'danger' ? 'alert alert-danger mt-3 mb-0' : 'alert alert-info mt-3 mb-0';
        notice.textContent = message;
    }

    function updateCounter() {
        if (counter) {
            counter.textContent = selectedItems.length + ' foto dipilih';
        }
    }

    function syncFileInput() {
        if (typeof DataTransfer === 'undefined' || !fileInput) {
            return;
        }

        var dataTransfer = new DataTransfer();
        selectedItems.forEach(function (item) {
            dataTransfer.items.add(item.file);
        });
        fileInput.files = dataTransfer.files;
    }

    // Expose for use before form submit so files are attached to input
    window.syncPhotoFileInput = syncFileInput;

    function renderPreview() {
        if (!previewContainer) {
            return;
        }

        previewContainer.innerHTML = '';

        selectedItems.forEach(function (item, index) {
            var card = document.createElement('div');
            card.className = 'selected-photo-card';
            card.innerHTML = '' +
                '<div class="selected-photo-card__preview">' +
                    '<img src="' + item.previewUrl + '" alt="' + item.name + '">' +
                '</div>' +
                '<div class="selected-photo-card__meta">' +
                    '<div class="selected-photo-card__name">' + item.name + '</div>' +
                    '<div class="selected-photo-card__size">' + item.sizeLabel + '</div>' +
                    '<div class="selected-photo-card__input-wrapper">' +
                        '<input type="text" name="foto_keterangan[]" class="form-control form-control-sm selected-photo-desc" placeholder="Keterangan foto..." value="' + (item.keterangan || '') + '">' +
                    '</div>' +
                '</div>' +
                '<div class="selected-photo-card__remove-wrapper">' +
                    '<button type="button" class="selected-photo-card__remove" aria-label="Hapus foto">&times;</button>' +
                '</div>';

            var removeButton = card.querySelector('.selected-photo-card__remove');
            if (removeButton) {
                removeButton.addEventListener('click', function () {
                    URL.revokeObjectURL(item.previewUrl);
                    selectedItems.splice(index, 1);
                    syncFileInput();
                    renderPreview();
                    updateCounter();
                });
            }

            var descInput = card.querySelector('.selected-photo-desc');
            if (descInput) {
                descInput.addEventListener('input', function () {
                    item.keterangan = this.value;
                });
            }

            previewContainer.appendChild(card);
        });
    }

    function formatFileSize(bytes) {
        if (bytes >= 1024 * 1024) {
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    async function addFiles(fileList) {
        var incomingFiles = Array.prototype.slice.call(fileList || []).filter(function (file) {
            return file && file.type && file.type.indexOf('image/') === 0;
        });

        if (incomingFiles.length === 0) {
            showNotice('Silakan pilih file gambar yang valid.', 'danger');
            return;
        }

        if (pickButton) pickButton.disabled = true;
        showNotice('Mengompresi ' + incomingFiles.length + ' foto...', 'info');

        var compressedCount = 0;
        try {
            for (var i = 0; i < incomingFiles.length; i++) {
                var rawFile = incomingFiles[i];
                var result = await window.compressPerjadinImageFile(rawFile, { maxDimension: 1600, quality: 0.78 });
                var finalFile = result.file || rawFile;
                if (result.compressed) {
                    compressedCount++;
                }
                var sizeLabel = formatFileSize(finalFile.size);
                if (result.compressed) {
                    sizeLabel += ' (dikompresi dari ' + formatFileSize(result.originalSize) + ')';
                }
                selectedItems.push({
                    file: finalFile,
                    previewUrl: URL.createObjectURL(finalFile),
                    name: finalFile.name,
                    sizeLabel: sizeLabel,
                });
            }
        } finally {
            if (pickButton) pickButton.disabled = false;
        }

        syncFileInput();
        renderPreview();
        updateCounter();
        showNotice(
            compressedCount > 0
                ? compressedCount + ' foto berhasil dikompresi dan siap diunggah.'
                : 'Foto siap diunggah.',
            'info'
        );
    }

    if (periodeMulai && periodeSelesai) {
        periodeMulai.addEventListener('change', syncPeriodeRules);
        periodeSelesai.addEventListener('change', syncPeriodeRules);
        syncPeriodeRules();
    }

    if (pickButton && fileInput) {
        pickButton.addEventListener('click', function () {
            fileInput.click();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            addFiles(fileInput.files);
            fileInput.value = '';
        });
    }

    if (dropzone) {
        ['dragenter', 'dragover'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function (event) {
            addFiles(event.dataTransfer ? event.dataTransfer.files : []);
        });
    }

    updateCounter();
})();

// Javascript for Dokumen Pendukung dropzone, selection, previews, and deletion
(function () {
    var fileInput = document.getElementById('dokumenPendukung');
    var pickButton = document.getElementById('btnPickFiles');
    var dropzone = document.getElementById('fileDropzone');
    var previewContainer = document.getElementById('selectedFilePreview');
    var counter = document.getElementById('fileCounter');
    var selectedItems = [];
    var removedExistingIndices = [];
    var existingList = document.getElementById('existingFileList');

    if (existingList) {
        existingList.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-remove-existing');
            if (!btn) return;
            var item = btn.closest('.existing-photo-item');
            if (!item) return;
            var idx = parseInt(item.getAttribute('data-existing-index'), 10);
            if (!removedExistingIndices.includes(idx)) {
                removedExistingIndices.push(idx);
            }
            item.remove();
            updateRemovedIndices();
        });
    }

    function updateRemovedIndices() {
        var field = document.getElementById('removedFileIndices');
        if (field) field.value = JSON.stringify(removedExistingIndices);
    }

    function showNotice(message, type) {
        var notice = document.getElementById('fileUploadNotice');
        if (!notice) {
            notice = document.createElement('div');
            notice.id = 'fileUploadNotice';
            notice.className = 'alert alert-info mt-3 mb-0';
            dropzone.appendChild(notice);
        }
        notice.className = type === 'danger' ? 'alert alert-danger mt-3 mb-0' : 'alert alert-info mt-3 mb-0';
        notice.textContent = message;
    }

    function updateCounter() {
        if (counter) {
            counter.textContent = selectedItems.length + ' file dipilih';
        }
    }

    function syncFileInput() {
        if (typeof DataTransfer === 'undefined' || !fileInput) {
            return;
        }
        var dataTransfer = new DataTransfer();
        selectedItems.forEach(function (item) {
            dataTransfer.items.add(item.file);
        });
        fileInput.files = dataTransfer.files;
    }

    window.syncDocFileInput = syncFileInput;

    function renderPreview() {
        if (!previewContainer) {
            return;
        }
        previewContainer.innerHTML = '';

        selectedItems.forEach(function (item, index) {
            var card = document.createElement('div');
            card.className = 'selected-photo-card';

            var isImage = item.file && item.file.type && item.file.type.indexOf('image/') === 0;
            var previewContent = '';
            if (isImage) {
                previewContent = '<img src="' + item.previewUrl + '" alt="' + item.name + '" style="width: 100%; height: 100%; object-fit: cover;">';
            } else {
                var icon = 'fa-file';
                var color = 'text-secondary';
                if (item.name.endsWith('.pdf')) { icon = 'fa-file-pdf'; color = 'text-danger'; }
                else if (item.name.endsWith('.doc') || item.name.endsWith('.docx')) { icon = 'fa-file-word'; color = 'text-primary'; }
                else if (item.name.endsWith('.xls') || item.name.endsWith('.xlsx')) { icon = 'fa-file-excel'; color = 'text-success'; }
                previewContent = '<i class="fas ' + icon + ' ' + color + '" style="font-size: 2.5rem;"></i>';
            }

            card.innerHTML = '' +
                '<div class="selected-photo-card__preview">' +
                    previewContent +
                '</div>' +
                '<div class="selected-photo-card__meta">' +
                    '<div class="selected-photo-card__name" title="' + item.name + '">' + item.name + '</div>' +
                    '<div class="selected-photo-card__size">' + item.sizeLabel + '</div>' +
                    '<div class="selected-photo-card__input-wrapper">' +
                        '<input type="text" name="dokumen_transportasi[]" class="form-control form-control-sm mb-1 selected-doc-transport" placeholder="Keterangan / Transportasi (Opsional)..." value="' + (item.transportasi ? $('<div/>').text(item.transportasi).html() : '') + '">' +
                    '</div>' +
                '</div>' +
                '<div class="selected-photo-card__remove-wrapper">' +
                    '<button type="button" class="selected-photo-card__remove" aria-label="Hapus file">&times;</button>' +
                '</div>';

            var removeButton = card.querySelector('.selected-photo-card__remove');
            if (removeButton) {
                removeButton.addEventListener('click', function () {
                    if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
                    selectedItems.splice(index, 1);
                    syncFileInput();
                    renderPreview();
                    updateCounter();
                });
            }

            var transInput = card.querySelector('.selected-doc-transport');
            if (transInput) {
                transInput.addEventListener('input', function () {
                    item.transportasi = this.value;
                });
            }

            previewContainer.appendChild(card);
        });
     }

     function formatDocSize(bytes) {
         if (bytes >= 1024 * 1024) {
             return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
         }
         return Math.max(1, Math.round(bytes / 1024)) + ' KB';
     }

     async function addFiles(fileList) {
         var incomingFiles = Array.prototype.slice.call(fileList || []).filter(function (file) {
             return file;
         });

         if (incomingFiles.length === 0) {
             showNotice('Silakan pilih file yang valid.', 'danger');
             return;
         }

         if (pickButton) pickButton.disabled = true;

         try {
             for (var i = 0; i < incomingFiles.length; i++) {
                 var rawFile = incomingFiles[i];
                 var finalFile = rawFile;
                 var sizeLabel = formatDocSize(rawFile.size);
                 var pUrl = '';

                 if (rawFile.type && rawFile.type.indexOf('image/') === 0) {
                     var result = await window.compressPerjadinImageFile(rawFile, { maxDimension: 1600, quality: 0.78 });
                     finalFile = result.file || rawFile;
                     sizeLabel = formatDocSize(finalFile.size);
                     if (result.compressed) {
                         sizeLabel += ' (dikompresi dari ' + formatDocSize(result.originalSize) + ')';
                     }
                     pUrl = URL.createObjectURL(finalFile);
                 }

                 selectedItems.push({
                     file: finalFile,
                     previewUrl: pUrl,
                     name: finalFile.name,
                     sizeLabel: sizeLabel,
                     keterangan: '',
                 });
             }
         } finally {
             if (pickButton) pickButton.disabled = false;
         }

        syncFileInput();
        renderPreview();
        updateCounter();
        showNotice('Dokumen siap diunggah.', 'info');
    }

    if (pickButton && fileInput) {
        pickButton.addEventListener('click', function () {
            fileInput.click();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            addFiles(fileInput.files);
            fileInput.value = '';
        });
    }

    if (dropzone) {
        ['dragenter', 'dragover'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function (event) {
            addFiles(event.dataTransfer ? event.dataTransfer.files : []);
        });
    }

    updateCounter();
})();
</script>
<script>
(function() {
    if (window.jQuery && $.fn.select2) {
        $('#pelaksanaSelect').select2({
            placeholder: 'Pilih Nama Pelaksana...',
            allowClear: true,
            width: '100%'
        });
        $('#kotaTujuanSelect').select2({
            placeholder: 'Pilih atau ketik Kota / Kabupaten / Provinsi tujuan...',
            allowClear: true,
            tags: true,
            width: '100%'
        });
    }
})();
</script>
<script>
// Initialize Summernote, Format V1/V2 switching, Tab Umum enforcement, and form submit handling
(function () {
    var form = document.getElementById('perjalananDinasForm');
    var isNotifying = false;

    function getSelectedFormat() {
        var checked = document.querySelector('input[name="format_versi"]:checked');
        return (checked && checked.value === 'v1') ? 'v1' : 'v2';
    }

    function applyFormatMode() {
        var mode = getSelectedFormat();
        var isV2 = mode === 'v2';

        var diketahuiGroup = document.getElementById('diketahuiOlehGroup');
        var diketahuiSelect = document.querySelector('select[name="diketahui_oleh_id"]');
        var v2MetaFields = document.getElementById('v2MetaFields');
        var v2Section = document.getElementById('v2ContentSection');
        var v1Section = document.getElementById('v1ContentSection');

        if (diketahuiGroup) diketahuiGroup.style.display = isV2 ? 'none' : '';
        if (diketahuiSelect) diketahuiSelect.required = !isV2;

        if (v2MetaFields) v2MetaFields.style.display = isV2 ? '' : 'none';
        if (v2Section) v2Section.style.display = isV2 ? '' : 'none';
        if (v1Section) v1Section.style.display = isV2 ? 'none' : '';

        var v2RequiredIds = ['v2DasarPelaksanaan', 'v2MaksudTujuan', 'v2UraianKegiatan', 'v2Kesimpulan'];
        v2RequiredIds.forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.required = isV2;
        });

        var v1Tujuan = document.querySelector('textarea[name="tujuan"]');
        var v1Sasaran = document.querySelector('textarea[name="sasaran"]');
        var v1Laporan = document.getElementById('laporanHasil');
        if (v1Tujuan) v1Tujuan.required = !isV2;
        if (v1Sasaran) v1Sasaran.required = !isV2;
        if (v1Laporan) v1Laporan.required = !isV2;

        document.querySelectorAll('.format-option-card').forEach(function (card) {
            var radio = card.querySelector('input[name="format_versi"]');
            if (radio && radio.checked) {
                card.classList.add('border-primary', 'bg-light');
            } else {
                card.classList.remove('border-primary', 'bg-light');
            }
        });

        updateTabStatusUI();
    }

    function getFirstInvalidUmumField() {
        var mode = getSelectedFormat();

        // 1. Nama Pelaksana
        var pelaksanaSelect = document.getElementById('pelaksanaSelect');
        var hiddenPelaksana = document.querySelectorAll('input[name="pelaksana_id[]"]');
        if (pelaksanaSelect) {
            var val = window.jQuery ? $(pelaksanaSelect).val() : pelaksanaSelect.value;
            if (!val || (Array.isArray(val) && val.length === 0)) {
                return { element: pelaksanaSelect, label: 'Nama Pelaksana' };
            }
        } else if (!hiddenPelaksana || hiddenPelaksana.length === 0) {
            return { element: null, label: 'Nama Pelaksana' };
        }

        // 2. Diketahui Oleh (hanya wajib di Format Lama v1)
        if (mode === 'v1') {
            var diketahuiSelect = document.querySelector('select[name="diketahui_oleh_id"]');
            if (!diketahuiSelect || !diketahuiSelect.value) {
                return { element: diketahuiSelect, label: 'Diketahui Oleh' };
            }
        }

        // 3. Periode Mulai
        var periodeMulai = document.getElementById('periodeMulai');
        if (!periodeMulai || !periodeMulai.value.trim()) {
            return { element: periodeMulai, label: 'Periode Mulai' };
        }

        // 4. Periode Selesai
        var periodeSelesai = document.getElementById('periodeSelesai');
        if (!periodeSelesai || !periodeSelesai.value.trim()) {
            return { element: periodeSelesai, label: 'Periode Selesai' };
        }

        // 5. Kota / Kabupaten Tujuan
        var kotaTujuan = document.getElementById('kotaTujuanSelect');
        var kotaVal = kotaTujuan ? (window.jQuery ? $(kotaTujuan).val() : kotaTujuan.value) : '';
        if (!kotaTujuan || !kotaVal || !String(kotaVal).trim()) {
            return { element: kotaTujuan, label: 'Kota/Kab. Tujuan Perjalanan Dinas' };
        }

        if (mode === 'v2') {
            var v2Checks = [
                { id: 'v2DasarPelaksanaan', label: 'I. Dasar Pelaksanaan' },
                { id: 'v2MaksudTujuan', label: 'II. Maksud dan Tujuan' },
                { id: 'v2UraianKegiatan', label: 'V. Uraian Kegiatan & Hasil Kegiatan' },
                { id: 'v2Kesimpulan', label: 'VI. Kesimpulan & Rencana Tindak Lanjut' }
            ];
            for (var i = 0; i < v2Checks.length; i++) {
                var el = document.getElementById(v2Checks[i].id);
                if (!el || !el.value.trim()) {
                    return { element: el, label: v2Checks[i].label };
                }
            }
        } else {
            // 6. Tujuan Perjalanan Dinas
            var tujuanInput = document.querySelector('textarea[name="tujuan"]');
            if (!tujuanInput || !tujuanInput.value.trim()) {
                return { element: tujuanInput, label: 'Tujuan Perjalanan Dinas' };
            }

            // 7. Sasaran Perjalanan Dinas
            var sasaranInput = document.querySelector('textarea[name="sasaran"]');
            if (!sasaranInput || !sasaranInput.value.trim()) {
                return { element: sasaranInput, label: 'Sasaran Perjalanan Dinas' };
            }

            // 8. Laporan Hasil Perjalanan Dinas
            var laporanHasil = document.getElementById('laporanHasil');
            if (laporanHasil) {
                var isSummernoteEmpty = false;
                if (window.jQuery && typeof $.fn.summernote === 'function' && $(laporanHasil).data('summernote')) {
                    isSummernoteEmpty = $(laporanHasil).summernote('isEmpty');
                } else {
                    isSummernoteEmpty = !laporanHasil.value.trim();
                }
                if (isSummernoteEmpty) {
                    return { element: laporanHasil, label: 'Laporan Hasil Perjalanan Dinas' };
                }
            }
        }

        return null;
    }

    document.querySelectorAll('.format-versi-radio').forEach(function (radio) {
        radio.addEventListener('change', applyFormatMode);
    });
    applyFormatMode();

    function notifyCompleteUmumTabFirst(label) {
        if (isNotifying) return;
        isNotifying = true;
        
        var textMsg = label 
            ? 'Harap lengkapi "' + label + '" pada Tab Umum terlebih dahulu.' 
            : 'Harap lengkapi semua bidang pada Tab Umum terlebih dahulu.';

        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                icon: 'warning',
                title: 'Tab Umum Belum Lengkap',
                text: textMsg,
                confirmButtonText: 'Lengkapi Data',
                confirmButtonColor: '#0A66C2'
            }).then(function() {
                isNotifying = false;
            });
        } else {
            alert(textMsg);
            isNotifying = false;
        }
    }

    function updateTabStatusUI() {
        if (!window.jQuery) return;
        var invalidInfo = getFirstInvalidUmumField();
        var $otherTabs = $('#dokumentasi-tab, #dokumen-tab');
        if (invalidInfo) {
            $otherTabs.addClass('tab-locked');
        } else {
            $otherTabs.removeClass('tab-locked');
        }
    }

    if (window.jQuery && typeof $.fn.summernote === 'function') {
        try {
            $('#laporanHasil').summernote({ height: 260 });
        } catch (e) {
            console.warn('Summernote init failed', e);
        }
    }

    if (window.jQuery) {
        $(document).ready(function() {
            // Intercept tab switching if Tab Umum is incomplete
            $('#perjalananDinasTab a[data-toggle="pill"]').on('show.bs.tab', function(e) {
                var targetHref = $(e.target).attr('href');
                if (targetHref !== '#umum') {
                    var invalidInfo = getFirstInvalidUmumField();
                    if (invalidInfo) {
                        e.preventDefault();
                        notifyCompleteUmumTabFirst(invalidInfo.label);

                        if (invalidInfo.element) {
                            setTimeout(function() {
                                if ($(invalidInfo.element).hasClass('select2-hidden-accessible')) {
                                    $(invalidInfo.element).select2('open');
                                } else if ($(invalidInfo.element).attr('id') === 'laporanHasil' && typeof $.fn.summernote === 'function') {
                                    $('#laporanHasil').summernote('focus');
                                } else {
                                    invalidInfo.element.focus();
                                }
                            }, 300);
                        }
                        return false;
                    }
                }
            });

            // Update tab UI status on input changes
            $('#umum').on('input change', 'input, select, textarea', function() {
                updateTabStatusUI();
            });

            if (typeof $.fn.summernote === 'function') {
                $('#laporanHasil').on('summernote.change', function() {
                    updateTabStatusUI();
                });
            }

            updateTabStatusUI();
        });
    }

    if (form) {
        form.addEventListener('submit', function (ev) {
            var invalidInfo = getFirstInvalidUmumField();
            if (invalidInfo) {
                ev.preventDefault();
                ev.stopPropagation();
                if (window.jQuery) {
                    $('#umum-tab').tab('show');
                }
                notifyCompleteUmumTabFirst(invalidInfo.label);
                if (invalidInfo.element) {
                    setTimeout(function() {
                        if (window.jQuery && $(invalidInfo.element).hasClass('select2-hidden-accessible')) {
                            $(invalidInfo.element).select2('open');
                        } else if ($(invalidInfo.element).attr('id') === 'laporanHasil' && window.jQuery && typeof $.fn.summernote === 'function') {
                            $('#laporanHasil').summernote('focus');
                        } else {
                            invalidInfo.element.focus();
                        }
                    }, 300);
                }
                return false;
            }

            // Ensure file input contains the selected items before submit
            try {
                if (typeof window.syncPhotoFileInput === 'function') {
                    window.syncPhotoFileInput();
                }
            } catch (e) {
                console.error('syncPhotoFileInput error:', e);
            }

            // Ensure document input contains selected documents before submit
            try {
                if (typeof window.syncDocFileInput === 'function') {
                    window.syncDocFileInput();
                }
            } catch (e) {
                console.error('syncDocFileInput error:', e);
            }

            // Sync summernote content to hidden textarea before submit
            try {
                if (window.jQuery && typeof $.fn.summernote === 'function') {
                    var code = $('#laporanHasil').summernote('code');
                    var ta = form.querySelector('textarea[name="laporan_hasil"]');
                    if (ta) ta.value = code;
                }
            } catch (e) {
                // ignore
            }
        });
    }
    // Auto-fill III. Waktu dan Tempat dari Periode Mulai, Periode Selesai, dan Kota Tujuan
    (function () {
        var mulaiEl = document.getElementById('periodeMulai');
        var selesaiEl = document.getElementById('periodeSelesai');
        var kotaEl = document.getElementById('kotaTujuanSelect');
        var waktuTempatEl = document.getElementById('v2WaktuTempat');
        var btnAuto = document.getElementById('btnAutoWaktuTempat');
        if (!waktuTempatEl) return;

        var hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        var bulanNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function parseIsoDate(val) {
            if (!val || !/^\d{4}-\d{2}-\d{2}$/.test(val)) return null;
            var parts = val.split('-');
            return new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        }

        function formatIndoDate(d) {
            return d.getDate() + ' ' + bulanNames[d.getMonth()] + ' ' + d.getFullYear();
        }

        function buildWaktuTempatText() {
            var mulaiVal = mulaiEl ? mulaiEl.value.trim() : '';
            var selesaiVal = selesaiEl ? selesaiEl.value.trim() : '';
            var kotaVal = kotaEl ? kotaEl.value.trim() : '';

            var d1 = parseIsoDate(mulaiVal);
            var d2 = parseIsoDate(selesaiVal);
            var lines = [];

            if (d1) {
                var hariTanggal = '';
                if (!d2 || mulaiVal === selesaiVal) {
                    hariTanggal = hariNames[d1.getDay()] + ', ' + formatIndoDate(d1);
                } else if (d1.getFullYear() === d2.getFullYear() && d1.getMonth() === d2.getMonth()) {
                    hariTanggal = hariNames[d1.getDay()] + ' s.d. ' + hariNames[d2.getDay()] + ', ' + d1.getDate() + ' s.d. ' + formatIndoDate(d2);
                } else {
                    hariTanggal = hariNames[d1.getDay()] + ' s.d. ' + hariNames[d2.getDay()] + ', ' + formatIndoDate(d1) + ' s.d. ' + formatIndoDate(d2);
                }
                lines.push('Hari/Tanggal : ' + hariTanggal);
                lines.push('Waktu        : 08.00 s.d. selesai');
            }

            if (kotaVal !== '') {
                lines.push('Tempat       : ' + kotaVal);
            }

            return lines.join('\n');
        }

        function syncWaktuTempat(force) {
            var isAuto = waktuTempatEl.getAttribute('data-auto-generated') === '1';
            var isEmpty = waktuTempatEl.value.trim() === '';
            if (!force && !isAuto && !isEmpty) return;

            var generated = buildWaktuTempatText();
            if (generated !== '') {
                waktuTempatEl.value = generated;
                waktuTempatEl.setAttribute('data-auto-generated', '1');
            }
        }

        waktuTempatEl.addEventListener('input', function () {
            waktuTempatEl.setAttribute('data-auto-generated', waktuTempatEl.value.trim() === '' ? '1' : '0');
        });

        if (mulaiEl) mulaiEl.addEventListener('change', function () { syncWaktuTempat(false); });
        if (selesaiEl) selesaiEl.addEventListener('change', function () { syncWaktuTempat(false); });
        if (kotaEl) kotaEl.addEventListener('change', function () { syncWaktuTempat(false); });
        if (window.jQuery && kotaEl) {
            $(kotaEl).on('change select2:select select2:clear', function () {
                syncWaktuTempat(false);
            });
        }
        if (btnAuto) {
            btnAuto.addEventListener('click', function () {
                syncWaktuTempat(true);
            });
        }

        // Isi otomatis saat halaman pertama kali dibuka jika masih kosong namun Periode/Kota sudah terisi (mis. dari Disposisi)
        syncWaktuTempat(false);
    })();
})();
</script>
<?= $this->endSection(); ?>