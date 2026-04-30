-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 30 avr. 2026 à 07:08
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tournois`
--

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
CREATE TABLE IF NOT EXISTS `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20260427145517', '2026-04-27 16:53:35', 188),
('DoctrineMigrations\\Version20260427145657', '2026-04-27 16:53:35', 142),
('DoctrineMigrations\\Version20260427164451', '2026-04-27 16:53:35', 145),
('DoctrineMigrations\\Version20260427165003', '2026-04-27 16:53:35', 147),
('DoctrineMigrations\\Version20260428130929', '2026-04-28 13:09:36', 185);

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
CREATE TABLE IF NOT EXISTS `messenger_messages` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `registration`
--

DROP TABLE IF EXISTS `registration`;
CREATE TABLE IF NOT EXISTS `registration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `registration_date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `player_id` int NOT NULL,
  `tournament_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_62A8A7A799E6F5DF` (`player_id`),
  KEY `IDX_62A8A7A733D1A3E7` (`tournament_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `registration`
--

INSERT INTO `registration` (`id`, `registration_date`, `status`, `player_id`, `tournament_id`) VALUES
(1, '2026-04-23', 'confirmée', 46, 2),
(2, '2026-04-25', 'confirmée', 47, 2),
(3, '2026-04-24', 'confirmée', 48, 2),
(4, '2026-04-23', 'confirmée', 49, 2);

-- --------------------------------------------------------

--
-- Structure de la table `sport_match`
--

DROP TABLE IF EXISTS `sport_match`;
CREATE TABLE IF NOT EXISTS `sport_match` (
  `id` int NOT NULL AUTO_INCREMENT,
  `match_date` date NOT NULL,
  `score_player1` int NOT NULL,
  `score_player2` int NOT NULL,
  `status` varchar(255) NOT NULL,
  `tournament_id` int NOT NULL,
  `player1_id` int NOT NULL,
  `player2_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CE27A41C33D1A3E7` (`tournament_id`),
  KEY `IDX_CE27A41CC0990423` (`player1_id`),
  KEY `IDX_CE27A41CD22CABCD` (`player2_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `sport_match`
--

INSERT INTO `sport_match` (`id`, `match_date`, `score_player1`, `score_player2`, `status`, `tournament_id`, `player1_id`, `player2_id`) VALUES
(1, '2026-04-28', 3, 1, 'terminé', 2, 46, 47),
(2, '2026-04-28', 0, 0, 'en attente', 2, 48, 49);

-- --------------------------------------------------------

--
-- Structure de la table `tournament`
--

DROP TABLE IF EXISTS `tournament`;
CREATE TABLE IF NOT EXISTS `tournament` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tournament_name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` longtext NOT NULL,
  `max_participants` int NOT NULL,
  `sport` varchar(255) NOT NULL,
  `organizer_id` int NOT NULL,
  `winner_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_BD5FB8D9876C4DDA` (`organizer_id`),
  KEY `IDX_BD5FB8D95DFCD4B8` (`winner_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `tournament`
--

INSERT INTO `tournament` (`id`, `tournament_name`, `start_date`, `end_date`, `location`, `description`, `max_participants`, `sport`, `organizer_id`, `winner_id`) VALUES
(1, 'Master de Tennis', '2026-05-28', '2026-05-30', NULL, 'Le grand tournoi annuel de tennis.', 8, 'Tennis', 44, NULL),
(2, 'LAN Party Gaming', '2026-04-27', '2026-04-29', NULL, 'Tournoi e-sport local en cours.', 16, 'E-sport', 45, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `last_name`, `first_name`, `username`, `email_address`, `password`, `status`) VALUES
(44, 'Admin', 'System', 'admin', 'admin@tournois.fr', '$2y$13$Uv01GsF6bmTIVOcvZrkeN.2vSNsuoLlAbetknACoM7q6A3CO8C3lq', 'actif'),
(45, 'Petitjean', 'Édouard', 'zlanglois', 'thomas.gautier@dossantos.com', '$2y$13$Q8wDbXrta5GV1NacWV8G1.0H1Y5T9INVu0rH8nahopsmgInh1V9j2', 'actif'),
(46, 'Blanc', 'Capucine', 'rmartins', 'thomas.guichard@morin.fr', '$2y$13$BOolVm36XLhyIqPdB3rhM.cXB1/evZTShAQ5uGNOPpJmYwYQuHBpC', 'actif'),
(47, 'Devaux', 'Guillaume', 'christine03', 'richard.bigot@peltier.com', '$2y$13$zvQ8lsETDSppwbytoLSkEe1SveWYVLJy7pxzrhmvbLC09WX2sEP4O', 'actif'),
(48, 'Jourdan', 'André', 'charrier.isabelle', 'tdupont@yahoo.fr', '$2y$13$jyGJrKZeL1MU5q6ZOUnI8uVBqwolXjAIoTEZ2gJcwUGG/M15IgYYq', 'actif'),
(49, 'Renaud', 'Suzanne', 'bvallee', 'marques.gregoire@michaud.com', '$2y$13$zHNz6dnQaS9Ku/RcqNYlGOuvYeEbLwxJzI2QYDOJYjlXhl4yZR3I6', 'actif'),
(50, 'Thierry', 'Aimé', 'jmorel', 'jcollet@bouvet.com', '$2y$13$La5mdg.50WLTC.8OsmkS4O3KAp3.V1.4YytX5KgwIntI5bU2IfVfm', 'actif'),
(51, 'Da Costa', 'Bernadette', 'gilles44', 'dominique67@pereira.net', '$2y$13$062vV4CLZ0YZ8Q4jpQHaruOHANFIbv12/MBaN0h0KIsBfC1F7RBdu', 'actif'),
(52, 'Petit', 'Aimé', 'pcolas', 'anastasie03@fabre.org', '$2y$13$L6NHLLgkgpJoF0aQ2BADZu8XmfskeOAeKXMFFB7LxAgiBck.yicQ6', 'actif'),
(53, 'Le Gall', 'Pauline', 'ilouis', 'emile.legendre@vallet.fr', '$2y$13$RDWit3x5P/bLPi/H6IPatur7g/MuvxwtXoxEYdG8X4SDWxyBz/PbK', 'actif'),
(54, 'Dupre', 'Benjamin', 'mhoareau', 'bparent@orange.fr', '$2y$13$VpzQCWaM0qeXctyVgzeUUugAA3B52Xky4ZqigcnK/kjJd.96VU4P2', 'actif'),
(55, 'Duhamel', 'Richard', 'vvidal', 'lebon.astrid@launay.fr', '$2y$13$6cf8RvNTw4MpSsFIkPUmjON8GOSzqUHvZRH7aa.bMCyDBWHto011q', 'actif'),
(56, 'Michel', 'Guillaume', 'bouvier.philippe', 'navarro.victor@yahoo.fr', '$2y$13$y0bjO5Ehz3P7kH7wFJaJAeGPJGvybPk9rrLNpAR9cz9dFoU8gn4rG', 'actif'),
(57, 'Sanchez', 'Cécile', 'emmanuelle05', 'emmanuel13@masse.fr', '$2y$13$9PD.ll9OGjhRjOng7dA8uuU0kNz1OELLCQUzgsrvuf6vjUwv1TUFa', 'actif'),
(58, 'Guerin', 'Louise', 'zbodin', 'xbarbier@orange.fr', '$2y$13$adGhkc0giy4CueAnMFaf3ODiYLO7L7RU8SiJX6r4bBGOZdVDRgdMu', 'actif'),
(59, 'Payet', 'Matthieu', 'amelie26', 'weiss.brigitte@tele2.fr', '$2y$13$o7S/C4TbdyJUYBZMm8d5VOM3t5qVYANfYEbgC1TSd4g/LqA/.HBse', 'actif');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
