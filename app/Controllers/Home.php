<?php
namespace App\Controllers;
use App\Models\ChambreModel;
use App\Models\AvisModel;

class Home extends BaseController {
    public function index() {
        $chambreModel = new ChambreModel();
        $avisModel    = new AvisModel();

        $data = [
            'titre'    => 'Accueil — Hôtel Montagnard',
            'chambres' => $chambreModel->limit(4)->findAll(),
            'avis'     => $avisModel->getAvisAvecNom(),
        ];

        return view('home/index', $data);
    }
}