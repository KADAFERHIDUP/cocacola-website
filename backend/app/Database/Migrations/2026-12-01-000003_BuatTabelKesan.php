<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelKesan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'rasa_slug'  => ['type' => 'VARCHAR', 'constraint' => 40],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'pesan'      => ['type' => 'VARCHAR', 'constraint' => 280, 'null' => true],
            'tampil'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip_hash'    => ['type' => 'CHAR', 'constraint' => 64],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('rasa_slug');
        $this->forge->addKey(['ip_hash', 'created_at']);
        $this->forge->addKey(['tampil', 'id']);
        $this->forge->createTable('kesan');
    }

    public function down()
    {
        $this->forge->dropTable('kesan');
    }
}
