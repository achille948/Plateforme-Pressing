-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 17 juin 2026 à 18:27
-- Version du serveur :  5.7.31
-- Version de PHP : 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pressing_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

DROP TABLE IF EXISTS `administrateur`;
CREATE TABLE IF NOT EXISTS `administrateur` (
  `id_utilisateur` int(11) NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `administrateur`
--

INSERT INTO `administrateur` (`id_utilisateur`, `adresse`) VALUES
(16, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id_utilisateur` int(11) NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passeword` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quartier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateInscription` date NOT NULL,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `mot de passse` (`id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_utilisateur`, `adresse`, `passeword`, `quartier`, `dateInscription`) VALUES
(10, '789 Boulevard de la Liberté', '', 'Bastos', '2026-05-30'),
(12, '654 Rue des Fleurs', '', 'Bastos', '2026-05-30'),
(13, 'madeleon', '', 'madelonne', '2026-05-30'),
(14, 'qwerty', '', 'qwerty', '2026-06-01'),
(15, '123 Rue Test', '', 'Douala', '2026-06-02'),
(18, 'Rue test', '', 'Akwa', '2026-06-03'),
(19, 'Rue test', '', 'Akwa', '2026-06-03'),
(20, 'bourleva', '', 'banengo', '2026-06-04'),
(21, 'Rue Test 1', '', 'Mimboman', '2026-06-05'),
(22, 'Rue Test', '', 'Mimboman', '2026-06-06'),
(27, 'Rue test', '', 'Mimboman', '2026-06-08'),
(28, 'Rue Test123', '', 'Akwa', '2026-06-09'),
(29, 'Rue de Test, Face Boulangerie', '', 'Akwa', '2026-06-09'),
(30, '123 Rue Test, Yaoundé', '', 'Bastos', '2026-06-09'),
(31, '123 Rue de la Paix', '', 'Centre-Ville', '2026-06-09'),
(32, 'Socada', '', 'Socada', '2026-06-15');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'En attente',
  `mode_livraison` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_livraison` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier_livraison` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_commande` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_livraison` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_client` (`id_client`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id`, `id_client`, `total`, `statut`, `mode_livraison`, `adresse_livraison`, `quartier_livraison`, `date_commande`, `date_livraison`) VALUES
(1, 12, '3000.00', 'En attente', 'livraison', '456 Rue Principale', 'Bepanda', '2026-06-01 05:45:09', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commande_contient_vetement`
--

DROP TABLE IF EXISTS `commande_contient_vetement`;
CREATE TABLE IF NOT EXISTS `commande_contient_vetement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commande` int(11) NOT NULL,
  `id_vetement` int(11) NOT NULL,
  `id_service` int(11) NOT NULL,
  `quantite` int(11) DEFAULT '1',
  `prix_unitaire` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_commande` (`id_commande`),
  KEY `id_vetement` (`id_vetement`),
  KEY `id_service` (`id_service`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande_contient_vetement`
--

INSERT INTO `commande_contient_vetement` (`id`, `id_commande`, `id_vetement`, `id_service`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 1, 1, 3, '1000.00'),
(2, 5, 1, 1, 3, '1000.00'),
(11, 12, 1, 1, 1, '1000.00'),
(4, 7, 1, 1, 2, '1000.00'),
(5, 8, 1, 1, 1, '1000.00'),
(12, 13, 1, 1, 3, '1000.00'),
(7, 10, 1, 1, 2, '1000.00'),
(8, 11, 1, 3, 4, '2000.00'),
(9, 11, 10, 1, 3, '1000.00'),
(13, 14, 1, 3, 3, '2000.00'),
(14, 14, 11, 3, 3, '2000.00'),
(15, 14, 20, 3, 3, '2000.00'),
(16, 14, 15, 1, 4, '1000.00'),
(17, 15, 1, 1, 1, '1000.00'),
(18, 15, 11, 3, 1, '2000.00'),
(19, 16, 1, 2, 1, '500.00'),
(20, 16, 2, 3, 1, '2000.00'),
(21, 17, 1, 1, 1, '1000.00'),
(29, 18, 11, 1, 2, '1000.00'),
(28, 18, 1, 3, 8, '2000.00'),
(27, 18, 1, 2, 8, '500.00'),
(26, 18, 1, 1, 8, '1000.00'),
(30, 18, 11, 3, 2, '2000.00'),
(31, 18, 5, 1, 1, '1000.00');

-- --------------------------------------------------------

--
-- Structure de la table `commande_service`
--

DROP TABLE IF EXISTS `commande_service`;
CREATE TABLE IF NOT EXISTS `commande_service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `id_employer` int(11) DEFAULT NULL,
  `id_reservation` int(11) DEFAULT NULL,
  `dateDepot` date NOT NULL,
  `datePrevu` date NOT NULL,
  `dateRecuperation` date DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Reçu',
  `montantTotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `remise` decimal(10,2) DEFAULT '0.00',
  `Montantfinal` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_reservation` (`id_reservation`),
  KEY `fk_commande_client` (`id_client`),
  KEY `fk_commande_employer` (`id_employer`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande_service`
--

INSERT INTO `commande_service` (`id`, `id_client`, `id_employer`, `id_reservation`, `dateDepot`, `datePrevu`, `dateRecuperation`, `statut`, `montantTotal`, `remise`, `Montantfinal`) VALUES
(4, 12, NULL, NULL, '2026-06-01', '2026-06-04', NULL, 'En cours', '3000.00', '0.00', '3000.00'),
(5, 12, NULL, NULL, '2026-06-01', '2026-06-04', NULL, 'Livré', '3000.00', '0.00', '3000.00'),
(7, 21, NULL, NULL, '2026-06-05', '2026-06-08', NULL, 'Livré', '2000.00', '0.00', '2000.00'),
(8, 21, NULL, NULL, '2026-06-05', '2026-06-08', NULL, 'Prêt', '1000.00', '0.00', '1000.00'),
(10, 14, NULL, NULL, '2026-06-05', '2026-06-08', NULL, 'Prêt', '2000.00', '0.00', '2000.00'),
(11, 14, NULL, NULL, '2026-06-05', '2026-06-08', NULL, 'Prêt', '11000.00', '0.00', '16500.00'),
(12, 27, NULL, NULL, '2026-06-08', '2026-06-11', NULL, 'Prêt', '1000.00', '0.00', '1000.00'),
(13, 14, NULL, NULL, '2026-06-09', '2026-06-12', NULL, 'Prêt', '3000.00', '0.00', '4000.00'),
(14, 14, NULL, NULL, '2026-06-10', '2026-06-13', NULL, 'En attente', '22000.00', '0.00', '33000.00'),
(15, 14, NULL, NULL, '2026-06-10', '2026-06-13', NULL, 'Prêt', '3000.00', '0.00', '4500.00'),
(16, 14, NULL, NULL, '2026-06-10', '2026-06-13', NULL, 'Prêt', '2500.00', '0.00', '3750.00'),
(17, 14, 6, NULL, '2026-06-11', '2026-06-14', NULL, 'Prêt', '1000.00', '0.00', '1000.00'),
(18, 32, NULL, NULL, '2026-06-17', '2026-06-20', NULL, 'En cours', '35000.00', '0.00', '54570.00');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire_notation`
--

DROP TABLE IF EXISTS `commentaire_notation`;
CREATE TABLE IF NOT EXISTS `commentaire_notation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_commentaire_client` (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employer`
--

DROP TABLE IF EXISTS `employer`;
CREATE TABLE IF NOT EXISTS `employer` (
  `id_utilisateur` int(11) NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poste` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateEmbauche` date NOT NULL,
  PRIMARY KEY (`id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employer`
--

INSERT INTO `employer` (`id_utilisateur`, `adresse`, `poste`, `dateEmbauche`) VALUES
(6, NULL, 'laveurs', '2026-05-29'),
(23, NULL, 'laveur', '2026-06-06'),
(24, NULL, 'Réceptionniste', '2026-06-06'),
(25, NULL, 'Livreur', '2026-06-06'),
(26, NULL, 'Repassage', '2026-06-06');

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commande` int(11) NOT NULL,
  `dateFacture` date NOT NULL,
  `montantTotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_commande` (`id_commande`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`id`, `id_commande`, `dateFacture`, `montantTotal`) VALUES
(1, 14, '2026-06-10', '33000.00'),
(2, 7, '2026-06-10', '2000.00'),
(3, 8, '2026-06-11', '1000.00'),
(4, 16, '2026-06-17', '3750.00');

-- --------------------------------------------------------

--
-- Structure de la table `livraison_colection`
--

DROP TABLE IF EXISTS `livraison_colection`;
CREATE TABLE IF NOT EXISTS `livraison_colection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commande` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `dateLivraison` date DEFAULT NULL,
  `dateCollecte` date DEFAULT NULL,
  `lieu_livraison` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lieu_collection` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_commande` (`id_commande`),
  KEY `fk_livraison_client` (`id_client`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `livraison_colection`
--

INSERT INTO `livraison_colection` (`id`, `id_commande`, `id_client`, `dateLivraison`, `dateCollecte`, `lieu_livraison`, `lieu_collection`) VALUES
(1, 16, 13, NULL, NULL, '', ''),
(2, 17, 13, '2026-06-20', '2026-06-19', 'banengo', 'banengo'),
(3, 18, 32, '2026-06-19', '2026-06-18', 'banengo', 'banengo');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

DROP TABLE IF EXISTS `notification`;
CREATE TABLE IF NOT EXISTS `notification` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int(11) NOT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateEnvoi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `lu` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_notification_user` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notification`
--

INSERT INTO `notification` (`id`, `id_utilisateur`, `type`, `message`, `dateEnvoi`, `lu`) VALUES
(1, 14, 'Commande', 'Votre commande #CMD-0017 est maintenant en cours de traitement.', '2026-06-12 02:54:32', 1),
(2, 14, 'Commande', 'Votre commande #CMD-0017 est maintenant en cours de traitement.', '2026-06-12 02:54:34', 1),
(3, 14, 'Commande', 'Votre commande #CMD-0017 est maintenant en cours de traitement.', '2026-06-12 02:54:36', 1),
(4, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0017.', '2026-06-12 02:56:34', 0),
(5, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0017.', '2026-06-12 02:56:36', 0),
(6, 14, 'Commande', 'Votre commande #CMD-0017 est prête !', '2026-06-12 02:58:02', 1),
(7, 14, 'Commande', 'Votre commande #CMD-0014 est prête !', '2026-06-12 02:58:04', 1),
(8, 14, 'Commande', 'Votre commande #CMD-0015 est prête !', '2026-06-12 02:58:06', 1),
(9, 14, 'Commande', 'Votre commande #CMD-0016 est prête !', '2026-06-12 02:58:08', 1),
(10, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0017.', '2026-06-12 03:12:28', 0),
(11, 14, 'Commande', 'Votre commande #CMD-0017 est prête !', '2026-06-12 03:35:25', 1),
(12, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0018.', '2026-06-15 11:58:20', 0),
(13, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-15 11:58:20', 1),
(14, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0018.', '2026-06-15 11:58:23', 0),
(15, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-15 11:58:23', 1),
(16, 6, 'Assignation', 'Vous avez été assigné à la commande #CMD-0018.', '2026-06-15 12:02:06', 0),
(17, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-17 13:39:22', 1),
(18, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-17 13:39:25', 1),
(19, 32, 'Commande', 'Votre commande #CMD-0018 est prête !', '2026-06-17 17:24:51', 1),
(20, 12, 'Commande', 'Votre commande #CMD-0004 est maintenant en cours de traitement.', '2026-06-17 20:12:51', 0),
(21, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-17 20:13:57', 0),
(22, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-17 20:13:59', 0),
(23, 32, 'Commande', 'Votre commande #CMD-0018 est maintenant en cours de traitement.', '2026-06-17 20:14:01', 0);

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commande` int(11) NOT NULL,
  `montant` decimal(10,2) DEFAULT NULL,
  `methode` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'En attente',
  `date_paiement` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_commande` (`id_commande`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id`, `id_commande`, `montant`, `methode`, `statut`, `date_paiement`) VALUES
(1, 1, '3000.00', 'mobile_money', 'En attente', '2026-06-01 05:45:09');

-- --------------------------------------------------------

--
-- Structure de la table `parametre_sys`
--

DROP TABLE IF EXISTS `parametre_sys`;
CREATE TABLE IF NOT EXISTS `parametre_sys` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cle` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateMaj` date NOT NULL,
  `couleur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parametre_sys`
--

INSERT INTO `parametre_sys` (`id`, `cle`, `dateMaj`, `couleur`) VALUES
(1, 'app_name', '2026-06-13', 'Divine'),
(2, 'site_email', '2026-06-13', 'tassimoachille@gmail.com'),
(3, 'theme_color', '2026-06-13', '#0d75a5'),
(4, 'accent_color', '2026-06-13', '#75a9e1'),
(5, 'logo_path', '2026-06-06', 'uploads/system/logo_1780746053.webp');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE IF NOT EXISTS `reservation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commande` int(11) NOT NULL,
  `mode_livraison` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_prevue` date DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'En attente',
  `date_reservation` datetime DEFAULT CURRENT_TIMESTAMP,
  `type_service` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'classique',
  `is_express` tinyint(1) DEFAULT '0',
  `frais_livraison` decimal(10,2) DEFAULT '0.00',
  `frais_service` decimal(10,2) DEFAULT '0.00',
  `mode_paiement` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'non_precise',
  `paiement_initial` decimal(10,2) DEFAULT '0.00',
  `paiement_restant` decimal(10,2) DEFAULT '0.00',
  `livraison_demandee` tinyint(1) DEFAULT '0',
  `adresse_livraison` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier_livraison` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_commande` (`id_commande`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `service`
--

DROP TABLE IF EXISTS `service`;
CREATE TABLE IF NOT EXISTS `service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `categorie` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prix_base` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `service`
--

INSERT INTO `service` (`id`, `nom`, `description`, `categorie`, `type`, `prix_base`) VALUES
(1, 'Lavage', NULL, 'lavage', 'service', '1000.00'),
(2, 'Repassage', NULL, 'repassage', 'service', '500.00'),
(3, 'Retouche', NULL, 'retouche', 'service', '2000.00');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Actif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `prenom`, `email`, `password`, `photo_profil`, `Role`) VALUES
(1, 'Admin', ' achille', 'tassimoachille@gmail.com', '36925800', NULL, 'admin'),
(2, 'Employé', ' achille', 'tallaachille@gmail.com', '36925800', NULL, 'employe'),
(6, 'Talla', 'Noel', 'talla@gmail.com', '$2y$10$Fal5NwtaqKT6aqPqf5imh.7i6iyKf4fgVDnoW.0XkLx2Yvn/hNAJe', NULL, 'employe'),
(10, 'Petit', 'Anne', 'anne.petit2024@example.com', '$2y$10$RCGvt2luDw0TvmapAiGgb.TByKv3A1zSAEwNfJpifF1kvH90.y3U6', NULL, 'client'),
(12, 'Bernard', 'Catherine', 'catherine.bernard2024@example.com', '$2y$10$.wG/M8383LrIqrx4xhWgl.ErAKUC8XdtABNUyZ9QdmvwfYivnQ4yu', NULL, 'client'),
(13, 'achille', 'Noel', 'tallaq@gmail.com', '$2y$10$V9LTq6DvlNgw99lRpLOb/.eHgdJNt1D19Jw2L5nYtcbYb9.fIxaOC', NULL, 'client'),
(14, 'Talla', 'Achille', 'noel@gmail.com', '$2y$10$04s9g5xM.gNv6QSDd3nxzOSztlLab7kUiXoDDyXqOgzpa9GQA5FE2', 'uploads/profile_photos/profile_14_1781167124.jfif', 'client'),
(15, 'Dupont', 'Jean', 'jean@test.cm', '$2y$10$UbzG6gGjj1Z0UMH75xShF.Q/OQO5kgCAfLoynIPHgGvN9B24lSTAu', NULL, 'client'),
(16, 'Admin', 'Test', 'admin@test.com', '$2y$10$KirPwL1pvmpW7g6gLlUnd.c0jIXl3aeRc4uKlK.ap.CCnAHJn/P9m', NULL, 'admin'),
(17, 'Employe', 'Test', 'employe@test.com', '$2y$10$V4I4pqpmcaKaztw3PhbE.OB6eUm/B0KCxrFzMkDXih7c1Fb5OfLRq', NULL, 'employe'),
(18, 'Test', 'Client', 'client.test.auto+0404480b@example.com', '$2y$10$RaKCCSKbZC0.UojCIs7gXuKFQ.w933t.BerARitpDQa95Q1/55jcO', NULL, 'client'),
(19, 'Test', 'Client', 'client.test.auto+8a88bc53@example.com', '$2y$10$0cfTvCGfdr6JJ0zpJjgYGeiZ8b6I0BCZfi16GK4P43ufyfqcN/1F2', NULL, 'client'),
(20, 'Tamo', 'raphael', 'tamo@gmail.com', '$2y$10$AtYbfkXzeijWhGTZ/ljG5OLPZr8WGYkQJ92mxtyVms1QQW/NlnwHy', 'uploads/profile_photos/profile_20_1780588986.jpg', 'client'),
(21, 'Client', 'Test', 'client.test.2026@example.com', '$2y$10$zTGcTnb4qszJf25uJwuQdul4klefPbs8SkK/IomgSjvDcjz8203w6', NULL, 'client'),
(22, 'Test', 'Client', 'testclient@example.com', '$2y$10$OtpAelQI4XVKKj68LfvdXO0PLIkB81pGkDzfqA8AQ23nCn0qbseSy', NULL, 'client'),
(23, 'Achille', 'La', 'achillela@gmail.com', '$2y$10$PV0b3p.YZDwJ9S8qn318UeIZcFBy34/BWk3r6eYidgoh7h0jNVXEC', NULL, 'employe'),
(24, 'Achille', 'La', 'achillerec@gmail.com', '$2y$10$qgmMhAsIznL2//.i1lmIpOCkwytVAe2ZmoioewrGA/Zz9P7oi.E0K', NULL, 'employe'),
(25, 'Achille', 'Li', 'achilleLi@gmail.com', '$2y$10$THCkBTxO50TFjuh8.SXvkOkuudvxKJqp9GIMJRVx2g1X0YvLlRSpa', NULL, 'employe'),
(26, 'Achille', 'Rep', 'achillerep@gmail.com', '$2y$10$l9lElDt4RGd.VPBpw8FNnOT2P0llWO.Hvd9ZM9SueItDnQZm.I0UG', NULL, 'employe'),
(27, 'Test', 'Client', 'testclient.auto@example.com', '$2y$10$fVRVomzo1.vGnMZnP/XEreNSTWXzmXhfggtc7tcER.6scwRONOj.6', NULL, 'client'),
(28, 'TestClient', 'Demo', 'testclient.demo@test.cm', '$2y$10$1QuiNzTpvqzlwCo0BN6I9uG1nGKqS0.gbxpJmxYYOrgHUPhqN2hEC', NULL, 'client'),
(29, 'TestClient', 'Demo', 'testclient123@example.com', '$2y$10$rLniEvg87ME584pmkgJxIOHCoxxCDUICc3Ka.1I9hjPBdxjrSGdNW', NULL, 'client'),
(30, 'Test', 'Client', 'testclient@pressing.cm', '$2y$10$sc6uLbXmprljYuiYTVSQEuvt4EJGLVboVcH0.Ql5xMur1FOcE8/za', NULL, 'client'),
(31, 'Dupont', 'Marie', 'marie.dupont.test@example.com', '$2y$10$aaaiTbPC1NkeBWFxtuU5duUfqkJAW8WcFXlsQhrt3R1a1gOgwQgbq', NULL, 'Actif'),
(32, 'kamto', 'raphael', 'Kanto@gmail.com', '$2y$10$2CTEjmvBpsb7A8dd//23bureL2oFmkShM1Dow0MSizk0REzj.Rwka', NULL, 'Actif');

-- --------------------------------------------------------

--
-- Structure de la table `vetement`
--

DROP TABLE IF EXISTS `vetement`;
CREATE TABLE IF NOT EXISTS `vetement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categorie` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `couleur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taille` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vetement`
--

INSERT INTO `vetement` (`id`, `type`, `categorie`, `couleur`, `taille`, `description`) VALUES
(1, 'Chemise Coton', 'Chemise', 'Blanc', 'M', 'Chemise classique en coton blanc'),
(2, 'Chemise Coton', 'Chemise', 'Bleu', 'L', 'Chemise classique en coton bleu'),
(3, 'Pantalon Officiel', 'Pantalon', 'Noir', 'M', 'Pantalon noir officiel'),
(4, 'Pantalon Officiel', 'Pantalon', 'Gris', 'L', 'Pantalon gris officiel'),
(5, 'Costume Complet', 'Costume', 'Noir', 'M', 'Costume 3 pièces noir'),
(6, 'Robe de Soirée', 'Robe', 'Rouge', 'S', 'Robe rouge de soirée élégante'),
(7, 'T-Shirt', 'T-Shirt', 'Blanc', 'L', 'T-shirt coton blanc'),
(8, 'Jeans', 'Jeans', 'Bleu', 'M', 'Jeans bleu décontracté'),
(9, 'Manteau', 'Manteau', 'Noir', 'L', 'Manteau laine noir'),
(10, 'Chemisier', 'Chemisier', 'Beige', 'M', 'Chemisier soie beige'),
(11, 'Chemise Coton', 'Chemise', 'Blanc', 'M', 'Chemise classique en coton blanc'),
(12, 'Chemise Coton', 'Chemise', 'Bleu', 'L', 'Chemise classique en coton bleu'),
(13, 'Pantalon Officiel', 'Pantalon', 'Noir', 'M', 'Pantalon noir officiel'),
(14, 'Pantalon Officiel', 'Pantalon', 'Gris', 'L', 'Pantalon gris officiel'),
(15, 'Costume Complet', 'Costume', 'Noir', 'M', 'Costume 3 pièces noir'),
(16, 'Robe de Soirée', 'Robe', 'Rouge', 'S', 'Robe rouge de soirée élégante'),
(17, 'T-Shirt', 'T-Shirt', 'Blanc', 'L', 'T-shirt coton blanc'),
(18, 'Jeans', 'Jeans', 'Bleu', 'M', 'Jeans bleu décontracté'),
(19, 'Manteau', 'Manteau', 'Noir', 'L', 'Manteau laine noir'),
(20, 'Chemisier', 'Chemisier', 'Beige', 'M', 'Chemisier soie beige');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD CONSTRAINT `fk_admin_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `fk_client_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commande_service`
--
ALTER TABLE `commande_service`
  ADD CONSTRAINT `fk_commande_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_utilisateur`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_commande_employer` FOREIGN KEY (`id_employer`) REFERENCES `employer` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_commande_reservation` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `commentaire_notation`
--
ALTER TABLE `commentaire_notation`
  ADD CONSTRAINT `fk_commentaire_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `employer`
--
ALTER TABLE `employer`
  ADD CONSTRAINT `fk_employer_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `facture`
--
ALTER TABLE `facture`
  ADD CONSTRAINT `fk_facture_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande_service` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `livraison_colection`
--
ALTER TABLE `livraison_colection`
  ADD CONSTRAINT `fk_livraison_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_livraison_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande_service` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `fk_notification_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
