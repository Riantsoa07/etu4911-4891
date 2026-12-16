<?php

namespace App\Models;

use PDO;

class InterventionModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Liste des tracteurs et chauffeurs par jour
    public function getActiviteParJour(string $date): array
    {
        $sql = "
            SELECT
                t.immatriculation AS tracteur,
                c.nom AS nom_chauffeur,
                c.prenom AS prenom_chauffeur,
                SUM(p.surface_hectares) AS hectares,
                SUM(i.recette) AS recette,
                SUM(i.gasoil) AS gasoil
            FROM intervention i
            JOIN tracteur t ON i.tracteur_id = t.id
            JOIN chauffeur c ON i.chauffeur_id = c.id
            JOIN parcelle p ON i.parcelle_id = p.id
            WHERE date(i.date_heure_debut) = ?
            GROUP BY t.id, c.id
            ORDER BY t.id
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$date]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficeParTracteur(): array
    {
        $sql = "
            SELECT
                t.immatriculation AS tracteur,
                SUM(i.recette) AS total_recette,
                SUM(i.gasoil) AS total_gasoil,
                SUM(i.recette) - SUM(i.gasoil) AS benefice
            FROM intervention i
            JOIN tracteur t ON i.tracteur_id = t.id
            GROUP BY t.id
            ORDER BY t.id
        ";

        $st = $this->db->query($sql);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficeParJour(): array
    {
        $sql = "
            SELECT
                date(i.date_heure_debut) AS jour,
                SUM(i.recette) AS total_recette,
                SUM(i.gasoil) AS total_gasoil,
                SUM(i.recette) - SUM(i.gasoil) AS benefice
            FROM intervention i
            GROUP BY date(i.date_heure_debut)
            ORDER BY jour
        ";

        $st = $this->db->query($sql);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    // Taux de panne par mois pour chaque tracteur
    public function getTauxPanneParMois(): array
    {
        $sql = "
            WITH RECURSIVE jours_panne AS (
                SELECT
                    tracteur_id,
                    date(date_debut) AS jour,
                    date(COALESCE(date_fin, date('now'))) AS fin
                FROM panne

                UNION ALL

                SELECT
                    tracteur_id,
                    date(jour, '+1 day'),
                    fin
                FROM jours_panne
                WHERE jour < fin
            ),

            jours_ouvrables AS (
                SELECT DISTINCT
                    tracteur_id,
                    jour
                FROM jours_panne
                WHERE strftime('%w', jour) NOT IN ('0', '6')
            )

            SELECT
                t.id AS tracteur_id,
                t.immatriculation AS tracteur,
                strftime('%Y-%m', j.jour) AS mois,
                COUNT(*) AS nombre_jours_panne,
                ROUND(COUNT(*) * 100.0 / 22, 2) AS taux_panne
            FROM jours_ouvrables j
            JOIN tracteur t ON t.id = j.tracteur_id
            GROUP BY
                t.id,
                t.immatriculation,
                strftime('%Y-%m', j.jour)
            ORDER BY mois, t.id
        ";

        $st = $this->db->query($sql);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
