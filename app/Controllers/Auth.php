<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController {

    // ===== FORMULAIRE INSCRIPTION =====
    public function register() {
        if (session()->get('connecte')) {
            return redirect()->to(base_url());
        }
        return view('auth/register');
    }

    // ===== TRAITEMENT INSCRIPTION =====
    public function registerPost() {
        $model = new UserModel();

        $rules = [
            'nom'      => 'required|min_length[2]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
            'confirm'  => 'required|matches[password]',
        ];

        $messages = [
            'nom'      => ['required' => 'Le nom est obligatoire.'],
            'email'    => ['required' => 'L\'email est obligatoire.', 'valid_email' => 'Email invalide.'],
            'password' => ['required' => 'Le mot de passe est obligatoire.', 'min_length' => 'Minimum 6 caractères.'],
            'confirm'  => ['matches' => 'Les mots de passe ne correspondent pas.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return view('auth/register', [
                'errors' => $this->validator->getErrors(),
                'ancien' => $this->request->getPost(),
            ]);
        }

        // Vérifier si email déjà utilisé
        if ($model->emailExiste($this->request->getPost('email'))) {
            return view('auth/register', [
                'errors' => ['email' => 'Cet email est déjà utilisé.'],
                'ancien' => $this->request->getPost(),
            ]);
        }

        // Créer l'utilisateur
        $model->insert([
            'nom'      => $this->request->getPost('nom'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'client',
        ]);

        session()->setFlashdata('succes', 'Compte créé avec succès ! Connectez-vous.');
        return redirect()->to(base_url('auth/login'));
    }

    // ===== FORMULAIRE CONNEXION =====
    public function login() {
        if (session()->get('connecte')) {
            return redirect()->to(base_url());
        }
        return view('auth/login');
    }

    // ===== TRAITEMENT CONNEXION =====
    public function loginPost() {
        $model = new UserModel();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return view('auth/login', [
                'errors' => $this->validator->getErrors(),
                'ancien' => $this->request->getPost(),
            ]);
        }

        $user = $model->connecter(
            $this->request->getPost('email'),
            $this->request->getPost('password')
        );

        if (!$user) {
            return view('auth/login', [
                'errors' => ['login' => 'Email ou mot de passe incorrect.'],
                'ancien' => $this->request->getPost(),
            ]);
        }

        // Créer la session
        session()->set([
            'connecte' => true,
            'user_id'  => $user['id'],
            'nom'      => $user['nom'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ]);

        session()->setFlashdata('succes', 'Bienvenue ' . $user['nom'] . ' !');

        // Redirection selon le rôle
        if ($user['role'] === 'admin') {
            return redirect()->to(base_url('admin'));
        }
        return redirect()->to(base_url());
    }

    // ===== DÉCONNEXION =====
    public function logout() {
        session()->destroy();
        session()->setFlashdata('succes', 'Vous êtes déconnecté.');
        return redirect()->to(base_url('auth/login'));
    }
}