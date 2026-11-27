<?php
require_once __DIR__ . '/../security.php';

// Vérifier si le formulaire de connexion a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("connexion.php");

    $login = $_POST['log'];
    $mdp = $_POST['mdp'];

    // Requête préparée : le login ne peut pas modifier la requête (pas d'injection SQL)
    $stmt = mysqli_prepare($connexionBd, "SELECT * FROM utilisateur WHERE login = ?");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
    $utilisateur = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // password_verify compare le mot de passe saisi avec l'empreinte stockée
    if ($utilisateur && password_verify($mdp, $utilisateur['mot_de_passe'])) {
        // New session id: an id known before the login is now useless
        session_regenerate_id(true);
        $_SESSION['utilisateur_id'] = $utilisateur['id_utilisateur'];
        $_SESSION['fonction'] = (string) $utilisateur['id_fonction']; // the pages compare with '1'
        $_SESSION['pseudo'] = $utilisateur['pseudo'];

        header("Location: ../accueil.php");
        exit();
    } else {
        $_SESSION['erreur'] = "Login ou mot de passe incorrect.";
        header("Location: ../index.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
