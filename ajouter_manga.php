<?php
session_start();
include("traitement/connexion.php");

// Vérifier si l'utilisateur est connecté et s'il est administrateur
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['fonction'] !== '1') {
    // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté ou n'est pas administrateur
    header("Location: index.php");
    exit();
}

// Initialiser les variables pour les champs du formulaire
$nom_manga = $auteur = $date_sortie = $genre = $photo_manga = "";
$nom_manga_err = $auteur_err = $date_sortie_err = $genre_err = $photo_manga_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nom_manga = trim($_POST["nom_manga"]);
    

        $auteur = trim($_POST["id_auteur"]);


        $date_sortie = trim($_POST["date_sortie"]);


        $genre = trim($_POST["id_genre"]);


    // Valider la photo du manga
    if (empty($_FILES['photo_manga']['name'])) {
        $photo_manga_err = "Veuillez sélectionner une photo pour le manga.";
    } else {
        // Chemin du dossier où seront stockées les photos des mangas
        $dossier_upload = "photo/manga/";
        // Chemin complet du fichier
        $fichier_upload = $dossier_upload . basename($_FILES["photo_manga"]["name"]);
        // Extension de fichier autorisée
        $extension_fichier = pathinfo($fichier_upload, PATHINFO_EXTENSION);
        $extension_autorisee = array('jpg', 'jpeg', 'png', 'gif');

        if (!in_array($extension_fichier, $extension_autorisee)) {
            $photo_manga_err = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
        } else {
            // Télécharger le fichier
            if (move_uploaded_file($_FILES["photo_manga"]["tmp_name"], $fichier_upload)) {
                $photo_manga = basename($_FILES["photo_manga"]["name"]);
            } else {
                $photo_manga_err = "Une erreur s'est produite lors du téléchargement de la photo.";
            }
        }
    }

    // Si toutes les entrées sont valides, insérer le manga dans la base de données
    if (empty($nom_manga_err) && empty($auteur_err) && empty($date_sortie_err) && empty($genre_err) && empty($photo_manga_err)) {
        $requete_ajout_manga = "INSERT INTO manga (nom_manga, id_auteur, date_sortie, id_genre, photo_manga) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connexionBd, $requete_ajout_manga);
        mysqli_stmt_bind_param($stmt, "sisss", $nom_manga, $auteur, $date_sortie, $genre, $photo_manga);
    

        if (mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page d'accueil après l'ajout du manga
            header("Location: accueil.php");
            exit();
        } else {
            echo "Une erreur s'est produite. Veuillez réessayer plus tard.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Manga - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Ajouter un Manga</h1>
        <?php if (!empty($errors)) : ?>
            <div class="errors">
                <?php foreach ($errors as $error) : ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="nom_manga">Nom du Manga:</label>
            <input type="text" id="nom_manga" name="nom_manga" value="<?php echo $nom_manga; ?>" required>
                    <br>
            <label for="photo_manga">Photo du Manga:</label>
            <input type="file" id="photo_manga" name="photo_manga" required>
                    <br>
            <label for="date_sortie">Date de Sortie:</label>
            <input type="date" id="date_sortie" name="date_sortie" value="<?php echo $date_sortie; ?>" required>
                    <br>
            <label for="id_auteur">Auteur:</label>
            <select id="id_auteur" name="id_auteur" required>
                <option value="">Sélectionnez l'auteur</option>
                <?php
                $requete_auteurs = "SELECT id_auteur, nom_auteur, prenom_auteur FROM auteur ORDER BY nom_auteur, prenom_auteur";
                $result_auteurs = mysqli_query($connexionBd, $requete_auteurs);
                while ($auteur = mysqli_fetch_assoc($result_auteurs)) {
                    echo "<option value='" . $auteur['id_auteur'] . "'>" . $auteur['nom_auteur'] . " " . $auteur['prenom_auteur'] . "</option>";
                }
                ?>
            </select>

            <label for="id_genre">Genre:</label>
            <select id="id_genre" name="id_genre" required>
                <option value="">Sélectionnez le genre</option>
                <?php
                $requete_genres = "SELECT id_genre, nom_genre FROM genre ORDER BY nom_genre";
                $result_genres = mysqli_query($connexionBd, $requete_genres);
                while ($genre = mysqli_fetch_assoc($result_genres)) {
                    echo "<option value='" . $genre['id_genre'] . "'>" . $genre['nom_genre'] . "</option>";
                }
                ?>
            </select>

            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>

</html>