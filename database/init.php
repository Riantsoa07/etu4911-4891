
<?php

$dbPath = __DIR__ . '/app.sqlite';

$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {

    // Supprimer les anciennes tables
    $db->exec("
        DROP TABLE IF EXISTS salaire_journalier;
        DROP TABLE IF EXISTS parametre_salaire;
        DROP TABLE IF EXISTS panne;
        DROP TABLE IF EXISTS intervention;
        DROP TABLE IF EXISTS parcelle;
        DROP TABLE IF EXISTS chauffeur;
        DROP TABLE IF EXISTS tracteur;
    ");

    // Table tracteur
    $db->exec("
        CREATE TABLE tracteur (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            immatriculation TEXT NOT NULL,
            modele TEXT NOT NULL,
            recette_minimum REAL NOT NULL
        );
    ");

    // Table chauffeur
    $db->exec("
        CREATE TABLE chauffeur (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            prenom TEXT NOT NULL
        );
    ");

    // Table parcelle
    $db->exec("
        CREATE TABLE parcelle (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            client TEXT NOT NULL,
            surface_hectares REAL NOT NULL
        );
    ");

    // Table intervention
    $db->exec("
        CREATE TABLE intervention (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            tracteur_id INTEGER NOT NULL,
            chauffeur_id INTEGER NOT NULL,
            parcelle_id INTEGER NOT NULL,
            date_heure_debut TEXT NOT NULL,
            date_heure_fin TEXT NOT NULL,
            recette REAL NOT NULL,
            gasoil REAL NOT NULL,

            FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
            FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id),
            FOREIGN KEY (parcelle_id) REFERENCES parcelle(id)
        );
    ");

    // Table panne
    $db->exec("
        CREATE TABLE panne (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            tracteur_id INTEGER NOT NULL,
            date_debut TEXT NOT NULL,
            date_fin TEXT,

            FOREIGN KEY (tracteur_id) REFERENCES tracteur(id)
        );
    ");

    // Table parametre salaire
    $db->exec("
        CREATE TABLE parametre_salaire (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            taux_bas REAL NOT NULL,
            taux_haut REAL NOT NULL,
            date_effet TEXT NOT NULL
        );
    ");

    // Table salaire journalier
    $db->exec("
        CREATE TABLE salaire_journalier (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            chauffeur_id INTEGER NOT NULL,
            tracteur_id INTEGER NOT NULL,
            date_jour TEXT NOT NULL,
            recette_journaliere REAL NOT NULL,
            pourcentage_applique REAL NOT NULL,
            montant_salaire REAL NOT NULL,

            FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id),
            FOREIGN KEY (tracteur_id) REFERENCES tracteur(id)
        );
    ");

    // Vérifier l'affectation lors d'un INSERT
    $db->exec("
        CREATE TRIGGER verifier_affectation_intervention
        BEFORE INSERT ON intervention
        BEGIN
            SELECT CASE WHEN EXISTS (
                SELECT 1
                FROM intervention
                WHERE date(date_heure_debut) = date(NEW.date_heure_debut)
                AND (
                    (chauffeur_id = NEW.chauffeur_id
                     AND tracteur_id != NEW.tracteur_id)
                    OR
                    (tracteur_id = NEW.tracteur_id
                     AND chauffeur_id != NEW.chauffeur_id)
                )
            )
            THEN RAISE(ABORT, 'Affectation différente pendant la même journée')
            END;
        END;
    ");

    // Vérifier l'affectation lors d'un UPDATE
    $db->exec("
        CREATE TRIGGER verifier_affectation_intervention_update
        BEFORE UPDATE ON intervention
        BEGIN
            SELECT CASE WHEN EXISTS (
                SELECT 1
                FROM intervention
                WHERE date(date_heure_debut) = date(NEW.date_heure_debut)
                AND id != OLD.id
                AND (
                    (chauffeur_id = NEW.chauffeur_id
                     AND tracteur_id != NEW.tracteur_id)
                    OR
                    (tracteur_id = NEW.tracteur_id
                     AND chauffeur_id != NEW.chauffeur_id)
                )
            )
            THEN RAISE(ABORT, 'Affectation différente pendant la même journée')
            END;
        END;
    ");

    // Ajouter les tracteurs
    $db->exec("
        INSERT INTO tracteur (immatriculation, modele, recette_minimum)
        VALUES
        ('TRACT-001', 'John Deere', 100000),
        ('TRACT-002', 'Massey Ferguson', 120000),
        ('TRACT-003', 'New Holland', 90000);
    ");

    // Ajouter les chauffeurs
    $db->exec("
        INSERT INTO chauffeur (nom, prenom)
        VALUES
        ('Rakoto', 'Jean'),
        ('Rabe', 'Paul'),
        ('Rasoa', 'Marie');
    ");

    // Ajouter les parcelles
    $db->exec("
        INSERT INTO parcelle (nom, client, surface_hectares)
        VALUES
        ('Parcelle A', 'Client A', 2.5),
        ('Parcelle B', 'Client B', 3.0),
        ('Parcelle C', 'Client C', 1.5),
        ('Parcelle D', 'Client D', 4.0);
    ");

    // Ajouter les interventions
    $db->exec("
        INSERT INTO intervention
        (tracteur_id, chauffeur_id, parcelle_id,
         date_heure_debut, date_heure_fin, recette, gasoil)
        VALUES
        (1, 1, 1, '2026-12-01 08:00:00', '2026-12-01 10:00:00', 150000, 30000),
        (1, 1, 2, '2026-12-01 10:30:00', '2026-12-01 12:00:00', 100000, 20000),
        (2, 2, 3, '2026-12-01 08:00:00', '2026-12-01 11:00:00', 180000, 40000),
        (3, 3, 4, '2026-12-01 13:00:00', '2026-12-01 16:00:00', 200000, 50000),

        (1, 2, 1, '2026-12-02 08:00:00', '2026-12-02 10:00:00', 140000, 25000),
        (1, 2, 2, '2026-12-02 10:30:00', '2026-12-02 12:00:00', 110000, 25000),
        (2, 1, 3, '2026-12-02 08:00:00', '2026-12-02 11:00:00', 160000, 35000),
        (3, 3, 4, '2026-12-02 13:00:00', '2026-12-02 16:00:00', 190000, 45000),

        (1, 3, 1, '2026-12-03 08:00:00', '2026-12-03 10:00:00', 130000, 20000),
        (1, 3, 2, '2026-12-03 10:30:00', '2026-12-03 12:00:00', 120000, 25000),
        (2, 2, 3, '2026-12-03 08:00:00', '2026-12-03 11:00:00', 170000, 40000),
        (3, 1, 4, '2026-12-03 13:00:00', '2026-12-03 16:00:00', 210000, 50000);
    ");

    // Ajouter une panne
    $db->exec("
        INSERT INTO panne (tracteur_id, date_debut, date_fin)
        VALUES (3, '2026-12-04', '2026-12-05');
    ");

    // Paramètres de salaire initiaux
    $db->exec("
        INSERT INTO parametre_salaire (taux_bas, taux_haut, date_effet)
        VALUES (6, 20, '2026-12-01');
    ");

    echo "Base SQLite créée avec succès !<br>";
    echo "3 tracteurs, 3 chauffeurs, 4 parcelles et 12 interventions.";

} catch (PDOException $e) {

    echo "Erreur : " . htmlspecialchars($e->getMessage());

}
