-- Contrôle en lecture seule. Sélectionner dans phpMyAdmin la base à examiner.
-- La première ligne compte les paires distinctes et les conflits par motif.
-- Les lignes suivantes donnent les deux références à consulter côté gestion.
WITH actifs AS (
    SELECT ID_RDV, Patient, Medecin, Salle, `Date`, Heure_Debut, Heure_Fin
    FROM rendezvous
    WHERE Statut IN ('Confirmé', 'En attente', 'Reporté')
), paires AS (
    SELECT a.ID_RDV AS rdv_a, b.ID_RDV AS rdv_b, a.`Date` AS jour,
           a.Heure_Debut AS debut_a, a.Heure_Fin AS fin_a,
           b.Heure_Debut AS debut_b, b.Heure_Fin AS fin_b,
           (a.Medecin = b.Medecin) AS medecin,
           (a.Salle = b.Salle) AS salle,
           (a.Patient = b.Patient) AS patient
    FROM actifs a
    JOIN actifs b ON a.`Date` = b.`Date`
        AND a.ID_RDV < b.ID_RDV
        AND a.Heure_Debut < b.Heure_Fin AND b.Heure_Debut < a.Heure_Fin
        AND (a.Medecin = b.Medecin OR a.Salle = b.Salle OR a.Patient = b.Patient)
), rapport AS (
    SELECT 'Bilan' AS ligne, COUNT(*) AS paires_distinctes,
           COALESCE(SUM(medecin), 0) AS medecin, COALESCE(SUM(salle), 0) AS salle,
           COALESCE(SUM(patient), 0) AS patient,
           NULL AS jour, NULL AS rdv_a, NULL AS debut_a, NULL AS fin_a,
           NULL AS rdv_b, NULL AS debut_b, NULL AS fin_b
    FROM paires
    UNION ALL
    SELECT 'Détail', NULL, medecin, salle, patient, jour,
           rdv_a, debut_a, fin_a, rdv_b, debut_b, fin_b
    FROM paires
)
SELECT * FROM rapport ORDER BY ligne, jour, debut_a, rdv_a, rdv_b;
