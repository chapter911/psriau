<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <?php $appLogo = $globalSetting['logo_url'] ?? ''; ?>
    <a href="<?= site_url('/admin'); ?>" class="brand-link d-flex align-items-center">
        <?php if (! empty($appLogo)): ?>
            <img src="<?= esc($appLogo); ?>" alt="Logo <?= esc($globalSetting['official_name'] ?? 'Satker PPS Kementerian PU'); ?>" class="brand-image-custom">
        <?php else: ?>
            <span class="brand-fallback">SP</span>
        <?php endif; ?>
        <span class="brand-text font-weight-light">Prasarana Strategis</span>
    </a>

    <div class="sidebar">
        <div class="form-inline mt-2 px-1">
            <div class="input-group input-group-sm" data-widget="sidebar-search" data-not-found-text="Menu tidak ditemukan">
                <input class="form-control form-control-sidebar" type="search" placeholder="Cari menu..." aria-label="Cari menu">
                <div class="input-group-append">
                    <button class="btn btn-sidebar" type="button" aria-label="Cari">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>
        <nav class="mt-2">
            <?php
                $path = trim(uri_string(), '/');
                $sidebarMenus = $adminSidebarMenus ?? [];

                $menuUrlResolver = static function (?string $url, bool $isTree = false): string {
                    $trimmed = trim((string) $url);
                    if ($trimmed === '' || $trimmed === '#') {
                        return '#';
                    }

                    if ($isTree && $trimmed === '/') {
                        return '#';
                    }

                    if (preg_match('/^https?:\/\//i', $trimmed) === 1) {
                        return $trimmed;
                    }

                    return site_url('/' . ltrim($trimmed, '/'));
                };

                $matchesPattern = static function (?string $pattern, string $currentPath): bool {
                    if ($pattern === null || $pattern === '') {
                        return false;
                    }

                    $normalizedPattern = trim($pattern, '/');

                    if (str_ends_with($normalizedPattern, '*')) {
                        $prefix = rtrim(substr($normalizedPattern, 0, -1), '/');
                        if ($prefix === '') {
                            return false;
                        }

                        if ($currentPath === $prefix) {
                            return true;
                        }

                        // Specific exclusion for sibling submenus under perjalanan-dinas
                        if ($prefix === 'admin/surat/perjalanan-dinas') {
                            if (strpos($currentPath, 'admin/surat/perjalanan-dinas/disposisi') === 0 ||
                                strpos($currentPath, 'admin/surat/perjalanan-dinas/surat-tugas') === 0 ||
                                strpos($currentPath, 'admin/surat/perjalanan-dinas/nota-dinas') === 0) {
                                return false;
                            }
                        }

                        return strpos($currentPath, $prefix . '/') === 0;
                    }

                    return $currentPath === $normalizedPattern;
                };

                $hasActiveChild = static function (array $children, string $currentPath) use (&$hasActiveChild, $matchesPattern): bool {
                    foreach ($children as $child) {
                        if ($matchesPattern($child['active_pattern'] ?? null, $currentPath)) {
                            return true;
                        }

                        if (! empty($child['children']) && $hasActiveChild($child['children'], $currentPath)) {
                            return true;
                        }
                    }

                    return false;
                };

                $renderMenuItems = static function (array $menus, bool $isSubmenu = false) use (&$renderMenuItems, $path, $menuUrlResolver, $matchesPattern, $hasActiveChild): void {
                    $ulClass = $isSubmenu ? 'nav nav-treeview' : 'nav nav-pills nav-sidebar flex-column';
                    $ulAttrs = $isSubmenu ? '' : ' data-widget="treeview" role="menu" data-accordion="false"';

                    echo '<ul class="' . $ulClass . '"' . $ulAttrs . '>';

                    $lastSection = null;
                    foreach ($menus as $menu) {
                        if (! $isSubmenu) {
                            $section = trim((string) ($menu['section'] ?? ''));
                            if ($section !== '' && $section !== $lastSection) {
                                echo '<li class="nav-header">' . esc($section) . '</li>';
                                $lastSection = $section;
                            }
                        }

                        $children = $menu['children'] ?? [];
                        $selfActive = $matchesPattern($menu['active_pattern'] ?? null, $path);
                        $childActive = ! empty($children) && $hasActiveChild($children, $path);
                        $isExpanded = $selfActive || $childActive;
                        $isTree = ! empty($children);
                        $menuIcon = trim((string) ($menu['icon'] ?? '')) !== '' ? $menu['icon'] : ($isSubmenu ? 'far fa-circle' : 'fas fa-circle');

                        if ($isTree) {
                            echo '<li class="nav-item has-treeview ' . ($isExpanded ? 'menu-open' : '') . '">';
                            echo '<a href="' . esc($menuUrlResolver($menu['url'] ?? null, true)) . '" class="nav-link ' . ($selfActive ? 'active' : '') . '">';
                            echo '<i class="nav-icon ' . esc($menuIcon) . '"></i>';
                            echo '<p>' . esc((string) ($menu['label'] ?? 'Menu')) . '<i class="right fas fa-angle-left"></i></p>';
                            echo '</a>';
                            $renderMenuItems($children, true);
                            echo '</li>';

                            continue;
                        }

                        echo '<li class="nav-item">';
                        echo '<a href="' . esc($menuUrlResolver($menu['url'] ?? null, false)) . '" class="nav-link ' . ($selfActive ? 'active' : '') . '">';
                        echo '<i class="nav-icon ' . esc($menuIcon) . '"></i>';
                        echo '<p>' . esc((string) ($menu['label'] ?? 'Menu')) . '</p>';
                        echo '</a>';
                        echo '</li>';
                    }

                    echo '</ul>';
                };
            ?>
            <?php $renderMenuItems($sidebarMenus); ?>
        </nav>
    </div>
</aside>
