<?php
require_once __DIR__ . '/security.php';
include("traitement/connexion.php");

// Récupérer l'ID de l'utilisateur depuis l'URL
$id_utilisateur = $_GET['id'];

// Récupérer les informations de l'utilisateur
$requete_user = "SELECT utilisateur.id_utilisateur, utilisateur.pseudo, utilisateur.photo_utilisateur, fonction.nom_fonction
                 FROM utilisateur
                 INNER JOIN fonction ON fonction.id_fonction = utilisateur.id_fonction
                 WHERE utilisateur.id_utilisateur = ?";
$stmt = mysqli_prepare($connexionBd, $requete_user);
mysqli_stmt_bind_param($stmt, "i", $id_utilisateur);
mysqli_stmt_execute($stmt);
$result_user = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result_user);

// Vérifier si l'utilisateur est connecté et si c'est son propre profil
$is_own_profile = isset($_SESSION['utilisateur_id']) && $_SESSION['utilisateur_id'] == $id_utilisateur;

if ($is_own_profile && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // Traiter le formulaire de mise à jour du profil
    if (isset($_POST['pseudo'])) {
        $new_pseudo = $_POST['pseudo'];
        $requete_update_pseudo = "UPDATE utilisateur SET pseudo = ? WHERE id_utilisateur = ?";
        $stmt = mysqli_prepare($connexionBd, $requete_update_pseudo);
        mysqli_stmt_bind_param($stmt, "si", $new_pseudo, $id_utilisateur);
        mysqli_stmt_execute($stmt);
        $user['pseudo'] = $new_pseudo; // Mettre à jour le pseudo dans l'array utilisateur
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_name = saveImage($_FILES['photo'], 'photo/user');
        if ($photo_name !== null) {
            $requete_update_photo = "UPDATE utilisateur SET photo_utilisateur = ? WHERE id_utilisateur = ?";
            $stmt = mysqli_prepare($connexionBd, $requete_update_photo);
            mysqli_stmt_bind_param($stmt, "si", $photo_name, $id_utilisateur);
            mysqli_stmt_execute($stmt);
            $user['photo_utilisateur'] = $photo_name; // Mettre à jour la photo dans l'array utilisateur
        } else {
            $photo_err = "Seules les images JPG, PNG et GIF sont acceptées.";
        }
    }
}

// Récupérer les critiques de l'utilisateur
$requete_critiques = "SELECT critique.id_critique, critique.note, critique.commentaire, manga.nom_manga
                      FROM critique
                      INNER JOIN manga ON critique.id_manga = manga.id_manga
                      WHERE critique.id_utilisateur = ?";
$stmt_critiques = mysqli_prepare($connexionBd, $requete_critiques);
mysqli_stmt_bind_param($stmt_critiques, "i", $id_utilisateur);
mysqli_stmt_execute($stmt_critiques);
$result_critiques = mysqli_stmt_get_result($stmt_critiques);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil de <?php echo h($user['pseudo']); ?> - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>
        .container {
            width: 90%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
        }



        form {
            margin-top: 20px;
        }

        form label {
            display: block;
            margin: 10px 0 5px;
        }

        form input[type="text"],
        form input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        form button:hover {
            background-color: #45a049;
        }


    </style>
</head>

<body>
    <div class="container">
        <div class="profile-header">
            <img src="photo/user/<?php echo h($user['photo_utilisateur']); ?>" alt="<?php echo h($user['pseudo']); ?>">
            <h1><?php echo h($user['pseudo']); ?></h1>
            <span class="user-role <?php echo h(strtolower($user['nom_fonction'])); ?>">
                <?php echo h(ucfirst($user['nom_fonction'])); ?>
            </span>
            <a href="accueil.php"><button>Retour</button></a>

        </div>

        <?php if ($is_own_profile) : ?>
            <?php if (isset($photo_err)) : ?>
                <p><?php echo h($photo_err); ?></p>
            <?php endif; ?>
            <form action="profil.php?id=<?php echo h($id_utilisateur); ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <label for="pseudo">Nouveau pseudo:</label>
                <input type="text" id="pseudo" name="pseudo" value="<?php echo h($user['pseudo']); ?>">

                <label for="photo">Nouvelle photo:</label>
                <input type="file" id="photo" name="photo">

                <button type="submit">Mettre à jour</button>
            </form>
        <?php endif; ?>

        <div class="critiques">
            <h2>Critiques émises</h2>
            <?php while ($critique = mysqli_fetch_assoc($result_critiques)) : ?>
                <div class="critique">
                    <h3><?php echo h($critique['nom_manga']); ?></h3>
                    <p><?php echo h($critique['commentaire']); ?></p>
                    <p class="note">note : <?php echo h(( $critique['note'])); ?></p>
                </div>
            <?php endwhile; ?>
        </div>

    </div>
</body>

</html>
