<?php
require_once __DIR__ . '/../security.php';
// Détruire toutes les variables de session
session_destroy();
// Rediriger vers la page d'accueil
header("Location: ../index.php");
exit();
?>