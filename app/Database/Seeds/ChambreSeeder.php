<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class ChambreSeeder extends Seeder {
    public function run() {
        $data = [
            ['nom' => 'Chambre Sapins', 'type' => 'simple', 'prix' => 75.00, 'capacite' => 1, 'description' => 'Vue sur la forêt de sapins, calme et reposante.', 'image' => 'chambre1.jpg'],
            ['nom' => 'Chambre Sommets', 'type' => 'double', 'prix' => 120.00, 'capacite' => 2, 'description' => 'Panorama exceptionnel sur les sommets enneigés.', 'image' => 'chambre2.jpg'],
            ['nom' => 'Suite Alpine', 'type' => 'suite', 'prix' => 220.00, 'capacite' => 4, 'description' => 'Notre suite prestige avec jacuzzi et terrasse privée.', 'image' => 'chambre3.jpg'],
            ['nom' => 'Chambre Lac', 'type' => 'double', 'prix' => 140.00, 'capacite' => 2, 'description' => 'Vue directe sur le lac de montagne depuis le lit.', 'image' => 'chambre4.jpg'],
        ];

        $this->db->table('chambres')->insertBatch($data);
    }
}