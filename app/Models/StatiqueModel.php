<?php
namespace App\Models;

use PDO;

class StatiqueModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Afficher les interventions les plus rentables par jour
    public function getInterventionsRentables(): array
    {
        $sql = "
            SELECT
                i.id,
                date(i.date_heure_debut) AS date_jour,
                t.immatriculation,
                c.nom AS chauffeur,
                p.nom AS parcelle,
                i.recette,
                i.gasoil,
                (i.recette - i.gasoil) AS benefice
            FROM intervention i
            JOIN tracteur t ON t.id = i.tracteur_id
            JOIN chauffeur c ON c.id = i.chauffeur_id
            JOIN parcelle p ON p.id = i.parcelle_id
            WHERE (i.recette - i.gasoil) = (
                SELECT MAX(i2.recette - i2.gasoil)
                FROM intervention i2
                WHERE date(i2.date_heure_debut) =
                      date(i.date_heure_debut)
            )
            ORDER BY date_jour
        ";

        $st = $this->db->query($sql);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}