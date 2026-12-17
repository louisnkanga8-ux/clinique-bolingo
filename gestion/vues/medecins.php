<main id="contenu" tabindex="-1">
        <div class="management-heading">
          <div>
            <p class="section-label">MÉDECINS</p>
            <h1>Gestion des médecins</h1>
            <p class="heading-description">
              Consultez les médecins, leurs horaires et leurs absences.
            </p>
          </div>
          <p class="breadcrumb">
            <a href="?page=accueil">Accueil</a
            ><span aria-hidden="true">›</span>Médecins
          </p>
        </div>
        <div id="page-content">
          <!-- Exemples fictifs : le futur PHP remplacera ces lignes par les résultats MySQL. -->
          <div class="page-actions">
            <a class="btn btn-primary" href="#ajouter"
              ><svg
                class="ui-icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <path d="M12 4v16M4 12h16" /></svg
              >Ajouter un médecin</a
            >
          </div>
          <div class="stats-grid">
            <article class="stat-card">
              <span class="stat-icon tone-blue"
                ><svg
                  class="ui-icon"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <circle cx="9" cy="7" r="4" />
                  <path
                    d="M2 21v-3a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v3M17 4a4 4 0 0 1 0 8m2 3a4 4 0 0 1 3 4v2"
                  /></svg
              ></span>
              <div>
                <strong>3</strong>
                <p>Médecins</p>
              </div>
            </article>
            <article class="stat-card">
              <span class="stat-icon tone-blue"
                ><svg
                  class="ui-icon"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path
                    d="M3 3v5a5 5 0 0 0 10 0V3M3 3h2m6 0h2M8 13v3a5 5 0 0 0 10 0v-3"
                  />
                  <circle cx="18" cy="10" r="3" /></svg
              ></span>
              <div>
                <strong>3</strong>
                <p>Spécialités distinctes</p>
              </div>
            </article>
            <article class="stat-card">
              <span class="stat-icon tone-green"
                ><svg
                  class="ui-icon"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <rect x="3" y="5" width="18" height="16" rx="2" />
                  <path d="M7 3v4m10-4v4M3 10h18m-14 4h3m4 0h3" /></svg
              ></span>
              <div>
                <strong>3</strong>
                <p>Plages de disponibilité</p>
              </div>
            </article>
            <article class="stat-card">
              <span class="stat-icon tone-orange"
                ><svg
                  class="ui-icon"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 6v6l4 3" /></svg
              ></span>
              <div>
                <strong>0</strong>
                <p>Indisponibilités renseignées</p>
              </div>
            </article>
          </div>

          <section class="panel filters" aria-label="Aperçu des filtres">
            <label class="search-field" for="filtre-recherche"
              ><svg
                class="ui-icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <circle cx="10.5" cy="10.5" r="7" />
                <path d="m16 16 5 5" /></svg
              ><span class="sr-only">Rechercher un médecin</span
              ><input
                id="filtre-recherche"
                type="search"
                placeholder="Rechercher un médecin…"
                disabled
            /></label>
            <div class="field">
              <label for="filtre-specialite">Spécialité</label
              ><select id="filtre-specialite" disabled>
                <option>Tous</option>
                <option>Cardiologie</option>
                <option>Pediatrie</option>
                <option>Radiologie</option>
              </select>
            </div>
          </section>
          <div class="split-layout">
            <section class="panel catalogue-table" id="liste-medecins">
              <div
                class="table-wrap"
                tabindex="0"
                role="region"
                aria-label="Liste des medecins"
              >
                <table class="data-table">
                  <caption class="sr-only">
                    3 éléments
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Identifiant médecin</th>
                      <th scope="col">Nom</th>
                      <th scope="col">Postnom</th>
                      <th scope="col">Prénom</th>
                      <th scope="col">Spécialité</th>
                      <th scope="col">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><a href="#medecin-M001">M001</a></td>
                      <td>Mbuyi</td>
                      <td>Kalala</td>
                      <td>Nadia</td>
                      <td>Cardiologie</td>
                      <td class="action-cell">
                        <a
                          class="icon-btn"
                          href="#medecin-M001"
                          aria-label="Consulter Nadia Mbuyi Kalala"
                          ><svg
                            class="ui-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                          >
                            <circle cx="5" cy="12" r="1" />
                            <circle cx="12" cy="12" r="1" />
                            <circle cx="19" cy="12" r="1" /></svg
                        ></a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="#medecin-M002">M002</a></td>
                      <td>Mbuyi</td>
                      <td>Mukendi</td>
                      <td>Alain</td>
                      <td>Pediatrie</td>
                      <td class="action-cell">
                        <a
                          class="icon-btn"
                          href="#medecin-M002"
                          aria-label="Consulter Alain Mbuyi Mukendi"
                          ><svg
                            class="ui-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                          >
                            <circle cx="5" cy="12" r="1" />
                            <circle cx="12" cy="12" r="1" />
                            <circle cx="19" cy="12" r="1" /></svg
                        ></a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="#medecin-M003">M003</a></td>
                      <td>Mbuyi</td>
                      <td>Nsenga</td>
                      <td>Jean</td>
                      <td>Radiologie</td>
                      <td class="action-cell">
                        <a
                          class="icon-btn"
                          href="#medecin-M003"
                          aria-label="Consulter Jean Mbuyi Nsenga"
                          ><svg
                            class="ui-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                          >
                            <circle cx="5" cy="12" r="1" />
                            <circle cx="12" cy="12" r="1" />
                            <circle cx="19" cy="12" r="1" /></svg
                        ></a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="table-footer">
                <span>3 éléments</span>
              </div>
            </section>
            <aside class="record-details" aria-label="Fiches détaillées">
              <section
                class="panel record-detail default-detail"
                id="medecin-M001"
                aria-labelledby="titre-medecin-M001"
              >
                <div class="detail-header">
                  <div class="detail-person">
                    <span class="avatar" aria-hidden="true">AE</span>
                    <div>
                      <h2 id="titre-medecin-M001">Nadia Mbuyi Kalala</h2>
                      <p>Cardiologie</p>
                    </div>
                  </div>
                </div>
                <details class="native-disclosure" open>
                  <summary>Informations</summary>
                  <div class="disclosure-content">
                    <dl class="detail-list">
                      <div>
                        <dt>
                          <span>Identifiant médecin</span>
                        </dt>
                        <dd>M001</dd>
                      </div>
                      <div>
                        <dt><span>Nom</span></dt>
                        <dd>Mbuyi</dd>
                      </div>
                      <div>
                        <dt><span>Postnom</span></dt>
                        <dd>Kalala</dd>
                      </div>
                      <div>
                        <dt><span>Prénom</span></dt>
                        <dd>Nadia</dd>
                      </div>
                      <div>
                        <dt><span>Spécialité</span></dt>
                        <dd>Cardiologie</dd>
                      </div>
                    </dl>
                  </div>
                </details>
                <p class="detail-caption">
                  Les plages de planning ne garantissent pas qu’un créneau soit
                  libre.
                </p>
                <details class="native-disclosure">
                  <summary>Disponibilités (1)</summary>
                  <div class="disclosure-content">
                    <details class="native-disclosure">
                      <summary>DM1 · Jeudi · 08:00–17:00</summary>
                      <div class="disclosure-content">
                        <dl class="detail-list">
                          <div>
                            <dt>
                              <span>Référence</span>
                            </dt>
                            <dd>DM1</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Identifiant médecin</span>
                            </dt>
                            <dd>M001</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Jour</span>
                            </dt>
                            <dd>Jeudi</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de début</span>
                            </dt>
                            <dd>08:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de fin</span>
                            </dt>
                            <dd>17:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide du</span>
                            </dt>
                            <dd>2026-01-01</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide au</span>
                            </dt>
                            <dd>2026-12-31</dd>
                          </div>
                          <div>
                            <dt><span>Statut</span></dt>
                            <dd>Actif</dd>
                          </div>
                        </dl>
                        <details class="native-disclosure">
                          <summary>Modifier cette ligne</summary>
                          <div class="disclosure-content">
                            <fieldset class="static-fields">
                              <legend>Disponibilités</legend>
                              <div class="form-grid">
                                <div class="field">
                                  <label
                                    for="modifier-DM1-ID_Disponibilite_Medecin"
                                    >Référence</label
                                  ><input
                                    id="modifier-DM1-ID_Disponibilite_Medecin"
                                    name="ID_Disponibilite_Medecin"
                                    type="text"
                                    value="DM1"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-ID_Medecin"
                                    >Identifiant médecin</label
                                  ><input
                                    id="modifier-DM1-ID_Medecin"
                                    name="ID_Medecin"
                                    type="text"
                                    value="M001"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Jour_Semaine"
                                    >Jour</label
                                  ><select
                                    id="modifier-DM1-Jour_Semaine"
                                    name="Jour_Semaine"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Jeudi" selected>
                                      Jeudi
                                    </option>
                                  </select>
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Heure_Debut"
                                    >Heure de début</label
                                  ><input
                                    id="modifier-DM1-Heure_Debut"
                                    name="Heure_Debut"
                                    type="time"
                                    value="08:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Heure_Fin"
                                    >Heure de fin</label
                                  ><input
                                    id="modifier-DM1-Heure_Fin"
                                    name="Heure_Fin"
                                    type="time"
                                    value="17:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Valide_Du"
                                    >Valide du</label
                                  ><input
                                    id="modifier-DM1-Valide_Du"
                                    name="Valide_Du"
                                    type="date"
                                    value="2026-01-01"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Valide_Au"
                                    >Valide au</label
                                  ><input
                                    id="modifier-DM1-Valide_Au"
                                    name="Valide_Au"
                                    type="date"
                                    value="2026-12-31"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM1-Statut">Statut</label
                                  ><select
                                    id="modifier-DM1-Statut"
                                    name="Statut"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Actif" selected>
                                      Actif
                                    </option>
                                  </select>
                                </div>
                              </div>

                              <button
                                type="button"
                                class="btn btn-primary"
                                disabled
                              >
                                Enregistrer
                              </button>
                            </fieldset>
                          </div>
                        </details>
                      </div>
                    </details>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Disponibilités</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-ID_Disponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-ID_Disponibilite_Medecin"
                                name="ID_Disponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M001"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Jour_Semaine"
                                >Jour</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M001-Jour_Semaine"
                                name="Jour_Semaine"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Jeudi">Jeudi</option>
                              </select>
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Valide_Du"
                                >Valide du</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-Valide_Du"
                                name="Valide_Du"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Valide_Au"
                                >Valide au</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M001-Valide_Au"
                                name="Valide_Au"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M001-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M001-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Actif">Actif</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Indisponibilités et absences (0)</summary>
                  <div class="disclosure-content">
                    <p class="muted">
                      Aucune ligne renseignée pour cet identifiant.
                    </p>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Indisponibilités et absences</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-ID_Indisponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-ID_Indisponibilite_Medecin"
                                name="ID_Indisponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M001"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Date_Debut"
                                >Date de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-Date_Debut"
                                name="Date_Debut"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Date_Fin"
                                >Date de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-Date_Fin"
                                name="Date_Fin"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Motif"
                                >Motif</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M001-Motif"
                                name="Motif"
                                type="text"
                                value=""
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M001-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Indisponibilites_Medecins-M001-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Modifier les informations</summary>
                  <div class="disclosure-content">
                    <fieldset class="static-fields">
                      <legend>Informations du médecin</legend>
                      <div class="form-grid">
                        <div class="field">
                          <label for="modifier-M001-ID_Medecin"
                            >Identifiant médecin</label
                          ><input
                            id="modifier-M001-ID_Medecin"
                            name="ID_Medecin"
                            type="text"
                            value="M001"
                            readonly
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M001-Nom">Nom</label
                          ><input
                            id="modifier-M001-Nom"
                            name="Nom"
                            type="text"
                            value="Mbuyi"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M001-Postnom">Postnom</label
                          ><input
                            id="modifier-M001-Postnom"
                            name="Postnom"
                            type="text"
                            value="Kalala"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M001-Prenom">Prénom</label
                          ><input
                            id="modifier-M001-Prenom"
                            name="Prenom"
                            type="text"
                            value="Nadia"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M001-Specialite"
                            >Spécialité</label
                          ><select
                            id="modifier-M001-Specialite"
                            name="Specialite"
                          >
                            <option value="">Choisir</option>
                            <option value="Cardiologie" selected>
                              Cardiologie
                            </option>
                            <option value="Pediatrie">Pediatrie</option>
                            <option value="Radiologie">Radiologie</option>
                          </select>
                        </div>
                      </div>

                      <button type="button" class="btn btn-primary" disabled>
                        Enregistrer
                      </button>
                    </fieldset>
                  </div>
                </details>
              </section>
              <section
                class="panel record-detail"
                id="medecin-M002"
                aria-labelledby="titre-medecin-M002"
              >
                <div class="detail-header">
                  <div class="detail-person">
                    <span class="avatar" aria-hidden="true">BE</span>
                    <div>
                      <h2 id="titre-medecin-M002">Alain Mbuyi Mukendi</h2>
                      <p>Pediatrie</p>
                    </div>
                  </div>
                </div>
                <details class="native-disclosure" open>
                  <summary>Informations</summary>
                  <div class="disclosure-content">
                    <dl class="detail-list">
                      <div>
                        <dt>
                          <span>Identifiant médecin</span>
                        </dt>
                        <dd>M002</dd>
                      </div>
                      <div>
                        <dt><span>Nom</span></dt>
                        <dd>Mbuyi</dd>
                      </div>
                      <div>
                        <dt><span>Postnom</span></dt>
                        <dd>Mukendi</dd>
                      </div>
                      <div>
                        <dt><span>Prénom</span></dt>
                        <dd>Alain</dd>
                      </div>
                      <div>
                        <dt><span>Spécialité</span></dt>
                        <dd>Pediatrie</dd>
                      </div>
                    </dl>
                  </div>
                </details>
                <p class="detail-caption">
                  Les plages de planning ne garantissent pas qu’un créneau soit
                  libre.
                </p>
                <details class="native-disclosure">
                  <summary>Disponibilités (1)</summary>
                  <div class="disclosure-content">
                    <details class="native-disclosure">
                      <summary>DM2 · Jeudi · 08:00–17:00</summary>
                      <div class="disclosure-content">
                        <dl class="detail-list">
                          <div>
                            <dt>
                              <span>Référence</span>
                            </dt>
                            <dd>DM2</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Identifiant médecin</span>
                            </dt>
                            <dd>M002</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Jour</span>
                            </dt>
                            <dd>Jeudi</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de début</span>
                            </dt>
                            <dd>08:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de fin</span>
                            </dt>
                            <dd>17:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide du</span>
                            </dt>
                            <dd>2026-01-01</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide au</span>
                            </dt>
                            <dd>2026-12-31</dd>
                          </div>
                          <div>
                            <dt><span>Statut</span></dt>
                            <dd>Actif</dd>
                          </div>
                        </dl>
                        <details class="native-disclosure">
                          <summary>Modifier cette ligne</summary>
                          <div class="disclosure-content">
                            <fieldset class="static-fields">
                              <legend>Disponibilités</legend>
                              <div class="form-grid">
                                <div class="field">
                                  <label
                                    for="modifier-DM2-ID_Disponibilite_Medecin"
                                    >Référence</label
                                  ><input
                                    id="modifier-DM2-ID_Disponibilite_Medecin"
                                    name="ID_Disponibilite_Medecin"
                                    type="text"
                                    value="DM2"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-ID_Medecin"
                                    >Identifiant médecin</label
                                  ><input
                                    id="modifier-DM2-ID_Medecin"
                                    name="ID_Medecin"
                                    type="text"
                                    value="M002"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Jour_Semaine"
                                    >Jour</label
                                  ><select
                                    id="modifier-DM2-Jour_Semaine"
                                    name="Jour_Semaine"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Jeudi" selected>
                                      Jeudi
                                    </option>
                                  </select>
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Heure_Debut"
                                    >Heure de début</label
                                  ><input
                                    id="modifier-DM2-Heure_Debut"
                                    name="Heure_Debut"
                                    type="time"
                                    value="08:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Heure_Fin"
                                    >Heure de fin</label
                                  ><input
                                    id="modifier-DM2-Heure_Fin"
                                    name="Heure_Fin"
                                    type="time"
                                    value="17:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Valide_Du"
                                    >Valide du</label
                                  ><input
                                    id="modifier-DM2-Valide_Du"
                                    name="Valide_Du"
                                    type="date"
                                    value="2026-01-01"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Valide_Au"
                                    >Valide au</label
                                  ><input
                                    id="modifier-DM2-Valide_Au"
                                    name="Valide_Au"
                                    type="date"
                                    value="2026-12-31"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM2-Statut">Statut</label
                                  ><select
                                    id="modifier-DM2-Statut"
                                    name="Statut"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Actif" selected>
                                      Actif
                                    </option>
                                  </select>
                                </div>
                              </div>

                              <button
                                type="button"
                                class="btn btn-primary"
                                disabled
                              >
                                Enregistrer
                              </button>
                            </fieldset>
                          </div>
                        </details>
                      </div>
                    </details>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Disponibilités</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-ID_Disponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-ID_Disponibilite_Medecin"
                                name="ID_Disponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M002"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Jour_Semaine"
                                >Jour</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M002-Jour_Semaine"
                                name="Jour_Semaine"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Jeudi">Jeudi</option>
                              </select>
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Valide_Du"
                                >Valide du</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-Valide_Du"
                                name="Valide_Du"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Valide_Au"
                                >Valide au</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M002-Valide_Au"
                                name="Valide_Au"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M002-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M002-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Actif">Actif</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Indisponibilités et absences (0)</summary>
                  <div class="disclosure-content">
                    <p class="muted">
                      Aucune ligne renseignée pour cet identifiant.
                    </p>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Indisponibilités et absences</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-ID_Indisponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-ID_Indisponibilite_Medecin"
                                name="ID_Indisponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M002"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Date_Debut"
                                >Date de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-Date_Debut"
                                name="Date_Debut"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Date_Fin"
                                >Date de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-Date_Fin"
                                name="Date_Fin"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Motif"
                                >Motif</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M002-Motif"
                                name="Motif"
                                type="text"
                                value=""
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M002-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Indisponibilites_Medecins-M002-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Modifier les informations</summary>
                  <div class="disclosure-content">
                    <fieldset class="static-fields">
                      <legend>Informations du médecin</legend>
                      <div class="form-grid">
                        <div class="field">
                          <label for="modifier-M002-ID_Medecin"
                            >Identifiant médecin</label
                          ><input
                            id="modifier-M002-ID_Medecin"
                            name="ID_Medecin"
                            type="text"
                            value="M002"
                            readonly
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M002-Nom">Nom</label
                          ><input
                            id="modifier-M002-Nom"
                            name="Nom"
                            type="text"
                            value="Mbuyi"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M002-Postnom">Postnom</label
                          ><input
                            id="modifier-M002-Postnom"
                            name="Postnom"
                            type="text"
                            value="Mukendi"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M002-Prenom">Prénom</label
                          ><input
                            id="modifier-M002-Prenom"
                            name="Prenom"
                            type="text"
                            value="Alain"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M002-Specialite"
                            >Spécialité</label
                          ><select
                            id="modifier-M002-Specialite"
                            name="Specialite"
                          >
                            <option value="">Choisir</option>
                            <option value="Cardiologie">Cardiologie</option>
                            <option value="Pediatrie" selected>
                              Pediatrie
                            </option>
                            <option value="Radiologie">Radiologie</option>
                          </select>
                        </div>
                      </div>

                      <button type="button" class="btn btn-primary" disabled>
                        Enregistrer
                      </button>
                    </fieldset>
                  </div>
                </details>
              </section>
              <section
                class="panel record-detail"
                id="medecin-M003"
                aria-labelledby="titre-medecin-M003"
              >
                <div class="detail-header">
                  <div class="detail-person">
                    <span class="avatar" aria-hidden="true">CE</span>
                    <div>
                      <h2 id="titre-medecin-M003">Jean Mbuyi Nsenga</h2>
                      <p>Radiologie</p>
                    </div>
                  </div>
                </div>
                <details class="native-disclosure" open>
                  <summary>Informations</summary>
                  <div class="disclosure-content">
                    <dl class="detail-list">
                      <div>
                        <dt>
                          <span>Identifiant médecin</span>
                        </dt>
                        <dd>M003</dd>
                      </div>
                      <div>
                        <dt><span>Nom</span></dt>
                        <dd>Mbuyi</dd>
                      </div>
                      <div>
                        <dt><span>Postnom</span></dt>
                        <dd>Nsenga</dd>
                      </div>
                      <div>
                        <dt><span>Prénom</span></dt>
                        <dd>Jean</dd>
                      </div>
                      <div>
                        <dt><span>Spécialité</span></dt>
                        <dd>Radiologie</dd>
                      </div>
                    </dl>
                  </div>
                </details>
                <p class="detail-caption">
                  Les plages de planning ne garantissent pas qu’un créneau soit
                  libre.
                </p>
                <details class="native-disclosure">
                  <summary>Disponibilités (1)</summary>
                  <div class="disclosure-content">
                    <details class="native-disclosure">
                      <summary>DM3 · Jeudi · 08:00–17:00</summary>
                      <div class="disclosure-content">
                        <dl class="detail-list">
                          <div>
                            <dt>
                              <span>Référence</span>
                            </dt>
                            <dd>DM3</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Identifiant médecin</span>
                            </dt>
                            <dd>M003</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Jour</span>
                            </dt>
                            <dd>Jeudi</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de début</span>
                            </dt>
                            <dd>08:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Heure de fin</span>
                            </dt>
                            <dd>17:00</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide du</span>
                            </dt>
                            <dd>2026-01-01</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Valide au</span>
                            </dt>
                            <dd>2026-12-31</dd>
                          </div>
                          <div>
                            <dt><span>Statut</span></dt>
                            <dd>Actif</dd>
                          </div>
                        </dl>
                        <details class="native-disclosure">
                          <summary>Modifier cette ligne</summary>
                          <div class="disclosure-content">
                            <fieldset class="static-fields">
                              <legend>Disponibilités</legend>
                              <div class="form-grid">
                                <div class="field">
                                  <label
                                    for="modifier-DM3-ID_Disponibilite_Medecin"
                                    >Référence</label
                                  ><input
                                    id="modifier-DM3-ID_Disponibilite_Medecin"
                                    name="ID_Disponibilite_Medecin"
                                    type="text"
                                    value="DM3"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-ID_Medecin"
                                    >Identifiant médecin</label
                                  ><input
                                    id="modifier-DM3-ID_Medecin"
                                    name="ID_Medecin"
                                    type="text"
                                    value="M003"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Jour_Semaine"
                                    >Jour</label
                                  ><select
                                    id="modifier-DM3-Jour_Semaine"
                                    name="Jour_Semaine"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Jeudi" selected>
                                      Jeudi
                                    </option>
                                  </select>
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Heure_Debut"
                                    >Heure de début</label
                                  ><input
                                    id="modifier-DM3-Heure_Debut"
                                    name="Heure_Debut"
                                    type="time"
                                    value="08:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Heure_Fin"
                                    >Heure de fin</label
                                  ><input
                                    id="modifier-DM3-Heure_Fin"
                                    name="Heure_Fin"
                                    type="time"
                                    value="17:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Valide_Du"
                                    >Valide du</label
                                  ><input
                                    id="modifier-DM3-Valide_Du"
                                    name="Valide_Du"
                                    type="date"
                                    value="2026-01-01"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Valide_Au"
                                    >Valide au</label
                                  ><input
                                    id="modifier-DM3-Valide_Au"
                                    name="Valide_Au"
                                    type="date"
                                    value="2026-12-31"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DM3-Statut">Statut</label
                                  ><select
                                    id="modifier-DM3-Statut"
                                    name="Statut"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Actif" selected>
                                      Actif
                                    </option>
                                  </select>
                                </div>
                              </div>

                              <button
                                type="button"
                                class="btn btn-primary"
                                disabled
                              >
                                Enregistrer
                              </button>
                            </fieldset>
                          </div>
                        </details>
                      </div>
                    </details>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Disponibilités</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-ID_Disponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-ID_Disponibilite_Medecin"
                                name="ID_Disponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M003"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Jour_Semaine"
                                >Jour</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M003-Jour_Semaine"
                                name="Jour_Semaine"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Jeudi">Jeudi</option>
                              </select>
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Valide_Du"
                                >Valide du</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-Valide_Du"
                                name="Valide_Du"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Valide_Au"
                                >Valide au</label
                              ><input
                                id="ajout-Disponibilites_Medecins-M003-Valide_Au"
                                name="Valide_Au"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Medecins-M003-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Disponibilites_Medecins-M003-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Actif">Actif</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Indisponibilités et absences (0)</summary>
                  <div class="disclosure-content">
                    <p class="muted">
                      Aucune ligne renseignée pour cet identifiant.
                    </p>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Indisponibilités et absences</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-ID_Indisponibilite_Medecin"
                                >Référence</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-ID_Indisponibilite_Medecin"
                                name="ID_Indisponibilite_Medecin"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-ID_Medecin"
                                >Identifiant médecin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-ID_Medecin"
                                name="ID_Medecin"
                                type="text"
                                value="M003"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Date_Debut"
                                >Date de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-Date_Debut"
                                name="Date_Debut"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Date_Fin"
                                >Date de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-Date_Fin"
                                name="Date_Fin"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Motif"
                                >Motif</label
                              ><input
                                id="ajout-Indisponibilites_Medecins-M003-Motif"
                                name="Motif"
                                type="text"
                                value=""
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Medecins-M003-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Indisponibilites_Medecins-M003-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                              </select>
                            </div>
                          </div>

                          <button
                            type="button"
                            class="btn btn-primary"
                            disabled
                          >
                            Enregistrer
                          </button>
                        </fieldset>
                      </div>
                    </details>
                  </div>
                </details>
                <details class="native-disclosure">
                  <summary>Modifier les informations</summary>
                  <div class="disclosure-content">
                    <fieldset class="static-fields">
                      <legend>Informations du médecin</legend>
                      <div class="form-grid">
                        <div class="field">
                          <label for="modifier-M003-ID_Medecin"
                            >Identifiant médecin</label
                          ><input
                            id="modifier-M003-ID_Medecin"
                            name="ID_Medecin"
                            type="text"
                            value="M003"
                            readonly
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M003-Nom">Nom</label
                          ><input
                            id="modifier-M003-Nom"
                            name="Nom"
                            type="text"
                            value="Mbuyi"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M003-Postnom">Postnom</label
                          ><input
                            id="modifier-M003-Postnom"
                            name="Postnom"
                            type="text"
                            value="Nsenga"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M003-Prenom">Prénom</label
                          ><input
                            id="modifier-M003-Prenom"
                            name="Prenom"
                            type="text"
                            value="Jean"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-M003-Specialite"
                            >Spécialité</label
                          ><select
                            id="modifier-M003-Specialite"
                            name="Specialite"
                          >
                            <option value="">Choisir</option>
                            <option value="Cardiologie">Cardiologie</option>
                            <option value="Pediatrie">Pediatrie</option>
                            <option value="Radiologie" selected>
                              Radiologie
                            </option>
                          </select>
                        </div>
                      </div>

                      <button type="button" class="btn btn-primary" disabled>
                        Enregistrer
                      </button>
                    </fieldset>
                  </div>
                </details>
              </section>
            </aside>
          </div>
          <section class="panel prepared-addition">
            <details class="native-disclosure" id="ajouter" open>
              <summary>Ajouter un médecin</summary>
              <div class="disclosure-content">
                <fieldset class="static-fields">
                  <legend>Informations du médecin</legend>
                  <div class="form-grid">
                    <div class="field">
                      <label for="ajout-medecin-ID_Medecin"
                        >Identifiant médecin</label
                      ><input
                        id="ajout-medecin-ID_Medecin"
                        name="ID_Medecin"
                        type="text"
                        value=""
                        readonly
                        placeholder="Attribué lors de l’enregistrement"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-medecin-Nom">Nom</label
                      ><input
                        id="ajout-medecin-Nom"
                        name="Nom"
                        type="text"
                        value=""
                        maxlength="250"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-medecin-Postnom">Postnom</label
                      ><input
                        id="ajout-medecin-Postnom"
                        name="Postnom"
                        type="text"
                        value=""
                        maxlength="250"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-medecin-Prenom">Prénom</label
                      ><input
                        id="ajout-medecin-Prenom"
                        name="Prenom"
                        type="text"
                        value=""
                        maxlength="250"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-medecin-Specialite">Spécialité</label
                      ><select id="ajout-medecin-Specialite" name="Specialite">
                        <option value="" selected>Choisir</option>
                        <option value="Cardiologie">Cardiologie</option>
                        <option value="Pediatrie">Pediatrie</option>
                        <option value="Radiologie">Radiologie</option>
                      </select>
                    </div>
                  </div>

                  <button type="button" class="btn btn-primary" disabled>
                    Enregistrer
                  </button>
                </fieldset>
              </div>
            </details>
          </section>
        </div>
      </main>
