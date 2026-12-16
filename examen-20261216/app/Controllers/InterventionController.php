<?php
namespace App\Controllers;

use App\Models\InterventionModel;
use App\Models\TracteurModel;
use App\Models\ChauffeurModel;
use App\Models\ParcelleModel;
use Flight;

class InterventionController
{
    public function create(): void
    {
        $tracteurs  = (new TracteurModel(Flight::db()))->findAll();
        $chauffeurs = (new ChauffeurModel(Flight::db()))->findAll();
        $parcelles  = (new ParcelleModel(Flight::db()))->findAll();

        Flight::render('intervention_ajouter', [
            'tracteurs'  => $tracteurs,
            'chauffeurs' => $chauffeurs,
            'parcelles'  => $parcelles,
        ]);
    }

    public function store(): void
    {
        $data = Flight::request()->data;
        Flight::redirect('/liste');
    }
        public function listeParJour(): void
    {
        $date = Flight::request()->query->date ?? date('Y-m-d');

        $model = new InterventionModel(Flight::db());
        $lignes = $model->listeParJour($date);

        Flight::render('liste_jour', [
            'date'   => $date,
            'lignes' => $lignes,
        ]);
    }
}
