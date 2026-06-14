-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 14 juin 2026 à 20:12
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_commerciale`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

DROP TABLE IF EXISTS `articles`;
CREATE TABLE IF NOT EXISTS `articles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produit_id` int NOT NULL,
  `boutique_id` int NOT NULL,
  `numero_lot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_peremption` date DEFAULT NULL,
  `quantite` int DEFAULT '0',
  `prix_achat_reel` decimal(15,2) DEFAULT '0.00',
  `prix_vente_reel` decimal(15,2) DEFAULT '0.00',
  `emplacement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('disponible','epuise','perime','defectueux') COLLATE utf8mb4_unicode_ci DEFAULT 'disponible',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `boutique_id` (`boutique_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `produit_id`, `boutique_id`, `numero_lot`, `date_peremption`, `quantite`, `prix_achat_reel`, `prix_vente_reel`, `emplacement`, `statut`, `created_at`) VALUES
(1, 1, 1, 'LOT-RIZ-001', '2027-12-31', 50, 12000.00, 13500.00, 'A1', 'disponible', '2026-06-12 10:52:41'),
(2, 2, 1, 'LOT-SUC-001', '2026-12-31', 100, 600.00, 750.00, 'A2', 'disponible', '2026-06-12 10:52:41'),
(3, 3, 1, 'LOT-HUI-001', '2026-10-30', 80, 900.00, 1200.00, 'A3', 'disponible', '2026-06-12 10:52:41'),
(4, 4, 1, 'LOT-SAV-001', '2027-06-30', 200, 200.00, 300.00, 'B1', 'disponible', '2026-06-12 10:52:41'),
(5, 5, 1, 'LOT-DEN-001', '2026-09-30', 150, 700.00, 1000.00, 'B2', 'disponible', '2026-06-12 10:52:41'),
(6, 6, 1, 'LOT-COC-001', '2026-08-31', 300, 400.00, 600.00, 'B3', 'disponible', '2026-06-12 10:52:41'),
(7, 7, 1, 'LOT-FAN-001', '2026-08-31', 300, 400.00, 600.00, 'B4', 'disponible', '2026-06-12 10:52:41'),
(8, 8, 1, 'LOT-EAU-001', '2027-01-31', 500, 300.00, 500.00, 'C1', 'disponible', '2026-06-12 10:52:41'),
(9, 9, 1, 'LOT-CAH-001', '2028-12-31', 100, 250.00, 400.00, 'C2', 'disponible', '2026-06-12 10:52:41'),
(10, 10, 1, 'LOT-STY-001', '2028-12-31', 500, 50.00, 100.00, 'C3', 'disponible', '2026-06-12 10:52:41'),
(11, 11, 1, 'LOT-FAR-001', '2027-12-31', 70, 3000.00, 3500.00, 'D1', 'disponible', '2026-06-12 10:52:41'),
(12, 12, 1, 'LOT-LAI-001', '2026-11-30', 60, 4500.00, 5200.00, 'D2', 'disponible', '2026-06-12 10:52:41'),
(13, 13, 1, 'LOT-TOM-001', '2026-10-31', 90, 300.00, 500.00, 'D3', 'disponible', '2026-06-12 10:52:41');

-- --------------------------------------------------------

--
-- Structure de la table `bons_livraison`
--

DROP TABLE IF EXISTS `bons_livraison`;
CREATE TABLE IF NOT EXISTS `bons_livraison` (
  `id` int NOT NULL AUTO_INCREMENT,
  `commande_id` int NOT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_livraison` date DEFAULT NULL,
  `livreur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('en_preparation','livre','annule') COLLATE utf8mb4_unicode_ci DEFAULT 'en_preparation',
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `commande_id` (`commande_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `boutiques`
--

DROP TABLE IF EXISTS `boutiques`;
CREATE TABLE IF NOT EXISTS `boutiques` (
  `id` int NOT NULL AUTO_INCREMENT,
  `entreprise_id` int NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `entreprise_id` (`entreprise_id`),
  KEY `responsable_id` (`responsable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `boutiques`
--

INSERT INTO `boutiques` (`id`, `entreprise_id`, `nom`, `adresse`, `telephone`, `responsable_id`) VALUES
(1, 1, 'Boutique Centrale', 'Bouaké Centre', '0700000000', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `caisses`
--

DROP TABLE IF EXISTS `caisses`;
CREATE TABLE IF NOT EXISTS `caisses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `boutique_id` int NOT NULL,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `solde_initial` decimal(15,2) DEFAULT '0.00',
  `solde_actuel` decimal(15,2) DEFAULT '0.00',
  `statut` enum('ouverte','fermee') COLLATE utf8mb4_unicode_ci DEFAULT 'fermee',
  PRIMARY KEY (`id`),
  KEY `boutique_id` (`boutique_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_commande` date NOT NULL,
  `date_livraison` date DEFAULT NULL,
  `total_ht` decimal(15,2) DEFAULT '0.00',
  `total_ttc` decimal(15,2) DEFAULT '0.00',
  `statut` enum('en_attente','confirmee','livree','annulee') COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `entreprise_id` int NOT NULL,
  `type` enum('client','fournisseur','les_deux') COLLATE utf8mb4_unicode_ci DEFAULT 'client',
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entreprise` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pays` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plafond_credit` decimal(15,2) DEFAULT '0.00',
  `statut` enum('actif','bloque') COLLATE utf8mb4_unicode_ci DEFAULT 'actif',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `entreprise_id` (`entreprise_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `entreprise_id`, `type`, `nom`, `prenom`, `entreprise`, `email`, `telephone`, `adresse`, `ville`, `pays`, `plafond_credit`, `statut`, `notes`, `created_at`) VALUES
(1, 1, 'client', 'Kouassi', 'Jean', 'Entreprise KJ', 'jean@gmail.com', '0707070701', 'Bouaké Commerce', 'Bouaké', 'Côte d\'Ivoire', 0.00, 'actif', NULL, '2026-06-12 15:29:07'),
(2, 1, 'client', 'Konan', 'Paul', 'Konan Services', 'paul@gmail.com', '0707070702', 'Air France', 'Bouaké', 'Côte d\'Ivoire', 0.00, 'actif', NULL, '2026-06-12 15:29:07'),
(3, 1, 'client', 'Traoré', 'Fatou', 'Fatou Distribution', 'fatou@gmail.com', '0707070703', 'Kennedy', 'Bouaké', 'Côte d\'Ivoire', 0.00, 'actif', NULL, '2026-06-12 15:29:07'),
(4, 1, 'client', 'Yao', 'Brice', 'Yao Market', 'brice@gmail.com', '0707070704', 'Nimbo', 'Bouaké', 'Côte d\'Ivoire', 0.00, 'actif', NULL, '2026-06-12 15:29:07'),
(5, 1, 'client', 'Bamba', 'Mariam', 'Mariam Store', 'mariam@gmail.com', '0707070705', 'Dar Es Salam', 'Bouaké', 'Côte d\'Ivoire', 0.00, 'actif', NULL, '2026-06-12 15:29:07');

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

DROP TABLE IF EXISTS `devis`;
CREATE TABLE IF NOT EXISTS `devis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_devis` date NOT NULL,
  `date_expiration` date DEFAULT NULL,
  `total_ht` decimal(15,2) DEFAULT '0.00',
  `total_ttc` decimal(15,2) DEFAULT '0.00',
  `statut` enum('brouillon','envoye','accepte','refuse','expire') COLLATE utf8mb4_unicode_ci DEFAULT 'brouillon',
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `entreprises`
--

DROP TABLE IF EXISTS `entreprises`;
CREATE TABLE IF NOT EXISTS `entreprises` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pays` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rccm` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registre_commerce` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `devise` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'FCFA',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

DROP TABLE IF EXISTS `factures`;
CREATE TABLE IF NOT EXISTS `factures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `commande_id` int DEFAULT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_facture` date NOT NULL,
  `total_ht` decimal(15,2) DEFAULT '0.00',
  `total_taxe` decimal(15,2) DEFAULT '0.00',
  `total_ttc` decimal(15,2) DEFAULT '0.00',
  `montant_paye` decimal(15,2) DEFAULT '0.00',
  `reste_a_payer` decimal(15,2) DEFAULT '0.00',
  `statut` enum('brouillon','validee','partiellement_payee','payee','annulee') COLLATE utf8mb4_unicode_ci DEFAULT 'brouillon',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  UNIQUE KEY `numero_2` (`numero`),
  KEY `client_id` (`client_id`),
  KEY `commande_id` (`commande_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `factures`
--

INSERT INTO `factures` (`id`, `client_id`, `commande_id`, `numero`, `date_facture`, `total_ht`, `total_taxe`, `total_ttc`, `montant_paye`, `reste_a_payer`, `statut`, `created_at`) VALUES
(1, 1, NULL, 'FAC-2026001', '2026-06-12', 27000.00, 0.00, 27000.00, 10000.00, 17000.00, 'partiellement_payee', '2026-06-12 15:29:32'),
(2, 2, NULL, 'FAC-2026002', '2026-06-12', 54000.00, 0.00, 54000.00, 54000.00, 0.00, 'payee', '2026-06-12 15:32:22'),
(3, 3, NULL, 'FAC-2026003', '2026-06-12', 15000.00, 0.00, 15000.00, 0.00, 15000.00, 'validee', '2026-06-12 15:32:22');

-- --------------------------------------------------------

--
-- Structure de la table `journal_audit`
--

DROP TABLE IF EXISTS `journal_audit`;
CREATE TABLE IF NOT EXISTS `journal_audit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_cible` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cible_id` int DEFAULT NULL,
  `ancienne_valeur` text COLLATE utf8mb4_unicode_ci,
  `nouvelle_valeur` text COLLATE utf8mb4_unicode_ci,
  `adresse_ip` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `journal_connexions`
--

DROP TABLE IF EXISTS `journal_connexions`;
CREATE TABLE IF NOT EXISTS `journal_connexions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `adresse_ip` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appareil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `navigateur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_connexion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_facture`
--

DROP TABLE IF EXISTS `ligne_facture`;
CREATE TABLE IF NOT EXISTS `ligne_facture` (
  `id` int NOT NULL AUTO_INCREMENT,
  `facture_id` int NOT NULL,
  `article_id` int NOT NULL,
  `quantite` int NOT NULL,
  `prix_unitaire` decimal(15,2) NOT NULL,
  `remise` decimal(15,2) DEFAULT '0.00',
  `taxe` decimal(15,2) DEFAULT '0.00',
  `total` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `facture_id` (`facture_id`),
  KEY `article_id` (`article_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ligne_facture`
--

INSERT INTO `ligne_facture` (`id`, `facture_id`, `article_id`, `quantite`, `prix_unitaire`, `remise`, `taxe`, `total`) VALUES
(1, 1, 1, 2, 13500.00, 0.00, 0.00, 27000.00),
(2, 2, 3, 20, 1200.00, 0.00, 0.00, 24000.00),
(3, 2, 2, 40, 750.00, 0.00, 0.00, 30000.00),
(4, 3, 10, 150, 100.00, 0.00, 0.00, 15000.00);

-- --------------------------------------------------------

--
-- Structure de la table `mouvements_financiers`
--

DROP TABLE IF EXISTS `mouvements_financiers`;
CREATE TABLE IF NOT EXISTS `mouvements_financiers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `caisse_id` int NOT NULL,
  `type` enum('vente','depense','retrait','depot','salaire') COLLATE utf8mb4_unicode_ci NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `utilisateur_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `caisse_id` (`caisse_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `mouvements_stock`
--

DROP TABLE IF EXISTS `mouvements_stock`;
CREATE TABLE IF NOT EXISTS `mouvements_stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `article_id` int NOT NULL,
  `type` enum('achat','vente','retour','perte','transfert','casse','peremption') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` int NOT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utilisateur_id` int DEFAULT NULL,
  `date_mouvement` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `article_id` (`article_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `priorite` enum('faible','moyenne','haute') COLLATE utf8mb4_unicode_ci DEFAULT 'moyenne',
  `lu` tinyint(1) DEFAULT '0',
  `date_expiration` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

DROP TABLE IF EXISTS `paiements`;
CREATE TABLE IF NOT EXISTS `paiements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `facture_id` int NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `mode_paiement` enum('especes','mobile_money','virement','carte') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_transaction` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_paiement` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `utilisateur_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facture_id` (`facture_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paiements`
--

INSERT INTO `paiements` (`id`, `facture_id`, `montant`, `mode_paiement`, `reference_transaction`, `date_paiement`, `utilisateur_id`) VALUES
(1, 1, 10000.00, 'mobile_money', NULL, '2026-06-12 15:32:58', NULL),
(2, 2, 54000.00, 'especes', NULL, '2026-06-12 15:32:58', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categorie_id` int DEFAULT NULL,
  `taxe_id` int DEFAULT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `prix_achat` decimal(15,2) DEFAULT '0.00',
  `prix_vente_detail` decimal(15,2) DEFAULT '0.00',
  `prix_vente_gros` decimal(15,2) DEFAULT '0.00',
  `unite` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_minimal` int DEFAULT '0',
  `code_barre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`),
  KEY `categorie_id` (`categorie_id`),
  KEY `taxe_id` (`taxe_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `categorie_id`, `taxe_id`, `nom`, `reference`, `description`, `prix_achat`, `prix_vente_detail`, `prix_vente_gros`, `unite`, `stock_minimal`, `code_barre`, `actif`, `created_at`) VALUES
(1, 1, 1, 'Riz 25kg', 'RIZ25KG', 'Sac de riz importé 25kg', 12000.00, 13500.00, 13000.00, 'sac', 10, '100000000001', 1, '2026-06-12 10:07:27'),
(2, 1, 1, 'Sucre 1kg', 'SUC1KG', 'Sucre blanc raffiné 1kg', 600.00, 750.00, 700.00, 'kg', 20, '100000000002', 1, '2026-06-12 10:07:27'),
(3, 1, 1, 'Huile 1L', 'HUILE1L', 'Huile végétale 1 litre', 900.00, 1200.00, 1100.00, 'bouteille', 15, '100000000003', 1, '2026-06-12 10:07:27'),
(4, 2, 1, 'Savon Marseille', 'SAVMAR', 'Savon pour lessive', 200.00, 300.00, 250.00, 'unité', 30, '100000000004', 1, '2026-06-12 10:07:27'),
(5, 2, 1, 'Dentifrice Colgate', 'DENTCOL', 'Dentifrice 100ml', 700.00, 1000.00, 900.00, 'tube', 25, '100000000005', 1, '2026-06-12 10:07:27'),
(6, 3, 1, 'Coca Cola 50cl', 'COCA50', 'Boisson gazeuse 50cl', 400.00, 600.00, 550.00, 'bouteille', 50, '100000000006', 1, '2026-06-12 10:07:27'),
(7, 3, 1, 'Fanta 50cl', 'FANTA50', 'Boisson orange 50cl', 400.00, 600.00, 550.00, 'bouteille', 50, '100000000007', 1, '2026-06-12 10:07:27'),
(8, 3, 1, 'Eau Minerale 1.5L', 'EAU15L', 'Eau potable 1.5L', 300.00, 500.00, 450.00, 'bouteille', 60, '100000000008', 1, '2026-06-12 10:07:27'),
(9, 4, 1, 'Cahier 100 pages', 'CAH100', 'Cahier scolaire 100 pages', 250.00, 400.00, 350.00, 'unité', 40, '100000000009', 1, '2026-06-12 10:07:27'),
(10, 4, 1, 'Stylo BIC', 'STYBIC', 'Stylo bleu standard', 50.00, 100.00, 80.00, 'unité', 100, '100000000010', 1, '2026-06-12 10:07:27'),
(11, 5, 1, 'Farine 5kg', 'FAR5KG', 'Farine de blé 5kg', 3000.00, 3500.00, 3200.00, 'sac', 15, '100000000011', 1, '2026-06-12 10:07:27'),
(12, 5, 1, 'Lait en poudre 1kg', 'LAIT1KG', 'Lait en poudre', 4500.00, 5200.00, 5000.00, 'boite', 10, '100000000012', 1, '2026-06-12 10:07:27');

-- --------------------------------------------------------

--
-- Structure de la table `produit_images`
--

DROP TABLE IF EXISTS `produit_images`;
CREATE TABLE IF NOT EXISTS `produit_images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produit_id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordre_affichage` int DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_id` int NOT NULL,
  `permission_id` int NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `taxes`
--

DROP TABLE IF EXISTS `taxes`;
CREATE TABLE IF NOT EXISTS `taxes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taux` decimal(5,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `transferts_stock`
--

DROP TABLE IF EXISTS `transferts_stock`;
CREATE TABLE IF NOT EXISTS `transferts_stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `boutique_source_id` int NOT NULL,
  `boutique_destination_id` int NOT NULL,
  `date_transfert` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en_attente','valide','annule') COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  PRIMARY KEY (`id`),
  KEY `boutique_source_id` (`boutique_source_id`),
  KEY `boutique_destination_id` (`boutique_destination_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `entreprise_id` int NOT NULL,
  `role_id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('actif','inactif') COLLATE utf8mb4_unicode_ci DEFAULT 'actif',
  `dernier_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `entreprise_id` (`entreprise_id`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `entreprise_id`, `role_id`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `photo`, `statut`, `dernier_login`, `created_at`) VALUES
(1, 1, 1, 'Admin', 'Principal', 'admin@admin.com', NULL, '$2y$10$4dmyVEKxq3mwyU33.R0uF.jn6Z3GTcTC.j54F/RNhNPFqhgtX/Qxu', NULL, 'actif', NULL, '2026-06-12 09:34:03');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
