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

    // Liste des activités par jour
    public function getActiviteParJour(string $date): array
    {
        $sql = "
            SELECT
                date_jour,
                tracteur_id,
                chauffeur_id,
                hectares,
                recette,
                gasoil,
                benefice_tracteur,
                SUM(benefice_tracteur) OVER (
                    PARTITION BY date_jour
                ) AS benefice_jour
            FROM (
                SELECT
                    date(i.date_heure_debut) AS date_jour,
                    t.id AS tracteur_id,
                    c.id AS chauffeur_id,
                    SUM(p.surface_hectares) AS hectares,
                    SUM(i.recette) AS recette,
                    SUM(i.gasoil) AS gasoil,
                    SUM(i.recette) - SUM(i.gasoil)
                        AS benefice_tracteur
                FROM intervention i
                JOIN tracteur t
                    ON i.tracteur_id = t.id
                JOIN chauffeur c
                    ON i.chauffeur_id = c.id
                JOIN parcelle p
                    ON i.parcelle_id = p.id
                WHERE date(i.date_heure_debut) = ?
                GROUP BY
                    date(i.date_heure_debut),
                    t.id,
                    c.id
            )
            ORDER BY tracteur_id
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$date]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
