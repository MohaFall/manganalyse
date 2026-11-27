<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Vérifier si l'utilisateur est connecté et s'il est administrateur
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['fonction'] !== '1') {
    // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté ou n'est pas administrateur
    header("Location: index.php");
    exit();
}

// Initialiser les variables pour les champs du formulaire
$nom_utilisateur = $prenom_utilisateur = $mot_de_passe = "";
$nom_utilisateur_err = $prenom_utilisateur_err = $mot_de_passe_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pseudo = trim($_POST["pseudo"]);
    
    $login = trim($_POST["login"]);

    $mot_de_passe = password_hash(trim($_POST["mot_de_passe"]), PASSWORD_DEFAULT);
    

    // Si toutes les entrées sont valides, insérer l'utilisateur dans la base de données
    if (empty($nom_utilisateur_err) && empty($prenom_utilisateur_err) && empty($mot_de_passe_err)) {
        $requete_ajout_utilisateur = "INSERT INTO utilisateur (pseudo, login, mot_de_passe, id_fonction) VALUES (?, ?, ?, 1)";
        if ($stmt = mysqli_prepare($connexionBd, $requete_ajout_utilisateur)) {

            mysqli_stmt_bind_param($stmt, "sss", $pseudo, $login, $mot_de_passe);
            if (mysqli_stmt_execute($stmt)) {
                // Rediriger vers la page d'accueil après l'ajout de l'utilisateur
                header("Location: accueil.php");
                exit();
            } else {
                echo "Une erreur s'est produite. Veuillez réessayer plus tard.";
            }
        } else {
            echo "Une erreur s'est produite. Veuillez réessayer plus tard.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Utilisateur Admin - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Ajouter un Utilisateur Admin</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <?= csrf_field() ?>
            <label for="pseudo">Pseudo:</label>
            <input type="text" id="pseudo" name="pseudo" value="<?php echo h($nom_utilisateur); ?>" required>
            <span class="error"><?php echo h($nom_utilisateur_err); ?></span>
            <br>
            
            <label for="login">Login:</label>
            <input type="text" id="login" name="login" value="<?php echo h($prenom_utilisateur); ?>" required>
            <span class="error"><?php echo h($prenom_utilisateur_err); ?></span>
            <br>
            
            <label for="mot_de_passe">Mot de passe:</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <span class="error"><?php echo h($mot_de_passe_err); ?></span>
            <br>
            
            <button type="submit">Ajouter</button>
        </form>
        <a href="accueil.php"><button>Retour</button></a>

    </div>
</body>

</html>
