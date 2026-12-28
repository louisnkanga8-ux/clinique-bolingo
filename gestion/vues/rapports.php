<?php
/*
 * RAPPORTS, réservés à l'administration : période, graphique, statuts, spécialités et occupation.
 * Les calculs sont faits dans backend/rapports.php. Cette vue dessine les chiffres reçus dans $rapport.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

$dates = $rapport['periode'] ?? [];
// Remettre dans les champs les dates demandées, seulement si elles ont la forme AAAA-MM-JJ.
$champDate = static function (string $nom) use ($dates): string {
    $valeur = $dates[$nom] ?? $_GET[$nom] ?? '';
    return is_string($valeur) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $valeur) ? $valeur : '';
};
// Écrire « < 0,1 % » ou « > 99,9 % » au lieu d'un 0 % ou d'un 100 % trompeur.
$pourcent = static function (float $part): string {
    if ($part > 0 && $part < 0.0005) return '&lt; 0,1 %';
    if ($part < 1 && $part > 0.9995) return '&gt; 99,9 %';
    return rtrim(rtrim(number_format(100 * $part, 1, ',', ' '), '0'), ',') . ' %';
};
$heures = static function (int $secondes): string {
    $minutes = (int) round($secondes / 60);
    return sprintf('%d h %02d', intdiv($minutes, 60), $minutes % 60);
};
$nombreFr = static fn(int $n): string => number_format($n, 0, ',', "\u{00A0}");
// Les attributs SVG remplacent les styles en ligne, interdits par la politique de sécurité.
$jauge = static function (float $part, string $couleur): void { ?>
  <svg class="jauge" width="100%" height="8" aria-hidden="true">
    <rect width="100%" height="8" rx="4" fill="<?= $couleur ?>" fill-opacity=".18"/>
    <?php if ($part > 0): ?><rect width="<?= round(100 * $part, 2) ?>%" height="8" rx="4" fill="<?= $couleur ?>"/><?php endif; ?>
  </svg>
<?php };
?>
<main id="contenu" class="rapports" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label">Rapports</p>
      <h1>Rapport d’activité</h1>
      <?php if ($rapport): ?>
        <p class="heading-description"><?= $dates['du'] === $dates['au'] ? 'Le ' . dateFrancaise($dates['du'])
          : 'Du ' . dateFrancaise($dates['du']) . ' au ' . dateFrancaise($dates['au']) ?> · Heure de Kinshasa</p>
      <?php endif; ?>
    </div>
    <?php if ($rapport): ?>
      <button type="button" hidden id="imprimer-rapport" class="btn btn-primary report-screen-only">Imprimer / PDF</button>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <?php if ($message): ?><p class="retour-rdv retour-erreur" role="alert"><?= echapper($message) ?></p><?php endif; ?>
    <div class="rapport-periode report-screen-only">
      <nav class="periodes" aria-label="Périodes rapides">
        <?php foreach (['jour'=>'Aujourd’hui','mois'=>'Ce mois','annee'=>'Cette année','tout'=>'Toutes les dates'] as $cle=>$libelle): ?>
          <a href="?page=rapports&amp;periode=<?= $cle ?>"<?= ($dates['periode'] ?? '') === $cle ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
        <?php endforeach; ?>
      </nav>
      <form method="get" aria-label="Période du rapport">
        <input type="hidden" name="page" value="rapports">
        <label class="field">Du<input type="date" name="du" min="1000-01-01" max="9999-12-31" required value="<?= $champDate('du') ?>"></label>
        <label class="field">Au<input type="date" name="au" min="1000-01-01" max="9999-12-31" required value="<?= $champDate('au') ?>"></label>
        <button class="btn btn-primary">Afficher</button>
      </form>
    </div>
    <?php if ($rapport):
        $total = $rapport['total'];
        $serie = $rapport['serie'];
        $unite = $rapport['unite'];
        $parUnite = ' par ' . ($unite === 'année' ? 'an' : $unite);
        $colonnes = count($serie);
        $avecGraphique = $total && $colonnes > 1;
        $nomDate = static fn(string $cle): string => match ($unite) {
            'jour' => dateFrancaise($cle),
            // « 1 décembre 2026 » devient « décembre 2026 ».
            'mois' => preg_replace('/^\S+\s+/u', '', dateFrancaise($cle . '-01')),
            default => $cle,
        };
        $maximum = max($serie);
        $pics = array_keys($serie, $maximum, true); ?>
      <section class="panel activite" aria-labelledby="titre-activite">
        <div class="activite-entete">
          <h2 id="titre-activite">Rendez-vous<?= $avecGraphique ? $parUnite : '' ?></h2>
          <?php if ($avecGraphique): ?>
            <span class="activite-pic"><?= count($pics) === 1
              ? ['jour'=>'Jour le plus chargé','mois'=>'Mois le plus chargé'][$unite] ?? 'Année la plus chargée'
              : 'Maximum' ?> · <?= count($pics) === 1 ? $nomDate((string) $pics[0]) : $nombreFr($maximum) . $parUnite ?></span>
          <?php endif; ?>
        </div>
        <?php if (!$total): ?>
          <p class="activite-vide">Aucun rendez-vous sur cette période. Choisissez d’autres dates ou consultez le rapport sur <a href="?page=rapports&amp;periode=tout">toutes les dates</a>.</p>
        <?php else: ?>
          <p class="activite-total"><strong><?= $nombreFr($total) ?></strong> rendez-vous sur la période</p>
        <?php endif; ?>
        <?php if ($avecGraphique):
            $cles = array_map('strval', array_keys($serie));
            $memeMois = substr($cles[0], 0, 7) === substr(end($cles), 0, 7);
            $memeAnnee = substr($cles[0], 0, 4) === substr(end($cles), 0, 4);
            $moisCourts = ['janv','févr','mars','avr','mai','juin','juil','août','sept','oct','nov','déc'];
            // Au-delà de douze colonnes, n’écrire qu’une date sur quelques-unes pour rester lisible sur mobile.
            $pas = $colonnes <= ($unite === 'jour' && !$memeMois ? 7 : 12) ? 1 : (int) ceil($colonnes / 7); ?>
          <div class="activite-barres" aria-hidden="true">
            <?php foreach ($cles as $i=>$cle):
                $nombre = (int) $serie[$cle];
                $date = explode('-', $cle);
                // Hauteur de la barre : la plus grande valeur occupe 86 % du cadre, le reste est réservé au chiffre.
                $sommet = round(100 - 86 * $nombre / $maximum, 2); ?>
              <div class="colonne<?= $nombre === $maximum ? ' pic' : '' ?>">
                <svg width="100%" height="100%">
                  <?php if ($nombre): ?><svg width="100%" height="100%"><rect y="<?= min(98.5, $sommet) ?>%" width="100%" height="100%" rx="4"/></svg><?php endif; ?>
                  <text x="50%" y="<?= min(98.5, $sommet) ?>%" dy="-6" text-anchor="middle"><?= $nombreFr($nombre) ?></text>
                </svg>
                <span><?php if ($i % $pas === 0) echo match ($unite) {
                    'jour' => $memeMois ? (int) $date[2] : $date[2] . '/' . $date[1],
                    'mois' => $memeAnnee ? $moisCourts[$date[1] - 1] : $date[1] . '/' . substr($date[0], 2),
                    default => $cle,
                }; ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <details class="activite-chiffres report-screen-only">
            <summary>Voir tous les chiffres</summary>
            <ul>
              <?php foreach ($cles as $cle): ?><li><span><?= $nomDate($cle) ?></span> <strong><?= $nombreFr((int) $serie[$cle]) ?></strong></li><?php endforeach; ?>
            </ul>
          </details>
        <?php endif; ?>
      </section>
      <?php if ($total):
          $couleurs = ['Confirmé'=>'#0864ff','En attente'=>'#f58c12','Terminé'=>'#009977',
              'Annulé'=>'#e93657','Reporté'=>'#8459cd','Autre'=>'#627795']; ?>
        <h2 class="sr-only">Rendez-vous par statut</h2>
        <ul class="etat-statuts rapport-statuts">
          <?php foreach ($rapport['statuts'] as $nom=>$nombre): ?>
            <li><div class="statut-<?= STATUTS[$nom] ?? 'autre' ?>">
              <svg width="10" height="10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="<?= $couleurs[$nom] ?>"/></svg>
              <span><?= $nom . ($nombre > 1 && $nom !== 'En attente' ? 's' : '') ?></span><strong><?= $nombreFr((int) $nombre) ?></strong>
              <?php $jauge($nombre / $total, $couleurs[$nom]); ?>
              <small><?= $pourcent($nombre / $total) ?></small>
            </div></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="rapport-colonnes">
        <?php if ($total): ?>
          <section class="panel rapport-specialites" aria-labelledby="titre-specialites">
            <h2 id="titre-specialites">Spécialités</h2>
            <ol>
              <?php foreach ($rapport['specialites'] as $nom=>$nombre): ?>
                <li><span><?= echapper((string) $nom) ?></span><strong><?= $nombreFr((int) $nombre) ?></strong><small><?= $pourcent($nombre / $total) ?></small></li>
              <?php endforeach; ?>
            </ol>
          </section>
        <?php endif; ?>
        <div class="rapport-ressources">
          <?php foreach ($rapport['charges'] as $type=>$lignes):
              $param = $type === 'salles' ? 'salle' : 'medecin';
              $homonymes = array_count_values(array_column($lignes, 'libelle'));
              // Les plus occupés restent visibles, les autres s’ouvrent à la demande.
              $groupes = count($lignes) > 7 ? [array_slice($lignes, 0, 6), array_slice($lignes, 6)] : [$lignes]; ?>
            <section class="anneaux-<?= $type ?>" aria-labelledby="titre-<?= $type ?>">
              <h2 id="titre-<?= $type ?>"><?= $type === 'salles' ? 'Occupation des salles' : 'Charge des médecins' ?></h2>
              <?php if (!$lignes): ?><p class="report-method">Aucune fiche enregistrée.</p><?php endif; ?>
              <?php foreach ($groupes as $rang=>$groupe): if (!$groupe) continue; ?>
                <?php if ($rang): ?><details class="anneaux-suite"><summary>Voir les <?= count($groupe) ?> autres</summary><?php endif; ?>
                <ul class="anneaux">
                  <?php foreach ($groupe as $ligne): ?>
                    <li>
                      <?php // Anneau : pathLength="100" divise le cercle en 100 parts. Un taux de 32 % colorie 32 parts. ?>
                      <svg viewBox="0 0 84 84" width="84" height="84" aria-hidden="true">
                        <circle class="anneau-fond" cx="42" cy="42" r="36"/>
                        <?php if ($ligne['taux'] > 0): ?><circle class="anneau-part" cx="42" cy="42" r="36" pathLength="100" stroke-dasharray="<?= round(100 * $ligne['taux'], 2) ?> 100" transform="rotate(-90 42 42)"/><?php endif; ?>
                        <text x="42" y="47" text-anchor="middle"><?= $ligne['taux'] === null ? '—' : $pourcent($ligne['taux']) ?></text>
                      </svg>
                      <div>
                        <a href="?page=<?= $type ?>&amp;<?= $param ?>=<?= rawurlencode((string) $ligne['id']) ?>"><?= echapper($ligne['libelle']) ?></a>
                        <span class="sr-only"><?= $ligne['taux'] === null ? 'Taux non calculable' : 'Taux : ' . $pourcent($ligne['taux']) ?></span>
                        <?php if ($homonymes[$ligne['libelle']] > 1): ?><small>ID <?= $param === 'salle' ? 'salle' : 'médecin' ?> · <?= echapper((string) $ligne['id']) ?></small><?php endif; ?>
                        <small><?= $heures($ligne['duree']) ?> réservées</small>
                        <small><?= $ligne['capacite'] ? 'sur ' . $heures($ligne['capacite']) . ' d’ouverture' : 'aucune heure d’ouverture' ?></small>
                        <?php if ($ligne['horsPlage'] && $ligne['capacite']): ?><small class="hors-plage">dont <?= $heures($ligne['horsPlage']) ?> hors plage</small><?php endif; ?>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <?php if ($rang): ?></details><?php endif; ?>
              <?php endforeach; ?>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="report-method">
        <?php if ($total): ?><p>Chaque rendez-vous est compté à sa date actuelle, annulations comprises. La spécialité est celle de la fiche actuelle du médecin.</p><?php endif; ?>
        <p>Le taux mesure la part des heures d’ouverture réservée, après déduction des absences et fermetures. Sans ouverture, le taux est indiqué par un tiret.</p>
        <p>Les durées incluent les rendez-vous en attente, confirmés, reportés et terminés. Les chevauchements comptent une seule fois. Les heures hors plage sont exclues du taux.</p>
        <?php if ($rapport['incomplets']): ?><p>Rendez-vous sans horaire exploitable, exclus des durées et des taux (<?= $rapport['incomplets'] ?>).</p><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</main>
