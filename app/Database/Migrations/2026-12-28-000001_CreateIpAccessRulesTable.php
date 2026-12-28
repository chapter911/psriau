<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIpAccessRulesTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('ip_access_rules')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
            ],
            'rule_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'block',
            ],
            'source' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'manual',
            ],
            'reason' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'blocked_hits' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_by' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_by_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ip_address', 'uniq_ip_access_rules_ip');
        $this->forge->addKey(['rule_type', 'expires_at'], false, false, 'idx_ip_access_rules_type_exp');
        $this->forge->createTable('ip_access_rules', true);
    }

    public function down()
    {
        $this->forge->dropTable('ip_access_rules', true);
    }
}
