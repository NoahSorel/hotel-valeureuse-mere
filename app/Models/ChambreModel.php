<?php
namespace App\Models;
use CodeIgniter\Model;

class ChambreModel extends Model {
    protected $table         = 'chambres';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nom','type','prix','capacite','description','image','disponible'];
}