<?php
namespace App\Controllers;
use App\Models\ReservationModel;
use App\Models\ChambreModel;
use App\Models\UserModel;

class Admin extends BaseController {

    // Vérifier que l'utilisateur est admin
    private function checkAdmin() {
        if (!session()->get('connecte') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('auth/login'));
        }
        return null;
    }

    // ===== DASHBOARD =====
    public function index() {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $reservationModel = new ReservationModel();
        $chambreModel     = new ChambreModel();
        $userModel        = new UserModel();

        $data = [
            'titre'              => 'Dashboard Admin',
            'total_reservations' => $reservationModel->countAll(),
            'reservations_attente' => $reservationModel->where('statut', 'en_attente')->countAllResults(),
            'total_chambres'     => $chambreModel->countAll(),
            'total_clients'      => $userModel->where('role', 'client')->countAllResults(),
            'dernieres_reservations' => $reservationModel
                ->select('reservations.*, chambres.nom as chambre_nom')
                ->join('chambres', 'chambres.id = reservations.chambre_id')
                ->orderBy('reservations.created_at', 'DESC')
                ->limit(5)
                ->findAll(),
        ];

        return view('admin/dashboard', $data);
    }

    // ===== LISTE RÉSERVATIONS =====
    public function reservations() {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model  = new ReservationModel();
        $statut = $this->request->getGet('statut');

        $builder = $model->select('reservations.*, chambres.nom as chambre_nom')
                         ->join('chambres', 'chambres.id = reservations.chambre_id')
                         ->orderBy('reservations.created_at', 'DESC');

        if ($statut) {
            $builder->where('reservations.statut', $statut);
        }

        $data = [
            'titre'        => 'Gestion des Réservations',
            'reservations' => $builder->findAll(),
            'statut'       => $statut,
        ];

        return view('admin/reservations', $data);
    }

    // ===== CHANGER STATUT RÉSERVATION =====
    public function changerStatut($id) {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model  = new ReservationModel();
        $statut = $this->request->getPost('statut');

        $model->update($id, ['statut' => $statut]);
        session()->setFlashdata('succes', 'Statut mis à jour avec succès.');
        return redirect()->to(base_url('admin/reservations'));
    }

    // ===== LISTE CHAMBRES =====
    public function chambres() {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model = new ChambreModel();
        $data  = [
            'titre'    => 'Gestion des Chambres',
            'chambres' => $model->findAll(),
        ];

        return view('admin/chambres', $data);
    }

    // ===== FORMULAIRE NOUVELLE CHAMBRE =====
    public function nouvelleChambre() {
        if ($redirect = $this->checkAdmin()) return $redirect;
        return view('admin/chambre_form', ['titre' => 'Ajouter une chambre', 'chambre' => null]);
    }

    // ===== ENREGISTRER CHAMBRE =====
    public function saveChambre() {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model = new ChambreModel();
        $id    = $this->request->getPost('id');

        $rules = [
            'nom'         => 'required',
            'type'        => 'required',
            'prix'        => 'required|decimal',
            'capacite'    => 'required|integer',
            'description' => 'required',
        ];

        if (!$this->validate($rules)) {
            return view('admin/chambre_form', [
                'titre'   => $id ? 'Modifier la chambre' : 'Ajouter une chambre',
                'chambre' => $this->request->getPost(),
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $donnees = [
            'nom'         => $this->request->getPost('nom'),
            'type'        => $this->request->getPost('type'),
            'prix'        => $this->request->getPost('prix'),
            'capacite'    => $this->request->getPost('capacite'),
            'description' => $this->request->getPost('description'),
            'disponible'  => $this->request->getPost('disponible') ? 1 : 0,
        ];

        // Gestion de l'image
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $nomFichier = $file->getRandomName();
            $file->move(ROOTPATH . 'public/assets/images/chambres/', $nomFichier);
            $donnees['image'] = $nomFichier;
        }

        if ($id) {
            $model->update($id, $donnees);
            session()->setFlashdata('succes', 'Chambre modifiée avec succès.');
        } else {
            $model->insert($donnees);
            session()->setFlashdata('succes', 'Chambre ajoutée avec succès.');
        }

        return redirect()->to(base_url('admin/chambres'));
    }

    // ===== MODIFIER CHAMBRE =====
    public function modifierChambre($id) {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model   = new ChambreModel();
        $chambre = $model->find($id);

        return view('admin/chambre_form', [
            'titre'   => 'Modifier — ' . $chambre['nom'],
            'chambre' => $chambre,
        ]);
    }

    // ===== SUPPRIMER CHAMBRE =====
    public function supprimerChambre($id) {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $model = new ChambreModel();
        $model->delete($id);
        session()->setFlashdata('succes', 'Chambre supprimée.');
        return redirect()->to(base_url('admin/chambres'));
    }
}