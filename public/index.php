<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

session_start();

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::set('flight.views.path', $config['views_path']);

require __DIR__ . '/../app/config/routes.php';

// Formulaire de modification
Flight::route('GET /etudiant/@id:[0-9]+/modifier', function ($id) {

    $st = Flight::db()->prepare('SELECT * FROM etudiant WHERE id = ?');
    $st->execute([$id]);
    $etudiant = $st->fetch();

    if (!$etudiant) {
        Flight::notFound();
        return;
    }

    Flight::render('modifier', ['e' => $etudiant]);
});

// Enregistrer les modifications
Flight::route('POST /etudiant/@id:[0-9]+/modifier', function ($id) {

    $req = Flight::request()->data;

    $nom = trim((string) $req->nom);
    $prenom = trim((string) $req->prenom);
    $email = trim((string) $req->email);
    $promo = trim((string) $req->promo);

    if ($nom === '' || $prenom === '' || $email === '' || $promo === '') {

        Flight::render('modifier', [
            'e' => [
                'id' => $id,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'promo' => $promo
            ],
            'error' => 'Tous les champs sont obligatoires'
        ]);

        return;
    }

    $sql = 'UPDATE etudiant SET nom = ?, prenom = ?, email = ?, promo = ? WHERE id = ?';

    $st = Flight::db()->prepare($sql);
    $st->execute([$nom, $prenom, $email, $promo, $id]);

    Flight::redirect('/etudiant/' . $id);
});

Flight::start();
