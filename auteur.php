<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Récupérer l'ID de l'auteur depuis l'URL
$id_auteur = $_GET['id'];

// Récupérer les informations de l'auteur
$requete_auteur = "SELECT * FROM auteur WHERE id_auteur = ?";
$stmt = mysqli_prepare($connexionBd, $requete_auteur);
mysqli_stmt_bind_param($stmt, "i", $id_auteur);
mysqli_stmt_execute($stmt);
$result_auteur = mysqli_stmt_get_result($stmt);
$auteur = mysqli_fetch_assoc($result_auteur);

// Récupérer les mangas de l'auteur
$requete_mangas_auteur = "SELECT * FROM manga WHERE id_auteur = ?";
$stmt = mysqli_prepare($connexionBd, $requete_mangas_auteur);
mysqli_stmt_bind_param($stmt, "i", $id_auteur);
mysqli_stmt_execute($stmt);
$result_mangas_auteur = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?> - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
        }

        .auteur-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .auteur-info img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        .mangas-list {
            list-style-type: none;
            padding: 0;
        }

        .mangas-list li {
            margin: 10px 0;
            padding: 10px;
            background-color: #f4f4f4;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }

        .mangas-list li img {
            width: 50px;
            height: 75px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 5px;
        }

        .mangas-list li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .mangas-list li a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="auteur-info">
            <img src="photo/auteur/<?php echo h($auteur['photo_auteur']); ?>" alt="<?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?>">
            <h1><?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?></h1>
            <?php echo h("Date de naissance : ".$auteur['date_naissance']); ?>
        </div>

        <h2>Mangas de <?php echo h($auteur['nom_auteur'] . " " . $auteur['prenom_auteur']); ?></h2>
        <a href="accueil.php"><button>Retour</button></a>

        <ul class="mangas-list">
            <?php while ($manga = mysqli_fetch_assoc($result_mangas_auteur)) : ?>
                <li>
                    <img src="photo/manga/<?php echo h($manga['photo_manga']); ?>" alt="<?php echo h($manga['nom_manga']); ?>">
                    <a href="manga.php?id=<?php echo h($manga['id_manga']); ?>">
                        <?php echo h($manga['nom_manga']); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>

</html>
