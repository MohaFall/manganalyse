<?php
require_once __DIR__ . '/../security.php';
include("connexion.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: ../index.php");
    exit();
}

$utilisateur_id = $_SESSION['utilisateur_id'];
$id_manga = (int) $_POST['id_manga'];
$note = $_POST['note'];
$commentaire = $_POST['commentaire'];

// Vérifier si l'utilisateur a déjà donné une critique pour ce manga
$requete_verification = "SELECT COUNT(*) AS count FROM critique WHERE id_utilisateur = ? AND id_manga = ?";
$stmt = mysqli_prepare($connexionBd, $requete_verification);
mysqli_stmt_bind_param($stmt, "ii", $utilisateur_id, $id_manga);
mysqli_stmt_execute($stmt);
$result_verification = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result_verification);

if ($row['count'] > 0) {
    // Rediriger vers la page du manga avec un message d'erreur
    header("Location: ../manga.php?id=$id_manga&error=already_reviewed");
    exit();
} else {
    // Insérer la nouvelle critique
    $requete_ajouter_critique = "INSERT INTO critique (id_utilisateur, id_manga, note, commentaire) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($connexionBd, $requete_ajouter_critique);
    mysqli_stmt_bind_param($stmt, "iiis", $utilisateur_id, $id_manga, $note, $commentaire);
    mysqli_stmt_execute($stmt);

    // Rediriger vers la page du manga avec un message de succès
    header("Location: ../manga.php?id=$id_manga&success=review_added");
    exit();
}
?>
