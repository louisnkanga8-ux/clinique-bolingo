<?php
use function Bolingo\Gestion\dateFrancaise;

$dates = $rapport['periode'] ?? [];
$champDate = static function (string $nom) use ($dates): string {
    $valeur = $dates[$nom] ?? $_GET[$nom] ?? '';
    return is_string($valeur) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $valeur) ? $valeur : '';
};
$pourcent = static function (float $part): string {
    if ($part > 0 && $part < 0.0005) return '&lt; 0,1 %';
    if ($part < 1 && $part > 0.9995) return '&gt; 99,9 %';
    return rtrim(rtrim(number_format(100 * $part, 1, ',', ' '), '0'), ',') . ' %';
};
$heures = static function (int $secondes): string {
    $minutes = (int) round($secondes / 60);
    return sprintf('%d h %02d', intdiv($minutes, 60), $minutes % 60);
};
?>
<main id="contenu" class="rapports" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label">Rapports</p>
      <h1>Rapports et statistiques</h1>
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
    <form class="panel filters report-period" method="get" aria-label="Période du rapport">
      <input type="hidden" name="page" value="rapports">
      <label class="field">Du<input type="date" name="du" min="1000-01-01" max="9999-12-31" required value="<?= $champDate('du') ?>"></label>
      <label class="field">Au<input type="date" name="au" min="1000-01-01" max="9999-12-31" required value="<?= $champDate('au') ?>"></label>
      <button class="btn btn-primary">Appliquer</button>
      <nav class="periodes" aria-label="Périodes rapides">
        <?php foreach (['jour'=>'Aujourd’hui','mois'=>'Ce mois','annee'=>'Cette année','tout'=>'Toutes les dates'] as $cle=>$libelle): ?>
          <a href="?page=rapports&amp;periode=<?= $cle ?>"<?= ($dates['periode'] ?? '') === $cle ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
        <?php endforeach; ?>
      </nav>
    </form>
    <?php if ($rapport):
        $total = $rapport['total'];
        $statuts = $rapport['statuts'];
        $couleurs = ['Confirmé'=>'#0864ff','En attente'=>'#f58c12','Terminé'=>'#009977',
            'Annulé'=>'#e93657','Reporté'=>'#8459cd','Autre'=>'#627795']; ?>
      <div class="stats-grid">
        <?php foreach ([
            ['Rendez-vous',$total,'calendar','blue'],
            ['Confirmés',$statuts['Confirmé'],'calendar','blue'],
            ['Terminés',$statuts['Terminé'],'check','green'],
            ['En attente',$statuts['En attente'],'clock','orange'],
        ] as [$libelle,$nombre,$icone,$ton]): ?>
          <article class="stat-card">
            <span class="stat-icon tone-<?= $ton ?>"><img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt=""></span>
            <div><strong><?= $nombre ?></strong><p><?= $libelle ?></p></div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (!$total): ?>
        <section class="panel rapport-vide">
          <h2 class="section-title">Aucun rendez-vous sur cette période</h2>
          <p>Choisissez d’autres dates ou consultez le rapport sur <a href="?page=rapports&amp;periode=tout">toutes les dates</a>.</p>
        </section>
      <?php else: ?>
      <div class="report-grid">
        <section class="panel report-specialties">
          <h2 class="section-title">Rendez-vous par spécialité</h2>
          <ul class="report-bars" tabindex="0" aria-label="Répartition par spécialité">
            <?php foreach ($rapport['specialites'] as $nom=>$nombre): ?>
              <li>
                <span class="report-specialty-name"><?= echapper((string) $nom) ?></span>
                <svg class="barre-part" height="9" width="100%" aria-hidden="true">
                  <rect width="100%" height="9" rx="4.5" fill="#eaf1fc"/>
                  <rect width="<?= round(100 * $nombre / $total, 4) ?>%" height="9" rx="4.5" fill="#0864ff"/>
                </svg>
                <strong><?= $nombre ?></strong><span><?= $pourcent($nombre / $total) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
        <section class="panel">
          <h2 class="section-title">Rendez-vous par statut</h2>
          <div class="report-status-content">
            <div class="report-donut" aria-hidden="true">
              <svg viewBox="0 0 120 120">
                <?php $cumul = 0; foreach ($statuts as $nom=>$nombre):
                    if (!$nombre) continue;
                    $longueur = round(100 * $nombre / $total, 5); ?>
                  <circle cx="60" cy="60" r="49" fill="none" stroke="<?= $couleurs[$nom] ?>"
                    stroke-width="19" pathLength="100" stroke-dasharray="<?= $longueur ?> 100"
                    stroke-dashoffset="<?= -round(100 * $cumul / $total, 5) ?>" transform="rotate(-90 60 60)"/>
                <?php $cumul += $nombre; endforeach; ?>
              </svg>
              <span><strong><?= $total ?></strong><small>rendez-vous</small></span>
            </div>
            <ul class="report-legend">
              <?php foreach ($statuts as $nom=>$nombre): ?>
                <li>
                  <svg width="10" height="10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="<?= $couleurs[$nom] ?>"/></svg>
                  <span><?= $nom ?></span><strong><?= $nombre ?></strong><span><?= $pourcent($nombre / $total) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </section>
      </div>
      <section class="panel activite">
        <h2 class="section-title">Rendez-vous par <?= $rapport['unite'] ?></h2>
        <div class="histogramme<?= $rapport['unite'] === 'jour' ? ' jours' : '' ?>" role="list" aria-label="Évolution du nombre de rendez-vous" tabindex="0">
          <?php $maximum = max($rapport['serie']);
          foreach ($rapport['serie'] as $cle=>$nombre):
              $date = explode('-', (string) $cle);
              $libelle = match ($rapport['unite']) {
                  'jour' => $date[2] . '/' . $date[1],
                  'mois' => $date[1] . '/' . $date[0],
                  default => (string) $cle,
              };
              $hauteur = $nombre ? max(2, round(80 * $nombre / $maximum, 2)) : 0; ?>
            <div role="listitem" class="colonne<?= $nombre ? ' actif' : '' ?>">
              <strong><?= $nombre ?></strong>
              <svg width="100%" height="80" viewBox="0 0 36 80" preserveAspectRatio="none" aria-hidden="true">
                <rect y="<?= 80 - $hauteur ?>" width="100%" height="<?= $hauteur ?>" rx="3" fill="#0864ff"/>
              </svg>
              <span><?= $libelle ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <p class="report-method">Chaque rendez-vous est compté à sa date actuelle, annulations comprises. La spécialité est celle de la fiche actuelle du médecin.</p>
      </section>
      <?php endif; ?>
      <div class="report-capacity-grid">
        <?php foreach ($rapport['charges'] as $type=>$lignes):
            $titre = $type === 'salles' ? 'Occupation des salles' : 'Charge des médecins';
            $param = $type === 'salles' ? 'salle' : 'medecin'; ?>
          <section class="panel">
            <h2 class="section-title"><?= $titre ?></h2>
            <div class="table-wrap" role="region" tabindex="0" aria-label="<?= $titre ?>">
              <table class="data-table">
                <thead><tr><th scope="col"><?= $param === 'salle' ? 'Salle' : 'Médecin' ?></th><th scope="col">Réservé</th><th scope="col">Ouvert</th><th scope="col">Taux</th></tr></thead>
                <tbody>
                <?php foreach ($lignes as $ligne): ?>
                  <tr>
                    <th scope="row"><a href="?page=<?= $type ?>&amp;<?= $param ?>=<?= rawurlencode((string) $ligne['id']) ?>"><?= echapper($ligne['libelle']) ?></a>
                      <small class="cell-note"><?= echapper((string) $ligne['id']) ?></small>
                    </th>
                    <td><?= $heures($ligne['duree']) ?>
                      <?php if ($ligne['horsPlage']): ?><small class="hors-plage">dont <?= $heures($ligne['horsPlage']) ?> hors plage</small><?php endif; ?>
                    </td>
                    <td><?= $heures($ligne['capacite']) ?></td>
                    <td><?= $ligne['taux'] === null ? '—' : $pourcent($ligne['taux']) ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (!$lignes): ?><tr><td colspan="4">Aucune fiche enregistrée.</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
      <div class="report-method">
        <p>Le taux mesure la part des heures d’ouverture réservée, après déduction des absences et fermetures. Sans ouverture, le taux est indiqué par un tiret.</p>
        <p>Les durées incluent les rendez-vous en attente, confirmés, reportés et terminés. Les chevauchements comptent une seule fois. Les heures hors plage sont exclues du taux.</p>
        <?php if ($rapport['incomplets']): ?><p>Rendez-vous sans horaire exploitable, exclus des durées et des taux (<?= $rapport['incomplets'] ?>).</p><?php endif; ?>
      </div>
      <a class="btn btn-outline report-screen-only" href="?page=patients">Consulter la liste des patients →</a>
    <?php endif; ?>
  </div>
</main>
