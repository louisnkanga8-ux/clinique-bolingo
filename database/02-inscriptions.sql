-- Appliquer une seule fois après la création ou l’import de la base d’Anna.
CREATE TABLE inscriptions_web (
  Numero INT UNSIGNED NOT NULL AUTO_INCREMENT,
  Cle_Envoi CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  ID_Patient VARCHAR(10) DEFAULT NULL,
  PRIMARY KEY (Numero),
  UNIQUE KEY (Cle_Envoi),
  UNIQUE KEY (ID_Patient),
  FOREIGN KEY (ID_Patient) REFERENCES patients (ID_Patient)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE notifications_patient (
  ID_Notification BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ID_Patient VARCHAR(10) NOT NULL,
  Type_Message VARCHAR(40) NOT NULL,
  Cree_Le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  Lu_Le DATETIME DEFAULT NULL,
  PRIMARY KEY (ID_Notification),
  KEY notifications_par_patient (ID_Patient, Cree_Le, ID_Notification),
  FOREIGN KEY (ID_Patient) REFERENCES patients (ID_Patient)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
