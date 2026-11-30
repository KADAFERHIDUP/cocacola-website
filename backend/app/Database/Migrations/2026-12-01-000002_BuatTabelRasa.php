<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelRasa extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 40],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 28],
            'kalimat'     => ['type' => 'VARCHAR', 'constraint' => 220],
            'spesifikasi' => ['type' => 'TEXT'],
            'gambar'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'hiasan'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'tata'        => ['type' => 'CHAR', 'constraint' => 1, 'default' => 'a'],
            'latar'       => ['type' => 'CHAR', 'constraint' => 7],
            'aksen'       => ['type' => 'CHAR', 'constraint' => 7],
            'teks'        => ['type' => 'CHAR', 'constraint' => 7],
            'miring'      => ['type' => 'SMALLINT', 'constraint' => 4, 'default' => 0],
            'urutan'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'aktif'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('rasa');
    }

    public function down()
    {
        $this->forge->dropTable('rasa');
    }
}
