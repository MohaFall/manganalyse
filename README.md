# MangAnalyse — critiques de mangas

Application web réalisée pendant mon **BTS SIO option SLAM** (2024–2025).

Les visiteurs parcourent un catalogue de mangas (par titre, genre ou auteur). Les **utilisateurs** inscrits
donnent une note sur 10 et un commentaire sur chaque manga ; chaque fiche affiche la note moyenne, la
meilleure, la pire et les dernières critiques. Les **administrateurs** gèrent les mangas, les auteurs et
les comptes.

## Captures

| Connexion / inscription | Accueil |
|---|---|
| ![Connexion](screenshots/connexion.png) | ![Accueil](screenshots/accueil.png) |

| Fiche d'un manga et critiques | Mangas par genre | Menu administrateur |
|---|---|---|
| ![Fiche manga](screenshots/manga-critiques.png) | ![Genres](screenshots/genres.png) | ![Admin](screenshots/admin.png) |

## Fonctionnalités

- Inscription (avec photo de profil) et connexion ; mots de passe stockés avec `password_hash`.
- Liste des mangas, des auteurs (avec leur page), des genres et des utilisateurs ; page de profil.
- Fiche manga : note moyenne, meilleure et pire note, 5 dernières critiques.
- Une critique (note + commentaire) par utilisateur et par manga.
- **Administrateur** : ajouter, modifier et supprimer des mangas, des auteurs et des utilisateurs.
- Accès aux pages d'administration contrôlé sur chaque page.
- Sécurité : jeton CSRF sur les formulaires, affichages échappés, photos vérifiées, session renouvelée à la connexion.

## Technologies

PHP 8 (mysqli, requêtes préparées), MySQL 8, HTML, CSS, JavaScript.

Le dossier `annexe/` contient le cahier des charges, le MCD et le diagramme de cas d'utilisation.

## Installation

Prérequis : PHP 8 et MySQL (par exemple avec AMPPS, XAMPP ou WAMP).

1. Créer la base avec les données d'exemple :
   ```bash
   mysql -u root -p < database/manganalyse.sql
   ```
   (ou onglet **Importer** de phpMyAdmin). Le script crée la base `manganalyse`.
2. Copier `.env.example` en `.env` et y mettre les identifiants MySQL.
3. Lancer le site :
   ```bash
   php -S localhost:8000
   ```
   puis ouvrir http://localhost:8000.

## Comptes de démonstration

Mot de passe pour tous : `demo1234`

| Identifiant | Rôle |
|---|---|
| `admin`, `bb` | Administrateur |
| `aa`, `cc`, `sasukelpb` | Utilisateur |

## Auteur

Mohamed FALL — [portfolio](https://mohafall.github.io) · [GitHub](https://github.com/MohaFall)
