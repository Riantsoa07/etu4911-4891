<?php

use App\Controllers\InterventionController;
use App\Controllers\SalaireController;
use App\Controllers\InterventionSaisieController;
use App\Controllers\StatiqueController;

Flight::route('GET /', function () {
    Flight::redirect('/liste');
});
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
// Page 1 : formulaire de saisie
Flight::route(
    'GET /intervention',
    [InterventionSaisieController::class, 'index']
);

Flight::route(
    'POST /intervention/ajouter',
    [InterventionSaisieController::class, 'ajouter']
);



Flight::route(
    'GET /statistiques',
    [StatiqueController::class, 'index']
);