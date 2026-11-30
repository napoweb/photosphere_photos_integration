## 0.4.66

### Verbesserungen

- **Übersichtlichere Werkzeugleiste:** Die Schaltfläche „Bedienung“ befindet sich jetzt an erster Stelle der Desktop-Werkzeugleiste.
- **Vereinfachte Darstellungseinstellungen:** Die separate Einstellung zur Sichtbarkeit der Vollbildschaltfläche wurde entfernt.
- **Einheitliche Vollbildsteuerung:** Die Vollbildfunktion bleibt auf Desktop und Mobilgeräten unabhängig von früher gespeicherten Tour-Einstellungen verfügbar, sofern der Browser sie unterstützt.

### Fehlerbehebungen

- **Werkzeugleiste:** Korrekte rechtsbündige Position auch bei ausgeblendetem Tour-Titel.
- **Panorama-Navigation:** Die gespeicherte Einstellung wird auf Desktop und Mobilgeräten berücksichtigt.
- **Navigationssymbole:** Bei deaktivierter Panorama-Navigation werden die Schaltflächen vollständig ausgeblendet.
- **Panorama-Vorschauleiste:** Das manuelle Ein- und Ausblenden berücksichtigt die gespeicherten Tour-Einstellungen.
- **Vollbild:** Veraltete Einstellungen zur Sichtbarkeit der Vollbildschaltfläche werden nicht mehr berücksichtigt.

### Technische Hinweise

- Unterstützte Nextcloud-Hauptversion: 35.
- Bestehende Touren, Hotspots und Freigaben bleiben erhalten.
- Keine zusätzliche Datenbankmigration für diese Änderungen vorgesehen.

---

### Frühere Versionen – kompakte Übersicht

Die wichtigsten Änderungen aller dokumentierten Versionen in chronologisch absteigender Reihenfolge. Die ausführliche Historie ist im [GitHub-Repository](https://github.com/napoweb/photosphere_photos_integration/blob/main/CHANGELOG.md) verfügbar.

#### Version 0.4.65

- Dynamische Autorotation mit individuellen Kamerafahrten, Neigungswinkeln und Zoombewegungen.
- Autorotation im integrierten Nextcloud-Fotos- und Dateien-Viewer.
- TV-Verbindungsassistent für kompatible Bildschirmübertragungsfunktionen.
- Kinomodus und automatische Mauszeigerausblendung.
- Neue mobile Werkzeugleiste mit automatischer Ausblendung.
- Helles, dunkles oder automatisches Erscheinungsbild.
- Schnellzugriff auf Touren aus dem Startseiten-Editor.
- Verbesserte responsive Startseiten und Panorama-Vorschaubilder.

#### Version 0.4.64

- Öffentliche Startseiten mit responsiven Tour-Kacheln und Mosaiklayouts.
- Individuelle Gestaltung und Vorlagenverwaltung.
- Einheitliche Vorschaubilder im Seitenverhältnis 16:9.
- Verbesserte mobile Tour-Übersicht und Kontraste im dunklen Design.

#### Version 0.4.63

- App-Store-kompatible Veröffentlichung des zuvor getesteten Entwicklungsstands 0.4.62.140.

#### Version 0.4.62.139 – Historischer Entwicklungsstand

- Individuelle Tour-Passwortfreigaben über geschützte Startseiten.
- Drei Freigaberegeln: Passwörter beibehalten, alle oder einzelne Touren freischalten.
- Serverseitige Prüfung der Sitzungsberechtigung und Freigabezuordnung.
- Widerrufene Freigaben und Passwortänderungen beenden die zugehörigen Berechtigungen.
- Interne Testversion ohne unabhängiges Sicherheitsaudit.

#### Version 0.4.62.138 – Historischer Entwicklungsstand

- Gemeinsame, responsive Fehlerdarstellung für ungültige, abgelaufene und deaktivierte öffentliche Tour- und Startseiten-Links.
- Statuscodes und öffentliche Zugriffsprüfungen unverändert; keine Änderung an Tour-Passwortfreigaben.

#### Version 0.4.62.137

- Im Startseiten-Reiter „Vorlagen“ werden Standard- und eigene Vorlagen links als klickbare Miniaturkarten mit dezentem Schatten angezeigt.
- Die bestehende Live-Vorschau wird rechts im Vorlagen-Reiter wiederverwendet; Auswahl aktualisiert das Design nur ungespeichert.
- Responsive Anordnung für schmale Bildschirme.

#### Version 0.4.62.136

- Vorlagenverwaltung als Reiter 3 direkt hinter „Touren wählen“; Layout und Freigabe sind Reiter 4 und 5.
- Kein separater Vorlagenpunkt in der oberen Hauptnavigation.
- Laden einer Vorlage wirkt nur auf die gerade bearbeitete Startseite und wechselt zur Layout-Vorschau.

#### Version 0.4.62.135

- Neuer Hauptmenüpunkt „Vorlagen“ neben „360°-Touren“ und „Startseiten“.
- Auswahl, Zuordnung und Verwaltung aller Startseiten-Designvorlagen in einer eigenen Übersicht.
- „Vorlage speichern“ nur im Layout-Tab direkt über der Live-Vorschau.

#### Version 0.4.62.133 – Historischer Entwicklungsstand

- Hide the top-level 360° Touren / Startseiten switch while editing a tour or choosing panoramas.
- Restore the switch when returning to the tour overview; keep Startseiten behavior unchanged.

#### Version 0.4.62.132 – Historischer Entwicklungsstand

- Merge permission-scoped Nextcloud tag selection from the productive 0.4.62.110 package into the 0.4.62.131 tour editor, preserving the newer start-page tools.
- Restore filename-or-tag picker mode and selected tag-ID filtering with user-visible tag validation.
- Restore cumulative JPEG size filters: under 20 MB and over 20/30/40/50 MB, and panorama counts.
- Cache-Statistiken zeigen Quelldateinamen und Datei-IDs nur bei nachgewiesener Leseberechtigung oder eigenen Tour-Zuordnungen.

#### Version 0.4.62.92

- Refresh App Store metadata to describe the 360-degree tour editor, hotspots, public sharing, responsive viewer and app-owned panorama cache.
- Update documentation and publication checklist; no changes to application runtime behavior, routes, access controls or cache deletion rules.
- Release candidate for compatibility and signed-package validation; do not publish as stable before the remaining checks are complete.

#### Version 0.4.62.91 – Historischer Entwicklungsstand

- Fix removing the legacy tour share password inadvertently stripping password hashes from independent additional tour share links. The additional links keep their own password protection intact.

#### Version 0.4.62.90 – Historischer Entwicklungsstand

- Optional admin-controlled 360°-Touren navigation shortcut using Nextcloud navigation event.
- Admin settings grouped as Wasserzeichen, Zoom und Blickwinkel, Panorama-Cache and Navigation.
- Navigation off by default, existing tours and panorama cache unchanged.

#### Version 0.4.62.89

- Cache-Tabellenspalten über ziehbare Kopfzeilen-Trenner anpassbar (auch per Tastatur).
- Lange Dateinamen und Zellen bleiben innerhalb ihrer Spalten, Tabelle horizontal scrollbar.

#### Version 0.4.62.88 – Historischer Entwicklungsstand

- Admin-Cache-Statistik: feste Spaltenbreiten und echte horizontale Scrollfläche beheben überlappende Dateinamen und Tournamen.
- Lange Dateinamen werden gekürzt angezeigt; der vollständige Name ist per Mauszeiger verfügbar. Barrierearme Tastatur-Navigation für die Tabelle.
- Datenschutz, Bereinigung, Schutzfrist, Tour-Viewer und Cache-Erzeugung unverändert.

#### Version 0.4.62.87 – Historischer Entwicklungsstand

- Cache-Statistik: datei- und tourbezogene Namen ausschließlich aus eigenen gespeicherten Touren; für fremde oder nicht zuordenbare Einträge keine Namen oder Datei-IDs in der API-Antwort.
- Eigene Panoramen: zugehörige Tournamen, auch bei Verwendung in mehreren Touren.
- Unverändert: Hintergrundbereinigung, 7-Tage-Sicherheitsfrist, Tour-Viewer und Bild-Cache.

#### Version 0.4.62.86 – Historischer Entwicklungsstand

- Admin read-only panorama cache statistics: total cached bytes, active tour references across users, currently used / unused / grace-period panoramas, filtered per-ID details.
- Admin statistics endpoint fails closed if a full cross-user tour-reference scan fails; no caching, image conversion or deletion is triggered by viewing statistics.
- Daily orphan cleanup job marked TIME_INSENSITIVE per Nextcloud 35 API guidance.

#### Version 0.4.62.85 – Historischer Entwicklungsstand

- Retain orphaned derivatives for at least 7 full days from first confirmed absence. Changes to the matching cache filenames reset the grace period; recheck all tour references immediately before deletion.
- Process at most 40 cache IDs per daily job. If references cannot be read completely, appear malformed, or scan limits are reached, fail closed and do not delete.
- Preserve the old in-tour stale-version cleanup, previously generated derivatives, admin settings, authorized public routes and viewer/preload logic.
- Original panoramas and global Nextcloud preview cache are never deleted. The existing optimization enable switch also pauses cleanup.

#### Version 0.4.62.84 – Historischer Entwicklungsstand

- When a tour is visited, queue at most one lightweight cleanup job per user every 24 hours, using the existing Nextcloud background-job system.
- Never delete cache entries just because a tour or image was removed. Orphan cleanup remains deliberately out of scope until sharing and multi-tour references are fully accounted for.
- Continue using the existing enabled toggle, worker settings, existing cache filenames, authorisation checks, tour viewer and preload behaviour.
- Veraltete Cache-Varianten werden nur bei weiterhin lesbarer Quelle und vorhandenen aktuellen Desktop- und Mobilvarianten entfernt.

#### Version 0.4.62.83 – Historischer Entwicklungsstand

- Allow admin-only read-only panorama-cache status GET without CSRF token, as recommended for Nextcloud GET endpoints; writing POST retains CSRF protection and admin access checks.
- Improve request-token lookup fallback for saving the admin settings.
- Cache preparation, existing derivatives, zoom/renderer, public tours and viewer scripts unchanged.

#### Version 0.4.62.82 – Historischer Entwicklungsstand

- Moved Panorama-Optimierung directly below Zoom und Blickwinkel with explicit tour-only scope.
- Fixed disabled switch when the status request fails and improved UI error feedback.
- Configurable one to three concurrent panorama preparations (default one), single-host file locking slots.

#### Version 0.4.62.81 – Historischer Entwicklungsstand

- Add administrator switch for pausing/resuming panorama derivative generation; cached files continue to be served while paused.
- Use a nonblocking single-worker file lock for image decoding on a single-host installation; skip conflicting jobs (a later authorised tour visit can requeue them).
- Keep existing cache filenames and data, private authorization checks, resolution profiles, original-image fallback, and tour viewer unchanged.

#### Version 0.4.62.80 – Historischer Entwicklungsstand

- Cache 4096/8192 panorama JPEG derivatives in private appdata, independent of global Nextcloud preview limits.
- Schedule background preparation for saved tours and upon opening existing authorized tours.
- Detect Imagick dynamically, preserve server resource limits; retain normal Nextcloud preview/original fallback when unavailable.

#### Version 0.4.62.79

- Public tours select a 4096×2048 or 8192×4096 server-preview profile automatically based on WebGL texture limits, coarse pointer, available device memory/CPU hints, and connection/data-saving hints.
- Keep a single consistent image URL/profile for each in-flight preload and foreground navigation; avoid reusing cached neighbours across profile changes.
- Preserve all existing authorised public-tour image routes, `no-store` headers, original downloads, hotspot/zoom behaviour, and Firefox ImageBitmap orientation handling.

#### Version 0.4.62.77 – Historischer Entwicklungsstand

- Öffentliche Desktop-Touren nutzen den bereits vorhandenen, token-/passwortgeschützten Nextcloud-Vorschau-Endpunkt mit Zielgröße 8192×4096 (ohne Zuschneiden).
- Smartphones bleiben bei der bestätigten Variante 4096×2048; Vorladen, laufende Download-Übernahme, vorbereitete Texturen und Ladeanimation bleiben unverändert.
- Debug-Protokoll unterscheidet das mobile und Desktop-Profil; tatsächliche Bildauflösung wird wie bisher bei „Vollständig vorgeladen“ ausgegeben.

#### Version 0.4.62.76 – Historischer Entwicklungsstand

- Token- und passwortgeschützter Abruf von Panorama-Varianten über den bestehenden Nextcloud-Vorschaucache (ohne Zuschnitt).
- Mobile Touren nutzen versuchsweise Server-Vorschauen bis 4096×2048. Desktop vorerst unverändert.
- ?ppi_server_preview=0 deaktiviert die Optimierung sofort für Vergleichstests.

#### Version 0.4.62.71

- Die frühere harte Wischkante der dunklen Ladeebene wurde entfernt.
- Unterstützung für reduzierte Bewegung, gleiche Logik in Tour-Editor und öffentlichem Viewer.
- Vorladen, WebGL-Orientierung, Textur-Cache, Sicherheit und Freigabeverwaltung unverändert.

#### Version 0.4.62.70

- Zeigt fertig gerenderte Panoramen in öffentlichen Touren und im Editor mit einem 1,1-Sekunden-Übergang von oben nach unten an.
- Bestehende Ladeanimation bleibt bis zum ersten fertigen WebGL-Frame sichtbar; danach wird die Ladeebene zeilenweise zurückgezogen.
- Reduzierte-Bewegung-Einstellung respektiert. Hintergrund-Vorladen und Textur-Cache bleiben unverändert.

#### Version 0.4.62.65

- Public Pin miniatures use the token-authorized Nextcloud preview endpoint instead of full-size panoramas.
- Restart sequential idle-only preloading after each successful panorama view (one mobile, two desktop), with foreground navigation priority.
- Reuse decoded preloaded image on navigation; retain immediate indeterminate loading overlay.

#### Version 0.4.62.62

- Zeigt im Editor und in öffentlichen Touren die Ladeanimation bereits vor dem Abruf der Zoom-Konfiguration und vor dem WebGL-Aufbau.
- Erhält dieselbe Ladeanimation über den Aufbau des WebGL-Viewers hinweg, bis das Panorama fertig gerendert wurde.
- Verwendet für den unscharfen Hintergrund der öffentlichen Ladeanzeige ein tokengebundenes Thumbnail statt der vollständigen Panorama-Datei.

#### Version 0.4.62.61 – Historischer Entwicklungsstand

- Bis zu zwölf zusätzliche Freigabelinks je Tour mit eigener Bezeichnung, Passwort und Ablaufdatum.
- Zusätzliche Links unabhängig deaktivieren, reaktivieren oder endgültig widerrufen.
- Passwortprüfung verwendet Nextcloud-Freigaberichtlinien. Zugriff auf Bilder, Thumbnails, Manifest und Wasserzeichen ist je Link geprüft.

#### Version 0.4.62.56

- Darstellung: obere Reihe Startpanorama, Wasserzeichen mit berechtigter Vorschau, SVG-Pin-Farbe mit gleichgroßem Farbfeld und Schnellfarben darunter sowie Hotspot-Design. Tourname oberhalb der Reihe.
- Neue authentifizierte Wasserzeichen-Thumbnail-Route gibt nur für Touren freigegebene Grafiken aus. Bestehende Tour-Einstellungen unverändert.

#### Version 0.4.62.50 – Historischer Entwicklungsstand

- Tour-Wasserzeichen verhalten sich nun wie im Photo-Sphere-Datei-Viewer: Im Modus „Im 360°-Panorama“ bleiben sie räumlich verankert und verschwinden außerhalb des Blickfelds.
- Admin-Einstellungen für horizontale Position, getrennte Höhen und Größen auf Desktop/Mobil sowie der alternative Modus „Fest auf dem Bildschirm“ bleiben maßgeblich.
- Wasserzeichen-Auswahl und Zugriffsschutz aus Version 0.4.62.49 unverändert.

#### Version 0.4.62.49 – Historischer Entwicklungsstand

- Administratoren können bestehende Wasserzeichen pro Grafik für Touren freigeben; standardmäßig ist keines freigegeben.
- Normale Benutzer wählen im Tab „Darstellung“ nur freigegebene Wasserzeichen und können sie für die Tour ein- oder ausschalten.
- Öffentliche Touren beziehen das gewählte PNG über eine eigene token- und gegebenenfalls passwortgeschützte Bildroute.

#### Version 0.4.62.44 – Historischer Entwicklungsstand

- Kleine Panorama-Vorschau hinter die SVG-Pin-Kontur gelegt; Schatten weiterhin dahinter.
- Rahmen der vergrößerten Vorschau auf Desktop und Mobil von 3 auf 2 Pixel reduziert.
- Hover-, Touch- und Doppelhüpfer-Bedienung bleiben unverändert.

#### Version 0.4.62.42 – Historischer Entwicklungsstand

- Kleine Zielpanorama-Vorschau innerhalb der transparenten Kontur der drei SVG-Pins (Map, Label, Kontur).
- Kleines Bild hüpft synchron mit Pin und Schlagschatten; keine Änderungen an Männchen oder blauem Guide.
- Bestehende Tour-Daten, Touchsteuerung, Sichtbarkeitsbereich und Berechtigungen bleiben unverändert.

#### Version 0.4.62.41

- Hilfstexte „Etwas kleiner“ und „Etwas größer“ am Größenregler entfernt; Höhe an Startblickrichtung angeglichen.
- Sprechblasen-Pin steht nicht mehr zur Auswahl. Bereits gespeicherte Touren mit diesem Design werden im Viewer als Map-Pin dargestellt und beim nächsten Speichern auf Map-Pin übernommen.
- Bestehende Tour-Daten, SVG-Farben, Schatten und Animationen bleiben erhalten.

#### Version 0.4.62.34 – Historischer Entwicklungsstand

- Ausschließlich für Map-Pin, Sprechblasen-Pin, Label-Pin und Kontur-Pin.
- Zwei sanfte Aufwärtsbewegungen (13 und 9 px) in 920 ms, nur beim tatsächlichen Passieren der horizontalen Bildmitte.
- Bestehende zentrierte Sichtbarkeit, Zielpanorama-Vorschau und die zweistufige mobile Touch-Bedienung bleiben unverändert.

#### Version 0.4.62.31 – Historischer Entwicklungsstand

- Tour-Hotspots im mittleren horizontalen Bildschirmbereich: 50 % auf Desktop, 65 % auf Mobil-/Touchgeräten.
- Sanfte Ease-in/Ease-out-Überblendung über 8 % der Anzeigebreite an beiden Grenzen; außerhalb des Bereichs sind Marker weder sichtbar noch anklickbar.
- Gilt für Tour-Editor und öffentlichen Viewer, alle sechs Designs und die zugehörigen Zielpanorama-Vorschauen.

#### Version 0.4.62.26

- Two additional tour-wide hotspot designs: map pin and speech bubble, based on the supplied SVG icons.
- Existing target panorama previews stay linked to all hotspot designs; new pin previews appear on hover/focus and touch.
- Hotspot design remains a single setting for the entire tour; per-connection design selection is not introduced.

#### Version 0.4.62.21 – Historischer Entwicklungsstand

- Startpanorama- und Hotspot-Auswahl jeweils direkt unter die zugehörige Vorschau verschoben.
- Statusanzeige verdeutlicht die bereits serverseitig vorhandene dynamische Open-Graph-Regel: ohne Passwort Tourname/Beschreibung/Startpanorama (Modus cover); mit Passwort neutrale Angaben und neutrale Grafik.
- Bestehende gespeicherte Auswahlwerte, öffentliche Sicherheitsprüfungen und Tour-Daten bleiben unverändert.

#### Version 0.4.62.20 – Historischer Entwicklungsstand

- „Darstellung speichern“ von unten in die obere Aktionsleiste neben „Tour löschen“ verschoben. Je Reiter wird nur der passende Speicherbutton angezeigt; Speichervorgang bleibt unverändert.

#### Version 0.4.62.19

- Password-protected tours expose only generic social metadata; image route denies access.
- Social preview choices in Darstellung: cover, neutral, off.
- All social image requests check active share token and original image read permissions.

#### Version 0.4.62.15 – Historischer Entwicklungsstand

- Der Tour-Eigentümer kann für einen aktiven Freigabelink ein Passwort setzen, ändern oder entfernen (10–128 Zeichen).
- Passwörter werden serverseitig mit password_hash gespeichert und nie an die Tour-API ausgeliefert.
- Öffentliche Touransicht zeigt bei geschütztem Link ein Passwortformular, statt Viewer-Skripte zu laden.
- Erfolgreiche Entsperrung gilt nur für die Besuchersitzung und wird nach Passwort-/Tokenwechsel ungültig.

#### Version 0.4.62.13 – Historischer Entwicklungsstand

- Optionales Ablaufdatum für bestehende und neue öffentliche Tourlinks.
- Sichere Token-Erneuerung mit Widerruf des alten Links.
- Passwortschutz und individuell wählbare Tokens folgen in weiteren Versionen.

#### Version 0.4.62.12

- Mehrere ein- und ausgehende Verbindungen erhalten getrennte Anschlusspunkte pro Panorama-Kartenseite.
- Gegenläufige Verbindungen behalten eine stabile Reihenfolge; Hindernisrouting, geglättete Kurven, Löschfunktion und Tour-Daten bleiben unverändert.

#### Version 0.4.62.11

- Die Hover- und Hotspot-Vorschau-CSS-Regeln liegen wieder innerhalb des Stylesheets, statt als Text auf der Seite zu erscheinen.
- Alle anderen Funktionen aus 0.4.62.10 unverändert.

#### Version 0.4.62.10

- Abstandsbewertung für benachbarte Pfeilpfade und zusätzliche Umwegkorridore; weniger Überlagerungen bei langen Verbindungen.
- Bei Hover/Fokus auf einer Panorama-Kachel werden ihre direkten Verbindungen hervorgehoben und andere transparent dargestellt.
- Klassische Hotspot-Vorschau verwendet die identische gestrichelte SVG-Figur des 360°-Viewers statt einer abweichenden Strichfigur.

#### Version 0.4.62.8

- Tour-Verwaltung: dauerhaft auf eine maximale Breite von 1040 px begrenzt, damit die Seitenbreite unabhängig von der Touranzahl stabil bleibt.
- Desktop-Verbindungsgraph: maximal drei Panorama-Karten pro Reihe, auch bei zehn oder mehr Panoramen.
- Die Admin-Zoomwerte und übrigen Funktionen aus 0.4.62.7 bleiben unverändert.

#### Version 0.4.62.5

- Tour-Übersicht: responsive Kartenanordnung je nach Tour-Anzahl (1 breit, 2 nebeneinander, ab 3 erste Karte breit und weitere zweispaltig). Keine Änderungen an Tour-Daten und öffentlichen Freigaben.

#### Version 0.4.61

- Öffentliche 360°-Tour: Mausrad zoomt direkt wie im Datei-Panorama-Viewer.
- Tour-Editor: Mausrad-Scrollen bleibt unverändert, um die Konfigurationsansicht nicht zu blockieren.
- Touch/Gyro/Hotspot-Steuerung unverändert.

#### Version 0.4.60

- Public navigation displays token-scoped cached small previews rather than filename-only controls.
- Editable optional welcome text in the tour design tab, validated and stored with each tour.
- Public landing displays welcome description as plain text.

#### Version 0.4.59 – Historischer Entwicklungsstand

- Öffentliche Links beginnen mit einer Startseite mit großem Startpanorama, Tour-Titel und Startknopf.
- Erst nach bewusstem Start wird der bildschirmfüllende 360°-Viewer geladen.
- Passwort/Ablaufdatum noch nicht Bestandteil dieses Test-Builds.

#### Version 0.4.58.4

- Öffentliches Tour-Panorama bildschirmfüllend auf Desktop und Mobilgeräten mit halbtransparenter Toolbar und Navigation.
- Browser-Vollbild per sichtbarer Schaltfläche (Browser benötigen Benutzerinteraktion).
- Gyro-Seitenlasche und Geräteausrichtung auf unterstützten Mobilgeräten.

#### Version 0.4.58.3 – Historischer Entwicklungsstand

- Selectable blue guide hotspot, with target image preview on hover/focus (visible on touch).
- Includes layout-after-save fix from 0.4.58.2.

#### Version 0.4.55

- Die ausgeblendeten Hotspot-Figuren respektieren wieder die Sichtbarkeitsprüfung in Editor und öffentlicher Tour (CSS display:flex!important wird durch [hidden] überschrieben).
- Gegenläufige Verbindungspfeile erhalten getrennte, gebogene Lanes mit passend versetzten Andockpunkten, ohne unabhängig kreuzende Endpunkt-Sortierung.
- Gespeicherte Tour-Daten, Wechselpunkte und Scrolling bleiben unverändert.

#### Version 0.4.54

- Wechselpunkte nur anzeigen, wenn die vollständige Figur innerhalb des sichtbaren Panoramas liegt; keine am Bildrand klebenden Figuren.
- Die Position der Hotspots wird beim Drehen neu projiziert; Tourdaten bleiben unverändert.
- Verbindungspfeile an geteilten Kachelseiten automatisch auf getrennte Andockpunkte verteilen.

#### Version 0.4.53

- 0.4.51/0.4.52: Kompakter Tour-Editor mit Zielbildleiste und Ladeanimation.
- Neuer anklickbarer SVG-Figuren-Hotspot, der das dynamische Vorschaubild des Ziels trägt (Tour-Editor und öffentlicher Tour-Viewer).
- Einstieg in die Tour-Verwaltung in der linken Seitenleiste unter Persönliche Einstellungen.

#### Version 0.4.52

- Übernimmt den unscharfen Vorschauhintergrund, Spinner und animierten Ladebalken aus dem fertigen Panorama-Viewer.
- Ladeanzeige verschwindet erst nach erfolgreichem Aufbau der 360°-Ansicht; bei Fehlern erscheint die bestehende Statusmeldung.
- Da der Tour-Editor Bilder direkt per Image lädt, wird bewusst kein vorgetäuschter Prozentwert angezeigt.

#### Version 0.4.51

- Panorama scales to viewport height while reserving room for the target-thumbnail strip.
- Target thumbnails are always shown for a tour with two or more panoramas, even before placing a hotspot.
- Compact horizontal thumbnail scrolling and collapsible help text; single scrolling dialog remains the fallback.

#### Version 0.4.50 – Historischer Entwicklungsstand

- „360° Touren“ über die persönliche Nextcloud-Menünavigation (type=settings) statt die obere App-Leiste.
- Verbindungs-Löschbuttons entlang der tatsächlichen halben SVG-Pfadlänge ausrichten.
- X-Symbole in Panorama-Kacheln und Verbindungen einheitlich zentrieren.

#### Version 0.4.49

- Größere Panorama-Karten mit direktem Öffnen über das Vorschaubild (Tastaturbedienung inklusive).
- Entfernen-Schaltfläche oben rechts über dem Thumbnail; sichtbar bei Hover, Tastaturfokus und auf Touchgeräten.
- Kartenränder für Verbindungspfeile angepasst; bisherige Scroll-Lösung beibehalten.

#### Version 0.4.48

- Keep graph delete controls clickable when crossing thumbnail cards using a short hover grace period.
- Raise delete controls above panorama cards and increase hit area to 32 px.
- Preserve the 0.4.47 scrolling behavior unchanged.

#### Version 0.4.47

- Verbindungs-Lösch-X bei Hover auf die geometrische Kurvenmitte gesetzt.
- Panorama-Einstellungsdialog als einziger Scrollcontainer, sticky Titel, erreichbare Zielgalerie.
- Scrollbarkeit des Tour-Hauptbereichs in Nextcloud verbessert.

#### Version 0.4.46 – Historischer Entwicklungsstand

- Pfeilspitzen vergrößert, Linien kontrastreicher und dicker.
- Verbindungs-Löschknöpfe versetzt; am Desktop beim Zeigen auf die zugehörige Linie, mobil sichtbar.
- Überschrift, Untertitel und Erfolgs-/Fehlermeldungen in einem themeabhängigen Content-Container.

#### Version 0.4.44 – Historischer Entwicklungsstand

- Panorama-Karten mit echten Vorschaubildern, Dateinamen, Öffnen und Entfernen.
- Gebogene Richtungspfeile und direktes Löschen einzelner Verbindungen.
- Originaldateien werden beim Entfernen aus einer Tour nicht gelöscht.

#### Version 0.4.43

- Tour-Hotspot-Editor: Zielpanorama über anklickbare Vorschaubilder auswählen statt nur über Dropdown.
- Sichtbare Zielbildgalerie nach Setzen eines Wechselpunktes; vorhandene Verbindungen und Speicherung bleiben unverändert.
- Modal-Layout mit kompakterer 360°-Fläche, scrollbarem Einstellungsbereich und eigener scrollbarerer Zielbildgalerie.

#### Version 0.4.42

- Tour-Editor und Panoramaansicht deutlich vergrößert (nahezu bildschirmfüllender Dialog).
- Fester Dialogkopf und unabhängig scrollbarerer Einstellungsbereich, einschließlich Mausrad-Weiterleitung vom Panorama zum Dialog; Strg + Mausrad bleibt Zoom.
- Tour-Verbindungslinien als gerichtete Bézier-Kurven mit Pfeilspitzen; Hin- und Rückwege sind getrennt sichtbar.

#### Version 0.4.41 – Historischer Entwicklungsstand

- Öffentliche, zufällig erzeugte Tour-Links mit explizitem Aktivieren und Widerrufen.
- Gäste sehen ausschließlich Bilder und Navigation der freigegebenen Tour; Bild-Endpunkte prüfen Token, Tour-Zugehörigkeit und aktuelle Lesbarkeit.
- Vorhandene Touren, Wasserzeichenverwaltung und normale Einzel-Panoramaansicht bleiben unverändert.

#### Version 0.4.40

- Verbindungssteuerung aus dem Panorama-Scrollbereich herausgelöst: eigener sichtbarer Fußbereich unter dem Panorama.
- Verbindungsfußbereich und Vorschaubereich separat scrollbar.
- Öffentliche Tour-Links noch nicht freigeschaltet; Datei- und Berechtigungsprüfung wird dafür separat umgesetzt.

#### Version 0.4.39 – Historischer Entwicklungsstand

- Editieren von Navigationspunkten direkt im 360°-Panorama (Yaw/Pitch).
- Anklickbare Wechselpunkte öffnen verlinkte Panoramen im Tour-Editor.
- JPEG-Streaming über eine ausschließlich angemeldeten Benutzern zugängliche Route; Nextcloud-Dateiberechtigungen werden geprüft.

#### Version 0.4.38 – Historischer Entwicklungsstand

- Dateiauswahl erhält eine eigene scrollbare Fläche mit feststehender Auswahlleiste.
- Pano-Vorschaubilder im Editor werden sofort geladen (nicht lazy).
- Dateiauswahl zeigt je Panorama einen eigenen Vorschau-Button.

#### Version 0.4.37 – Historischer Entwicklungsstand

- Neue Kachelansicht für Ordner und JPEG-Panoramen mit Nextcloud-Vorschaubildern.
- Mehrfachauswahl über Checkboxen; gesammeltes Hinzufügen auch aus mehreren Ordnern.
- Bereits hinzugefügte Panoramen haben eine anklickbare Vorschau und eine Schaltfläche „Vorschau öffnen“.

#### Version 0.4.36 – Historischer Entwicklungsstand

- „Panorama hinzufügen“ zeigt die Dateiauswahl sichtbar an und scrollt sie in den Blickbereich.
- Explizites Ein-/Ausblenden der Abschnitte auch bei abweichenden Nextcloud-Themes; Lade- und Fehlerhinweise im Dialog bleiben sichtbar.
- Tourverwaltung und Panorama-Betrachter ansonsten unverändert.

#### Version 0.4.35

- Panorama-Dateiauswahl öffnet sofort mit Ladezustand und verständlicher Fehlermeldung.
- Ordnerauswahl nutzt geprüfte Nextcloud-Ordner-IDs, analog zur Wasserzeichenverwaltung.
- Bestehender Panorama-Viewer, Wasserzeichen, Tour-Erstellen und Tour-Löschen unverändert.

#### Version 0.4.34 – Historischer Entwicklungsstand

- Eigene Nextcloud-App-Navigation „360° Touren“ für alle angemeldeten Benutzer.
- Sicherheitsprüfung beim Speichern jedes Bildes gegen die Dateiberechtigungen des aktuellen Benutzers.
- Bestehender Panorama-Betrachter, globale Wasserzeichen-Adminverwaltung und Freigaben bleiben unverändert.

#### Version 0.4.33 – Historischer Entwicklungsstand

- Schnellere Panorama-Erkennung: Nextcloud-Bildwechsel werden zusätzlich unmittelbar über DOM-Änderungen erkannt, ohne auf den nächsten 450-ms-Prüflauf warten zu müssen.
- Vorhandene periodische Erkennung bleibt als Fallback aktiv; Mehrfachprüfungen werden pro Animationsframe zusammengefasst.
- Vollständiger Funktionsstand der 0.4.32: mobile Öffnungsgrafik, Gyroskop, Zoom, Wasserzeichen, Ordnerzuweisungen, Galerie, Ladeanimation, öffentliche Freigaben und Einstellungen.

#### Version 0.4.32 – Historischer Entwicklungsstand

- Auf Smartphones werden die Steuerungshinweise in der ungeöffneten Panorama-Vorschau nicht mehr angezeigt.
- Die 360°-Öffnungsgrafik ist mobil etwa 15 % größer (145 statt 126 Pixel maximale mobile Basisbreite; relative Breite entsprechend angepasst).
- Desktop-Grafik und Bedienhinweise, Nextcloud-Navigationspfeile links/rechts, Gyroskop, Zoom, Wasserzeichen, Sicherheitsprüfungen und öffentliche Freigaben bleiben unverändert.

#### Version 0.4.31 – Historischer Entwicklungsstand

- Mobile Panorama-Vorschau: Das 360°-Öffnungssymbol sitzt nun ungefähr in der Bildmitte (8 Pixel darüber); die Steuerungshinweise stehen unmittelbar darunter.
- Position wird nach dem Laden der Öffnungsgrafik erneut anhand ihrer tatsächlichen Höhe berechnet.
- Seitliche Nextcloud-Bildnavigation, Desktop-Positionierung, Gyroskop, Zoom, Wasserzeichen und Zugriffsprüfung bleiben unverändert.

#### Version 0.4.30 – Historischer Entwicklungsstand

- Mobile Panorama-Vorschau: 360°-Grafik, Zwischenraum und Steuerungshinweise sind nun eine gemeinsame semantische Öffnen-Schaltfläche mit einheitlicher Touch-Fläche.
- Zusätzlich werden Touch-Bestätigungen im Capture-Abschnitt abgefangen, bevor der Nextcloud Viewer sie als eigene Bildgeste konsumieren kann; Wischbewegungen bleiben unbeeinflusst.
- Der Öffnungsbereich bleibt mittig und schmal. Die seitlichen Nextcloud-Pfeile zum vorherigen/nächsten Bild bleiben frei.

#### Version 0.4.29 – Historischer Entwicklungsstand

- Mobile Öffnungsfläche: 360°-Symbol und Steuerungshinweise sind eigenständige, anklickbare Elemente; ein schmaler mittiger Bereich zwischen ihnen öffnet das Panorama ebenfalls.
- Die linke und rechte Nextcloud-Bildnavigation bleibt vollständig außerhalb der vergrößerten Touch-Ziele. Es wird weder das gesamte Vorschaubild noch ein breiter unsichtbarer Klickbereich überlagert.
- Desktop-Bedienung, mobiler Start-Blickwinkel 75°, Gyroskop, Wasserzeichen, Freigaben und bestehende Nextcloud-Navigation.

#### Version 0.4.28 – Historischer Entwicklungsstand

- Auf kleinen Smartphones mit Touch-Bedienung öffnet ein Tipp auf das 360°-Symbol, die Steuerungshinweise oder den dazwischenliegenden Bereich das Panorama. Größe und Darstellung von Symbol und Hinweis bleiben unverändert; Desktop bleibt unverändert.
- Mobiler Standard-Start-Blickwinkel von 90° auf 75° geändert. Bereits gespeicherte individuelle Zoomwerte bleiben bestehen; die Funktion „Standardwerte wiederherstellen“ setzt künftig 75°.
- Die beiden Wasserzeichen-Punkte in der App-Store-Beschreibung zu einer zusammenhängenden Funktion zusammengefasst.

#### Version 0.4.27

- Admin-Bereich thematisch geordnet: Wasserzeichen-Einstellungen, Galerie, Upload und Ordnerhilfe bilden einen gemeinsamen Abschnitt; Zoom und Blickwinkel stehen anschließend separat.
- Klar erkennbare Überschriften für die beiden Einstellungsgruppen.
- CHANGELOG.md für den Nextcloud App Store in einem einheitlichen, kompatiblen Versionsformat gepflegt (## Versionsnummer).

#### Version 0.4.26 – Historischer Entwicklungsstand

- Gyroskop-Menü: Text und Ein/Aus-Schaltfläche bleiben zueinander zentriert und sind innerhalb der Lasche gemeinsam etwas nach links versetzt.
- Eingeklappte Lasche ragt geringfügig weiter hervor: 14 statt 10 Pixel.
- Zweimalige Hinweisanimation verwendet weiterhin einen zusätzlichen Ausfahrweg von 20 Pixeln.

#### Version 0.4.25 – Historischer Entwicklungsstand

- Gyroskop-Lasche: rechte Rahmenlinie entfernt; obere, untere und linke Rahmenlinie bleiben erhalten.
- Schmalerer sichtbarer Griff im eingeklappten Zustand und insgesamt kompaktere Ausfahrweite.
- Anzeigepunkt nach dem Laden, zweimalige Hinweisbewegung, Sensorachsen, Sicherheit und Wasserzeichen unverändert.

#### Version 0.4.24

- Fehler bei der einteiligen Gyroskop-Lasche behoben: Im eingeklappten Zustand bleibt nun der anklickbare Griff sichtbar statt des ausgeblendeten Menüs.
- Bestehende Gyroskop-Bewegung, Ladezeitpunkt, Hinweisanimation und alle übrigen Funktionen unverändert.

#### Version 0.4.23

- Gyroskop-Menü und seitlicher Griff zu einem einzigen verschiebbaren, gemeinsam umrandeten Bedienelement zusammengeführt.
- Die schmale Lasche erscheint erst nach Abschluss der Panorama-Ladeanzeige und dem anschließenden Blur-Übergang.
- Zweimalige Hinweisanimation nach dem Laden beibehalten; bei reduzierten Bewegungen deaktiviert.

#### Version 0.4.22

- Gyroskop-Lasche: Beim Öffnen fährt der Griff nach links, das Bedienfeld erscheint rechts daneben; nach Auswahl wird automatisch geschlossen.
- Griff schmaler und dezenter: Hintergrundtransparenz und Randfarbe an „360° schließen“ angeglichen; Symbol entfernt.
- Gyroskop-Achsen, Zoomverhalten, Wasserzeichen und Sicherheitslogik unverändert.

#### Version 0.4.21 – Historischer Entwicklungsstand

- Gyroskop: Horizontalrichtung (links/rechts) korrigiert; vertikale Bewegung unverändert.
- Gyroskop-Menü klappt nach Ein-/Ausschalten automatisch wieder ein.
- Bereits gespeicherte individuelle Zoomwerte bleiben erhalten; „Standardwerte wiederherstellen“ übernimmt die neuen Werte.

#### Version 0.4.20 – Historischer Entwicklungsstand

- Stärkeres Ease-in/Ease-out für Tastatur-Zoom (0,90 s Beschleunigung / 0,70 s Abbremsen).
- Gyroskop über geräteorientierte Kameraprojektion statt rohen Euler-Winkeln berechnet, Achsen korrigiert, Sprungfilter und Kalibrierung bei Drehung.
- Bestehende Wasserzeichen-Verwaltung und öffentliche Freigabeprüfung aus 0.4.19 unverändert.

#### Version 0.4.19 – Historischer Entwicklungsstand

- Sanftes Beschleunigen und Abbremsen beim Tastatur-Zoom (Strg + Pfeil oben/unten), ohne Änderung der direkten Touch-Zoomgeste.
- Neuer, separater Zoom-Einstellungsbereich: Zoom-in, Startwinkel und Zoom-out pro Desktop und Smartphone.
- Optionale Gyroskop-Steuerung im mobilen Panorama-Viewer, standardmäßig deaktiviert, bei Bedarf mit Sensorfreigabe.

#### Version 0.4.18

- Added share type and read permission checks for folder-specific watermark resolution.
- Added frontend session authentication checks for password-protected public links.
- Uses Nextcloud's share manager for share validity checks.

#### Version 0.4.17

- App-Beschreibung in den App-Details sprachlich überarbeitet und kompakt auf die Kernfunktionen konzentriert.
- Hinweis zur Ordnerauswahl an die Sicherheitsänderung aus 0.4.16 angepasst: keine Benutzerwahl mehr.

#### Version 0.4.16 – Sicherheitskorrektur

- Kritische Einschränkung: Der Ordnerdialog kann nur noch den Dateien-Bereich des angemeldeten Administrator-Kontos einschließlich berechtigt zugänglicher Freigaben auflisten.
- Keine Benutzerkonto-Suche und kein Durchsuchen fremder Benutzerverzeichnisse mehr.
- Alte Ordnerregeln werden beibehalten, aber fremde, nicht erreichbare Ordner nicht mehr in der Verwaltung angezeigt.
- Serverseitige Rechteprüfung auch bei direkten Browser-, Zuordnungs- und Löschanfragen.

#### Version 0.4.15

- Ordnerzuweisungen jetzt über einen klickbaren Nextcloud-Ordnerbrowser statt manuell eingegebener Pfade.
- Ordnerbesitzer per Auswahlliste, Ordnernavigation mit Zurück und direkter Übernahme.
- Speicherung weiterhin über bestehende Ordner-ID-Regeln; Unterordner-Vererbung, Galeriefunktionen und öffentliche Freigaben bleiben erhalten.

#### Version 0.4.14

- Ordnerbezogene Wasserzeichen: Vererbung an Unterordner; spezifischste Regel gewinnt, sonst Standard-Wasserzeichen.
- Verwaltung direkt in den Galerie-Kacheln, mit eingeklappter Hilfe am unteren Seitenrand.
- Mitgeliefertes Wasserzeichen durch neues 360°-Drohnenmotiv ersetzt.

#### Version 0.4.13

- Maximalen Zoom-out auf Touch-Geräten deutlich von 128° auf 110° begrenzt; mobiler Start-Blickwinkel bleibt 90°, Desktop unverändert.
- Echten JPEG-Downloadfortschritt integriert: Prozentangabe, übertragene MB, Fortschrittsbalken und Aufbau der verschwommenen Bildvorschau von oben nach unten während des Dateitransfers.
- Abbruch laufender JPEG-Downloads beim Schließen, Freigaben und Wasserzeichenverwaltung erhalten.

#### Version 0.4.12

- Auf Smartphone/Touch-Geräten maximalen Zoom-out leicht reduziert (Blickwinkel 128° statt 135°).
- Mobiler Startblickwinkel von 86° auf 90° erweitert (etwas weiter herausgezoomt).
- Desktop-Zoom, Panorama-Steuerung, Wasserzeichen-Verwaltung und öffentliche Freigaben unverändert.

#### Version 0.4.11

- Einheitliche Breite (bis 840 px) für alle eingerahmten Abschnitte der Wasserzeichen-Verwaltung.
- Positionierung, Panorama-/Bildschirmposition, Größe, Ein/Aus, Speichern, Galerie und PNG-Upload übersichtlich in eigene Rahmen gegliedert.

#### Version 0.4.10

- Doppelte Schaltfläche „Kein Wasserzeichen auswählen“ unterhalb der Galerie entfernt; die Galerie-Kachel bleibt erhalten.
- Positionierung als zwei direkt auswählbare Radiokarten statt Dropdown, mit Erklärungen zu Bildschirm- und Panoramapositionierung.
- Bestehende gespeicherte Einstellungen, Galerie-API und Panorama-Steuerung unverändert.

#### Version 0.4.9

- Verwaltungsregler wieder vollständig horizontal; Desktop- und Smartphone-Bereiche klar getrennt.
- Größenregler direkt unter der zugehörigen Bezeichnung und dem aktuellen Wert platziert.
- Auswählen prüft nun die vom Server bestätigte aktive Grafik und meldet Fehler sichtbar.

#### Version 0.4.8

- Galerie und Vorschau: GET-Abfragen von der CSRF-Pflicht ausgenommen, weiterhin nur mit Administratorrechten; Schreibaktionen bleiben CSRF-geschützt.
- Neues Standardverhalten: keine Wasserzeichengrafik ausgewählt, vorhandene Grafikdateien werden beibehalten.
- Einstelloption „Kein Wasserzeichen“ in der Galerie und Zurücksetzen-Schaltfläche.

#### Version 0.4.7

- Erweiterte Wasserzeichenverwaltung unter Einstellungen → Verwaltung → 360° Panorama.
- Ein-/Aus-Schalter für Wasserzeichen in allen 360°-Ansichten.
- Umschalten zwischen fester Bildschirmposition und fester Position innerhalb des Panoramas.
- Konfigurierbare Position: horizontale/höhenbezogene Winkel für Panorama (getrennte Höhen für Desktop und Smartphone), Bildschirmposition in Prozent.
- Konfigurierbare Wasserzeichenbreite getrennt für Desktop und Mobilgerät.

#### Version 0.4.6

- Wasserzeichen in der 360°-Welt auf Desktop leicht, auf Smartphones deutlich höher positioniert.
- Eigener Nextcloud-Verwaltungsbereich „360° Panorama“ zum Hochladen einer PNG-Datei (bis 2 MB), zur Vorschau und zum Zurücksetzen auf die NapoHD-Standardgrafik.
- Hochgeladene Grafiken werden im privaten AppData-Speicher abgelegt und bleiben bei App-Updates erhalten.

#### Version 0.4.5

- Automatisches PNG-Wasserzeichen in jeder 360°-Ansicht ergänzt.
- Wasserzeichen ist fest im Panorama verankert und erscheint im oberen Bildbereich (Himmel).
- Verwendet die mitgelieferte Grafik `img/watermark-napohd.png`.

#### Version 0.4.4

- Direkte mobile Ein-Finger-Steuerung: Das Panorama folgt ohne zeitliche Nachführung unmittelbar der Fingerbewegung.
- Mobilen Zwei-Finger-Zoom ebenfalls direkter an die Geste gekoppelt.
- Desktop-Startblickwinkel leicht von 110° auf 114° erweitert, sodass beim Öffnen etwas mehr Umgebung sichtbar ist.

#### Version 0.4.3

- Touch-Wischsteuerung direkter abgestimmt: geringere Verzögerung, höhere Wischempfindlichkeit.
- 360°-Öffnen-Grafik auf kleinen Touch-Geräten weiter verkleinert.
- Zweizeilige Steuerungshinweise auf kleinen Touch-Geräten kompakter gestaltet.

#### Version 0.4.2

- Zoom-Schaltflächen in der mobilen 360°-Ansicht wieder entfernt; Zwei-Finger-Zoom bleibt.
- Mobile Wischsteuerung mit gedämpfter Nachführung und geringerer Empfindlichkeit verbessert.
- Engerer Standardblickwinkel beim Öffnen auf Touch-Geräten; PC-Startzoom unverändert.

#### Version 0.4.1

- Größerer sichtbarer Bildbereich beim Öffnen und Herauszoomen (bis 135°).
- Zwei-Finger-Zoom auf Touch-Geräten sowie zusätzliche Zoom-Tasten.
- Ladebild mit Weichzeichnung und animiertem Kreis bis zur ersten gerenderten Panoramaansicht.

#### Version 0.4.0

- Integrierter 360°-WebGL-Betrachter ohne Abhängigkeit von `files_photospheres`.
- Eigene Kugelprojektion für equirektanguläre JPEG-Panoramen mit Maus, Zoom und sanfter Pfeiltastensteuerung.
- XMP-Fallback aus JPEG-Headern bei angemeldeten Benutzern ohne die vorherige WebDAV-Viewer-Erweiterung.

#### Version 0.3.20

- Einbindung der Erweiterung auf öffentlichen Datei- und Ordnerfreigabeseiten ergänzt.
- Erkennung von öffentlichen JPEG-Dateiquellen über den vorhandenen Freigabezugriff ergänzt.
- App-Beschreibung auf die dauerhaften Funktionen konzentriert; Versionshinweise in diese separate `CHANGELOG.md` ausgelagert.

#### Version 0.3.19

- Unterstützung des normalen Bildbetrachters in der Nextcloud Dateien-App; 360°-Ansicht wird auf Wunsch gestartet.
- Sanftes Beschleunigen und Abbremsen mit den Pfeiltasten verstärkt.

#### Version 0.3.18

- Sanftes Beschleunigen, Abbremsen und weiche Richtungswechsel bei Pfeiltastensteuerung.

#### Version 0.3.17

- Weiße Umrandung und dezenter Schlagschatten für die gesamte Steuerungshilfe.

#### Version 0.3.16

- Pfeiltastensymbole hervorgehoben und Druckeffekt für Schließen-Button ergänzt.

#### Version 0.3.15

- Sanfter Hover- und Druckeffekt für die Öffnen-Grafik.

#### Version 0.3.14

- Öffnen-Grafik verkleinert und Steuerungshinweise auf zwei Zeilen verteilt.

#### Version 0.3.13

- Eigenes grafisches 360°-Öffnen-Motiv und Steuerungshilfe.

#### Version 0.3.12

- Unterstützung öffentlicher Nextcloud Fotos-Alben mit XMP-Erkennung aus freigegebenen JPEG-Dateien.

