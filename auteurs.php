<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Récupérer tous les auteurs
$requete_auteurs = "SELECT * FROM auteur";
$result_auteurs = mysqli_query($connexionBd, $requete_auteurs);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des auteurs - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            height: 90%;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            overflow-y: auto; /* Enable vertical scrolling */
            border-radius: 8px;
        }

        .auteur-list {
            list-style-type: none;
            padding: 0;
        }

        .auteur-list li {
            margin: 10px 0;
            padding: 10px;
            background-color: #f4f4f4;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }

        .auteur-list li img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 50%;
        }

        .auteur-list li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .auteur-list li a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Liste des auteurs</h1>
        <a href="accueil.php"><button>Retour</button></a>

        <ul class="auteur-list">
            <?php while ($auteur = mysqli_fetch_assoc($result_auteurs)) : ?>
                <li>
                    <img src="photo/auteur/<?php echo h($auteur['photo_auteur']); ?>" alt="<?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?>">
                    <a href="auteur.php?id=<?php echo h($auteur['id_auteur']); ?>">
                        <?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>

</html>
