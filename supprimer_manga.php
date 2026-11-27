<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Vérifier si l'utilisateur est connecté et s'il est administrateur
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['fonction'] !== '1') {
    // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté ou n'est pas administrateur
    header("Location: index.php");
    exit();
}

// Initialiser la variable pour le champ du formulaire
$id_manga = "";
$id_manga_err = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {


        $id_manga = trim($_POST["id_manga"]);
    

    // Si l'ID du manga est valide, supprimer le manga de la base de données
    if (empty($id_manga_err)) {
        $requete_suppression_manga = "DELETE FROM manga WHERE id_manga = ?";
        $stmt = mysqli_prepare($connexionBd, $requete_suppression_manga);
        mysqli_stmt_bind_param($stmt, "i", $id_manga);

        if (mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page d'accueil après la suppression du manga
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
    <title>Supprimer un Manga - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
</head>

<body>
    <div class="container">
        <h1>Supprimer un Manga</h1>
        <?php if (!empty($errors)) : ?>
            <div class="errors">
                <?php foreach ($errors as $error) : ?>
                    <p><?php echo h($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <?= csrf_field() ?>
            <label for="id_manga">Sélectionnez le manga à supprimer:</label>
            <select id="id_manga" name="id_manga" required>
                <option value="">Sélectionnez le manga</option>
                <?php
                $requete_mangas = "SELECT id_manga, nom_manga FROM manga ORDER BY nom_manga";
                $result_mangas = mysqli_query($connexionBd, $requete_mangas);
                while ($manga = mysqli_fetch_assoc($result_mangas)) {
                    echo "<option value='" . h($manga['id_manga']) . "'>" . h($manga['nom_manga']) . "</option>";
                }
                ?>
            </select>

            <button type="submit">Supprimer</button>
        </form>
    </div>
</body>

</html>
