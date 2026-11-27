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
$id_utilisateur = "";
$id_utilisateur_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_utilisateur = trim($_POST["id_utilisateur"]);
    

    // Si aucune erreur, exécuter la requête de suppression
    if (empty($id_utilisateur_err)) {
        $requete_suppression_utilisateur = "DELETE FROM utilisateur WHERE id_utilisateur = ?";
        if ($stmt = mysqli_prepare($connexionBd, $requete_suppression_utilisateur)) {
            mysqli_stmt_bind_param($stmt, "i", $id_utilisateur);
            if (mysqli_stmt_execute($stmt)) {
                // Rediriger vers la page d'accueil après la suppression de l'utilisateur
                header("Location: accueil.php");
                exit();
            } else {
                echo "Une erreur s'est produite lors de la suppression de l'utilisateur.";
            }
            // Libérer la requête
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Utilisateur - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Supprimer un Utilisateur</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <?= csrf_field() ?>
            <label for="id_utilisateur">Sélectionner un utilisateur à supprimer :</label>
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

            <button type="submit">Supprimer</button>
        </form>
        <a href="accueil.php"><button>Retour</button></a>

    </div>
</body>

</html>
