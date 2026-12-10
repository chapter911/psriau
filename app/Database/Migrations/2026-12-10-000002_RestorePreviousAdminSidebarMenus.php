<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RestorePreviousAdminSidebarMenus extends Migration
{
    public function up()
    {
        $db = $this->db;

        if (! $db->tableExists('menu_lv1') || ! $db->tableExists('menu_lv2') || ! $db->tableExists('menu_lv3')) {
            return;
        }

        // 1. Snapshot seluruh hak akses saat ini berdasarkan normalized link
        $hasMenuAkses = $db->tableExists('menu_akses');
        $roleColumn   = ($hasMenuAkses && $db->fieldExists('role_id', 'menu_akses')) ? 'role_id' : 'group_id';

        $aksesByMenuId = [];
        if ($hasMenuAkses) {
            $aksesRows = $db->table('menu_akses')->get()->getResultArray();
            foreach ($aksesRows as $row) {
                $mId = (string) ($row['menu_id'] ?? '');
                $rId = (int) ($row[$roleColumn] ?? 0);
                if ($mId === '' || $rId <= 0) {
                    continue;
                }
                $aksesByMenuId[$mId][$rId] = [
                    'FiturAdd'      => (int) ($row['FiturAdd'] ?? 0),
                    'FiturEdit'     => (int) ($row['FiturEdit'] ?? 0),
                    'FiturDelete'   => (int) ($row['FiturDelete'] ?? 0),
                    'FiturExport'   => (int) ($row['FiturExport'] ?? 0),
                    'FiturImport'   => (int) ($row['FiturImport'] ?? 0),
                    'FiturApproval' => (int) ($row['FiturApproval'] ?? 0),
                ];
            }
        }

        $aksesByLink = [];
        foreach (['menu_lv1', 'menu_lv2', 'menu_lv3'] as $table) {
            $rows = $db->table($table)->get()->getResultArray();
            foreach ($rows as $row) {
                $mId  = (string) ($row['id'] ?? '');
                $link = $this->normalizeLink((string) ($row['link'] ?? ''));
                if ($link === '' || $link === '#' || $link === '/') {
                    continue;
                }
                if (isset($aksesByMenuId[$mId])) {
                    foreach ($aksesByMenuId[$mId] as $rId => $perms) {
                        if (! isset($aksesByLink[$link][$rId])) {
                            $aksesByLink[$link][$rId] = $perms;
                        } else {
                            foreach ($perms as $k => $v) {
                                $aksesByLink[$link][$rId][$k] = max($aksesByLink[$link][$rId][$k], $v);
                            }
                        }
                    }
                }
            }
        }

        $superAdminRoleIds = $this->resolveSuperAdminRoleIds($db);
        $hasOldIconCol     = $db->fieldExists('old_icon', 'menu_lv1');
        $hasLv2IsActive    = $db->fieldExists('is_active', 'menu_lv2');

        $blueprint = $this->getOriginalMenuBlueprint();

        $db->transStart();

        $db->table('menu_lv3')->emptyTable();
        $db->table('menu_lv2')->emptyTable();
        $db->table('menu_lv1')->emptyTable();
        if ($hasMenuAkses) {
            $db->table('menu_akses')->emptyTable();
        }

        $newAksesBuffer = [];
        $grantRole = static function (array &$buffer, int $roleId, string $menuId, array $perms): void {
            if (! isset($buffer[$roleId][$menuId])) {
                $buffer[$roleId][$menuId] = $perms;
            } else {
                foreach ($perms as $k => $v) {
                    $buffer[$roleId][$menuId][$k] = max($buffer[$roleId][$menuId][$k], $v);
                }
            }
        };

        $fullPerms = [
            'FiturAdd'      => 1,
            'FiturEdit'     => 1,
            'FiturDelete'   => 1,
            'FiturExport'   => 1,
            'FiturImport'   => 1,
            'FiturApproval' => 1,
        ];
        $viewOnlyPerms = [
            'FiturAdd'      => 0,
            'FiturEdit'     => 0,
            'FiturDelete'   => 0,
            'FiturExport'   => 0,
            'FiturImport'   => 0,
            'FiturApproval' => 0,
        ];

        $lv1Order = 1;
        foreach ($blueprint as $lv1) {
            $lv1Id   = str_pad((string) $lv1Order, 2, '0', STR_PAD_LEFT);
            $lv1Link = (string) ($lv1['link'] ?? '#');

            $lv1Insert = [
                'id'       => $lv1Id,
                'label'    => $lv1['label'],
                'link'     => $lv1Link,
                'icon'     => $lv1['icon'],
                'ordering' => $lv1Order,
            ];
            if ($hasOldIconCol) {
                $lv1Insert['old_icon'] = null;
            }
            $db->table('menu_lv1')->insert($lv1Insert);

            foreach ($superAdminRoleIds as $saRoleId) {
                $grantRole($newAksesBuffer, $saRoleId, $lv1Id, $fullPerms);
            }

            $normLv1Link = $this->normalizeLink($lv1Link);
            if ($normLv1Link !== '' && $normLv1Link !== '#' && $normLv1Link !== '/' && isset($aksesByLink[$normLv1Link])) {
                foreach ($aksesByLink[$normLv1Link] as $rId => $perms) {
                    $grantRole($newAksesBuffer, (int) $rId, $lv1Id, $perms);
                }
            }

            $lv2Order = 1;
            foreach ($lv1['children'] ?? [] as $lv2) {
                $lv2Id   = $lv1Id . '-' . str_pad((string) $lv2Order, 2, '0', STR_PAD_LEFT);
                $lv2Link = (string) ($lv2['link'] ?? '#');

                $lv2Insert = [
                    'id'       => $lv2Id,
                    'label'    => $lv2['label'],
                    'link'     => $lv2Link,
                    'icon'     => $lv2['icon'] ?? 'far fa-circle',
                    'header'   => $lv1Id,
                    'ordering' => $lv2Order,
                ];
                if ($hasLv2IsActive) {
                    $lv2Insert['is_active'] = 1;
                }
                $db->table('menu_lv2')->insert($lv2Insert);

                foreach ($superAdminRoleIds as $saRoleId) {
                    $grantRole($newAksesBuffer, $saRoleId, $lv2Id, $fullPerms);
                }

                $normLv2Link = $this->normalizeLink($lv2Link);
                if ($normLv2Link !== '' && $normLv2Link !== '#' && $normLv2Link !== '/' && isset($aksesByLink[$normLv2Link])) {
                    foreach ($aksesByLink[$normLv2Link] as $rId => $perms) {
                        $grantRole($newAksesBuffer, (int) $rId, $lv2Id, $perms);
                        $grantRole($newAksesBuffer, (int) $rId, $lv1Id, $viewOnlyPerms);
                    }
                }

                $lv3Order = 1;
                foreach ($lv2['children'] ?? [] as $lv3) {
                    $lv3Id   = $lv2Id . '-' . str_pad((string) $lv3Order, 2, '0', STR_PAD_LEFT);
                    $lv3Link = (string) ($lv3['link'] ?? '#');

                    $db->table('menu_lv3')->insert([
                        'id'       => $lv3Id,
                        'label'    => $lv3['label'],
                        'icon'     => $lv3['icon'] ?? 'far fa-dot-circle',
                        'link'     => $lv3Link,
                        'header'   => $lv2Id,
                        'ordering' => $lv3Order,
                    ]);

                    foreach ($superAdminRoleIds as $saRoleId) {
                        $grantRole($newAksesBuffer, $saRoleId, $lv3Id, $fullPerms);
                    }

                    $normLv3Link = $this->normalizeLink($lv3Link);
                    if ($normLv3Link !== '' && $normLv3Link !== '#' && $normLv3Link !== '/' && isset($aksesByLink[$normLv3Link])) {
                        foreach ($aksesByLink[$normLv3Link] as $rId => $perms) {
                            $grantRole($newAksesBuffer, (int) $rId, $lv3Id, $perms);
                            $grantRole($newAksesBuffer, (int) $rId, $lv2Id, $viewOnlyPerms);
                            $grantRole($newAksesBuffer, (int) $rId, $lv1Id, $viewOnlyPerms);
                        }
                    }

                    $lv3Order++;
                }

                $lv2Order++;
            }

            $lv1Order++;
        }

        if ($hasMenuAkses && ! empty($newAksesBuffer)) {
            $hasApprovalCol = $db->fieldExists('FiturApproval', 'menu_akses');
            $batchRows      = [];
            foreach ($newAksesBuffer as $rId => $menus) {
                foreach ($menus as $mId => $perms) {
                    $row = [
                        $roleColumn   => (int) $rId,
                        'menu_id'     => (string) $mId,
                        'FiturAdd'    => (int) ($perms['FiturAdd'] ?? 0),
                        'FiturEdit'   => (int) ($perms['FiturEdit'] ?? 0),
                        'FiturDelete' => (int) ($perms['FiturDelete'] ?? 0),
                        'FiturExport' => (int) ($perms['FiturExport'] ?? 0),
                        'FiturImport' => (int) ($perms['FiturImport'] ?? 0),
                    ];
                    if ($hasApprovalCol) {
                        $row['FiturApproval'] = (int) ($perms['FiturApproval'] ?? 0);
                    }
                    $batchRows[] = $row;
                }
            }

            foreach (array_chunk($batchRows, 200) as $chunk) {
                $db->table('menu_akses')->insertBatch($chunk);
            }
        }

        $db->transComplete();

        // Hapus kolom `section` jika ada
        if ($db->fieldExists('section', 'menu_lv1')) {
            $this->forge->dropColumn('menu_lv1', 'section');
        }
    }

    public function down()
    {
        // Tidak perlu aksi khusus
    }

    private function normalizeLink(string $link): string
    {
        $trimmed = strtolower(trim($link));
        if ($trimmed === '' || $trimmed === '#' || $trimmed === '/') {
            return $trimmed;
        }

        return trim($trimmed, '/');
    }

    /**
     * @return int[]
     */
    private function resolveSuperAdminRoleIds($db): array
    {
        $ids = [1];
        if ($db->tableExists('mst_role')) {
            $rows = $db->table('mst_role')->get()->getResultArray();
            foreach ($rows as $row) {
                $name = strtolower(trim((string) ($row['nama_role'] ?? $row['role'] ?? $row['name'] ?? '')));
                if (in_array($name, ['super administrator', 'super_administrator', 'super-admin', 'superadmin'], true)) {
                    $ids[] = (int) ($row['id'] ?? 1);
                }
            }
        }

        return array_values(array_unique(array_filter($ids, static fn (int $id): bool => $id > 0)));
    }

    private function getOriginalMenuBlueprint(): array
    {
        return [
            [
                'label'    => 'Dashboard',
                'link'     => 'admin',
                'icon'     => 'fas fa-school',
                'children' => [],
            ],
            [
                'label'    => 'Map',
                'link'     => '#',
                'icon'     => 'fas fa-map-marked-alt',
                'children' => [
                    ['label' => 'Sebaran Sekolah', 'link' => 'admin/map', 'icon' => 'fas fa-school'],
                    ['label' => 'Rencana Perjalanan', 'link' => 'admin/map/perjalanan', 'icon' => 'fas fa-route'],
                ],
            ],
            [
                'label'    => 'Halaman Utama',
                'link'     => '#',
                'icon'     => 'fas fa-home',
                'children' => [
                    ['label' => 'Pengaturan Halaman', 'link' => 'admin/pengaturan-home', 'icon' => 'far fa-circle'],
                    ['label' => 'Kelola Acara', 'link' => 'admin/acara', 'icon' => 'far fa-circle'],
                    ['label' => 'Kelola Berita', 'link' => 'admin/berita', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Kontrak',
                'link'     => '#',
                'icon'     => 'fas fa-file-signature',
                'children' => [
                    ['label' => 'Paket', 'link' => 'admin/kontrak/paket', 'icon' => 'far fa-circle'],
                    [
                        'label'    => 'Simak',
                        'link'     => '#',
                        'icon'     => 'far fa-circle',
                        'children' => [
                            ['label' => 'Konstruksi', 'link' => 'admin/kontrak/simak/konstruksi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Konsultasi', 'link' => 'admin/kontrak/simak/konsultasi', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    ['label' => 'SURKET KINERJA TA', 'link' => 'admin/kontrak/surket-kinerja-ta', 'icon' => 'fas fa-file-signature'],
                    ['label' => 'BAST', 'link' => 'admin/kontrak/bast', 'icon' => 'fas fa-file-contract'],
                ],
            ],
            [
                'label'    => 'Laporan',
                'link'     => '#',
                'icon'     => 'fas fa-clipboard-list',
                'children' => [
                    ['label' => 'Harian', 'link' => 'admin/laporan/harian', 'icon' => 'fas fa-calendar-day'],
                    ['label' => 'Mingguan', 'link' => 'admin/laporan/mingguan', 'icon' => 'fas fa-file-alt'],
                    ['label' => 'RAB', 'link' => 'admin/laporan/rab-gedung', 'icon' => 'fas fa-calculator'],
                    ['label' => 'Rekapitulasi Mingguan', 'link' => 'admin/laporan/rekap-mingguan', 'icon' => 'fas fa-chart-bar'],
                    ['label' => 'Laporan Lapangan', 'link' => 'admin/laporan/lapangan', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Swakelola',
                'link'     => '#',
                'icon'     => 'fas fa-hands-helping',
                'children' => [
                    ['label' => 'Paket Kegiatan', 'link' => 'admin/swakelola/paket', 'icon' => 'fas fa-folder-open'],
                    ['label' => 'Checklist Dokumen', 'link' => 'admin/swakelola/dokumen', 'icon' => 'fas fa-tasks'],
                    ['label' => 'Realisasi Anggaran', 'link' => 'admin/swakelola/realisasi', 'icon' => 'fas fa-money-bill-wave'],
                    ['label' => 'Rekapitulasi & Laporan', 'link' => 'admin/swakelola/laporan', 'icon' => 'fas fa-chart-pie'],
                    ['label' => 'Daftar Perjadin', 'link' => 'admin/swakelola/perjadin', 'icon' => 'fas fa-plane-departure'],
                ],
            ],
            [
                'label'    => 'Dokumentasi',
                'link'     => '#',
                'icon'     => 'fas fa-images',
                'children' => [
                    ['label' => 'Kegiatan', 'link' => 'admin/dokumentasi/kegiatan-lapangan', 'icon' => 'far fa-circle'],
                    ['label' => 'Watermark Foto', 'link' => 'admin/dokumentasi/watermark-foto', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'ATK & Supplies',
                'link'     => '#',
                'icon'     => 'fas fa-boxes',
                'children' => [
                    ['label' => 'Pengadaan & SPJ', 'link' => 'admin/atk/pengadaan', 'icon' => 'fas fa-shopping-cart'],
                    ['label' => 'Katalog Barang & Harga', 'link' => 'admin/atk/katalog', 'icon' => 'fas fa-tags'],
                    ['label' => 'Penyedia (Vendor)', 'link' => 'admin/atk/penyedia', 'icon' => 'fas fa-store'],
                    ['label' => 'Rekapitulasi & Laporan', 'link' => 'admin/atk/laporan', 'icon' => 'fas fa-chart-bar'],
                ],
            ],
            [
                'label'    => 'Surat-surat',
                'link'     => '#',
                'icon'     => 'fas fa-envelope',
                'children' => [
                    ['label' => 'Lupa Absen', 'link' => 'admin/surat/lupa-absen', 'icon' => 'far fa-circle'],
                    ['label' => 'Cuti', 'link' => 'admin/surat/cuti', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Perjalanan Dinas',
                'link'     => '#',
                'icon'     => 'fas fa-plane-departure',
                'children' => [
                    ['label' => 'Laporan Pelaksanaan', 'link' => 'admin/surat/perjalanan-dinas', 'icon' => 'far fa-clipboard'],
                    ['label' => 'Disposisi', 'link' => 'admin/surat/perjalanan-dinas/disposisi', 'icon' => 'far fa-file-alt'],
                    ['label' => 'Nota Dinas', 'link' => 'admin/surat/perjalanan-dinas/nota-dinas', 'icon' => 'far fa-sticky-note'],
                    ['label' => 'Surat Tugas', 'link' => 'admin/surat/perjalanan-dinas/surat-tugas', 'icon' => 'far fa-id-card'],
                ],
            ],
            [
                'label'    => 'Konsultan Individual',
                'link'     => '#',
                'icon'     => 'fas fa-user-tie',
                'children' => [
                    ['label' => 'Kontrak', 'link' => 'admin/konsultan-individual/kontrak', 'icon' => 'far fa-circle'],
                    ['label' => 'Laporan Bulanan', 'link' => 'admin/konsultan-individual/laporan-bulanan', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Inventarisasi',
                'link'     => '#',
                'icon'     => 'fas fa-warehouse',
                'children' => [
                    ['label' => 'Daftar Barang', 'link' => 'admin/inventaris/barang', 'icon' => 'fas fa-boxes'],
                    ['label' => 'Inventaris Kantor', 'link' => 'admin/inventaris/dbr', 'icon' => 'fas fa-building'],
                    ['label' => 'Pinjam Pakai Aset', 'link' => 'admin/inventaris/pinjam-pakai', 'icon' => 'fas fa-handshake'],
                    ['label' => 'Inventaris Sekolah', 'link' => 'admin/inventaris/sekolah', 'icon' => 'fas fa-school'],
                    ['label' => 'Aset Tidak Terdata', 'link' => 'admin/inventaris/tidak-terdata', 'icon' => 'fas fa-box-open'],
                    ['label' => 'Audit & Stock Opname', 'link' => 'admin/inventaris/audit', 'icon' => 'fas fa-clipboard-check'],
                    ['label' => 'Pengaturan Dokumen', 'link' => 'admin/inventaris/pengaturan', 'icon' => 'fas fa-sliders-h'],
                    ['label' => 'Pemeliharaan Aset', 'link' => 'admin/inventaris/pemeliharaan', 'icon' => 'fas fa-tools'],
                    ['label' => 'Penempatan BMN', 'link' => 'admin/inventaris/penempatan', 'icon' => 'fas fa-map-marker-alt'],
                    [
                        'label'    => 'BMN Sekolah Rakyat',
                        'link'     => 'admin/inventaris/sekolah-rakyat/barang',
                        'icon'     => 'fas fa-school',
                        'children' => [
                            ['label' => 'Daftar Barang', 'link' => 'admin/inventaris/sekolah-rakyat/barang', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Dokumentasi Foto', 'link' => 'admin/inventaris/sekolah-rakyat/foto', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Rekapitulasi & Nilai', 'link' => 'admin/inventaris/sekolah-rakyat/rekapitulasi', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Master',
                'link'     => '#',
                'icon'     => 'fas fa-boxes',
                'children' => [
                    ['label' => 'Kop Surat', 'link' => 'admin/master/kop-surat', 'icon' => 'far fa-circle'],
                    ['label' => 'Sekolah', 'link' => 'admin/master/sekolah', 'icon' => 'fas fa-school'],
                    [
                        'label'    => 'Wilayah Administratif',
                        'link'     => 'admin/master/wilayah',
                        'icon'     => 'far fa-circle',
                        'children' => [
                            ['label' => 'Provinsi', 'link' => 'admin/master/provinsi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kabupaten', 'link' => 'admin/master/kabupaten', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kecamatan', 'link' => 'admin/master/kecamatan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kelurahan', 'link' => 'admin/master/kelurahan', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    ['label' => 'Pegawai', 'link' => 'admin/master/pegawai', 'icon' => 'far fa-circle'],
                    ['label' => 'Jabatan', 'link' => 'admin/master/jabatan', 'icon' => 'far fa-circle'],
                    [
                        'label'    => 'Simak',
                        'link'     => '#',
                        'icon'     => 'far fa-circle',
                        'children' => [
                            ['label' => 'Konstruksi', 'link' => 'admin/master/simak/konstruksi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Konsultasi', 'link' => 'admin/master/simak/konsultasi', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    ['label' => 'Paket', 'link' => 'admin/master/paket', 'icon' => 'far fa-circle'],
                    ['label' => 'Dasar SPT', 'link' => 'admin/master/dasar-spt', 'icon' => 'far fa-circle'],
                    ['label' => 'Transportasi', 'link' => 'admin/master/transportasi', 'icon' => 'far fa-circle'],
                    [
                        'label'    => 'Biaya',
                        'link'     => '#',
                        'icon'     => 'far fa-circle',
                        'children' => [
                            ['label' => 'Transportasi', 'link' => 'admin/master/biaya/transportasi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Penginapan', 'link' => 'admin/master/biaya/penginapan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Harian Personel', 'link' => 'admin/master/biaya/harian', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    ['label' => 'Mata Anggaran', 'link' => 'admin/master/mata-anggaran', 'icon' => 'far fa-circle'],
                    ['label' => 'Struktur Organisasi', 'link' => 'admin/master/struktur-organisasi', 'icon' => 'far fa-circle'],
                    ['label' => 'Tanggal Merah', 'link' => 'admin/master/tanggal-merah', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Pengaturan',
                'link'     => '#',
                'icon'     => 'fas fa-cog',
                'children' => [
                    ['label' => 'User', 'link' => 'admin/utility/user', 'icon' => 'far fa-circle'],
                    ['label' => 'User Role', 'link' => 'admin/utility/user-group', 'icon' => 'far fa-circle'],
                    ['label' => 'Application', 'link' => 'admin/pengaturan/application', 'icon' => 'far fa-circle'],
                    ['label' => 'Menus', 'link' => 'admin/pengaturan/menus', 'icon' => 'far fa-circle'],
                    ['label' => 'API', 'link' => 'admin/pengaturan/api', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'KOMPU',
                'link'     => '#',
                'icon'     => 'fas fa-bullhorn',
                'children' => [
                    ['label' => 'Media Sosial Satker', 'link' => 'admin/kompu/sosmed', 'icon' => 'far fa-circle'],
                    ['label' => 'Log Pengiriman Kredensial', 'link' => 'admin/kompu/log-kredensial', 'icon' => 'far fa-circle'],
                    ['label' => 'Pengaturan', 'link' => 'admin/kompu/pengaturan', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'History',
                'link'     => '#',
                'icon'     => 'fas fa-history',
                'children' => [
                    ['label' => 'Activity History', 'link' => 'admin/history', 'icon' => 'far fa-circle'],
                    ['label' => 'Login History', 'link' => 'admin/history/login', 'icon' => 'far fa-circle'],
                ],
            ],
            [
                'label'    => 'Tutorial / Flowchart',
                'link'     => 'admin/tutorial',
                'icon'     => 'fas fa-sitemap',
                'children' => [],
            ],
        ];
    }
}
