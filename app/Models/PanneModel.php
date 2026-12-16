<?php
namespace App\Models;
use PDO;
class PanneModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    // Maka ny tracteurs mbola disponibles amin'ny daty iray
    public function getTracteursDisponibles(string $date): array
    {
        $sql = "
            SELECT *
            FROM tracteur t
            WHERE NOT EXISTS (
                SELECT 1
                FROM panne p
                WHERE p.tracteur_id = t.id
                  AND p.date_debut <= ?
                  AND (p.date_fin IS NULL OR p.date_fin >= ?)
            )
            ORDER BY t.id
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$date, $date]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
