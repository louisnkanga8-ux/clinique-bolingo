-- Facultatif, uniquement sur une base de développement sans planning.
-- Ces profils correspondent aux illustrations du site. Aucun dossier patient.
SET NAMES utf8mb4;
START TRANSACTION;
-- @vide vaut 1 si les trois tables sont vides. Sinon, chaque ajout ci-dessous est ignoré.
SET @vide = NOT EXISTS (SELECT 1 FROM medecins)
        AND NOT EXISTS (SELECT 1 FROM salles)
        AND NOT EXISTS (SELECT 1 FROM rendezvous);

-- Huit médecins fictifs, un par spécialité.
INSERT INTO medecins (ID_Medecin, Prenom, Nom, Specialite)
SELECT * FROM (
    SELECT 'DEMO01' AS id, 'Jean' AS prenom, 'Mputu' AS nom, 'Médecine générale' AS specialite
    UNION ALL SELECT 'DEMO02', 'Nadia', 'Kiala', 'Cardiologie'
    UNION ALL SELECT 'DEMO03', 'Alain', 'Tshiama', 'Orthopédie'
    UNION ALL SELECT 'DEMO04', 'Emily', 'Roberts', 'Pédiatrie'
    UNION ALL SELECT 'DEMO05', 'Sarah', 'Kabasele', 'Gynécologie'
    UNION ALL SELECT 'DEMO06', 'Patrick', 'Lumbu', 'Ophtalmologie'
    UNION ALL SELECT 'DEMO07', 'Chantal', 'Moke', 'Dermatologie'
    UNION ALL SELECT 'DEMO08', 'Fabrice', 'Kalonji', 'Analyses et laboratoire'
) AS profils WHERE @vide;

INSERT INTO salles (ID_Salle, Salle)
SELECT 'DEMOA', 'Consultation A' WHERE @vide
UNION ALL SELECT 'DEMOB', 'Consultation B' WHERE @vide;

-- Table provisoire des jours ouvrés. CROSS JOIN crée ensuite une ligne par médecin et par jour.
CREATE TEMPORARY TABLE jours_demo (n INT, jour VARCHAR(15));
INSERT INTO jours_demo VALUES (1,'Lundi'), (2,'Mardi'), (3,'Mercredi'), (4,'Jeudi'), (5,'Vendredi');
-- Horaires valables un an à partir d’aujourd’hui, à l’heure de Kinshasa (UTC + 1).
SET @debut = DATE(UTC_TIMESTAMP() + INTERVAL 1 HOUR);
SET @fin = @debut + INTERVAL 1 YEAR;

INSERT INTO disponibilites_medecins
    (ID_Disponibilite_Medecin, ID_Medecin, Jour_Semaine, Heure_Debut, Heure_Fin, Valide_Du, Valide_Au, Statut)
SELECT CONCAT(ID_Medecin, n), ID_Medecin, jour,
    IF(ID_Medecin IN ('DEMO04','DEMO06'), '13:00', '08:00'),
    IF(ID_Medecin IN ('DEMO02','DEMO08'), '12:00', '17:00'), @debut, @fin, 'Actif'
FROM medecins CROSS JOIN jours_demo WHERE @vide;

INSERT INTO disponibilites_salles
    (ID_Disponibilite_Salle, ID_Salle, Jour_Semaine, Heure_Debut, Heure_Fin, Valide_Du, Valide_Au, Statut)
SELECT CONCAT(ID_Salle, n), ID_Salle, jour, '08:00', '16:30', @debut, @fin, 'Ouverte'
FROM salles CROSS JOIN jours_demo WHERE @vide;
DROP TEMPORARY TABLE jours_demo;

-- Le prochain lundi, une absence puis la fermeture des deux salles.
SET @lundi = @debut + INTERVAL (7 - WEEKDAY(@debut)) DAY;
INSERT INTO indisponibilites_medecins
    (ID_Indisponibilite_Medecin, ID_Medecin, Date_Debut, Date_Fin, Heure_Debut, Heure_Fin, Statut)
SELECT 'ABS01', 'DEMO01', @lundi, @lundi, '09:00', '10:00', 'Validée' WHERE @vide;
INSERT INTO indisponibilites_salles
    (ID_Indisponibilite_Salle, ID_Salle, Date_Debut, Date_Fin, Heure_Debut, Heure_Fin, Statut)
SELECT CONCAT('ABS', ID_Salle), ID_Salle, @lundi, @lundi, '11:00', '12:00', 'Planifiée'
FROM salles WHERE @vide;
COMMIT;
