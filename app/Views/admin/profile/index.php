<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<?php
    $user = is_array($user ?? null) ? $user : [];
    $pegawai = is_array($pegawai ?? null) ? $pegawai : null;
    $currentFoto = trim((string) ($currentFoto ?? ''));
    $fotoUrl = $currentFoto !== '' ? media_url($currentFoto) : '';
    $fullNameValue = old('full_name', (string) ($user['full_name'] ?? ''));
    $emailValue = old('email', (string) ($pegawai['email'] ?? ''));
    $jabatanUtamaValue = (string) old('jabatan_utama_input', (string) ($pegawai['jabatan_utama_id'] ?? ''));
    $jabatanPerbendaharaanValue = (string) old('jabatan_perbendaharaan_input', (string) ($pegawai['jabatan_perbendaharaan_id'] ?? ''));
    $eselonValue = trim((string) old('eselon', (string) ($pegawai['eselon'] ?? '')));
    $golonganValue = trim((string) old('golongan', (string) ($pegawai['golongan'] ?? '')));
    $jabatanUtamaOptions = is_array($jabatanUtamaOptions ?? null) ? $jabatanUtamaOptions : [];
    $jabatanPerbendaharaanOptions = is_array($jabatanPerbendaharaanOptions ?? null) ? $jabatanPerbendaharaanOptions : [];
    $eselonOptions = is_array($eselonOptions ?? null) ? $eselonOptions : ['Eselon I', 'Eselon II', 'Eselon III', 'Eselon IV', 'Non Eselon'];
    $golonganOptions = is_array($golonganOptions ?? null) ? $golonganOptions : [];
?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card card-primary card-outline shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <div class="mb-3">
                        <div id="profilePhotoPreviewWrapper" class="mx-auto border rounded overflow-hidden bg-light d-flex align-items-center justify-content-center" style="width: 180px; height: 240px;">
                            <?php if ($fotoUrl !== ''): ?>
                                <img id="profilePhotoPreview" src="<?= esc($fotoUrl); ?>" alt="Foto Formal <?= esc($fullNameValue); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img id="profilePhotoPreview" src="" alt="Preview Foto" class="d-none" style="width: 100%; height: 100%; object-fit: cover;">
                                <div id="profilePhotoPlaceholder" class="text-muted p-3">
                                    <i class="fas fa-user-tie fa-4x mb-2 text-secondary"></i>
                                    <div class="small">Belum ada foto formal</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h5 class="font-weight-bold mb-1"><?= esc($fullNameValue ?: ($user['username'] ?? 'Pengguna')); ?></h5>
                    <p class="text-muted small mb-2">
                        <span class="badge badge-secondary"><?= esc((string) ($user['role'] ?? 'editor')); ?></span>
                        <?php if ($pegawai && ! empty($pegawai['jenis_pegawai'])): ?>
                            <span class="badge badge-info ml-1"><?= esc((string) $pegawai['jenis_pegawai']); ?></span>
                        <?php endif; ?>
                    </p>

                    <?php if ($pegawai && ! empty($pegawai['jabatan_utama'])): ?>
                        <p class="text-dark small mb-1 font-weight-bold"><?= esc((string) $pegawai['jabatan_utama']); ?></p>
                    <?php endif; ?>
                    <?php if ($pegawai && ! empty($pegawai['nip'])): ?>
                        <p class="text-muted small mb-3">NIP: <?= esc((string) $pegawai['nip']); ?></p>
                    <?php else: ?>
                        <p class="text-muted small mb-3">Username: <?= esc((string) ($user['username'] ?? '-')); ?></p>
                    <?php endif; ?>
                </div>

                <div class="pt-2 border-top">
                    <button type="button" class="btn btn-outline-primary btn-sm btn-block" data-toggle="modal" data-target="#modalUpdatePassword">
                        <i class="fas fa-key mr-1"></i> Ganti Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-user-edit mr-1 text-primary"></i> Perbarui Data Diri
                </h3>
            </div>
            <form action="<?= site_url('/admin/profil/update'); ?>" method="post" enctype="multipart/form-data" data-skip-confirm="1">
                <?= csrf_field(); ?>
                <div class="card-body">
                    <div class="alert alert-info py-2 px-3 small">
                        <i class="fas fa-info-circle mr-1"></i>
                        Anda dapat memperbarui <strong>Nama Lengkap</strong>, <strong>Email</strong>, <strong>Jabatan</strong>, <strong>Eselon</strong>, <strong>Golongan</strong>, dan <strong>Foto Formal</strong> secara mandiri.
                        Foto yang diunggah akan otomatis diperkecil dan dikompresi agar ringan.
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="profile_username">Username / NIP</label>
                            <input type="text" id="profile_username" class="form-control" value="<?= esc((string) ($pegawai['nip'] ?? $user['username'] ?? '')); ?>" readonly>
                            <small class="form-text text-muted">Dikelola oleh administrator.</small>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="profile_role">Role Akses</label>
                            <input type="text" id="profile_role" class="form-control" value="<?= esc((string) ($user['role'] ?? '')); ?>" readonly>
                            <small class="form-text text-muted">Dikelola oleh administrator.</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="profile_full_name">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" id="profile_full_name" class="form-control" value="<?= esc($fullNameValue); ?>" maxlength="120" required>
                    </div>

                    <?php if ($pegawai): ?>
                        <div class="form-group">
                            <label for="profile_email">Email</label>
                            <input type="email" name="email" id="profile_email" class="form-control" value="<?= esc($emailValue); ?>" maxlength="150" placeholder="nama@instansi.go.id">
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="profile_jabatan_utama">Jabatan Utama</label>
                                <select name="jabatan_utama_input" id="profile_jabatan_utama" class="form-control js-select2-manual" data-placeholder="Pilih atau ketik jabatan utama...">
                                    <option value=""></option>
                                    <?php
                                        $utamaIds = [];
                                        foreach ($jabatanUtamaOptions as $opt):
                                            $optId = (string) ($opt['id'] ?? '');
                                            $optLabel = (string) ($opt['label'] ?? '');
                                            $utamaIds[] = $optId;
                                    ?>
                                        <option value="<?= esc($optId); ?>" <?= $jabatanUtamaValue === $optId ? 'selected' : ''; ?>>
                                            <?= esc($optLabel); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <?php if ($jabatanUtamaValue !== '' && ! in_array($jabatanUtamaValue, $utamaIds, true)): ?>
                                        <option value="<?= esc($jabatanUtamaValue); ?>" selected><?= esc($jabatanUtamaValue); ?></option>
                                    <?php endif; ?>
                                </select>
                                <small class="form-text text-muted">Pilih dari daftar atau ketik manual lalu tekan Enter.</small>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="profile_jabatan_perbendaharaan">Jabatan Perbendaharaan</label>
                                <select name="jabatan_perbendaharaan_input" id="profile_jabatan_perbendaharaan" class="form-control js-select2-manual" data-placeholder="Pilih atau ketik jabatan perbendaharaan...">
                                    <option value=""></option>
                                    <?php
                                        $perbIds = [];
                                        foreach ($jabatanPerbendaharaanOptions as $opt):
                                            $optId = (string) ($opt['id'] ?? '');
                                            $optLabel = (string) ($opt['label'] ?? '');
                                            $perbIds[] = $optId;
                                    ?>
                                        <option value="<?= esc($optId); ?>" <?= $jabatanPerbendaharaanValue === $optId ? 'selected' : ''; ?>>
                                            <?= esc($optLabel); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <?php if ($jabatanPerbendaharaanValue !== '' && ! in_array($jabatanPerbendaharaanValue, $perbIds, true)): ?>
                                        <option value="<?= esc($jabatanPerbendaharaanValue); ?>" selected><?= esc($jabatanPerbendaharaanValue); ?></option>
                                    <?php endif; ?>
                                </select>
                                <small class="form-text text-muted">Pilih dari daftar atau ketik manual lalu tekan Enter.</small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="profile_eselon">Eselon</label>
                                <select name="eselon" id="profile_eselon" class="form-control js-select2-manual" data-placeholder="Pilih atau ketik eselon...">
                                    <option value=""></option>
                                    <?php foreach ($eselonOptions as $esOpt): ?>
                                        <option value="<?= esc($esOpt); ?>" <?= $eselonValue === $esOpt ? 'selected' : ''; ?>>
                                            <?= esc($esOpt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <?php if ($eselonValue !== '' && ! in_array($eselonValue, $eselonOptions, true)): ?>
                                        <option value="<?= esc($eselonValue); ?>" selected><?= esc($eselonValue); ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="profile_golongan">Golongan</label>
                                <select name="golongan" id="profile_golongan" class="form-control js-select2-manual" data-placeholder="Pilih atau ketik golongan...">
                                    <option value=""></option>
                                    <?php foreach ($golonganOptions as $golOpt): ?>
                                        <option value="<?= esc($golOpt); ?>" <?= $golonganValue === $golOpt ? 'selected' : ''; ?>>
                                            <?= esc($golOpt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <?php if ($golonganValue !== '' && ! in_array($golonganValue, $golonganOptions, true)): ?>
                                        <option value="<?= esc($golonganValue); ?>" selected><?= esc($golonganValue); ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Masa Kerja</label>
                                <input type="text" class="form-control" value="<?= esc((string) ($pegawai['masa_kerja'] ?? '-')); ?>" readonly>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="form-group mb-2">
                        <label for="profile_foto">Upload Foto Formal (Rasio 3x4 disarankan)</label>
                        <div class="custom-file">
                            <input type="file" name="foto" id="profile_foto" class="custom-file-input" accept="image/jpeg,image/jpg,image/png,image/webp">
                            <label class="custom-file-label" for="profile_foto">Pilih file foto (JPG, PNG, WEBP)...</label>
                        </div>
                        <small class="form-text text-muted">
                            Maksimal file unggahan 5 MB. Sistem otomatis memperkecil resolusi maksimal 600&times;800 px dan ukuran file &le; 150 KB.
                        </small>
                    </div>

                    <?php if ($fotoUrl !== ''): ?>
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="profile_remove_foto" name="remove_foto" value="1">
                            <label class="custom-control-label text-danger small" for="profile_remove_foto">Hapus foto formal saat ini</label>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="<?= site_url('/admin'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tandai bahwa user sudah membuka menu baru Profil Saya
    try {
        localStorage.setItem('psriau_profil_menu_seen_v1', '1');
        document.querySelectorAll('.js-profil-new-badge').forEach(function (el) {
            el.classList.add('d-none');
        });
    } catch (e) {}

    const input = document.getElementById('profile_foto');
    const preview = document.getElementById('profilePhotoPreview');
    const placeholder = document.getElementById('profilePhotoPlaceholder');
    const removeCheckbox = document.getElementById('profile_remove_foto');

    if (input && preview) {
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                return;
            }
            if (removeCheckbox) {
                removeCheckbox.checked = false;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                preview.classList.remove('d-none');
                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }
});

window.addEventListener('load', function () {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 === 'function') {
        jQuery('.js-select2-manual').each(function () {
            const $el = jQuery(this);
            $el.select2({
                theme: 'bootstrap4',
                width: '100%',
                tags: true,
                allowClear: true,
                placeholder: $el.data('placeholder') || 'Pilih atau ketik manual...',
                createTag: function (params) {
                    const term = jQuery.trim(params.term || '');
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        newTag: true
                    };
                }
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
