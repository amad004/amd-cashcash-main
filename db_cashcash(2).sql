-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 28 avr. 2026 à 14:12
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `db_cashcash`
--

-- --------------------------------------------------------

--
-- Structure de la table `agence`
--

CREATE TABLE `agence` (
  `NumAgence` int(11) NOT NULL,
  `NomAgence` varchar(100) NOT NULL,
  `AdresseAgence` varchar(255) NOT NULL,
  `TelephoneAgence` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `agence`
--

INSERT INTO `agence` (`NumAgence`, `NomAgence`, `AdresseAgence`, `TelephoneAgence`) VALUES
(1, 'CashCash Paris', '10 Rue de Rivoli, 75001 Paris', '0102030405'),
(2, 'CashCash Lyon', '15 Place Bellecour, 69002 Lyon', '0405060708');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `NumClient` int(11) NOT NULL,
  `RaisonSociale` varchar(150) NOT NULL,
  `Siren` varchar(14) NOT NULL,
  `CodeApe` varchar(5) DEFAULT NULL,
  `Adresse` varchar(255) NOT NULL,
  `TelephoneClient` varchar(20) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `DureeDeplacement` int(11) DEFAULT NULL,
  `DistanceKm` int(11) DEFAULT NULL,
  `NumAgence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`NumClient`, `RaisonSociale`, `Siren`, `CodeApe`, `Adresse`, `TelephoneClient`, `Email`, `DureeDeplacement`, `DistanceKm`, `NumAgence`) VALUES
(1, 'Supermarch├® Casino', '12345678901234', '4711D', '5 Rue du Commerce, Paris', '0145678912', 'contact@casino.fr', 30, 15, 1),
(2, 'Boulangerie Paul', '98765432109876', '1071C', '10 Rue de la R├®publique, Lyon', '0478912345', 'contact@paul-lyon.fr', 15, 5, 2);

-- --------------------------------------------------------

--
-- Structure de la table `contratmaintenance`
--

CREATE TABLE `contratmaintenance` (
  `NumContrat` int(11) NOT NULL,
  `DateSignature` date NOT NULL,
  `DateEcheance` date NOT NULL,
  `RefTypeContrat` int(11) NOT NULL,
  `NumClient` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `controler`
--

CREATE TABLE `controler` (
  `NumIntervent` int(11) NOT NULL,
  `NumSerie` varchar(50) NOT NULL,
  `TempsPasse` int(11) DEFAULT NULL,
  `Commentaire` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employe`
--

CREATE TABLE `employe` (
  `Matricule` int(11) NOT NULL,
  `NomEmploye` varchar(100) NOT NULL,
  `PrenomEmploye` varchar(100) NOT NULL,
  `AdresseEmploye` varchar(255) NOT NULL,
  `DateEmbauche` date NOT NULL,
  `Email` varchar(150) NOT NULL,
  `MotDePasse` varchar(255) NOT NULL,
  `Role` enum('Gestionnaire','Technicien') NOT NULL,
  `NumAgence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employe`
--

INSERT INTO `employe` (`Matricule`, `NomEmploye`, `PrenomEmploye`, `AdresseEmploye`, `DateEmbauche`, `Email`, `MotDePasse`, `Role`, `NumAgence`) VALUES
(1, 'Dupont', 'Jean', '1 Rue de la Paix', '2020-01-15', 'jean.gestionnaire@cashcash.fr', '$2y$10$wTfVIfP6v7VowL3wON.XHe7rVj1w/d6m8C6k6vFjL3wHq2T9DUMtG', 'Gestionnaire', 1),
(2, 'Martin', 'Luc', '12 Avenue des Champs', '2021-03-10', 'luc.technicien@cashcash.fr', '$2y$10$wTfVIfP6v7VowL3wON.XHe7rVj1w/d6m8C6k6vFjL3wHq2T9DUMtG', 'Technicien', 1),
(3, 'Durand', 'Marie', '3 Boulevard Carnot', '2019-11-05', 'marie.technicien@cashcash.fr', '$2y$10$wTfVIfP6v7VowL3wON.XHe7rVj1w/d6m8C6k6vFjL3wHq2T9DUMtG', 'Technicien', 2),
(4, 'CashCash', 'amadou', 'Non renseignée', '2026-03-30', 'amadoun07@gmail.com', '$2y$10$E0pV14jMRXwwYoGPmusy0.h0BeNhOoZCQw/GRm69GfNJLehhnHnKy', 'Technicien', 1);

-- --------------------------------------------------------

--
-- Structure de la table `intervention`
--

CREATE TABLE `intervention` (
  `NumIntervent` int(11) NOT NULL,
  `DateVisite` date NOT NULL,
  `HeureVisite` time NOT NULL,
  `Matricule_Technicien` int(11) NOT NULL,
  `NumClient` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `materiel`
--

CREATE TABLE `materiel` (
  `NumSerie` varchar(50) NOT NULL,
  `DateVente` date NOT NULL,
  `DateInstallation` date DEFAULT NULL,
  `PrixVente` decimal(10,2) NOT NULL,
  `Emplacement` varchar(100) DEFAULT NULL,
  `ReferenceInterne` varchar(50) NOT NULL,
  `NumClient` int(11) NOT NULL,
  `NumContrat` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `materiel`
--

INSERT INTO `materiel` (`NumSerie`, `DateVente`, `DateInstallation`, `PrixVente`, `Emplacement`, `ReferenceInterne`, `NumClient`, `NumContrat`) VALUES
('SN-001X', '2022-01-10', '2022-01-12', 35.00, 'Caisse Centrale 1', 'A506', 1, NULL),
('SN-002Y', '2023-05-15', '2023-05-16', 500.00, 'Rayon Boulangerie', 'TPV-100', 2, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `technicien`
--

CREATE TABLE `technicien` (
  `Matricule` int(11) NOT NULL,
  `TelephoneMobile` varchar(20) NOT NULL,
  `Qualification` varchar(100) NOT NULL,
  `DateObtention` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `technicien`
--

INSERT INTO `technicien` (`Matricule`, `TelephoneMobile`, `Qualification`, `DateObtention`) VALUES
(2, '0612345678', 'Expert R├®seau', '2018-06-20'),
(3, '0698765432', 'Technicien TPV', '2017-09-15');

-- --------------------------------------------------------

--
-- Structure de la table `typecontrat`
--

CREATE TABLE `typecontrat` (
  `RefTypeContrat` int(11) NOT NULL,
  `DelaiIntervention` int(11) DEFAULT NULL,
  `TauxApplicable` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `typemateriel`
--

CREATE TABLE `typemateriel` (
  `ReferenceInterne` varchar(50) NOT NULL,
  `LibelleTypeMateriel` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `typemateriel`
--

INSERT INTO `typemateriel` (`ReferenceInterne`, `LibelleTypeMateriel`) VALUES
('A506', 'Souris sans fil Logitech S'),
('SC-200', 'Scanner Optique Datalogic'),
('TPV-100', 'Caisse enregistreuse autonome');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `agence`
--
ALTER TABLE `agence`
  ADD PRIMARY KEY (`NumAgence`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`NumClient`),
  ADD UNIQUE KEY `Siren` (`Siren`),
  ADD KEY `NumAgence` (`NumAgence`);

--
-- Index pour la table `contratmaintenance`
--
ALTER TABLE `contratmaintenance`
  ADD PRIMARY KEY (`NumContrat`),
  ADD KEY `RefTypeContrat` (`RefTypeContrat`),
  ADD KEY `NumClient` (`NumClient`);

--
-- Index pour la table `controler`
--
ALTER TABLE `controler`
  ADD PRIMARY KEY (`NumIntervent`,`NumSerie`),
  ADD KEY `NumSerie` (`NumSerie`);

--
-- Index pour la table `employe`
--
ALTER TABLE `employe`
  ADD PRIMARY KEY (`Matricule`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `NumAgence` (`NumAgence`);

--
-- Index pour la table `intervention`
--
ALTER TABLE `intervention`
  ADD PRIMARY KEY (`NumIntervent`),
  ADD KEY `Matricule_Technicien` (`Matricule_Technicien`),
  ADD KEY `NumClient` (`NumClient`);

--
-- Index pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD PRIMARY KEY (`NumSerie`),
  ADD KEY `ReferenceInterne` (`ReferenceInterne`),
  ADD KEY `NumClient` (`NumClient`),
  ADD KEY `NumContrat` (`NumContrat`);

--
-- Index pour la table `technicien`
--
ALTER TABLE `technicien`
  ADD PRIMARY KEY (`Matricule`);

--
-- Index pour la table `typecontrat`
--
ALTER TABLE `typecontrat`
  ADD PRIMARY KEY (`RefTypeContrat`);

--
-- Index pour la table `typemateriel`
--
ALTER TABLE `typemateriel`
  ADD PRIMARY KEY (`ReferenceInterne`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `agence`
--
ALTER TABLE `agence`
  MODIFY `NumAgence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `NumClient` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `contratmaintenance`
--
ALTER TABLE `contratmaintenance`
  MODIFY `NumContrat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `employe`
--
ALTER TABLE `employe`
  MODIFY `Matricule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `intervention`
--
ALTER TABLE `intervention`
  MODIFY `NumIntervent` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `typecontrat`
--
ALTER TABLE `typecontrat`
  MODIFY `RefTypeContrat` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `client_ibfk_1` FOREIGN KEY (`NumAgence`) REFERENCES `agence` (`NumAgence`);

--
-- Contraintes pour la table `contratmaintenance`
--
ALTER TABLE `contratmaintenance`
  ADD CONSTRAINT `contratmaintenance_ibfk_1` FOREIGN KEY (`RefTypeContrat`) REFERENCES `typecontrat` (`RefTypeContrat`),
  ADD CONSTRAINT `contratmaintenance_ibfk_2` FOREIGN KEY (`NumClient`) REFERENCES `client` (`NumClient`);

--
-- Contraintes pour la table `controler`
--
ALTER TABLE `controler`
  ADD CONSTRAINT `controler_ibfk_1` FOREIGN KEY (`NumIntervent`) REFERENCES `intervention` (`NumIntervent`) ON DELETE CASCADE,
  ADD CONSTRAINT `controler_ibfk_2` FOREIGN KEY (`NumSerie`) REFERENCES `materiel` (`NumSerie`) ON DELETE CASCADE;

--
-- Contraintes pour la table `employe`
--
ALTER TABLE `employe`
  ADD CONSTRAINT `employe_ibfk_1` FOREIGN KEY (`NumAgence`) REFERENCES `agence` (`NumAgence`);

--
-- Contraintes pour la table `intervention`
--
ALTER TABLE `intervention`
  ADD CONSTRAINT `intervention_ibfk_1` FOREIGN KEY (`Matricule_Technicien`) REFERENCES `technicien` (`Matricule`),
  ADD CONSTRAINT `intervention_ibfk_2` FOREIGN KEY (`NumClient`) REFERENCES `client` (`NumClient`);

--
-- Contraintes pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD CONSTRAINT `materiel_ibfk_1` FOREIGN KEY (`ReferenceInterne`) REFERENCES `typemateriel` (`ReferenceInterne`),
  ADD CONSTRAINT `materiel_ibfk_2` FOREIGN KEY (`NumClient`) REFERENCES `client` (`NumClient`),
  ADD CONSTRAINT `materiel_ibfk_3` FOREIGN KEY (`NumContrat`) REFERENCES `contratmaintenance` (`NumContrat`) ON DELETE SET NULL;

--
-- Contraintes pour la table `technicien`
--
ALTER TABLE `technicien`
  ADD CONSTRAINT `technicien_ibfk_1` FOREIGN KEY (`Matricule`) REFERENCES `employe` (`Matricule`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
