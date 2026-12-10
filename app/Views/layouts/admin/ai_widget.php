<?php
    $widgetUserId = (int) (session()->get('userId') ?? 0);
    $widgetUserName = trim((string) (session()->get('fullName') ?? 'Rekan'));
    $widgetFirstName = explode(' ', $widgetUserName)[0] ?: 'Rekan';
    $widgetRole = strtolower(trim((string) session()->get('role')));
    $widgetIsSuperAdmin = in_array($widgetRole, ['super administrator', 'super_administrator', 'super-admin', 'superadmin'], true);
    $currentUriPath = trim(uri_string(), '/');
    $isOnAiChatPage = ($currentUriPath === 'admin/ai/chat');
    $aiAvatarUrl = media_url('assets/img/ai-avatar-pu.jpg');
?>
<?php if ($widgetUserId > 0 && ! $isOnAiChatPage): ?>
<style>
    .satker-ai-fab-wrap {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 1045;
        font-family: inherit;
    }

    .satker-ai-fab {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 2.5px solid #ffffff;
        background: #ffffff;
        color: #ffffff;
        box-shadow: 0 8px 24px rgba(10, 102, 194, 0.38);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        padding: 0;
        overflow: visible;
    }

    .satker-ai-fab-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }

    .satker-ai-fab:hover {
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 12px 28px rgba(10, 102, 194, 0.48);
    }

    .satker-ai-fab .ai-online-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #22c55e;
        border: 2px solid #ffffff;
    }

    .satker-ai-intro {
        position: fixed;
        right: 22px;
        bottom: 92px;
        width: min(310px, calc(100vw - 36px));
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
        padding: 14px 16px;
        z-index: 1046;
        display: none;
        animation: satkerAiPopIn 0.28s ease;
    }

    .satker-ai-intro::after {
        content: '';
        position: absolute;
        right: 22px;
        bottom: -8px;
        width: 14px;
        height: 14px;
        background: #ffffff;
        border-right: 1px solid #dbeafe;
        border-bottom: 1px solid #dbeafe;
        transform: rotate(45deg);
    }

    .satker-ai-panel {
        position: fixed;
        right: 22px;
        bottom: 90px;
        width: min(390px, calc(100vw - 28px));
        height: min(560px, calc(100vh - 120px));
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 18px 46px rgba(15, 23, 42, 0.22);
        z-index: 1047;
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: satkerAiPopIn 0.22s ease;
    }

    .satker-ai-panel.open {
        display: flex;
    }

    .satker-ai-panel-header {
        background: linear-gradient(135deg, var(--app-primary, #0A66C2) 0%, #1e40af 100%);
        color: #ffffff;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .satker-ai-panel-body {
        flex: 1;
        overflow-y: auto;
        padding: 12px 14px;
        background: #f8fafc;
    }

    .satker-ai-bubble-row {
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    .satker-ai-bubble-row.user {
        align-items: flex-end;
    }

    .satker-ai-bubble-row.assistant {
        align-items: flex-start;
    }

    .satker-ai-bubble {
        max-width: 86%;
        padding: 9px 12px;
        border-radius: 13px;
        font-size: 0.85rem;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .satker-ai-bubble-row.user .satker-ai-bubble {
        background: var(--app-primary, #0A66C2);
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .satker-ai-bubble-row.assistant .satker-ai-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }

    .satker-ai-time {
        font-size: 0.68rem;
        color: #94a3b8;
        margin-top: 3px;
        padding: 0 4px;
    }

    .satker-ai-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
        max-width: 92%;
    }

    .satker-ai-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .satker-ai-action-btn:hover {
        background: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
    }

    .satker-ai-panel-footer {
        padding: 10px 12px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }

    .satker-ai-typing {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 2px;
    }

    .satker-ai-typing span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #64748b;
        animation: satkerAiBlink 1.2s infinite ease-in-out;
    }

    .satker-ai-typing span:nth-child(2) { animation-delay: 0.2s; }
    .satker-ai-typing span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes satkerAiPopIn {
        from { opacity: 0; transform: translateY(10px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes satkerAiBlink {
        0%, 80%, 100% { opacity: 0.25; transform: scale(0.85); }
        40% { opacity: 1; transform: scale(1.1); }
    }

    .satker-ai-mic-active {
        animation: satkerAiMicPulse 1.1s infinite ease-in-out;
    }

    @keyframes satkerAiMicPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.55); }
        50% { box-shadow: 0 0 0 7px rgba(220, 53, 69, 0); }
    }
</style>

<!-- One-time Intro Bubble (muncul 1x saja per user) -->
<div class="satker-ai-intro" id="satkerAiIntroBubble" role="dialog" aria-label="Perkenalan Asisten AI">
    <div class="d-flex align-items-start justify-content-between mb-1">
        <div class="font-weight-bold text-primary small d-flex align-items-center" style="gap: 6px;">
            <img src="<?= esc($aiAvatarUrl); ?>" alt="Asisten AI" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; border: 1px solid #bfdbfe;">
            <span>Fitur Baru: Asisten AI Satker</span>
        </div>
        <button type="button" class="close" id="satkerAiIntroClose" aria-label="Tutup" style="font-size: 1.1rem; line-height: 1;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <p class="small text-dark mb-2" style="line-height: 1.45;">
        Halo <strong><?= esc($widgetFirstName); ?></strong>! Sekarang Anda bisa tanya-tanya data Satker, panduan buat <em>Surat Lupa Absen</em>, <em>Surat Cuti</em>, <em>Perjadin</em>, atau buat draf otomatis langsung dari ikon ini.
    </p>
    <div class="d-flex justify-content-end" style="gap: 6px;">
        <button type="button" class="btn btn-xs btn-light border" id="satkerAiIntroLater">Mengerti</button>
        <button type="button" class="btn btn-xs btn-primary" id="satkerAiIntroTry">
            <i class="fas fa-comments mr-1"></i> Coba Sekarang
        </button>
    </div>
</div>

<!-- Popup Chat Interaktif -->
<div class="satker-ai-panel" id="satkerAiPanel" aria-hidden="true">
    <input type="hidden" id="satker_ai_widget_csrf" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
    <div class="satker-ai-panel-header">
        <div class="d-flex align-items-center" style="gap: 9px;">
            <img src="<?= esc($aiAvatarUrl); ?>" alt="Asisten AI SATKER" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; object-position: center top; border: 2px solid rgba(255,255,255,0.85); background: #fff;">
            <div style="line-height: 1.2;">
                <div class="font-weight-bold" style="font-size: 0.9rem;">Asisten AI SATKER</div>
                <div style="font-size: 0.7rem; opacity: 0.88;">Tanya data &amp; layanan • Percakapan tercatat</div>
            </div>
        </div>
        <div class="d-flex align-items-center" style="gap: 4px;">
            <button type="button" class="btn btn-xs btn-light text-primary font-weight-bold px-2 py-1" id="satkerAiWidgetReset" title="Bersihkan tampilan chat (riwayat tetap tersimpan di menu Asisten AI)" style="font-size: 0.72rem; border-radius: 999px;">
                <i class="fas fa-broom mr-1"></i>Bersihkan
            </button>
            <a href="<?= site_url('/admin/ai/chat'); ?>" class="btn btn-xs text-white" title="Buka halaman penuh & riwayat" style="opacity: 0.9;">
                <i class="fas fa-up-right-from-square"></i>
            </a>
            <button type="button" class="btn btn-xs text-white" id="satkerAiPanelClose" title="Tutup" style="opacity: 0.9;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div class="satker-ai-panel-body" id="satkerAiWidgetMessages">
        <div class="satker-ai-bubble-row assistant" id="satkerAiWelcomeBlock">
            <div class="satker-ai-bubble">Halo <strong><?= esc($widgetFirstName); ?></strong>! Ada yang bisa saya bantu hari ini? Pilih layanan cepat di bawah atau ketik pertanyaan Anda:</div>
            <div class="satker-ai-actions">
                <button type="button" class="satker-ai-action-btn js-widget-quick-ask" data-prompt="Saya ingin membuat pengajuan Surat Lupa Absen.">
                    <i class="fas fa-user-clock"></i> Buat Surat Lupa Absen
                </button>
                <button type="button" class="satker-ai-action-btn js-widget-quick-ask" data-prompt="Saya ingin membuat pengajuan Surat Cuti.">
                    <i class="fas fa-calendar-minus"></i> Buat Surat Cuti
                </button>
                <a href="<?= site_url('/admin/surat/perjalanan-dinas/disposisi'); ?>" class="satker-ai-action-btn">
                    <i class="fas fa-plane-departure"></i> Perjalanan Dinas
                </a>
                <a href="<?= site_url('/admin/ai/draf'); ?>" class="satker-ai-action-btn">
                    <i class="fas fa-pen-nib"></i> Draf &amp; Ringkasan
                </a>
                <?php if ($widgetIsSuperAdmin): ?>
                <a href="<?= site_url('/admin/ai/dokumen'); ?>" class="satker-ai-action-btn">
                    <i class="fas fa-file-shield"></i> Analisis Dokumen
                </a>
                <?php endif; ?>
                <button type="button" class="satker-ai-action-btn js-widget-quick-ask" data-prompt="Ringkas kondisi data Satker PPS Riau saat ini (sekolah, pegawai, paket, BMN).">
                    <i class="fas fa-chart-pie"></i> Ringkas Data Satker
                </button>
            </div>
        </div>
    </div>

    <div class="satker-ai-panel-footer">
        <form id="satkerAiWidgetForm" class="d-flex align-items-end" style="gap: 6px;" data-skip-confirm="1">
            <textarea id="satkerAiWidgetInput" class="form-control form-control-sm" rows="1" placeholder="Tanya apa saja... (Enter kirim)" style="resize: none; max-height: 84px;"></textarea>
            <button type="button" class="btn btn-sm btn-outline-secondary px-2" id="satkerAiWidgetMic" title="Tahan untuk berbicara (Bahasa Indonesia)" style="touch-action: none; user-select: none; -webkit-user-select: none;">
                <i class="fas fa-microphone"></i>
            </button>
            <button type="submit" class="btn btn-sm btn-primary px-3" id="satkerAiWidgetSend" title="Kirim">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<!-- Floating Avatar Button -->
<div class="satker-ai-fab-wrap">
    <button type="button" class="satker-ai-fab" id="satkerAiFabBtn" title="Asisten AI SATKER PS-RIAU" aria-label="Buka Asisten AI">
        <span class="ai-online-dot"></span>
        <img src="<?= esc($aiAvatarUrl); ?>" alt="Asisten AI SATKER PS-RIAU" class="satker-ai-fab-img">
    </button>
</div>

<script>
(function () {
    const userId = <?= (int) $widgetUserId; ?>;
    const introKey = 'satker_ai_intro_seen_u' + userId;

    const fabBtn = document.getElementById('satkerAiFabBtn');
    const panel = document.getElementById('satkerAiPanel');
    const panelClose = document.getElementById('satkerAiPanelClose');
    const introBubble = document.getElementById('satkerAiIntroBubble');
    const introClose = document.getElementById('satkerAiIntroClose');
    const introLater = document.getElementById('satkerAiIntroLater');
    const introTry = document.getElementById('satkerAiIntroTry');

    const messagesEl = document.getElementById('satkerAiWidgetMessages');
    const formEl = document.getElementById('satkerAiWidgetForm');
    const inputEl = document.getElementById('satkerAiWidgetInput');
    const micBtn = document.getElementById('satkerAiWidgetMic');
    const sendBtn = document.getElementById('satkerAiWidgetSend');
    const resetBtn = document.getElementById('satkerAiWidgetReset');
    const csrfEl = document.getElementById('satker_ai_widget_csrf');

    let historyLoaded = false;

    function markIntroSeen() {
        try { localStorage.setItem(introKey, '1'); } catch (e) {}
        if (introBubble) introBubble.style.display = 'none';
    }

    // Tampilkan info pengenalan 1 KALI saja per user
    try {
        if (!localStorage.getItem(introKey) && introBubble) {
            setTimeout(function () {
                if (!panel.classList.contains('open')) {
                    introBubble.style.display = 'block';
                }
            }, 1400);
        }
    } catch (e) {}

    function scrollBottom() {
        if (messagesEl) messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function appendBubble(role, text, timeStr, actions, quickReplies) {
        const row = document.createElement('div');
        row.className = 'satker-ai-bubble-row ' + role;

        const bubble = document.createElement('div');
        bubble.className = 'satker-ai-bubble';
        bubble.textContent = text;
        row.appendChild(bubble);

        if (Array.isArray(quickReplies) && quickReplies.length > 0) {
            const qrWrap = document.createElement('div');
            qrWrap.className = 'satker-ai-actions';
            quickReplies.forEach(function (qr) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'satker-ai-action-btn';
                btn.textContent = qr.label || qr.prompt || '';
                btn.addEventListener('click', function () {
                    qrWrap.remove();
                    sendWidgetMessage(qr.prompt || qr.label || '');
                });
                qrWrap.appendChild(btn);
            });
            row.appendChild(qrWrap);
        }

        if (Array.isArray(actions) && actions.length > 0) {
            const actWrap = document.createElement('div');
            actWrap.className = 'satker-ai-actions';
            actions.forEach(function (act) {
                const a = document.createElement('a');
                a.className = 'satker-ai-action-btn';
                a.href = act.url || '#';
                a.innerHTML = '<i class="' + (act.icon || 'fas fa-arrow-right') + '"></i> ' + (act.label || 'Buka');
                actWrap.appendChild(a);
            });
            row.appendChild(actWrap);
        }

        if (timeStr) {
            const meta = document.createElement('div');
            meta.className = 'satker-ai-time';
            meta.textContent = timeStr;
            row.appendChild(meta);
        }

        messagesEl.appendChild(row);
        scrollBottom();
        return row;
    }

    function appendTyping() {
        const row = document.createElement('div');
        row.className = 'satker-ai-bubble-row assistant';
        row.innerHTML = '<div class="satker-ai-bubble"><div class="satker-ai-typing"><span></span><span></span><span></span></div></div>';
        messagesEl.appendChild(row);
        scrollBottom();
        return row;
    }

    async function loadHistoryOnce() {
        if (historyLoaded) return;
        historyLoaded = true;
        try {
            const res = await fetch('<?= site_url('/admin/ai/chat/history'); ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (data && data.csrfHash) syncAllCsrfTokens(data.csrfHash);
            if (res.ok && data.status === 'ok' && Array.isArray(data.messages) && data.messages.length > 0) {
                data.messages.forEach(function (m) {
                    appendBubble(m.role === 'user' ? 'user' : 'assistant', m.text || '', m.time || '');
                });
            }
        } catch (e) {}
    }

    function openPanel() {
        markIntroSeen();
        panel.classList.add('open');
        panel.setAttribute('aria-hidden', 'false');
        loadHistoryOnce();
        setTimeout(function () { if (inputEl) inputEl.focus(); }, 120);
    }

    function closePanel() {
        panel.classList.remove('open');
        panel.setAttribute('aria-hidden', 'true');
    }

    if (fabBtn) {
        fabBtn.addEventListener('click', function () {
            if (panel.classList.contains('open')) {
                closePanel();
            } else {
                openPanel();
            }
        });
    }

    if (panelClose) panelClose.addEventListener('click', closePanel);
    if (introClose) introClose.addEventListener('click', markIntroSeen);
    if (introLater) introLater.addEventListener('click', markIntroSeen);
    if (introTry) introTry.addEventListener('click', openPanel);

    function syncAllCsrfTokens(hash) {
        if (!hash || !csrfEl || !csrfEl.name) return;
        document.querySelectorAll('input[name="' + csrfEl.name + '"]').forEach(function (el) {
            el.value = hash;
        });
    }

    function appendErrorWithRetry(message, onRetry) {
        const row = appendBubble('assistant', message, 'Error');
        if (typeof onRetry === 'function') {
            const actWrap = document.createElement('div');
            actWrap.className = 'satker-ai-actions';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'satker-ai-action-btn';
            btn.innerHTML = '<i class="fas fa-rotate-right"></i> Coba Lagi';
            btn.addEventListener('click', function () {
                row.remove();
                onRetry();
            });
            actWrap.appendChild(btn);
            row.appendChild(actWrap);
            scrollBottom();
        }
        return row;
    }

    async function sendWidgetMessage(rawText, skipUserBubble) {
        const text = (rawText || '').trim();
        if (!text) return;

        if (!skipUserBubble) {
            appendBubble('user', text, 'Baru saja');
            inputEl.value = '';
        }
        inputEl.disabled = true;
        sendBtn.disabled = true;

        const typingRow = appendTyping();

        const fd = new URLSearchParams();
        if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
        fd.append('message', text);
        fd.append('source', 'widget');
        fd.append('page_url', window.location.pathname);

        try {
            const res = await fetch('<?= site_url('/admin/ai/chat/send'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd.toString(),
            });
            const rawBody = await res.text();
            let data = null;
            try { data = JSON.parse(rawBody); } catch (parseErr) {}

            if (data && data.csrfHash) syncAllCsrfTokens(data.csrfHash);
            typingRow.remove();

            if (res.ok && data && data.status === 'ok') {
                appendBubble('assistant', data.reply || '', data.time || '', data.actions || [], data.quick_replies || []);
                if (data.pending_action) {
                    appendActionCard(data.pending_action);
                }
            } else if (res.status === 403 && !data) {
                appendErrorWithRetry('Akses ditolak atau sesi login berakhir (HTTP 403). Silakan muat ulang halaman.', function () {
                    window.location.reload();
                });
            } else {
                const errMsg = (data && data.message) ? data.message : ('Server mengembalikan respons tidak valid (HTTP ' + res.status + ').');
                appendErrorWithRetry(errMsg, function () {
                    sendWidgetMessage(text, true);
                });
            }
        } catch (err) {
            typingRow.remove();
            appendErrorWithRetry('Gagal terhubung ke server. Periksa koneksi internet lalu tekan Coba Lagi.', function () {
                sendWidgetMessage(text, true);
            });
        } finally {
            inputEl.disabled = false;
            sendBtn.disabled = false;
            inputEl.focus();
        }
    }

    function escAttr(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function appendActionCard(pending) {
        const d = pending.data || {};
        const row = document.createElement('div');
        row.className = 'satker-ai-bubble-row assistant';

        const card = document.createElement('div');
        card.className = 'satker-ai-bubble';
        card.style.maxWidth = '95%';
        card.style.borderColor = '#93c5fd';
        card.style.background = '#f0f9ff';

        let fieldsHtml = '';
        if (pending.type === 'create_lupa_absen') {
            const jamList = ['07:30', '08:00', '12:00', '16:00', '16:30', '17:00'];
            const alasanList = ['Lupa Absen Masuk', 'Lupa Absen Pulang', 'Terlambat Masuk', 'Pulang Sebelum Waktunya'];
            const jamOpts = jamList.map(function (j) {
                return '<option value="' + j + '"' + (d.jam_absen === j ? ' selected' : '') + '>' + j + '</option>';
            }).join('');
            const alasanOpts = alasanList.map(function (a) {
                return '<option value="' + escAttr(a) + '"' + (d.alasan_detail === a ? ' selected' : '') + '>' + escAttr(a) + '</option>';
            }).join('');
            fieldsHtml =
                '<div class="small mb-1"><strong>Pegawai:</strong> ' + escAttr(d.nama) + ' (' + escAttr(d.nip) + ')</div>' +
                '<div class="form-row mb-1">' +
                    '<div class="col-6"><label class="small mb-0">Tanggal</label><input type="date" class="form-control form-control-sm" name="tanggal_absen" value="' + escAttr(d.tanggal_absen) + '"></div>' +
                    '<div class="col-6"><label class="small mb-0">Jam Template</label><select class="form-control form-control-sm" name="jam_absen">' + jamOpts + '</select></div>' +
                '</div>' +
                '<div class="form-group mb-1"><label class="small mb-0">Jenis Absen</label>' +
                    '<select class="form-control form-control-sm js-ai-jenis-absen" name="jenis_absen">' +
                        '<option value="masuk"' + (d.jenis_absen === 'masuk' ? ' selected' : '') + '>Masuk</option>' +
                        '<option value="pulang"' + (d.jenis_absen === 'pulang' ? ' selected' : '') + '>Pulang</option>' +
                    '</select>' +
                '</div>' +
                '<div class="form-group mb-2"><label class="small mb-0">Alasan Template</label><select class="form-control form-control-sm" name="alasan_detail">' + alasanOpts + '</select></div>';
        } else if (pending.type === 'create_cuti') {
            const jenisList = ['Cuti Tahunan', 'Cuti Besar', 'Cuti Sakit', 'Cuti Melahirkan', 'Cuti Karena Alasan Penting', 'Cuti di Luar Tanggungan Negara'];
            const alasanCutiTemplates = ['Keperluan Keluarga', 'Cuti Tahunan', 'Istirahat / Pemulihan Kesehatan', 'Persiapan & Pemulihan Melahirkan', 'Urusan Pribadi / Alasan Penting'];
            const curAlasan = String(d.alasan_cuti || '').trim();
            const isPresetAlasan = alasanCutiTemplates.indexOf(curAlasan) !== -1;
            const opts = jenisList.map(function (j) {
                return '<option value="' + escAttr(j) + '"' + (d.jenis_cuti === j ? ' selected' : '') + '>' + escAttr(j) + '</option>';
            }).join('');
            const alasanOpts = alasanCutiTemplates.map(function (a) {
                return '<option value="' + escAttr(a) + '"' + (curAlasan === a ? ' selected' : '') + '>' + escAttr(a) + '</option>';
            }).join('') + '<option value="__custom__"' + (!isPresetAlasan && curAlasan !== '' ? ' selected' : '') + '>Ketik Manual...</option>';
            fieldsHtml =
                '<div class="small mb-1"><strong>Pegawai:</strong> ' + escAttr(d.nama) + ' (' + escAttr(d.nip) + ')</div>' +
                '<div class="form-group mb-1"><label class="small mb-0">Jenis Cuti</label><select class="form-control form-control-sm" name="jenis_cuti">' + opts + '</select></div>' +
                '<div class="form-row mb-1">' +
                    '<div class="col-6"><label class="small mb-0">Mulai</label><input type="date" class="form-control form-control-sm" name="tanggal_mulai" value="' + escAttr(d.tanggal_mulai) + '"></div>' +
                    '<div class="col-6"><label class="small mb-0">Selesai</label><input type="date" class="form-control form-control-sm" name="tanggal_selesai" value="' + escAttr(d.tanggal_selesai) + '"></div>' +
                '</div>' +
                '<div class="form-group mb-1"><label class="small mb-0">Alasan Cuti</label>' +
                    '<select class="form-control form-control-sm js-ai-alasan-cuti-sel mb-1">' + alasanOpts + '</select>' +
                    '<textarea class="form-control form-control-sm js-ai-alasan-cuti-input" name="alasan_cuti" rows="2" placeholder="Ketik alasan cuti manual..." style="' + (isPresetAlasan || curAlasan === '' ? 'display:none;' : '') + '">' + escAttr(curAlasan || alasanCutiTemplates[0]) + '</textarea>' +
                '</div>' +
                '<div class="form-row mb-2">' +
                    '<div class="col-6"><label class="small mb-0">Alamat</label><input type="text" class="form-control form-control-sm" name="alamat_selama_cuti" value="' + escAttr(d.alamat_selama_cuti) + '" placeholder="Opsional"></div>' +
                    '<div class="col-6"><label class="small mb-0">Telepon</label><input type="text" class="form-control form-control-sm" name="telepon" value="' + escAttr(d.telepon) + '" placeholder="Opsional"></div>' +
                '</div>';
        }

        const permWarning = pending.can_add === false
            ? '<div class="alert alert-warning py-1 px-2 small mb-2">Role Anda tidak memiliki izin tambah (FiturAdd) di menu_akses.</div>'
            : '';

        card.innerHTML =
            '<div class="font-weight-bold text-primary small mb-2"><i class="fas fa-check-circle mr-1"></i>' + escAttr(pending.title || 'Konfirmasi Data') + '</div>' +
            permWarning +
            '<form class="js-ai-action-form" data-skip-confirm="1">' +
                fieldsHtml +
                '<div class="d-flex justify-content-end" style="gap: 6px;">' +
                    '<button type="button" class="btn btn-xs btn-light border js-ai-action-cancel">Batal</button>' +
                    '<button type="submit" class="btn btn-xs btn-success font-weight-bold js-ai-action-submit"' + (pending.can_add === false ? ' disabled' : '') + '><i class="fas fa-save mr-1"></i> Simpan Sekarang</button>' +
                '</div>' +
            '</form>';

        row.appendChild(card);
        messagesEl.appendChild(row);
        scrollBottom();

        const actForm = card.querySelector('.js-ai-action-form');
        const cancelBtn = card.querySelector('.js-ai-action-cancel');
        const submitBtn = card.querySelector('.js-ai-action-submit');
        const jenisSel = card.querySelector('.js-ai-jenis-absen');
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

        const alasanCutiSel = card.querySelector('.js-ai-alasan-cuti-sel');
        const alasanCutiInput = card.querySelector('.js-ai-alasan-cuti-input');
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

                const fd = new URLSearchParams();
                if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
                fd.append('type', pending.type);
                fd.append('source', 'widget');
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
                        appendBubble('assistant', resData.message || 'Data berhasil disimpan.', 'Baru saja', resData.actions || []);
                    } else {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan Sekarang';
                        }
                        appendBubble('assistant', 'Gagal menyimpan: ' + (resData.message || 'Periksa kembali data Anda.'), 'Error');
                    }
                } catch (err) {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan Sekarang';
                    }
                    appendBubble('assistant', 'Gagal terhubung ke server saat menyimpan.', 'Error');
                }
            });
        }
    }

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            sendWidgetMessage(inputEl.value);
        });
    }

    if (inputEl) {
        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendWidgetMessage(inputEl.value);
            }
        });
    }

    // Input Suara Push-to-Talk (MediaRecorder + Gemini Audio — jalan di Android Chrome, iPhone Chrome/Safari & Desktop)
    if (micBtn && inputEl) {
        const supportsMediaRecorder = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && typeof window.MediaRecorder !== 'undefined');
        if (!supportsMediaRecorder) {
            micBtn.style.display = 'none';
        } else {
            let mediaRecorder = null;
            let mediaStream = null;
            let audioChunks = [];
            let isHolding = false;
            let isRecording = false;
            let isTranscribing = false;
            let recordStartedAt = 0;
            let chosenMimeType = '';
            const defaultPlaceholder = inputEl.placeholder;

            function pickAudioMimeType() {
                const candidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/aac', 'audio/ogg;codecs=opus'];
                for (let i = 0; i < candidates.length; i++) {
                    if (typeof MediaRecorder.isTypeSupported === 'function' && MediaRecorder.isTypeSupported(candidates[i])) {
                        return candidates[i];
                    }
                }
                return '';
            }

            function releaseStream() {
                if (mediaStream) {
                    mediaStream.getTracks().forEach(function (t) { try { t.stop(); } catch (e) {} });
                    mediaStream = null;
                }
            }

            function setMicUi(mode) {
                micBtn.classList.remove('btn-danger', 'btn-warning', 'btn-outline-secondary', 'satker-ai-mic-active');
                if (mode === 'recording') {
                    micBtn.classList.add('btn-danger', 'satker-ai-mic-active');
                    micBtn.innerHTML = '<i class="fas fa-microphone-lines"></i>';
                    micBtn.title = 'Merekam... lepas tombol setelah selesai';
                    inputEl.placeholder = 'Merekam suara... lepas setelah selesai';
                } else if (mode === 'transcribing') {
                    micBtn.classList.add('btn-warning');
                    micBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    micBtn.title = 'Mengubah suara ke teks...';
                    inputEl.placeholder = 'Mengubah suara ke teks...';
                } else {
                    micBtn.classList.add('btn-outline-secondary');
                    micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    micBtn.title = 'Tahan untuk berbicara (Bahasa Indonesia)';
                    inputEl.placeholder = defaultPlaceholder;
                }
            }

            async function transcribeBlob(blob, mime) {
                isTranscribing = true;
                setMicUi('transcribing');
                try {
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
                    if (data && data.csrfHash) syncAllCsrfTokens(data.csrfHash);

                    if (res.ok && data && data.status === 'ok' && data.text) {
                        const existing = inputEl.value.trim();
                        inputEl.value = (existing ? existing + ' ' : '') + data.text.trim();
                        inputEl.focus();
                    } else if (res.status === 403 && !data) {
                        appendErrorWithRetry('Akses ditolak atau sesi login berakhir (HTTP 403). Silakan muat ulang halaman.', function () {
                            window.location.reload();
                        });
                    } else {
                        const msg = (data && data.message) ? data.message : ('Gagal memproses suara (HTTP ' + res.status + ').');
                        appendErrorWithRetry(msg, function () {
                            transcribeBlob(blob, mime);
                        });
                    }
                } catch (err) {
                    appendErrorWithRetry('Gagal terhubung ke server saat memproses suara.', function () {
                        transcribeBlob(blob, mime);
                    });
                } finally {
                    isTranscribing = false;
                    setMicUi('idle');
                }
            }

            async function startPushToTalk(e) {
                if (e.button !== undefined && e.button !== 0) return;
                e.preventDefault();
                if (isHolding || isRecording || isTranscribing) return;

                isHolding = true;
                if (micBtn.setPointerCapture && e.pointerId !== undefined) {
                    try { micBtn.setPointerCapture(e.pointerId); } catch (err) {}
                }

                try {
                    mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                } catch (err) {
                    isHolding = false;
                    setMicUi('idle');
                    appendBubble('assistant', 'Izin mikrofon belum aktif. Izinkan akses mikrofon di pengaturan browser (ikon gembok di address bar) lalu coba tahan tombol lagi.', 'Info');
                    return;
                }

                // Jika tombol sudah dilepas saat dialog izin mikrofon baru selesai
                if (!isHolding) {
                    releaseStream();
                    setMicUi('idle');
                    return;
                }

                audioChunks = [];
                chosenMimeType = pickAudioMimeType();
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
                    releaseStream();
                    isRecording = false;

                    if (durationMs < 350 || blob.size < 400) {
                        setMicUi('idle');
                        appendBubble('assistant', 'Tahan tombol mikrofon sambil berbicara, lalu lepas setelah selesai.', 'Info');
                        return;
                    }

                    transcribeBlob(blob, finalMime);
                };

                recordStartedAt = Date.now();
                isRecording = true;
                setMicUi('recording');
                mediaRecorder.start();
            }

            function stopPushToTalk(e) {
                if (e) e.preventDefault();
                isHolding = false;
                if (isRecording && mediaRecorder && mediaRecorder.state !== 'inactive') {
                    try { mediaRecorder.stop(); } catch (err) {
                        releaseStream();
                        isRecording = false;
                        setMicUi('idle');
                    }
                }
            }

            micBtn.addEventListener('pointerdown', startPushToTalk);
            micBtn.addEventListener('pointerup', stopPushToTalk);
            micBtn.addEventListener('pointercancel', stopPushToTalk);
            micBtn.addEventListener('lostpointercapture', stopPushToTalk);
            micBtn.addEventListener('contextmenu', function (e) { e.preventDefault(); });
        }
    }

    document.querySelectorAll('.js-widget-quick-ask').forEach(function (btn) {
        btn.addEventListener('click', function () {
            sendWidgetMessage(btn.dataset.prompt || '');
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', async function () {
            const fd = new URLSearchParams();
            if (csrfEl) fd.append(csrfEl.name, csrfEl.value);
            try {
                const res = await fetch('<?= site_url('/admin/ai/chat/reset'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd.toString(),
                });
                const data = await res.json();
                if (data && data.csrfHash) syncAllCsrfTokens(data.csrfHash);
                messagesEl.querySelectorAll('.satker-ai-bubble-row:not(#satkerAiWelcomeBlock)').forEach(function (el) {
                    el.remove();
                });
                appendBubble('assistant', 'Tampilan chat sudah dibersihkan. Riwayat percakapan sebelumnya tetap tersimpan di menu Asisten AI → Chat Data Satker.', 'Baru saja');
            } catch (e) {}
        });
    }
})();
</script>
<?php endif; ?>
