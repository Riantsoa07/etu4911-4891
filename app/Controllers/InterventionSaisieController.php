<?php

namespace App\Controllers;

use App\Models\InterventionSaisieModel;
use Flight;

class InterventionSaisieController
{
    public function index(): void
    {
        $model = new InterventionSaisieModel(Flight::db());

        $tracteurs = $model->getTracteurs();
        $chauffeurs = $model->getChauffeurs();
        $parcelles = $model->getParcelles();

        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        Flight::render('intervention_saisie', [
            'tracteurs' => $tracteurs,
            'chauffeurs' => $chauffeurs,
            'parcelles' => $parcelles,
            'message' => $message
        ]);
    }

    public function ajouter(): void
    {
        $tracteurId = (int)($_POST['tracteur_id'] ?? 0);
        $chauffeurId = (int)($_POST['chauffeur_id'] ?? 0);
        $parcelleId = (int)($_POST['parcelle_id'] ?? 0);

        $dateDebut = $_POST['date_heure_debut'] ?? '';
        $dateFin = $_POST['date_heure_fin'] ?? '';

        $recette = (float)($_POST['recette'] ?? -1);
        $gasoil = (float)($_POST['gasoil'] ?? -1);

        if (
            $tracteurId <= 0 ||
            $chauffeurId <= 0 ||
            $parcelleId <= 0 ||
            $dateDebut == '' ||
            $dateFin == '' ||
            $dateFin < $dateDebut ||
            $recette < 0 ||
            $gasoil < 0
        ) {
            $_SESSION['message'] = "Veuillez vérifier les informations saisies.";
            header('Location: /intervention');
            exit;
        }

        $model = new InterventionSaisieModel(Flight::db());

        $model->ajouter(
            $tracteurId,
            $chauffeurId,
            $parcelleId,
            $dateDebut,
            $dateFin,
            $recette,
            $gasoil
        );

        $_SESSION['message'] = "Intervention enregistrée avec succès.";

        header('Location: /intervention');
        exit;
    }
}