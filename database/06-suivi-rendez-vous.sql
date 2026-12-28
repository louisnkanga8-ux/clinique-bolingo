-- Journal des changements du personnel. Une ligne par notification correspondante.
-- Il indique qui a fait le changement, avec le statut et l’horaire avant et après.
-- À appliquer après les fichiers 02, 04 et 05.
CREATE TABLE IF NOT EXISTS suivi_rendezvous (
    ID_Notification BIGINT UNSIGNED NOT NULL PRIMARY KEY,
    ID_Personnel INT UNSIGNED NOT NULL,
    Ancien_Statut VARCHAR(30) NOT NULL,
    Nouveau_Statut VARCHAR(30) NOT NULL,
    Ancien_Debut DATETIME DEFAULT NULL,
    Nouveau_Debut DATETIME DEFAULT NULL,
    FOREIGN KEY (ID_Notification) REFERENCES notifications_patient (ID_Notification),
    FOREIGN KEY (ID_Personnel) REFERENCES personnel (ID_Personnel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
