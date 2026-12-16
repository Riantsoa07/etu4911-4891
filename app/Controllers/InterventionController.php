<?php

namespace App\Controllers;

use App\Models\InterventionModel;
use Flight;

class InterventionController
{
    public function listeJour(): void
    {
        $date = $_GET['date'] ?? '2026-12-01';

        $model = new InterventionModel(Flight::db());

        $activites = $model->getActiviteParJour($date);
        $benefices = $model->getBeneficeParTracteur();
        $beneficesJour = $model->getBeneficeParJour();

        Flight::render('liste', [
            'date' => $date,
            'activites' => $activites,
            'benefices' => $benefices,
            'beneficesJour' => $beneficesJour
        ]);
    }
}
