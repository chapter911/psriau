<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeparatePerjalananDinasMenu extends Migration
{
    public function up()
    {
        $db = $this->db;

        if (! $db->tableExists('menu_lv1') || ! $db->tableExists('menu_lv2')) {
            return;
        }

        // 1. Cari menu "Surat-surat" (menu_lv1) dan submenu lama "Perjalanan Dinas" (menu_lv2)
        $suratSuratRow = $this->findLv1RowByLabel('Surat-surat');
        $suratSuratId  = isset($suratSuratRow['id']) ? (string) $suratSuratRow['id'] : null;

        $oldPerjadinLv2 = $this->findOldPerjalananDinasLv2($suratSuratId);
        $oldLv2Id       = isset($oldPerjadinLv2['id']) ? (string) $oldPerjadinLv2['id'] : null;

        // 2. Buat atau ambil menu utama "Perjalanan Dinas" di menu_lv1
        $existingLv1 = $this->findLv1RowByLabel('Perjalanan Dinas');
        if ($existingLv1 !== null) {
            $newLv1Id = (string) $existingLv1['id'];
        } else {
            $newLv1Id = $this->generateNextLv1Id();
            $ordering = $this->determineNewLv1Ordering($suratSuratRow);

            $db->table('menu_lv1')->insert([
                'id'       => $newLv1Id,
                'label'    => 'Perjalanan Dinas',
                'link'     => null,
                'icon'     => 'fas fa-plane-departure',
                'ordering' => $ordering,
            ]);
        }

        // Salin hak akses untuk menu_lv1 "Perjalanan Dinas"
        if ($oldLv2Id !== null) {
            $this->copyMenuAkses($oldLv2Id, $newLv1Id);
        } elseif ($suratSuratId !== null) {
            $this->copyMenuAkses($suratSuratId, $newLv1Id);
        }
        $this->ensureAdminMenuAkses($newLv1Id);

        // 3. Definisikan 4 submenu utama dalam urutan alur kerja:
        //    Disposisi -> Nota Dinas -> Surat Tugas -> Laporan Pelaksanaan
        $targetSubmenus = [
            [
                'label'    => 'Disposisi',
                'link'     => 'admin/surat/perjalanan-dinas/disposisi',
                'icon'     => 'far fa-file-alt',
                'ordering' => 1,
            ],
            [
                'label'    => 'Nota Dinas',
                'link'     => 'admin/surat/perjalanan-dinas/nota-dinas',
                'icon'     => 'far fa-sticky-note',
                'ordering' => 2,
            ],
            [
                'label'    => 'Surat Tugas',
                'link'     => 'admin/surat/perjalanan-dinas/surat-tugas',
                'icon'     => 'far fa-id-card',
                'ordering' => 3,
            ],
            [
                'label'    => 'Laporan Pelaksanaan',
                'link'     => 'admin/surat/perjalanan-dinas',
                'icon'     => 'far fa-clipboard',
                'ordering' => 4,
            ],
        ];

        $migratedLinks = [];

        foreach ($targetSubmenus as $sub) {
            $cleanLink = strtolower(trim($sub['link'], '/'));
            $migratedLinks[] = $cleanLink;

            // Cari entry lama di menu_lv3 berdasarkan link (atau di bawah $oldLv2Id)
            $oldLv3Row = $this->findLv3ByLink($sub['link']);
            $oldLv3Id  = isset($oldLv3Row['id']) ? (string) $oldLv3Row['id'] : null;

            // Cek apakah sudah ada di menu_lv2 di bawah $newLv1Id
            $existingLv2 = $this->findLv2ByHeaderAndLink($newLv1Id, $sub['link']);
            if ($existingLv2 !== null) {
                $newLv2Id = (string) $existingLv2['id'];
                $db->table('menu_lv2')
                    ->where('id', $newLv2Id)
                    ->update([
                        'label'    => $sub['label'],
                        'icon'     => $sub['icon'],
                        'ordering' => $sub['ordering'],
                    ]);
            } else {
                $newLv2Id = $this->generateNextLv2Id($newLv1Id);
                $db->table('menu_lv2')->insert([
                    'id'       => $newLv2Id,
                    'label'    => $sub['label'],
                    'link'     => $sub['link'],
                    'icon'     => $sub['icon'],
                    'header'   => $newLv1Id,
                    'ordering' => $sub['ordering'],
                ]);
            }

            // Salin hak akses dari menu_lv3 lama (prioritas utama), lalu fallback ke $oldLv2Id & $newLv1Id
            if ($oldLv3Id !== null) {
                $this->copyMenuAkses($oldLv3Id, $newLv2Id);
            }
            if ($oldLv2Id !== null) {
                $this->copyMenuAkses($oldLv2Id, $newLv2Id);
            }
            $this->ensureAdminMenuAkses($newLv2Id);

            // Hapus entry menu_lv3 lama beserta menu_akses-nya
            if ($oldLv3Id !== null && $db->tableExists('menu_lv3')) {
                $db->table('menu_lv3')->where('id', $oldLv3Id)->delete();
                $this->deleteMenuAkses($oldLv3Id);
            }
        }

        // 4. Jika masih ada child menu_lv3 lain di bawah $oldLv2Id, ikut pindahkan ke menu_lv2
        if ($oldLv2Id !== null && $db->tableExists('menu_lv3')) {
            $remainingLv3 = $db->table('menu_lv3')
                ->where('header', $oldLv2Id)
                ->orderBy('ordering', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            $nextOrder = count($targetSubmenus) + 1;
            foreach ($remainingLv3 as $row) {
                $oldChildId = (string) ($row['id'] ?? '');
                $link       = (string) ($row['link'] ?? '');
                $cleanLink  = strtolower(trim($link, '/'));

                if ($cleanLink !== '' && in_array($cleanLink, $migratedLinks, true)) {
                    $db->table('menu_lv3')->where('id', $oldChildId)->delete();
                    $this->deleteMenuAkses($oldChildId);
                    continue;
                }

                $newLv2Id = $this->generateNextLv2Id($newLv1Id);
                $db->table('menu_lv2')->insert([
                    'id'       => $newLv2Id,
                    'label'    => (string) ($row['label'] ?? 'Submenu'),
                    'link'     => $link,
                    'icon'     => ! empty($row['icon']) ? (string) $row['icon'] : 'far fa-circle',
                    'header'   => $newLv1Id,
                    'ordering' => $nextOrder++,
                ]);

                $this->copyMenuAkses($oldChildId, $newLv2Id);
                $db->table('menu_lv3')->where('id', $oldChildId)->delete();
                $this->deleteMenuAkses($oldChildId);
            }
        }

        // 5. Hapus menu_lv2 lama "Perjalanan Dinas" di bawah "Surat-surat"
        if ($oldLv2Id !== null) {
            $db->table('menu_lv2')->where('id', $oldLv2Id)->delete();
            $this->deleteMenuAkses($oldLv2Id);
        }
    }

    public function down()
    {
        $db = $this->db;

        if (! $db->tableExists('menu_lv1') || ! $db->tableExists('menu_lv2') || ! $db->tableExists('menu_lv3')) {
            return;
        }

        $perjadinLv1 = $this->findLv1RowByLabel('Perjalanan Dinas');
        $suratLv1    = $this->findLv1RowByLabel('Surat-surat');

        if ($perjadinLv1 === null || $suratLv1 === null) {
            return;
        }

        $perjadinLv1Id = (string) $perjadinLv1['id'];
        $suratLv1Id    = (string) $suratLv1['id'];

        // 1. Kembalikan "Perjalanan Dinas" ke menu_lv2 di bawah "Surat-surat"
        $restoredLv2Id = ($suratLv1Id === '10' && $db->table('menu_lv2')->where('id', '10-03')->countAllResults() === 0)
            ? '10-03'
            : $this->generateNextLv2Id($suratLv1Id);

        $maxOrderRow = $db->table('menu_lv2')
            ->selectMax('ordering', 'max_ordering')
            ->where('header', $suratLv1Id)
            ->get()
            ->getRowArray();
        $lv2Ordering = ((int) ($maxOrderRow['max_ordering'] ?? 0)) + 1;

        $db->table('menu_lv2')->insert([
            'id'       => $restoredLv2Id,
            'label'    => 'Perjalanan Dinas',
            'link'     => '#',
            'icon'     => 'far fa-plane',
            'header'   => $suratLv1Id,
            'ordering' => $lv2Ordering,
        ]);
        $this->copyMenuAkses($perjadinLv1Id, $restoredLv2Id);

        // 2. Kembalikan semua anak menu_lv2 dari Perjalanan Dinas ke menu_lv3
        $lv2Children = $db->table('menu_lv2')
            ->where('header', $perjadinLv1Id)
            ->orderBy('ordering', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $legacyIdMap = [
            'admin/surat/perjalanan-dinas/disposisi'   => ['id' => '10-03-01', 'ordering' => 1],
            'admin/surat/perjalanan-dinas'             => ['id' => '10-03-02', 'ordering' => 2],
            'admin/surat/perjalanan-dinas/surat-tugas' => ['id' => '10-03-03', 'ordering' => 3],
            'admin/surat/perjalanan-dinas/nota-dinas'  => ['id' => '10-03-04', 'ordering' => 4],
        ];

        $seq = 1;
        foreach ($lv2Children as $child) {
            $childId   = (string) ($child['id'] ?? '');
            $link      = (string) ($child['link'] ?? '');
            $cleanLink = strtolower(trim($link, '/'));

            if (
                $restoredLv2Id === '10-03'
                && isset($legacyIdMap[$cleanLink])
                && $db->table('menu_lv3')->where('id', $legacyIdMap[$cleanLink]['id'])->countAllResults() === 0
            ) {
                $newLv3Id   = $legacyIdMap[$cleanLink]['id'];
                $lv3Order   = $legacyIdMap[$cleanLink]['ordering'];
            } else {
                $newLv3Id = $restoredLv2Id . '-' . str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
                $lv3Order = $seq;
            }
            $seq++;

            $db->table('menu_lv3')->insert([
                'id'       => $newLv3Id,
                'label'    => (string) ($child['label'] ?? 'Submenu'),
                'icon'     => 'far fa-circle',
                'link'     => $link,
                'header'   => $restoredLv2Id,
                'ordering' => $lv3Order,
            ]);

            $this->copyMenuAkses($childId, $newLv3Id);

            $db->table('menu_lv2')->where('id', $childId)->delete();
            $this->deleteMenuAkses($childId);
        }

        // 3. Hapus menu_lv1 "Perjalanan Dinas"
        $db->table('menu_lv1')->where('id', $perjadinLv1Id)->delete();
        $this->deleteMenuAkses($perjadinLv1Id);
    }

    private function findLv1RowByLabel(string $label): ?array
    {
        $row = $this->db->table('menu_lv1')
            ->where('LOWER(label)', strtolower($label))
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    private function findOldPerjalananDinasLv2(?string $suratSuratId): ?array
    {
        $builder = $this->db->table('menu_lv2')
            ->where('LOWER(label)', 'perjalanan dinas');

        if ($suratSuratId !== null) {
            $row = (clone $builder)->where('header', $suratSuratId)->orderBy('id', 'ASC')->get()->getRowArray();
            if (is_array($row)) {
                return $row;
            }
        }

        $row = $this->db->table('menu_lv2')
            ->where('LOWER(label)', 'perjalanan dinas')
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();

        if (is_array($row)) {
            return $row;
        }

        $fallback = $this->db->table('menu_lv2')
            ->where('id', '10-03')
            ->get()
            ->getRowArray();

        return is_array($fallback) ? $fallback : null;
    }

    private function findLv2ByHeaderAndLink(string $headerId, string $link): ?array
    {
        $cleanLink = strtolower(trim($link, '/'));
        $row = $this->db->table('menu_lv2')
            ->where('header', $headerId)
            ->where('LOWER(TRIM(BOTH "/" FROM link))', $cleanLink)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    private function findLv3ByLink(string $link): ?array
    {
        if (! $this->db->tableExists('menu_lv3')) {
            return null;
        }

        $cleanLink = strtolower(trim($link, '/'));
        $row = $this->db->table('menu_lv3')
            ->where('LOWER(TRIM(BOTH "/" FROM link))', $cleanLink)
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    private function determineNewLv1Ordering(?array $suratSuratRow): int
    {
        if ($suratSuratRow !== null && isset($suratSuratRow['ordering'])) {
            $targetOrdering = ((int) $suratSuratRow['ordering']) + 1;

            // Geser ordering menu setelah Surat-surat agar tidak bentrok
            $this->db->table('menu_lv1')
                ->set('ordering', 'ordering + 1', false)
                ->where('ordering >=', $targetOrdering)
                ->update();

            return $targetOrdering;
        }

        $row = $this->db->table('menu_lv1')
            ->selectMax('ordering', 'max_ordering')
            ->get()
            ->getRowArray();

        return ((int) ($row['max_ordering'] ?? 0)) + 1;
    }

    private function generateNextLv1Id(): string
    {
        $rows = $this->db->table('menu_lv1')
            ->select('id')
            ->get()
            ->getResultArray();

        $maxSequence = 0;
        foreach ($rows as $row) {
            $candidateId = (string) ($row['id'] ?? '');
            if (preg_match('/^(\d+)$/', $candidateId, $matches)) {
                $maxSequence = max($maxSequence, (int) $matches[1]);
            }
        }

        return str_pad((string) ($maxSequence + 1), 2, '0', STR_PAD_LEFT);
    }

    private function generateNextLv2Id(string $header): string
    {
        $rows = $this->db->table('menu_lv2')
            ->select('id')
            ->where('header', $header)
            ->get()
            ->getResultArray();

        $maxSequence = 0;
        foreach ($rows as $row) {
            $candidateId = (string) ($row['id'] ?? '');
            $prefix      = $header . '-';
            if (strpos($candidateId, $prefix) !== 0) {
                continue;
            }

            $suffix = substr($candidateId, strlen($prefix));
            if (preg_match('/^(\d+)$/', $suffix, $matches)) {
                $maxSequence = max($maxSequence, (int) $matches[1]);
            }
        }

        return $header . '-' . str_pad((string) ($maxSequence + 1), 2, '0', STR_PAD_LEFT);
    }

    private function copyMenuAkses(string $srcMenuId, string $destMenuId): void
    {
        if (! $this->db->tableExists('menu_akses')) {
            return;
        }

        $roleColumn = $this->resolveRoleColumn();
        if ($roleColumn === null) {
            return;
        }

        $rows = $this->db->table('menu_akses')
            ->where('menu_id', $srcMenuId)
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $roleId = (int) ($row[$roleColumn] ?? 0);
            if ($roleId <= 0) {
                continue;
            }

            $exists = (int) $this->db->table('menu_akses')
                ->where($roleColumn, $roleId)
                ->where('menu_id', $destMenuId)
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $this->db->table('menu_akses')->insert([
                $roleColumn     => $roleId,
                'menu_id'       => $destMenuId,
                'FiturAdd'      => (int) ($row['FiturAdd'] ?? 0),
                'FiturEdit'     => (int) ($row['FiturEdit'] ?? 0),
                'FiturDelete'   => (int) ($row['FiturDelete'] ?? 0),
                'FiturExport'   => (int) ($row['FiturExport'] ?? 0),
                'FiturImport'   => (int) ($row['FiturImport'] ?? 0),
                'FiturApproval' => (int) ($row['FiturApproval'] ?? 0),
            ]);
        }
    }

    private function ensureAdminMenuAkses(string $menuId): void
    {
        if (! $this->db->tableExists('menu_akses')) {
            return;
        }

        $roleColumn = $this->resolveRoleColumn();
        if ($roleColumn === null) {
            return;
        }

        $exists = (int) $this->db->table('menu_akses')
            ->where($roleColumn, 1)
            ->where('menu_id', $menuId)
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $this->db->table('menu_akses')->insert([
            $roleColumn     => 1,
            'menu_id'       => $menuId,
            'FiturAdd'      => 1,
            'FiturEdit'     => 1,
            'FiturDelete'   => 1,
            'FiturExport'   => 1,
            'FiturImport'   => 1,
            'FiturApproval' => 1,
        ]);
    }

    private function deleteMenuAkses(string $menuId): void
    {
        if (! $this->db->tableExists('menu_akses')) {
            return;
        }

        $this->db->table('menu_akses')->where('menu_id', $menuId)->delete();
    }

    private function resolveRoleColumn(): ?string
    {
        if ($this->db->fieldExists('role_id', 'menu_akses')) {
            return 'role_id';
        }

        if ($this->db->fieldExists('group_id', 'menu_akses')) {
            return 'group_id';
        }

        return null;
    }
}
