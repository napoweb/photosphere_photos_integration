<style>
  /* The public experience is deliberately self-contained and viewport-filling. */
  html:has(#ppi-public-tour),body:has(#ppi-public-tour){margin:0!important;overflow:hidden!important}
  #content:has(#ppi-public-tour),#content-vue:has(#ppi-public-tour),#app-content:has(#ppi-public-tour){height:100dvh!important;min-height:0!important;overflow:hidden!important}
  #ppi-public-tour{--ppi-hotspot-scale:1;position:fixed;inset:0;z-index:11000;width:100vw;height:100dvh;max-width:none!important;margin:0!important;padding:0!important;background:#08121b;color:#fff;font:15px system-ui,sans-serif;box-sizing:border-box;overflow:hidden}
  #ppi-public-tour [hidden]{display:none!important}
</style>
<main id="ppi-public-tour" data-music="<?php p(\OC::$server->get(\OCP\IURLGenerator::class)->linkTo('photosphere_photos_integration', 'audio/')); ?>"
      data-tour-adaptive="<?php p(!empty($_['tourAdaptive']) ? '1' : '0'); ?>"
      data-visitor-url="<?php p($_['visitorUrl'] ?? ''); ?>" data-manifest-url="<?php p($_['manifestUrl'] ?? ''); ?>"
      data-image-url="<?php p($_['imageUrl'] ?? ''); ?>" data-optimized-image-url="<?php p($_['optimizedImageUrl'] ?? ''); ?>" data-watermark-url="<?php p($_['watermarkUrl'] ?? ''); ?>"
      data-watermark-options="<?php p($_['watermarkOptions'] ?? '{}'); ?>" data-thumb-url="<?php p($_['thumbUrl'] ?? ''); ?>" data-invalid="<?php p(!empty($_['invalid']) ? '1' : '0'); ?>">
  <?php if (!empty($_['invalid'])): ?>
  <?php $ppiShareKind = 'tour'; include __DIR__ . '/public-share-unavailable.php'; ?>
  <?php endif; ?>
  <?php if (!empty($_['passwordRequired'])): ?>
  <section id="ppi-public-unavailable" aria-labelledby="ppi-public-password-title">
    <div class="ppi-public-unavailable-card">
      <img class="ppi-public-brand-logo"
       src="<?php p(\OC::$server->get(\OCP\IURLGenerator::class)->linkToRoute('theming.Theming.getImage', ['key' => 'logo'])); ?>"
       alt="Nextcloud-Logo"
       style="display:block;width:auto;max-width:min(100%,180px);height:58px;object-fit:contain;margin:0 auto 8px">
      <span class="ppi-public-unavailable-kicker">GESCHÜTZTE 360°-TOUR</span>
      <h1 id="ppi-public-password-title">Passwort erforderlich</h1>
      <p>Diese Tour ist mit einem Passwort geschützt.</p>
      <?php if (!empty($_['passwordError'])): ?><p role="alert">Das Passwort ist nicht korrekt. Bitte versuche es erneut.</p><?php endif; ?>
      <form method="post" action="<?php p($_['unlockUrl']); ?>" class="ppi-tour-password-form">
        <label for="ppi-tour-public-password">Freigabepasswort</label>
        <input id="ppi-tour-public-password" autofocus name="password" type="password" required autocomplete="current-password" maxlength="128" />
        <button type="submit">Tour entsperren</button>
      </form>
      <?php if (!empty($_['startPageReturnUrl'])): ?>
        <a class="ppi-public-password-return"
           href="<?php p($_['startPageReturnUrl']); ?>">
          Zurück zur Startseite
        </a>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>
  <div id="ps-player" hidden>
    <button id="ps-more" type="button" aria-label="Musiksteuerung" aria-expanded="false" aria-controls="ps-options">
      <svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true">
        <path fill="currentColor" d="M8 5L21 2v14a3.7 3.2 0 1 1-2-2.85V7L10 9v9a3.7 3.2 0 1 1-2-2.85Z"/>
        <path id="ps-slash" d="M3 3L21 21" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
      </svg>
    </button>
    <div id="ps-options" role="group" aria-label="Hintergrundmusik" hidden>
      <strong id="ps-title" aria-live="polite"></strong>
      <div class="ps-line"><small id="ps-time">0:00</small>
        <input id="ps-seek" aria-label="Titelposition" type="range" min="0" max="120" step="0.1" value="0" disabled>
        <small id="ps-end">–:––</small></div>
      <div class="ps-line">
        <button type="button" id="ps-prev" aria-label="Vorheriger Titel"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 5h2v14H5z M19 5v14L8 12z"/></svg></button>
        <button type="button" id="ps-toggle" aria-label="Musik abspielen">▶</button>
        <button type="button" id="ps-next" aria-label="Nächster Titel"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17 5h2v14h-2z M5 5l11 7-11 7z"/></svg></button>
      </div>
      <div class="ps-line">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 9h4l6-5v16l-6-5H3z"/><path stroke="currentColor" stroke-width="2" fill="none" d="M16 8q4 4 0 8m3-11q7 7 0 14"/></svg>
        <input id="ps-gain" aria-label="Lautstärke" type="range" min="0" max="100">
        <small id="ps-level"></small>
      </div>
    </div>
  </div>
  <style>
  #ppi-public-tour #ps-player{display:flex;flex:none;pointer-events:auto;color:white}
  #ppi-public-tour #ps-player.ps-alone{position:relative;background:#08182688;backdrop-filter:blur(14px);border:1px solid #ffffff66;border-radius:50%}
  #ppi-public-tour #ps-player button{display:grid;place-items:center;min-width:0!important;width:44px;height:44px;padding:0!important;margin:0;background:transparent!important;color:white!important;border:none!important;border-radius:50%;box-shadow:none!important;cursor:pointer;filter:drop-shadow(0 1px 3px #0009)}
  #ppi-public-tour #ps-player button:hover,#ppi-public-tour #ps-player button:focus-visible,#ppi-public-tour #ps-player #ps-toggle{background:#ffffff24!important}
  #ppi-public-tour #ps-player #ps-more{width:40px}
  #ppi-public-tour #ps-player #ps-more[aria-expanded=true]{opacity:1!important}
  #ppi-public-tour #ps-player #ps-options{position:absolute;bottom:calc(100% + 10px);left:50%;transform:translateX(-50%);z-index:3;box-sizing:border-box;width:min(290px,calc(100vw - 28px));max-height:var(--ps-height,60dvh);overflow:auto;overscroll-behavior:contain;color:#fff;text-align:center;padding:15px 18px 10px;border-radius:22px;border:1px solid #ffffff55;box-shadow:0 6px 25px #0004,inset 0 1px 0 #ffffff35;background:linear-gradient(145deg,#294153d9,#071525e6);backdrop-filter:blur(18px);font:500 14px/1.35 system-ui}
  #ppi-public-tour #ps-title{display:block;overflow-wrap:anywhere;margin-bottom:4px}
  #ppi-public-tour #ps-options .ps-line{display:flex;align-items:center;justify-content:center;gap:12px;min-height:37px}
  #ppi-public-tour #ps-options small{font:500 12px system-ui;font-variant-numeric:tabular-nums;white-space:nowrap;min-width:32px}
  #ppi-public-tour #ps-options input[type=range]{appearance:auto!important;flex:1;min-width:0;width:0;height:32px;margin:0;padding:0;border:none;background:transparent;accent-color:#54dece;cursor:pointer;touch-action:none}
  #ppi-public-tour #ps-player #ps-toggle{font:700 17px system-ui}
  #ppi-public-tour #ps-player [hidden],#ppi-public-tour #ps-player[hidden]{display:none!important}
  #ppi-public-tour #ps-player:has(#ps-more[aria-expanded=true]) *{cursor:auto!important}
  #ppi-public-tour #ps-player button,#ppi-public-tour #ps-player button *{cursor:pointer!important}
  #ppi-public-tour #ppi-glass-player #ps-player{align-items:center;margin-right:3px}
  #ppi-public-tour #ppi-glass-player #ps-player::after{content:"";height:20px;width:1px;background:#ffffff77;pointer-events:none}
  #ppi-public-tour #ps-player #ps-options{background:linear-gradient(155deg,#314859ac,#071525ba);backdrop-filter:blur(16px) saturate(135%);-webkit-backdrop-filter:blur(16px) saturate(135%);text-shadow:0 1px 3px #0009;border-color:#ffffff69;padding:13px 17px 9px}
  #ppi-public-tour #ps-options input[type=range]{appearance:none!important;background:transparent!important;height:32px;cursor:pointer!important}
  #ppi-public-tour #ps-options input::-webkit-slider-runnable-track{height:3px;border-radius:4px;background:linear-gradient(to right,#64e3d3 var(--ps-value,0%),#ffffff75 var(--ps-value,0%))}
  #ppi-public-tour #ps-options input::-webkit-slider-thumb{-webkit-appearance:none;width:13px;height:13px;margin-top:-5px;border:0;border-radius:50%;background:white;box-shadow:0 1px 4px #0006}
  #ppi-public-tour #ps-options input::-moz-range-track{height:3px;border-radius:4px;background:#ffffff75}
  #ppi-public-tour #ps-options input::-moz-range-progress{height:3px;border-radius:4px;background:#64e3d3}
  #ppi-public-tour #ps-options input::-moz-range-thumb{width:13px;height:13px;border:0;border-radius:50%;background:white;box-shadow:0 1px 4px #0006}
  @media(max-width:370px){
    #ppi-public-tour #ppi-glass-player:has(#ps-player){gap:0!important;padding-inline:4px!important}
    #ppi-public-tour #ppi-glass-player:has(#ps-player)>button{width:36px!important}
    #ppi-public-tour #ppi-glass-player:has(#ps-player)>span.ps-count{padding-inline:5px!important;margin:0!important;font-size:12px!important}
  }
  </style>
  <section id="ppi-public-landing" aria-label="360°-Tour starten" hidden>
    <img id="ppi-public-cover" alt="Startpanorama dieser 360°-Tour" />
    <div class="ppi-public-landing-shade" aria-hidden="true"></div>
    <div id="ppi-public-landing-preview"
         aria-hidden="true" inert></div>
    <div class="ppi-public-landing-content">
      <span class="ppi-public-landing-kicker">INTERAKTIVE 360°-TOUR</span>
      <h1 id="ppi-public-landing-title">360°-Tour</h1>
      <!-- PPI TOUR LANDING METADATA V1 -->
      <div class="ppi-public-landing-meta">

        <p id="ppi-public-landing-info">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="1.7"
               stroke-linecap="round" stroke-linejoin="round"
               aria-hidden="true" focusable="false">
            <rect x="3" y="6" width="15" height="14" rx="2"/>
            <path d="M7 3h12a2 2 0 0 1 2 2v12"/>
            <circle cx="7.5" cy="10" r="1.5"/>
            <path d="m3 17 5-5 4 4 2-2 4 4"/>
          </svg>
          <span id="ppi-public-landing-panorama-count">
            Entdecke die Panoramen dieser Tour.
          </span>
        </p>

        <p id="ppi-public-landing-visitors" hidden>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="1.7"
               stroke-linecap="round" stroke-linejoin="round"
               aria-hidden="true" focusable="false">
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <span id="ppi-public-landing-visitor-count"></span>
        </p>

      </div>
      <!-- END PPI TOUR LANDING METADATA V1 -->
      <div id="ppi-public-landing-description" hidden></div>
      <button id="ppi-public-start" type="button">Tour starten <span aria-hidden="true">→</span></button>
    </div>
  </section>
  <section class="ppi-public-view" aria-label="360°-Tour" hidden>
    <img id="ppi-public-tour-watermark" alt="" aria-hidden="true" hidden />
    <div id="ppi-public-sphere" aria-label="Interaktives 360°-Panorama" tabindex="0" hidden></div>
    <!-- PPI ANCHORED HIGHLIGHT V2 -->
    <div id="ppi-highlight-depth-stack">
    <template id="ppi-anchored-highlight-template">
    <div class="ppi-anchored-highlight" data-visible="false" aria-hidden="true" inert>
      <svg class="ppi-anchor-lines" aria-hidden="true" focusable="false">
        <path class="ppi-anchor-label-line"/>
        <path class="ppi-anchor-card-line" hidden/>

        <!-- PPI ANCHOR JOINT V1.1 -->
        <g class="ppi-anchor-joint"
           aria-hidden="true"
           pointer-events="none">

          <circle cx="0" cy="0" r="3.3"
                  fill="#263541"
                  stroke="#dce4e8"
                  stroke-width="1.4"/>

          <circle cx="0" cy="0" r="1.3"
                  fill="#ffffff"
                  stroke="none"/>

        </g>
      </svg>
      <span class="ppi-anchor-dot" aria-hidden="true"></span>
      <button type="button" class="ppi-anchor-label" aria-expanded="false" aria-controls="ppi-anchor-description-card">
        <span class="ppi-sign-face">
          <span class="ppi-anchor-info-icon" aria-hidden="true">ⓘ</span>
          <span class="ppi-anchor-name"></span>
          <span class="ppi-town-sign-excerpt"
                aria-hidden="true"></span>
          <span class="ppi-anchor-arrow" aria-hidden="true">⌃</span>
        </span>
      </button>
      <section id="ppi-anchor-description-card" class="ppi-anchor-card" aria-labelledby="ppi-anchor-title" hidden>
        <div class="ppi-anchor-heading">
          <strong id="ppi-anchor-title"></strong>
          <button type="button" class="ppi-anchor-close" aria-label="Information schließen" title="Information schließen">×</button>
        </div>
        <div class="ppi-anchor-description" tabindex="0"></div>
      </section>
    </div>
    </template>
    </div>
    <!-- END PPI ANCHORED HIGHLIGHT V2 -->

    <!-- PPI CINEMATIC INFO V1 -->
    <section id="ppi-cinematic-info"
             data-visible="false"
             data-immediate="true"
             aria-hidden="true"
             aria-labelledby="ppi-cinematic-info-title"
             inert>

      <div class="ppi-cinematic-info-content">

        <div aria-live="polite" aria-atomic="true">

          <h2 id="ppi-cinematic-info-title"></h2>

          <div id="ppi-cinematic-info-text"
               tabindex="0"></div>

        </div>

        <div class="ppi-cinematic-info-controls">

          <span class="ppi-cinematic-info-track"
                aria-hidden="true">

            <span id="ppi-cinematic-info-progress"></span>

          </span>

          <button type="button"
                  id="ppi-cinematic-info-pause"
                  aria-label="Lesezeit anhalten"
                  aria-pressed="false"
                  title="Lesezeit anhalten">Ⅱ</button>

        </div>
      </div>
    </section>
    <!-- END PPI CINEMATIC INFO V1 -->



    <!-- PPI PERMANENT HOME CONTROL V4.19.1 -->
      <?php if (!empty($_['startPageReturnUrl'])): ?>
      <a id="ppi-public-return-home"
         class="ppi-public-return-home"
         href="<?php p($_['startPageReturnUrl']); ?>"
         title="Zurück zur Startseite"
         aria-label="Zurück zur Startseite">
        <svg viewBox="0 0 24 24"
             width="22" height="22"
             fill="none" stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true"
             focusable="false">
          <path d="M3 10.5 12 3l9 7.5"/>
          <path d="M5 9v12h14V9"/>
          <path d="M9 21v-7h6v7"/>
        </svg>
      </a>
      <?php endif; ?>
    <!-- END PPI PERMANENT HOME CONTROL V4.19.1 -->
    <div class="ppi-public-overlay ppi-public-top" id="ppi-public-topbar">
      <div class="ppi-public-tourname"><span class="ppi-tour-icon" aria-hidden="true">◎</span><span id="ppi-public-title">360°-Tour</span></div>
      <div class="ppi-public-toolbar">
        <button type="button" id="ppi-public-help" title="Bedienung" aria-label="Bedienhinweise anzeigen"><span class="ppi-toolbar-glyph" aria-hidden="true">?</span></button>
        <button type="button" id="ppi-public-nav-toggle" title="Panorama-Übersicht" aria-label="Panorama-Übersicht ein- und ausblenden" aria-pressed="false"><span class="ppi-toolbar-glyph" aria-hidden="true">▦</span></button>
        <button type="button" id="ppi-public-autorotate"
          title="Autorotation ausschalten"
          aria-label="Autorotation ausschalten"
          aria-pressed="true"><span class="ppi-toolbar-glyph" aria-hidden="true">⟳</span></button>
        <button type="button"
          id="ppi-public-cast"
          title="Auf TV übertragen"
          aria-label="Auf TV übertragen"
          aria-controls="ppi-public-cast-panel"
          aria-expanded="false">
          <svg viewBox="0 0 24 24"
    width="22" height="22"
    fill="none" stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true">
    <path d="M3 8V5a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-7"/>
    <path d="M3 11a8 8 0 0 1 8 8"/>
    <path d="M3 15a4 4 0 0 1 4 4"/>
    <circle cx="3" cy="19" r="1" fill="currentColor" stroke="none"/>
</svg>
        </button>
        <button type="button" id="ppi-public-fullscreen" title="Vollbild" aria-label="Vollbild umschalten"><span class="ppi-toolbar-glyph" aria-hidden="true">⛶</span></button>
      </div>
    </div>
    <!-- PPI_CINEMA_MODE_0465 -->
    <button type="button"
      id="ppi-public-cinema-toggle"
      title="Menüs ausblenden"
      aria-label="Menüs ausblenden"
      aria-pressed="true"
      hidden>☰</button>
    <div id="ppi-public-message" role="status">Tour wird geladen …</div>
    <div class="ppi-public-overlay ppi-public-bottom" id="ppi-public-bottom">

      <!-- PPI PUBLIC HIGHLIGHT INFO V1 -->
      <div id="ppi-public-highlight-info"
           data-visible="false"
           aria-hidden="true"
           inert>

        <section id="ppi-public-highlight-info-card"
                 aria-labelledby="ppi-public-highlight-info-title"
                 hidden>

          <div class="ppi-highlight-info-heading">
            <strong id="ppi-public-highlight-info-title"></strong>

            <button type="button"
                    id="ppi-public-highlight-info-close"
                    title="Information schließen"
                    aria-label="Information schließen">×</button>
          </div>

          <div id="ppi-public-highlight-info-text"
               tabindex="0"></div>
        </section>

        <button type="button"
                id="ppi-public-highlight-info-button"
                aria-expanded="false"
                aria-controls="ppi-public-highlight-info-card">

          <svg width="20" height="20"
               viewBox="0 0 24 24"
               fill="none"
               stroke="currentColor"
               stroke-width="1.7"
               stroke-linecap="round"
               aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v6"/>
            <circle cx="12" cy="7.5" r=".7"
                    fill="currentColor"/>
          </svg>

          <span id="ppi-public-highlight-info-name"></span>

          <svg class="ppi-highlight-info-arrow"
               width="14" height="14"
               viewBox="0 0 24 24"
               fill="none"
               stroke="currentColor"
               stroke-width="2"
               stroke-linecap="round"
               stroke-linejoin="round"
               aria-hidden="true">
            <path d="m6 15 6-6 6 6"/>
          </svg>

        </button>
      </div>
      <!-- END PPI PUBLIC HIGHLIGHT INFO V1 -->

      <nav id="ppi-public-nav" aria-label="Panoramen dieser Tour" hidden></nav>
    </div>
    <aside id="ppi-public-guide" hidden>Maus / Finger: Panorama drehen · Pfeiltasten: drehen · Strg + ↑/↓: Zoom · Vollbild: ⛶<button type="button" id="ps-feedback-tour">Feedback per E-Mail</button></aside>
    <div id="ppi-public-gyro" hidden>
      <button id="ppi-public-gyro-grip" type="button" aria-label="Gyroskop-Steuerung öffnen" aria-expanded="false"></button>
      <div class="ppi-public-gyro-panel">

        <button type="button" id="ppi-public-gyro-switch" title="Gyroskop einschalten" aria-label="Gyroskop einschalten"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="3" width="10" height="18" rx="2" transform="rotate(-25 12 12)"/><path d="M3 8a9 9 0 0 0 2 10M21 16a9 9 0 0 0-2-10"/></svg></button>
        <button type="button" id="ppi-public-mobile-autorotate"
          aria-pressed="true" title="Autorotation ausschalten" aria-label="Autorotation ausschalten"><span class="ppi-toolbar-glyph" aria-hidden="true">⟳</span></button>
        <button type="button" id="ppi-public-mobile-nav" aria-pressed="false" title="Panorama-Uebersicht anzeigen" aria-label="Panorama-Uebersicht anzeigen"><span class="ppi-toolbar-glyph" aria-hidden="true">▦</span></button>
        <button type="button"
          id="ppi-public-mobile-cast"
          aria-controls="ppi-public-cast-panel"
          aria-expanded="false" title="Auf TV übertragen" aria-label="Auf TV übertragen"><svg viewBox="0 0 24 24"
    width="22" height="22"
    fill="none" stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true">
    <path d="M3 8V5a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-7"/>
    <path d="M3 11a8 8 0 0 1 8 8"/>
    <path d="M3 15a4 4 0 0 1 4 4"/>
    <circle cx="3" cy="19" r="1" fill="currentColor" stroke="none"/>
</svg></button>
        <button type="button" id="ps-feedback-mobile" title="Feedback per E-Mail" aria-label="Feedback per E-Mail"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg></button>
        <button type="button" id="ppi-public-mobile-fullscreen" title="Vollbild umschalten" aria-label="Vollbild umschalten"><span class="ppi-toolbar-glyph" aria-hidden="true">⛶</span></button>
      </div>
    </div>
  </section>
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
</main>
<style>
  <?php include __DIR__ . '/public-share-unavailable.css.php'; ?>
  #ppi-public-tour:fullscreen{width:100%;height:100%;background:#08121b}
  #ppi-public-tour[data-hotspot-size="xsmall"]{--ppi-hotspot-scale:.72}
  #ppi-public-tour[data-hotspot-size="small"]{--ppi-hotspot-scale:.8}
  #ppi-public-tour[data-hotspot-size="large"]{--ppi-hotspot-scale:1.2}
  #ppi-public-tour[data-hotspot-size="xlarge"]{--ppi-hotspot-scale:1.28}
  #ppi-public-tour .ppi-public-view{position:absolute;inset:0;border:0;border-radius:0;padding:0;background:#08121b;overflow:hidden}
  #ppi-public-tour-watermark{position:absolute;z-index:4;pointer-events:none;object-fit:contain;transform:translate(-50%,-50%);max-width:50vw;max-height:40vh;opacity:0;transition:opacity .24s ease,transform .16s ease-out;will-change:transform,opacity,left,top;}
  #ppi-public-sphere{position:absolute;inset:0;width:100%;height:100%;overflow:hidden;touch-action:none;outline:none}
  #ppi-public-sphere canvas{display:block;width:100%;height:100%;touch-action:none}
  #ppi-public-sphere .ppi-hotspot{position:absolute;z-index:2;min-width:46px;min-height:46px;border:2px solid white!important;border-radius:50%;background:#1468a1!important;color:#fff!important;font-size:23px;box-shadow:0 2px 13px #0009;transform:translate(-50%,-50%);cursor:pointer}
  #ppi-public-tour .ppi-public-overlay{position:absolute;z-index:5;pointer-events:none;left:0;right:0;display:flex;gap:10px;padding:16px max(16px,env(safe-area-inset-right)) 16px max(16px,env(safe-area-inset-left));box-sizing:border-box}
  #ppi-public-tour .ppi-public-overlay>*{pointer-events:auto}
  #ppi-public-tour .ppi-public-top{top:0;align-items:flex-start;justify-content:space-between;background:transparent}
  #ppi-public-tour .ppi-public-tourname{display:flex;align-items:center;gap:9px;padding:9px 13px;border:1px solid rgba(255,255,255,.23);background:rgba(7,20,31,.47);color:#fff;border-radius:13px;backdrop-filter:blur(9px);text-shadow:0 1px 4px #0008;font-weight:650;max-width:min(66vw,620px)}
  #ppi-public-tour .ppi-public-tourname span:last-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  #ppi-public-tour .ppi-tour-icon{font-size:24px;line-height:16px}
  #ppi-public-tour .ppi-public-toolbar{display:flex;gap:7px;padding:5px;border:1px solid #ffffff3b;background:rgba(7,20,31,.47);border-radius:13px;backdrop-filter:blur(9px)}
  #ppi-public-tour .ppi-public-toolbar button{background:transparent!important;border:0!important;color:#fff!important;width:38px;height:38px;border-radius:9px;font-size:22px;cursor:pointer}
  /* Autorotation: sichtbarer Aktivzustand */
  #ppi-public-tour #ppi-public-autorotate[aria-pressed="true"]{
    color:#b9e8ff!important;
    background:rgba(51,144,205,.28)!important;
  }
  #ppi-public-tour #ppi-public-autorotate[aria-pressed="false"]{
    opacity:.66;
  }
  #ppi-public-tour #ppi-public-mobile-autorotate[aria-pressed="true"]{
    border-color:#b9e8ff!important;
    color:#b9e8ff!important;
  }
  /* 0.4.62.48: keep every toolbar glyph geometrically centred on hover.
     Nextcloud's generic button styles must not move/resize these buttons. */
  #ppi-public-tour .ppi-public-toolbar button{
    display:flex!important;align-items:center!important;justify-content:center!important;
    padding:0!important;margin:0!important;min-width:0!important;min-height:0!important;
    flex:0 0 38px;box-sizing:border-box!important;line-height:1!important;
    transform:none!important;vertical-align:middle!important;
  }
  #ppi-public-tour .ppi-public-toolbar button:hover,#ppi-public-tour .ppi-public-toolbar button:focus-visible{
    background:#ffffff2c!important;transform:none!important;
  }
  #ppi-public-tour .ppi-public-bottom{bottom:0;justify-content:center;padding-bottom:max(16px,env(safe-area-inset-bottom));background:transparent}
  #ppi-public-nav[hidden]{display:none!important}
  #ppi-public-nav-toggle[hidden],#ppi-public-mobile-nav[hidden]{display:none!important}
  #ppi-public-nav{display:flex;gap:7px;max-width:min(100%,1200px);overflow-x:auto;overscroll-behavior-x:contain;scrollbar-width:thin;padding:7px;border:1px solid #ffffff3b;background:rgba(7,20,31,.48);border-radius:13px;backdrop-filter:blur(9px)}
  #ppi-public-nav button{flex:none;max-width:180px;min-height:36px;padding:7px 12px;border-radius:8px;border:1px solid #ffffff66;background:#101f31b5;color:#fff;cursor:pointer;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  #ppi-public-nav button[aria-current="true"]{border-color:#fff;box-shadow:0 0 0 2px #fff;font-weight:700}
  #ppi-public-nav .ppi-public-nav-card{display:flex;flex-direction:column;align-items:stretch;gap:5px;width:132px;max-width:132px;min-height:0;padding:5px;border-radius:10px;overflow:hidden;white-space:normal;text-align:left;transition:transform .15s ease,border-color .15s ease}
  #ppi-public-nav .ppi-public-nav-card:hover,#ppi-public-nav .ppi-public-nav-card:focus-visible{transform:translateY(-2px);border-color:#fff}
  #ppi-public-nav .ppi-public-nav-card img{display:block;width:100%;height:69px;object-fit:cover;border-radius:6px;background:#2d3d4a}
  #ppi-public-nav .ppi-public-nav-card span{font:500 11px/1.25 system-ui,sans-serif;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
  #ppi-public-nav .ppi-public-nav-card.ppi-public-no-thumb{justify-content:center;min-height:70px}
  #ppi-public-landing-description{font:400 clamp(13px,1.4vw,17px)/1.4 system-ui,sans-serif;white-space:normal;max-width:680px;max-height:none;overflow:visible;margin:8px 0 14px;opacity:.93;text-align:left;text-shadow:0 2px 10px #0008;overflow-wrap:anywhere}
  #ppi-public-landing-description[hidden]{display:none!important}
  #ppi-public-landing-description p{font:inherit!important;color:inherit!important;margin:0 0 7px!important}
  #ppi-public-landing-description ul,#ppi-public-landing-description ol{display:block;max-width:100%;box-sizing:border-box;margin:5px 0 9px;padding-left:26px;text-align:left;overflow-wrap:anywhere}
  #ppi-public-landing-description ul{list-style-type:disc!important;list-style-position:outside!important}
  #ppi-public-landing-description ol{list-style-type:decimal!important;list-style-position:outside!important}
  #ppi-public-landing-description li{display:list-item!important;margin:2px 0;color:#fff!important;list-style:inherit}
  #ppi-public-landing-description li::marker{color:#fff!important}
  #ppi-public-landing-description a{color:#bde3ff;text-decoration:underline;text-underline-offset:2px;overflow-wrap:anywhere}
  #ppi-public-landing-description a:hover,#ppi-public-landing-description a:focus-visible{color:#fff}
  #ppi-public-landing-description svg.ppi-inline-quad{display:inline-block;width:1.65em;height:1em;vertical-align:-.16em;fill:none;stroke:currentColor;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}
  #ppi-public-landing-description svg.ppi-inline-drone{display:inline-block;width:1.65em;height:1em;vertical-align:-.16em;fill:none;stroke:currentColor;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}
  #ppi-public-landing-description .ppi-inline-360{display:inline-flex;align-items:center;justify-content:center;vertical-align:.04em;border:1.5px solid currentColor;border-radius:50%;font:bold .72em/1 system-ui,sans-serif;width:2.5em;height:1.4em;white-space:nowrap;letter-spacing:-.03em}
  #ppi-public-message{position:absolute;z-index:6;left:50%;top:50%;transform:translate(-50%,-50%);max-width:90vw;pointer-events:none;padding:11px 16px;color:#fff;background:rgba(7,20,31,.7);border-radius:10px;text-align:center;backdrop-filter:blur(8px)}
  #ppi-public-message:empty{display:none!important}
  #ppi-public-guide{position:absolute;z-index:7;right:16px;top:76px;max-width:min(400px,85vw);background:rgba(7,20,31,.78);backdrop-filter:blur(10px);border:1px solid #ffffff56;border-radius:12px;color:#fff;padding:14px;line-height:1.65}
  /* Match the established Files/Photos sliding gyro tab, mobile touch only. */
  #ppi-public-gyro{position:absolute;z-index:8;right:0;top:76%;transform:translateY(-50%) translateX(calc(100% - 14px));
    display:flex;align-items:stretch;gap:0;width:min(184px,92vw);min-height:72px;box-sizing:border-box;overflow:hidden;
    border:1px solid rgba(255,255,255,.88);border-right:0;border-radius:13px 0 0 13px;
    background:rgba(8,18,28,.20);color:#fff;backdrop-filter:blur(2px);box-shadow:0 10px 28px rgba(0,0,0,.14);
    visibility:hidden;pointer-events:none;transition:transform .29s cubic-bezier(.2,.8,.25,1)}
  #ppi-public-gyro[data-open="true"]{transform:translateY(-50%) translateX(0)}
  #ppi-public-gyro-grip{flex:0 0 14px;align-self:stretch;min-height:72px;border:0!important;border-radius:0!important;
    background:transparent!important;color:transparent!important;cursor:pointer;padding:0!important;touch-action:manipulation}
  #ppi-public-gyro .ppi-public-gyro-panel{display:flex;flex:1;min-width:0;flex-direction:column;align-items:flex-start;justify-content:center;
    text-align:left;gap:6px;padding:9px 19px 9px 7px;box-sizing:border-box;opacity:0;visibility:hidden;pointer-events:none;
    transition:opacity .2s ease,visibility .2s ease}
  #ppi-public-gyro[data-open="true"] .ppi-public-gyro-panel{opacity:1;visibility:visible;pointer-events:auto}
  #ppi-public-gyro .ppi-public-gyro-panel strong{display:block;width:100%;box-sizing:border-box;min-width:0;
    font:600 12px/1.35 system-ui,sans-serif;color:#fff;text-shadow:0 1px 3px #0009;
    padding:0 2px 2px;text-align:left;white-space:nowrap}
  #ppi-public-gyro-switch,#ppi-public-mobile-autorotate,#ppi-public-mobile-nav,#ppi-public-mobile-fullscreen,#ppi-public-mobile-cast{border:1px solid rgba(255,255,255,.88)!important;background:rgba(8,18,28,.20)!important;
    border-radius:999px;color:#fff!important;padding:8px 10px;cursor:pointer;font:600 12px system-ui,sans-serif;
    touch-action:manipulation;white-space:nowrap;text-shadow:0 1px 3px #0009;
    width:100%;min-height:35px;box-sizing:border-box;display:flex;align-items:center;justify-content:center;text-align:center}
  /* Mobile side tab: a vertical, equally sized control stack aligned with the heading.
     Scoped to this panel to avoid Nextcloud's global button/layout rules. */
  #ppi-public-gyro .ppi-public-gyro-panel{display:flex!important;flex-direction:column!important;
    align-items:stretch!important;justify-content:flex-start!important;gap:6px!important;
    min-width:0;max-width:100%;}
  #ppi-public-gyro .ppi-public-gyro-panel > button{display:flex!important;flex:0 0 auto!important;
    width:100%!important;max-width:100%!important;min-width:0!important;
    min-height:35px!important;margin:0!important;box-sizing:border-box!important;}
  #ppi-public-gyro .ppi-public-gyro-panel > button[hidden]{display:none!important;}
  @media(hover:hover) and (pointer:fine){#ppi-public-gyro{display:none!important}}
  @media(pointer:coarse){
    #ppi-public-tour .ppi-public-toolbar{display:none!important}
    #ppi-public-guide{display:none!important}
    #ppi-public-gyro .ppi-public-gyro-panel{padding:9px 19px 9px 7px}
  }
  @media(prefers-reduced-motion:reduce){#ppi-public-gyro{transition:none}}
  /* Matching loading veil from the standalone editor, now on public panoramas too. */
  #ppi-public-sphere .ppi-sphere-loading{position:absolute;inset:0;z-index:9;overflow:hidden;background:#121820;
    display:flex;align-items:center;justify-content:center;color:white;font:600 15px/1.3 system-ui,sans-serif;
    opacity:1;transition:opacity .52s ease-out;pointer-events:none}
  #ppi-public-sphere .ppi-sphere-loading-done{opacity:0}
  #ppi-public-sphere .ppi-sphere-loading-done .ppi-sphere-loading-content{opacity:0;transition:opacity .15s ease-out}
  #ppi-public-sphere .ppi-sphere-loading-preview{position:absolute;inset:-24px;background-position:center;background-size:cover;
    filter:blur(17px);transform:scale(1.05);opacity:.65}
  #ppi-public-sphere .ppi-sphere-loading-progress-preview{position:absolute;inset:-24px;background-position:center;background-size:cover;filter:blur(12px);transform:scale(1.05);opacity:.83;clip-path:inset(0 0 100% 0);transition:clip-path .55s cubic-bezier(.35,0,.25,1);pointer-events:none}
#ppi-public-sphere .ppi-sphere-loading-preview-complete{clip-path:inset(0 0 0 0)}
#ppi-public-sphere .ppi-sphere-loading-content{position:relative;z-index:1;padding:20px 24px;width:min(330px,86%);
    box-sizing:border-box;border-radius:16px;background:rgba(8,16,25,.55);border:1px solid rgba(255,255,255,.2);
    backdrop-filter:blur(8px);text-align:center}
  #ppi-public-sphere .ppi-sphere-loading-spinner{width:36px;height:36px;border:3px solid rgba(255,255,255,.26);
    border-top-color:#fff;border-radius:50%;margin:0 auto 15px;animation:ppi-public-spin .9s linear infinite}
  #ppi-public-sphere .ppi-sphere-loading-detail{font:500 12px/1.4 system-ui,sans-serif;margin-top:6px;opacity:.85}
  #ppi-public-sphere .ppi-sphere-loading-track{width:100%;height:7px;border-radius:999px;overflow:hidden;
    background:rgba(255,255,255,.24);margin-top:16px}
  #ppi-public-sphere .ppi-sphere-loading-fill{width:32%;height:100%;border-radius:inherit;background:#fff;
    animation:ppi-public-loading 1.5s ease-in-out infinite}
  @keyframes ppi-public-spin{to{transform:rotate(360deg)}}
  @keyframes ppi-public-loading{0%{transform:translateX(-110%)}50%{transform:translateX(110%)}100%{transform:translateX(320%)}}
  @media(prefers-reduced-motion:reduce){#ppi-public-sphere .ppi-sphere-loading-spinner,#ppi-public-sphere .ppi-sphere-loading-fill{animation:none}#ppi-public-sphere .ppi-sphere-loading{transition:none}}
  @media(max-width:650px){
    #ppi-public-tour .ppi-public-overlay{padding:9px}
    #ppi-public-tour .ppi-public-tourname{max-width:52vw;padding:9px;font-size:13px}
    #ppi-public-tour .ppi-public-toolbar{gap:2px}
    #ppi-public-tour .ppi-public-toolbar button{width:33px;height:34px;flex-basis:33px;font-size:19px}
    #ppi-public-tour .ppi-public-bottom{padding-bottom:max(9px,env(safe-area-inset-bottom))}
    #ppi-public-nav{max-width:100%;}
    #ppi-public-nav .ppi-public-nav-card{width:102px;max-width:102px;padding:5px}
    #ppi-public-nav .ppi-public-nav-card img{height:55px}
  }

/* PPI PANORAMA CROSSFADE CSS V4D */

#ppi-public-sphere
.ppi-sphere-loading.ppi-transition-crossfade-v4d {
    background:transparent;
    opacity:1;
    transition:none;
    pointer-events:auto;
    touch-action:none;
}

#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-transition-snapshot-v4d {
    position:absolute;
    inset:0;
    display:block;
    width:100%;
    height:100%;
    object-fit:fill;
    pointer-events:none;
}

#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-preview,
#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-progress-preview {
    display:none;
}

#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-content {
    position:absolute;
    left:50%;
    bottom:max(28px,env(safe-area-inset-bottom));
    transform:translateX(-50%);
    width:auto;
    max-width:85%;
    padding:12px 18px;
    border-radius:12px;
    font-size:12px;
    background:rgba(8,16,25,.58);
    opacity:0;
    animation:ppi-transition-wait-v4d .2s .5s forwards;
}

#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-spinner {
    width:22px;
    height:22px;
    border-width:2px;
    margin:0 auto 7px;
}

#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-detail,
#ppi-public-sphere
.ppi-transition-crossfade-v4d
.ppi-sphere-loading-track {
    display:none;
}

@keyframes ppi-transition-wait-v4d {
    to { opacity:1; }
}

#ppi-public-sphere
.ppi-sphere-loading.ppi-transition-crossfade-v4d
.ppi-sphere-loading-content {
    pointer-events:none;
}

#ppi-public-sphere
.ppi-sphere-loading.ppi-transition-crossfade-ready-v4d {
    opacity:0;
    transition:opacity var(--ppi-transition-duration,800ms) ease-in-out;
}

#ppi-public-sphere
.ppi-transition-crossfade-ready-v4d
.ppi-sphere-loading-content {
    display:none;
    animation:none;
}

@media(prefers-reduced-motion:reduce) {
    #ppi-public-sphere
    .ppi-sphere-loading.ppi-transition-crossfade-ready-v4d {
        transition:none;
    }

    #ppi-public-sphere
    .ppi-transition-crossfade-v4d
    .ppi-sphere-loading-content {
        animation:none;
        opacity:1;
    }
}

/* END PPI PANORAMA CROSSFADE CSS V4D */

/* PPI PANORAMA MOTION CSS V4E */

#ppi-public-sphere
.ppi-transition-motion-v4e
.ppi-transition-snapshot-v4d {
    transform:scale(1);
    transform-origin:50% 50%;
}

#ppi-public-sphere
.ppi-transition-motion-v4e.ppi-transition-crossfade-ready-v4d
.ppi-transition-snapshot-v4d {
    transform:scale(1.22);
    transition:transform
        var(--ppi-transition-duration,800ms)
        ease-in-out;
}

/* Keep navigation markers aligned with the actual
   panorama view after the temporary visual movement. */

#ppi-public-sphere:has(>
    .ppi-transition-motion-v4e.ppi-transition-crossfade-ready-v4d)
.ppi-hotspot {
    visibility:hidden;
    pointer-events:none;
}

@media(prefers-reduced-motion:reduce) {

    #ppi-public-sphere
    .ppi-transition-motion-v4e.ppi-transition-crossfade-ready-v4d
    .ppi-transition-snapshot-v4d {
        transform:none;
        transition:none;
    }
}

/* END PPI PANORAMA MOTION CSS V4E */

/* PPI PANORAMA IRIS CSS V4F */

/* The old panorama stays underneath the circular
   reveal of the new WebGL canvas. */

#ppi-public-sphere
.ppi-sphere-loading.ppi-transition-iris-v4f {
    opacity:1;
    transition:none;
}

#ppi-public-sphere
.ppi-sphere-loading.ppi-transition-iris-v4f.ppi-transition-crossfade-ready-v4d {
    opacity:1;
    transition:none;
}

#ppi-public-sphere
> canvas.ppi-transition-iris-target-v4f {
    position:absolute;
    inset:0;
    z-index:10;
    width:100%;
    height:100%;
    pointer-events:none;
}

/* Prevent interaction with markers until the
   circular reveal has finished. */

#ppi-public-sphere:has(>
    canvas.ppi-transition-iris-target-v4f)
.ppi-hotspot {
    visibility:hidden;
    pointer-events:none;
}

#ppi-public-sphere
.ppi-transition-iris-v4f.ppi-transition-crossfade-ready-v4d
.ppi-sphere-loading-content {
    display:none;
    animation:none;
}

@media(prefers-reduced-motion:reduce) {

    #ppi-public-sphere
    > canvas.ppi-transition-iris-target-v4f {
        clip-path:none!important;
    }
}

/* END PPI PANORAMA IRIS CSS V4F */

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
/* Public view: match projected anchor and CSS size on both edges. */
/* PPI SPATIAL HOTSPOT SCALE V12 */

#ppi-public-sphere .ppi-hotspot-person {
    transform-origin:50% var(--ppi-hotspot-anchor-y,70%)!important;

    transform:
        translate(-50%,calc(0px - var(--ppi-hotspot-anchor-y,70%)))
        scale(
            calc(
                var(--ppi-hotspot-scale,1) *
                var(--ppi-hotspot-depth-scale,1)
            )
        )!important;
}

@media(max-width:650px){

    #ppi-public-sphere .ppi-hotspot-person {

        transform:
            translate(-50%,calc(0px - var(--ppi-hotspot-anchor-y,70%)))
            scale(
                calc(
                    var(--ppi-hotspot-scale,1) *
                    var(--ppi-hotspot-depth-scale,1) *
                    .8
                )
            )!important;
    }
}


/* PPI SVG PIN ANCHOR 0.4.75 V1C */
/* Keep the visible SVG tip at the projected position.
   Container: 116px; figure: 76 x 100px.
   Square SVG centered vertically: 12px inset.
   Anchor: 116px - 12px = 104px. */
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-map-pin,
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-chat-pin,
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-label-pin,
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-outline-pin,
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-gps-pin,
#ppi-public-sphere .ppi-hotspot-person.ppi-hotspot-you-pin {
    --ppi-hotspot-anchor-y:104px;
}
/* END PPI SVG PIN ANCHOR 0.4.75 V1C */

/* END PPI SPATIAL HOTSPOT SCALE V12 */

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


  /* 0.4.59: first-view public landing, before the immersive viewer. */
  #ppi-public-landing{position:absolute;inset:0;z-index:12;display:flex;align-items:end;justify-content:flex-start;overflow:hidden;background:#0e1924}
  #ppi-public-cover{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;filter:brightness(.82)}
  #ppi-public-landing .ppi-public-landing-shade{position:absolute;inset:0;background:linear-gradient(0deg,rgba(3,11,20,.9),rgba(3,11,20,.45) 43%,rgba(3,11,20,.03) 85%)}
  #ppi-public-landing .ppi-public-landing-content{position:relative;z-index:1;width:min(760px,calc(100% - 48px));margin:0 max(24px,env(safe-area-inset-left)) max(40px,env(safe-area-inset-bottom));color:#fff;text-align:left;text-shadow:0 1px 9px #0008}
  #ppi-public-landing .ppi-public-landing-kicker{font-weight:750;letter-spacing:.15em;font-size:12px;color:#e0efff}
  #ppi-public-landing h1{font:750 clamp(30px,5.5vw,64px)/1.12 system-ui,sans-serif;margin:12px 0 12px;color:#fff;overflow-wrap:anywhere}
  #ppi-public-landing p{font:400 clamp(14px,2vw,18px)/1.5 system-ui,sans-serif;margin:0 0 25px;color:#f0f4f8}
  @media(max-height:650px){#ppi-public-landing h1{font-size:clamp(24px,4.5vw,44px);margin:5px 0 6px}#ppi-public-landing p{margin-bottom:10px}#ppi-public-landing-description{font-size:13px;line-height:1.25;margin:4px 0 8px}#ppi-public-landing-description p{margin-bottom:3px!important}#ppi-public-landing-description ul,#ppi-public-landing-description ol{margin:2px 0 4px}#ppi-public-start{min-height:42px;padding:10px 18px}}
  #ppi-public-start{display:inline-flex;gap:18px;align-items:center;justify-content:center;padding:14px 25px;border:1px solid #ffffff80;border-radius:12px;background:#fff!important;color:#102132!important;font-weight:750;font-size:16px;cursor:pointer;box-shadow:0 8px 28px #0005;min-height:50px}
  #ppi-public-start:hover,#ppi-public-start:focus-visible{background:#e9f4ff!important;transform:translateY(-1px);outline-offset:3px}
  #ppi-public-start:disabled{opacity:.6;cursor:wait}
  @media(max-width:650px){#ppi-public-landing .ppi-public-landing-content{width:calc(100% - 36px);margin:0 18px max(42px,env(safe-area-inset-bottom))}#ppi-public-start{width:100%}}
  @media(prefers-reduced-motion:reduce){#ppi-public-start:hover{transform:none}}
  .ppi-tour-password-form{display:flex;flex-direction:column;align-items:stretch;gap:12px;margin:22px auto 0;width:min(360px,100%);text-align:left}
  .ppi-tour-password-form label{font-weight:650;color:#fff}
  .ppi-tour-password-form input{width:100%;min-height:46px;border:1px solid #8297ab;border-radius:9px;padding:11px 13px;background:#f7fbff;color:#122334;font:inherit}
  .ppi-tour-password-form button{min-height:46px;border-radius:9px;border:1px solid #b1d1e6;background:#d3efff;color:#102336;font-weight:700;cursor:pointer}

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


/* 0.4.62.29: Preserve SVG transparency instead of drawing a blue button or cream box. */
#ppi-public-sphere .ppi-hotspot.ppi-hotspot-map-pin,
#ppi-public-sphere .ppi-hotspot.ppi-hotspot-chat-pin,
#ppi-public-sphere .ppi-hotspot:is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin),
#ppi-public-sphere .ppi-hotspot.ppi-hotspot-outline-pin{
  background:transparent!important;border:0!important;border-radius:0!important;box-shadow:none!important;
}
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  background:transparent!important;border:0!important;border-radius:0!important;padding:0!important;
}

/* 0.4.62.30: recolorable SVG silhouettes only, preserving transparent cutouts. */
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{background:var(--ppi-svg-pin-color,#1687bc)!important;padding:0!important;border:0!important;border-radius:0!important;-webkit-mask-position:center;-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;mask-position:center;mask-size:contain;mask-repeat:no-repeat}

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
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
  filter:drop-shadow(0 3px 3px rgba(0,0,0,.48))!important;
}

/* 0.4.62.40: SVG pin shadow (correct pseudo-element selectors). Blur the outer unmasked shadow layer,
   while its pseudo-element carries the SVG silhouette. This produces a soft
   edge; JS translates this layer in sync with the double-hop pin animation. */
#ppi-public-sphere .ppi-hotspot-pin-shadow{display:none!important;}
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-shadow,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-shadow,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-shadow,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-shadow{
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
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-shadow::before,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-shadow::before,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-shadow::before,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-shadow::before{
  content:"";position:absolute;inset:0;
  background:rgba(0,0,0,.8);
  -webkit-mask-image:var(--ppi-shadow-mask,none);
  mask-image:var(--ppi-shadow-mask,none);
  -webkit-mask-position:center;-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;
  mask-position:center;mask-size:contain;mask-repeat:no-repeat;
}
#ppi-public-sphere .ppi-hotspot-map-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-chat-pin .ppi-hotspot-pin-figure,
#ppi-public-sphere :is(.ppi-hotspot-label-pin,.ppi-hotspot-gps-pin,.ppi-hotspot-you-pin) .ppi-hotspot-pin-figure,
#ppi-public-sphere .ppi-hotspot-outline-pin .ppi-hotspot-pin-figure{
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

/* PPI PUBLIC PASSWORD MOBILE KEYBOARD V22
   Scoped only to password forms: public tour and public startpage.
   No layout changes to unlocked content or non-password errors. */
@media (max-width: 700px), (pointer: coarse) and (max-height: 850px) {
  #ppi-public-tour > #ppi-public-unavailable:has(.ppi-tour-password-form),
  #ppi-public-startpage > #ppi-public-unavailable.ppi-public-password-state {
    box-sizing: border-box !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior-y: contain;
    -webkit-overflow-scrolling: touch;
    padding: max(14px, env(safe-area-inset-top)) 12px
             max(22px, env(safe-area-inset-bottom)) !important;
    scroll-padding-top: 12px;
  }
  /* Keep the login centered until the keyboard is activated. */
  #ppi-public-tour > #ppi-public-unavailable:has(.ppi-tour-password-form:focus-within),
  #ppi-public-startpage > #ppi-public-unavailable.ppi-public-password-state:has(form:focus-within) {
    align-items: flex-start !important;
    justify-content: center !important;
    /* Scroll area under an on-screen keyboard, even when 100dvh does not shrink. */
    padding-top: max(12px, env(safe-area-inset-top)) !important;
    padding-bottom: max(48vh, 220px) !important;
  }
  #ppi-public-tour > #ppi-public-unavailable:has(.ppi-tour-password-form:focus-within)
    .ppi-public-unavailable-card,
  #ppi-public-startpage > #ppi-public-unavailable.ppi-public-password-state:has(form:focus-within)
    .ppi-public-password-stack {
    flex-shrink: 0 !important;
    margin-block: 0 auto !important;
  }
  #ppi-public-tour .ppi-tour-password-form input[type="password"],
  #ppi-public-startpage .ppi-public-password-stack input[type="password"] {
    font-size: 16px !important;
    scroll-margin-top: 16px;
    scroll-margin-bottom: 48vh;
  }
  #ppi-public-tour > #ppi-public-unavailable:has(.ppi-tour-password-form)
    .ppi-public-unavailable-card,
  #ppi-public-startpage > #ppi-public-unavailable.ppi-public-password-state
    .ppi-public-password-stack {
    max-width: 100% !important;
    min-width: 0 !important;
  }
}



  /* PPI_TOUR_TOOLBAR_ALIGNMENT_0465_V2
     Optische Zentrierung der vorhandenen Symbole.
     Originale Toolbar-Abmessungen bleiben erhalten. */

  #ppi-public-tour .ppi-public-top {
    align-items: center;
  }

  #ppi-public-tour .ppi-public-toolbar > button {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 !important;
    line-height: 1 !important;
  }

  #ppi-public-tour .ppi-toolbar-glyph {
    display: block;
    font-family: system-ui, sans-serif;
    font-size: inherit;
    font-weight: 500;
    line-height: 1;
    color: inherit;
    transform: translateY(-1px);
    pointer-events: none;
  }

  /* Aktive Autorotation: weißes Symbol und
     neutraler Hintergrund statt hellblauer Farbe. */
  #ppi-public-tour #ppi-public-autorotate[aria-pressed="true"] {
    color: #fff !important;
    background: rgba(255,255,255,.13) !important;
    opacity: 1;
  }

  #ppi-public-tour #ppi-public-autorotate[aria-pressed="true"]:hover,
  #ppi-public-tour #ppi-public-autorotate[aria-pressed="true"]:focus-visible {
    background: rgba(255,255,255,.20) !important;
  }

  /* Linkes Tour-Symbol und Schrift vertikal ausrichten */
  #ppi-public-tour .ppi-public-tourname {
    align-items: center;
  }

  #ppi-public-tour .ppi-public-tourname .ppi-tour-icon {
    display: inline-flex;
    width: 24px;
    height: 24px;
    flex: 0 0 24px;
    align-items: center;
    justify-content: center;
    line-height: 1;
    transform: translateY(-1px);
  }

  #ppi-public-tour .ppi-public-tourname #ppi-public-title {
    line-height: 1.2;
  }


  /* PPI_AUTOROTATE_GLYPH_ADJUST_0465
     Nur das Rotationssymbol optisch korrigieren.
     Hover-Flaeche und Button-Abmessungen bleiben unveraendert. */
  #ppi-public-tour #ppi-public-autorotate .ppi-toolbar-glyph {
    transform: translateY(-3px) scale(1.08);
    transform-origin: center center;
  }


  /* PPI_CINEMA_MODE_0465
     Automatische Ausblendung der oberen Leisten.
     Tour-Navigation bleibt unverändert. */

  #ppi-public-tour #ppi-public-topbar {
    padding-right:
      calc(54px + max(16px, env(safe-area-inset-right)));
  }

  #ppi-public-tour #ppi-public-topbar > .ppi-public-tourname,
  #ppi-public-tour #ppi-public-topbar > .ppi-public-toolbar {
    transition:
      opacity .45s ease,
      transform .45s ease,
      visibility 0s;
  }

  #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
    > .ppi-public-tourname,
  #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
    > .ppi-public-toolbar {
    opacity: 0;
    visibility: hidden;
    transform: translateY(-12px);
    pointer-events: none !important;
    transition:
      opacity .45s ease,
      transform .45s ease,
      visibility 0s linear .45s;
  }

  #ppi-public-tour #ppi-public-cinema-toggle {
    position: absolute;
    top: 21px;
    right: max(16px, env(safe-area-inset-right));
    z-index: 8;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    min-width: 38px;
    min-height: 38px;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    border: 1px solid rgba(255,255,255,.23);
    border-radius: 10px;
    background: rgba(7,20,31,.47);
    color: #fff;
    font: 22px/1 system-ui,sans-serif;
    cursor: pointer;
    backdrop-filter: blur(9px);
    -webkit-backdrop-filter: blur(9px);
    transition: background .2s ease;
    touch-action: manipulation;
  }

  #ppi-public-tour #ppi-public-cinema-toggle:hover,
  #ppi-public-tour #ppi-public-cinema-toggle:focus-visible {
    background: rgba(255,255,255,.20);
  }

  #ppi-public-tour #ppi-public-cinema-toggle[hidden] {
    display: none !important;
  }

  @media(max-width:650px) {
    #ppi-public-tour #ppi-public-cinema-toggle {
      top: 14px;
      right: max(9px, env(safe-area-inset-right));
    }
  }

  @media(prefers-reduced-motion:reduce) {
    #ppi-public-tour #ppi-public-topbar > .ppi-public-tourname,
    #ppi-public-tour #ppi-public-topbar > .ppi-public-toolbar {
      transition: none !important;
    }
  }


  /* PPI_UNIFIED_HEADER_HEIGHT_0465
     Referenz: linke Tour-Titelflaeche = 44px.
     Nur obere Bedienelemente, keine Tour-Navigation. */

  /* Gemeinsame Oberkante */
  #ppi-public-tour #ppi-public-topbar {
    align-items: flex-start;
  }

  /* Linke Titelflaeche: feste Aussenhoehe */
  #ppi-public-tour .ppi-public-tourname {
    height: 44px;
    min-height: 44px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
  }

  /* Rechte Werkzeugleiste: ebenfalls 44px */
  #ppi-public-tour .ppi-public-toolbar {
    height: 44px;
    min-height: 44px;
    box-sizing: border-box;
    padding: 0 5px;
    align-items: center;
  }

  /* Innenflaechen: 42px innerhalb des 44px-Rahmens */
  #ppi-public-tour .ppi-public-toolbar > button {
    width: 34px !important;
    min-width: 34px !important;
    max-width: 34px !important;
    height: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    flex: 0 0 34px !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
  }

  /* Der schwebende Kino-Modus-Schalter */
  #ppi-public-tour #ppi-public-cinema-toggle {
    top: 16px;
    height: 44px;
    min-height: 44px;
    max-height: 44px;
    width: 44px;
    min-width: 44px;
    max-width: 44px;
    box-sizing: border-box;
    border-radius: 13px;
  }

  /* Schmale Ansicht:
     gleiche Hoehe, bestehende kompakte Breiten */
  @media(max-width:650px) {
    #ppi-public-tour .ppi-public-toolbar > button {
      width: 33px !important;
      min-width: 33px !important;
      max-width: 33px !important;
      flex-basis: 33px !important;
    }

    #ppi-public-tour #ppi-public-cinema-toggle {
      top: 9px;
    }
  }


  /* PPI_CINEMA_VISUAL_POLISH_0465
     Transparente Menues, dezente Schatten,
     sanftere Ausblendanimation. */

  #ppi-public-tour .ppi-public-tourname,
  #ppi-public-tour .ppi-public-toolbar {
    background: rgba(7,20,31,.35);
    box-shadow: 0 4px 14px rgba(0,0,0,.24);
  }

  #ppi-public-tour #ppi-public-cinema-toggle {
    background: rgba(7,20,31,.35);
    box-shadow: 0 4px 14px rgba(0,0,0,.24);
  }

  #ppi-public-tour #ppi-public-nav {
    background: rgba(7,20,31,.30);
    border-color: rgba(255,255,255,.25);
    box-shadow: 0 5px 18px rgba(0,0,0,.25);
  }

  #ppi-public-tour .ppi-public-toolbar > button:hover,
  #ppi-public-tour .ppi-public-toolbar > button:focus-visible {
    box-shadow: 0 2px 6px rgba(0,0,0,.19);
  }

  #ppi-public-tour #ppi-public-topbar > .ppi-public-tourname,
  #ppi-public-tour #ppi-public-topbar > .ppi-public-toolbar {
    transition:
      opacity .15s ease-in-out,
      transform .15s ease-in-out,
      visibility 0s;
  }

  #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
    > .ppi-public-tourname,
  #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
    > .ppi-public-toolbar {
    transition:
      opacity .60s ease-in-out,
      transform .60s ease-in-out,
      visibility 0s linear .60s;
  }

  @media(prefers-reduced-motion:reduce) {
    #ppi-public-tour #ppi-public-topbar > .ppi-public-tourname,
    #ppi-public-tour #ppi-public-topbar > .ppi-public-toolbar,
    #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
      > .ppi-public-tourname,
    #ppi-public-tour #ppi-public-topbar.ppi-cinema-hidden
      > .ppi-public-toolbar {
      transition: none !important;
    }
  }


  /* PPI_BOTTOM_NAV_SHADOW_0465
     Dezenter Schatten fuer die untere Panorama-Navigation.
     In Firefox getestet und freigegeben. */
  #ppi-public-tour #ppi-public-nav {
    box-shadow:
      0 -3px 14px rgba(0,0,0,.18),
      0 2px 8px rgba(0,0,0,.12) !important;
  }


  /* PPI_PREVIEW_CARDS_STYLE_0465
     Einheitliches Design der Panorama-Vorschaubilder.
     Zusammenfassung der freigegebenen Firefox-Tests. */

  /* Grundzustand: keine sichtbaren weissen Rahmen */
  #ppi-public-tour #ppi-public-nav .ppi-public-nav-card {
    position: relative;
    border: 1px solid transparent !important;
    outline: none !important;
    box-shadow: none !important;
  }

  /* Nicht aktive Karten bleiben auch bei Hover rahmenlos */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card:not([aria-current="true"]):hover,
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card:not([aria-current="true"]):focus {
    border-color: transparent !important;
    outline: none !important;
    box-shadow: none !important;
  }

  /* Aktives Panorama: dezenter, transparenter 1px-Rahmen */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"],
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"]:hover,
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"]:focus {
    border: 1px solid rgba(255,255,255,.72) !important;
    outline: none !important;
    box-shadow: none !important;
  }

  /* Bilder leicht abdunkeln */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card img {
    border-radius: 8px;
    filter: brightness(.82) !important;
    transition: filter .18s ease;
  }

  /* Bei Maus-Over wieder volle Helligkeit */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card:hover img,
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card:focus img {
    filter: brightness(1) !important;
  }

  /* Aktives Bild bleibt immer vollstaendig hell */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"] img,
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"]:hover img,
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card[aria-current="true"]:focus img {
    filter: brightness(1) !important;
  }

  /* Dezenter innerer Schatten nur ueber dem Bild */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card::after {
    content: "";
    position: absolute;
    top: 5px;
    left: 5px;
    right: 5px;
    height: 65px;
    border-radius: 8px;
    box-shadow: inset 0 0 12px rgba(0,0,0,.24);
    pointer-events: none;
    z-index: 1;
  }

  /* Tastaturnavigation weiterhin erkennbar halten */
  #ppi-public-tour #ppi-public-nav
    .ppi-public-nav-card:focus-visible {
    outline: 2px solid rgba(90,180,255,.8) !important;
    outline-offset: 2px;
  }

  @media(prefers-reduced-motion:reduce) {
    #ppi-public-tour #ppi-public-nav
      .ppi-public-nav-card img {
      transition: none !important;
    }
  }


  /* PPI_FULLSCREEN_CURSOR_0465
     Mauszeiger nur bei Inaktivitaet im Vollbild verbergen. */
  #ppi-public-tour.ppi-cursor-hidden,
  #ppi-public-tour.ppi-cursor-hidden * {
    cursor: none !important;
  }



/* PPI TV CAST ASSISTANT V1 */

#ppi-public-tour #ppi-public-cast svg {
    display:block;
    width:22px;
    height:22px;
    margin:auto;
    pointer-events:none;
}

#ppi-public-tour #ppi-public-mobile-cast {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

#ppi-public-tour #ppi-public-mobile-cast svg {
    flex-shrink:0;
    width:19px;
    height:19px;
    pointer-events:none;
}

#ppi-public-tour #ppi-public-cast-panel {

    position:absolute;
    z-index:90;

    right:16px;
    top:76px;

    width:350px;
    max-width:calc(100% - 24px);
    max-height:calc(100% - 100px);

    box-sizing:border-box;
    overflow:auto;
    overscroll-behavior:contain;

    background:rgba(7,20,31,.47);
    backdrop-filter:blur(9px);
    -webkit-backdrop-filter:blur(9px);

    border:1px solid #ffffff3b;
    border-radius:13px;

    box-shadow:0 10px 28px rgba(0,0,0,.24);

    padding:15px;
    color:#fff;

    font-family:inherit;
    font-size:14px;
    line-height:1.55;

    opacity:0;
    visibility:hidden;
    pointer-events:none;

    transform:translateY(-7px) scale(.97);
    transform-origin:top right;

    transition:
        opacity .20s ease,
        transform .20s ease,
        visibility 0s linear .20s;
}

#ppi-public-tour #ppi-public-cast-panel.ppi-cast-open {
    opacity:1;
    visibility:visible;
    pointer-events:auto;

    transform:translateY(0) scale(1);

    transition:
        opacity .20s ease,
        transform .20s ease,
        visibility 0s;
}

#ppi-public-tour .ppi-cast-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;

    padding-bottom:10px;
    margin-bottom:12px;

    border-bottom:1px solid rgba(255,255,255,.18);
}

#ppi-public-tour .ppi-cast-heading strong {
    color:inherit;
    font-size:16px;
    font-weight:650;
}

#ppi-public-tour .ppi-cast-close {

    display:grid;
    place-items:center;

    width:30px;
    height:30px;
    min-width:30px;
    min-height:30px;

    padding:0;
    margin:0;

    background:transparent!important;
    color:inherit!important;
    border:1px solid transparent!important;
    border-radius:8px;

    font-size:22px;
    line-height:1;

    cursor:pointer;
}

#ppi-public-tour .ppi-cast-close:hover,
#ppi-public-tour .ppi-cast-close:focus-visible {
    background:rgba(255,255,255,.14)!important;
    border-color:rgba(255,255,255,.24)!important;
}

#ppi-public-tour .ppi-cast-platform {
    font-size:12px;
    opacity:.76;
    margin-bottom:10px;
}

#ppi-public-tour .ppi-cast-steps {
    margin:8px 0 15px;
    padding-left:20px;
}

#ppi-public-tour .ppi-cast-steps li {
    padding:3px 0;
    color:inherit;
}

#ppi-public-tour .ppi-cast-shortcut {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:10px 0;
}

#ppi-public-tour .ppi-cast-shortcut kbd {
    display:inline-flex;
    align-items:center;
    justify-content:center;

    min-width:34px;
    padding:7px 12px;

    color:inherit;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.34);
    border-radius:7px;

    box-shadow:0 2px 6px rgba(0,0,0,.19);

    font:inherit;
    font-weight:650;
}

#ppi-public-tour .ppi-cast-device-label {
    display:block;
    font-size:12px;
    margin-bottom:5px;
    opacity:.8;
}

#ppi-public-tour #ppi-cast-device-select {
    width:100%;
    max-width:100%;
    box-sizing:border-box;

    color:#fff!important;
    background:rgba(255,255,255,.10)!important;

    border:1px solid rgba(255,255,255,.25)!important;
    border-radius:8px;

    padding:8px 10px;
    margin:0;

    font:inherit;
    cursor:pointer;
}

#ppi-public-tour #ppi-cast-device-select:hover {
    background:rgba(255,255,255,.16)!important;
}

#ppi-public-tour #ppi-cast-device-select option {
    color:#fff;
    background:#142b43;
}

#ppi-public-tour .ppi-cast-note {
    font-size:11px;
    opacity:.72;
    margin:12px 0 0;
}

/* Mauszeiger bei geöffnetem Assistenten sichtbar halten. */

#ppi-public-tour.ppi-cursor-hidden.ppi-cast-active,
#ppi-public-tour.ppi-cursor-hidden.ppi-cast-active * {
    cursor:auto!important;
}

#ppi-public-tour.ppi-cursor-hidden.ppi-cast-active button,
#ppi-public-tour.ppi-cursor-hidden.ppi-cast-active select {
    cursor:pointer!important;
}

/* Mobile und kleine Fenster. */

@media screen and (max-width:600px) {

    #ppi-public-tour #ppi-public-cast-panel {
        width:calc(100% - 24px);
        max-width:350px;
        right:12px;
        padding:13px;
        font-size:13px;
    }
}

@media (prefers-reduced-motion:reduce) {

    #ppi-public-tour #ppi-public-cast-panel,
    #ppi-public-tour #ppi-public-cast-panel.ppi-cast-open {
        transition:none!important;
        transform:none!important;
    }
}



/* PPI TV CAST DESIGN V2 */

/* Mobil: Fenster mittig im Viewer positionieren.
   Important overrides the dynamic desktop positioning. */

@media screen and (max-width:900px),
       (pointer:coarse) {

    #ppi-public-tour #ppi-public-cast-panel {

        top:50%!important;
        left:50%!important;
        right:auto!important;
        bottom:auto!important;

        width:min(350px,calc(100% - 32px))!important;
        max-width:calc(100% - 32px)!important;
        max-height:calc(100% - 32px)!important;

        transform:translate(-50%,-50%) scale(.96);
        transform-origin:center center;

        padding:15px;
    }

    #ppi-public-tour #ppi-public-cast-panel.ppi-cast-open {
        transform:translate(-50%,-50%) scale(1);
    }
}

@media (prefers-reduced-motion:reduce) and (max-width:900px),
       (prefers-reduced-motion:reduce) and (pointer:coarse) {

    #ppi-public-tour #ppi-public-cast-panel,
    #ppi-public-tour #ppi-public-cast-panel.ppi-cast-open {

        transition:none!important;
        transform:translate(-50%,-50%)!important;
    }
}

/* END PPI TV CAST DESIGN V2 */

/* END PPI TV CAST ASSISTANT V1 */



/* PPI MOBILE VERTICAL TOOLBAR V1 */

@media(pointer:coarse) {

    #ppi-public-tour #ppi-public-gyro {

        --ppi-mobile-toolbar-width:44px;
        --ppi-mobile-toolbar-button:34px;
        --ppi-mobile-toolbar-top:16px;

        position:absolute!important;

        top:var(--ppi-mobile-toolbar-top)!important;
        right:max(16px,env(safe-area-inset-right))!important;
        bottom:auto!important;
        left:auto!important;

        display:flex!important;
        flex-direction:column!important;
        align-items:center!important;
        justify-content:flex-start!important;

        gap:7px!important;

        width:var(--ppi-mobile-toolbar-width)!important;
        min-width:var(--ppi-mobile-toolbar-width)!important;
        max-width:var(--ppi-mobile-toolbar-width)!important;

        height:auto!important;
        min-height:0!important;

        margin:0!important;
        padding:0!important;

        background:transparent!important;
        border:0!important;
        border-radius:0!important;
        box-shadow:none!important;
        backdrop-filter:none!important;

        overflow:visible!important;
        transform:none!important;

        z-index:12!important;

        transition:none!important;
    }

    #ppi-public-tour #ppi-public-gyro[hidden] {
        display:none!important;
    }

    #ppi-public-tour #ppi-public-gyro-grip {

        position:relative!important;

        display:flex!important;
        align-items:center!important;
        justify-content:center!important;

        flex:0 0 44px!important;

        width:44px!important;
        height:44px!important;
        min-width:44px!important;
        min-height:44px!important;

        margin:0!important;
        padding:0!important;

        border:1px solid #ffffff3b!important;
        border-radius:13px!important;

        background:rgba(7,20,31,.35)!important;
        backdrop-filter:blur(9px);
        -webkit-backdrop-filter:blur(9px);

        box-shadow:0 4px 14px rgba(0,0,0,.24)!important;

        color:#fff!important;
        font-size:22px!important;
        line-height:1!important;

        cursor:pointer!important;
        box-sizing:border-box!important;
    }

    #ppi-public-tour #ppi-public-gyro-grip::before {
        content:"☰"!important;

        position:static!important;

        display:block!important;

        width:auto!important;
        height:auto!important;

        background:none!important;
        border:0!important;

        color:inherit!important;

        font-size:22px!important;

        transform:none!important;
        box-shadow:none!important;
    }

    #ppi-public-tour #ppi-public-gyro-grip::after {
        content:none!important;
    }

    #ppi-public-tour #ppi-public-gyro[data-open="true"]
    #ppi-public-gyro-grip::before {
        content:"×"!important;
    }

    /* Menueflaeche: identisch zum Oeffnen-Button. */

    #ppi-public-tour #ppi-public-gyro
    > .ppi-public-gyro-panel {

        position:relative!important;

        display:flex!important;
        flex-direction:column!important;
        align-items:center!important;
        justify-content:flex-start!important;

        flex:0 0 auto!important;
        gap:7px!important;

        width:44px!important;
        min-width:44px!important;
        max-width:44px!important;

        height:auto!important;
        min-height:0!important;

        max-height:calc(100dvh - var(--ppi-mobile-toolbar-top) - 70px);

        overflow-x:hidden!important;
        overflow-y:auto!important;

        scrollbar-width:none;

        margin:0!important;
        padding:5px 0!important;

        box-sizing:border-box!important;

        background:rgba(7,20,31,.35)!important;
        backdrop-filter:blur(9px);
        -webkit-backdrop-filter:blur(9px);

        border:1px solid #ffffff3b!important;
        border-radius:13px!important;

        box-shadow:0 4px 14px rgba(0,0,0,.24)!important;

        opacity:0!important;
        visibility:hidden!important;
        pointer-events:none!important;

        transform:translateY(-8px) scaleY(.94);
        transform-origin:top center;

        transition:
            opacity .25s ease,
            transform .25s ease,
            visibility 0s linear .25s!important;
    }

    #ppi-public-tour #ppi-public-gyro[data-open="true"]
    > .ppi-public-gyro-panel {

        opacity:1!important;
        visibility:visible!important;
        pointer-events:auto!important;

        transform:translateY(0) scaleY(1);

        transition:
            opacity .25s ease,
            transform .25s ease,
            visibility 0s!important;
    }

    /* Einzelne Symbole wie auf dem Desktop. */

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button {

        display:flex!important;
        align-items:center!important;
        justify-content:center!important;

        flex:0 0 34px!important;

        width:34px!important;
        height:34px!important;

        min-width:34px!important;
        min-height:34px!important;

        max-width:34px!important;
        max-height:34px!important;

        margin:0!important;
        padding:0!important;

        background:transparent!important;
        border:0!important;
        border-radius:9px!important;

        color:#fff!important;

        font-family:system-ui,sans-serif!important;
        font-size:22px!important;
        font-weight:500!important;
        line-height:1!important;

        text-shadow:none!important;
        box-shadow:none!important;

        box-sizing:border-box!important;

        transform:none!important;

        cursor:pointer!important;
        touch-action:manipulation;
    }

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button[hidden] {
        display:none!important;
    }

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button:hover,

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button:focus-visible {

        background:#ffffff2c!important;
        box-shadow:0 2px 6px rgba(0,0,0,.19)!important;

        transform:none!important;
    }

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button[aria-pressed="true"],

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button[aria-expanded="true"] {

        color:#fff!important;
        background:rgba(255,255,255,.13)!important;
        opacity:1!important;
    }

    #ppi-public-tour #ppi-public-gyro
    .ppi-public-gyro-panel > button svg {

        display:block!important;

        width:22px!important;
        height:22px!important;

        margin:auto!important;

        pointer-events:none;
    }

    #ppi-public-tour #ppi-public-mobile-autorotate
    .ppi-toolbar-glyph {
        transform:translateY(-3px) scale(1.08);
        transform-origin:center center;
    }

    #ppi-public-tour #ppi-public-mobile-autorotate[aria-pressed="false"] {
        opacity:.66;
    }

    /* Der bisherige mobile Menue-Button wird jetzt durch
       die vertikale Tour-Steuerung ersetzt. */

    #ppi-public-tour #ppi-public-cinema-toggle {
        display:none!important;
    }

    #ppi-public-tour #ppi-public-topbar {
        padding-right:70px;
    }
}

@media(pointer:coarse) and (max-width:650px) {

    #ppi-public-tour #ppi-public-gyro {

        --ppi-mobile-toolbar-top:9px;

        right:max(9px,env(safe-area-inset-right))!important;
    }
}

/* Bei reduzierter Bewegung ohne Animation. */

@media(pointer:coarse) and (prefers-reduced-motion:reduce) {

    #ppi-public-tour #ppi-public-gyro
    > .ppi-public-gyro-panel {

        transition:none!important;
        transform:none!important;
    }
}

/* END PPI MOBILE VERTICAL TOOLBAR V1 */



/* PPI MOBILE VERTICAL TOOLBAR V2
   Tourname synchron zum mobilen Menue anzeigen. */

@media(pointer:coarse) {

    /* Geschlossenes Menue: Tourname ausblenden. */

    #ppi-public-tour #ppi-public-topbar
    > .ppi-public-tourname {

        opacity:0!important;
        visibility:hidden!important;
        pointer-events:none!important;

        transform:translateY(-8px)!important;

        transition:
            opacity .25s ease,
            transform .25s ease,
            visibility 0s linear .25s!important;
    }

    /* Geoeffnetes Menue: Tourname einblenden. */

    #ppi-public-tour:has(
        #ppi-public-gyro[data-open="true"]:not([hidden])
    ) #ppi-public-topbar > .ppi-public-tourname {

        opacity:1!important;
        visibility:visible!important;
        pointer-events:auto!important;

        transform:translateY(0)!important;

        transition:
            opacity .25s ease,
            transform .25s ease,
            visibility 0s!important;
    }
}

@media(pointer:coarse) and (prefers-reduced-motion:reduce) {

    #ppi-public-tour #ppi-public-topbar
    > .ppi-public-tourname {

        transition:none!important;
        transform:none!important;
    }
}

/* END PPI MOBILE VERTICAL TOOLBAR V2 */



/* PPI DYNAMIC AUTOROTATION V1 */

#ppi-public-tour #ppi-public-autorotate,
#ppi-public-tour #ppi-public-mobile-autorotate {
    position:relative!important;
    user-select:none;
    -webkit-user-select:none;
    -webkit-touch-callout:none;
}

#ppi-public-tour #ppi-public-autorotate::after,
#ppi-public-tour #ppi-public-mobile-autorotate::after {
    content:"";
    position:absolute;
    right:3px;
    bottom:3px;
    width:0;
    height:0;
    border-left:3px solid transparent;
    border-right:3px solid transparent;
    border-top:4px solid currentColor;
    opacity:.8;
    pointer-events:none;
}

#ppi-public-tour #ppi-public-auto-settings {
    position:absolute;
    z-index:91;
    right:16px;
    top:76px;
    width:350px;
    max-width:calc(100% - 24px);
    max-height:calc(100% - 100px);
    box-sizing:border-box;
    overflow:auto;
    overscroll-behavior:contain;
    scrollbar-width:thin;
    background:rgba(7,20,31,.35);
    backdrop-filter:blur(9px);
    -webkit-backdrop-filter:blur(9px);
    border:1px solid #ffffff3b;
    border-radius:13px;
    box-shadow:0 4px 14px rgba(0,0,0,.24);
    padding:15px;
    color:#fff;
    font:14px/1.4 system-ui,sans-serif;
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transform:translateY(-8px) scale(.97);
    transform-origin:top right;
    transition:opacity .25s ease,transform .25s ease,
               visibility 0s linear .25s;
}

#ppi-public-tour #ppi-public-auto-settings.ppi-auto-open {
    opacity:1;
    visibility:visible;
    pointer-events:auto;
    transform:translateY(0) scale(1);
    transition:opacity .25s ease,transform .25s ease,visibility 0s;
}

#ppi-public-tour #ppi-public-auto-settings * {
    box-sizing:border-box;
}

#ppi-public-tour .ppi-auto-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding-bottom:9px;
    margin-bottom:12px;
    border-bottom:1px solid #ffffff30;
}

#ppi-public-tour .ppi-auto-heading strong {
    color:inherit;
    font-size:16px;
    font-weight:650;
}

#ppi-public-tour .ppi-auto-close {
    display:grid!important;
    place-items:center;
    width:30px!important;
    min-width:30px!important;
    height:30px!important;
    min-height:30px!important;
    padding:0!important;
    margin:0!important;
    color:#fff!important;
    background:transparent!important;
    border:0!important;
    border-radius:8px;
    font-size:24px;
    cursor:pointer;
}

#ppi-public-tour .ppi-auto-close:hover {
    background:#ffffff2c!important;
}

#ppi-public-tour .ppi-auto-section {
    margin-top:12px;
    padding-top:12px;
    border-top:1px solid #ffffff30;
}

#ppi-public-tour .ppi-auto-section strong {
    font-weight:650;
    color:inherit;
}

#ppi-public-tour .ppi-auto-switch-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    color:inherit;
}

#ppi-public-tour #ppi-auto-mode {
    display:block;
    width:100%;
    max-width:100%;
    margin:7px 0 0;
    padding:7px 9px;
    border:1px solid #ffffff40!important;
    background:#ffffff18!important;
    border-radius:8px;
    color:#fff!important;
    font:inherit;
}

#ppi-public-tour #ppi-auto-mode option {
    background:#142b43;
    color:#fff;
}

#ppi-public-tour .ppi-auto-range {
    margin-top:12px;
}

#ppi-public-tour .ppi-auto-range-label {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:8px;
    color:inherit;
    font-size:13px;
}

#ppi-public-tour .ppi-auto-range-label output {
    color:#fff;
    font-weight:650;
    font-variant-numeric:tabular-nums;
    white-space:nowrap;
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"] {
    appearance:none!important;
    -webkit-appearance:none!important;
    display:block!important;
    width:100%!important;
    min-width:0!important;
    height:22px!important;
    min-height:22px!important;
    padding:0!important;
    margin:3px 0 0!important;
    border:0!important;
    background:transparent!important;
    box-shadow:none!important;
    cursor:pointer;
    touch-action:pan-y;
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"]::-webkit-slider-runnable-track {
    height:4px;
    border-radius:99px;
    background:linear-gradient(to right,
      #ffffffd9 0%,
      #ffffffd9 var(--ppi-range-progress,50%),
      #ffffff40 var(--ppi-range-progress,50%),
      #ffffff40 100%);
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"]::-webkit-slider-thumb {
    appearance:none;
    -webkit-appearance:none;
    width:16px;
    height:16px;
    margin-top:-6px;
    border-radius:50%;
    border:0;
    background:#fff;
    box-shadow:0 2px 6px #0005;
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"]::-moz-range-track {
    height:4px;
    border-radius:99px;
    background:#ffffff40;
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"]::-moz-range-progress {
    height:4px;
    border-radius:99px;
    background:#ffffffd9;
}

#ppi-public-tour #ppi-public-auto-settings input[type="range"]::-moz-range-thumb {
    width:16px;
    height:16px;
    background:#fff;
    border:0;
    border-radius:50%;
    box-shadow:0 2px 6px #0005;
}

#ppi-public-tour #ppi-public-auto-settings input[type="checkbox"] {
    appearance:none!important;
    -webkit-appearance:none!important;
    position:relative;
    flex:0 0 36px;
    width:36px!important;
    height:20px!important;
    min-height:20px!important;
    padding:0!important;
    margin:0!important;
    border:1px solid #ffffff66!important;
    border-radius:99px!important;
    background:#ffffff20!important;
    cursor:pointer;
    transition:background .2s ease;
}

#ppi-public-tour #ppi-public-auto-settings input[type="checkbox"]::before {
    content:"";
    position:absolute;
    top:2px;
    left:2px;
    width:14px;
    height:14px;
    border-radius:50%;
    background:#fff;
    transition:transform .2s ease;
}

#ppi-public-tour #ppi-public-auto-settings input[type="checkbox"]:checked {
    background:#ffffff70!important;
}

#ppi-public-tour #ppi-public-auto-settings input[type="checkbox"]:checked::before {
    transform:translateX(16px);
}

#ppi-public-tour .ppi-auto-reset {
    display:block;
    width:100%;
    margin:0;
    padding:9px;
    font:inherit;
    font-size:12px;
    color:#fff!important;
    background:#ffffff15!important;
    border:1px solid #ffffff40!important;
    border-radius:8px;
    cursor:pointer;
}

#ppi-public-tour .ppi-auto-reset:hover {
    background:#ffffff2c!important;
}

#ppi-public-tour .ppi-auto-note {
    margin:9px 0 0;
    color:inherit;
    font-size:11px;
    opacity:.8;
    text-align:center;
}

#ppi-public-tour #ppi-public-auto-settings [hidden] {
    display:none!important;
}

#ppi-public-tour.ppi-auto-settings-active.ppi-cursor-hidden,
#ppi-public-tour.ppi-auto-settings-active.ppi-cursor-hidden * {
    cursor:auto!important;
}

#ppi-public-tour.ppi-auto-settings-active.ppi-cursor-hidden button,
#ppi-public-tour.ppi-auto-settings-active.ppi-cursor-hidden input,
#ppi-public-tour.ppi-auto-settings-active.ppi-cursor-hidden select {
    cursor:pointer!important;
}

@media(pointer:coarse), (max-width:650px) {
    #ppi-public-tour #ppi-public-auto-settings {
        top:50%!important;
        left:50%!important;
        right:auto!important;
        bottom:auto!important;
        width:min(350px,calc(100% - 32px));
        max-width:calc(100% - 32px);
        max-height:calc(100% - 32px)!important;
        padding:14px;
        transform:translate(-50%,-50%) scale(.96);
        transform-origin:center;
    }

    #ppi-public-tour #ppi-public-auto-settings.ppi-auto-open {
        transform:translate(-50%,-50%) scale(1);
    }
}

@media(prefers-reduced-motion:reduce) {
    #ppi-public-tour #ppi-public-auto-settings,
    #ppi-public-tour #ppi-public-auto-settings * {
        transition:none!important;
    }
}

/* END PPI DYNAMIC AUTOROTATION V1 */


/* PPI TOUR TOOLBAR POSITION FIX V1 */

/* Keep desktop controls right-aligned even when
   the tour title is disabled. */
@media (pointer: fine) {
    #ppi-public-topbar > .ppi-public-toolbar {
        margin-left: auto !important;
    }
}


/* PPI NAVIGATION FULLSCREEN FIX V1 */

/* Hidden controls must remain hidden even when
   toolbar styles enforce display:flex!important. */

#ppi-public-tour #ppi-public-nav-toggle[hidden],
#ppi-public-tour #ppi-public-mobile-nav[hidden],
#ppi-public-tour #ppi-public-nav[hidden] {
    display: none !important;
}



/* PPI PUBLIC HIGHLIGHT INFO V1 */

#ppi-public-tour #ppi-public-highlight-info {
    position:absolute;
    left:50%;
    bottom:100%;
    transform:translate(-50%,7px);

    display:flex;
    flex-direction:column;
    align-items:center;
    gap:8px;

    width:max-content;
    max-width:min(420px,calc(100vw - 32px));

    box-sizing:border-box;

    opacity:0;
    visibility:hidden;
    pointer-events:none;

    transition:
        opacity .25s ease,
        transform .25s ease,
        visibility 0s linear .25s;
}

#ppi-public-tour #ppi-public-highlight-info[data-visible="true"] {
    opacity:1;
    visibility:visible;
    pointer-events:auto;

    transform:translate(-50%,0);

    transition:
        opacity .25s ease,
        transform .25s ease,
        visibility 0s;
}

#ppi-public-tour #ppi-public-highlight-info-button {
    display:flex;
    align-items:center;
    justify-content:center;

    gap:9px;

    min-height:40px;
    max-width:100%;
    padding:8px 15px;

    border:1px solid rgba(255,255,255,.28);
    border-radius:20px;

    background:rgba(7,20,31,.65);
    color:#fff;

    font:600 14px/1.3 system-ui,sans-serif;

    box-shadow:0 3px 14px rgba(0,0,0,.32);
    backdrop-filter:blur(9px);

    cursor:pointer;
}

#ppi-public-tour #ppi-public-highlight-info-button:hover,
#ppi-public-tour #ppi-public-highlight-info-button:focus-visible {
    background:rgba(25,40,52,.85);
    border-color:rgba(255,255,255,.65);
}

#ppi-public-tour #ppi-public-highlight-info-name {
    min-width:0;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

#ppi-public-tour #ppi-public-highlight-info-button svg {
    flex-shrink:0;
}

#ppi-public-tour #ppi-public-highlight-info-button[aria-expanded="true"]
.ppi-highlight-info-arrow {
    transform:rotate(180deg);
}

#ppi-public-tour #ppi-public-highlight-info-card {
    display:block;

    width:min(380px,calc(100vw - 32px));

    padding:12px 15px;
    box-sizing:border-box;

    border:1px solid rgba(255,255,255,.25);
    border-radius:13px;

    color:#fff;
    background:rgba(7,20,31,.80);

    box-shadow:0 4px 20px rgba(0,0,0,.40);
    backdrop-filter:blur(12px);
}

#ppi-public-tour #ppi-public-highlight-info-card[hidden] {
    display:none!important;
}

#ppi-public-tour .ppi-highlight-info-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;

    gap:10px;

    padding-bottom:7px;
    margin-bottom:8px;

    border-bottom:1px solid rgba(255,255,255,.18);
}

#ppi-public-tour #ppi-public-highlight-info-title {
    font-size:15px;
    overflow-wrap:anywhere;
}

#ppi-public-tour #ppi-public-highlight-info-close {
    flex-shrink:0;

    width:30px;
    min-width:30px;
    height:30px;
    min-height:30px;

    padding:0;
    border:0;
    border-radius:7px;

    background:transparent;
    color:#fff;

    font-size:23px;
    cursor:pointer;
}

#ppi-public-tour #ppi-public-highlight-info-close:hover {
    background:rgba(255,255,255,.15);
}

#ppi-public-tour #ppi-public-highlight-info-text {
    font:400 14px/1.5 system-ui,sans-serif;

    white-space:pre-wrap;
    overflow-wrap:anywhere;

    max-height:min(32dvh,260px);
    overflow-y:auto;

    overscroll-behavior:contain;
    touch-action:pan-y;
}

@media (pointer:coarse) {

    #ppi-public-tour #ppi-public-highlight-info-button {
        min-height:44px;
        font-size:13px;
    }
}

@media (prefers-reduced-motion:reduce) {

    #ppi-public-tour #ppi-public-highlight-info {
        transition:none!important;
    }
}

/* END PPI PUBLIC HIGHLIGHT INFO V1 */

/* PPI PUBLIC HIGHLIGHT INFO V1.1 */

#ppi-public-tour
#ppi-public-highlight-info[data-has-description="false"]
#ppi-public-highlight-info-button svg {
    display:none!important;
}

#ppi-public-tour
#ppi-public-highlight-info[data-has-description="false"]
#ppi-public-highlight-info-button:disabled {
    opacity:1!important;
    cursor:default;
    pointer-events:none;

    background:rgba(7,20,31,.65);
    color:#fff;

    border:1px solid rgba(255,255,255,.28);
    padding-left:20px;
    padding-right:20px;
}

/* END PPI PUBLIC HIGHLIGHT INFO V1.1 */





/* PPI HIGHLIGHT DESIGN V1 */
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="minimal"] #ppi-public-highlight-info-button,
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="minimal"][data-has-description="false"] #ppi-public-highlight-info-button:disabled {
  border:0!important;border-radius:4px;background:rgba(0,0,0,.72);
  padding-inline:12px;box-shadow:none;backdrop-filter:none;
}
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="minimal"] #ppi-public-highlight-info-button:hover:not(:disabled) {background:rgba(0,0,0,.9)}
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="minimal"] .ppi-highlight-info-arrow {display:none}
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="minimal"] #ppi-public-highlight-info-card {
  border:0;border-radius:6px;background:rgba(0,0,0,.83);backdrop-filter:none;box-shadow:none;
}
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="card"] #ppi-public-highlight-info-button,
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="card"][data-has-description="false"] #ppi-public-highlight-info-button:disabled {
  border-radius:9px;border-left:3px solid #fff;background:rgba(7,20,31,.85);
  padding-inline:16px;
}
#ppi-public-tour #ppi-public-highlight-info[data-highlight-style="card"] #ppi-public-highlight-info-card {
  border-radius:9px;border-left:3px solid #fff;background:rgba(7,20,31,.90);
}
/* END PPI HIGHLIGHT DESIGN V1 */


/* PPI ANCHORED HIGHLIGHT V2 */
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) {
  position:absolute;inset:0;z-index:4;overflow:hidden;pointer-events:none;
  opacity:0;visibility:hidden;transition:opacity .25s ease,visibility 0s linear .25s;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"])[data-visible="true"] {
  opacity:1;visibility:visible;transition:opacity .25s ease,visibility 0s;
}
/* Individual highlight layers select their own design. */
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-lines {
  position:absolute;inset:0;width:100%;height:100%;overflow:hidden;pointer-events:none;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-lines path {
  fill:none;stroke:rgba(255,255,255,.92);stroke-width:1.5;
  stroke-linecap:round;stroke-linejoin:round;filter:drop-shadow(0 1px 2px #000b);
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-dot {
  position:absolute;left:0;top:0;width:12px;height:12px;box-sizing:border-box;
  background:#fff;border:2px solid #263541;border-radius:50%;
  box-shadow:0 0 0 1px #fff,0 2px 6px #000b;pointer-events:none;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label {
  position:absolute;top:0;left:0;display:flex;align-items:center;justify-content:center;gap:8px;
  max-width:min(260px,calc(100% - 24px));min-width:0;min-height:36px;
  width:max-content;height:auto;box-sizing:border-box;margin:0;padding:7px 12px;
  background:rgba(7,20,31,.74);color:#fff;border:1px solid rgba(255,255,255,.42);
  border-radius:18px;box-shadow:0 3px 12px #0006;backdrop-filter:blur(8px);
  font:600 14px/1.35 system-ui,sans-serif;cursor:pointer;pointer-events:none;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-visible="true"] .ppi-anchor-label:not(:disabled),
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-visible="true"] .ppi-anchor-card {pointer-events:auto}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label:hover:not(:disabled) {background:rgba(7,20,31,.92)}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label:focus-visible,
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-close:focus-visible {outline:2px solid white;outline-offset:3px}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label:disabled {opacity:1!important;cursor:default;pointer-events:none}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-name {min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-arrow {flex-shrink:0}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label[aria-expanded="true"] .ppi-anchor-arrow {transform:rotate(180deg)}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-has-description="false"] .ppi-anchor-info-icon,
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-has-description="false"] .ppi-anchor-arrow {display:none}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-card {
  position:absolute;top:0;left:0;display:flex;flex-direction:column;gap:8px;
  width:min(300px,calc(100% - 24px));max-height:var(--ppi-anchor-card-max,48vh);
  box-sizing:border-box;margin:0;padding:12px 14px;
  background:rgba(7,20,31,.88);color:#fff;
  border:1px solid rgba(255,255,255,.32);border-left:3px solid rgba(255,255,255,.9);
  border-radius:10px;box-shadow:0 4px 20px #0007;backdrop-filter:blur(12px);pointer-events:none;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-heading {
  display:flex;align-items:center;justify-content:space-between;gap:9px;min-height:0;
  padding-bottom:6px;border-bottom:1px solid rgba(255,255,255,.2);
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-heading strong {
  font:600 15px/1.3 system-ui,sans-serif;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-close {
  flex:0 0 32px;width:32px;height:32px;min-width:0;min-height:0;margin:0;padding:0;
  border:0;border-radius:6px;background:transparent;color:#fff;font-size:23px;cursor:pointer;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-close:hover {background:#fff2}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-description {
  font:400 14px/1.45 system-ui,sans-serif;white-space:pre-wrap;overflow-wrap:anywhere;
  min-height:0;overflow-y:auto;overscroll-behavior:contain;touch-action:pan-y;
}
#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) [hidden] {display:none!important}
@media(pointer:coarse) {
  #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-label {min-height:44px}
  #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-anchor-close {width:44px;height:44px;flex-basis:44px}
}
@media(prefers-reduced-motion:reduce) {
  #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) {transition:none!important}
}
/* END PPI ANCHORED HIGHLIGHT V2 */

/* PPI TOWN SIGN HIGHLIGHT V3 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight) .ppi-sign-face {
  display:contents;
}

/* Stabiler aeusserer Metallrahmen */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label {
  background:transparent!important;
  border:2px solid #596367;
  border-radius:5px;
  padding:6px;
  min-height:44px;
  overflow:visible;
  backdrop-filter:none;
  box-shadow:0 2px 5px #0008,
             inset 0 0 0 1px #c5cbcd;
}

/* Eigentliche Ortsschild-Tafel */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-sign-face {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  min-width:0;
  max-width:100%;
  box-sizing:border-box;
  padding:9px 14px;
  background:#f3ce47;
  color:#222;
  border:1.5px solid #292923;
  border-radius:3px;
  box-shadow:inset 0 0 0 3px #f3ce47,
             inset 0 0 0 4px #292923;
  font:700 15px/1.35 system-ui,sans-serif;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label:hover:not(:disabled)
.ppi-sign-face {
  background:#ffdf65;
}

/* Vier kleine Verbindungsstreben */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label::before,

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label::after {
  content:"";
  position:absolute;
  left:0;
  right:0;
  height:6px;
  pointer-events:none;
  background:linear-gradient(to right,
    transparent 19%,#b1babe 19%,#b1babe 22%,
    transparent 22%,transparent 78%,
    #b1babe 78%,#b1babe 81%,transparent 81%);
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label::before {
  top:0;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"] .ppi-anchor-label::after {
  bottom:0;
}

/* Laengerer metallischer Verbindungsstab */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"]) .ppi-anchor-label-line {
  stroke:#c5cccf;
  stroke-width:2.5;
  stroke-linejoin:round;
  stroke-linecap:round;
  filter:drop-shadow(0 1px 1px #000d);
}

/* END PPI TOWN SIGN HIGHLIGHT V3 */

/* PPI TOWN SIGN FADE V3.6 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"]) {
  transition:
    opacity 600ms cubic-bezier(.16,1,.30,1),
    visibility 0s linear 600ms;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"])[data-visible="true"] {
  transition:
    opacity 650ms cubic-bezier(.42,0,.50,1),
    visibility 0s;
}

@media(prefers-reduced-motion:reduce) {
  #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"]) {
    transition:none!important;
  }
}

/* END PPI TOWN SIGN FADE V3.6 */

/* PPI TOWN SIGN FADE TRACK V3.7 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"])[data-immediate="true"] {
  transition:none!important;
  opacity:0!important;
  visibility:hidden!important;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"]) :is(
  .ppi-anchor-dot,
  .ppi-anchor-label,
  .ppi-anchor-card,
  .ppi-anchor-lines,
  .ppi-anchor-lines path
) {
  transition:none!important;
  animation:none!important;
}

/* END PPI TOWN SIGN FADE TRACK V3.7 */








/* PPI MULTI ANCHOR FADE V4.2 */
/* PPI HIGHLIGHT FADE V5.4 */



#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"])[data-visible="false"] {

  opacity:0;
  visibility:hidden;

  transition:
    opacity 500ms cubic-bezier(.33,0,.67,1),
    visibility 0s linear 500ms;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight):is([data-highlight-style="anchored"],[data-highlight-style="town-sign"])[data-visible="true"] {

  opacity:1;
  visibility:visible;

  transition:
    opacity 750ms cubic-bezier(.33,0,.67,1),
    visibility 0s;
}

/* Neuer Zustand und Panoramawechsel ohne
   versehentliche Animation initialisieren. */

#ppi-public-tour
:is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-immediate="true"] {

  opacity:0!important;
  visibility:hidden!important;
  transition:none!important;
}

@media(prefers-reduced-motion:reduce) {

  #ppi-public-tour
  :is(#ppi-anchored-highlight,.ppi-anchored-highlight) {

    transition:none!important;
  }
}

/* END PPI MULTI ANCHOR FADE V4.2 */



/* PPI TOWN SIGN SHADOW V4.3 */

/* Gesamtes Ortsschild inklusive Metallrahmen,
   Schildflaeche und kleiner Verbindungsstreben. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label {
    box-shadow:inset 0 0 0 1px #c5cbcd;
    filter:drop-shadow(
        1px 2px 2.5px rgba(0,0,0,.60)
    );
}

/* Hauptverbindungsstab und Beschreibungslinie. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label-line,

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-card-line {
    filter:drop-shadow(
        1px 1.5px 1.3px rgba(0,0,0,.65)
    );
}

/* Gelenk: Ring und Innenpunkt gemeinsam. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-joint {
    filter:drop-shadow(
        1px 1.5px 1.3px rgba(0,0,0,.65)
    );
}

/* Highlight-Ankerpunkt.
   Vorhandene weisse Umrandung erhalten. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-dot {
    box-shadow:
        0 0 0 1px #fff,
        1px 1.5px 2px rgba(0,0,0,.65);
}

/* Ausklappbare Beschreibungskarte. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-card {
    box-shadow:
        1px 3px 8px rgba(0,0,0,.55);
}

/* END PPI TOWN SIGN SHADOW V4.3 */



/* PPI INFOTAFEL V4.5 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="anchored"]
.ppi-anchor-label {
    border-radius:5px!important;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="anchored"]
.ppi-anchor-card {
    border-radius:5px!important;
}

/* END PPI INFOTAFEL V4.5 */



/* PPI REALISTIC TOWN SIGN V4.6 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label {

    /* Fixed outer dimensions, independent of text. */

    width:144px!important;
    height:96px!important;
    min-width:0!important;
    min-height:0!important;
    max-width:none!important;
    max-height:none!important;
    aspect-ratio:3/2;

    box-sizing:border-box;
    padding:0!important;
    overflow:visible;

    background:transparent!important;

    /* Metallic tube frame. */

    border:3px solid #aeb8b6!important;
    border-top-color:#d6dcda!important;
    border-left-color:#b9c3c0!important;
    border-right-color:#828f8c!important;
    border-bottom-color:#65736f!important;

    border-radius:9px!important;
}

/* Yellow sign surface with transparent space
   between the sign and the outer metal frame. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label .ppi-sign-face {

    position:absolute;
    inset:5px;

    display:flex;
    align-items:center;
    justify-content:center;

    min-width:0;
    min-height:0;
    max-width:none;

    box-sizing:border-box;

    padding:10px 9px;
    margin:0;

    background:#ffbf00;
    color:#111;

    border:0;
    border-radius:6px;

    /* Yellow edge and black inner border. */

    box-shadow:
        inset 0 0 0 3px #ffbf00,
        inset 0 0 0 5px #181818;

    font:700 15px/1.15
        "Bahnschrift",
        "DIN Alternate",
        "Arial Narrow",
        Arial,sans-serif;

    text-align:center;
    white-space:normal;
    overflow:hidden;
}

/* Preserve the yellow outer edge on hover. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label:hover:not(:disabled) .ppi-sign-face {

    background:#ffca20;
}

/* Text adapts to the fixed sign size. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-name {

    display:-webkit-box;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:2;

    flex:0 1 100%;
    width:100%;
    min-width:0;
    max-width:100%;
    max-height:2.3em;

    font-size:inherit;
    line-height:1.15;

    white-space:normal;
    overflow-wrap:anywhere;
    overflow:hidden;
    text-overflow:ellipsis;
    text-align:center;
}

/* Real town signs do not use UI symbols. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-info-icon,

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-arrow {

    display:none!important;
}

/* Four short metallic mounting brackets. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label::before,

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label::after {

    height:5px;

    background:
        linear-gradient(
            90deg,
            #788682,
            #d9e0dc,
            #929f9b
        ) 23% 0 / 3px 100% no-repeat,

        linear-gradient(
            90deg,
            #788682,
            #d9e0dc,
            #929f9b
        ) 77% 0 / 3px 100% no-repeat;
}

/* Smaller signs on mobile, same aspect ratio. */

@media(max-width:620px), (pointer:coarse) {

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-anchor-label {

        width:120px!important;
        height:80px!important;
        border-radius:8px!important;
    }

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-anchor-label .ppi-sign-face {

        font-size:13px;
        padding:8px;
    }
}

/* END PPI REALISTIC TOWN SIGN V4.6 */



/* PPI COMPACT TOWN SIGN V4.7 */

#ppi-public-tour .ppi-town-sign-excerpt {
    display:none;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label {

    width:90px!important;
    height:60px!important;
    min-width:0!important;
    min-height:0!important;
    aspect-ratio:3/2;

    border-width:2px!important;
    border-radius:6px!important;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label .ppi-sign-face {

    inset:3px;

    display:grid;
    grid-template-columns:minmax(0,1fr);
    grid-template-rows:minmax(0,55fr) minmax(0,45fr);

    align-items:center;
    justify-items:center;
    gap:0;

    padding:5px 4px;

    border-radius:3.5px;

    box-shadow:
        inset 0 0 0 1.6px #ffbf00,
        inset 0 0 0 2.9px #181818;

    font-size:10px;
    line-height:1.1;
}

/* Large title in the upper part of the sign. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-name {

    grid-column:1;
    grid-row:1;

    display:-webkit-box;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:2;

    width:100%;
    min-width:0;
    min-height:0;
    max-height:2.2em;

    font-size:inherit;
    font-weight:700;
    line-height:1.1;

    text-align:center;
    white-space:normal;
    overflow-wrap:anywhere;
    overflow:hidden;
}

/* Small excerpt in the lower part.
   The complete description remains in the card. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-town-sign-excerpt {

    grid-column:1;
    grid-row:2;

    display:-webkit-box;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:2;

    width:100%;
    min-width:0;
    min-height:0;
    max-height:2.3em;

    font-size:4.5px;
    font-weight:500;
    line-height:1.15;
    letter-spacing:0;

    text-align:center;
    white-space:normal;
    overflow-wrap:anywhere;
    overflow:hidden;
}

/* Scale the existing mounting brackets. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label::before,

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label::after {

    height:3px;

    background:
        linear-gradient(
            90deg,#788682,#d9e0dc,#929f9b
        ) 23% 0 / 2px 100% no-repeat,

        linear-gradient(
            90deg,#788682,#d9e0dc,#929f9b
        ) 77% 0 / 2px 100% no-repeat;
}

/* Mobile: same aspect ratio, 80 percent size. */

@media(max-width:620px), (pointer:coarse) {

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-anchor-label {

        width:72px!important;
        height:48px!important;

        border-radius:5px!important;
    }

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-anchor-label .ppi-sign-face {

        inset:2px;
        padding:4px 3px;

        font-size:8px;
        border-radius:3px;

        box-shadow:
            inset 0 0 0 1.3px #ffbf00,
            inset 0 0 0 2.3px #181818;
    }

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-town-sign-excerpt {

        font-size:3.6px;
    }
}

/* END PPI COMPACT TOWN SIGN V4.7 */



/* PPI NATURAL TOWN SIGN TEXT V4.9 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label {

    --ppi-town-title-max:12px;
    --ppi-town-title-only-max:12px;
    --ppi-town-title-min:5.5px;

    --ppi-town-description-max:6px;
    --ppi-town-description-min:3px;
}

/* Preserve the title position without a description. */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"][data-has-description="false"]
.ppi-sign-face {

    grid-template-rows:minmax(0,55fr) minmax(0,45fr);
}

/* PPI TOWN SIGN DEFAULT TEXT V5.0 */

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-name {

    font-size:var(--ppi-town-title-max);
    font-weight:700;
    line-height:1.1;

    min-width:0;
    min-height:0;
    width:100%;

    text-align:center;
    overflow-wrap:anywhere;
}

#ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-town-sign-excerpt {

    font-size:var(--ppi-town-description-max);
    font-weight:500;
    line-height:1.15;

    min-width:0;
    min-height:0;
    width:100%;

    text-align:center;
    overflow-wrap:anywhere;
}

@media(max-width:620px), (pointer:coarse) {

    #ppi-public-tour :is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
    .ppi-anchor-label {

        --ppi-town-title-max:9.6px;
        --ppi-town-title-only-max:9.6px;
        --ppi-town-title-min:5px;

        --ppi-town-description-max:4.8px;
        --ppi-town-description-min:2.5px;
    }
}

/* END PPI NATURAL TOWN SIGN TEXT V4.9 */



/* PPI COMPACT AUTOROTATION MENU V1 */

#ppi-public-auto-settings [data-ppi-auto-compact] {

    opacity:1;

    transition:
        opacity 200ms ease,
        display 200ms allow-discrete;
}

#ppi-public-auto-settings
[data-ppi-auto-compact="hidden"] {

    display:none!important;
    opacity:0;
    pointer-events:none!important;
}

/* Soft appearance in supporting browsers. */

@starting-style {

    #ppi-public-auto-settings
    [data-ppi-auto-compact="visible"] {

        opacity:0;
    }
}

/* Smooth height adjustment where supported. */

@supports (interpolate-size:allow-keywords) {

    #ppi-public-auto-settings
    [data-ppi-auto-compact] {

        interpolate-size:allow-keywords;
        block-size:auto;

        transition:
            block-size 200ms ease,
            opacity 200ms ease,
            display 200ms allow-discrete;
    }

    #ppi-public-auto-settings
    [data-ppi-auto-compact="hidden"] {

        block-size:0;
        overflow:clip;
    }

    @starting-style {

        #ppi-public-auto-settings
        [data-ppi-auto-compact="visible"] {

            block-size:0;
            opacity:0;
        }
    }
}

@media(prefers-reduced-motion:reduce) {

    #ppi-public-auto-settings
    [data-ppi-auto-compact] {

        transition:none!important;
    }
}

/* END PPI COMPACT AUTOROTATION MENU V1 */


/* PPI HIGHLIGHT DEPTH STACK 0.4.74 V2 */

#ppi-public-tour #ppi-highlight-depth-stack {
    position:absolute;
    inset:0;
    z-index:4;
    isolation:isolate;
    pointer-events:none;
    overflow:hidden;
}

/* END PPI HIGHLIGHT DEPTH STACK 0.4.74 V2 */

/* PPI CINEMATIC INFO V1 */

#ppi-public-tour #ppi-cinematic-info {
    position:absolute;
    inset-inline:0;
    bottom:0;
    z-index:4;
    box-sizing:border-box;

    padding:
        45px
        max(20px,env(safe-area-inset-right))
        max(var(--ppi-read-bottom,16px),env(safe-area-inset-bottom))
        max(20px,env(safe-area-inset-left));

    background:linear-gradient(
        to bottom,
        rgba(0,0,0,0),
        rgba(0,0,0,.50) 35%,
        rgba(0,0,0,.65) 75%,
        rgba(0,0,0,.65)
    );

    color:#fff;
    opacity:0;
    visibility:hidden;
    pointer-events:none;

    transition:
        opacity 500ms cubic-bezier(.33,0,.67,1),
        visibility 0s linear 500ms;
}

#ppi-public-tour #ppi-cinematic-info[data-visible="true"] {
    opacity:1;
    visibility:visible;

    transition:
        opacity 750ms cubic-bezier(.33,0,.67,1),
        visibility 0s;
}

#ppi-public-tour #ppi-cinematic-info[data-immediate="true"] {
    opacity:0!important;
    visibility:hidden!important;
    transition:none!important;
}

#ppi-public-tour .ppi-cinematic-info-content {
    max-width:760px;
    margin-inline:auto;
    text-align:center;
    text-shadow:0 2px 6px rgba(0,0,0,.9);
}

#ppi-public-tour #ppi-cinematic-info-title {
    margin:0 0 8px!important;

    font:600 clamp(17px,2vw,24px)/1.3
        system-ui,sans-serif!important;

    color:#fff!important;
    overflow-wrap:anywhere;
}

#ppi-public-tour #ppi-cinematic-info-text {
    font:400 clamp(14px,1.3vw,18px)/1.5
        system-ui,sans-serif;

    color:#fff;
    white-space:pre-wrap;
    overflow-wrap:anywhere;

    max-height:min(
        36vh,
        var(--ppi-read-available,36vh)
    );

    overflow-y:auto;
    overscroll-behavior:contain;
    scrollbar-width:thin;
    pointer-events:none;
}

#ppi-public-tour
#ppi-cinematic-info[data-visible="true"]
#ppi-cinematic-info-text {
    pointer-events:auto;
}

#ppi-public-tour .ppi-cinematic-info-controls {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    margin-top:5px;
}

#ppi-public-tour .ppi-cinematic-info-track {
    display:block;
    width:110px;
    height:2px;
    overflow:hidden;
    border-radius:2px;
    background:rgba(255,255,255,.25);
}

#ppi-public-tour #ppi-cinematic-info-progress {
    display:block;
    width:100%;
    height:100%;
    background:rgba(255,255,255,.85);
    transform-origin:left center;
}

#ppi-public-tour #ppi-cinematic-info-pause {
    display:flex;
    align-items:center;
    justify-content:center;

    width:28px!important;
    height:28px!important;
    min-width:0!important;
    min-height:0!important;

    margin:0!important;
    padding:0!important;

    border:0!important;
    border-radius:5px;
    box-shadow:none!important;
    background:transparent!important;
    color:#fff!important;

    font-size:13px;
    opacity:.8;
    pointer-events:none;
}

#ppi-public-tour
#ppi-cinematic-info[data-visible="true"]
#ppi-cinematic-info-pause {
    pointer-events:auto;
}

#ppi-public-tour #ppi-cinematic-info-pause:hover {
    background:rgba(255,255,255,.15)!important;
    opacity:1;
}

#ppi-public-tour[data-ppi-reading="true"]
#ppi-public-highlight-info {
    bottom:calc(100% + var(--ppi-read-lift,0px));
}

@media(max-width:600px){
    #ppi-public-tour #ppi-cinematic-info {
        padding-top:32px;
        padding-inline:16px;
    }

    #ppi-public-tour #ppi-cinematic-info-title {
        margin-bottom:5px!important;
    }
}

@media(pointer:coarse){
    #ppi-public-tour #ppi-cinematic-info-pause {
        width:44px!important;
        height:44px!important;
    }
}

@media(prefers-reduced-motion:reduce){
    #ppi-public-tour #ppi-cinematic-info {
        transition:none!important;
    }
}

/* END PPI CINEMATIC INFO V1 */


/* PPI INFO BOARD PIVOT V6.2 */

#ppi-public-tour
:is(#ppi-anchored-highlight,.ppi-anchored-highlight)
.ppi-info-board-pivot {

    pointer-events:none!important;

    clip-path:inset(50% -12px -12px -12px);

    transition:none!important;
    animation:none!important;
}

/* END PPI INFO BOARD PIVOT V6.2 */


/* PPI TOWN SIGN FIXED GEOMETRY V6.3 */

#ppi-public-tour
:is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-lines {
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    transform:none!important;
    transition:none!important;
    animation:none!important;
}

#ppi-public-tour
:is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label-line {
    vector-effect:non-scaling-stroke;
    transform:none!important;
    transition:none!important;
    animation:none!important;
}

#ppi-public-tour
:is(#ppi-anchored-highlight,.ppi-anchored-highlight)[data-highlight-style="town-sign"]
.ppi-anchor-label {
    scale:none!important;
    rotate:none!important;
    transition:none!important;
    animation:none!important;
}

/* END PPI TOWN SIGN FIXED GEOMETRY V6.3 */





/* PPI PUBLIC VISITOR DESIGN UNIFIED V1 */

#ppi-public-tour .ppi-public-tourname {
    background: rgba(7,20,31,.47);
    border: 1px solid rgba(255,255,255,.23);
    border-radius: 13px;
    backdrop-filter: blur(9px);
    color: #fff;
    text-shadow: 0 1px 4px #0008;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
}

/* END PPI PUBLIC VISITOR DESIGN UNIFIED V1 */





/* PPI TOUR LANDING METADATA STYLE V1 */

#ppi-public-landing .ppi-public-landing-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 7px;
    margin: 0;
    padding: 0;
}

#ppi-public-landing #ppi-public-landing-info,
#ppi-public-landing #ppi-public-landing-visitors {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 9px;
    margin: 0;
    padding: 0;
    color: #fff;
    font-size: inherit;
    font-weight: 400;
    line-height: 1.4;
}

#ppi-public-landing .ppi-public-landing-meta svg {
    display: block;
    width: 20px;
    height: 20px;
    flex: 0 0 20px;
}

#ppi-public-landing #ppi-public-landing-visitors {
    font-variant-numeric: tabular-nums;
}

#ppi-public-landing #ppi-public-landing-visitors[hidden] {
    display: none !important;
}

#ppi-public-landing #ppi-public-landing-description {
    margin-top: 12px;
}

@media (max-width: 650px) {
    #ppi-public-landing .ppi-public-landing-meta {
        gap: 6px;
    }

    #ppi-public-landing .ppi-public-landing-meta svg {
        width: 18px;
        height: 18px;
        flex-basis: 18px;
    }
}

/* END PPI TOUR LANDING METADATA STYLE V1 */


/* PPI TOUR LANDING SPATIAL PREVIEW V1 */

#ppi-public-landing-preview {
    position: absolute;
    inset: 0;
    z-index: 1;
    overflow: hidden;
    pointer-events: none;
    user-select: none;
}

#ppi-public-landing .ppi-public-landing-content {
    z-index: 2;
}

#ppi-public-landing-preview .ppi-preview-object {
    position: absolute;
    transform-origin: center bottom;
    transform:
        translate(-50%, -100%)
        scale(var(--ppi-depth-scale, 1));
    max-width: 220px;
    pointer-events: none;
    font-family: system-ui, sans-serif;
    filter: drop-shadow(0 5px 5px #0005);
}

#ppi-public-landing-preview .ppi-preview-highlight {
    position: relative;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid #ffffff80;
    border-radius: 9px;
    background: rgba(25,42,55,.82);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    backdrop-filter: blur(5px);
}

#ppi-public-landing-preview .ppi-preview-highlight-text {
    min-width: 0;
    overflow: hidden;
}

#ppi-public-landing-preview .ppi-preview-name {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

#ppi-public-landing-preview .ppi-preview-description {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-top: 3px;
    font-size: 11px;
    font-weight: 400;
    line-height: 1.3;
}

#ppi-public-landing-preview .ppi-preview-symbol {
    color: #ecc359;
    font-size: 18px;
}

#ppi-public-landing-preview .ppi-preview-stem {
    width: 2px;
    height: 24px;
    margin: auto;
    background: #e2edf2;
    box-shadow: 1px 1px 3px #0008;
}

#ppi-public-landing-preview .ppi-preview-ground {
    width: 7px;
    height: 7px;
    margin: auto;
    border-radius: 50%;
    background: white;
    box-shadow: 0 0 0 3px #ffffff30;
}

#ppi-public-landing-preview .ppi-preview-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    color: white;
}

#ppi-public-landing-preview .ppi-preview-link-pin {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(29,63,85,.86);
    border: 2px solid #fff;
    box-shadow: 0 4px 10px #0005;
}

#ppi-public-landing-preview .ppi-preview-link-name {
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 11px;
    text-shadow: 0 1px 4px #000;
}

#ppi-public-landing-preview
[data-style="minimal"] .ppi-preview-highlight {
    border: none;
    background: transparent;
    backdrop-filter: none;
    text-shadow: 0 2px 6px #000;
}

#ppi-public-landing-preview
[data-style="card"] .ppi-preview-highlight {
    background: rgba(245,248,250,.94);
    color: #263745;
    border-color: #b7c3ca;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-highlight {
    background: #eac54d;
    border: 2px solid #263541;
    outline: 1px solid #263541;
    outline-offset: -6px;
    border-radius: 4px;
    color: #202c34;
    padding: 12px 18px;
    text-align: center;
    backdrop-filter: none;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-symbol {
    display: none;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-stem {
    width: 7px;
    height: 38px;
    background:
        linear-gradient(90deg,#35434b,#c6ccd0,#56636d);
}

@media (max-width: 650px) {
    #ppi-public-landing-preview .ppi-preview-object {
        max-width: 150px;
    }

    #ppi-public-landing-preview .ppi-preview-highlight {
        padding: 7px 10px;
        font-size: 12px;
    }
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V1 */


/* PPI TOUR LANDING SPATIAL PREVIEW V2 */

#ppi-public-landing-preview .ppi-preview-link-pin {
    width: 58px;
    height: 76px;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

#ppi-public-landing-preview .ppi-preview-link-pin svg {
    display: block;
    width: 100%;
    height: 100%;
    overflow: visible;
    filter: drop-shadow(0 3px 4px #0008);
}

#ppi-public-landing-preview .ppi-preview-link-name {
    font-size: 13px;
    max-width: 180px;
    padding: 3px 7px;
    border-radius: 5px;
    background: rgba(15,28,38,.50);
}

#ppi-public-landing-preview .ppi-preview-highlight {
    max-width: 220px;
    text-align: left;
}

#ppi-public-landing-preview .ppi-preview-description {
    font-size: 12px;
    line-height: 1.35;
    -webkit-line-clamp: 3;
}

#ppi-public-landing-preview
.ppi-preview-original-sign {
    position: relative !important;
    inset: auto !important;
    display: block !important;
    width: auto !important;
    height: auto !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: none !important;
    transform: none !important;
    transition: none !important;
}

#ppi-public-landing-preview
.ppi-preview-original-sign .ppi-anchor-label {
    position: relative !important;
    inset: auto !important;
    transform: none !important;
    margin: 0 auto !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: none !important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-style="town-sign"] .ppi-preview-stem {
    width: 5px;
    height: 31px;
    background:
        linear-gradient(
            90deg,
            #65736f,
            #d9e0dc,
            #828f8c
        );
    box-shadow: 1px 2px 3px #0008;
}

#ppi-public-landing-preview
.ppi-preview-object[data-style="town-sign"] .ppi-preview-ground {
    width: 4px;
    height: 4px;
    background: #dce4e8;
}

#ppi-public-landing-preview .ppi-preview-object {
    transition: none !important;
    animation: none !important;
}

@media(max-width:650px) {
    #ppi-public-landing-preview .ppi-preview-link-pin {
        width: 44px;
        height: 58px;
    }

    #ppi-public-landing-preview .ppi-preview-link-name {
        font-size: 11px;
        max-width: 110px;
    }

    #ppi-public-landing-preview .ppi-preview-description {
        -webkit-line-clamp: 2;
    }
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V2 */


/* PPI TOUR LANDING SPATIAL PREVIEW V3 */

#ppi-public-landing-preview .ppi-preview-link-pin {
    position: relative;
    width: 68px;
    height: 88px;
}

#ppi-public-landing-preview .ppi-preview-original-pin {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 3px 4px #0008);
}

#ppi-public-landing-preview
.ppi-preview-link-pin svg[hidden] {
    display: none !important;
}

#ppi-public-landing-preview .ppi-preview-target-thumb {
    position: absolute;
    top: 16%;
    left: 50%;
    transform: translateX(-50%);
    width: 47%;
    height: 29%;
    object-fit: cover;
    border: 1.5px solid #fff;
    border-radius: 4px;
    box-sizing: border-box;
    box-shadow: 0 2px 4px #0007;
}

#ppi-public-landing-preview
[data-pin-style="classic"] .ppi-preview-target-thumb,
#ppi-public-landing-preview
[data-pin-style="blue"] .ppi-preview-target-thumb {
    top: 0;
    left: 100%;
    width: 75%;
    height: 38%;
}

#ppi-public-landing-preview
.ppi-preview-target-thumb[hidden] {
    display: none !important;
}

/* Self-contained version of the original town-sign design. */

#ppi-public-landing-preview .ppi-preview-original-sign {
    width: 108px !important;
    min-width: 108px !important;
    height: 72px !important;
    min-height: 72px !important;
    overflow: visible !important;
}

#ppi-public-landing-preview .ppi-preview-sign-frame {
    position: relative;
    width: 100%;
    height: 100%;
    box-sizing: border-box;
    border: 2px solid #828f8c;
    border-top-color: #b9c3c0;
    border-bottom-color: #65736f;
    border-radius: 6px;
    background: transparent;
    box-shadow:
        0 2px 5px #0008,
        inset 0 0 0 1px #c5cbcd;
}

#ppi-public-landing-preview .ppi-preview-sign-face {
    position: absolute;
    inset: 3px;
    display: grid;
    grid-template-columns: minmax(0,1fr);
    grid-template-rows: 55% 45%;
    align-items: center;
    justify-items: center;
    box-sizing: border-box;
    padding: 6px;
    border-radius: 3.5px;
    background: #ffbf00;
    color: #111;
    box-shadow:
        inset 0 0 0 1.6px #ffbf00,
        inset 0 0 0 2.9px #181818;
    font-family:
        "Bahnschrift",
        "DIN Alternate",
        "Arial Narrow",
        Arial,sans-serif;
    text-align: center;
    overflow: hidden;
}

#ppi-public-landing-preview .ppi-preview-sign-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    overflow-wrap: anywhere;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.1;
}

#ppi-public-landing-preview .ppi-preview-sign-excerpt {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    overflow-wrap: anywhere;
    font-size: 7px;
    line-height: 1.15;
    font-weight: 500;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-stem {
    height: 27px;
    width: 5px;
}

#ppi-public-landing-preview .ppi-preview-description {
    font-size: 14px;
    line-height: 1.4;
}

#ppi-public-landing-preview .ppi-preview-name {
    font-size: 16px;
}

@media(max-width:650px) {
    #ppi-public-landing-preview .ppi-preview-link-pin {
        width: 48px;
        height: 62px;
    }

    #ppi-public-landing-preview .ppi-preview-description {
        font-size: 12px;
    }

    #ppi-public-landing-preview .ppi-preview-name {
        font-size: 14px;
    }
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V3 */


/* PPI TOUR LANDING SPATIAL PREVIEW V4 */

#ppi-public-landing-preview .ppi-preview-object {
    width: max-content;
    max-width: 290px;
}

#ppi-public-landing-preview .ppi-preview-highlight {
    max-width: 275px;
    box-sizing: border-box;
    align-items: flex-start;
}

#ppi-public-landing-preview .ppi-preview-highlight-text {
    min-width: 0;
    max-width: 235px;
    overflow: visible;
}

#ppi-public-landing-preview .ppi-preview-name {
    white-space: normal;
    overflow-wrap: anywhere;
    text-overflow: clip;
    line-height: 1.3;
}

#ppi-public-landing-preview .ppi-preview-description {
    display: block;
    white-space: normal;
    overflow: visible;
    overflow-wrap: anywhere;
    -webkit-line-clamp: unset;
    -webkit-box-orient: initial;
    font-size: 13px;
    line-height: 1.4;
    margin-top: 5px;
}

#ppi-public-landing-preview .ppi-preview-symbol {
    flex-shrink: 0;
}

#ppi-public-landing-preview .ppi-preview-link-name {
    max-width: 180px;
    white-space: normal;
    overflow-wrap: anywhere;
    text-align: center;
    font-size: 12px;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-original-sign {
    margin: 0 auto;
}

@media(max-width:650px) {

    #ppi-public-landing-preview .ppi-preview-object {
        max-width: 180px;
    }

    #ppi-public-landing-preview .ppi-preview-highlight {
        max-width: 170px;
    }

    #ppi-public-landing-preview .ppi-preview-description {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 4;
        overflow: hidden;
        font-size: 11px;
    }

    #ppi-public-landing-preview .ppi-preview-link-name {
        max-width: 110px;
    }
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V4 */


/* PPI TOUR LANDING SPATIAL PREVIEW V5 */

/* Larger panorama thumbnails within connection pins. */

#ppi-public-landing-preview .ppi-preview-target-thumb {
    width: 61%;
    height: 38%;
    top: 13%;
    border-radius: 4px;
}

#ppi-public-landing-preview
[data-pin-style="classic"] .ppi-preview-target-thumb,
#ppi-public-landing-preview
[data-pin-style="blue"] .ppi-preview-target-thumb {
    width: 97.5%;
    height: 49%;
    top: 0;
}

/* Town signs end naturally at the bottom of their pole. */

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-ground {
    display: none !important;
}

#ppi-public-landing-preview
[data-style="town-sign"] .ppi-preview-stem {
    border-radius: 0 0 2px 2px;
}

/* Match the anchored information symbol. */

#ppi-public-landing-preview
[data-style="anchored"] .ppi-preview-symbol {
    color: #fff;
    font-size: 19px;
    font-weight: 500;
}

/* One-time entrance, from background to foreground. */

@keyframes ppiLandingPreviewEnterV5 {

    from {
        opacity: 0;

        transform:
            translate(-50%, -100%)
            translateY(14px)
            scale(
                calc(
                    var(--ppi-depth-scale,1) * .85
                )
            );
    }

    to {
        opacity: 1;

        transform:
            translate(-50%, -100%)
            scale(var(--ppi-depth-scale,1));
    }
}

#ppi-public-landing-preview
.ppi-preview-object.ppi-preview-enter {

    animation:
        ppiLandingPreviewEnterV5
        550ms
        cubic-bezier(.22,.61,.36,1)
        var(--ppi-preview-delay,0ms)
        both !important;

    transition: none !important;
}

@media(prefers-reduced-motion:reduce) {

    #ppi-public-landing-preview
    .ppi-preview-object.ppi-preview-enter {

        animation: none !important;
        opacity: 1 !important;
    }
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V5 */


/* PPI TOUR LANDING SPATIAL PREVIEW V6 */

#ppi-public-landing-preview .ppi-preview-link-name {
    background: rgba(15,28,38,.26);
    box-shadow: none;
    text-shadow: 0 1px 4px #000b;
}

#ppi-public-landing-preview
.ppi-preview-object:not([data-style="town-sign"]) {

    filter: drop-shadow(
        0
        var(--ppi-preview-shadow-offset,3px)
        var(--ppi-preview-shadow-blur,4px)
        rgba(0,0,0,var(--ppi-preview-shadow-opacity,.25))
    );
}

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link-pin svg,
#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-original-pin {
    filter: none;
}

/* END PPI TOUR LANDING SPATIAL PREVIEW V6 */





/* PPI TOUR LANDING ORIGINAL PINS V8 */

#ppi-public-landing-preview .ppi-preview-link-pin {

    position: relative;
    isolation: isolate;
    aspect-ratio: 76 / 100;
    height: auto;
    color: #fff;
}

/* Original SVG silhouette, above the panorama image. */

#ppi-public-landing-preview .ppi-preview-original-mask {

    position: absolute;
    inset: 0;
    display: block;

    width: 100%;
    height: 100%;

    z-index: 3;

    mask-repeat: no-repeat !important;
    -webkit-mask-repeat: no-repeat !important;

    mask-position: center !important;
    -webkit-mask-position: center !important;

    mask-size: 100% 100% !important;
    -webkit-mask-size: 100% 100% !important;

    pointer-events: none;
}

/* Exact inset geometry from the original viewer. */

#ppi-public-landing-preview
.ppi-preview-link-pin .ppi-preview-target-thumb {

    position: absolute;
    z-index: 2;

    transform: none;

    border: 0;
    box-shadow: none;

    object-fit: cover;
    object-position: center;

    max-width: none;
    max-height: none;
}

#ppi-public-landing-preview
[data-pin-style="map-pin"] .ppi-preview-target-thumb {

    left: 29%;
    top: 18%;
    width: 42%;
    height: 34%;

    border-radius: 50%;
}

#ppi-public-landing-preview
[data-pin-style="label-pin"] .ppi-preview-target-thumb {

    left: 23%;
    top: 15%;
    width: 54%;
    height: 42%;

    border-radius: 6px;
}

#ppi-public-landing-preview
[data-pin-style="outline-pin"] .ppi-preview-target-thumb {

    left: 26%;
    top: 15%;
    width: 48%;
    height: 37%;

    border-radius: 50%;
}

#ppi-public-landing-preview
[data-pin-style="gps-pin"] .ppi-preview-target-thumb {

    left: 23%;
    top: 18%;
    width: 54%;
    height: 42%;

    border-radius: 50%;
    clip-path: circle(49% at 50% 50%);
}

#ppi-public-landing-preview
[data-pin-style="you-pin"] .ppi-preview-target-thumb {

    left: 29%;
    top: 17%;
    width: 42%;
    height: 32%;

    border-radius: 50%;
    clip-path: circle(49% at 50% 50%);
}

/* Preserve the original blue guide image. */

#ppi-public-landing-preview .ppi-preview-original-guide {

    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    object-fit: contain;
    z-index: 3;
}

#ppi-public-landing-preview
[data-pin-style="classic"] .ppi-preview-target-thumb,

#ppi-public-landing-preview
[data-pin-style="blue"] .ppi-preview-target-thumb {

    left: 80%;
    top: 0;

    width: 95%;
    height: 48%;

    border: 1px solid #fff;
    border-radius: 5px;
}

#ppi-public-landing-preview
[data-pin-style="classic"] > svg {

    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 3;
}

#ppi-public-landing-preview
.ppi-preview-target-thumb[hidden] {

    display: none !important;
}

/* END PPI TOUR LANDING ORIGINAL PINS V8 */


/* PPI TOUR LANDING GRAPH PREVIEW V10 */

#ppi-public-landing-preview
.ppi-preview-object[data-level] {

    transform-origin: center bottom;
}

/* The spatial impression takes priority over readability. */

#ppi-public-landing-preview
.ppi-preview-object:not([data-foreground="true"])
.ppi-preview-description {

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;

    max-width: 180px;
    font-size: 11px;
}

#ppi-public-landing-preview
.ppi-preview-object:not([data-foreground="true"])
.ppi-preview-name {

    font-size: 14px;
    font-weight: 600;
}

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="false"]
.ppi-preview-highlight {

    padding: 6px 10px;
    max-width: 210px;
}

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="false"]
.ppi-preview-stem {

    height: 17px;
}

/* Reduce background visual weight. */

#ppi-public-landing-preview
.ppi-preview-object[data-level="2"],

#ppi-public-landing-preview
.ppi-preview-object[data-level="3"] {

    opacity: .90;
}

@media(max-width:650px) {

    #ppi-public-landing-preview
    .ppi-preview-object:not([data-foreground="true"])
    .ppi-preview-highlight {

        max-width: 140px;
        padding: 5px 8px;
    }
}

/* END PPI TOUR LANDING GRAPH PREVIEW V10 */


/* PPI TOUR LANDING FREE AREA V11 */

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"]
.ppi-preview-link-pin {

    filter: drop-shadow(0 5px 7px rgba(0,0,0,.24));
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="1"] {

    opacity: 1;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="2"] {

    opacity: .96;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="3"] {

    opacity: .91;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="4"] {

    opacity: .86;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="5"] {

    opacity: .82;
}

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="true"] {

    opacity: 1;
}

#ppi-public-landing-preview
.ppi-preview-object:not([data-foreground="true"])
.ppi-preview-description {

    font-size: 10px;
}

/* END PPI TOUR LANDING FREE AREA V11 */


/* PPI TOUR LANDING ATMOSPHERIC DEPTH V13 */

/* Preserve foreground objects and original pin artwork.
   Apply atmospheric depth to distant objects only. */

#ppi-public-landing-preview
.ppi-preview-object:not([data-level="0"]):not([data-foreground="true"]) {

    filter:
        drop-shadow(
            0
            var(--ppi-preview-shadow-offset,3px)
            var(--ppi-preview-shadow-blur,4px)
            rgba(
                0,0,0,
                var(--ppi-preview-shadow-opacity,.25)
            )
        )
        brightness(
            var(--ppi-atmospheric-brightness,1)
        )
        blur(
            var(--ppi-atmospheric-blur,0px)
        );
}

/* END PPI TOUR LANDING ATMOSPHERIC DEPTH V13 */





/* PPI TOUR LANDING OPTICAL FINISH V16 */

#ppi-public-landing-preview
.ppi-preview-object[data-level] {

    opacity: 1;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level] > * {

    opacity: var(--ppi-v16-opacity,1);
}

/* Pin artwork and panorama thumbnail rotate together. */

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"]
.ppi-preview-link-pin {

    transform-origin: center bottom;

    transform:
        perspective(420px)
        rotateY(var(--ppi-v16-pin-turn,0deg));
}

/* Ordinary highlight cards follow the perspective. */

#ppi-public-landing-preview
.ppi-preview-object:not([data-style="town-sign"])
.ppi-preview-highlight {

    transform-origin: center center;

    transform:
        perspective(420px)
        rotateY(var(--ppi-v16-highlight-turn,0deg));
}

/* END PPI TOUR LANDING OPTICAL FINISH V16 */


/* PPI TOUR LANDING SHARP RENDERING V17 */

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"]
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-object[data-style="town-sign"]
.ppi-preview-sign-frame,

#ppi-public-landing-preview
.ppi-preview-object
.ppi-preview-highlight {

    transform: none !important;
    backface-visibility: visible;
    -webkit-backface-visibility: visible;
}

/* Disable blur and additional compositing on foreground objects. */

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"],

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="true"] {

    filter: none !important;
    will-change: auto !important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"] > *,

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="true"] > * {

    opacity: 1 !important;
    filter: none !important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"]
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"]
.ppi-preview-original-mask,

#ppi-public-landing-preview
.ppi-preview-object[data-level="0"]
.ppi-preview-target-thumb,

#ppi-public-landing-preview
.ppi-preview-object[data-foreground="true"]
.ppi-preview-original-sign {

    filter: none !important;
    will-change: auto !important;
}

/* Keep distant objects sharp as well.
   Depth is represented by scale, brightness and opacity. */

#ppi-public-landing-preview
.ppi-preview-object:not([data-level="0"]):not([data-foreground="true"]) {

    filter: brightness(
        var(--ppi-atmospheric-brightness,1)
    ) !important;
}

/* END PPI TOUR LANDING SHARP RENDERING V17 */


/* PPI TOUR LANDING VECTOR SIGN V19 */

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link-name {

    font-size: 6px !important;
    line-height: 1.25 !important;

    display: block;

    width: max-content;
    max-width: 110px !important;

    margin: 0 auto;
    padding: 2px 4px !important;

    white-space: nowrap !important;
    overflow: hidden;
    text-overflow: ellipsis;

    border-radius: 3px;

    background: rgba(15,28,38,.26);
    text-shadow: 0 1px 2px #0008;
}

#ppi-public-landing-preview
.ppi-preview-native-sign {

    width: max-content !important;
    max-width: none !important;

    filter: none !important;
    will-change: auto !important;
}

#ppi-public-landing-preview
.ppi-preview-vector-sign-wrapper {

    display: flex;
    flex-direction: column;
    align-items: center;

    width: max-content;
    max-width: none;

    opacity: 1 !important;
    filter: none !important;
}

#ppi-public-landing-preview
.ppi-preview-vector-sign {

    display: block;

    flex-shrink: 0;

    max-width: none !important;

    overflow: visible;

    transform: none !important;
    filter: none !important;
}

#ppi-public-landing-preview
.ppi-preview-vector-sign-pole {

    display: block;

    flex-shrink: 0;

    background: linear-gradient(
        90deg,
        #818b8e,
        #d1d9da 45%,
        #aab4b6 75%,
        #818b8e
    );

    border-radius: 0 0 3px 3px;
}

/* END PPI TOUR LANDING VECTOR SIGN V19 */


/* PPI TOUR LANDING LABEL SPACING V23 */

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link {
    gap: 0 !important;
}

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link-pin {
    margin-bottom: 0 !important;
}

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link-name {
    margin: -9px auto 0 !important;
    padding: 1px 3px !important;
    font-size: 6px !important;
    line-height: 1.15 !important;
    align-self: center;
}

/* END PPI TOUR LANDING LABEL SPACING V23 */



/* PPI LANDING STEM VISIBILITY V32 */

#ppi-public-landing-preview
.ppi-preview-object > .ppi-preview-stem {

    display:block!important;

    flex-shrink:0!important;

    margin:0 auto!important;

    opacity:1!important;

    visibility:visible!important;

    box-sizing:border-box!important;

    background:#e2edf2;

}

#ppi-public-landing-preview
.ppi-preview-object:not([data-style="town-sign"])
> .ppi-preview-stem {

    background:#f2f7fa!important;

    border-radius:0!important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-style="town-sign"]
> .ppi-preview-stem {

    background:linear-gradient(
        90deg,
        #65736f,
        #d9e0dc,
        #828f8c
    )!important;
}

#ppi-public-landing-preview
.ppi-preview-vector-sign-wrapper {

    gap:0!important;

}

#ppi-public-landing-preview
.ppi-preview-vector-sign {

    position:relative;

    z-index:1;

    margin-bottom:0!important;
}

#ppi-public-landing-preview
.ppi-preview-vector-sign-pole {

    position:relative;

    z-index:0;

}

/* END PPI LANDING STEM VISIBILITY V32 */



/* PPI LANDING STEM VISIBILITY V33 */

#ppi-public-landing-preview
.ppi-preview-object:not([data-style="town-sign"])
> .ppi-preview-stem {

    position:relative!important;

    display:block!important;

    flex-shrink:0!important;

    margin:0 auto!important;

    background:#ffffff!important;

    opacity:1!important;

    visibility:visible!important;

    overflow:visible!important;

    transform:none!important;

    filter:none!important;

    box-shadow:none!important;

    z-index:2!important;
}

#ppi-public-landing-preview
.ppi-preview-object:not([data-style="town-sign"])
> .ppi-preview-ground {

    position:relative!important;

    flex-shrink:0!important;

    margin:0 auto!important;

    z-index:3!important;
}

/* END PPI LANDING STEM VISIBILITY V33 */



/* PPI LANDING MOBILE LAYOUT V34 */

#ppi-public-landing-preview.ppi-preview-mobile-v34
.ppi-preview-highlight {

    width:max-content!important;

    max-width:190px!important;
}

#ppi-public-landing-preview.ppi-preview-mobile-v34
.ppi-preview-highlight-text {

    min-width:0!important;
}

#ppi-public-landing-preview.ppi-preview-mobile-v34
.ppi-preview-highlight .ppi-preview-name {

    display:block!important;

    white-space:nowrap!important;

    overflow:hidden!important;

    text-overflow:ellipsis!important;

    word-break:normal!important;

    overflow-wrap:normal!important;

    max-width:155px!important;
}

#ppi-public-landing-preview.ppi-preview-mobile-v34
.ppi-preview-description {

    word-break:normal!important;

    overflow-wrap:normal!important;

    max-width:155px!important;
}

/* END PPI LANDING MOBILE LAYOUT V34 */







/* PPI LANDING EMPTY DESCRIPTION V43 */

.ppi-public-landing-content
.ppi-public-landing-meta:has(
    + button
) {

    margin-bottom:24px!important;
}

/* Also handle an existing but hidden description. */

.ppi-public-landing-content
.ppi-public-landing-meta:has(
    + [hidden] + button
) {

    margin-bottom:24px!important;
}

.ppi-public-landing-content
.ppi-public-landing-meta:has(
    + :empty + button
) {

    margin-bottom:24px!important;
}

/* END PPI LANDING EMPTY DESCRIPTION V43 */



/* PPI LANDING DESCRIPTION SPACING V44 */

#ppi-public-landing #ppi-public-landing-description {
    line-height:1.5;
}

/* END PPI LANDING DESCRIPTION SPACING V44 */



/* PPI LANDING OBJECT SHADOWS V15 */

#ppi-public-landing-preview
.ppi-preview-object > div:not(.ppi-preview-link-name),

#ppi-public-landing-preview
.ppi-preview-object > svg,

#ppi-public-landing-preview
.ppi-preview-object > canvas,

#ppi-public-landing-preview
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-vector-sign-wrapper {

    filter:
        drop-shadow(0 6px 16px rgba(0,0,0,.26))
        drop-shadow(0 2px 5px rgba(0,0,0,.18));
}

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-link-name {

    text-shadow:
        0 1px 2px rgba(0,0,0,.18);
}

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-vector-sign-pole,

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-highlight-stem,

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-highlight-line,

#ppi-public-landing-preview
.ppi-preview-object .ppi-preview-highlight-dot {

    filter:none!important;
}

/* END PPI LANDING OBJECT SHADOWS V15 */



/* PPI LANDING PIN BALANCED SHADOW V17 */

/* Remove additional shadows from the connection
   object and its nested visual elements. */

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"] {

    filter:brightness(
        var(--ppi-atmospheric-brightness,1)
    )!important;

    box-shadow:none!important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"] * {

    filter:none!important;

    box-shadow:none!important;
}

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"] *::before,

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"] *::after {

    filter:none!important;

    box-shadow:none!important;
}

/* Apply exactly one shadow to the complete pin.
   The existing spatial transform automatically
   scales the shadow with the pin itself. */

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"]
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"][data-level]
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"][data-level="0"]
.ppi-preview-link-pin,

#ppi-public-landing-preview
.ppi-preview-object[data-style="connection"][data-foreground="true"]
.ppi-preview-link-pin {

    filter:
        drop-shadow(
            0 4px 6px rgba(0,0,0,.40)
        )!important;

    box-shadow:none!important;
}

/* END PPI LANDING PIN BALANCED SHADOW V17 */



/* PPI STARTPAGE RETURN DESIGN V4.19.1 */

#ppi-public-tour #ppi-public-return-home {
    position:absolute!important;

    top:max(16px, env(safe-area-inset-top))!important;
    left:max(16px, env(safe-area-inset-left))!important;

    z-index:12!important;

    display:flex!important;
    align-items:center!important;
    justify-content:center!important;

    width:44px!important;
    height:44px!important;
    min-width:44px!important;
    min-height:44px!important;

    margin:0!important;
    padding:0!important;

    box-sizing:border-box!important;

    color:#fff!important;
    text-decoration:none!important;

    background:rgba(7,20,31,.38)!important;
    border:1px solid rgba(255,255,255,.30)!important;
    border-radius:13px!important;

    backdrop-filter:blur(9px);
    -webkit-backdrop-filter:blur(9px);

    box-shadow:0 2px 6px rgba(0,0,0,.15);

    opacity:.82!important;
    visibility:visible!important;
    pointer-events:auto!important;

    transform:none!important;

    cursor:pointer!important;
    touch-action:manipulation;

    transition:
        opacity .18s ease,
        background-color .18s ease,
        box-shadow .18s ease;
}

#ppi-public-tour #ppi-public-return-home:hover,
#ppi-public-tour #ppi-public-return-home:focus-visible {
    opacity:1!important;
    background:rgba(7,20,31,.72)!important;
    box-shadow:0 2px 6px rgba(0,0,0,.24);
}

#ppi-public-tour #ppi-public-return-home:focus-visible {
    outline:2px solid #fff;
    outline-offset:3px;
}

#ppi-public-tour #ppi-public-return-home svg {
    display:block!important;
    width:22px!important;
    height:22px!important;
    pointer-events:none;
}

/* Reserve space only if the home control exists.
   Direct tour shares keep their original layout. */

#ppi-public-tour #ppi-public-return-home
    ~ #ppi-public-topbar {
    padding-left:
        calc(54px + max(16px, env(safe-area-inset-left)))!important;
}

/* The tour title keeps its normal cinema behaviour. */

#ppi-public-tour #ppi-public-return-home
    ~ #ppi-public-topbar > .ppi-public-tourname {
    min-width:0;
}

/* Password-dialog navigation remains unchanged. */

#ppi-public-tour .ppi-public-password-return {
    display:inline-flex;
    margin-top:16px;
    color:inherit!important;
    text-decoration:underline!important;
}

@media(pointer:coarse) {

    #ppi-public-tour #ppi-public-return-home {
        top:max(9px, env(safe-area-inset-top))!important;
        left:max(9px, env(safe-area-inset-left))!important;

        opacity:.90!important;
    }

    #ppi-public-tour #ppi-public-return-home
        ~ #ppi-public-topbar {
        padding-left:
            calc(54px + max(9px, env(safe-area-inset-left)))!important;
    }
}

@media(prefers-reduced-motion:reduce) {

    #ppi-public-tour #ppi-public-return-home {
        transition:none!important;
    }
}

/* END PPI STARTPAGE RETURN DESIGN V4.19.1 */

[data-graphics-error=true] #ppi-public-bottom,[data-graphics-error=true] #ppi-glass-player{display:none!important}
#ppi-graphics-error{position:fixed;inset:50% auto auto 50%;transform:translate(-50%,-50%);z-index:2147483647;width:min(90vw,410px);box-sizing:border-box;padding:22px;border-radius:16px;text-align:center;background:#102433;color:white;box-shadow:0 6px 24px #0006}
#ppi-graphics-error p{margin:12px auto}
#ppi-graphics-error :is(button,a){display:inline-block;margin:4px;padding:12px 16px;border-radius:12px;color:white;background:#0075b9;border:none}
</style>
