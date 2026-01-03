-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 27, 2022 at 09:51 PM
-- Server version: 8.0.29
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `microclub`
--

-- --------------------------------------------------------

--
-- Table structure for table `evenement`
--

DROP TABLE IF EXISTS `evenement`;
CREATE TABLE IF NOT EXISTS `evenement` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `type` varchar(30) NOT NULL,
  `srcimage` varchar(10000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `evenement`
--

INSERT INTO `evenement` (`id`, `titre`, `date`, `type`, `srcimage`) VALUES
(1, 'MicroClub Capture The Flag (MCTF)', '2014-12-11', 'conférence', 'images/event/IMG_8303.JPG'),
(2, 'Red Hat Training Camp', '2015-01-15', 'formation', 'images/event/IMG_1951.JPG'),
(3, 'Algeria Game Challenge (AGC)', '2016-01-25', 'manifestation', 'images/event/IMG_20220305_112439.jpg'),
(4, 'Algeria Disrupt', '2017-12-06', 'scientifique', 'images/event/IMG_7766.JPG'),
(5, 'Algeria 2.0', '2018-05-12', 'formation', 'images/event/IMG_7783.JPG'),
(6, 'MLH Local Hack Day', '2019-05-09', 'formation', 'images/event/MCTF1.JPG'),
(7, 'Micro Club does Hacktoberfest2020', '2020-02-19', 'conférence', 'images/event/Screen_Shot_2022-04-17_at_3.04.27_PM.png');

-- --------------------------------------------------------

--
-- Table structure for table `participant`
--

DROP TABLE IF EXISTS `participant`;
CREATE TABLE IF NOT EXISTS `participant` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `numberr` bigint NOT NULL,
  `anneetude` enum('L1','L2','L3','M1','M2') NOT NULL,
  `specialite` varchar(30) NOT NULL,
  `faculte` varchar(30) NOT NULL,
  `motif` varchar(200) NOT NULL,
  `objectif` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `participant`
--

INSERT INTO `participant` (`id`, `nom`, `prenom`, `email`, `numberr`, `anneetude`, `specialite`, `faculte`, `motif`, `objectif`) VALUES
(70, 'yahia', 'anis', 'anisyaya44@gmail.com', 779707998, 'L2', 'isil b', 'informatique', 'Pour apprendre. ', 'Développement des travailleurs qualifiés'),
(71, 'bouaaraa', 'ahmed amine', 'bouraba@gmail.com', 669058020, 'L2', 'isil b', 'informatique', 'pour apprandre', 'Développement des travailleurs qualifiés'),
(72, 'younes', 'rayane', 'younes11@gmail.com', 791333485, 'L2', 'isil b', 'informatique', 'pour apprandre', 'Développement des travailleurs qualifiés'),
(73, 'boda', 'djamal', 'djamal@gmail.com', 556234586, 'L3', 'genie civile', 'seance et technologie', 'apprandre', 'Développement des travailleurs qualifiés'),
(74, 'amara', 'rami', 'rami@gmail.com', 669085011, 'L3', 'mecanique', 'seance et technologie', 'apprandre', 'Développement des travailleurs qualifiés'),
(75, 'amoura', 'hamid', 'hamid55@gmail.com', 750805579, 'M2', 'geographie', 'geologia', 'apprandre', 'Développement des travailleurs qualifiés'),
(76, 'karam', 'mohamed', 'mohamed@gmail.com', 555608011, 'M2', 'math pure', 'math', 'apprandre', 'ameliorie mes capasites'),
(77, 'mahadi', 'khaled', 'khaled@gmail.com', 666958055, 'L1', 'la terre', 'geologia', 'apprandre', 'amelioration des compitance'),
(78, 'dahia', 'dahman', 'dahman@gmail.com', 779654852, 'M1', 'geomorphologie', 'gat', 'apprandre', 'lexperiance');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
