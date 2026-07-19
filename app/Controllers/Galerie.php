<?php
namespace App\Controllers;
use App\Models\ChambreModel;

class Galerie extends BaseController {
    public function index() {
        $model = new ChambreModel();
        return view('galerie/index', [
            'titre'    => 'Galerie — Hotel La Valeureuse Mere',
            'chambres' => $model->findAll(),
        ]);
    }
}