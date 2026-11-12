<?php
session_start();
include("traitement/connexion.php");

// Récupérer l'ID du manga depuis l'URL
$id_manga = $_GET['id'];

// Récupérer les informations du manga
$requete_manga = "SELECT manga.*, auteur.nom_auteur AS nom_auteur, genre.nom_genre AS genre, prenom_auteur AS prenom_auteur,
                        AVG(critique.note) AS moyenne_note, MAX(critique.note) AS meilleure_note, 
                        MIN(critique.note) AS pire_note
                    FROM manga
                    LEFT JOIN auteur ON manga.id_auteur = auteur.id_auteur
                    LEFT JOIN genre ON manga.id_genre = genre.id_genre
                    LEFT JOIN critique ON manga.id_manga = critique.id_manga
                    WHERE manga.id_manga = ?
                    GROUP BY manga.id_manga";
$stmt = mysqli_prepare($connexionBd, $requete_manga);
mysqli_stmt_bind_param($stmt, "i", $id_manga);
mysqli_stmt_execute($stmt);
$result_manga = mysqli_stmt_get_result($stmt);
$manga = mysqli_fetch_assoc($result_manga);

// Récupérer les 3 dernières critiques du manga
$requete_critiques = "SELECT critique.*, utilisateur.pseudo AS pseudo, utilisateur.photo_utilisateur AS photo_utilisateur
                        FROM critique
                        JOIN utilisateur ON critique.id_utilisateur = utilisateur.id_utilisateur
                        WHERE critique.id_manga = ?
                        ORDER BY critique.id_critique DESC
                        LIMIT 3";
$stmt = mysqli_prepare($connexionBd, $requete_critiques);
mysqli_stmt_bind_param($stmt, "i", $id_manga);
mysqli_stmt_execute($stmt);
$result_critiques = mysqli_stmt_get_result($stmt);

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['utilisateur_id'])) {
    $utilisateur_id = $_SESSION['utilisateur_id'];

    // Si le formulaire pour ajouter une critique est soumis
    if (isset($_POST['note']) && isset($_POST['commentaire'])) {
        $note = $_POST['note'];
        $commentaire = $_POST['commentaire'];
        
        // Insérer la critique dans la base de données
        $requete_ajouter_critique = "INSERT INTO critique (id_utilisateur, id_manga, note, commentaire) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connexionBd, $requete_ajouter_critique);
        mysqli_stmt_bind_param($stmt, "iiis", $utilisateur_id, $id_manga, $note, $commentaire);
        mysqli_stmt_execute($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $manga['nom_manga']; ?> - MangAnalyse</title>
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

        .content {
            max-height: 500px; /* Maximum height for scrolling */
            overflow-y: auto; /* Enable vertical scrolling if content exceeds max height */
        }

        .menu img {
            width: 100%; /* Make the manga photo fill the menu div */
            border-radius: 8px;
            margin-bottom: 10px; /* Add space between manga photo and user photos */
        }


        .content {
            list-style-type: none; /* Remove bullet points */
            margin-bottom: 20px; /* Add space between user photos */
        }

        .content img {
            width: 50px; /* Reduce user photo size */
            border-radius: 50%; /* Make user photo circular */
            margin-right: 10px; /* Add space between user photo and text */
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="menu">
            <img src="photo/manga/<?php echo $manga['photo_manga']; ?>" alt="<?php echo $manga['nom_manga']; ?>">
            <!-- Contenu du menu -->
        </div>
        <div class="content">
            <h1><?php echo $manga['nom_manga']; ?></h1>
            <p><strong>Auteur:</strong> <?php echo $manga['nom_auteur']." ".$manga['prenom_auteur']; ?></p>
            <p><strong>Date de sortie:</strong> <?php echo $manga['date_sortie']; ?></p>
            <p><strong>Genre:</strong> <?php echo $manga['genre']; ?></p>
            <p><strong>Note moyenne:</strong> <?php echo round($manga['moyenne_note'], 1); ?></p>
            <p><strong>Meilleure note:</strong> <?php echo $manga['meilleure_note']; ?></p>
            <p><strong>Pire note:</strong> <?php echo $manga['pire_note']; ?></p>

            <h2>Les 5 dernières critiques</h2>
            <ul>
                <?php while ($critique = mysqli_fetch_assoc($result_critiques)) : ?>
                    <li>
                        <img src="photo/user/<?php echo $critique['photo_utilisateur']; ?>" alt="<?php echo $critique['pseudo']; ?>">
                        <strong><?php echo $critique['pseudo']; ?></strong> (<?php echo $critique['note']; ?>/10)
                        <p><?php echo $critique['commentaire']; ?></p>
                    </li>
                <?php endwhile; ?>
            </ul>

            <!-- Formulaire pour laisser une critique -->
            <?php if (isset($_SESSION['utilisateur_id'])) : ?>
                <h2>Laisser une critique</h2>
                <form action="traitement/critique.php" method="post">
                    <input type="hidden" name="id_manga" value="<?php echo $id_manga; ?>">
                    <label for="note">Note (sur 10):</label>
                    <input type="number" id="note" name="note" min="1" max="10" required><br>
                    <label for="commentaire">Commentaire:</label><br>
                    <textarea id="commentaire" name="commentaire" rows="4" cols="50" required></textarea><br>
                    <button type="submit">Soumettre</button>
                </form>
            <?php endif; ?>
            <a href="accueil.php"><button>Retour</button></a>

        </div>
    </div>
</body>

</html>
