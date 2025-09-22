-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 23 août 2025 à 12:15
-- Version du serveur : 10.4.24-MariaDB
-- Version de PHP : 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_bibliotheque`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonnes`
--

CREATE TABLE `abonnes` (
  `id` int(11) NOT NULL,
  `numero_abonnement` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type_abonnement` enum('annuel','semestriel','mensuel') NOT NULL,
  `date_expiration` date NOT NULL,
  `est_bloque` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `abonnes`
--

INSERT INTO `abonnes` (`id`, `numero_abonnement`, `nom`, `type_abonnement`, `date_expiration`, `est_bloque`, `date_creation`) VALUES
(1, 'EXT001', 'Pauline Leroy', 'annuel', '2026-08-23', 0, '2025-08-23 09:33:13'),
(2, 'EXT002', 'Michel Bernard', 'semestriel', '2026-02-23', 0, '2025-08-23 09:33:13');

-- --------------------------------------------------------

--
-- Structure de la table `alertes`
--

CREATE TABLE `alertes` (
  `id` int(11) NOT NULL,
  `type` enum('jeton_perdu','carte_non_rendue','tentative_fraude','abonnement_expire') NOT NULL,
  `severite` enum('faible','moyenne','elevee') DEFAULT 'moyenne',
  `id_utilisateur` int(11) DEFAULT NULL,
  `type_utilisateur` enum('etudiant','abonne') DEFAULT NULL,
  `id_jeton` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `resolue` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `casiers`
--

CREATE TABLE `casiers` (
  `id` int(11) NOT NULL,
  `numero_casier` varchar(20) NOT NULL,
  `statut` enum('disponible','occupe','maintenance') DEFAULT 'disponible',
  `id_jeton` int(11) DEFAULT NULL,
  `date_occupation` datetime DEFAULT NULL,
  `date_liberation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `casiers`
--

INSERT INTO `casiers` (`id`, `numero_casier`, `statut`, `id_jeton`, `date_occupation`, `date_liberation`) VALUES
(1, 'C001', 'disponible', NULL, NULL, NULL),
(2, 'C002', 'disponible', NULL, NULL, NULL),
(3, 'C003', 'disponible', NULL, NULL, NULL),
(4, 'C004', 'disponible', NULL, NULL, NULL),
(5, 'C005', 'disponible', NULL, NULL, NULL),
(6, 'C006', 'disponible', NULL, NULL, NULL),
(7, 'C007', 'disponible', NULL, NULL, NULL),
(8, 'C008', 'disponible', NULL, NULL, NULL),
(9, 'C009', 'disponible', NULL, NULL, NULL),
(10, 'C010', 'disponible', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `id_faculte` int(11) NOT NULL,
  `est_bloque` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `matricule`, `nom`, `id_faculte`, `est_bloque`, `date_creation`) VALUES
(1, 'ST001', 'Jean Dupont', 1, 0, '2025-08-23 09:33:13'),
(2, 'ST002', 'Marie Martin', 1, 0, '2025-08-23 09:33:13'),
(3, 'LSH001', 'Pierre Durand', 2, 0, '2025-08-23 09:33:13'),
(4, 'DSP001', 'Sophie Lambert', 3, 0, '2025-08-23 09:33:13');

-- --------------------------------------------------------

--
-- Structure de la table `facultes`
--

CREATE TABLE `facultes` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `facultes`
--

INSERT INTO `facultes` (`id`, `nom`, `code`) VALUES
(1, 'Sciences et Technologies', 'ST'),
(2, 'Lettres et Sciences Humaines', 'LSH'),
(3, 'Droit et Sciences Politiques', 'DSP'),
(4, 'Économie et Gestion', 'EG'),
(5, 'Médecine et Pharmacie', 'MP');

-- --------------------------------------------------------

--
-- Structure de la table `jetons`
--

CREATE TABLE `jetons` (
  `id` int(11) NOT NULL,
  `numero_jeton` varchar(20) NOT NULL,
  `statut` enum('disponible','attribue','perdu') DEFAULT 'disponible',
  `id_utilisateur` int(11) DEFAULT NULL,
  `type_utilisateur` enum('etudiant','abonne') DEFAULT NULL,
  `date_attribution` datetime DEFAULT NULL,
  `date_retour` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `jetons`
--

INSERT INTO `jetons` (`id`, `numero_jeton`, `statut`, `id_utilisateur`, `type_utilisateur`, `date_attribution`, `date_retour`) VALUES
(1, 'J001', 'disponible', NULL, NULL, NULL, NULL),
(2, 'J002', 'disponible', NULL, NULL, NULL, NULL),
(3, 'J003', 'disponible', NULL, NULL, NULL, NULL),
(4, 'J004', 'disponible', NULL, NULL, NULL, NULL),
(5, 'J005', 'disponible', NULL, NULL, NULL, NULL),
(6, 'J006', 'disponible', NULL, NULL, NULL, NULL),
(7, 'J007', 'disponible', NULL, NULL, NULL, NULL),
(8, 'J008', 'disponible', NULL, NULL, NULL, NULL),
(9, 'J009', 'disponible', NULL, NULL, NULL, NULL),
(10, 'J010', 'disponible', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `mouvements`
--

CREATE TABLE `mouvements` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_utilisateur` enum('etudiant','abonne') NOT NULL,
  `id_jeton` int(11) NOT NULL,
  `id_casier` int(11) DEFAULT NULL,
  `heure_entree` datetime NOT NULL,
  `heure_sortie` datetime DEFAULT NULL,
  `carte_recuperee` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `abonnes`
--
ALTER TABLE `abonnes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_abonnement` (`numero_abonnement`);

--
-- Index pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_jeton` (`id_jeton`);

--
-- Index pour la table `casiers`
--
ALTER TABLE `casiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_casier` (`numero_casier`),
  ADD KEY `id_jeton` (`id_jeton`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`),
  ADD KEY `id_faculte` (`id_faculte`);

--
-- Index pour la table `facultes`
--
ALTER TABLE `facultes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Index pour la table `jetons`
--
ALTER TABLE `jetons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_jeton` (`numero_jeton`);

--
-- Index pour la table `mouvements`
--
ALTER TABLE `mouvements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_jeton` (`id_jeton`),
  ADD KEY `id_casier` (`id_casier`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `abonnes`
--
ALTER TABLE `abonnes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `alertes`
--
ALTER TABLE `alertes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `casiers`
--
ALTER TABLE `casiers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `facultes`
--
ALTER TABLE `facultes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `jetons`
--
ALTER TABLE `jetons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `mouvements`
--
ALTER TABLE `mouvements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD CONSTRAINT `alertes_ibfk_1` FOREIGN KEY (`id_jeton`) REFERENCES `jetons` (`id`);

--
-- Contraintes pour la table `casiers`
--
ALTER TABLE `casiers`
  ADD CONSTRAINT `casiers_ibfk_1` FOREIGN KEY (`id_jeton`) REFERENCES `jetons` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD CONSTRAINT `etudiants_ibfk_1` FOREIGN KEY (`id_faculte`) REFERENCES `facultes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `mouvements`
--
ALTER TABLE `mouvements`
  ADD CONSTRAINT `mouvements_ibfk_1` FOREIGN KEY (`id_jeton`) REFERENCES `jetons` (`id`),
  ADD CONSTRAINT `mouvements_ibfk_2` FOREIGN KEY (`id_casier`) REFERENCES `casiers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
