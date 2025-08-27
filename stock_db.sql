-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 19 août 2025 à 15:11
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `stock_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id_commande` int NOT NULL AUTO_INCREMENT,
  `date_commande` datetime NOT NULL,
  `montant_total` decimal(10,0) DEFAULT '0.00',
  `id_utilisateur` int DEFAULT NULL,
  PRIMARY KEY (`id_commande`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_commande`, `date_commande`, `montant_total`, `id_utilisateur`) VALUES
(10, '2025-08-19 14:40:41', 200000, 2),
(9, '2025-08-19 13:50:50', 3500000, 2),
(8, '2025-08-19 00:32:23', 2000000, 2);

-- --------------------------------------------------------

--
-- Structure de la table `entrees_stock`
--

DROP TABLE IF EXISTS `entrees_stock`;
CREATE TABLE IF NOT EXISTS `entrees_stock` (
  `id_entree` int NOT NULL AUTO_INCREMENT,
  `id_produit` int NOT NULL,
  `quantite_entree` int NOT NULL,
  `date_entree` datetime NOT NULL,
  `fournisseur` varchar(100) DEFAULT NULL,
  `saisi_par` varchar(50) NOT NULL,
  PRIMARY KEY (`id_entree`),
  KEY `id_produit` (`id_produit`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `entrees_stock`
--

INSERT INTO `entrees_stock` (`id_entree`, `id_produit`, `quantite_entree`, `date_entree`, `fournisseur`, `saisi_par`) VALUES
(4, 1, 50, '2025-08-18 20:09:21', 'KOMD', 'OKA DECONTI'),
(5, 3, 30, '2025-08-18 21:28:05', 'EMMANUEL', 'OKA DECONTI'),
(6, 1, 50, '2025-08-18 21:28:30', 'TEST', 'OKA DECONTI');

-- --------------------------------------------------------

--
-- Structure de la table `ligne_commande`
--

DROP TABLE IF EXISTS `ligne_commande`;
CREATE TABLE IF NOT EXISTS `ligne_commande` (
  `id_ligne` int NOT NULL AUTO_INCREMENT,
  `id_commande` int NOT NULL,
  `id_produit` int NOT NULL,
  `quantite` int NOT NULL,
  `prix_vente` decimal(10,0) NOT NULL,
  PRIMARY KEY (`id_ligne`),
  KEY `id_commande` (`id_commande`),
  KEY `id_produit` (`id_produit`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `ligne_commande`
--

INSERT INTO `ligne_commande` (`id_ligne`, `id_commande`, `id_produit`, `quantite`, `prix_vente`) VALUES
(12, 9, 3, 10, 150000),
(11, 9, 1, 40, 50000),
(10, 8, 3, 10, 150000),
(9, 8, 1, 10, 50000),
(13, 10, 1, 1, 50000),
(14, 10, 3, 1, 150000);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

DROP TABLE IF EXISTS `produit`;
CREATE TABLE IF NOT EXISTS `produit` (
  `id_produit` int NOT NULL AUTO_INCREMENT,
  `nom_produit` varchar(100) NOT NULL,
  `prix_unitaire` decimal(10,0) NOT NULL,
  `stock` int DEFAULT '0',
  `stock_min` int DEFAULT '0',
  `description` text,
  `etat` varchar(50) NOT NULL,
  PRIMARY KEY (`id_produit`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id_produit`, `nom_produit`, `prix_unitaire`, `stock`, `stock_min`, `description`, `etat`) VALUES
(1, 'Produit 1', 50000, 99, 10, 'Produit 1', 'Actif'),
(3, 'Produit 2', 150000, 79, 20, 'Produit 2', 'Actif');

-- --------------------------------------------------------

--
-- Structure de la table `sorties_stock`
--

DROP TABLE IF EXISTS `sorties_stock`;
CREATE TABLE IF NOT EXISTS `sorties_stock` (
  `id_sortie` int NOT NULL AUTO_INCREMENT,
  `id_produit` int NOT NULL,
  `quantite_sortie` int NOT NULL,
  `date_sortie` datetime NOT NULL,
  `raison` varchar(100) NOT NULL,
  PRIMARY KEY (`id_sortie`),
  KEY `id_produit` (`id_produit`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `sorties_stock`
--

INSERT INTO `sorties_stock` (`id_sortie`, `id_produit`, `quantite_sortie`, `date_sortie`, `raison`) VALUES
(4, 3, 10, '2025-08-19 00:32:23', 'Vente commande #8'),
(3, 1, 10, '2025-08-19 00:32:23', 'Vente commande #8'),
(5, 1, 40, '2025-08-19 13:50:50', 'Vente commande #9'),
(6, 3, 10, '2025-08-19 13:50:50', 'Vente commande #9'),
(7, 1, 1, '2025-08-19 14:40:41', 'Vente commande #10'),
(8, 3, 1, '2025-08-19 14:40:41', 'Vente commande #10');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `login` varchar(20) DEFAULT NULL,
  `mdp` varchar(20) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `etat` varchar(20) NOT NULL,
  PRIMARY KEY (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `numero`, `login`, `mdp`, `role`, `etat`) VALUES
(1, 'KONE MOUSSA', '0554341693', '1', '1', 'Gestionnaire', 'Actif'),
(2, 'OKA DECONTI', '0777800078', '2', '2', 'Employe', 'Actif');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
