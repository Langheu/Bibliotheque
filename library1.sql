-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 05 jan. 2026 à 00:11
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `library1`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `nom`, `prenom`, `username`, `password`, `email`, `image`) VALUES
(1, 'Nathan', 'S', 'nathan', 'nathan', 'winidorc1@gmail.com', ''),
(2, 'z', 'z', 'z', 'zzz', 'rrrrr@dscsdccqd.com', 'p.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id` int(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `comment` varchar(355) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `comments`
--

INSERT INTO `comments` (`id`, `username`, `comment`) VALUES
(1, '', 'nice'),
(2, '', 'hello'),
(3, '', 'on avance bien'),
(4, '', 'hello'),
(5, 'z', 'on avance bien'),
(6, 'z', ''),
(7, 'koffi', 'je suis koffi');

-- --------------------------------------------------------

--
-- Structure de la table `demande_livre`
--

CREATE TABLE `demande_livre` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `aprouver` varchar(100) NOT NULL,
  `demande` varchar(100) NOT NULL,
  `retour` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demande_livre`
--

INSERT INTO `demande_livre` (`id`, `username`, `aprouver`, `demande`, `retour`) VALUES
(1, 'ckkk', '', '', ''),
(2, 'ckkk', '<p style=\"color:yellow; background-color:green;\">RETURNED</p>', '2026/01/02', '2026/05/12');

-- --------------------------------------------------------

--
-- Structure de la table `fine`
--

CREATE TABLE `fine` (
  `username` varchar(100) NOT NULL,
  `id` int(11) NOT NULL,
  `returned` date NOT NULL,
  `days` int(11) NOT NULL,
  `fine` double NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fine`
--

INSERT INTO `fine` (`username`, `id`, `returned`, `days`, `fine`, `status`) VALUES
('ckkk', 2, '2026-01-02', 0, 0, 'not paid'),
('ckkk', 2, '2026-01-02', 0, 0, 'not paid'),
('ckkk', 2, '2026-01-02', 0, 0, 'not paid');

-- --------------------------------------------------------

--
-- Structure de la table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int(11) NOT NULL,
  `first` varchar(100) NOT NULL,
  `last` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roll` int(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `first`, `last`, `username`, `password`, `roll`, `email`, `image`) VALUES
(1, 'a', 'd', 'k', 'nath', 12, 'kofi@gmail.com', 'p.jpg'),
(2, 'ahhh', 'bkkk', 'ckkk', '2025', 11, 'lebrazuz@gmail.com', 'file_000000009db071f58b0c5e2b78afe5fb (2).png'),
(3, 'ahhh', 'bkkk', 'ckkk', '2025', 11, 'lebrazuz@gmail.com', 'file_000000009db071f58b0c5e2b78afe5fb (2).png'),
(4, 'ahhh', 'bkkk', 'ckkk', '2025', 11, 'lebrazuz@gmail.com', 'file_000000009db071f58b0c5e2b78afe5fb (2).png'),
(5, 'ahhh', 'bkkk', 'ckkk', '2025', 11, 'lebrazuz@gmail.com', 'file_000000009db071f58b0c5e2b78afe5fb (2).png'),
(6, 'Nathan', 'S', 'lebrazuz', 'lebrazuz', 20, 'winidorc1@gmail.com', 'p.jpg'),
(7, 'koffi', 'kz', 'koffi', 'kf', 5, 'kofi2@gmai.com', 'p.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(100) NOT NULL,
  `nombre_exemplair` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplair`, `image_url`) VALUES
(1, 'L\'Alchimiste', ' Paulo Coelho', 'Le voyage initiatique de Santiago, un jeune berger andalou, qui part à la recherche d\'un trésor aux pyramides d\'Égypte et découvre en chemin sa \"Légende Personnelle', ' Anne Carrière (Édition originale française)', 85000000, 'r1.png'),
(2, 'L\'Anomalie', 'Hervé Le Tellier', ' En juin 2021, un événement insensé bouleverse la vie des passagers d\'un vol Paris-New York : l\'avion et ses occupants se retrouvent dupliqués suite à une anomalie électromagnétique, forçant chacun à confronter son double.', 'Gallimard', 1000002, 's1.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demande_livre`
--
ALTER TABLE `demande_livre`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `demande_livre`
--
ALTER TABLE `demande_livre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
