<?php
/*
 * PARAMÈTRES : comptes du personnel et informations de la clinique. Sert aussi à « Mon mot de passe ».
 */
use const Bolingo\Personnel\PROFILS;

$titre = match ($modeCompte) {
    'liste'=>'Comptes du personnel', 'clinique'=>'Informations de la clinique',
    'ajouter'=>'Ajouter un compte', 'modifier'=>'Modifier le compte',
    'activer'=>'Réactiver le compte', 'desactiver'=>'Désactiver le compte',
    'mot'=>'Mon mot de passe', 'reinitialiser'=>'Réinitialiser le mot de passe',
};
$lien = static fn(string $mode, int $id): string => '?page=parametres&amp;mode=' . $mode . '&amp;id=' . $id;
?>
<main id="contenu" class="med-gestion reglages" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label"><?= $personnel ? 'Mon compte' : 'Paramètres' ?></p>
      <h1><?= $titre ?></h1>
      <p class="heading-description"><?= match ($modeCompte) {
          'liste'=>'Retrouvez un compte par nom, adresse e-mail ou médecin associé.',
          'clinique'=>'Coordonnées publiques, accueil et préférences de rendez-vous.',
          'ajouter'=>'Choisissez le rôle et les accès du nouveau membre de l’équipe.',
          default=>echapper($ficheCompte['Nom'] . ' · ' . $ficheCompte['Email']),
      } ?></p>
    </div>
    <?php if ($modeCompte === 'liste'): ?>
      <a class="btn btn-primary" href="?page=parametres&amp;mode=ajouter">Ajouter un compte</a>
    <?php elseif (!$personnel && $modeCompte !== 'clinique'): ?>
      <a class="btn btn-outline" href="?page=parametres">← Liste des comptes</a>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <?php if ($modeCompte === 'liste' || $modeCompte === 'clinique'): ?>
      <nav aria-label="Paramètres" class="onglets-reglages">
        <a href="?page=parametres"<?= $modeCompte === 'liste' ? ' aria-current="page"' : '' ?>>Personnel</a>
        <a href="?page=parametres&amp;mode=clinique"<?= $modeCompte === 'clinique' ? ' aria-current="page"' : '' ?>>Clinique</a>
      </nav>
    <?php endif; ?>
    <?php if ($message): ?><p class="retour-rdv retour-erreur" role="alert"><?= echapper($message) ?></p><?php endif; ?>
    <?php if ($infoReglages): ?><p class="retour-rdv retour-succes" role="status"><?= echapper($infoReglages) ?></p><?php endif; ?>
    <?php if ($modeCompte === 'liste'): ?>
      <form method="get" class="panel filters rdv-filtres" aria-label="Filtres du personnel">
        <input type="hidden" name="page" value="parametres">
        <label class="field">Rechercher un compte
          <input type="search" name="recherche" maxlength="160" placeholder="Nom, e-mail ou médecin" value="<?= echapper($annuaire['recherche']) ?>">
        </label>
        <label class="field">Rôle
          <select name="profil">
            <option value="">Tous les rôles</option>
            <?php foreach (PROFILS as $cle=>$nom): ?><option value="<?= $cle ?>"<?= $annuaire['profil'] === $cle ? ' selected' : '' ?>><?= $nom ?></option><?php endforeach; ?>
          </select>
        </label>
        <label class="field">État
          <select name="etat">
            <option value="">Tous les comptes</option>
            <option value="1"<?= $annuaire['etat'] === '1' ? ' selected' : '' ?>>Actifs</option>
            <option value="0"<?= $annuaire['etat'] === '0' ? ' selected' : '' ?>>Désactivés</option>
          </select>
        </label>
        <button class="btn btn-primary">Rechercher</button>
        <a class="btn btn-outline" href="?page=parametres">Réinitialiser</a>
      </form>
      <section class="panel rdv-panel" id="comptes">
        <div class="panel-heading"><h2>Liste des comptes</h2>
          <span class="rdv-total"><?= number_format((int) $annuaire['total'], 0, ',', ' ') ?> compte<?= $annuaire['total'] > 1 ? 's' : '' ?></span>
        </div>
        <?php if (!$annuaire['lignes']): ?>
          <p class="rdv-vide">Aucun compte trouvé.</p>
        <?php else: ?>
          <div class="table-wrap" role="region" tabindex="0" aria-label="Comptes du personnel">
            <table class="data-table rdv-table">
              <thead><tr><th>Compte</th><th>Rôle</th><th>Médecin associé</th><th>État</th><th>Actions</th></tr></thead>
              <tbody>
              <?php foreach ($annuaire['lignes'] as $ligne): ?>
                <tr>
                  <td data-label="Compte"><strong><?= echapper($ligne['Nom']) ?></strong><?= $ligne['ID_Personnel'] === $agent['ID_Personnel'] ? ' (vous)' : '' ?>
                    <small class="cell-note"><?= echapper($ligne['Email']) ?></small>
                  </td>
                  <td data-label="Rôle"><?= PROFILS[$ligne['Profil']] ?></td>
                  <td data-label="Médecin associé">
                    <?php if ($ligne['ID_Medecin'] !== null): ?>
                      <a href="?page=medecins&amp;medecin=<?= rawurlencode($ligne['ID_Medecin']) ?>">Dr <?= echapper($ligne['praticien']) ?></a>
                    <?php else: ?>—<?php endif; ?>
                  </td>
                  <td data-label="État">
                    <span class="badge badge-<?= $ligne['Actif'] ? 'green' : 'red' ?>"><?= $ligne['Actif'] ? 'Actif' : 'Désactivé' ?></span>
                    <?php if ($ligne['Doit_Changer']): ?><small class="cell-note">Mot de passe temporaire</small><?php endif; ?>
                  </td>
                  <td data-label="Actions"><a href="<?= $lien('modifier', $ligne['ID_Personnel']) ?>" aria-label="Gérer le compte de <?= echapper($ligne['Nom']) ?>">Gérer le compte</a></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if ($annuaire['pages'] > 1):
              $url = static fn(int $n): string => '?' . echapper(http_build_query(['page'=>'parametres','numero'=>$n]
                  + array_intersect_key($annuaire, array_flip(['recherche','profil','etat'])))); ?>
            <?php
                $pagination = $annuaire;
                $libellePagination = 'Pages des comptes';
                $lienPageHtml = $url;
                require $vues . 'pagination.php';
            ?>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    <?php elseif (http_response_code() === 409): ?>
      <a class="btn btn-outline" href="?page=<?= $page ?>">Revenir à mon espace</a>
    <?php else: ?>
      <?php require $vues . 'formulaire-parametres.php'; ?>
    <?php endif; ?>
  </div>
</main>
