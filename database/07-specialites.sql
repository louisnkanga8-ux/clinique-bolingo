-- Catalogue des spécialités. À exécuter après les médecins, y compris après un import.
-- Ce script peut être rejoué sans modifier les fiches existantes.
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS specialites (
    ID_Specialite INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    PRIMARY KEY (ID_Specialite),
    -- Deux spécialités ne peuvent pas porter le même nom.
    UNIQUE KEY uq_specialites_nom (Nom),
    CONSTRAINT chk_specialites_nom CHECK (CHAR_LENGTH(TRIM(Nom)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Reprendre une seule fois chaque spécialité déjà écrite dans les fiches des médecins.
INSERT INTO specialites (Nom)
SELECT DISTINCT TRIM(m.Specialite)
FROM medecins m
WHERE TRIM(m.Specialite) <> ''
  AND NOT EXISTS (SELECT 1 FROM specialites s WHERE s.Nom = TRIM(m.Specialite))
ORDER BY TRIM(m.Specialite);
