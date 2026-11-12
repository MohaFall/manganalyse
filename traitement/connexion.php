<?php
// Database settings are read from the .env file (ignored by Git), never written in the code.
$env = parse_ini_file(__DIR__ . '/../.env');
if ($env === false) {
    die("Fichier .env introuvable : copiez .env.example en .env puis remplissez-le.");
}

mysqli_report(MYSQLI_REPORT_OFF);
$connexionBd = mysqli_connect($env['DB_HOST'], $env['DB_USER'], $env['DB_PASSWORD'], $env['DB_NAME']);
if (!$connexionBd) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}
mysqli_set_charset($connexionBd, 'utf8mb4');
