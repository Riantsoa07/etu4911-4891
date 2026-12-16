<?php
namespace App\Models;

use PDO;

class SalaireModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Maka ny première date misy intervention
    public function getPremiereDate(): ?string
    {
        $sql = "SELECT MIN(date(date_heure_debut)) FROM intervention";
        $st = $this->db->query($sql);

        return $st->fetchColumn() ?: null;
    }

    // Maka ny taux applicable amin'ny daty iray
    public function getTauxPourDate(string $date): array
    {
        $sql = "
            SELECT taux_bas, taux_haut, date_effet
            FROM parametre_salaire
            WHERE date_effet <= ?
            ORDER BY date_effet DESC, id DESC
            LIMIT 1
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$date]);

        $taux = $st->fetch(PDO::FETCH_ASSOC);

        if (!$taux) {
            return [
                'taux_bas' => 6,
                'taux_haut' => 20,
                'date_effet' => ''
            ];
        }

        return $taux;
    }

    // Maka ny tracteurs sy ny recette minimum
    public function getTracteurs(): array
    {
        $sql = "SELECT * FROM tracteur ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Modifier ny recette minimum
    public function modifierMinimum(int $id, float $minimum): void
    {
        $sql = "
            UPDATE tracteur
            SET recette_minimum = ?
            WHERE id = ?
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$minimum, $id]);
    }

    // Ajouter un nouveau taux avec date d'effet
    public function modifierTaux(
        float $tauxBas,
        float $tauxHaut,
        string $dateEffet
    ): void {
        $sql = "
            INSERT INTO parametre_salaire
            (taux_bas, taux_haut, date_effet)
            VALUES (?, ?, ?)
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$tauxBas, $tauxHaut, $dateEffet]);
    }

    // Calculer et enregistrer les salaires d'une journée
    public function calculerSalaires(string $date): void
    {
        // Raha efa voatahiry ny salaires amin'io daty io,
        // tsy averina kajiana intsony.
        $sqlExiste = "
            SELECT COUNT(*)
            FROM salaire_journalier
            WHERE date_jour = ?
        ";

        $stExiste = $this->db->prepare($sqlExiste);
        $stExiste->execute([$date]);

        if ((int)$stExiste->fetchColumn() > 0) {
            return;
        }

        // Maka ny taux applicable amin'io daty io
        $taux = $this->getTauxPourDate($date);

        $this->db->beginTransaction();

        try {
            // Total recette par tracteur et par chauffeur
            $sql = "
                SELECT
                    i.tracteur_id,
                    i.chauffeur_id,
                    SUM(i.recette) AS recette_journaliere,
                    t.recette_minimum
                FROM intervention i
                JOIN tracteur t ON t.id = i.tracteur_id
                WHERE date(i.date_heure_debut) = ?
                GROUP BY i.tracteur_id, i.chauffeur_id
            ";

            $st = $this->db->prepare($sql);
            $st->execute([$date]);

            $interventions = $st->fetchAll(PDO::FETCH_ASSOC);

            foreach ($interventions as $ligne) {
                $recette = (float)$ligne['recette_journaliere'];
                $minimum = (float)$ligne['recette_minimum'];

                if ($recette >= $minimum) {
                    $pourcentage = (float)$taux['taux_haut'];
                } else {
                    $pourcentage = (float)$taux['taux_bas'];
                }

                $salaire = $recette * $pourcentage / 100;

                $insert = "
                    INSERT INTO salaire_journalier
                    (
                        chauffeur_id,
                        tracteur_id,
                        date_jour,
                        recette_journaliere,
                        pourcentage_applique,
                        montant_salaire
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ";

                $stInsert = $this->db->prepare($insert);

                $stInsert->execute([
                    $ligne['chauffeur_id'],
                    $ligne['tracteur_id'],
                    $date,
                    $recette,
                    $pourcentage,
                    $salaire
                ]);
            }

            $this->db->commit();

        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Afficher les salaires enregistrés
    public function getSalaires(string $date): array
    {
        $this->calculerSalaires($date);

        $sql = "
            SELECT
                sj.date_jour,
                c.nom,
                c.prenom,
                t.immatriculation,
                t.recette_minimum,
                sj.recette_journaliere,
                sj.pourcentage_applique,
                sj.montant_salaire
            FROM salaire_journalier sj
            JOIN chauffeur c ON c.id = sj.chauffeur_id
            JOIN tracteur t ON t.id = sj.tracteur_id
            WHERE sj.date_jour = ?
            ORDER BY c.nom
        ";

        $st = $this->db->prepare($sql);
        $st->execute([$date]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}