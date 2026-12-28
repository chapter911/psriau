<?php
    $role = strtolower(trim((string) session()->get('role')));
    $isSuperAdministrator = in_array($role, ['super administrator', 'super_administrator', 'super-admin', 'superadmin'], true);
    $isDevelopmentEnv = defined('ENVIRONMENT') && ENVIRONMENT === 'development';
    $canUseProductionUtilities = defined('ENVIRONMENT') && ENVIRONMENT === 'production' && $isSuperAdministrator;
    $canUseDevelopmentUtilities = $isDevelopmentEnv && $isSuperAdministrator;
    $commandResult = session()->getFlashdata('command_result');
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light <?= $isDevelopmentEnv ? 'dev-env-navbar' : ''; ?>">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <?php if ($isDevelopmentEnv): ?>
            <li class="nav-item d-flex align-items-center mr-2">
                <span class="badge badge-warning text-dark px-2 py-1 shadow-sm" style="font-size: 0.76rem; letter-spacing: 0.3px;" title="Anda sedang berada di environment Development (Lokal)">
                    <i class="fas fa-laptop-code mr-1"></i> DEV MODE • LOKAL
                </span>
            </li>
        <?php endif; ?>
        <?php if ($canUseDevelopmentUtilities): ?>
            <li class="nav-item d-none d-md-flex align-items-center py-1">
                <button type="button" class="btn btn-sm btn-warning text-dark font-weight-bold mr-1 mb-0 shadow-sm" data-toggle="modal" data-target="#syncProdDbModalNavbar">
                    <i class="fas fa-cloud-download-alt mr-1"></i> Ambil DB Production
                </button>
            </li>
            <li class="nav-item d-flex d-md-none align-items-center py-1">
                <button type="button" class="btn btn-xs btn-warning text-dark font-weight-bold mr-1 mb-0 shadow-sm" data-toggle="modal" data-target="#syncProdDbModalNavbar" title="Ambil DB Production">
                    <i class="fas fa-cloud-download-alt"></i>
                </button>
            </li>
        <?php endif; ?>
        <?php if ($canUseProductionUtilities): ?>
            <li class="nav-item d-none d-md-flex align-items-center flex-wrap py-1">
                <span class="nav-link text-dark font-weight-bold pr-2 mb-0" style="cursor: default;">
                    <i class="fas fa-tools mr-1"></i>
                </span>
                <form action="<?= site_url('/admin/pengaturan/application/git-pull'); ?>" method="post" class="mr-1 mb-0 js-ops-tool-form" data-loading-text="Menjalankan Git Pull..." data-skip-confirm="1">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="redirect_to" value="<?= esc((string) current_url(true)); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-code-branch mr-1"></i> Git Pull
                    </button>
                </form>
                <form action="<?= site_url('/admin/pengaturan/application/merge-database'); ?>" method="post" class="mr-1 mb-0 js-ops-tool-form" data-loading-text="Menjalankan Merge Database..." data-skip-confirm="1">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="redirect_to" value="<?= esc((string) current_url(true)); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-database mr-1"></i> Merge Database
                    </button>
                </form>
                <button type="button" class="btn btn-sm btn-outline-primary mr-1 mb-0" data-toggle="modal" data-target="#extractDatabaseModalNavbar">
                    <i class="fas fa-file-export mr-1"></i> Ekstrak Database
                </button>
                <button type="button" class="btn btn-sm btn-outline-warning mb-0" data-toggle="modal" data-target="#errorLogModalNavbar">
                    <i class="fas fa-triangle-exclamation mr-1"></i> Lihat Log Error
                </button>
            </li>

            <li class="nav-item dropdown d-md-none">
                <a class="nav-link dropdown-toggle text-dark font-weight-bold" href="#" id="opsToolsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-tools mr-1"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="opsToolsDropdown">
                    <form action="<?= site_url('/admin/pengaturan/application/git-pull'); ?>" method="post" class="js-ops-tool-form mb-0" data-loading-text="Menjalankan Git Pull..." data-skip-confirm="1">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="redirect_to" value="<?= esc((string) current_url(true)); ?>">
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-code-branch mr-2 text-primary"></i> Git Pull
                        </button>
                    </form>
                    <form action="<?= site_url('/admin/pengaturan/application/merge-database'); ?>" method="post" class="js-ops-tool-form mb-0" data-loading-text="Menjalankan Merge Database..." data-skip-confirm="1">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="redirect_to" value="<?= esc((string) current_url(true)); ?>">
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-database mr-2 text-primary"></i> Merge Database
                        </button>
                    </form>
                    <button type="button" class="dropdown-item text-primary" data-toggle="modal" data-target="#extractDatabaseModalNavbar">
                        <i class="fas fa-file-export mr-2 text-primary"></i> Ekstrak Database
                    </button>
                    <button type="button" class="dropdown-item text-warning" data-toggle="modal" data-target="#errorLogModalNavbar">
                        <i class="fas fa-triangle-exclamation mr-2"></i> Lihat Log Error
                    </button>
                </div>
            </li>
        <?php endif; ?>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown" style="min-width: 0; max-width: 100%;">
            <a class="nav-link dropdown-toggle text-dark" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-user-circle mr-1 flex-shrink-0"></i>
                <span class="navbar-user-name"><?= esc((string) session()->get('fullName')); ?></span>
                <span class="text-muted d-none d-sm-inline ml-1" style="font-size:0.9em;">(<?= esc((string) session()->get('role')); ?>)</span>
                <span class="badge badge-info ml-1 js-profil-new-badge" style="font-size: 0.65rem;">Baru</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="<?= site_url('/admin/profil'); ?>">
                    <i class="fas fa-id-card mr-1 text-primary"></i> Profil Saya
                    <span class="badge badge-info ml-1 js-profil-new-badge" style="font-size: 0.68rem;">Baru</span>
                </a>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modalUpdatePassword" role="button">
                    <i class="fas fa-key mr-1"></i> Update Password
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= site_url('/keluar'); ?>">
                    <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>

<div class="modal fade" id="modalUpdatePassword" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mb-0">Update Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="navbarPasswordForm" action="<?= site_url('/admin/password/update'); ?>" method="post" autocomplete="off" data-skip-confirm="1">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div class="alert alert-danger d-none" id="navbarPasswordError"></div>
                    <div class="alert alert-success d-none" id="navbarPasswordSuccess"></div>
                    <div class="form-group">
                        <label for="navbar_current_password">Password Lama</label>
                        <input type="password" name="current_password" id="navbar_current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="navbar_new_password">Password Baru</label>
                        <input type="password" name="new_password" id="navbar_new_password" class="form-control" minlength="6" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="navbar_confirm_password">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="navbar_confirm_password" class="form-control" minlength="6" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="navbarPasswordSubmitBtn">
                        <i class="fas fa-key mr-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($canUseProductionUtilities): ?>
<div class="modal fade" id="extractDatabaseModalNavbar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title mb-0 font-weight-bold"><i class="fas fa-file-export mr-2"></i> Ekstrak Database / Tabel</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('/admin/pengaturan/application/extract-database'); ?>" method="post" id="navbarExtractDbForm" data-skip-confirm="1">
                <?= csrf_field(); ?>
                <input type="hidden" name="redirect_to" value="<?= esc((string) current_url(true)); ?>">
                <div class="modal-body">
                    <div class="card card-outline card-primary mb-3 shadow-none border">
                        <div class="card-body p-2 bg-light">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <label class="font-weight-bold text-dark mb-1 mb-md-0 small">
                                    <i class="fas fa-server text-primary mr-1"></i> Target Database (Kompatibilitas):
                                </label>
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                    <label class="btn btn-xs btn-outline-primary active" style="cursor: pointer;">
                                        <input type="radio" name="target_engine" id="target_engine_mysql" value="mysql" checked>
                                        <i class="fab fa-docker mr-1"></i> MySQL (Local / Strict)
                                    </label>
                                    <label class="btn btn-xs btn-outline-primary" style="cursor: pointer;">
                                        <input type="radio" name="target_engine" id="target_engine_mariadb" value="mariadb">
                                        <i class="fas fa-database mr-1"></i> MariaDB (Original)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Klik pada header kolom untuk mengurutkan data (Nama, Ukuran, atau Jumlah Baris).</small>
                        <div>
                            <button type="button" class="btn btn-xs btn-outline-primary mr-1" id="navbarExtractSelectAllBtn" title="Pilih Semua">
                                <i class="fas fa-check-double mr-1"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" id="navbarExtractDeselectAllBtn" title="Hapus Pilihan">
                                <i class="fas fa-times mr-1"></i> Hapus Pilihan
                            </button>
                        </div>
                    </div>

                    <div id="navbarExtractTableWrapper" class="border rounded p-2" style="background: #fdfdfd;">
                        <table id="navbarExtractDataTable" class="table table-bordered table-striped table-hover w-100 mb-0">
                            <thead>
                                <tr>
                                    <th width="40" class="text-center no-sort">
                                        <input type="checkbox" id="navbarExtractCheckAllHeader" style="width: 18px; height: 18px; cursor: pointer; accent-color: #007bff;">
                                    </th>
                                    <th>Nama Tabel</th>
                                    <th width="150" class="text-right">Ukuran Data</th>
                                    <th width="150" class="text-right">Jumlah Baris</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> Memuat daftar tabel database...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted small font-weight-bold" id="navbarExtractCountBadge">0 tabel dipilih</span>
                    <div>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="navbarExtractSubmitBtn" disabled>
                            <i class="fas fa-download mr-1"></i> Ekstrak Tabel Terpilih
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="errorLogModalNavbar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mb-0">Log Error Aplikasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="navbarErrorLogDate">Pilih File Log Error</label>
                    <select class="form-control" id="navbarErrorLogDate">
                        <option value="">- pilih file log -</option>
                    </select>
                    <small class="text-muted">Menampilkan 3 file log terbaru. Pilih salah satu untuk melihat isi file.</small>
                </div>
                <div id="navbarErrorLogResult" class="border rounded p-3" style="max-height: 50vh; overflow:auto;">
                    <div class="text-muted">Belum ada data ditampilkan.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php if (is_array($commandResult)): ?>
<div class="modal fade" id="navbarCommandResultModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mb-0"><?= esc((string) ($commandResult['title'] ?? 'Hasil Eksekusi')); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert <?= ! empty($commandResult['success']) ? 'alert-success' : 'alert-danger'; ?> mb-3">
                    <?= ! empty($commandResult['success']) ? 'Perintah berhasil dijalankan.' : 'Perintah gagal dijalankan.'; ?>
                </div>
                <pre style="white-space: pre-wrap; max-height: 50vh; background:#0b1220; color:#d6e1ff; padding:14px; border-radius:8px;"><?= esc((string) ($commandResult['output'] ?? 'Tidak ada output.')); ?></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<script>
(() => {
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('navbarPasswordForm');
        if (!form) {
            return;
        }

        const blurActiveElement = (modalElement) => {
            const active = document.activeElement;
            if (!active || typeof active.blur !== 'function') {
                return;
            }

            if (!modalElement || modalElement.contains(active)) {
                active.blur();
            }
        };

        const modal = window.jQuery ? window.jQuery('#modalUpdatePassword') : null;
        const modalElement = document.getElementById('modalUpdatePassword');
        const shouldOpenPasswordModal = <?= session()->getFlashdata('open_password_modal') ? 'true' : 'false'; ?>;
        const errorBox = document.getElementById('navbarPasswordError');
        const successBox = document.getElementById('navbarPasswordSuccess');
        const submitButton = document.getElementById('navbarPasswordSubmitBtn');
        const csrfInput = form.querySelector('input[name="<?= csrf_token() ?>"]');

        const setAlert = (element, message) => {
            if (!element) {
                return;
            }

            if (!message) {
                element.classList.add('d-none');
                element.textContent = '';
                return;
            }

            element.textContent = message;
            element.classList.remove('d-none');
        };

        const resetFormState = () => {
            form.reset();
            setAlert(errorBox, '');
            setAlert(successBox, '');
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-key mr-1"></i> Update Password';
        };

        if (modal && typeof modal.on === 'function') {
            modal.on('hide.bs.modal', () => {
                blurActiveElement(modalElement);
            });
            modal.on('hidden.bs.modal', resetFormState);

            if (shouldOpenPasswordModal) {
                modal.modal('show');
            }
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            setAlert(errorBox, '');
            setAlert(successBox, '');

            submitButton.disabled = true;
            submitButton.textContent = 'Menyimpan...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: new FormData(form),
                });

                const payload = await response.json();

                if (payload.csrfHash && csrfInput) {
                    csrfInput.value = payload.csrfHash;
                }

                if (!response.ok || payload.status !== 'ok') {
                    throw new Error(payload.message || 'Gagal memperbarui password.');
                }

                setAlert(successBox, payload.message || 'Password berhasil diubah.');
                if (modal && typeof modal.modal === 'function') {
                    window.setTimeout(() => {
                        modal.modal('hide');
                    }, 850);
                } else {
                    resetFormState();
                }
            } catch (error) {
                setAlert(errorBox, error.message || 'Gagal memperbarui password.');
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-key mr-1"></i> Update Password';
            }
        });
    });
})();

<?php if ($canUseProductionUtilities): ?>
(() => {
    document.addEventListener('DOMContentLoaded', () => {
        const dateSelect = document.getElementById('navbarErrorLogDate');
        const resultBox = document.getElementById('navbarErrorLogResult');

        const opsForms = document.querySelectorAll('form.js-ops-tool-form');
        if (opsForms.length > 0) {
            opsForms.forEach((form) => {
                form.addEventListener('submit', () => {
                    if (form.dataset.submitting === '1') {
                        return;
                    }

                    form.dataset.submitting = '1';
                    const submitButton = form.querySelector('button[type="submit"]');
                    if (submitButton) {
                        submitButton.disabled = true;
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Mohon Tunggu',
                            text: form.getAttribute('data-loading-text') || 'Memproses perintah...',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => Swal.showLoading(),
                        });
                    }
                });
            });
        }

        if (!dateSelect || !resultBox) {
            return;
        }

        const escapeHtml = (value) => String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        const renderLogContent = (data) => {
            if (!data || typeof data !== 'object') {
                resultBox.innerHTML = `<div class="alert alert-warning p-3 mb-0"><i class="fas fa-exclamation-triangle mr-1"></i> Data log tidak valid atau tidak ditemukan.</div>`;
                return;
            }

            const fileName = data.file ? String(data.file) : '-';
            const content = data.content ? String(data.content) : '';
            const isTruncated = Boolean(data.isTruncated);
            const totalLines = Number(data.totalLines ? data.totalLines : 0);
            const displayedLines = Number(data.displayedLines ? data.displayedLines : 0);

            if (!content.trim()) {
                resultBox.innerHTML = `<div class="alert alert-info p-3 mb-0"><i class="fas fa-info-circle mr-1"></i> File ${escapeHtml(fileName)} kosong atau tidak memiliki isi.</div>`;
                return;
            }

            const meta = isTruncated
                ? `<div class="alert alert-warning py-2 px-3 mb-2"><i class="fas fa-exclamation-circle mr-1"></i> Menampilkan ${escapeHtml(String(displayedLines))} dari ${escapeHtml(String(totalLines))} baris terakhir.</div>`
                : '';

            resultBox.innerHTML = `
                <div class="mb-2"><strong><i class="fas fa-file-alt mr-1"></i> File:</strong> ${escapeHtml(fileName)}</div>
                ${meta}
                <pre class="mb-0" style="white-space: pre-wrap; background:#0b1220; color:#d6e1ff; padding:12px; border-radius:8px;">${escapeHtml(content)}</pre>
            `;
        };

        const loadDates = async () => {
            dateSelect.innerHTML = '<option value="">Memuat file log...</option>';
            try {
                const response = await fetch('<?= site_url('/admin/pengaturan/application/error-log-dates'); ?>', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                let payload;
                try {
                    payload = await response.json();
                } catch (parseError) {
                    const text = await response.text().catch(() => 'Tidak dapat membaca response');
                    throw new Error(`Response tidak valid (status: ${response.status}). Server mengembalikan: ${text.substring(0, 200)}`);
                }

                if (!response.ok || payload.status !== 'ok') {
                    throw new Error(payload && payload.message ? payload.message : `Gagal memuat daftar file log (status: ${response.status}).`);
                }

                const dates = Array.isArray(payload.data) ? payload.data : [];
                if (dates.length === 0) {
                    dateSelect.innerHTML = '<option value="">- tidak ada file log -</option>';
                    resultBox.innerHTML = '<div class="alert alert-info mb-0"><i class="fas fa-info-circle mr-1"></i> Tidak ada file log error yang ditemukan di direktori.</div>';
                    return;
                }

                dateSelect.innerHTML = '<option value="">- pilih file log -</option>' + dates
                    .map((date) => `<option value="${escapeHtml(date)}">${escapeHtml(date)}</option>`)
                    .join('');
            } catch (error) {
                console.error('Error loading dates:', error);
                dateSelect.innerHTML = '<option value="">- gagal memuat file log -</option>';
                resultBox.innerHTML = `<div class="alert alert-danger p-3 mb-0"><i class="fas fa-exclamation-triangle mr-1"></i> ${escapeHtml(error.message || 'Gagal memuat file log.')}</div>`;
            }
        };

        const fetchLogsByDate = async (date) => {
            if (!date) {
                resultBox.innerHTML = '<div class="text-muted">Pilih file log untuk melihat isinya.</div>';
                return;
            }

            resultBox.innerHTML = '<div class="text-muted">Memuat isi file log...</div>';
            try {
                const response = await fetch(`<?= site_url('/admin/pengaturan/application/error-logs'); ?>?file=${encodeURIComponent(date)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                let payload;
                try {
                    payload = await response.json();
                } catch (parseError) {
                    // Jika response bukan JSON, baca sebagai text untuk debugging
                    const text = await response.text().catch(() => 'Tidak dapat membaca response');
                    throw new Error(`Response tidak valid (status: ${response.status}). Server mengembalikan: ${text.substring(0, 200)}`);
                }

                if (!response.ok || payload.status !== 'ok') {
                    throw new Error(payload && payload.message ? payload.message : `Gagal memuat isi file log (status: ${response.status}).`);
                }

                renderLogContent(payload.data || {});
            } catch (error) {
                console.error('Error fetching logs:', error);
                resultBox.innerHTML = `<div class="alert alert-danger p-3 mb-0"><i class="fas fa-exclamation-triangle mr-1"></i> ${escapeHtml(error.message || 'Gagal memuat isi file log.')}</div>`;
            }
        };

        dateSelect.addEventListener('change', (event) => {
            const selectedValue = event.target.value || '';
            console.log('Date selected:', selectedValue);
            if (!selectedValue) {
                resultBox.innerHTML = '<div class="alert alert-info p-3 mb-0"><i class="fas fa-info-circle mr-1"></i> Silakan pilih file log dari dropdown di atas.</div>';
                return;
            }
            fetchLogsByDate(selectedValue);
        });

        // Fallback: juga listen dengan jQuery jika native event tidak berfungsi
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.jquery) {
            window.jQuery('#navbarErrorLogDate').on('change', function() {
                const selectedValue = window.jQuery(this).val() || '';
                console.log('jQuery change event, value:', selectedValue);
                if (!selectedValue) {
                    resultBox.innerHTML = '<div class="alert alert-info p-3 mb-0"><i class="fas fa-info-circle mr-1"></i> Silakan pilih file log dari dropdown di atas.</div>';
                    return;
                }
                fetchLogsByDate(selectedValue);
            });
        }

        if (window.jQuery) {
            const blurActiveElementInModal = (modalId) => {
                const modalEl = document.getElementById(modalId);
                const active = document.activeElement;
                if (!active || typeof active.blur !== 'function') {
                    return;
                }

                if (!modalEl || modalEl.contains(active)) {
                    active.blur();
                }
            };

            window.jQuery('#errorLogModalNavbar').on('show.bs.modal', () => {
                resultBox.innerHTML = '<div class="text-muted">Pilih file log untuk melihat isinya.</div>';
                loadDates();
            });

            window.jQuery('#errorLogModalNavbar').on('hide.bs.modal', () => {
                blurActiveElementInModal('errorLogModalNavbar');
            });

            window.jQuery('#errorLogModalNavbar').on('hidden.bs.modal', () => {
                dateSelect.innerHTML = '<option value="">- pilih file log -</option>';
                resultBox.innerHTML = '<div class="text-muted">Belum ada data ditampilkan.</div>';
            });

            // Extract Database Modal DataTable Logic
            const extractCountBadge = document.getElementById('navbarExtractCountBadge');
            const extractSubmitBtn = document.getElementById('navbarExtractSubmitBtn');
            let navbarExtractDt = null;

            const updateExtractCounter = () => {
                if (!extractCountBadge || !extractSubmitBtn) {
                    return;
                }

                let count = 0;
                let totalTables = 0;

                if (window.jQuery && navbarExtractDt) {
                    const nodes = navbarExtractDt.rows().nodes().to$();
                    totalTables = nodes.length;
                    count = nodes.find('.navbar-table-checkbox:checked').length;
                } else {
                    const checkboxes = document.querySelectorAll('#navbarExtractDataTable .navbar-table-checkbox');
                    totalTables = checkboxes.length;
                    count = document.querySelectorAll('#navbarExtractDataTable .navbar-table-checkbox:checked').length;
                }

                extractCountBadge.textContent = `${count} dari ${totalTables} tabel dipilih`;
                extractSubmitBtn.disabled = count === 0;

                if (count > 0) {
                    extractSubmitBtn.innerHTML = count === totalTables
                        ? '<i class="fas fa-download mr-1"></i> Ekstrak Seluruh Database'
                        : `<i class="fas fa-download mr-1"></i> Ekstrak (${count}) Tabel Terpilih`;
                } else {
                    extractSubmitBtn.innerHTML = '<i class="fas fa-download mr-1"></i> Ekstrak Tabel Terpilih';
                }
            };

            const initExtractDataTable = (tables) => {
                if (!window.jQuery) {
                    return;
                }

                const $ = window.jQuery;
                const $table = $('#navbarExtractDataTable');
                if (!$table.length) {
                    return;
                }

                if ($.fn.DataTable.isDataTable($table)) {
                    $table.DataTable().destroy();
                    navbarExtractDt = null;
                }

                const $tbody = $table.find('tbody');
                $tbody.empty();

                if (!Array.isArray(tables) || tables.length === 0) {
                    $tbody.append('<tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-exclamation-triangle mr-1"></i> Tidak ada tabel ditemukan.</td></tr>');
                    updateExtractCounter();
                    return;
                }

                tables.forEach((t, idx) => {
                    const name = escapeHtml(t.name);
                    const rows = Number(t.rows || 0);
                    const bytes = Number(t.bytes || 0);
                    const size = escapeHtml(t.size_formatted || '0 B');

                    $tbody.append(`
                        <tr>
                            <td class="text-center align-middle">
                                <input type="checkbox" class="navbar-table-checkbox" id="chk_dt_${idx}" name="tables[]" value="${name}" style="width: 18px; height: 18px; cursor: pointer; accent-color: #007bff;">
                            </td>
                            <td class="align-middle font-weight-bold" data-order="${name}">
                                <label for="chk_dt_${idx}" class="mb-0 text-dark font-weight-bold" style="cursor: pointer; user-select: none;">
                                    <i class="fas fa-table text-secondary mr-2"></i> ${name}
                                </label>
                            </td>
                            <td class="text-right align-middle" data-order="${bytes}">
                                <span class="badge badge-light border text-muted px-2 py-1"><i class="fas fa-hdd text-info mr-1"></i>${size}</span>
                            </td>
                            <td class="text-right align-middle" data-order="${rows}">
                                <span class="badge badge-light border text-muted px-2 py-1">~${rows.toLocaleString('id-ID')} baris</span>
                            </td>
                        </tr>
                    `);
                });

                navbarExtractDt = $table.DataTable({
                    paging: false,
                    scrollY: '45vh',
                    scrollCollapse: true,
                    info: true,
                    ordering: true,
                    order: [[1, 'asc']],
                    columnDefs: [
                        { orderable: false, targets: 0 },
                        { className: 'text-center', targets: 0 }
                    ],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Cari nama tabel...",
                        info: "Menampilkan _TOTAL_ tabel",
                        infoEmpty: "Tidak ada tabel",
                        infoFiltered: "(difilter dari _MAX_ total tabel)",
                        zeroRecords: "Tidak ada tabel yang cocok"
                    }
                });

                $('#navbarExtractCheckAllHeader').prop('checked', false).off('change').on('change', function () {
                    const isChecked = $(this).is(':checked');
                    if (navbarExtractDt) {
                        const visibleNodes = navbarExtractDt.rows({ filter: 'applied' }).nodes().to$();
                        visibleNodes.find('.navbar-table-checkbox').prop('checked', isChecked);
                    } else {
                        $table.find('.navbar-table-checkbox').prop('checked', isChecked);
                    }
                    updateExtractCounter();
                });

                $table.off('change', '.navbar-table-checkbox').on('change', '.navbar-table-checkbox', function () {
                    updateExtractCounter();
                });

                updateExtractCounter();
            };

            const loadExtractTables = async () => {
                const $ = window.jQuery;
                const $tbody = $('#navbarExtractDataTable tbody');
                if ($tbody.length) {
                    $tbody.html('<tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat daftar tabel database...</td></tr>');
                }

                try {
                    const response = await fetch('<?= site_url('/admin/pengaturan/application/database-tables'); ?>', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const payload = await response.json();
                    if (!response.ok || payload.status !== 'ok') {
                        throw new Error(payload.message || 'Gagal memuat tabel database.');
                    }
                    initExtractDataTable(payload.data || []);
                } catch (error) {
                    console.error('Error loading extract tables:', error);
                    if ($tbody.length) {
                        $tbody.html(`<tr><td colspan="4" class="text-center text-danger py-3"><i class="fas fa-exclamation-triangle mr-1"></i> ${escapeHtml(error.message || 'Gagal memuat daftar tabel.')}</td></tr>`);
                    }
                    updateExtractCounter();
                }
            };

            if (window.jQuery) {
                const $ = window.jQuery;

                $('#navbarExtractSelectAllBtn').on('click', function () {
                    if (!navbarExtractDt) return;
                    navbarExtractDt.rows({ filter: 'applied' }).nodes().to$().find('.navbar-table-checkbox').prop('checked', true);
                    updateExtractCounter();
                });

                $('#navbarExtractDeselectAllBtn').on('click', function () {
                    if (!navbarExtractDt) return;
                    navbarExtractDt.rows().nodes().to$().find('.navbar-table-checkbox').prop('checked', false);
                    $('#navbarExtractCheckAllHeader').prop('checked', false);
                    updateExtractCounter();
                });

                $('#extractDatabaseModalNavbar').on('show.bs.modal', function () {
                    loadExtractTables();
                });

                $('#extractDatabaseModalNavbar').on('shown.bs.modal', function () {
                    if (navbarExtractDt) {
                        navbarExtractDt.columns.adjust().draw();
                    }
                });

                $('#extractDatabaseModalNavbar').on('hide.bs.modal', function () {
                    blurActiveElementInModal('extractDatabaseModalNavbar');
                });
            }

            <?php if (is_array($commandResult)): ?>
            window.jQuery('#navbarCommandResultModal').on('hide.bs.modal', () => {
                blurActiveElementInModal('navbarCommandResultModal');
            });

            window.jQuery('#navbarCommandResultModal').modal('show');
            <?php endif; ?>
        }
    });
})();
<?php endif; ?>
</script>

<?php if ($canUseDevelopmentUtilities): ?>
<div class="modal fade" id="syncProdDbModalNavbar" tabindex="-1" role="dialog" aria-labelledby="syncProdDbModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title font-weight-bold mb-0" id="syncProdDbModalLabel">
                    <i class="fas fa-cloud-download-alt mr-2"></i> Ambil Database dari Production ke Lokal (Dev Only)
                </h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close" id="syncProdCloseBtn">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning py-2 px-3 small mb-3">
                    <i class="fas fa-shield-alt mr-1"></i>
                    <strong>Mode Development:</strong> Fitur ini hanya menarik data secara <em>read-only</em> dari server Production dan menuliskannya ke database <strong>Lokal</strong> Anda. Tidak ada data di Production yang diubah.
                </div>

                <!-- Step 1: Koneksi ke Production via Token -->
                <div class="card card-outline card-warning mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title mb-0 font-weight-bold"><i class="fas fa-key mr-1"></i> 1. Koneksi Production via Token Sync</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="form-row">
                            <div class="col-md-5 mb-2">
                                <label class="small font-weight-bold mb-1">URL Production</label>
                                <input type="url" id="syncProdUrl" class="form-control form-control-sm" value="https://satkerpps-riau.online" placeholder="https://satkerpps-riau.online" required>
                            </div>
                            <div class="col-md-7 mb-2">
                                <label class="small font-weight-bold mb-1">Token Sync (<code>PROD_DB_SYNC_TOKEN</code> di <code>.env</code>)</label>
                                <div class="input-group input-group-sm">
                                    <input type="password" id="syncProdToken" class="form-control form-control-sm text-monospace" value="<?= esc((string) env('PROD_DB_SYNC_TOKEN', '')); ?>" placeholder="Masukkan Token Sync Production" autocomplete="off">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="syncProdToggleTokenBtn" title="Tampilkan / Sembunyikan Token">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-warning text-dark font-weight-bold" id="syncProdConnectBtn">
                                            <i class="fas fa-sync-alt mr-1"></i> Muat Tabel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="syncProdConnAlert" class="alert d-none py-2 px-3 small mb-0 mt-1"></div>
                    </div>
                </div>

                <!-- Step 2: Pilih Tabel & Mode -->
                <div id="syncProdTablesSection" class="d-none">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 8px;">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                            <button type="button" class="btn btn-xs btn-outline-primary" id="syncProdSelectAllBtn">
                                <i class="fas fa-check-square mr-1"></i> Pilih Semua
                            </button>
                            <div class="input-group input-group-sm" style="width: auto;">
                                <select id="syncProdModuleSelect" class="form-control form-control-sm no-select2" style="height: 26px; padding: 0 6px; font-size: 0.78rem;">
                                    <option value="">-- Pilih per Modul --</option>
                                    <option value="inventaris">Inventaris &amp; Sekolah</option>
                                    <option value="atk">ATK &amp; Supplies</option>
                                    <option value="kontrak">Kontrak, SIMAK &amp; Konsultan</option>
                                    <option value="perjadin">Perjalanan Dinas, Cuti &amp; Absen</option>
                                    <option value="laporan">Laporan Lapangan &amp; Proyek</option>
                                    <option value="swakelola">Swakelola</option>
                                    <option value="kompu">Kompu &amp; Dokumentasi</option>
                                    <option value="wilayah">Master Wilayah &amp; Referensi</option>
                                    <option value="sistem">Sistem, User &amp; Menu Akses</option>
                                    <option value="publik">Publik, Konten &amp; Gateball</option>
                                </select>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-xs btn-info" id="syncProdSelectModuleBtn" title="Centang semua tabel milik modul ini">
                                        <i class="fas fa-layer-group mr-1"></i> Pilih Modul
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-secondary" id="syncProdDeselectAllBtn">
                                <i class="fas fa-square mr-1"></i> Kosongkan
                            </button>
                            <span class="badge badge-info" id="syncProdSelectedCountBadge">0 tabel dipilih</span>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <select id="syncProdMode" class="form-control form-control-sm no-select2" style="width: auto;">
                                <option value="replace">Replace (Drop &amp; Create + Insert)</option>
                                <option value="truncate_insert">Truncate &amp; Insert (Pertahankan Struktur Lokal)</option>
                            </select>
                            <input type="text" id="syncProdSearchTable" class="form-control form-control-sm" placeholder="Cari tabel..." style="width: 170px;">
                        </div>
                    </div>

                    <div class="table-responsive border rounded" style="max-height: 260px; overflow-y: auto;">
                        <table class="table table-sm table-hover table-striped mb-0" id="syncProdTablesTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width: 36px; z-index: 2;" class="text-center">
                                        <input type="checkbox" id="syncProdCheckAllHeader">
                                    </th>
                                    <th class="sync-prod-sortable" data-sort="name" style="cursor: pointer; user-select: none; z-index: 2;">
                                        Nama Tabel <i class="fas fa-sort-up ml-1 text-warning sync-prod-sort-icon" data-col="name"></i>
                                    </th>
                                    <th class="text-right sync-prod-sortable" data-sort="rows" style="width: 135px; cursor: pointer; user-select: none; z-index: 2;">
                                        Estimasi Baris <i class="fas fa-sort ml-1 text-muted sync-prod-sort-icon" data-col="rows"></i>
                                    </th>
                                    <th class="text-right sync-prod-sortable" data-sort="bytes" style="width: 110px; cursor: pointer; user-select: none; z-index: 2;">
                                        Ukuran <i class="fas fa-sort ml-1 text-muted sync-prod-sort-icon" data-col="bytes"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="syncProdTablesBody"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 3: Progress Sync -->
                <div id="syncProdProgressSection" class="d-none mt-3">
                    <div class="d-flex justify-content-between small font-weight-bold mb-1">
                        <span id="syncProdProgressLabel">Mempersiapkan sinkronisasi...</span>
                        <span id="syncProdProgressPct">0%</span>
                    </div>
                    <div class="progress" style="height: 18px; border-radius: 6px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning text-dark font-weight-bold" id="syncProdProgressBar" role="progressbar" style="width: 0%;"></div>
                    </div>
                    <div id="syncProdResultAlert" class="alert d-none py-2 px-3 small mt-2 mb-0"></div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" id="syncProdCancelBtn">Tutup</button>
                <button type="button" class="btn btn-warning text-dark font-weight-bold btn-sm" id="syncProdStartBtn" disabled>
                    <i class="fas fa-download mr-1"></i> Mulai Ambil Data dari Production
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const csrfName = '<?= esc(csrf_token()); ?>';
    let csrfHash = '<?= esc(csrf_hash()); ?>';
    const fetchTablesUrl = '<?= site_url('/admin/dev/sync-prod-db/tables'); ?>';
    const pullBatchUrl = '<?= site_url('/admin/dev/sync-prod-db/pull-batch'); ?>';
    const disconnectUrl = '<?= site_url('/admin/dev/sync-prod-db/disconnect'); ?>';

    let prodTables = [];
    let selectedTableNames = new Set();
    let sortCol = 'name';
    let sortDir = 'asc';
    let isSyncing = false;

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const postForm = async (url, dataObj) => {
        const body = new URLSearchParams();
        body.append(csrfName, csrfHash);
        Object.keys(dataObj || {}).forEach((k) => {
            body.append(k, dataObj[k]);
        });
        const resp = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body.toString(),
        });
        const newCsrf = resp.headers.get('X-CSRF-TOKEN');
        if (newCsrf) csrfHash = newCsrf;
        const json = await resp.json().catch(() => ({}));
        if (!resp.ok || json.status !== 'ok') {
            throw new Error(json.message || ('HTTP Error ' + resp.status));
        }
        return json;
    };

    const updateSelectedCount = () => {
        const count = selectedTableNames.size;
        const badge = document.getElementById('syncProdSelectedCountBadge');
        const startBtn = document.getElementById('syncProdStartBtn');
        if (badge) badge.textContent = count + ' tabel dipilih';
        if (startBtn) startBtn.disabled = isSyncing || count === 0;
    };

    const updateSortIcons = () => {
        document.querySelectorAll('.sync-prod-sort-icon').forEach((icon) => {
            const col = icon.getAttribute('data-col');
            if (col === sortCol) {
                icon.className = 'fas fa-sort-' + (sortDir === 'asc' ? 'up' : 'down') + ' ml-1 text-warning sync-prod-sort-icon';
            } else {
                icon.className = 'fas fa-sort ml-1 text-muted sync-prod-sort-icon';
            }
        });
    };

    const getVisibleTables = (filterText = '') => {
        const q = filterText.trim().toLowerCase();
        const filtered = q ? prodTables.filter((t) => t.name.toLowerCase().includes(q)) : [...prodTables];
        filtered.sort((a, b) => {
            let cmp = 0;
            if (sortCol === 'rows') {
                cmp = Number(a.rows || 0) - Number(b.rows || 0);
            } else if (sortCol === 'bytes') {
                cmp = Number(a.bytes || 0) - Number(b.bytes || 0);
            } else {
                cmp = String(a.name || '').localeCompare(String(b.name || ''));
            }
            return sortDir === 'asc' ? cmp : -cmp;
        });
        return filtered;
    };

    const renderTables = (filterText = '') => {
        const tbody = document.getElementById('syncProdTablesBody');
        const checkAllHeader = document.getElementById('syncProdCheckAllHeader');
        if (!tbody) return;

        const visible = getVisibleTables(filterText);
        if (!visible.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Tidak ada tabel yang cocok.</td></tr>';
            if (checkAllHeader) checkAllHeader.checked = false;
            updateSelectedCount();
            return;
        }

        tbody.innerHTML = visible.map((t) => `
            <tr>
                <td class="text-center">
                    <input type="checkbox" class="sync-prod-table-cb" value="${escapeHtml(t.name)}" ${selectedTableNames.has(t.name) ? 'checked' : ''}>
                </td>
                <td class="font-weight-bold text-monospace small">${escapeHtml(t.name)}</td>
                <td class="text-right small">${Number(t.rows || 0).toLocaleString('id-ID')}</td>
                <td class="text-right small text-muted">${escapeHtml(t.size_formatted || '0 B')}</td>
            </tr>
        `).join('');

        tbody.querySelectorAll('.sync-prod-table-cb').forEach((cb) => {
            cb.addEventListener('change', () => {
                if (cb.checked) {
                    selectedTableNames.add(cb.value);
                } else {
                    selectedTableNames.delete(cb.value);
                }
                if (checkAllHeader) {
                    checkAllHeader.checked = visible.length > 0 && visible.every((t) => selectedTableNames.has(t.name));
                }
                updateSelectedCount();
            });
        });

        if (checkAllHeader) {
            checkAllHeader.checked = visible.length > 0 && visible.every((t) => selectedTableNames.has(t.name));
        }
        updateSortIcons();
        updateSelectedCount();
    };

    document.addEventListener('DOMContentLoaded', () => {
        const connectBtn = document.getElementById('syncProdConnectBtn');
        const toggleTokenBtn = document.getElementById('syncProdToggleTokenBtn');
        const tokenInput = document.getElementById('syncProdToken');
        const connAlert = document.getElementById('syncProdConnAlert');
        const tablesSection = document.getElementById('syncProdTablesSection');
        const searchInput = document.getElementById('syncProdSearchTable');
        const checkAllHeader = document.getElementById('syncProdCheckAllHeader');
        const selectAllBtn = document.getElementById('syncProdSelectAllBtn');
        const moduleSelect = document.getElementById('syncProdModuleSelect');
        const selectModuleBtn = document.getElementById('syncProdSelectModuleBtn');
        const deselectAllBtn = document.getElementById('syncProdDeselectAllBtn');
        const startBtn = document.getElementById('syncProdStartBtn');
        const cancelBtn = document.getElementById('syncProdCancelBtn');
        const closeBtn = document.getElementById('syncProdCloseBtn');
        const progressSection = document.getElementById('syncProdProgressSection');
        const progressLabel = document.getElementById('syncProdProgressLabel');
        const progressPct = document.getElementById('syncProdProgressPct');
        const progressBar = document.getElementById('syncProdProgressBar');
        const resultAlert = document.getElementById('syncProdResultAlert');

        if (!connectBtn) return;

        if (toggleTokenBtn && tokenInput) {
            toggleTokenBtn.addEventListener('click', () => {
                const isPwd = tokenInput.type === 'password';
                tokenInput.type = isPwd ? 'text' : 'password';
                toggleTokenBtn.innerHTML = isPwd ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            });
        }

        document.querySelectorAll('.sync-prod-sortable').forEach((th) => {
            th.addEventListener('click', () => {
                const col = th.getAttribute('data-sort');
                if (sortCol === col) {
                    sortDir = sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    sortCol = col;
                    sortDir = (col === 'name') ? 'asc' : 'desc';
                }
                renderTables(searchInput ? searchInput.value : '');
            });
        });

        const showConnAlert = (type, msg) => {
            connAlert.className = 'alert alert-' + type + ' py-2 px-3 small mb-0 mt-1';
            connAlert.textContent = msg;
        };

        connectBtn.addEventListener('click', async () => {
            const prodUrl = document.getElementById('syncProdUrl').value.trim();
            const syncToken = tokenInput ? tokenInput.value.trim() : '';

            connectBtn.disabled = true;
            connectBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menghubungkan...';
            connAlert.className = 'alert d-none';

            try {
                const res = await postForm(fetchTablesUrl, { prod_url: prodUrl, sync_token: syncToken });
                prodTables = Array.isArray(res.data) ? res.data : [];
                selectedTableNames.clear();
                renderTables(searchInput ? searchInput.value : '');
                tablesSection.classList.remove('d-none');
                showConnAlert('success', 'Terhubung ke Production via Token! Ditemukan ' + prodTables.length + ' tabel.');
            } catch (err) {
                tablesSection.classList.add('d-none');
                showConnAlert('danger', err.message || 'Gagal menghubungkan ke Production.');
            } finally {
                connectBtn.disabled = false;
                connectBtn.innerHTML = '<i class="fas fa-sync-alt mr-1"></i> Muat Tabel';
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => renderTables(searchInput.value));
        }

        if (checkAllHeader) {
            checkAllHeader.addEventListener('change', () => {
                const visible = getVisibleTables(searchInput ? searchInput.value : '');
                visible.forEach((t) => {
                    if (checkAllHeader.checked) {
                        selectedTableNames.add(t.name);
                    } else {
                        selectedTableNames.delete(t.name);
                    }
                });
                renderTables(searchInput ? searchInput.value : '');
            });
        }

        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', () => {
                prodTables.forEach((t) => selectedTableNames.add(t.name));
                renderTables(searchInput ? searchInput.value : '');
            });
        }

        const moduleTableMatchers = {
            inventaris: ['inventaris', 'mst_sekolah', 'mst_paket', 'mst_ruangan'],
            atk: ['mst_atk_', 'trn_atk_'],
            kontrak: ['trn_kontrak_', 'mst_simak_', 'trn_bast', 'trn_surket_', 'trn_konsultan_', 'trn_syarat_', 'trn_rab_', 'mst_paket'],
            perjadin: ['disposisi_perjalanan_dinas', 'nota_dinas_perjalanan_dinas', 'laporan_perjalanan_dinas', 'surat_cuti', 'lupa_absen', 'kop_surat', 'mst_biaya_', 'mst_dasar_spt', 'mst_mata_anggaran', 'mst_transportasi', 'mst_pegawai', 'mst_tanggal_merah'],
            laporan: ['laporan_harian_', 'laporan_lapangan_', 'laporan_mingguan_', 'laporan_rekapitulasi_', 'laporan_sekolah', 'trn_survey_sekolah', 'kegiatan_lapangan'],
            swakelola: ['trn_swakelola_'],
            kompu: ['trn_kompu_', 'cfg_kompu_', 'kegiatan_lapangan'],
            wilayah: ['mst_provinsi', 'mst_kabupaten', 'mst_kecamatan', 'mst_kelurahan', 'mst_kontur_geojson', 'mst_map_type', 'mst_jabatan', 'tb_struktur_organisasi'],
            sistem: ['users', 'auth_accounts', 'user_tokens', 'access_roles', 'menu_lv', 'menu_akses', 'app_settings', 'migrations', 'audit_histories', 'login_histories'],
            publik: ['home_', 'articles', 'events', 'gateball_matches'],
        };

        if (selectModuleBtn && moduleSelect) {
            selectModuleBtn.addEventListener('click', () => {
                const modKey = moduleSelect.value;
                if (!modKey || !moduleTableMatchers[modKey]) return;
                const patterns = moduleTableMatchers[modKey];
                prodTables.forEach((t) => {
                    const name = t.name.toLowerCase();
                    if (patterns.some((p) => name.includes(p))) {
                        selectedTableNames.add(t.name);
                    }
                });
                renderTables(searchInput ? searchInput.value : '');
            });
        }

        if (deselectAllBtn) {
            deselectAllBtn.addEventListener('click', () => {
                selectedTableNames.clear();
                renderTables(searchInput ? searchInput.value : '');
            });
        }

        startBtn.addEventListener('click', async () => {
            const selected = Array.from(selectedTableNames);
            if (!selected.length) return;

            const mode = document.getElementById('syncProdMode').value;
            isSyncing = true;
            startBtn.disabled = true;
            connectBtn.disabled = true;
            cancelBtn.disabled = true;
            closeBtn.disabled = true;
            progressSection.classList.remove('d-none');
            resultAlert.className = 'alert d-none';

            let totalRowsSynced = 0;
            try {
                for (let i = 0; i < selected.length; i++) {
                    const table = selected[i];
                    let offset = 0;
                    let done = false;

                    while (!done) {
                        const overallPct = Math.round(((i) / selected.length) * 100);
                        progressBar.style.width = Math.max(5, overallPct) + '%';
                        progressPct.textContent = overallPct + '%';
                        progressLabel.textContent = `Menarik tabel (${i + 1}/${selected.length}): ${table} (offset ${offset})...`;

                        const res = await postForm(pullBatchUrl, {
                            table,
                            offset,
                            limit: 500,
                            mode,
                        });
                        totalRowsSynced += Number(res.inserted || 0);
                        offset = Number(res.next_offset || 0);
                        done = Boolean(res.done);
                    }
                }

                progressBar.style.width = '100%';
                progressBar.classList.remove('bg-warning', 'text-dark', 'progress-bar-animated');
                progressBar.classList.add('bg-success', 'text-white');
                progressPct.textContent = '100%';
                progressLabel.textContent = 'Sinkronisasi selesai!';
                resultAlert.className = 'alert alert-success py-2 px-3 small mt-2 mb-0';
                resultAlert.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Berhasil menarik <strong>${selected.length}</strong> tabel (${totalRowsSynced.toLocaleString('id-ID')} baris data) ke database lokal.`;
                await postForm(disconnectUrl, {}).catch(() => {});
            } catch (err) {
                progressBar.classList.remove('bg-warning', 'text-dark', 'progress-bar-animated');
                progressBar.classList.add('bg-danger', 'text-white');
                progressLabel.textContent = 'Sinkronisasi terhenti.';
                resultAlert.className = 'alert alert-danger py-2 px-3 small mt-2 mb-0';
                resultAlert.textContent = err.message || 'Gagal melakukan sinkronisasi.';
            } finally {
                isSyncing = false;
                connectBtn.disabled = false;
                cancelBtn.disabled = false;
                closeBtn.disabled = false;
                updateSelectedCount();
            }
        });
    });
})();
</script>
<?php endif; ?>
