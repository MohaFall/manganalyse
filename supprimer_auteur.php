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
$id_auteur = "";
$id_auteur_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_auteur = trim($_POST["id_auteur"]);

    // Si l'ID de l'auteur est valide, supprimer l'auteur de la base de données
    if (empty($id_auteur_err)) {
        $requete_suppression_auteur = "DELETE FROM auteur WHERE id_auteur = ?";
        $stmt = mysqli_prepare($connexionBd, $requete_suppression_auteur);
        mysqli_stmt_bind_param($stmt, "i", $id_auteur);

        if (mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page d'accueil après la suppression de l'auteur
            header("Location: accueil.php");
            exit();
        } else {
            echo "Une erreur s'est produite lors de la suppression de l'auteur.";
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
    <title>Supprimer un Auteur - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Supprimer un Auteur</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <?= csrf_field() ?>
            <label for="id_auteur">Sélectionner un auteur à supprimer :</label>
            <select id="id_auteur" name="id_auteur" required>
                <option value="">Sélectionner un auteur</option>
                <?php
                $requete_auteurs = "SELECT id_auteur, nom_auteur, prenom_auteur FROM auteur ORDER BY nom_auteur, prenom_auteur";
                $result_auteurs = mysqli_query($connexionBd, $requete_auteurs);
                while ($auteur = mysqli_fetch_assoc($result_auteurs)) {
                    echo "<option value='" . h($auteur['id_auteur']) . "'>" . h($auteur['nom_auteur']) . " " . h($auteur['prenom_auteur']) . "</option>";
                }
                ?>
            </select>
            <br>
            <button type="submit">Supprimer</button>
        </form>
        <a href="accueil.php"><button>Retour</button></a>

    </div>
</body>

</html>
