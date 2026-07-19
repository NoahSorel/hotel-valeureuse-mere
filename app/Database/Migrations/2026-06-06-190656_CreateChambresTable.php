<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateChambresTable extends Migration {
    public function up() {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'nom'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'type'        => ['type' => 'ENUM', 'constraint' => ['simple','double','suite']],
            'prix'        => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'capacite'    => ['type' => 'INT', 'constraint' => 11],
            'description' => ['type' => 'TEXT'],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'disponible'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('chambres');
    }

    public function down() {
        $this->forge->dropTable('chambres');
    }
}