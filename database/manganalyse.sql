-- MangAnalyse : base de données avec données d'exemple.
-- Utilisation : mysql -u root -p < database/manganalyse.sql
-- Comptes de démonstration : mot de passe demo1234 pour tous.

CREATE DATABASE IF NOT EXISTS manganalyse CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE manganalyse;

DROP TABLE IF EXISTS critique;
DROP TABLE IF EXISTS manga;
DROP TABLE IF EXISTS utilisateur;
DROP TABLE IF EXISTS fonction;
DROP TABLE IF EXISTS genre;
DROP TABLE IF EXISTS auteur;

CREATE TABLE auteur (
  id_auteur int NOT NULL AUTO_INCREMENT,
  nom_auteur varchar(50) NOT NULL,
  prenom_auteur varchar(50) NOT NULL,
  date_naissance date NOT NULL,
  photo_auteur varchar(100) NOT NULL,
  PRIMARY KEY (id_auteur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE genre (
  id_genre int NOT NULL AUTO_INCREMENT,
  nom_genre varchar(50) NOT NULL,
  PRIMARY KEY (id_genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fonction (
  id_fonction int NOT NULL AUTO_INCREMENT,
  nom_fonction varchar(50) NOT NULL,
  PRIMARY KEY (id_fonction)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- mot_de_passe : empreinte password_hash (60 caractères), jamais le mot de passe en clair
CREATE TABLE utilisateur (
  id_utilisateur int NOT NULL AUTO_INCREMENT,
  pseudo varchar(50) NOT NULL,
  login varchar(50) NOT NULL,
  mot_de_passe varchar(255) NOT NULL,
  photo_utilisateur varchar(100) NOT NULL,
  id_fonction int NOT NULL,
  PRIMARY KEY (id_utilisateur),
  UNIQUE KEY login_unique (login),
  CONSTRAINT Utilisateur_Fonction_FK FOREIGN KEY (id_fonction) REFERENCES fonction (id_fonction)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE manga (
  id_manga int NOT NULL AUTO_INCREMENT,
  nom_manga varchar(50) NOT NULL,
  date_sortie date NOT NULL,
  photo_manga varchar(50) NOT NULL,
  id_auteur int NOT NULL,
  id_genre int NOT NULL,
  PRIMARY KEY (id_manga),
  CONSTRAINT manga_auteur_FK FOREIGN KEY (id_auteur) REFERENCES auteur (id_auteur),
  CONSTRAINT manga_Genre0_FK FOREIGN KEY (id_genre) REFERENCES genre (id_genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE critique (
  id_critique int NOT NULL AUTO_INCREMENT,
  note int NOT NULL,
  commentaire varchar(255) NOT NULL,
  id_manga int NOT NULL,
  id_utilisateur int NOT NULL,
  PRIMARY KEY (id_critique),
  CONSTRAINT Critique_manga_FK FOREIGN KEY (id_manga) REFERENCES manga (id_manga),
  CONSTRAINT Critique_Utilisateur0_FK FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id_utilisateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO auteur VALUES
(1, 'Hirohiko', 'Araki', '1960-06-07', 'araki.jpg'),
(2, 'Toriyama', 'Akira', '1955-04-05', 'toriyama.jpg'),
(3, 'Kishimoto', 'Masashi', '1974-11-08', 'kishimoto.jpg'),
(4, 'Oda', 'Eiichiro', '1975-01-01', 'oda.jpg');

INSERT INTO genre VALUES (1, 'Shonen'), (2, 'Seinen');
INSERT INTO fonction VALUES (1, 'admin'), (2, 'utilisateur');

INSERT INTO utilisateur VALUES
(1, 'JotaroFan', 'bb', '$2y$10$WG5BMmWe5J3P.HdqEHa3QOCJvj2nqCkzXK94j4b14iGAffVKMRHwC', 'jotaro.jpg', 1),
(2, 'NarutoFan', 'aa', '$2y$10$WG5BMmWe5J3P.HdqEHa3QOCJvj2nqCkzXK94j4b14iGAffVKMRHwC', 'naruto_pp.jpg', 2),
(3, 'DarkSasuke91', 'sasukelpb', '$2y$10$WG5BMmWe5J3P.HdqEHa3QOCJvj2nqCkzXK94j4b14iGAffVKMRHwC', 'jinwoo_pp.jpg', 2),
(4, 'GokuFan', 'cc', '$2y$10$WG5BMmWe5J3P.HdqEHa3QOCJvj2nqCkzXK94j4b14iGAffVKMRHwC', 'goku_pp.png', 2),
(5, 'admin', 'admin', '$2y$10$WG5BMmWe5J3P.HdqEHa3QOCJvj2nqCkzXK94j4b14iGAffVKMRHwC', '', 1);

INSERT INTO manga VALUES
(1, 'Jojo''s Tome 1', '1986-12-02', 'jojo1.jpg', 1, 1),
(2, 'Dragon Ball Tome 1', '1985-11-10', 'dragonball1.jpg', 2, 1),
(3, 'Naruto Tome 1', '2000-03-03', 'naruto1.jpg', 3, 1),
(4, 'One piece Tome 1', '1997-12-24', 'onepiece1.jpg', 4, 1),
(5, 'Jojo''s Tome 81', '2004-05-20', 'jojo81.jpg', 1, 2),
(6, 'Naruto Tome 72', '2015-02-04', 'naruto72.jpg', 3, 1);

INSERT INTO critique VALUES
(1, 6, 'Un début un peu lent.', 2, 1),
(2, 9, 'Une aventure très originale, les personnages sont superbes.', 1, 1),
(3, 10, 'Le manga qui a marqué toute une génération.', 2, 2),
(4, 8, 'Un bon premier tome, on veut lire la suite.', 3, 2),
(5, 10, 'Le début du meilleur arc de la série.', 5, 3);
