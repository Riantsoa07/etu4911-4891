<?php

namespace App\Controllers;

use App\Models\InterventionModel;
use Flight;

class InterventionController
{
    public function listeJour(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');

        $model = new InterventionModel(Flight::db());

        $activites = $model->getActiviteParJour($date);

        Flight::render('liste', [
            'date' => $date,
            'activites' => $activites
        ]);
    }
}
