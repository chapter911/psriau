<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReorganizeAdminSidebarMenus extends Migration
{
    public function up()
    {
        $db = $this->db;

        if (! $db->tableExists('menu_lv1') || ! $db->tableExists('menu_lv2') || ! $db->tableExists('menu_lv3')) {
            return;
        }

        // 1. Tambahkan kolom `section` pada `menu_lv1` jika belum ada
        if (! $db->fieldExists('section', 'menu_lv1')) {
            $this->forge->addColumn('menu_lv1', [
                'section' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'ordering',
                ],
            ]);
        }

        // 2. Snapshot seluruh hak akses lama berdasarkan normalized link (dan id)
        $hasMenuAkses = $db->tableExists('menu_akses');
        $roleColumn   = ($hasMenuAkses && $db->fieldExists('role_id', 'menu_akses')) ? 'role_id' : 'group_id';

        $aksesByMenuId = [];
        $allRoleIds    = [];
        if ($hasMenuAkses) {
            $aksesRows = $db->table('menu_akses')->get()->getResultArray();
            foreach ($aksesRows as $row) {
                $mId = (string) ($row['menu_id'] ?? '');
                $rId = (int) ($row[$roleColumn] ?? 0);
                if ($mId === '' || $rId <= 0) {
                    continue;
                }
                $allRoleIds[$rId] = true;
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

        // Petakan link -> hak akses per role dari ketiga tabel menu
        $aksesByLink = [];
        $existingLinks = [];
        foreach (['menu_lv1', 'menu_lv2', 'menu_lv3'] as $table) {
            $rows = $db->table($table)->get()->getResultArray();
            foreach ($rows as $row) {
                $mId  = (string) ($row['id'] ?? '');
                $link = $this->normalizeLink((string) ($row['link'] ?? ''));
                if ($link === '' || $link === '#' || $link === '/') {
                    continue;
                }
                $existingLinks[$link] = $row;
                if (isset($aksesByMenuId[$mId])) {
                    foreach ($aksesByMenuId[$mId] as $rId => $perms) {
                        if (! isset($aksesByLink[$link][$rId])) {
                            $aksesByLink[$link][$rId] = $perms;
                        } else {
                            // Gabungkan permission dengan OR agar tidak ada hak akses yang hilang
                            foreach ($perms as $k => $v) {
                                $aksesByLink[$link][$rId][$k] = max($aksesByLink[$link][$rId][$k], $v);
                            }
                        }
                    }
                }
            }
        }

        // 3. Definisikan struktur menu baru yang rapi (7 section, 21 menu Lv1, maks 3 level)
        $blueprint = $this->getMenuBlueprint();

        // Kumpulkan semua link yang sudah tercakup di blueprint
        $blueprintLinks = [];
        foreach ($blueprint as $lv1) {
            $l1 = $this->normalizeLink((string) ($lv1['link'] ?? ''));
            if ($l1 !== '' && $l1 !== '#') {
                $blueprintLinks[$l1] = true;
            }
            foreach ($lv1['children'] ?? [] as $lv2) {
                $l2 = $this->normalizeLink((string) ($lv2['link'] ?? ''));
                if ($l2 !== '' && $l2 !== '#') {
                    $blueprintLinks[$l2] = true;
                }
                foreach ($lv2['children'] ?? [] as $lv3) {
                    $l3 = $this->normalizeLink((string) ($lv3['link'] ?? ''));
                    if ($l3 !== '' && $l3 !== '#') {
                        $blueprintLinks[$l3] = true;
                    }
                }
            }
        }

        // Deteksi apakah ada menu kustom (di luar blueprint) agar tetap dipertahankan
        $customLeafItems = [];
        foreach ($existingLinks as $normLink => $row) {
            if (! isset($blueprintLinks[$normLink]) && $normLink !== 'admin/master/wilayah') {
                $customLeafItems[$normLink] = [
                    'label' => (string) ($row['label'] ?? 'Menu Tambahan'),
                    'link'  => $normLink,
                    'icon'  => ! empty($row['icon']) ? (string) $row['icon'] : 'far fa-circle',
                ];
            }
        }

        $superAdminRoleIds = $this->resolveSuperAdminRoleIds($db);
        $hasOldIconCol     = $db->fieldExists('old_icon', 'menu_lv1');
        $hasLv2IsActive    = $db->fieldExists('is_active', 'menu_lv2');

        $db->transStart();

        // Bersihkan tabel menu dan menu_akses sebelum membangun ulang secara atomik
        $db->table('menu_lv3')->emptyTable();
        $db->table('menu_lv2')->emptyTable();
        $db->table('menu_lv1')->emptyTable();
        if ($hasMenuAkses) {
            $db->table('menu_akses')->emptyTable();
        }

        $newAksesBuffer = []; // [roleId][menuId] => perms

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
                'section'  => $lv1['section'],
            ];
            if ($hasOldIconCol) {
                $lv1Insert['old_icon'] = null;
            }
            $db->table('menu_lv1')->insert($lv1Insert);

            foreach ($superAdminRoleIds as $saRoleId) {
                $grantRole($newAksesBuffer, $saRoleId, $lv1Id, $fullPerms);
            }

            // Jika Lv1 adalah leaf (Dashboard, Panduan & Flowchart)
            $normLv1Link = $this->normalizeLink($lv1Link);
            if ($normLv1Link !== '' && $normLv1Link !== '#' && isset($aksesByLink[$normLv1Link])) {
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
                if ($normLv2Link !== '' && $normLv2Link !== '#' && isset($aksesByLink[$normLv2Link])) {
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
                    if ($normLv3Link !== '' && $normLv3Link !== '#' && isset($aksesByLink[$normLv3Link])) {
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

        // Jika ada menu kustom yang belum tercakup di blueprint, tambahkan di bagian akhir agar tidak hilang
        if (! empty($customLeafItems)) {
            $customLv1Id = str_pad((string) $lv1Order, 2, '0', STR_PAD_LEFT);
            $customLv1Insert = [
                'id'       => $customLv1Id,
                'label'    => 'Menu Lainnya',
                'link'     => '#',
                'icon'     => 'fas fa-ellipsis-h',
                'ordering' => $lv1Order,
                'section'  => 'SISTEM & BANTUAN',
            ];
            if ($hasOldIconCol) {
                $customLv1Insert['old_icon'] = null;
            }
            $db->table('menu_lv1')->insert($customLv1Insert);

            foreach ($superAdminRoleIds as $saRoleId) {
                $grantRole($newAksesBuffer, $saRoleId, $customLv1Id, $fullPerms);
            }

            $cOrder = 1;
            foreach ($customLeafItems as $normLink => $item) {
                $cLv2Id = $customLv1Id . '-' . str_pad((string) $cOrder, 2, '0', STR_PAD_LEFT);
                $cInsert = [
                    'id'       => $cLv2Id,
                    'label'    => $item['label'],
                    'link'     => $item['link'],
                    'icon'     => $item['icon'],
                    'header'   => $customLv1Id,
                    'ordering' => $cOrder,
                ];
                if ($hasLv2IsActive) {
                    $cInsert['is_active'] = 1;
                }
                $db->table('menu_lv2')->insert($cInsert);

                foreach ($superAdminRoleIds as $saRoleId) {
                    $grantRole($newAksesBuffer, $saRoleId, $cLv2Id, $fullPerms);
                }
                if (isset($aksesByLink[$normLink])) {
                    foreach ($aksesByLink[$normLink] as $rId => $perms) {
                        $grantRole($newAksesBuffer, (int) $rId, $cLv2Id, $perms);
                        $grantRole($newAksesBuffer, (int) $rId, $customLv1Id, $viewOnlyPerms);
                    }
                }
                $cOrder++;
            }
        }

        // 4. Tulis ulang menu_akses secara batch
        if ($hasMenuAkses && ! empty($newAksesBuffer)) {
            $hasApprovalCol = $db->fieldExists('FiturApproval', 'menu_akses');
            $batchRows      = [];
            foreach ($newAksesBuffer as $rId => $menus) {
                foreach ($menus as $mId => $perms) {
                    $row = [
                        $roleColumn    => (int) $rId,
                        'menu_id'      => (string) $mId,
                        'FiturAdd'     => (int) ($perms['FiturAdd'] ?? 0),
                        'FiturEdit'    => (int) ($perms['FiturEdit'] ?? 0),
                        'FiturDelete'  => (int) ($perms['FiturDelete'] ?? 0),
                        'FiturExport'  => (int) ($perms['FiturExport'] ?? 0),
                        'FiturImport'  => (int) ($perms['FiturImport'] ?? 0),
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
    }

    public function down()
    {
        // Rollback hanya menghapus kolom section jika diinginkan; struktur menu tetap aman dipertahankan.
        if ($this->db->tableExists('menu_lv1') && $this->db->fieldExists('section', 'menu_lv1')) {
            $this->forge->dropColumn('menu_lv1', 'section');
        }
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

    private function getMenuBlueprint(): array
    {
        return [
            // ── UTAMA ──────────────────────────────────────────────
            [
                'section'  => 'UTAMA',
                'label'    => 'Dashboard',
                'link'     => 'admin',
                'icon'     => 'fas fa-tachometer-alt',
                'children' => [],
            ],
            [
                'section'  => 'UTAMA',
                'label'    => 'Peta & Spasial',
                'link'     => '#',
                'icon'     => 'fas fa-map-marked-alt',
                'children' => [
                    ['label' => 'Sebaran Sekolah', 'link' => 'admin/map', 'icon' => 'fas fa-school'],
                    ['label' => 'Rencana Perjalanan', 'link' => 'admin/map/perjalanan', 'icon' => 'fas fa-route'],
                ],
            ],

            // ── OPERASIONAL PROYEK ─────────────────────────────────
            [
                'section'  => 'OPERASIONAL PROYEK',
                'label'    => 'Kontrak & Paket',
                'link'     => '#',
                'icon'     => 'fas fa-file-contract',
                'children' => [
                    ['label' => 'Daftar Paket', 'link' => 'admin/kontrak/paket', 'icon' => 'fas fa-box-open'],
                    ['label' => 'SIMAK Konstruksi', 'link' => 'admin/kontrak/simak/konstruksi', 'icon' => 'fas fa-hard-hat'],
                    ['label' => 'SIMAK Konsultasi', 'link' => 'admin/kontrak/simak/konsultasi', 'icon' => 'fas fa-user-tie'],
                    ['label' => 'Surket Kinerja TA', 'link' => 'admin/kontrak/surket-kinerja-ta', 'icon' => 'fas fa-file-signature'],
                    ['label' => 'BAST', 'link' => 'admin/kontrak/bast', 'icon' => 'fas fa-file-invoice'],
                ],
            ],
            [
                'section'  => 'OPERASIONAL PROYEK',
                'label'    => 'Swakelola',
                'link'     => '#',
                'icon'     => 'fas fa-hands-helping',
                'children' => [
                    ['label' => 'Paket Kegiatan', 'link' => 'admin/swakelola/paket', 'icon' => 'fas fa-project-diagram'],
                    ['label' => 'Checklist Dokumen', 'link' => 'admin/swakelola/dokumen', 'icon' => 'fas fa-tasks'],
                    ['label' => 'Realisasi Anggaran', 'link' => 'admin/swakelola/realisasi', 'icon' => 'fas fa-money-check-alt'],
                    ['label' => 'Daftar Perjadin', 'link' => 'admin/swakelola/perjadin', 'icon' => 'fas fa-plane-departure'],
                    ['label' => 'Rekapitulasi Swakelola', 'link' => 'admin/swakelola/laporan', 'icon' => 'fas fa-chart-pie'],
                ],
            ],
            [
                'section'  => 'OPERASIONAL PROYEK',
                'label'    => 'Konsultan Individual',
                'link'     => '#',
                'icon'     => 'fas fa-user-tie',
                'children' => [
                    ['label' => 'Kontrak KI', 'link' => 'admin/konsultan-individual/kontrak', 'icon' => 'fas fa-file-contract'],
                    ['label' => 'Laporan Bulanan', 'link' => 'admin/konsultan-individual/laporan-bulanan', 'icon' => 'fas fa-calendar-check'],
                ],
            ],
            [
                'section'  => 'OPERASIONAL PROYEK',
                'label'    => 'Laporan Pekerjaan',
                'link'     => '#',
                'icon'     => 'fas fa-clipboard-list',
                'children' => [
                    ['label' => 'Laporan Harian', 'link' => 'admin/laporan/harian', 'icon' => 'fas fa-calendar-day'],
                    ['label' => 'Laporan Mingguan', 'link' => 'admin/laporan/mingguan', 'icon' => 'fas fa-calendar-week'],
                    ['label' => 'Rekapitulasi Mingguan', 'link' => 'admin/laporan/rekap-mingguan', 'icon' => 'fas fa-chart-bar'],
                    ['label' => 'Laporan Lapangan', 'link' => 'admin/laporan/lapangan', 'icon' => 'fas fa-clipboard-check'],
                    ['label' => 'RAB Gedung', 'link' => 'admin/laporan/rab-gedung', 'icon' => 'fas fa-calculator'],
                ],
            ],
            [
                'section'  => 'OPERASIONAL PROYEK',
                'label'    => 'Dokumentasi',
                'link'     => '#',
                'icon'     => 'fas fa-images',
                'children' => [
                    ['label' => 'Kegiatan Lapangan', 'link' => 'admin/dokumentasi/kegiatan-lapangan', 'icon' => 'fas fa-camera'],
                    ['label' => 'Watermark Foto', 'link' => 'admin/dokumentasi/watermark-foto', 'icon' => 'fas fa-stamp'],
                ],
            ],

            // ── KEPEGAWAIAN & PERSURATAN ───────────────────────────
            [
                'section'  => 'KEPEGAWAIAN & PERSURATAN',
                'label'    => 'Perjalanan Dinas',
                'link'     => '#',
                'icon'     => 'fas fa-plane-departure',
                'children' => [
                    ['label' => 'Disposisi', 'link' => 'admin/surat/perjalanan-dinas/disposisi', 'icon' => 'fas fa-file-alt'],
                    ['label' => 'Nota Dinas', 'link' => 'admin/surat/perjalanan-dinas/nota-dinas', 'icon' => 'fas fa-sticky-note'],
                    ['label' => 'Surat Tugas', 'link' => 'admin/surat/perjalanan-dinas/surat-tugas', 'icon' => 'fas fa-id-card'],
                    ['label' => 'Laporan Pelaksanaan', 'link' => 'admin/surat/perjalanan-dinas', 'icon' => 'fas fa-clipboard'],
                ],
            ],
            [
                'section'  => 'KEPEGAWAIAN & PERSURATAN',
                'label'    => 'Surat & Kepegawaian',
                'link'     => '#',
                'icon'     => 'fas fa-envelope-open-text',
                'children' => [
                    ['label' => 'Cuti', 'link' => 'admin/surat/cuti', 'icon' => 'fas fa-calendar-minus'],
                    ['label' => 'Lupa Absen', 'link' => 'admin/surat/lupa-absen', 'icon' => 'fas fa-user-clock'],
                ],
            ],

            // ── ASET, BMN & LOGISTIK ───────────────────────────────
            [
                'section'  => 'ASET, BMN & LOGISTIK',
                'label'    => 'Inventarisasi & BMN',
                'link'     => '#',
                'icon'     => 'fas fa-warehouse',
                'children' => [
                    [
                        'label'    => 'Pendataan & Lokasi',
                        'link'     => '#',
                        'icon'     => 'fas fa-boxes',
                        'children' => [
                            ['label' => 'Daftar Barang', 'link' => 'admin/inventaris/barang', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Inventaris Kantor (DBR)', 'link' => 'admin/inventaris/dbr', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Inventaris Sekolah', 'link' => 'admin/inventaris/sekolah', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Penempatan BMN', 'link' => 'admin/inventaris/penempatan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Aset Tidak Terdata', 'link' => 'admin/inventaris/tidak-terdata', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    [
                        'label'    => 'Sirkulasi & Pemeliharaan',
                        'link'     => '#',
                        'icon'     => 'fas fa-tools',
                        'children' => [
                            ['label' => 'Pinjam Pakai Aset', 'link' => 'admin/inventaris/pinjam-pakai', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Pemeliharaan Aset', 'link' => 'admin/inventaris/pemeliharaan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Audit & Stock Opname', 'link' => 'admin/inventaris/audit', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                    ['label' => 'Pengaturan Dokumen BMN', 'link' => 'admin/inventaris/pengaturan', 'icon' => 'fas fa-file-signature'],
                ],
            ],
            [
                'section'  => 'ASET, BMN & LOGISTIK',
                'label'    => 'BMN Sekolah Rakyat',
                'link'     => '#',
                'icon'     => 'fas fa-school',
                'children' => [
                    ['label' => 'Daftar Barang SR', 'link' => 'admin/inventaris/sekolah-rakyat/barang', 'icon' => 'fas fa-list-alt'],
                    ['label' => 'Dokumentasi Foto', 'link' => 'admin/inventaris/sekolah-rakyat/foto', 'icon' => 'fas fa-camera-retro'],
                    ['label' => 'Rekapitulasi & Nilai', 'link' => 'admin/inventaris/sekolah-rakyat/rekapitulasi', 'icon' => 'fas fa-chart-line'],
                ],
            ],
            [
                'section'  => 'ASET, BMN & LOGISTIK',
                'label'    => 'ATK & Perlengkapan',
                'link'     => '#',
                'icon'     => 'fas fa-pencil-ruler',
                'children' => [
                    ['label' => 'Pengadaan & SPJ', 'link' => 'admin/atk/pengadaan', 'icon' => 'fas fa-shopping-cart'],
                    ['label' => 'Katalog Barang & Harga', 'link' => 'admin/atk/katalog', 'icon' => 'fas fa-tags'],
                    ['label' => 'Penyedia (Vendor)', 'link' => 'admin/atk/penyedia', 'icon' => 'fas fa-store'],
                    ['label' => 'Rekapitulasi ATK', 'link' => 'admin/atk/laporan', 'icon' => 'fas fa-chart-bar'],
                ],
            ],

            // ── PUBLIKASI & HUMAS ──────────────────────────────────
            [
                'section'  => 'PUBLIKASI & HUMAS',
                'label'    => 'Website Publik',
                'link'     => '#',
                'icon'     => 'fas fa-globe',
                'children' => [
                    ['label' => 'Pengaturan Halaman', 'link' => 'admin/pengaturan-home', 'icon' => 'fas fa-sliders-h'],
                    ['label' => 'Kelola Berita', 'link' => 'admin/berita', 'icon' => 'fas fa-newspaper'],
                    ['label' => 'Kelola Acara', 'link' => 'admin/acara', 'icon' => 'fas fa-calendar-alt'],
                ],
            ],
            [
                'section'  => 'PUBLIKASI & HUMAS',
                'label'    => 'KOMPU',
                'link'     => '#',
                'icon'     => 'fas fa-bullhorn',
                'children' => [
                    ['label' => 'Media Sosial Satker', 'link' => 'admin/kompu/sosmed', 'icon' => 'fas fa-share-alt'],
                    ['label' => 'Log Pengiriman Kredensial', 'link' => 'admin/kompu/log-kredensial', 'icon' => 'fas fa-key'],
                    ['label' => 'Pengaturan KOMPU', 'link' => 'admin/kompu/pengaturan', 'icon' => 'fas fa-cogs'],
                ],
            ],

            // ── DATA MASTER ────────────────────────────────────────
            [
                'section'  => 'DATA MASTER',
                'label'    => 'Master SDM & Organisasi',
                'link'     => '#',
                'icon'     => 'fas fa-users-cog',
                'children' => [
                    ['label' => 'Pegawai', 'link' => 'admin/master/pegawai', 'icon' => 'fas fa-users'],
                    ['label' => 'Jabatan', 'link' => 'admin/master/jabatan', 'icon' => 'fas fa-user-tag'],
                    ['label' => 'Struktur Organisasi', 'link' => 'admin/master/struktur-organisasi', 'icon' => 'fas fa-sitemap'],
                    ['label' => 'Tanggal Merah', 'link' => 'admin/master/tanggal-merah', 'icon' => 'fas fa-calendar-times'],
                ],
            ],
            [
                'section'  => 'DATA MASTER',
                'label'    => 'Master Lokasi & Sekolah',
                'link'     => '#',
                'icon'     => 'fas fa-map-pin',
                'children' => [
                    ['label' => 'Sekolah', 'link' => 'admin/master/sekolah', 'icon' => 'fas fa-school'],
                    [
                        'label'    => 'Wilayah Administratif',
                        'link'     => '#',
                        'icon'     => 'fas fa-map',
                        'children' => [
                            ['label' => 'Provinsi', 'link' => 'admin/master/provinsi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kabupaten', 'link' => 'admin/master/kabupaten', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kecamatan', 'link' => 'admin/master/kecamatan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Kelurahan', 'link' => 'admin/master/kelurahan', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                ],
            ],
            [
                'section'  => 'DATA MASTER',
                'label'    => 'Master Proyek & Anggaran',
                'link'     => '#',
                'icon'     => 'fas fa-folder-open',
                'children' => [
                    ['label' => 'Referensi Paket', 'link' => 'admin/master/paket', 'icon' => 'fas fa-box'],
                    ['label' => 'Mata Anggaran', 'link' => 'admin/master/mata-anggaran', 'icon' => 'fas fa-wallet'],
                    ['label' => 'SIMAK Konstruksi', 'link' => 'admin/master/simak/konstruksi', 'icon' => 'fas fa-hard-hat'],
                    ['label' => 'SIMAK Konsultasi', 'link' => 'admin/master/simak/konsultasi', 'icon' => 'fas fa-user-tie'],
                ],
            ],
            [
                'section'  => 'DATA MASTER',
                'label'    => 'Master Persuratan & Perjadin',
                'link'     => '#',
                'icon'     => 'fas fa-stamp',
                'children' => [
                    ['label' => 'Kop Surat', 'link' => 'admin/master/kop-surat', 'icon' => 'fas fa-heading'],
                    ['label' => 'Dasar SPT', 'link' => 'admin/master/dasar-spt', 'icon' => 'fas fa-gavel'],
                    ['label' => 'Jenis Transportasi', 'link' => 'admin/master/transportasi', 'icon' => 'fas fa-bus'],
                    [
                        'label'    => 'Standar Biaya',
                        'link'     => '#',
                        'icon'     => 'fas fa-money-bill-wave',
                        'children' => [
                            ['label' => 'Tarif Transportasi', 'link' => 'admin/master/biaya/transportasi', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Penginapan', 'link' => 'admin/master/biaya/penginapan', 'icon' => 'far fa-dot-circle'],
                            ['label' => 'Harian Personel', 'link' => 'admin/master/biaya/harian', 'icon' => 'far fa-dot-circle'],
                        ],
                    ],
                ],
            ],

            // ── SISTEM & BANTUAN ───────────────────────────────────
            [
                'section'  => 'SISTEM & BANTUAN',
                'label'    => 'Pengaturan Sistem',
                'link'     => '#',
                'icon'     => 'fas fa-cogs',
                'children' => [
                    ['label' => 'Pengguna', 'link' => 'admin/utility/user', 'icon' => 'fas fa-user'],
                    ['label' => 'Role & Hak Akses', 'link' => 'admin/utility/user-group', 'icon' => 'fas fa-user-shield'],
                    ['label' => 'Manajemen Menu', 'link' => 'admin/pengaturan/menus', 'icon' => 'fas fa-bars'],
                    ['label' => 'Aplikasi', 'link' => 'admin/pengaturan/application', 'icon' => 'fas fa-sliders-h'],
                    ['label' => 'API', 'link' => 'admin/pengaturan/api', 'icon' => 'fas fa-code'],
                ],
            ],
            [
                'section'  => 'SISTEM & BANTUAN',
                'label'    => 'Riwayat & Log',
                'link'     => '#',
                'icon'     => 'fas fa-history',
                'children' => [
                    ['label' => 'Riwayat Aktivitas', 'link' => 'admin/history', 'icon' => 'fas fa-stream'],
                    ['label' => 'Riwayat Login', 'link' => 'admin/history/login', 'icon' => 'fas fa-sign-in-alt'],
                ],
            ],
            [
                'section'  => 'SISTEM & BANTUAN',
                'label'    => 'Panduan & Flowchart',
                'link'     => 'admin/tutorial',
                'icon'     => 'fas fa-book-open',
                'children' => [],
            ],
        ];
    }
}
