<?php

use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

// Liste des activités par jour
Flight::route(
    'GET /liste',
    [InterventionController::class, 'listeJour']
);


// Afficher les salaires journaliers
Flight::route(
    'GET /salaires',
    [SalaireController::class, 'index']
);

// Modifier les pourcentages
Flight::route(
    'POST /salaires/pourcentages',
    [SalaireController::class, 'modifierPourcentages']
);

// Modifier la recette minimum par tracteur
Flight::route(
    'POST /salaires/minimum',
    [SalaireController::class, 'modifierMinimum']
);