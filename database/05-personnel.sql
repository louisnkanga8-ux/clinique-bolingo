-- Comptes distincts des patients. Aucun mot de passe ou compte par défaut.
-- Le fichier 08 ajoute ensuite les colonnes Revision et Doit_Changer.
CREATE TABLE IF NOT EXISTS personnel (
    ID_Personnel INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Email VARCHAR(254) CHARACTER SET ascii NOT NULL,
    -- Hachage créé par password_hash(). Le mot de passe d’origine n’est jamais enregistré.
    Mot_De_Passe VARCHAR(255) NOT NULL,
    Profil ENUM('administrateur','receptionniste','medecin') NOT NULL,
    ID_Medecin VARCHAR(10) DEFAULT NULL,
    -- Un compte désactivé reste dans la table pour conserver son historique.
    Actif TINYINT(1) NOT NULL DEFAULT 1,
    -- Cinq erreurs de mot de passe bloquent le compte pendant cinq minutes.
    Echecs TINYINT UNSIGNED NOT NULL DEFAULT 0,
    Bloque_Jusqua DATETIME DEFAULT NULL,
    PRIMARY KEY (ID_Personnel),
    UNIQUE KEY (Email),
    UNIQUE KEY (ID_Medecin),
    FOREIGN KEY (ID_Medecin) REFERENCES medecins (ID_Medecin),
    -- Un compte médecin doit être lié à une fiche médecin. Les autres profils ne le sont jamais.
    CHECK ((Profil = 'medecin' AND ID_Medecin IS NOT NULL)
        OR (Profil <> 'medecin' AND ID_Medecin IS NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
