<?php
namespace App\Controllers;

use App\Models\SalaireModel;
use Flight;

class SalaireController
{
    public function index(): void
    {
        $model = new SalaireModel(Flight::db());

        $date = $_GET['date'] ?? $model->getPremiereDate();

        if (!$date) {
            $date = date('Y-m-d');
        }

        $salaires = $model->getSalaires($date);
        $tracteurs = $model->getTracteurs();
        $taux = $model->getTauxPourDate($date);

        $messageErreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);

        Flight::render('salaire', [
            'date' => $date,
            'salaires' => $salaires,
            'tracteurs' => $tracteurs,
            'taux' => $taux,
            'messageErreur' => $messageErreur
        ]);
    }

    // Modifier les taux
    public function modifierPourcentages(): void
    {
        $bas = (float)($_POST['taux_bas'] ?? 0);
        $haut = (float)($_POST['taux_haut'] ?? 0);
        $dateEffet = $_POST['date_effet'] ?? '';

        if (
            $bas <= 0 ||
            $haut <= 0 ||
            $bas > 100 ||
            $haut > 100 ||
            $bas > $haut ||
            !$dateEffet
        ) {
            $_SESSION['erreur'] = "Valeurs des pourcentages invalides.";
            header('Location: /salaires');
            exit;
        }

        $model = new SalaireModel(Flight::db());

        $model->modifierTaux($bas, $haut, $dateEffet);

        header('Location: /salaires?date=' . urlencode($dateEffet));
        exit;
    }

    // Modifier la recette minimum d'un tracteur
    public function modifierMinimum(): void
    {
        $id = (int)($_POST['tracteur_id'] ?? 0);
        $minimum = (float)($_POST['recette_minimum'] ?? 0);

        if ($id <= 0 || $minimum <= 0) {
            $_SESSION['erreur'] = "Recette minimum invalide.";
            header('Location: /salaires');
            exit;
        }

        $model = new SalaireModel(Flight::db());
        $model->modifierMinimum($id, $minimum);

        header('Location: /salaires');
        exit;
    }
}