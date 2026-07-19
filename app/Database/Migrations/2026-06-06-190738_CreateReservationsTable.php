<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateReservationsTable extends Migration {
    public function up() {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'chambre_id'   => ['type' => 'INT'],
            'user_id'      => ['type' => 'INT'],
            'date_arrivee' => ['type' => 'DATE'],
            'date_depart'  => ['type' => 'DATE'],
            'nb_personnes' => ['type' => 'INT', 'constraint' => 11],
            'statut'       => ['type' => 'ENUM', 'constraint' => ['en_attente','confirmee','annulee'], 'default' => 'en_attente'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('chambre_id', 'chambres', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reservations');
    }

    public function down() {
        $this->forge->dropTable('reservations');
    }
}