<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }
    public function create(): void 
    {
        Flight::render('ajout');
    }
    public function store(): void 
    {
        $data = Flight::request()->data;
        $nom = trim((string) $data->nom);
        $prenom = trim((string) $data->prenom);
        $email = trim((string) $data->email);
        $promo = trim((string) $data->promo);

        if($nom === '' || $prenom === '' || $email === '' || $promo === ''){
            Flight::render('ajout', ['error' => 'Vous devez remplir tous le formulaire']);
            return;
        }
        $model = new EtudiantModel(Flight::db());
        $model->insert($nom, $prenom, $email, $promo);
        Flight::redirect('/');
    }

        // Afficher le formulaire prérempli
        public function edit(string $id): void
        {
            $model = new EtudiantModel(Flight::db());
            $etudiant = $model->find((int) $id);
            if ($etudiant === null) {
                Flight::notFound();
                return;
            }
            Flight::render('modifier', ['e' => $etudiant]);
        }
    
        // Enregistrer les modifications
        public function update(string $id): void
        {
            $model = new EtudiantModel(Flight::db());
            $etudiant = $model->find((int) $id);
            if ($etudiant === null) {
                Flight::notFound();
                return;
            } 
            $data = Flight::request()->data;
            $nom = trim((string) $data->nom);
            $prenom = trim((string) $data->prenom);
            $email = trim((string) $data->email);
            $promo = trim((string) $data->promo);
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
            $model->update((int) $id, $nom, $prenom, $email, $promo);
            Flight::redirect('/etudiant/' . $id);
        }
}
