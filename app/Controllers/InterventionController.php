<?php

namespace App\Controllers;

use App\Models\InterventionModel;
use App\Models\PanneModel;
use Flight;

class InterventionController
{
    public function listeJour(): void
    {
        $date = $_GET['date'] ?? '2026-12-01';

        $db = Flight::db();

        $model = new InterventionModel($db);
        $panneModel = new PanneModel($db);

        $activites = $model->getActiviteParJour($date);
        $benefices = $model->getBeneficeParTracteur();
        $beneficesJour = $model->getBeneficeParJour();

        $tracteursDisponibles = $panneModel->getTracteursDisponibles($date);

        // Taux de panne par mois
        $tauxPannes = $model->getTauxPanneParMois();

        Flight::render('liste', [
            'date' => $date,
            'activites' => $activites,
            'benefices' => $benefices,
            'beneficesJour' => $beneficesJour,
            'tracteursDisponibles' => $tracteursDisponibles,
            'tauxPannes' => $tauxPannes
        ]);
    }
}
