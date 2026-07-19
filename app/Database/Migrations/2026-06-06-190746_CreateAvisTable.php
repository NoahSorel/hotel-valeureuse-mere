<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateAvisTable extends Migration {
    public function up() {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'user_id'    => ['type' => 'INT'],
            'note'       => ['type' => 'TINYINT', 'constraint' => 1],
            'commentaire'=> ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('avis');
    }

    public function down() {
        $this->forge->dropTable('avis');
    }
}