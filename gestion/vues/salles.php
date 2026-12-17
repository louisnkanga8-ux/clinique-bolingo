<main id="contenu" tabindex="-1">
        <div class="management-heading">
          <div>
            <p class="section-label">SALLES</p>
            <h1>Gestion des salles</h1>
            <p class="heading-description">
              Consultez les salles et leurs équipements.
            </p>
          </div>
          <p class="breadcrumb">
            <a href="?page=accueil">Accueil</a
            ><span aria-hidden="true">›</span>Salles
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
              >Ajouter une salle</a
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
                  <path d="M4 21V3h14v18M4 21h17M8 21V6h7v15m-3-8v2" /></svg
              ></span>
              <div>
                <strong>2</strong>
                <p>Salles</p>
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
                <strong>2</strong>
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
                <strong>2</strong>
                <p>Équipements distincts</p>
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
              ><span class="sr-only">Rechercher une salle</span
              ><input
                id="filtre-recherche"
                type="search"
                placeholder="Rechercher une salle…"
                disabled
            /></label>
            <div class="field">
              <label for="filtre-equipement">Équipement</label
              ><select id="filtre-equipement" disabled>
                <option>Tous</option>
                <option>Table d’examen</option>
                <option>Échographe</option>
              </select>
            </div>
          </section>
          <div class="split-layout">
            <section class="panel catalogue-table" id="liste-salles">
              <div
                class="table-wrap"
                tabindex="0"
                role="region"
                aria-label="Liste des salles"
              >
                <table class="data-table">
                  <caption class="sr-only">
                    2 éléments
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Identifiant salle</th>
                      <th scope="col">Salle</th>
                      <th scope="col">Équipement</th>
                      <th scope="col">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><a href="#salle-S001">S001</a></td>
                      <td>Salle 1</td>
                      <td>Table d’examen</td>
                      <td class="action-cell">
                        <a
                          class="icon-btn"
                          href="#salle-S001"
                          aria-label="Consulter Salle 1"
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
                      <td><a href="#salle-S002">S002</a></td>
                      <td>Salle 2</td>
                      <td>Échographe</td>
                      <td class="action-cell">
                        <a
                          class="icon-btn"
                          href="#salle-S002"
                          aria-label="Consulter Salle 2"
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
                <span>2 éléments</span>
              </div>
            </section>
            <aside class="record-details" aria-label="Fiches détaillées">
              <section
                class="panel record-detail default-detail"
                id="salle-S001"
                aria-labelledby="titre-salle-S001"
              >
                <div class="detail-header">
                  <div class="detail-person">
                    <span class="specialty-icon large tone-blue"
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
                          d="M4 21V3h14v18M4 21h17M8 21V6h7v15m-3-8v2"
                        /></svg
                    ></span>
                    <div>
                      <h2 id="titre-salle-S001">Salle 1</h2>
                      <p>S001</p>
                    </div>
                  </div>
                </div>
                <details class="native-disclosure" open>
                  <summary>Informations</summary>
                  <div class="disclosure-content">
                    <dl class="detail-list">
                      <div>
                        <dt>
                          <span>Identifiant salle</span>
                        </dt>
                        <dd>S001</dd>
                      </div>
                      <div>
                        <dt><span>Salle</span></dt>
                        <dd>Salle 1</dd>
                      </div>
                      <div>
                        <dt><span>Équipement</span></dt>
                        <dd>Table d’examen</dd>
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
                      <summary>DS1 · Jeudi · 08:00–17:00</summary>
                      <div class="disclosure-content">
                        <dl class="detail-list">
                          <div>
                            <dt>
                              <span>Référence</span>
                            </dt>
                            <dd>DS1</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Identifiant salle</span>
                            </dt>
                            <dd>S001</dd>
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
                            <dd>Ouverte</dd>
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
                                    for="modifier-DS1-ID_Disponibilite_Salle"
                                    >Référence</label
                                  ><input
                                    id="modifier-DS1-ID_Disponibilite_Salle"
                                    name="ID_Disponibilite_Salle"
                                    type="text"
                                    value="DS1"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-ID_Salle"
                                    >Identifiant salle</label
                                  ><input
                                    id="modifier-DS1-ID_Salle"
                                    name="ID_Salle"
                                    type="text"
                                    value="S001"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Jour_Semaine"
                                    >Jour</label
                                  ><select
                                    id="modifier-DS1-Jour_Semaine"
                                    name="Jour_Semaine"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Jeudi" selected>
                                      Jeudi
                                    </option>
                                  </select>
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Heure_Debut"
                                    >Heure de début</label
                                  ><input
                                    id="modifier-DS1-Heure_Debut"
                                    name="Heure_Debut"
                                    type="time"
                                    value="08:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Heure_Fin"
                                    >Heure de fin</label
                                  ><input
                                    id="modifier-DS1-Heure_Fin"
                                    name="Heure_Fin"
                                    type="time"
                                    value="17:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Valide_Du"
                                    >Valide du</label
                                  ><input
                                    id="modifier-DS1-Valide_Du"
                                    name="Valide_Du"
                                    type="date"
                                    value="2026-01-01"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Valide_Au"
                                    >Valide au</label
                                  ><input
                                    id="modifier-DS1-Valide_Au"
                                    name="Valide_Au"
                                    type="date"
                                    value="2026-12-31"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS1-Statut">Statut</label
                                  ><select
                                    id="modifier-DS1-Statut"
                                    name="Statut"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Ouverte" selected>
                                      Ouverte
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
                                for="ajout-Disponibilites_Salles-S001-ID_Disponibilite_Salle"
                                >Référence</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-ID_Disponibilite_Salle"
                                name="ID_Disponibilite_Salle"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-ID_Salle"
                                >Identifiant salle</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-ID_Salle"
                                name="ID_Salle"
                                type="text"
                                value="S001"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Jour_Semaine"
                                >Jour</label
                              ><select
                                id="ajout-Disponibilites_Salles-S001-Jour_Semaine"
                                name="Jour_Semaine"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Jeudi">Jeudi</option>
                              </select>
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Valide_Du"
                                >Valide du</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-Valide_Du"
                                name="Valide_Du"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Valide_Au"
                                >Valide au</label
                              ><input
                                id="ajout-Disponibilites_Salles-S001-Valide_Au"
                                name="Valide_Au"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S001-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Disponibilites_Salles-S001-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Ouverte">Ouverte</option>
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
                  <summary>Indisponibilités (0)</summary>
                  <div class="disclosure-content">
                    <p class="muted">
                      Aucune ligne renseignée pour cet identifiant.
                    </p>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Indisponibilités</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-ID_Indisponibilite_Salle"
                                >Référence</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-ID_Indisponibilite_Salle"
                                name="ID_Indisponibilite_Salle"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-ID_Salle"
                                >Identifiant salle</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-ID_Salle"
                                name="ID_Salle"
                                type="text"
                                value="S001"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Date_Debut"
                                >Date de début</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-Date_Debut"
                                name="Date_Debut"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Date_Fin"
                                >Date de fin</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-Date_Fin"
                                name="Date_Fin"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Motif"
                                >Motif</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S001-Motif"
                                name="Motif"
                                type="text"
                                value=""
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S001-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Indisponibilites_Salles-S001-Statut"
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
                      <legend>Informations de la salle</legend>
                      <div class="form-grid">
                        <div class="field">
                          <label for="modifier-S001-ID_Salle"
                            >Identifiant salle</label
                          ><input
                            id="modifier-S001-ID_Salle"
                            name="ID_Salle"
                            type="text"
                            value="S001"
                            readonly
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-S001-Salle">Salle</label
                          ><input
                            id="modifier-S001-Salle"
                            name="Salle"
                            type="text"
                            value="Salle 1"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-S001-Equipement"
                            >Équipement</label
                          ><input
                            id="modifier-S001-Equipement"
                            name="Equipement"
                            type="text"
                            value="Table d’examen"
                            maxlength="250"
                          />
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
                id="salle-S002"
                aria-labelledby="titre-salle-S002"
              >
                <div class="detail-header">
                  <div class="detail-person">
                    <span class="specialty-icon large tone-blue"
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
                          d="M4 21V3h14v18M4 21h17M8 21V6h7v15m-3-8v2"
                        /></svg
                    ></span>
                    <div>
                      <h2 id="titre-salle-S002">Salle 2</h2>
                      <p>S002</p>
                    </div>
                  </div>
                </div>
                <details class="native-disclosure" open>
                  <summary>Informations</summary>
                  <div class="disclosure-content">
                    <dl class="detail-list">
                      <div>
                        <dt>
                          <span>Identifiant salle</span>
                        </dt>
                        <dd>S002</dd>
                      </div>
                      <div>
                        <dt><span>Salle</span></dt>
                        <dd>Salle 2</dd>
                      </div>
                      <div>
                        <dt><span>Équipement</span></dt>
                        <dd>Échographe</dd>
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
                      <summary>DS2 · Jeudi · 08:00–17:00</summary>
                      <div class="disclosure-content">
                        <dl class="detail-list">
                          <div>
                            <dt>
                              <span>Référence</span>
                            </dt>
                            <dd>DS2</dd>
                          </div>
                          <div>
                            <dt>
                              <span>Identifiant salle</span>
                            </dt>
                            <dd>S002</dd>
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
                            <dd>Ouverte</dd>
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
                                    for="modifier-DS2-ID_Disponibilite_Salle"
                                    >Référence</label
                                  ><input
                                    id="modifier-DS2-ID_Disponibilite_Salle"
                                    name="ID_Disponibilite_Salle"
                                    type="text"
                                    value="DS2"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-ID_Salle"
                                    >Identifiant salle</label
                                  ><input
                                    id="modifier-DS2-ID_Salle"
                                    name="ID_Salle"
                                    type="text"
                                    value="S002"
                                    readonly
                                    maxlength="250"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Jour_Semaine"
                                    >Jour</label
                                  ><select
                                    id="modifier-DS2-Jour_Semaine"
                                    name="Jour_Semaine"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Jeudi" selected>
                                      Jeudi
                                    </option>
                                  </select>
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Heure_Debut"
                                    >Heure de début</label
                                  ><input
                                    id="modifier-DS2-Heure_Debut"
                                    name="Heure_Debut"
                                    type="time"
                                    value="08:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Heure_Fin"
                                    >Heure de fin</label
                                  ><input
                                    id="modifier-DS2-Heure_Fin"
                                    name="Heure_Fin"
                                    type="time"
                                    value="17:00"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Valide_Du"
                                    >Valide du</label
                                  ><input
                                    id="modifier-DS2-Valide_Du"
                                    name="Valide_Du"
                                    type="date"
                                    value="2026-01-01"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Valide_Au"
                                    >Valide au</label
                                  ><input
                                    id="modifier-DS2-Valide_Au"
                                    name="Valide_Au"
                                    type="date"
                                    value="2026-12-31"
                                  />
                                </div>
                                <div class="field">
                                  <label for="modifier-DS2-Statut">Statut</label
                                  ><select
                                    id="modifier-DS2-Statut"
                                    name="Statut"
                                  >
                                    <option value="">Choisir</option>
                                    <option value="Ouverte" selected>
                                      Ouverte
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
                                for="ajout-Disponibilites_Salles-S002-ID_Disponibilite_Salle"
                                >Référence</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-ID_Disponibilite_Salle"
                                name="ID_Disponibilite_Salle"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-ID_Salle"
                                >Identifiant salle</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-ID_Salle"
                                name="ID_Salle"
                                type="text"
                                value="S002"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Jour_Semaine"
                                >Jour</label
                              ><select
                                id="ajout-Disponibilites_Salles-S002-Jour_Semaine"
                                name="Jour_Semaine"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Jeudi">Jeudi</option>
                              </select>
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Valide_Du"
                                >Valide du</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-Valide_Du"
                                name="Valide_Du"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Valide_Au"
                                >Valide au</label
                              ><input
                                id="ajout-Disponibilites_Salles-S002-Valide_Au"
                                name="Valide_Au"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Disponibilites_Salles-S002-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Disponibilites_Salles-S002-Statut"
                                name="Statut"
                              >
                                <option value="" selected>Choisir</option>
                                <option value="Ouverte">Ouverte</option>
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
                  <summary>Indisponibilités (0)</summary>
                  <div class="disclosure-content">
                    <p class="muted">
                      Aucune ligne renseignée pour cet identifiant.
                    </p>
                    <details class="native-disclosure">
                      <summary>Ajouter une période</summary>
                      <div class="disclosure-content">
                        <fieldset class="static-fields">
                          <legend>Indisponibilités</legend>
                          <div class="form-grid">
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-ID_Indisponibilite_Salle"
                                >Référence</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-ID_Indisponibilite_Salle"
                                name="ID_Indisponibilite_Salle"
                                type="text"
                                value=""
                                readonly
                                placeholder="Attribué lors de l’enregistrement"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-ID_Salle"
                                >Identifiant salle</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-ID_Salle"
                                name="ID_Salle"
                                type="text"
                                value="S002"
                                readonly
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Date_Debut"
                                >Date de début</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-Date_Debut"
                                name="Date_Debut"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Date_Fin"
                                >Date de fin</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-Date_Fin"
                                name="Date_Fin"
                                type="date"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Heure_Debut"
                                >Heure de début</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-Heure_Debut"
                                name="Heure_Debut"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Heure_Fin"
                                >Heure de fin</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-Heure_Fin"
                                name="Heure_Fin"
                                type="time"
                                value=""
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Motif"
                                >Motif</label
                              ><input
                                id="ajout-Indisponibilites_Salles-S002-Motif"
                                name="Motif"
                                type="text"
                                value=""
                                maxlength="250"
                              />
                            </div>
                            <div class="field">
                              <label
                                for="ajout-Indisponibilites_Salles-S002-Statut"
                                >Statut</label
                              ><select
                                id="ajout-Indisponibilites_Salles-S002-Statut"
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
                      <legend>Informations de la salle</legend>
                      <div class="form-grid">
                        <div class="field">
                          <label for="modifier-S002-ID_Salle"
                            >Identifiant salle</label
                          ><input
                            id="modifier-S002-ID_Salle"
                            name="ID_Salle"
                            type="text"
                            value="S002"
                            readonly
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-S002-Salle">Salle</label
                          ><input
                            id="modifier-S002-Salle"
                            name="Salle"
                            type="text"
                            value="Salle 2"
                            maxlength="250"
                          />
                        </div>
                        <div class="field">
                          <label for="modifier-S002-Equipement"
                            >Équipement</label
                          ><input
                            id="modifier-S002-Equipement"
                            name="Equipement"
                            type="text"
                            value="Échographe"
                            maxlength="250"
                          />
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
              <summary>Ajouter une salle</summary>
              <div class="disclosure-content">
                <fieldset class="static-fields">
                  <legend>Informations de la salle</legend>
                  <div class="form-grid">
                    <div class="field">
                      <label for="ajout-salle-ID_Salle">Identifiant salle</label
                      ><input
                        id="ajout-salle-ID_Salle"
                        name="ID_Salle"
                        type="text"
                        value=""
                        readonly
                        placeholder="Attribué lors de l’enregistrement"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-salle-Salle">Salle</label
                      ><input
                        id="ajout-salle-Salle"
                        name="Salle"
                        type="text"
                        value=""
                        maxlength="250"
                      />
                    </div>
                    <div class="field">
                      <label for="ajout-salle-Equipement">Équipement</label
                      ><input
                        id="ajout-salle-Equipement"
                        name="Equipement"
                        type="text"
                        value=""
                        maxlength="250"
                      />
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
