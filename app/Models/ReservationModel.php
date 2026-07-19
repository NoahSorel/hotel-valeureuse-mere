<?php
namespace App\Models;
use CodeIgniter\Model;

class ReservationModel extends Model {
    protected $table         = 'reservations';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'chambre_id', 'user_id', 'nom_client', 'email_client',
        'telephone', 'date_arrivee', 'date_depart',
        'nb_personnes', 'statut'
    ];

    // Vérifier si la chambre est disponible pour ces dates
    public function estDisponible($chambre_id, $date_arrivee, $date_depart, $reservation_id = null) {
        $builder = $this->where('chambre_id', $chambre_id)
                        ->where('statut !=', 'annulee')
                        ->where('date_arrivee <', $date_depart)
                        ->where('date_depart >', $date_arrivee);

        if ($reservation_id) {
            $builder->where('id !=', $reservation_id);
        }

        return $builder->countAllResults() === 0;
    }

    // Calculer le nombre de nuits
    public function nombreNuits($date_arrivee, $date_depart) {
        $arrivee = new \DateTime($date_arrivee);
        $depart  = new \DateTime($date_depart);
        return $arrivee->diff($depart)->days;
    }

    // Réservations d'un client connecté
    public function getReservationsClient($user_id) {
        return $this->select('reservations.*, chambres.nom as chambre_nom, chambres.image, chambres.prix')
                    ->join('chambres', 'chambres.id = reservations.chambre_id')
                    ->where('reservations.user_id', $user_id)
                    ->orderBy('reservations.created_at', 'DESC')
                    ->findAll();
    }
}