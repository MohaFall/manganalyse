<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

// Vérifier si le formulaire d'inscription a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Inclure le fichier de configuration de la base de données
    include("connexion.php");

    $pseudo = $_POST['pseudo'];
    $login = $_POST['log'];
    $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT); // empreinte du mot de passe

    // Gestion de l'envoi de la photo de profil
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $file_name = basename($_FILES['file']['name']);
        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $path = "../photo/user/$file_name";

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            echo "<center><p>Seules les images JPG, PNG et GIF sont acceptées</p></center>";
        } elseif (move_uploaded_file($_FILES['file']['tmp_name'], $path)) {
            // id_fonction = 2 : compte utilisateur normal
            $stmt = mysqli_prepare($connexionBd, "INSERT INTO utilisateur (pseudo, login, mot_de_passe, photo_utilisateur, id_fonction) VALUES (?, ?, ?, ?, 2)");
            mysqli_stmt_bind_param($stmt, "ssss", $pseudo, $login, $mdp, $file_name);

            if (mysqli_stmt_execute($stmt)) {
                echo "<center><p>Enregistrement effectué</p></center>";
            } else {
                echo "<center><p>Erreur lors de l'enregistrement</p></center>";
            }
        } else {
            echo "<center><p>Erreur lors du chargement de l'image</p></center>";
        }
    } else {
        echo "<center><p>Aucune image téléchargée ou une erreur est survenue</p></center>";
    }
    echo "<center><a href='../index.php'>Retour</a></center>";

    // Fermer la connexion à la base de données
    mysqli_close($connexionBd);
} else {
    // Redirection vers la page de connexion si le formulaire n'a pas été soumis
    header("Location: ../index.php");
    exit();
}
?>
    
    </body>
    </html>