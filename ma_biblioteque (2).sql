-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 16, 2026 at 07:39 AM
-- Server version: 9.7.1
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ma_biblioteque`
--

-- --------------------------------------------------------

--
-- Table structure for table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `nom`, `prenom`, `email`) VALUES
(1, 'orelus', 'jose stanley', 'josestanleyorelus29@gmail.com'),
(4, 'orelus', 'jose stanley', 'bernardlafortune50@gmail.com'),
(5, 'Louis', 'Stephanie', 'stephanielouis@gmail.com'),
(6, 'Michel', 'Rock', 'rock@gmail.com'),
(7, 'jeab', 'dhdh', 'mon@gmail.com'),
(8, 'jose stanley', 'orelus', 'Black29@gmail.com'),
(11, 'jose stanley', 'orelus', 'Block29@gmail.com'),
(13, 'jose stanley', 'orelus', 'Blick29@gmail.com'),
(15, 'jose stanley', 'orelus', 'Bleeeck29@gmail.com'),
(17, 'Noir', 'Lafortune', 'jitsq@gamil.com'),
(18, 'jose stanley', 'orelus', 'mnncbd@gmail.com'),
(20, 'Tchepe ', 'Block', 'block@gmail.com'),
(21, 'Blakistan', 'Kogi', 'kogi@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `liste_lectures`
--

CREATE TABLE `liste_lectures` (
  `id_livres` int NOT NULL,
  `id_lecteurs` int NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `livres`
--

CREATE TABLE `livres` (
  `id` int NOT NULL,
  `titre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `auteur` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(30) NOT NULL,
  `nombre_exemplaire` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplaire`) VALUES
(1, 'La terre et l\'évolution humaine', 'Lucien Fevre ', 'Un grand classique qui pose les bases du \"possibilisme\" en géographie (l\'idée que la nature propose des possibilité et que l\'homme choisit comment les exploiter), en réponse au déterminisme.', 'Albin Michel ', 9),
(2, 'Principede géographie humaine ', 'Paul Vidal de La Blache', 'Publié de manière posthume, c\'est le texte fondateur de l\'école Française de géographie. Il y développe les concepts de \"genres de vie\" et de \"région\". ', 'Colin (Armand Colin)', 11),
(3, 'Le droit à la ville', 'Henry Lefebvre', 'Un ouvrage interdisciplinaire pour comprendre l\'espace urbain, la justice spatiale et la manière dont les citadins se réapproprient la ville face au capitalisme.', 'Anthropos (Édition du Seuil)', 7),
(4, 'Géographie d\'Haïti', 'Georges Anglade', 'C\'est un ouvrage classique, absolu pour comprendre l\'organisation spatiale, la géographie humaine, la démographie et la structure territoriale d\'Haïti. Écrit par l\'un des plus grands géographes haïtiens, il analyse avec précision les dynamiques socio-économiques et physiques du pays.', 'Éditions Fardin (ou ERCE)', 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `liste_lectures`
--
ALTER TABLE `liste_lectures`
  ADD KEY `fk_lectures_livres` (`id_livres`),
  ADD KEY `fk_lecteurs` (`id_lecteurs`);

--
-- Indexes for table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `liste_lectures`
--
ALTER TABLE `liste_lectures`
  ADD CONSTRAINT `fk_lecteurs` FOREIGN KEY (`id_lecteurs`) REFERENCES `lecteurs` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_lectures_livres` FOREIGN KEY (`id_livres`) REFERENCES `livres` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
