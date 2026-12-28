-- À appliquer après 01-schema.sql et 02-inscriptions.sql. Aucun dossier à importer.
SET NAMES utf8mb4;

-- L'écriture sur une même journée attend la fin de la transaction précédente.
-- Voir verrouillerJour() dans backend/reservation.php. La table contient une ligne par jour réservé.
CREATE TABLE IF NOT EXISTS verrous_planning (
  Jour DATE NOT NULL PRIMARY KEY
) ENGINE=InnoDB;

-- Une ligne par demande faite sur le site. Numero sert à fabriquer la référence, par exemple WEB0000012.
-- Cle_Envoi évite un second rendez-vous si le patient envoie deux fois la même demande.
CREATE TABLE IF NOT EXISTS reservations_web (
  Numero INT UNSIGNED NOT NULL AUTO_INCREMENT,
  Cle_Envoi CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  ID_RDV VARCHAR(10) DEFAULT NULL,
  PRIMARY KEY (Numero),
  UNIQUE KEY (Cle_Envoi),
  UNIQUE KEY (ID_RDV),
  FOREIGN KEY (ID_RDV) REFERENCES rendezvous (ID_RDV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Les notifications d'inscription restent valides avec ID_RDV à NULL.
ALTER TABLE notifications_patient ADD COLUMN IF NOT EXISTS ID_RDV VARCHAR(10) DEFAULT NULL,
  ADD INDEX IF NOT EXISTS notifications_rdv (ID_RDV);
