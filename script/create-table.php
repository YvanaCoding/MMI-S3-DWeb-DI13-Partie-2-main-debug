<?php
declare(strict_types=1);
require_once '../config/db.inc.php';

try {
    $dbh = new PDO("$server:host=$host;dbname=$base", $user, $pass);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

// Supprimer si la table existe déjà
$dbh->query('DROP TABLE IF EXISTS vehicule');

// Créer la table
$dbh->query(<<<SQL
    CREATE TABLE IF NOT EXISTS `vehicule` (
        `id` int PRIMARY KEY NOT NULL AUTO_INCREMENT,
        `marque` varchar(255),
        `type` ENUM ('Essence', 'Diesel', 'Electrique'),
        `puissance` smallint,
        `kilometrage` float,
        `autonomie` float
    );
SQL
);

$dbh = null;

// commande à exécuter :
// cd <votre path>/scripts
// php create-table.php
