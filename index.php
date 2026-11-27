<?php require_once __DIR__ . '/security.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <script src="script.js"></script>
    <style>
        .container {
    position: relative;
    width: 900px;
    max-width: 100%;
    height: 500px;
    background-color: rgba(255, 255, 255, 0.9); /* Ajout d'une légère transparence */
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    display: flex;
}
    </style>
</head>

<body>

    <div class="container">
        <div class="login" id="login-div">
            <h2>Connexion</h2>
            <form action="traitement/login.php" method="post">
                <?= csrf_field() ?>
                <input type="text" name="log" id="log" required maxlength="16" placeholder="login">
                <input type="password" name="mdp" id="mdp" required maxlength="16" placeholder="mot de passe">
                <button>Connexion</button>
            </form>
            <p class="txtFin">Pas encore inscrit ? <a href="#" id="switch-to-register">Inscrivez-vous</a>
            <br><br><br>
            <a href="accueil.php">Connexion invité</a></p>
        </div>

        <div class="info" id="info-div">
            <img src="photo/logo_transparent.png" alt="MangAnalyse Logo" style="max-width: 100%; height: 70%;">
            <p>Le site ultime pour les critiques de mangas</p>
            <p>&copy; 2024 MangAnalyse</p>
        </div>

        <div class="register" id="register-div" style="display: none;">
            <h2>Inscription</h2>
            <form action="traitement/inscription.php" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="text" name="pseudo" id="pseudo" required maxlength="16" placeholder="Pseudo">
                <input type="text" name="log" id="log" required maxlength="32" placeholder="login">
                <input type="password" name="mdp" id="mdp" required maxlength="16" placeholder="Mot de passe">
                <input type="file" name="file" id="file">
                <button>Inscription</button>
            </form>
            <p class="txtFin">Déjà inscrit ? <a href="#" id="switch-to-login">Connectez-vous</a></p>
        </div>
    </div>

    
</body>

</html>
