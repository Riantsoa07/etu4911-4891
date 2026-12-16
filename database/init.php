
<?php
// Crée la base SQLite et les données de test
// Exécution : php database/init.php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('PRAGMA foreign_keys = ON');

// Supprimer les anciennes tables
$pdo->exec('DROP TABLE IF EXISTS salaire_journalier');
$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('DROP TABLE IF EXISTS parametre_salaire');

// 1. TABLE TRACTEUR
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE,
    modele TEXT NOT NULL,
    recette_minimum REAL NOT NULL
)');

// 2. TABLE CHAUFFEUR
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
)');

// 3. TABLE PARCELLE
$pdo->exec('CREATE TABLE parcelle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    client TEXT NOT NULL,
    surface_hectares REAL NOT NULL
)');

// 4. TABLE INTERVENTION
$pdo->exec('CREATE TABLE intervention (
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
    FOREIGN KEY (parcelle_id) REFERENCES parcelle(id),

    CHECK (recette >= 0),
    CHECK (gasoil >= 0),
    CHECK (date_heure_fin > date_heure_debut),
    CHECK (date(date_heure_debut) = date(date_heure_fin))
)');

// 5. TABLE PANNE
$pdo->exec('CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,

    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    CHECK (date_fin >= date_debut)
)');

// 6. TABLE PARAMETRE SALAIRE
// On conserve les anciens pourcentages.
$pdo->exec('CREATE TABLE parametre_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_effet TEXT NOT NULL
)');

// 7. TABLE SALAIRE JOURNALIER
// On enregistre le pourcentage utilisé pour chaque salaire.
$pdo->exec('CREATE TABLE salaire_journalier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    chauffeur_id INTEGER NOT NULL,
    tracteur_id INTEGER NOT NULL,
    date_jour TEXT NOT NULL,
    recette_journaliere REAL NOT NULL,
    pourcentage_applique REAL NOT NULL,
    montant_salaire REAL NOT NULL,

    FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id),
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),

    UNIQUE (chauffeur_id, date_jour)
)');

// Vérifier qu'un chauffeur garde le même tracteur
// et qu'un tracteur garde le même chauffeur pendant une journée.
$pdo->exec("
CREATE TRIGGER verifier_affectation_intervention
BEFORE INSERT ON intervention
BEGIN
    SELECT CASE WHEN EXISTS (
        SELECT 1 FROM intervention
        WHERE date(date_heure_debut) = date(NEW.date_heure_debut)
        AND (chauffeur_id != NEW.chauffeur_id
             OR tracteur_id != NEW.tracteur_id)
    )
    THEN RAISE(ABORT, 'Affectation différente pendant la même journée')
    END;
END;
");

$pdo->exec("
CREATE TRIGGER verifier_affectation_intervention_update
BEFORE UPDATE ON intervention
BEGIN
    SELECT CASE WHEN EXISTS (
        SELECT 1 FROM intervention
        WHERE date(date_heure_debut) = date(NEW.date_heure_debut)
        AND id != OLD.id
        AND (chauffeur_id != NEW.chauffeur_id
             OR tracteur_id != NEW.tracteur_id)
    )
    THEN RAISE(ABORT, 'Affectation différente pendant la même journée')
    END;
END;
");

// DONNEES DE TEST

// Tracteurs
$st = $pdo->prepare(
    'INSERT INTO tracteur (immatriculation, modele, recette_minimum)
     VALUES (?, ?, ?)'
);

$tracteurs = [
    ['T-001', 'Kubota', 100000],
    ['T-002', 'Massey Ferguson', 120000],
    ['T-003', 'John Deere', 90000]
];

foreach ($tracteurs as $row) {
    $st->execute($row);
}
// Chauffeurs
$st = $pdo->prepare('INSERT INTO chauffeur (nom, prenom) VALUES (?, ?)');
$chauffeurs = [
    ['Rabe', 'Jean'],
    ['Rakoto', 'Hery'],
    ['Randria', 'Mamy']
];

foreach ($chauffeurs as $row) {
    $st->execute($row);
}
// Parcelles
$st = $pdo->prepare('INSERT INTO parcelle (nom, client, surface_hectares) VALUES (?, ?, ?)');
$parcelles = [
    ['Antanety', 'Client A', 2.5],
    ['Vinaninkarena', 'Client B', 3.0],
    ['Ambohimena', 'Client C', 1.5],
    ['Andranomanelatra', 'Client D', 4.0]
];

foreach ($parcelles as $row) {
    $st->execute($row);
}

// Interventions : 12 interventions réparties sur 3 jours
$st = $pdo->prepare('INSERT INTO intervention(tracteur_id, chauffeur_id, parcelle_id,date_heure_debut, date_heure_fin, recette, gasoil)VALUES (?, ?, ?, ?, ?, ?, ?)');
$interventions = [

    [1, 1, 1, '2026-12-01 08:00', '2026-12-01 10:00', 70000, 15000],
    [1, 1, 2, '2026-12-01 10:30', '2026-12-01 12:00', 50000, 10000],
    [2, 2, 3, '2026-12-01 08:00', '2026-12-01 11:00', 80000, 20000],
    [3, 3, 4, '2026-12-01 08:00', '2026-12-01 12:00', 110000, 25000],

    [2, 1, 1, '2026-12-02 08:00', '2026-12-02 10:00', 60000, 12000],
    [2, 1, 2, '2026-12-02 10:30', '2026-12-02 12:00', 50000, 10000],
    [3, 2, 3, '2026-12-02 08:00', '2026-12-02 11:00', 70000, 15000],
    [1, 3, 4, '2026-12-02 08:00', '2026-12-02 12:00', 130000, 30000],

    [3, 1, 1, '2026-12-03 08:00', '2026-12-03 10:00', 60000, 10000],
    [3, 1, 2, '2026-12-03 10:30', '2026-12-03 12:00', 50000, 12000],
    [1, 2, 3, '2026-12-03 08:00', '2026-12-03 11:00', 70000, 15000],
    [2, 3, 4, '2026-12-03 08:00', '2026-12-03 12:00', 150000, 35000]
];

foreach ($interventions as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('INSERT INTO panne (tracteur_id, date_debut, date_fin) VALUES (?, ?, ?)'
);

$st->execute([2, '2026-12-05', '2026-12-06']);

// Pourcentages initiaux
$pdo->exec(" INSERT INTO parametre_salaire(taux_bas, taux_haut, date_effet)VALUES (6, 20, '2026-12-01')");

$pdo->exec("
INSERT INTO salaire_journalier
(chauffeur_id, tracteur_id, date_jour,
 recette_journaliere, pourcentage_applique, montant_salaire)
SELECT
    i.chauffeur_id,
    i.tracteur_id,
    date(i.date_heure_debut),
    SUM(i.recette),
    CASE
        WHEN SUM(i.recette) >= t.recette_minimum
        THEN p.taux_haut
        ELSE p.taux_bas
    END,
    ROUND(
        SUM(i.recette) *
        CASE
            WHEN SUM(i.recette) >= t.recette_minimum
            THEN p.taux_haut
            ELSE p.taux_bas
        END / 100,
        2
    )
FROM intervention i
JOIN tracteur t ON t.id = i.tracteur_id
CROSS JOIN parametre_salaire p
GROUP BY
    i.chauffeur_id,
    i.tracteur_id,
    date(i.date_heure_debut)
");

echo "Base SQLite créée avec succès !\n";
echo "3 tracteurs, 3 chauffeurs, 4 parcelles et 12 interventions.\n";
