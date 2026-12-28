<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $appName = trim((string) ($appSetting['app_name'] ?? 'PLN EPM-Digi'));
        $officialName = trim((string) ($globalSetting['official_name'] ?? ''));
        $preloaderSubtitle = '';
        if ($officialName !== '' && strtolower($officialName) !== strtolower($appName)) {
            $preloaderSubtitle = $officialName;
        }
        $pageDocTitle = trim((string) ($title ?? $pageTitle ?? ''));
        $docTitle = $pageDocTitle !== '' ? $pageDocTitle . ' | ' . $appName : $appName;
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            $docTitle = '[DEV] ' . $docTitle;
        }
    ?>
    <title><?= esc($docTitle); ?></title>
    <?php if (! empty($globalSetting['logo_url'] ?? '')): ?>
        <link rel="icon" type="image/png" href="<?= esc(media_url((string) $globalSetting['logo_url'])); ?>">
        <link rel="apple-touch-icon" href="<?= esc(media_url((string) $globalSetting['logo_url'])); ?>">
    <?php elseif (defined('ENVIRONMENT') && ENVIRONMENT === 'development'): ?>
        <link rel="icon" type="image/png" href="">
    <?php endif; ?>
    <?php if (defined('ENVIRONMENT') && ENVIRONMENT === 'development'): ?>
    <script>
        (function () {
            const applyDevFavicon = (img) => {
                try {
                    const size = 64;
                    const canvas = document.createElement('canvas');
                    canvas.width = size;
                    canvas.height = size;
                    const ctx = canvas.getContext('2d');
                    if (!ctx) return;

                    if (img) {
                        ctx.drawImage(img, 0, 0, size, size);
                    } else {
                        ctx.fillStyle = '#2F3A45';
                        ctx.fillRect(0, 0, size, size);
                    }

                    // Banner DEV di bagian bawah favicon agar langsung terlihat di tab browser
                    ctx.fillStyle = '#F59E0B';
                    ctx.fillRect(0, 36, size, 28);
                    ctx.strokeStyle = '#111827';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(0, 36);
                    ctx.lineTo(size, 36);
                    ctx.stroke();

                    ctx.fillStyle = '#111827';
                    ctx.font = 'bold 22px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('DEV', size / 2, 51);

                    const dataUrl = canvas.toDataURL('image/png');
                    document.querySelectorAll('link[rel="icon"], link[rel="apple-touch-icon"]').forEach((el) => {
                        el.href = dataUrl;
                    });
                } catch (e) {}
            };

            const iconEl = document.querySelector('link[rel="icon"]');
            const src = iconEl ? iconEl.getAttribute('href') : '';
            if (src) {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => applyDevFavicon(img);
                img.onerror = () => applyDevFavicon(null);
                img.src = src;
            } else {
                applyDevFavicon(null);
            }
        })();
    </script>
    <?php endif; ?>
    <script>
        window.__appPreloaderStart = typeof performance !== 'undefined' ? performance.now() : Date.now();
    </script>
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css')); ?>">
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/dist/css/adminlte.min.css')); ?>">
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')); ?>">
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')); ?>">
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/plugins/select2/css/select2.min.css')); ?>">
    <link rel="stylesheet" href="<?= esc(media_url('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')); ?>">
    <style>
        :root {
            --app-primary: <?= esc($appSetting['primary_color'] ?? '#0A66C2'); ?>;
            --sidebar-bg: <?= esc($appSetting['sidebar_bg_color'] ?? '#2F3A45'); ?>;
            --sidebar-text: <?= esc($appSetting['sidebar_text_color'] ?? '#C2CBD5'); ?>;
            --sidebar-active-bg: <?= esc($appSetting['sidebar_active_bg_color'] ?? '#0A66C2'); ?>;
            --sidebar-active-text: <?= esc($appSetting['sidebar_active_text_color'] ?? '#FFFFFF'); ?>;
        }

        html,
        body,
        .wrapper,
        .content-wrapper {
            max-width: 100%;
            overflow-x: clip;
        }

        .main-header.navbar {
            max-width: 100vw;
        }

        .main-header .navbar-nav.ml-auto {
            min-width: 0;
            max-width: calc(100% - 92px);
        }

        .main-header #userDropdown {
            display: inline-flex;
            align-items: center;
            max-width: 100%;
        }

        .main-header .navbar-user-name {
            display: inline-block;
            max-width: 175px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
        }

        @media (min-width: 768px) {
            .main-header .navbar-nav.ml-auto {
                max-width: none;
            }

            .main-header .navbar-user-name {
                max-width: none;
            }
        }

        .brand-image-custom {
            width: 33px;
            height: 33px;
            object-fit: contain;
            border-radius: 8px;
            background: #fff;
            padding: 3px;
            margin-right: 0.5rem;
        }

        .brand-fallback {
            width: 33px;
            height: 33px;
            border-radius: 8px;
            background: #2d7f8b;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 0.5rem;
            font-size: 0.8rem;
        }

        .setting-preview {
            max-height: 88px;
            width: auto;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 6px;
            background: #fff;
            margin-top: 8px;
        }

        .inline-form {
            display: inline-block;
        }

        <?php if (defined('ENVIRONMENT') && ENVIRONMENT === 'development'): ?>
        .main-header.navbar.dev-env-navbar {
            border-top: 3px solid #f59e0b !important;
            background: linear-gradient(90deg, #fffbeb 0%, #ffffff 38%) !important;
        }
        <?php endif; ?>

        .btn-primary,
        .bg-primary,
        .badge-primary {
            background-color: var(--app-primary) !important;
            border-color: var(--app-primary) !important;
        }

        .text-primary {
            color: var(--app-primary) !important;
        }

        .card-primary:not(.card-outline) > .card-header,
        .nav-pills .nav-link.active,
        .page-item.active .page-link {
            background-color: var(--app-primary) !important;
            border-color: var(--app-primary) !important;
        }

        .page-link {
            color: var(--app-primary);
        }

        .main-sidebar {
            background-color: var(--sidebar-bg) !important;
        }

        .main-sidebar .brand-link,
        .main-sidebar .nav-sidebar .nav-link,
        .main-sidebar .nav-sidebar .nav-link p,
        .main-sidebar .nav-sidebar .nav-link .nav-icon,
        .main-sidebar .nav-sidebar .nav-header {
            color: var(--sidebar-text) !important;
        }

        .main-sidebar .nav-sidebar > .nav-item > .nav-link.active,
        .main-sidebar .nav-sidebar .nav-treeview > .nav-item > .nav-link.active {
            background-color: var(--sidebar-active-bg) !important;
            color: var(--sidebar-active-text) !important;
        }

        .main-sidebar .nav-sidebar > .nav-item > .nav-link.active p,
        .main-sidebar .nav-sidebar > .nav-item > .nav-link.active .nav-icon,
        .main-sidebar .nav-sidebar .nav-treeview > .nav-item > .nav-link.active p,
        .main-sidebar .nav-sidebar .nav-treeview > .nav-item > .nav-link.active .nav-icon {
            color: var(--sidebar-active-text) !important;
        }

        .main-sidebar .nav-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08) !important;
            color: #fff !important;
        }

        /* Table header global styling */
        table thead th,
        table thead {
            background-color: var(--sidebar-bg) !important;
            color: #fff !important;
        }

        table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            border-color: var(--sidebar-bg) !important;
            font-weight: 600;
            background-clip: padding-box;
        }

        .modal table thead th {
            z-index: 1056;
        }

        .modal .table-responsive,
        .modal .table-responsive-sm,
        .modal .table-responsive-md,
        .modal .table-responsive-lg,
        .modal .table-responsive-xl {
            overflow: auto;
        }

        .app-preloader-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: #1f2d3d;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .app-preloader-logo {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            object-fit: contain;
            background: #fff;
            border: 1px solid #d8dee4;
            padding: 6px;
            box-shadow: 0 8px 22px rgba(15, 23, 32, 0.14);
        }

        .app-preloader-fallback {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #1f6c71, #0f3f43);
            color: #fff;
            font-weight: 800;
            box-shadow: 0 8px 22px rgba(15, 23, 32, 0.2);
        }

        .app-preloader-name {
            font-size: 1.05rem;
            line-height: 1.2;
            max-width: 260px;
        }

        .app-preloader-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .app-preloader-subtitle {
            font-size: 0.78rem;
            color: #6b7785;
            font-weight: 600;
            margin-top: 0.15rem;
            max-width: 300px;
        }

        .app-preloader-bar {
            width: min(220px, 62vw);
            height: 3px;
            margin-top: 0.95rem;
            border-radius: 999px;
            overflow: hidden;
            background: rgba(31, 108, 113, 0.14);
        }

        .app-preloader-bar span {
            display: block;
            width: 40%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #1f6c71, #c4471f, #1f6c71);
            background-size: 200% 100%;
            animation: preloader-bar-move 1.2s ease-in-out infinite;
        }

        @media (max-width: 480px) {
            .app-preloader-brand {
                flex-direction: column;
                text-align: center;
                gap: 0.45rem;
            }

            .app-preloader-text {
                align-items: center;
            }

            .app-preloader-name {
                font-size: 0.92rem;
                max-width: 185px;
            }

            .app-preloader-subtitle {
                max-width: 210px;
                font-size: 0.7rem;
            }

            .app-preloader-bar {
                width: min(150px, 72vw);
                margin-top: 0.7rem;
            }
        }

        @keyframes preloader-bar-move {
            0% {
                transform: translateX(-120%);
            }
            100% {
                transform: translateX(320%);
            }
        }

        /* Customize multiple Select2 selected items to wrap text, stack vertically, and be easy to delete */
        .select2-container .select2-selection--multiple .select2-selection__rendered {
            display: flex !important;
            flex-direction: column !important;
            gap: 0 !important;
            padding: 0 6px !important;
        }

        .select2-container .select2-selection--multiple .select2-selection__choice {
            display: flex !important;
            flex-direction: row-reverse !important;
            justify-content: space-between !important;
            align-items: center !important;
            float: none !important;
            width: 100% !important;
            margin: 0 !important;
            margin-top: 6px !important;
            padding: 6px 12px !important;
            white-space: normal !important;
            word-break: break-word !important;
            background-color: #f8f9fa !important;
            border: 1px solid #ced4da !important;
            border-radius: 4px !important;
            color: #495057 !important;
            box-sizing: border-box !important;
            line-height: 1.4 !important;
        }

        .select2-container .select2-selection--multiple .select2-selection__choice:last-of-type {
            margin-bottom: 6px !important;
        }

        /* Style the remove button to make it larger and easier to click on the right side */
        .select2-container .select2-selection--multiple .select2-selection__choice__remove {
            float: none !important;
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            color: #dc3545 !important;
            margin-left: 12px !important;
            margin-right: 0 !important;
            cursor: pointer !important;
            padding: 0 4px !important;
            transition: color 0.15s ease-in-out !important;
        }

        .select2-container .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #bd2130 !important;
            background-color: transparent !important;
        }

        /* Ensure container expands properly and search box starts on a new line or fits nicely */
        .select2-container .select2-selection--multiple {
            height: auto !important;
            min-height: 38px !important;
        }

        .select2-container .select2-selection--multiple .select2-search--inline {
            display: block !important;
            width: 100% !important;
            float: none !important;
            margin: 0 !important;
        }

        .select2-container .select2-selection--multiple .select2-selection__choice + .select2-search--inline {
            margin-top: 6px !important;
            margin-bottom: 6px !important;
        }

        .select2-container .select2-selection--multiple .select2-search__field {
            width: 100% !important;
            margin: 0 !important;
            padding: 6px 8px !important;
            height: 36px !important;
            box-sizing: border-box !important;
            line-height: 24px !important;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed" data-preloader-duration="<?= (int) ($appSetting['preloader_duration_ms'] ?? 500); ?>">
<div class="wrapper">
    <div class="preloader flex-column justify-content-center align-items-center">
        <div class="app-preloader-brand animation__shake">
            <?php if (! empty($globalSetting['logo_url'] ?? '')): ?>
                <img src="<?= esc(media_url((string) $globalSetting['logo_url'])); ?>" alt="Logo <?= esc($appName); ?>" class="app-preloader-logo">
            <?php else: ?>
                <span class="app-preloader-fallback"><?= esc(strtoupper(substr($appName, 0, 2))); ?></span>
            <?php endif; ?>
            <div class="app-preloader-text">
                <span class="app-preloader-name"><?= esc($appName); ?></span>
                <?php if ($preloaderSubtitle !== ''): ?>
                    <small class="app-preloader-subtitle"><?= esc($preloaderSubtitle); ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="app-preloader-bar" aria-hidden="true"><span></span></div>
    </div>

    <?= $this->include('layouts/admin/navbar'); ?>
    <?= $this->include('layouts/admin/sidebar'); ?>
    <?= $this->include('layouts/admin/content'); ?>
    <?= $this->include('layouts/admin/footer'); ?>
</div>
<?= $this->include('layouts/admin/ai_widget'); ?>
<?= $this->include('layouts/admin/scripts'); ?>
</body>
</html>
