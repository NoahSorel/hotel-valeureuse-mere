<?php
namespace App\Controllers;
use App\Models\ChambreModel;

class Chambres extends BaseController {

    public function index() {
        $model = new ChambreModel();
        $type  = $this->request->getGet('type');

        if ($type) {
            $chambres = $model->where('type', $type)->findAll();
        } else {
            $chambres = $model->findAll();
        }

        $data = [
            'titre'    => 'Nos Chambres — Hôtel Montagnard',
            'chambres' => $chambres,
            'type'     => $type,
        ];

        return view('chambres/liste', $data);
    }

    public function detail($id) {
        $model   = new ChambreModel();
        $chambre = $model->find($id);

        if (!$chambre) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Chambre introuvable");
        }

        $data = [
            'titre'   => $chambre['nom'] . ' — Hôtel Montagnard',
            'chambre' => $chambre,
        ];

        return view('chambres/detail', $data);
    }
}