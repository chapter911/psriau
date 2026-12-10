<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<input type="hidden" id="ai_csrf_token" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">

<style>
    .ai-chat-shell {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 230px);
        min-height: 460px;
    }
    .ai-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1rem 1.25rem;
        background: #f8fafc;
    }
    .ai-msg-row {
        display: flex;
        margin-bottom: 1rem;
    }
    .ai-msg-row.user {
        justify-content: flex-end;
    }
    .ai-msg-bubble {
        max-width: 82%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-size: 0.92rem;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .ai-msg-row.user .ai-msg-bubble {
        background: var(--app-primary, #0A66C2);
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .ai-msg-row.assistant .ai-msg-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .ai-msg-meta {
        font-size: 0.72rem;
        opacity: 0.7;
        margin-top: 0.35rem;
    }
    .ai-quick-chip {
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.8rem;
        color: #334155;
        transition: all 0.15s ease;
    }
    .ai-quick-chip:hover {
        border-color: var(--app-primary, #0A66C2);
        color: var(--app-primary, #0A66C2);
        background: #eff6ff;
    }
    .ai-mic-active {
        animation: aiPageMicPulse 1.1s infinite ease-in-out;
    }
    @keyframes aiPageMicPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.55); }
        50% { box-shadow: 0 0 0 8px rgba(220, 53, 69, 0); }
    }
</style>

<div class="row">
    <div class="col-lg-9">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <img src="<?= esc(media_url('assets/img/ai-avatar-pu.jpg')); ?>" alt="Asisten AI" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1.5px solid #bfdbfe;">
                    <h3 class="card-title font-weight-bold mb-0">
                        Asisten AI — Chat Data Satker
                    </h3>
                </div>
                <div class="ml-auto d-flex align-items-center" style="gap: 6px;">
                    <span class="badge badge-<?= ! empty($isConfigured) ? 'success' : 'warning'; ?> px-2 py-1">
                        <i class="fas fa-circle mr-1" style="font-size: 0.55rem;"></i>
                        <?= ! empty($isConfigured) ? esc($currentModel) : 'API Key Belum Diatur'; ?>
                    </span>
                    <button type="button" class="btn btn-xs btn-outline-secondary" id="btnResetChat" title="Mulai percakapan baru">
                        <i class="fas fa-rotate-right mr-1"></i> Reset Chat
                    </button>
                    <?php if (! empty($isSuperAdmin)): ?>
                        <button type="button" class="btn btn-xs btn-outline-primary" data-toggle="modal" data-target="#geminiSettingsModal">
                            <i class="fas fa-cog mr-1"></i> Pengaturan AI
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($isConfigured)): ?>
                <div class="alert alert-warning rounded-0 mb-0 py-2 px-3 small">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Gemini API Key belum dikonfigurasi.
                    <?php if (! empty($isSuperAdmin)): ?>
                        Klik <strong>Pengaturan AI</strong> di pojok kanan atas untuk memasukkan API Key dari Google AI Studio.
                    <?php else: ?>
                        Hubungi Super Administrator untuk mengaktifkan API Key Gemini.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="ai-chat-shell">
                <div class="ai-chat-messages" id="aiChatMessages">
                    <?php if (empty($chatHistory)): ?>
                        <div class="text-center text-muted py-4" id="aiEmptyState">
                            <img src="<?= esc(media_url('assets/img/ai-avatar-pu.jpg')); ?>" alt="Asisten AI SATKER PS-RIAU" class="mb-2 shadow-sm" style="width: 68px; height: 68px; border-radius: 50%; object-fit: cover; border: 3px solid #dbeafe;">
                            <p class="mb-1 font-weight-bold text-dark">Halo, <?= esc((string) session()->get('fullName')); ?>!</p>
                            <p class="small mb-3">Tanyakan ringkasan data Satker PPS Riau, statistik BMN, pegawai, paket pekerjaan, atau panduan penggunaan aplikasi.</p>
                            <div class="d-flex flex-wrap justify-content-center" style="gap: 8px;">
                                <button type="button" class="ai-quick-chip" data-prompt="Saya ingin membuat pengajuan Surat Lupa Absen.">Buat Surat Lupa Absen</button>
                                <button type="button" class="ai-quick-chip" data-prompt="Saya ingin membuat pengajuan Surat Cuti.">Buat Surat Cuti</button>
                                <button type="button" class="ai-quick-chip" data-prompt="Berikan ringkasan kondisi data Satker PPS Riau saat ini (sekolah, pegawai, paket, BMN, dan persuratan).">Ringkas Data Satker</button>
                                <button type="button" class="ai-quick-chip" data-prompt="Berapa komposisi pegawai aktif saat ini antara PNS, PPPK, dan Non-ASN?">Komposisi Pegawai</button>
                                <button type="button" class="ai-quick-chip" data-prompt="Jelaskan urutan langkah pengajuan Perjalanan Dinas dari awal sampai laporan pelaksanaan.">Alur Perjalanan Dinas</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($chatHistory as $msg): ?>
                            <div class="ai-msg-row <?= ($msg['role'] ?? '') === 'user' ? 'user' : 'assistant'; ?>">
                                <div class="ai-msg-bubble"><?= esc((string) ($msg['text'] ?? '')); ?><div class="ai-msg-meta"><?= esc((string) ($msg['time'] ?? '')); ?></div></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-white border-top">
                    <form id="aiChatForm" class="d-flex align-items-end" style="gap: 8px;" data-skip-confirm="1">
                        <textarea id="aiChatInput" class="form-control" rows="2" placeholder="Ketik pertanyaan Anda tentang data Satker... (Enter untuk kirim, Shift+Enter baris baru)" <?= empty($isConfigured) ? 'disabled' : ''; ?>></textarea>
                        <button type="button" class="btn btn-outline-secondary px-3" id="btnChatMic" style="height: 62px; touch-action: none; user-select: none; -webkit-user-select: none;" title="Tahan untuk berbicara (Bahasa Indonesia)" <?= empty($isConfigured) ? 'disabled' : ''; ?>>
                            <i class="fas fa-microphone"></i>
                        </button>
                        <button type="submit" class="btn btn-primary px-3" id="btnSendChat" style="height: 62px;" <?= empty($isConfigured) ? 'disabled' : ''; ?>>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold small text-uppercase text-muted mb-0">
                    <i class="fas fa-database mr-1 text-primary"></i> Konteks Data Live
                </h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Sekolah Terdaftar</span>
                        <strong><?= number_format((int) ($satkerHighlights['sekolah_total'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Pegawai Aktif</span>
                        <strong><?= number_format((int) ($satkerHighlights['pegawai_total'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Master Paket</span>
                        <strong><?= number_format((int) ($satkerHighlights['paket_total'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Paket Swakelola</span>
                        <strong><?= number_format((int) ($satkerHighlights['swakelola_paket'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Item BMN Satker</span>
                        <strong><?= number_format((int) ($satkerHighlights['bmn_barang'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>BMN Sekolah Rakyat</span>
                        <strong><?= number_format((int) ($satkerHighlights['bmn_sr_barang'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Pinjam Pakai Aktif</span>
                        <strong><?= number_format((int) ($satkerHighlights['bmn_pinjam_aktif'] ?? 0)); ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Disposisi Perjadin</span>
                        <strong><?= number_format((int) ($satkerHighlights['disposisi_total'] ?? 0)); ?></strong>
                    </li>
                </ul>
            </div>
            <div class="card-footer bg-light small text-muted">
                <i class="fas fa-shield-alt mr-1 text-success"></i> Hanya data ringkasan non-sensitif yang dikirim sebagai konteks AI.
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold small text-uppercase text-muted mb-0">
                    <i class="fas fa-clock-rotate-left mr-1 text-info"></i>
                    <?= ! empty($isSuperAdmin) ? 'Riwayat Percakapan (Semua User)' : 'Riwayat Percakapan Anda'; ?>
                </h3>
            </div>
            <div class="card-body p-0" style="max-height: 290px; overflow-y: auto;">
                <?php if (empty($recentSessions)): ?>
                    <div class="p-3 small text-muted text-center">Belum ada riwayat percakapan tercatat.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush small" id="aiRecentSessionsList">
                        <?php foreach ($recentSessions as $sess): ?>
                            <div class="list-group-item py-2 px-3 d-flex align-items-start justify-content-between" data-session-item="<?= esc((string) ($sess['session_key'] ?? '')); ?>">
                                <button type="button" class="btn btn-link text-left p-0 text-dark flex-grow-1 text-decoration-none js-open-chat-session" style="min-width: 0;" data-session-key="<?= esc((string) ($sess['session_key'] ?? '')); ?>" data-user-name="<?= esc((string) ($sess['user_name'] ?? 'User')); ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-truncate" style="max-width: 78%;"><?= esc((string) ($sess['first_prompt'] ?? '-')); ?></strong>
                                        <span class="badge badge-light border ml-1"><?= (int) ($sess['message_count'] ?? 0); ?></span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        <?= esc((string) ($sess['user_name'] ?? '')); ?>
                                        • <?= esc((string) ($sess['source'] ?? 'page')); ?>
                                        • <?= ! empty($sess['last_at']) ? date('d/m H:i', strtotime((string) $sess['last_at'])) : ''; ?>
                                    </div>
                                </button>
                                <?php if (! empty($isSuperAdmin)): ?>
                                    <button type="button" class="btn btn-xs btn-outline-danger ml-2 mt-1 js-delete-chat-session" data-session-key="<?= esc((string) ($sess['session_key'] ?? '')); ?>" title="Hapus riwayat percakapan (Super Admin)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Transkrip Riwayat Percakapan -->
<div class="modal fade" id="chatTranscriptModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h6 class="modal-title mb-0 font-weight-bold" id="chatTranscriptTitle"><i class="fas fa-comments mr-2"></i>Riwayat Percakapan</h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light" id="chatTranscriptBody" style="max-height: 65vh; overflow-y: auto;"></div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/ai/_settings_modal'); ?>

<script>
(function () {
    const messagesBox = document.getElementById('aiChatMessages');
    const chatForm = document.getElementById('aiChatForm');
    const chatInput = document.getElementById('aiChatInput');
    const btnChatMic = document.getElementById('btnChatMic');
    const btnSend = document.getElementById('btnSendChat');
    const btnReset = document.getElementById('btnResetChat');

    function scrollToBottom() {
        if (messagesBox) messagesBox.scrollTop = messagesBox.scrollHeight;
    }
    scrollToBottom();

    function appendMessage(role, text, meta) {
        const emptyState = document.getElementById('aiEmptyState');
        if (emptyState) emptyState.remove();

        const row = document.createElement('div');
        row.className = 'ai-msg-row ' + role;

        const bubble = document.createElement('div');
        bubble.className = 'ai-msg-bubble';
        bubble.textContent = text;

        if (meta) {
            const metaDiv = document.createElement('div');
            metaDiv.className = 'ai-msg-meta';
            metaDiv.textContent = meta;
            bubble.appendChild(metaDiv);
        }

        row.appendChild(bubble);
        messagesBox.appendChild(row);
        scrollToBottom();
        return row;
    }

    function syncPageCsrfTokens(hash) {
        const csrfEl = document.getElementById('ai_csrf_token');
        if (!hash || !csrfEl || !csrfEl.name) return;
        document.querySelectorAll('input[name="' + csrfEl.name + '"]').forEach(function (el) {
            el.value = hash;
        });
    }

    function appendPageErrorWithRetry(message, onRetry) {
        const row = appendMessage('assistant', message, 'Error');
        if (typeof onRetry === 'function') {
            const actWrap = document.createElement('div');
            actWrap.className = 'mt-2';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-xs btn-outline-primary';
            btn.innerHTML = '<i class="fas fa-rotate-right mr-1"></i>Coba Lagi';
            btn.addEventListener('click', function () {
                row.remove();
                onRetry();
            });
            actWrap.appendChild(btn);
            row.querySelector('.ai-msg-bubble')?.appendChild(actWrap);
            scrollToBottom();
        }
        return row;
    }

    async function sendMessage(text, skipUserBubble) {
        const clean = (text || '').trim();
        if (!clean) return;

        const csrfEl = document.getElementById('ai_csrf_token');
        if (!skipUserBubble) {
            appendMessage('user', clean, 'Baru saja');
            chatInput.value = '';
        }
        chatInput.disabled = true;
        btnSend.disabled = true;

        const loadingRow = appendMessage('assistant', 'Sedang memproses jawaban dengan Gemini...', '');

        const fd = new URLSearchParams();
        if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
        fd.append('message', clean);

        try {
            const res = await fetch('<?= site_url('/admin/ai/chat/send'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd.toString(),
            });
            const rawBody = await res.text();
            let data = null;
            try { data = JSON.parse(rawBody); } catch (parseErr) {}

            if (data && data.csrfHash) syncPageCsrfTokens(data.csrfHash);
            loadingRow.remove();

            if (res.ok && data && data.status === 'ok') {
                const tokenInfo = data.total_tokens ? (' • ' + data.total_tokens + ' token') : '';
                const msgRow = appendMessage('assistant', data.reply || '', (data.time || '') + ' • ' + (data.model || '') + tokenInfo);
                if (Array.isArray(data.quick_replies) && data.quick_replies.length > 0) {
                    const qrWrap = document.createElement('div');
                    qrWrap.className = 'd-flex flex-wrap mt-2';
                    qrWrap.style.gap = '6px';
                    data.quick_replies.forEach(function (qr) {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'btn btn-xs btn-outline-info';
                        btn.textContent = qr.label || qr.prompt || '';
                        btn.addEventListener('click', function () {
                            qrWrap.remove();
                            sendMessage(qr.prompt || qr.label || '');
                        });
                        qrWrap.appendChild(btn);
                    });
                    msgRow.querySelector('.ai-msg-bubble')?.appendChild(qrWrap);
                }
                if (Array.isArray(data.actions) && data.actions.length > 0) {
                    const actWrap = document.createElement('div');
                    actWrap.className = 'd-flex flex-wrap mt-2';
                    actWrap.style.gap = '6px';
                    data.actions.forEach(function (act) {
                        const a = document.createElement('a');
                        a.href = act.url || '#';
                        a.className = 'btn btn-xs btn-outline-primary';
                        a.innerHTML = '<i class="' + (act.icon || 'fas fa-arrow-right') + ' mr-1"></i>' + (act.label || 'Buka');
                        actWrap.appendChild(a);
                    });
                    msgRow.querySelector('.ai-msg-bubble')?.appendChild(actWrap);
                }
                if (data.pending_action) {
                    appendPageActionCard(data.pending_action);
                }
            } else if (res.status === 403 && !data) {
                appendPageErrorWithRetry('Akses ditolak atau sesi login berakhir (HTTP 403). Silakan muat ulang halaman.', function () {
                    window.location.reload();
                });
            } else {
                const errMsg = (data && data.message) ? data.message : ('Server mengembalikan respons tidak valid (HTTP ' + res.status + ').');
                appendPageErrorWithRetry(errMsg, function () {
                    sendMessage(clean, true);
                });
            }
        } catch (err) {
            loadingRow.remove();
            appendPageErrorWithRetry('Gagal terhubung ke server. Periksa koneksi internet lalu tekan Coba Lagi.', function () {
                sendMessage(clean, true);
            });
        } finally {
            chatInput.disabled = false;
            btnSend.disabled = false;
            chatInput.focus();
        }
    }

    function escAttrPage(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function appendPageActionCard(pending) {
        const d = pending.data || {};
        const row = document.createElement('div');
        row.className = 'ai-msg-row assistant';

        const card = document.createElement('div');
        card.className = 'ai-msg-bubble';
        card.style.borderColor = '#93c5fd';
        card.style.background = '#f0f9ff';
        card.style.minWidth = '320px';

        let fieldsHtml = '';
        if (pending.type === 'create_lupa_absen') {
            const jamList = ['07:30', '08:00', '12:00', '16:00', '16:30', '17:00'];
            const alasanList = ['Lupa Absen Masuk', 'Lupa Absen Pulang', 'Terlambat Masuk', 'Pulang Sebelum Waktunya'];
            const jamOpts = jamList.map(function (j) {
                return '<option value="' + j + '"' + (d.jam_absen === j ? ' selected' : '') + '>' + j + '</option>';
            }).join('');
            const alasanOpts = alasanList.map(function (a) {
                return '<option value="' + escAttrPage(a) + '"' + (d.alasan_detail === a ? ' selected' : '') + '>' + escAttrPage(a) + '</option>';
            }).join('');
            fieldsHtml =
                '<div class="small mb-2"><strong>Pegawai:</strong> ' + escAttrPage(d.nama) + ' (' + escAttrPage(d.nip) + ')</div>' +
                '<div class="form-row mb-2">' +
                    '<div class="col-md-4"><label class="small mb-0">Tanggal</label><input type="date" class="form-control form-control-sm" name="tanggal_absen" value="' + escAttrPage(d.tanggal_absen) + '"></div>' +
                    '<div class="col-md-4"><label class="small mb-0">Jenis</label><select class="form-control form-control-sm js-page-ai-jenis-absen" name="jenis_absen"><option value="masuk"' + (d.jenis_absen === 'masuk' ? ' selected' : '') + '>Masuk</option><option value="pulang"' + (d.jenis_absen === 'pulang' ? ' selected' : '') + '>Pulang</option></select></div>' +
                    '<div class="col-md-4"><label class="small mb-0">Jam Template</label><select class="form-control form-control-sm" name="jam_absen">' + jamOpts + '</select></div>' +
                '</div>' +
                '<div class="form-group mb-2"><label class="small mb-0">Alasan Template</label><select class="form-control form-control-sm" name="alasan_detail">' + alasanOpts + '</select></div>';
        } else if (pending.type === 'create_cuti') {
            const jenisList = ['Cuti Tahunan', 'Cuti Besar', 'Cuti Sakit', 'Cuti Melahirkan', 'Cuti Karena Alasan Penting', 'Cuti di Luar Tanggungan Negara'];
            const alasanCutiTemplates = ['Keperluan Keluarga', 'Cuti Tahunan', 'Istirahat / Pemulihan Kesehatan', 'Persiapan & Pemulihan Melahirkan', 'Urusan Pribadi / Alasan Penting'];
            const curAlasan = String(d.alasan_cuti || '').trim();
            const isPresetAlasan = alasanCutiTemplates.indexOf(curAlasan) !== -1;
            const opts = jenisList.map(function (j) {
                return '<option value="' + escAttrPage(j) + '"' + (d.jenis_cuti === j ? ' selected' : '') + '>' + escAttrPage(j) + '</option>';
            }).join('');
            const alasanOpts = alasanCutiTemplates.map(function (a) {
                return '<option value="' + escAttrPage(a) + '"' + (curAlasan === a ? ' selected' : '') + '>' + escAttrPage(a) + '</option>';
            }).join('') + '<option value="__custom__"' + (!isPresetAlasan && curAlasan !== '' ? ' selected' : '') + '>Ketik Manual...</option>';
            fieldsHtml =
                '<div class="small mb-2"><strong>Pegawai:</strong> ' + escAttrPage(d.nama) + ' (' + escAttrPage(d.nip) + ')</div>' +
                '<div class="form-row mb-2">' +
                    '<div class="col-md-4"><label class="small mb-0">Jenis Cuti</label><select class="form-control form-control-sm" name="jenis_cuti">' + opts + '</select></div>' +
                    '<div class="col-md-4"><label class="small mb-0">Mulai</label><input type="date" class="form-control form-control-sm" name="tanggal_mulai" value="' + escAttrPage(d.tanggal_mulai) + '"></div>' +
                    '<div class="col-md-4"><label class="small mb-0">Selesai</label><input type="date" class="form-control form-control-sm" name="tanggal_selesai" value="' + escAttrPage(d.tanggal_selesai) + '"></div>' +
                '</div>' +
                '<div class="form-group mb-2"><label class="small mb-0">Alasan Cuti</label>' +
                    '<select class="form-control form-control-sm js-page-ai-alasan-cuti-sel mb-1">' + alasanOpts + '</select>' +
                    '<textarea class="form-control form-control-sm js-page-ai-alasan-cuti-input" name="alasan_cuti" rows="2" placeholder="Ketik alasan cuti manual..." style="' + (isPresetAlasan || curAlasan === '' ? 'display:none;' : '') + '">' + escAttrPage(curAlasan || alasanCutiTemplates[0]) + '</textarea>' +
                '</div>' +
                '<div class="form-row mb-2">' +
                    '<div class="col-md-6"><label class="small mb-0">Alamat Selama Cuti</label><input type="text" class="form-control form-control-sm" name="alamat_selama_cuti" value="' + escAttrPage(d.alamat_selama_cuti) + '"></div>' +
                    '<div class="col-md-6"><label class="small mb-0">Telepon</label><input type="text" class="form-control form-control-sm" name="telepon" value="' + escAttrPage(d.telepon) + '"></div>' +
                '</div>';
        }

        const permWarning = pending.can_add === false
            ? '<div class="alert alert-warning py-1 px-2 small mb-2">Role Anda tidak memiliki izin tambah (FiturAdd) di menu_akses.</div>'
            : '';

        card.innerHTML =
            '<div class="font-weight-bold text-primary small mb-2"><i class="fas fa-check-circle mr-1"></i>' + escAttrPage(pending.title || 'Konfirmasi Data') + '</div>' +
            permWarning +
            '<form class="js-page-ai-action-form" data-skip-confirm="1">' +
                fieldsHtml +
                '<div class="d-flex justify-content-end" style="gap: 6px;">' +
                    '<button type="button" class="btn btn-xs btn-light border js-page-ai-action-cancel">Batal</button>' +
                    '<button type="submit" class="btn btn-xs btn-success font-weight-bold js-page-ai-action-submit"' + (pending.can_add === false ? ' disabled' : '') + '><i class="fas fa-save mr-1"></i> Simpan Sekarang</button>' +
                '</div>' +
            '</form>';

        row.appendChild(card);
        messagesBox.appendChild(row);
        scrollToBottom();

        const actForm = card.querySelector('.js-page-ai-action-form');
        const cancelBtn = card.querySelector('.js-page-ai-action-cancel');
        const submitBtn = card.querySelector('.js-page-ai-action-submit');
        const jenisSel = card.querySelector('.js-page-ai-jenis-absen');
        if (jenisSel && actForm) {
            jenisSel.addEventListener('change', function () {
                const jamSel = actForm.querySelector('select[name="jam_absen"]');
                const alasanSel = actForm.querySelector('select[name="alasan_detail"]');
                if (jenisSel.value === 'pulang') {
                    if (jamSel) jamSel.value = '16:00';
                    if (alasanSel) alasanSel.value = 'Lupa Absen Pulang';
                } else {
                    if (jamSel) jamSel.value = '07:30';
                    if (alasanSel) alasanSel.value = 'Lupa Absen Masuk';
                }
            });
        }

        const alasanCutiSel = card.querySelector('.js-page-ai-alasan-cuti-sel');
        const alasanCutiInput = card.querySelector('.js-page-ai-alasan-cuti-input');
        if (alasanCutiSel && alasanCutiInput) {
            alasanCutiSel.addEventListener('change', function () {
                if (alasanCutiSel.value === '__custom__') {
                    alasanCutiInput.style.display = '';
                    alasanCutiInput.value = '';
                    alasanCutiInput.focus();
                } else {
                    alasanCutiInput.style.display = 'none';
                    alasanCutiInput.value = alasanCutiSel.value;
                }
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', function () {
                card.innerHTML = '<div class="small text-muted"><i class="fas fa-ban mr-1"></i>Pengajuan dibatalkan.</div>';
            });
        }

        if (actForm) {
            actForm.addEventListener('submit', async function (ev) {
                ev.preventDefault();
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';
                }

                const csrfEl = document.getElementById('ai_csrf_token');
                const fd = new URLSearchParams();
                if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
                fd.append('type', pending.type);
                fd.append('source', 'page');
                actForm.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (el.name) fd.append(el.name, el.value);
                });

                try {
                    const res = await fetch('<?= site_url('/admin/ai/action/execute'); ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd.toString(),
                    });
                    const resData = await res.json();
                    if (csrfEl && resData.csrfHash) csrfEl.value = resData.csrfHash;

                    if (res.ok && resData.status === 'ok') {
                        card.innerHTML = '<div class="small text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i>Tersimpan!</div>';
                        const doneRow = appendMessage('assistant', resData.message || 'Data berhasil disimpan.', 'Baru saja');
                        if (Array.isArray(resData.actions) && resData.actions.length > 0) {
                            const actWrap = document.createElement('div');
                            actWrap.className = 'd-flex flex-wrap mt-2';
                            actWrap.style.gap = '6px';
                            resData.actions.forEach(function (act) {
                                const a = document.createElement('a');
                                a.href = act.url || '#';
                                a.className = 'btn btn-xs btn-outline-success';
                                a.innerHTML = '<i class="' + (act.icon || 'fas fa-arrow-right') + ' mr-1"></i>' + (act.label || 'Buka');
                                actWrap.appendChild(a);
                            });
                            doneRow.querySelector('.ai-msg-bubble')?.appendChild(actWrap);
                        }
                    } else {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan Sekarang';
                        }
                        appendMessage('assistant', 'Gagal menyimpan: ' + (resData.message || 'Periksa kembali data Anda.'), 'Error');
                    }
                } catch (err) {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan Sekarang';
                    }
                    appendMessage('assistant', 'Gagal terhubung ke server saat menyimpan.', 'Error');
                }
            });
        }
    }

    if (chatForm) {
        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            sendMessage(chatInput.value);
        });
    }

    if (chatInput) {
        chatInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(chatInput.value);
            }
        });
    }

    // Input Suara Push-to-Talk (MediaRecorder + Gemini Audio — jalan di Android Chrome, iPhone Chrome/Safari & Desktop)
    if (btnChatMic && chatInput) {
        const supportsMediaRecorder = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && typeof window.MediaRecorder !== 'undefined');
        if (!supportsMediaRecorder) {
            btnChatMic.style.display = 'none';
        } else {
            let mediaRecorder = null;
            let mediaStream = null;
            let audioChunks = [];
            let isHolding = false;
            let isRecording = false;
            let isTranscribing = false;
            let recordStartedAt = 0;
            let chosenMimeType = '';
            const defaultPlaceholder = chatInput.placeholder;

            function pickPageAudioMimeType() {
                const candidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/aac', 'audio/ogg;codecs=opus'];
                for (let i = 0; i < candidates.length; i++) {
                    if (typeof MediaRecorder.isTypeSupported === 'function' && MediaRecorder.isTypeSupported(candidates[i])) {
                        return candidates[i];
                    }
                }
                return '';
            }

            function releasePageStream() {
                if (mediaStream) {
                    mediaStream.getTracks().forEach(function (t) { try { t.stop(); } catch (e) {} });
                    mediaStream = null;
                }
            }

            function setPageMicUi(mode) {
                btnChatMic.classList.remove('btn-danger', 'btn-warning', 'btn-outline-secondary', 'ai-mic-active');
                if (mode === 'recording') {
                    btnChatMic.classList.add('btn-danger', 'ai-mic-active');
                    btnChatMic.innerHTML = '<i class="fas fa-microphone-lines"></i>';
                    btnChatMic.title = 'Merekam... lepas tombol setelah selesai';
                    chatInput.placeholder = 'Merekam suara... lepas setelah selesai';
                } else if (mode === 'transcribing') {
                    btnChatMic.classList.add('btn-warning');
                    btnChatMic.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    btnChatMic.title = 'Mengubah suara ke teks...';
                    chatInput.placeholder = 'Mengubah suara ke teks...';
                } else {
                    btnChatMic.classList.add('btn-outline-secondary');
                    btnChatMic.innerHTML = '<i class="fas fa-microphone"></i>';
                    btnChatMic.title = 'Tahan untuk berbicara (Bahasa Indonesia)';
                    chatInput.placeholder = defaultPlaceholder;
                }
            }

            async function transcribePageBlob(blob, mime) {
                isTranscribing = true;
                setPageMicUi('transcribing');
                try {
                    const csrfEl = document.getElementById('ai_csrf_token');
                    const ext = mime.indexOf('mp4') !== -1 ? 'mp4' : (mime.indexOf('ogg') !== -1 ? 'ogg' : 'webm');
                    const fd = new FormData();
                    if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
                    fd.append('audio_file', blob, 'voice.' + ext);
                    fd.append('mime_type', mime || blob.type || 'audio/webm');

                    const res = await fetch('<?= site_url('/admin/ai/transcribe'); ?>', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd,
                    });
                    const rawBody = await res.text();
                    let data = null;
                    try { data = JSON.parse(rawBody); } catch (parseErr) {}
                    if (data && data.csrfHash) syncPageCsrfTokens(data.csrfHash);

                    if (res.ok && data && data.status === 'ok' && data.text) {
                        const existing = chatInput.value.trim();
                        chatInput.value = (existing ? existing + ' ' : '') + data.text.trim();
                        chatInput.focus();
                    } else if (res.status === 403 && !data) {
                        appendPageErrorWithRetry('Akses ditolak atau sesi login berakhir (HTTP 403). Silakan muat ulang halaman.', function () {
                            window.location.reload();
                        });
                    } else {
                        const msg = (data && data.message) ? data.message : ('Gagal memproses suara (HTTP ' + res.status + ').');
                        appendPageErrorWithRetry(msg, function () {
                            transcribePageBlob(blob, mime);
                        });
                    }
                } catch (err) {
                    appendPageErrorWithRetry('Gagal terhubung ke server saat memproses suara.', function () {
                        transcribePageBlob(blob, mime);
                    });
                } finally {
                    isTranscribing = false;
                    setPageMicUi('idle');
                }
            }

            async function startPagePushToTalk(e) {
                if (e.button !== undefined && e.button !== 0) return;
                e.preventDefault();
                if (isHolding || isRecording || isTranscribing) return;

                isHolding = true;
                if (btnChatMic.setPointerCapture && e.pointerId !== undefined) {
                    try { btnChatMic.setPointerCapture(e.pointerId); } catch (err) {}
                }

                try {
                    mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                } catch (err) {
                    isHolding = false;
                    setPageMicUi('idle');
                    appendMessage('assistant', 'Izin mikrofon belum aktif. Izinkan akses mikrofon di pengaturan browser lalu coba tahan tombol lagi.', 'Info');
                    return;
                }

                if (!isHolding) {
                    releasePageStream();
                    setPageMicUi('idle');
                    return;
                }

                audioChunks = [];
                chosenMimeType = pickPageAudioMimeType();
                try {
                    mediaRecorder = chosenMimeType ? new MediaRecorder(mediaStream, { mimeType: chosenMimeType }) : new MediaRecorder(mediaStream);
                } catch (err) {
                    mediaRecorder = new MediaRecorder(mediaStream);
                    chosenMimeType = mediaRecorder.mimeType || '';
                }

                mediaRecorder.ondataavailable = function (ev) {
                    if (ev.data && ev.data.size > 0) {
                        audioChunks.push(ev.data);
                    }
                };

                mediaRecorder.onstop = function () {
                    const durationMs = Date.now() - recordStartedAt;
                    const finalMime = chosenMimeType || (mediaRecorder && mediaRecorder.mimeType) || 'audio/webm';
                    const blob = new Blob(audioChunks, { type: finalMime });
                    releasePageStream();
                    isRecording = false;

                    if (durationMs < 350 || blob.size < 400) {
                        setPageMicUi('idle');
                        appendMessage('assistant', 'Tahan tombol mikrofon sambil berbicara, lalu lepas setelah selesai.', 'Info');
                        return;
                    }

                    transcribePageBlob(blob, finalMime);
                };

                recordStartedAt = Date.now();
                isRecording = true;
                setPageMicUi('recording');
                mediaRecorder.start();
            }

            function stopPagePushToTalk(e) {
                if (e) e.preventDefault();
                isHolding = false;
                if (isRecording && mediaRecorder && mediaRecorder.state !== 'inactive') {
                    try { mediaRecorder.stop(); } catch (err) {
                        releasePageStream();
                        isRecording = false;
                        setPageMicUi('idle');
                    }
                }
            }

            btnChatMic.addEventListener('pointerdown', startPagePushToTalk);
            btnChatMic.addEventListener('pointerup', stopPagePushToTalk);
            btnChatMic.addEventListener('pointercancel', stopPagePushToTalk);
            btnChatMic.addEventListener('lostpointercapture', stopPagePushToTalk);
            btnChatMic.addEventListener('contextmenu', function (e) { e.preventDefault(); });
        }
    }

    document.querySelectorAll('.ai-quick-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            if (chatInput && !chatInput.disabled) {
                sendMessage(chip.dataset.prompt || '');
            }
        });
    });

    document.querySelectorAll('.js-open-chat-session').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const key = btn.dataset.sessionKey || '';
            const uName = btn.dataset.userName || 'User';
            const titleEl = document.getElementById('chatTranscriptTitle');
            const bodyEl = document.getElementById('chatTranscriptBody');
            if (titleEl) titleEl.textContent = 'Riwayat Percakapan — ' + uName;
            if (bodyEl) bodyEl.innerHTML = '<div class="text-center text-muted py-4 small">Memuat transkrip...</div>';
            if (window.jQuery) jQuery('#chatTranscriptModal').modal('show');

            try {
                const res = await fetch('<?= site_url('/admin/ai/chat/session'); ?>/' + encodeURIComponent(key), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'ok') {
                    bodyEl.innerHTML = '<div class="alert alert-danger small">Gagal memuat percakapan.</div>';
                    return;
                }
                bodyEl.innerHTML = '';
                (data.messages || []).forEach(function (m) {
                    const row = document.createElement('div');
                    row.className = 'ai-msg-row ' + (m.sender === 'user' ? 'user' : 'assistant');
                    const bubble = document.createElement('div');
                    bubble.className = 'ai-msg-bubble';
                    bubble.textContent = m.message || '';
                    const meta = document.createElement('div');
                    meta.className = 'ai-msg-meta';
                    meta.textContent = (m.created_at || '') + (m.page_url ? ' • ' + m.page_url : '') + (m.total_tokens ? ' • ' + m.total_tokens + ' token' : '');
                    bubble.appendChild(meta);
                    row.appendChild(bubble);
                    bodyEl.appendChild(row);
                });
            } catch (e) {
                bodyEl.innerHTML = '<div class="alert alert-danger small">Terjadi kesalahan jaringan.</div>';
            }
        });
    });

    document.querySelectorAll('.js-delete-chat-session').forEach(function (btn) {
        btn.addEventListener('click', async function (e) {
            e.stopPropagation();
            const key = btn.dataset.sessionKey || '';
            if (!key) return;
            if (!window.confirm('Hapus riwayat percakapan ini secara permanen?')) {
                return;
            }

            btn.disabled = true;
            const csrfEl = document.getElementById('ai_csrf_token');
            const fd = new URLSearchParams();
            if (csrfEl) fd.append(csrfEl.name, csrfEl.value);

            try {
                const res = await fetch('<?= site_url('/admin/ai/chat/session'); ?>/' + encodeURIComponent(key) + '/hapus', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                if (csrfEl && data.csrfHash) csrfEl.value = data.csrfHash;

                if (res.ok && data.status === 'ok') {
                    const rowItem = btn.closest('[data-session-item]');
                    if (rowItem) rowItem.remove();
                } else {
                    btn.disabled = false;
                    alert(data.message || 'Gagal menghapus riwayat percakapan.');
                }
            } catch (err) {
                btn.disabled = false;
                alert('Terjadi kesalahan jaringan saat menghapus riwayat.');
            }
        });
    });

    if (btnReset) {
        btnReset.addEventListener('click', async function () {
            const csrfEl = document.getElementById('ai_csrf_token');
            const fd = new URLSearchParams();
            if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
            try {
                const res = await fetch('<?= site_url('/admin/ai/chat/reset'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                if (csrfEl && data.csrfHash) csrfEl.value = data.csrfHash;
                window.location.reload();
            } catch (err) {
                window.location.reload();
            }
        });
    }
})();
</script>
<?= $this->endSection(); ?>
