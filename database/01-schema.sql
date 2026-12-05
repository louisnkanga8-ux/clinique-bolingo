-- Structure de la base Bolingo extraite de l’export MariaDB 10.4.32. Aucune ligne de dossier.
SET NAMES utf8mb4;

CREATE TABLE `disponibilites_medecins` (
  `ID_Disponibilite_Medecin` varchar(10) NOT NULL,
  `ID_Medecin` varchar(10) NOT NULL,
  `Jour_Semaine` varchar(15) NOT NULL,
  `Heure_Debut` time NOT NULL,
  `Heure_Fin` time NOT NULL,
  `Valide_Du` date NOT NULL,
  `Valide_Au` date NOT NULL,
  `Statut` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `disponibilites_salles` (
  `ID_Disponibilite_Salle` varchar(10) NOT NULL,
  `ID_Salle` varchar(10) NOT NULL,
  `Jour_Semaine` varchar(15) NOT NULL,
  `Heure_Debut` time NOT NULL,
  `Heure_Fin` time NOT NULL,
  `Valide_Du` date NOT NULL,
  `Valide_Au` date NOT NULL,
  `Statut` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `indisponibilites_medecins` (
  `ID_Indisponibilite_Medecin` varchar(10) NOT NULL,
  `ID_Medecin` varchar(10) NOT NULL,
  `Date_Debut` date NOT NULL,
  `Date_Fin` date NOT NULL,
  `Heure_Debut` time NOT NULL,
  `Heure_Fin` time NOT NULL,
  `Motif` varchar(150) DEFAULT NULL,
  `Statut` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `indisponibilites_salles` (
  `ID_Indisponibilite_Salle` varchar(10) NOT NULL,
  `ID_Salle` varchar(10) NOT NULL,
  `Date_Debut` date NOT NULL,
  `Date_Fin` date NOT NULL,
  `Heure_Debut` time NOT NULL,
  `Heure_Fin` time NOT NULL,
  `Motif` varchar(150) DEFAULT NULL,
  `Statut` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `medecins` (
  `ID_Medecin` varchar(10) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  `Postnom` varchar(50) DEFAULT NULL,
  `Prenom` varchar(50) DEFAULT NULL,
  `Specialite` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `patients` (
  `ID_Patient` varchar(10) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  `Postnom` varchar(50) DEFAULT NULL,
  `Prenom` varchar(50) DEFAULT NULL,
  `Sexe` enum('M','F') NOT NULL,
  `Province` varchar(50) DEFAULT NULL,
  `Ville` varchar(50) DEFAULT NULL,
  `Commune` varchar(50) DEFAULT NULL,
  `Telephone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rendezvous` (
  `ID_RDV` varchar(10) NOT NULL,
  `Patient` varchar(10) NOT NULL,
  `Medecin` varchar(10) NOT NULL,
  `Salle` varchar(10) NOT NULL,
  `Date` date NOT NULL,
  `Statut` varchar(30) NOT NULL,
  `Heure_Debut` time DEFAULT NULL,
  `Tranche_Horaire` varchar(50) DEFAULT NULL,
  `Heure_Fin` time DEFAULT NULL,
  `Duree_Minutes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `salles` (
  `ID_Salle` varchar(10) NOT NULL,
  `Salle` varchar(100) NOT NULL,
  `Equipement` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tranches_horaire` (
  `Id` int(11) NOT NULL,
  `Tranche` varchar(50) NOT NULL,
  `Minutes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `disponibilites_medecins`
  ADD PRIMARY KEY (`ID_Disponibilite_Medecin`),
  ADD KEY `ID_Medecin` (`ID_Medecin`);

ALTER TABLE `disponibilites_salles`
  ADD PRIMARY KEY (`ID_Disponibilite_Salle`),
  ADD KEY `ID_Salle` (`ID_Salle`);

ALTER TABLE `indisponibilites_medecins`
  ADD PRIMARY KEY (`ID_Indisponibilite_Medecin`),
  ADD KEY `ID_Medecin` (`ID_Medecin`);

ALTER TABLE `indisponibilites_salles`
  ADD PRIMARY KEY (`ID_Indisponibilite_Salle`),
  ADD KEY `ID_Salle` (`ID_Salle`);

ALTER TABLE `medecins`
  ADD PRIMARY KEY (`ID_Medecin`);

ALTER TABLE `patients`
  ADD PRIMARY KEY (`ID_Patient`);

ALTER TABLE `rendezvous`
  ADD PRIMARY KEY (`ID_RDV`),
  ADD KEY `Patient` (`Patient`),
  ADD KEY `Medecin` (`Medecin`),
  ADD KEY `Salle` (`Salle`);

ALTER TABLE `salles`
  ADD PRIMARY KEY (`ID_Salle`);

ALTER TABLE `tranches_horaire`
  ADD PRIMARY KEY (`Id`);

ALTER TABLE `disponibilites_medecins`
  ADD CONSTRAINT `disponibilites_medecins_ibfk_1` FOREIGN KEY (`ID_Medecin`) REFERENCES `medecins` (`ID_Medecin`);

ALTER TABLE `disponibilites_salles`
  ADD CONSTRAINT `disponibilites_salles_ibfk_1` FOREIGN KEY (`ID_Salle`) REFERENCES `salles` (`ID_Salle`);

ALTER TABLE `indisponibilites_medecins`
  ADD CONSTRAINT `indisponibilites_medecins_ibfk_1` FOREIGN KEY (`ID_Medecin`) REFERENCES `medecins` (`ID_Medecin`);

ALTER TABLE `indisponibilites_salles`
  ADD CONSTRAINT `indisponibilites_salles_ibfk_1` FOREIGN KEY (`ID_Salle`) REFERENCES `salles` (`ID_Salle`);

ALTER TABLE `rendezvous`
  ADD CONSTRAINT `rendezvous_ibfk_1` FOREIGN KEY (`Patient`) REFERENCES `patients` (`ID_Patient`),
  ADD CONSTRAINT `rendezvous_ibfk_2` FOREIGN KEY (`Medecin`) REFERENCES `medecins` (`ID_Medecin`),
  ADD CONSTRAINT `rendezvous_ibfk_3` FOREIGN KEY (`Salle`) REFERENCES `salles` (`ID_Salle`);

-- Durées du référentiel, sans données individuelles.
INSERT INTO tranches_horaire (Id, Tranche, Minutes) VALUES
  (1, '1/2 Heure', 30),
  (2, '3/4 Heure', 45),
  (3, '1 Heure', 60),
  (4, '1,5 Heure', 90),
  (5, '2 heures', 120);
