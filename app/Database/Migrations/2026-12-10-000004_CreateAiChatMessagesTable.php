<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAiChatMessagesTable extends Migration
{
    public function up()
    {
        $db = $this->db;

        if (! $db->tableExists('trn_ai_chat_messages')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'session_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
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
                'source' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'widget',
                ],
                'sender' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'user',
                ],
                'message' => [
                    'type' => 'LONGTEXT',
                ],
                'model' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => true,
                ],
                'total_tokens' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'page_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('session_key');
            $this->forge->addKey('user_id');
            $this->forge->addKey('created_at');
            $this->forge->createTable('trn_ai_chat_messages', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('trn_ai_chat_messages')) {
            $this->forge->dropTable('trn_ai_chat_messages', true);
        }
    }
}
