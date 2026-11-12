<?php
session_start();
include("traitement/connexion.php");

// Récupérer tous les mangas
$requete_mangas = "SELECT manga.id_manga, manga.nom_manga, manga.photo_manga, auteur.nom_auteur AS nom_auteur, auteur.prenom_auteur AS prenom_auteur, genre.nom_genre AS genre
                   FROM manga
                   INNER JOIN auteur ON manga.id_auteur = auteur.id_auteur
                   INNER JOIN genre ON manga.id_genre = genre.id_genre
                   ORDER BY nom_manga ASC";
$result_mangas = mysqli_query($connexionBd, $requete_mangas);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des mangas - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">

</head>

<body>
    <div class="container">
        <h1>Liste des mangas</h1>
        <a href="accueil.php"><button>Retour</button></a>

        <ul class="manga-list">
            <?php while ($manga = mysqli_fetch_assoc($result_mangas)) : ?>
                <li>
                    <img src="photo/manga/<?php echo $manga['photo_manga']; ?>" alt="<?php echo $manga['nom_manga']; ?>">
                    <a href="manga.php?id=<?php echo $manga['id_manga']; ?>">
                        <?php echo $manga['nom_manga']; ?> - <?php echo $manga['nom_auteur'] . " " . $manga['prenom_auteur']; ?> (<?php echo $manga['genre']; ?>)
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>

    </div>
</body>

</html>
