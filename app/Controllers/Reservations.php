<?php
namespace App\Controllers;
use App\Models\ReservationModel;
use App\Models\ChambreModel;

class Reservations extends BaseController {

    // ===== FORMULAIRE DE RÉSERVATION =====
    public function nouvelle($chambre_id) {
        $chambreModel     = new ChambreModel();
        $chambre          = $chambreModel->find($chambre_id);

        if (!$chambre) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Chambre introuvable");
        }

        $data = [
            'titre'   => 'Réserver — ' . $chambre['nom'],
            'chambre' => $chambre,
            'connecte' => session()->get('connecte'),
        ];

        return view('reservations/nouvelle', $data);
    }

    // ===== TRAITEMENT DE LA RÉSERVATION =====
    public function creer() {
        $model        = new ReservationModel();
        $chambreModel = new ChambreModel();

        $chambre_id   = $this->request->getPost('chambre_id');
        $chambre      = $chambreModel->find($chambre_id);
        $date_arrivee = $this->request->getPost('date_arrivee');
        $date_depart  = $this->request->getPost('date_depart');

        // ===== VALIDATION =====
        $rules = [
            'date_arrivee'  => 'required',
            'date_depart'   => 'required',
            'nb_personnes'  => 'required|integer|greater_than[0]',
        ];

        // Si non connecté, on exige nom/email/téléphone
        if (!session()->get('connecte')) {
            $rules['nom_client']   = 'required|min_length[2]';
            $rules['email_client'] = 'required|valid_email';
            $rules['telephone']    = 'required|min_length[8]';
        }

        $messages = [
            'nom_client'   => ['required'    => 'Votre nom est obligatoire.'],
            'email_client' => ['required'    => 'Votre email est obligatoire.',
                               'valid_email' => 'Email invalide.'],
            'telephone'    => ['required'    => 'Votre téléphone est obligatoire.'],
            'date_arrivee' => ['required'    => 'La date d\'arrivée est obligatoire.'],
            'date_depart'  => ['required'    => 'La date de départ est obligatoire.'],
            'nb_personnes' => ['required'    => 'Le nombre de personnes est obligatoire.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return view('reservations/nouvelle', [
                'titre'    => 'Réserver — ' . $chambre['nom'],
                'chambre'  => $chambre,
                'errors'   => $this->validator->getErrors(),
                'ancien'   => $this->request->getPost(),
                'connecte' => session()->get('connecte'),
            ]);
        }

        // ===== VÉRIFIER LES DATES =====
        if ($date_arrivee >= $date_depart) {
            return view('reservations/nouvelle', [
                'titre'    => 'Réserver — ' . $chambre['nom'],
                'chambre'  => $chambre,
                'errors'   => ['dates' => 'La date de départ doit être après la date d\'arrivée.'],
                'ancien'   => $this->request->getPost(),
                'connecte' => session()->get('connecte'),
            ]);
        }

        // ===== VÉRIFIER LA DISPONIBILITÉ =====
        if (!$model->estDisponible($chambre_id, $date_arrivee, $date_depart)) {
            return view('reservations/nouvelle', [
                'titre'    => 'Réserver — ' . $chambre['nom'],
                'chambre'  => $chambre,
                'errors'   => ['dispo' => 'Cette chambre n\'est pas disponible pour ces dates.'],
                'ancien'   => $this->request->getPost(),
                'connecte' => session()->get('connecte'),
            ]);
        }

        // ===== INFOS CLIENT =====
        if (session()->get('connecte')) {
            $nom_client   = session()->get('nom');
            $email_client = session()->get('email');
            $telephone    = $this->request->getPost('telephone') ?? '';
            $user_id      = session()->get('user_id');
        } else {
            $nom_client   = $this->request->getPost('nom_client');
            $email_client = $this->request->getPost('email_client');
            $telephone    = $this->request->getPost('telephone');
            $user_id      = null;
        }

        // ===== ENREGISTRER =====
        $nuits  = $model->nombreNuits($date_arrivee, $date_depart);
        $total  = $nuits * $chambre['prix'];

        $reservation_id = $model->insert([
            'chambre_id'   => $chambre_id,
            'user_id'      => $user_id,
            'nom_client'   => $nom_client,
            'email_client' => $email_client,
            'telephone'    => $telephone,
            'date_arrivee' => $date_arrivee,
            'date_depart'  => $date_depart,
            'nb_personnes' => $this->request->getPost('nb_personnes'),
            'statut'       => 'en_attente',
        ]);

        // ===== PASSER LES INFOS EN SESSION FLASH =====
        session()->setFlashdata('reservation', [
            'id'           => $reservation_id,
            'chambre'      => $chambre['nom'],
            'nom'          => $nom_client,
            'email'        => $email_client,
            'date_arrivee' => $date_arrivee,
            'date_depart'  => $date_depart,
            'nuits'        => $nuits,
            'total'        => $total,
        ]);

        return redirect()->to(base_url('reservations/confirmation'));
    }

    // ===== PAGE CONFIRMATION =====
    public function confirmation() {
        $reservation = session()->getFlashdata('reservation');

        if (!$reservation) {
            return redirect()->to(base_url('chambres'));
        }

        return view('reservations/confirmation', [
            'titre'       => 'Confirmation — Hôtel Montagnard',
            'reservation' => $reservation,
        ]);
    }

    // ===== MES RÉSERVATIONS (connecté seulement) =====
    public function mesReservations() {
        $model = new ReservationModel();
        $data  = [
            'titre'        => 'Mes Réservations',
            'reservations' => $model->getReservationsClient(session()->get('user_id')),
        ];
        return view('reservations/mes_reservations', $data);
    }
}