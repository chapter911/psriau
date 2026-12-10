<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGeminiAiModule extends Migration
{
    public function up()
    {
        $db = $this->db;

        // 1. Tambah kolom konfigurasi Gemini pada `app_settings`
        if ($db->tableExists('app_settings')) {
            $columnsToAdd = [];
            if (! $db->fieldExists('gemini_api_key', 'app_settings')) {
                $columnsToAdd['gemini_api_key'] = [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'default' => null,
                ];
            }
            if (! $db->fieldExists('gemini_model', 'app_settings')) {
                $columnsToAdd['gemini_model'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => true,
                    'default'    => 'gemini-4-hydrogen',
                ];
            }
            if (! empty($columnsToAdd)) {
                $this->forge->addColumn('app_settings', $columnsToAdd);
            }
        }

        // 2. Buat tabel log penggunaan AI (`trn_ai_logs`)
        if (! $db->tableExists('trn_ai_logs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'user_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'user_role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                ],
                'feature' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'default'    => 'chat',
                ],
                'model' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => true,
                ],
                'prompt_preview' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'response_preview' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'total_tokens' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'success',
                ],
                'error_message' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('user_id');
            $this->forge->addKey('feature');
            $this->forge->addKey('created_at');
            $this->forge->createTable('trn_ai_logs', true);
        }

        // 3. Tambahkan Menu Lv1 "Asisten AI" + 3 Submenu Lv2 & Hak Akses `menu_akses`
        if (! $db->tableExists('menu_lv1') || ! $db->tableExists('menu_lv2')) {
            return;
        }

        $lv1Row = $db->table('menu_lv1')
            ->where('LOWER(label)', 'asisten ai')
            ->get()
            ->getRowArray();

        if (is_array($lv1Row) && isset($lv1Row['id'])) {
            $aiLv1Id = (string) $lv1Row['id'];
        } else {
            $aiLv1Id  = $this->generateNextLv1Id($db);
            $ordering = $this->determineOrderingBeforeTutorial($db);

            $lv1Insert = [
                'id'       => $aiLv1Id,
                'label'    => 'Asisten AI',
                'link'     => '#',
                'icon'     => 'fas fa-robot',
                'ordering' => $ordering,
            ];
            if ($db->fieldExists('old_icon', 'menu_lv1')) {
                $lv1Insert['old_icon'] = null;
            }
            $db->table('menu_lv1')->insert($lv1Insert);
        }

        $submenus = [
            [
                'label'            => 'Chat Data Satker',
                'link'             => 'admin/ai/chat',
                'icon'             => 'far fa-circle',
                'ordering'         => 1,
                'super_admin_only' => false,
            ],
            [
                'label'            => 'Draf & Ringkasan',
                'link'             => 'admin/ai/draf',
                'icon'             => 'far fa-circle',
                'ordering'         => 2,
                'super_admin_only' => false,
            ],
            [
                'label'            => 'Analisis Dokumen',
                'link'             => 'admin/ai/dokumen',
                'icon'             => 'far fa-circle',
                'ordering'         => 3,
                'super_admin_only' => true,
            ],
        ];

        $hasLv2IsActive    = $db->fieldExists('is_active', 'menu_lv2');
        $allRoleIds        = $this->getAllRoleIds($db);
        $superAdminRoleIds = $this->getSuperAdminRoleIds($db);

        // Berikan akses menu induk "Asisten AI" ke semua role aktif (karena Chat & Draf tersedia untuk umum)
        $this->ensureMenuAkses($db, $aiLv1Id, $allRoleIds, $superAdminRoleIds);

        foreach ($submenus as $sub) {
            $existing = $db->table('menu_lv2')
                ->where('LOWER(TRIM(link))', strtolower($sub['link']))
                ->get()
                ->getRowArray();

            if (is_array($existing) && isset($existing['id'])) {
                $lv2Id = (string) $existing['id'];
                $db->table('menu_lv2')->where('id', $lv2Id)->update([
                    'label'    => $sub['label'],
                    'icon'     => $sub['icon'],
                    'header'   => $aiLv1Id,
                    'ordering' => $sub['ordering'],
                ]);
            } else {
                $lv2Id = $this->generateNextLv2Id($db, $aiLv1Id);
                $insert = [
                    'id'       => $lv2Id,
                    'label'    => $sub['label'],
                    'link'     => $sub['link'],
                    'icon'     => $sub['icon'],
                    'header'   => $aiLv1Id,
                    'ordering' => $sub['ordering'],
                ];
                if ($hasLv2IsActive) {
                    $insert['is_active'] = 1;
                }
                $db->table('menu_lv2')->insert($insert);
            }

            $targetRoles = $sub['super_admin_only'] ? $superAdminRoleIds : $allRoleIds;
            $this->ensureMenuAkses($db, $lv2Id, $targetRoles, $superAdminRoleIds);
        }
    }

    public function down()
    {
        $db = $this->db;

        if ($db->tableExists('menu_lv1')) {
            $lv1 = $db->table('menu_lv1')->where('LOWER(label)', 'asisten ai')->get()->getRowArray();
            if (is_array($lv1) && isset($lv1['id'])) {
                $lv1Id = (string) $lv1['id'];
                if ($db->tableExists('menu_lv2')) {
                    $children = $db->table('menu_lv2')->where('header', $lv1Id)->get()->getResultArray();
                    foreach ($children as $child) {
                        if ($db->tableExists('menu_akses')) {
                            $db->table('menu_akses')->where('menu_id', (string) $child['id'])->delete();
                        }
                    }
                    $db->table('menu_lv2')->where('header', $lv1Id)->delete();
                }
                if ($db->tableExists('menu_akses')) {
                    $db->table('menu_akses')->where('menu_id', $lv1Id)->delete();
                }
                $db->table('menu_lv1')->where('id', $lv1Id)->delete();
            }
        }

        if ($db->tableExists('trn_ai_logs')) {
            $this->forge->dropTable('trn_ai_logs', true);
        }

        if ($db->tableExists('app_settings')) {
            if ($db->fieldExists('gemini_api_key', 'app_settings')) {
                $this->forge->dropColumn('app_settings', 'gemini_api_key');
            }
            if ($db->fieldExists('gemini_model', 'app_settings')) {
                $this->forge->dropColumn('app_settings', 'gemini_model');
            }
        }
    }

    private function generateNextLv1Id($db): string
    {
        $rows = $db->table('menu_lv1')->select('id')->get()->getResultArray();
        $max  = 0;
        foreach ($rows as $row) {
            if (preg_match('/^\d+$/', (string) ($row['id'] ?? '')) === 1) {
                $max = max($max, (int) $row['id']);
            }
        }

        return str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }

    private function generateNextLv2Id($db, string $lv1Id): string
    {
        $rows = $db->table('menu_lv2')->select('id')->where('header', $lv1Id)->get()->getResultArray();
        $max  = 0;
        foreach ($rows as $row) {
            $id = (string) ($row['id'] ?? '');
            if (preg_match('/-(\d+)$/', $id, $m) === 1) {
                $max = max($max, (int) $m[1]);
            }
        }

        return $lv1Id . '-' . str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }

    private function determineOrderingBeforeTutorial($db): int
    {
        $tutorial = $db->table('menu_lv1')
            ->where('LOWER(TRIM(link))', 'admin/tutorial')
            ->get()
            ->getRowArray();

        if (is_array($tutorial) && isset($tutorial['ordering'])) {
            $tutOrder = (int) $tutorial['ordering'];
            // Geser Tutorial +1 agar Asisten AI berada tepat di atasnya
            $db->table('menu_lv1')
                ->where('id', (string) $tutorial['id'])
                ->update(['ordering' => $tutOrder + 1]);

            return $tutOrder;
        }

        $maxRow = $db->table('menu_lv1')->selectMax('ordering', 'max_ord')->get()->getRowArray();

        return ((int) ($maxRow['max_ord'] ?? 0)) + 1;
    }

    /**
     * @return int[]
     */
    private function getAllRoleIds($db): array
    {
        $ids = [1];
        if ($db->tableExists('mst_role')) {
            foreach ($db->table('mst_role')->select('id')->get()->getResultArray() as $row) {
                $id = (int) ($row['id'] ?? 0);
                if ($id > 0) {
                    $ids[] = $id;
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return int[]
     */
    private function getSuperAdminRoleIds($db): array
    {
        $ids = [1];
        if ($db->tableExists('mst_role')) {
            foreach ($db->table('mst_role')->get()->getResultArray() as $row) {
                $name = strtolower(trim((string) ($row['nama_role'] ?? $row['role'] ?? $row['name'] ?? '')));
                if (in_array($name, ['super administrator', 'super_administrator', 'super-admin', 'superadmin'], true)) {
                    $ids[] = (int) ($row['id'] ?? 1);
                }
            }
        }

        return array_values(array_unique(array_filter($ids, static fn (int $id): bool => $id > 0)));
    }

    /**
     * @param int[] $roleIds
     * @param int[] $superAdminRoleIds
     */
    private function ensureMenuAkses($db, string $menuId, array $roleIds, array $superAdminRoleIds): void
    {
        if (! $db->tableExists('menu_akses')) {
            return;
        }

        $roleColumn     = $db->fieldExists('role_id', 'menu_akses') ? 'role_id' : 'group_id';
        $hasApprovalCol = $db->fieldExists('FiturApproval', 'menu_akses');

        foreach ($roleIds as $rId) {
            $exists = $db->table('menu_akses')
                ->where($roleColumn, $rId)
                ->where('menu_id', $menuId)
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $isSuper = in_array($rId, $superAdminRoleIds, true);
            $row = [
                $roleColumn   => $rId,
                'menu_id'     => $menuId,
                'FiturAdd'    => $isSuper ? 1 : 1,
                'FiturEdit'   => $isSuper ? 1 : 0,
                'FiturDelete' => $isSuper ? 1 : 0,
                'FiturExport' => 1,
                'FiturImport' => $isSuper ? 1 : 0,
            ];
            if ($hasApprovalCol) {
                $row['FiturApproval'] = $isSuper ? 1 : 0;
            }

            $db->table('menu_akses')->insert($row);
        }
    }
}
