<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Récupérer tous les genres de manga
$requete_genres = "SELECT * FROM genre";
$result_genres = mysqli_query($connexionBd, $requete_genres);

// Récupérer tous les mangas groupés par genre
$requete_mangas_par_genre = "SELECT genre.nom_genre, manga.id_manga, manga.nom_manga, manga.photo_manga 
                             FROM manga
                             INNER JOIN genre ON manga.id_genre = genre.id_genre
                             ORDER BY genre.nom_genre, manga.nom_manga";
$result_mangas_par_genre = mysqli_query($connexionBd, $requete_mangas_par_genre);

// Créer un tableau associatif pour stocker les mangas par genre
$mangas_par_genre = array();
while ($row = mysqli_fetch_assoc($result_mangas_par_genre)) {
    $genre = $row['nom_genre'];
    if (!isset($mangas_par_genre[$genre])) {
        $mangas_par_genre[$genre] = array();
    }
    $mangas_par_genre[$genre][] = $row;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genres de manga - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
        }

        .genre {
            margin-bottom: 20px;
        }

        .genre h2 {
            margin-bottom: 10px;
        }

        .manga-list {
            list-style-type: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .manga-list li {
            flex: 0 0 calc(33.333% - 20px);
        }

        .manga-list li img {
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container">
    <a href="accueil.php"><button>Retour</button></a>

        <?php while ($genre = mysqli_fetch_assoc($result_genres)) : ?>
            <div class="genre">
                <h2><?php echo h($genre['nom_genre']); ?></h2>
                <ul class="manga-list">
                    <?php foreach ($mangas_par_genre[$genre['nom_genre']] as $manga) : ?>
                        <li>
                            <a href="manga.php?id=<?php echo h($manga['id_manga']); ?>">
                                <img src="photo/manga/<?php echo h($manga['photo_manga']); ?>" alt=""><?php echo h($manga['nom_manga']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endwhile; ?>
    </div>
</body>

</html>
