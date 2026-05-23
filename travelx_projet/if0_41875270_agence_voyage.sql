-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : sql309.infinityfree.com
-- Généré le :  Dim 10 mai 2026 à 16:06
-- Version du serveur :  11.4.10-MariaDB
-- Version de PHP :  7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `if0_41875270_agence_voyage`
--

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `idReservation` int(11) NOT NULL,
  `dateReservation` date DEFAULT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `idClient` int(11) DEFAULT NULL,
  `idVoyage` int(11) DEFAULT NULL,
  `nbPlacesReservees` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`idReservation`, `dateReservation`, `statut`, `idClient`, `idVoyage`, `nbPlacesReservees`) VALUES
(29, '2026-05-09', NULL, 11, 6, 4),
(31, '2026-05-09', NULL, 41, 11, 2),
(33, '2026-05-09', NULL, 44, 11, 1),
(34, '2026-05-09', NULL, 44, 6, 4),
(35, '2026-05-09', NULL, 31, 6, 5),
(37, '2026-05-09', NULL, 46, 6, 3),
(39, '2026-05-09', NULL, 47, 6, 1),
(40, '2026-05-09', NULL, 47, 11, 3),
(41, '2026-05-09', NULL, 11, 13, 1),
(42, '2026-05-09', NULL, 11, 11, 4),
(45, '2026-05-10', NULL, 48, 13, 1);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `motDePasse` varchar(255) DEFAULT NULL,
  `role` enum('client','admin') NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `motDePasse`, `role`, `verified`, `token`) VALUES
(2, 'admin', 'admin@gmail.com', '$2y$10$L2xO6JN.cEv2XQfasJmW/OgetM6y2FO81ohUpfJaCuhKhI.wBAbGm', 'admin', 1, 'bd19bd6033245a001675f3ac6fa89252'),
(11, 'fifi', 'aoudiatafrara@gmail.com', '$2y$10$ux7Vpb1Y2M0BxCZv7bqMfecK4jom1gmiOeIuiDnLoo8owq9nyiHNG', 'client', 1, NULL),
(31, 'sisi', 'tititatakjt@gmail.com', '$2y$10$mphNqef/RugRQErO0Y6HcuC3EBX6TKpxiGvc02aIdyjM6OF5p1h4y', 'client', 1, NULL),
(41, 'duda', 'voyagea67@gmail.com', '$2y$10$VwIJJ/kXJ.pwqjDUXXHci.bFNFNwJW.iBJY.NwDRtUBkA8.8JSPZW', 'client', 1, NULL),
(43, 'Leena', 'linaa.linaa.20208@gmail.com', '$2y$10$n6h.JiOtILchqQR2qi0hpul28Uavvhoxp/lDAha/8YykcAOZj3py2', 'client', 1, '4b4cf08e738f59d5d638b7a4cdb4e0ca'),
(44, 'Farid', 'aoudfarid84@gmail.com', '$2y$10$wlYgZxi/bFoeqJTJk72TRe9dwfPwEP.8OG0JI177npXl/pwWtYNnG', 'client', 1, NULL),
(46, 'Tafat', 'aoudiathafrara@gmail.com', '$2y$10$3eVSFsEFRpWFnJNafJXw3ORrK9.XBemfx3rM.fIdYrpjc6rkJUw9K', 'client', 1, NULL),
(47, 'Kami', 'kamiliachekaoui@gmail.com', '$2y$10$b9zwcaCHP8ZiJxf7KGC.u.KhLKscojdDqL0th457bvQHIvru8Nt5W', 'client', 1, NULL),
(48, 'Benmansour lydia', 'lydiabenmansour48@gmail.com', '$2y$10$gXpZ6s8bdixcCETZLWP2AO3RXwqiWcipFThiEGfhoV0G88zYZkEUW', 'client', 1, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `voyages`
--

CREATE TABLE `voyages` (
  `idVoyage` int(11) NOT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `dateDepart` date DEFAULT NULL,
  `heureDepart` time DEFAULT NULL,
  `dateRetour` date DEFAULT NULL,
  `heureRetour` time DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `placesDisponibles` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `voyages`
--

INSERT INTO `voyages` (`idVoyage`, `destination`, `dateDepart`, `heureDepart`, `dateRetour`, `heureRetour`, `prix`, `placesDisponibles`, `photo`) VALUES
(6, ' Tizi ouzou ', '2026-05-20', '05:23:00', '2026-05-20', '19:00:00', 2000, 33, 'Tizi.jpg'),
(11, 'JIJEL', '2026-05-24', '01:00:00', '2026-05-25', '06:00:00', 2000, 40, 'jijel.jpg'),
(13, 'Annaba', '2026-06-20', '05:00:00', '2026-06-20', '19:00:00', 2000, 48, 'Annaba.jpg'),
(14, 'Alger', '2026-05-23', '16:14:00', '2026-05-31', '13:14:00', 2000, 50, 'algerr.png');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`idReservation`),
  ADD KEY `idClient` (`idClient`),
  ADD KEY `fk_voyage_reservation` (`idVoyage`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `voyages`
--
ALTER TABLE `voyages`
  ADD PRIMARY KEY (`idVoyage`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `idReservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT pour la table `voyages`
--
ALTER TABLE `voyages`
  MODIFY `idVoyage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_voyage_reservation` FOREIGN KEY (`idVoyage`) REFERENCES `voyages` (`idVoyage`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`idClient`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
