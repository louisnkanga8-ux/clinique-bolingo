<?php
use function Bolingo\Gestion\{nomMedecin, versionFiche, versionAffectation};

$lienSpec = static fn(array $choix = []): string =>
    '?' . echapper(http_build_query(['page'=>'specialites'] + $choix + $contexteSpec));
$ref = $spec ? ['id'=>$idSpec] : [];
$titre = match ($modeSpec) {
    'ajouter' => 'Ajouter une spécialité',
    'modifier' => 'Modifier la spécialité',
    'associer' => 'Associer un médecin',
    default => $spec['Nom'] ?? 'Gestion des spécialités',
};
?>
<main id="contenu" class="med-gestion" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label">Spécialités</p>
      <h1><?= echapper($titre) ?></h1>
      <p class="heading-description"><?= $spec && $modeSpec ? echapper($spec['Nom'])
          : 'Une spécialité apparaît sur le site public dès qu’un médecin lui est associé.' ?></p>
    </div>
    <?php if ($spec || $modeSpec): ?>
      <a class="btn btn-outline" href="<?= $lienSpec() ?>">← Liste des spécialités</a>
    <?php elseif ($adminSpec): ?>
      <a class="btn btn-primary" href="<?= $lienSpec(['mode'=>'ajouter']) ?>">Ajouter une spécialité</a>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <?php if ($message): ?><p class="retour-rdv retour-erreur" role="alert"><?= echapper($message) ?></p><?php endif; ?>
    <?php if ($infoFiche && $infoFiche[0] === $idSpec): ?>
      <p class="retour-rdv retour-succes" role="status"><?= echapper($infoFiche[1]) ?></p>
    <?php endif; ?>
    <?php if ($modeSpec):
        $associer = $modeSpec === 'associer';
        $bloque = http_response_code() === 409 || ($associer && !$candidats); ?>
      <form method="post" class="panel med-form">
        <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
        <input type="hidden" name="id" value="<?= $idSpec ?>">
        <input type="hidden" name="mode" value="<?= $modeSpec ?>">
        <?php if ($spec): ?><input type="hidden" name="version" value="<?= versionFiche($spec) ?>"><?php endif; ?>
        <?php if ($associer && !$candidats): ?>
          <p>Aucun autre médecin à associer. Vous pouvez <a class="text-link" href="?page=medecins&amp;mode=ajouter">ajouter un médecin</a>.</p>
        <?php elseif (!$bloque && $associer): ?>
          <label class="field">Médecin et spécialité actuelle
            <select name="medecin" required>
              <option value="">Choisir un médecin</option>
              <?php foreach ($candidats as $m): ?>
                <option value="<?= echapper(versionAffectation($m) . ':' . $m['ID_Medecin']) ?>">
                  <?= echapper(nomMedecin($m) . ' · ' . $m['ID_Medecin'] . ' · ' . ($m['Specialite'] ?: 'Sans spécialité')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>
          <p class="rdv-indication">Chaque médecin a une seule spécialité. Ce choix remplacera sa spécialité actuelle par « <?= echapper($spec['Nom']) ?> » sur sa fiche et ses rendez-vous, y compris les anciens.</p>
        <?php elseif (!$bloque): ?>
          <label class="field">Nom de la spécialité
            <input name="Nom" maxlength="100" required placeholder="Ex. Neurologie"
              value="<?= echapper(is_string($_POST['Nom'] ?? null) ? $_POST['Nom'] : ($spec['Nom'] ?? '')) ?>">
          </label>
          <?php if ($spec): ?><p class="rdv-indication">Le changement de nom s’appliquera aux médecins associés (<?= $equipe['total'] ?>) et à leurs rendez-vous.</p><?php endif; ?>
        <?php endif; ?>
        <div class="rdv-decision">
          <a class="btn btn-outline" href="<?= $lienSpec($ref) ?>">Retour</a>
          <?php if (!$bloque): ?><button class="btn btn-primary" type="submit"><?= $associer ? 'Confirmer l’association' : 'Enregistrer' ?></button><?php endif; ?>
        </div>
      </form>
    <?php else:
        $resultats = $spec ? $equipe : $catalogue;
        $clePage = $spec ? 'liste' : 'numero';
        if (!$spec): ?>
          <section class="stats-grid med-stats" aria-label="Résultats de la recherche">
            <?php foreach (['total'=>['Spécialités','stethoscope'], 'effectif'=>['Médecins associés','users']] as $cle=>[$nom,$icone]): ?>
              <article class="stat-card">
                <span class="stat-icon tone-blue"><img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt=""></span>
                <div><strong><?= (int) $catalogue[$cle] ?></strong><p><?= $nom ?></p></div>
              </article>
            <?php endforeach; ?>
          </section>
          <form method="get" class="panel filters rdv-filtres" aria-label="Filtres des spécialités">
            <input type="hidden" name="page" value="specialites">
            <label class="field">Rechercher une spécialité
              <input type="search" name="recherche" maxlength="100" value="<?= echapper($catalogue['recherche']) ?>" placeholder="Nom de la spécialité">
            </label>
            <label class="field">Équipe médicale
              <select name="equipe">
                <option value="">Toutes les spécialités</option>
                <option value="avec"<?= $catalogue['filtre'] === 'avec' ? ' selected' : '' ?>>Avec médecin</option>
                <option value="sans"<?= $catalogue['filtre'] === 'sans' ? ' selected' : '' ?>>Sans médecin</option>
              </select>
            </label>
            <button class="btn btn-primary">Rechercher</button>
            <a class="btn btn-outline" href="?page=specialites">Réinitialiser</a>
          </form>
        <?php endif; ?>
      <section class="panel rdv-panel" id="resultats">
        <div class="panel-heading">
          <h2><?= $spec ? 'Médecins associés (' . (int) $equipe['total'] . ')' : 'Liste des spécialités' ?></h2>
          <?php if ($spec && $adminSpec): ?>
            <a href="<?= $lienSpec($ref + ['mode'=>'modifier']) ?>">Modifier la spécialité</a>
            <a class="btn btn-primary" href="<?= $lienSpec($ref + ['mode'=>'associer']) ?>">Associer un médecin</a>
          <?php endif; ?>
        </div>
        <?php if (!$resultats['lignes']): ?>
          <p class="rdv-vide"><?= $spec ? 'Aucun médecin associé pour le moment.' : 'Aucune spécialité trouvée.' ?></p>
        <?php else: ?>
          <div class="table-wrap" role="region" tabindex="0" aria-label="<?= $spec ? 'Médecins' : 'Spécialités' ?>">
            <table class="data-table rdv-table">
              <thead><tr>
                <?php if ($spec): ?><th>Médecin</th><th>Identifiant</th>
                <?php else: ?><th>Spécialité</th><th>Médecins associés</th><th>Site public</th><?php endif; ?>
                <th>Détails</th>
              </tr></thead>
              <tbody>
              <?php foreach ($resultats['lignes'] as $ligne):
                  $nom = $spec ? nomMedecin($ligne) : $ligne['Nom'];
                  $url = $spec ? '?page=medecins&amp;medecin=' . rawurlencode($ligne['ID_Medecin'])
                      : $lienSpec(['id'=>$ligne['ID_Specialite']]); ?>
                <tr>
                  <td data-label="<?= $spec ? 'Médecin' : 'Spécialité' ?>"><a href="<?= $url ?>"><strong><?= echapper($nom) ?></strong></a></td>
                  <?php if ($spec): ?>
                    <td data-label="Identifiant"><?= echapper($ligne['ID_Medecin']) ?></td>
                  <?php else: ?>
                    <td data-label="Médecins"><?= (int) $ligne['nombre'] ?></td>
                    <td data-label="Site public">
                      <?php if ($ligne['nombre']): ?><a href="../html/medecins.html?specialite=<?= rawurlencode($nom) ?>">Voir dans l’annuaire →</a>
                      <?php else: ?><span class="badge badge-orange">Non publiée</span><?php endif; ?>
                    </td>
                  <?php endif; ?>
                  <td data-label="Détails"><a href="<?= $url ?>" aria-label="Fiche de <?= echapper($nom) ?>">Fiche</a></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if ($resultats['pages'] > 1): ?>
            <nav class="table-footer" aria-label="Pages des résultats">
              <?php if ($resultats['numero'] > 1): ?><a href="<?= $lienSpec($ref + [$clePage=>$resultats['numero']-1]) ?>#resultats">← Précédente</a><?php endif; ?>
              <span>Page <?= $resultats['numero'] ?> sur <?= $resultats['pages'] ?></span>
              <?php if ($resultats['numero'] < $resultats['pages']): ?><a href="<?= $lienSpec($ref + [$clePage=>$resultats['numero']+1]) ?>#resultats">Suivante →</a><?php endif; ?>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </div>
</main>
