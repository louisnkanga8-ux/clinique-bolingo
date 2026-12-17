<main id="contenu" tabindex="-1">
        <div class="management-heading">
          <div>
            <p class="section-label">PARAMÈTRES</p>
            <h1>Paramètres de la clinique</h1>
            <p class="heading-description">
              Gérez les informations générales de la clinique.
            </p>
          </div>
          <p class="breadcrumb">
            <a href="?page=accueil">Accueil</a
            ><span aria-hidden="true">›</span>Paramètres
          </p>
        </div>
        <div id="page-content">
          <!-- Champs préparés pour un futur formulaire POST, volontairement hors form : aucun envoi possible. -->
          <section
            class="panel settings-panel"
            aria-labelledby="clinic-settings-title"
          >
            <h2 class="section-title" id="clinic-settings-title">
              Informations générales de la clinique
            </h2>

            <fieldset class="static-fields">
              <legend class="sr-only">Paramètres de la clinique</legend>
              <div class="form-grid">
                <label class="field full-width" for="clinic-name"
                  >Nom de la clinique *<input
                    id="clinic-name"
                    name="nom"
                    value="BOLINGO — Clinique Médicale"
                    required
                    maxlength="120"
                    autocomplete="organization"
                /></label>
                <label class="field" for="clinic-phone"
                  >Téléphone *<input
                    id="clinic-phone"
                    name="telephone"
                    type="tel"
                    value="+243 000 000 000"
                    required
                    maxlength="30"
                    autocomplete="tel"
                /></label>
                <label class="field" for="clinic-email"
                  >Adresse e-mail *<input
                    id="clinic-email"
                    name="email"
                    type="email"
                    value="clinique@example.com"
                    required
                    maxlength="254"
                    autocomplete="email"
                /></label>
                <label class="field full-width" for="clinic-address"
                  >Adresse *<textarea
                    id="clinic-address"
                    name="adresse"
                    required
                    maxlength="300"
                    rows="2"
                    autocomplete="street-address"
                  >
Kinshasa, République démocratique du Congo</textarea
                  >
                </label>
                <label class="field" for="clinic-opening"
                  >Heure d’ouverture *<input
                    id="clinic-opening"
                    name="ouverture"
                    type="time"
                    value="08:00"
                    required
                /></label>
                <label class="field" for="clinic-closing"
                  >Heure de fermeture *<input
                    id="clinic-closing"
                    name="fermeture"
                    type="time"
                    value="18:00"
                    required
                /></label>
                <label class="field" for="clinic-duration"
                  >Durée d’une consultation (minutes) *<input
                    id="clinic-duration"
                    name="duree_consultation"
                    type="number"
                    min="5"
                    max="240"
                    step="5"
                    value="30"
                    required
                /></label>
                <div class="field settings-preference">
                  <label class="checkbox-label" for="clinic-notifications"
                    ><input
                      id="clinic-notifications"
                      name="notifications"
                      type="checkbox"
                      checked
                    />Afficher les rendez-vous en attente</label
                  >
                </div>
              </div>
              <div class="form-actions">
                <a href="?page=parametres" class="btn btn-outline"
                  >Rétablir les valeurs</a
                ><button type="button" class="btn btn-primary" disabled>
                  Enregistrer les modifications
                </button>
              </div>
              <p class="form-help">Les champs marqués * sont obligatoires.</p>
            </fieldset>
          </section>
        </div>
      </main>
