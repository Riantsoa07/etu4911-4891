
<?php
use App\Controllers\EtudiantController;

// Accueil
Flight::route('GET /', [EtudiantController::class, 'index']);

// Gestion des étudiants
Flight::route('GET /etudiant/ajouter', [EtudiantController::class, 'create']);
Flight::route('POST /etudiant/ajouter', [EtudiantController::class, 'store']);

Flight::route('GET /etudiant/@id:[0-9]+/modifier', [EtudiantController::class, 'edit']);
Flight::route('POST /etudiant/@id:[0-9]+/modifier', [EtudiantController::class, 'update']);

Flight::route('GET /etudiant/@id:[0-9]+', [EtudiantController::class, 'show']);
