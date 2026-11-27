<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Vérifier si l'utilisateur est connecté et s'il est administrateur
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['fonction'] !== '1') {
    // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté ou n'est pas administrateur
    header("Location: index.php");
    exit();
}

// Initialiser les variables pour les champs du formulaire
$id_utilisateur = $pseudo = $login = $mot_de_passe = $photo_utilisateur = $fonction = "";
$id_utilisateur_err = $pseudo_err = $login_err = $mot_de_passe_err = $photo_utilisateur_err = $fonction_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_utilisateur"])) {

    $id_utilisateur = trim($_POST["id_utilisateur"]);
    

    // Si l'ID de l'utilisateur est valide, récupérer les informations de l'utilisateur depuis la base de données
    if (empty($id_utilisateur_err)) {
        $requete_info_utilisateur = "SELECT pseudo, login, id_fonction, photo_utilisateur FROM utilisateur WHERE id_utilisateur = ?";
        if ($stmt = mysqli_prepare($connexionBd, $requete_info_utilisateur)) {
            mysqli_stmt_bind_param($stmt, "i", $id_utilisateur);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $pseudo, $login, $fonction, $photo_utilisateur);
                    mysqli_stmt_fetch($stmt);
                } else {
                    echo "Aucun utilisateur trouvé.";
                }
            } else {
                echo "Une erreur s'est produite. Veuillez réessayer plus tard.";
            }
            // Libérer la requête
            mysqli_stmt_close($stmt);
        }
    }
}

// Soumettre les modifications de l'utilisateur
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["modifier_utilisateur"])) {
    $id_utilisateur = trim($_POST["id_utilisateur"]);

    // Récupérer les nouvelles valeurs des champs
    $pseudo = trim($_POST["pseudo"]);
    $login = trim($_POST["login"]);
    $fonction = trim($_POST["fonction"]);

    $mot_de_passe = trim($_POST["mot_de_passe"]);
    if ($mot_de_passe !== "") {
        $mot_de_passe = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    }

    // Valider la photo de l'utilisateur
    if (!empty($_FILES['photo_utilisateur']['name'])) {
        $image_name = saveImage($_FILES['photo_utilisateur'], 'photo/user');
        if ($image_name === null) {
            $photo_utilisateur_err = "Seules les images JPG, PNG et GIF sont acceptées.";
        } else {
            $photo_utilisateur = $image_name;
        }
    }

    // Si aucune erreur, exécuter la requête de mise à jour
    if (empty($id_utilisateur_err) && empty($pseudo_err) && empty($login_err) && empty($mot_de_passe_err) && empty($photo_utilisateur_err) && empty($fonction_err)) {
        if (!empty($mot_de_passe)) {
            // Mettre à jour avec le mot de passe et la photo
            $requete_modification_utilisateur = "UPDATE utilisateur SET pseudo=?, login=?, mot_de_passe=?, id_fonction=?, photo_utilisateur=? WHERE id_utilisateur=?";
            $stmt = mysqli_prepare($connexionBd, $requete_modification_utilisateur);
            mysqli_stmt_bind_param($stmt, "sssssi", $pseudo, $login, $mot_de_passe, $fonction, $photo_utilisateur, $id_utilisateur);
        } else {
            // Mettre à jour sans le mot de passe mais avec la photo
            $requete_modification_utilisateur = "UPDATE utilisateur SET pseudo=?, login=?, id_fonction=?, photo_utilisateur=? WHERE id_utilisateur=?";
            $stmt = mysqli_prepare($connexionBd, $requete_modification_utilisateur);
            mysqli_stmt_bind_param($stmt, "ssssi", $pseudo, $login, $fonction, $photo_utilisateur, $id_utilisateur);
        }

        if (mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page d'accueil après la mise à jour de l'utilisateur
            header("Location: accueil.php");
            exit();
        } else {
            echo "Une erreur s'est produite lors de la mise à jour de l'utilisateur.";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Utilisateur - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Modifier un Utilisateur</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label for="id_utilisateur">Sélectionner un utilisateur à modifier :</label>
            <select id="id_utilisateur" name="id_utilisateur" required>
                <option value="">Sélectionner un utilisateur</option>
                <?php
                $requete_utilisateurs = "SELECT id_utilisateur, pseudo FROM utilisateur ORDER BY pseudo";
                $result_utilisateurs = mysqli_query($connexionBd, $requete_utilisateurs);
                while ($utilisateur = mysqli_fetch_assoc($result_utilisateurs)) {
                    echo "<option value='" . h($utilisateur['id_utilisateur']) . "'>" . h($utilisateur['pseudo']) . "</option>";
                }
                ?>
            </select>
            <br>

            <label for="pseudo">Pseudo:</label>
            <input type="text" id="pseudo" name="pseudo" value="<?php echo h($pseudo); ?>" required>
            <br>

            <label for="login">Login:</label>
            <input type="text" id="login" name="login" value="<?php echo h($login); ?>" required>
            <br>

            <label for="mot_de_passe">Mot de passe (laisser vide pour ne pas changer):</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe">
            <br>

            <label for="fonction">Fonction:</label>
            <select id="fonction" name="fonction" required>
                <option value="2" <?php echo ($fonction == '2') ? 'selected' : ''; ?>>Utilisateur</option>
                <option value="1" <?php echo ($fonction == '1') ? 'selected' : ''; ?>>Admin</option>
            </select>
            <br>

            <label for="photo_utilisateur">Photo de l'utilisateur:</label>
            <input type="file" id="photo_utilisateur" name="photo_utilisateur">
            <br>

            <button type="submit" name="modifier_utilisateur">Modifier</button>
        </form>
        <a href="accueil.php"><button>Retour</button></a>

    </div>
</body>

</html>
