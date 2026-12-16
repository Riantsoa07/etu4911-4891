<?php

namespace App\Models;

use PDO;

class InterventionSaisieModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getTracteurs(): array
    {
        $sql = "SELECT id, immatriculation FROM tracteur ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChauffeurs(): array
    {
        $sql = "SELECT id, nom, prenom FROM chauffeur ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getParcelles(): array
    {
        $sql = "SELECT id, nom FROM parcelle ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter(
        int $tracteurId,
        int $chauffeurId,
        int $parcelleId,
        string $dateDebut,
        string $dateFin,
        float $recette,
        float $gasoil
    ): void {
        $sql = "
            INSERT INTO intervention
            (
                tracteur_id,
                chauffeur_id,
                parcelle_id,
                date_heure_debut,
                date_heure_fin,
                recette,
                gasoil
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";

        $st = $this->db->prepare($sql);

        $st->execute([
            $tracteurId,
            $chauffeurId,
            $parcelleId,
            $dateDebut,
            $dateFin,
            $recette,
            $gasoil
        ]);
    }
}