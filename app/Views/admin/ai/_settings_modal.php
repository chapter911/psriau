<?php if (! empty($isSuperAdmin)): ?>
<div class="modal fade" id="geminiSettingsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title mb-0"><i class="fas fa-sliders-h mr-2"></i> Pengaturan Gemini AI</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="geminiSettingsFeedback" class="alert d-none py-2 px-3 small"></div>

                <div class="form-group">
                    <label for="geminiApiKeyInput" class="font-weight-bold">Gemini API Key</label>
                    <input type="password" id="geminiApiKeyInput" class="form-control" placeholder="<?= ! empty($maskedApiKey) ? 'Tersimpan: ' . esc($maskedApiKey) . ' (kosongkan jika tidak diubah)' : 'Masukkan API Key dari Google AI Studio (AIza...)'; ?>" autocomplete="off">
                    <small class="text-muted">Dapatkan API Key di <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener">Google AI Studio</a>. Disimpan aman di database server (atau <code>GEMINI_API_KEY</code> di <code>.env</code>).</small>
                </div>

                <div class="form-group mb-0">
                    <label for="geminiModelSelect" class="font-weight-bold">Model Gemini</label>
                    <select id="geminiModelSelect" class="form-control">
                        <?php foreach (($availableModels ?? []) as $modelId => $modelLabel): ?>
                            <option value="<?= esc($modelId); ?>" <?= ($currentModel ?? '') === $modelId ? 'selected' : ''; ?>>
                                <?= esc($modelLabel); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-info btn-sm" id="btnTestGeminiConn">
                    <i class="fas fa-plug mr-1"></i> Uji Koneksi
                </button>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary btn-sm" id="btnSaveGeminiSettings">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const feedback = document.getElementById('geminiSettingsFeedback');
    const apiKeyInput = document.getElementById('geminiApiKeyInput');
    const modelSelect = document.getElementById('geminiModelSelect');
    const btnTest = document.getElementById('btnTestGeminiConn');
    const btnSave = document.getElementById('btnSaveGeminiSettings');

    function showFeedback(type, msg) {
        if (!feedback) return;
        feedback.className = 'alert py-2 px-3 small alert-' + type;
        feedback.textContent = msg;
    }

    function getCsrf() {
        const el = document.getElementById('ai_csrf_token');
        return el ? { name: el.name, value: el.value } : null;
    }

    function updateCsrf(hash) {
        const el = document.getElementById('ai_csrf_token');
        if (el && hash) el.value = hash;
    }

    if (btnTest) {
        btnTest.addEventListener('click', async function () {
            btnTest.disabled = true;
            showFeedback('info', 'Menguji koneksi ke Gemini API...');
            const fd = new URLSearchParams();
            const csrf = getCsrf();
            if (csrf) fd.append(csrf.name, csrf.value);
            fd.append('gemini_api_key', apiKeyInput ? apiKeyInput.value.trim() : '');
            fd.append('gemini_model', modelSelect ? modelSelect.value : '');

            try {
                const res = await fetch('<?= site_url('/admin/ai/settings/test'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                updateCsrf(data.csrfHash);
                if (res.ok && data.status === 'ok') {
                    showFeedback('success', 'Berhasil (' + (data.model || '') + '): ' + (data.message || 'Koneksi OK'));
                } else {
                    showFeedback('danger', data.message || 'Uji koneksi gagal.');
                }
            } catch (err) {
                showFeedback('danger', 'Terjadi kesalahan jaringan saat menguji koneksi.');
            } finally {
                btnTest.disabled = false;
            }
        });
    }

    if (btnSave) {
        btnSave.addEventListener('click', async function () {
            btnSave.disabled = true;
            showFeedback('info', 'Menyimpan konfigurasi...');
            const fd = new URLSearchParams();
            const csrf = getCsrf();
            if (csrf) fd.append(csrf.name, csrf.value);
            fd.append('gemini_api_key', apiKeyInput ? apiKeyInput.value.trim() : '');
            fd.append('gemini_model', modelSelect ? modelSelect.value : '');

            try {
                const res = await fetch('<?= site_url('/admin/ai/settings/save'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                updateCsrf(data.csrfHash);
                if (res.ok && data.status === 'ok') {
                    showFeedback('success', data.message || 'Konfigurasi berhasil disimpan.');
                    if (apiKeyInput) {
                        apiKeyInput.value = '';
                        if (data.maskedApiKey) {
                            apiKeyInput.placeholder = 'Tersimpan: ' + data.maskedApiKey + ' (kosongkan jika tidak diubah)';
                        }
                    }
                    setTimeout(function () { window.location.reload(); }, 900);
                } else {
                    showFeedback('danger', data.message || 'Gagal menyimpan konfigurasi.');
                }
            } catch (err) {
                showFeedback('danger', 'Terjadi kesalahan jaringan saat menyimpan.');
            } finally {
                btnSave.disabled = false;
            }
        });
    }
})();
</script>
<?php endif; ?>
