# Photo Sphere – 360° Panorama

**Version 0.4.79** · Entwickler: **Stefan Sührer** · Nextcloud 34–35

Photo Sphere erweitert die Nextcloud **Fotos-App** und **Dateien-App** um eine interaktive 360°-Panoramaansicht. Geeignete Panoramabilder werden automatisch erkannt, **aber nicht automatisch geöffnet**. Die gewohnte Navigation und die normale Bildanzeige bleiben erhalten. Die 360°-Ansicht startet erst nach einer bewussten Benutzeraktion.

## Funktionen

- Optionaler Little-Planet-Anflug beim Öffnen einer virtuellen Tour mit einstellbarer Flugdauer und Drehung

- 360°-Darstellung per WebGL, Maus- und Tastatursteuerung sowie Touch-Gesten
- Vergrößerter Öffnungsbereich auf kleinen Touch-Geräten: 360°-Symbol, Steuerungshinweise und Zwischenraum bilden eine gemeinsame Touch-Schaltfläche
- Optionale Gyroskop-Steuerung auf unterstützten Smartphones
- Einstellbare Zoomgrenzen und Start-Blickwinkel, separat für Desktop und Mobilgeräte (mobiler Standard-Startwinkel: 75°)
- Sanft beschleunigender und abbremsender Tastatur-Zoom
- Ladeanimation mit tatsächlichem Downloadfortschritt und sanftem Bildübergang
- Zentrale Wasserzeichen-Verwaltung (PNG, Position und Größe)
- Wasserzeichen pro Ordner mit Vererbung an Unterordner
- Öffentliche Fotos-Alben und Dateifreigaben, einschließlich geschützter Freigaben
- Automatische Panoramadrehung in Fotos und Dateien
- Mobiler Vollbildmodus
- Keine Veränderung der ursprünglichen JPEG-Dateien

## Verwaltung

Unter **Einstellungen → Verwaltung → 360° Panorama** lassen sich die Wasserzeichen und der Zoom konfigurieren. Die Bereiche sind thematisch getrennt.

Unter **Gespeicherte Wasserzeichen → Ordnerzuweisungen** lassen sich Ordner über einen Auswahldialog zuordnen. Der Dialog zeigt nur Ordner, die das aktuell angemeldete Konto in seinem Dateien-Bereich erreichen kann; andere Benutzerkonten lassen sich nicht frei durchsuchen. Unterordner erben die zugewiesene Grafik. Die am nächsten liegende spezifische Ordnerregel hat Vorrang; sonst gilt das Standard-Wasserzeichen.

Öffentliche Freigaben werden beim Auflösen ordnerspezifischer Wasserzeichen serverseitig geprüft. Bei nicht eindeutig bestimmbarer Zuordnung kommt die globale Standardauswahl zum Einsatz.


## 360°-Touren und Hotspots

Angemeldete Benutzer können eigene Touren aus ihren berechtigten Panorama-Dateien zusammenstellen, Bilder mit Hotspots verknüpfen und Touren verwalten. Öffentliche Tourfreigaben besitzen eigenständige Links und können je nach Freigabe mit Passwort, Ablaufdatum und Aktivierungsstatus verwaltet werden. Die bestehende Tourenübersicht kann optional über einen zusätzlichen Eintrag im Nextcloud-App-Menü geöffnet werden.

## Automatische Wiedergabe von 360°-Touren

Im Tour-Editor lässt sich unter **Wiedergabe** für jede Tour ein eigener automatischer Rundgang konfigurieren. Bei deaktivierter automatischer Tour erklärt eine interaktive Vorschau die Bedienelemente.

### Start und Reihenfolge

- **Beim Öffnen starten** beginnt die Wiedergabe beim Aufruf der Tour.
- **Reihenfolge der Übersicht** verwendet die vorhandene Panorama-Reihenfolge.
- **Individuelle Route** ermöglicht eine eigene Sortierung und das Überspringen ausgewählter Panoramen. Die Panorama-Übersicht bleibt unverändert.
- **Verknüpfungen folgen** berechnet den Rundgang anhand der vorhandenen Verbindungen. Bei gleich kurzen Wegen können bevorzugte Ausgänge festgelegt werden.
- **Tour wiederholen** startet nach dem letzten Panorama einen weiteren Durchlauf.

Bereits besuchte Panoramen können als verkürzte Durchgangsstationen dienen, wenn sie für den Weg zum nächsten Ziel benötigt werden.

### Bedingungen für den Panoramawechsel

| Einstellung | Verhalten |
|---|---|
| Anzeigedauer | Wechsel nach der festgelegten Zeit |
| Drehwinkel | Wechsel nach der festgelegten Drehung |
| Highlights | Wechsel nach Abschluss der berücksichtigten Highlights |
| Drehwinkel und Highlights | Beide Bedingungen müssen erfüllt sein |

Je nach Einstellung werden die Lesezeiten von Highlight-Beschreibungen abgewartet. Unsichtbare Highlights mit aktivierter Kamerasteuerung können optional einbezogen werden. Vollständig deaktivierte Highlights bleiben unberücksichtigt.

### Wiedergabesteuerung

Die transparente Steuerungsleiste befindet sich am unteren Bildschirmrand.

| Anzeige | Funktion |
|---|---|
| Vorheriges Panorama | Zur vorherigen Station wechseln |
| Wiedergabe und Pause | Automatischen Rundgang starten, anhalten oder fortsetzen |
| Nächstes Panorama | Zur nächsten Station wechseln |
| Panorama-Position | Aktuelle Position innerhalb der Route |
| Türkiser Ring | Anzahl der noch ausstehenden Highlights |
| Blauer Ring | Verbleibende Sekunden bis zum Panoramawechsel |

Bei manueller Bedienung kann die automatische Wiedergabe pausieren und nach einer einstellbaren Wartezeit fortgesetzt werden. Eine Wartezeit von null Sekunden erfordert die manuelle Fortsetzung.

### Panorama-Übergänge

Die automatische Wiedergabe berücksichtigt die im Bereich **Darstellung** gewählten Übergänge. Auf unterstützten Geräten können Überblenden, Bewegung und Kreisblende mit fortlaufender Panoramadrehung dargestellt werden.

Das nächste Panorama wird nach Möglichkeit vorab geladen. Eine schrittweise Texturübertragung reduziert längere Unterbrechungen der Darstellung. Bei eingeschränkten Grafikressourcen steht der bisherige Übergangsmechanismus als Rückfalllösung zur Verfügung.

## Dynamische Autorotation und Kinomodus

Öffentliche 360°-Touren bieten drei Autorotationsmodi:

- Horizontale Drehung mit Ausrichtung zur Bildmitte
- Drehung mit freier Blickhöhe
- Dynamischer Kameraschwenk mit optionalem automatischem Zoom

Besucher können die Kamerafahrt direkt im Viewer anpassen.
Auf Desktop-Geräten öffnet ein Rechtsklick auf das
Autorotations-Symbol die Einstellungen. Auf Mobilgeräten
werden sie durch längeres Antippen geöffnet.

Die Standard-Drehgeschwindigkeit beträgt 2,0° pro Sekunde
auf Desktop-Geräten und 3,3° pro Sekunde auf Mobilgeräten.

Individuelle Einstellungen gelten für die aktuell geöffnete
Tour und verändern keine dauerhaft gespeicherten Tour-Daten.

Die mobile Werkzeugleiste und das Autorotations-Menü
werden bei Inaktivität automatisch ausgeblendet.
Im Vollbildmodus wird auch der unbenutzte Mauszeiger
automatisch ausgeblendet.

## TV-Verbindungsassistent

Der integrierte Assistent unterstützt Besucher bei der
Nutzung der Bildschirmübertragungsfunktionen ihres Geräts.
Ein kompatibles Endgerät und ein geeigneter Empfänger
sind erforderlich.

Photo Sphere implementiert dabei keinen eigenen
Chromecast-, Miracast- oder Streaming-Dienst.

## Startseiten und globale Einstellungen

Mehrere virtuelle 360°-Touren lassen sich auf individuell
gestalteten öffentlichen Startseiten präsentieren.

Responsive Kacheln, Designvorlagen und eine Live-Vorschau
unterstützen die Gestaltung. Eingebundene Touren können
direkt aus dem Startseiten-Editor bearbeitet oder als
Vorschau geöffnet werden.

Über das Zahnrad in der Touren- und Startseitenübersicht
stehen die globalen Einstellungen zur Verfügung:

- Erscheinungsbild: Hell, Dunkel oder Automatisch
- Kachelansicht: Adaptiv oder Kompakt
- Sortierung beider Übersichten
- WhatsApp- und Social-Media-Linkvorschau

Das Erscheinungsbild wird automatisch benutzerspezifisch
gespeichert. Andere Nextcloud-Apps und öffentliche
Freigabeansichten werden dadurch nicht umgestellt.

## Highlights in Touren

Unter **Darstellung → Entfernungsabhängige Highlight-Größe** kannst du die Größe an acht festen Blickwinkeln zwischen 30 und 200 Prozent einstellen. Zwischen den Werten wird stufenlos interpoliert. Die globale Größe wirkt zusätzlich. Auf Mobilgeräten kannst du im Tab **Highlights** zwischen den Panoramen wischen oder die Übersicht öffnen.

## Adaptives Laden von 360°-Touren

Der Viewer lädt das erste Panorama der Wiedergaberoute schon auf der Einstiegsseite der Tour vor. Das Titelbild kann dabei ein anderes Panorama zeigen. Bei langsamer Verbindung kann die Tour mit einer kleinen Vorschau beginnen und die höhere Auflösung später weich einblenden.

Der Viewer kann auf Mobilgeräten eine und auf geeigneten Desktopgeräten bis zu zwei kleine Vorschauen vorausladen. Das kann zusätzliche Anfragen und Datenverkehr verursachen. Bei erkanntem Datensparmodus entfallen diese zusätzlichen Vorschauen.

Unter **Verwaltung → Photo Sphere → Panorama-Ladeoptimierung** können Administratoren das adaptive Laden für alle Touren ein- oder ausschalten. Die Option ist standardmäßig eingeschaltet. Nach dem Speichern die Tour neu öffnen. Normales Vorladen und serverseitige Cache-Erstellung bleiben unabhängig davon.

## Tour-Cache und Hintergrundjobs

Die optionale Optimierung erzeugt über Nextcloud-Hintergrundjobs getrennte Desktop-/Mobil-JPEGs im privaten AppData-Verzeichnis. Sie benötigt PHP Imagick und einen funktionierenden Hintergrundjob-Runner. Die Administrationsoberfläche zeigt Cache-Größe, Tourreferenzen und Bereinigungskandidaten, ohne fremde Datei- oder Tournamen offenzulegen. Ungenutzte App-eigene Ableitungen werden frühestens nach einer siebentägigen Schutzfrist bereinigt. Originaldateien bleiben unverändert. Die automatische Cache-Bereinigung verwendet eine siebentägige Schutzfrist, prüft Tourreferenzen vor dem Löschen erneut und wurde in der bisherigen Entwicklungsumgebung praktisch getestet.

## Kompatibilitätsnachweis (Stand 21.11.2026)

- Nextcloud 35.0.3, ARM64, PostgreSQL, PHP 8.5: produktive Benutzung mit Viewer, Touren und Cache bestätigt.
- Nextcloud 35.0.3, ARM64, MariaDB 11.4, PHP 8.5: Installation, Tourdaten, Bildoptimierung, Cron und Cache-Statistik bestätigt.
- Nicht gesondert nachgewiesen sind Tests auf x86-64 und sämtlichen unterstützten PHP-Versionen. Andere Nextcloud-Hauptversionen als 35 werden nicht deklariert.

## Installation und Updates

Für den regulären Einsatz nach Veröffentlichung die **offiziell signierte App-Store-Version** bevorzugen. Ein manuell installiertes Test-ZIP kann eine Nextcloud-Integritätswarnung verursachen. Vor jedem Update die bestehende App sichern. Die Wasserzeichen-Galerie und Einstellungen werden im Nextcloud-AppData-/Konfigurationsspeicher verwaltet und sollen beim App-Update erhalten bleiben.

Die Kompatibilitätsdeklaration in `appinfo/info.xml` lautet Nextcloud 35. Vor einer Veröffentlichung die jeweilige Nextcloud-Version sowie eingeloggte und öffentliche Freigaben praktisch testen.

## Versionshistorie

Die vollständige Liste aller Änderungen steht in [`CHANGELOG.md`](CHANGELOG.md). Für den Nextcloud App Store muss diese Datei im **Root des veröffentlichten App-Archivs** vorhanden sein.

## Sicherheit und Lizenz

- Administrations- und Schreibzugriffe sind auf berechtigte Konten beschränkt.
- Die Ordnerauswahl prüft Berechtigungen serverseitig; reine UI-Einschränkungen sind kein Ersatz dafür.
- Ein eingeblendetes Wasserzeichen schützt **nicht** vor dem Herunterladen der unveränderten Originaldatei.
- Lizenz: **AGPL-3.0-or-later**.
- Projekt: https://github.com/napoweb/photosphere_photos_integration

### Automatic resolution for public 360° tours (0.4.62.79)
The public tour viewer chooses 4096×2048 for touch/constrained devices and 8192×4096 for suitable desktops after checking WebGL texture limits and available device/connection hints. Consecutive slow GPU uploads or a failed large texture trigger a fallback to the smaller profile. Nextcloud may still return an older smaller cached maximum preview: these are not removed automatically. Public routes retain token/password checks and `Cache-Control: private, no-store`. Use `?ppi_preload_debug=1` for browser-local diagnostics.

### App-specific panorama image cache (0.4.62.80, experimental)
When the server has the PHP Imagick extension, panorama derivatives are prepared in the app's own private appdata directory through Nextcloud queued background jobs, after tour save or an authorized tour visit. This does not change Nextcloud's global preview limits or delete global previews. The app serves them only through existing authorized tour routes; when not yet ready or unsupported, the previous Nextcloud preview/original path remains functional. Existing tours are progressively prepared when listed by their owner or visited via an authorized public link. Background jobs require Nextcloud's configured job runner to execute.

### Background resource safeguards (0.4.62.81 Beta)
The administrator can pause/resume automatic panorama derivative processing under Photo Sphere settings. Existing derivatives are never deleted by pausing. On single-host installations a nonblocking process lock avoids two large concurrent image decoding jobs; an overlapping job is skipped and eligible for re-queue on a later authorized visit. Where supported, the worker limits ImageMagick to one processing thread. No changes are made to global Nextcloud preview settings or Cron. Admin setting does not abort an already running decode. Automatic orphan cleanup and multi-node/distributed lock coordination remain future work.

## Panorama-Cache: Bereinigung (Beta 0.4.62.84)

Bei einer Tour-Nutzung wird pro Benutzer hoechstens einmal innerhalb von 24 Stunden ein kleiner Aufraeumjob eingeplant. Er prueft jeweils hoechstens 20 unterschiedliche Bilder aus gespeicherten Touren und entfernt maximal 40 eindeutig veraltete Vorschaudateien. Alte Versionen werden nur geloescht, wenn die aktuelle Originaldatei fuer den Tour-Besitzer lesbar ist **und** sowohl die aktuelle Desktop- als auch die aktuelle Mobil-Vorschau existiert. Die aktuellen Vorschaudateien bleiben erhalten. Eine zweite Aufraeumpruefung findet bei einer spaeteren Bildvorbereitung statt, auch wenn deren aktuelle Cache-Version bereits vorhanden ist. Die Originalbilder sowie globale Nextcloud-Vorschauen bleiben unveraendert.

Der Bereinigungsjob erstellt **keine** neuen Bilddateien und ist an die vorhandene Aktivierung der Panorama-Optimierung gekoppelt.

### Ungenutzte Tour-Panoramen (Beta 0.4.62.85)
Ein separater Nextcloud-TimedJob prüft täglich den eigenen Panorama-Cache und die gespeicherten Tourreferenzen sämtlicher Benutzer über die datenbankunabhängige Nextcloud-QueryBuilder-Schnittstelle. Für Cache-Dateien, deren Datei-ID in keiner gespeicherten Tour mehr referenziert wird, beginnt eine Sicherheitsfrist von **7 vollen Tagen** ab der ersten Erkennung. Erst danach und nach einer erneuten vollständigen Referenzprüfung entfernt der Job ausschließlich die betroffenen App-Cache-Dateien. Neu angelegte oder wiederverwendete Cache-Versionen setzen die Frist zurück. Pro Lauf werden höchstens 40 Datei-IDs überprüft. Ein unbekannter oder fehlerhafter Datenzustand verhindert die Löschung (fail closed); große Installationen oberhalb der Sicherheitslimits bleiben unverändert und benötigen eine spätere skalierbare Lösung. Die Originaldateien, Nextclouds globaler Vorschau-Cache, die bestehenden Touren und der Viewer bleiben unberührt.

Wichtig: Die Sicherheitsfrist startet erst nach Installation dieser Version und nachdem der tägliche Job eine ungenutzte Datei erstmalig festgestellt hat. Für die öffentliche App-Store-Veröffentlichung sind Kompatibilitäts- und Berechtigungstests auf PostgreSQL sowie MariaDB/MySQL nötig.

### Cache-Statistik (Admin)

Der Administrationsbereich zeigt die Anzahl und Größe der im App-Cache gespeicherten Panorama-Vorschaudateien, ihre Verwendung in gespeicherten 360°-Touren sowie vorgemerkte Löschkandidaten (7-Tage-Schutzfrist). Die Ansicht ist rein lesend und für Administratoren reserviert; bei unvollständig lesbaren Tourreferenzen wird die Auswertung verweigert. Sie nutzt Nextclouds QueryBuilder und Appdata-API.


### Mitgelieferte Startseiten-Designvorlagen anpassen (Release-Vorbereitung)

Die Standardvorlagen werden in `js/tour-editor.js` im Array `presetDefaults`
mit stabilen IDs `builtin:*` definiert. Vor einer offiziellen Veröffentlichung:
1. In der App unter **Vorlagen** eine Standardvorlage mit **Als eigene Vorlage kopieren** duplizieren.
2. In einer eigenen Startseite über **In Startseite laden** öffnen, unter **3 · Layout** gestalten und die Startseite speichern.
3. Das gestaltete Design unter **Vorlage speichern** als neue persönliche Vorlage speichern (alternativ eine vorhandene eigene Vorlage per **Design der Startseite übernehmen** aktualisieren).
4. In **Vorlagen** die fertige persönliche Vorlage als JSON exportieren und prüfen.
5. Für den Release ausschließlich die geprüften Designwerte in `presetDefaults` übernehmen; IDs stabil halten. Keine benutzergebundenen `backgroundFileId`-Werte in mitgelieferte Presets übernehmen (stattdessen `0`).

Die persönlichen Presets sind benutzerspezifisch gespeichert und werden nicht automatisch
Teil des App-Pakets. Diese Trennung verhindert, dass private Dateireferenzen veröffentlicht werden.


<!-- PPI COMMUNITY SUPPORT V1 -->

## Community, Feedback & Support

Join the Photo Sphere community, share your experiences
and help improve the app.

Werde Teil der Photo Sphere Community, teile deine
Erfahrungen und hilf uns, die App weiterzuentwickeln.

| Bereich / Topic | Link |
| --- | --- |
| Community | [GitHub Discussions](https://github.com/napoweb/photosphere_photos_integration/discussions) |
| Willkommen / Welcome | [Welcome to the community](https://github.com/napoweb/photosphere_photos_integration/discussions/9) |
| Touren präsentieren / Share tours | [Show and tell](https://github.com/napoweb/photosphere_photos_integration/discussions/10) |
| Fehler melden / Report a bug | [Bug report](https://github.com/napoweb/photosphere_photos_integration/issues/new?template=bug_report.yml) |
| Funktionswunsch / Feature request | [Feature request](https://github.com/napoweb/photosphere_photos_integration/issues/new?template=feature_request.yml) |
| Sicherheitslücke / Security vulnerability | [Private security report](https://github.com/napoweb/photosphere_photos_integration/security/advisories/new) |
| Sicherheitsrichtlinie / Security policy | [SECURITY.md](SECURITY.md) |

Please report security vulnerabilities privately.

Bitte melde Sicherheitslücken ausschließlich vertraulich.

<!-- END PPI COMMUNITY SUPPORT V1 -->
