<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$pdo->exec('PRAGMA foreign_keys = OFF');
$tables = [
    'intervention',
    'panne',
    'affectation_jour',
    'pourcentage_salaire',
    'parcelle',
    'tracteur',
    'chauffeur',
];
foreach ($tables as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
}
$pdo->exec('PRAGMA foreign_keys = ON');



// Tracteurs
$pdo->exec('CREATE TABLE tracteur (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation     TEXT NOT NULL UNIQUE,
    marque          TEXT,
    recette_min     REAL NOT NULL DEFAULT 0
)');

// Chauffeurs
$pdo->exec('CREATE TABLE chauffeur (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    nom             TEXT NOT NULL,
    prenom          TEXT NOT NULL
)');

// Parcelles 
$pdo->exec('CREATE TABLE parcelle (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    nom             TEXT NOT NULL,
    surface_ha      REAL NOT NULL
)');


$pdo->exec('CREATE TABLE affectation_jour (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour       TEXT NOT NULL,          
    tracteur_id     INTEGER NOT NULL,
    chauffeur_id    INTEGER NOT NULL,
    UNIQUE(date_jour, tracteur_id),
    UNIQUE(date_jour, chauffeur_id),
    FOREIGN KEY (tracteur_id)  REFERENCES tracteur(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id)
)');



// Interventions
$pdo->exec('CREATE TABLE intervention (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id      INTEGER NOT NULL,
    parcelle_id         INTEGER NOT NULL,
    date_heure_debut    TEXT NOT NULL,      -- YYYY-MM-DD HH:MM
    date_heure_fin      TEXT NOT NULL,
    montant_recette     REAL NOT NULL,
    montant_gasoil      REAL NOT NULL DEFAULT 0,
    FOREIGN KEY (affectation_id) REFERENCES affectation_jour(id),
    FOREIGN KEY (parcelle_id)    REFERENCES parcelle(id)
)');

// Pannes (période)
$pdo->exec('CREATE TABLE panne (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id     INTEGER NOT NULL,
    date_debut      TEXT NOT NULL,          -- YYYY-MM-DD
    date_fin        TEXT NOT NULL,          -- YYYY-MM-DD
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id)
)');

// Pourcentages de salaire avec historique (date d\'effet)
$pdo->exec('CREATE TABLE pourcentage_salaire (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    pourcentage_bas     REAL NOT NULL,      -- ex: 6
    pourcentage_haut    REAL NOT NULL,      -- ex: 20
    date_effet          TEXT NOT NULL       -- YYYY-MM-DD
)');

//  DONNÉES DE TEST 

// Tracteurs (avec recette minimum)
$st = $pdo->prepare('INSERT INTO tracteur (immatriculation, marque, recette_min) VALUES (?,?,?)');
$st->execute(['TRK-001', 'John Deere', 150000]);
$st->execute(['TRK-002', 'Massey Ferguson', 120000]);
$st->execute(['TRK-003', 'New Holland', 180000]);

// Chauffeurs
$st = $pdo->prepare('INSERT INTO chauffeur (nom, prenom) VALUES (?,?)');
$st->execute(['Rakoto', 'Jean']);
$st->execute(['Rabe', 'Paul']);
$st->execute(['Andriana', 'Marc']);

// Parcelles
$st = $pdo->prepare('INSERT INTO parcelle (nom, surface_ha) VALUES (?,?)');
$st->execute(['Parcelle Antanety', 2.5]);
$st->execute(['Parcelle Vinaninkarena', 3.0]);
$st->execute(['Parcelle Ambohimanga', 1.8]);
$st->execute(['Parcelle Antsirabe Nord', 4.2]);

// Pourcentages initiaux (en vigueur depuis le début)
$pdo->exec("INSERT INTO pourcentage_salaire (pourcentage_bas, pourcentage_haut, date_effet)
            VALUES (6, 20, '2026-01-01')");

// Affectations + Interventions sur 3 jours
// Jour 1 : 2026-12-10
$pdo->exec("INSERT INTO affectation_jour (date_jour, tracteur_id, chauffeur_id) VALUES
    ('2026-12-10', 1, 1),
    ('2026-12-10', 2, 2)");

$pdo->exec("INSERT INTO intervention (affectation_id, parcelle_id, date_heure_debut, date_heure_fin, montant_recette, montant_gasoil) VALUES
    (1, 1, '2026-12-10 08:00', '2026-12-10 11:00', 80000, 15000),
    (1, 2, '2026-12-10 13:00', '2026-12-10 16:30', 95000, 18000),
    (2, 3, '2026-12-10 07:30', '2026-12-10 12:00', 70000, 12000)");

// Jour 2 : 2026-12-11
$pdo->exec("INSERT INTO affectation_jour (date_jour, tracteur_id, chauffeur_id) VALUES
    ('2026-12-11', 1, 2),
    ('2026-12-11', 3, 3)");

$pdo->exec("INSERT INTO intervention (affectation_id, parcelle_id, date_heure_debut, date_heure_fin, montant_recette, montant_gasoil) VALUES
    (3, 1, '2026-12-11 08:00', '2026-12-11 12:00', 90000, 16000),
    (3, 4, '2026-12-11 13:30', '2026-12-11 17:00', 110000, 22000),
    (4, 2, '2026-12-11 07:00', '2026-12-11 11:30', 85000, 14000),
    (4, 3, '2026-12-11 13:00', '2026-12-11 16:00', 60000, 10000)");

// Jour 3 : 2026-12-12
$pdo->exec("INSERT INTO affectation_jour (date_jour, tracteur_id, chauffeur_id) VALUES
    ('2026-12-12', 2, 1),
    ('2026-12-12', 3, 2)");

$pdo->exec("INSERT INTO intervention (affectation_id, parcelle_id, date_heure_debut, date_heure_fin, montant_recette, montant_gasoil) VALUES
    (5, 4, '2026-12-12 08:00', '2026-12-12 12:30', 130000, 25000),
    (5, 1, '2026-12-12 14:00', '2026-12-12 17:00', 75000, 13000),
    (6, 2, '2026-12-12 07:30', '2026-12-12 11:00', 70000, 11000)");

// Quelques pannes
$pdo->exec("INSERT INTO panne (tracteur_id, date_debut, date_fin) VALUES
    (1, '2026-12-13', '2026-12-15'),
    (3, '2026-12-11', '2026-12-11')");

echo "Base créée avec succès : database/app.sqlite\n";
echo "Tables : tracteur, chauffeur, parcelle, affectation_jour, intervention, panne, pourcentage_salaire\n";
echo "Données de test : 3 tracteurs, 3 chauffeurs, 4 parcelles, 10 interventions sur 3 jours\n";