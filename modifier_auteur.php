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
$id_auteur = $nom_auteur = $prenom_auteur = $date_naissance = $photo_auteur = "";
$id_auteur_err = $nom_auteur_err = $prenom_auteur_err = $date_naissance_err = $photo_auteur_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["selectionner_auteur"])) {

    $id_auteur = trim($_POST["id_auteur"]);

    // Si l'ID de l'auteur est valide, récupérer les informations de l'auteur depuis la base de données
    if (empty($id_auteur_err)) {
        $requete_info_auteur = "SELECT nom_auteur, prenom_auteur, date_naissance, photo_auteur FROM auteur WHERE id_auteur = ?";
        $stmt = mysqli_prepare($connexionBd, $requete_info_auteur);
        mysqli_stmt_bind_param($stmt, "i", $id_auteur);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $nom_auteur, $prenom_auteur, $date_naissance, $photo_auteur);
                mysqli_stmt_fetch($stmt);
            } else {
                echo "Aucun auteur trouvé.";
            }
        } else {
            echo "Une erreur s'est produite. Veuillez réessayer plus tard.";
        }
    }

    // Libérer la requête
    mysqli_stmt_close($stmt);
}

// Soumettre les modifications de l'auteur
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["modifier_auteur"])) {
    $id_auteur = $_POST["id_auteur"];

    // Récupérer les nouvelles valeurs des champs
    $nom_auteur = trim($_POST["nom_auteur"]);
    $prenom_auteur = trim($_POST["prenom_auteur"]);
    $date_naissance = trim($_POST["date_naissance"]);

    // Valider la photo de l'auteur
    if (!empty($_FILES['photo_auteur']['name'])) {
        // Chemin du dossier où seront stockées les photos des auteurs
        $dossier_upload = "photo/auteur/";
        // Chemin complet du fichier
        $fichier_upload = $dossier_upload . basename($_FILES["photo_auteur"]["name"]);
        // Extension de fichier autorisée
        $extension_fichier = pathinfo($fichier_upload, PATHINFO_EXTENSION);
        $extension_autorisee = array('jpg', 'jpeg', 'png', 'gif');

        if (!in_array($extension_fichier, $extension_autorisee)) {
            $photo_auteur_err = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
        } else {
            // Télécharger le fichier
            if (move_uploaded_file($_FILES["photo_auteur"]["tmp_name"], $fichier_upload)) {
                $photo_auteur = basename($_FILES["photo_auteur"]["name"]);
            } else {
                $photo_auteur_err = "Une erreur s'est produite lors du téléchargement de la photo.";
            }
        }
    }

    // Si aucune erreur, exécuter la requête de mise à jour
    if (empty($nom_auteur_err) && empty($prenom_auteur_err) && empty($date_naissance_err) && empty($photo_auteur_err)) {
        $requete_modification_auteur = "UPDATE auteur SET nom_auteur=?, prenom_auteur=?, date_naissance=?, photo_auteur=? WHERE id_auteur=?";
        $stmt = mysqli_prepare($connexionBd, $requete_modification_auteur);
        mysqli_stmt_bind_param($stmt, "ssssi", $nom_auteur, $prenom_auteur, $date_naissance, $photo_auteur, $id_auteur);

        if (mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page d'accueil après la mise à jour de l'auteur
            header("Location: accueil.php");
            exit();
        } else {
            echo "Une erreur s'est produite lors de la mise à jour de l'auteur.";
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
    <title>Modifier un Auteur - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Modifier un Auteur</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="id_auteur">Sélectionner un auteur à modifier :</label>
            <select id="id_auteur" name="id_auteur">
                <option value="">Sélectionner un auteur</option>
                <?php
                $requete_auteurs = "SELECT id_auteur, nom_auteur, prenom_auteur FROM auteur ORDER BY nom_auteur, prenom_auteur";
                $result_auteurs = mysqli_query($connexionBd, $requete_auteurs);
                while ($auteur = mysqli_fetch_assoc($result_auteurs)) {
                    $selected = ($auteur['id_auteur'] == $id_auteur) ? 'selected' : '';
                    echo "<option value='" . $auteur['id_auteur'] . "' $selected>" . $auteur['nom_auteur'] . " " . $auteur['prenom_auteur'] . "</option>";
                }
                ?>
            </select>
            <button type="submit" name="selectionner_auteur">Sélectionner</button>
        </form>

        <?php if (!empty($id_auteur)) : ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_auteur" value="<?php echo $id_auteur; ?>">
                <label for="nom_auteur">Nom de l'Auteur:</label>
                <input type="text" id="nom_auteur" name="nom_auteur" value="<?php echo $nom_auteur; ?>" required>
                <br>

                <label for="prenom_auteur">Prénom de l'Auteur:</label>
                <input type="text" id="prenom_auteur" name="prenom_auteur" value="<?php echo $prenom_auteur; ?>" required>
                <br>

                <label for="date_naissance">Date de Naissance:</label>
                <input type="date" id="date_naissance" name="date_naissance" value="<?php echo $date_naissance; ?>" required>
                <br>

                <label for="photo_auteur">Photo de l'Auteur:</label>
                <input type="file" id="photo_auteur" name="photo_auteur">
                <br>

                <button type="submit" name="modifier_auteur">Modifier</button>
            </form>
        <?php endif; ?>
        <a href="accueil.php"><button>Retour</button></a>

    </div>
</body>

</html>
