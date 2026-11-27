<?php require_once __DIR__ . '/security.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            max-width: 1200px;
            height: 90%;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            display: flex;
            gap: 20px; /* Adds space between the menu and content */
        }
       
    </style>
</head>

<body>
    <div class="container">
        <div class="menu">
            <div class="logo">
                <img src="photo/logo_transparent.png" alt="Logo du site" width="100">
            </div>
            <h2>Bienvenue <?php if (isset($_SESSION['utilisateur_id'])) { echo " " . h($_SESSION['pseudo']); }?></h2>
            <nav>
                <ul>
                    <li><a class="menu-button" href="listemangas.php">Mangas</a></li>
                    <li><a class="menu-button" href="genre.php">Genres</a></li>
                    <li><a class="menu-button" href="auteurs.php">Auteurs</a></li>
                    <li><a class="menu-button" href="listeusers.php">Utilisateurs</a></li>
                    <?php
                    
                    if (isset($_SESSION['utilisateur_id'])) {
                        echo '<li><a class="menu-button" href="profil.php?id='.$_SESSION['utilisateur_id'].'">Mon Profil</a></li>';
                        
                        // Vérifier si l'utilisateur est un admin
                        if ($_SESSION['fonction'] == '1') {
                            echo '<li><a class="menu-button" href="admin.php">Menu Admin</a></li>';
                        }

                        // Bouton de déconnexion représenté par une image
                        echo '<li><a href="traitement/deconnexion.php"><img src="photo/boutondeco.png" alt="Déconnexion"></a></li>';
                    } else {
                        echo '<li><a class="menu-button" href="index.php">Quitter</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
        <div class="content">
            <h2>Mangas Récents</h2>
            <div class="mangas-recents">
                <?php
                include("traitement/connexion.php");
                $requete_recents = "SELECT * FROM manga ORDER BY date_sortie DESC LIMIT 3";
                $resultat_recents = mysqli_query($connexionBd, $requete_recents);

                while ($row = mysqli_fetch_assoc($resultat_recents)) {
                    echo '<div class="manga">';
                    echo '<a href="manga.php?id=' . h($row['id_manga']) . '">';
                    echo '<img src="photo/manga/' . h($row['photo_manga']) . '" alt="' . h($row['nom_manga']) . '">';
                    echo '<p>' . h($row['nom_manga']) . '</p>';
                    echo '</a>';
                    echo '</div>';
                }
                ?>
            </div>

            <h2>Mangas les Plus Populaires</h2>
            <div class="mangas-populaires">
                <?php
                $requete_populaires = "SELECT manga.*, AVG(critique.note) as moyenne_note
                                       FROM manga
                                       JOIN critique ON manga.id_manga = critique.id_manga
                                       GROUP BY manga.id_manga
                                       ORDER BY moyenne_note DESC LIMIT 3";
                $resultat_populaires = mysqli_query($connexionBd, $requete_populaires);

                while ($row = mysqli_fetch_assoc($resultat_populaires)) {
                    echo '<div class="manga">';
                    echo '<a href="manga.php?id=' . h($row['id_manga']) . '">';
                    echo '<img src="photo/manga/' . h($row['photo_manga']) . '" alt="' . h($row['nom_manga']) . '">';
                    echo '<p>' . h($row['nom_manga']) . '</p>';
                    echo '</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>
