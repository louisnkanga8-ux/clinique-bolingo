-- Après 05-personnel.sql. Ne change ni les mots de passe ni les affectations existantes.
SET NAMES utf8mb4;
-- Revision augmente à chaque modification du compte et ferme ses anciennes sessions.
-- Doit_Changer vaut 1 quand le mot de passe est temporaire.
ALTER TABLE personnel
    ADD COLUMN IF NOT EXISTS Revision INT UNSIGNED NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS Doit_Changer TINYINT(1) NOT NULL DEFAULT 0;

-- Une seule fiche pour la clinique. Les horaires concernent l'accueil du lundi au vendredi.
CREATE TABLE IF NOT EXISTS parametres_clinique (
    -- Id vaut toujours 1 : une deuxième fiche est donc impossible.
    Id TINYINT UNSIGNED PRIMARY KEY CHECK (Id = 1),
    Nom VARCHAR(120) NOT NULL,
    Telephone VARCHAR(30) NOT NULL,
    Email VARCHAR(254) NOT NULL,
    Adresse VARCHAR(300) NOT NULL,
    Ouverture TIME NOT NULL,
    Fermeture TIME NOT NULL,
    -- Durée d’une nouvelle consultation, en minutes.
    Duree INT UNSIGNED NOT NULL,
    Alerte_Attente TINYINT(1) NOT NULL DEFAULT 1,
    Revision INT UNSIGNED NOT NULL DEFAULT 1,
    CHECK (Ouverture < Fermeture AND Duree > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Reprendre les coordonnées de la page Contact et la durée utilisée avant cette migration.
INSERT INTO parametres_clinique (Id, Nom, Telephone, Email, Adresse, Ouverture, Fermeture, Duree)
SELECT 1, 'Bolingo · Clinique Médicale', '+243 812 345 678', 'info@bolingo.cd',
    CONCAT('123 Avenue de la Santé', CHAR(10), 'Kinshasa, RDC'), '08:00', '18:00',
    (SELECT MIN(Minutes) FROM tranches_horaire WHERE Minutes > 0)
WHERE NOT EXISTS (SELECT 1 FROM parametres_clinique WHERE Id = 1);
