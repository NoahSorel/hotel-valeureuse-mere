<?php
namespace App\Controllers;

class Contact extends BaseController {

    public function index() {
        return view('contact/index', [
            'titre' => 'Contact — Hotel La Valeureuse Mere',
        ]);
    }

    public function envoyer() {
        $rules = [
            'nom'     => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'sujet'   => 'required',
            'message' => 'required|min_length[10]',
        ];

        $messages = [
            'nom'     => ['required'   => 'Votre nom est obligatoire.'],
            'email'   => ['required'   => 'Votre email est obligatoire.',
                          'valid_email'=> 'Email invalide.'],
            'sujet'   => ['required'   => 'Le sujet est obligatoire.'],
            'message' => ['required'   => 'Le message est obligatoire.',
                          'min_length' => 'Le message doit faire au moins 10 caractères.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return view('contact/index', [
                'titre'  => 'Contact — Hotel La Valeureuse Mere',
                'errors' => $this->validator->getErrors(),
                'ancien' => $this->request->getPost(),
            ]);
        }

        // Ici on pourrait envoyer un vrai email avec la lib Email de CI4
        // Pour l'instant on simule le succès
        // Email de réception des messages
        $emailDestinataire = 'hotellavaleureusemere@gmail.com';
        session()->setFlashdata('succes', 'Votre message a bien été envoyé ! Nous vous répondrons sous 24h.');
        return redirect()->to(base_url('contact'));
    }
}