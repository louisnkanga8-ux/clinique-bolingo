-- Utiliser uniquement sur une base locale de démonstration, après le script 08.
-- La connexion par ID est limitée au poste local. Un seul compteur suffit par base.
-- Echeance est la fin de la période de comptage, puis celle de la pause après cinq échecs.
-- Voir verifierIdLocal() dans backend/connexion-patient.php.
CREATE TABLE IF NOT EXISTS limite_connexion_patient (
    Poste TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    Echecs TINYINT UNSIGNED NOT NULL DEFAULT 0,
    Echeance DATETIME NULL,
    CONSTRAINT poste_unique CHECK (Poste = 1)
) ENGINE=InnoDB;

-- Rejouer cette migration conserve une éventuelle pause en cours.
INSERT INTO limite_connexion_patient (Poste) VALUES (1)
    ON DUPLICATE KEY UPDATE Poste = 1;
