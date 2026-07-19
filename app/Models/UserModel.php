<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nom', 'email', 'password', 'role'];
    protected $useTimestamps = true;

    // Vérifier si l'email existe déjà
    public function emailExiste($email) {
        return $this->where('email', $email)->first();
    }

    // Connexion : vérifier email + password
    public function connecter($email, $password) {
        $user = $this->where('email', $email)->first();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}