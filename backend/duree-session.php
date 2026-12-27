<?php
declare(strict_types=1);

namespace Bolingo;

// Les deux espaces suivent les mêmes durées. Seule une nouvelle connexion relance les huit heures.
const INACTIVITE_MAX = 30 * 60;
const DUREE_MAX = 8 * 60 * 60;

/** Un même ID peut désigner deux personnes différentes selon la base ou l’espace ouvert. */
function contexteSession(): string
{
    return hash('sha256', serialize([
        session_name(),
        getenv('BOLINGO_DB_HOST') ?: '127.0.0.1',
        getenv('BOLINGO_DB_PORT') ?: '3306',
        getenv('BOLINGO_DB_NAME') ?: 'gestion_de_rendezvous_medicaux',
    ]));
}

/** Vérifier les deux échéances avant de mettre à jour l’heure de dernière activité. */
function sessionExpiree(array $session, string $contexte, int $maintenant): bool
{
    if (!$session) return false;
    if (($session['contexte'] ?? null) !== $contexte
        || !isset($session['activite']) || $maintenant - $session['activite'] >= INACTIVITE_MAX) {
        return true;
    }
    $identifie = isset($session['patient']) || isset($session['agent']);
    return $identifie && (!isset($session['connexion']) || $maintenant - $session['connexion'] >= DUREE_MAX);
}
