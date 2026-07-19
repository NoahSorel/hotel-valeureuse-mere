<?php
namespace App\Models;
use CodeIgniter\Model;

class AvisModel extends Model {
    protected $table      = 'avis';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id','note','commentaire'];

    public function getAvisAvecNom() {
        return $this->select('avis.*, users.nom')
                    ->join('users', 'users.id = avis.user_id')
                    ->orderBy('avis.created_at', 'DESC')
                    ->limit(3)
                    ->findAll();
    }
}