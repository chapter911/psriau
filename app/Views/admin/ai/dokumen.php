<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<input type="hidden" id="ai_csrf_token" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">

<div class="row">
    <div class="col-lg-5">
        <div class="card card-outline card-danger shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-file-shield text-danger mr-2"></i>Analisis Dokumen
                    <span class="badge badge-danger ml-1" style="font-size: 0.68rem;">Super Admin</span>
                </h3>
                <button type="button" class="btn btn-xs btn-outline-primary ml-auto" data-toggle="modal" data-target="#geminiSettingsModal">
                    <i class="fas fa-cog mr-1"></i> Pengaturan AI
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($isConfigured)): ?>
                    <div class="alert alert-warning small py-2 px-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Gemini API Key belum dikonfigurasi. Klik <strong>Pengaturan AI</strong> di atas.
                    </div>
                <?php endif; ?>

                <form id="aiDocForm" enctype="multipart/form-data" data-skip-confirm="1">
                    <div class="form-group">
                        <label for="documentFile" class="font-weight-bold small">Unggah Dokumen / Gambar (Maks. 15 MB)</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="documentFile" name="document_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.csv,.json,.md" required>
                            <label class="custom-file-label" for="documentFile" id="documentFileLabel">Pilih file PDF, Gambar, TXT, CSV...</label>
                        </div>
                        <small class="text-muted">File diproses secara aman dan otomatis dihapus dari server segera setelah analisis selesai.</small>
                    </div>

                    <div class="form-group">
                        <label for="analysisMode" class="font-weight-bold small">Mode Analisis</label>
                        <select id="analysisMode" name="analysis_mode" class="form-control">
                            <option value="ringkasan">Ringkasan &amp; Poin Penting Dokumen</option>
                            <option value="spj_nota">Ekstraksi Data Kuitansi / Nota / SPJ</option>
                            <option value="kelengkapan">Cek Kelengkapan Dokumen Kontrak / SIMAK / Swakelola</option>
                            <option value="kustom">Analisis Sesuai Instruksi Kustom</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="customPrompt" class="font-weight-bold small">Instruksi Tambahan (Opsional)</label>
                        <textarea id="customPrompt" name="custom_prompt" class="form-control" rows="4" placeholder="Contoh: Periksa apakah ada ketidaksesuaian tanggal, nomor kontrak, atau nilai total pada dokumen ini."></textarea>
                    </div>

                    <button type="submit" class="btn btn-danger btn-block font-weight-bold" id="btnAnalyzeDoc" <?= empty($isConfigured) ? 'disabled' : ''; ?>>
                        <i class="fas fa-magnifying-glass-chart mr-1"></i> Analisis Dokumen dengan Gemini
                    </button>
                </form>
            </div>
        </div>

        <?php if (! empty($recentLogs)): ?>
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold small text-uppercase text-muted mb-0">
                    <i class="fas fa-history mr-1"></i> Riwayat Analisis Terakhir
                </h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush small">
                    <?php foreach ($recentLogs as $log): ?>
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong class="text-truncate" style="max-width: 75%;"><?= esc((string) ($log['prompt_preview'] ?? '-')); ?></strong>
                                <span class="badge badge-<?= ($log['status'] ?? '') === 'success' ? 'success' : 'danger'; ?>">
                                    <?= esc((string) ($log['status'] ?? '-')); ?>
                                </span>
                            </div>
                            <div class="text-muted" style="font-size: 0.72rem;">
                                <?= esc((string) ($log['created_at'] ?? '')); ?> • <?= esc((string) ($log['model'] ?? '')); ?>
                                <?php if (! empty($log['total_tokens'])): ?>
                                    • <?= number_format((int) $log['total_tokens']); ?> token
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card card-outline card-dark shadow-sm h-100">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-file-lines mr-2"></i>Hasil Analisis Dokumen
                </h3>
                <div class="ml-auto d-flex" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary" id="btnCopyDocResult" disabled>
                        <i class="fas fa-copy mr-1"></i> Salin
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-success" id="btnDownloadDocResult" disabled>
                        <i class="fas fa-download mr-1"></i> Unduh .TXT
                    </button>
                </div>
            </div>
            <div class="card-body d-flex flex-column">
                <div id="docStatusAlert" class="alert d-none py-2 px-3 small"></div>
                <textarea id="docOutput" class="form-control flex-grow-1" rows="20" readonly placeholder="Unggah dokumen PDF/gambar/teks di sebelah kiri lalu klik Analisis Dokumen. Hasil ekstraksi, ringkasan, atau temuan kelengkapan akan ditampilkan di sini..."></textarea>
                <div class="mt-2 small text-muted d-flex justify-content-between">
                    <span id="docMetaInfo">Model aktif: <?= esc($currentModel); ?></span>
                    <span id="docFileNameInfo"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/ai/_settings_modal'); ?>

<script>
(function () {
    const fileInput = document.getElementById('documentFile');
    const fileLabel = document.getElementById('documentFileLabel');
    const form = document.getElementById('aiDocForm');
    const btnAnalyze = document.getElementById('btnAnalyzeDoc');
    const statusEl = document.getElementById('docStatusAlert');
    const outputEl = document.getElementById('docOutput');
    const metaEl = document.getElementById('docMetaInfo');
    const fileInfoEl = document.getElementById('docFileNameInfo');
    const btnCopy = document.getElementById('btnCopyDocResult');
    const btnDownload = document.getElementById('btnDownloadDocResult');

    let lastAnalyzedFilename = 'analisis-dokumen';

    function setStatus(type, msg) {
        if (!statusEl) return;
        statusEl.className = 'alert py-2 px-3 small alert-' + type;
        statusEl.textContent = msg;
    }

    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            const f = fileInput.files && fileInput.files[0];
            fileLabel.textContent = f ? (f.name + ' (' + (f.size / 1024 / 1024).toFixed(2) + ' MB)') : 'Pilih file PDF, Gambar, TXT, CSV...';
        });
    }

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const f = fileInput && fileInput.files && fileInput.files[0];
            if (!f) {
                setStatus('warning', 'Silakan pilih file dokumen terlebih dahulu.');
                return;
            }
            if (f.size > 15 * 1024 * 1024) {
                setStatus('danger', 'Ukuran file melebihi batas maksimal 15 MB.');
                return;
            }

            btnAnalyze.disabled = true;
            setStatus('info', 'Mengunggah dan menganalisis dokumen "' + f.name + '" dengan Gemini... Mohon tunggu.');

            const csrfEl = document.getElementById('ai_csrf_token');
            const fd = new FormData();
            if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
            fd.append('document_file', f);
            fd.append('analysis_mode', document.getElementById('analysisMode')?.value || 'ringkasan');
            fd.append('custom_prompt', document.getElementById('customPrompt')?.value || '');

            try {
                const res = await fetch('<?= site_url('/admin/ai/dokumen/analyze'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd,
                });
                const data = await res.json();
                if (csrfEl && data.csrfHash) csrfEl.value = data.csrfHash;

                if (res.ok && data.status === 'ok') {
                    outputEl.value = data.output || '';
                    lastAnalyzedFilename = (data.filename || 'dokumen').replace(/\.[^.]+$/, '');
                    const tok = data.total_tokens ? (' • ' + data.total_tokens + ' token') : '';
                    if (metaEl) metaEl.textContent = 'Model: ' + (data.model || '') + tok;
                    if (fileInfoEl) fileInfoEl.textContent = 'File: ' + (data.filename || f.name);
                    if (btnCopy) btnCopy.disabled = false;
                    if (btnDownload) btnDownload.disabled = false;
                    setStatus('success', 'Analisis dokumen selesai.');
                } else {
                    setStatus('danger', data.message || 'Gagal menganalisis dokumen.');
                }
            } catch (err) {
                setStatus('danger', 'Gagal terhubung ke server atau waktu tunggu habis.');
            } finally {
                btnAnalyze.disabled = false;
            }
        });
    }

    if (btnCopy) {
        btnCopy.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(outputEl.value || '');
                setStatus('success', 'Hasil analisis berhasil disalin ke clipboard.');
            } catch (e) {
                outputEl.select();
                document.execCommand('copy');
                setStatus('success', 'Hasil analisis berhasil disalin.');
            }
        });
    }

    if (btnDownload) {
        btnDownload.addEventListener('click', function () {
            const blob = new Blob([outputEl.value || ''], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'hasil-analisis-' + lastAnalyzedFilename + '.txt';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });
    }
})();
</script>
<?= $this->endSection(); ?>
