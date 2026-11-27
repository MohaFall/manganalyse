<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Récupérer tous les utilisateurs
$requete_users = "SELECT utilisateur.id_utilisateur, utilisateur.pseudo, utilisateur.photo_utilisateur, utilisateur.id_fonction, fonction.nom_fonction
                  FROM utilisateur
                  INNER JOIN fonction ON fonction.id_fonction = utilisateur.id_fonction
                  ORDER BY utilisateur.pseudo ASC";
$result_users = mysqli_query($connexionBd, $requete_users);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            height: 90%;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            overflow-y: auto; /* Enable vertical scrolling */
            max-height: 90vh; /* Set a maximum height for the container */
        }


    </style>
</head>

<body>
    <div class="container">
        <h1>Liste des utilisateurs</h1>
        <a href="accueil.php"><button>Retour</button></a>

        <ul class="user-list">
            <?php while ($user = mysqli_fetch_assoc($result_users)) : ?>
                <li>
                    <img src="photo/user/<?php echo h($user['photo_utilisateur']); ?>" alt="<?php echo h($user['pseudo']); ?>">
                    <a href="profil.php?id=<?php echo h($user['id_utilisateur']); ?>">
                        <?php echo h($user['pseudo']); ?>
                    </a>
                    <span class="user-role <?php echo h(strtolower($user['nom_fonction'])); ?>">
                        <?php echo h(ucfirst($user['nom_fonction'])); ?>
                    </span>
                </li>
            <?php endwhile; ?>
        </ul>

    </div>
</body>

</html>
