-- Structure de la base Bolingo extraite de l’export MariaDB 10.4.32. Aucune ligne de dossier.
--
-- Premier fichier à importer. Il crée les neuf tables de départ, en trois temps :
--   1. les tables et leurs colonnes
--   2. les clés primaires et les index
--   3. les relations entre les tables
-- Les fichiers suivants ajoutent les tables et les réglages du site et de la gestion.
--
-- NOT NULL signifie que la valeur est obligatoire. DEFAULT NULL autorise une case vide.
-- InnoDB est nécessaire pour les relations, les transactions et les verrous.
SET NAMES utf8mb4;

-- 1. LES TABLES

-- Horaires de travail d’un médecin. Une ligne par jour de semaine, répétée entre Valide_Du et Valide_Au.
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

-- Horaires d’ouverture d’une salle, avec le même fonctionnement.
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

-- Absences d’un médecin, du premier jour à Heure_Debut jusqu’au dernier jour à Heure_Fin.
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

-- Fermetures d’une salle, avec le même fonctionnement.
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

-- Médecins de la clinique. Specialite reprend un nom du catalogue créé par 07-specialites.sql.
CREATE TABLE `medecins` (
  `ID_Medecin` varchar(10) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  `Postnom` varchar(50) DEFAULT NULL,
  `Prenom` varchar(50) DEFAULT NULL,
  `Specialite` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dossiers des patients. Le site exige tous les champs, même ceux qui sont facultatifs ici.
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

-- Table centrale : un patient, un médecin, une salle et un horaire.
-- Patient, Medecin et Salle contiennent des identifiants, jamais des noms.
-- Statuts utilisés : En attente, Confirmé, Reporté, Terminé, Annulé.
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

-- Salles de consultation. Equipement est une simple description.
CREATE TABLE `salles` (
  `ID_Salle` varchar(10) NOT NULL,
  `Salle` varchar(100) NOT NULL,
  `Equipement` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Durées de consultation proposées dans les Paramètres de la gestion.
CREATE TABLE `tranches_horaire` (
  `Id` int(11) NOT NULL,
  `Tranche` varchar(50) NOT NULL,
  `Minutes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. LES CLÉS PRIMAIRES ET LES INDEX
-- PRIMARY KEY interdit deux lignes avec le même identifiant. KEY accélère les recherches sur une colonne.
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

-- 3. LES RELATIONS
-- FOREIGN KEY refuse un identifiant qui n’existe pas dans la table liée.
-- Elle empêche aussi de supprimer une fiche encore utilisée par un rendez-vous ou un horaire.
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
