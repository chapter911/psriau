<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPegawaiIdToUsersTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('users')) {
            return;
        }

        $fieldsToAdd = [];

        if (! $this->db->fieldExists('pegawai_id', 'users')) {
            $fieldsToAdd['pegawai_id'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ];
        }

        if (! $this->db->fieldExists('foto', 'users')) {
            $fieldsToAdd['foto'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'full_name',
            ];
        }

        if ($fieldsToAdd !== []) {
            $this->forge->addColumn('users', $fieldsToAdd);
        }

        if ($this->db->fieldExists('pegawai_id', 'users')) {
            $hasIndex = false;
            try {
                $indexes = $this->db->getIndexData('users');
                foreach ($indexes as $index) {
                    if (in_array('pegawai_id', (array) ($index->fields ?? []), true)) {
                        $hasIndex = true;
                        break;
                    }
                }
            } catch (\Throwable $e) {
                $hasIndex = false;
            }

            if (! $hasIndex) {
                $this->db->query('ALTER TABLE `users` ADD INDEX `idx_users_pegawai_id` (`pegawai_id`)');
            }
        }

        // Backfill pegawai_id and foto from mst_pegawai for existing users
        if ($this->db->tableExists('mst_pegawai')) {
            $users = $this->db->table('users')
                ->select('id, username, full_name, pegawai_id, foto')
                ->where('pegawai_id IS NULL', null, false)
                ->get()
                ->getResultArray();

            foreach ($users as $user) {
                $username = strtolower(trim((string) ($user['username'] ?? '')));
                $fullName = strtolower(trim((string) ($user['full_name'] ?? '')));
                $pegawai = null;

                if ($username !== '') {
                    $pegawai = $this->db->table('mst_pegawai')
                        ->select('id, foto')
                        ->where('LOWER(TRIM(nip))', $username)
                        ->orderBy('id', 'ASC')
                        ->get()
                        ->getRowArray();
                }

                if (! is_array($pegawai) && $fullName !== '') {
                    $matches = $this->db->table('mst_pegawai')
                        ->select('id, foto')
                        ->where('LOWER(TRIM(nama))', $fullName)
                        ->orderBy('id', 'ASC')
                        ->limit(2)
                        ->get()
                        ->getResultArray();

                    if (count($matches) === 1) {
                        $pegawai = $matches[0];
                    }
                }

                if (is_array($pegawai) && ! empty($pegawai['id'])) {
                    $update = ['pegawai_id' => (int) $pegawai['id']];
                    if (empty($user['foto']) && ! empty($pegawai['foto'])) {
                        $update['foto'] = (string) $pegawai['foto'];
                    }

                    $this->db->table('users')
                        ->where('id', (int) $user['id'])
                        ->update($update);
                }
            }
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('users')) {
            return;
        }

        if ($this->db->fieldExists('pegawai_id', 'users')) {
            $this->forge->dropColumn('users', 'pegawai_id');
        }

        if ($this->db->fieldExists('foto', 'users')) {
            $this->forge->dropColumn('users', 'foto');
        }
    }
}
