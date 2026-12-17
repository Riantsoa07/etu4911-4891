<?php
namespace App\Controllers;

use App\Models\StatiqueModel;
use Flight;

class StatiqueController
{
    public function index(): void
    {
        $model = new StatiqueModel(Flight::db());

        $interventions = $model->getInterventionsRentables();

        Flight::render('statistique', [
            'interventions' => $interventions
        ]);
    }
}