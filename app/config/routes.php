
<?php

use App\Controllers\InterventionController;

// Liste des activités par jour
Flight::route(
    'GET /liste',
    [InterventionController::class, 'listeJour']
);
