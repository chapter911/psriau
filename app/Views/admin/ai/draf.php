<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<input type="hidden" id="ai_csrf_token" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">

<div class="row">
    <div class="col-lg-5">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-pen-nib text-primary mr-2"></i>Pembuat Draf &amp; Ringkasan
                </h3>
                <?php if (! empty($isSuperAdmin)): ?>
                    <button type="button" class="btn btn-xs btn-outline-primary ml-auto" data-toggle="modal" data-target="#geminiSettingsModal">
                        <i class="fas fa-cog mr-1"></i> Pengaturan AI
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($isConfigured)): ?>
                    <div class="alert alert-warning small py-2 px-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Gemini API Key belum dikonfigurasi.
                    </div>
                <?php endif; ?>

                <form id="aiDraftForm" data-skip-confirm="1">
                    <div class="form-group">
                        <label for="draftTemplate" class="font-weight-bold small">Jenis Draf / Ringkasan</label>
                        <select id="draftTemplate" class="form-control">
                            <option value="laporan_perjadin">Draf Laporan Pelaksanaan Perjalanan Dinas</option>
                            <option value="nota_dinas">Draf Nota Dinas / Surat Resmi</option>
                            <option value="berita_kompu">Draf Berita Website Publik &amp; Caption KOMPU</option>
                            <option value="ringkasan_laporan">Ringkasan Eksekutif Laporan Harian / Mingguan</option>
                            <option value="perbaikan_bahasa">Perbaikan Bahasa Dinas (EYD &amp; Tata Naskah)</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="draftTone" class="font-weight-bold small">Gaya Bahasa</label>
                            <select id="draftTone" class="form-control form-control-sm">
                                <option value="resmi">Resmi Kedinasan</option>
                                <option value="eksekutif">Ringkas Eksekutif</option>
                                <option value="komunikatif">Komunikatif Publik</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="draftLength" class="font-weight-bold small">Panjang Hasil</label>
                            <select id="draftLength" class="form-control form-control-sm">
                                <option value="singkat">Singkat (150–250 kata)</option>
                                <option value="sedang" selected>Sedang (300–500 kata)</option>
                                <option value="lengkap">Lengkap (600–900 kata)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="draftNotes" class="font-weight-bold small">Poin / Catatan / Teks Sumber</label>
                        <textarea id="draftNotes" class="form-control" rows="10" placeholder="Contoh:&#10;- Kegiatan: Monitoring rehabilitasi SDN 012 Kampar&#10;- Tanggal: 10 Desember 2026&#10;- Tim: Budi, Siti&#10;- Hasil: Progres fisik 78%, pekerjaan atap selesai, tinggal finishing cat dan mobiler&#10;- Kendala: Hujan deras 2 hari terakhir&#10;- Tindak lanjut: Percepatan lembur pengecatan"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block font-weight-bold" id="btnGenerateDraft" <?= empty($isConfigured) ? 'disabled' : ''; ?>>
                        <i class="fas fa-magic mr-1"></i> Buat Draf / Ringkasan dengan Gemini
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-outline card-info shadow-sm h-100">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-file-alt text-info mr-2"></i>Hasil Draf / Ringkasan
                </h3>
                <div class="ml-auto d-flex" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary" id="btnCopyDraft" disabled>
                        <i class="fas fa-copy mr-1"></i> Salin
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-success" id="btnDownloadTxt" disabled>
                        <i class="fas fa-download mr-1"></i> Unduh .TXT
                    </button>
                </div>
            </div>
            <div class="card-body d-flex flex-column">
                <div id="draftStatusAlert" class="alert d-none py-2 px-3 small"></div>
                <textarea id="draftOutput" class="form-control flex-grow-1" rows="17" placeholder="Hasil draf atau ringkasan otomatis dari Gemini akan muncul di sini dan dapat langsung Anda sunting sebelum disalin atau diunduh..."></textarea>
                <div class="mt-2 small text-muted d-flex justify-content-between">
                    <span id="draftMetaInfo">Model aktif: <?= esc($currentModel); ?></span>
                    <span id="draftWordCount">0 kata</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/ai/_settings_modal'); ?>

<script>
(function () {
    const form = document.getElementById('aiDraftForm');
    const btnGen = document.getElementById('btnGenerateDraft');
    const outputEl = document.getElementById('draftOutput');
    const statusEl = document.getElementById('draftStatusAlert');
    const metaEl = document.getElementById('draftMetaInfo');
    const wordCountEl = document.getElementById('draftWordCount');
    const btnCopy = document.getElementById('btnCopyDraft');
    const btnDownload = document.getElementById('btnDownloadTxt');

    function setStatus(type, msg) {
        if (!statusEl) return;
        if (!msg) {
            statusEl.className = 'alert d-none py-2 px-3 small';
            statusEl.textContent = '';
            return;
        }
        statusEl.className = 'alert py-2 px-3 small alert-' + type;
        statusEl.textContent = msg;
    }

    function updateWordCount() {
        const text = (outputEl.value || '').trim();
        const words = text ? text.split(/\s+/).length : 0;
        if (wordCountEl) wordCountEl.textContent = words + ' kata';
        const hasText = text.length > 0;
        if (btnCopy) btnCopy.disabled = !hasText;
        if (btnDownload) btnDownload.disabled = !hasText;
    }

    if (outputEl) {
        outputEl.addEventListener('input', updateWordCount);
    }

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const notes = (document.getElementById('draftNotes')?.value || '').trim();
            if (!notes) {
                setStatus('warning', 'Mohon isi poin atau catatan sumber terlebih dahulu.');
                return;
            }

            btnGen.disabled = true;
            setStatus('info', 'Gemini sedang menyusun draf / ringkasan...');

            const csrfEl = document.getElementById('ai_csrf_token');
            const fd = new URLSearchParams();
            if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
            fd.append('template', document.getElementById('draftTemplate')?.value || '');
            fd.append('tone', document.getElementById('draftTone')?.value || '');
            fd.append('length', document.getElementById('draftLength')?.value || '');
            fd.append('notes', notes);

            try {
                const res = await fetch('<?= site_url('/admin/ai/draf/generate'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                if (csrfEl && data.csrfHash) csrfEl.value = data.csrfHash;

                if (res.ok && data.status === 'ok') {
                    outputEl.value = data.output || '';
                    updateWordCount();
                    const tok = data.total_tokens ? (' • ' + data.total_tokens + ' token') : '';
                    if (metaEl) metaEl.textContent = 'Model: ' + (data.model || '') + tok;
                    setStatus('success', 'Draf berhasil dibuat. Anda dapat langsung menyunting, menyalin, atau mengunduhnya.');
                } else {
                    setStatus('danger', data.message || 'Gagal membuat draf.');
                }
            } catch (err) {
                setStatus('danger', 'Gagal terhubung ke server. Silakan coba lagi.');
            } finally {
                btnGen.disabled = false;
            }
        });
    }

    if (btnCopy) {
        btnCopy.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(outputEl.value || '');
                setStatus('success', 'Teks draf berhasil disalin ke clipboard.');
            } catch (e) {
                outputEl.select();
                document.execCommand('copy');
                setStatus('success', 'Teks draf berhasil disalin.');
            }
        });
    }

    if (btnDownload) {
        btnDownload.addEventListener('click', function () {
            const tpl = document.getElementById('draftTemplate')?.value || 'draf';
            const blob = new Blob([outputEl.value || ''], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'gemini-' + tpl + '-' + new Date().toISOString().slice(0, 10) + '.txt';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });
    }
})();
</script>
<?= $this->endSection(); ?>
