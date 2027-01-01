<?php
/** @var array $_ */
?>
<div id="ppi-tours-app" data-music="<?php p(\OC::$server->get(\OCP\IURLGenerator::class)->linkTo('photosphere_photos_integration', 'audio/')); ?>"
     data-global-settings-url="<?php p($_['globalSettingsUrl']); ?>"
     data-start-pages-url="<?php p($_['startPagesUrl']); ?>"
     data-api-url="<?php p($_['apiUrl']); ?>"
     data-files-url="<?php p($_['filesUrl']); ?>"
     data-picker-tags-url="<?php p($_['pickerTagsUrl']); ?>"
     data-picker-preferences-url="<?php p($_['pickerPreferencesUrl']); ?>"
     data-picker-panorama-only="<?php p($_['pickerPanoramaOnly'] ? '1' : '0'); ?>"
     data-image-url="<?php p($_['imageUrl']); ?>"
     data-watermark-library-url="<?php p($_['watermarkLibraryUrl']); ?>"
     data-watermark-thumbnail-url="<?php p($_['watermarkThumbnailUrl']); ?>"
     style="width:100%;max-width:1040px;min-width:0;box-sizing:border-box;margin:22px auto;padding:0 20px 50px;font-family:system-ui,sans-serif;">
  <div class="ppi-tour-intro">
  <header class="ppi-tour-intro-header">
    <span id="ppi-section-icon" style="font-size:36px" aria-hidden="true">🌐</span>
    <div class="ppi-tour-intro-heading"><h1 id="ppi-section-heading" style="font-size:26px;font-weight:700;margin:0">Meine 360°-Touren</h1>
      <p id="ppi-section-subtitle" style="margin:4px 0 0;color:var(--color-text-maxcontrast)">Touren aus deinen Nextcloud-Panoramen zusammenstellen</p></div>
    <button class="primary" id="ppi-tour-create" type="button">+ Neue Tour erstellen</button>
    <button class="primary" id="ppi-start-page-create" type="button" hidden>+ Neue Startseite</button>
    <button id="ppi-global-settings-open" type="button" aria-label="Globale Einstellungen öffnen" title="Globale Einstellungen" hidden>⚙</button>

<!-- PPI FEEDBACK HEADER V1 -->

<div id="ppi-feedback-header">

  <button id="ppi-feedback-open"
          type="button"
          title="Hilfe und Feedback"
          aria-label="Hilfe und Feedback"
          aria-expanded="false"
          aria-controls="ppi-feedback-panel">

    <svg viewBox="0 0 24 24"
         width="25" height="25"
         fill="none" stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         aria-hidden="true">
      <circle cx="12" cy="12" r="9"/>
      <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 2-2.5 2-2.5 4"/>
      <path d="M12 16h.01"/>
    </svg>

  </button>

  <div id="ppi-feedback-panel"
       role="region"
       aria-labelledby="ppi-feedback-title"
       hidden>

    <strong id="ppi-feedback-title">
      Hilfe &amp; Feedback
    </strong>

    <button id="ps-feedback-editor" type="button">Feedback per E-Mail</button>
    <div class="ppi-feedback-divider"></div>


    <a href="https://github.com/napoweb/photosphere_photos_integration/issues/new?template=bug_report.yml"
       target="_blank"
       rel="noopener noreferrer"
       referrerpolicy="no-referrer">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <rect x="7" y="7" width="10" height="13" rx="5"/><path d="M9 7V5a3 3 0 0 1 6 0v2M3 9h4M17 9h4M3 15h4M17 15h4M12 11v9"/>
      </svg>
      <span>Fehler melden</span>
      <svg class="ppi-feedback-external"
viewBox="0 0 24 24" aria-hidden="true">
<path d="M13 5h6v6M19 5l-9 9M19 13v6H5V5h6"/>
</svg>
    </a>

    <a href="https://github.com/napoweb/photosphere_photos_integration/issues/new?template=feature_request.yml"
       target="_blank"
       rel="noopener noreferrer"
       referrerpolicy="no-referrer">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M9 18h6M10 22h4M9 15a6 6 0 1 1 6 0v3H9z"/>
      </svg>
      <span>Funktionen vorschlagen</span>
      <svg class="ppi-feedback-external"
viewBox="0 0 24 24" aria-hidden="true">
<path d="M13 5h6v6M19 5l-9 9M19 13v6H5V5h6"/>
</svg>
    </a>

    <!-- PPI FEEDBACK COMMUNITY V1.1 -->

    <a href="https://github.com/napoweb/photosphere_photos_integration/discussions"
       target="_blank"
       rel="noopener noreferrer"
       referrerpolicy="no-referrer">

      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M15 3H5a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3h1v4l4-4h5a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Z"/>
        <path d="M21 8v9a3 3 0 0 1-3 3h-4"/>
        <path d="M6 7h8M6 11h5"/>
      </svg>

      <span>Photo Sphere Community</span>

      <svg class="ppi-feedback-external"
           viewBox="0 0 24 24" aria-hidden="true">
        <path d="M13 5h6v6M19 5l-9 9M19 13v6H5V5h6"/>
      </svg>

    </a>

    <!-- END PPI FEEDBACK COMMUNITY V1.1 -->

    <div class="ppi-feedback-divider"></div>
    <a href="https://github.com/napoweb/photosphere_photos_integration"
       target="_blank"
       rel="noopener noreferrer"
       referrerpolicy="no-referrer">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M8 6l-6 6 6 6M16 6l6 6-6 6M14 4l-4 16"/>
      </svg>
      <span>GitHub-Projekt</span>
      <svg class="ppi-feedback-external"
viewBox="0 0 24 24" aria-hidden="true">
<path d="M13 5h6v6M19 5l-9 9M19 13v6H5V5h6"/>
</svg>
    </a>


    <div class="ppi-feedback-divider"></div>

    <div class="ppi-feedback-footer">

      <strong>Photo Sphere – 360° Panorama</strong>

      <?php
        $ppiFeedbackVersion = \OCP\Server::get(
            \OCP\App\IAppManager::class
        )->getAppVersion('photosphere_photos_integration');
      ?>

      <span>Version <?php p($ppiFeedbackVersion); ?></span>

    </div>

  </div>

</div>

<!-- END PPI FEEDBACK HEADER V1 -->


  </header>
  <p id="ppi-tour-message" role="status" aria-live="polite" hidden></p>
  </div>
  <div id="ppi-global-settings-backdrop" class="ppi-global-settings-backdrop" hidden>
    <section id="ppi-global-settings-dialog" class="ppi-global-settings-dialog" role="dialog" aria-modal="true" aria-labelledby="ppi-global-settings-title" tabindex="-1">
      <header class="ppi-global-settings-header">
        <h2 id="ppi-global-settings-title">⚙ Globale Einstellungen</h2>
        <button id="ppi-global-settings-close" type="button" aria-label="Einstellungen schließen" title="Schließen">✕</button>
      </header>
      <p>Diese Einstellungen gelten für alle deine 360°-Touren und Startseiten.</p>

      <!-- PPI APPEARANCE SETTINGS V1 -->

      <fieldset class="ppi-global-appearance-fields">

        <legend>Erscheinungsbild</legend>

        <small>
          Wähle das Farbschema der Photo-Sphere-Oberfläche.
        </small>

        <div class="ppi-appearance-choices">

          <label class="ppi-appearance-choice">

            <input type="radio"
                   name="ppi-global-appearance"
                   value="light">

            <span class="ppi-appearance-card">

              <span class="ppi-appearance-preview ppi-appearance-light"
                    aria-hidden="true">

                <i class="ppi-appearance-preview-header"></i>

                <span class="ppi-appearance-preview-grid">
                  <i></i><i></i><i></i><i></i>
                </span>

              </span>

              <span class="ppi-appearance-caption">

                <svg viewBox="0 0 24 24"
                     width="18" height="18"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     aria-hidden="true">

                  <circle cx="12" cy="12" r="4"/>
                  <path d="M12 2v3M12 19v3M2 12h3M19 12h3
                           M4.9 4.9L7 7M17 17l2.1 2.1
                           M4.9 19.1L7 17M17 7l2.1-2.1"/>

                </svg>

                <strong>Hell</strong>

              </span>

            </span>

          </label>

          <label class="ppi-appearance-choice">

            <input type="radio"
                   name="ppi-global-appearance"
                   value="dark">

            <span class="ppi-appearance-card">

              <span class="ppi-appearance-preview ppi-appearance-dark"
                    aria-hidden="true">

                <i class="ppi-appearance-preview-header"></i>

                <span class="ppi-appearance-preview-grid">
                  <i></i><i></i><i></i><i></i>
                </span>

              </span>

              <span class="ppi-appearance-caption">

                <svg viewBox="0 0 24 24"
                     width="18" height="18"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                  <path d="M20.9 13.35A9 9 0 0 1
                           10.65 3.1 9 9 0 1 0 20.9 13.35Z"/>

                </svg>

                <strong>Dunkel</strong>

              </span>

            </span>

          </label>

          <label class="ppi-appearance-choice">

            <input type="radio"
                   name="ppi-global-appearance"
                   value="auto" checked>

            <span class="ppi-appearance-card">

              <span class="ppi-appearance-preview ppi-appearance-auto"
                    aria-hidden="true">

                <i class="ppi-appearance-preview-header"></i>

                <span class="ppi-appearance-preview-grid">
                  <i></i><i></i><i></i><i></i>
                </span>

              </span>

              <span class="ppi-appearance-caption">

                <svg viewBox="0 0 24 24"
                     width="18" height="18"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                  <rect x="3" y="4" width="18"
                        height="13" rx="2"/>
                  <path d="M12 17v4M8 21h8"/>

                </svg>

                <strong>Automatisch</strong>

              </span>

            </span>

          </label>

        </div>

        <small id="ppi-appearance-status"
               role="status"
               aria-live="polite">
          Änderungen werden automatisch gespeichert.
        </small>

      </fieldset>

      <!-- END PPI APPEARANCE SETTINGS V1 -->

            <fieldset class="ppi-global-layout-fields"><legend>Kachelansicht</legend>
        <div class="ppi-global-layout-choices">
          <label class="ppi-global-layout-choice"><input type="radio" name="ppi-global-layout" value="adaptive" checked><span class="ppi-global-layout-card"><span class="ppi-global-layout-preview ppi-global-preview-adaptive" aria-hidden="true"><i></i><i></i><i></i></span><span class="ppi-global-layout-label"><strong>Adaptiv</strong><small>Bisheriges Layout</small></span></span></label>
          <label class="ppi-global-layout-choice"><input type="radio" name="ppi-global-layout" value="compact"><span class="ppi-global-layout-card"><span class="ppi-global-layout-preview ppi-global-preview-compact" aria-hidden="true"><i></i><i></i><i></i><i></i></span><span class="ppi-global-layout-label"><strong>Kompakt</strong><small>Kleinere Kacheln</small></span></span></label>
        </div>
      </fieldset>
      <label for="ppi-global-sort"><strong>Sortierung beider Übersichten</strong></label>
      <select id="ppi-global-sort"><option value="original">Bisherige Reihenfolge</option><option value="name_asc">Name A–Z</option><option value="name_desc">Name Z–A</option><option value="newest">Zuletzt geändert zuerst</option><option value="oldest">Älteste Änderung zuerst</option></select>
      <fieldset class="ppi-global-social-fields"><legend>WhatsApp- und Social-Media-Linkvorschau</legend>

<!-- PPI SOCIAL PREVIEW HELP V1 -->
<div class="ppi-share-help-top ppi-social-help-top">
  <details class="ppi-share-help-disclosure
                  ppi-social-help-disclosure">
    <summary aria-label="Hilfe zur Linkvorschau öffnen">
      ⓘ Hilfe zur Linkvorschau
    </summary>

    <div class="ppi-share-help-page">
      <h4>So funktioniert die Linkvorschau</h4>

      <p>Beim Teilen eines Freigabelinks können Messenger
      und soziale Netzwerke ein Bild, einen Titel und
      eine Beschreibung anzeigen. Die folgenden Beispiele
      zeigen die Unterschiede der vier Einstellungen.</p>

      <div class="ppi-social-example-grid">

    <article class="ppi-social-example">
      <h5>1. Bildvorschau</h5>
      <div class="ppi-social-example-card">
        <div class="ppi-social-example-image">

<svg viewBox="0 0 320 150"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true">
  <rect width="320" height="150" fill="#9bd5ed"/>
  <circle cx="264" cy="31" r="17" fill="#fff0b0"/>
  <path d="M0 94L65 28L122 88L174 43L238 98Z"
        fill="#728e91"/>
  <path d="M0 106L65 63L135 113L220 76L320 112V150H0Z"
        fill="#719b62"/>
  <path d="M0 119Q85 100 160 123T320 112V150H0Z"
        fill="#319cae"/>
  <path d="M0 136Q80 120 160 139T320 128"
        fill="none" stroke="#a9e2df" stroke-width="2"/>
</svg>

        </div>
        <div class="ppi-social-example-text">
          <strong>Meine 360°-Reise</strong>
          <span>Entdecke eine virtuelle Landschaft.</span>
          <small>cloud.example.de</small>
        </div>
      </div>

      <p>Zeigt das Startpanorama oder das Startseiten-Hintergrundbild.</p>
      <p class="ppi-social-example-extra">
        Bei Passwortschutz werden Bild, Titel und Beschreibung durch neutrale Inhalte ersetzt.
      </p>
    </article>

    <article class="ppi-social-example">
      <h5>2. Neutrales Vorschaubild</h5>
      <div class="ppi-social-example-card">
        <div class="ppi-social-example-image">

<img src="<?php p(image_path(
    'photosphere_photos_integration',
    'social-tour-neutral.png'
)); ?>" alt="">

        </div>
        <div class="ppi-social-example-text">
          <strong>Meine 360°-Reise</strong>
          <span>Entdecke eine virtuelle Landschaft.</span>
          <small>cloud.example.de</small>
        </div>
      </div>

      <p>Verwendet das neutrale Photo-Sphere-Bild.</p>
      <p class="ppi-social-example-extra">
        Ohne Passwortschutz bleiben Titel und Beschreibung individuell. Bei Passwortschutz werden auch diese neutral dargestellt.
      </p>
    </article>

<article class="ppi-social-example">
  <h5>3. Keine eigenen Metadaten</h5>

  <div class="ppi-social-example-card">
    <div class="ppi-social-example-link">
      <svg viewBox="0 0 24 24" width="30" height="30"
           fill="none" stroke="currentColor"
           stroke-width="1.7" stroke-linecap="round"
           aria-hidden="true">
        <path d="M10 13a5 5 0 0 0 7 0l3-3
                 a5 5 0 0 0-7-7l-2 2"/>
        <path d="M14 11a5 5 0 0 0-7 0l-3 3
                 a5 5 0 0 0 7 7l2-2"/>
      </svg>
      <span>https://cloud.example.de/…</span>
    </div>
  </div>

  <p>Photo Sphere liefert keine eigenen
  Open-Graph-Metadaten.</p>

  <p class="ppi-social-example-extra">
    Der Messenger entscheidet selbst, ob und wie
    eine Vorschau angezeigt wird.
  </p>
</article>

    <article class="ppi-social-example">
      <h5>4. Auch bei Passwortschutz</h5>
      <div class="ppi-social-example-card">
        <div class="ppi-social-example-image">

<svg viewBox="0 0 320 150"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true">
  <rect width="320" height="150" fill="#9bd5ed"/>
  <circle cx="264" cy="31" r="17" fill="#fff0b0"/>
  <path d="M0 94L65 28L122 88L174 43L238 98Z"
        fill="#728e91"/>
  <path d="M0 106L65 63L135 113L220 76L320 112V150H0Z"
        fill="#719b62"/>
  <path d="M0 119Q85 100 160 123T320 112V150H0Z"
        fill="#319cae"/>
  <path d="M0 136Q80 120 160 139T320 128"
        fill="none" stroke="#a9e2df" stroke-width="2"/>
</svg>

        </div>
        <div class="ppi-social-example-text">
          <strong>Meine 360°-Reise</strong>
          <span>Entdecke eine virtuelle Landschaft.</span>
          <small>cloud.example.de</small>
        </div>
      </div>
      <span class="ppi-social-example-lock">🔒 Passwortgeschützte Freigabe</span>
      <p>Individuelles Bild, Titel und Beschreibung sind auch ohne Passwort sichtbar.</p>
      <p class="ppi-social-example-extra">
        Die eigentliche Tour oder Startseite bleibt weiterhin passwortgeschützt.
      </p>
    </article>

      </div>

      <p class="ppi-share-help-tip">
        <strong>Datenschutz:</strong>
        Verwende keine sensiblen Inhalte in öffentlichen
        Linkvorschauen. Messenger können Bilder und Texte
        zwischenspeichern. Änderungen werden deshalb
        möglicherweise nicht sofort sichtbar.
      </p>

      <p class="ppi-social-example-extra">
        Die Grafiken dienen der Veranschaulichung.
        Die tatsächliche Darstellung hängt vom jeweiligen
        Messenger oder sozialen Netzwerk ab.
      </p>
    </div>
  </details>
</div>
<!-- END PPI SOCIAL PREVIEW HELP V1 -->
<small id="ppi-global-social-note">Die letzte Option zeigt Titel, Beschreibung und Vorschaubild auch ohne Passwort. Verwende dafür keine sensiblen Inhalte. Messenger können Vorschauen speichern.</small>
        <label><input type="radio" name="ppi-global-social" value="cover" checked> <span>Bildvorschau: Startpanorama oder Startseiten-Hintergrundbild</span></label>
        <label><input type="radio" name="ppi-global-social" value="neutral"> <span>Neutrales Photo-Sphere-Vorschaubild <strong class="ppi-social-recommended">Empfohlen</strong></span></label>
        <label><input type="radio" name="ppi-global-social" value="off"> <span>Keine eigenen Open-Graph-Metadaten</span></label>
        <label><input type="radio" name="ppi-global-social" value="cover_protected" aria-describedby="ppi-global-social-note"> <span>Bild und Beschreibung auch bei Passwortschutz</span></label>
      </fieldset>
      <!-- PPI VISITOR STATISTICS UI V1 -->
      <fieldset class="ppi-global-visitor-fields">
        <legend>Besucherstatistik</legend>

        <small>
          Einstellungen für alle deine öffentlichen Touren und Startseiten.
        </small>

        <label>
          <input type="checkbox" id="ppi-visitor-tours">
          <span>Aufrufe von 360°-Touren erfassen</span>
        </label>

        <label>
          <input type="checkbox" id="ppi-visitor-startpages">
          <span>Aufrufe von Startseiten erfassen</span>
        </label>

        <div class="ppi-visitor-options">
          <label>
            <input type="checkbox" id="ppi-visitor-public" disabled>
            <span>Besucherzahlen öffentlich anzeigen
              (globale Vorgabe)</span>
          </label>

          <label>
            <input type="checkbox" id="ppi-visitor-own" disabled>
            <span>Eigene Aufrufe mitzählen</span>
          </label>

          <label class="ppi-visitor-retention-label" for="ppi-visitor-retention">
            Aufbewahrung der Tagesstatistik
          </label>

          <select id="ppi-visitor-retention" disabled>
            <option value="30">30 Tage</option>
            <option value="90">90 Tage</option>
            <option value="180">180 Tage</option>
            <option value="365" selected>365 Tage</option>
            <option value="all">Unbegrenzt</option>
          </select>
        </div>

        <p class="ppi-visitor-privacy">
          Die geplante Statistik speichert keine Besucher-IP-Adressen
          und verwendet keine Tracking-Cookies oder externen Statistikdienste.
          Der Gesamtzähler bleibt bei der Bereinigung älterer Tagesdaten erhalten.
        </p>

        <small class="ppi-visitor-development-note">
          Entwicklungsversion: Die Einstellungen werden bereits gespeichert.
          Die eigentliche Aufrufzählung und Anzeige folgen im nächsten Schritt.
        </small>
      </fieldset>
      <!-- END PPI VISITOR STATISTICS UI V1 -->

      <footer class="ppi-global-settings-footer">
        <span id="ppi-global-settings-status" role="status" aria-live="polite"></span>
        <button id="ppi-global-settings-save" type="button" class="primary">Einstellungen speichern</button>
      </footer>
    </section>
  </div>
  <nav class="ppi-startpage-switch" id="ppi-overview-switch" aria-label="Verwaltungsbereich auswählen">
    <button type="button" id="ppi-mode-tours" aria-pressed="true">🌐 360°-Touren</button>
    <button type="button" id="ppi-mode-startpages" aria-pressed="false">▦ Startseiten</button>
  </nav>
  <section class="ppi-tour-card" id="ppi-start-pages-overview" hidden>
    <h2>Meine Startseiten</h2>

    <div id="ppi-start-pages-list" class="ppi-tour-list"></div>
  </section>
  <section class="ppi-tour-card" id="ppi-start-page-editor" hidden>
    <div class="ppi-start-page-toolbar">
      <button type="button" id="ppi-start-page-back">← Alle Startseiten</button>
      <div><button type="button" id="ppi-start-page-delete">Startseite löschen</button> <button type="button" class="primary" id="ppi-start-page-save">Änderungen speichern</button></div>
    </div>
    <h2>Startseite gestalten</h2>
    <nav class="ppi-startpage-editor-tabs" aria-label="Startseite einrichten">
      <button type="button" data-startpage-tab="start" aria-current="step">1 · Startseite</button>
      <button type="button" data-startpage-tab="tours">2 · Touren wählen</button>
      <button type="button" data-startpage-tab="presets">3 · Vorlagen</button>
      <button type="button" data-startpage-tab="layout">4 · Layout</button>
      <button type="button" data-startpage-tab="share">5 · Freigabe</button>
    </nav>
  <section class="ppi-startpage-presets-panel" id="ppi-presets-overview" data-startpage-panel="presets" hidden>
    <h2>Startseiten-Vorlagen verwalten</h2>
    <p>Wähle ein Design, kopiere eine Standardvorlage oder verwalte deine eigenen Vorlagen. Die Vorlage wird nur in dieser Startseite als ungespeicherte Gestaltung geladen; Touren, Texte und Freigaben bleiben erhalten.</p>
    <div class="ppi-preset-tab-grid">
    <div class="ppi-preset-central">
      <h3>Designvorlage auswählen</h3>
      <p class="ppi-preset-card-hint">Klicke auf ein Miniaturbild, um das Design rechts in der Live-Vorschau anzusehen. Änderungen werden erst beim Speichern der Startseite übernommen.</p>
      <div id="ppi-startpage-preset-cards" class="ppi-preset-card-groups" role="group" aria-label="Designvorlagen"></div>
      <label for="ppi-startpage-preset-select" class="ppi-preset-select-fallback">Ausgewählte Designvorlage</label>
      <select id="ppi-startpage-preset-select" aria-label="Ausgewählte Designvorlage" class="ppi-preset-select-fallback"></select>
      <div class="ppi-startpage-preset-actions">
        <button type="button" class="primary" id="ppi-startpage-preset-load">In diese Startseite laden</button>
        <button type="button" id="ppi-startpage-preset-copy">Als eigene Vorlage kopieren</button>
      </div>
      <p id="ppi-startpage-preset-feedback" role="status" aria-live="polite"></p>
      <div id="ppi-startpage-preset-manager" class="ppi-startpage-preset-manager">
        <h3>Eigene Vorlagen</h3>
        <p>Zum Aktualisieren einer eigenen Vorlage werden die aktuellen Einstellungen aus dem Reiter „Layout“ übernommen.</p>
        <div class="ppi-startpage-preset-actions">
          <button type="button" id="ppi-startpage-preset-update">Aktuelles Layout übernehmen</button>
          <button type="button" id="ppi-startpage-preset-rename">Umbenennen</button>
          <button type="button" id="ppi-startpage-preset-delete">Löschen</button>
          <button type="button" id="ppi-startpage-preset-export">JSON exportieren</button>
          <button type="button" id="ppi-startpage-preset-import">JSON importieren</button>
          <input id="ppi-startpage-preset-file" type="file" accept="application/json,.json" hidden>
        </div>
      </div>
    </div>
    <div id="ppi-preset-preview-slot" class="ppi-preset-preview-slot"></div>
    </div>
  </section>
    <div class="ppi-startpage-workspace">
      <div class="ppi-start-page-fields">
        <section class="ppi-startpage-editor-panel" data-startpage-panel="start">
          <h3>Überschrift und Texte</h3>
          <label>Name der Startseite (intern) <input id="ppi-start-page-name" maxlength="100"></label>
          <label>Überschrift für Besucher <input id="ppi-start-page-headline" maxlength="120"></label>
          <label>Beschreibung <textarea id="ppi-start-page-description" maxlength="1000" rows="4"></textarea></label>
        </section>
        <section class="ppi-startpage-editor-panel" data-startpage-panel="layout" hidden>
          <h3>Layout und Hintergrund</h3>
          <fieldset class="ppi-startpage-layout-mode-picker">
            <legend>Layout</legend>
            <div class="ppi-startpage-layout-mode-options" role="group" aria-label="Startseiten-Layout wählen">
              <button type="button" data-startpage-layout="hero" aria-pressed="true" title="Vollbild – Hintergrund über gesamte Fläche">
                <span class="ppi-layout-mode-mini ppi-layout-mode-mini-hero" aria-hidden="true"><i class="ppi-layout-mode-heading"></i><i class="ppi-layout-mode-subheading"></i><i class="ppi-layout-mode-tiles"><b></b><b></b><b></b></i></span>
                <span>Vollbild</span>
              </button>
              <button type="button" data-startpage-layout="split" aria-pressed="false" title="Kopfbereich – Hintergrund nur oben">
                <span class="ppi-layout-mode-mini ppi-layout-mode-mini-split" aria-hidden="true"><i class="ppi-layout-mode-heading"></i><i class="ppi-layout-mode-subheading"></i><i class="ppi-layout-mode-tiles"><b></b><b></b><b></b></i></span>
                <span>Kopfbereich</span>
              </button>
              <button type="button" data-startpage-layout="gallery" aria-pressed="false" title="Galerie – kompakt ohne großen Kopfbereich">
                <span class="ppi-layout-mode-mini ppi-layout-mode-mini-gallery" aria-hidden="true"><i class="ppi-layout-mode-heading"></i><i class="ppi-layout-mode-tiles"><b></b><b></b><b></b><b></b><b></b><b></b></i></span>
                <span>Galerie</span>
              </button>
            </div>
            <input type="hidden" id="ppi-start-page-layout" value="hero">
          </fieldset>
          <fieldset class="ppi-startpage-effect-picker">
            <legend>Design-Effekt</legend>
            <p>Wähle zwischen Dezent, Glas und Glanz-Glas. Alle Varianten behalten die Schriftkontur und die dezenten Schatten.</p>
            <div class="ppi-startpage-effect-options" role="group" aria-label="Design-Effekt wählen">
              <button type="button" data-startpage-effect="subtle" aria-pressed="true">
                <span class="ppi-effect-mini ppi-effect-mini-subtle" aria-hidden="true"><i>360°</i></span>
                <span>Dezent</span>
              </button>
              <button type="button" data-startpage-effect="glass" aria-pressed="false">
                <span class="ppi-effect-mini ppi-effect-mini-glass" aria-hidden="true"><i>360°</i></span>
                <span>Glas</span>
              </button>
              <button type="button" data-startpage-effect="glossy" aria-pressed="false">
                <span class="ppi-effect-mini ppi-effect-mini-glossy" aria-hidden="true"><i>360°</i></span>
                <span>Glanz-Glas</span>
              </button>
            </div>
            <input type="hidden" id="ppi-start-page-effect" value="subtle">
          </fieldset>
          <fieldset class="ppi-startpage-layout-presets">
            <legend>Tour-Kacheln anordnen · Desktop</legend>
            <p>Klicke auf eine Anordnung. Die Vorschau passt sich sofort an.</p>
            <div id="ppi-start-page-tile-presets" class="ppi-startpage-layout-presets-grid" role="group" aria-label="Kachelanordnung auswählen">
              <button type="button" class="ppi-startpage-layout-preset" data-columns="auto" aria-pressed="true" title="Automatisch: quadratisches Mosaik mit unterschiedlich großen Kacheln">
                <span class="ppi-layout-mini ppi-layout-mini-auto" aria-hidden="true"><i></i><i></i><i></i></span><span>Automatisch</span>
              </button>
              <button type="button" class="ppi-startpage-layout-preset" data-columns="2" aria-pressed="false" title="Zwei Kacheln pro Reihe">
                <span class="ppi-layout-mini ppi-layout-mini-2" aria-hidden="true"><i></i><i></i><i></i><i></i></span><span>2 Spalten</span>
              </button>
              <button type="button" class="ppi-startpage-layout-preset" data-columns="3" aria-pressed="false" title="Drei Kacheln pro Reihe">
                <span class="ppi-layout-mini ppi-layout-mini-3" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span><span>3 Spalten</span>
              </button>
              <button type="button" class="ppi-startpage-layout-preset" data-columns="4" aria-pressed="false" title="Vier Kacheln pro Reihe">
                <span class="ppi-layout-mini ppi-layout-mini-4" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span>4 Spalten</span>
              </button>
              <button type="button" class="ppi-startpage-layout-preset" data-columns="5" aria-pressed="false" title="Fünf Kacheln pro Reihe">
                <span class="ppi-layout-mini ppi-layout-mini-5" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span>5 Spalten</span>
              </button>
            </div>
            <input id="ppi-start-page-tile-columns" type="hidden" value="auto">
            <div class="ppi-mobile-columns-setting" role="group" aria-label="Mobile Tour-Kachelanordnung">
              <span class="ppi-mobile-setting-label">Mobile Ansicht</span>
              <div id="ppi-start-page-mobile-columns-choices" class="ppi-mobile-choices">
                <button type="button" class="ppi-mobile-layout-preset" data-mobile-cols="auto" aria-pressed="false" title="Automatisch: mobiles Mosaik, große Kachel bis 2 × 2">
                  <span class="ppi-mobile-layout-mini ppi-mobile-layout-mini-auto" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
                  <span>Autom.</span>
                </button>
                <button type="button" class="ppi-mobile-layout-preset" data-mobile-cols="1" aria-pressed="true" title="Eine Spalte: alle Tour-Kacheln untereinander">
                  <span class="ppi-mobile-layout-mini ppi-mobile-layout-mini-1" aria-hidden="true"><i></i><i></i><i></i></span>
                  <span>1 Spalte</span>
                </button>
                <button type="button" class="ppi-mobile-layout-preset" data-mobile-cols="2" aria-pressed="false" title="Zwei gleich breite Spalten">
                  <span class="ppi-mobile-layout-mini ppi-mobile-layout-mini-2" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
                  <span>2 Spalten</span>
                </button>
                <button type="button" class="ppi-mobile-layout-preset" data-mobile-cols="3" aria-pressed="false" title="Drei gleich breite Spalten">
                  <span class="ppi-mobile-layout-mini ppi-mobile-layout-mini-3" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                  <span>3 Spalten</span>
                </button>
              </div>
              <input id="ppi-start-page-mobile-columns" type="hidden" value="1">
            </div>
          </fieldset>
          <div class="ppi-startpage-color-controls" aria-label="Farben der Startseite">
            <label id="ppi-start-page-header-color-row" hidden><span>Kopfbereich-Farbe (ohne Hintergrundbild)</span><input id="ppi-start-page-header-color" type="color" value="#000000"></label>
            <label id="ppi-start-page-background-color-row"><span>Hintergrundfarbe (Tourenbereich)</span><input id="ppi-start-page-background-color" type="color" value="#000000"></label>
            <label><span>Überschriftenfarbe</span><input id="ppi-start-page-heading-color" type="color" value="#ffffff"></label>
            <label><span>Beschreibungsfarbe</span><input id="ppi-start-page-description-color" type="color" value="#ffffff"></label>
          </div>
          <fieldset class="ppi-startpage-background-picker">
            <legend>Hintergrundbild aus Nextcloud-Dateien</legend>
            <p>Wähle ein JPEG aus deinen Dateien. Die Vorschau lädt nur eine optimierte Nextcloud-Vorschau statt des großen Originals. Neue Bilder kannst du vorher in Nextcloud „Dateien“ hochladen.</p>
            <div class="ppi-startpage-bg-toolbar">
              <button type="button" id="ppi-start-page-bg-browse">Bilder auswählen</button>
              <button type="button" id="ppi-start-page-bg-remove">Hintergrundbild entfernen</button>
            </div>
            <p id="ppi-start-page-bg-selected">Kein Bild ausgewählt</p>
            <div id="ppi-start-page-bg-browser" class="ppi-startpage-bg-overlay" hidden>
              <div class="ppi-startpage-bg-dialog" role="dialog" aria-modal="true" aria-labelledby="ppi-startpage-bg-dialog-title" tabindex="-1">
                <div class="ppi-startpage-bg-dialog-heading">
                  <h4 id="ppi-startpage-bg-dialog-title">Hintergrundbild auswählen</h4>
                  <button type="button" id="ppi-start-page-bg-close" aria-label="Bildauswahl schließen" title="Schließen">✕</button>
                </div>
                <div class="ppi-startpage-bg-toolbar">
                  <button type="button" id="ppi-start-page-bg-up">← Übergeordneter Ordner</button>
                  <span id="ppi-start-page-bg-path">/</span>
                </div>
                <div id="ppi-start-page-bg-files" class="ppi-startpage-bg-files"></div>
              </div>
            </div>
          </fieldset>
        </section>
        <section class="ppi-startpage-editor-panel" data-startpage-panel="tours" hidden>
          <h3>Touren auswählen</h3>
          <p>Wähle Touren aus und ziehe sie am Griff ☰ per Drag-and-drop in deine gewünschte Reihenfolge. Mit ↑ und ↓ kannst du die Reihenfolge auch ohne Maus ändern. Die Anordnung der Kacheln legst du unter „Layout“ fest.</p>
          <fieldset><legend>Eigene Touren</legend><div id="ppi-start-page-tours"></div></fieldset>
        </section>
        <section class="ppi-startpage-editor-panel" data-startpage-panel="share" hidden>
          <div class="ppi-share-help-top">
            <h3>Freigabe</h3>
            <details class="ppi-share-help-disclosure">
              <summary aria-label="Hilfe zur Startseiten-Freigabe öffnen">ⓘ Hilfe zur Freigabe</summary>
              <div class="ppi-share-help-page">
                <h4>So funktioniert die Freigabe deiner Startseite</h4>
                <p>Jede Startseite kann einen Hauptlink und zusätzliche Freigabelinks haben. Jeder Startseitenlink besitzt sein eigenes Passwort, Ablaufdatum und seine eigene Tour-Passwortregel. Die Tourauswahl und die fest zugeordneten Tour-Freigabelinks legst du gemeinsam für diese Startseite unter „Touren wählen“ fest.</p>
                <h5>1. Link erstellen und verwalten</h5>
                <p>Mit <strong>Freigabeeinstellungen speichern</strong> erstellst oder aktualisierst du den öffentlichen Startseiten-Link. <strong>Link kopieren</strong> übernimmt ihn zum Weitergeben. Über <strong>Freigabelink deaktivieren</strong> sperrst du den Zugriff auf diese Startseite, ohne die Startseite selbst zu löschen.</p>
                <h5>2. Passwort der Startseite</h5>
                <p>Trage ein Passwort ein und speichere die Freigabeeinstellungen. Besucher müssen es beim Öffnen der Startseite eingeben. Ein leeres Passwortfeld lässt ein bereits gesetztes Passwort unverändert. Mit <strong>Passwort entfernen</strong> entfernst du den Passwortschutz der Startseite.</p>
                <h5>3. Ablaufdatum</h5>
                <p>Das Ablaufdatum bezeichnet den Beginn des Tages, an dem der Link nicht mehr zugänglich ist: 00:00 Uhr in deiner Nextcloud-Zeitzone. Ab diesem Zeitpunkt kann die öffentliche Startseite nicht mehr geöffnet werden. Ohne Ablaufdatum bleibt der Link gültig, bis du ihn deaktivierst oder die Freigabe anderweitig endet.</p>
                <h5>4. Passwortschutz eingebundener Touren</h5>
                <ul>
                  <li><strong>Tour-Passwörter beibehalten:</strong> Der für diese Startseite ausgewählte Tourlink bleibt geschützt und verlangt sein eigenes Passwort, sofern er ein Passwort besitzt (empfohlen).</li>
                  <li><strong>Alle eingebundenen Touren freischalten:</strong> Nach Eingabe des Passworts für genau diesen Startseitenlink werden alle eingebundenen, gültigen Tourlinks ohne zusätzliche Tour-Passworteingabe geöffnet.</li>
                  <li><strong>Touren einzeln auswählen:</strong> Nur die markierten, gültigen und passwortgeschützten Tourlinks werden nach Eingabe des jeweiligen Startseitenlink-Passworts ohne weitere Tour-Passworteingabe geöffnet.</li>
                </ul>
                <p>„Alle freischalten“ und „Touren einzeln auswählen“ setzen für den jeweiligen Startseitenlink ein eigenes Passwort voraus. Die Freischaltung gilt ausschließlich in der Besuchersitzung dieses Startseitenlinks; direkte Tour-Links behalten ihren Passwortschutz. Ein deaktivierter oder abgelaufener fest zugeordneter Tourlink wird nicht durch einen anderen Tourlink ersetzt. „Passwortgeschützte Touren anzeigen“ steuert nur, ob noch gesperrte Touren als Kacheln sichtbar sind, und vergibt keine Zugriffsrechte.</p>
                <h5>5. Änderungen und bereits geöffnete Seiten</h5>
                <p>Nach einer Passwortänderung oder Deaktivierung müssen neue Anfragen erneut berechtigt sein. Inhalte, die ein Browser zuvor bereits geladen hat, können dadurch nicht nachträglich aus seinem Speicher entfernt werden. Teste Änderungen am besten in einem neuen privaten Browserfenster.</p>
                <p class="ppi-share-help-tip"><strong>Tipp:</strong> Hauptlink und Zusatzlinks werden unabhängig konfiguriert. Neue Zusatzlinks starten sicher mit „Passwörter beibehalten“. Teste die einzelnen Links in privaten Browserfenstern.</p>
              </div>
            </details>
          </div>
          <section class="ppi-startpage-main-share-card" aria-label="Hauptfreigabelink dieser Startseite">
            <h4>Hauptlink · eigene Freigaberegeln</h4>
          <p class="ppi-startpage-private-note">Ein eigener Startseiten-Link kann optional mit Passwort und Ablaufdatum geschützt werden. Touren behalten ihre bisherigen Freigaberegeln. Nur bereits freigegebene Touren erscheinen für Besucher.</p>
          <div class="ppi-startpage-share-field-row">
            <label for="ppi-start-page-share-expiry">Ablaufdatum (optional, 00:00 Uhr)</label>
            <div class="ppi-startpage-share-inline">
              <input type="date" id="ppi-start-page-share-expiry">
              <button type="button" id="ppi-start-page-share-enable">Freigabeeinstellungen speichern</button>
            </div>
            <small class="ppi-startpage-share-helptext">Ablauf um 00:00 Uhr am gewählten Datum in deiner Nextcloud-Zeitzone.</small>
          </div>
          <div class="ppi-startpage-share-field-row">
            <label for="ppi-start-page-share-password">Startseiten-Passwort (optional, leer lassen zum Beibehalten)</label>
            <div class="ppi-startpage-share-inline ppi-startpage-share-password-row">
              <input type="password" id="ppi-start-page-share-password" maxlength="128" autocomplete="new-password" placeholder="Passwort nach Nextcloud-Richtlinie">
              <button type="button" id="ppi-start-page-share-password-apply">Passwort setzen / ändern</button>
              <button type="button" id="ppi-start-page-share-remove-password">Passwort entfernen</button>
            </div>
            <small class="ppi-startpage-share-helptext">Leeres Feld: bestehendes Passwort bleibt erhalten. Passwortänderungen sperren bisherige Besuchersitzungen.</small>
          </div>
          <fieldset class="ppi-startpage-tour-security">
            <legend>Passwortschutz eingebundener Touren</legend>
            <!-- PPI DYNAMIC STARTPAGE PASSWORD DESCRIPTION 2026-11-24 -->
            <p id="ppi-start-page-tour-password-description" aria-live="polite">Jede Tour behält ihren eigenen Passwortschutz. Geschützte Touren verlangen beim Öffnen ihr eigenes Tour-Passwort. Direkte Tour-Links bleiben unverändert geschützt.</p>
            <label for="ppi-start-page-tour-password-mode">Tour-Passwortregel</label>
            <select id="ppi-start-page-tour-password-mode">
              <option value="keep">Tour-Passwörter beibehalten (empfohlen)</option>
              <option value="all">Alle eingebundenen Touren nach Startseiten-Anmeldung freischalten</option>
              <option value="selected">Touren einzeln auswählen</option>
            </select>
            <div id="ppi-start-page-tour-password-selection" hidden>
              <p>Nur ausgewählte Touren können über diese Startseite ohne eigene Passworteingabe geöffnet werden.</p>
              <div id="ppi-start-page-tour-password-list"></div>
            </div>
            <p id="ppi-start-page-tour-password-notice" role="status"></p>
          </fieldset>
          <!-- PPI PROTECTED TOUR TILE VISIBILITY 2026-11-24 -->
          <div class="ppi-startpage-protected-visibility" style="margin:14px 0 16px">
            <label for="ppi-start-page-show-locked-tours" style="display:flex;align-items:center;gap:12px;cursor:pointer">
              <input type="checkbox" id="ppi-start-page-show-locked-tours" checked
                style="width:18px;min-width:18px;height:18px;flex:0 0 18px;margin:0">
              <span>Passwortgeschützte Touren anzeigen</span>
            </label>
            <p style="margin:5px 0 0 30px;font-size:.9em;opacity:.85">Aus: Touren mit weiterhin erforderlichem eigenem Passwort werden auf der öffentlichen Startseite ausgeblendet. Bereits über die Startseite freigeschaltete Touren bleiben sichtbar.</p>
            <small id="ppi-start-page-show-locked-status" role="status" style="display:block;margin:6px 0 0 30px"></small>
          </div>
          <p id="ppi-start-page-share-status">Noch kein Freigabelink erstellt</p>
          <div class="ppi-startpage-bg-toolbar ppi-startpage-share-actions">
            <button type="button" id="ppi-start-page-share-disable">Freigabelink deaktivieren</button>
          </div>
          <label>Startseiten-Link <input type="text" id="ppi-start-page-share-url" readonly></label>
          <div class="ppi-startpage-bg-toolbar">
            <button type="button" id="ppi-start-page-share-copy">Link kopieren</button>
            <button type="button" id="ppi-start-page-share-open">Startseite im neuen Tab öffnen</button>
            <button type="button" id="ppi-start-page-main-rotate">Token erneuern</button>
          </div>
          </section>
          <!-- PPI STARTPAGE MULTISHARE V1 2026-11-24 -->
          <section class="ppi-tour-share-box ppi-startpage-extra-links" aria-label="Zusätzliche Freigabelinks">
            <div class="ppi-share-heading">
              <strong>Weitere Freigabelinks</strong>
              <span>Unabhängige Links pro Startseite</span>
            </div>
            <p>Erstelle zusätzliche Links mit eigener Bezeichnung, Ablaufdatum (00:00 Uhr in deiner Nextcloud-Zeitzone) und eigenem Passwort. Bestehende Links bleiben unverändert.</p>
            <div class="ppi-extra-create">
              <label>Bezeichnung<input type="text" id="ppi-startpage-extra-name" maxlength="60" placeholder="z. B. Freunde, Familie oder Verein"></label>
              <label>Ablaufdatum (optional, 00:00 Uhr)<input type="date" id="ppi-startpage-extra-expiry"></label>
              <label>Passwort (optional)<input type="password" id="ppi-startpage-extra-password" maxlength="128" autocomplete="new-password" placeholder="Nach Nextcloud-Richtlinie"></label>
              <button type="button" id="ppi-startpage-extra-create">+ Weiteren Link erstellen</button>
            </div>
            <div id="ppi-startpage-extra-status" role="status" aria-live="polite"></div>
            <div id="ppi-startpage-extra-list" class="ppi-extra-list" aria-live="polite"></div>
          </section>
        </section>
      </div>
      <aside class="ppi-startpage-preview-column" aria-label="Live-Vorschau der Startseite">
        <div class="ppi-preset-preview-save" hidden><button type="button" id="ppi-startpage-preset-save">＋ Vorlage speichern</button></div>
        <div class="ppi-startpage-preview-heading">
          <h3>Live-Vorschau</h3>
          <div id="ppi-startpage-preview-device-choices" class="ppi-preview-device-choices" role="group" aria-label="Vorschaumodus">
            <button type="button" data-preview-device="desktop" aria-pressed="true">Desktop</button>
            <button type="button" data-preview-device="mobile" aria-pressed="false">Mobil</button>
          </div>
          <span id="ppi-startpage-dirty" role="status">Gespeicherter Stand</span>
        </div>
        <div id="ppi-startpage-preview" class="ppi-startpage-live-preview" data-layout="hero">
          <div class="ppi-startpage-preview-hero">
            <div class="ppi-startpage-preview-header">
              <h2 id="ppi-startpage-preview-title"></h2>
              <p id="ppi-startpage-preview-description"></p>
            </div>
          </div>
          <div class="ppi-startpage-preview-grid-container"><div id="ppi-startpage-preview-grid" class="ppi-startpage-preview-grid"></div></div>
        </div>
        <p class="ppi-startpage-preview-note">Die Vorschau reagiert sofort. Erst „Änderungen speichern“ übernimmt deine Einstellungen dauerhaft. Tour-Kacheln sind hier noch nicht öffentlich anklickbar.</p>
      </aside>
    </div>
  </section>
  <section class="ppi-tour-card" id="ppi-tour-overview">
    <h2>Meine Touren</h2>
    <div id="ppi-tour-list" class="ppi-tour-list"></div>
  </section>
  <section class="ppi-tour-card" id="ppi-tour-editor" hidden>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;justify-content:space-between">
      <button type="button" id="ppi-tour-back">← Alle Touren</button>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="button" id="ppi-tour-delete">Tour löschen</button>
        <button type="button" class="primary" id="ppi-tour-save">Änderungen speichern</button>
        <button type="button" class="primary" id="ppi-design-save" hidden>Darstellung speichern</button>
        <button type="button"
                class="primary"
                id="ppi-playback-save" hidden>
          Wiedergabe speichern
        </button>
      </div>
    </div>
    <nav class="ppi-setup-tabs" aria-label="Tour einrichten">
      <button type="button" class="ppi-setup-tab" data-step="edit" aria-current="step">1 · Tour bearbeiten</button>
      <button type="button" class="ppi-setup-tab" data-step="highlights">2 · Highlights</button>
      <button type="button" class="ppi-setup-tab" data-step="design">3 · Darstellung</button>
      <button type="button" class="ppi-setup-tab" data-step="playback" aria-controls="ppi-step-playback">4 · Wiedergabe</button>
      <button type="button" class="ppi-setup-tab" data-step="audio" aria-controls="ppi-step-audio">5 · Audio</button>
      <button type="button" class="ppi-setup-tab" data-step="share">6 · Freigabe</button>
    </nav>

    <!-- PPI HIGHLIGHT MANAGEMENT V2 -->

    <section id="ppi-step-highlights"
             hidden
             aria-label="Highlights verwalten">

      <!-- PPI HIGHLIGHT AUTOSAVE STATUS V3.1 -->
      <div id="ppi-highlight-autosave-heading"
           class="ppi-tour-autosave-heading-row"
           style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <h2>Highlights verwalten</h2>
        <p class="ppi-step-help"
         id="ppi-highlight-management-summary">
        Wähle ein Panorama aus, um dessen Highlights zu verwalten.
      </p>
      </div>



      <div id="ppi-highlight-management-layout">

        <aside id="ppi-highlight-management-sidebar">

          <strong>Panoramen</strong>

          <select id="ppi-highlight-panorama-select"
                  aria-label="Panorama auswählen">
          </select>

          <div id="ppi-highlight-panorama-list"
               role="group"
               aria-label="Panoramen">
          </div>

        </aside>

        <div id="ppi-highlight-management-content"></div>

      </div>

    </section>

    <!-- END PPI HIGHLIGHT MANAGEMENT V2 -->

    <section id="ppi-step-design" hidden aria-label="Darstellung der Tour konfigurieren">
      <h2>Darstellung der Tour konfigurieren</h2>
      <p class="ppi-step-help">Bestimme, wie Besucher deine Tour erleben. Die Einstellungen gelten für die öffentliche Tour und bleiben beim Bearbeiten erhalten.</p>
      <div class="ppi-design-name-row"><div class="ppi-design-field ppi-design-name"><label for="ppi-tour-name">Name der Tour</label><input id="ppi-tour-name" maxlength="100" placeholder="Zum Beispiel: Gartenrundgang" required><p>In der Tourenübersicht und optional auf der öffentlichen Startseite sichtbar.</p></div></div>
      <!-- Internal start-panorama synchronization; selection lives in the graph. -->
      <div hidden style="display:none!important">
        <select id="ppi-design-start" aria-label="Startpanorama"></select>
      </div>
      <div class="ppi-design-top">
        <div class="ppi-design-mini">
          <!-- PPI HIGHLIGHT DESIGN V1 -->
          <label for="ppi-design-highlight-style">Highlight-Design</label>
          <div class="ppi-design-mini-image" id="ppi-highlight-design-preview" data-highlight-style="glass" aria-hidden="true">
            <div class="ppi-highlight-design-sample">
              <span class="ppi-sign-face">
                <span class="ppi-highlight-design-symbol">ⓘ</span><span class="ppi-town-sign-preview-title">Highlight</span>
                <span class="ppi-town-sign-preview-excerpt">
                  Informationen über diesen besonderen Ort
                </span><span class="ppi-highlight-design-arrow">⌃</span>
              </span>
            </div>
          </div>
          <select id="ppi-design-highlight-style" aria-label="Highlight-Design auswählen">
            <option value="glass">Transparent</option>
            <option value="minimal">Minimalistisch</option>
            <option value="card">Infokarte</option>
            <option value="anchored">Infotafel</option>
            <option value="town-sign">Ortsschild</option>
          </select>
        </div>
        <div class="ppi-design-mini ppi-design-watermark" aria-label="Wasserzeichen der Tour">
          <div class="ppi-design-watermark-heading">
            <label for="ppi-design-watermark-id" title="Nur vom Administrator für Touren freigegebene Wasserzeichen">Wasserzeichen <span class="ppi-design-info-mark" aria-label="Nur freigegebene Wasserzeichen" title="Nur vom Administrator freigegebene Wasserzeichen sind auswählbar">ⓘ</span></label>
            <label class="ppi-design-watermark-toggle" title="Wasserzeichen in der Tour anzeigen"><input type="checkbox" id="ppi-design-watermark-enabled"> Anzeigen</label>
          </div>
          <div class="ppi-design-mini-image ppi-design-watermark-preview" aria-live="polite"><img id="ppi-design-watermark-preview" alt="Vorschau des gewählten Wasserzeichens" hidden><span id="ppi-design-watermark-placeholder">Kein Wasserzeichen</span></div>
          <div id="ppi-design-watermark-choice" hidden>
            <select id="ppi-design-watermark-id" aria-label="Wasserzeichen aus der Admin-Galerie"><option value="none">Keine freigegebenen Wasserzeichen</option></select>
          </div>
          <p id="ppi-design-watermark-info" class="ppi-design-watermark-info" aria-live="polite">Nur freigegebene Wasserzeichen verfügbar.</p>
        </div>
        <div class="ppi-design-mini ppi-svg-pin-colors" id="ppi-design-pin-colors">
          <label for="ppi-design-pin-color">Farbe der SVG-Pins</label>
          <div class="ppi-design-mini-image ppi-design-color-preview" title="Farbe auswählen">
            <span id="ppi-design-color-chip" aria-hidden="true"></span>
            <input type="color" id="ppi-design-pin-color" value="#1687bc" aria-label="Farbe der SVG-Pins wählen">
          </div>
          <output id="ppi-design-pin-color-hex" aria-live="polite">#1687BC</output>
          <div class="ppi-svg-color-swatches" aria-label="Voreingestellte Farben"><button type="button" data-pin-color="#1687bc" aria-label="Blau" title="Blau" style="--swatch:#1687bc"></button><button type="button" data-pin-color="#e54848" aria-label="Rot" title="Rot" style="--swatch:#e54848"></button><button type="button" data-pin-color="#32a36b" aria-label="Grün" title="Grün" style="--swatch:#32a36b"></button><button type="button" data-pin-color="#f09629" aria-label="Orange" title="Orange" style="--swatch:#f09629"></button><button type="button" data-pin-color="#ffffff" aria-label="Weiß" title="Weiß" style="--swatch:#ffffff"></button><button type="button" data-pin-color="#111111" aria-label="Schwarz" title="Schwarz" style="--swatch:#111111"></button></div>
          <p class="ppi-design-color-note">Nur für SVG-Pins</p>
        </div>
        <div class="ppi-design-mini"><label for="ppi-design-style">Hotspot-Design</label><div class="ppi-design-mini-image ppi-design-hotspot-preview"><img id="ppi-design-style-preview" alt="Vorschau des ausgewählten Hotspot-Designs"><span id="ppi-design-pin-preview" role="img" aria-label="Vorschau des ausgewählten SVG-Pins" hidden></span><svg id="ppi-design-classic-preview" viewBox="0 0 90 66" aria-label="Klassisches Wechselpunkt-Männchen"><path d="M 13 8 Q 20 28 33 31 L 40 39 M 77 8 Q 68 27 56 31 L 50 39 M 40 39 Q 32 49 31 66 M 50 39 Q 59 49 60 66" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-dasharray="6 4"/><ellipse cx="45" cy="24" rx="10" ry="13" fill="none" stroke="currentColor" stroke-width="4" stroke-dasharray="6 3"/></svg></div><select id="ppi-design-style" aria-label="Hotspot-Design auswählen"><option value="classic">Klassisches Männchen</option><option value="blue">Blauer 360°-Guide – Zielbild bei Hover</option><option value="map-pin">Map-Pin – mit Zielpanorama</option><option value="label-pin">Label-Pin – mit Zielpanorama</option><option value="outline-pin">Kontur-Pin – mit Zielpanorama</option><option value="gps-pin">GPS-Pin – mit Zielpanorama</option><option value="you-pin">Standort-Pin – mit Zielpanorama</option></select></div>
      </div>
      <!-- PPI HIGHLIGHT SIZE CONTROL V14 -->

      <div class="ppi-design-size-row">
        <div class="ppi-design-field"><label for="ppi-design-highlight-size">Größe des Highlight-Designs</label><div class="ppi-design-range"><input type="range" id="ppi-design-highlight-size" min="0" max="4" step="1" value="2" aria-describedby="ppi-design-highlight-size-label"><output id="ppi-design-highlight-size-label">Mittel</output></div></div>
        <div class="ppi-design-field"><label for="ppi-design-size">Größe des Hotspot-Designs</label><div class="ppi-design-range"><input type="range" id="ppi-design-size" min="0" max="4" step="1" value="2" aria-describedby="ppi-design-size-label"><output id="ppi-design-size-label">Mittel</output></div></div>
      </div>

      <!-- END PPI HIGHLIGHT SIZE CONTROL V14 -->
      <details id="ppi-hz">
        <summary>Entfernungsabhängige Highlight-Größe</summary>
        <div class="hz-columns">
          <div>
            <div id="ppi-hz-list"></div>
            <button type="button" id="ppi-hz-reset">Standardwerte wiederherstellen</button>
          </div>
          <div class="hz-example">
            <div id="ppi-hz-scene" aria-hidden="true">
              <img alt="" data-src="<?php p(image_path('photosphere_photos_integration','height.webp')); ?>">
            </div>
            <small>Beispielansicht · 0° liegt am Horizont. Die Gesamtgröße wirkt zusätzlich auf alle Bereiche.</small>
          </div>
        </div>
      </details>


      <fieldset class="ppi-transition-section" id="ppi-planet">
        <legend>Startanimation</legend>
        <label class="ppi-design-switch-v30">
          <span class="ppi-design-switch-caption-v30">Little Planet</span>
          <input type="checkbox" id="ppi-planet-on" role="switch" aria-controls="ppi-planet-options">
        </label>
        <p class="ppi-transition-help">Beim Öffnen der Tour fliegt die Kamera von einer kleinen Weltkugel in die Startansicht. Bei Panoramawechseln und Wiederholungen bleibt der gewohnte Übergang erhalten.</p>
        <div id="ppi-planet-options" hidden>
          <p class="ppi-transition-help" id="ppi-planet-hint">Little Planet ersetzt den separaten Startzoom. Der Flug endet in der gespeicherten Blickrichtung mit dem Standardzoom deines Geräts.</p>
          <div class="ppi-planet-grid">
          <div class="ppi-design-field">
            <label for="ppi-planet-seconds">Flugdauer</label>
            <div class="ppi-design-range">
              <input type="range" id="ppi-planet-seconds" min="3" max="15" value="6">
              <output for="ppi-planet-seconds" id="ppi-planet-time">6 s</output>
            </div>
          </div>
          <div class="ppi-design-field">
            <label for="ppi-planet-turn">Drehung beim Anflug</label>
            <div class="ppi-design-range">
              <input type="range" id="ppi-planet-turn" min="0" max="360" step="1" value="90">
              <output for="ppi-planet-turn" id="ppi-planet-angle">90°</output>
            </div>
          </div>
          </div>
        </div>
      </fieldset>

      <!-- PPI PANORAMA TRANSITION UI V4B -->

      <fieldset id="ppi-design-transition-section"
                class="ppi-transition-section">

        <legend>Panorama-Übergang</legend>

        <p class="ppi-transition-help">
          Bestimme, wie der Wechsel zwischen zwei
          Panoramen dargestellt wird.
        </p>

        <div class="ppi-transition-grid">

      <label class="ppi-transition-card">
        <input type="radio"
               name="ppi-design-transition"
               value="standard" checked>
        <span class="ppi-transition-card-content">
          <svg class="ppi-transition-art"
               viewBox="0 0 180 76"
               aria-hidden="true"
               focusable="false">

<rect width="180" height="76" rx="5" fill="#a5cadc"/>
<path d="M0 39L25 20L48 35L77 13L108 38L145 20L180 39V76H0Z"
      fill="#78946d"/>
<path d="M0 52Q85 38 180 53V76H0Z" fill="#91aa70"/>
<path d="M49 76L85 42L94 42L132 76Z" fill="#c6b8a0"/>


        <rect width="180" height="76" rx="5"
              fill="#000" opacity=".48"/>
        <circle cx="90" cy="27" r="10"
                stroke="#ffffff55" stroke-width="2.5"
                fill="none"/>
        <path d="M90 17A10 10 0 0 1 100 27"
              stroke="#fff" stroke-width="2.5"
              stroke-linecap="round" fill="none"/>
        <text x="90" y="49" fill="#fff"
              font-size="9" text-anchor="middle">
          Panorama wird geladen ...
        </text>
        <rect x="38" y="59" width="104" height="3"
              rx="1.5" fill="#ffffff55"/>
        <rect x="38" y="59" width="67" height="3"
              rx="1.5" fill="#fff"/>

          </svg>
          <span class="ppi-transition-title">
            <span class="ppi-transition-radio"
                  aria-hidden="true"></span>
            Standard
          </span>
          <span class="ppi-transition-description">
            Bisherige Ladefunktion
          </span>
        </span>
      </label>

      <label class="ppi-transition-card">
        <input type="radio"
               name="ppi-design-transition"
               value="fade">
        <span class="ppi-transition-card-content">
          <svg class="ppi-transition-art"
               viewBox="0 0 180 76"
               aria-hidden="true"
               focusable="false">

<rect width="180" height="76" rx="5" fill="#a5cadc"/>
<path d="M0 39L25 20L48 35L77 13L108 38L145 20L180 39V76H0Z"
      fill="#78946d"/>
<path d="M0 52Q85 38 180 53V76H0Z" fill="#91aa70"/>
<path d="M49 76L85 42L94 42L132 76Z" fill="#c6b8a0"/>


        <defs>
          <linearGradient id="ppi-v4b-fade-gradient">
            <stop offset="0" stop-color="#b5d5e6"
                  stop-opacity="0"/>
            <stop offset="1" stop-color="#b5d5e6"
                  stop-opacity="1"/>
          </linearGradient>
        </defs>
        <rect width="180" height="76"
              fill="url(#ppi-v4b-fade-gradient)"/>
        <path d="M62 50L99 30L126 42L180 19V76H62Z"
              fill="#5b94a7" opacity=".65"/>
        <path d="M78 38H104M97 31L104 38L97 45"
              fill="none" stroke="#fff"
              stroke-width="2.5" stroke-linecap="round"/>

          </svg>
          <span class="ppi-transition-title">
            <span class="ppi-transition-radio"
                  aria-hidden="true"></span>
            Überblenden
          </span>
          <span class="ppi-transition-description">
            Weicher Bildwechsel
          </span>
        </span>
      </label>

      <label class="ppi-transition-card">
        <input type="radio"
               name="ppi-design-transition"
               value="motion">
        <span class="ppi-transition-card-content">
          <svg class="ppi-transition-art"
               viewBox="0 0 180 76"
               aria-hidden="true"
               focusable="false">

<rect width="180" height="76" rx="5" fill="#a5cadc"/>
<path d="M0 39L25 20L48 35L77 13L108 38L145 20L180 39V76H0Z"
      fill="#78946d"/>
<path d="M0 52Q85 38 180 53V76H0Z" fill="#91aa70"/>
<path d="M49 76L85 42L94 42L132 76Z" fill="#c6b8a0"/>


        <g fill="none" stroke="#fff"
           stroke-width="2" opacity=".65">
          <path d="M63 22L17 0"/>
          <path d="M113 22L162 0"/>
          <path d="M56 38L0 38"/>
          <path d="M124 38L180 38"/>
          <path d="M63 53L17 76"/>
          <path d="M113 53L162 76"/>
          <path d="M90 18V0"/>
          <path d="M90 59V76"/>
        </g>
        <g fill="none" stroke="#fff" stroke-width="3"
           stroke-linecap="round" stroke-linejoin="round">
          <path d="M80 44L90 34L100 44"/>
          <path d="M80 33L90 23L100 33"/>
        </g>

          </svg>
          <span class="ppi-transition-title">
            <span class="ppi-transition-radio"
                  aria-hidden="true"></span>
            Bewegung
          </span>
          <span class="ppi-transition-description">
            Räumlicher Wechsel
          </span>
        </span>
      </label>

      <label class="ppi-transition-card">
        <input type="radio"
               name="ppi-design-transition"
               value="iris">
        <span class="ppi-transition-card-content">
          <svg class="ppi-transition-art"
               viewBox="0 0 180 76"
               aria-hidden="true"
               focusable="false">

<rect width="180" height="76" rx="5" fill="#a5cadc"/>
<path d="M0 39L25 20L48 35L77 13L108 38L145 20L180 39V76H0Z"
      fill="#78946d"/>
<path d="M0 52Q85 38 180 53V76H0Z" fill="#91aa70"/>
<path d="M49 76L85 42L94 42L132 76Z" fill="#c6b8a0"/>


        <path d="M0 0H180V76H0Z
                 M90 8A30 30 0 1 0 90 68
                 A30 30 0 1 0 90 8Z"
              fill="#151515" fill-rule="evenodd"
              opacity=".88"/>
        <circle cx="90" cy="38" r="30"
                fill="none" stroke="#fff"
                stroke-opacity=".6"/>

          </svg>
          <span class="ppi-transition-title">
            <span class="ppi-transition-radio"
                  aria-hidden="true"></span>
            Blende
          </span>
          <span class="ppi-transition-description">
            Kreisförmiger Wechsel
          </span>
        </span>
      </label>

        </div>

        <p class="ppi-transition-standard-info">
          Die bisherige Ladefunktion bleibt unverändert erhalten.
        </p>

        <div class="ppi-transition-duration">
          <div class="ppi-transition-duration-heading">
            <label for="ppi-design-transition-duration">
              Übergangsdauer
            </label>
            <output id="ppi-transition-duration-value"
                    for="ppi-design-transition-duration">0,8 s</output>
          </div>

          <div class="ppi-transition-range">
            <input type="range"
                   id="ppi-design-transition-duration"
                   min="200"
                   max="2500"
                   step="100"
                   value="800"
                   aria-describedby="ppi-transition-duration-help">
          </div>

          <div class="ppi-transition-range-limits">
            <span>0,2 Sekunden</span>
            <span>2,5 Sekunden</span>
          </div>

          <p id="ppi-transition-duration-help">
            Der Effekt beginnt, sobald das Zielpanorama bereit ist.
          </p>
        </div>

        <p class="ppi-transition-development-info">
          Die Übergangsdauer wird für jede Animation
          einzeln gespeichert. Überfahre oder wähle
          eine Karte für eine animierte Vorschau.
        </p>

      </fieldset>

      <!-- END PPI PANORAMA TRANSITION UI V4B -->


      <div class="ppi-design-layout">
        <div class="ppi-design-group" aria-label="Ansicht und Bedienung">


          <div class="ppi-design-field ppi-design-options">
            <!-- PPI HIGHLIGHT VISIBILITY V1 -->
            <strong style="display:block;margin-bottom:5px">
              Sichtbare Tour-Elemente
            </strong>

            <label class="ppi-design-switch-v30">
<span class="ppi-design-switch-caption-v30">Tour-Titel anzeigen</span>
<input type="checkbox" id="ppi-design-title" checked role="switch">
</label>

            <label class="ppi-design-switch-v30">
<span class="ppi-design-switch-caption-v30">Panorama-Navigation anzeigen</span>
<input type="checkbox" id="ppi-design-nav" checked role="switch">
</label>

            <label class="ppi-design-switch-v30">
<span class="ppi-design-switch-caption-v30">Highlights anzeigen</span>
<input type="checkbox" id="ppi-design-highlights"
                     aria-describedby="ppi-design-highlights-hint"
                     checked role="switch">
</label>

            <div id="ppi-landing-preview-highlights-option">

            <label class="ppi-design-switch-v30">
<span class="ppi-design-switch-caption-v30">Highlights in der Tour-Vorschau anzeigen</span>
<input type="checkbox"
                     id="ppi-design-landing-highlights-hidden"
                     aria-describedby="ppi-design-landing-highlights-hint" role="switch">
</label>

            <small id="ppi-design-landing-highlights-hint"
                   style="display:block;opacity:.75;font-size:11px;line-height:1.4;margin-top:3px">
              Highlight-Karten und Ortsschilder auf der
              öffentlichen Tour-Startseite einblenden.
              Die Highlights innerhalb der Tour bleiben unverändert.
            </small>

            </div>


            <small id="ppi-design-highlights-hint"
                   style="display:block;opacity:.75;font-size:11px;line-height:1.4;margin-top:3px">
              Die automatische Kameraführung zu den Highlights
              bleibt auch bei deaktivierter Anzeige aktiv.
            </small>

            <!-- PPI TOUR VISITOR DESIGN V27 -->

            <div id="ppi-design-visitor-visibility"
                 style="margin-top:12px">
            </div>

            <!-- END PPI TOUR VISITOR DESIGN V27 -->


            <!-- PPI LANDING PREVIEW SETTING V1 -->

            <div class="ppi-landing-preview-option">

              <label class="ppi-landing-preview-setting">

                <span>
                  <strong>Räumliche Tour-Vorschau (Beta)</strong>

                  <small id="ppi-design-landing-preview-hint">
                    Highlights und Panorama-Verbindungen
                    auf der öffentlichen Tour-Startseite
                    anzeigen.
                  </small>
                </span>

                <input type="checkbox"
                       role="switch"
                       id="ppi-design-landing-preview"
                       aria-describedby="ppi-design-landing-preview-hint">

              </label>

            </div>

            <!-- END PPI LANDING PREVIEW SETTING V1 -->

            <!-- PPI LANDING PREVIEW HOTSPOT NAMES V1 -->

            <div class="ppi-landing-preview-option"
                 id="ppi-landing-preview-names-option">

              <label class="ppi-landing-preview-setting">

                <span>
                  <strong>Hotspot-Namen anzeigen</strong>

                  <small id="ppi-design-landing-names-hint">
                    Panoramanamen unterhalb der
                    Verbindungspins einblenden.
                  </small>
                </span>

                <input type="checkbox"
                       role="switch"
                       id="ppi-design-landing-names"
                       aria-describedby="ppi-design-landing-names-hint"
                       checked disabled>

              </label>

            </div>

            <!-- END PPI LANDING PREVIEW HOTSPOT NAMES V1 -->


          </div>
        </div>
        <div class="ppi-design-group" aria-label="Öffentliche Präsentation">

          <div class="ppi-design-field ppi-design-intro">
            <label for="ppi-design-intro">Beschreibung auf der öffentlichen Startseite</label>
            <div class="ppi-intro-toolbar" role="toolbar" aria-label="Beschreibung formatieren">
              <button type="button" data-intro-insert="bullet" title="Aufzählung einfügen">• Aufzählung</button>
              <button type="button" data-intro-insert="number" title="Nummerierung einfügen">1. Nummerierung</button>
              <button type="button" data-intro-insert="link" title="Sicheren Internetlink einfügen">🔗 Link</button>
              <button type="button" id="ppi-intro-icons-toggle" aria-controls="ppi-intro-icons" aria-expanded="false" title="Symbolauswahl öffnen">▦ Symbole</button>
            </div>
            <div class="ppi-intro-icons" id="ppi-intro-icons" role="group" aria-label="Symbole für die Tourbeschreibung einfügen" hidden>
              <div class="ppi-intro-icon-group"><strong>Quad, MTB & Outdoor</strong><div class="ppi-intro-icon-grid">
                <button type="button" data-intro-icon=":quad:" title="Quad / ATV" aria-label="Quad / ATV"><svg viewBox="0 0 64 36" aria-hidden="true" focusable="false"><circle cx="14" cy="27" r="7"/><circle cx="50" cy="27" r="7"/><path d="M12 19 L20 18 L26 14 L41 14 L48 18 L55 19 M20 18 L25 26 L42 26 L48 18 M27 13 L30 9 L38 9 M43 14 L44 8 L50 8"/></svg></button>
                <button type="button" data-intro-icon="🏁" title="Offroad" aria-label="Offroad">🏁</button>
                <button type="button" data-intro-icon="🚵" title="MTB" aria-label="MTB">🚵</button>
                <button type="button" data-intro-icon="🚴" title="Radtour" aria-label="Radtour">🚴</button>
                <button type="button" data-intro-icon="🚲" title="Fahrrad" aria-label="Fahrrad">🚲</button>
                <button type="button" data-intro-icon="🛞" title="Reifen" aria-label="Reifen">🛞</button>
                <button type="button" data-intro-icon="⛰️" title="Berge" aria-label="Berge">⛰️</button>
                <button type="button" data-intro-icon="🥾" title="Wandern" aria-label="Wandern">🥾</button>
                <button type="button" data-intro-icon="🌲" title="Wald" aria-label="Wald">🌲</button>
                <button type="button" data-intro-icon="🧭" title="Kompass" aria-label="Kompass">🧭</button>
                <button type="button" data-intro-icon="🏕️" title="Camping" aria-label="Camping">🏕️</button>
              </div></div>
              <div class="ppi-intro-icon-group"><strong>Foto, Video & 360°</strong><div class="ppi-intro-icon-grid">
                <button type="button" data-intro-icon=":360:" title="360°-Panorama" aria-label="360°-Panorama"><span class="ppi-intro-360-badge">360°</span></button>
                <button type="button" data-intro-icon=":drone:" title="Kameradrohne" aria-label="Kameradrohne"><svg viewBox="0 0 64 36" aria-hidden="true" focusable="false"><circle cx="12" cy="11" r="6"/><circle cx="52" cy="11" r="6"/><path d="M18 13 L27 19 L37 19 L46 13 M18 11 H26 M38 11 H46 M27 19 H37 L40 25 H24 Z"/><rect x="28" y="24" width="8" height="7" rx="2"/></svg></button>
                <button type="button" data-intro-icon="📷" title="Fotokamera" aria-label="Fotokamera">📷</button>
                <button type="button" data-intro-icon="📸" title="Fotoaufnahme" aria-label="Fotoaufnahme">📸</button>
                <button type="button" data-intro-icon="🎥" title="Film-Kamera" aria-label="Film-Kamera">🎥</button>
                <button type="button" data-intro-icon="📹" title="Videokamera" aria-label="Videokamera">📹</button>
                <button type="button" data-intro-icon="🎬" title="Film" aria-label="Film">🎬</button>
                <button type="button" data-intro-icon="🎞️" title="Filmrolle" aria-label="Filmrolle">🎞️</button>
                <button type="button" data-intro-icon="🖼️" title="Galerie" aria-label="Galerie">🖼️</button>
                <button type="button" data-intro-icon="🤳" title="Selfie" aria-label="Selfie">🤳</button>
                <button type="button" data-intro-icon="🌄" title="Panorama" aria-label="Panorama">🌄</button>
                <button type="button" data-intro-icon="🏞️" title="Landschaft" aria-label="Landschaft">🏞️</button>
                <button type="button" data-intro-icon="🔍" title="Zoom" aria-label="Zoom">🔍</button>
                <button type="button" data-intro-icon="🎦" title="Video" aria-label="Video">🎦</button>
                <button type="button" data-intro-icon="📱" title="Handyfoto" aria-label="Handyfoto">📱</button>
                <button type="button" data-intro-icon="👁️" title="Ansicht" aria-label="Ansicht">👁️</button>
                <button type="button" data-intro-icon="✨" title="Besonderes Motiv" aria-label="Besonderes Motiv">✨</button>
                <button type="button" data-intro-icon="🌐" title="Rundumblick" aria-label="Rundumblick">🌐</button>
              </div></div>
              <div class="ppi-intro-icon-group"><strong>Urlaub & Orte</strong><div class="ppi-intro-icon-grid">
                <button type="button" data-intro-icon="🏖️" title="Urlaub" aria-label="Urlaub">🏖️</button>
                <button type="button" data-intro-icon="✈️" title="Flugreise" aria-label="Flugreise">✈️</button>
                <button type="button" data-intro-icon="🧳" title="Reise" aria-label="Reise">🧳</button>
                <button type="button" data-intro-icon="🏠" title="Home" aria-label="Home">🏠</button>
                <button type="button" data-intro-icon="📍" title="Standort" aria-label="Standort">📍</button>
                <button type="button" data-intro-icon="🗺️" title="Karte" aria-label="Karte">🗺️</button>
                <button type="button" data-intro-icon="🌍" title="Welt" aria-label="Welt">🌍</button>
                <button type="button" data-intro-icon="☀️" title="Sonne" aria-label="Sonne">☀️</button>
                <button type="button" data-intro-icon="🌅" title="Sonnenuntergang" aria-label="Sonnenuntergang">🌅</button>
                <button type="button" data-intro-icon="⭐" title="Highlight" aria-label="Highlight">⭐</button>
                <button type="button" data-intro-icon="❤️" title="Favorit" aria-label="Favorit">❤️</button>
                <button type="button" data-intro-icon="🏡" title="Ferienhaus" aria-label="Ferienhaus">🏡</button>
              </div></div>
            </div>            <textarea id="ppi-design-intro" rows="4" maxlength="300" placeholder="Begrüßung, Aufzählungen, Links und Symbole"></textarea>
            <p>Optional, maximal 300 Zeichen (einschließlich Listenzeichen, Links und Symbolcodes). Listen, Links und Symbole erscheinen formatiert auf der öffentlichen Startseite. Quad, Drohne und 360° erscheinen dort als eigene Vektorsymbole.</p>
          </div>
        </div>
      </div>

    </section>

    <!-- PPI PLAYBACK V5B1 -->
    <section id="ppi-step-audio" hidden>
      <h2>Hintergrundmusik</h2>
      <label><input id="ps-enable" type="checkbox"> Musik für diese Tour aktivieren</label>
      <p>Die Musik läuft bei Panoramawechseln und Tourpausen weiter.</p>
      <div class="ps-columns">
        <div>
          <h3>Wiedergabeliste</h3>
          <div id="ps-list"></div>
          <div class="ps-track"><select id="ps-song" aria-label="Musiktitel"></select>
            <button type="button" id="ps-add">+ Hinzufügen</button></div>
          <button type="button" id="ps-cloud">+ MP3 aus Nextcloud</button>
          <dialog id="ps-picker" aria-labelledby="ps-picker-title">
            <strong id="ps-picker-title">MP3 aus Nextcloud hinzufügen</strong>
            <p>Wähle eine eigene, teilbare MP3 bis 25 MiB. Bei aktiver Musik können Tourbesucher den Dateinamen sehen und die Datei herunterladen. Bitte nur Musik auswählen, die du teilen darfst.</p>
            <button type="button" id="ps-back">↑ Zurück</button> <button type="button" id="ps-done">Schließen</button>
            <p id="ps-info" role="status"></p><div id="ps-files"></div>
          </dialog>
          <audio id="ps-sample" hidden preload="metadata"></audio>
          <div class="ps-preview">
            <button type="button" id="ps-listen" aria-label="Vorhören"></button>
            <div class="ps-detail">
              <strong id="ps-caption" role="status">Vorhören</strong>
              <div class="ps-flex"><input id="ps-position" type="range" min="0" max="120" value="0" step="0.1" aria-label="Vorhörposition"><small id="ps-stamp">0:00 / –:––</small></div>
            </div>
            <div class="ps-flex ps-loud"><button type="button" id="ps-sound" aria-label="Stummschalten"></button><input id="ps-monitor" type="range" min="0" max="100" aria-label="Vorhörlautstärke"></div>
          </div>
        </div>
        <div>
          <h3>Wiedergabe</h3>
          <label>Musik starten<select id="ps-start">
            <option value="start">Beim Tourstart</option>
            <option value="intro">Nach dem Anflug</option>
            <option value="manual">Manuell</option>
          </select></label>
          <p>Auf dem Startbildschirm wird die Musik nur vorgeladen.</p>
          <label>Wiedergabemodus<select id="ps-mode">
            <option value="loop">Endlosschleife</option>
            <option value="once">Liste einmal abspielen</option>
            <option value="shuffle">Zufällig · endlos</option>
          </select></label>
          <label>Startlautstärke <output id="ps-level"></output>
            <input id="ps-volume" type="range" min="0" max="100"></label>
          <label><input type="checkbox" id="ps-fade"> Sanft ein- und ausblenden</label>
        </div>
      </div>
    </section>
    <style>
    #ppi-tours-app #ppi-step-audio{--music:var(--color-primary-element,#0075b9);--tint:var(--color-primary-element-light,#e6f4fc)}
    #ppi-step-audio[hidden],#ppi-step-audio audio[hidden]{display:none!important}
    #ppi-tours-app #ppi-step-audio .ps-columns{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,324px),1fr));gap:12px}
    #ppi-tours-app #ppi-step-audio .ps-columns>div{border:1px solid var(--color-border);border-radius:12px;padding:13px;min-width:0}
    #ppi-tours-app #ppi-step-audio h3{margin:0 0 8px;padding:0;font:650 16px/1.35 system-ui}
    #ppi-tours-app #ppi-step-audio h2{margin-block:8px}
    #ppi-tours-app #ppi-step-audio label{display:block;margin:8px 0 0;font-weight:600}
    #ppi-tours-app #ppi-step-audio label:has(input[type=checkbox]){display:flex;align-items:center;gap:8px;line-height:1.35;min-height:26px}
    #ppi-tours-app #ppi-step-audio input[type=checkbox]{margin:0!important;position:static!important;transform:none!important;flex:none}
    #ppi-tours-app #ppi-step-audio p{font-size:13px;line-height:1.45;color:var(--color-text-maxcontrast);margin:4px 0 10px}
    #ppi-tours-app #ppi-step-audio select{display:block;min-width:0;width:100%;margin:4px 0 0;min-height:36px}
    #ppi-tours-app #ppi-step-audio .ps-track{display:flex;align-items:center;gap:5px;padding:4px 2px;border-radius:8px}
    #ppi-tours-app #ppi-step-audio .ps-track[data-current=true]{background:var(--tint);color:var(--color-primary-element-light-text,#005887)}
    #ppi-tours-app #ppi-step-audio .ps-track span{flex:1;overflow-wrap:anywhere}
    #ppi-tours-app #ppi-step-audio .ps-track select{flex:1;margin:0}
    #ppi-tours-app #ppi-step-audio button{display:inline-grid;place-items:center;flex:none;min-width:32px;min-height:32px;margin:0;padding:4px 6px;border-radius:8px}
    #ppi-tours-app #ppi-step-audio button svg{display:block;width:17px;height:17px}
    #ppi-step-audio #ps-list{max-height:245px;overflow:auto}
    #ppi-step-audio .ps-preview{display:flex;align-items:center;gap:9px;background:var(--color-background-hover,#f1f6fa);border:1px solid var(--color-border);border-radius:12px;padding:9px;margin-top:8px;flex-wrap:wrap}
    #ppi-step-audio .ps-detail{flex:1 1 152px;min-width:0}
    #ppi-step-audio .ps-flex{display:flex;gap:6px;align-items:center}
    #ppi-step-audio .ps-loud{flex:0 0 94px;margin-left:auto}
    #ppi-tours-app #ppi-step-audio #ps-listen{height:38px;width:38px;border-radius:50%;background:var(--music);color:var(--color-primary-element-text,#fff)}
    #ppi-tours-app #ppi-step-audio #ps-sound{background:transparent;color:inherit;border:none}
    #ppi-step-audio #ps-stamp{white-space:nowrap;font:12px system-ui;font-variant-numeric:tabular-nums}
    #ppi-step-audio #ps-caption{display:block;font-size:13px;overflow-wrap:anywhere}
    #ppi-tours-app #ppi-step-audio input[type=range]{display:block;min-width:0;width:100%;margin:0;padding:0;height:26px;accent-color:var(--music)}
    #ppi-tours-app #ppi-step-audio .ps-flex input[type=range]{flex:1;width:0}
    #ppi-tours-app #ppi-step-audio #ps-level{float:right;color:var(--color-primary-element-text-dark,var(--color-main-text))}
    @media(pointer:coarse){#ppi-tours-app #ppi-step-audio button{min-height:38px;min-width:36px}}
    #ppi-step-audio #ps-picker{width:min(430px,92vw);max-height:80dvh;box-sizing:border-box;overflow:auto;position:fixed;inset:0;margin:auto;padding:16px;border:1px solid var(--color-border);border-radius:16px;background:var(--color-main-background);color:var(--color-main-text)}
    #ppi-step-audio #ps-picker:not([open]){display:none!important}
    #ppi-step-audio #ps-picker::backdrop{background:#07172288}
    #ppi-tours-app #ppi-step-audio #ps-files button{display:block;width:100%;margin:4px 0;text-align:left;overflow-wrap:anywhere;white-space:normal;height:auto;padding:8px}
    #ppi-step-audio #ps-info{overflow-wrap:anywhere}
    </style>
    <section id="ppi-step-playback"
             hidden
             aria-labelledby="pv-title">

      <h2 id="pv-title">Wiedergabe der Tour</h2>

      <div class="pv-main">
        <label class="pv-line">Automatische Tour aktivieren<input type="checkbox" role="switch" id="pv-enabled"></label>
      </div>

      <div id="pv-options" hidden>

        <details open>
          <summary>Start und Reihenfolge</summary>

          <label class="pv-line">Beim Öffnen starten<input type="checkbox" role="switch" id="pv-start"></label>

          <label for="pv-order">Reihenfolge</label>

          <select id="pv-order">
            <option value="overview">Panorama-Übersicht</option>
            <option value="route">Individuelle Route</option>
            <option value="links">Verknüpfungen folgen</option>
          </select>

          <p id="pv-route" hidden>
            Die individuelle Route lässt sich ab V5G bearbeiten.
          </p>

          <p id="pv-links" hidden>
            Bei mehreren Verknüpfungen muss das nächste
            Ziel noch festgelegt werden.
          </p>

          <label class="pv-line">Tour wiederholen<input type="checkbox" role="switch" id="pv-repeat" checked></label>

        </details>

        <details open>
          <summary>Panoramawechsel</summary>

          <label for="pv-mode">Wechselbedingung</label>

          <select id="pv-mode">
            <option value="both">Rotation und Highlights</option>
            <option value="time">Anzeigedauer</option>
            <option value="angle">Rotationswinkel</option>
            <option value="highlights">Alle Highlights</option>
          </select>


        <div id="pv-angle-row">
          <label for="pv-angle">Rotationswinkel</label>
          <div class="pv-line">
            <input id="pv-angle"
                   type="range"
                   min="90"
                   max="720"
                   step="45"
                   value="360"
                   data-unit="°">
            <output id="pv-angle-value"
                    for="pv-angle">360°</output>
          </div>
        </div>



        <div id="pv-time-row">
          <label for="pv-time">Anzeigedauer</label>
          <div class="pv-line">
            <input id="pv-time"
                   type="range"
                   min="10"
                   max="180"
                   step="5"
                   value="30"
                   data-unit=" s">
            <output id="pv-time-value"
                    for="pv-time">30 s</output>
          </div>
        </div>


          <p id="pv-hint" aria-live="polite"></p>

        </details>

        <details open>
          <summary>Pause und Fortsetzung</summary>

          <label class="pv-line">Bei Bedienung pausieren<input type="checkbox" role="switch" id="pv-pause" checked></label>

          <div id="pv-resume">


        <div id="pv-delay-row">
          <label for="pv-delay">Automatisch fortsetzen nach</label>
          <div class="pv-line">
            <input id="pv-delay"
                   type="range"
                   min="0"
                   max="60"
                   step="5"
                   value="10"
                   data-unit=" s">
            <output id="pv-delay-value"
                    for="pv-delay">10 s</output>
          </div>
        </div>


            <p>Bei 0 Sekunden nur manuell fortsetzen.</p>

          </div>

        </details>

        <details open>
          <summary>Countdown und Lesezeit</summary>

          <label class="pv-line">Countdown anzeigen<input type="checkbox" role="switch" id="pv-count" checked></label>


        <div id="pv-seconds-row">
          <label for="pv-seconds">Countdown-Dauer</label>
          <div class="pv-line">
            <input id="pv-seconds"
                   type="range"
                   min="1"
                   max="15"
                   step="1"
                   value="5"
                   data-unit=" s">
            <output id="pv-seconds-value"
                    for="pv-seconds">5 s</output>
          </div>
        </div>


          <label class="pv-line">Highlight-Lesezeit abwarten<input type="checkbox" role="switch" id="pv-read" checked></label>

        </details>

        <details class="pv-wide">

          <summary>Einstellungen je Panorama</summary>

          <p>
            Individuelle Einstellungen für Dauer, Drehung
            und Übergang sind für V5H geplant.
          </p>

        </details>

      </div>

    </section>
    <!-- END PPI PLAYBACK V5B1 -->

    <div id="ppi-step-share" hidden>
    <h2>Tour freigeben</h2>
    <p class="ppi-step-help">Hier verwaltest du deinen öffentlichen Tour-Link, sein Ablaufdatum und die Erneuerung des Tokens. Passwortschutz, Ablaufdatum und Token-Verwaltung stehen hier zur Verfügung.</p>
    <section class="ppi-tour-share-box" aria-label="Öffentliche Tour-Freigabe">
      <div class="ppi-share-heading"><strong>Bisheriger Hauptlink</strong><span id="ppi-share-state">Nicht freigegeben</span></div>
      <p>Nur die gespeicherten Panoramen dieser Tour werden über den Link erreichbar. Jeder mit dem Link kann diese Bilder ansehen.</p>
      <div class="ppi-share-actions">
        <button type="button" id="ppi-share-enable">Öffentlichen Link erstellen</button>
        <button type="button" id="ppi-share-disable" hidden>Hauptlink deaktivieren</button>
      </div>
      <div class="ppi-share-expiry-row"><label for="ppi-share-expiry">Ablaufdatum (optional, 00:00 Uhr)</label><input type="date" id="ppi-share-expiry" aria-label="Ablaufdatum der öffentlichen Freigabe"/><button type="button" id="ppi-share-expiry-save" hidden>Ablaufdatum speichern</button><span class="ppi-share-expiry-hint">Ablauf am gewählten Datum um 00:00 Uhr in deiner Nextcloud-Zeitzone. Ohne Datum bleibt der Link gültig, bis du ihn deaktivierst.</span></div>
      <div class="ppi-share-password-row">
        <label for="ppi-share-password">Passwortschutz (optional)</label>
        <span id="ppi-share-password-state">Kein Passwort eingerichtet</span>
        <div class="ppi-share-password-controls">
          <input id="ppi-share-password" type="password" autocomplete="new-password" maxlength="128" placeholder="Passwort nach Nextcloud-Freigaberichtlinie" />
          <button type="button" id="ppi-share-password-save">Passwort setzen / ändern</button>
          <button type="button" id="ppi-share-password-remove" hidden>Passwort entfernen</button>
        </div>
        <span class="ppi-share-expiry-hint">Es gelten die Nextcloud-Admin-Einstellungen „Passwortrichtlinien freigeben“. Passwörter werden nur gehasht gespeichert; Änderungen sperren frühere Besuchersitzungen.</span>
      </div>
      <div class="ppi-share-custom-row" aria-label="Individuellen Freigabelink festlegen">
        <label for="ppi-share-custom-token">Individueller Link-Token (optional)</label>
        <div class="ppi-share-custom-controls"><input id="ppi-share-custom-token" type="text" maxlength="64" minlength="6" spellcheck="false" autocomplete="off" placeholder="z. B. meine-insel-tour" /><button type="button" id="ppi-share-custom-save">Wunsch-Token übernehmen</button></div>
        <span class="ppi-share-expiry-hint">6–64 Zeichen: Kleinbuchstaben, Ziffern und Bindestriche. Ein eigener Token ist leichter zu erraten: Verwende dafür möglichst Passwortschutz. Beim Ändern wird der alte Link ungültig.</span>
      </div>
      <div id="ppi-share-link-wrap" hidden><label for="ppi-share-link">Tour-Link</label>
        <div class="ppi-share-url-row"><input id="ppi-share-link" type="text" readonly aria-label="Öffentlicher Tour-Link" />
          <button type="button" id="ppi-share-copy">Link kopieren</button>
          <button type="button" id="ppi-share-open">Testlink öffnen</button><button type="button" id="ppi-share-rotate">Token erneuern</button></div>
      </div>
    </section>
    <section class="ppi-tour-share-box ppi-startpage-extra-links" aria-label="Zusätzliche Freigabelinks">
      <div class="ppi-share-heading"><strong>Weitere Freigabelinks</strong><span>Unabhängige Links pro Tour</span></div>
      <p>Erstelle zusätzliche Links mit eigener Bezeichnung, Ablaufdatum (00:00 Uhr in deiner Nextcloud-Zeitzone) und eigenem Passwort. Bestehende Links bleiben unverändert.</p>
      <div class="ppi-extra-create">
        <label>Bezeichnung<input type="text" id="ppi-extra-name" maxlength="60" placeholder="z. B. Freunde, Familie oder Verein"></label>
        <label>Ablaufdatum (optional, 00:00 Uhr)<input type="date" id="ppi-extra-expiry"></label>
        <label>Passwort (optional)<input type="password" id="ppi-extra-password" maxlength="128" autocomplete="new-password" placeholder="Nach Nextcloud-Richtlinie"></label>
        <button type="button" id="ppi-extra-create">+ Weiteren Link erstellen</button>
      </div>
      <div id="ppi-extra-list" class="ppi-extra-list" aria-live="polite"></div>
    </section>
    </div><div id="ppi-step-edit">
    <div style="display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-top:22px">
      <h2>Panoramen und Verbindungen</h2>
      <button type="button" id="ppi-tour-add">+ Panorama hinzufügen</button>
    </div>
    <p class="ppi-graph-desktop-hint" style="color:var(--color-text-maxcontrast)">Die Linien zeigen deine Verbindungen. Für genaue Wechselpunkte öffne ein Panorama und platziere den Hotspot direkt in der 360°-Ansicht.</p>
    <p class="ppi-graph-mobile-hint">Tippe auf ein Panorama, um Wechselpunkte zu setzen. Vorhandene Verbindungen stehen direkt unter dem jeweiligen Bild.</p>
    <div id="ppi-tour-graph" style="border:1px solid var(--color-border);border-radius:12px;background:var(--color-background-dark);min-height:200px;overflow:auto"></div>
    <div class="ppi-tour-link-legacy" hidden>
      <select id="ppi-tour-from" aria-label="Ausgangspanorama"></select>
      <select id="ppi-tour-to" aria-label="Zielpanorama"></select>
      <button id="ppi-tour-link" type="button">Verbindung hinzufügen</button>
    </div>
    <p style="color:var(--color-text-maxcontrast);margin-top:22px">Wechselpunkte erscheinen im Tour-Editor und in freigegebenen Touren – niemals beim normalen Öffnen einzelner Bilder in Nextcloud Dateien oder Fotos.</p>
    </div>
  </section>
  <section class="ppi-tour-card" id="ppi-tour-picker" hidden tabindex="-1" aria-label="Panorama aus Dateien auswählen">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px"><h2>Panorama aus Dateien auswählen</h2><button id="ppi-picker-close" type="button">Schließen</button></div>
    <p id="ppi-picker-path" style="word-break:break-all;color:var(--color-text-maxcontrast)">/</p>
    <div class="ppi-picker-toolbar"><button id="ppi-picker-up" type="button">← Eine Ebene zurück</button><span id="ppi-picker-selection-count">0 ausgewählt</span><button id="ppi-picker-add-selected" class="primary" type="button" disabled>Panoramen hinzufügen</button></div>
    <div class="ppi-picker-section-title"><h3 class="ppi-picker-heading">Ordner</h3></div>
    <div id="ppi-picker-folders" class="ppi-picker-folder-grid"></div>
    <div class="ppi-picker-section-title"><h3 class="ppi-picker-heading">Panorama-Vorschaubilder</h3><span id="ppi-picker-results" aria-live="polite"></span></div>
    <div class="ppi-picker-filters" role="search" aria-label="Panorama-Suche und Filter">
      <div class="ppi-picker-filter-search ppi-picker-search-combined"><div class="ppi-picker-search-labels"><label for="ppi-picker-search">Suche</label><label for="ppi-picker-search-mode" id="ppi-picker-search-mode-label">Dateiname</label></div><div class="ppi-picker-search-control"><input id="ppi-picker-search" type="search" autocomplete="off" placeholder="Suchbegriff eingeben …" aria-label="Suchbegriff"><div id="ppi-picker-tag-wrap" class="ppi-picker-tag-wrap" hidden><select id="ppi-picker-tag" aria-label="Nextcloud-Tag auswählen" title="Vorhandenen Nextcloud-Tag auswählen"><option value="">Alle Tags</option></select></div><div class="ppi-picker-search-mode-wrap"><select id="ppi-picker-search-mode" aria-label="Suchbereich wählen" title="Suchbereich wählen"><option value="name">Dateiname</option><option value="tags">Tags</option></select><span class="ppi-picker-search-chevron" aria-hidden="true">⌄</span></div></div></div>
      <label>Sortieren<select id="ppi-picker-sort"><option value="name_asc">Name A–Z</option><option value="name_desc">Name Z–A</option><option value="newest">Neueste zuerst</option><option value="oldest">Älteste zuerst</option><option value="size_desc">Größte zuerst</option></select></label>
      <label>Tourstatus<select id="ppi-picker-status"><option value="unused" selected>Noch nicht in dieser Tour</option><option value="all">Alle Panoramen</option><option value="used">Bereits in dieser Tour</option></select></label>
      <label>Geändert<select id="ppi-picker-date"><option value="any">Beliebiges Datum</option><option value="30d">Letzte 30 Tage</option><option value="year">Dieses Jahr</option></select></label>
      <label>Dateigröße<select id="ppi-picker-size"><option value="any">Beliebige Größe</option><option value="lt20">&lt; 20 MB</option><option value="gt20">Über 20 MB</option><option value="gt30">Über 30 MB</option><option value="gt40">Über 40 MB</option><option value="gt50">Über 50 MB</option></select></label>
      <div class="ppi-picker-filter-actions">
        <div class="ppi-picker-switches" role="group" aria-label="Ordner- und Panorama-Anzeige">
          <label class="ppi-picker-inline"><input type="checkbox" id="ppi-picker-recursive"> Unterordner einbeziehen</label>
          <label class="ppi-picker-inline" title="Die 360°-Filtereinstellung wird dauerhaft in deinem Nextcloud-Konto gespeichert"><input id="ppi-picker-panorama-only" type="checkbox" <?php if ($_['pickerPanoramaOnly']) { print_unescaped('checked'); } ?>> Nur erkannte 360°-Panoramen anzeigen</label>
        </div>
        <button id="ppi-picker-reset-filters" type="button">Filter zurücksetzen</button>
      </div>
    </div>
    <p id="ppi-picker-limit-warning" role="status" hidden></p>
    <div id="ppi-picker-images" class="ppi-picker-image-grid"></div>
    <p style="color:var(--color-text-maxcontrast);margin-top:12px">Mehrere JPEG-Dateien markieren und mit „Panoramen hinzufügen“ übernehmen. Die Bilder müssen für die spätere 360°-Darstellung geeignete Panorama-Metadaten besitzen. Dateivorschauen werden von Nextcloud geladen.</p>
  </section>
  <div id="ppi-tour-preview" class="ppi-tour-preview" role="dialog" aria-modal="true" aria-label="360°-Tour-Panorama" hidden>
    <div class="ppi-preview-window" tabindex="-1">
      <div class="ppi-preview-header"><strong id="ppi-preview-title">Panorama</strong><div class="ppi-preview-header-actions"><button type="button"
        id="ppi-preview-help-button"
        aria-haspopup="dialog"
        aria-controls="ppi-preview-help-dialog"
        aria-label="Hilfe zum Panoramaeditor"
        title="Hilfe zum Panoramaeditor">
  <svg width="19" height="19" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8" stroke-linecap="round"
       aria-hidden="true">
    <circle cx="12" cy="12" r="9"/>
    <path d="M9 9a3 3 0 1 1 4.5 2.6C12 12.5 12 13 12 14"/>
    <circle cx="12" cy="17" r=".7" fill="currentColor"/>
  </svg>
  <span>Hilfe</span>
</button><button type="button" id="ppi-preview-close">Schließen ×</button></div></div>

<!-- PPI PANORAMA EDITOR HELP V1 -->

<dialog id="ppi-preview-help-dialog"
        aria-labelledby="ppi-preview-help-title">

  <header class="ppi-editor-help-header">
    <div>
      <h2 id="ppi-preview-help-title">Hilfe zum Panoramaeditor</h2>
      <p>Photo Sphere – 360° Panorama</p>
    </div>
    <button type="button"
            id="ppi-preview-help-close"
            aria-label="Hilfe schließen"
            title="Hilfe schließen">×</button>
  </header>

  <div class="ppi-editor-help-scroll">

    <p class="ppi-editor-help-intro">
      Gestalten Sie individuelle 360°-Touren mit
      Wechselpunkten, Startansichten und Highlights.
      Wählen Sie ein Thema aus, um die ausführliche
      Erklärung zu öffnen.
    </p>

<details class="ppi-editor-help-topic"><summary>1. Das Panorama bedienen</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 144" role="img" aria-label="Panorama drehen und neigen">
<rect x="4" y="4" width="352" height="112"
      rx="7" fill="#b9dbe9"/>
<path d="M4 72 Q70 37 130 72 T260 58
         T356 70 V116 H4Z" fill="#78956c"/>
<path d="M4 93 Q150 81 356 88 V116 H4Z"
      fill="#77a2b3"/>

    <g stroke="white" stroke-width="2.5"
       fill="none" stroke-linecap="round">
      <path d="M75 53 H285
               M86 43 L75 53 L86 63
               M274 43 L285 53 L274 63"/>
      <path d="M180 18 V91
               M171 27 L180 18 L189 27
               M171 82 L180 91 L189 82"/>
      <circle cx="180" cy="53" r="12"/>
    </g>
    <text x="180" y="136" text-anchor="middle"
          font-size="11" fill="currentColor">
      Horizontal und vertikal frei bewegen
    </text>
    </svg>
    <dl>
      <dt>Panorama drehen</dt>
      <dd>Mit gedrückter Maustaste nach links oder rechts
      ziehen. Dadurch verändert sich die horizontale
      Blickrichtung.</dd>

      <dt>Blickhöhe verändern</dt>
      <dd>Das Panorama nach oben oder unten ziehen.</dd>

      <dt>Zoom einstellen</dt>
      <dd>Im Panoramaeditor mit Strg und Mausrad
      den Bildausschnitt verändern.
      Das normale Mausrad dient dem Scrollen im Editor.
      Die Zoomgrenzen werden durch die
      Viewer-Einstellungen bestimmt.</dd>

      <dt>Touchscreen</dt>
      <dd>Mit einem Finger die Blickrichtung verändern,
      mit zwei Fingern den Bildausschnitt vergrößern
      oder verkleinern.</dd>
    </dl>
    </div></details>
<details class="ppi-editor-help-topic" open><summary>2. Individuelle Startansicht und Startanimation</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 145" role="img" aria-label="Vergleich der Zoomstufen">
    <rect x="4" y="4" width="164" height="112"
          rx="7" fill="#b9dbe9"/>
    <rect x="192" y="4" width="164" height="112"
          rx="7" fill="#b9dbe9"/>

    <path d="M4 71 Q70 39 168 67 V116 H4Z"
          fill="#78956c"/>
    <path d="M192 70 Q250 32 356 64 V116 H192Z"
          fill="#78956c"/>

    <rect x="69" y="61" width="33" height="29"
          fill="#e9ddc9"/>
    <path d="M63 61 L85 44 L108 61Z"
          fill="#925e4d"/>

    <rect x="236" y="48" width="76" height="61"
          fill="#e9ddc9"/>
    <path d="M225 48 L274 12 L323 48Z"
          fill="#925e4d"/>

    <rect x="51" y="29" width="70" height="75"
          rx="4" fill="none" stroke="white"
          stroke-width="2" stroke-dasharray="4 3"/>

    <path d="M173 60 H187 M181 54 L187 60 L181 66"
          fill="none" stroke="currentColor"
          stroke-width="2"/>

    <g fill="currentColor" font-size="11"
       text-anchor="middle">
      <text x="86" y="135">Weiter Bildausschnitt</text>
      <text x="274" y="135">Gespeicherter Zoom</text>
    </g>
    </svg>
    <p>Für jedes Panorama einer Tour kann eine eigene
    Startansicht gespeichert werden. Diese bestimmt,
    welchen Bildausschnitt Besucher beim Öffnen sehen.</p>

    <ol>
      <li>Das Panorama in die gewünschte Richtung drehen.</li>
      <li>Die gewünschte Blickhöhe einstellen.</li>
      <li>Den gewünschten Bildausschnitt heranzoomen.</li>
      <li>„Startansicht speichern“ im Panorama drücken.</li>
    </ol>

    <div class="ppi-editor-help-note">
      <strong>Wichtig: Die Zoomstufe wird mitgespeichert!</strong>
      Die Startansicht besteht aus horizontaler Blickrichtung,
      vertikaler Blickrichtung und Zoomstufe.
    </div>

    <h4>Verhalten der Startanimation</h4>

    <p>Die gespeicherte Ansicht wird auch bei der
    Startanimation der fertigen Tour berücksichtigt.
    Die Animation kann zunächst einen anderen
    Bildausschnitt zeigen und anschließend weich
    zur gespeicherten Zielansicht übergehen.</p>

    <p>Dadurch lassen sich beispielsweise Gebäude,
    Landschaftsdetails oder besondere Orte gezielt
    beim Öffnen eines Panoramas hervorheben.</p>

    <h4>Startansicht zurücksetzen</h4>

    <p>Mit der Schaltfläche ↶ wird die individuelle
    Startansicht entfernt. Danach gelten wieder
    die entsprechenden Standardwerte.</p>

    <p>Eine Änderung der Startansicht verändert
    nicht die ursprüngliche Panoramabilddatei.</p>
    </div></details>
<details class="ppi-editor-help-topic"><summary>3. Wechselpunkte und Zielpanoramen</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 116" role="img" aria-label="Verbindung zwischen zwei Panoramen">
    <rect x="4" y="4" width="144" height="86"
          rx="7" fill="#a5c9db"/>
    <rect x="212" y="4" width="144" height="86"
          rx="7" fill="#b9dbe9"/>
    <path d="M4 60 Q75 30 148 53 V90 H4Z"
          fill="#739066"/>
    <path d="M212 63 Q270 31 356 54 V90 H212Z"
          fill="#78956c"/>
    <circle cx="108" cy="50" r="13"
            fill="#00679e" stroke="white"
            stroke-width="2"/>
    <path d="M102 50 H114 M109 45 L114 50 L109 55"
          fill="none" stroke="white" stroke-width="2"/>
    <path d="M157 47 H203 M194 39 L203 47 L194 55"
          fill="none" stroke="#00679e" stroke-width="2.5"/>
    <g fill="currentColor" font-size="11"
       text-anchor="middle">
      <text x="76" y="108">Panorama A</text>
      <text x="284" y="108">Panorama B</text>
    </g>
    </svg>
    <p>Wechselpunkte verbinden die einzelnen Panoramen
    zu einer interaktiven 360°-Tour. Besucher können
    damit zu anderen Standorten wechseln.</p>

    <ol>
      <li>„Wechselpunkt im Bild setzen“ auswählen.</li>
      <li>Die gewünschte Position im Panorama anklicken.</li>
      <li>Das passende Zielpanorama unterhalb auswählen.</li>
      <li>Die Verbindung speichern und den
      Speichervorgang kontrollieren.</li>
    </ol>

    <p>Die Zielpanoramen werden als Vorschaubilder
    angezeigt. Vorhandene Wechselpunkte ermöglichen
    den direkten Wechsel zum verbundenen Panorama.</p>

    <div class="ppi-editor-help-note">
      Eine Verbindung von Panorama A zu Panorama B
      ist nicht automatisch eine Rückverbindung.
      Legen Sie bei Bedarf auch die Gegenrichtung an.
    </div>

    <p>Nicht mehr benötigte Wechselpunkte können
    über die vorhandene Löschfunktion entfernt werden.
    Das verknüpfte Panorama selbst bleibt erhalten.</p>
    </div></details>
<details class="ppi-editor-help-topic" open><summary>4. Highlights erstellen – Blickrichtung und Zoom</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 155" role="img" aria-label="Ein Highlight speichert Blickrichtung und Zoom">
<rect x="4" y="4" width="352" height="112"
      rx="7" fill="#b9dbe9"/>
<path d="M4 72 Q70 37 130 72 T260 58
         T356 70 V116 H4Z" fill="#78956c"/>
<path d="M4 93 Q150 81 356 88 V116 H4Z"
      fill="#77a2b3"/>

    <rect x="148" y="48" width="64" height="47"
          fill="#e9ddc9"/>
    <path d="M137 48 L180 16 L223 48Z"
          fill="#925e4d"/>
    <rect x="131" y="11" width="98" height="91"
          rx="5" fill="none" stroke="white"
          stroke-width="2" stroke-dasharray="5 3"/>
    <circle cx="180" cy="65" r="13"
            fill="#00679e" stroke="white"
            stroke-width="2"/>
    <text x="180" y="71" font-size="19"
          text-anchor="middle" fill="white">★</text>
    <g fill="#00679e">
      <rect x="4" y="122" width="112" height="29" rx="5"/>
      <rect x="124" y="122" width="112" height="29" rx="5"/>
      <rect x="244" y="122" width="112" height="29" rx="5"/>
    </g>
    <g fill="white" font-size="10" text-anchor="middle">
      <text x="60" y="134">Horizontal</text>
      <text x="60" y="145">Blickrichtung</text>
      <text x="180" y="134">Vertikal</text>
      <text x="180" y="145">Blickhöhe</text>
      <text x="300" y="134">Zoom</text>
      <text x="300" y="145">Blickwinkel</text>
    </g>
    </svg>
    <p>Highlights markieren besondere Orte,
    Gebäude, Sehenswürdigkeiten oder Details
    innerhalb eines Panoramas.</p>

    <ol>
      <li>„Highlight im Bild setzen“ auswählen.</li>
      <li>Den gewünschten Bildausschnitt heranzoomen.</li>
      <li>Das gewünschte Objekt im Panorama anklicken.</li>
      <li>Den Speichervorgang kontrollieren.</li>
    </ol>

    <div class="ppi-editor-help-note">
      <strong>Jedes Highlight speichert drei Kamerawerte:</strong>
      <br>Horizontale Blickrichtung (Yaw)
      <br>Vertikale Blickrichtung (Pitch)
      <br>Blickwinkel beziehungsweise Zoomstufe (FOV)
    </div>

    <p>Ein entferntes Gebäude kann beispielsweise
    mit stärkerem Zoom als Highlight gespeichert werden.
    Beim späteren Anfahren des Highlights wird
    der gespeicherte Zoom berücksichtigt.</p>

    <h4>Was bedeutet „Highlight 1 · 83°“?</h4>

    <p>Die Gradzahl beschreibt den gespeicherten
    horizontalen Blickwinkel, auch Field of View
    (FOV) genannt. Sie beschreibt nicht die
    Himmelsrichtung des Highlights.</p>

    <div class="ppi-editor-help-examples">
      <div><strong>35°</strong>Enger Bildausschnitt</div>
      <div><strong>83°</strong>Mittlerer Bildausschnitt</div>
      <div><strong>125°</strong>Weiter Bildausschnitt</div>
    </div>

    <p>Je kleiner der Blickwinkel, desto stärker
    ist der Zoom. Die tatsächliche Darstellung
    berücksichtigt die Zoomgrenzen und die
    geräteabhängige Anpassung.</p>
    </div></details>
<details class="ppi-editor-help-topic"><summary>5. Das Highlight-Schubfach</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 120" role="img" aria-label="Highlight-Schubfach im festen Panoramarahmen">
<rect x="4" y="4" width="352" height="112"
      rx="7" fill="#b9dbe9"/>
<path d="M4 72 Q70 37 130 72 T260 58
         T356 70 V116 H4Z" fill="#78956c"/>
<path d="M4 93 Q150 81 356 88 V116 H4Z"
      fill="#77a2b3"/>

    <rect x="230" y="4" width="126" height="112"
          fill="#f3f6f8"/>

    <path d="M230 12 H221 Q212 12 212 21
             V99 Q212 108 221 108 H230Z"
          fill="#cbd7df" stroke="#aab9c5"/>

    <text x="242" y="19" font-size="10"
          font-weight="bold" fill="#253b48">
      Highlights
    </text>

    <circle cx="108" cy="65" r="12"
            fill="#00679e" stroke="white"
            stroke-width="2"/>
    <text x="108" y="70" font-size="16"
          fill="white" text-anchor="middle">★</text>
    <path d="M216 20 H230" stroke="#99aab7"/><path d="M216 25 H230" stroke="#99aab7"/><path d="M216 30 H230" stroke="#99aab7"/><path d="M216 35 H230" stroke="#99aab7"/><path d="M216 40 H230" stroke="#99aab7"/><path d="M216 45 H230" stroke="#99aab7"/><path d="M216 50 H230" stroke="#99aab7"/><path d="M216 55 H230" stroke="#99aab7"/><path d="M216 60 H230" stroke="#99aab7"/><path d="M216 65 H230" stroke="#99aab7"/><path d="M216 70 H230" stroke="#99aab7"/><path d="M216 75 H230" stroke="#99aab7"/><path d="M216 80 H230" stroke="#99aab7"/><path d="M216 85 H230" stroke="#99aab7"/><path d="M216 90 H230" stroke="#99aab7"/><path d="M216 95 H230" stroke="#99aab7"/><path d="M216 100 H230" stroke="#99aab7"/>
    <rect x="238" y="28" width="110" height="23"
          rx="4" fill="white" stroke="#d4dfe5"/>
    <text x="244" y="38" font-size="9"
          fill="#253b48">★ Highlight 1</text>
    <text x="286" y="48" font-size="9"
          fill="#00679e">◎ ✎ Aa</text><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" x="326.0" y="39.0" color="#00679e"><path d="M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7" /></svg>

    <rect x="238" y="54" width="110" height="23"
          rx="4" fill="white" stroke="#d4dfe5"/>
    <text x="244" y="64" font-size="9"
          fill="#253b48">★ Highlight 2</text>
    <text x="286" y="74" font-size="9"
          fill="#00679e">◎ ✎ Aa</text><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" x="326.0" y="65.0" color="#00679e"><path d="M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7" /></svg>

    <rect x="238" y="80" width="110" height="23"
          rx="4" fill="white" stroke="#d4dfe5"/>
    <text x="244" y="90" font-size="9"
          fill="#253b48">★ Highlight 3</text>
    <text x="286" y="100" font-size="9"
          fill="#00679e">◎ ✎ Aa</text><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" x="326.0" y="91.0" color="#00679e"><path d="M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7" /></svg>

    <rect x="214" y="49" width="16" height="23"
          fill="#dbe4eb"/>
    <text x="222" y="65" fill="#314b60"
          text-anchor="middle" font-size="18">›</text>
    <rect x="5" y="5" width="350" height="110"
          rx="7" fill="none" stroke="#52626e"
          stroke-width="3" opacity=".4"/>
    </svg>
    <p>Die geriffelte Lasche am rechten Panoramarand
    öffnet und schließt die Highlight-Verwaltung.
    Beim Laden weist eine kurze doppelte Bewegung
    auf das Schubfach hin.</p>

    <p>Auch bei geöffnetem Schubfach lässt sich
    das Panorama weiterhin drehen und zoomen.
    Bei vielen Highlights ist die Liste scrollbar.</p>
    <div class="ppi-editor-help-action"><span aria-hidden="true">◎</span><div><strong>Highlight anzeigen</strong><p>Ruft die gespeicherte Blickrichtung und Zoomstufe auf. Das Highlight erscheint im verbleibenden sichtbaren Panoramabereich.</p></div></div><div class="ppi-editor-help-action"><span aria-hidden="true">✎</span><div><strong>Highlight bearbeiten</strong><p>Ruft die bestehende Ansicht auf. Stellen Sie den gewünschten Zoom ein und wählen Sie die neue Position des Highlights.</p></div></div><div class="ppi-editor-help-action"><span aria-hidden="true">Aa</span><div><strong>Highlight umbenennen</strong><p>Vergibt einen individuellen Namen. Position und gespeicherter Zoom bleiben erhalten.</p></div></div><div class="ppi-editor-help-action"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7"></path></svg></span><div><strong>Highlight löschen</strong><p>Entfernt das ausgewählte Highlight. Das Panorama selbst bleibt erhalten.</p></div></div></div></details>
<details class="ppi-editor-help-topic"><summary>6. Highlights und automatische Kameraführung</summary><div class="ppi-editor-help-content">
    <p>Bei aktiver automatischer Highlight-Kameraführung
    berücksichtigt die Tour die gespeicherten
    Blickrichtungen und Zoomstufen.</p>

    <p>Zwischen den Highlights erfolgt ein
    kontinuierlicher Übergang. Die Kamera kann
    einen herangezoomten Ausschnitt wieder verlassen
    und zur nächsten gespeicherten Ansicht wechseln.</p>

    <div class="ppi-editor-help-note">
      <strong>Kameraführung und visuelle Anzeige
      sind voneinander unabhängig.</strong>
    </div>

    <p>Im Bereich „Highlights verwalten“ stehen
    zwei getrennte Einstellungen zur Verfügung:</p>

    <table class="ppi-editor-help-table">
      <thead>
        <tr>
          <th>Anfahren</th>
          <th>Anzeigen</th>
          <th>Verhalten</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>✓</td><td>✓</td><td>Kamera und Anzeige</td></tr>
        <tr><td>✓</td><td>–</td><td>Nur Kameraführung</td></tr>
        <tr><td>–</td><td>✓</td><td>Nur visuelle Anzeige</td></tr>
        <tr><td>–</td><td>–</td><td>Highlight inaktiv</td></tr>
      </tbody>
    </table>

    <p>So lassen sich beispielsweise interessante
    Kamerafahrten erstellen, ohne dass dabei
    ein sichtbares Ortsschild eingeblendet wird.</p>

    <p>Die gespeicherten Highlights bleiben bei
    deaktivierten Optionen erhalten. Übergeordnete
    Einstellungen der Tour und der Autorotation
    werden ebenfalls berücksichtigt.</p>
    </div></details>
<details class="ppi-editor-help-topic"><summary>7. Highlight-Namen, Beschreibungen und Designs</summary><div class="ppi-editor-help-content"><svg class="ppi-editor-help-graphic" viewBox="0 0 360 120" role="img" aria-label="Infotafel und Ortsschild">
<rect x="4" y="4" width="352" height="112"
      rx="7" fill="#b9dbe9"/>
<path d="M4 72 Q70 37 130 72 T260 58
         T356 70 V116 H4Z" fill="#78956c"/>
<path d="M4 93 Q150 81 356 88 V116 H4Z"
      fill="#77a2b3"/>

    <rect x="26" y="15" width="122" height="31"
          rx="5" fill="#283746"/>
    <text x="87" y="34" text-anchor="middle"
          font-size="12" fill="white">ⓘ Infotafel</text>
    <path d="M87 46 L95 62 L98 84"
          fill="none" stroke="white" stroke-width="2"/>
    <circle cx="98" cy="84" r="4"
            fill="white" stroke="#344653"/>

    <rect x="220" y="10" width="90" height="60"
          rx="5" fill="#b5bdb9" stroke="#778480"/>
    <rect x="224" y="14" width="82" height="52"
          rx="3" fill="#ffbf00"/>
    <rect x="227" y="17" width="76" height="46"
          rx="2" fill="none" stroke="#222"/>
    <text x="265" y="36" text-anchor="middle"
          font-weight="bold" font-size="12"
          fill="#222">Ortsschild</text>
    <g text-anchor="middle" font-size="6" fill="#222">
      <text x="265" y="49">Informationen über</text>
      <text x="265" y="57">diesen besonderen Ort</text>
    </g>
    <path d="M265 70 L258 80 L255 91"
          fill="none" stroke="white" stroke-width="2"/>
    <circle cx="255" cy="91" r="4"
            fill="white" stroke="#344653"/>
    </svg>
    <p>Im separaten Bereich „Highlights verwalten“
    können für einzelne Highlights individuelle
    Beschreibungstexte ergänzt werden.</p>

    <p>Unter „Darstellung“ wird das Standarddesign
    der Tour eingestellt. Einzelnen Panoramen kann
    ein abweichendes Design zugewiesen werden.</p>

    <dl>
      <dt>Transparent</dt>
      <dd>Dezente transparente Informationsdarstellung.</dd>

      <dt>Minimalistisch</dt>
      <dd>Reduzierte Darstellung mit wenig Ablenkung.</dd>

      <dt>Infokarte</dt>
      <dd>Informationsorientierte Kartendarstellung.</dd>

      <dt>Infotafel</dt>
      <dd>Objektbezogene Tafel mit sichtbarer Verbindung
      zur Position des Highlights.</dd>

      <dt>Ortsschild</dt>
      <dd>Gelbes Schild mit Rahmen und Verbindungsstab.
      Ohne individuellen Beschreibungstext wird
      ein neutraler Standardtext dargestellt.</dd>
    </dl>

    <p>Infotafel und Ortsschild erscheinen mit
    einer weichen Ein- und Ausblendanimation und
    folgen ihrem jeweiligen Ankerpunkt.</p>

    <p>Die Darstellung im Editor dient der Bearbeitung.
    Das gewählte Highlight-Design wird in der fertigen
    Tour dargestellt.</p>
    </div></details>
<details class="ppi-editor-help-topic"><summary>8. Automatisches Speichern und wichtige Hinweise</summary><div class="ppi-editor-help-content">
    <p>Änderungen an Highlights und Verbindungen
    werden über die Speicherfunktionen der Tour
    übernommen. Die individuelle Startansicht wird
    über die vorgesehene Schaltfläche gespeichert.</p>

    <p>Beachten Sie die jeweiligen Speichermeldungen.
    Schließen Sie den Editor möglichst erst,
    wenn der Speichervorgang erfolgreich beendet ist.</p>

    <p>Bei einem Fehler bleiben entsprechende
    Statusmeldungen sichtbar.</p>

    <p>Wechselpunkte, Highlights und Startansichten
    gehören zur jeweiligen Tour. Die ursprüngliche
    Panoramabilddatei in Nextcloud wird durch diese
    Bearbeitung nicht verändert.</p>

    <div class="ppi-editor-help-note">
      Prüfen Sie die fertige Tour anschließend
      in der Touransicht. Kontrollieren Sie besonders
      Startansicht, Zoomstufen, Wechselpunkte und
      die automatische Kameraführung.
    </div>
    </div></details>

  </div>

  <footer class="ppi-editor-help-footer">

    <!-- PPI FEEDBACK SUPPORT V1 -->

    <a class="ppi-feedback-support"
       href="https://github.com/napoweb/photosphere_photos_integration/issues/new/choose"
       target="_blank"
       rel="noopener noreferrer"
       referrerpolicy="no-referrer"
       title="GitHub in einem neuen Tab öffnen">

      <svg viewBox="0 0 24 24"
           width="20"
           height="20"
           fill="none"
           stroke="currentColor"
           stroke-width="1.7"
           stroke-linecap="round"
           stroke-linejoin="round"
           aria-hidden="true">

        <path d="M21 11a8 8 0 0 1-8 8H8l-5 3V11a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8Z"/>
        <path d="M12 7v8M8 11h8"/>

      </svg>

      <span class="ppi-feedback-support-text">

        <strong>Fehler melden oder Funktionen vorschlagen</strong>

        <small>Hilf uns, Photo Sphere weiter zu verbessern.</small>

      </span>

      <svg viewBox="0 0 24 24"
           width="15"
           height="15"
           fill="none"
           stroke="currentColor"
           stroke-width="1.7"
           stroke-linecap="round"
           stroke-linejoin="round"
           aria-hidden="true">

        <path d="M13 5h6v6M19 5l-9 9"/>
        <path d="M19 13v6H5V5h6"/>

      </svg>

    </a>

    <!-- END PPI FEEDBACK SUPPORT V1 -->


    <button type="button" class="primary"
            id="ppi-preview-help-done">
      Hilfe schließen
    </button>
  </footer>

</dialog>

<!-- END PPI PANORAMA EDITOR HELP V1 -->
<div class="ppi-preview-scroll" tabindex="0" aria-label="Panorama und Verbindungseinstellungen – scrollbar">
      <div class="ppi-preview-body">
        <!-- PPI START VIEW TOOLBAR V1.1 -->
        <div class="ppi-preview-viewport">
          <div id="ppi-preview-sphere" class="ppi-preview-sphere" hidden aria-label="Interaktives 360°-Panorama"></div>
          <div id="ppi-preview-start-view-actions"
               class="ppi-preview-start-view-actions" hidden>
            <div class="ppi-preview-start-view-buttons">
              <button type="button"
                      id="ppi-preview-start-view-reset"
                      title="Standardansicht wiederherstellen"
                      aria-label="Startansicht zurücksetzen"
                      disabled>↶</button>
              <button type="button"
                      id="ppi-preview-start-view-save"
                      disabled>
                <svg class="ppi-start-view-save-icon"
                     viewBox="0 0 24 24"
                     width="16" height="16"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">
                  <path d="M4 3h13l4 4v14H3V3z"/>
                  <path d="M7 3v6h10V3 M7 21v-8h10v8"/>
                </svg>
                <span id="ppi-preview-start-view-save-label">Startansicht speichern</span>
              </button>
            </div>
            <span id="ppi-preview-start-view-status"
                  role="status" aria-live="polite"></span>
          </div>
        </div>
        <img id="ppi-preview-image" alt="Panorama-Vorschau" />
        <!-- PPI PREVIEW START VIEW EDITOR V1 -->
        <div class="ppi-preview-info-row">
          <div class="ppi-preview-info-text">
            <p id="ppi-preview-status" role="status">Panorama-Vorschau</p>

          </div>
        </div>
      </div>
      <div class="ppi-preview-action-footer">
        <!-- PPI PANORAMA HIGHLIGHTS V1 -->
        <div id="ppi-preview-highlight-actions"
             hidden
             style="display:none;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-bottom:8px">
          <button type="button" id="ppi-preview-place"
                  class="primary">+ Wechselpunkt im Bild setzen</button>
          <button type="button" id="ppi-preview-highlight-add"
                  class="primary" disabled>★ Highlight im Bild setzen</button>
        </div>

        <div id="ppi-preview-highlight-panel"
             hidden
             style="display:none;padding:10px;margin-bottom:8px;border:1px solid var(--color-border);border-radius:8px">

          <div id="ppi-preview-highlight-edit" hidden>
            <strong>Highlight bearbeiten</strong>
            <p id="ppi-preview-highlight-hint"></p>

            <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end">
              <button type="button"
                      id="ppi-preview-highlight-cancel">Abbrechen</button>
            </div>
          </div>

          <strong id="ppi-preview-highlight-heading"></strong>

          <div id="ppi-preview-highlight-list"></div>

          <p id="ppi-preview-highlight-status"
             role="status" aria-live="polite"></p>
        </div>

        <div id="ppi-preview-link-controls" hidden class="ppi-preview-link-controls">
          <div class="ppi-preview-target-heading">Zielpanoramen dieser Tour</div>
          <div id="ppi-preview-target-gallery" class="ppi-preview-target-gallery" role="group" aria-label="Zielpanorama auswählen"></div>
          <label for="ppi-preview-link-target" class="ppi-preview-target-fallback">Zielpanorama</label>
          <select id="ppi-preview-link-target" class="ppi-preview-target-fallback" aria-label="Zielpanorama als Liste"></select>
          <div id="ppi-preview-placement" hidden>
            <span id="ppi-preview-coordinates">Position im Panorama wählen</span>
            <button type="button" class="primary" id="ppi-preview-link-add">Ausgewählte Verbindung speichern</button>
            <button type="button" id="ppi-preview-place-cancel">Abbrechen</button>
          </div>
        </div>
      </div>
      </div><!-- /.ppi-preview-scroll -->
    </div>
  </div>
</div>
<style>
/* 0.4.62.60: Mobile tour editor - long filenames must never widen the
   preview header. This also prevents horizontal scroll when Close gets focus. */
@media (max-width: 620px) {
  #ppi-tour-preview .ppi-preview-window,
  #ppi-tour-preview .ppi-preview-scroll,
  #ppi-tour-preview .ppi-preview-body,
  #ppi-tour-preview .ppi-preview-header { min-width:0!important; max-width:100%!important; box-sizing:border-box!important; }
  #ppi-tour-preview .ppi-preview-header { display:flex!important; flex-wrap:nowrap!important; overflow:hidden!important; width:100%!important; }
  #ppi-tour-preview #ppi-preview-title { display:block!important; flex:1 1 0!important; min-width:0!important; max-width:100%!important; overflow:hidden!important; text-overflow:ellipsis!important; white-space:nowrap!important; overflow-wrap:normal!important; }
  #ppi-tour-preview #ppi-preview-close { flex:0 0 auto!important; min-width:0!important; max-width:40%!important; white-space:nowrap!important; }
}

/* 0.4.46: Accessible theme-aware header and clearer editable tour graph. */
#ppi-tours-app #ppi-tour-graph{min-height:250px;overflow:auto;padding:8px;}
#ppi-tours-app .ppi-tour-board{position:relative;isolation:isolate;min-width:0;}
#ppi-tours-app .ppi-tour-arrows{position:absolute;left:0;top:0;pointer-events:none;overflow:visible;}
#ppi-tours-app .ppi-tour-graph-card{position:absolute;transform:translate(-50%,-50%);width:205px;box-sizing:border-box;padding:8px;border:1px solid var(--color-border);border-radius:12px;background:var(--color-main-background);box-shadow:0 3px 15px #0003;z-index:2;display:flex;flex-direction:column;gap:7px;transition:box-shadow .15s ease;}
#ppi-tours-app .ppi-tour-graph-card:hover{box-shadow:0 5px 19px #0004}
#ppi-tours-app .ppi-tour-graph-thumb{appearance:none;display:flex;align-items:center;justify-content:center;position:relative;width:100%;height:108px;min-height:108px;padding:0!important;border:0!important;border-radius:7px;overflow:hidden;cursor:pointer;background:var(--color-background-dark);transition:filter .15s ease}
#ppi-tours-app .ppi-tour-graph-thumb:hover{filter:brightness(1.08)}
#ppi-tours-app .ppi-tour-graph-thumb:focus-visible{outline:3px solid var(--color-primary-element);outline-offset:2px}
#ppi-tours-app .ppi-tour-graph-thumb img{width:100%;height:100%;object-fit:cover}
#ppi-tours-app .ppi-tour-graph-name{font-size:12px;font-weight:650;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-height:18px}
#ppi-tours-app .ppi-tour-card-delete{position:absolute;top:13px;right:13px;z-index:4;appearance:none;padding:0!important;width:30px;min-width:30px;height:30px;min-height:30px;border-radius:50%!important;border:1px solid rgba(150,30,30,.4)!important;background:var(--color-main-background)!important;color:#b92d2d!important;font-size:22px!important;line-height:1!important;box-shadow:0 2px 8px #0005;opacity:0;pointer-events:none;transition:opacity .14s ease}
#ppi-tours-app .ppi-tour-graph-card:hover .ppi-tour-card-delete,#ppi-tours-app .ppi-tour-graph-card:focus-within .ppi-tour-card-delete{opacity:1;pointer-events:auto}
#ppi-tours-app .ppi-tour-card-delete:hover{background:#bd3434!important;color:#fff!important}
@media (hover:none){#ppi-tours-app .ppi-tour-card-delete{opacity:1;pointer-events:auto}}
@media (prefers-reduced-motion:reduce){#ppi-tours-app .ppi-tour-graph-card,#ppi-tours-app .ppi-tour-graph-thumb,#ppi-tours-app .ppi-tour-card-delete{transition:none}}
#ppi-tours-app .ppi-tour-edge-delete{position:absolute;transform:translate(-50%,-50%);z-index:10;border-radius:50%!important;padding:0!important;width:25px;height:25px;min-height:25px;background:var(--color-main-background)!important;color:#bd3434!important;border:1px solid #bd3434!important;line-height:20px;font-size:18px!important;box-shadow:0 2px 6px #0005}
#ppi-tours-app .ppi-tour-edge-delete:hover{background:#bd3434!important;color:#fff!important}

/* Private start page management: same visual language as the existing tour cards. */
#ppi-tours-app .ppi-startpage-switch{display:flex;gap:8px;margin:0 0 14px;flex-wrap:wrap}
#ppi-tours-app .ppi-startpage-switch button{flex:1;min-width:150px;border:1px solid var(--color-border);border-radius:10px;padding:12px!important;background:var(--color-main-background);color:var(--color-main-text)}
#ppi-tours-app .ppi-startpage-switch button[aria-pressed="true"]{border:2px solid var(--color-primary-element);background:var(--color-primary-element-light);font-weight:700}
#ppi-tours-app .ppi-start-page-toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
#ppi-tours-app .ppi-start-page-fields{display:grid;gap:15px;max-width:760px;margin-top:15px}
#ppi-tours-app .ppi-start-page-fields label{display:grid;gap:6px;font-weight:600}
#ppi-tours-app .ppi-start-page-fields input,#ppi-tours-app .ppi-start-page-fields select,#ppi-tours-app .ppi-start-page-fields textarea{width:100%;box-sizing:border-box}
#ppi-tours-app .ppi-startpage-tour-option{display:flex;align-items:center;gap:10px;padding:8px;border-bottom:1px solid var(--color-border)}
#ppi-tours-app .ppi-startpage-tour-option input{width:auto}
#ppi-tours-app .ppi-startpage-private-note{padding:12px;border:1px solid var(--color-border);border-radius:10px;background:var(--color-background-hover);margin-top:15px}
/* 0.4.62.103: Accessible four-step editor with immediate private tour tile preview. */
#ppi-tours-app .ppi-startpage-editor-tabs{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:7px;margin:15px 0;padding:0}
#ppi-tours-app .ppi-startpage-editor-tabs button{white-space:normal;min-height:46px;border:1px solid var(--color-border);border-radius:9px;background:var(--color-main-background);color:var(--color-main-text);font-weight:600;padding:8px!important}
#ppi-tours-app .ppi-startpage-editor-tabs button[aria-current="step"]{border:2px solid var(--color-primary-element);background:var(--color-primary-element-light);font-weight:750}
#ppi-tours-app .ppi-startpage-editor-tabs button:focus-visible{outline:3px solid var(--color-primary-element);outline-offset:2px}
#ppi-tours-app .ppi-startpage-workspace{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:18px;align-items:start}
#ppi-tours-app .ppi-start-page-fields{display:block;min-width:0;margin-top:0}
#ppi-tours-app .ppi-startpage-editor-panel{display:grid;gap:14px;min-width:0}
#ppi-tours-app .ppi-startpage-editor-panel[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-editor-panel h3{margin:0}
#ppi-tours-app .ppi-startpage-editor-panel label{display:grid;gap:7px}
#ppi-tours-app .ppi-startpage-editor-panel input[type="color"]{height:44px;width:85px;padding:3px;cursor:pointer}
#ppi-tours-app .ppi-startpage-preview-column{min-width:0;position:sticky;top:12px}
#ppi-tours-app .ppi-startpage-preview-heading{display:flex;align-items:center;justify-content:space-between;gap:12px}
#ppi-tours-app .ppi-startpage-preview-heading h3{margin:0 0 10px}
#ppi-tours-app #ppi-startpage-dirty{font-size:12px;color:var(--color-text-maxcontrast)}
#ppi-tours-app .ppi-startpage-live-preview{--ppi-startpage-bg:#1d3849;--ppi-startpage-heading:#ffffff;box-sizing:border-box;min-height:330px;overflow:hidden;border-radius:13px;padding:20px 14px 25px;background:var(--ppi-startpage-bg);color:#f4f7fb;border:1px solid rgba(255,255,255,.22);box-shadow:0 6px 21px #0003}
#ppi-tours-app .ppi-startpage-preview-header{text-align:center;padding:22px 6px}
#ppi-tours-app .ppi-startpage-preview-header h2{color:var(--ppi-startpage-heading)!important;font-size:clamp(18px,2vw,29px);overflow-wrap:anywhere;margin:0 0 10px}
#ppi-tours-app .ppi-startpage-preview-header p{color:#f4f7fb!important;font-size:13px;white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.5}
#ppi-tours-app .ppi-startpage-preview-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#ppi-tours-app .ppi-startpage-preview-tile{min-width:0;overflow:hidden;border-radius:9px;background:#ffffff;color:#1d2732;box-shadow:0 5px 14px #0004}
#ppi-tours-app .ppi-startpage-preview-tile img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;background:#213848}
#ppi-tours-app .ppi-startpage-preview-tile strong{display:block;font-size:12px;padding:9px;overflow-wrap:anywhere}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"]{padding:0 0 18px}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-header{padding:35px 12px;background:#0003}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid{margin:15px 14px 0}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"]{background:var(--color-main-background);color:var(--color-main-text)}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header h2{color:var(--color-main-text)!important}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header p{color:var(--color-main-text)!important}
#ppi-tours-app .ppi-startpage-preview-empty{grid-column:1/-1;color:#ffffff!important;text-align:center;font-size:13px}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-empty{color:var(--color-main-text)!important}
#ppi-tours-app .ppi-startpage-preview-note{font-size:12px;color:var(--color-text-maxcontrast);line-height:1.5;margin:10px 0}
@media(max-width:900px){#ppi-tours-app .ppi-startpage-workspace{grid-template-columns:1fr}#ppi-tours-app .ppi-startpage-preview-column{position:static}}
@media(max-width:600px){#ppi-tours-app .ppi-startpage-editor-tabs{grid-template-columns:repeat(2,minmax(0,1fr))}#ppi-tours-app .ppi-startpage-live-preview{min-height:270px}}

/* Start page 0.4.62.104: background selection and responsive card grids. */
#ppi-tours-app .ppi-startpage-tour-option{display:flex!important;flex-direction:row!important;align-items:center!important;gap:12px!important;cursor:pointer;border:1px solid var(--color-border);border-radius:10px;padding:9px!important;margin:0 0 9px;min-width:0}
#ppi-tours-app .ppi-startpage-tour-option img{width:125px;height:72px;max-width:32%;object-fit:cover;border-radius:7px;flex:0 0 auto;background:var(--color-background-dark)}
#ppi-tours-app .ppi-startpage-tour-info{flex:1;min-width:0;display:flex;flex-direction:column;gap:3px}
#ppi-tours-app .ppi-startpage-tour-info strong{font-size:14px;overflow-wrap:anywhere}
#ppi-tours-app .ppi-startpage-tour-info small{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.4;color:var(--color-text-maxcontrast);font-size:12px;font-weight:400}
#ppi-tours-app .ppi-startpage-tour-option input[type=checkbox]{width:20px!important;height:20px!important;flex:0 0 20px}
#ppi-tours-app .ppi-startpage-bg-toolbar{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
#ppi-tours-app .ppi-startpage-bg-toolbar button{min-height:36px}
#ppi-tours-app #ppi-start-page-bg-browser{max-height:300px;overflow:auto;border:1px solid var(--color-border);padding:8px;border-radius:9px}
#ppi-tours-app #ppi-start-page-bg-browser[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-bg-files{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}
#ppi-tours-app .ppi-startpage-bg-files button{display:flex;flex-direction:column;gap:5px;min-width:0;padding:7px;border:1px solid var(--color-border);border-radius:8px;overflow-wrap:anywhere;background:var(--color-main-background);font-size:12px}
#ppi-tours-app .ppi-startpage-bg-files img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:5px}
#ppi-tours-app .ppi-startpage-live-preview{background-image:linear-gradient(#0006,#0006),var(--ppi-startpage-image,none);background-size:cover;background-position:center}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="auto"]{grid-template-columns:repeat(2,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="auto"] .ppi-startpage-preview-tile:only-child{grid-column:1/-1}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(3):last-child) .ppi-startpage-preview-tile:first-child{grid-column:1/-1}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="2"]{grid-template-columns:repeat(2,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="3"]{grid-template-columns:repeat(3,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"]{grid-template-columns:repeat(4,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]{grid-template-columns:repeat(5,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-tile small{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;padding:0 9px 9px;font-size:11px;line-height:1.4;color:#52606e}
@media(max-width:600px){#ppi-tours-app .ppi-startpage-preview-grid[data-cols]{grid-template-columns:repeat(2,minmax(0,1fr))}#ppi-tours-app .ppi-startpage-tour-option img{width:90px;height:60px}}
@media(max-width:420px){#ppi-tours-app .ppi-startpage-preview-grid[data-cols]{grid-template-columns:1fr}#ppi-tours-app .ppi-startpage-preview-grid .ppi-startpage-preview-tile{grid-column:auto!important}}


/* 0.4.62.105: fast illustrated layout choice, preview cards and true split header */
#ppi-tours-app .ppi-startpage-layout-presets{min-width:0;border:1px solid var(--color-border);border-radius:10px;padding:11px}
#ppi-tours-app .ppi-startpage-layout-presets-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(102px,1fr));gap:8px}
#ppi-tours-app .ppi-startpage-layout-preset{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;min-height:88px;padding:9px 5px!important;border:2px solid var(--color-border)!important;background:var(--color-main-background)!important;color:var(--color-main-text)!important;border-radius:10px;cursor:pointer}
#ppi-tours-app .ppi-startpage-layout-preset[aria-pressed="true"]{border-color:var(--color-primary-element)!important;background:var(--color-primary-element-light)!important;box-shadow:0 0 0 1px var(--color-primary-element)}
#ppi-tours-app .ppi-startpage-layout-preset:focus-visible{outline:3px solid var(--color-primary-element);outline-offset:2px}
#ppi-tours-app .ppi-startpage-layout-preset>span:last-child{font-size:12px;font-weight:650}
#ppi-tours-app .ppi-layout-mini{display:grid;gap:3px;width:66px;height:36px;grid-template-columns:repeat(2,1fr);grid-auto-rows:1fr}
#ppi-tours-app .ppi-layout-mini i{min-width:0;min-height:0;border-radius:2px;background:var(--color-primary-element,#1768a1);opacity:.8}
#ppi-tours-app .ppi-layout-mini-auto i:first-child{grid-column:1/-1}
#ppi-tours-app .ppi-layout-mini-3{grid-template-columns:repeat(3,minmax(0,1fr))}
#ppi-tours-app .ppi-layout-mini-4{grid-template-columns:repeat(4,minmax(0,1fr))}
#ppi-tours-app .ppi-layout-mini-5{grid-template-columns:repeat(5,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-header p{color:var(--ppi-startpage-description,#ffffff)!important}
#ppi-tours-app .ppi-startpage-preview-tile{border:3px solid #fff!important;border-radius:11px!important;box-shadow:0 7px 22px rgba(0,0,0,.65)!important;background:#fff!important;color:#1d2732!important}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy{padding:9px;background:#fff;color:#1d2732}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong{padding:0 0 5px!important;font-size:13px}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy small{padding:0!important;color:#4c5664}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"]{background-image:none!important;background-color:var(--color-main-background)!important}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-header{background-image:linear-gradient(#0006,#0006),var(--ppi-startpage-image,none);background-color:var(--ppi-startpage-bg);background-size:cover;background-position:center;min-height:140px}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid{margin:15px 14px 0}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header p{color:var(--color-main-text)!important}
#ppi-tours-app #ppi-start-pages-list.ppi-startpages-single{display:grid!important;grid-template-columns:1fr!important}
#ppi-tours-app #ppi-start-pages-list.ppi-startpages-single>.ppi-overview-tile{grid-column:1/-1;width:100%;max-width:none}
#ppi-tours-app #ppi-start-pages-list.ppi-startpages-double{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:16px}
#ppi-tours-app #ppi-start-pages-list.ppi-startpages-multi{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:16px}
#ppi-tours-app #ppi-start-pages-list.ppi-startpages-multi>.ppi-overview-tile:first-child:nth-last-child(3){grid-column:1/-1}
#ppi-tours-app .ppi-startpage-overview-cover{display:block!important;position:relative;min-height:150px;background:#172331 linear-gradient(140deg,#12161e,#34465b);background-position:center;background-size:cover;border-radius:8px 8px 0 0}
#ppi-tours-app .ppi-startpage-overview-cover .ppi-overview-placeholder{background:transparent!important}
@media(min-width:1300px){#ppi-tours-app #ppi-start-pages-list.ppi-startpages-multi:not(:has(>.ppi-overview-tile:nth-child(3):last-child)){grid-template-columns:repeat(3,minmax(0,1fr))!important}}
@media(max-width:620px){#ppi-tours-app #ppi-start-pages-list.ppi-startpages-double,#ppi-tours-app #ppi-start-pages-list.ppi-startpages-multi{grid-template-columns:1fr!important}#ppi-tours-app #ppi-start-pages-list .ppi-overview-tile{grid-column:1/-1!important}}

/* Contrast remains correct over custom Nextcloud background images, in light and dark themes. */
#ppi-tours-app .ppi-tour-intro{padding:18px 20px 14px;border:1px solid var(--color-border);border-radius:14px;background:var(--color-main-background);color:var(--color-main-text);margin-bottom:14px;box-shadow:0 2px 12px rgba(0,0,0,.10)}
#ppi-tours-app .ppi-tour-intro h1{color:var(--color-main-text);line-height:1.25}
#ppi-tours-app .ppi-tour-intro p:not(#ppi-tour-message){color:var(--color-text-maxcontrast)}
#ppi-tours-app #ppi-tour-message{color:var(--color-main-text);background:var(--color-background-hover);border:1px solid var(--color-border);padding:11px 14px;border-radius:9px;margin:12px 0 0;overflow-wrap:anywhere;font-weight:600}
#ppi-tours-app #ppi-tour-message.ppi-notice-success{border-left:4px solid var(--color-success, #16804a)}
#ppi-tours-app #ppi-tour-message.ppi-notice-error{border-left:4px solid var(--color-error, #ba3131)}
/* A light, soft elevation under both connection strokes and their arrowheads. */
#ppi-tours-app .ppi-tour-arrows .ppi-tour-edge-visible{filter:drop-shadow(0 2px 2px rgba(0,0,0,.34));transition:stroke-width .12s ease,stroke .12s ease}
#ppi-tours-app .ppi-tour-arrows marker path{filter:drop-shadow(0 1px 1px rgba(0,0,0,.28))}
#ppi-tours-app .ppi-tour-arrows .ppi-tour-edge-visible.ppi-edge-active{stroke:var(--color-primary-element, #1467a0);stroke-width:5}
#ppi-tours-app .ppi-tour-edge-delete{width:32px;height:32px;min-height:32px;font-weight:700;opacity:0;pointer-events:none;transition:opacity .13s ease;}
#ppi-tours-app .ppi-tour-edge-delete.ppi-edge-active,#ppi-tours-app .ppi-tour-edge-delete:focus-visible{opacity:1;pointer-events:auto}
@media (hover:none){#ppi-tours-app .ppi-tour-edge-delete{opacity:1;pointer-events:auto}}
@media (prefers-reduced-motion:reduce){#ppi-tours-app .ppi-tour-edge-delete,#ppi-tours-app .ppi-tour-arrows .ppi-tour-edge-visible{transition:none}}
 #ppi-tours-app [hidden]{display:none!important}
 #ppi-tours-app #ppi-tour-picker{scroll-margin-top:85px;border:2px solid var(--color-primary-element);box-shadow:0 6px 22px rgba(0,0,0,.15);max-height:calc(100dvh - 110px);overflow-y:auto;overscroll-behavior:contain;scrollbar-gutter:stable;}
 #ppi-tours-app #ppi-tour-picker .ppi-picker-toolbar{position:sticky;top:-1px;z-index:3;background:var(--color-main-background);padding:8px 0;border-bottom:1px solid var(--color-border)}
 #ppi-tours-app .ppi-tour-share-box{border:1px solid var(--color-border);border-radius:12px;padding:14px;margin:16px 0;background:var(--color-background-hover)}
 #ppi-tours-app .ppi-share-heading,.ppi-share-actions,.ppi-share-url-row{display:flex;align-items:center;flex-wrap:wrap;gap:10px}
 #ppi-tours-app .ppi-share-heading{justify-content:space-between}
 #ppi-tours-app .ppi-tour-share-box p{margin:10px 0;font-size:13px}
 #ppi-tours-app #ppi-share-link-wrap{margin-top:12px}
 #ppi-tours-app #ppi-share-link{flex:1 1 300px;min-width:0;max-width:100%}
 #ppi-tours-app .ppi-share-expiry-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:12px 0}
 #ppi-tours-app .ppi-share-password-row{display:flex;flex-direction:column;gap:9px;margin:18px 0 12px}
 #ppi-tours-app .ppi-share-password-controls{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
 #ppi-tours-app #ppi-share-password{min-width:240px;flex:1 1 260px;max-width:400px}
 #ppi-tours-app .ppi-share-custom-row{display:flex;flex-direction:column;gap:8px;margin:15px 0}
 #ppi-tours-app .ppi-share-custom-controls{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
 #ppi-tours-app #ppi-share-custom-token{flex:1 1 230px;min-width:0;max-width:390px}
 #ppi-tours-app .ppi-share-expiry-row input{max-width:205px}
 #ppi-tours-app .ppi-share-expiry-hint{font-size:12px;color:var(--color-text-maxcontrast)}
 #ppi-tours-app .ppi-extra-create{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;align-items:end;margin:14px 0}
 #ppi-tours-app .ppi-extra-create label{display:flex;flex-direction:column;gap:5px;font-size:13px;min-width:0}
 #ppi-tours-app .ppi-extra-create input{width:100%;min-width:0;box-sizing:border-box}
 #ppi-tours-app .ppi-extra-create button{align-self:end}
 #ppi-tours-app .ppi-extra-list{display:grid;gap:12px;margin-top:12px}
 #ppi-tours-app .ppi-extra-entry{border:1px solid var(--color-border);border-radius:10px;padding:12px;min-width:0;background:var(--color-main-background)}
 #ppi-tours-app .ppi-extra-fields{display:flex;gap:8px;flex-wrap:wrap;align-items:end;margin:9px 0}
 #ppi-tours-app .ppi-extra-fields label{display:flex;flex-direction:column;gap:5px;min-width:130px;flex:1 1 160px}
 #ppi-tours-app .ppi-extra-fields input{width:100%;min-width:0;box-sizing:border-box}
 #ppi-tours-app .ppi-extra-link{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
 #ppi-tours-app .ppi-extra-link input{min-width:0;flex:1 1 250px}
 #ppi-tours-app .ppi-extra-link button{flex:0 0 auto}
 #ppi-tours-app .ppi-extra-entry button{min-height:36px}

 #ppi-tours-app .ppi-tour-card{padding:20px;border:1px solid var(--color-border);border-radius:14px;background:var(--color-main-background);margin:0 0 18px}
 #ppi-tours-app h2{font-size:18px;font-weight:650;margin:0}
 #ppi-tours-app button{cursor:pointer}
 #ppi-tours-app .ppi-tour-tile{border:1px solid var(--color-border);border-radius:12px;padding:15px;text-align:left;background:var(--color-background-hover);cursor:pointer;min-height:88px}
 #ppi-tours-app .ppi-tour-tile:hover{border-color:var(--color-primary-element)}
 #ppi-tours-app .ppi-tour-image-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px;border:1px solid var(--color-border);border-radius:10px}
 #ppi-tours-app .ppi-picker-item{padding:10px 12px;border:1px solid var(--color-border);border-radius:8px;display:flex;gap:10px;align-items:center;text-align:left;background:transparent;cursor:pointer}
 #ppi-tours-app .ppi-picker-item:hover{background:var(--color-background-hover)}
 #ppi-tours-app #ppi-tour-graph svg{display:block;max-width:none;min-width:0}

 #ppi-tours-app .ppi-picker-toolbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:12px 0}
 #ppi-tours-app #ppi-picker-selection-count{margin-left:auto;font-weight:600}
 #ppi-tours-app .ppi-picker-heading{font-size:15px;margin:8px 0 6px}
 #ppi-tours-app #ppi-tour-picker .ppi-picker-toolbar{margin:8px 0 4px}
 #ppi-tours-app #ppi-tour-picker .ppi-picker-section-title:first-of-type .ppi-picker-heading{margin-top:4px}
 #ppi-tours-app .ppi-picker-section-title{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
 #ppi-tours-app .ppi-picker-inline{display:flex;align-items:center;gap:6px;font-size:13px}
 #ppi-tours-app .ppi-picker-filter-actions{display:flex;align-items:center;justify-content:space-between;gap:8px 20px;flex:1 0 100%;min-width:0;flex-wrap:wrap;margin-top:2px}
 #ppi-tours-app .ppi-picker-filter-actions .ppi-picker-switches{display:flex;align-items:center;justify-content:flex-start;flex-wrap:wrap;gap:8px 20px;margin:0;padding:0;background:transparent}
 #ppi-tours-app .ppi-picker-filter-actions .ppi-picker-switches .ppi-picker-inline{display:inline-flex;align-items:center;flex:0 0 auto;width:auto;min-width:0;gap:6px;font-size:13px;line-height:1.3;white-space:nowrap;cursor:pointer}
 #ppi-tours-app .ppi-picker-filter-actions .ppi-picker-inline input[type="checkbox"]{display:inline-block;flex:0 0 16px;width:16px!important;min-width:16px!important;max-width:16px!important;height:16px!important;min-height:16px!important;max-height:16px!important;margin:0!important;padding:0!important;box-sizing:border-box;vertical-align:middle}
 #ppi-tours-app .ppi-picker-filters{display:flex;align-items:end;flex-wrap:wrap;gap:8px;margin:4px 0 14px}
 #ppi-tours-app .ppi-picker-filters>label{display:flex;flex:1 1 135px;min-width:120px;flex-direction:column;gap:4px;font-size:12px;line-height:16px}
 #ppi-tours-app .ppi-picker-filters .ppi-picker-filter-search{flex:2 1 300px;min-width:220px;width:auto}
 #ppi-tours-app .ppi-picker-search-combined{display:flex;flex-direction:column;gap:4px;margin-bottom:4px;align-self:flex-end}
 #ppi-tours-app .ppi-picker-search-labels{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;column-gap:8px;min-height:16px;height:16px;box-sizing:border-box}
 #ppi-tours-app .ppi-picker-filters .ppi-picker-search-labels>label{display:block;flex:none;min-width:0;width:auto;margin:0;padding:0;font-size:12px;line-height:16px;white-space:nowrap}
 #ppi-tours-app #ppi-picker-search-mode-label{font-size:11px;color:var(--color-text-maxcontrast);max-width:165px;overflow:hidden;text-overflow:ellipsis;text-align:right;cursor:pointer}
 #ppi-tours-app .ppi-picker-search-control{display:flex;align-items:stretch;min-width:0;width:100%;height:38px;min-height:38px;max-height:38px;box-sizing:border-box;border:1px solid color-mix(in srgb, var(--color-main-text) 55%, var(--color-main-background));border-radius:7px;overflow:hidden;background:var(--color-main-background)}
 #ppi-tours-app .ppi-picker-filters .ppi-picker-search-control input{flex:1 1 auto;min-width:0;width:0;height:36px!important;min-height:36px!important;max-height:36px!important;box-sizing:border-box;margin:0!important;border:0!important;border-radius:0!important;background:transparent;box-shadow:none!important;font-size:14px;line-height:36px;padding:0 10px!important;appearance:none}
 #ppi-tours-app .ppi-picker-search-control input:focus{outline:0;box-shadow:none}
 #ppi-tours-app .ppi-picker-search-control:focus-within{outline:2px solid var(--color-primary-element);outline-offset:1px}
 #ppi-tours-app .ppi-picker-search-control:hover{border-color:color-mix(in srgb, var(--color-main-text) 75%, var(--color-main-background))}
 #ppi-tours-app .ppi-picker-search-mode-wrap{position:relative;flex:0 0 36px;width:36px;border-left:1px solid color-mix(in srgb, var(--color-main-text) 28%, var(--color-main-background));background:var(--color-main-background)}
 #ppi-tours-app .ppi-picker-filters .ppi-picker-search-mode-wrap select{position:absolute;inset:0;width:100%;height:100%;min-height:0;opacity:0;cursor:pointer;z-index:2}
 #ppi-tours-app .ppi-picker-search-chevron{display:flex;align-items:center;justify-content:center;position:absolute;inset:0;pointer-events:none;font-size:0;color:var(--color-main-text)}
 #ppi-tours-app .ppi-picker-search-chevron::after{content:'';display:block;width:0;height:0;border-left:4px solid transparent;border-right:4px solid transparent;border-top:5px solid currentColor}
 #ppi-tours-app .ppi-picker-search-mode-wrap:focus-within{background:var(--color-background-hover)}
 #ppi-tours-app .ppi-picker-filters input:not([type="checkbox"]),#ppi-tours-app .ppi-picker-filters select{min-width:0;width:100%;min-height:38px;box-sizing:border-box}
 #ppi-tours-app #ppi-picker-reset-filters{min-height:38px;margin-left:auto}
 #ppi-tours-app #ppi-picker-results{font-size:14px;font-weight:600;line-height:1.4;color:var(--color-text-maxcontrast)}
 #ppi-tours-app #ppi-picker-limit-warning{padding:8px;background:var(--color-background-hover);border-radius:6px;font-size:13px}
 @media(max-width:620px){#ppi-tours-app .ppi-picker-filters>label{flex:1 1 45%}#ppi-tours-app .ppi-picker-filters .ppi-picker-filter-search{flex-basis:100%;min-width:0}#ppi-tours-app .ppi-picker-search-control input{font-size:14px;padding:0 8px}}
 @media(max-width:620px){#ppi-tours-app .ppi-picker-search-combined{margin-bottom:0}#ppi-tours-app .ppi-picker-filter-actions .ppi-picker-switches{gap:8px 12px}#ppi-tours-app .ppi-picker-filter-actions .ppi-picker-switches .ppi-picker-inline{white-space:normal}}
 #ppi-tours-app .ppi-picker-folder-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:8px}
 #ppi-tours-app .ppi-folder-tile{border:1px solid var(--color-border);background:var(--color-background-hover);border-radius:10px;padding:12px;text-align:left;display:flex;align-items:center;gap:10px;min-height:55px;overflow-wrap:anywhere}
 #ppi-tours-app .ppi-folder-icon{font-size:23px}
 #ppi-tours-app .ppi-picker-image-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px}
 #ppi-tours-app .ppi-pano-card{display:flex;flex-direction:column;position:relative;gap:8px;border:2px solid var(--color-border);border-radius:11px;padding:8px;cursor:pointer;background:var(--color-main-background);min-width:0}
 #ppi-tours-app .ppi-pano-card.ppi-selected{border-color:var(--color-primary-element);background:var(--color-background-hover)}
 #ppi-tours-app .ppi-pano-card input{position:absolute;right:15px;top:15px;z-index:2;accent-color:var(--color-primary-element)}
 #ppi-tours-app .ppi-picker-thumb{position:relative;height:100px;display:flex;align-items:center;justify-content:center;overflow:hidden;background:var(--color-background-dark);border-radius:7px}
 #ppi-tours-app .ppi-pano-thumb{display:block;width:100%;height:100%;object-fit:contain}
 #ppi-tours-app .ppi-thumb-fallback{display:none;font-size:25px}
 #ppi-tours-app .ppi-no-thumb .ppi-thumb-fallback{display:block}
 #ppi-tours-app .ppi-picker-filename{font-size:12px;overflow-wrap:anywhere;line-height:1.4}
 #ppi-tours-app .ppi-picker-view{font-size:12px;min-height:34px;margin-top:auto}
 #ppi-tours-app .ppi-tour-image-row{display:grid;grid-template-columns:115px minmax(100px,1fr) auto;gap:13px;align-items:center}
 #ppi-tours-app .ppi-tour-thumb-wrap{width:115px;height:66px;overflow:hidden;border-radius:7px;background:var(--color-background-dark);display:flex;align-items:center;justify-content:center;cursor:pointer}
 #ppi-tours-app .ppi-image-name{overflow-wrap:anywhere;font-weight:600}
 #ppi-tours-app .ppi-image-controls{display:flex;gap:7px;flex-wrap:wrap}
 .ppi-tour-preview[hidden]{display:none!important}
  .ppi-tour-preview{position:fixed;inset:0;z-index:2147483646;background:rgba(0,0,0,.88);display:flex;align-items:center;justify-content:center;padding:8px;box-sizing:border-box;overflow:hidden!important}
  .ppi-preview-window{box-sizing:border-box;width:min(99vw,1800px);height:calc(100dvh - 16px);max-height:calc(100dvh - 16px);min-height:0;display:flex;flex-direction:column;overflow:hidden;border-radius:12px;background:var(--color-main-background);padding:12px;margin:0;box-shadow:0 14px 65px rgba(0,0,0,.5)}
  .ppi-preview-scroll{display:block;flex:1 1 auto;min-height:0;overflow-y:auto!important;overflow-x:hidden;overscroll-behavior:contain;scrollbar-gutter:stable;touch-action:pan-y;padding:0 5px 18px;}
  .ppi-preview-body{display:block;min-height:0;overflow:visible!important;padding:0 4px 12px;}
 .ppi-preview-header{position:sticky;top:0;z-index:3;background:var(--color-main-background);padding:4px 0 10px}
  .ppi-preview-sphere{width:100%;height:clamp(350px,69dvh,920px);position:relative;overflow:hidden;background:#080e18;border-radius:9px;touch-action:none}
 .ppi-preview-sphere canvas{width:100%;height:100%;display:block;touch-action:none}
 .ppi-hotspot{position:absolute;z-index:2;min-width:43px;min-height:43px;border-radius:50%;border:2px solid #fff!important;background:#1767a0!important;color:white!important;font-size:22px!important;box-shadow:0 3px 16px #000a;transform:translate(-50%,-50%);cursor:pointer}
 .ppi-hotspot:focus-visible{outline:3px solid orange;outline-offset:3px}
 .ppi-hotspot[data-pending="true"]{background:#b45d10!important}
 .ppi-preview-help{line-height:1.5}
 .ppi-preview-header{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
 .ppi-preview-window img{display:block;width:100%;max-height:72vh;object-fit:contain;background:#10151b}
/* The transparent guide image must not inherit the preview window image background. */
.ppi-preview-window img.ppi-hotspot-blue-figure{background:transparent!important;}
 .ppi-preview-window p{font-size:12px;color:var(--color-text-maxcontrast);margin-top:8px}
  .ppi-preview-action-footer{display:block;overflow:visible!important;border-top:1px solid var(--color-border);padding:14px 2px;margin-top:9px;background:var(--color-main-background)}
 .ppi-preview-link-controls{display:flex;gap:12px;align-items:center;flex-wrap:wrap;padding:10px 12px;border:1px solid var(--color-border);border-radius:10px;margin:0}
 #ppi-preview-placement{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
 #ppi-preview-placement[hidden]{display:none!important}
 #ppi-preview-coordinates{font-size:12px}
 .ppi-preview-link-controls[hidden]{display:none!important}
 .ppi-preview-link-controls select{min-width:180px;max-width:100%;flex:1}
 @media(max-width:620px){.ppi-tour-preview{padding:2px}.ppi-preview-window{width:100%;height:calc(100dvh - 4px);max-height:calc(100dvh - 4px);padding:8px;border-radius:7px}.ppi-preview-sphere{height:clamp(240px,58dvh,620px)}.ppi-preview-action-footer{max-height:none}.ppi-preview-link-controls{gap:8px}.ppi-preview-link-controls button{min-height:38px}#ppi-tours-app .ppi-tour-image-row{grid-template-columns:95px 1fr}#ppi-tours-app .ppi-tour-thumb-wrap{width:95px;height:60px}#ppi-tours-app .ppi-image-controls{grid-column:1/-1}#ppi-tours-app .ppi-picker-image-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}

/* Hover preview floats above the scrolling destination gallery without clipping. */
.ppi-target-hover-preview{
  position:fixed!important;z-index:2147483647!important;
  pointer-events:none!important;box-sizing:border-box!important;
  padding:6px!important;border:2px solid #fff!important;
  border-radius:12px!important;background:#102033!important;
  box-shadow:0 12px 38px rgba(0,0,0,.68),0 0 0 1px rgba(255,255,255,.20)!important;
}
.ppi-target-hover-preview[hidden]{display:none!important}
.ppi-target-hover-preview img{
  display:block!important;width:100%!important;height:auto!important;
  aspect-ratio:16/9;max-height:none!important;object-fit:cover!important;
  border-radius:6px!important;background:#132434!important;
}

/* 0.4.43: Scrollbarer Tour-Dialog mit kompakter, stets erreichbarer Zielbildgalerie. */
.ppi-tour-preview{padding:8px!important;align-items:center!important;justify-content:center!important;overscroll-behavior:contain}
.ppi-preview-window{height:calc(100dvh - 16px)!important;max-height:calc(100dvh - 16px)!important;width:min(99vw,1800px)!important;min-height:0!important;display:flex!important;flex-direction:column!important;overflow:hidden!important;}
.ppi-preview-header{position:relative!important;flex:0 0 auto!important;z-index:4!important;}
.ppi-preview-scroll{flex:1 1 auto!important;min-height:0!important;max-height:100%!important;overflow-y:scroll!important;overflow-x:hidden!important;scrollbar-gutter:stable;overscroll-behavior:contain;display:flex!important;flex-direction:column!important;gap:6px;}
.ppi-preview-body{flex:0 0 auto!important;min-height:0!important;padding-bottom:0!important;}
.ppi-preview-sphere{height:clamp(260px,55dvh,720px)!important;max-height:55dvh!important;min-height:260px!important;}
.ppi-preview-action-footer{flex:0 0 auto!important;margin-top:4px!important;padding:10px 2px 20px!important;min-height:0!important;}
.ppi-preview-link-controls{display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:8px!important;}
.ppi-preview-link-controls[hidden]{display:none!important;}
#ppi-preview-placement:not([hidden]){display:flex!important;flex-direction:column!important;align-items:stretch!important;width:100%;gap:9px;}
.ppi-preview-target-heading{font-weight:650;font-size:14px;}
.ppi-preview-target-gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(148px,1fr));gap:10px;max-height:190px;min-height:96px;overflow-y:auto;overscroll-behavior:contain;padding:4px 6px 9px;border:1px solid var(--color-border);border-radius:10px;background:var(--color-background-hover);scrollbar-gutter:stable;}
.ppi-target-card{display:flex;flex-direction:column;align-items:stretch;gap:6px;min-width:0;padding:7px!important;border:2px solid var(--color-border)!important;border-radius:9px!important;background:var(--color-main-background)!important;cursor:pointer!important;text-align:left!important;}
.ppi-target-card[aria-pressed="true"]{border-color:var(--color-primary-element)!important;box-shadow:0 0 0 1px var(--color-primary-element);}
.ppi-target-card img{display:block!important;height:72px!important;width:100%!important;object-fit:cover!important;border-radius:5px!important;max-height:72px!important;}
.ppi-target-card span{font-size:12px;line-height:1.3;overflow-wrap:anywhere;}
.ppi-preview-target-fallback{position:absolute!important;width:1px!important;height:1px!important;overflow:hidden!important;clip-path:inset(50%)!important;white-space:nowrap!important;}
.ppi-preview-window .ppi-preview-help{font-size:12px!important;line-height:1.35!important;margin:5px 0!important;}
@media(max-width:620px){.ppi-preview-sphere{height:42dvh!important;max-height:42dvh!important;min-height:220px!important}.ppi-preview-target-gallery{grid-template-columns:repeat(2,minmax(0,1fr));max-height:190px}.ppi-preview-window{height:calc(100dvh - 6px)!important;max-height:calc(100dvh - 6px)!important}.ppi-preview-scroll{padding-bottom:26px!important}}

/* 0.4.47: Scroll the whole preview window instead of nesting a clipped scroller.
   A single scrolling box ensures that target thumbnails and save controls are reachable. */
#ppi-tour-preview.ppi-tour-preview{overflow-y:hidden!important;align-items:center!important;}
#ppi-tour-preview .ppi-preview-window{
  display:block!important;overflow-y:auto!important;overflow-x:hidden!important;
  overscroll-behavior:contain;scrollbar-gutter:stable;
  height:calc(100dvh - 16px)!important;max-height:calc(100dvh - 16px)!important;
  min-height:0!important;touch-action:pan-y;
}
#ppi-tour-preview .ppi-preview-header{
  position:sticky!important;top:-12px!important;z-index:10!important;
  background:var(--color-main-background);padding:8px 3px 10px;
}
#ppi-tour-preview .ppi-preview-scroll{
  display:block!important;flex:none!important;max-height:none!important;height:auto!important;
  overflow:visible!important;min-height:0!important;padding-bottom:28px!important;
}
#ppi-tour-preview .ppi-preview-body,#ppi-tour-preview .ppi-preview-action-footer{overflow:visible!important;}
#ppi-tour-preview .ppi-preview-target-gallery{max-height:260px;overflow-y:auto!important;}
/* Keep the full tour workspace reachable in Nextcloud's content viewport. */
#content:has(#ppi-tours-app){overflow-y:auto!important;overflow-x:hidden!important;}
#ppi-tours-app{height:auto!important;min-height:100%;padding-bottom:90px!important;}
#ppi-tours-app #ppi-tour-editor{overflow:visible!important;}

/* 0.4.50: centred deletion glyphs and viewport-aware panorama sizing.
   Preserve 0.4.47's single scrolling dialog (overflow-y:auto on preview-window). */
#ppi-tours-app .ppi-tour-card-delete,
#ppi-tours-app .ppi-tour-edge-delete {
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  box-sizing:border-box!important;
  text-align:center!important;
  line-height:1!important;
  text-indent:0!important;
}
#ppi-tours-app .ppi-delete-glyph {
  display:block;
  line-height:1!important;
  font-family:Arial,sans-serif;
  font-size:20px;
  font-weight:600;
  transform:translateY(-1px);
  pointer-events:none;
}
#ppi-tour-preview.ppi-tour-preview { padding:8px!important; }
#ppi-tour-preview .ppi-preview-window {
  width:min(92vw,1800px)!important;
  height:94dvh!important;
  max-height:94dvh!important;
  overflow-y:auto!important;
  overflow-x:hidden!important;
}
#ppi-tour-preview .ppi-preview-sphere {
  height:clamp(380px,70dvh,900px)!important;
  max-height:900px!important;
  min-height:0!important;
}
#ppi-tour-preview #ppi-preview-image {
  max-height:min(70dvh,900px)!important;
}
@media(max-width:620px) {
  #ppi-tour-preview .ppi-preview-window {
    width:calc(100vw - 8px)!important;
    height:calc(100dvh - 8px)!important;
    max-height:calc(100dvh - 8px)!important;
  }
  #ppi-tour-preview .ppi-preview-sphere {
    height:48dvh!important;
    max-height:48dvh!important;
    min-height:220px!important;
  }
}

/* 0.4.51: Always-visible compact target strip and space-reserving panorama.
   Keep the single scrollable preview-window from 0.4.47 as fallback. */
#ppi-tour-preview .ppi-preview-window {
  width:min(94vw,1800px)!important;
  height:calc(100dvh - 16px)!important;
  max-height:calc(100dvh - 16px)!important;
}
#ppi-tour-preview .ppi-preview-header {margin-bottom:4px!important;padding:4px 2px 6px!important;}
#ppi-tour-preview .ppi-preview-body {padding-bottom:2px!important;}
#ppi-tour-preview .ppi-preview-sphere {
  height:clamp(210px,calc(100dvh - 315px),900px)!important;
  max-height:calc(100dvh - 315px)!important;
  min-height:0!important;
}
#ppi-tour-preview #ppi-preview-image {max-height:calc(100dvh - 315px)!important;}
#ppi-tour-preview .ppi-preview-action-footer {margin-top:2px!important;padding:5px 2px 8px!important;}
#ppi-tour-preview .ppi-preview-link-controls {gap:4px!important;padding:5px 9px!important;}
#ppi-tour-preview .ppi-preview-target-heading {font-size:12px!important;line-height:1.1!important;}
#ppi-tour-preview .ppi-preview-target-gallery {
  display:flex!important;flex-wrap:nowrap!important;align-items:stretch!important;
  width:100%;box-sizing:border-box;gap:8px!important;
  max-height:118px!important;min-height:0!important;
  overflow-x:auto!important;overflow-y:hidden!important;padding:3px 5px!important;
  scrollbar-gutter:auto!important;
}
#ppi-tour-preview .ppi-target-card {flex:0 0 132px!important;width:132px!important;gap:3px!important;padding:4px!important;}
#ppi-tour-preview .ppi-target-card img {height:66px!important;max-height:66px!important;}
#ppi-tour-preview .ppi-target-card span {font-size:11px!important;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
#ppi-tour-preview .ppi-preview-help {margin:3px 0!important;font-size:11px!important;}
#ppi-tour-preview .ppi-preview-help summary {cursor:pointer;color:var(--color-text-maxcontrast);}
#ppi-tour-preview .ppi-preview-help p {margin:3px 0!important;}
#ppi-tour-preview #ppi-preview-status {margin:3px 0!important;line-height:1.15!important;}

/* PPI PREVIEW START VIEW EDITOR V1 */

#ppi-tour-preview .ppi-preview-info-row {
    display: grid;
    grid-template-columns: minmax(0,1fr) auto;
    align-items: center;
    gap: 8px 16px;
    width: 100%;
    box-sizing: border-box;
    margin: 4px 0;
}

#ppi-tour-preview .ppi-preview-info-text {
    min-width: 0;
}

#ppi-tour-preview .ppi-preview-start-view-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;
    gap: 3px;
}

#ppi-tour-preview .ppi-preview-start-view-actions[hidden] {
    display: none !important;
}

#ppi-tour-preview .ppi-preview-start-view-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

#ppi-tour-preview .ppi-preview-start-view-buttons button {
    min-height: 34px;
    margin: 0;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    white-space: nowrap;
    cursor: pointer;
}

#ppi-tour-preview #ppi-preview-start-view-save {
    background: var(--color-background-dark,#e4eff5);
    color: var(--color-main-text,#174e70);
    border: 1px solid var(--color-border,#ccc);
    font-weight: 600;
}

#ppi-tour-preview #ppi-preview-start-view-save:hover:not(:disabled) {
    background: var(--color-background-hover,#d5e5ee);
}

#ppi-tour-preview #ppi-preview-start-view-reset {
    min-width: 34px;
    padding: 3px 7px;
    font-size: 21px;
    line-height: 1;
}

#ppi-tour-preview .ppi-preview-start-view-buttons button:disabled {
    opacity: .45;
    cursor: default;
}

#ppi-tour-preview #ppi-preview-start-view-status {
    font-size: 11px;
    line-height: 1.3;
    text-align: right;
    color: var(--color-text-maxcontrast,#666);
}

#ppi-tour-preview #ppi-preview-start-view-status[data-state="success"] {
    color: var(--color-success-text,#24853d);
}

#ppi-tour-preview #ppi-preview-start-view-status[data-state="error"] {
    color: var(--color-error-text,#b3261e);
}

@media(max-width:620px) {
    #ppi-tour-preview .ppi-preview-info-row {
        grid-template-columns: minmax(0,1fr);
        gap: 6px;
    }
}

/* END PPI PREVIEW START VIEW EDITOR V1 */

#ppi-tour-preview #ppi-preview-placement:not([hidden]) {flex-direction:row!important;flex-wrap:wrap!important;gap:6px!important;}
@media(max-height:680px) {
  #ppi-tour-preview .ppi-preview-sphere {height:max(190px,calc(100dvh - 300px))!important;max-height:calc(100dvh - 300px)!important;}
  #ppi-tour-preview .ppi-preview-target-gallery {max-height:96px!important;}
  #ppi-tour-preview .ppi-target-card img {height:50px!important;max-height:50px!important;}
}
@media(max-width:620px) {
  #ppi-tour-preview .ppi-preview-window {width:calc(100vw - 8px)!important;height:calc(100dvh - 8px)!important;max-height:calc(100dvh - 8px)!important;}
  #ppi-tour-preview .ppi-preview-sphere {height:max(215px,calc(100dvh - 320px))!important;max-height:calc(100dvh - 320px)!important;}
  #ppi-tour-preview .ppi-target-card {flex-basis:118px!important;width:118px!important;}
}

/* 0.4.52: Tour loading veil, matching the completed 360° viewer animation. */
#ppi-tour-preview .ppi-sphere-loading{position:absolute;inset:0;z-index:9;overflow:hidden;background:#121820;display:flex;align-items:center;justify-content:center;color:white;font:600 15px/1.3 system-ui,sans-serif;opacity:1;transition:opacity .52s ease-out;pointer-events:none;border-radius:inherit}
#ppi-tour-preview .ppi-sphere-loading-done{opacity:0}
#ppi-tour-preview .ppi-sphere-loading-done .ppi-sphere-loading-content{opacity:0;transition:opacity .15s ease-out}
#ppi-tour-preview .ppi-sphere-loading-preview{position:absolute;inset:-24px;background-position:center;background-size:cover;filter:blur(17px);transform:scale(1.05);opacity:.65}
#ppi-tour-preview .ppi-sphere-loading-progress-preview{position:absolute;inset:-24px;background-position:center;background-size:cover;filter:blur(12px);transform:scale(1.05);opacity:.83;clip-path:inset(0 0 100% 0);transition:clip-path .55s cubic-bezier(.35,0,.25,1);pointer-events:none}
#ppi-tour-preview .ppi-sphere-loading-preview-complete{clip-path:inset(0 0 0 0)}
#ppi-tour-preview .ppi-sphere-loading-content{position:relative;z-index:1;padding:20px 24px;width:min(330px,86%);box-sizing:border-box;border-radius:16px;background:rgba(8,16,25,.55);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(8px);text-align:center}
#ppi-tour-preview .ppi-sphere-loading-spinner{width:36px;height:36px;border:3px solid rgba(255,255,255,.26);border-top-color:#fff;border-radius:50%;margin:0 auto 15px;animation:ppi-tour-spin .9s linear infinite}
#ppi-tour-preview .ppi-sphere-loading-detail{font:500 12px/1.4 system-ui,sans-serif;margin-top:6px;opacity:.85}
#ppi-tour-preview .ppi-sphere-loading-track{width:100%;height:7px;border-radius:999px;overflow:hidden;background:rgba(255,255,255,.24);margin-top:16px}
#ppi-tour-preview .ppi-sphere-loading-fill{width:32%;height:100%;border-radius:inherit;background:#fff;animation:ppi-tour-loading 1.5s ease-in-out infinite}
@keyframes ppi-tour-spin{to{transform:rotate(360deg)}}
@keyframes ppi-tour-loading{0%{transform:translateX(-120%)}50%{transform:translateX(120%)}100%{transform:translateX(340%)}}
@media(prefers-reduced-motion:reduce){#ppi-tour-preview .ppi-sphere-loading-spinner,#ppi-tour-preview .ppi-sphere-loading-fill{animation:none}#ppi-tour-preview .ppi-sphere-loading{transition:none}}

/* 0.4.55: Outside-the-frustum markers must remain hidden even with flex!important. */
.ppi-preview-sphere .ppi-hotspot[hidden], #ppi-public-sphere .ppi-hotspot[hidden]{display:none!important;}

/* 0.4.53: Tour guide with a real destination preview, scoped to tour viewers only. */
.ppi-preview-sphere .ppi-hotspot-person, #ppi-public-sphere .ppi-hotspot-person{
  display:flex!important; flex-direction:column;align-items:center;justify-content:flex-start;
  width:96px!important;height:116px!important;min-width:0!important;min-height:0!important;
  padding:0!important;border:0!important;border-radius:0!important;background:transparent!important;
  box-shadow:none!important;color:#fff!important; transform:translate(-50%,-70%)!important;
  cursor:pointer;overflow:visible!important;isolation:isolate;
}
.ppi-hotspot-person .ppi-hotspot-photo{display:block;box-sizing:border-box;width:92px;height:53px;padding:3px;
  border:3px dashed #fff;border-radius:8px;background:#17202b;box-shadow:0 2px 9px #000a;transform:rotate(-3deg);}
.ppi-hotspot-person .ppi-hotspot-thumb{display:block!important;width:100%!important;height:100%!important;max-height:none!important;
  object-fit:cover!important;border-radius:3px!important;background:#2a343d!important;}
.ppi-hotspot-person .ppi-hotspot-figure{display:block;width:80px;height:63px;margin-top:-2px;filter:drop-shadow(1px 1px 2px #000);pointer-events:none;}
.ppi-hotspot-person:hover .ppi-hotspot-photo,.ppi-hotspot-person:focus-visible .ppi-hotspot-photo{border-color:#ffffffcc;box-shadow:0 3px 13px #0009;}
@media(max-width:650px){.ppi-preview-sphere .ppi-hotspot-person,#ppi-public-sphere .ppi-hotspot-person{transform:translate(-50%,-70%) scale(.8)!important}}

/* The centre of the cross is the centre of its button, independent of text metrics. */
#ppi-tours-app .ppi-delete-glyph {position:relative!important;display:block!important;width:15px!important;height:15px!important;font-size:0!important;transform:none!important;line-height:0!important;flex:0 0 15px!important;}
#ppi-tours-app .ppi-delete-glyph::before,#ppi-tours-app .ppi-delete-glyph::after {content:"";position:absolute;left:0;top:6.5px;width:15px;height:2px;background:currentColor;border-radius:2px;transform:rotate(45deg);}
#ppi-tours-app .ppi-delete-glyph::after{transform:rotate(-45deg)}
/* 0.4.62.38: Place removal control with its centre over the thumbnail’s rounded top-right corner. */
#ppi-tours-app .ppi-tour-graph-card .ppi-tour-card-delete{top:8px!important;right:8px!important;transform:translate(50%,-50%)!important;}

/* 0.4.57: Tour-Karten und Setup-Navigation */
#ppi-tours-app .ppi-tour-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,310px),1fr));gap:16px;margin-top:16px}
#ppi-tours-app .ppi-overview-tile{min-width:0;overflow:hidden;border:1px solid var(--color-border);border-radius:13px;background:var(--color-main-background);box-shadow:0 2px 8px #0001}
#ppi-tours-app .ppi-overview-thumb{width:100%;height:150px;object-fit:cover;display:block;background:var(--color-background-dark)}
#ppi-tours-app .ppi-overview-placeholder{height:150px;display:grid;place-items:center;font-size:42px;background:var(--color-background-hover)}
#ppi-tours-app .ppi-overview-body{padding:14px;display:flex;flex-direction:column;gap:10px}
#ppi-tours-app .ppi-overview-name{font-size:17px;margin:0;overflow-wrap:anywhere}
#ppi-tours-app .ppi-overview-status{font-size:12px;color:var(--color-text-maxcontrast)}

/* PPI VISITOR COUNTER STYLE V1 */

#ppi-tours-app .ppi-overview-visitor-count {
    display: inline-flex;
    align-items: center;
    vertical-align: middle;
    gap: 4px;
    color: inherit;
    font-size: inherit;
    line-height: inherit;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

#ppi-tours-app .ppi-overview-visitor-count svg {
    display: block;
    width: 15px;
    height: 15px;
    flex: 0 0 15px;
}

/* END PPI VISITOR COUNTER STYLE V1 */

/* PPI VISITOR DETAILS STYLE V1 */

#ppi-tours-app .ppi-overview-visitor-row {
    margin-top: 5px;
}

#ppi-tours-app button.ppi-overview-visitor-count {
    min-height: 28px !important;
    padding: 3px 6px !important;
    margin: 0 !important;
    background: transparent !important;
    border: 0 !important;
    border-radius: 6px !important;
    color: var(--color-text-maxcontrast) !important;
    cursor: pointer;
}

#ppi-tours-app button.ppi-overview-visitor-count:hover,
#ppi-tours-app button.ppi-overview-visitor-count:focus-visible {
    background: var(--color-background-hover) !important;
    color: var(--color-main-text) !important;
}

#ppi-tours-app .ppi-visitor-details-dialog {
    position: fixed;
    inset: 0;
    margin: auto;
    box-sizing: border-box;
    width: min(760px, calc(100vw - 28px));
    max-width: calc(100vw - 28px);
    max-height: calc(100dvh - 40px);
    overflow: auto;
    padding: 24px;
    color: var(--color-main-text);
    background: var(--color-main-background);
    border: 1px solid var(--color-border);
    border-radius: 18px;
    box-shadow: 0 15px 65px #0005;
}

#ppi-tours-app .ppi-visitor-details-dialog::backdrop {
    background: rgba(0, 0, 0, .55);
    backdrop-filter: blur(3px);
}

#ppi-tours-app .ppi-visitor-details-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
}

#ppi-tours-app .ppi-visitor-details-header h2 {
    margin: 0 0 4px;
    font-size: 23px;
    font-weight: 650;
}

#ppi-tours-app .ppi-visitor-details-subtitle {
    margin: 0;
    overflow-wrap: anywhere;
    color: var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-visitor-details-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    flex: 0 0 38px;
    width: 38px;
    min-width: 38px;
    height: 38px;
    min-height: 38px;
    padding: 0 !important;
    margin: 0 !important;
    line-height: 1;
    font-size: 25px;
    border-radius: 50%;
}

/* PPI VISITOR CLOSE BUTTON CENTER V1 */

#ppi-tours-app .ppi-visitor-details-close {
    text-align: center;
    vertical-align: middle;
}

/* END PPI VISITOR CLOSE BUTTON CENTER V1 */

#ppi-tours-app .ppi-visitor-details-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin: 0 0 20px;
}

#ppi-tours-app .ppi-visitor-details-metric {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
    padding: 14px;
    border: 1px solid var(--color-border);
    background: var(--color-background-hover);
    border-radius: 12px;
}

#ppi-tours-app .ppi-visitor-details-metric span {
    font-size: 12px;
    color: var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-visitor-details-metric strong {
    font-size: clamp(18px, 3vw, 29px);
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

#ppi-tours-app .ppi-visitor-details-periods {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 6px;
    margin-bottom: 15px;
}

#ppi-tours-app .ppi-visitor-details-periods button {
    min-width: 0;
    padding: 8px 4px !important;
    border-radius: 9px;
}

#ppi-tours-app .ppi-visitor-details-periods
button[aria-pressed="true"] {
    background: var(--color-primary-element) !important;
    color: var(--color-primary-element-text) !important;
}

#ppi-tours-app .ppi-visitor-details-chart {
    min-width: 0;
    overflow-x: auto;
}

#ppi-tours-app .ppi-visitor-details-chart > svg {
    display: block;
    width: 100%;
    min-width: 380px;
    height: auto;
}

#ppi-tours-app .ppi-visitor-grid-line {
    stroke: var(--color-border);
    stroke-width: 1;
}

#ppi-tours-app .ppi-visitor-axis-label {
    font-size: 11px;
    fill: var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-visitor-chart-bar {
    fill: var(--color-primary-element);
}

#ppi-tours-app .ppi-visitor-chart-bar:hover {
    opacity: .8;
}

#ppi-tours-app .ppi-visitor-details-status,
#ppi-tours-app .ppi-visitor-details-footer {
    color: var(--color-text-maxcontrast);
    font-size: 12px;
    text-align: center;
}

#ppi-tours-app .ppi-visitor-details-status:empty {
    display: none;
}

#ppi-tours-app .ppi-visitor-data-table {
    padding: 10px 0;
    font-size: 12px;
}

#ppi-tours-app .ppi-visitor-data-table summary {
    cursor: pointer;
}

#ppi-tours-app .ppi-visitor-data-table table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
}

#ppi-tours-app .ppi-visitor-data-table th,
#ppi-tours-app .ppi-visitor-data-table td {
    padding: 6px;
    border-bottom: 1px solid var(--color-border);
    text-align: left;
}

#ppi-tours-app .ppi-visitor-data-table th:last-child,
#ppi-tours-app .ppi-visitor-data-table td:last-child {
    text-align: right;
}

@media (max-width: 520px) {
    #ppi-tours-app .ppi-visitor-details-dialog {
        padding: 15px;
    }

    #ppi-tours-app .ppi-visitor-details-metrics {
        gap: 5px;
    }

    #ppi-tours-app .ppi-visitor-details-metric {
        padding: 8px;
    }

    #ppi-tours-app .ppi-visitor-details-header h2 {
        font-size: 19px;
    }
}

/* END PPI VISITOR DETAILS STYLE V1 */

/* PPI VISITOR DETAILS POLISH STYLE V1 */

#ppi-tours-app .ppi-visitor-details-header-actions {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
    gap: 8px;
}

#ppi-tours-app button.ppi-visitor-details-refresh {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    flex: 0 0 38px;
    width: 38px;
    min-width: 38px;
    height: 38px;
    min-height: 38px;
    padding: 0 !important;
    border-radius: 50%;
}

#ppi-tours-app .ppi-visitor-details-refresh svg {
    display: block;
    width: 19px;
    height: 19px;
    flex: 0 0 19px;
}

#ppi-tours-app .ppi-visitor-details-refresh:disabled {
    cursor: wait;
    opacity: .65;
}

#ppi-tours-app .ppi-visitor-bar-value {
    font-size: 11px;
    font-weight: 650;
    font-variant-numeric: tabular-nums;
    fill: var(--color-main-text);
}

#ppi-tours-app .ppi-visitor-details-dialog[open].ppi-visitor-dialog-opening {
    animation: ppiVisitorDialogEnter
        .22s cubic-bezier(.2,.7,.25,1) both;
}

#ppi-tours-app .ppi-visitor-details-dialog[open].ppi-visitor-dialog-opening::backdrop {
    animation: ppiVisitorBackdropEnter
        .22s ease-out both;
}

#ppi-tours-app .ppi-visitor-chart-bar {
    transform-box: fill-box;
    transform-origin: center bottom;
    animation: ppiVisitorBarEnter
        .38s cubic-bezier(.2,.7,.25,1) both;
}

#ppi-tours-app .ppi-visitor-bar-value {
    animation: ppiVisitorValueEnter
        .24s .15s ease-out both;
}

#ppi-tours-app .ppi-visitor-refresh-loading svg {
    animation: ppiVisitorRefreshSpin
        .8s linear infinite;
}

@keyframes ppiVisitorDialogEnter {
    from {
        opacity: 0;
        transform: translateY(9px) scale(.985);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes ppiVisitorBackdropEnter {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes ppiVisitorBarEnter {
    from { transform: scaleY(0); }
    to { transform: scaleY(1); }
}

@keyframes ppiVisitorValueEnter {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes ppiVisitorRefreshSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@media (max-width: 520px) {

    #ppi-tours-app .ppi-visitor-details-header-actions {
        gap: 5px;
    }

    #ppi-tours-app .ppi-visitor-details-metric span {
        font-size: 11px;
        overflow-wrap: anywhere;
    }
}

@media (prefers-reduced-motion: reduce) {

    #ppi-tours-app .ppi-visitor-details-dialog[open],
    #ppi-tours-app .ppi-visitor-details-dialog[open]::backdrop,
    #ppi-tours-app .ppi-visitor-chart-bar,
    #ppi-tours-app .ppi-visitor-bar-value,
    #ppi-tours-app .ppi-visitor-refresh-loading svg {
        animation: none !important;
    }
}

/* END PPI VISITOR DETAILS POLISH STYLE V1 */

/* PPI VISITOR STABLE SWITCH STYLE V1 */

#ppi-tours-app .ppi-visitor-details-dialog {
    scrollbar-gutter: stable;
}

#ppi-tours-app .ppi-visitor-details-chart {
    min-height: 285px;
}

#ppi-tours-app .ppi-visitor-details-chart > svg {
    display: block;
    box-sizing: border-box;
    width: 100%;
    height: 260px;
    min-width: 380px;
}

#ppi-tours-app .ppi-visitor-details-status {
    display: block !important;
    box-sizing: border-box;
    min-height: 34px;
    margin: 0 0 4px;
    padding: 3px 0;
    line-height: 14px;
}

#ppi-tours-app .ppi-visitor-details-status:empty {
    visibility: hidden;
}

#ppi-tours-app .ppi-visitor-details-metric {
    min-height: 78px;
    box-sizing: border-box;
}

#ppi-tours-app .ppi-visitor-details-metric strong {
    min-height: 1.3em;
}

#ppi-tours-app .ppi-visitor-details-chart {
    opacity: 1;
    transition: opacity .16s ease;
}

#ppi-tours-app .ppi-visitor-details-loading
.ppi-visitor-details-chart {
    opacity: .78;
}

#ppi-tours-app .ppi-visitor-details-loading
.ppi-visitor-details-periods button {
    cursor: progress;
}

#ppi-tours-app .ppi-visitor-details-dialog:not(
    .ppi-visitor-dialog-opening
) {
    animation: none;
    opacity: 1;
    transform: none;
}

#ppi-tours-app .ppi-visitor-details-dialog:not(
    .ppi-visitor-dialog-opening
)::backdrop {
    animation: none;
    opacity: 1;
}

@media (max-width: 520px) {

    #ppi-tours-app .ppi-visitor-details-chart {
        min-height: 225px;
    }

    #ppi-tours-app .ppi-visitor-details-chart > svg {
        height: 200px;
    }

    #ppi-tours-app .ppi-visitor-details-metric {
        min-height: 68px;
    }
}

@media (prefers-reduced-motion: reduce) {

    #ppi-tours-app .ppi-visitor-details-chart {
        transition: none;
    }

    #ppi-tours-app .ppi-visitor-details-dialog[open],
    #ppi-tours-app .ppi-visitor-details-dialog[open]::backdrop {
        animation: none !important;
    }
}

/* END PPI VISITOR STABLE SWITCH STYLE V1 */

/* PPI VISITOR ACTION BUTTONS UNIFIED V1 */

#ppi-tours-app .ppi-visitor-details-header-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

#ppi-tours-app button.ppi-visitor-details-close,
#ppi-tours-app button.ppi-visitor-details-refresh {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    box-sizing: border-box !important;

    flex: 0 0 38px !important;

    width: 38px !important;
    min-width: 38px !important;
    max-width: 38px !important;

    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;

    padding: 0 !important;
    margin: 0 !important;

    border-radius: 50% !important;

    line-height: 1 !important;

    background: var(
        --color-primary-element-light,
        var(--color-background-hover)
    ) !important;

    color: var(
        --color-primary-element-light-text,
        var(--color-main-text)
    ) !important;

    border: 0 !important;

    transition:
        background-color .15s ease,
        color .15s ease;
}

#ppi-tours-app button.ppi-visitor-details-close svg,
#ppi-tours-app button.ppi-visitor-details-refresh svg {
    display: block !important;

    box-sizing: border-box;

    width: 19px !important;
    min-width: 19px !important;

    height: 19px !important;
    min-height: 19px !important;

    flex: 0 0 19px !important;

    padding: 0 !important;
    margin: 0 !important;

    pointer-events: none;
}

#ppi-tours-app button.ppi-visitor-details-close:hover,
#ppi-tours-app button.ppi-visitor-details-refresh:hover:not(:disabled) {
    background: var(
        --color-primary-element-light-hover,
        var(--color-background-hover)
    ) !important;
}

#ppi-tours-app button.ppi-visitor-details-close:focus-visible,
#ppi-tours-app button.ppi-visitor-details-refresh:focus-visible {
    outline: 2px solid var(--color-primary-element);
    outline-offset: 2px;
}

#ppi-tours-app button.ppi-visitor-details-refresh:disabled {
    cursor: wait;
    opacity: .65;
}

@media (max-width: 520px) {
    #ppi-tours-app .ppi-visitor-details-header-actions {
        gap: 5px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #ppi-tours-app button.ppi-visitor-details-close,
    #ppi-tours-app button.ppi-visitor-details-refresh {
        transition: none;
    }
}

/* END PPI VISITOR ACTION BUTTONS UNIFIED V1 */

/* PPI OVERVIEW TILE ALIGNMENT STYLE V1 */

/* Keep the existing preview, radius and shadow. */

#ppi-tours-app .ppi-overview-tile {
    display: flex;
    flex-direction: column;
    align-self: stretch;
    min-width: 0;
}

/* The body fills the remaining card height. */

#ppi-tours-app .ppi-overview-tile .ppi-overview-body {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-width: 0;
}

/* All titles occupy exactly one line. */

#ppi-tours-app .ppi-overview-tile .ppi-overview-name {
    display: block !important;
    flex: 0 0 auto;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
    overflow: hidden !important;
    white-space: nowrap !important;
    text-overflow: ellipsis !important;
    overflow-wrap: normal !important;
    word-break: normal !important;
    -webkit-line-clamp: unset !important;
    line-height: 1.4;
    min-height: 1.4em;
    max-height: 1.4em;
}

/* Move metadata to the lower portion of the card. */

#ppi-tours-app .ppi-overview-tile .ppi-overview-status {
    display: flex;
    flex-direction: column;
    flex: 1 0 auto;
    justify-content: flex-end;
    align-items: stretch;
    min-width: 0;
    margin-top: auto !important;
    margin-bottom: 0 !important;
    padding-top: 3px;
    line-height: 1.35;
}

/* Keep the visitor count immediately above the actions. */

#ppi-tours-app .ppi-overview-tile .ppi-overview-visitor-row {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    flex: 0 0 auto;
    min-height: 24px;
    margin-top: 0;
    margin-bottom: 0;
}

/* Align the eye icon and count with the metadata. */

#ppi-tours-app .ppi-overview-tile
button.ppi-overview-visitor-count {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    padding-left: 0 !important;
    padding-right: 6px !important;
    margin: 0 !important;
    white-space: nowrap;
}

/* Existing action buttons retain their appearance. */

#ppi-tours-app .ppi-overview-tile .ppi-overview-actions {
    flex: 0 0 auto;
    margin-top: 6px !important;
}

/* END PPI OVERVIEW TILE ALIGNMENT STYLE V1 */

/* PPI OVERVIEW COMPACT META STYLE V1 */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-meta-line {

    display: flex;
    flex-wrap: wrap;
    align-items: baseline;

    column-gap: 0;
    row-gap: 1px;

    min-width: 0;
    max-width: 100%;

    line-height: 1.35;
}

#ppi-tours-app .ppi-overview-tile
.ppi-overview-meta-item {

    display: inline-block;
    flex: 0 0 auto;

    white-space: nowrap;

    max-width: 100%;
}

#ppi-tours-app .ppi-overview-tile
.ppi-overview-meta-separator {

    display: inline;

    white-space: pre;
}

#ppi-tours-app .ppi-overview-tile
.ppi-overview-visitor-row {

    min-height: 24px;
    margin-top: 0 !important;
    padding-top: 0;
}

#ppi-tours-app .ppi-overview-tile
button.ppi-overview-visitor-count {

    min-height: 24px !important;
    height: auto;

    padding-top: 1px !important;
    padding-bottom: 1px !important;

    line-height: 1.3;
}

#ppi-tours-app .ppi-overview-tile
.ppi-overview-actions {

    margin-top: 6px !important;
}

/* END PPI OVERVIEW COMPACT META STYLE V1 */

/* PPI OVERVIEW COMPACT SPACING STYLE V1 */

/* Compact overview cards for tours and start pages.
 * Preserve image dimensions and horizontal padding.
 */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-body {

    padding-top: 8px !important;
    padding-bottom: 10px !important;

    gap: 0 !important;
    row-gap: 0 !important;
}

/* Reduce spacing above and below the resource title. */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-name {

    margin-top: 0 !important;
    margin-bottom: 0 !important;

    padding-top: 0 !important;
    padding-bottom: 0 !important;

    line-height: 1.4 !important;
}

/* Keep metadata aligned across cards. */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-status {

    margin-top: auto !important;
    margin-bottom: 0 !important;

    padding-top: 4px !important;
    padding-bottom: 0 !important;

    gap: 0 !important;
    line-height: 1.35 !important;
}

#ppi-tours-app .ppi-overview-tile
.ppi-overview-meta-line {

    margin-top: 0 !important;
    margin-bottom: 0 !important;

    padding-top: 0 !important;
    padding-bottom: 0 !important;

    row-gap: 0 !important;
}

/* Visitor counter spacing. */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-visitor-row {

    min-height: 22px !important;

    margin-top: 3px !important;
    margin-bottom: 0 !important;

    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

#ppi-tours-app .ppi-overview-tile
button.ppi-overview-visitor-count {

    min-height: 22px !important;

    margin-top: 0 !important;
    margin-bottom: 0 !important;

    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

/* Compact space above the action buttons. */

#ppi-tours-app .ppi-overview-tile
.ppi-overview-actions {

    margin-top: 8px !important;
    margin-bottom: 0 !important;

    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

/* END PPI OVERVIEW COMPACT SPACING STYLE V1 */



/* PPI VISITOR VISIBILITY STYLE V1 */

#ppi-tours-app .ppi-visitor-visibility {
    box-sizing: border-box;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid var(--color-border);
    min-width: 0;
}

#ppi-tours-app .ppi-visitor-visibility h3 {
    margin: 0 0 10px;
    padding: 0;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
}

#ppi-tours-app .ppi-visitor-visibility-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    width: 100%;
    margin: 0;
    cursor: pointer;
}

#ppi-tours-app .ppi-visitor-visibility-label {
    display: flex;
    flex: 1 1 auto;
    min-width: 0;
    flex-direction: column;
    gap: 3px;
}

#ppi-tours-app .ppi-visitor-visibility-label strong {
    font-size: 14px;
    font-weight: 500;
    line-height: 1.4;
}

#ppi-tours-app .ppi-visitor-visibility-label small {
    color: var(--color-text-maxcontrast);
    font-size: 12px;
    line-height: 1.4;
}

#ppi-tours-app input.ppi-visitor-visibility-switch {
    appearance: none !important;
    -webkit-appearance: none !important;

    display: inline-block !important;
    position: relative;

    box-sizing: border-box !important;

    flex: 0 0 44px !important;
    width: 44px !important;
    min-width: 44px !important;
    height: 26px !important;
    min-height: 26px !important;

    margin: 0 !important;
    padding: 0 !important;

    border: 0 !important;
    border-radius: 999px !important;

    background: var(
        --color-text-maxcontrast, #808080
    ) !important;

    background-image: none !important;

    cursor: pointer;
    transition: background-color .18s ease;
}

#ppi-tours-app
input.ppi-visitor-visibility-switch::before {

    content: "";
    position: absolute;

    display: block;

    top: 3px;
    left: 3px;

    width: 20px;
    height: 20px;

    border: 0;
    border-radius: 50%;

    background: #fff;

    box-shadow: 0 1px 3px rgba(0,0,0,.2);

    transition: transform .18s ease;
}

#ppi-tours-app
input.ppi-visitor-visibility-switch::after {
    content: none !important;
}

#ppi-tours-app
input.ppi-visitor-visibility-switch:checked {

    background: var(
        --color-primary-element, #0082c9
    ) !important;
}

#ppi-tours-app
input.ppi-visitor-visibility-switch:checked::before {
    transform: translateX(18px);
}

#ppi-tours-app
input.ppi-visitor-visibility-switch:focus-visible {
    outline: 2px solid var(--color-main-text);
    outline-offset: 3px;
}

#ppi-tours-app
input.ppi-visitor-visibility-switch:disabled {
    opacity: .5;
    cursor: not-allowed;
}

#ppi-tours-app .ppi-visitor-visibility-status {
    margin: 9px 0 0;
    min-height: 18px;
    color: var(--color-text-maxcontrast);
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

#ppi-tours-app .ppi-visitor-visibility-retry {
    margin-top: 6px;
}

#ppi-tours-app
.ppi-visitor-visibility-retry[hidden] {
    display: none !important;
}

@media (max-width: 520px) {

    #ppi-tours-app .ppi-visitor-visibility {
        margin-top: 12px;
        padding-top: 10px;
    }

    #ppi-tours-app .ppi-visitor-visibility-row {
        gap: 10px;
    }
}

@media (prefers-reduced-motion: reduce) {

    #ppi-tours-app input.ppi-visitor-visibility-switch,

    #ppi-tours-app
    input.ppi-visitor-visibility-switch::before {
        transition: none;
    }
}

/* END PPI VISITOR VISIBILITY STYLE V1 */

/* PPI VISITOR RESET STYLE V1 */

#ppi-tours-app .ppi-visitor-reset-section {

    margin-top: 12px;
    padding-top: 12px;

    border-top: 1px solid
        var(--color-border, #8885);

    font-size: 13px;
}

#ppi-tours-app .ppi-visitor-reset-row {

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 12px;
}

#ppi-tours-app button.ppi-visitor-reset-button {

    flex: 0 0 auto;

    color: var(--color-error, #c83232);

    border: 1px solid
        var(--color-error, #c83232);

    border-radius: 9px;

    background: transparent;

    min-height: 34px;

    padding: 5px 12px;

    font-size: 12px;
    font-weight: 600;
}

#ppi-tours-app button.ppi-visitor-reset-button:hover {

    background: var(
        --color-background-hover,
        rgba(128,128,128,.10)
    );
}

#ppi-tours-app .ppi-visitor-reset-confirm {

    margin-top: 12px;
    padding: 14px;

    border: 1px solid var(--color-border, #8885);
    border-radius: 12px;

    background: var(
        --color-background-hover,
        rgba(128,128,128,.08)
    );

    line-height: 1.5;
}

#ppi-tours-app .ppi-visitor-reset-confirm[hidden] {

    display: none !important;
}

#ppi-tours-app .ppi-visitor-reset-confirm p {

    margin: 8px 0 12px;

    color: var(--color-main-text);
}

#ppi-tours-app .ppi-visitor-reset-actions {

    display: flex;

    justify-content: flex-end;

    flex-wrap: wrap;

    gap: 8px;
}

#ppi-tours-app
button.ppi-visitor-reset-confirm-button {

    background: var(--color-error, #c83232);

    border-color: var(--color-error, #c83232);

    color: var(--color-error-text, #ffffff);

    border-radius: 9px;

    font-weight: 600;
}

#ppi-tours-app .ppi-visitor-reset-status {

    margin-top: 8px;

    font-size: 12px;

    overflow-wrap: anywhere;
}

#ppi-tours-app .ppi-visitor-reset-status:empty {

    display: none;
}

#ppi-tours-app .ppi-visitor-reset-section
button:disabled {

    opacity: .55;

    cursor: wait;
}

@media (max-width: 550px) {

    #ppi-tours-app .ppi-visitor-reset-row {

        gap: 8px;

        font-size: 12px;
    }

    #ppi-tours-app .ppi-visitor-reset-actions {

        justify-content: stretch;
    }

    #ppi-tours-app .ppi-visitor-reset-actions button {

        flex: 1 1 auto;
    }
}

/* END PPI VISITOR RESET STYLE V1 */

















#ppi-tours-app .ppi-overview-actions{display:flex;flex-wrap:wrap;gap:7px}
#ppi-tours-app .ppi-overview-actions button{font-size:12px;min-height:34px;padding:6px 10px}
#ppi-tours-app .ppi-setup-tabs{display:flex;flex-wrap:wrap;gap:8px;margin:18px 0;padding:8px;background:var(--color-background-hover);border-radius:12px}
#ppi-tours-app .ppi-setup-tab{flex:1 1 180px;min-height:42px;text-align:center;border:1px solid var(--color-border);border-radius:9px;background:var(--color-main-background)}
#ppi-tours-app .ppi-setup-tab[aria-current="step"]{border-color:var(--color-primary-element);box-shadow:inset 0 -3px var(--color-primary-element);font-weight:650}
#ppi-tours-app .ppi-setup-tab:disabled{opacity:.55;cursor:not-allowed}
#ppi-tours-app .ppi-step-help{color:var(--color-text-maxcontrast);margin-top:8px}
#ppi-tours-app #ppi-step-edit[hidden],#ppi-tours-app #ppi-step-share[hidden],#ppi-tours-app #ppi-step-design[hidden]{display:none!important}
/* 0.4.58: Tour display settings */
#ppi-tours-app .ppi-design-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:15px;margin:18px 0}
#ppi-tours-app .ppi-design-field{border:1px solid var(--color-border);border-radius:12px;padding:15px;background:var(--color-main-background);display:flex;flex-direction:column;gap:9px}
#ppi-tours-app .ppi-design-field>label:first-child{font-weight:650}
#ppi-tours-app .ppi-design-field select,#ppi-tours-app .ppi-design-field textarea{width:100%;max-width:100%;box-sizing:border-box}
#ppi-tours-app .ppi-design-field textarea{resize:vertical;min-height:100px;padding:10px;color:var(--color-main-text);background:var(--color-main-background);border:1px solid var(--color-border);border-radius:8px;font:inherit;line-height:1.5}
#ppi-tours-app .ppi-design-field p{font-size:12px;color:var(--color-text-maxcontrast);margin:0}
#ppi-tours-app .ppi-design-field label:has(input[type=checkbox]){display:flex;gap:10px;align-items:center;min-height:32px}
#ppi-tours-app .ppi-design-range{display:flex;align-items:center;gap:12px}
#ppi-tours-app .ppi-design-range input{flex:1;min-width:0}
#ppi-tours-app .ppi-design-future{padding:12px;background:var(--color-background-hover);border-radius:10px;margin:14px 0;font-size:13px}

/* 0.4.58.3: Optional blue guide; keep anchor and screen-fade geometry unchanged. */
.ppi-hotspot-person .ppi-hotspot-blue-figure{display:none!important}
.ppi-preview-sphere .ppi-hotspot-blue,#ppi-public-sphere .ppi-hotspot-blue{width:96px!important;height:116px!important}
.ppi-hotspot-blue .ppi-hotspot-figure{display:none!important}
.ppi-hotspot-blue .ppi-hotspot-blue-figure{display:block!important;position:absolute;left:50%;bottom:0;width:auto!important;height:110px!important;max-width:none!important;transform:translateX(-50%);pointer-events:none;filter:drop-shadow(0 2px 5px #0009)}
.ppi-hotspot-blue .ppi-hotspot-photo{position:absolute!important;z-index:5;left:calc(50% + 34px);top:-13px;width:115px;height:72px;opacity:0;visibility:hidden;transform:translate(-7px,0) scale(.95);transition:opacity .2s ease,transform .2s ease,visibility .2s;border:2px solid rgba(255,255,255,.9);background:#142b43;pointer-events:auto}
.ppi-hotspot-blue::after{content:"";position:absolute;z-index:4;left:72px;top:-18px;width:56px;height:100px;pointer-events:auto;background:transparent;}
.ppi-hotspot-blue:hover .ppi-hotspot-photo,.ppi-hotspot-blue:focus-visible .ppi-hotspot-photo,.ppi-hotspot-blue:focus-within .ppi-hotspot-photo{opacity:1;visibility:visible;transform:translate(0,0) scale(1)}
.ppi-hotspot-blue:hover .ppi-hotspot-blue-figure,.ppi-hotspot-blue:focus-visible .ppi-hotspot-blue-figure{filter:drop-shadow(0 3px 7px #000a)}
@media(hover:none){.ppi-hotspot-blue .ppi-hotspot-photo{opacity:1;visibility:visible;transform:none}}
@media(prefers-reduced-motion:reduce){.ppi-hotspot-blue .ppi-hotspot-photo{transition:none}}


/* 0.4.62.4: separated create action, compact display settings, responsive editor. */
#ppi-tours-app .ppi-tour-intro-header{display:flex;align-items:center;gap:14px;margin-bottom:10px;flex-wrap:wrap}
#ppi-tours-app .ppi-tour-intro-heading{flex:1 1 270px;min-width:0}
#ppi-tours-app #ppi-tour-create{margin-left:auto;min-height:42px;white-space:normal}
#ppi-tours-app #ppi-tour-overview>h2{margin-bottom:14px}
#ppi-tours-app #ppi-tour-create[hidden]{display:none!important}
#ppi-tours-app #ppi-step-design .ppi-design-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:10px;margin:12px 0}
#ppi-tours-app #ppi-step-design .ppi-design-field{padding:11px 12px;gap:6px;border-radius:9px}
#ppi-tours-app #ppi-step-design .ppi-design-field p{font-size:11px;line-height:1.35}
#ppi-tours-app #ppi-step-design .ppi-design-field textarea{min-height:75px}
#ppi-tours-app #ppi-step-design .ppi-design-field input:not([type="checkbox"]):not([type="range"]){width:100%;max-width:100%;min-height:38px;box-sizing:border-box}
#ppi-tours-app #ppi-step-design .ppi-design-name{grid-column:1/-1}
#ppi-tours-app #ppi-step-design .ppi-design-name input{max-width:520px!important}
#ppi-tours-app #ppi-step-design .ppi-design-future{margin:8px 0 12px;padding:9px 12px}
#ppi-tours-app .ppi-graph-mobile-hint{display:none}
#ppi-tours-app .ppi-mobile-pano{border:1px solid var(--color-border);background:var(--color-main-background);border-radius:11px;padding:10px;display:flex;flex-direction:column;gap:9px;min-width:0}
#ppi-tours-app .ppi-mobile-pano-title{font-size:13px;font-weight:650;overflow-wrap:anywhere}
#ppi-tours-app .ppi-mobile-pano-photo{width:100%;height:130px;display:flex;align-items:center;justify-content:center;overflow:hidden;border:0!important;padding:0!important;border-radius:8px;background:var(--color-background-dark)}
#ppi-tours-app .ppi-mobile-pano-photo img{width:100%;height:100%;object-fit:cover}
#ppi-tours-app .ppi-mobile-pano-links{display:flex;flex-direction:column;gap:6px}
#ppi-tours-app .ppi-mobile-link{display:flex;align-items:center;gap:8px;min-width:0;padding:6px 8px;border-radius:7px;background:var(--color-background-hover);font-size:12px}
#ppi-tours-app .ppi-mobile-link span{min-width:0;flex:1;overflow-wrap:anywhere}
#ppi-tours-app .ppi-mobile-link button{flex-shrink:0;min-width:38px;min-height:38px}
#ppi-tours-app .ppi-mobile-pano-actions{display:flex;gap:8px;flex-wrap:wrap}
#ppi-tours-app .ppi-mobile-pano-actions button{flex:1;min-height:42px}
@media(max-width:700px){
 #ppi-tours-app{padding:0 10px 30px!important;margin:10px auto!important}
 #ppi-tours-app .ppi-tour-intro{padding:13px!important}
 #ppi-tours-app .ppi-tour-intro-header{gap:9px}
 #ppi-tours-app #ppi-tour-create{width:100%;margin-left:0}
 #ppi-tours-app .ppi-tour-card{padding:12px!important}
 #ppi-tours-app .ppi-setup-tabs{gap:5px;padding:5px;flex-wrap:nowrap}
 #ppi-tours-app .ppi-setup-tab{flex:1 1 0;min-width:0;min-height:48px;padding:5px!important;font-size:12px!important;line-height:1.25}
 #ppi-tours-app .ppi-graph-desktop-hint{display:none}
 #ppi-tours-app .ppi-graph-mobile-hint{display:block;font-size:13px;color:var(--color-text-maxcontrast)}
 #ppi-tours-app #ppi-tour-graph{overflow:visible;padding:8px;min-height:0}
 #ppi-tours-app .ppi-mobile-graph{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,235px),1fr));gap:12px;min-width:0}
 #ppi-tours-app #ppi-step-design .ppi-design-grid{grid-template-columns:minmax(0,1fr)}
}

/* 0.4.62.9: compact, content-sized display configuration and two reactive previews. */
#ppi-tours-app #ppi-step-design .ppi-design-top{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:10px;align-items:start;margin:12px 0 10px}
#ppi-tours-app #ppi-step-design .ppi-design-name{grid-column:auto;min-width:0}
#ppi-tours-app #ppi-step-design .ppi-design-name input{max-width:100%!important}
#ppi-tours-app #ppi-step-design .ppi-design-previews{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;min-width:0}
#ppi-tours-app #ppi-step-design .ppi-design-mini{border:1px solid var(--color-border);border-radius:9px;padding:7px;min-width:0;background:var(--color-main-background)}
#ppi-tours-app #ppi-step-design .ppi-design-mini strong{display:block;font-size:12px;margin-bottom:5px}
#ppi-tours-app #ppi-step-design .ppi-design-mini-image{height:86px;border-radius:6px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:var(--color-background-dark)}
#ppi-tours-app #ppi-step-design .ppi-design-mini-image>img{width:100%;height:100%;object-fit:cover}
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview>img{width:auto;height:80px;max-width:100%;object-fit:contain;filter:drop-shadow(0 1px 3px #0006);transform:scale(var(--ppi-mini-scale,1))}
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview>svg{height:68px;width:90px;color:var(--color-main-text);transform:scale(var(--ppi-mini-scale,1))}
#ppi-tours-app #ppi-step-design .ppi-design-layout{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;align-items:start}
#ppi-tours-app #ppi-step-design .ppi-design-group{display:flex;flex-direction:column;gap:10px;min-width:0}
#ppi-tours-app #ppi-step-design .ppi-design-layout .ppi-design-field{min-width:0}
#ppi-tours-app #ppi-step-design .ppi-design-intro textarea{min-height:105px;resize:vertical}
#ppi-tours-app #ppi-step-design .ppi-design-options{gap:5px;padding-top:12px}
#ppi-tours-app #ppi-step-design .ppi-design-range-ends{display:flex;justify-content:space-between;gap:8px;font-size:10px;color:var(--color-text-maxcontrast)}
#ppi-tours-app #ppi-step-design .ppi-design-range output{min-width:86px;text-align:right;font-size:12px}
@media(max-width:700px){#ppi-tours-app #ppi-step-design .ppi-design-top,#ppi-tours-app #ppi-step-design .ppi-design-layout{grid-template-columns:minmax(0,1fr)}}
@media(max-width:380px){#ppi-tours-app #ppi-step-design .ppi-design-previews{grid-template-columns:repeat(2,minmax(0,1fr))}}

/* 0.4.62.41: match the height of the adjacent start-direction field. */
#ppi-tours-app #ppi-step-design .ppi-design-group .ppi-design-field:has(>label[for="ppi-design-size"]){padding-bottom:12px}
/* 0.4.62.6: keep the outer tour area fixed to available space as cards change count. */
#ppi-tours-app,#ppi-tours-app #ppi-tour-overview,#ppi-tours-app .ppi-tour-list{min-width:0;max-width:100%;box-sizing:border-box}
#ppi-tours-app #ppi-tour-overview{width:100%}
#ppi-tours-app .ppi-tour-list{width:100%;min-width:0}
#ppi-tours-app .ppi-overview-tile{min-width:0;max-width:100%;box-sizing:border-box}
#ppi-tours-app .ppi-overview-body,#ppi-tours-app .ppi-overview-actions{min-width:0;max-width:100%;box-sizing:border-box}
#ppi-tours-app .ppi-overview-actions button{max-width:100%;min-width:0}
/* 0.4.62.5: adaptive tour overview; the first card is featured for 3+ tours. */
#ppi-tours-app .ppi-tour-list{grid-template-columns:repeat(2,minmax(0,1fr));align-items:stretch}
#ppi-tours-app .ppi-tour-list.ppi-tours-single{grid-template-columns:minmax(0,1fr)}
#ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child{grid-column:1/-1}
#ppi-tours-app .ppi-tour-list.ppi-tours-single .ppi-overview-thumb,
#ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child .ppi-overview-thumb{height:clamp(190px,32vw,300px)}
#ppi-tours-app .ppi-tour-list.ppi-tours-single .ppi-overview-placeholder,
#ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child .ppi-overview-placeholder{height:clamp(190px,32vw,300px)}
@media(max-width:700px){
  #ppi-tours-app .ppi-tour-list{grid-template-columns:minmax(0,1fr)}
  #ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child{grid-column:auto}
  #ppi-tours-app .ppi-tour-list.ppi-tours-single .ppi-overview-thumb,
  #ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child .ppi-overview-thumb{height:180px}
  #ppi-tours-app .ppi-tour-list.ppi-tours-single .ppi-overview-placeholder,
  #ppi-tours-app .ppi-tour-list.ppi-tours-featured>.ppi-overview-tile:first-child .ppi-overview-placeholder{height:180px}
}


/* 0.4.62.11: focus only connected routes on card hover, preserve delete hover. */
#ppi-tours-app .ppi-tour-arrows .ppi-tour-edge-visible{transition:stroke-width .16s ease,stroke .16s ease,opacity .16s ease}
#ppi-tours-app .ppi-tour-arrows.ppi-arrows-card-focused .ppi-tour-edge-visible{opacity:.17}
#ppi-tours-app .ppi-tour-arrows.ppi-arrows-card-focused .ppi-tour-edge-visible.ppi-edge-related{opacity:1;stroke-width:4.2}
#ppi-tours-app .ppi-tour-arrows .ppi-tour-edge-visible.ppi-edge-active{opacity:1!important}
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview>[hidden]{display:none!important}


/* 0.4.62.21: preview-and-select pairs and truly compact independent columns. */
#ppi-tours-app #ppi-step-design .ppi-design-top{grid-template-columns:minmax(0,1.6fr) repeat(2,minmax(0,1fr));gap:10px;align-items:stretch}
#ppi-tours-app #ppi-step-design .ppi-design-mini{display:flex;flex-direction:column;gap:7px}
#ppi-tours-app #ppi-step-design .ppi-design-mini>label{font-size:12px;font-weight:650}
#ppi-tours-app #ppi-step-design .ppi-design-mini>select{width:100%;min-width:0;max-width:100%;box-sizing:border-box;min-height:36px;margin-top:auto}
#ppi-tours-app #ppi-step-design .ppi-design-name{align-self:stretch}
#ppi-tours-app #ppi-step-design .ppi-design-group{gap:10px}
#ppi-tours-app #ppi-step-design .ppi-design-social #ppi-design-social-status{font-weight:600;color:var(--color-main-text)}
@media(max-width:700px){
 #ppi-tours-app #ppi-step-design .ppi-design-top{grid-template-columns:repeat(2,minmax(0,1fr))}
 #ppi-tours-app #ppi-step-design .ppi-design-name{grid-column:1/-1}
}
@media(max-width:440px){
 #ppi-tours-app #ppi-step-design .ppi-design-top{grid-template-columns:minmax(0,1fr)}
 #ppi-tours-app #ppi-step-design .ppi-design-name{grid-column:auto}
}


/* 0.4.62.22: evenly grouped settings, compact layout without stretching cards. */
#ppi-tours-app #ppi-step-design .ppi-design-top{align-items:start}
#ppi-tours-app #ppi-step-design .ppi-design-name{align-self:start}
#ppi-tours-app #ppi-step-design .ppi-design-layout{align-items:start;gap:10px}
#ppi-tours-app #ppi-step-design .ppi-design-group{align-self:start;gap:10px}
#ppi-tours-app #ppi-step-design .ppi-design-options{padding-top:11px;padding-bottom:11px}
#ppi-tours-app #ppi-step-design .ppi-design-options label{min-height:28px}
#ppi-tours-app #ppi-step-design .ppi-design-intro textarea{min-height:90px}


/* 0.4.62.23: move size control opposite the description and fill available vertical space. */
#ppi-tours-app #ppi-step-design .ppi-design-layout{align-items:stretch}
#ppi-tours-app #ppi-step-design .ppi-design-layout>.ppi-design-group{min-height:0}
#ppi-tours-app #ppi-step-design .ppi-design-intro{display:flex;flex-direction:column;min-height:175px}
#ppi-tours-app #ppi-step-design .ppi-design-intro textarea{min-height:128px;height:100%;box-sizing:border-box;resize:vertical}
#ppi-tours-app #ppi-step-design .ppi-design-intro>p{flex-shrink:0}
@media(max-width:700px){
 #ppi-tours-app #ppi-step-design .ppi-design-intro{min-height:0;flex:0 1 auto}
 #ppi-tours-app #ppi-step-design .ppi-design-intro textarea{height:auto;min-height:140px}
}


/* 0.4.62.24: balanced two-column presentation; description fills the lower right. */
#ppi-tours-app #ppi-step-design .ppi-design-layout{grid-template-columns:minmax(0,9fr) minmax(0,11fr);align-items:stretch;gap:10px}
#ppi-tours-app #ppi-step-design .ppi-design-layout>.ppi-design-group{display:flex;flex-direction:column;align-self:stretch;min-width:0}
#ppi-tours-app #ppi-step-design .ppi-design-intro{flex:1 1 auto;min-height:190px}
#ppi-tours-app #ppi-step-design .ppi-design-intro textarea{flex:1 1 auto;min-height:145px;height:100%;width:100%;box-sizing:border-box}
@media(max-width:700px){
 #ppi-tours-app #ppi-step-design .ppi-design-layout{grid-template-columns:minmax(0,1fr)}
 #ppi-tours-app #ppi-step-design .ppi-design-intro textarea{flex:0 1 auto}
}


/* 0.4.62.25: align lower split precisely with the first upper card;
   reduce preview height to lift the start-direction field. */
@media(min-width:701px){
 #ppi-tours-app #ppi-step-design .ppi-design-top{margin-bottom:6px}
 #ppi-tours-app #ppi-step-design .ppi-design-mini-image{height:74px}
 /* Upper columns: 1.6fr / 1fr / 1fr with two 10px gaps.
    Split the lower row at the same left edge as the upper second column. */
 #ppi-tours-app #ppi-step-design .ppi-design-layout{
  grid-template-columns:minmax(0,calc(44.444444% - 8.888889px)) minmax(0,1fr)
 }
}


/* 0.4.62.26: Two additional tour-wide pin designs, each paired with a target preview. */
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview #ppi-design-pin-preview{width:auto!important;height:76px!important;max-width:100%;object-fit:contain;transform:scale(var(--ppi-mini-scale,1));background:transparent!important;filter:drop-shadow(0 2px 3px #0004)}
.ppi-hotspot-person .ppi-hotspot-pin-figure{display:none!important}
.ppi-preview-sphere .ppi-hotspot-map-pin,.ppi-preview-sphere .ppi-hotspot-chat-pin,
#ppi-public-sphere .ppi-hotspot-map-pin,#ppi-public-sphere .ppi-hotspot-chat-pin{width:96px!important;height:116px!important}
.ppi-hotspot-map-pin .ppi-hotspot-figure,.ppi-hotspot-map-pin .ppi-hotspot-blue-figure,
.ppi-hotspot-chat-pin .ppi-hotspot-figure,.ppi-hotspot-chat-pin .ppi-hotspot-blue-figure{display:none!important}
.ppi-hotspot-map-pin .ppi-hotspot-pin-figure,.ppi-hotspot-chat-pin .ppi-hotspot-pin-figure{display:block!important;position:absolute;bottom:0;left:50%;width:76px!important;height:100px!important;max-width:none!important;transform:translateX(-50%);object-fit:contain;pointer-events:none;background:#fffef2;border-radius:13px;padding:5px;box-sizing:border-box;filter:drop-shadow(0 3px 5px #000a)}
.ppi-hotspot-map-pin .ppi-hotspot-photo,.ppi-hotspot-chat-pin .ppi-hotspot-photo{position:absolute!important;z-index:5;left:calc(50% + 31px);top:0;width:112px;height:69px;opacity:0;visibility:hidden;transform:translate(-7px,0) scale(.95) rotate(0);transition:opacity .2s ease,transform .2s ease,visibility .2s;border:2px solid #fff;background:#142b43;pointer-events:auto}
.ppi-hotspot-map-pin::after,.ppi-hotspot-chat-pin::after{content:"";position:absolute;left:65px;top:0;width:69px;height:93px;pointer-events:auto;background:transparent}
.ppi-hotspot-map-pin:hover .ppi-hotspot-photo,.ppi-hotspot-map-pin:focus-visible .ppi-hotspot-photo,
.ppi-hotspot-chat-pin:hover .ppi-hotspot-photo,.ppi-hotspot-chat-pin:focus-visible .ppi-hotspot-photo{opacity:1;visibility:visible;transform:translate(0,0) scale(1)}
@media(hover:none){.ppi-hotspot-map-pin .ppi-hotspot-photo,.ppi-hotspot-chat-pin .ppi-hotspot-photo{opacity:1;visibility:visible;transform:none}}
@media(prefers-reduced-motion:reduce){.ppi-hotspot-map-pin .ppi-hotspot-photo,.ppi-hotspot-chat-pin .ppi-hotspot-photo{transition:none}}


/* 0.4.62.27: label-pin uses the same preview and keyboard/touch behavior as other pin designs. */
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin),#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin){width:96px!important;height:116px!important}
.ppi-preview-sphere .ppi-hotspot-outline-pin,#ppi-public-sphere .ppi-hotspot-outline-pin{width:96px!important;height:116px!important}
:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-figure,:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-blue-figure{display:none!important}
.ppi-hotspot-outline-pin .ppi-hotspot-figure,.ppi-hotspot-outline-pin .ppi-hotspot-blue-figure{display:none!important}
:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure{display:block!important;position:absolute;bottom:0;left:50%;width:76px!important;height:100px!important;max-width:none!important;transform:translateX(-50%);object-fit:contain;pointer-events:none;background:#fffef2;border-radius:13px;padding:5px;box-sizing:border-box;filter:drop-shadow(0 3px 5px #000a)}
.ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{display:block!important;position:absolute;bottom:0;left:50%;width:76px!important;height:100px!important;max-width:none!important;transform:translateX(-50%);object-fit:contain;pointer-events:none;background:#fffef2;border-radius:13px;padding:5px;box-sizing:border-box;filter:drop-shadow(0 3px 5px #000a)}
:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo{position:absolute!important;z-index:5;left:calc(50% + 31px);top:0;width:112px;height:69px;opacity:0;visibility:hidden;transform:translate(-7px,0) scale(.95) rotate(0);transition:opacity .2s ease,transform .2s ease,visibility .2s;border:2px solid #fff;background:#142b43;pointer-events:auto}
.ppi-hotspot-outline-pin .ppi-hotspot-photo{position:absolute!important;z-index:5;left:calc(50% + 31px);top:0;width:112px;height:69px;opacity:0;visibility:hidden;transform:translate(-7px,0) scale(.95) rotate(0);transition:opacity .2s ease,transform .2s ease,visibility .2s;border:2px solid #fff;background:#142b43;pointer-events:auto}
:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin)::after{content:"";position:absolute;left:65px;top:0;width:69px;height:93px;pointer-events:auto;background:transparent}
.ppi-hotspot-outline-pin::after{content:"";position:absolute;left:65px;top:0;width:69px;height:93px;pointer-events:auto;background:transparent}
:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin):hover .ppi-hotspot-photo,:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin):focus-visible .ppi-hotspot-photo{opacity:1;visibility:visible;transform:translate(0,0) scale(1)}
.ppi-hotspot-outline-pin:hover .ppi-hotspot-photo,.ppi-hotspot-outline-pin:focus-visible .ppi-hotspot-photo{opacity:1;visibility:visible;transform:translate(0,0) scale(1)}
@media(hover:none){:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo{opacity:1;visibility:visible;transform:none}}
@media(hover:none){.ppi-hotspot-outline-pin .ppi-hotspot-photo{opacity:1;visibility:visible;transform:none}}
@media(prefers-reduced-motion:reduce){:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo{transition:none}}
@media(prefers-reduced-motion:reduce){.ppi-hotspot-outline-pin .ppi-hotspot-photo{transition:none}}


/* 0.4.62.29: SVG pins retain genuine transparency in editor (including the button underneath). */
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot.ppi-hotspot-map-pin,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot.ppi-hotspot-chat-pin,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin),
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot.ppi-hotspot-outline-pin{
  background:transparent!important;border:0!important;border-radius:0!important;box-shadow:none!important;
}
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  background:transparent!important;border:0!important;border-radius:0!important;padding:0!important;
}

/* 0.4.62.30: SVG-only color picker, preserving the original transparent silhouettes. */
#ppi-tours-app #ppi-design-pin-colors[hidden]{display:none!important}
#ppi-tours-app .ppi-svg-color-controls{display:flex;align-items:center;gap:10px;margin:7px 0}
#ppi-tours-app .ppi-svg-color-controls input[type=color]{width:55px;height:38px;padding:2px;cursor:pointer}
#ppi-tours-app .ppi-svg-color-swatches{display:flex;gap:7px;flex-wrap:wrap;margin:4px 0 7px}
#ppi-tours-app .ppi-svg-color-swatches button{width:25px;height:25px;min-width:25px;min-height:25px;padding:0;border:1px solid var(--color-border-dark,#888);border-radius:50%;background:var(--swatch);cursor:pointer}
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview #ppi-design-pin-preview{display:block;width:64px!important;height:72px!important;flex:none;transform:scale(var(--ppi-mini-scale,1));background:var(--ppi-svg-pin-color,#1687bc)!important;-webkit-mask-position:center;-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;mask-position:center;mask-size:contain;mask-repeat:no-repeat;filter:drop-shadow(0 1px 2px #0006)}
#ppi-tours-app #ppi-design-pin-preview[hidden]{display:none!important}
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{background:var(--ppi-svg-pin-color,#1687bc)!important;padding:0!important;border:0!important;border-radius:0!important;-webkit-mask-position:center;-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;mask-position:center;mask-size:contain;mask-repeat:no-repeat}

/* 0.4.62.32: On touch devices show a destination thumbnail only after the
   first tap. Second tap navigates; tapping the canvas dismisses the preview.
   The existing desktop hover/focus behaviour remains untouched. */
@media (hover:none), (pointer:coarse) {
  .ppi-preview-sphere .ppi-hotspot-person .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-person .ppi-hotspot-photo {
    opacity:0!important;
    visibility:hidden!important;
    pointer-events:none!important;
    transform:translate(-7px,0) scale(.95)!important;
  }
  .ppi-preview-sphere .ppi-hotspot-person.ppi-hotspot-preview-open .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-preview-open .ppi-hotspot-photo {
    opacity:1!important;
    visibility:visible!important;
    pointer-events:auto!important;
    transform:translate(0,0) scale(1)!important;
  }
  /* The classic stick figure should not reserve an invisible image slot. */
  .ppi-preview-sphere .ppi-hotspot-person:not(.ppi-hotspot-blue):not(.ppi-hotspot-map-pin):not(.ppi-hotspot-chat-pin):not(:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin)):not(.ppi-hotspot-outline-pin) .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-person:not(.ppi-hotspot-blue):not(.ppi-hotspot-map-pin):not(.ppi-hotspot-chat-pin):not(:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin)):not(.ppi-hotspot-outline-pin) .ppi-hotspot-photo {
    position:absolute!important;
    left:calc(50% + 30px);
    top:0;
    z-index:5;
    transition:opacity .2s ease,visibility .2s,transform .2s ease;
  }
  .ppi-preview-sphere .ppi-hotspot-person:not(.ppi-hotspot-blue):not(.ppi-hotspot-map-pin):not(.ppi-hotspot-chat-pin):not(:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin)):not(.ppi-hotspot-outline-pin) .ppi-hotspot-figure,
  #ppi-public-sphere .ppi-hotspot-person:not(.ppi-hotspot-blue):not(.ppi-hotspot-map-pin):not(.ppi-hotspot-chat-pin):not(:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin)):not(.ppi-hotspot-outline-pin) .ppi-hotspot-figure {margin-top:20px;}
}

/* 0.4.62.35: subtle contour shadow for SVG pin masks only.
   No rectangular background or shadow on the preview thumbnail. */
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  filter:drop-shadow(0 3px 3px rgba(0,0,0,.48))!important;
}

/* 0.4.62.40: SVG pin shadow (correct pseudo-element selectors). Blur the outer unmasked shadow layer,
   while its pseudo-element carries the SVG silhouette. This produces a soft
   edge; JS translates this layer in sync with the double-hop pin animation. */
#ppi-tours-app .ppi-preview-window .ppi-hotspot-pin-shadow{display:none!important;}
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-shadow,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-shadow,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-shadow,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-shadow{
  display:block!important;
  position:absolute;left:50%;bottom:0;
  width:76px!important;height:100px!important;max-width:none!important;
  box-sizing:border-box;border:0!important;padding:0!important;
  border-radius:0!important;background:transparent!important;
  -webkit-mask-image:none!important;mask-image:none!important;
  transform:translateX(-50%) translateY(3px);
  filter:blur(4px)!important;
  opacity:.85;
  z-index:0;pointer-events:none;
}
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-shadow::before,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-shadow::before,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-shadow::before,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-shadow::before{
  content:"";position:absolute;inset:0;
  background:rgba(0,0,0,.8);
  -webkit-mask-image:var(--ppi-shadow-mask,none);
  mask-image:var(--ppi-shadow-mask,none);
  -webkit-mask-position:center;-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;
  mask-position:center;mask-size:contain;mask-repeat:no-repeat;
}
#ppi-tours-app .ppi-preview-window .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-window .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  z-index:1;filter:none!important;
}

/* 0.4.62.42 – SVG pins: destination thumbnail lives inside the pin;
   first click zooms it out, second click enters the destination panorama.
   No visual or interaction changes to the blue guide / classic figure. */
.ppi-preview-sphere .ppi-hotspot-pin-mini,
#ppi-public-sphere .ppi-hotspot-pin-mini{
  display:none!important;
}
.ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini,
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini,
.ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini{
  display:block!important;position:absolute;z-index:2;pointer-events:none;
  left:50%;bottom:0;width:76px;height:100px;
  max-width:none;transform:translateX(-50%);
}
.ppi-preview-sphere .ppi-hotspot-pin-mini img,
#ppi-public-sphere .ppi-hotspot-pin-mini img{
  position:absolute;display:block;width:100%;height:100%;object-fit:cover;
  max-width:none;max-height:none;background:transparent!important;
}
/* A clear opening inset from each icon's outline – no opaque rectangle. */
.ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini img,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini img{
  left:29%;top:18%;width:42%;height:34%;border-radius:50%;
}
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini img,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini img{
  left:23%;top:15%;width:54%;height:42%;border-radius:8px;
}
.ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini img,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini img{
  left:26%;top:15%;width:48%;height:37%;border-radius:50%;
}
/* Override older hover and touch-auto-show styles. Only an explicit click
   opens the SVG's enlarged preview; it grows from the centre of the pin. */
.ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
.ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo{
  position:absolute!important;left:50%!important;top:-92px!important;
  width:185px!important;height:111px!important;box-sizing:border-box!important;
  z-index:10!important;opacity:0!important;visibility:hidden!important;
  pointer-events:none!important;transform-origin:50% 90%!important;
  transform:translate(-50%,54px) scale(.19)!important;
  border:2px solid #fff!important;border-radius:11px!important;
  background:#142b43!important;box-shadow:0 9px 23px rgba(0,0,0,.5)!important;
  transition:transform .46s cubic-bezier(.22,1,.36,1),opacity .2s ease,visibility .2s!important;
}
.ppi-preview-sphere .ppi-hotspot-map-pin.ppi-hotspot-preview-open .ppi-hotspot-photo,
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin).ppi-hotspot-preview-open .ppi-hotspot-photo,
.ppi-preview-sphere .ppi-hotspot-outline-pin.ppi-hotspot-preview-open .ppi-hotspot-photo,
#ppi-public-sphere .ppi-hotspot-map-pin.ppi-hotspot-preview-open .ppi-hotspot-photo,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin).ppi-hotspot-preview-open .ppi-hotspot-photo,
#ppi-public-sphere .ppi-hotspot-outline-pin.ppi-hotspot-preview-open .ppi-hotspot-photo{
  opacity:1!important;visibility:visible!important;pointer-events:auto!important;
  transform:translate(-50%,-7px) scale(1)!important;
}
@media(prefers-reduced-motion:reduce){
  .ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
  .ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
  .ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
  #ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo{
    transition:none!important;
  }
}


/* Photo Sphere 0.4.64 – two additional transparent SVG pins (SVG Repo). */
.ppi-preview-sphere .ppi-hotspot-gps-pin .ppi-hotspot-pin-mini img,
#ppi-public-sphere .ppi-hotspot-gps-pin .ppi-hotspot-pin-mini img{
  left:23%!important;
  top:18%!important;
  width:54%!important;
  height:42%!important;
  border-radius:50%!important;
  object-fit:cover!important;
  object-position:center center!important;
  clip-path:circle(49% at 50% 50%)!important;
}
.ppi-preview-sphere .ppi-hotspot-you-pin .ppi-hotspot-pin-mini img,
#ppi-public-sphere .ppi-hotspot-you-pin .ppi-hotspot-pin-mini img{
  left:29%!important;
  top:17%!important;
  width:42%!important;
  height:32%!important;
  border-radius:50%!important;
  object-fit:cover!important;
  object-position:center center!important;
  clip-path:circle(49% at 50% 50%)!important;
}

/* 0.4.62.44: Layer the inset panorama beneath the pin's colored outline,
   preserving the hollow SVG opening, shadow and shared hop animation. */
.ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
.ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  z-index:3!important;
}
.ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini,
.ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini,
.ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-mini,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-mini,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-mini{
  z-index:2!important;
}

/* 0.4.62.45: Slightly thicker enlarged SVG preview border only on desktop.
   Touch/coarse-pointer devices retain the approved 2px border. */
@media (hover: hover) and (pointer: fine) {
  .ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
  .ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
  .ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-photo,
  #ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-photo,
  #ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-photo {
    border-width:3px!important;
  }
}


/* 0.4.62.51: Hide the classic guide's arms/legs under SVG pins in the
   editor. The public tour was already rendering these correctly. The hidden
   attribute is also set in tour-sphere.js as a browser/theme-safe fallback. */
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot .ppi-hotspot-figure[hidden],
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot .ppi-hotspot-blue-figure[hidden],
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-map-pin > .ppi-hotspot-figure,
#ppi-tours-app .ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) > .ppi-hotspot-figure,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-outline-pin > .ppi-hotspot-figure{
  display:none!important;
}
/* 0.4.62.53: Avoid a second copy of the SVG mask underneath editor pins.
   The pin SVGs have square viewBoxes while the masked surface is 76 x 100px;
   repeat on either mask layer produces the upper arch again below the tip.
   Scope the override to the editor only; the public tour is unchanged. */
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-map-pin > .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) > .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-outline-pin > .ppi-hotspot-pin-figure,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-map-pin > .ppi-hotspot-pin-shadow::before,
#ppi-tours-app .ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) > .ppi-hotspot-pin-shadow::before,
#ppi-tours-app .ppi-preview-sphere .ppi-hotspot-outline-pin > .ppi-hotspot-pin-shadow::before {
  -webkit-mask-repeat:no-repeat!important;
  mask-repeat:no-repeat!important;
  -webkit-mask-position:center center!important;
  mask-position:center center!important;
  -webkit-mask-size:contain!important;
  mask-size:contain!important;
}

/* 0.4.62.54 – unified SVG pin mask geometry. The confirmed Firefox fix
   prevents tiling under the pin and aligns the inset destination preview.
   Kept in CSS as well as JS for immediately correct initial paint. */
#ppi-preview-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-preview-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-preview-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure {
  -webkit-mask-repeat:no-repeat!important;
  mask-repeat:no-repeat!important;
  -webkit-mask-size:100% 100%!important;
  mask-size:100% 100%!important;
  -webkit-mask-position:center!important;
  mask-position:center!important;
}

/* 0.4.62.56: four compact cards on the first presentation row.
   The tour title stays above; previews have identical heights. */
#ppi-tours-app #ppi-step-design .ppi-design-name-row{margin:12px 0 10px}
#ppi-tours-app #ppi-step-design .ppi-design-name-row .ppi-design-name{width:100%;box-sizing:border-box}

#ppi-tours-app #ppi-step-design #ppi-design-pin-colors{display:flex!important}
#ppi-tours-app #ppi-step-design .ppi-design-color-preview{position:relative;cursor:pointer}
#ppi-tours-app #ppi-step-design #ppi-design-color-chip{display:block;position:absolute;inset:0;background:var(--ppi-svg-pin-color,#1687bc);border-radius:6px}
#ppi-tours-app #ppi-step-design #ppi-design-pin-color{position:absolute;inset:0;width:100%;height:100%;padding:0;opacity:0;cursor:pointer;z-index:1}
#ppi-tours-app #ppi-step-design #ppi-design-pin-color:focus-visible{opacity:.25;outline:2px solid var(--color-primary-element);outline-offset:-3px}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches{display:flex;flex-wrap:nowrap;justify-content:space-between;margin:0;min-height:27px}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches button{min-width:0;flex:1 1 0;max-width:26px;border-radius:50%}
#ppi-tours-app #ppi-step-design #ppi-design-pin-color-hex{display:block;text-align:center}
#ppi-tours-app #ppi-step-design .ppi-design-color-note{margin:0;text-align:center;font-size:10px;opacity:.75}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-preview{position:relative}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-preview>img{width:100%;height:100%;object-fit:contain;padding:5px;box-sizing:border-box;position:relative;z-index:1}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-preview>img[hidden]{display:none!important}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-placeholder{font-size:11px;text-align:center;background:var(--color-main-background);padding:3px 6px;border-radius:5px;color:var(--color-text-maxcontrast);position:relative}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-placeholder[hidden]{display:none!important}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-toggle{display:flex;align-items:center;gap:6px;font-size:12px!important;line-height:22px}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-toggle input{margin:0}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-choice{width:100%;min-width:0}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-choice[hidden]{display:none!important}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-choice select{box-sizing:border-box;max-width:100%;width:100%;min-width:0;min-height:36px}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-info{font-size:10px;line-height:1.35;margin:0;overflow-wrap:anywhere;color:var(--color-text-maxcontrast)}
@media(max-width:800px){#ppi-tours-app #ppi-step-design .ppi-design-top{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:440px){#ppi-tours-app #ppi-step-design .ppi-design-top{grid-template-columns:minmax(0,1fr)}}

/* 0.4.62.57 – aligned presentation cards with framed previews. Keep native
   form elements and IDs unchanged so all persistence and permissions survive. */
#ppi-tours-app #ppi-step-design .ppi-design-top{
  display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;align-items:stretch;margin:0 0 10px;
}
#ppi-tours-app #ppi-step-design .ppi-design-top>.ppi-design-mini{
  display:flex;flex-direction:column;align-self:stretch;box-sizing:border-box;min-width:0;
  padding:10px;gap:9px;min-height:223px;
  border:1px solid var(--color-border,#d6d6d6);
  border-radius:10px;background:var(--color-main-background,#fff);
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini>label:first-child{
  display:flex;align-items:center;gap:5px;min-height:18px;
  font-size:12px;font-weight:650;line-height:18px;margin:0;
}
#ppi-tours-app #ppi-step-design .ppi-design-info-mark{
  font-size:12px;font-weight:400;color:var(--color-text-maxcontrast,#666);cursor:help;
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image{
  position:relative;flex:0 0 95px;height:95px!important;min-height:95px!important;
  max-height:95px;border:1px solid #333!important;border-radius:7px;
  box-sizing:border-box;overflow:hidden;background:var(--color-background-dark,#eee);
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image>img{
  max-width:100%;max-height:100%;
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini>select{
  min-height:36px;margin-top:auto;width:100%;
}
#ppi-tours-app #ppi-step-design .ppi-design-color-preview{background:transparent!important}
#ppi-tours-app #ppi-step-design .ppi-design-color-preview #ppi-design-color-chip{
  position:absolute;display:block!important;inset:0!important;z-index:0;
  width:100%;height:100%;border-radius:0;
  background-color:var(--ppi-svg-pin-color,#1687bc);
}
#ppi-tours-app #ppi-step-design .ppi-design-color-preview #ppi-design-pin-color{z-index:2}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches{
  margin-top:auto;min-height:26px;gap:5px;
}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches button{
  width:25px;height:25px;min-height:25px;
  border:1px solid #555!important;
  box-shadow:0 0 0 1px #00000012;
}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches button[data-pin-color="#ffffff"]{
  border-color:#444!important;
}
#ppi-tours-app #ppi-step-design #ppi-design-pin-color-hex{
  font-size:11px;line-height:16px;min-height:16px;
}
#ppi-tours-app #ppi-step-design .ppi-design-color-note{
  display:none;
}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-preview{
  background:repeating-conic-gradient(#d9dde0 0% 25%,#fff 0% 50%) 50%/16px 16px;
}

#ppi-tours-app #ppi-step-design .ppi-design-watermark-toggle{
  min-height:22px;flex:none;margin:0;
}
#ppi-tours-app #ppi-step-design #ppi-design-watermark-choice{
  margin-top:auto;
}
/* Keep live accessibility/status hints available without consuming an entire
   additional row. The checkbox and selectable library remain in place. */
#ppi-tours-app #ppi-step-design .ppi-design-watermark-info{
  position:absolute;width:1px;height:1px;padding:0;margin:-1px;
  overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;
}
#ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview>img{
  max-height:90px;
}




/* 0.4.62.58 – larger four-card headings, watermark toggle alongside title,
   readable HEX value above the preset swatches. IDs and save flow unchanged. */
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini>label:first-child,
#ppi-tours-app #ppi-step-design .ppi-design-watermark-heading>label:first-child{
  font-size:14px;font-weight:700;line-height:20px;min-height:20px;
}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-heading{
  display:flex;align-items:center;justify-content:space-between;gap:5px;min-height:20px;
}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-heading>label:first-child{
  display:inline-flex;align-items:center;gap:4px;min-width:0;margin:0;
}
#ppi-tours-app #ppi-step-design .ppi-design-watermark-heading .ppi-design-watermark-toggle{
  display:inline-flex;align-items:center;justify-content:flex-end;flex-shrink:0;
  min-height:20px;gap:4px;margin:0;font-size:12px!important;line-height:20px;
  white-space:nowrap;cursor:pointer;
}
#ppi-tours-app #ppi-step-design #ppi-design-pin-color-hex{
  font-size:17px;font-weight:700;line-height:24px;min-height:24px;
  letter-spacing:.035em;text-align:center;margin:1px 0 0;
}
#ppi-tours-app #ppi-step-design .ppi-svg-color-swatches{
  margin-top:0;
}
@media(max-width:440px){
  #ppi-tours-app #ppi-step-design .ppi-design-watermark-heading{flex-wrap:wrap;}
}

/* 0.4.62.59 – keep the watermark thumbnail level with the other cards.
   The watermark has a composite heading (title + checkbox), unlike the other
   cards' plain labels. Reserve the exact same heading row height for both. */
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading{
  box-sizing:border-box!important;
  height:20px!important;
  min-height:20px!important;
  max-height:20px!important;
  flex:0 0 20px!important;
  padding:0!important;
  margin:0!important;
  align-self:stretch;
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading>label{
  box-sizing:border-box;
  height:20px;
  margin:0!important;
  padding:0!important;
}
#ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-preview{
  margin-top:0!important;
  align-self:stretch;
}

/* Compact safe-formatting toolbar for tour landing descriptions. */
#ppi-tours-app #ppi-step-design .ppi-intro-toolbar{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0 4px}
#ppi-tours-app #ppi-step-design .ppi-intro-toolbar button,
#ppi-tours-app #ppi-step-design .ppi-intro-icons button{min-height:32px;min-width:0;width:auto;padding:5px 10px;font-size:12px;border:1px solid var(--color-border);border-radius:7px;background:var(--color-background-hover);color:var(--color-main-text);cursor:pointer}
#ppi-tours-app #ppi-step-design .ppi-intro-toolbar button:hover,
#ppi-tours-app #ppi-step-design .ppi-intro-icons button:hover{border-color:var(--color-primary-element)}
#ppi-tours-app #ppi-step-design .ppi-intro-icons{display:block;max-height:270px;overflow-y:auto;padding:10px;border:1px solid var(--color-border);border-radius:9px;background:var(--color-background-hover);margin:0 0 7px}
#ppi-tours-app #ppi-step-design .ppi-intro-icons[hidden]{display:none!important}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-group+.ppi-intro-icon-group{margin-top:12px}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-group>strong{display:block;font-size:12px;margin:0 0 6px;color:var(--color-text-maxcontrast)}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(42px,1fr));gap:6px}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-grid button{display:flex;align-items:center;justify-content:center;min-height:42px;height:42px;width:100%;min-width:0;padding:4px;font-size:24px;line-height:1.1;background:var(--color-main-background);border:1px solid var(--color-border);border-radius:8px;cursor:pointer}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-grid button:hover,#ppi-tours-app #ppi-step-design .ppi-intro-icon-grid button:focus-visible{border-color:var(--color-primary-element);outline:1px solid var(--color-primary-element)}
#ppi-tours-app #ppi-step-design .ppi-intro-icon-grid svg{width:31px;height:24px;fill:none;stroke:currentColor;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}
#ppi-tours-app #ppi-step-design .ppi-intro-360-badge{display:inline-flex;align-items:center;justify-content:center;border:2px solid currentColor;border-radius:50%;font-weight:800;font-size:13px;letter-spacing:-.04em;width:33px;height:30px}

/* 0.4.62.106: gallery background, readable preview cards, distinct header and selection depth */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"]{
  background-color:var(--ppi-startpage-bg,#000000)!important;
  background-image:none!important;
  color:#fff!important;
  padding:12px 14px 24px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header{
  padding:10px 6px 16px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header h2{
  color:var(--ppi-startpage-heading,#ffffff)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header p{
  color:var(--ppi-startpage-description,#ffffff)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-empty{
  color:var(--ppi-startpage-description,#ffffff)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-header{
  position:relative;z-index:1;
  box-shadow:0 8px 14px rgba(0,0,0,.28)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid{
  position:relative;z-index:0;
}
#ppi-tours-app .ppi-startpage-tour-option{
  background:linear-gradient(125deg,var(--color-background-hover,#f4f5f7),var(--color-main-background,#fff))!important;
  box-shadow:0 3px 10px rgba(0,0,0,.12)!important;
  transition:box-shadow .15s ease,transform .15s ease;
}
#ppi-tours-app .ppi-startpage-tour-option:hover,
#ppi-tours-app .ppi-startpage-tour-option:focus-within{
  box-shadow:0 5px 16px rgba(0,0,0,.19)!important;
}
#ppi-tours-app .ppi-startpage-preview-tile{
  display:flex!important;flex-direction:column!important;
  min-width:0;min-height:0;overflow:hidden!important;
  border:3px solid #fff!important;
  border-radius:10px!important;
  box-shadow:0 5px 16px rgba(0,0,0,.42)!important;
  background:#fff!important;
  color:#192b37!important;
}
#ppi-tours-app .ppi-startpage-preview-tile > img{
  display:block!important;flex:none!important;
  width:100%!important;max-width:100%!important;height:auto!important;
  aspect-ratio:16/9!important;object-fit:cover!important;
  border-radius:6px 6px 0 0!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy{
  display:block!important;flex:1 0 auto!important;
  position:static!important;visibility:visible!important;
  background:#fff!important;color:#192b37!important;
  min-height:52px!important;padding:9px!important;
  text-align:left!important;box-sizing:border-box!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong{
  display:block!important;color:#192b37!important;
  font-weight:700!important;font-size:13px!important;line-height:1.35!important;
  padding:0 0 4px!important;white-space:normal!important;overflow-wrap:anywhere!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy small{
  display:-webkit-box!important;-webkit-box-orient:vertical!important;
  -webkit-line-clamp:2;overflow:hidden!important;
  color:#4e5b68!important;font-size:11px!important;line-height:1.4!important;
  padding:0!important;white-space:normal!important;
}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="3"]{grid-template-columns:repeat(3,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"]{grid-template-columns:repeat(4,minmax(0,1fr))}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]{grid-template-columns:repeat(5,minmax(0,1fr))}
@media(max-width:800px){
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols="3"],
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"],
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]{
   grid-template-columns:repeat(2,minmax(0,1fr))!important;
 }
}
@media(max-width:420px){
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols]{grid-template-columns:1fr!important}
}


/* 0.4.62.108: selectable editorial / glassmorphism presets, usable on any background. */
#ppi-tours-app .ppi-startpage-effect-picker{min-width:0;padding:12px;border:1px solid var(--color-border);border-radius:11px}
#ppi-tours-app .ppi-startpage-effect-picker p{font-size:12px;line-height:1.5;margin:5px 0 10px;color:var(--color-text-maxcontrast)}
#ppi-tours-app .ppi-startpage-effect-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#ppi-tours-app .ppi-startpage-effect-options button{display:flex;flex-direction:column;align-items:center;gap:7px;padding:10px!important;border:2px solid var(--color-border)!important;border-radius:11px!important;background:var(--color-main-background)!important;color:var(--color-main-text)!important;font-weight:700;min-width:0;cursor:pointer}
#ppi-tours-app .ppi-startpage-effect-options button[aria-pressed="true"]{border-color:var(--color-primary-element)!important;box-shadow:0 0 0 1px var(--color-primary-element)}
#ppi-tours-app .ppi-startpage-effect-options button:focus-visible{outline:3px solid var(--color-primary-element);outline-offset:3px}
#ppi-tours-app .ppi-effect-mini{display:grid;place-items:center;width:96px;height:52px;max-width:100%;border-radius:8px;background:linear-gradient(130deg,#142335,#4c7891);overflow:hidden}
#ppi-tours-app .ppi-effect-mini i{display:grid;place-items:center;width:68px;height:32px;font-size:16px;font-style:normal;color:#fff;text-shadow:0 2px 3px #0008}
#ppi-tours-app .ppi-effect-mini-glass i{background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.45);border-radius:8px;box-shadow:0 5px 12px #0004;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)}
#ppi-tours-app .ppi-startpage-preview-header{
  --ppi-startpage-shadow:rgba(0,0,0,.40);
  --ppi-startpage-shadow-soft:rgba(0,0,0,.20);
  --ppi-startpage-stroke:rgba(0,0,0,.40);
}
#ppi-tours-app .ppi-startpage-preview-header h2{
  -webkit-text-stroke:.45px var(--ppi-startpage-stroke)!important;
  paint-order:stroke fill;
  text-shadow:0 2px 5px var(--ppi-startpage-shadow),0 1px 2px var(--ppi-startpage-shadow)!important;
}
#ppi-tours-app .ppi-startpage-preview-header p{
  text-shadow:0 1px 3px var(--ppi-startpage-shadow-soft)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="subtle"] .ppi-startpage-preview-header{
  border-radius:0;background-color:transparent;
  backdrop-filter:none;-webkit-backdrop-filter:none;
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glass"] .ppi-startpage-preview-header{
  position:relative;isolation:isolate;
  width:calc(100% - 16px);max-width:100%;box-sizing:border-box;
  margin:10px auto 16px!important;padding:24px 15px!important;
  border:1px solid rgba(255,255,255,.42)!important;
  border-radius:16px!important;
  background:rgba(25,39,54,.27)!important;
  box-shadow:0 12px 28px rgba(0,0,0,.24),inset 0 1px 0 rgba(255,255,255,.22)!important;
  backdrop-filter:blur(12px) saturate(125%);-webkit-backdrop-filter:blur(12px) saturate(125%);
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"][data-effect="glass"] .ppi-startpage-preview-header{
  margin:12px auto 20px!important;
  box-shadow:0 10px 22px rgba(0,0,0,.26),inset 0 1px 0 rgba(255,255,255,.22)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"][data-effect="glass"] .ppi-startpage-preview-header{
  background:rgba(255,255,255,.10)!important;
}
@media(prefers-reduced-transparency:reduce){
  #ppi-tours-app .ppi-startpage-live-preview[data-effect="glass"] .ppi-startpage-preview-header{
    backdrop-filter:none;-webkit-backdrop-filter:none;background:rgba(17,25,32,.86)!important;
  }
}


/* Glass keeps the chosen Nextcloud background image in gallery mode too. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"][data-effect="glass"] {
  background-color:var(--ppi-startpage-bg,#000)!important;
  background-image:linear-gradient(#0005,#0005),var(--ppi-startpage-image,none)!important;
  background-size:cover!important;
  background-position:center!important;
}
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] input{width:100%;max-width:680px}

/* 0.4.62.110: preserve chosen overview gradient under decorative icon. */
#ppi-tours-app #ppi-start-pages-list .ppi-startpage-overview-cover{
  background-position:center!important;
  background-size:cover!important;
  isolation:isolate;
}
#ppi-tours-app #ppi-start-pages-list .ppi-startpage-overview-cover .ppi-overview-placeholder{
  position:relative;
  background:none!important;
  background-color:transparent!important;
  color:rgba(255,255,255,.82)!important;
  text-shadow:0 2px 8px rgba(0,0,0,.45);
  height:150px;
}

/* 0.4.62.111: full-width share settings and subtler typographic hierarchy. */
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-share-only {
  grid-template-columns:minmax(0,1fr)!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-share-only .ppi-startpage-preview-column,
#ppi-tours-app .ppi-startpage-preview-column[hidden] {display:none!important}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-share-only .ppi-start-page-fields {
  max-width:920px;width:100%;
}
#ppi-tours-app .ppi-startpage-preview-header h2 {
  -webkit-text-stroke:.35px var(--ppi-startpage-stroke)!important;
  text-shadow:0 2px 4px rgba(0,0,0,.40)!important;
}
#ppi-tours-app .ppi-startpage-preview-header p {
  -webkit-text-stroke:0!important;
  text-shadow:0 1px 2px rgba(0,0,0,.20)!important;
}

/* 0.4.62.112: split preview mirrors the real guest page: backdrop on the
   hero container, frosted glass on a separate child, user's color below. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] {
  background-color:var(--ppi-startpage-bg,#000000)!important;
  background-image:none!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-hero {
  display:grid;align-items:center;justify-items:center;
  min-height:170px;padding:16px 12px;
  background-color:var(--ppi-startpage-bg,#000000)!important;
  background-image:linear-gradient(rgba(0,0,0,.32),rgba(0,0,0,.32)),var(--ppi-startpage-image,none)!important;
  background-size:cover!important;background-position:center!important;
  box-shadow:0 8px 18px rgba(0,0,0,.30)!important;
  isolation:isolate;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-header {
  width:100%;max-width:100%;min-height:0;
  margin:0!important;padding:20px 14px!important;
  background:transparent!important;background-image:none!important;
  box-shadow:none!important;border-color:transparent!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"][data-effect="glass"] .ppi-startpage-preview-header {
  width:calc(100% - 8px);margin:0!important;padding:22px 16px!important;
  background:rgba(25,39,54,.27)!important;background-image:none!important;
  border:1px solid rgba(255,255,255,.42)!important;
  border-radius:16px!important;
  box-shadow:0 12px 28px rgba(0,0,0,.24),inset 0 1px 0 rgba(255,255,255,.22)!important;
  backdrop-filter:blur(12px) saturate(125%);
  -webkit-backdrop-filter:blur(12px) saturate(125%);
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid {
  margin:24px 15px 10px!important;
}
#ppi-tours-app .ppi-startpage-preview-header h2 {
  -webkit-text-stroke:.65px var(--ppi-startpage-stroke)!important;
  paint-order:stroke fill;
  text-shadow:0 2px 4px rgba(0,0,0,.40)!important;
}
#ppi-tours-app .ppi-startpage-preview-header p {
  -webkit-text-stroke:0!important;
  text-shadow:0 1px 2px rgba(0,0,0,.20)!important;
}
@media(prefers-reduced-transparency:reduce){
  #ppi-tours-app .ppi-startpage-live-preview[data-layout="split"][data-effect="glass"] .ppi-startpage-preview-header {
    backdrop-filter:none;-webkit-backdrop-filter:none;
    background:rgba(17,25,32,.85)!important;
  }
}


/* 0.4.62.113: glossy glass, responsive matched widths and automatic split seam. */
#ppi-tours-app .ppi-startpage-effect-options{grid-template-columns:repeat(3,minmax(0,1fr))}
#ppi-tours-app .ppi-effect-mini-glossy i{
 background:linear-gradient(145deg,rgba(255,255,255,.48) 0%,rgba(255,255,255,.12) 38%,rgba(255,255,255,.02) 65%);
 border:1px solid rgba(255,255,255,.65);border-radius:8px;
 box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 6px 13px rgba(0,0,0,.32);
 backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header{
 position:relative;isolation:isolate;overflow:hidden;
 box-sizing:border-box;width:calc(100% - 16px);max-width:100%;
 margin:10px auto 16px!important;padding:24px 15px!important;
 border:1px solid rgba(255,255,255,.62)!important;border-radius:16px!important;
 background:rgba(24,39,54,.23)!important;background-image:none!important;
 backdrop-filter:blur(15px) saturate(140%);-webkit-backdrop-filter:blur(15px) saturate(140%);
 box-shadow:inset 0 1px 0 rgba(255,255,255,.60),inset 0 -1px 0 rgba(255,255,255,.10),0 13px 30px rgba(0,0,0,.30)!important
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header::before{
 content:"";pointer-events:none;position:absolute;inset:0;z-index:0;
 background:linear-gradient(157deg,rgba(255,255,255,.28) 0%,rgba(255,255,255,.11) 25%,transparent 39%,transparent 70%,rgba(255,255,255,.07) 100%);
 border-radius:inherit
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header::after{
 content:"";pointer-events:none;position:absolute;inset:0 0 auto;z-index:0;height:40%;
 background:linear-gradient(to bottom,rgba(255,255,255,.16),rgba(255,255,255,0));
 border-radius:inherit
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header>h2,
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header>p{
 position:relative;z-index:1
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-hero{
 border-bottom:1px solid var(--ppi-startpage-divider,rgba(255,255,255,.58))!important;
 box-shadow:0 8px 18px rgba(0,0,0,.25),0 1px 2px var(--ppi-startpage-divider,rgba(255,255,255,.58))!important
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"][data-effect="glossy"] .ppi-startpage-preview-header{
 width:calc(100% - 8px);margin:0!important
}
@media(max-width:520px){
 #ppi-tours-app .ppi-startpage-effect-options{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(prefers-reduced-transparency:reduce){
 #ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header{
 backdrop-filter:none;-webkit-backdrop-filter:none;background:rgba(17,25,32,.87)!important
 }
}


/* 0.4.62.114: sortable selected tours, visible drop target and keyboard controls. */
/* In Vollbild the text/glass block spans the same usable width as the tile grid. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="hero"] .ppi-startpage-preview-header {
 width:100%!important;max-width:none!important;box-sizing:border-box!important;
 margin:0 auto 16px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="hero"] .ppi-startpage-preview-hero {
 width:100%!important;
}

#ppi-tours-app .ppi-startpage-tour-option{position:relative}
#ppi-tours-app .ppi-startpage-tour-option[draggable=true]{cursor:grab}
#ppi-tours-app .ppi-startpage-tour-option.ppi-tour-dragging{opacity:.48;cursor:grabbing}
#ppi-tours-app .ppi-startpage-tour-option.ppi-tour-drop-before{
  box-shadow:inset 0 3px 0 var(--color-primary-element,#1768a1),0 3px 12px rgba(0,0,0,.13)!important
}
#ppi-tours-app .ppi-startpage-tour-option.ppi-tour-drop-after{
  box-shadow:inset 0 -3px 0 var(--color-primary-element,#1768a1),0 3px 12px rgba(0,0,0,.13)!important
}
#ppi-tours-app .ppi-startpage-tour-move{
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;
  flex:0 0 34px;min-width:34px;align-self:stretch
}
#ppi-tours-app .ppi-startpage-tour-grip{font-size:22px;color:var(--color-text-maxcontrast);cursor:grab;user-select:none;line-height:1}
#ppi-tours-app .ppi-startpage-tour-move button{
  display:grid;place-items:center;min-height:25px!important;height:25px!important;min-width:30px!important;
  padding:0!important;border:1px solid var(--color-border)!important;border-radius:6px!important;
  background:var(--color-main-background)!important;color:var(--color-main-text)!important;
  font-size:14px;cursor:pointer
}
#ppi-tours-app .ppi-startpage-tour-move button:disabled{opacity:.35;cursor:default}
#ppi-tours-app .ppi-startpage-tour-move button:focus-visible{outline:2px solid var(--color-primary-element)}
@media(max-width:480px){#ppi-tours-app .ppi-startpage-tour-option img{max-width:27%!important}}

/* 0.4.62.115: gallery-preview alignment and high-gloss reflections. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-hero {
  width:100%!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"] .ppi-startpage-preview-header {
  width:100%!important;
  max-width:none!important;
  box-sizing:border-box!important;
  margin:0 auto 15px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header {
  background:rgba(10,24,37,.15)!important;
  background-image:none!important;
  border:1px solid rgba(255,255,255,.80)!important;
  box-shadow:inset 0 2px 0 rgba(255,255,255,.72),
    inset 1px 0 0 rgba(255,255,255,.32),
    inset -1px 0 0 rgba(255,255,255,.18),
    inset 0 -1px 0 rgba(255,255,255,.25),
    0 15px 38px rgba(0,0,0,.34)!important;
  backdrop-filter:blur(17px) saturate(135%);
  -webkit-backdrop-filter:blur(17px) saturate(135%);
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header::before {
  background:linear-gradient(117deg,transparent 0%,rgba(255,255,255,.09) 11%,rgba(255,255,255,.33) 22%,rgba(255,255,255,.06) 32%,transparent 43%),
    linear-gradient(166deg,rgba(255,255,255,.30) 0%,rgba(255,255,255,.08) 19%,transparent 49%,rgba(255,255,255,.07) 100%)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header::after {
  height:52%!important;
  background:radial-gradient(ellipse at 35% -30%,rgba(255,255,255,.46) 0%,rgba(255,255,255,.13) 35%,transparent 76%)!important;
}
@media(prefers-reduced-transparency:reduce){
 #ppi-tours-app .ppi-startpage-live-preview[data-effect="glossy"] .ppi-startpage-preview-header{
   backdrop-filter:none!important;-webkit-backdrop-filter:none!important;
   background:rgba(16,31,44,.90)!important;
 }
}

/* 0.4.62.116: align split preview with card grid and show gallery JPEG in
   all effect presets, as in the real public start page. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-hero{
  box-sizing:border-box!important;width:100%!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-header{
  box-sizing:border-box!important;width:calc(100% - 28px)!important;
  max-width:none!important;margin:0 auto!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid{
  box-sizing:border-box!important;width:calc(100% - 28px)!important;
  margin:24px 14px 10px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="gallery"]{
  background-color:var(--ppi-startpage-bg,#000)!important;
  background-image:linear-gradient(rgba(0,0,0,.20),rgba(0,0,0,.20)),var(--ppi-startpage-image,none)!important;
  background-size:cover!important;background-position:center!important;
}

/* 0.4.62.118: the editor mirrors the public tile composition. */
#ppi-tours-app .ppi-startpage-preview-tile {
 height:clamp(155px,21vw,245px)!important;min-height:155px!important;
 display:flex!important;flex-direction:column!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media {
 position:relative;flex:1 1 auto;min-height:0;overflow:hidden;
 display:grid;place-items:center;background:#213848;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media img {
 width:100%!important;height:100%!important;min-height:0!important;
 max-width:100%!important;aspect-ratio:auto!important;object-fit:cover!important;
 border-radius:0!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::after {
 content:"";position:absolute;inset:0;pointer-events:none;
 background:linear-gradient(155deg,rgba(255,255,255,.23) 0%,rgba(255,255,255,.10) 23%,transparent 48%,rgba(255,255,255,.07) 100%);
 box-shadow:inset 0 1px 0 rgba(255,255,255,.34);
 opacity:1;transition:opacity .18s ease
}
@media(hover:hover) and (pointer:fine) {
 #ppi-tours-app .ppi-startpage-preview-tile:hover .ppi-startpage-tile-media::after{opacity:0}
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy {
 height:70px!important;min-height:70px!important;max-height:70px!important;
 flex:0 0 70px!important;
 box-sizing:border-box!important;padding:8px 9px!important;
 display:flex!important;flex-direction:column!important;
 align-items:center!important;justify-content:flex-start!important;
 gap:3px!important;overflow:hidden!important;text-align:center!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong {
 display:-webkit-box!important;-webkit-box-orient:vertical!important;
 -webkit-line-clamp:2!important;overflow:hidden!important;
 font-size:clamp(12px,1.45vw,16px)!important;font-weight:750!important;
 line-height:1.2!important;padding:0!important;margin:0!important;
 max-width:100%!important;overflow-wrap:anywhere!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy small {
 display:-webkit-box!important;-webkit-box-orient:vertical!important;
 -webkit-line-clamp:2!important;overflow:hidden!important;
 max-width:100%!important;color:#5c6571!important;
 font-size:10px!important;line-height:1.3!important;
 margin:0!important;padding:0!important;overflow-wrap:anywhere!important;
}
@media(prefers-reduced-motion:reduce){
 #ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::after{transition:none}
}


/* 0.4.62.119: match the public start page heading, split background
   and readable descriptions in the layout editor. */
#ppi-tours-app .ppi-startpage-preview-header h2{
 -webkit-text-stroke:1.15px var(--ppi-startpage-stroke)!important;
 paint-order:stroke fill;
 text-shadow:0 2px 4px var(--ppi-startpage-shadow),0 5px 12px rgba(0,0,0,.55)!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-hero{
 background-color:var(--ppi-startpage-header-bg,var(--ppi-startpage-bg,#000000))!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid{
 background-color:transparent!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy {
 height:88px!important;min-height:88px!important;max-height:88px!important;
 flex:0 0 88px!important;padding:8px 9px!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong {
 font-size:clamp(14px,1.5vw,18px)!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy small {
 font-size:clamp(13px,1.05vw,15px)!important;
 line-height:1.35!important;
}
@media(max-width:800px){
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"] .ppi-startpage-preview-tile:last-child:nth-child(4n + 3){
  grid-column:auto!important;
 }
}
@media(max-width:420px){
 #ppi-tours-app .ppi-startpage-preview-grid[data-cols] .ppi-startpage-preview-tile{grid-column:auto!important}
}


/* 0.4.62.121: identical dark-at-rest, clear-on-hover effect in editor. */
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::after{
 background:linear-gradient(135deg,rgba(8,18,26,.32),rgba(8,18,26,.40))!important;
 box-shadow:inset 0 1px 0 rgba(255,255,255,.15)!important;
 opacity:1!important;transition:opacity .22s ease!important;
}
@media(hover:hover) and (pointer:fine){
 #ppi-tours-app .ppi-startpage-preview-tile:hover .ppi-startpage-tile-media::after{
  opacity:0!important;
 }
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy {
 padding-left:5px!important;padding-right:5px!important;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-copy small{
 font-size:clamp(12px,1vw,14px)!important;
}
@media(prefers-reduced-motion:reduce){
 #ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::after {transition:none!important}
}


/* 0.4.62.123 – Matching square geometry in live preview. */
#ppi-tours-app .ppi-startpage-preview-grid-container{
  container-type:inline-size;
  box-sizing:border-box;
  width:100%!important;min-width:0!important;
  margin:0!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-grid-container {
  padding:0 14px!important;
  margin:24px 0 10px!important;
}
#ppi-tours-app .ppi-startpage-preview-grid{
  --ppi-mosaic-columns:2;--ppi-mosaic-gap:10px;
  width:100%!important;margin:0!important;
  gap:var(--ppi-mosaic-gap)!important;
  grid-template-columns:repeat(var(--ppi-mosaic-columns),minmax(0,1fr))!important;
  grid-auto-rows:calc((100cqw - (var(--ppi-mosaic-columns) - 1) * var(--ppi-mosaic-gap)) / var(--ppi-mosaic-columns))!important;
  grid-auto-flow:row!important;align-items:stretch!important;
}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="3"]{--ppi-mosaic-columns:3}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"]{--ppi-mosaic-columns:4}
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]{--ppi-mosaic-columns:5}
#ppi-tours-app .ppi-startpage-preview-grid > .ppi-startpage-preview-tile {
  grid-column:span 1!important;grid-row:span 1!important;
  width:100%!important;height:100%!important;
  min-height:0!important;max-height:none!important;
  min-width:0!important;aspect-ratio:1/1!important;
}
@media(min-width:801px){
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:nth-child(7n + 1),
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="2"]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:nth-child(7n + 1){
    grid-column:span 2!important;grid-row:span 2!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="3"] > .ppi-startpage-preview-tile:nth-child(3n + 1):nth-last-child(n + 3){
    grid-column:span 2!important;grid-row:span 2!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"]:has(> .ppi-startpage-preview-tile:nth-child(10)) > .ppi-startpage-preview-tile:first-child{
    grid-column:span 3!important;grid-row:span 3!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"] > .ppi-startpage-preview-tile:nth-child(5n + 5):nth-last-child(n + 5){
    grid-column:span 2!important;grid-row:span 2!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="4"]:not(:has(> .ppi-startpage-preview-tile:nth-child(10))) > .ppi-startpage-preview-tile:first-child:nth-last-child(n + 5){
    grid-column:span 2!important;grid-row:span 2!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]:has(> .ppi-startpage-preview-tile:nth-child(10)) > .ppi-startpage-preview-tile:first-child{
    grid-column:span 3!important;grid-row:span 3!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"] > .ppi-startpage-preview-tile:nth-child(7n + 8):nth-last-child(n + 7){
    grid-column:span 2!important;grid-row:span 2!important;
  }
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols="5"]:not(:has(> .ppi-startpage-preview-tile:nth-child(10))) > .ppi-startpage-preview-tile:first-child:nth-last-child(n + 7){
    grid-column:span 2!important;grid-row:span 2!important;
  }
}
@media(min-width:421px) and (max-width:800px){
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols]{--ppi-mosaic-columns:2}
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:nth-child(7n + 1){
    grid-column:span 2!important;grid-row:span 2!important;
  }
}
@media(max-width:420px){
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols]{--ppi-mosaic-columns:1}
  #ppi-tours-app .ppi-startpage-preview-grid[data-cols] > .ppi-startpage-preview-tile{
    grid-column:span 1!important;grid-row:span 1!important;
  }
}

/* 0.4.62.124: matching four-sided inner shadow in the tour graph.
   The white card/frame, image dimensions and graph controls stay intact. */
#ppi-tours-app .ppi-tour-graph-thumb{
 position:relative!important;
 isolation:isolate;
 overflow:hidden!important;
}
#ppi-tours-app .ppi-tour-graph-thumb::after{
 content:"";position:absolute;inset:0;z-index:1;
 pointer-events:none;border-radius:inherit;
 box-shadow:inset 0 0 6px 1px rgba(0,0,0,.22),inset 0 0 1px rgba(0,0,0,.14);
}
/* Same inset edge on Startseiten live-preview pictures. */
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media{
 position:relative;isolation:isolate;
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::before{
 content:"";position:absolute;inset:0;z-index:2;
 pointer-events:none;border-radius:inherit;
 box-shadow:inset 0 0 6px 1px rgba(0,0,0,.22),inset 0 0 1px rgba(0,0,0,.14);
}
#ppi-tours-app .ppi-startpage-preview-tile .ppi-startpage-tile-media::after{z-index:1;}
/* Explicit 2-column start-page preview: every tile is exactly 1x1. */
#ppi-tours-app .ppi-startpage-preview-grid[data-cols="2"]:not(#ppi-mosaic-wide-override) > .ppi-startpage-preview-tile:nth-child(n){
 grid-column:span 1!important;grid-row:span 1!important;
}



/* 0.4.62.126: strong but even white frame on every startpage tile;
   border-box keeps 1x1, 2x2 and 3x3 mosaic sizing unchanged. */
#ppi-tours-app .ppi-startpage-preview-grid > .ppi-startpage-preview-tile{
 box-sizing:border-box!important;
 border:6px solid #fff!important;
}


/* 0.4.62.127: identical action-button geometry in Touren / Startseiten.
   Both buttons share the same slot; hidden buttons never occupy space. */
#ppi-tours-app .ppi-tour-intro-header :is(#ppi-tour-create,#ppi-start-page-create){
 box-sizing:border-box!important;
 flex:0 0 auto;
 min-height:42px!important;
 min-width:194px!important;
 padding:8px 16px!important;
 margin:0 0 0 auto!important;
 white-space:normal!important;
 text-align:center!important;
 line-height:1.35!important;
 display:inline-flex!important;
 align-items:center!important;
 justify-content:center!important;
}
#ppi-tours-app .ppi-tour-intro-header :is(#ppi-tour-create,#ppi-start-page-create)[hidden]{
 display:none!important;
}
@media(max-width:700px){
 #ppi-tours-app .ppi-tour-intro-header :is(#ppi-tour-create,#ppi-start-page-create){
  flex:1 1 100%;
  min-width:0!important;
  width:100%!important;
  margin:0!important;
 }
}


/* 0.4.62.128: layout thumbnails share the design-effect row geometry. */
#ppi-tours-app .ppi-startpage-layout-mode-picker{
 min-width:0;padding:12px;border:1px solid var(--color-border);border-radius:11px;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options){
 display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options) > button{
 display:flex!important;flex-direction:column!important;align-items:center!important;
 justify-content:flex-start!important;gap:7px!important;
 min-width:0!important;min-height:100px!important;
 padding:10px 5px!important;
 border:2px solid var(--color-border)!important;border-radius:11px!important;
 background:var(--color-main-background)!important;color:var(--color-main-text)!important;
 font-weight:700!important;cursor:pointer;
 text-align:center!important;overflow-wrap:anywhere!important;
}
#ppi-tours-app .ppi-startpage-layout-mode-options > button[aria-pressed="true"]{
 border-color:var(--color-primary-element)!important;
 box-shadow:0 0 0 1px var(--color-primary-element)!important;
}
#ppi-tours-app .ppi-startpage-layout-mode-options > button:focus-visible{
 outline:3px solid var(--color-primary-element);outline-offset:3px;
}
#ppi-tours-app .ppi-layout-mode-mini{
 display:flex;flex-direction:column;align-items:center;justify-content:center;
 position:relative;box-sizing:border-box;
 width:96px;height:52px;max-width:100%;flex:0 0 52px;
 padding:6px 8px;gap:4px;overflow:hidden;border-radius:8px;
 background:linear-gradient(130deg,#142335,#4c7891);
}
#ppi-tours-app .ppi-layout-mode-mini i{display:block;box-sizing:border-box;font-style:normal}
#ppi-tours-app .ppi-layout-mode-heading{
 width:56%;height:5px;flex:0 0 5px;border-radius:5px;background:rgba(255,255,255,.94);
}
#ppi-tours-app .ppi-layout-mode-subheading{
 width:72%;height:3px;flex:0 0 3px;border-radius:4px;background:rgba(255,255,255,.70);
}
#ppi-tours-app .ppi-layout-mode-tiles{
 display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr));
 gap:3px;width:83%;min-height:0;flex:1 1 auto;
}
#ppi-tours-app .ppi-layout-mode-tiles b{
 display:block;min-width:0;min-height:0;border-radius:2px;
 background:rgba(190,225,247,.90);box-shadow:0 1px 2px #0004;
}
#ppi-tours-app .ppi-layout-mode-mini-split{
 justify-content:flex-start;gap:3px;padding:5px 8px;
 background:linear-gradient(to bottom,#244561 0 55%,#d3e1e8 55% 100%);
}
#ppi-tours-app .ppi-layout-mode-mini-split .ppi-layout-mode-tiles{
 flex:1 1 auto;width:83%;
}
#ppi-tours-app .ppi-layout-mode-mini-split .ppi-layout-mode-tiles b{background:#729db8}
#ppi-tours-app .ppi-layout-mode-mini-gallery{
 gap:5px;background:linear-gradient(130deg,#d7e5ed,#b9d1df);
}
#ppi-tours-app .ppi-layout-mode-mini-gallery .ppi-layout-mode-heading{background:#294c63}
#ppi-tours-app .ppi-layout-mode-mini-gallery .ppi-layout-mode-tiles{grid-template-rows:repeat(2,minmax(0,1fr));width:88%}
#ppi-tours-app .ppi-layout-mode-mini-gallery .ppi-layout-mode-tiles b{background:#638ca5}
@media(max-width:520px){
 #ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options){
  grid-template-columns:repeat(3,minmax(0,1fr))!important;
  gap:6px!important;
 }
 #ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options) > button{
  padding:8px 3px!important;min-height:98px!important;font-size:11px!important;
 }
}
/* Consistent bright 2px seam across the split-layout hero in the editor. */
#ppi-tours-app .ppi-startpage-live-preview[data-layout="split"] .ppi-startpage-preview-hero{
 box-sizing:border-box!important;
 border-bottom:2px solid #fff!important;
 box-shadow:0 8px 18px rgba(0,0,0,.32),0 2px 3px rgba(0,0,0,.45)!important;
}


/* 0.4.62.129: one visual vocabulary for all three start-page selectors.
   All groups are stacked, use the design-effect button theme and the
   exact same three-column grid, height, spacing and selected state. */
#ppi-tours-app :is(.ppi-startpage-layout-mode-picker,.ppi-startpage-effect-picker,.ppi-startpage-layout-presets){
 min-width:0!important;
 margin:0!important;
 padding:12px!important;
 box-sizing:border-box!important;
 border:1px solid var(--color-border)!important;
 border-radius:11px!important;
 background:var(--color-main-background)!important;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid){
 display:grid!important;
 grid-template-columns:repeat(3,minmax(0,1fr))!important;
 gap:10px!important;
 align-items:stretch!important;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid) > button{
 appearance:none!important;
 display:flex!important;flex-direction:column!important;
 align-items:center!important;justify-content:flex-start!important;
 gap:7px!important;
 width:100%!important;min-width:0!important;
 min-height:108px!important;
 padding:10px 5px!important;
 box-sizing:border-box!important;
 border:2px solid var(--color-border)!important;
 border-radius:11px!important;
 background:var(--color-main-background)!important;
 color:var(--color-main-text)!important;
 box-shadow:none!important;
 font-size:12px!important;font-weight:700!important;line-height:1.25!important;
 text-align:center!important;overflow-wrap:anywhere!important;cursor:pointer!important;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid) > button[aria-pressed="true"]{
 border-color:var(--color-primary-element)!important;
 background:var(--color-main-background)!important;
 box-shadow:0 0 0 1px var(--color-primary-element)!important;
}
#ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid) > button:focus-visible{
 outline:3px solid var(--color-primary-element)!important;outline-offset:3px!important;
}
#ppi-tours-app :is(.ppi-layout-mode-mini,.ppi-effect-mini,.ppi-layout-mini){
 box-sizing:border-box!important;
 position:relative!important;
 width:96px!important;max-width:100%!important;
 height:52px!important;min-height:52px!important;
 flex:0 0 52px!important;
 border-radius:8px!important;
 overflow:hidden!important;
 background:linear-gradient(130deg,#142335,#4c7891)!important;
}
/* Tour-tile pictograms represent square arrangements, rather than generic bars. */
#ppi-tours-app .ppi-layout-mini{
 display:grid!important;
 align-content:center!important;
 justify-content:center!important;
 justify-items:stretch!important;
 gap:3px!important;
 padding:8px!important;
 grid-auto-rows:minmax(0,1fr)!important;
 grid-template-columns:repeat(2,minmax(0,1fr))!important;
}
#ppi-tours-app .ppi-layout-mini i{
 display:block!important;
 min-width:0!important;min-height:0!important;
 border-radius:2px!important;
 background:#a8cde4!important;
 opacity:1!important;
 box-shadow:0 1px 2px rgba(0,0,0,.25)!important;
}
#ppi-tours-app .ppi-layout-mini-auto{
 grid-template-columns:repeat(3,minmax(0,1fr))!important;
 grid-template-rows:repeat(2,minmax(0,1fr))!important;
}
#ppi-tours-app .ppi-layout-mini-auto i:first-child{
 grid-column:span 2!important;grid-row:span 2!important;
 background:#e4f3fb!important;
}
#ppi-tours-app .ppi-layout-mini-2{grid-template-columns:repeat(2,minmax(0,1fr))!important;grid-template-rows:repeat(2,minmax(0,1fr))!important}
#ppi-tours-app .ppi-layout-mini-3{grid-template-columns:repeat(3,minmax(0,1fr))!important;grid-template-rows:repeat(2,minmax(0,1fr))!important}
#ppi-tours-app .ppi-layout-mini-4{grid-template-columns:repeat(4,minmax(0,1fr))!important;grid-template-rows:repeat(2,minmax(0,1fr))!important}
#ppi-tours-app .ppi-layout-mini-5{grid-template-columns:repeat(5,minmax(0,1fr))!important;grid-template-rows:repeat(2,minmax(0,1fr))!important}
#ppi-tours-app .ppi-startpage-layout-presets p,
#ppi-tours-app .ppi-startpage-effect-picker p{
 margin:5px 0 10px!important;
 color:var(--color-text-maxcontrast)!important;
 font-size:12px!important;line-height:1.5!important;
}
/* Fixed dimensions prevent the left heading icon from changing width when
   switching the Touren and Startseiten overview. */
#ppi-tours-app #ppi-section-icon{
 display:inline-flex!important;
 align-items:center!important;justify-content:center!important;
 flex:0 0 44px!important;width:44px!important;height:44px!important;
 line-height:1!important;font-size:32px!important;
}
@media(max-width:520px){
 #ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid){
  gap:6px!important;
 }
 #ppi-tours-app :is(.ppi-startpage-layout-mode-options,.ppi-startpage-effect-options,.ppi-startpage-layout-presets-grid) > button{
  padding:8px 3px!important;min-height:102px!important;font-size:11px!important;
 }
}


/* 0.4.62.130: compact, responsive 4-across / 2-by-2 color strip,
   below the Tour-Kacheln selection. Hidden colors keep stored values. */
#ppi-tours-app .ppi-startpage-color-controls{
 display:grid!important;
 grid-template-columns:repeat(4,minmax(0,1fr))!important;
 gap:8px!important;
 min-width:0!important;
 container-type:inline-size;
}
#ppi-tours-app .ppi-startpage-color-controls > label{
 display:flex!important;flex-direction:column!important;
 align-items:center!important;justify-content:space-between!important;
 gap:6px!important;
 min-width:0!important;box-sizing:border-box!important;
 padding:9px 5px!important;
 border:1px solid var(--color-border)!important;border-radius:10px!important;
 background:var(--color-main-background)!important;
 text-align:center!important;
 font-size:11px!important;line-height:1.25!important;
}
#ppi-tours-app .ppi-startpage-color-controls > label[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-color-controls > label > span{
 display:block!important;overflow-wrap:anywhere!important;
}
#ppi-tours-app .ppi-startpage-color-controls input[type="color"]{
 flex:0 0 auto!important;
 display:block!important;
 width:54px!important;max-width:100%!important;
 height:36px!important;min-height:36px!important;
 padding:3px!important;margin:0!important;
 cursor:pointer!important;
}
@media(max-width:600px){
 #ppi-tours-app .ppi-startpage-color-controls{
  grid-template-columns:repeat(2,minmax(0,1fr))!important;
 }
}
/* Constrain the layout editor's own compact column, not just the viewport. */
@supports (container-type:inline-size){
 #ppi-tours-app .ppi-start-page-fields{container-type:inline-size;}
 @container (max-width:540px){
  #ppi-tours-app .ppi-startpage-color-controls{
   grid-template-columns:repeat(2,minmax(0,1fr))!important;
  }
 }
}
/* Floating image picker: no page-height jump when the browser opens. */
#ppi-tours-app #ppi-start-page-bg-browser.ppi-startpage-bg-overlay{
 position:fixed!important;inset:0!important;
 z-index:10000!important;
 display:flex!important;align-items:center!important;justify-content:center!important;
 box-sizing:border-box!important;
 padding:20px!important;
 max-height:none!important;overflow:visible!important;
 background:rgba(8,18,30,.67)!important;
 backdrop-filter:blur(3px);
}
#ppi-tours-app #ppi-start-page-bg-browser.ppi-startpage-bg-overlay[hidden]{
 display:none!important;
}
#ppi-tours-app .ppi-startpage-bg-dialog{
 display:flex!important;flex-direction:column!important;
 width:min(760px,100%)!important;
 max-width:100%!important;
 max-height:min(80vh,780px)!important;
 min-height:0!important;
 padding:16px!important;
 gap:12px!important;
 box-sizing:border-box!important;
 border:1px solid var(--color-border)!important;
 border-radius:15px!important;
 background:var(--color-main-background)!important;
 color:var(--color-main-text)!important;
 box-shadow:0 22px 70px rgba(0,0,0,.65),0 6px 20px rgba(0,0,0,.40)!important;
}
#ppi-tours-app .ppi-startpage-bg-dialog-heading{
 display:flex;align-items:center;justify-content:space-between;gap:12px;
}
#ppi-tours-app .ppi-startpage-bg-dialog-heading h4{
 margin:0!important;font-size:17px!important;font-weight:700!important;
}
#ppi-tours-app #ppi-start-page-bg-close{
 min-width:40px!important;min-height:40px!important;
 font-size:20px!important;border-radius:9px!important;
}
#ppi-tours-app .ppi-startpage-bg-dialog #ppi-start-page-bg-path{
 min-width:0;overflow-wrap:anywhere;font-size:12px;
}
#ppi-tours-app .ppi-startpage-bg-dialog .ppi-startpage-bg-files{
 min-height:0;overflow-y:auto!important;
 max-height:none!important;
 grid-template-columns:repeat(auto-fill,minmax(min(100%,135px),1fr))!important;
}
#ppi-tours-app .ppi-startpage-bg-dialog .ppi-startpage-bg-files button{
 cursor:pointer;text-align:left;
}

/* Photo Sphere 0.4.64: stable background-image picker tiles. */
#ppi-tours-app .ppi-startpage-bg-dialog .ppi-startpage-bg-files .ppi-bg-image-option{
 min-width:0!important;
 min-height:122px!important;
 display:flex!important;
 flex-direction:column!important;
 gap:7px!important;
 padding:7px!important;
 overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-preview{
 width:100%;
 aspect-ratio:16/9;
 flex:0 0 auto;
 min-height:75px;
 display:flex;
 align-items:center;
 justify-content:center;
 position:relative;
 overflow:hidden;
 border-radius:6px;
 background:var(--color-background-dark);
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-preview img{
 display:block;
 width:100%!important;
 height:100%!important;
 position:absolute;
 inset:0;
 object-fit:cover!important;
 border-radius:6px;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-thumb-fallback{
 display:none;
 padding:8px;
 font-size:11px;
 line-height:1.35;
 text-align:center;
 color:var(--color-text-maxcontrast);
 overflow-wrap:anywhere;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-thumb-failed img{
 display:none!important;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-thumb-failed .ppi-bg-thumb-fallback{
 display:block;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-image-name{
 display:-webkit-box;
 -webkit-line-clamp:2;
 -webkit-box-orient:vertical;
 overflow:hidden;
 overflow-wrap:anywhere;
 line-height:1.35;
 font-size:12px;
 font-weight:500;
 min-width:0;
 width:100%;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-folder-option{
 min-height:48px;
 align-items:flex-start;
 justify-content:center;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-load-more,
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-limit-warning{
 grid-column:1/-1;
 width:100%;
}

@media(max-width:520px){
 #ppi-tours-app #ppi-start-page-bg-browser.ppi-startpage-bg-overlay{padding:9px!important}
 #ppi-tours-app .ppi-startpage-bg-dialog{padding:12px!important;max-height:88vh!important}
}
/* Photo Sphere 0.4.64: virtualized background-image gallery. */
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-virtual-gallery{
 position:relative;
 grid-column:1/-1;
 width:100%;
 min-width:0;
 padding:0;
 margin:0;
}
#ppi-tours-app .ppi-startpage-bg-files .ppi-bg-virtual-window{
 position:absolute;
 top:0;
 left:0;
 right:0;
 display:grid;
 grid-template-columns:repeat(auto-fill,minmax(min(100%,135px),1fr));
 grid-auto-rows:148px;
 gap:7px;
 align-content:start;
}
#ppi-tours-app .ppi-startpage-bg-dialog
.ppi-startpage-bg-files .ppi-bg-virtual-window .ppi-bg-image-option{
 height:148px!important;
 min-height:0!important;
 max-height:148px!important;
 box-sizing:border-box!important;
 overflow:hidden!important;
}
#ppi-tours-app .ppi-bg-virtual-window .ppi-bg-preview{
 min-height:0;
 flex-shrink:0;
}
#ppi-tours-app .ppi-bg-virtual-window .ppi-bg-image-name{
 min-height:0;
}

/* Exactly the same text sizing for both upper create actions. */
#ppi-tours-app .ppi-tour-intro-header #ppi-tour-create,
#ppi-tours-app .ppi-tour-intro-header #ppi-start-page-create{
 font-size:14px!important;
 font-weight:650!important;
 letter-spacing:normal!important;
 font-family:inherit!important;
}


/* 0.4.62.131: description grows to the live-preview bottom in two columns.
   The script measures the actual preview edge, which changes with tour tiles.
   On stacked layouts use a comfortable independent height instead. */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="start"] #ppi-start-page-description{
 display:block!important;
 width:100%!important;
 box-sizing:border-box!important;
 min-height:180px!important;
 height:var(--ppi-description-height,180px)!important;
 max-height:none!important;
 resize:none!important;
 overflow-y:auto!important;
}
@media(max-width:900px){
 #ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="start"] #ppi-start-page-description{
  height:180px!important;
  min-height:180px!important;
  resize:vertical!important;
 }
}


/* 0.4.62.132: production search field and Nextcloud tag chooser
   (keep existing startpage editor styles intact). */
#ppi-tours-app #ppi-picker-search-mode-label{color:#7D7D7D!important}
#ppi-tours-app .ppi-picker-search-control{border:2px solid #7D7D7D!important;border-radius:10px!important;outline:none!important;box-shadow:none!important;overflow:hidden!important;align-items:stretch!important}
#ppi-tours-app .ppi-picker-filters #ppi-picker-search{height:100%!important;min-height:0!important;max-height:none!important;box-sizing:border-box!important;border:0!important;border-radius:0!important;background:transparent!important;outline:none!important;box-shadow:none!important}
#ppi-tours-app .ppi-picker-search-control #ppi-picker-search:focus,#ppi-tours-app .ppi-picker-search-control #ppi-picker-search:focus-visible{outline:none!important;box-shadow:none!important;border:0!important}
#ppi-tours-app .ppi-picker-search-control:hover,#ppi-tours-app .ppi-picker-search-control:focus-within,#ppi-tours-app .ppi-picker-search-control.ppi-has-selected-tag{border-color:#222222!important;outline:none!important;box-shadow:none!important}
#ppi-tours-app .ppi-picker-search-combined:hover #ppi-picker-search-mode-label,#ppi-tours-app .ppi-picker-search-combined:focus-within #ppi-picker-search-mode-label,#ppi-tours-app .ppi-picker-search-combined.ppi-has-selected-tag #ppi-picker-search-mode-label{color:#222222!important}
#ppi-tours-app .ppi-picker-tag-wrap{display:flex;align-items:stretch;flex:0 1 43%;min-width:105px;max-width:43%;border-left:1px solid #7D7D7D}
#ppi-tours-app .ppi-picker-tag-wrap[hidden]{display:none!important}
#ppi-tours-app .ppi-picker-filters #ppi-picker-tag{display:block;height:100%!important;min-height:0!important;max-height:100%!important;width:100%;margin:0!important;border:0!important;border-radius:0!important;background:var(--color-main-background);outline:none!important;box-shadow:none!important;font-size:12px;line-height:normal;padding:0 6px!important;color:#7D7D7D;cursor:pointer}
#ppi-tours-app .ppi-picker-tag-wrap:hover #ppi-picker-tag,#ppi-tours-app .ppi-picker-tag-wrap:focus-within #ppi-picker-tag,#ppi-tours-app .ppi-picker-tag-wrap.ppi-tag-active #ppi-picker-tag{color:#222222!important}
#ppi-tours-app .ppi-picker-filters #ppi-picker-tag:focus,#ppi-tours-app .ppi-picker-filters #ppi-picker-tag:focus-visible{outline:none!important;box-shadow:none!important}
@media(max-width:620px){#ppi-tours-app .ppi-picker-tag-wrap{flex-basis:42%;max-width:42%;min-width:100px}}


/* Personal start-page design presets */
#ppi-tours-app .ppi-startpage-design-presets{display:grid;gap:10px;border:1px solid var(--color-border);border-radius:12px;padding:14px;min-width:0}
#ppi-tours-app .ppi-startpage-design-presets legend{font-weight:700;padding:0 5px}
#ppi-tours-app .ppi-startpage-design-presets p{margin:0;color:var(--color-text-maxcontrast);font-size:13px}
#ppi-tours-app #ppi-startpage-preset-select{width:100%;min-width:0;max-width:100%;height:42px;border:1px solid var(--color-border);border-radius:9px;background:var(--color-main-background);color:var(--color-main-text);padding:6px 10px}
#ppi-tours-app .ppi-startpage-preset-actions{display:flex;gap:8px;flex-wrap:wrap}
#ppi-tours-app .ppi-startpage-preset-actions button{min-height:38px;white-space:normal}
#ppi-tours-app .ppi-startpage-preset-manager{border-top:1px solid var(--color-border);padding-top:12px;display:grid;gap:10px}
#ppi-tours-app .ppi-startpage-preset-manager[hidden]{display:none!important}
#ppi-tours-app #ppi-startpage-preset-feedback:empty{display:none}


/* 0.4.62.135: centralized preset manager and layout-only save shortcut */
#ppi-tours-app .ppi-preset-central{max-width:760px;display:grid;gap:11px;padding:14px 0}
#ppi-tours-app .ppi-preset-central>label{font-weight:650}
#ppi-tours-app .ppi-preset-central>select{min-height:42px;width:100%;max-width:100%;background:var(--color-main-background);color:var(--color-main-text);border:1px solid var(--color-border);border-radius:9px;padding:7px 12px}
#ppi-tours-app .ppi-preset-central .ppi-startpage-preset-manager{border-top:1px solid var(--color-border);margin-top:12px;padding-top:14px}
#ppi-tours-app .ppi-preset-central .ppi-startpage-preset-manager h3{margin:4px 0}
#ppi-tours-app .ppi-preset-preview-save{display:flex;justify-content:flex-end;margin-bottom:12px}
#ppi-tours-app .ppi-preset-preview-save[hidden]{display:none!important}
#ppi-tours-app #ppi-startpage-preset-save{min-height:38px}


/* PPI SOCIAL PREVIEW HELP V1 */

#ppi-global-settings-dialog .ppi-social-help-top {
    position: static;
    justify-content: flex-end;
    margin: 0 0 6px;
    min-width: 0;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open] {
    width: 100%;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open]
.ppi-share-help-page {
    position: static;
    width: 100%;
    max-height: min(45dvh, 460px);
    margin-top: 8px;
    box-shadow: 0 8px 20px rgba(0,0,0,.12);
    overscroll-behavior: contain;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) {
    display: block;
    overflow-y: auto;
}

#ppi-global-settings-dialog
.ppi-social-example-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 12px;
    margin: 12px 0 16px;
}

#ppi-global-settings-dialog .ppi-social-example {
    min-width: 0;
    padding: 10px;
    border: 1px solid var(--color-border,#ddd);
    border-radius: 10px;
    background: var(--color-main-background,#fff);
}

#ppi-global-settings-dialog .ppi-social-example h5 {
    margin: 0 0 8px;
    font-size: 13px;
}

#ppi-global-settings-dialog .ppi-social-example-card {
    border: 1px solid var(--color-border,#ddd);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 9px;
    background: var(--color-background-dark,#edf0f2);
}

#ppi-global-settings-dialog .ppi-social-example-image {
    aspect-ratio: 320 / 150;
    overflow: hidden;
}

#ppi-global-settings-dialog .ppi-social-example-image img,
#ppi-global-settings-dialog .ppi-social-example-image svg {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

#ppi-global-settings-dialog .ppi-social-example-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding: 8px;
    font-size: 11px;
    line-height: 1.4;
}

#ppi-global-settings-dialog .ppi-social-example-text strong {
    font-size: 12px;
}

#ppi-global-settings-dialog .ppi-social-example-text small {
    color: var(--color-text-maxcontrast,#777);
    font-size: 10px;
}

#ppi-global-settings-dialog .ppi-social-example p {
    font-size: 12px;
    line-height: 1.45;
    margin: 0 0 6px;
}

#ppi-global-settings-dialog .ppi-social-example-extra {
    font-size: 11px;
    color: var(--color-text-maxcontrast,#666);
}

#ppi-global-settings-dialog .ppi-social-example-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 100px;
    padding: 10px;
    font-size: 11px;
    overflow-wrap: anywhere;
    color: var(--color-primary-element,#0075b9);
}

#ppi-global-settings-dialog .ppi-social-example-lock {
    display: block;
    font-size: 11px;
    margin-bottom: 7px;
}

@media(max-width:600px) {
    #ppi-global-settings-dialog .ppi-social-example-grid {
        grid-template-columns: 1fr;
    }

    #ppi-global-settings-dialog
    .ppi-social-help-disclosure {
        width: 100%;
    }
}

/* END PPI SOCIAL PREVIEW HELP V1 */

/* PPI SOCIAL PREVIEW HELP V2 */

#ppi-global-settings-dialog .ppi-social-help-top {
    display: flex !important;
    align-items: center;
    justify-content: flex-end;
    position: relative !important;
    z-index: 100;
    width: 100%;
    box-sizing: border-box;
    margin: 0 0 8px;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure {
    margin-left: auto;
    max-width: 100%;
    position: static !important;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 9px 13px;
    border-radius: 9px;
    background: var(--color-background-dark,#e9eff4);
    border: 1px solid var(--color-border,#d6dfe6);
    color: var(--color-main-text,#1b2733);
    font-weight: 650;
    font-size: 13px;
    list-style: none !important;
    user-select: none;
    box-sizing: border-box;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary::marker {
    content: "";
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary::-webkit-details-marker {
    display: none;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary:hover,
#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary:focus-visible {
    background: var(--color-background-hover,#dce9f3);
    outline-offset: 3px;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open] {
    width: auto !important;
    margin-left: auto;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open] > .ppi-share-help-page {
    position: absolute !important;
    top: calc(100% + 8px) !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    height: auto !important;
    max-height: min(55dvh,520px) !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
    z-index: 101 !important;
    margin: 0 !important;
    padding: clamp(14px,2vw,22px);
    border: 1px solid var(--color-border,#d6dfe6);
    border-radius: 12px;
    background: var(--color-main-background,#fff) !important;
    color: var(--color-main-text,#1b2733);
    box-shadow: 0 8px 20px rgba(0,0,0,.12);
    font-size: 14px;
    line-height: 1.6;
    box-sizing: border-box;
    isolation: isolate;
    opacity: 1 !important;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) {
    display: flex !important;
    overflow-y: auto !important;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-social-fields {
    position: relative;
    z-index: 100;
    overflow: visible !important;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-settings-footer {
    z-index: 0 !important;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure .ppi-share-help-page h4 {
    font-size: 17px;
    margin: 0 0 10px;
    font-weight: 750;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure .ppi-share-help-tip {
    padding: 10px 12px;
    border-left: 3px solid var(--color-primary-element,#1768a1);
    background: var(--color-background-hover,#edf3f7);
    border-radius: 5px;
}

@media(max-width:600px) {
    #ppi-global-settings-dialog
    .ppi-social-help-disclosure {
        width: auto !important;
    }

    #ppi-global-settings-dialog
    .ppi-social-help-disclosure[open] > .ppi-share-help-page {
        max-height: 48dvh !important;
    }
}

/* END PPI SOCIAL PREVIEW HELP V2 */

/* PPI SOCIAL PREVIEW HELP V4 */

#ppi-global-settings-dialog
fieldset.ppi-global-social-fields {
    position: relative;
    margin-top: 12px;
    padding-top: 18px;
    overflow: visible !important;
}

#ppi-global-settings-dialog
fieldset.ppi-global-social-fields > legend {
    max-width: calc(100% - 205px);
    box-sizing: border-box;
}

#ppi-global-settings-dialog
fieldset.ppi-global-social-fields > .ppi-social-help-top {
    position: absolute !important;
    top: 0;
    left: 12px;
    right: 12px;
    width: auto;
    margin: 0;
    transform: translateY(-50%);
    display: flex !important;
    justify-content: flex-end;
    align-items: center;
    pointer-events: none;
    z-index: 100;
}

#ppi-global-settings-dialog
fieldset.ppi-global-social-fields > .ppi-social-help-top::before {
    content: "";
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: max-content;
    min-width: 182px;
    height: 34px;
    background: var(--color-main-background, #fff);
    border-radius: 999px;
    z-index: -1;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure {
    position: relative;
    margin-left: auto;
    max-width: 100%;
    pointer-events: auto;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    cursor: pointer;
    padding: 6px 11px;
    border-radius: 9px;
    background: var(--color-background-dark,#e9eff4);
    border: 1px solid var(--color-border,#d6dfe6);
    color: var(--color-main-text,#1b2733);
    font-weight: 650;
    font-size: 13px;
    list-style: none !important;
    user-select: none;
    box-sizing: border-box;
    position: relative;
    z-index: 2;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary::marker {
    content: "";
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary::-webkit-details-marker {
    display: none;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary:hover,
#ppi-global-settings-dialog
.ppi-social-help-disclosure > summary:focus-visible {
    background: var(--color-background-hover,#dce9f3);
    outline-offset: 3px;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open] {
    width: auto !important;
    margin-left: auto;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure[open] > .ppi-share-help-page {
    position: absolute !important;
    top: calc(100% + 10px) !important;
    left: auto !important;
    right: 0 !important;
    width: min(100%, 920px) !important;
    min-width: min(100%, 720px);
    height: auto !important;
    max-height: min(55dvh, 520px) !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
    z-index: 101 !important;
    margin: 0 !important;
    padding: clamp(14px,2vw,22px);
    border: 1px solid var(--color-border,#d6dfe6);
    border-radius: 12px;
    background: var(--color-main-background,#fff) !important;
    color: var(--color-main-text,#1b2733);
    box-shadow: 0 8px 20px rgba(0,0,0,.12);
    font-size: 14px;
    line-height: 1.6;
    box-sizing: border-box;
    isolation: isolate;
    opacity: 1 !important;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-social-fields {
    position: relative;
    overflow: visible !important;
    z-index: 20;
}

#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-settings-footer,
#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-social-option,
#ppi-global-settings-dialog:has(
    .ppi-social-help-disclosure[open]
) .ppi-global-social-note {
    position: relative;
    z-index: 0 !important;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure .ppi-share-help-page h4 {
    font-size: 17px;
    margin: 0 0 10px;
    font-weight: 750;
}

#ppi-global-settings-dialog
.ppi-social-help-disclosure .ppi-share-help-tip {
    padding: 10px 12px;
    border-left: 3px solid var(--color-primary-element,#1768a1);
    background: var(--color-background-hover,#edf3f7);
    border-radius: 5px;
}

@media (max-width: 820px) {
    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > legend {
        max-width: calc(100% - 170px);
    }

    #ppi-global-settings-dialog
    .ppi-social-help-disclosure[open] > .ppi-share-help-page {
        min-width: 0;
        width: 100% !important;
        right: 0 !important;
        left: 0 !important;
    }
}

@media (max-width: 480px) {
    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > legend {
        max-width: 100%;
    }

    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > .ppi-social-help-top {
        position: relative !important;
        top: auto;
        left: auto;
        right: auto;
        transform: none;
        margin: 0 0 6px;
        pointer-events: auto;
    }

    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > .ppi-social-help-top::before {
        display: none;
    }

    #ppi-global-settings-dialog
    .ppi-social-help-disclosure[open] > .ppi-share-help-page {
        position: static !important;
        width: 100% !important;
        max-height: 48dvh !important;
        min-width: 0;
        margin-top: 8px !important;
    }
}

/* END PPI SOCIAL PREVIEW HELP V4 */

/* PPI SOCIAL PREVIEW HELP V5 */

@media (min-width: 601px) {
    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > legend {
        line-height: 20px !important;
        white-space: nowrap;
    }

    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields > .ppi-social-help-top {
        top: -10px !important;
        transform: translateY(-50%);
    }
}

/* END PPI SOCIAL PREVIEW HELP V5 */

/* PPI SOCIAL PREVIEW HELP V6 */

@media (min-width: 481px) {

    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields
    > .ppi-social-help-top::before {
        display: none !important;
    }

    #ppi-global-settings-dialog
    fieldset.ppi-global-social-fields
    .ppi-social-help-disclosure > summary {
        box-shadow: 0 0 0 6px
            var(--color-main-background, #fff) !important;
        position: relative;
        z-index: 102;
    }
}

/* END PPI SOCIAL PREVIEW HELP V6 */





/* PPI STARTPAGE SHARE HELP 0.4.62.139 LOCAL */
#ppi-tours-app .ppi-share-help-top{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;position:relative;z-index:2}
#ppi-tours-app .ppi-share-help-top h3{margin:0!important}
#ppi-tours-app .ppi-share-help-disclosure{margin-left:auto;max-width:100%}
#ppi-tours-app .ppi-share-help-disclosure > summary{display:inline-flex;align-items:center;justify-content:center;cursor:pointer;padding:9px 13px;border-radius:9px;background:var(--color-background-dark,#e9eff4);border:1px solid var(--color-border,#d6dfe6);color:var(--color-main-text,#1b2733);font-weight:650;font-size:13px;list-style:none;user-select:none}
#ppi-tours-app .ppi-share-help-disclosure > summary::-webkit-details-marker{display:none}
#ppi-tours-app .ppi-share-help-disclosure > summary:hover,#ppi-tours-app .ppi-share-help-disclosure > summary:focus-visible{background:var(--color-background-hover,#dce9f3);outline-offset:3px}
#ppi-tours-app .ppi-share-help-disclosure[open]{
    width:auto;
    margin-left:auto;
    order:initial;
}
#ppi-tours-app .ppi-share-help-disclosure[open] .ppi-share-help-page{
    position:absolute;
    top:calc(100% + 8px);
    left:0;
    width:100%;
    z-index:10;
    box-shadow:0 8px 20px rgba(0,0,0,.12);
}
#ppi-tours-app .ppi-share-help-page{margin-top:12px;padding:clamp(14px,2vw,22px);border:1px solid var(--color-border,#d6dfe6);border-radius:12px;background:var(--color-main-background,#fff);color:var(--color-main-text,#1b2733);font-size:14px;line-height:1.6;max-height:min(65vh,620px);overflow:auto;box-sizing:border-box}
#ppi-tours-app .ppi-share-help-page h4{font-size:17px;margin:0 0 10px;font-weight:750}
#ppi-tours-app .ppi-share-help-page h5{font-size:14px;font-weight:700;margin:16px 0 5px}
#ppi-tours-app .ppi-share-help-page p{margin:0 0 10px}
#ppi-tours-app .ppi-share-help-page ul{padding-left:22px;margin:0 0 12px;list-style:disc}
#ppi-tours-app .ppi-share-help-page li{margin-bottom:7px}
#ppi-tours-app .ppi-share-help-page .ppi-share-help-tip{padding:10px 12px;border-left:3px solid var(--color-primary-element,#1768a1);background:var(--color-background-hover,#edf3f7);border-radius:5px}
@media(max-width:600px){#ppi-tours-app .ppi-share-help-top{align-items:stretch}#ppi-tours-app .ppi-share-help-disclosure{margin-left:0}#ppi-tours-app .ppi-share-help-disclosure > summary{width:100%;box-sizing:border-box}#ppi-tours-app .ppi-share-help-page{max-height:55vh}}


/* PPI STARTPAGE SHARE INPUT ROWS 2026-11-23 */
/* PPI STARTPAGE SHARE COMPACT FORM 2026-11-24 */
#ppi-tours-app .ppi-startpage-share-field-row{margin:16px 0 18px;max-width:none;min-width:0}
#ppi-tours-app .ppi-startpage-share-field-row > label{display:block!important;margin:0 0 8px!important;font-weight:500;line-height:1.35}
#ppi-tours-app .ppi-startpage-share-inline{display:flex!important;flex-direction:row!important;align-items:center!important;justify-content:flex-start!important;flex-wrap:wrap;gap:10px;min-width:0}
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-inline input{
  flex:0 1 350px!important;width:min(350px,100%)!important;max-width:350px!important;min-width:0!important;
  box-sizing:border-box;height:34px;min-height:34px;margin:0!important
}
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-inline input[type="date"]{
  flex:0 1 190px!important;width:190px!important;max-width:190px!important
}
#ppi-tours-app .ppi-startpage-share-inline button{flex:0 0 auto;min-height:34px;white-space:normal;margin:0!important}
#ppi-tours-app .ppi-startpage-share-actions{margin-top:12px}
#ppi-tours-app .ppi-startpage-share-helptext{display:block;font-size:11px;line-height:1.5;color:var(--color-text-maxcontrast,#6b7280);margin-top:8px}
@media (max-width:620px){
 #ppi-tours-app .ppi-startpage-share-inline{align-items:stretch!important}
 #ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-inline input,
 #ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-inline input[type="date"]{
   flex:1 1 100%!important;width:100%!important;max-width:none!important
 }
 #ppi-tours-app .ppi-startpage-share-inline button{width:100%}
}


/* PPI EXTRA LINK CHECKBOX LAYOUT FIX V26.3.3 */
#ppi-tours-app .ppi-startpage-extra-entry
.ppi-startpage-tour-password-choice,
#ppi-tours-app .ppi-startpage-extra-entry
label:has(> input[type="checkbox"]) {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 12px !important;
    padding: 8px 10px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

#ppi-tours-app .ppi-startpage-extra-entry
.ppi-startpage-tour-password-choice input[type="checkbox"],
#ppi-tours-app .ppi-startpage-extra-entry
label > input[type="checkbox"] {
    flex: 0 0 18px !important;
    width: 18px !important;
    min-width: 18px !important;
    height: 18px !important;
    margin: 0 !important;
    padding: 0 !important;
}

#ppi-tours-app .ppi-startpage-extra-entry
.ppi-startpage-tour-password-choice span {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow-wrap: anywhere;
}
/* END PPI EXTRA LINK CHECKBOX LAYOUT FIX */

</style>

<style>
/* PPI COMPACT TOUR METADATA V2 */

#ppi-tour-list .ppi-tour-meta-compact {
    display: grid !important;
    grid-template-columns:
        minmax(0, 1.2fr) minmax(0, 1fr);
    column-gap: 12px !important;
    row-gap: 8px !important;
    align-items: center;
    width: 100%;
    max-width: 265px;
    margin-top: 4px !important;
    margin-bottom: 4px !important;
    line-height: 1.25;
    font-size: 11px;
}

#ppi-tour-list .ppi-tour-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    min-width: 0;
    white-space: nowrap;
}

#ppi-tour-list .ppi-tour-meta-item svg,
#ppi-tour-list .ppi-tour-meta-compact
.ppi-overview-visitor-count svg {
    width: 14px !important;
    height: 14px !important;
    flex: 0 0 14px;
}

#ppi-tour-list .ppi-tour-meta-item span {
    overflow: hidden;
    text-overflow: ellipsis;
}

#ppi-tour-list .ppi-tour-meta-compact
.ppi-overview-visitor-row {
    display: flex !important;
    align-items: center;
    min-height: 0 !important;
    min-width: 0;
    margin: 0 !important;
    padding: 0 !important;
}

#ppi-tour-list .ppi-tour-meta-compact
.ppi-overview-visitor-count {
    display: inline-flex !important;
    align-items: center;
    gap: 5px !important;
    min-height: 0 !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: inherit !important;
    white-space: nowrap;
}

#ppi-tour-list .ppi-tour-meta-compact
.ppi-overview-visitor-count span {
    overflow: hidden;
    text-overflow: ellipsis;
}

/* END PPI COMPACT TOUR METADATA V2 */
</style>


<style>
/* 0.4.62.136: template manager is a dedicated full-width editor tab. */
#ppi-tours-app .ppi-startpage-presets-panel{min-width:0;padding:12px 0 18px}
#ppi-tours-app .ppi-startpage-presets-panel[hidden],#ppi-tours-app .ppi-startpage-workspace[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-presets-panel .ppi-preset-central{max-width:100%;width:100%;box-sizing:border-box}
@media(max-width:800px){#ppi-tours-app .ppi-startpage-editor-tabs{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:520px){#ppi-tours-app .ppi-startpage-editor-tabs{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>

<style>
/* 0.4.62.137: selectable thumbnail gallery and shared live preview */
#ppi-tours-app .ppi-preset-tab-grid{display:grid;grid-template-columns:minmax(0, .9fr) minmax(0,1.1fr);gap:18px;align-items:start}
#ppi-tours-app .ppi-preset-central{padding:0;min-width:0}
#ppi-tours-app .ppi-preset-central>h3{margin:0 0 4px}
#ppi-tours-app .ppi-preset-card-hint{margin:0 0 5px;font-size:12px;color:var(--color-text-maxcontrast)}
#ppi-tours-app .ppi-preset-card-groups{display:grid;gap:14px}
#ppi-tours-app .ppi-preset-card-group{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#ppi-tours-app .ppi-preset-card-group-title{grid-column:1/-1;font-size:13px;font-weight:650;margin:3px 0 0}
#ppi-tours-app .ppi-preset-card{display:block;width:100%;text-align:left;min-width:0;cursor:pointer;border:1px solid var(--color-border);border-radius:11px;background:var(--color-main-background);color:var(--color-main-text);padding:6px;box-sizing:border-box;box-shadow:0 3px 9px rgba(0,0,0,.12);transition:box-shadow .15s ease,border-color .15s ease,transform .15s ease}
#ppi-tours-app .ppi-preset-card:hover{box-shadow:0 5px 13px rgba(0,0,0,.18);transform:translateY(-1px)}
#ppi-tours-app .ppi-preset-card[aria-pressed="true"]{border:2px solid var(--color-primary-element,#00679e);padding:5px;box-shadow:0 3px 10px rgba(0,0,0,.16)}
#ppi-tours-app .ppi-preset-card:focus-visible{outline:2px solid var(--color-primary-element,#00679e);outline-offset:2px}
#ppi-tours-app .ppi-preset-card-scene{display:flex;flex-direction:column;justify-content:flex-start;position:relative;overflow:hidden;aspect-ratio:1.7;border-radius:7px;background:var(--preset-bg);color:var(--preset-heading);isolation:isolate}
#ppi-tours-app .ppi-preset-card-hero{display:flex;flex-direction:column;justify-content:flex-end;gap:4px;min-height:55%;padding:10px 9px 7px;box-sizing:border-box;background:linear-gradient(180deg,transparent,rgba(0,0,0,.12)),var(--preset-image,none);background-position:center;background-size:cover;background-color:var(--preset-header)}
#ppi-tours-app .ppi-preset-card-scene[data-layout="gallery"] .ppi-preset-card-hero{min-height:33%;padding-top:6px}
#ppi-tours-app .ppi-preset-card-scene[data-layout="hero"] .ppi-preset-card-hero{min-height:67%}
#ppi-tours-app .ppi-preset-card-titleline{height:6px;width:75%;background:var(--preset-heading);border-radius:3px;opacity:.9;box-shadow:0 1px 3px #0003}
#ppi-tours-app .ppi-preset-card-subline{height:3px;width:53%;background:var(--preset-description);border-radius:3px;opacity:.8}
#ppi-tours-app .ppi-preset-card-tiles{display:grid;grid-template-columns:repeat(var(--preset-cols),minmax(0,1fr));gap:4px;padding:7px;flex:1;align-content:start}
#ppi-tours-app .ppi-preset-card-tile{height:27px;border-radius:3px;background:rgba(255,255,255,.72);border:1px solid #ffffff73;box-shadow:0 1px 3px #0002}
#ppi-tours-app .ppi-preset-card-scene[data-effect="glass"] .ppi-preset-card-tile{background:rgba(255,255,255,.38);backdrop-filter:blur(2px)}
#ppi-tours-app .ppi-preset-card-scene[data-effect="glossy"] .ppi-preset-card-tile{background:linear-gradient(140deg,#fffd,#fff6)}
#ppi-tours-app .ppi-preset-card-name{display:block;padding:7px 3px 3px;font-size:12px;font-weight:650;line-height:1.3;overflow-wrap:anywhere}
#ppi-tours-app .ppi-preset-card-type{display:block;font-size:10px;color:var(--color-text-maxcontrast);padding:0 3px 2px}
#ppi-tours-app .ppi-preset-select-fallback{position:absolute!important;width:1px!important;height:1px!important;overflow:hidden!important;clip-path:inset(50%)!important;white-space:nowrap!important}
#ppi-tours-app .ppi-preset-preview-slot{min-width:0}
#ppi-tours-app .ppi-preset-preview-slot .ppi-startpage-preview-column{position:sticky;top:12px}
#ppi-tours-app .ppi-preset-preview-slot .ppi-preset-preview-save{display:none!important}
@media(max-width:760px){#ppi-tours-app .ppi-preset-tab-grid{grid-template-columns:1fr}#ppi-tours-app .ppi-preset-preview-slot .ppi-startpage-preview-column{position:static}}
@media(max-width:450px){#ppi-tours-app .ppi-preset-card-group{grid-template-columns:repeat(2,minmax(0,1fr))}}

/* 0.4.62.139: start-page tour password policy */
#ppi-tours-app .ppi-startpage-tour-security{margin:18px 0;padding:14px 16px;border:1px solid var(--color-border);border-radius:12px}
#ppi-tours-app .ppi-startpage-tour-security legend{font-weight:650;padding:0 6px}
#ppi-tours-app .ppi-startpage-tour-security select{width:100%;max-width:580px;margin:8px 0 12px}
#ppi-tours-app .ppi-startpage-tour-security p{color:var(--color-text-maxcontrast)}
#ppi-tours-app .ppi-startpage-tour-password-choice{display:flex;align-items:center;gap:9px;padding:6px 0}
#ppi-tours-app .ppi-startpage-tour-password-choice input{flex:0 0 auto}

/* PPI STARTPAGE SHARE SPACING FIX 2026-11-24 */

/* Nur den Startseiten-Freigabe-Reiter verändern */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 0;
}

/* Überschrift mit Hilfebutton */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-share-help-top {
    margin: 0 0 12px;
}

/* Einleitung */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-private-note {
    margin: 0 0 16px;
    padding: 11px 13px;
}

/* Ablaufdatum und Passwort */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-field-row {
    margin: 0 0 16px !important;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-field-row > label {
    margin-bottom: 6px !important;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-inline {
    gap: 8px;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-helptext {
    margin-top: 5px;
}

/* Tour-Passwortregel */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-tour-security {
    margin: 2px 0 12px !important;
    padding: 11px 13px;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-tour-security p {
    margin: 4px 0 7px;
    line-height: 1.45;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-tour-security select {
    margin: 5px 0 8px;
}

/* Automatisch gespeicherte Tour-Auswahl */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] #ppi-start-page-tour-password-selection > p {
    margin: 4px 0 6px;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] #ppi-start-page-tour-password-notice {
    margin: 5px 0 0;
}

/* Sichtbarkeitsschalter */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-protected-visibility {
    margin: 2px 0 10px !important;
}

/* Freigabestatus */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] #ppi-start-page-share-status {
    margin: 2px 0 8px !important;
}

/* Deaktivieren und Link-Aktionen */
#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-actions {
    margin: 0 0 10px !important;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] label:has(#ppi-start-page-share-url) {
    margin: 0 0 8px;
    gap: 5px;
}

#ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-bg-toolbar:last-child {
    margin: 0;
}

/* Auf Smartphones etwas mehr Luft erhalten */
@media (max-width: 620px) {
    #ppi-tours-app .ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-startpage-share-field-row {
        margin-bottom: 14px !important;
    }
}






/* PPI START PANORAMA CARD PICKER CSS V1 2026-11-24 */
/* Same base button class as 'Panorama aus Tour entfernen'. Only icon, color,
   and its mirrored top-left position differ. */
#ppi-tours-app #ppi-tour-start-pick-mode{margin-left:8px;white-space:normal}
#ppi-tours-app #ppi-tour-start-pick-mode.ppi-tour-start-pick-active{
  border-color:#448f68!important;color:#246e43!important;
}
/* Background of the complete card around the thumbnail; no extra outline. */
/* PPI 0.4.64: Startpanorama mit weichem Tuerkisverlauf */
/* PPI 0.4.64: Weiche Startpanorama-Hervorhebung ohne Kontur */
/* PPI 0.4.64: Dezente Startpanorama-Hervorhebung */
#ppi-tours-app .ppi-tour-graph-card.ppi-tour-start-selected,
#ppi-tours-app .ppi-mobile-pano.ppi-tour-start-selected{
  background:#0075B9!important;
  color:#FFFFFF!important;

  box-shadow:0 5px 16px rgba(0,0,0,.18)!important;

  border:none!important;
  outline:none!important;
}

/* PPI STARTPANORAMA DARKMODE CONTRAST V2
   Dunkler Dateiname auf heller Startpanorama-Kachel.
   Gilt im hellen und dunklen Nextcloud-Theme.
   Normale Panorama-Kacheln bleiben unveraendert. */
#ppi-tours-app
.ppi-tour-graph-card.ppi-tour-start-selected
.ppi-tour-graph-name {
  color:#FFFFFF!important;
}

#ppi-tours-app .ppi-tour-graph-card .ppi-tour-card-delete.ppi-tour-start-check,
#ppi-tours-app .ppi-mobile-pano .ppi-tour-card-delete.ppi-tour-start-check{
  position:absolute!important;z-index:5!important;
  top:8px!important;left:8px!important;right:auto!important;
  transform:translate(-50%,-50%)!important;
  display:flex!important;align-items:center!important;justify-content:center!important;
  opacity:1!important;pointer-events:auto!important;
  color:#23814d!important;border-color:rgba(35,129,77,.45)!important;
}
#ppi-tours-app .ppi-tour-graph-card .ppi-tour-card-delete.ppi-tour-start-check:hover,
#ppi-tours-app .ppi-mobile-pano .ppi-tour-card-delete.ppi-tour-start-check:hover{
  background:#23814d!important;color:#fff!important;
}
#ppi-tours-app .ppi-start-check-glyph{
  display:block!important;width:19px!important;height:19px!important;
  min-width:19px!important;min-height:19px!important;
  flex:0 0 19px!important;position:static!important;transform:none!important;
}
/* Mobile image begins after the card's 10px padding. Keep the same corner placement. */
#ppi-tours-app .ppi-mobile-pano{position:relative}
#ppi-tours-app .ppi-mobile-pano .ppi-tour-card-delete.ppi-tour-start-check{
  top:18px!important;left:18px!important;right:auto!important;
}
@media (hover:none){
  #ppi-tours-app .ppi-tour-graph-card .ppi-tour-card-delete.ppi-tour-start-check,
  #ppi-tours-app .ppi-mobile-pano .ppi-tour-card-delete.ppi-tour-start-check{
    opacity:1!important;pointer-events:auto!important;
  }
}

/* PPI START PANORAMA DESIGN CSS V2 2026-11-24 */
/* During choosing, hide panorama deletion controls (but not the green ticks). */
#ppi-tours-app.ppi-tour-start-picking .ppi-tour-graph-card .ppi-tour-card-delete:not(.ppi-tour-start-check),
#ppi-tours-app.ppi-tour-start-picking .ppi-mobile-pano .ppi-mobile-pano-remove{
  opacity:0!important;
  visibility:hidden!important;
  pointer-events:none!important;
}

/* PPI STARTPANORAMA VERBINDUNGEN LOESCHEN AUSBLENDEN V3 2026-11-24 */
/* Only while choosing the start panorama: keep edge-delete controls hidden
   even when hover/focus handlers temporarily apply their active class.
   When selection ends or is cancelled, the normal controls return. */
#ppi-tours-app.ppi-tour-start-picking .ppi-tour-edge-delete,
#ppi-tours-app.ppi-tour-start-picking .ppi-mobile-link button[title="Verbindung entfernen"] {
  display:none!important;
  visibility:hidden!important;
  pointer-events:none!important;
}

/* PPI STARTPAGE EXTRA LINKS TOUR DESIGN V1 2026-11-24 */
#ppi-tours-app .ppi-startpage-extra-links{min-width:0}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-create{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(180px,100%),1fr));gap:10px;align-items:end;margin:14px 0}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-create label{display:flex;flex-direction:column;gap:5px;min-width:0}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-create input,
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-fields input,
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-link input{width:100%;max-width:none!important;min-width:0;box-sizing:border-box}
#ppi-tours-app .ppi-startpage-extra-links #ppi-startpage-extra-create{position:static!important;top:auto!important;align-self:end}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-list{margin-top:12px}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-link input{flex:1 1 250px;width:auto!important}
#ppi-tours-app .ppi-startpage-extra-links .ppi-extra-fields label{flex:1 1 160px}
#ppi-tours-app .ppi-startpage-extra-links .ppi-startpage-extra-actions{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:12px}
#ppi-tours-app .ppi-startpage-extra-links .ppi-startpage-extra-entry > small{display:block;margin-top:8px}
#ppi-tours-app .ppi-startpage-extra-links .ppi-startpage-extra-entry > small:empty,
#ppi-tours-app .ppi-startpage-extra-links #ppi-startpage-extra-status:empty{display:none}
@media (max-width:620px){
 #ppi-tours-app .ppi-startpage-extra-links .ppi-extra-link input{flex:1 1 100%;width:100%!important}
 #ppi-tours-app .ppi-startpage-extra-links .ppi-extra-fields label{flex:1 1 100%}
}


/* 0.4.64 global shared settings: visual overlay; no changes to tour hotspots. */
#ppi-tours-app #ppi-global-settings-open{width:43px;height:43px;flex:0 0 43px;display:grid;place-items:center;font-size:24px;padding:0;border-radius:10px;background:var(--color-main-background);color:var(--color-main-text);border:1px solid var(--color-border);cursor:pointer}
#ppi-tours-app #ppi-global-settings-open[hidden]{display:none!important}
#ppi-global-settings-backdrop[hidden]{display:none!important}
#ppi-global-settings-backdrop{position:fixed;inset:0;z-index:11000;display:flex;align-items:center;justify-content:center;background:rgba(4,13,24,.54);padding:20px;box-sizing:border-box;overflow-y:auto}
#ppi-global-settings-dialog{width:min(100%,720px);max-height:calc(100dvh - 40px);overflow-y:auto;box-sizing:border-box;background:var(--color-main-background,#fff);color:var(--color-main-text,#1c1c1c);border:1px solid var(--color-border,#ddd);border-radius:18px;padding:clamp(20px,3vw,30px);box-shadow:0 24px 75px rgba(0,0,0,.38),0 6px 22px rgba(0,0,0,.22)}
#ppi-global-settings-dialog .ppi-global-settings-header{display:flex;align-items:center;justify-content:space-between;gap:15px}
#ppi-global-settings-dialog h2{font-size:22px;margin:0}
#ppi-global-settings-close{font-size:22px;min-width:42px;min-height:42px;border-radius:9px}
#ppi-global-settings-dialog p{color:var(--color-text-maxcontrast,#777);margin:10px 0 20px}
#ppi-global-settings-dialog fieldset{border:1px solid var(--color-border,#ddd);border-radius:12px;margin:0 0 17px;padding:16px;display:grid;gap:13px;min-width:0}
#ppi-global-settings-dialog legend{font-weight:700;padding:0 5px}
#ppi-global-settings-dialog fieldset label{display:flex;align-items:flex-start;gap:10px;cursor:pointer;line-height:1.4}
#ppi-global-settings-dialog input[type=radio]{margin-top:4px;flex:0 0 auto}
#ppi-global-settings-dialog small{color:var(--color-text-maxcontrast,#777);line-height:1.5}
#ppi-global-sort{display:block;width:100%;margin:9px 0 20px;min-height:40px}
#ppi-global-settings-dialog .ppi-global-settings-footer{display:flex;justify-content:flex-end;align-items:center;gap:12px;flex-wrap:wrap}
#ppi-global-settings-status{margin-right:auto;font-size:13px}
#ppi-tours-app.ppi-global-compact #ppi-tour-list,#ppi-tours-app.ppi-global-compact #ppi-start-pages-list{grid-template-columns:repeat(auto-fill,minmax(min(100%,230px),1fr))!important;gap:12px!important}
#ppi-tours-app.ppi-global-compact #ppi-tour-list>.ppi-overview-tile,#ppi-tours-app.ppi-global-compact #ppi-start-pages-list>.ppi-overview-tile{grid-column:auto!important}
#ppi-tours-app.ppi-global-compact .ppi-overview-thumb,#ppi-tours-app.ppi-global-compact .ppi-overview-placeholder{height:130px!important}
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list .ppi-startpage-overview-cover{min-height:130px!important;max-height:170px!important}
@media(max-width:550px){#ppi-global-settings-backdrop{padding:10px}#ppi-global-settings-dialog{max-height:calc(100dvh - 20px);border-radius:14px}}


/* ppi-global-settings-layout-v4: dialog-only visual refinements. No behavioral changes. */
#ppi-global-settings-backdrop{padding:14px;overscroll-behavior:contain}
#ppi-global-settings-dialog{width:min(100%,680px);max-height:calc(100dvh - 28px);padding:0;display:flex;flex-direction:column;overflow:hidden;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.3),0 4px 16px rgba(0,0,0,.18)}
#ppi-global-settings-dialog>.ppi-global-settings-header{flex:0 0 auto;padding:19px 24px 6px}
#ppi-global-settings-dialog>.ppi-global-settings-header h2{font-size:21px;line-height:1.25}
#ppi-global-settings-dialog>.ppi-global-settings-header+#ppi-global-settings-dialog p{margin:0}
#ppi-global-settings-dialog>.ppi-global-settings-header~p{flex:0 0 auto;margin:0;padding:0 24px 12px;font-size:13px;line-height:1.45}
#ppi-global-settings-dialog fieldset{margin:0 24px 14px;padding:11px 14px 12px;gap:7px;display:grid;min-width:0;flex-shrink:1}
#ppi-global-settings-dialog fieldset legend{font-size:14px;padding:0 5px}
#ppi-global-settings-dialog .ppi-global-social-fields{gap:2px}
#ppi-global-settings-dialog .ppi-global-social-fields>small{display:block;margin:0 0 4px;line-height:1.35;font-size:12px}
#ppi-global-settings-dialog .ppi-global-social-fields>label{display:flex;align-items:center;min-height:28px;margin:0;padding:2px 0;box-sizing:border-box;gap:8px;font-size:13px;line-height:1.35}
#ppi-global-settings-dialog .ppi-global-social-fields>label input{margin:0;flex-shrink:0}
#ppi-global-settings-dialog .ppi-social-recommended{display:inline-block;margin-inline-start:4px;padding:1px 5px;border-radius:4px;background:var(--color-background-hover,#eee);font-size:11px}
#ppi-global-settings-dialog .ppi-global-layout-fields{padding:9px 12px 11px}
#ppi-global-settings-dialog .ppi-global-layout-choices{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#ppi-global-settings-dialog .ppi-global-layout-choice{position:relative;display:block;cursor:pointer;margin:0;min-width:0}
#ppi-global-settings-dialog .ppi-global-layout-choice>input{position:absolute;left:10px;top:10px;z-index:1;margin:0;width:16px;height:16px;accent-color:var(--color-primary,#0075b9)}
#ppi-global-settings-dialog .ppi-global-layout-card{display:flex;align-items:center;gap:12px;min-height:75px;padding:12px 12px 12px 34px;border:1px solid var(--color-border,#d6dce1);border-radius:10px;box-sizing:border-box;transition:border-color .15s,background-color .15s;min-width:0}
#ppi-global-settings-dialog .ppi-global-layout-choice>input:checked+.ppi-global-layout-card{border:2px solid var(--color-primary,#0075b9);padding:11px 11px 11px 33px;background:var(--color-primary-element-light,rgba(0,117,185,.06))}
#ppi-global-settings-dialog .ppi-global-layout-choice>input:focus-visible+.ppi-global-layout-card{outline:2px solid var(--color-primary,#0075b9);outline-offset:2px}
#ppi-global-settings-dialog .ppi-global-layout-preview{width:61px;height:44px;flex-shrink:0;display:grid;align-content:center;gap:4px;padding:5px;border:1px solid var(--color-border,#cbd4db);border-radius:6px;box-sizing:border-box;background:var(--color-main-background,#fff)}
#ppi-global-settings-dialog .ppi-global-layout-preview i{display:block;height:13px;border-radius:3px;background:var(--color-primary-element,#80b4d4);opacity:.7}
#ppi-global-settings-dialog .ppi-global-preview-adaptive{grid-template-columns:1.15fr .85fr;grid-template-rows:repeat(2,13px)}
#ppi-global-settings-dialog .ppi-global-preview-adaptive i:first-child{grid-row:span 2;height:30px}
#ppi-global-settings-dialog .ppi-global-preview-adaptive i:nth-child(2),#ppi-global-settings-dialog .ppi-global-preview-adaptive i:nth-child(3){height:13px}
#ppi-global-settings-dialog .ppi-global-preview-compact{grid-template-columns:repeat(2,1fr);grid-template-rows:repeat(2,13px)}
#ppi-global-settings-dialog .ppi-global-layout-label{display:flex;flex-direction:column;gap:3px;min-width:0;font-size:13px}
#ppi-global-settings-dialog .ppi-global-layout-label strong{font-size:13px}
#ppi-global-settings-dialog .ppi-global-layout-label small{font-size:11px;line-height:1.25}
#ppi-global-settings-dialog>label[for=ppi-global-sort]{font-size:14px;margin:0 24px 4px}
#ppi-global-settings-dialog #ppi-global-sort{width:calc(100% - 48px);margin:0 24px 13px;min-height:38px;font-size:13px}
#ppi-global-settings-dialog .ppi-global-settings-footer{padding:12px 24px 16px;border-top:1px solid var(--color-border,#ddd);flex:0 0 auto}
#ppi-global-settings-dialog #ppi-global-settings-save{min-height:38px}
@media(max-width:550px){#ppi-global-settings-backdrop{padding:8px}#ppi-global-settings-dialog{max-height:calc(100dvh - 16px);border-radius:13px}#ppi-global-settings-dialog>.ppi-global-settings-header{padding:15px 15px 7px}#ppi-global-settings-dialog>.ppi-global-settings-header~p{padding:0 15px 12px}#ppi-global-settings-dialog fieldset{margin:0 15px 12px}#ppi-global-settings-dialog .ppi-global-layout-choices{grid-template-columns:1fr}#ppi-global-settings-dialog .ppi-global-layout-card{min-height:55px}#ppi-global-settings-dialog>label[for=ppi-global-sort]{margin:0 15px 4px}#ppi-global-settings-dialog #ppi-global-sort{width:calc(100% - 30px);margin:0 15px 12px}#ppi-global-settings-dialog .ppi-global-settings-footer{padding:10px 15px 12px}}
@media(max-height:690px){#ppi-global-settings-dialog{overflow-y:auto;display:block}#ppi-global-settings-dialog .ppi-global-settings-footer{position:sticky;bottom:0;background:var(--color-main-background,#fff)}}


/* ppi-compact-actions-v5: original text actions in Adaptiv, 2+More in Kompakt. */
#ppi-tours-app .ppi-compact-more{display:contents}
#ppi-tours-app .ppi-compact-more-trigger{display:none}
#ppi-tours-app .ppi-compact-more-panel{display:contents}
#ppi-tours-app.ppi-global-compact .ppi-overview-tile{position:relative;overflow:visible!important}
#ppi-tours-app.ppi-global-compact .ppi-overview-tile.ppi-compact-menu-visible{z-index:60}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions{display:flex!important;flex-wrap:nowrap!important;align-items:center;gap:6px!important;min-width:0}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions>button{flex:1 1 0;min-width:0;white-space:nowrap;padding:8px 7px!important;font-size:12px!important;line-height:1.3}
#ppi-tours-app.ppi-global-compact .ppi-compact-more{display:block;position:relative;flex:0 0 auto}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger{display:inline-flex;align-items:center;justify-content:center;gap:3px;border-radius:8px;min-height:34px;padding:7px 9px;font-size:12px;white-space:nowrap;background:var(--color-background-dark,#e8eff4);color:var(--color-main-text,#111);border:1px solid var(--color-border,#d1dbe1);cursor:pointer}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger:hover,#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger:focus-visible{background:var(--color-background-hover,#dce8f1);outline-offset:2px}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-panel{display:none;position:absolute;top:calc(100% + 6px);right:0;width:max-content;min-width:205px;max-width:min(300px,85vw);z-index:100;box-sizing:border-box;padding:6px;background:var(--color-main-background,#fff);border:1px solid var(--color-border,#dce2e5);border-radius:10px;box-shadow:0 12px 30px rgba(0,0,0,.20),0 3px 8px rgba(0,0,0,.12)}
#ppi-tours-app.ppi-global-compact .ppi-compact-more.ppi-compact-more-open .ppi-compact-more-panel{display:flex;flex-direction:column;gap:2px}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-panel>button{display:block!important;width:100%;margin:0!important;padding:10px 12px!important;text-align:left!important;white-space:normal;line-height:1.25;font-size:13px;background:transparent!important;color:var(--color-main-text,#171717)!important;border:0!important;border-radius:6px!important;cursor:pointer}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-panel>button:hover,#ppi-tours-app.ppi-global-compact .ppi-compact-more-panel>button:focus-visible{background:var(--color-background-hover,#e8eef2)!important}
@media(max-width:370px){#ppi-tours-app.ppi-global-compact .ppi-overview-actions>button{font-size:11px!important;padding:7px 4px!important}#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger{padding:7px 6px;font-size:11px}}


/* ppi-unified-overview-grid-v6: same responsive grid in both overview tabs.
   Only overview presentation; action handlers, settings and DB stay unchanged. */
/* Adaptive: both lists use the same available-width calculation, without
   legacy tour featured-card and startpage 3-item spanning overrides. */
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-single,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-double,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi {
  display:grid!important;
  grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr))!important;
  gap:16px!important;
  align-items:stretch;
}
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list > .ppi-overview-tile,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list > .ppi-overview-tile,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:first-child:nth-last-child(3) {
  grid-column:auto!important;
  width:auto!important;
  max-width:none;
}
/* Compact: fixed minimum card width, shared by both tabs.
   Auto-fill keeps column widths consistent even when one tab has fewer items. */
#ppi-tours-app.ppi-global-compact #ppi-tour-list,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list.ppi-startpages-single,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list.ppi-startpages-double,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list.ppi-startpages-multi {
  display:grid!important;
  grid-template-columns:repeat(auto-fill,minmax(min(100%,220px),1fr))!important;
  gap:12px!important;
  align-items:stretch;
}
#ppi-tours-app.ppi-global-compact #ppi-tour-list > .ppi-overview-tile,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list > .ppi-overview-tile,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:first-child:nth-last-child(3) {
  grid-column:auto!important;
  width:auto!important;
}
/* The v5 popup requires card overflow visible. Round the actual preview
   surface as well, so the upper corners still look rounded in compact mode. */
#ppi-tours-app #ppi-tour-list > .ppi-overview-tile,
#ppi-tours-app #ppi-start-pages-list > .ppi-overview-tile {
  border-radius:13px!important;
}
#ppi-tours-app .ppi-overview-tile > .ppi-overview-thumb,
#ppi-tours-app .ppi-overview-tile > .ppi-overview-placeholder,
#ppi-tours-app #ppi-start-pages-list .ppi-startpage-overview-cover {
  border-radius:12px 12px 0 0!important;
}
#ppi-tours-app #ppi-start-pages-list .ppi-startpage-overview-cover {
  overflow:hidden;
}
/* Compact actions: two readable buttons and icon-size 'more'. The button's
   existing accessible label/title and click handlers remain untouched. */
#ppi-tours-app.ppi-global-compact .ppi-overview-actions {
  display:flex!important;
  flex-wrap:nowrap!important;
  align-items:center!important;
  gap:6px!important;
  min-width:0;
}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions > button {
  flex:1 1 0!important;
  width:0;
  min-width:0!important;
  min-height:36px;
  padding:7px 5px!important;
  font-size:11.5px!important;
  font-weight:600;
  line-height:1.2!important;
  white-space:nowrap;
  border-radius:8px!important;
  overflow:hidden;
  text-overflow:ellipsis;
}
#ppi-tours-app.ppi-global-compact .ppi-compact-more {
  flex:0 0 36px!important;
  min-width:36px;
}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger {
  display:flex!important;
  align-items:center;
  justify-content:center;
  box-sizing:border-box;
  width:36px;
  min-width:36px;
  height:36px;
  min-height:36px;
  padding:0!important;
  border-radius:8px!important;
  font-size:0!important; /* visually hide 'Mehr', retain accessible label */
  line-height:1!important;
}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger::before {
  content:'⋯';
  display:block;
  font-size:23px;
  font-weight:700;
  line-height:1;
  transform:translateY(-2px);
}
@media(max-width:460px) {
  #ppi-tours-app.ppi-global-compact .ppi-overview-actions > button {
    font-size:11px!important;
  }
}



/* ppi-adaptive-featured-v7: restore original asymmetric overview logic.
   Intentionally overrides only the grid rules from v6. */
/* Original adaptive pattern: one large item with 1 tour, two evenly sized
   items with 2, and a featured first card spanning the row for 3+ items. */
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-single,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-double,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi {
  display:grid!important;
  grid-template-columns:repeat(2,minmax(0,1fr))!important;
  gap:16px!important;
  align-items:stretch!important;
}
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-single,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-single {
  grid-template-columns:minmax(0,1fr)!important;
}
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:first-child,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:first-child {
  grid-column:1/-1!important;
}
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-single .ppi-overview-thumb,
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-single .ppi-overview-placeholder,
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:first-child .ppi-overview-thumb,
#ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:first-child .ppi-overview-placeholder,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-single .ppi-startpage-overview-cover,
#ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:first-child .ppi-startpage-overview-cover {
  height:clamp(190px,28vw,300px)!important;
  min-height:0!important;
}
/* v6 must continue to control compact cards; this branch only evens out
   the action bar and ensures button text stays visible on narrow cards. */
#ppi-tours-app.ppi-global-compact .ppi-overview-actions {
  display:flex!important;
  flex-wrap:nowrap!important;
  gap:6px!important;
  align-items:center!important;
  width:100%;
}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions > button {
  flex:1 1 0!important;
  width:auto!important;
  min-width:0!important;
  box-sizing:border-box!important;
  padding:7px 3px!important;
  font-size:clamp(10px,0.85vw,12px)!important;
  letter-spacing:-.15px;
  white-space:nowrap!important;
  overflow:hidden!important;
  text-overflow:ellipsis;
}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions > .ppi-compact-more {
  flex:0 0 38px!important;
  width:38px!important;
  min-width:38px!important;
}
#ppi-tours-app.ppi-global-compact .ppi-compact-more-trigger {
  width:38px!important;
  min-width:38px!important;
  height:36px!important;
  font-size:0!important;
  padding:0!important;
}
/* Small viewports: do not create tiny 2-column adaptive cards. */
@media(max-width:700px){
  #ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list,
  #ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-single,
  #ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-double,
  #ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list.ppi-startpages-multi {
    grid-template-columns:minmax(0,1fr)!important;
  }
  #ppi-tours-app:not(.ppi-global-compact) #ppi-tour-list > .ppi-overview-tile,
  #ppi-tours-app:not(.ppi-global-compact) #ppi-start-pages-list > .ppi-overview-tile {
    grid-column:auto!important;
  }
}



/* ppi-actions-bottom-v8: consistent button docks and small-adaptive menus.
   The original buttons and their listeners remain inside the existing More panel.
   Large featured adaptive card keeps all buttons visible. */
/* Make cards fill their grid row so the action dock is always at the bottom.
   Use overflow visible to avoid clipping a dropdown; round media separately. */
#ppi-tours-app #ppi-tour-list > .ppi-overview-tile,
#ppi-tours-app #ppi-start-pages-list > .ppi-overview-tile {
  display:flex!important;
  flex-direction:column!important;
  min-width:0!important;
  border-radius:13px!important;
}
#ppi-tours-app #ppi-tour-list > .ppi-overview-tile > .ppi-overview-body,
#ppi-tours-app #ppi-start-pages-list > .ppi-overview-tile > .ppi-overview-body {
  display:flex!important;
  flex-direction:column!important;
  flex:1 1 auto!important;
  min-width:0!important;
}
#ppi-tours-app #ppi-tour-list .ppi-overview-body > .ppi-overview-actions,
#ppi-tours-app #ppi-start-pages-list .ppi-overview-body > .ppi-overview-actions {
  margin-top:auto!important;
}
#ppi-tours-app #ppi-tour-list .ppi-overview-thumb,
#ppi-tours-app #ppi-tour-list .ppi-overview-placeholder,
#ppi-tours-app #ppi-start-pages-list .ppi-startpage-overview-cover {
  border-radius:12px 12px 0 0!important;
  flex-shrink:0!important;
}
/* Small adaptive cards are identified by the pre-existing overview classes.
   Two cards: both small. Three+ cards: first is the featured large card. */
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) { position:relative!important;overflow:visible!important; }
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
).ppi-compact-menu-visible { z-index:60!important; }
/* For smaller adaptive cards, present the same two buttons + ellipsis as compact. */
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-overview-actions {
  display:flex!important;flex-wrap:nowrap!important;align-items:center!important;
  width:100%!important;gap:7px!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-overview-actions > button {
  flex:1 1 0!important;width:0!important;min-width:0!important;
  box-sizing:border-box!important;min-height:36px!important;
  padding:7px 6px!important;font-size:clamp(11px,1vw,12px)!important;
  line-height:1.2!important;white-space:nowrap!important;
  overflow:hidden!important;text-overflow:ellipsis!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more {
  display:block!important;position:relative!important;flex:0 0 38px!important;
  width:38px!important;min-width:38px!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more-trigger {
  display:flex!important;align-items:center!important;justify-content:center!important;
  width:38px!important;min-width:38px!important;height:36px!important;
  min-height:36px!important;box-sizing:border-box!important;border-radius:8px!important;
  padding:0!important;font-size:0!important;line-height:1!important;
  background:var(--color-background-dark,#e8eff4)!important;
  border:1px solid var(--color-border,#d1dbe1)!important;
  color:var(--color-main-text,#111)!important;cursor:pointer;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more-trigger::before {
  content:'⋯';font-size:23px;font-weight:700;line-height:1;transform:translateY(-2px);
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more-panel {
  display:none!important;position:absolute!important;top:calc(100% + 6px)!important;right:0!important;
  width:max-content!important;min-width:205px!important;max-width:min(300px,85vw)!important;
  z-index:100!important;box-sizing:border-box!important;padding:6px!important;
  background:var(--color-main-background,#fff)!important;
  border:1px solid var(--color-border,#dce2e5)!important;border-radius:10px!important;
  box-shadow:0 12px 30px #0003,0 3px 8px #0002!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more.ppi-compact-more-open .ppi-compact-more-panel {
  display:flex!important;flex-direction:column!important;gap:2px!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more-panel > button {
  display:block!important;width:100%!important;margin:0!important;padding:10px 12px!important;
  text-align:left!important;white-space:normal!important;line-height:1.25!important;
  font-size:13px!important;color:var(--color-main-text,#171717)!important;
  background:transparent!important;border:0!important;border-radius:6px!important;
}
#ppi-tours-app:not(.ppi-global-compact) :is(
 #ppi-tour-list.ppi-tours-double > .ppi-overview-tile,
 #ppi-tour-list.ppi-tours-featured > .ppi-overview-tile:not(:first-child),
 #ppi-start-pages-list.ppi-startpages-double > .ppi-overview-tile,
 #ppi-start-pages-list.ppi-startpages-multi > .ppi-overview-tile:not(:first-child)
) .ppi-compact-more-panel > button:hover {
  background:var(--color-background-hover,#e8eef2)!important;
}
/* Compact cards use equal height per grid row and retain their pop-up menu. */
#ppi-tours-app.ppi-global-compact #ppi-tour-list > .ppi-overview-tile,
#ppi-tours-app.ppi-global-compact #ppi-start-pages-list > .ppi-overview-tile {
  overflow:visible!important;
}
#ppi-tours-app.ppi-global-compact .ppi-overview-actions > button {
  flex:1 1 0!important;min-width:0!important;box-sizing:border-box!important;
  min-height:36px!important;font-size:clamp(11px,0.9vw,12px)!important;
  padding:7px 5px!important;
}
/* Ensure the last open popup rises above adjacent cards, without affecting order. */
#ppi-tours-app .ppi-overview-tile.ppi-compact-menu-visible {position:relative;z-index:60!important}



/* ppi-card-hover-v9: unified, restrained shadows for Touren + Startseiten
   in both adaptive and compact layout. Keep popover menus visible. */
#ppi-tours-app :is(#ppi-tour-list,#ppi-start-pages-list) > .ppi-overview-tile {
  border-radius:13px!important;
  box-shadow:0 3px 12px rgba(0,0,0,.13),0 1px 3px rgba(0,0,0,.055)!important;
  transition:box-shadow .21s ease,transform .21s ease,border-color .21s ease!important;
  transform:translateY(0);
  will-change:auto;
}
@media (hover:hover) and (pointer:fine) {
  #ppi-tours-app :is(#ppi-tour-list,#ppi-start-pages-list) > .ppi-overview-tile:hover {
    transform:translateY(-3px)!important;
    box-shadow:0 13px 28px rgba(0,0,0,.18),0 4px 10px rgba(0,0,0,.08)!important;
    border-color:var(--color-border-maxcontrast,var(--color-border))!important;
    position:relative;
    z-index:3;
  }
}
/* Open menus take precedence over neighboring hovered cards. */
#ppi-tours-app :is(#ppi-tour-list,#ppi-start-pages-list) > .ppi-overview-tile.ppi-compact-menu-visible {
  position:relative;
  z-index:60!important;
}
@media (prefers-reduced-motion:reduce) {
  #ppi-tours-app :is(#ppi-tour-list,#ppi-start-pages-list) > .ppi-overview-tile {
    transition:none!important;
  }
  #ppi-tours-app :is(#ppi-tour-list,#ppi-start-pages-list) > .ppi-overview-tile:hover {
    transform:none!important;
  }
}


/* PPI MOBILE STARTPAGE V10 — keep existing preset designs and desktop layout unchanged. */
#ppi-tours-app .ppi-mobile-columns-setting{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:9px;margin-top:13px;padding-top:12px;border-top:1px solid var(--color-border)}
#ppi-tours-app .ppi-mobile-setting-label{font-size:13px;font-weight:650}
#ppi-tours-app .ppi-mobile-choices,#ppi-tours-app .ppi-preview-device-choices{display:inline-flex;gap:4px;flex-wrap:nowrap;padding:3px;background:var(--color-background-dark,var(--color-background-hover));border-radius:9px;border:1px solid var(--color-border)}
#ppi-tours-app .ppi-mobile-choices button,#ppi-tours-app .ppi-preview-device-choices button{border:0!important;min-height:33px;padding:5px 11px!important;border-radius:7px;background:transparent!important;color:var(--color-main-text)!important;font-size:12px;font-weight:650;box-shadow:none!important}
#ppi-tours-app .ppi-mobile-choices button[aria-pressed="true"],#ppi-tours-app .ppi-preview-device-choices button[aria-pressed="true"]{background:var(--color-primary-element,#0874a4)!important;color:var(--color-primary-element-text,#fff)!important}
#ppi-tours-app .ppi-startpage-preview-heading{flex-wrap:wrap}
#ppi-tours-app .ppi-preview-device-choices{margin-left:auto}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"]{width:min(100%,390px)!important;max-width:390px!important;margin-inline:auto!important;min-width:0!important;box-sizing:border-box!important;padding:14px 10px 22px!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-grid-container{container-type:inline-size!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-grid[data-cols]{--ppi-mosaic-columns:var(--ppi-mobile-columns,1)!important;grid-template-columns:repeat(var(--ppi-mobile-columns,1),minmax(0,1fr))!important;grid-auto-rows:auto!important;gap:9px!important;grid-auto-flow:row!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-grid[data-cols]>.ppi-startpage-preview-tile{grid-column:span 1!important;grid-row:span 1!important;aspect-ratio:auto!important;width:100%!important;height:auto!important;min-height:0!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-tile .ppi-startpage-tile-media{aspect-ratio:16/9!important;height:auto!important;max-height:none!important;flex:0 0 auto!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy{height:auto!important;min-height:65px!important;max-height:none!important;flex:1 1 auto!important;padding:7px!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong{font-size:12px!important;line-height:1.3!important;display:-webkit-box!important;-webkit-box-orient:vertical!important;-webkit-line-clamp:2!important;overflow:hidden!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy small{font-size:10px!important;line-height:1.3!important;-webkit-line-clamp:2!important}
@media(max-width:480px){#ppi-tours-app .ppi-preview-device-choices{margin-left:0}#ppi-tours-app .ppi-mobile-columns-setting{align-items:flex-start}}

/* PPI MOBILE STARTPAGE V12 — 3-column editor preview */
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-grid[style*="--ppi-mobile-columns: 3"],
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"] .ppi-startpage-preview-grid[data-cols]{min-width:0}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: 3"] .ppi-startpage-preview-grid[data-cols]{
  --ppi-mosaic-columns:3!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;
  grid-auto-rows:auto!important;gap:7px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: 3"] .ppi-startpage-preview-tile{
  grid-column:span 1!important;grid-row:span 1!important;height:auto!important;aspect-ratio:auto!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: 3"] .ppi-startpage-tile-copy{padding:5px!important;min-height:0!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: 3"] .ppi-startpage-tile-copy strong{font-size:10px!important;line-height:1.25!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: 3"] .ppi-startpage-tile-copy small{display:none!important}

/* PPI MOBILE AUTO MOSAIC V17 - live preview reflects saved mobile choice. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols]>.ppi-startpage-preview-tile{
  grid-column:span 1!important;grid-row:span 1!important;aspect-ratio:auto!important;
  height:100%!important;min-height:0!important;max-height:none!important;
  display:flex!important;flex-direction:column!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols]>.ppi-startpage-preview-tile:first-child:nth-last-child(n+3){
  grid-column:span 2!important;grid-row:span 2!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-media{
  flex:0 0 auto!important;height:auto!important;min-height:0!important;aspect-ratio:16/9!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy{
  height:auto!important;min-height:0!important;max-height:none!important;flex:1 1 auto!important;
  padding:4px!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong{
  font-size:9px!important;line-height:1.2!important;-webkit-line-clamp:2!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy small{display:none!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols]>.ppi-startpage-preview-tile:first-child:nth-last-child(n+3) .ppi-startpage-tile-copy strong{font-size:11px!important}


/* PPI MOBILE MOSAIC REAL GRID V18 - editor mobile AUTO uses same 3x3 lattice. */
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols] {
 display:grid!important;--ppi-mosaic-columns:3!important;
 grid-template-columns:repeat(3,minmax(0,1fr))!important;
 grid-template-rows:none!important;
 grid-auto-rows:clamp(77px,24cqw,115px)!important;
 grid-auto-flow:row dense!important;gap:7px!important;
 align-items:stretch!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols] > .ppi-startpage-preview-tile:nth-child(n) {
 grid-column:span 1!important;grid-row:span 1!important;
 display:flex!important;flex-direction:column!important;
 width:100%!important;min-width:0!important;max-width:none!important;
 height:100%!important;min-height:0!important;max-height:none!important;
 aspect-ratio:auto!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-grid[data-cols] > .ppi-startpage-preview-tile:first-child:nth-last-child(n+3) {
 grid-column:span 2!important;grid-row:span 2!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-media {
 flex:0 0 auto!important;aspect-ratio:16/9!important;height:auto!important;min-height:0!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile:first-child:nth-last-child(n+3) .ppi-startpage-tile-media {
 flex:1 1 auto!important;aspect-ratio:auto!important;height:auto!important;min-height:0!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile .ppi-startpage-tile-copy {
 flex:1 1 auto!important;height:auto!important;min-height:0!important;max-height:none!important;
 padding:4px!important;overflow:hidden!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile:first-child:nth-last-child(n+3) .ppi-startpage-tile-copy {flex:0 0 auto!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-tile-copy strong {font-size:9px!important;line-height:1.2!important;display:-webkit-box!important;-webkit-line-clamp:2!important;-webkit-box-orient:vertical!important;overflow:hidden!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-preview-tile:first-child:nth-last-child(n+3) .ppi-startpage-tile-copy strong {font-size:11px!important}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"][style*="--ppi-mobile-columns: auto"] .ppi-startpage-tile-copy small {display:none!important}


/* PPI MOBILE PORTRAIT PRESETS V19 – visual only; no persistence, API or public view change. */
#ppi-tours-app .ppi-mobile-columns-setting {
  display:flex!important; flex-direction:column!important; align-items:stretch!important;
  justify-content:flex-start!important; gap:9px!important;
}
#ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-setting-label {
  display:block!important; font-size:13px!important; font-weight:650!important;
}
#ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices {
  display:grid!important; grid-template-columns:repeat(4,minmax(0,1fr))!important;
  align-items:stretch!important; gap:7px!important; padding:0!important;
  background:transparent!important; border:0!important; border-radius:0!important;
  width:100%!important; min-width:0!important;
}
#ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices > .ppi-mobile-layout-preset {
  display:flex!important; flex-direction:column!important; align-items:center!important;
  justify-content:center!important; gap:7px!important; min-width:0!important;
  min-height:107px!important; padding:9px 3px 8px!important;
  border:2px solid var(--color-border,#dce1e6)!important;
  border-radius:10px!important; background:var(--color-main-background,#fff)!important;
  color:var(--color-main-text,#222)!important; box-shadow:none!important;
  cursor:pointer!important; transition:border-color .15s ease,background-color .15s ease!important;
}
#ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices > .ppi-mobile-layout-preset[aria-pressed="true"] {
  border-color:var(--color-primary-element,#0874a4)!important;
  background:var(--color-primary-element-light,var(--color-main-background,#fff))!important;
  color:var(--color-main-text,#222)!important;
  box-shadow:0 0 0 1px var(--color-primary-element,#0874a4)!important;
}
#ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices > .ppi-mobile-layout-preset:focus-visible {
  outline:3px solid var(--color-primary-element,#0874a4)!important; outline-offset:2px!important;
}
#ppi-tours-app .ppi-mobile-layout-preset > span:last-child {
  font-size:11px!important; font-weight:650!important; line-height:1.2!important;
  white-space:nowrap!important; text-align:center!important;
}
#ppi-tours-app .ppi-mobile-layout-mini {
  box-sizing:border-box!important; width:39px!important; height:58px!important;
  background:linear-gradient(145deg,#173b51,#244e68)!important;
  border:3px solid #244357!important; border-radius:8px!important;
  padding:6px 4px 5px!important; display:grid!important; gap:2px!important;
  align-items:stretch!important; justify-items:stretch!important;
  grid-auto-rows:minmax(0,1fr)!important; grid-auto-flow:row!important;
  flex:0 0 auto!important; overflow:hidden!important;
}
#ppi-tours-app .ppi-mobile-layout-mini i {
  display:block!important; min-width:0!important; min-height:0!important;
  border-radius:2px!important; background:#98bfd7!important; opacity:1!important;
}
#ppi-tours-app .ppi-mobile-layout-mini-auto {
  grid-template-columns:repeat(3,minmax(0,1fr))!important;
  grid-template-rows:repeat(3,minmax(0,1fr))!important;
}
#ppi-tours-app .ppi-mobile-layout-mini-auto i:first-child {
  grid-column:span 2!important;grid-row:span 2!important;
}
#ppi-tours-app .ppi-mobile-layout-mini-1 {grid-template-columns:1fr!important;grid-template-rows:repeat(3,minmax(0,1fr))!important;}
#ppi-tours-app .ppi-mobile-layout-mini-2 {grid-template-columns:repeat(2,minmax(0,1fr))!important;grid-template-rows:repeat(3,minmax(0,1fr))!important;}
#ppi-tours-app .ppi-mobile-layout-mini-3 {grid-template-columns:repeat(3,minmax(0,1fr))!important;grid-template-rows:repeat(3,minmax(0,1fr))!important;}
@media (max-width:380px) {
 #ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices {gap:4px!important;}
 #ppi-tours-app .ppi-mobile-columns-setting .ppi-mobile-choices>.ppi-mobile-layout-preset {padding-inline:1px!important;}
 #ppi-tours-app .ppi-mobile-layout-preset>span:last-child {font-size:10px!important;}
}



/* PPI DESKTOP FIXED GRID PREVIEW SWITCH V20 – desktop preview ONLY. */
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="3"] {
 display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;
 grid-auto-rows:auto!important;grid-auto-flow:row!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="4"] {
 display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;
 grid-auto-rows:auto!important;grid-auto-flow:row!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="3"] > .ppi-startpage-preview-tile:nth-child(n),
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="4"] > .ppi-startpage-preview-tile:nth-child(n) {
 grid-column:auto!important;grid-row:auto!important;
 width:100%!important;min-width:0!important;max-width:none!important;
 height:auto!important;min-height:0!important;max-height:none!important;
 aspect-ratio:auto!important;
}
/* Previews can be narrower than actual desktops; keep four columns visible. */
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="4"] > .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong {
 overflow-wrap:anywhere!important;
}



/* PPI DESKTOP RESPONSIVE MOSAIC V21
 * Live preview: scaled representation of responsive desktop grid.
 * The editor's preview is narrow compared to a real desktop, therefore
 * 3 tracks from 300px preview, 4 from 415px, 5 from 560px.
 * Same item thresholds and maximum featured size (2x2). */
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid-container {
 container-type:inline-size!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] {
 --ppi-v21-cols:2;--ppi-v21-gap:7px;
 display:grid!important;width:100%!important;
 gap:var(--ppi-v21-gap)!important;
 grid-template-columns:repeat(var(--ppi-v21-cols),minmax(0,1fr))!important;
 grid-auto-rows:calc((100cqw - (var(--ppi-v21-cols) - 1)*var(--ppi-v21-gap))/var(--ppi-v21-cols))!important;
 grid-auto-flow:row dense!important;align-items:stretch!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(n)) > .ppi-startpage-preview-tile:nth-child(n):nth-child(n) {
 grid-column:span 1!important;grid-row:span 1!important;
 width:100%!important;min-width:0!important;max-width:none!important;
 height:100%!important;min-height:0!important;max-height:none!important;
 aspect-ratio:auto!important;overflow:hidden!important;display:flex!important;flex-direction:column!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] > .ppi-startpage-preview-tile .ppi-startpage-tile-media {
 flex:1 1 auto!important;min-height:0!important;position:relative!important;overflow:hidden!important;aspect-ratio:auto!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] > .ppi-startpage-preview-tile .ppi-startpage-tile-copy {
 flex:0 0 auto!important;min-height:0!important;height:auto!important;padding:5px!important;
}
#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] > .ppi-startpage-preview-tile .ppi-startpage-tile-copy strong {
 font-size:11px!important;overflow-wrap:anywhere!important;
}
@container (min-width:300px) {
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] {--ppi-v21-cols:3!important;}
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:first-child {
  grid-column:span 2!important;grid-row:span 2!important;
 }
}
@container (min-width:415px) {
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] {--ppi-v21-cols:4!important;}
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:first-child:nth-child(n) {
  grid-column:span 1!important;grid-row:span 1!important;
 }
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(7)) > .ppi-startpage-preview-tile:first-child {
  grid-column:span 2!important;grid-row:span 2!important;
 }
}
@container (min-width:560px) {
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"] {--ppi-v21-cols:5!important;}
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(5)) > .ppi-startpage-preview-tile:first-child:nth-child(n) {
  grid-column:span 1!important;grid-row:span 1!important;
 }
 #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"] .ppi-startpage-preview-grid[data-cols="auto"]:has(> .ppi-startpage-preview-tile:nth-child(9)) > .ppi-startpage-preview-tile:first-child {
  grid-column:span 2!important;grid-row:span 2!important;
 }
}


/* PPI PREVIEW SVG SHADOW AND INNER FRAME V25
   Fixed selector: the editor dialog is outside #ppi-tours-app at runtime.
   No public viewer changes. The shadow rules replace v24, not append to it. */
#ppi-tour-preview #ppi-preview-sphere {
  position:relative!important;
  isolation:isolate!important;
  overflow:hidden!important;
}
#ppi-tour-preview #ppi-preview-sphere > canvas {
  position:relative!important;
  z-index:0!important;
}
/* Soft inset vignette above the WebGL panorama; never intercept mouse/touch. */
#ppi-tour-preview #ppi-preview-sphere::after {
  content:""!important;
  display:block!important;
  position:absolute!important;
  inset:0!important;
  z-index:4!important;
  border-radius:inherit!important;
  box-shadow:inset 0 0 12px 3px rgba(0,0,0,.25),
             inset 0 0 2px 1px rgba(0,0,0,.15)!important;
  pointer-events:none!important;
}
/* Actual placed hotspots are above the decorative inset vignette. */
#ppi-tour-preview #ppi-preview-sphere > .ppi-hotspot {
  z-index:5!important;
}
/* Provisional + before target selection must have NO shadow. */
#ppi-tour-preview #ppi-preview-sphere > .ppi-hotspot[data-pending="true"] {
  box-shadow:none!important;
  filter:none!important;
  text-shadow:none!important;
}
/* Restrict real-pin shadow to the six mask-based SVG pin designs. */
#ppi-tour-preview #ppi-preview-sphere
  :is(.ppi-hotspot-map-pin,.ppi-hotspot-chat-pin,.ppi-hotspot-label-pin,
      .ppi-hotspot-gps-pin,.ppi-hotspot-you-pin,.ppi-hotspot-outline-pin) {
  box-shadow:none!important;
  overflow:visible!important;
}
/* The browser-tested shadow uses a separate layer with a masked ::before.
   Blur its parent rather than the masked figure; keep SVG artwork crisp. */
#ppi-tour-preview #ppi-preview-sphere
  :is(.ppi-hotspot-map-pin,.ppi-hotspot-chat-pin,.ppi-hotspot-label-pin,
      .ppi-hotspot-gps-pin,.ppi-hotspot-you-pin,.ppi-hotspot-outline-pin)
  > .ppi-hotspot-pin-shadow {
  display:block!important;
  position:absolute!important;
  left:50%!important;
  bottom:0!important;
  width:76px!important;
  height:100px!important;
  max-width:none!important;
  overflow:visible!important;
  background:transparent!important;
  border:none!important;
  border-radius:0!important;
  padding:0!important;
  box-sizing:border-box!important;
  mask-image:none!important;
  -webkit-mask-image:none!important;
  transform:translateX(-50%) translate(3px,5px)!important;
  filter:blur(5px)!important;
  opacity:.9!important;
  z-index:1!important;
  pointer-events:none!important;
}
#ppi-tour-preview #ppi-preview-sphere
  :is(.ppi-hotspot-map-pin,.ppi-hotspot-chat-pin,.ppi-hotspot-label-pin,
      .ppi-hotspot-gps-pin,.ppi-hotspot-you-pin,.ppi-hotspot-outline-pin)
  > .ppi-hotspot-pin-shadow::before {
  content:""!important;
  display:block!important;
  position:absolute!important;
  inset:0!important;
  background:rgba(0,0,0,.9)!important;
  mask-image:var(--ppi-shadow-mask,none)!important;
  -webkit-mask-image:var(--ppi-shadow-mask,none)!important;
  mask-position:center!important;
  -webkit-mask-position:center!important;
  mask-size:contain!important;
  -webkit-mask-size:contain!important;
  mask-repeat:no-repeat!important;
  -webkit-mask-repeat:no-repeat!important;
}
/* Suppress duplicate drop-shadow from historical pin rules. */
#ppi-tour-preview #ppi-preview-sphere
  :is(.ppi-hotspot-map-pin,.ppi-hotspot-chat-pin,.ppi-hotspot-label-pin,
      .ppi-hotspot-gps-pin,.ppi-hotspot-you-pin,.ppi-hotspot-outline-pin)
  > .ppi-hotspot-pin-figure {
  /* PPI SVG PIN LAYER FIX V42 */
  z-index:3!important;
  filter:none!important;
}
/* End PPI PREVIEW SVG SHADOW AND INNER FRAME V25 */

/* PPI FIXED STARTPAGE SHARE BINDINGS V26 – ONLY Touren wählen tab */
#ppi-tours-app #ppi-start-page-editor .ppi-startpage-workspace.ppi-startpage-link-editor{
  display:block!important;width:100%!important;max-width:none!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor>.ppi-start-page-fields{
  display:block!important;width:100%!important;max-width:none!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor [data-startpage-panel="tours"]{
  width:100%!important;max-width:none!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor #ppi-start-page-tours{
  display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;
  gap:12px!important;align-items:start!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor .ppi-startpage-tour-option{
  display:grid!important;grid-template-columns:auto minmax(0,1fr) auto!important;
  align-items:center!important;gap:8px!important;min-width:0!important;
  padding:12px!important;border:1px solid var(--color-border)!important;
  border-radius:11px!important;background:var(--color-main-background)!important;
  box-sizing:border-box!important;
}
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor>.ppi-startpage-preview-column{display:none!important}
#ppi-tours-app .ppi-startpage-link-controls{
  grid-column:1/-1!important;display:grid!important;gap:5px!important;
  padding-top:7px!important;border-top:1px solid var(--color-border)!important;
  min-width:0!important;
}
#ppi-tours-app .ppi-startpage-link-controls[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-link-title{font-size:12px;font-weight:600}
#ppi-tours-app .ppi-startpage-link-select{width:100%!important;max-width:100%!important;min-width:0!important;font-size:12px!important}
#ppi-tours-app .ppi-startpage-link-status{font-size:11px;line-height:1.4;color:var(--color-text-maxcontrast)}
#ppi-tours-app .ppi-startpage-tour-option>.ppi-startpage-tour-info{min-width:0!important;overflow-wrap:anywhere!important}

/* STARTSEITEN: Tourenauswahl oben rechts */
#ppi-tours-app .ppi-startpage-tour-option {
    position: relative !important;
}

#ppi-tours-app .ppi-startpage-tour-option > input[type="checkbox"] {
    position: absolute !important;
    top: 12px !important;
    right: 12px !important;
    left: auto !important;
    margin: 0 !important;
    z-index: 10 !important;
    width: 20px !important;
    height: 20px !important;
    cursor: pointer;
}

@media(max-width:730px){
 #ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor #ppi-start-page-tours{grid-template-columns:1fr!important}
}

/* STARTPAGE TOUR GRID LAYOUT FIX */
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option {
  position:relative!important;
  grid-template-columns:24px 100px minmax(0,1fr)!important;
  column-gap:10px!important;
  row-gap:12px!important;
  align-items:center!important;
  padding:12px!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>.ppi-startpage-tour-move {
  grid-column:1!important;
  grid-row:1!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>img,
#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>.ppi-overview-placeholder {
  grid-column:2!important;
  grid-row:1!important;
  width:100px!important;
  height:76px!important;
  max-width:none!important;
  object-fit:cover!important;
  border-radius:8px!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>.ppi-overview-placeholder {
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:var(--color-background-dark)!important;
  font-size:30px!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>.ppi-startpage-tour-info {
  grid-column:3!important;
  grid-row:1!important;
  min-width:0!important;
  padding-right:12px!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>.ppi-startpage-link-controls {
  grid-column:1/-1!important;
  grid-row:2!important;
}

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option>input[type="checkbox"] {
  position:absolute!important;
  top:12px!important;
  right:12px!important;
  left:auto!important;
  margin:0!important;
  z-index:10!important;
}


/* PPI STARTPAGE UNIFORM PREVIEW IMAGES V1 */

/* Alle Tour-Kacheln gleichmaessig */
#ppi-tours-app .ppi-startpage-preview-grid
.ppi-startpage-preview-tile {
    display:flex!important;
    flex-direction:column!important;
    height:100%!important;
    min-height:0!important;
    overflow:hidden!important;
    box-sizing:border-box!important;
}

/* Einheitlicher Bildbereich 16:9 */
#ppi-tours-app .ppi-startpage-preview-grid
.ppi-startpage-tile-media {
    width:100%!important;
    aspect-ratio:16/9!important;
    height:auto!important;
    min-height:0!important;
    max-height:none!important;
    flex:0 0 auto!important;
    overflow:hidden!important;
}

/* Bilder ohne Verzerrung */
#ppi-tours-app .ppi-startpage-preview-grid
.ppi-startpage-tile-media img {
    display:block!important;
    width:100%!important;
    height:100%!important;
    aspect-ratio:16/9!important;
    object-fit:cover!important;
    object-position:center!important;
}

/* Einheitlicher Textbereich */
#ppi-tours-app .ppi-startpage-preview-grid
.ppi-startpage-tile-copy {
    display:flex!important;
    flex-direction:column!important;
    flex:1 1 auto!important;
    min-height:72px!important;
    box-sizing:border-box!important;
}

/* Beschreibung auf zwei Zeilen begrenzen */
#ppi-tours-app .ppi-startpage-preview-grid
.ppi-startpage-tile-copy small {
    display:-webkit-box!important;
    -webkit-line-clamp:2!important;
    -webkit-box-orient:vertical!important;
    overflow:hidden!important;
}

/* Ende Uniform Preview */

/* End PPI FIXED STARTPAGE SHARE BINDINGS V26 */

/* PPI STARTPAGE PER-LINK PASSWORD RULE V26.3 */
#ppi-tours-app .ppi-startpage-extra-policy{margin:12px 0;padding:13px;border:1px solid var(--color-border);border-radius:10px;display:grid;gap:12px;min-width:0}
#ppi-tours-app .ppi-startpage-extra-policy legend{font-weight:650;padding:0 6px}
#ppi-tours-app .ppi-startpage-extra-policy>label:not(.ppi-startpage-extra-visible){display:grid;gap:5px}
#ppi-tours-app .ppi-startpage-extra-policy select{width:100%;max-width:100%;min-width:0}
#ppi-tours-app .ppi-startpage-extra-visible,#ppi-tours-app .ppi-startpage-extra-policy-choice{display:flex;align-items:center;gap:9px;min-width:0}
#ppi-tours-app .ppi-startpage-extra-visible input,#ppi-tours-app .ppi-startpage-extra-policy-choice input{width:18px!important;flex:0 0 18px!important;margin:0!important}
#ppi-tours-app .ppi-startpage-extra-policy-choices{display:grid;gap:8px}
#ppi-tours-app .ppi-startpage-extra-policy-choices[hidden]{display:none!important}
#ppi-tours-app .ppi-startpage-extra-policy-status{font-size:12px;overflow-wrap:anywhere}
/* End PPI STARTPAGE PER-LINK PASSWORD RULE V26.3 */
/* PPI STARTPAGE LINK CARDS V26.3.1 */
#ppi-tours-app .ppi-startpage-main-share-card{border:1px solid var(--color-border);border-radius:14px;padding:18px;margin:16px 0 22px;background:var(--color-main-background)}
#ppi-tours-app .ppi-startpage-main-share-card>h4{margin:0 0 12px;font-size:1.04em}
#ppi-tours-app .ppi-startpage-extra-links{margin-top:20px}
#ppi-tours-app .ppi-startpage-share-accordion{display:block;border:1px solid var(--color-border);border-radius:12px;margin:12px 0;padding:0 14px;background:var(--color-main-background);overflow:hidden}
#ppi-tours-app .ppi-startpage-share-accordion[open]{border-color:var(--color-primary-element);box-shadow:0 2px 12px rgba(0,0,0,.07);padding-bottom:14px}
#ppi-tours-app .ppi-startpage-share-accordion:not([open])>:not(summary){display:none!important}
#ppi-tours-app .ppi-startpage-share-accordion-heading{cursor:pointer;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:7px;padding:15px 3px;list-style:revert;min-height:44px}
#ppi-tours-app .ppi-startpage-share-accordion-heading:focus-visible{outline:2px solid var(--color-primary-element);outline-offset:3px;border-radius:4px}
#ppi-tours-app .ppi-startpage-share-accordion-heading strong{font-weight:700;overflow-wrap:anywhere}
#ppi-tours-app .ppi-startpage-share-accordion-state{font-size:.84em;opacity:.85;overflow-wrap:anywhere}
#ppi-tours-app .ppi-startpage-extra-policy-info{font-size:.9em;opacity:.85;margin:0;line-height:1.45}
@media (max-width:650px){#ppi-tours-app .ppi-startpage-main-share-card{padding:12px}#ppi-tours-app .ppi-startpage-share-accordion-heading{display:block}#ppi-tours-app .ppi-startpage-share-accordion-state{display:block;margin-top:5px}}
/* End PPI STARTPAGE LINK CARDS V26.3.1 */



/* PPI STARTPAGE EXTRA AUTOSAVE V26.3.4 */
#ppi-tours-app .ppi-startpage-extra-autosave{
  margin-left:auto;white-space:nowrap;font-size:12px;line-height:1.4;
  font-weight:500;opacity:.82;min-width:0;
}
#ppi-tours-app .ppi-startpage-share-accordion-state{margin-left:0;white-space:normal}
#ppi-tours-app .ppi-startpage-extra-policy-choices{
  display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:4px!important;
}
#ppi-tours-app .ppi-startpage-extra-policy-choices .ppi-startpage-extra-policy-choice{
  display:flex!important;flex-direction:row!important;align-items:center!important;
  justify-content:flex-start!important;gap:12px!important;width:100%!important;
  min-width:0!important;box-sizing:border-box!important;padding:7px 10px!important;
  border-radius:7px;
}
#ppi-tours-app .ppi-startpage-extra-policy-choices .ppi-startpage-extra-policy-choice input[type="checkbox"]{
  flex:0 0 18px!important;width:18px!important;height:18px!important;
  margin:0!important;padding:0!important;
}
#ppi-tours-app .ppi-startpage-extra-policy-choices .ppi-startpage-extra-policy-choice span{
  flex:1 1 auto!important;min-width:0!important;overflow-wrap:anywhere!important;
}
#ppi-tours-app .ppi-startpage-extra-visibility-section{
  display:grid!important;gap:9px!important;margin-top:8px!important;padding:14px!important;
  border:1px solid var(--color-border);border-radius:10px;
  background:var(--color-background-hover);
}
#ppi-tours-app .ppi-startpage-extra-visibility-section>strong{font-size:.92em}
#ppi-tours-app .ppi-startpage-extra-visibility-section .ppi-startpage-extra-visible{
  display:flex!important;flex-direction:row!important;align-items:center!important;
  gap:12px!important;width:100%!important;margin:0!important;
}
#ppi-tours-app .ppi-startpage-extra-visibility-section .ppi-startpage-extra-visible input{
  flex:0 0 18px!important;width:18px!important;height:18px!important;
  margin:0!important;padding:0!important;
}
#ppi-tours-app .ppi-startpage-extra-visibility-help{
  font-size:12px;opacity:.8;margin:0!important;line-height:1.45;
}
@media (max-width:620px){
  #ppi-tours-app .ppi-startpage-share-accordion-heading{display:flex;flex-wrap:wrap;gap:6px}
  #ppi-tours-app .ppi-startpage-extra-autosave{margin-left:auto}
  #ppi-tours-app .ppi-startpage-share-accordion-state{flex:1 1 100%;}
}
/* End PPI STARTPAGE EXTRA AUTOSAVE V26.3.4 */


/* PPI EXTRA LINK COMPACT CHOICES V26.3.5 */
#ppi-tours-app .ppi-startpage-extra-policy .ppi-startpage-extra-policy-choices {
  display:flex!important;
  flex-direction:column!important;
  gap:2px!important;
  margin:2px 0 8px!important;
  padding:0!important;
}
#ppi-tours-app .ppi-startpage-extra-policy .ppi-startpage-extra-policy-choices[hidden] {
  display:none!important;
}
#ppi-tours-app .ppi-startpage-extra-policy .ppi-startpage-extra-policy-choices
 .ppi-startpage-extra-policy-choice {
  display:flex!important;
  flex-direction:row!important;
  align-items:center!important;
  justify-content:flex-start!important;
  width:100%!important;
  min-height:0!important;
  gap:10px!important;
  margin:0!important;
  padding:5px 8px!important;
  line-height:1.35!important;
  box-sizing:border-box!important;
}
#ppi-tours-app .ppi-startpage-extra-policy .ppi-startpage-extra-policy-choices
 .ppi-startpage-extra-policy-choice input[type="checkbox"] {
  flex:0 0 18px!important;
  width:18px!important;
  height:18px!important;
  min-width:18px!important;
  min-height:18px!important;
  margin:0!important;
  padding:0!important;
}
#ppi-tours-app .ppi-startpage-extra-policy .ppi-startpage-extra-policy-choices
 .ppi-startpage-extra-policy-choice span {
  display:block!important;
  flex:1 1 auto!important;
  margin:0!important;
  padding:0!important;
  min-width:0!important;
  line-height:1.35!important;
}
/* End PPI EXTRA LINK COMPACT CHOICES V26.3.5 */



/* PPI HARMONIC RESPONSIVE MOSAIC V1
   Editor: Desktop-Vorschau nutzt weiterhin V21-Raster.
*/

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
> .ppi-startpage-preview-tile {
  display:flex!important;
  flex-direction:column!important;
  min-height:0!important;
  height:100%!important;
  overflow:hidden!important;
}

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
> .ppi-startpage-preview-tile
> .ppi-startpage-tile-media {
  position:relative!important;
  display:block!important;
  width:100%!important;
  height:auto!important;
  min-height:0!important;
  max-height:none!important;
  aspect-ratio:auto!important;
  flex:1 1 0%!important;
  overflow:hidden!important;
}

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
> .ppi-startpage-preview-tile
> .ppi-startpage-tile-media img {
  position:absolute!important;
  inset:0!important;
  width:100%!important;
  height:100%!important;
  max-width:none!important;
  object-fit:cover!important;
  object-position:center!important;
}

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
> .ppi-startpage-preview-tile
> .ppi-startpage-tile-copy {
  display:flex!important;
  flex-direction:column!important;
  justify-content:center!important;
  flex:0 0 52px!important;
  height:52px!important;
  min-height:52px!important;
  max-height:52px!important;
  padding:5px 7px!important;
  overflow:hidden!important;
  box-sizing:border-box!important;
}

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
.ppi-startpage-tile-copy strong {
  display:-webkit-box!important;
  -webkit-box-orient:vertical!important;
  -webkit-line-clamp:2!important;
  overflow:hidden!important;
  line-height:1.2!important;
}

#ppi-tours-app
.ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid[data-cols="auto"]
.ppi-startpage-tile-copy small {
  display:-webkit-box!important;
  -webkit-box-orient:vertical!important;
  -webkit-line-clamp:1!important;
  overflow:hidden!important;
  line-height:1.2!important;
}


/* PPI MOSAIC FIVE TOURS V1 */

@container (min-width:415px) {
  #ppi-tours-app
  .ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
  .ppi-startpage-preview-grid[data-cols="auto"]:has(>
    .ppi-startpage-preview-tile:nth-child(5):last-child) {
    --ppi-v21-cols:4!important;
  }

  #ppi-tours-app
  .ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
  .ppi-startpage-preview-grid[data-cols="auto"]:has(>
    .ppi-startpage-preview-tile:nth-child(5):last-child)
  > .ppi-startpage-preview-tile:first-child {
    grid-column:span 2!important;
    grid-row:span 2!important;
  }
}


/* PPI RESPONSIVE PREVIEW DESIGN V6
   Unified responsive tour cards.
   Preserve mosaic geometry and visual effects.
   No JavaScript sizing or fixed outer pixel heights.
*/

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n) {
    container-type:inline-size!important;
    display:grid!important;
    grid-template-columns:minmax(0,1fr)!important;
    grid-template-rows:minmax(0,1fr) auto!important;
    align-content:stretch!important;
    align-items:stretch!important;
    min-width:0!important;
    min-height:0!important;
    overflow:hidden!important;
}

/* Explicit desktop layouts with automatic grid rows. */



/* Thumbnail fills the remaining card height. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-media {
    grid-row:1!important;
    display:grid!important;
    place-items:center!important;
    position:relative!important;
    width:100%!important;
    height:100%!important;
    min-height:0!important;
    max-height:none!important;
    aspect-ratio:auto!important;
    overflow:hidden!important;
}

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-media > img {
    position:absolute!important;
    inset:0!important;
    width:100%!important;
    height:100%!important;
    max-width:none!important;
    object-fit:cover!important;
    object-position:center!important;
}

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-media > span {
    position:absolute!important;
    inset:0!important;
    display:grid!important;
    place-items:center!important;
    font-size:clamp(18px,15cqw,64px)!important;
    line-height:1!important;
}

/* Equal card widths produce equal text and image heights. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-copy {

    --ppi-card-title:clamp(13px,5.5cqw,30px);
    --ppi-card-description:clamp(10px,4cqw,14px);
    --ppi-card-password:clamp(10px,3.5cqw,13px);

    --ppi-card-title-row:calc(var(--ppi-card-title) * 1.2);
    --ppi-card-desc-row:calc(var(--ppi-card-description) * 2.5);
    --ppi-card-pass-row:calc(var(--ppi-card-password) * 1.2);

    --ppi-card-gap:4px;
    --ppi-card-top:6px;
    --ppi-card-bottom:10px;

    grid-row:2!important;
    display:grid!important;
    grid-template-columns:minmax(0,1fr)!important;
    grid-template-rows:
        var(--ppi-card-title-row)
        var(--ppi-card-desc-row)
        var(--ppi-card-pass-row)!important;

    width:100%!important;
    height:auto!important;
    min-height:0!important;
    max-height:none!important;

    box-sizing:border-box!important;
    padding:
        var(--ppi-card-top)
        6px
        var(--ppi-card-bottom)!important;

    gap:var(--ppi-card-gap)!important;
    align-content:stretch!important;
    align-items:start!important;
    justify-items:center!important;
    text-align:center!important;
    overflow:hidden!important;
}

/* Tour title. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-copy > strong {
    grid-row:1!important;
    display:block!important;
    font-size:var(--ppi-card-title)!important;
    font-weight:700!important;
    line-height:1.2!important;
    width:100%!important;
    min-height:0!important;
    max-height:none!important;
    margin:0!important;
    padding:0!important;
    white-space:nowrap!important;
    overflow:hidden!important;
    text-overflow:ellipsis!important;
    text-align:center!important;
}

/* Description. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-copy
> small:not(.ppi-startpage-preview-password-status) {
    grid-row:2!important;
    display:-webkit-box!important;
    -webkit-box-orient:vertical!important;
    -webkit-line-clamp:2!important;
    font-size:var(--ppi-card-description)!important;
    line-height:1.25!important;
    width:100%!important;
    min-height:0!important;
    max-height:100%!important;
    margin:0!important;
    padding:0!important;
    overflow:hidden!important;
    white-space:normal!important;
    text-align:center!important;
}

/* Password label always at the bottom. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
> .ppi-startpage-tile-copy
> small.ppi-startpage-preview-password-status {
    grid-row:3!important;
    display:block!important;
    position:static!important;
    align-self:end!important;
    font-size:var(--ppi-card-password)!important;
    line-height:1.2!important;
    width:100%!important;
    height:auto!important;
    margin:0!important;
    padding:0!important;
    white-space:nowrap!important;
    text-align:center!important;
    overflow:hidden!important;
    transform:none!important;
}

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
.ppi-startpage-preview-password-status::before {
    content:none!important;
}

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
.ppi-password-status-full {
    display:inline!important;
}

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
.ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
.ppi-password-status-short {
    display:none!important;
}

/* Compact cards: larger image, reduced text spacing. */

@container(max-width:219px) {

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    > .ppi-startpage-tile-copy {
        --ppi-card-title:13px;
        --ppi-card-description:10px;
        --ppi-card-password:10px;
        --ppi-card-desc-row:12.5px;
        --ppi-card-gap:2px;
        --ppi-card-top:4px;
        --ppi-card-bottom:6px;
    }

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    > .ppi-startpage-tile-copy
    > small:not(.ppi-startpage-preview-password-status) {
        -webkit-line-clamp:1!important;
    }

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    .ppi-password-status-full {
        display:none!important;
    }

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    .ppi-password-status-short {
        display:inline!important;
    }
}

/* Large feature cards. */

@container(min-width:420px) {
    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    > .ppi-startpage-tile-copy {
        --ppi-card-title:clamp(22px,4.5cqw,30px);
        --ppi-card-description:14px;
        --ppi-card-password:13px;
    }
}

/* Mobile automatic-height layouts:
   square cards instead of collapsed image rows. */



/* Very narrow mobile tiles:
   retain title and password rather than clipping text. */

@container(max-width:130px) {

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    > .ppi-startpage-tile-copy {
        --ppi-card-title:10.5px;
        --ppi-card-password:9px;
        --ppi-card-desc-row:0px;
        --ppi-card-gap:0px;
        --ppi-card-top:3px;
        --ppi-card-bottom:4px;
    }

    #ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device][data-ppi-preview-device]
    .ppi-startpage-preview-grid > .ppi-startpage-preview-tile:nth-child(n)
    > .ppi-startpage-tile-copy
    > small:not(.ppi-startpage-preview-password-status) {
        display:none!important;
    }
}

/* Automatic mobile layout: narrow-screen fallback. */






#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device]
.ppi-startpage-preview-grid
.ppi-startpage-tile-media > .ppi-overview-placeholder {
    position:absolute!important;
    inset:0!important;
    width:100%!important;
    height:100%!important;
    display:grid!important;
    place-items:center!important;
    font-size:clamp(18px,15cqw,64px)!important;
}

/* Desktop fixed-column preview. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="desktop"]
.ppi-startpage-preview-grid:is([data-cols="3"],[data-cols="4"])
> .ppi-startpage-preview-tile:nth-child(n) {
    aspect-ratio:1/1!important;
    height:auto!important;
}

/* Mobile fixed-column preview. */

#ppi-tours-app .ppi-startpage-live-preview[data-ppi-preview-device="mobile"]:not([style*="--ppi-mobile-columns: auto"])
.ppi-startpage-preview-grid[data-cols]
> .ppi-startpage-preview-tile:nth-child(n) {
    aspect-ratio:1/1!important;
    height:auto!important;
    min-height:0!important;
}




/* PPI STARTPAGE TOUR QUICK ACTIONS V1 */

/* PPI STARTPAGE TOUR TEXT SPACING 25PX V2 */

#ppi-tours-app
#ppi-start-page-tours
.ppi-startpage-tour-option
> .ppi-startpage-tour-info {
    box-sizing:border-box!important;
    width:100%!important;
    max-width:100%!important;
    min-width:0!important;
    padding-right:25px!important;
    overflow:hidden!important;
}

#ppi-tours-app .ppi-startpage-tour-option
> .ppi-startpage-tour-info strong,
#ppi-tours-app .ppi-startpage-tour-option
> .ppi-startpage-tour-info small {
    max-width:100%!important;
    overflow:hidden!important;
    overflow-wrap:anywhere!important;
    box-sizing:border-box!important;
}

/* Zahnrad unter dem Auswahlhaken. */

#ppi-tours-app .ppi-startpage-tour-option
> .ppi-startpage-tour-edit-button {

    position:absolute!important;

    top:42px!important;
    right:9px!important;
    left:auto!important;

    display:grid!important;
    place-items:center!important;

    width:28px!important;
    height:28px!important;
    min-width:28px!important;
    min-height:28px!important;

    padding:0!important;
    margin:0!important;

    border:0!important;
    background:transparent!important;
    box-shadow:none!important;

    color:#7D7D7D!important;
    cursor:pointer!important;

    z-index:11;
}

#ppi-tours-app .ppi-startpage-tour-edit-button svg {
    display:block!important;
    width:20px!important;
    height:20px!important;
    transition:transform .18s ease;
}

#ppi-tours-app .ppi-startpage-tour-edit-button:hover {
    color:#222222!important;
}

#ppi-tours-app .ppi-startpage-tour-edit-button:hover svg {
    transform:rotate(25deg);
}

/* Anklickbares Vorschaubild. */

#ppi-tours-app .ppi-startpage-workspace.ppi-startpage-link-editor
.ppi-startpage-tour-option > .ppi-startpage-tour-preview-button {

    grid-column:2!important;
    grid-row:1!important;

    position:relative!important;
    display:block!important;

    width:100%!important;
    height:76px!important;
    min-width:0!important;
    min-height:0!important;

    margin:0!important;
    padding:0!important;

    border:0!important;
    border-radius:8px!important;

    overflow:hidden!important;
    background:transparent!important;
    box-shadow:none!important;

    cursor:pointer!important;
}

#ppi-tours-app .ppi-startpage-tour-preview-button > img,
#ppi-tours-app .ppi-startpage-tour-preview-button > .ppi-overview-placeholder {

    display:block!important;
    width:100%!important;
    height:100%!important;
    max-width:none!important;
    min-width:0!important;

    margin:0!important;

    object-fit:cover!important;
    border-radius:inherit!important;
}

#ppi-tours-app .ppi-startpage-tour-preview-button > .ppi-overview-placeholder {
    display:grid!important;
    place-items:center!important;
}

/* Dezentes Vorschau-Symbol nur bei Interaktion. */

#ppi-tours-app .ppi-startpage-tour-preview-icon {

    position:absolute!important;

    top:50%!important;
    left:50%!important;
    transform:translate(-50%,-50%);

    display:grid!important;
    place-items:center!important;

    width:34px!important;
    height:34px!important;

    border-radius:50%!important;

    background:rgba(0,0,0,.60)!important;
    color:#fff!important;

    font-size:15px!important;
    line-height:1!important;

    opacity:0;
    pointer-events:none;

    transition:opacity .18s ease;
}

#ppi-tours-app .ppi-startpage-tour-preview-button:hover
.ppi-startpage-tour-preview-icon,
#ppi-tours-app .ppi-startpage-tour-preview-button:focus-visible
.ppi-startpage-tour-preview-icon {
    opacity:1;
}

#ppi-tours-app .ppi-startpage-tour-edit-button:focus-visible,
#ppi-tours-app .ppi-startpage-tour-preview-button:focus-visible {
    outline:2px solid var(--color-primary-element)!important;
    outline-offset:2px!important;
}

@media(pointer:coarse) {
    #ppi-tours-app .ppi-startpage-tour-option
    > .ppi-startpage-tour-edit-button {
        width:34px!important;
        height:34px!important;
        top:40px!important;
        right:6px!important;
    }
}

@media(prefers-reduced-motion:reduce) {
    #ppi-tours-app .ppi-startpage-tour-edit-button svg,
    #ppi-tours-app .ppi-startpage-tour-preview-icon {
        transition:none!important;
    }
}

/* END PPI STARTPAGE TOUR QUICK ACTIONS V1 */



/* PPI APPEARANCE SETTINGS V1 */

/* Only override colors within Photo Sphere.
   Never change html, body or the Nextcloud global theme. */

#ppi-tours-app[data-ppi-appearance="light"],
#ppi-global-settings-backdrop[data-ppi-appearance="light"],
#ppi-tour-preview[data-ppi-appearance="light"] {

    color-scheme:light;

    --color-main-background:#ffffff;
    --color-main-text:#222222;

    --color-background-hover:#f2f2f2;
    --color-background-dark:#eeeeee;
    --color-background-darker:#e3e3e3;

    --color-border:#dddddd;
    --color-border-dark:#bdbdbd;

    --color-text-maxcontrast:#666666;
    --color-text-lighter:#555555;
    --color-text-light:#444444;

    --color-placeholder-light:#eeeeee;
    --color-placeholder-dark:#d5d5d5;

    --color-box-shadow:#00000024;

    --color-primary-element:#0075b9;
    --color-primary-element-hover:#00639c;
    --color-primary-element-text:#ffffff;
    --color-primary-element-light:#e4f2fa;
    --color-primary-element-light-hover:#d6eaf6;
    --color-primary-element-light-text:#005a91;

    --color-error:#c62828;
    --color-success:#2e7d32;
    --color-warning:#9a6600;

    color:var(--color-main-text);
}

#ppi-tours-app[data-ppi-appearance="dark"],
#ppi-global-settings-backdrop[data-ppi-appearance="dark"],
#ppi-tour-preview[data-ppi-appearance="dark"] {

    color-scheme:dark;

    --color-main-background:#181818;
    --color-main-text:#eeeeee;

    --color-background-hover:#292929;
    --color-background-dark:#242424;
    --color-background-darker:#333333;

    --color-border:#414141;
    --color-border-dark:#626262;

    --color-text-maxcontrast:#b5b5b5;
    --color-text-lighter:#c6c6c6;
    --color-text-light:#dddddd;

    --color-placeholder-light:#353535;
    --color-placeholder-dark:#4a4a4a;

    --color-box-shadow:#00000066;

    --color-primary-element:#86c5eb;
    --color-primary-element-hover:#a1d5f4;
    --color-primary-element-text:#102431;
    --color-primary-element-light:#263f50;
    --color-primary-element-light-hover:#345367;
    --color-primary-element-light-text:#b7dff7;

    --color-error:#ff8585;
    --color-success:#81c784;
    --color-warning:#ffcc80;

    color:var(--color-main-text);
}

/* Scope background changes to the Photo Sphere app. */

#ppi-tours-app[data-ppi-appearance] {
    background-color:var(--color-main-background);
    border-radius:12px;
}

/* Ensure the expanded settings dialog can scroll. */

#ppi-global-settings-dialog {
    overflow-y:auto;
    overscroll-behavior:contain;
    scrollbar-width:thin;
}

/* Appearance selection cards */

#ppi-global-settings-dialog .ppi-global-appearance-fields {

    display:grid;
    gap:10px;

    padding:11px 12px 12px;
    flex-shrink:0;
}

#ppi-global-settings-dialog .ppi-appearance-choices {

    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));

    gap:10px;
}

#ppi-global-settings-dialog .ppi-appearance-choice {

    position:relative;
    display:block;

    min-width:0;
    margin:0;

    cursor:pointer;
}

#ppi-global-settings-dialog .ppi-appearance-choice>input {

    position:absolute;
    left:9px;
    top:9px;

    z-index:1;

    width:15px;
    height:15px;

    margin:0;

    accent-color:var(--color-primary-element,#0075b9);
}

#ppi-global-settings-dialog .ppi-appearance-card {

    display:flex;
    flex-direction:column;
    align-items:center;

    min-width:0;

    gap:9px;
    padding:10px;

    border:1px solid var(--color-border,#ddd);
    border-radius:10px;

    background:var(--color-main-background,#fff);

    box-sizing:border-box;

    transition:
        border-color .2s ease,
        background-color .2s ease,
        box-shadow .2s ease;
}

#ppi-global-settings-dialog .ppi-appearance-choice:hover
.ppi-appearance-card {

    background:var(--color-background-hover);
    border-color:var(--color-border-dark);
}

#ppi-global-settings-dialog
.ppi-appearance-choice>input:checked+.ppi-appearance-card {

    border-color:var(--color-primary-element,#0075b9);

    box-shadow:
        inset 0 0 0 1px var(--color-primary-element,#0075b9);

    background:var(--color-primary-element-light);
}

#ppi-global-settings-dialog
.ppi-appearance-choice>input:focus-visible+.ppi-appearance-card {

    outline:2px solid var(--color-primary-element,#0075b9);
    outline-offset:3px;
}

#ppi-global-settings-dialog
.ppi-appearance-choice>input:disabled+.ppi-appearance-card {
    cursor:wait;
}

#ppi-global-settings-dialog .ppi-appearance-preview {

    display:flex;
    flex-direction:column;

    width:100%;
    max-width:125px;

    height:76px;

    box-sizing:border-box;

    padding:6px;
    gap:5px;

    border:1px solid #88888855;
    border-radius:6px;

    overflow:hidden;

    box-shadow:0 2px 6px #00000018;
}

#ppi-global-settings-dialog .ppi-appearance-light {
    background:#f4f4f4;
}

#ppi-global-settings-dialog .ppi-appearance-dark {
    background:#202020;
}

#ppi-global-settings-dialog .ppi-appearance-auto {

    background:linear-gradient(
        90deg,
        #f4f4f4 50%,
        #202020 50%
    );
}

#ppi-global-settings-dialog .ppi-appearance-preview-header {

    display:block;
    height:8px;
    flex:0 0 8px;

    border-radius:3px;

    background:#0082c9;
}

#ppi-global-settings-dialog .ppi-appearance-preview-grid {

    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    grid-template-rows:repeat(2,minmax(0,1fr));

    flex:1;

    gap:4px;
}

#ppi-global-settings-dialog .ppi-appearance-preview-grid i {

    display:block;

    min-width:0;
    border-radius:3px;

    background:#d3d3d3;

    box-shadow:0 1px 3px #00000015;
}

#ppi-global-settings-dialog
.ppi-appearance-dark .ppi-appearance-preview-grid i,

#ppi-global-settings-dialog
.ppi-appearance-auto .ppi-appearance-preview-grid i:nth-child(even) {

    background:#494949;
}

#ppi-global-settings-dialog .ppi-appearance-preview-grid i::before {

    content:"";

    display:block;
    height:55%;

    margin:3px;

    border-radius:2px;

    background:linear-gradient(
        145deg,
        #87a7b6,
        #577d79
    );
}

#ppi-global-settings-dialog .ppi-appearance-caption {

    display:flex;
    align-items:center;
    justify-content:center;

    gap:6px;

    color:var(--color-main-text);
    font-size:12px;
}

#ppi-global-settings-dialog .ppi-appearance-caption svg {
    flex-shrink:0;
}

#ppi-appearance-status {
    min-height:17px;
    font-size:11px;
}

@media(max-width:550px){

    #ppi-global-settings-dialog .ppi-appearance-choices {
        gap:6px;
    }

    #ppi-global-settings-dialog .ppi-appearance-card {
        padding:6px;
        gap:6px;
    }

    #ppi-global-settings-dialog .ppi-appearance-preview {
        height:55px;
        padding:4px;
        gap:3px;
    }

    #ppi-global-settings-dialog .ppi-appearance-caption {
        flex-direction:column;
        gap:4px;
        font-size:11px;
    }

    #ppi-global-settings-dialog .ppi-appearance-choice>input {
        top:5px;
        left:5px;
        width:13px;
        height:13px;
    }
}

@media(prefers-reduced-motion:reduce){

    #ppi-global-settings-dialog .ppi-appearance-card {
        transition:none;
    }
}

/* END PPI APPEARANCE SETTINGS V1 */


/* PPI APP CONTAINER HEIGHT FIX V2 */

#content:has(> #ppi-tours-app) {
    align-items: flex-start !important;
}

#content > #ppi-tours-app {
    align-self: flex-start !important;
    flex-shrink: 0 !important;
    height: auto !important;
    min-height: max-content !important;
    max-height: none !important;
    padding: 20px !important;
    box-sizing: border-box !important;
}


/* PPI INLINE HEX COLOR V1 */

#ppi-tours-app .ppi-design-color-preview {
    position: relative !important;
}

#ppi-tours-app .ppi-inline-hex-code {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%);
    z-index: 2;
    pointer-events: none !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    white-space: nowrap;
    background: transparent !important;
}

#ppi-tours-app .ppi-design-color-preview
#ppi-design-pin-color {
    cursor: pointer !important;
}

/* PPI COMPACT DESIGN CARDS V2 */

#ppi-tours-app #ppi-step-design
.ppi-design-top > .ppi-design-mini {
    min-height: 0 !important;
    height: auto !important;
    padding: 10px !important;
    gap: 8px !important;
}

#ppi-tours-app #ppi-step-design
.ppi-design-top .ppi-design-mini-image {
    flex-shrink: 0 !important;
}

#ppi-tours-app #ppi-step-design
.ppi-design-top .ppi-design-mini > select {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    min-height: 36px !important;
}

#ppi-tours-app #ppi-step-design
.ppi-design-top .ppi-svg-color-swatches {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    min-height: 36px !important;
    align-items: center !important;
}

#ppi-tours-app #ppi-step-design
.ppi-design-top {
    align-items: stretch !important;
}


/* PPI HOTSPOT QUICK DELETE V1 */

#ppi-preview-sphere .ppi-hotspot-quick-delete {
    position: absolute !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
    width: 32px !important;
    min-width: 32px !important;
    height: 32px !important;
    min-height: 32px !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 50% !important;
    border: 1px solid #bd3434 !important;
    background: var(--color-main-background, #fff) !important;
    color: #bd3434 !important;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.55) !important;
    z-index: 20;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    cursor: pointer;
    transform: translate(-50%, -50%)
               translateX(-7px) scale(.95);
    transition:
        transform .2s ease,
        opacity .2s ease,
        visibility .2s;
}

#ppi-preview-sphere
.ppi-hotspot-quick-delete.ppi-quick-delete-visible {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translate(-50%, -50%) scale(1);
    transition-delay: .15s;
}

#ppi-preview-sphere .ppi-hotspot-quick-delete:hover,
#ppi-preview-sphere .ppi-hotspot-quick-delete:focus-visible {
    background: #bd3434 !important;
    color: #fff !important;
}

#ppi-preview-sphere .ppi-hotspot-quick-delete[hidden] {
    display: none !important;
}

#ppi-preview-sphere .ppi-hotspot-quick-delete .ppi-delete-glyph {
    position: relative !important;
    display: block !important;
    width: 15px !important;
    height: 15px !important;
    flex: 0 0 15px !important;
    font-size: 0 !important;
    pointer-events: none !important;
}

#ppi-preview-sphere
.ppi-hotspot-quick-delete .ppi-delete-glyph::before,
#ppi-preview-sphere
.ppi-hotspot-quick-delete .ppi-delete-glyph::after {
    content: "";
    position: absolute;
    left: 0;
    top: 6.5px;
    width: 15px;
    height: 2px;
    background: currentColor;
    border-radius: 2px;
    transform: rotate(45deg);
}

#ppi-preview-sphere
.ppi-hotspot-quick-delete .ppi-delete-glyph::after {
    transform: rotate(-45deg);
}

@media (prefers-reduced-motion: reduce) {
    #ppi-preview-sphere .ppi-hotspot-quick-delete {
        transition: none !important;
    }
}


/* PPI WATERMARK ALIGNMENT V1 */

#ppi-tours-app #ppi-step-design
#ppi-design-watermark-id {
    position: relative !important;
    top: -3px !important;
}



/* PPI HIGHLIGHT MANAGEMENT V2 */

#ppi-tours-app #ppi-step-highlights[hidden] {
    display:none!important;
}

#ppi-tours-app .ppi-setup-tab {
    flex:1 1 0!important;
    min-width:0!important;
}

#ppi-highlight-management-layout {
    display:grid;
    grid-template-columns:minmax(180px,32%) minmax(0,1fr);
    gap:12px;
    align-items:start;
    margin-top:12px;
}

#ppi-highlight-management-sidebar {
    min-width:0;
    padding:10px;
    border:1px solid var(--color-border);
    border-radius:9px;
}

#ppi-highlight-management-sidebar > strong {
    display:block;
    margin-bottom:9px;
}

#ppi-highlight-panorama-list {
    display:flex;
    flex-direction:column;
    gap:7px;

    max-height: min(58vh,520px);
    overflow-y:auto;

    overscroll-behavior:contain;
    padding:2px;
}

#ppi-tours-app .ppi-highlight-panorama-card {
    display:flex;
    align-items:center;
    text-align:left;

    gap:9px;
    padding:7px;

    width:100%;
    min-width:0;
    box-sizing:border-box;

    border:1px solid var(--color-border);
    border-radius:7px;

    background:var(--color-main-background);
    color:var(--color-main-text);
}

#ppi-tours-app .ppi-highlight-panorama-card:hover {
    background:var(--color-background-hover);
}

#ppi-tours-app .ppi-highlight-panorama-card[aria-pressed="true"] {
    border-color:var(--color-primary-element);
    box-shadow:inset 0 0 0 1px var(--color-primary-element);
    background:var(--color-background-hover);
}

#ppi-tours-app .ppi-highlight-panorama-card img {
    width:86px;
    height:49px;

    flex:0 0 86px;

    object-fit:cover;
    border-radius:5px;

    background:var(--color-background-dark);
}

#ppi-tours-app .ppi-highlight-panorama-card-text {
    flex:1;
    min-width:0;
}

#ppi-tours-app .ppi-highlight-panorama-card-name {
    display:block;

    font-size:12px;
    font-weight:600;
    line-height:1.35;

    overflow-wrap:anywhere;
}

#ppi-tours-app .ppi-highlight-panorama-card-count {
    display:block;

    margin-top:4px;
    font-size:11px;

    color:var(--color-text-maxcontrast);
}

#ppi-highlight-management-content {
    min-width:0;
}

#ppi-highlight-management-content textarea {
    min-height:110px;
}

#ppi-highlight-panorama-select {
    display:none;
    width:100%;
    max-width:100%;
    box-sizing:border-box;
}

@media(max-width:700px) {

    #ppi-highlight-management-layout {
        grid-template-columns:minmax(0,1fr);
    }

    #ppi-highlight-panorama-list {
        display:none;
    }

    #ppi-highlight-panorama-select {
        display:block;
    }
}

@media(max-width:540px) {

    #ppi-tours-app .ppi-setup-tabs {
        display:grid!important;
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

/* END PPI HIGHLIGHT MANAGEMENT V2 */




/* PPI HIGHLIGHT SIDEBAR OVERFLOW V2.2 */

#ppi-tours-app #ppi-highlight-management-sidebar {
    min-width:0;
    max-width:100%;
    box-sizing:border-box;
}

#ppi-tours-app #ppi-highlight-panorama-list {
    width:100%;
    min-width:0;
    max-width:100%;
    box-sizing:border-box;

    overflow-x:hidden;
    overflow-y:auto;

    padding:3px;
}

#ppi-tours-app #ppi-highlight-panorama-list
.ppi-highlight-panorama-card {
    width:100%;
    min-width:0;
    max-width:100%;
    box-sizing:border-box;

    margin:0;
    flex-shrink:0;
    height:auto;
}

#ppi-tours-app #ppi-highlight-panorama-list
.ppi-highlight-panorama-card-text {
    min-width:0;
    overflow-wrap:anywhere;
}

/* END PPI HIGHLIGHT SIDEBAR OVERFLOW V2.2 */


/* PPI HIGHLIGHT DESIGN V1 */
#ppi-tours-app #ppi-highlight-design-preview {
  background:linear-gradient(160deg,#9db9ca 0%,#819c9f 40%,#526850 41%,#727e59 100%)!important;
  padding:6px;box-sizing:border-box;
}
#ppi-tours-app #ppi-highlight-design-preview .ppi-highlight-design-sample {
  display:flex;align-items:center;justify-content:center;gap:6px;
  max-width:100%;box-sizing:border-box;
  padding:6px 10px;border:1px solid rgba(255,255,255,.28);
  border-radius:20px;background:rgba(7,20,31,.65);color:#fff;
  box-shadow:0 3px 14px rgba(0,0,0,.32);font:600 11px/1.3 system-ui,sans-serif;
  white-space:nowrap;overflow:hidden;
}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="minimal"] .ppi-highlight-design-sample {
  border:0;border-radius:4px;background:rgba(0,0,0,.72);padding:4px 8px;box-shadow:none;
}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="minimal"] .ppi-highlight-design-arrow {display:none}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="card"] .ppi-highlight-design-sample {
  border-radius:9px;border-left:3px solid #fff;background:rgba(7,20,31,.85);padding:9px 10px;
}
/* END PPI HIGHLIGHT DESIGN V1 */


/* PPI ANCHORED HIGHLIGHT V2 */
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="anchored"] {
  position:relative;overflow:hidden;padding-bottom:48px;
}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="anchored"] .ppi-highlight-design-sample {
  position:relative;overflow:visible;border-radius:14px;max-width:100%;
}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="anchored"] .ppi-highlight-design-sample::before {
  content:"";
  position:absolute;
  top:100%;
  left:calc(50% - 18px);
  width:20px;
  height:38px;
  background:#d5dcdf;
  clip-path:polygon(
    90% 0,100% 0,35% 54%,
    12% 100%,0 100%,22% 53%
  );
}
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="anchored"] .ppi-highlight-design-sample::after {
  content:"";
  position:absolute;
  top:calc(100% + 35px);
  left:calc(50% - 16px);
  width:7px;
  height:7px;
  transform:translateX(-50%);
  border-radius:50%;
  background:#fff;
  box-shadow:0 0 0 2px #17242c;
}
/* END PPI ANCHORED HIGHLIGHT V2 */

/* PPI TOWN SIGN HIGHLIGHT V3 */

#ppi-tours-app .ppi-highlight-design-sample .ppi-sign-face {
  display:contents;
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"] {
  position:relative;
  overflow:hidden;
  padding-bottom:40px;
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample {
  position:relative;
  overflow:visible;
  z-index:1;
  background:transparent;
  border:2px solid #596367;
  border-radius:4px;
  padding:4px;
  box-shadow:0 2px 6px #0005;
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-sign-face {
  display:flex;
  align-items:center;
  gap:4px;
  padding:4px 7px;
  background:#f3ce47;
  color:#222;
  border:1px solid #292923;
  border-radius:2px;
  box-shadow:inset 0 0 0 2px #f3ce47,
             inset 0 0 0 3px #292923;
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::before,
#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::after {
  content:"";
  position:absolute;
  left:0;
  right:0;
  height:4px;
  background:linear-gradient(to right,
    transparent 19%,#aeb8ba 19%,#aeb8ba 23%,
    transparent 23%,transparent 77%,
    #aeb8ba 77%,#aeb8ba 81%,transparent 81%);
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::before {top:0}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::after {bottom:0}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]::after {
  content:"";
  position:absolute;
  left:calc(50% - 18px);
  bottom:9px;
  width:20px;
  height:38px;
  background:#d5dcdf;
  clip-path:polygon(
    90% 0,100% 0,35% 54%,
    12% 100%,0 100%,22% 53%
  );
}

#ppi-tours-app #ppi-highlight-design-preview[data-highlight-style="town-sign"]::before {
  content:"";
  position:absolute;
  bottom:6px;
  left:calc(50% - 21px);
  width:7px;
  height:7px;
  border-radius:50%;
  background:#fff;
  box-shadow:0 0 0 2px #263541;
  z-index:2;
}

/* END PPI TOWN SIGN HIGHLIGHT V3 */




/* PPI HIGHLIGHT QUICK ACTIONS V3 */

#ppi-tours-app .ppi-highlight-action-group {
    border:1px solid var(--color-border);
    border-radius:9px;
    padding:10px;
    min-width:0;
}

#ppi-tours-app .ppi-highlight-action-group > strong {
    display:block;
    margin-bottom:8px;
}

#ppi-tours-app .ppi-highlight-action-row {
    position:relative;
    border-top:1px solid var(--color-border);
    padding:12px 0;
    min-width:0;
}

#ppi-tours-app .ppi-highlight-action-row:last-child {
    padding-bottom:6px;
}

#ppi-tours-app .ppi-highlight-action-row summary {
    cursor:pointer;
    padding-inline-end:92px;
    min-width:0;
    font-weight:600;
}

#ppi-tours-app .ppi-highlight-action-name {
    overflow-wrap:anywhere;
}

#ppi-tours-app .ppi-highlight-action-description {
    display:block;
    font-size:11px;
    line-height:17px;
    font-weight:400;
    color:var(--color-text-maxcontrast);
    margin-top:3px;
}

#ppi-tours-app .ppi-highlight-quick-actions {
    position:absolute;
    inset-inline-end:0;
    top:9px;
    display:flex;
    align-items:center;
    gap:4px;
    height:28px;
}

#ppi-tours-app .ppi-highlight-quick-actions button {
    display:inline-flex!important;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
    width:27px!important;
    height:27px!important;
    min-width:0!important;
    min-height:0!important;
    padding:0!important;
    margin:0!important;
    border:0!important;
    border-radius:5px!important;
    background:transparent!important;
    color:var(--color-text-maxcontrast);
    box-shadow:none!important;
    font-size:13px;
    font-weight:600;
}

#ppi-tours-app .ppi-highlight-quick-actions button:hover {
    background:var(--color-background-hover)!important;
    color:var(--color-main-text);
}

#ppi-tours-app .ppi-highlight-quick-actions
.ppi-highlight-action-delete:hover {
    color:var(--color-error);
}

#ppi-tours-app .ppi-highlight-quick-actions input[type=checkbox] {
    appearance:auto!important;
    position:static!important;
    opacity:1!important;
    display:block!important;
    width:16px!important;
    height:16px!important;
    min-width:16px!important;
    margin:0 3px!important;
    padding:0!important;
    cursor:pointer;
    accent-color:var(--color-primary-element);
}

#ppi-tours-app .ppi-highlight-quick-actions
:focus-visible {
    outline:2px solid var(--color-primary-element);
    outline-offset:2px;
}

#ppi-tours-app .ppi-highlight-description-editor {
    padding-top:10px;
}

#ppi-tours-app .ppi-highlight-description-editor textarea {
    box-sizing:border-box;
    width:100%;
    resize:vertical;
}

#ppi-tours-app .ppi-highlight-description-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    flex-wrap:wrap;
    gap:5px;
    padding-top:5px;
}

#ppi-tours-app .ppi-highlight-description-footer small {
    margin-inline-end:auto;
    color:var(--color-text-maxcontrast);
}

@media(pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-inline-end:108px;
    }

    #ppi-tours-app .ppi-highlight-quick-actions button {
        width:34px!important;
        height:34px!important;
    }

    #ppi-tours-app .ppi-highlight-quick-actions {
        height:34px;
        top:8px;
    }
}

/* END PPI HIGHLIGHT QUICK ACTIONS V3 */



/* PPI HIGHLIGHT VISIBILITY V3.3 */

#ppi-tours-app .ppi-highlight-option {
    display:inline-flex!important;
    align-items:center;
    justify-content:center;
    flex:0 0 auto;
    gap:4px;
    width:auto!important;
    margin:0!important;
    padding:0!important;
    cursor:pointer;
    color:var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-highlight-option
+ .ppi-highlight-option {
    margin-inline-start:4px!important;
}

#ppi-tours-app .ppi-highlight-option svg {
    display:block;
    width:16px;
    height:16px;
    flex-shrink:0;
    pointer-events:none;
}

#ppi-tours-app .ppi-highlight-quick-actions
.ppi-highlight-option input[type=checkbox] {
    margin:0!important;
    flex-shrink:0;
}

#ppi-tours-app .ppi-highlight-action-row summary {
    padding-inline-end:150px;
}

#ppi-tours-app .ppi-highlight-action-description {
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}

@media(pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-inline-end:164px;
    }
}

/* END PPI HIGHLIGHT VISIBILITY V3.3 */



/* PPI HIGHLIGHT COMPACT HEADING V3.4 */

#ppi-tours-app #ppi-highlight-autosave-heading {
    display:flex!important;
    align-items:center;
    justify-content:flex-start!important;
    flex-wrap:wrap;
    gap:6px 12px!important;
}

#ppi-tours-app #ppi-highlight-autosave-heading h2 {
    margin:0!important;
    flex-shrink:0;
}

#ppi-tours-app #ppi-highlight-management-summary {
    display:inline-block;
    width:auto!important;
    margin:0!important;
    padding:0!important;
    font-size:12px;
    font-weight:400;
    color:var(--color-text-maxcontrast);
}

#ppi-tours-app #ppi-highlight-autosave-heading
> :not(h2):not(#ppi-highlight-management-summary) {
    margin-inline-start:auto!important;
}

/* END PPI HIGHLIGHT COMPACT HEADING V3.4 */



/* PPI START VIEW TOOLBAR V1.1 */

#ppi-tour-preview .ppi-preview-viewport {
    position:relative;
    isolation:isolate;
    width:100%;
    min-width:0;
}

/* Place the existing controls above the panorama.
   Keep the renderer and its pointer events separate. */

#ppi-tour-preview #ppi-preview-start-view-actions {
    position:absolute;
    inset-inline-end:12px;
    bottom:12px;
    z-index:20;
    display:flex;
    flex-direction:row;
    align-items:center;
    max-width:calc(100% - 24px);
    box-sizing:border-box;
    padding:5px;
    margin:0;
    border:1px solid rgba(255,255,255,.25);
    border-radius:10px;
    background:rgba(15,32,44,.76);
    box-shadow:0 3px 12px rgba(0,0,0,.32);
    backdrop-filter:blur(8px);
    touch-action:manipulation;
}

#ppi-tour-preview #ppi-preview-start-view-actions[hidden] {
    display:none!important;
}

#ppi-tour-preview .ppi-preview-start-view-buttons {
    display:flex;
    flex-wrap:nowrap;
    align-items:center;
    gap:6px;
    min-width:0;
    max-width:100%;
}

#ppi-tour-preview #ppi-preview-start-view-reset,
#ppi-tour-preview #ppi-preview-start-view-save {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
    height:34px;
    min-height:34px;
    margin:0!important;
    border:0!important;
    border-radius:6px;
    box-shadow:none;
    cursor:pointer;
}

#ppi-tour-preview #ppi-preview-start-view-reset {
    flex:0 0 34px;
    width:34px;
    min-width:34px;
    padding:0;
    background:rgba(255,255,255,.12);
    color:#fff;
    font-size:23px;
    line-height:1;
}

#ppi-tour-preview #ppi-preview-start-view-reset:hover:not(:disabled) {
    background:rgba(255,255,255,.24);
}

#ppi-tour-preview #ppi-preview-start-view-save {
    gap:7px;
    min-width:0;
    padding:0 12px;
    background:var(--color-primary-element,#006895);
    color:var(--color-primary-element-text,#fff);
    font-size:13px;
    font-weight:600;
}

#ppi-tour-preview #ppi-preview-start-view-save:hover:not(:disabled) {
    background:var(
        --color-primary-element-hover,
        var(--color-primary-element,#006895)
    );
}

#ppi-tour-preview #ppi-preview-start-view-save-label {
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}

#ppi-tour-preview .ppi-start-view-save-icon {
    flex-shrink:0;
}

#ppi-tour-preview #ppi-preview-start-view-save[data-feedback="success"]
.ppi-start-view-save-icon,

#ppi-tour-preview #ppi-preview-start-view-save[data-feedback="error"]
.ppi-start-view-save-icon {
    display:none;
}

#ppi-tour-preview #ppi-preview-start-view-save[data-feedback="error"] {
    background:#a52c2c;
    color:#fff;
}

#ppi-tour-preview #ppi-preview-start-view-save[data-feedback="busy"] {
    opacity:.8;
}

#ppi-tour-preview .ppi-preview-start-view-buttons button:disabled {
    cursor:default;
}

#ppi-tour-preview .ppi-preview-start-view-buttons button:focus-visible {
    outline:2px solid #fff;
    outline-offset:2px;
}

/* Keep the existing live status for assistive
   technologies, but remove its visual extra row. */

#ppi-tour-preview #ppi-preview-start-view-status {
    position:absolute!important;
    width:1px!important;
    height:1px!important;
    padding:0!important;
    margin:-1px!important;
    overflow:hidden!important;
    clip-path:inset(50%);
    white-space:nowrap!important;
    border:0!important;
}

/* Only the instructions remain below the panorama. */

#ppi-tour-preview .ppi-preview-info-row {
    grid-template-columns:minmax(0,1fr)!important;
    gap:0!important;
    margin:4px 0!important;
}

@media(max-width:620px) {

    #ppi-tour-preview #ppi-preview-start-view-actions {
        bottom:8px;
        inset-inline-end:8px;
        max-width:calc(100% - 16px);
    }

    #ppi-tour-preview #ppi-preview-start-view-save {
        font-size:12px;
        padding-inline:9px;
        gap:5px;
    }
}

@media(pointer:coarse) {

    #ppi-tour-preview #ppi-preview-start-view-reset,
    #ppi-tour-preview #ppi-preview-start-view-save {
        height:44px;
        min-height:44px;
    }

    #ppi-tour-preview #ppi-preview-start-view-reset {
        width:44px;
        min-width:44px;
        flex-basis:44px;
    }
}

/* END PPI START VIEW TOOLBAR V1.1 */



/* PPI INFOTAFEL V4.5 */

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="anchored"]
.ppi-highlight-design-sample {
    border-radius:5px!important;
}

/* END PPI INFOTAFEL V4.5 */



/* PPI REALISTIC TOWN SIGN V4.6 */

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"] {

    min-height:110px;
    padding-bottom:40px;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample {

    position:relative;
    box-sizing:border-box;

    width:min(90px,100%);
    height:auto;
    min-height:0;
    aspect-ratio:3/2;

    flex:0 0 auto;
    padding:0;

    background:transparent;
    border:2px solid #aeb8b6;
    border-top-color:#d6dcda;
    border-bottom-color:#65736f;
    border-radius:6px;

    overflow:visible;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-sign-face {

    position:absolute;
    inset:4px;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:5px;
    max-width:none;
    min-width:0;

    background:#ffbf00;
    color:#111;

    border:0;
    border-radius:3px;

    box-shadow:
        inset 0 0 0 2px #ffbf00,
        inset 0 0 0 3.5px #181818;

    font:700 11px/1.15
        "Bahnschrift",
        "DIN Alternate",
        Arial,sans-serif;

    text-align:center;
    white-space:normal;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-symbol,

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-arrow {

    display:none!important;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::before,

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample::after {

    height:4px;

    background:
        linear-gradient(
            90deg,#788682,#d9e0dc,#929f9b
        ) 23% 0 / 2px 100% no-repeat,

        linear-gradient(
            90deg,#788682,#d9e0dc,#929f9b
        ) 77% 0 / 2px 100% no-repeat;
}

/* END PPI REALISTIC TOWN SIGN V4.6 */



/* PPI COMPACT TOWN SIGN V4.7 */

#ppi-tours-app .ppi-town-sign-preview-excerpt {
    display:none;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-highlight-design-sample {

    width:90px;
    height:60px;
    min-height:0;
    aspect-ratio:3/2;

    border-radius:6px;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-sign-face {

    inset:3px;

    display:grid;
    grid-template-columns:minmax(0,1fr);
    grid-template-rows:minmax(0,55fr) minmax(0,45fr);

    justify-items:center;
    align-items:center;
    gap:0;

    padding:5px 4px;

    border-radius:3.5px;

    box-shadow:
        inset 0 0 0 1.6px #ffbf00,
        inset 0 0 0 2.9px #181818;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-town-sign-preview-title {

    grid-row:1;
    font-size:10px;
    font-weight:700;
    line-height:1.1;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-town-sign-preview-excerpt {

    grid-row:2;

    display:-webkit-box;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:2;

    font-size:4.5px;
    font-weight:500;
    line-height:1.15;

    white-space:normal;
    text-align:center;
    overflow:hidden;
    max-height:2.3em;
}

/* END PPI COMPACT TOWN SIGN V4.7 */



/* PPI NATURAL TOWN SIGN TEXT V4.9 */

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-town-sign-preview-title {

    font-size:12px;
    font-weight:700;
    line-height:1.1;
}

#ppi-tours-app
#ppi-highlight-design-preview[data-highlight-style="town-sign"]
.ppi-town-sign-preview-excerpt {

    font-size:6px;
    font-weight:500;
    line-height:1.15;
}

/* END PPI NATURAL TOWN SIGN TEXT V4.9 */



/* PPI PANORAMA HIGHLIGHT DESIGN V1 */

#ppi-tours-app .ppi-panorama-design-tile {
    display:flex;
    flex-direction:column;
    gap:2px;
    flex-shrink:0;
    min-width:0;
    width:100%;
    box-sizing:border-box;
    padding:3px;
    border:1px solid var(--color-border);
    border-radius:8px;
    background:var(--color-main-background);
}

#ppi-tours-app .ppi-panorama-design-tile[data-selected="true"] {
    border-color:var(--color-primary-element);
    box-shadow:inset 0 0 0 1px var(--color-primary-element);
    background:var(--color-background-hover);
}

#ppi-tours-app .ppi-panorama-design-tile
.ppi-highlight-panorama-card {
    border:0!important;
    box-shadow:none!important;
    background:transparent!important;
    margin:0!important;
    padding:4px;
}

#ppi-tours-app select.ppi-panorama-highlight-design {
    width:100%!important;
    min-width:0!important;
    max-width:100%;
    min-height:28px!important;
    height:28px;
    box-sizing:border-box;
    padding:3px 22px 3px 8px;
    margin:0!important;
    font-size:12px;
    border-radius:5px;
    cursor:pointer;
}

#ppi-tours-app .ppi-panorama-mobile-design {
    display:none;
}

@media(max-width:700px) {

    #ppi-tours-app .ppi-panorama-mobile-design {
        display:flex;
        flex-direction:column;
        gap:4px;
        margin-top:7px;
    }

    #ppi-tours-app .ppi-panorama-mobile-design > span {
        font-size:12px;
        color:var(--color-text-maxcontrast);
    }

    #ppi-tours-app select.ppi-panorama-highlight-design {
        min-height:44px!important;
        height:44px;
        font-size:14px;
    }
}

/* END PPI PANORAMA HIGHLIGHT DESIGN V1 */



/* PPI HIGHLIGHT DRAWER V1 */

#ppi-tour-preview .ppi-preview-viewport {
  --ppi-hd-panel:min(320px,54%);
  --ppi-hd-grip:18px;
  --ppi-hd-space:0px;
  --ppi-hd-motion:350ms cubic-bezier(.25,.8,.25,1);
}

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) {
  position:relative;
  overflow:hidden;
  isolation:isolate;
  border-radius:7px;
  background:#202830;
}

#ppi-tour-preview .ppi-preview-viewport[data-ppi-hd="open"] {
  --ppi-hd-space:calc(
    var(--ppi-hd-panel) + var(--ppi-hd-grip)
  );
}

/* The interactive WebGL area always matches
   the remaining visible panorama. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) #ppi-preview-sphere {
  width:calc(100% - var(--ppi-hd-space))!important;
  min-width:0!important;
  max-width:100%!important;
  margin-left:0!important;
  margin-right:auto!important;
  transition:width var(--ppi-hd-motion);
}

/* Drawer moves from behind the right frame. */

#ppi-tour-preview #ppi-highlight-drawer {
  position:absolute;
  z-index:30;
  top:0;
  bottom:0;
  right:0;
  width:calc(
    var(--ppi-hd-panel) + var(--ppi-hd-grip)
  );
  display:flex;
  align-items:center;
  transform:translateX(
    calc(100% - var(--ppi-hd-grip))
  );
  transition:transform var(--ppi-hd-motion);
  pointer-events:none;
}

#ppi-tour-preview #ppi-highlight-drawer[hidden] {
  display:none!important;
}

#ppi-tour-preview #ppi-highlight-drawer[data-open="true"] {
  transform:translateX(0);
}

/* Long ribbed handle. */

#ppi-tour-preview #ppi-highlight-drawer-grip {
  position:relative;
  flex:0 0 var(--ppi-hd-grip);
  width:var(--ppi-hd-grip)!important;
  min-width:var(--ppi-hd-grip)!important;
  max-width:var(--ppi-hd-grip)!important;
  height:85%;
  min-height:48px;
  margin:0!important;
  padding:0!important;
  border:1px solid rgba(255,255,255,.25)!important;
  border-right:0!important;
  border-radius:10px 0 0 10px!important;
  background:
    repeating-linear-gradient(
      to bottom,
      rgba(255,255,255,.10) 0px,
      rgba(255,255,255,.10) 1px,
      transparent 2px,
      transparent 5px
    ),
    linear-gradient(
      to right,
      #4a535c,
      #252e36
    )!important;
  box-shadow:
    -3px 0 8px rgba(0,0,0,.38),
    inset 1px 0 rgba(255,255,255,.15);
  color:#fff!important;
  display:flex;
  align-items:center;
  justify-content:center;
  pointer-events:auto;
  cursor:pointer;
  touch-action:manipulation;
}

#ppi-tour-preview #ppi-highlight-drawer-grip:hover {
  filter:brightness(1.25);
}

#ppi-tour-preview #ppi-highlight-drawer-grip:focus-visible {
  outline:2px solid #fff;
  outline-offset:-3px;
}

#ppi-tour-preview .ppi-highlight-drawer-arrow {
  display:grid;
  place-items:center;
  width:100%;
  height:34px;
  background:rgba(25,32,39,.75);
  color:white;
  font-size:23px;
  line-height:1;
  font-weight:600;
  pointer-events:none;
}

/* Compact drawer surface. */

#ppi-tour-preview #ppi-highlight-drawer-body {
  align-self:stretch;
  flex:1 1 auto;
  min-width:0;
  height:100%;
  box-sizing:border-box;
  overflow:hidden;
  background:rgba(27,34,42,.96);
  color:#f1f5f8;
  border-left:1px solid rgba(255,255,255,.22);
  box-shadow:-7px 0 18px rgba(0,0,0,.32);
  pointer-events:auto;
}

#ppi-tour-preview #ppi-highlight-drawer[data-open="false"]
#ppi-highlight-drawer-body {
  pointer-events:none;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-panel {
  box-sizing:border-box;
  height:100%;
  min-height:0;
  overflow-x:hidden;
  overflow-y:auto;
  overscroll-behavior:contain;
  touch-action:pan-y;
  padding:10px!important;
  margin:0!important;
  border:0!important;
  border-radius:0!important;
  background:transparent!important;
  color:#f1f5f8!important;
  scrollbar-width:thin;
  scrollbar-color:#65717d transparent;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-heading {
  display:block;
  font-size:13px;
  line-height:1.35;
  padding-bottom:8px;
  color:#fff;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div {
  padding:5px 3px!important;
  margin:3px 0;
  gap:4px!important;
  border:1px solid rgba(255,255,255,.10)!important;
  border-radius:6px;
  background:rgba(255,255,255,.045);
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div:hover {
  background:rgba(255,255,255,.09);
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div > span {
  font-size:12px;
  line-height:1.3;
  flex:1 1 96px!important;
  overflow-wrap:anywhere;
  color:#f1f5f8;
}

#ppi-tour-preview #ppi-highlight-drawer-body button {
  min-width:30px!important;
  min-height:30px!important;
  margin:0!important;
  padding:3px 7px!important;
  border-radius:5px!important;
  border:1px solid rgba(255,255,255,.09)!important;
  background:rgba(255,255,255,.10)!important;
  color:#fff!important;
  font-size:12px;
}

#ppi-tour-preview #ppi-highlight-drawer-body button:hover {
  background:rgba(255,255,255,.23)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body button:disabled {
  opacity:.45;
}

#ppi-tour-preview #ppi-highlight-drawer-body input {
  max-width:100%;
  box-sizing:border-box;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-edit {
  padding-bottom:8px;
  margin-bottom:8px;
  border-bottom:1px solid rgba(255,255,255,.16);
  font-size:12px;
  line-height:1.4;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-status {
  font-size:11px;
  color:#d5dde5;
  margin:6px 0 0;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list:empty::after {
  content:"Noch keine Highlights vorhanden.";
  display:block;
  font-size:12px;
  color:#c1cbd4;
  padding:8px 0;
}

/* Start-view buttons move with the drawer. */

#ppi-tour-preview .ppi-preview-viewport[data-ppi-hd="closed"]
#ppi-preview-start-view-actions {
  right:28px!important;
}

#ppi-tour-preview .ppi-preview-viewport[data-ppi-hd="open"]
#ppi-preview-start-view-actions {
  right:calc(var(--ppi-hd-space) + 10px)!important;
  max-width:calc(100% - var(--ppi-hd-space) - 20px);
}

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="closed"],
  [data-ppi-hd="open"]
) #ppi-preview-start-view-actions {
  transition:right var(--ppi-hd-motion);
}

/* Start hint: two short, subtle drawer movements. */

@keyframes ppiHighlightDrawerHint {
  0%,35%,50%,85%,100% {
    transform:translateX(
      calc(100% - var(--ppi-hd-grip))
    );
  }
  17.5%,67.5% {
    transform:translateX(
      calc(100% - var(--ppi-hd-grip) - 24px)
    );
  }
}

#ppi-tour-preview
#ppi-highlight-drawer.ppi-drawer-hint[data-open="false"] {
  animation:ppiHighlightDrawerHint
    1.4s ease-in-out .5s both;
}

/* Responsive and touch-friendly. */

@media(max-width:700px) {

  #ppi-tour-preview .ppi-preview-viewport {
    --ppi-hd-panel:min(320px,56%);
    --ppi-hd-grip:24px;
  }

  #ppi-tour-preview #ppi-highlight-drawer-body
  #ppi-preview-highlight-panel {
    padding:6px!important;
  }

  #ppi-tour-preview #ppi-highlight-drawer-body
  #ppi-preview-highlight-list > div > span {
    flex:1 0 100%!important;
  }

  #ppi-tour-preview #ppi-highlight-drawer-body button {
    min-width:36px!important;
    min-height:36px!important;
  }

  #ppi-tour-preview
  .ppi-preview-viewport[data-ppi-hd="open"]
  #ppi-preview-start-view-actions {
    flex-wrap:wrap;
    justify-content:flex-end;
  }

  #ppi-tour-preview
  .ppi-preview-viewport[data-ppi-hd="open"]
  #ppi-preview-start-view-save-label {
    display:none;
  }
}

@media(prefers-reduced-motion:reduce) {

  #ppi-tour-preview #ppi-highlight-drawer,
  #ppi-tour-preview .ppi-preview-viewport #ppi-preview-sphere,
  #ppi-tour-preview .ppi-preview-viewport #ppi-preview-start-view-actions {
    animation:none!important;
    transition:none!important;
  }
}

/* END PPI HIGHLIGHT DRAWER V1 */



/* PPI HIGHLIGHT DRAWER V1.1 */

/* 1. Originalen inneren Panoramarahmen
      auf den gesamten sichtbaren Bereich legen. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
)::after {
  content:"";
  position:absolute;
  inset:0;
  z-index:40!important;
  border-radius:inherit;
  box-shadow:
    inset 0 0 12px 3px rgba(0,0,0,.25),
    inset 0 0 2px 1px rgba(0,0,0,.15),
    inset 0 9px 14px -9px rgba(0,0,0,.42);
  pointer-events:none;
}

/* Doppelte Schatten vermeiden. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) #ppi-preview-sphere::after {
  display:none!important;
}


/* 2. Geschlossenes Schubfach komplett verbergen.
      Nur die Griffleiste bleibt sichtbar. */

#ppi-tour-preview #ppi-highlight-drawer {
  background:transparent!important;
  box-shadow:none!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body {
  visibility:visible;
  transition:visibility 0s;
}

#ppi-tour-preview
#ppi-highlight-drawer[data-open="false"]
#ppi-highlight-drawer-body {
  visibility:hidden;
  box-shadow:none!important;
  transition:visibility 0s linear 350ms;
  pointer-events:none!important;
}

#ppi-tour-preview
#ppi-highlight-drawer[data-open="true"]
#ppi-highlight-drawer-body {
  visibility:visible;
  transition:visibility 0s;
}

/* Beim Starthinweis nur den Griff bewegen. */

#ppi-tour-preview
#ppi-highlight-drawer.ppi-drawer-hint[data-open="false"]
#ppi-highlight-drawer-body {
  visibility:hidden!important;
  transition:none!important;
}


/* 3. Editorfenster an den Inhalt anpassen.
      Alte Platzreserve unterhalb der Galerie entfernen. */

#ppi-tour-preview .ppi-preview-window:has(
  .ppi-preview-viewport:is(
    [data-ppi-hd="open"],
    [data-ppi-hd="closed"]
  )
) {
  height:auto!important;
  padding-bottom:12px!important;
}

#ppi-tour-preview .ppi-preview-window:has(
  .ppi-preview-viewport:is(
    [data-ppi-hd="open"],
    [data-ppi-hd="closed"]
  )
) .ppi-preview-scroll {
  padding-bottom:0!important;
}

#ppi-tour-preview .ppi-preview-window:has(
  .ppi-preview-viewport:is(
    [data-ppi-hd="open"],
    [data-ppi-hd="closed"]
  )
) .ppi-preview-action-footer {
  padding-bottom:0!important;
  margin-bottom:0!important;
}

@media(prefers-reduced-motion:reduce) {
  #ppi-tour-preview #ppi-highlight-drawer-body {
    transition:none!important;
  }
}

/* END PPI HIGHLIGHT DRAWER V1.1 */



/* PPI HIGHLIGHT DRAWER LIGHT V1.2 */

/* Unified, light Nextcloud appearance. */

#ppi-tour-preview .ppi-preview-viewport {
  --ppi-hd-background:var(--color-main-background,#fff);
  --ppi-hd-text:var(--color-main-text,#222);
  --ppi-hd-secondary:var(--color-background-hover,#edf2f6);
  --ppi-hd-border:var(--color-border,#d6dfe5);
  --ppi-hd-button:var(--color-primary-element-light,#e4edf4);
  --ppi-hd-button-hover:var(--color-primary-element-light-hover,#d0e3ef);
}

/* =================================================
   PANORAMA EXTENDS BEHIND THE GRIP
   ================================================= */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) {
  background:var(--ppi-hd-background)!important;
}

#ppi-tour-preview
.ppi-preview-viewport[data-ppi-hd="open"]
#ppi-preview-sphere {
  width:calc(100% - var(--ppi-hd-panel))!important;
  border-top-right-radius:0!important;
  border-bottom-right-radius:0!important;
}

/* =================================================
   DRAWER SURFACE
   ================================================= */

#ppi-tour-preview #ppi-highlight-drawer {
  background:transparent!important;
  box-shadow:none!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body {
  background:var(--ppi-hd-background)!important;
  color:var(--ppi-hd-text)!important;
  border-left:1px solid var(--ppi-hd-border)!important;
  box-shadow:-4px 0 12px rgba(0,0,0,.13)!important;
  backdrop-filter:none!important;
}

/* No visible drawer surface when fully closed. */

#ppi-tour-preview
#ppi-highlight-drawer[data-open="false"]
#ppi-highlight-drawer-body {
  box-shadow:none!important;
  pointer-events:none!important;
}

/* The complete drawer moves during both hints. */

#ppi-tour-preview
#ppi-highlight-drawer.ppi-drawer-hint[data-open="false"]
#ppi-highlight-drawer-body {
  visibility:visible!important;
  transition:none!important;
  pointer-events:none!important;
}

/* =================================================
   LIGHT RIBBED GRIP
   ================================================= */

#ppi-tour-preview #ppi-highlight-drawer-grip {
  background:
    repeating-linear-gradient(
      to bottom,
      rgba(255,255,255,.62) 0px,
      rgba(255,255,255,.62) 1px,
      rgba(105,125,140,.13) 2px,
      transparent 4px,
      transparent 5px
    ),
    linear-gradient(
      to right,
      #d3dee6,
      #e7edf1
    )!important;

  border:1px solid #b9c8d3!important;
  border-right:0!important;
  border-radius:10px 0 0 10px!important;

  box-shadow:
    -2px 0 6px rgba(0,0,0,.18),
    inset 1px 0 rgba(255,255,255,.8);

  color:#344e60!important;
}

#ppi-tour-preview #ppi-highlight-drawer-grip:hover {
  filter:brightness(1.05);
}

#ppi-tour-preview .ppi-highlight-drawer-arrow {
  background:#e4ebf0!important;
  color:#344e60!important;
  font-weight:600;
}

#ppi-tour-preview #ppi-highlight-drawer-grip:focus-visible {
  outline:2px solid var(--color-primary-element,#00679e);
  outline-offset:-3px;
}

/* =================================================
   ORIGINAL HIGHLIGHT PANEL AND TEXT
   ================================================= */

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-panel {
  background:transparent!important;
  color:var(--ppi-hd-text)!important;

  scrollbar-color:
    var(--color-border-dark,#b6c4ce) transparent;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-heading {
  color:var(--ppi-hd-text)!important;
  font-weight:600;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div {
  color:var(--ppi-hd-text)!important;
  background:var(--ppi-hd-background)!important;
  border:1px solid var(--ppi-hd-border)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div:hover {
  background:var(--ppi-hd-secondary)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list > div > span {
  color:var(--ppi-hd-text)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-edit {
  color:var(--ppi-hd-text)!important;
  border-bottom-color:var(--ppi-hd-border)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-status {
  color:var(--color-text-maxcontrast,#586773)!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
#ppi-preview-highlight-list:empty::after {
  color:var(--color-text-maxcontrast,#586773)!important;
}

/* =================================================
   HIGHLIGHT BUTTONS
   ================================================= */

#ppi-tour-preview #ppi-highlight-drawer-body button {
  background:var(--ppi-hd-button)!important;
  color:#20465e!important;

  border:1px solid rgba(80,125,155,.12)!important;

  box-shadow:none!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
button:hover:not(:disabled) {
  background:var(--ppi-hd-button-hover)!important;
  color:#005b8f!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
button[aria-pressed="true"] {
  background:#00679e!important;
  color:#fff!important;
}

#ppi-tour-preview #ppi-highlight-drawer-body
button:disabled {
  opacity:.45;
}

/* Respect reduced motion. */

@media(prefers-reduced-motion:reduce) {

  #ppi-tour-preview #ppi-highlight-drawer {
    animation:none!important;
    transition:none!important;
  }
}

/* END PPI HIGHLIGHT DRAWER LIGHT V1.2 */



/* PPI HIGHLIGHT DRAWER FRAME V1.3 */

/* Fixed outer frame. Its dimensions do not
   depend on whether the drawer is open. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) {
  position:relative!important;
  width:100%!important;
  max-width:100%!important;
  min-width:0!important;
  box-sizing:border-box!important;
  overflow:hidden!important;
  isolation:isolate!important;
  border-radius:9px!important;
}

/* The interactive panorama is not a separate
   decorative frame anymore. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) #ppi-preview-sphere {
  border-radius:0!important;
  box-shadow:none!important;
}

/* Remove the old moving inner shadow. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
) #ppi-preview-sphere::after {
  display:none!important;
  content:none!important;
  box-shadow:none!important;
}

/* Drawer remains below the stationary frame. */

#ppi-tour-preview #ppi-highlight-drawer {
  z-index:30!important;
}

/* The fixed frame casts its shadow onto both
   the panorama and the complete drawer. */

#ppi-tour-preview .ppi-preview-viewport:is(
  [data-ppi-hd="open"],
  [data-ppi-hd="closed"]
)::after {
  content:""!important;
  display:block!important;
  position:absolute!important;
  inset:0!important;
  z-index:40!important;
  border-radius:inherit!important;

  box-shadow:
    inset 0 0 12px 3px rgba(0,0,0,.25),
    inset 0 0 2px 1px rgba(0,0,0,.15),
    inset 0 9px 14px -9px rgba(0,0,0,.42)
    !important;

  pointer-events:none!important;
}

/* END PPI HIGHLIGHT DRAWER FRAME V1.3 */



/* PPI PANORAMA EDITOR HELP V1 */

#ppi-tour-preview #ppi-preview-status:empty {
  display:none!important;
  margin:0!important;
  padding:0!important;
}

#ppi-tour-preview .ppi-preview-body:has(
  > #ppi-preview-status:empty
) {
  padding-bottom:0!important;
}

#ppi-tour-preview
.ppi-preview-info-text:has(
  > #ppi-preview-status:only-child:empty
) {
  display:none!important;
}

#ppi-tour-preview
.ppi-preview-info-row:has(
  > .ppi-preview-info-text:only-child
  > #ppi-preview-status:only-child:empty
) {
  display:none!important;
  margin:0!important;
  padding:0!important;
}

#ppi-tour-preview .ppi-preview-header-actions {
  display:flex;
  align-items:center;
  justify-content:flex-end;
  flex:0 0 auto;
  gap:6px;
  margin-left:auto;
}

#ppi-tour-preview .ppi-preview-header-actions
#ppi-preview-close {
  max-width:none!important;
}

#ppi-tour-preview #ppi-preview-help-button {
  display:inline-flex!important;
  align-items:center;
  justify-content:center;
  gap:6px;
  flex:0 0 auto!important;
  white-space:nowrap;
}

#ppi-tour-preview #ppi-preview-help-dialog:not([open]) {
  display:none!important;
}

#ppi-tour-preview #ppi-preview-help-dialog[open] {
  position:fixed;
  inset:0;
  display:flex;
  flex-direction:column;
  box-sizing:border-box;
  width:min(820px,calc(100vw - 28px));
  max-width:calc(100vw - 28px);
  max-height:calc(100dvh - 40px);
  margin:auto;
  padding:0;
  border:1px solid var(--color-border,#ccc);
  border-radius:12px;
  overflow:hidden;
  color:var(--color-main-text,#222);
  background:var(--color-main-background,#fff);
  box-shadow:0 15px 60px rgba(0,0,0,.4);
}

#ppi-preview-help-dialog::backdrop {
  background:rgba(0,0,0,.5);
}

#ppi-preview-help-dialog .ppi-editor-help-header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex:0 0 auto;
  gap:12px;
  padding:16px 20px;
  border-bottom:1px solid var(--color-border,#ddd);
}

#ppi-preview-help-dialog h2 {
  margin:0;
  font-size:19px;
  line-height:1.35;
  color:var(--color-main-text,#222);
}

#ppi-preview-help-dialog .ppi-editor-help-header p {
  margin:3px 0 0!important;
  font-size:12px;
}

#ppi-preview-help-dialog #ppi-preview-help-close {
  width:36px;
  min-width:36px;
  height:36px;
  padding:0;
  font-size:24px;
}

#ppi-preview-help-dialog .ppi-editor-help-scroll {
  flex:1 1 auto;
  min-height:0;
  overflow:auto;
  overscroll-behavior:contain;
  padding:14px 20px;
  touch-action:pan-y;
}

#ppi-preview-help-dialog .ppi-editor-help-scroll p,
#ppi-preview-help-dialog .ppi-editor-help-scroll li,
#ppi-preview-help-dialog .ppi-editor-help-scroll dd {
  color:var(--color-main-text,#222);
  font-size:13px;
  line-height:1.65;
}

#ppi-preview-help-dialog .ppi-editor-help-intro {
  margin:0 0 16px!important;
}

#ppi-preview-help-dialog .ppi-editor-help-topic {
  border:1px solid var(--color-border,#ddd);
  border-radius:8px;
  margin:0 0 10px;
  overflow:hidden;
}

#ppi-preview-help-dialog .ppi-editor-help-topic > summary {
  padding:12px 14px;
  background:var(--color-background-hover,#f1f3f5);
  color:var(--color-main-text,#222);
  font-size:14px;
  font-weight:600;
  cursor:pointer;
}

#ppi-preview-help-dialog .ppi-editor-help-content {
  padding:14px;
  font-size:13px;
  line-height:1.6;
}

#ppi-preview-help-dialog .ppi-editor-help-content p {
  margin:8px 0!important;
}

#ppi-preview-help-dialog .ppi-editor-help-graphic {
  display:block;
  width:100%;
  max-width:520px;
  height:auto;
  margin:5px auto 16px;
  border-radius:6px;
}

#ppi-preview-help-dialog .ppi-editor-help-content ol {
  list-style:decimal;
  padding-left:25px;
  margin:12px 0;
}

#ppi-preview-help-dialog dt {
  font-size:13px;
  font-weight:600;
  margin-top:12px;
}

#ppi-preview-help-dialog dd {
  margin:3px 0 8px 12px;
}

#ppi-preview-help-dialog .ppi-editor-help-note {
  padding:12px;
  margin:12px 0;
  border-left:3px solid var(--color-primary-element,#00679e);
  background:var(--color-background-hover,#f1f3f5);
  border-radius:4px;
  font-size:13px;
  line-height:1.6;
}

#ppi-preview-help-dialog .ppi-editor-help-examples {
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:7px;
  margin:12px 0;
}

#ppi-preview-help-dialog .ppi-editor-help-examples > div {
  padding:10px 6px;
  border:1px solid var(--color-border,#ddd);
  border-radius:6px;
  text-align:center;
  font-size:11px;
}

#ppi-preview-help-dialog .ppi-editor-help-examples strong {
  display:block;
  font-size:22px;
}

#ppi-preview-help-dialog .ppi-editor-help-action {
  display:flex;
  align-items:flex-start;
  gap:12px;
  padding:10px 0;
  border-bottom:1px solid var(--color-border,#ddd);
}

#ppi-preview-help-dialog .ppi-editor-help-action > span {
  flex:0 0 36px;
  display:grid;
  place-items:center;
  width:36px;
  height:36px;
  border-radius:5px;
  font-size:18px;
  color:#20465e;
  background:#e4edf4;
}

#ppi-preview-help-dialog .ppi-editor-help-action p {
  margin:3px 0!important;
}

#ppi-preview-help-dialog .ppi-editor-help-table {
  width:100%;
  border-collapse:collapse;
  font-size:12px;
  margin:12px 0;
}

#ppi-preview-help-dialog .ppi-editor-help-table th,
#ppi-preview-help-dialog .ppi-editor-help-table td {
  padding:8px;
  border-bottom:1px solid var(--color-border,#ddd);
  text-align:left;
}

#ppi-preview-help-dialog .ppi-editor-help-table th {
  background:var(--color-background-hover,#f1f3f5);
}

#ppi-preview-help-dialog .ppi-editor-help-table td:nth-child(1),
#ppi-preview-help-dialog .ppi-editor-help-table td:nth-child(2) {
  text-align:center;
}

#ppi-preview-help-dialog .ppi-editor-help-footer {
  display:flex;
  flex:0 0 auto;
  justify-content:flex-end;
  padding:12px 20px;
  border-top:1px solid var(--color-border,#ddd);
}

@media(max-width:600px) {

  #ppi-tour-preview #ppi-preview-help-button {
    padding:5px 8px;
  }

  #ppi-tour-preview #ppi-preview-help-button span {
    display:none;
  }

  #ppi-tour-preview #ppi-preview-help-dialog[open] {
    width:calc(100vw - 12px);
    max-width:calc(100vw - 12px);
    max-height:calc(100dvh - 16px);
  }

  #ppi-preview-help-dialog .ppi-editor-help-scroll,
  #ppi-preview-help-dialog .ppi-editor-help-header,
  #ppi-preview-help-dialog .ppi-editor-help-footer {
    padding:10px;
  }
}

/* END PPI PANORAMA EDITOR HELP V1 */



/* PPI PREVIEW DELETE ICON V1.1 */

#ppi-highlight-drawer-body
button[aria-label="Highlight löschen"] {
  display:inline-flex!important;
  align-items:center;
  justify-content:center;
}

#ppi-highlight-drawer-body
button[aria-label="Highlight löschen"] svg {
  display:block;
  width:16px;
  height:16px;
  flex-shrink:0;
  pointer-events:none;
}

#ppi-preview-help-dialog
.ppi-editor-help-action > span > svg {
  display:block;
  width:20px;
  height:20px;
}

/* END PPI PREVIEW DELETE ICON V1.1 */



/* PPI HIGHLIGHT MANAGEMENT LAYOUT V2 */

/* Reduce vertical space above both columns. */

#ppi-step-highlights
#ppi-highlight-autosave-heading {
  margin-bottom:4px!important;
}

#ppi-step-highlights
#ppi-highlight-management-layout {
  margin-top:6px!important;
  gap:12px;
}

#ppi-step-highlights
#ppi-highlight-management-sidebar {
  padding:8px;
}

#ppi-step-highlights
#ppi-highlight-management-sidebar > strong {
  margin-bottom:6px;
}

/* Compact panorama cards. */

#ppi-step-highlights
#ppi-highlight-panorama-list {
  gap:6px;
}

#ppi-step-highlights
.ppi-panorama-design-tile {
  gap:0;
  padding:2px;
}

#ppi-step-highlights
.ppi-highlight-panorama-card {
  padding:6px!important;
  align-items:center;
}

#ppi-step-highlights
.ppi-highlight-panorama-card-text {
  display:flex;
  flex-direction:column;
  gap:2px;
  min-width:0;
}

#ppi-step-highlights
.ppi-highlight-panorama-card-count {
  margin-top:0;
  line-height:1.35;
}

#ppi-step-highlights
.ppi-highlight-panorama-card-design {
  display:block;
  min-width:0;
  font-size:11px;
  font-weight:400;
  line-height:1.35;
  overflow-wrap:anywhere;
  color:var(--color-text-maxcontrast,#555);
}

/* Right: title and design selection in one row. */

#ppi-step-highlights
#ppi-design-highlight-information {
  padding:10px!important;
}

#ppi-step-highlights
.ppi-highlight-detail-header {
  display:grid;
  grid-template-columns:
    minmax(0,1fr) minmax(150px,240px);
  align-items:start;
  gap:12px;
  margin:0 0 8px;
}

#ppi-step-highlights
.ppi-highlight-detail-description {
  min-width:0;
}

#ppi-step-highlights
.ppi-highlight-detail-description h3 {
  margin:0 0 4px!important;
  overflow-wrap:anywhere;
}

#ppi-step-highlights
.ppi-highlight-detail-description p {
  margin:0!important;
  font-size:12px;
  line-height:1.4;
}

#ppi-step-highlights
.ppi-highlight-detail-design {
  display:flex;
  flex-direction:column;
  gap:4px;
  min-width:0;
  margin:0;
}

#ppi-step-highlights
.ppi-highlight-detail-design > span {
  font-size:12px;
  font-weight:600;
}

#ppi-step-highlights
.ppi-highlight-detail-design select {
  display:block!important;
  box-sizing:border-box;
  width:100%;
  min-width:0;
  max-width:100%;
  min-height:34px;
  margin:0!important;
  padding:4px 8px;
  font-size:12px;
  border-radius:6px;
}

/* Responsive: keep the selection accessible
   without squeezing the filename. */

@media(max-width:900px) {

  #ppi-step-highlights
  .ppi-highlight-detail-header {
    grid-template-columns:minmax(0,1fr);
    gap:6px;
  }

  #ppi-step-highlights
  .ppi-highlight-detail-design {
    width:100%;
  }
}

@media(max-width:700px) {

  #ppi-step-highlights
  .ppi-highlight-detail-design select {
    min-height:44px;
    font-size:14px;
  }
}

/* END PPI HIGHLIGHT MANAGEMENT LAYOUT V2 */


/* PPI HIGHLIGHT THUMBNAILS V1 */

#ppi-tours-app .ppi-highlight-thumbnail-summary {

  display:inline-flex;
  align-items:center;
  flex-wrap:wrap;
  gap:9px;

  width:calc(100% - 16px);
  min-width:0;

  vertical-align:middle;
}

#ppi-tours-app .ppi-highlight-thumbnail {

  display:inline-flex;
  align-items:center;
  justify-content:center;

  box-sizing:border-box;

  flex:0 0 96px;

  width:96px;
  height:54px;

  border-radius:6px;
  overflow:hidden;

  background:var(--color-background-dark);
  color:var(--color-text-maxcontrast);

  font-size:18px;

  box-shadow:inset 0 0 5px rgba(0,0,0,.12);
}

#ppi-tours-app .ppi-highlight-thumbnail canvas {

  display:block;

  width:100%;
  height:100%;

  pointer-events:none;
}

#ppi-tours-app .ppi-highlight-thumbnail-text {

  display:block;

  flex:1 1 90px;

  min-width:0;
  overflow-wrap:anywhere;
}

#ppi-tours-app .ppi-highlight-thumbnail-text
.ppi-highlight-action-name {

  display:block;
}

#ppi-tours-app .ppi-highlight-thumbnail-text
.ppi-highlight-action-description {

  white-space:normal;
}

@media(max-width:700px){

  #ppi-tours-app .ppi-highlight-action-row summary {

    padding-inline-end:0;
  }

  #ppi-tours-app .ppi-highlight-action-row
  .ppi-highlight-quick-actions {

    position:static;

    justify-content:flex-end;

    margin-top:5px;
  }
}

/* END PPI HIGHLIGHT THUMBNAILS V1 */


/* PPI HIGHLIGHT THUMBNAIL SHADOW V1.1 */

#ppi-tours-app .ppi-highlight-panorama-card img,
#ppi-tours-app .ppi-highlight-thumbnail {
    box-shadow: 0 2px 6px rgba(0,0,0,.24);
}

/* END PPI HIGHLIGHT THUMBNAIL SHADOW V1.1 */


/* PPI INDIVIDUAL HIGHLIGHT DESIGN V1 */

#ppi-tours-app .ppi-individual-highlight-design {
    display:flex;
    align-items:center;
    justify-content:flex-start;
    flex-wrap:wrap;
    gap:6px;
    margin-top:6px;
    min-width:0;
    font-size:11px;
    color:var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-individual-highlight-design select {
    box-sizing:border-box;
    min-width:0;
    width:auto;
    max-width:100%;
    min-height:30px;
    height:30px;
    padding-block:2px;
    font-size:12px;
}

#ppi-tours-app
.ppi-individual-highlight-design[data-individual="true"] select {
    border-color:var(--color-primary-element);
}

@media(pointer:coarse) {
    #ppi-tours-app .ppi-individual-highlight-design select {
        min-height:44px;
        height:44px;
    }
}

/* END PPI INDIVIDUAL HIGHLIGHT DESIGN V1 */


/* PPI INDIVIDUAL HIGHLIGHT LAYOUT V1.1 */

#ppi-tours-app .ppi-highlight-action-row {
    display:grid;
    grid-template-columns:minmax(0,1fr) 150px;
    align-items:start;
    gap:10px;
}

#ppi-tours-app .ppi-highlight-action-row > details {
    min-width:0;
}

#ppi-tours-app .ppi-highlight-action-row summary {
    padding-inline-end:0;
}

#ppi-tours-app .ppi-highlight-right-controls {
    display:flex;
    flex-direction:column;
    align-items:stretch;
    gap:3px;
    min-width:0;
}

#ppi-tours-app .ppi-highlight-right-controls
.ppi-highlight-quick-actions {
    position:static;
    justify-content:flex-end;
    margin:0;
    height:27px;
}

#ppi-tours-app .ppi-highlight-right-controls
.ppi-individual-highlight-design {
    display:block;
    width:100%;
    margin:0;
    padding:0;
}

#ppi-tours-app .ppi-highlight-right-controls
.ppi-individual-highlight-design > span {
    display:none;
}

#ppi-tours-app .ppi-highlight-right-controls
.ppi-individual-highlight-design select {
    box-sizing:border-box;
    display:block;
    width:100%!important;
    min-width:0!important;
    max-width:100%;
    height:27px;
    min-height:27px;
    margin:0;
    padding-block:0;
    font-size:11px;
    border-radius:5px;
}

@media(pointer:coarse) {

    #ppi-tours-app .ppi-highlight-action-row {
        grid-template-columns:minmax(0,1fr) 164px;
    }

    #ppi-tours-app .ppi-highlight-right-controls
    .ppi-highlight-quick-actions {
        height:34px;
    }

    #ppi-tours-app .ppi-highlight-right-controls
    .ppi-individual-highlight-design select {
        height:44px;
        min-height:44px;
    }
}

@media(max-width:480px) {

    #ppi-tours-app .ppi-highlight-action-row {
        grid-template-columns:minmax(0,1fr);
        gap:5px;
    }

    #ppi-tours-app .ppi-highlight-right-controls {
        width:164px;
        justify-self:end;
    }
}

/* END PPI INDIVIDUAL HIGHLIGHT LAYOUT V1.1 */


/* PPI HIGHLIGHT DESCRIPTION FULL WIDTH V1.2 */

#ppi-tours-app .ppi-highlight-action-row {
    position:relative;
    display:block;
    --ppi-highlight-controls-width:150px;
}

#ppi-tours-app .ppi-highlight-action-row > details {
    box-sizing:border-box;
    width:100%;
    min-width:0;
}

#ppi-tours-app .ppi-highlight-action-row summary {
    box-sizing:border-box;
    min-height:60px;
    padding-inline-end:
        calc(var(--ppi-highlight-controls-width) + 10px);
}

#ppi-tours-app .ppi-highlight-right-controls {
    position:absolute;
    top:10px;
    right:0;
    width:var(--ppi-highlight-controls-width);
}

#ppi-tours-app .ppi-highlight-description-editor {
    box-sizing:border-box;
    width:100%;
    max-width:none;
    min-width:0;
    margin-top:10px;
}

#ppi-tours-app .ppi-highlight-description-editor textarea {
    box-sizing:border-box;
    width:100%!important;
    max-width:100%;
    min-width:0;
    min-height:110px;
    resize:vertical;
}

#ppi-tours-app .ppi-highlight-description-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    flex-wrap:wrap;
    gap:8px;
    width:100%;
}

#ppi-tours-app .ppi-highlight-description-footer small {
    margin-inline-end:auto;
}

@media(pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row {
        --ppi-highlight-controls-width:164px;
    }

    #ppi-tours-app .ppi-highlight-action-row summary {
        min-height:84px;
    }
}

@media(max-width:480px) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-inline-end:0;
        padding-bottom:65px;
    }

    #ppi-tours-app .ppi-highlight-right-controls {
        top:68px;
    }
}

@media(max-width:480px) and (pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-bottom:90px;
    }
}

/* END PPI HIGHLIGHT DESCRIPTION FULL WIDTH V1.2 */


/* PPI HIGHLIGHT LAYOUT V1.3 */

/* Einheitlicher, weicher Schlagschatten. */

#ppi-tours-app .ppi-highlight-panorama-card img,
#ppi-tours-app .ppi-highlight-thumbnail {
    box-shadow:0 2px 6px rgba(0,0,0,.16)!important;
    filter:none!important;
}

/* Doppelte Schatten und helle Saeume vermeiden. */

#ppi-tours-app .ppi-highlight-thumbnail canvas {
    box-shadow:none!important;
    filter:none!important;
    background:transparent!important;
}

#ppi-tours-app .ppi-highlight-thumbnail[data-state="ready"] {
    background:transparent!important;
}

/* Kompakter Abstand zwischen Kopfzeile und Textfeld. */

#ppi-tours-app .ppi-highlight-action-row summary {
    min-height:54px;
    padding-block-start:0;
    padding-block-end:0;
    margin-bottom:0;
}

#ppi-tours-app .ppi-highlight-description-editor {
    margin-top:4px!important;
    padding-top:0!important;
}

#ppi-tours-app .ppi-highlight-description-editor textarea {
    margin-top:0!important;
}

/* Bedienflaechen auf Touchgeraeten erhalten. */

@media(pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        min-height:84px;
    }
}

/* Platz fuer Schnellaktionen auf schmalen Displays. */

@media(max-width:480px) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        min-height:60px;
        padding-bottom:65px;
    }
}

@media(max-width:480px) and (pointer:coarse) {
    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-bottom:90px;
    }
}

/* END PPI HIGHLIGHT LAYOUT V1.3 */


/* PPI FEEDBACK SUPPORT V1 */

#ppi-preview-help-dialog .ppi-editor-help-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
}

#ppi-preview-help-dialog .ppi-feedback-support {
    display:flex;
    align-items:center;
    gap:10px;
    min-width:0;
    max-width:100%;
    padding:8px;
    border-radius:var(--border-radius,6px);
    color:var(--color-main-text);
    text-decoration:none;
    transition:background-color .2s ease;
}

#ppi-preview-help-dialog .ppi-feedback-support:hover,
#ppi-preview-help-dialog .ppi-feedback-support:focus-visible {
    background:var(--color-background-hover);
}

#ppi-preview-help-dialog .ppi-feedback-support:focus-visible {
    outline:2px solid var(--color-primary-element);
    outline-offset:2px;
}

#ppi-preview-help-dialog .ppi-feedback-support svg {
    flex-shrink:0;
}

#ppi-preview-help-dialog .ppi-feedback-support-text {
    display:flex;
    flex-direction:column;
    min-width:0;
    gap:3px;
}

#ppi-preview-help-dialog .ppi-feedback-support-text strong {
    font-size:13px;
    line-height:1.4;
}

#ppi-preview-help-dialog .ppi-feedback-support-text small {
    font-size:11px;
    color:var(--color-text-maxcontrast);
}

@media(max-width:600px) {

    #ppi-preview-help-dialog .ppi-feedback-support {
        width:100%;
        box-sizing:border-box;
    }

    #ppi-preview-help-dialog #ppi-preview-help-done {
        margin-inline-start:auto;
    }
}

/* END PPI FEEDBACK SUPPORT V1 */



/* PPI FEEDBACK HEADER V1 */

#ppi-tours-app #ppi-feedback-header {
    position:relative;
    display:flex;
    flex:0 0 43px;
    align-items:center;
    width:43px;
}

#ppi-tours-app #ppi-feedback-open {
    box-sizing:border-box;
    display:grid;
    place-items:center;
    width:43px;
    height:43px;
    min-width:43px;
    margin:0;
    padding:0;
    border-radius:10px;
    border:1px solid var(--color-border);
    background:var(--color-main-background);
    color:var(--color-text-maxcontrast);
    cursor:pointer;
    transition:background-color .2s ease;
}

#ppi-tours-app #ppi-feedback-open:hover,
#ppi-tours-app #ppi-feedback-open[aria-expanded="true"] {
    background:var(--color-background-hover);
    color:var(--color-main-text);
}

#ppi-tours-app #ppi-feedback-open:focus-visible {
    outline:2px solid var(--color-primary-element);
    outline-offset:2px;
}

#ppi-tours-app #ppi-feedback-panel {
    position:absolute;
    top:calc(100% + 10px);
    right:0;
    z-index:100;
    box-sizing:border-box;
    width:285px;
    max-width:calc(100vw - 32px);
    padding:10px;
    border:1px solid var(--color-border);
    border-radius:12px;
    background:var(--color-main-background);
    color:var(--color-main-text);
    box-shadow:0 6px 24px rgba(0,0,0,.18);
    animation:ppiFeedbackOpenV1 .18s ease-out;
}

#ppi-tours-app #ppi-feedback-panel[hidden] {
    display:none!important;
}

#ppi-tours-app #ppi-feedback-title {
    display:block;
    padding:8px 10px;
    font-size:14px;
}

#ppi-tours-app #ppi-feedback-panel a {
    display:flex;
    align-items:center;
    gap:10px;
    min-height:44px;
    box-sizing:border-box;
    padding:9px 10px;
    border-radius:7px;
    text-decoration:none;
    color:var(--color-main-text);
    font-size:13px;
    line-height:1.4;
}

#ppi-tours-app #ppi-feedback-panel a:hover,
#ppi-tours-app #ppi-feedback-panel a:focus-visible {
    background:var(--color-background-hover);
}

#ppi-tours-app #ppi-feedback-panel a svg {
    flex-shrink:0;
    width:19px;
    height:19px;
    fill:none;
    stroke:currentColor;
    stroke-width:1.7;
    stroke-linecap:round;
    stroke-linejoin:round;
}

#ppi-tours-app #ppi-feedback-panel a span {
    flex:1;
    min-width:0;
}

#ppi-tours-app #ppi-feedback-panel
a svg.ppi-feedback-external {
    width:14px;
    height:14px;
    opacity:.55;
}

#ppi-tours-app .ppi-feedback-divider {
    height:1px;
    margin:6px 3px;
    background:var(--color-border);
}

#ppi-tours-app .ppi-feedback-footer {
    display:flex;
    flex-direction:column;
    gap:4px;
    padding:8px 10px;
    font-size:11px;
    color:var(--color-text-maxcontrast);
}

#ppi-tours-app .ppi-feedback-footer strong {
    font-size:12px;
}

@keyframes ppiFeedbackOpenV1 {
    from {
        opacity:0;
        transform:translateY(-5px);
    }
    to {
        opacity:1;
        transform:translateY(0);
    }
}

@media(prefers-reduced-motion:reduce) {
    #ppi-tours-app #ppi-feedback-panel {
        animation:none;
    }
}

/* END PPI FEEDBACK HEADER V1 */

</style>

<style>
/* PPI VISITOR STATISTICS UI V1 */

#ppi-global-settings-dialog .ppi-global-visitor-fields {
    min-width: 0;
    display: grid;
    gap: 10px;
}

#ppi-global-settings-dialog .ppi-global-visitor-fields label {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    cursor: pointer;
}

#ppi-global-settings-dialog .ppi-global-visitor-fields input[type=checkbox] {
    flex-shrink: 0;
    margin: 0;
}

#ppi-global-settings-dialog .ppi-visitor-options {
    display: grid;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px solid var(--color-border);
}

#ppi-global-settings-dialog .ppi-visitor-options label:has(input:disabled),
#ppi-global-settings-dialog .ppi-visitor-options:has(select:disabled)
.ppi-visitor-retention-label {
    opacity: .5;
    cursor: default;
}

#ppi-global-settings-dialog .ppi-visitor-retention-label {
    margin-top: 4px;
    font-weight: 600;
}

#ppi-global-settings-dialog #ppi-visitor-retention {
    width: 100%;
    max-width: 320px;
    min-height: 38px;
    box-sizing: border-box;
    background: var(--color-main-background);
    color: var(--color-main-text);
    border: 1px solid var(--color-border);
    border-radius: 8px;
}

#ppi-global-settings-dialog .ppi-visitor-privacy {
    margin: 4px 0 0;
    padding-top: 10px;
    border-top: 1px solid var(--color-border);
    font-size: 12px;
    line-height: 1.5;
    color: var(--color-text-maxcontrast);
}

#ppi-global-settings-dialog .ppi-visitor-development-note {
    font-size: 12px;
    line-height: 1.5;
    color: var(--color-text-maxcontrast);
}

/* END PPI VISITOR STATISTICS UI V1 */


/* PPI GRAPH PANORAMA INFORMATION V1 */

#ppi-tours-app .ppi-tour-graph-thumb,
#ppi-tours-app .ppi-mobile-pano-photo {

    position:relative;
    isolation:isolate;
}

#ppi-tours-app .ppi-graph-information {

    position:absolute;

    top:6px;
    right:0;

    z-index:2;

    display:inline-flex;
    align-items:center;
    justify-content:center;

    gap:7px;
    padding:3px 8px;

    box-sizing:border-box;

    color:var(--color-text-maxcontrast);

    background:var(--color-main-background);

    border:0;
    border-radius:5px 0 0 5px;

    box-shadow:0 2px 5px rgba(0,0,0,.24);

    backdrop-filter:none;

    font-size:11px;
    font-weight:600;
    line-height:1.2;

    white-space:nowrap;

    transition:none!important;
    animation:none!important;
}

#ppi-tours-app .ppi-graph-information-item {

    display:inline-flex;
    align-items:center;
    justify-content:center;

    gap:3px;

    color:var(--color-text-maxcontrast);

    transition:none!important;
    animation:none!important;
}

#ppi-tours-app .ppi-graph-information-icon {

    font-size:13px;
    font-weight:600;
    line-height:1;
}

#ppi-tours-app
.ppi-graph-information-item[data-type="highlights"]
.ppi-graph-information-icon {

    color:#c89a22;
}

#ppi-tours-app .ppi-graph-information-value {

    font-variant-numeric:tabular-nums;
    color:var(--color-text-maxcontrast);
}

/* Der vorhandene innere Schatten bleibt
   oberhalb der Informationsleiste. */

#ppi-tours-app .ppi-tour-graph-thumb::after {

    z-index:3!important;
    pointer-events:none!important;
}

/* END PPI GRAPH PANORAMA INFORMATION V1 */



/* PPI GRAPH PANORAMA INFORMATION V2 */

#ppi-tours-app .ppi-graph-information-stack {

    position:absolute;

    right:0;
    bottom:6px;
    top:auto;

    z-index:2;

    display:flex;
    flex-direction:column;
    align-items:flex-end;

    gap:5px;

    margin:0;
    padding:0;

    transition:none!important;
    animation:none!important;
}

#ppi-tours-app
.ppi-graph-information-stack
.ppi-graph-information {

    position:relative!important;

    top:auto!important;
    right:auto!important;
    bottom:auto!important;
    left:auto!important;

    display:inline-flex;
    align-items:center;
    justify-content:center;

    gap:9px;

    padding:3px 8px!important;

    min-height:24px;
    box-sizing:border-box;

    background:var(--color-main-background);

    color:var(--color-text-maxcontrast);

    border:0!important;
    border-radius:5px 0 0 5px!important;

    font-size:13px!important;
    font-weight:600;
    line-height:1.2;

    white-space:nowrap;

    transition:none!important;
    animation:none!important;
}

#ppi-tours-app
.ppi-graph-information-stack
.ppi-graph-information-item {

    gap:4px;
    color:var(--color-text-maxcontrast);
}

#ppi-tours-app
.ppi-graph-information-stack
.ppi-graph-information-icon {

    font-size:16px!important;
    line-height:1;
}

#ppi-tours-app
.ppi-graph-information-stack
.ppi-graph-information-value {

    font-size:13px!important;
    color:var(--color-text-maxcontrast);

    font-variant-numeric:tabular-nums;
}

#ppi-tours-app
.ppi-graph-information-highlights
.ppi-graph-information-icon {

    font-size:17px!important;
    color:#c89a22;
}

/* Innerer Bildschatten ueber beiden Elementen */

#ppi-tours-app .ppi-tour-graph-thumb::after {

    z-index:3!important;
    pointer-events:none!important;
}

/* END PPI GRAPH PANORAMA INFORMATION V2 */


/* PPI LANDING PREVIEW SETTING STYLE V1 */

#ppi-tours-app .ppi-landing-preview-option {
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid var(--color-border);
}

#ppi-tours-app .ppi-landing-preview-setting {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    cursor: pointer;
}

#ppi-tours-app .ppi-landing-preview-setting > span {
    flex: 1;
    min-width: 0;
}

#ppi-tours-app .ppi-landing-preview-setting strong {
    display: block;
    font-size: 13px;
    font-weight: 600;
}

#ppi-tours-app .ppi-landing-preview-setting small {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    line-height: 1.4;
    color: var(--color-text-maxcontrast);
}

#ppi-tours-app #ppi-design-landing-preview {
    appearance: none !important;
    -webkit-appearance: none !important;
    position: relative;
    display: inline-block;
    width: 44px !important;
    height: 26px !important;
    min-width: 44px !important;
    min-height: 26px !important;
    flex: 0 0 44px;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 15px;
    background: var(--color-border-dark);
    cursor: pointer;
    transition: background .16s ease;
}

#ppi-tours-app #ppi-design-landing-preview::before {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 3px #0003;
    transition: transform .16s ease;
}

#ppi-tours-app #ppi-design-landing-preview:checked {
    background: var(--color-primary-element);
}

#ppi-tours-app #ppi-design-landing-preview:checked::before {
    transform: translateX(18px);
}

#ppi-tours-app #ppi-design-landing-preview:focus-visible {
    outline: 2px solid var(--color-primary-element);
    outline-offset: 3px;
}

@media(prefers-reduced-motion:reduce) {
    #ppi-tours-app #ppi-design-landing-preview,
    #ppi-tours-app #ppi-design-landing-preview::before {
        transition: none;
    }
}

/* END PPI LANDING PREVIEW SETTING STYLE V1 */

/* PPI LANDING PREVIEW NAMES STYLE V1 */

#ppi-tours-app .ppi-landing-preview-option {
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid var(--color-border);
}

#ppi-tours-app .ppi-landing-preview-setting {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    cursor: pointer;
}

#ppi-tours-app .ppi-landing-preview-setting > span {
    flex: 1;
    min-width: 0;
}

#ppi-tours-app .ppi-landing-preview-setting strong {
    display: block;
    font-size: 13px;
    font-weight: 600;
}

#ppi-tours-app .ppi-landing-preview-setting small {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    line-height: 1.4;
    color: var(--color-text-maxcontrast);
}

#ppi-tours-app #ppi-design-landing-names {
    appearance: none !important;
    -webkit-appearance: none !important;
    position: relative;
    display: inline-block;
    width: 44px !important;
    height: 26px !important;
    min-width: 44px !important;
    min-height: 26px !important;
    flex: 0 0 44px;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 15px;
    background: var(--color-border-dark);
    cursor: pointer;
    transition: background .16s ease;
}

#ppi-tours-app #ppi-design-landing-names::before {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 3px #0003;
    transition: transform .16s ease;
}

#ppi-tours-app #ppi-design-landing-names:checked {
    background: var(--color-primary-element);
}

#ppi-tours-app #ppi-design-landing-names:checked::before {
    transform: translateX(18px);
}

#ppi-tours-app #ppi-design-landing-names:focus-visible {
    outline: 2px solid var(--color-primary-element);
    outline-offset: 3px;
}

@media(prefers-reduced-motion:reduce) {
    #ppi-tours-app #ppi-design-landing-names,
    #ppi-tours-app #ppi-design-landing-names::before {
        transition: none;
    }
}

/* END PPI LANDING PREVIEW NAMES STYLE V1 */

#ppi-tours-app #ppi-landing-preview-names-option {
    margin-top: 10px;
    padding-top: 10px;
    padding-left: 12px;
}

#ppi-tours-app
#ppi-landing-preview-names-option[data-disabled="true"] {
    opacity: .48;
}

#ppi-tours-app #ppi-design-landing-names:disabled {
    cursor: not-allowed;
}




/* PPI TOUR PREVIEW MENU V29 */

#ppi-landing-preview-highlights-option {
    margin-top: 10px;
    padding-top: 10px;
    padding-left: 12px;
}

#ppi-landing-preview-highlights-option small {
    display: block;
    margin-top: 4px;
    opacity: .75;
    font-size: 11px;
    line-height: 1.4;
}

#ppi-landing-preview-highlights-option input:disabled {
    cursor: not-allowed;
}

/* END PPI TOUR PREVIEW MENU V29 */



/* PPI TOUR DESIGN SWITCHES V30 */

.ppi-design-switch-v30 {
    display:flex!important;
    align-items:center!important;
    justify-content:space-between!important;
    gap:14px!important;
    min-height:32px!important;
    width:100%!important;
    box-sizing:border-box!important;
    margin:10px 0!important;
    cursor:pointer;
}

.ppi-design-switch-caption-v30 {
    flex:1 1 auto;
    min-width:0;
    font-size:13px;
    font-weight:600;
    line-height:1.4;
}

.ppi-design-switch-v30 input[type="checkbox"] {

    appearance:none!important;
    -webkit-appearance:none!important;

    position:relative!important;
    display:inline-block!important;

    flex:0 0 44px!important;

    width:44px!important;
    min-width:44px!important;
    max-width:44px!important;

    height:26px!important;
    min-height:26px!important;

    padding:0!important;
    margin:0!important;

    border:0!important;
    border-radius:20px!important;

    background:#b5b5b5!important;
    background-image:none!important;

    box-shadow:none!important;

    cursor:pointer!important;

    transition:background-color .18s ease!important;
}

.ppi-design-switch-v30 input[type="checkbox"]::before {

    content:""!important;

    position:absolute!important;

    top:3px!important;
    left:3px!important;

    width:20px!important;
    height:20px!important;

    border:0!important;
    border-radius:50%!important;

    background:#fff!important;
    box-shadow:none!important;

    transform:translateX(0)!important;

    transition:transform .18s ease!important;
}

.ppi-design-switch-v30 input[type="checkbox"]::after {
    content:none!important;
    display:none!important;
}

.ppi-design-switch-v30 input[type="checkbox"]:checked {

    background:var(
        --color-primary-element,
        #0078b8
    )!important;
}

.ppi-design-switch-v30 input[type="checkbox"]:checked::before {
    transform:translateX(18px)!important;
}

.ppi-design-switch-v30 input[type="checkbox"]:focus-visible {

    outline:2px solid var(
        --color-primary-element,
        #0078b8
    )!important;

    outline-offset:3px!important;
}

.ppi-design-switch-v30 input[type="checkbox"]:disabled {

    opacity:.5!important;
    cursor:not-allowed!important;
}

#ppi-landing-preview-highlights-option {
    padding-top:0!important;
    margin-top:10px!important;
}

#ppi-landing-preview-highlights-option
.ppi-design-switch-v30 {
    margin-top:0!important;
    margin-bottom:4px!important;
}

@media (prefers-reduced-motion:reduce) {

    .ppi-design-switch-v30 input,
    .ppi-design-switch-v30 input::before {
        transition:none!important;
    }
}

/* END PPI TOUR DESIGN SWITCHES V30 */



/* PPI HIGHLIGHT DESIGN PREVIEW V38 */

#ppi-highlight-design-preview {
    position:relative;
}

#ppi-highlight-design-preview
.ppi-highlight-preview-v38 {

    position:absolute;

    inset:0;

    display:flex;

    align-items:center;

    justify-content:center;

    pointer-events:none;

    overflow:hidden;
}

#ppi-highlight-design-preview
.ppi-highlight-preview-v38 > svg {

    display:block;

    width:94%;

    height:94%;

    max-width:220px;

    max-height:140px;

    overflow:visible;

    filter:drop-shadow(
        0 3px 4px rgba(0,0,0,.24)
    );
}

#ppi-highlight-design-preview
.ppi-highlight-preview-v38 text {

    text-rendering:geometricPrecision;
}

/* END PPI HIGHLIGHT DESIGN PREVIEW V38 */



/* PPI HIGHLIGHT DESIGN PREVIEW V39 */

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39::before,

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39::after,

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-design-sample::before,

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-design-sample::after {

    content:none!important;

    display:none!important;

    visibility:hidden!important;
}

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-design-sample {

    display:none!important;
}

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-preview-v38 {

    position:absolute!important;

    inset:0!important;

    display:flex!important;

    align-items:center!important;

    justify-content:center!important;

    transform:none!important;

    opacity:1!important;

    z-index:10!important;
}

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-preview-v38 > svg {

    display:block!important;

    width:94%!important;

    height:94%!important;

    transform:none!important;

    overflow:visible!important;
}

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-preview-v38 text,

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-preview-v38 tspan {

    text-rendering:geometricPrecision!important;

    transform:none!important;

    letter-spacing:normal!important;

    text-shadow:none!important;
}

/* END PPI HIGHLIGHT DESIGN PREVIEW V39 */



/* PPI COMPACT TOUR VISIBILITY V5 */

#ppi-tours-app #ppi-step-design .ppi-design-options {
    gap:4px!important;
    padding-top:11px!important;
    padding-bottom:11px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
.ppi-design-switch-v30 {
    min-height:28px!important;
    margin:4px 0!important;
    padding:0!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-design-visitor-visibility {
    margin-top:8px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
.ppi-landing-preview-option {
    margin-top:10px!important;
    padding-top:10px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
.ppi-landing-preview-setting {
    margin:0!important;
    padding:0!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
.ppi-landing-preview-setting small {
    margin-top:4px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-design-highlights-hint {
    margin-top:4px!important;
    margin-bottom:0!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-landing-preview-names-option {
    margin-top:5px!important;
    padding-top:8px!important;
    padding-left:12px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-landing-preview-highlights-option {
    margin-top:5px!important;
    padding-top:0!important;
    padding-left:12px!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-landing-preview-highlights-option
.ppi-design-switch-v30 {
    margin:0!important;
}

#ppi-tours-app #ppi-step-design .ppi-design-options
#ppi-landing-preview-highlights-option small {
    margin-top:4px!important;
}

/* END PPI COMPACT TOUR VISIBILITY V5 */



/* PPI EDITOR SPATIAL SCALE V13 */

:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person {

    transform-origin:50% var(--ppi-hotspot-anchor-y,70%)!important;

    transform:
        translate(-50%,calc(0px - var(--ppi-hotspot-anchor-y,70%)))
        scale(
            calc(
                var(--ppi-editor-hotspot-scale,1) *
                var(--ppi-hotspot-depth-scale,1)
            )
        )!important;
}

:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot[data-pending="true"] {

    transform-origin:50% 50%!important;

    transform:
        translate(-50%,-50%)
        scale(
            var(--ppi-hotspot-depth-scale,1)
        )!important;
}

@media(max-width:650px){

    :is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person {

        transform:
            translate(-50%,calc(0px - var(--ppi-hotspot-anchor-y,70%)))
            scale(
                calc(
                    var(--ppi-editor-hotspot-scale,1) *
                    var(--ppi-hotspot-depth-scale,1) *
                    .8
                )
            )!important;
    }
}


/* PPI SVG PIN ANCHOR 0.4.75 V1D */
/* Keep the visible SVG tip at the projected position.
   Container: 116px; figure: 76 x 100px.
   Square SVG centered vertically: 12px inset.
   Anchor: 116px - 12px = 104px. */
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-map-pin,
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-chat-pin,
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-label-pin,
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-outline-pin,
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-gps-pin,
:is(#ppi-preview-sphere,.ppi-preview-sphere) .ppi-hotspot-person.ppi-hotspot-you-pin {
    --ppi-hotspot-anchor-y:104px;
}
/* END PPI SVG PIN ANCHOR 0.4.75 V1D */

/* END PPI EDITOR SPATIAL SCALE V13 */



#ppi-tours-app #ppi-planet .ppi-planet-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));
    gap:10px;
}
#ppi-tours-app #ppi-planet .ppi-design-field {min-width:0}
#ppi-tours-app #ppi-planet .ppi-design-range input {width:100%;min-width:0}
#ppi-tours-app #ppi-step-design #ppi-planet .ppi-design-range output {
    min-width:72px;
    flex:0 0 72px;
}

/* PPI HIGHLIGHT SIZE CONTROL V14 */

#ppi-tours-app #ppi-step-design
.ppi-design-size-row {

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:10px;

    margin:10px 0;

    align-items:stretch;
}

#ppi-tours-app #ppi-step-design
.ppi-design-size-row .ppi-design-field {

    min-width:0;

    padding:11px 12px;

    gap:6px;
}

#ppi-tours-app #ppi-step-design
.ppi-design-size-row .ppi-design-range input {

    flex:1 1 auto;

    min-width:0;

    width:100%;
}

#ppi-tours-app #ppi-step-design
.ppi-design-size-row .ppi-design-range output {

    flex:0 0 72px;

    min-width:72px;

    text-align:right;
}

#ppi-tours-app
#ppi-highlight-design-preview.ppi-highlight-custom-preview-v39
.ppi-highlight-preview-v38 > svg {

    transform:
        scale(var(--ppi-highlight-mini-scale,1))
        !important;

    transform-origin:50% 50%;
}

#ppi-tours-app
#ppi-highlight-design-preview:not(.ppi-highlight-custom-preview-v39)
.ppi-highlight-design-sample {

    scale:var(--ppi-highlight-mini-scale,1);

    transform-origin:50% 50%;
}

@media(max-width:700px){

    #ppi-tours-app #ppi-step-design
    .ppi-design-size-row {

        grid-template-columns:minmax(0,1fr);
    }
}

/* END PPI HIGHLIGHT SIZE CONTROL V14 */


/* PPI EDITOR APPEARANCE SYNC 0.4.75 V2C */

#ppi-tour-preview[data-ppi-appearance] .ppi-preview-window,
#ppi-tour-preview[data-ppi-appearance] .ppi-preview-header,
#ppi-tour-preview[data-ppi-appearance] .ppi-preview-action-footer {
    background-color:var(--color-main-background)!important;
    color:var(--color-main-text)!important;
}

#ppi-tour-preview[data-ppi-appearance] .ppi-preview-link-controls {
    background-color:var(--color-main-background)!important;
    color:var(--color-main-text)!important;
    border-color:var(--color-border)!important;
}

#ppi-tour-preview[data-ppi-appearance] .ppi-preview-target-gallery {
    background-color:var(--color-background-hover)!important;
    color:var(--color-main-text)!important;
    border-color:var(--color-border)!important;
}

#ppi-tour-preview[data-ppi-appearance] .ppi-target-card {
    background-color:var(--color-main-background)!important;
    color:var(--color-main-text)!important;
}

#ppi-tour-preview[data-ppi-appearance] .ppi-preview-target-heading,
#ppi-tour-preview[data-ppi-appearance] #ppi-preview-title {
    color:var(--color-main-text)!important;
}

#ppi-tour-preview[data-ppi-appearance] .ppi-preview-header-actions button {
    background-color:var(--color-primary-element-light)!important;
    color:var(--color-primary-element-light-text)!important;
    border-color:var(--color-border)!important;
}

#ppi-tour-preview[data-ppi-appearance]
.ppi-preview-header-actions button:hover:not(:disabled) {
    background-color:var(--color-primary-element-light-hover)!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
:is(#ppi-preview-place,#ppi-preview-highlight-add,
    #ppi-preview-start-view-save:not([data-feedback="error"])) {
    background-color:#0075B9!important;
    color:#FFFFFF!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
:is(#ppi-preview-place,#ppi-preview-highlight-add,
    #ppi-preview-start-view-save:not([data-feedback="error"]))
:hover:not(:disabled) {
    background-color:#00639c!important;
}

#ppi-tour-preview[data-ppi-appearance]
#ppi-preview-help-dialog .ppi-editor-help-action > span {
    background-color:var(--color-primary-element-light)!important;
    color:var(--color-primary-element-light-text)!important;
}

/* END PPI EDITOR APPEARANCE SYNC 0.4.75 V2C */


/* PPI HIGHLIGHT DRAWER CONTRAST 0.4.75 V2D */

/* Dark appearance of the existing drawer grip. */

#ppi-tour-preview[data-ppi-appearance="dark"] #ppi-highlight-drawer-grip {
    background-color:var(--color-background-darker,#333333)!important;

    background-image:repeating-linear-gradient(
        0deg,
        transparent 0px,
        transparent 2px,
        rgba(255,255,255,.09) 2px,
        rgba(255,255,255,.09) 3px
    )!important;

    color:var(--color-main-text,#eeeeee)!important;
    border-color:var(--color-border-dark,#626262)!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] #ppi-highlight-drawer-grip:hover {
    background-color:var(--color-background-hover,#292929)!important;
    color:#ffffff!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] #ppi-highlight-drawer-grip:focus-visible {
    outline:2px solid var(--color-primary-element,#86c5eb)!important;
    outline-offset:-2px;
}

#ppi-tour-preview[data-ppi-appearance="dark"] #ppi-highlight-drawer-grip svg {
    color:var(--color-main-text,#eeeeee)!important;
}

/* Restore contrast of highlight action buttons. */

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button {
    color:var(--color-primary-element-light-text,#b7dff7)!important;

    background-color:
        var(--color-primary-element-light,#263f50)!important;

    border-color:var(--color-border-dark,#626262)!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button:hover:not(:disabled) {
    background-color:
        var(--color-primary-element-light-hover,#345367)!important;

    color:#ffffff!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button svg {
    color:inherit!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button svg [stroke]:not([stroke="none"]) {
    stroke:currentColor!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button svg [fill]:not([fill="none"]) {
    fill:currentColor!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"]
#ppi-highlight-drawer-body
#ppi-preview-highlight-list button:focus-visible {
    outline:2px solid var(--color-primary-element,#86c5eb)!important;
    outline-offset:1px;
}

/* END PPI HIGHLIGHT DRAWER CONTRAST 0.4.75 V2D */


/* PPI HIGHLIGHT DRAWER DETAILS 0.4.75 V2E */

/* Remove the remaining light borders and shadows. */

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) {
    border-color:var(--color-border,#414141)!important;
    outline-color:var(--color-border-dark,#626262);
    box-shadow:none!important;
    color:var(--color-main-text,#eeeeee)!important;
}

/* Match the arrow surface and decorative layers
   to the existing dark grip. */

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip)::before,
#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip)::after {
    background-color:var(--color-background-darker,#333333)!important;
    background-image:none!important;
    border-color:var(--color-border,#414141)!important;
    box-shadow:none!important;
    color:var(--color-main-text,#eeeeee)!important;
}

/* Arrow labels and inner controls. */

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) :is(span,button,i) {
    background-color:var(--color-background-darker,#333333)!important;
    background-image:none!important;
    border-color:var(--color-border,#414141)!important;
    box-shadow:none!important;
    color:var(--color-main-text,#eeeeee)!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) :is(span,button,i)::before,
#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) :is(span,button,i)::after {
    background-color:transparent!important;
    border-color:currentColor!important;
    box-shadow:none!important;
    color:inherit!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) svg {
    background-color:transparent!important;
    color:var(--color-main-text,#eeeeee)!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) svg [stroke]:not([stroke="none"]) {
    stroke:currentColor!important;
}

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip) svg [fill]:not([fill="none"]) {
    fill:currentColor!important;
}

/* Preserve keyboard accessibility. */

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip):focus-visible {
    outline:2px solid var(--color-primary-element,#86c5eb)!important;
    outline-offset:-2px;
}

#ppi-tour-preview[data-ppi-appearance="dark"] :is(#ppi-highlight-drawer-grip):hover {
    color:#ffffff!important;
}


/* END PPI HIGHLIGHT DRAWER DETAILS 0.4.75 V2E */


/* PPI PANORAMA TRANSITION UI V4B */

#ppi-tours-app #ppi-step-design .ppi-transition-section {
    min-width:0;
    margin:14px 0;
    padding:12px;
    border:1px solid var(--color-border,#dddddd);
    border-radius:var(--border-radius-large,10px);
    background:var(--color-main-background,#ffffff);
    color:var(--color-main-text,#222222);
}

#ppi-tours-app #ppi-step-design .ppi-transition-section legend {
    padding:0 6px;
    font-size:15px;
    font-weight:600;
}

#ppi-tours-app #ppi-step-design .ppi-transition-help {
    margin:0 0 10px;
    font-size:12px;
    color:var(--color-text-maxcontrast,#666666);
}

#ppi-tours-app #ppi-step-design .ppi-transition-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:10px;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card {
    position:relative;
    display:block;
    min-width:0;
    margin:0;
    cursor:pointer;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card > input {
    position:absolute;
    width:1px!important;
    height:1px!important;
    margin:0!important;
    padding:0!important;
    opacity:0;
    overflow:hidden;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card-content {
    display:flex;
    flex-direction:column;
    gap:5px;
    height:100%;
    box-sizing:border-box;
    padding:7px;
    border:2px solid var(--color-border,#dddddd);
    border-radius:8px;
    background:var(--color-main-background,#ffffff);
    transition:background-color .15s,border-color .15s;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card:hover
.ppi-transition-card-content {
    background:var(--color-background-hover,#f2f2f2);
}

#ppi-tours-app #ppi-step-design .ppi-transition-card
> input:checked + .ppi-transition-card-content {
    border-color:#0075B9;
    background:var(--color-primary-element-light,#e4f2fa);
}

#ppi-tours-app #ppi-step-design .ppi-transition-card
> input:focus-visible + .ppi-transition-card-content {
    outline:2px solid var(--color-main-text,#222222);
    outline-offset:2px;
}

#ppi-tours-app #ppi-step-design .ppi-transition-art {
    display:block;
    width:100%;
    height:auto;
    max-height:105px;
    border-radius:5px;
}

#ppi-tours-app #ppi-step-design .ppi-transition-title {
    display:flex;
    align-items:center;
    gap:7px;
    font-weight:600;
    font-size:13px;
    line-height:1.4;
}

#ppi-tours-app #ppi-step-design .ppi-transition-radio {
    display:inline-flex;
    width:15px;
    height:15px;
    flex:0 0 15px;
    border:1px solid var(--color-border-dark,#bdbdbd);
    border-radius:50%;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card
> input:checked + .ppi-transition-card-content
.ppi-transition-radio {
    border-color:#0075B9;
    background:#0075B9;
}

#ppi-tours-app #ppi-step-design .ppi-transition-card
> input:checked + .ppi-transition-card-content
.ppi-transition-radio::after {
    content:"";
    width:6px;
    height:6px;
    background:#ffffff;
    border-radius:50%;
}

#ppi-tours-app #ppi-step-design .ppi-transition-description {
    font-size:11px;
    line-height:1.4;
    color:var(--color-text-maxcontrast,#666666);
}

#ppi-tours-app #ppi-step-design .ppi-transition-standard-info,
#ppi-tours-app #ppi-step-design .ppi-transition-development-info,
#ppi-tours-app #ppi-step-design #ppi-transition-duration-help {
    font-size:12px;
    margin:10px 0 0;
    color:var(--color-text-maxcontrast,#666666);
}

#ppi-tours-app #ppi-step-design .ppi-transition-duration {
    display:none;
    margin-top:12px;
    padding-top:10px;
    border-top:1px solid var(--color-border,#dddddd);
}

#ppi-tours-app #ppi-step-design
.ppi-transition-section:has(
    input[name="ppi-design-transition"]:checked:not([value="standard"])
) .ppi-transition-duration {
    display:block;
}

#ppi-tours-app #ppi-step-design
.ppi-transition-section:has(
    input[name="ppi-design-transition"]:checked:not([value="standard"])
) .ppi-transition-standard-info {
    display:none;
}

#ppi-tours-app #ppi-step-design .ppi-transition-range {
    max-width:480px;
}

#ppi-tours-app #ppi-step-design .ppi-transition-range input {
    width:100%;
    accent-color:#0075B9;
}

#ppi-tours-app #ppi-step-design .ppi-transition-range-limits {
    display:flex;
    justify-content:space-between;
    max-width:480px;
    font-size:11px;
    color:var(--color-text-maxcontrast,#666666);
}

@media (max-width:900px) {
    #ppi-tours-app #ppi-step-design .ppi-transition-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media (prefers-reduced-motion:reduce) {
    #ppi-tours-app #ppi-step-design .ppi-transition-card-content {
        transition:none;
    }
}

/* END PPI PANORAMA TRANSITION UI V4B */

/* PPI TRANSITION DURATION OUTPUT V4C */

#ppi-tours-app #ppi-step-design
.ppi-transition-duration-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    max-width:480px;
    margin-bottom:5px;
}

#ppi-tours-app #ppi-step-design
#ppi-transition-duration-value {
    font-size:15px;
    font-weight:600;
    font-variant-numeric:tabular-nums;
    color:var(--color-main-text,#222222);
    white-space:nowrap;
}

/* END PPI TRANSITION DURATION OUTPUT V4C */





/* PPI MOBILE RESPONSIVE CONSOLIDATED V4C
 * Mobile tour editor and overview.
 * Original cascade order preserved.
 * Design cards, panoramas, overview and highlights.
 */

@media (max-width:800px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top {
        grid-template-columns:repeat(2,minmax(0,1fr))!important;
        gap:10px!important;
        align-items:stretch!important;
        min-width:0;
        max-width:100%;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini {
        width:100%;
        max-width:100%;
        padding:10px!important;
        gap:8px!important;
        align-items:stretch;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > label:first-child {
        display:block;
        min-width:0;
        min-height:44px!important;
        height:auto!important;
        line-height:20px!important;
        white-space:normal!important;
        overflow-wrap:anywhere;
        box-sizing:border-box;
        flex-shrink:0;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        display:flex!important;
        flex-direction:column!important;
        align-items:flex-start!important;
        flex:0 0 auto!important;
        height:auto!important;
        min-height:44px!important;
        max-height:none!important;
        gap:4px!important;
        width:100%;
        min-width:0;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading > label {
        width:100%;
        min-width:0;
        min-height:20px!important;
        box-sizing:border-box;
        white-space:normal!important;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading > label:first-child {
        display:block!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-toggle {
        display:flex!important;
        justify-content:flex-start!important;
        align-items:center!important;
        gap:6px!important;
        white-space:normal!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-toggle input {
        flex-shrink:0;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image {
        min-width:0!important;
        max-width:100%!important;
        height:112px!important;
        min-height:112px!important;
        max-height:112px!important;
        flex:0 0 112px!important;
        box-sizing:border-box;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image > img {
        max-width:100%!important;
        max-height:100%!important;
        object-fit:contain;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > select, #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice select {
        display:block;
        box-sizing:border-box;
        margin:0!important;
        font-size:13px;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice {
        width:100%;
        min-width:0;
        max-width:100%;
        margin-top:0!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice[hidden] {
        display:none!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches {
        display:grid!important;
        grid-template-columns:repeat(3,minmax(0,1fr))!important;
        align-items:center!important;
        width:100%;
        min-width:0;
        min-height:0!important;
        margin:0!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches button {
        box-sizing:border-box;
        width:100%!important;
        max-width:30px!important;
        min-width:0!important;
        height:auto!important;
        min-height:0!important;
        max-height:none!important;
        padding:0!important;
        margin:0!important;
        border-radius:50%!important;
        flex:none!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-inline-hex-code {
        box-sizing:border-box;
        width:max-content;
        padding:0 3px!important;
        font-size:clamp(11px,3vw,16px)!important;
        white-space:nowrap!important;
        text-align:center;
    }

}

@media (max-width:340px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top {
        grid-template-columns:minmax(0,1fr)!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches {
        grid-template-columns:repeat(6,minmax(0,1fr))!important;
        gap:5px!important;
    }

}

@media (max-width:800px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini {
        gap:7px!important;
        display:flex!important;
        flex-direction:column!important;
        justify-content:flex-start!important;
        min-width:0!important;
        box-sizing:border-box;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > label:first-child, #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        box-sizing:border-box!important;
        max-height:none!important;
        flex:0 0 auto!important;
        margin:0!important;
        padding:0!important;
        font-size:13px!important;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        gap:3px!important;
        justify-content:flex-start!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading > label {
        max-height:none!important;
        font-size:12px!important;
        line-height:18px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image {
        box-sizing:border-box!important;
        width:100%!important;
        align-self:stretch!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-hotspot-preview {
        background:
            linear-gradient(
                145deg,
                #77818a,
                #626c75
            )!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-hotspot-preview #ppi-design-pin-preview {
        filter:drop-shadow(
            0 1px 2px rgba(0,0,0,.4)
        )!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-inline-hex-code {
        font-size:15px!important;
        font-weight:700!important;
        line-height:1.3!important;
        max-width:100%!important;
        letter-spacing:0!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > select, #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice select {
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        height:44px!important;
        min-height:44px!important;
        font-size:12px!important;
        padding-inline-start:6px!important;
        padding-inline-end:23px!important;
        box-sizing:border-box!important;
        text-overflow:ellipsis;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches {
        gap:6px!important;
        justify-items:center;
        align-items:center;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches button {
        aspect-ratio:1/1!important;
    }

    #ppi-tours-app .ppi-mobile-pano {
        background:var(--color-main-background)!important;
        color:var(--color-main-text)!important;
        padding:8px!important;
        gap:7px!important;
        min-width:0!important;
        max-width:100%!important;
        box-sizing:border-box;
    }

    #ppi-tours-app .ppi-mobile-pano:has(.ppi-tour-start-check) {
        border-color:var(--color-primary-element)!important;
        box-shadow:
            inset 0 0 0 1px
            var(--color-primary-element)!important;
    }

    #ppi-tours-app .ppi-mobile-pano-title {
        color:var(--color-main-text)!important;
        font-size:13px!important;
        font-weight:650;
        line-height:1.4;
        white-space:normal!important;
        overflow-wrap:anywhere!important;
        word-break:normal;
        min-width:0;
        max-width:100%;
    }

    #ppi-tours-app .ppi-mobile-pano-links {
        min-width:0;
        max-width:100%;
        gap:5px!important;
    }

    #ppi-tours-app .ppi-mobile-link {
        background:var(--color-background-hover)!important;
        color:var(--color-main-text)!important;
        border:1px solid var(--color-border);
        box-sizing:border-box;
        padding:5px 7px!important;
        gap:6px!important;
        min-width:0;
        max-width:100%;
        font-size:12px!important;
        line-height:1.4;
    }

    #ppi-tours-app .ppi-mobile-link span {
        color:var(--color-main-text)!important;
        white-space:normal!important;
        overflow-wrap:anywhere!important;
        word-break:normal!important;
        min-width:0;
        flex:1 1 0;
    }

    #ppi-tours-app .ppi-mobile-link button {
        color:var(--color-main-text)!important;
        background:var(--color-main-background)!important;
        flex:0 0 36px!important;
        width:36px!important;
        min-width:36px!important;
        min-height:44px!important;
        margin:0!important;
        padding:0!important;
    }

    #ppi-tours-app .ppi-mobile-pano-actions {
        gap:6px!important;
        min-width:0;
    }

    #ppi-tours-app .ppi-mobile-pano-actions button {
        flex:1 1 0;
        min-width:0!important;
        min-height:44px!important;
        font-size:12px!important;
        white-space:normal!important;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app .ppi-tour-intro {
        padding:11px!important;
        margin-bottom:10px!important;
    }

    #ppi-tours-app .ppi-tour-intro-header {
        gap:7px!important;
        margin-bottom:4px!important;
    }

    #ppi-tours-app .ppi-tour-intro h1 {
        font-size:21px!important;
        line-height:1.25!important;
        margin-block:0 4px!important;
    }

    #ppi-tours-app .ppi-tour-intro p:not(#ppi-tour-message) {
        font-size:12px!important;
        line-height:1.4!important;
        margin-block:3px!important;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app .ppi-tour-intro-header :is(#ppi-tour-create,#ppi-start-page-create) {
        flex:1 1 140px!important;
        width:auto!important;
        min-width:0!important;
        min-height:44px!important;
        margin:0!important;
        font-size:13px!important;
        white-space:normal!important;
    }

    #ppi-tours-app .ppi-tour-intro-header :is(#ppi-tour-create,#ppi-start-page-create)[hidden] {
        display:none!important;
    }

    #ppi-tours-app #ppi-global-settings-open:not([hidden]) {
        flex:0 0 44px!important;
        width:44px!important;
        height:44px!important;
        min-height:44px!important;
        margin:0!important;
    }

    #ppi-tours-app #ppi-tour-overview > h2 {
        font-size:19px!important;
        margin-bottom:10px!important;
    }

    #ppi-tours-app .ppi-overview-body {
        padding:10px!important;
        gap:7px!important;
        min-width:0!important;
        box-sizing:border-box;
    }

    #ppi-tours-app .ppi-overview-name {
        font-size:16px!important;
        line-height:1.3;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app .ppi-overview-status {
        font-size:12px!important;
        line-height:1.4;
    }

    #ppi-tours-app .ppi-overview-actions {
        gap:6px!important;
        min-width:0!important;
        max-width:100%!important;
    }

    #ppi-tours-app .ppi-overview-actions > button {
        font-size:12px!important;
        min-height:44px!important;
        min-width:0!important;
        white-space:normal!important;
        overflow-wrap:anywhere;
    }

}

@media (max-width:340px) {
    #ppi-tours-app .ppi-tour-intro h1 {
        font-size:19px!important;
    }

}

@media (max-width:800px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top {
        gap:8px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini {
        padding:9px!important;
        gap:6px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > label:first-child, #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        min-height:44px!important;
        height:auto!important;
        line-height:18px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        gap:2px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading > label {
        margin:0!important;
        padding:0!important;
        min-height:18px!important;
        height:auto!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-toggle input {
        margin-block:0!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini:nth-child(n+3) > label:first-child {
        min-height:36px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini-image {
        height:100px!important;
        min-height:100px!important;
        max-height:100px!important;
        flex:0 0 100px!important;
        margin:0!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches {
        gap:4px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-svg-color-swatches button {
        max-width:26px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > select, #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice select, #ppi-tours-app #ppi-step-highlights .ppi-individual-highlight-design select {
        appearance:none!important;
        -webkit-appearance:none!important;
        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M4 6l4 4 4-4' fill='none' stroke='%23888888' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")!important;
        background-repeat:no-repeat!important;
        background-size:14px 14px!important;
        background-position:right 7px center!important;
        padding-inline-end:25px!important;
        min-height:44px!important;
        box-sizing:border-box!important;
    }

    #ppi-tours-app .ppi-tour-intro-header {
        display:flex!important;
        flex-wrap:wrap!important;
        align-items:center!important;
        gap:8px!important;
    }

    #ppi-tours-app .ppi-tour-intro-heading {
        flex:1 1 180px!important;
        min-width:0!important;
        max-width:100%;
    }

    #ppi-tours-app .ppi-tour-intro h1 {
        margin-top:0!important;
        margin-bottom:3px!important;
        line-height:1.2!important;
    }

    #ppi-tours-app .ppi-tour-intro-heading p {
        margin:0!important;
    }

    #ppi-tours-app .ppi-highlight-action-row {
        padding-block:8px!important;
        min-width:0!important;
        box-sizing:border-box;
    }

    #ppi-tours-app .ppi-highlight-right-controls {
        min-width:0!important;
        max-width:100%!important;
        gap:3px!important;
        box-sizing:border-box;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions {
        justify-content:flex-end!important;
        gap:7px!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-individual-highlight-design select {
        box-sizing:border-box;
        font-size:12px!important;
    }

    #ppi-tours-app .ppi-highlight-action-description {
        overflow-wrap:anywhere;
        line-height:1.35;
    }

}

@media (max-width:480px) {
    #ppi-tours-app .ppi-highlight-action-row {
        display:block!important;
        padding-block:8px!important;
    }

    #ppi-tours-app .ppi-highlight-action-row > details {
        width:100%!important;
        min-width:0!important;
    }

    #ppi-tours-app .ppi-highlight-action-row summary {
        padding-inline-end:0!important;
        padding-bottom:0!important;
        min-height:0!important;
        overflow-wrap:anywhere;
    }

    #ppi-tours-app .ppi-highlight-right-controls {
        position:static!important;
        inset:auto!important;
        width:min(190px,100%)!important;
        margin-block:5px 0!important;
        margin-inline-start:auto!important;
        gap:3px!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions {
        position:static!important;
        height:auto!important;
        min-height:30px!important;
        flex-wrap:wrap;
    }

}

@media (max-width:340px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-mini > label:first-child {
        min-height:20px!important;
    }

    #ppi-tours-app .ppi-tour-intro-heading {
        flex-basis:140px!important;
    }

}

@media (max-width:800px) {
    #ppi-tours-app .ppi-highlight-action-group {
        box-sizing:border-box;
        border:0!important;
        background:transparent!important;
        box-shadow:none!important;
        padding:0!important;
        margin-block:8px 0!important;
        min-width:0!important;
    }

    #ppi-tours-app .ppi-highlight-action-group > strong {
        display:block;
        margin:0 2px 9px!important;
        font-size:14px!important;
        line-height:1.4;
    }

    #ppi-tours-app .ppi-highlight-action-group .ppi-highlight-action-row {
        display:flex!important;
        flex-direction:column!important;
        align-items:stretch!important;
        position:relative!important;
        gap:8px!important;
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        padding:9px!important;
        margin:0 0 8px!important;
        border:1px solid var(--color-border)!important;
        border-radius:10px!important;
        background:var(--color-main-background)!important;
        color:var(--color-main-text)!important;
        box-shadow:none!important;
    }

    #ppi-tours-app .ppi-highlight-action-group .ppi-highlight-action-row:last-child {
        margin-bottom:0!important;
        padding-bottom:9px!important;
    }

    #ppi-tours-app .ppi-highlight-action-row > details {
        display:block!important;
        box-sizing:border-box;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        margin:0!important;
        padding:0!important;
    }

    #ppi-tours-app .ppi-highlight-action-row summary {
        box-sizing:border-box;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        min-height:0!important;
        padding:0!important;
        margin:0!important;
        color:var(--color-main-text)!important;
        white-space:normal!important;
        overflow-wrap:anywhere!important;
        cursor:pointer;
    }

    #ppi-tours-app .ppi-highlight-action-name {
        font-size:13px!important;
        line-height:1.35!important;
        min-width:0!important;
        overflow-wrap:anywhere!important;
    }

    #ppi-tours-app .ppi-highlight-action-description {
        font-size:11px!important;
        line-height:1.35!important;
        margin-top:3px!important;
        color:var(--color-text-maxcontrast)!important;
        overflow-wrap:anywhere!important;
    }

    #ppi-tours-app .ppi-highlight-action-row .ppi-highlight-right-controls {
        position:static!important;
        inset:auto!important;
        display:flex!important;
        flex-direction:column!important;
        align-items:stretch!important;
        flex:none!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        margin:0!important;
        padding:0!important;
        gap:7px!important;
        box-sizing:border-box!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions {
        display:flex!important;
        position:static!important;
        inset:auto!important;
        align-items:center!important;
        justify-content:space-between!important;
        flex-wrap:wrap!important;
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        height:auto!important;
        min-height:42px!important;
        gap:4px!important;
        margin:0!important;
        padding:3px 6px!important;
        border:1px solid var(--color-border)!important;
        border-radius:7px!important;
        background:var(--color-background-hover)!important;
        color:var(--color-main-text)!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions > label {
        display:inline-flex!important;
        align-items:center!important;
        justify-content:center!important;
        flex:1 1 auto!important;
        gap:5px!important;
        min-width:0!important;
        min-height:36px!important;
        margin:0!important;
        padding:0!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions input[type="checkbox"] {
        flex-shrink:0!important;
        margin:0!important;
        accent-color:var(--color-primary-element);
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions button {
        display:inline-flex!important;
        align-items:center!important;
        justify-content:center!important;
        flex:0 0 44px!important;
        width:44px!important;
        min-width:44px!important;
        height:44px!important;
        min-height:44px!important;
        margin:0!important;
        padding:0!important;
        border-radius:6px!important;
        color:var(--color-main-text)!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions svg {
        flex-shrink:0!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-individual-highlight-design {
        display:block!important;
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        margin:0!important;
        padding:0!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-individual-highlight-design select {
        display:block!important;
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        height:44px!important;
        min-height:44px!important;
        margin:0!important;
        padding-inline-start:10px!important;
        padding-inline-end:28px!important;
        font-size:13px!important;
        line-height:1.3!important;
        border-radius:7px!important;
        appearance:none!important;
        -webkit-appearance:none!important;
        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M4 6l4 4 4-4' fill='none' stroke='%23888888' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")!important;
        background-repeat:no-repeat!important;
        background-position:right 9px center!important;
        background-size:14px 14px!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-individual-highlight-design[data-individual="true"] select {
        border-color:var(--color-primary-element)!important;
    }

    #ppi-tours-app .ppi-highlight-action-row .ppi-highlight-description-editor {
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
    }

    #ppi-tours-app .ppi-highlight-action-row textarea {
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
    }

}

@media (max-width:340px) {
    #ppi-tours-app .ppi-highlight-action-group .ppi-highlight-action-row {
        padding:7px!important;
        gap:6px!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions {
        padding-inline:3px!important;
        gap:2px!important;
    }

    #ppi-tours-app .ppi-highlight-right-controls .ppi-highlight-quick-actions > label {
        gap:3px!important;
    }

}

@media (min-width:341px) and (max-width:800px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top {
        --ppi-mobile-design-heading:56px;
        --ppi-mobile-design-preview:100px;
        --ppi-mobile-design-gap:6px;
        align-items:stretch!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini {
        display:grid!important;
        grid-template-columns:minmax(0,1fr);
        grid-template-rows:
            var(--ppi-mobile-design-heading)
            var(--ppi-mobile-design-preview)
            auto;
        align-content:start!important;
        align-items:start!important;
        gap:var(--ppi-mobile-design-gap)!important;
        min-width:0!important;
        box-sizing:border-box!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > label:first-child, #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > .ppi-design-watermark-heading {
        grid-row:1;
        grid-column:1;
        box-sizing:border-box!important;
        width:100%!important;
        min-width:0!important;
        height:100%!important;
        min-height:0!important;
        max-height:none!important;
        margin:0!important;
        padding:0!important;
        align-self:start!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        display:flex!important;
        flex-direction:column!important;
        justify-content:flex-start!important;
        align-items:flex-start!important;
        gap:2px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading > label {
        margin:0!important;
        padding:0!important;
        height:auto!important;
        min-height:18px!important;
        line-height:18px!important;
        flex-shrink:0;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-toggle {
        align-items:center!important;
        gap:6px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > .ppi-design-mini-image {
        grid-row:2;
        grid-column:1;
        width:100%!important;
        height:var(--ppi-mobile-design-preview)!important;
        min-height:var(--ppi-mobile-design-preview)!important;
        max-height:var(--ppi-mobile-design-preview)!important;
        margin:0!important;
        align-self:stretch!important;
        box-sizing:border-box!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > select, #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > #ppi-design-watermark-choice {
        grid-row:3;
        grid-column:1;
        margin:0!important;
        padding-block:0!important;
        width:100%!important;
        min-width:0!important;
        align-self:start!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice:not([hidden]) {
        display:block!important;
        margin:0!important;
        padding:0!important;
        height:44px!important;
        min-height:44px!important;
        box-sizing:border-box!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice select, #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > select {
        display:block!important;
        margin:0!important;
        height:44px!important;
        min-height:44px!important;
        box-sizing:border-box!important;
        align-self:start!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top #ppi-design-watermark-choice[hidden] {
        display:none!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini:nth-child(n+3) {
        grid-template-rows:
            26px
            var(--ppi-mobile-design-preview)
            auto;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > #ppi-design-pin-colors {
        position:relative!important;
        display:grid!important;
        grid-template-columns:minmax(0,1fr)!important;
        grid-template-rows:
            26px
            var(--ppi-mobile-design-preview)
            auto
            auto!important;
        align-content:start!important;
        align-items:start!important;
        min-height:0!important;
        height:auto!important;
        gap:6px!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors > label {
        grid-row:1!important;
        grid-column:1!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors > .ppi-design-color-preview {
        position:relative!important;
        grid-row:2!important;
        grid-column:1!important;
        inset:auto!important;
        transform:none!important;
        width:100%!important;
        height:100px!important;
        min-height:100px!important;
        max-height:100px!important;
        margin:0!important;
        align-self:stretch!important;
        box-sizing:border-box!important;
        overflow:hidden!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors > #ppi-design-pin-color-hex {
        display:none!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors > .ppi-svg-color-swatches {
        position:static!important;
        grid-row:3!important;
        grid-column:1!important;
        inset:auto!important;
        transform:none!important;
        display:grid!important;
        grid-template-columns:repeat(3,minmax(0,1fr))!important;
        width:100%!important;
        height:auto!important;
        min-height:0!important;
        margin:0!important;
        padding:0!important;
        gap:4px!important;
        align-items:center!important;
        justify-items:center!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors .ppi-svg-color-swatches button {
        width:100%!important;
        max-width:26px!important;
        min-width:0!important;
        height:auto!important;
        min-height:0!important;
        aspect-ratio:1/1!important;
        border-radius:50%!important;
        margin:0!important;
        padding:0!important;
    }

    #ppi-tours-app #ppi-step-design #ppi-design-pin-colors > .ppi-design-color-note {
        grid-row:4!important;
        grid-column:1!important;
        margin:0!important;
        max-width:100%;
        overflow-wrap:anywhere;
    }

}

@media (max-width:340px) {
    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini {
        display:flex!important;
        flex-direction:column!important;
        gap:6px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top > .ppi-design-mini > label:first-child {
        height:auto!important;
        min-height:20px!important;
    }

    #ppi-tours-app #ppi-step-design .ppi-design-top .ppi-design-watermark-heading {
        height:auto!important;
        min-height:40px!important;
    }

}

/* END PPI MOBILE RESPONSIVE CONSOLIDATED V4C */


/* PPI PLAYBACK V5B1 */

#ppi-tours-app #ppi-tour-editor > .ppi-setup-tabs {
    display:grid!important;
    grid-template-columns:repeat(6,minmax(0,1fr))!important;
}

#ppi-tours-app #ppi-tour-editor > .ppi-setup-tabs > .ppi-setup-tab {
    min-width:0!important;
    width:100%!important;
    max-width:none!important;
    white-space:normal!important;
    overflow-wrap:anywhere;
    height:auto!important;
    box-sizing:border-box;
    line-height:1.35;
}

#ppi-tours-app #ppi-step-playback[hidden],
#ppi-tours-app #ppi-step-playback [hidden],
#ppi-tours-app #ppi-playback-save[hidden] {
    display:none!important;
}

#ppi-tours-app #ppi-step-playback {
    color:var(--color-main-text);
    min-width:0;
}

#ppi-tours-app #pv-options {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
    align-items:start;
}

#ppi-tours-app #pv-options details,
#ppi-tours-app #ppi-step-playback .pv-main {
    min-width:0;
    border:1px solid var(--color-border);
    border-radius:12px;
    padding:14px;
    background:var(--color-main-background);
}

#ppi-tours-app #ppi-step-playback .pv-main {
    background:var(--color-background-hover);
    font-weight:600;
    margin:14px 0;
    padding:6px 14px;
}

#ppi-tours-app #pv-options summary {
    cursor:pointer;
    font-size:16px;
    font-weight:600;
    line-height:1.5;
    overflow-wrap:anywhere;
}

#ppi-tours-app #pv-options details[open] summary {
    margin-bottom:12px;
}

#ppi-tours-app #pv-options .pv-wide {
    grid-column:1/-1;
}

#ppi-tours-app #pv-options p {
    color:var(--color-text-maxcontrast);
    font-size:14px;
    margin:6px 0;
}

#ppi-tours-app #ppi-step-playback .pv-line {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    min-height:44px;
    cursor:pointer;
    margin:0;
}

#ppi-tours-app #pv-options select {
    width:100%;
    min-width:0;
    max-width:100%;
    margin:5px 0 12px;
    box-sizing:border-box;
}

#ppi-tours-app #pv-options input[type=range] {
    flex:1;
    min-width:0;
    width:100%;
    padding:0;
    accent-color:var(--color-primary-element);
}

#ppi-tours-app #pv-options output {
    flex:none;
    min-width:52px;
    text-align:center;
    padding:4px;
    border-radius:8px;
    font-weight:600;
    background:var(--color-background-hover);
}

#ppi-tours-app #ppi-step-playback input[role=switch] {
    appearance:none!important;
    display:block!important;
    position:static!important;
    opacity:1!important;
    flex:0 0 40px;
    width:40px!important;
    height:24px!important;
    min-height:24px!important;
    padding:3px!important;
    margin:0!important;
    box-sizing:border-box;
    border:0!important;
    border-radius:16px!important;
    background:var(--color-text-maxcontrast)!important;
    cursor:pointer;
}

#ppi-tours-app #ppi-step-playback input[role=switch]::before {
    content:"";
    display:block;
    width:18px;
    height:18px;
    border-radius:50%;
    background:var(--color-main-background);
}

#ppi-tours-app #ppi-step-playback input[role=switch]:checked {
    background:var(--color-primary-element)!important;
}

#ppi-tours-app #ppi-step-playback input[role=switch]:checked::before {
    margin-inline-start:16px;
    background:var(--color-primary-element-text,#fff);
}

#ppi-tours-app #ppi-step-playback :focus-visible {
    outline:2px solid var(--color-primary-element);
    outline-offset:3px;
}

@media(max-width:850px) {

    #ppi-tours-app #ppi-tour-editor > .ppi-setup-tabs {
        grid-template-columns:repeat(2,minmax(0,1fr))!important;
        gap:6px!important;
    }

    #ppi-tours-app #ppi-tour-editor > .ppi-setup-tabs > [data-step=share] {
        grid-column:auto!important;
    }

    #ppi-tours-app #pv-options {
        grid-template-columns:minmax(0,1fr);
        gap:10px;
    }

    #ppi-tours-app #pv-options details {
        padding:12px;
    }
}

@media(forced-colors:active) {

    #ppi-tours-app #ppi-step-playback input[role=switch] {
        appearance:auto!important;
    }

    #ppi-tours-app #ppi-step-playback input[role=switch]::before {
        display:none;
    }
}

/* PPI PLAYBACK V5B2 */

#ppi-tours-app #pv-options > details.pv-wide {
    display:none !important;
}

@media (min-width:851px) {

    #ppi-tours-app #pv-options > details[open] {
        align-self:stretch;
    }
}

/* END PPI PLAYBACK V5B2 */
/* END PPI PLAYBACK V5B1 */
#ppi-hz{border:1px solid var(--color-border);border-radius:12px;padding:12px;margin:12px 0}
#ppi-hz summary{cursor:pointer;font-weight:600}
#ppi-hz .hz-columns{display:grid;grid-template-columns: minmax(0, 1fr) minmax(0,1.3fr);gap:14px;margin-top:12px}
#ppi-hz-list label{display:grid;grid-template-columns:44px minmax(0,1fr) 54px;gap:6px;align-items:center;min-height:42px;font-variant-numeric:tabular-nums}
#ppi-hz-list input{width:100%;margin:0;min-width:0}
#ppi-hz-list output{text-align:right}
#ppi-hz-list label:focus-within{color:var(--color-primary-element-text-dark);font-weight:bold}
#ppi-hz-scene{position:relative;overflow:hidden;border-radius:10px;height:370px;background:#7692a2;isolation:isolate}
#ppi-hz-scene img{width:100%;height:100%;object-fit:cover}
#ppi-hz-scene>div{position:absolute;width:100%;height:0;left:0}
#ppi-hz-scene>div.selected{z-index:2;outline:1px dashed white}
#ppi-hz-scene span{position:absolute;display:block;width:max-content;white-space:nowrap;font:bold 11px system-ui;color:white;border-radius:20px;padding:5px 8px;background:#07141fa8;box-shadow:0 2px 6px #0005}
#ppi-hz-scene[data-style=minimal] span{border-radius:4px;background:#000b;padding:4px 8px}
#ppi-hz-scene[data-style=card] span{background:#07141fdd;border-radius:9px;border-left:3px solid white}
#ppi-hz-scene span:has(svg){padding:0;background:transparent;box-shadow:none;border-radius:3px}
#ppi-hz-scene svg{width:100px;height:auto;display:block}
#ppi-hz-scene span.picked{outline:2px solid white;filter:drop-shadow(0 0 4px #0075b9)}
#ppi-hc,#ppi-hc [hidden]{display:none!important}
@media(max-width:700px){
 #ppi-hz .hz-columns{grid-template-columns:minmax(0,1fr)}
 #ppi-hz .hz-example{grid-row:1;position:sticky;top:0;z-index:3;background:var(--color-main-background)}
 #ppi-hz-scene{height:clamp(210px,34vh,320px)}
 #ppi-hz-scene svg{width:78px}
 #ppi-hc{display:flex!important;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px;min-width:0}
 #ppi-highlight-management-sidebar:has(#ppi-hc)>strong,#ppi-highlight-panorama-select:has(+ #ppi-hc),#ppi-step-highlights:has(#ppi-hc) .ppi-highlight-detail-description{display:none!important}
 #ppi-hc .hc-rail{position:relative;overflow:hidden;width:100%;aspect-ratio:2.55;touch-action:pan-y;user-select:none}
 #ppi-hc button.hc-tile{padding:0!important;margin:0;position:relative;width:100%;overflow:hidden;border:0!important;border-radius:10px!important;display:block;aspect-ratio:1.75;height:auto;min-width:0}
 #ppi-hc .hc-rail button.hc-tile{position:absolute;top:0;left:14%;width:72%;height:100%}
 #ppi-hc .hc-rail button.left{left:-60%}
 #ppi-hc .hc-rail button.right{left:88%}
 #ppi-hc button.hc-tile[aria-pressed=true]{border:3px solid #0075b9!important}
 #ppi-hc img{width:100%;height:100%;object-fit:cover;pointer-events:none}
 #ppi-hc .hc-tile span{position:absolute;top:5px;left:5px;background:#08121bd9;color:white;font-weight:600;padding:2px 6px;border-radius:6px}
 #ppi-hc .hc-tile span:last-child{inset:auto 5px 5px auto}
 #ppi-hc .hc-back,#ppi-hc .hc-next{position:absolute;top:50%;transform:translateY(-50%);border-radius:50%!important;font-size:26px;padding:0;width:44px;height:44px;background:white;color:#182025;box-shadow:0 1px 5px #0005}
 #ppi-hc .hc-back{left:3%}
 #ppi-hc .hc-next{right:3%}
 #ppi-hc>button{background:#0075b9;color:white;border-radius:9px}
 #ppi-hc .hc-grid{display:grid;width:100%;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px;max-height:48vh;overflow:auto}
}
</style>

<dialog id="ps-feedback" aria-labelledby="ps-fb-heading">
  <form method="dialog" id="ps-fb-form">
    <div class="ps-fb-row"><strong id="ps-fb-heading">Feedback an Photo Sphere</strong>
      <button type="button" id="ps-fb-close" aria-label="Schließen">×</button></div>
    <p>Deine Nachricht geht an <b>napoweb.feedback@gmail.com</b>. Du versendest sie selbst in deinem Mailprogramm.</p>
    <label>Kategorie<select id="ps-fb-category"><option>Fehler melden</option><option>Verbesserungsvorschlag</option><option>Frage</option><option>Sonstiges</option></select></label>
    <label>Betreff<input id="ps-fb-subject" type="text" required maxlength="100" placeholder="Worum geht es?" autofocus></label>
    <label>Nachricht<textarea id="ps-fb-message" required rows="4" maxlength="1600" placeholder="Bitte keine Passwörter oder privaten Links einfügen."></textarea></label>
    <label class="ps-fb-check"><input id="ps-fb-tech" type="checkbox"> Technische Angaben hinzufügen</label>
    <p id="ps-fb-details" hidden></p>
    <div class="ps-fb-row"><button type="button" id="ps-fb-copy">Text kopieren</button><button type="submit" id="ps-fb-send">E-Mail öffnen</button></div>
    <small role="status" id="ps-fb-status"></small>
    <textarea id="ps-fb-fallback" aria-label="Text zum Kopieren" readonly hidden></textarea>
  </form>
</dialog>
<style>
#ps-feedback:not([open]),#ps-feedback [hidden]{display:none!important}
#ps-feedback{position:fixed;inset:0;margin:auto;padding:0;width:min(440px,93vw);max-height:90dvh;overflow:auto;overscroll-behavior:contain;border:1px solid var(--color-border,#ccc);border-radius:18px;color:var(--color-main-text,#172733);background:var(--color-main-background,#fff);box-shadow:0 12px 55px #0004;text-align:left;font:14px/1.45 system-ui;pointer-events:auto}
#ps-feedback::backdrop{background:#07172288;backdrop-filter:blur(4px)}
#ps-fb-form{padding:18px;margin:0;display:grid;grid-template-columns:minmax(0,1fr);gap:10px}
#ps-fb-form .ps-fb-row,#ps-fb-form .ps-fb-check{display:flex;align-items:center;justify-content:space-between;gap:6px;flex-wrap:wrap}
#ps-fb-form .ps-fb-check{justify-content:flex-start}
#ps-fb-form p,#ps-fb-form label{margin:0;overflow-wrap:anywhere;white-space:pre-line}
#ps-fb-form label{font-weight:600;display:block}
#ps-fb-form strong{font-size:18px}
#ps-fb-form :is(select,textarea,input[type=text]){display:block;width:100%;margin:4px 0 0;padding:8px;box-sizing:border-box;font:400 16px/1.35 system-ui;color:inherit;background:inherit;border:1px solid var(--color-border-dark,#8794a2);border-radius:8px}
#ps-fb-form option{background:var(--color-main-background,white);color:var(--color-main-text,#172733)}
#ps-fb-form button,#ppi-feedback-panel #ps-feedback-editor,#ppi-public-guide #ps-feedback-tour{padding:8px 12px;border-radius:20px;min-height:36px;border:0;background:var(--color-primary-element-light,#e6f4fc);color:var(--color-primary-element-light-text,#005887);cursor:pointer;font-weight:600}
#ps-fb-form #ps-fb-close{font-size:21px;padding:0;width:36px}
#ps-fb-form #ps-fb-send{background:#0075b9;color:white}
#ps-fb-details{font-size:13px;padding:9px;border:1px solid #8794a255;border-radius:8px}
#ps-fb-status:empty{display:none}
#ppi-feedback-panel #ps-feedback-editor,#ppi-public-guide #ps-feedback-tour{display:block;margin:8px 0;width:100%}
</style>
