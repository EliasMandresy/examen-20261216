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