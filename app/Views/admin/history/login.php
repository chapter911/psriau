<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<?php
$rows = $rows ?? [];
$stats = $stats ?? ['total' => 0, 'success' => 0, 'failed' => 0, 'today' => 0];
$tableReady = (bool) ($table_ready ?? false);
$ipRulesReady = (bool) ($ip_rules_ready ?? false);
$ipRules = is_array($ip_rules ?? null) ? $ip_rules : [];
$ipStatusMap = is_array($ip_status_map ?? null) ? $ip_status_map : [];
$currentAdminIp = (string) ($current_admin_ip ?? '');
$filters = is_array($filters ?? null) ? $filters : [
    'status' => '',
    'username' => '',
    'date_from' => '',
    'date_to' => '',
];

$reasonLabel = static function (?string $reason): string {
    $normalized = strtolower(trim((string) $reason));
    return match ($normalized) {
        'validation_failed' => 'Input login tidak lengkap',
        'invalid_credentials' => 'Kredensial tidak valid',
        'invalid_characters' => 'Karakter spesial tidak diizinkan',
        'captcha_failed' => 'Verifikasi CAPTCHA gagal',
        'blocked_ip' => 'IP Diblokir',
        'inactive_account' => 'Akun nonaktif',
        'no_web_access' => 'Tidak memiliki akses Web',
        'no_mobile_access' => 'Tidak memiliki akses Mobile',
        'rate_limited' => 'Terlalu banyak percobaan (Rate Limit)',
        '', '-' => '-',
        default => ucwords(str_replace(['_', '-'], ' ', $normalized)),
    };
};

$formatAttemptedAt = static function (string $value): array {
    $trimmed = trim($value);
    if ($trimmed === '') {
        return [
            'full' => '-',
            'date' => '-',
            'time' => '-',
        ];
    }

    try {
        $dateTime = new DateTimeImmutable($trimmed);
        $datePart = $dateTime->format('Y-m-d');
        return [
            'full' => tanggal_indonesia($datePart) . ' ' . $dateTime->format('H:i:s'),
            'date' => tanggal_indonesia($datePart),
            'time' => $dateTime->format('H:i:s'),
        ];
    } catch (Throwable $exception) {
        return [
            'full' => $trimmed,
            'date' => $trimmed,
            'time' => $trimmed,
        ];
    }
};
?>
<div class="row mb-3">
    <div class="col-12 col-md-6 col-xl-3 mb-2">
        <div class="small-box bg-info mb-0">
            <div class="inner">
                <h3><?= esc((string) ($stats['total'] ?? 0)); ?></h3>
                <p>Total Attempt</p>
            </div>
            <div class="icon"><i class="fas fa-fingerprint"></i></div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3 mb-2">
        <div class="small-box bg-success mb-0">
            <div class="inner">
                <h3><?= esc((string) ($stats['success'] ?? 0)); ?></h3>
                <p>Login Berhasil</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3 mb-2">
        <div class="small-box bg-danger mb-0">
            <div class="inner">
                <h3><?= esc((string) ($stats['failed'] ?? 0)); ?></h3>
                <p>Login Gagal</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3 mb-2">
        <div class="small-box bg-primary mb-0">
            <div class="inner">
                <h3><?= esc((string) ($stats['today'] ?? 0)); ?></h3>
                <p>Hari Ini</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">History Login</h3>
        <small class="text-muted">Mencatat detail login sukses dan gagal.</small>
    </div>
    <div class="card-body">
        <?php if (! $tableReady): ?>
            <div class="alert alert-warning mb-0">Tabel login history belum tersedia. Jalankan migration terlebih dahulu.</div>
        <?php else: ?>
            <form method="get" action="<?= site_url('admin/history/login'); ?>" class="mb-3">
                <div class="form-row align-items-end">
                    <div class="form-group col-12 col-md-2">
                        <label for="filter_status">Status</label>
                        <select class="form-control" id="filter_status" name="status">
                            <option value="" <?= ($filters['status'] ?? '') === '' ? 'selected' : ''; ?>>Semua</option>
                            <option value="success" <?= ($filters['status'] ?? '') === 'success' ? 'selected' : ''; ?>>Sukses</option>
                            <option value="failed" <?= ($filters['status'] ?? '') === 'failed' ? 'selected' : ''; ?>>Gagal</option>
                        </select>
                    </div>
                    <div class="form-group col-12 col-md-4">
                        <label for="filter_username">Username/Nama</label>
                        <input type="text" class="form-control" id="filter_username" name="username" value="<?= esc((string) ($filters['username'] ?? '')); ?>" placeholder="Cari username atau nama">
                    </div>
                    <div class="form-group col-12 col-md-2">
                        <label for="filter_date_from">Dari Tanggal</label>
                        <input type="date" class="form-control" id="filter_date_from" name="date_from" value="<?= esc((string) ($filters['date_from'] ?? '')); ?>">
                    </div>
                    <div class="form-group col-12 col-md-2">
                        <label for="filter_date_to">Sampai Tanggal</label>
                        <input type="date" class="form-control" id="filter_date_to" name="date_to" value="<?= esc((string) ($filters['date_to'] ?? '')); ?>">
                    </div>
                    <div class="form-group col-12 col-md-2 d-flex">
                        <button type="submit" class="btn btn-primary mr-2 flex-fill">Filter</button>
                        <a href="<?= site_url('admin/history/login'); ?>" class="btn btn-outline-secondary flex-fill">Reset</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped w-100 js-datatable" id="tableLoginHistory" data-order='[[0,"desc"]]'>
                    <thead>
                        <tr>
                            <th style="width:170px;">Waktu</th>
                            <th style="width:100px;" class="text-center">Status</th>
                            <th style="width:140px;">Username Input</th>
                            <th style="width:140px;">Akun Terhubung</th>
                            <th style="width:130px;">Role</th>
                            <th style="width:140px;">IP Address</th>
                            <th style="width:170px;">Alasan Gagal</th>
                            <th style="width:160px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            $isSuccess = (int) ($row['is_success'] ?? 0) === 1;
                            $badgeClass = $isSuccess ? 'badge badge-success' : 'badge badge-danger';
                            $badgeText = $isSuccess ? 'Sukses' : 'Gagal';
                            $attemptedAtRaw = (string) ($row['attempted_at'] ?? '');
                            $attemptedAtDisplay = $formatAttemptedAt($attemptedAtRaw);
                            $rowIp = trim((string) ($row['ip_address'] ?? ''));
                            $ipRule = $rowIp !== '' ? ($ipStatusMap[$rowIp] ?? null) : null;
                            $isValidIp = $rowIp !== '' && filter_var($rowIp, FILTER_VALIDATE_IP) !== false;
                            $isSelfIp = $rowIp !== '' && $rowIp === $currentAdminIp;

                            $detail = [
                                'attempted_at' => $attemptedAtRaw,
                                'username_input' => (string) ($row['username_input'] ?? ''),
                                'user_id' => (string) ($row['user_id'] ?? ''),
                                'full_name' => (string) ($row['full_name'] ?? ''),
                                'role' => (string) ($row['role'] ?? ''),
                                'account_active' => (string) ($row['account_active'] ?? ''),
                                'ip_address' => $rowIp,
                                'user_agent' => (string) ($row['user_agent'] ?? ''),
                                'http_method' => (string) ($row['http_method'] ?? ''),
                                'request_path' => (string) ($row['request_path'] ?? ''),
                                'referer' => (string) ($row['referer'] ?? ''),
                                'session_id' => (string) ($row['session_id'] ?? ''),
                                'failure_reason' => (string) ($row['failure_reason'] ?? ''),
                                'request_payload' => json_decode((string) ($row['request_payload_json'] ?? ''), true),
                                'server_context' => json_decode((string) ($row['server_context_json'] ?? ''), true),
                            ];
                            ?>
                            <tr>
                                <td data-order="<?= esc($attemptedAtRaw, 'attr'); ?>">
                                    <div class="d-none d-md-block text-nowrap"><?= esc($attemptedAtDisplay['full']); ?></div>
                                    <div class="d-md-none">
                                        <div><?= esc($attemptedAtDisplay['date']); ?></div>
                                        <small class="text-muted"><?= esc($attemptedAtDisplay['time']); ?></small>
                                    </div>
                                </td>
                                <td class="text-center"><span class="<?= $badgeClass; ?>"><?= esc($badgeText); ?></span></td>
                                <td><?= esc((string) ($row['username_input'] ?? '-')); ?></td>
                                <td><?= esc((string) ($row['full_name'] ?? '-')); ?></td>
                                <td><?= esc((string) ($row['role'] ?? '-')); ?></td>
                                <td>
                                    <span><?= esc($rowIp !== '' ? $rowIp : '-'); ?></span>
                                    <?php if (is_array($ipRule)): ?>
                                        <?php if (($ipRule['rule_type'] ?? '') === 'block'): ?>
                                            <span class="badge badge-danger ml-1">Diblokir</span>
                                        <?php elseif (($ipRule['rule_type'] ?? '') === 'whitelist'): ?>
                                            <span class="badge badge-success ml-1">Whitelist</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($reasonLabel((string) ($row['failure_reason'] ?? ''))); ?></td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-info js-open-login-detail" data-detail="<?= esc(json_encode($detail, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 'attr'); ?>">Lihat</button>
                                    <?php if ($ipRulesReady && $isValidIp && ! $isSelfIp): ?>
                                        <?php if (is_array($ipRule) && ($ipRule['rule_type'] ?? '') === 'block'): ?>
                                            <form method="post" action="<?= site_url('admin/history/login/ip-remove'); ?>" class="d-inline">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="rule_id" value="<?= esc((string) ($ipRule['id'] ?? ''), 'attr'); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Buka Blokir IP">Unblock</button>
                                            </form>
                                        <?php elseif (is_array($ipRule) && ($ipRule['rule_type'] ?? '') === 'whitelist'): ?>
                                            <form method="post" action="<?= site_url('admin/history/login/ip-remove'); ?>" class="d-inline">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="rule_id" value="<?= esc((string) ($ipRule['id'] ?? ''), 'attr'); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Hapus dari Whitelist">Hapus WL</button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-danger js-open-block-ip" data-ip="<?= esc($rowIp, 'attr'); ?>" title="Blokir IP ini">Blokir</button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0"><i class="fas fa-shield-alt mr-1"></i> Manajemen Blokir &amp; Whitelist IP</h3>
        <small class="text-muted">IP Anda saat ini: <code><?= esc($currentAdminIp !== '' ? $currentAdminIp : '-'); ?></code></small>
    </div>
    <div class="card-body">
        <?php if (! $ipRulesReady): ?>
            <div class="alert alert-warning mb-0">Tabel <code>ip_access_rules</code> belum tersedia. Jalankan migration terlebih dahulu.</div>
        <?php else: ?>
            <div class="row mb-3">
                <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                    <form method="post" action="<?= site_url('admin/history/login/ip-block'); ?>" class="border rounded p-3 bg-light h-100">
                        <?= csrf_field(); ?>
                        <h6 class="font-weight-bold text-danger mb-2"><i class="fas fa-ban mr-1"></i> Blokir IP Manual</h6>
                        <div class="form-row">
                            <div class="form-group col-md-5 mb-2">
                                <label class="small mb-1">IP Address</label>
                                <input type="text" name="ip_address" class="form-control form-control-sm" placeholder="cth: 195.201.109.82" required>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small mb-1">Durasi</label>
                                <select name="duration" class="form-control form-control-sm">
                                    <option value="permanent">Permanen</option>
                                    <option value="24h">24 Jam</option>
                                    <option value="7d">7 Hari</option>
                                    <option value="1h">1 Jam</option>
                                </select>
                            </div>
                            <div class="form-group col-md-3 mb-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-sm btn-danger btn-block">Blokir</button>
                            </div>
                        </div>
                        <input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan blokir (opsional)">
                    </form>
                </div>
                <div class="col-12 col-lg-6">
                    <form method="post" action="<?= site_url('admin/history/login/ip-whitelist'); ?>" class="border rounded p-3 bg-light h-100">
                        <?= csrf_field(); ?>
                        <h6 class="font-weight-bold text-success mb-2"><i class="fas fa-check-circle mr-1"></i> Tambah Whitelist IP (Bebas Rate Limit)</h6>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-2">
                                <label class="small mb-1">IP Address Kantor / Terpercaya</label>
                                <input type="text" name="ip_address" class="form-control form-control-sm" placeholder="cth: <?= esc($currentAdminIp !== '' ? $currentAdminIp : '103.x.x.x', 'attr'); ?>" required>
                            </div>
                            <div class="form-group col-md-4 mb-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-sm btn-success btn-block">Whitelist</button>
                            </div>
                        </div>
                        <input type="text" name="reason" class="form-control form-control-sm" placeholder="Keterangan (misal: IP Wi-Fi Kantor)">
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>IP Address</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Sumber</th>
                            <th>Alasan</th>
                            <th>Batas Waktu</th>
                            <th class="text-center">Hit Diblokir</th>
                            <th>Oleh</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ipRules === []): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">Belum ada IP yang diblokir atau masuk whitelist.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ipRules as $rule): ?>
                                <?php
                                $isBlock = ($rule['rule_type'] ?? '') === 'block';
                                $expRaw = (string) ($rule['expires_at'] ?? '');
                                $expText = $expRaw !== '' ? date('d/m/Y H:i', strtotime($expRaw)) : 'Permanen';
                                ?>
                                <tr>
                                    <td><code><?= esc((string) ($rule['ip_address'] ?? '-')); ?></code></td>
                                    <td class="text-center">
                                        <span class="badge <?= $isBlock ? 'badge-danger' : 'badge-success'; ?>">
                                            <?= $isBlock ? 'Blokir' : 'Whitelist'; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-secondary"><?= ($rule['source'] ?? 'manual') === 'auto' ? 'Otomatis' : 'Manual'; ?></span>
                                    </td>
                                    <td><?= esc((string) ($rule['reason'] ?? '-')); ?></td>
                                    <td><?= esc($isBlock ? $expText : '-'); ?></td>
                                    <td class="text-center"><?= esc((string) ($rule['blocked_hits'] ?? 0)); ?></td>
                                    <td><?= esc((string) ($rule['created_by_name'] ?? '-')); ?></td>
                                    <td class="text-center">
                                        <form method="post" action="<?= site_url('admin/history/login/ip-remove'); ?>" class="d-inline" onsubmit="return confirm('Hapus aturan untuk IP ini?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="rule_id" value="<?= esc((string) ($rule['id'] ?? ''), 'attr'); ?>">
                                            <button type="submit" class="btn btn-xs btn-outline-danger">
                                                <?= $isBlock ? 'Unblock' : 'Hapus'; ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($tableReady): ?>
<div class="modal fade" id="modalLoginDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Login</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <pre id="loginDetailBody" class="mb-0" style="white-space: pre-wrap;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBlockIp" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="post" action="<?= site_url('admin/history/login/ip-block'); ?>" class="modal-content">
            <?= csrf_field(); ?>
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-ban mr-1"></i> Blokir IP Address</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>IP Address</label>
                    <input type="text" name="ip_address" id="blockIpAddressInput" class="form-control" readonly required>
                </div>
                <div class="form-group">
                    <label>Durasi Blokir</label>
                    <select name="duration" class="form-control">
                        <option value="permanent">Permanen (sampai di-unblock admin)</option>
                        <option value="7d">7 Hari</option>
                        <option value="24h">24 Jam</option>
                        <option value="1h">1 Jam</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>Alasan (opsional)</label>
                    <input type="text" name="reason" class="form-control" value="Aktivitas brute-force / mencurigakan" placeholder="Masukkan alasan blokir">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Blokir IP</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('pageScripts'); ?>
<?php if ($tableReady): ?>
<script>
(() => {
    document.addEventListener('click', (event) => {
        const detailBtn = event.target.closest('.js-open-login-detail');
        if (detailBtn) {
            let detail = {};
            try {
                detail = JSON.parse(detailBtn.getAttribute('data-detail') || '{}');
            } catch (error) {
                detail = {};
            }

            const pretty = JSON.stringify(detail, null, 2) || '-';
            const target = document.getElementById('loginDetailBody');
            if (target) {
                target.textContent = pretty;
            }

            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
                window.jQuery('#modalLoginDetail').modal('show');
            }
            return;
        }

        const blockBtn = event.target.closest('.js-open-block-ip');
        if (blockBtn) {
            const ip = blockBtn.getAttribute('data-ip') || '';
            const ipInput = document.getElementById('blockIpAddressInput');
            if (ipInput) {
                ipInput.value = ip;
            }
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
                window.jQuery('#modalBlockIp').modal('show');
            }
        }
    });
})();
</script>
<?php endif; ?>
<?= $this->endSection(); ?>
