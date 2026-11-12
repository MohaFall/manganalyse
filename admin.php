<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - MangAnalyse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="photo/logo_icone.png">
    <style>.container {
    width: 90%;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 8px;
}

.menu {
    padding: 20px;
    border: 2px solid #ddd;
    border-radius: 8px;
}

.menu h2 {
    text-align: center;
    margin-bottom: 20px;
}

.menu ul {
    list-style-type: none;
    padding: 0;
}

.menu ul li {
    margin-bottom: 10px;
}

.menu ul li a {
    display: block;
    padding: 10px 15px;
    background-color: #c90b0b;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    text-align: center;
    transition: background-color 0.3s, transform 0.3s;
}

.menu ul li a:hover {
    background-color: #a10808;
    transform: translateY(-2px);
}</style>
</head>

<body>
    <div class="container">
        <div class="menu">
            <h2>Menu Admin</h2>
            <nav>
                <ul>
                    <li><a href="ajouter_manga.php">Ajouter un Manga</a></li>
                    <li><a href="modifier_manga.php">Modifier un Manga</a></li>
                    <li><a href="supprimer_manga.php">Supprimer un Manga</a></li>
                    <li><a href="ajouter_auteur.php">Ajouter un Auteur</a></li>
                    <li><a href="modifier_auteur.php">Modifier un Auteur</a></li>
                    <li><a href="supprimer_auteur.php">Supprimer un Auteur</a></li>
                    <li><a href="ajouter_utilisateur_admin.php">Ajouter un Utilisateur Admin</a></li>
                    <li><a href="modifier_utilisateur.php">Modifier un Utilisateur</a></li>
                    <li><a href="supprimer_utilisateur.php">Supprimer un Utilisateur</a></li>
                </ul>
            </nav>
        </div>
    </div>
</body>

</html>