<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= esc($title ?? $pageTitle ?? 'Panel Manajemen'); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php
                $flashMessage = session()->getFlashdata('message');
                $flashSuccess = session()->getFlashdata('success');
                $flashError   = session()->getFlashdata('error');
                $flashWarning = session()->getFlashdata('warning');
                $flashInfo    = session()->getFlashdata('info');

                $successMsg = $flashMessage ?: $flashSuccess;
            ?>
            <?php if ($successMsg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> <?= esc($successMsg); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif ($flashError): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> <?= esc($flashError); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif ($flashWarning): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-1"></i> <?= esc($flashWarning); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif ($flashInfo): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle mr-1"></i> <?= esc($flashInfo); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php
                $currentPath = trim(uri_string(), '/');
                $isProfilMenuAnnouncementActive = date('Y-m-d') <= '2027-01-28' && $currentPath !== 'admin/profil';
            ?>
            <?php if ($isProfilMenuAnnouncementActive): ?>
                <div id="profilMenuAnnouncementBanner" class="alert alert-info alert-dismissible fade show shadow-sm d-none" role="alert">
                    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
                        <div>
                            <span class="badge badge-light text-info font-weight-bold mr-1">MENU BARU</span>
                            <strong>Profil Saya</strong> kini tersedia! Anda dapat memperbarui nama, email, dan mengunggah foto formal secara mandiri melalui menu akun di pojok kanan atas.
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="<?= site_url('/admin/profil'); ?>" class="btn btn-sm btn-light text-info font-weight-bold mr-2">
                                <i class="fas fa-id-card mr-1"></i> Buka Profil Saya
                            </a>
                            <button type="button" class="close position-static p-0 ml-1" id="dismissProfilMenuAnnouncement" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
                <script>
                (function () {
                    try {
                        const seen = localStorage.getItem('psriau_profil_menu_seen_v1') === '1';
                        const dismissed = localStorage.getItem('psriau_profil_menu_banner_dismissed_v1') === '1';
                        if (seen) {
                            document.querySelectorAll('.js-profil-new-badge').forEach(function (el) {
                                el.classList.add('d-none');
                            });
                        }
                        const banner = document.getElementById('profilMenuAnnouncementBanner');
                        if (banner && !seen && !dismissed) {
                            banner.classList.remove('d-none');
                        }
                        const dismissBtn = document.getElementById('dismissProfilMenuAnnouncement');
                        if (dismissBtn && banner) {
                            dismissBtn.addEventListener('click', function () {
                                localStorage.setItem('psriau_profil_menu_banner_dismissed_v1', '1');
                                banner.classList.add('d-none');
                            });
                        }
                    } catch (e) {}
                })();
                </script>
            <?php endif; ?>

            <?= $this->renderSection('content'); ?>
        </div>
    </section>
</div>
