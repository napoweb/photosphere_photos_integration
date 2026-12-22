# Veröffentlichungsvorbereitung – Photo Sphere 0.4.79

- [x] Getesteten V8-Stand mit der Docker-Testcloud abgeglichen.
- [x] Entwicklungscommit 7142345 und Release-Hinweise vorbereitet.
- [ ] WebGL-Ausfall auf einem betroffenen Gerät erneut prüfen.

Paketprüfung, Signaturen und Veröffentlichung werden im separaten Release-Bericht protokolliert. Kein Upgrade-Test in diesem Durchlauf.

---

# Veröffentlichungsvorbereitung – Photo Sphere 0.4.78

Status **In Vorbereitung**

## Entwicklung und Dokumentation

- [x] Entwicklungscommit 967244e gesichert und wiederhergestellt.
- [x] 11 JavaScript- und 33 PHP-Dateien sowie XML geprüft.
- [x] 58 Anwendungsdateien mit dem Docker-Testsystem verglichen.
- [x] Adaptive Tourwiedergabe auf Mobilgerät und Desktop geprüft.
- [x] Admin-Schalter und Wiederverwendung von Vorschauen geprüft.
- [x] Versionsnummer, App-Beschreibung, README und Changelogs aktualisiert.

## Paket und Veröffentlichung

Für 0.4.78 ist eine Paketprüfung ohne Docker-Upgrade vorgesehen.

- [ ] Release-Commit und deutsch- und englischsprachige Hinweise prüfen.
- [ ] App-Store-Darstellung, Screenshots und Lizenzhinweise prüfen.
- [ ] Installationspakete erstellen und signieren.
- [ ] Archivinhalt, Dateirechte, Version und Signaturen prüfen.
- [ ] Freigabe zur Veröffentlichung einholen.
- [ ] Tag v0.4.78 und GitHub-Release veröffentlichen.
- [ ] Öffentlichen Download und SHA256-Prüfsumme prüfen.
- [ ] Release im Nextcloud App Store einreichen.

---

## Archiv der bisherigen Checklisten

# Veröffentlichungsvorbereitung – Photo Sphere 0.4.77

Status **In Vorbereitung – noch nicht veröffentlicht**

## Abgeschlossene Entwicklungsprüfungen

- [x] Entwicklungsbranch develop/0.4.77 geprüft.
- [x] Entwicklung mit Commit cb02a33 gesichert.
- [x] Git-Bundles und Wiederherstellung geprüft.
- [x] JavaScript-Syntax aller 11 Dateien geprüft.
- [x] PHP-Syntax aller 33 Dateien geprüft.
- [x] XML-Ausgangsstand geprüft.
- [x] 58 Anwendungsdateien mit dem Docker-Testsystem verglichen.
- [x] Temporäre Testmodi A–D entfernt.
- [x] Little Planet auf Mobilgeräten getestet.
- [x] Langzeittest mit großen Panoramen durchgeführt.
- [x] Git-Integrität geprüft.

## Dokumentation und Release-Metadaten

- [ ] Versionsnummer und App-Beschreibung abschließend prüfen.
- [ ] README und beide Changelogs abschließend prüfen.
- [ ] Release-Informationen auf Deutsch und Englisch prüfen.
- [ ] App-Store-Screenshots und Funktionsbeschreibung prüfen.
- [ ] Lizenzhinweise und Paketinhalt prüfen.
- [ ] Release-Commit erstellen und prüfen.

## Installation und Funktionsprüfung

- [ ] Release-Paket erstellen und signieren.
- [ ] Signatur und Paketinhalt prüfen.
- [ ] Upgrade von 0.4.76 auf 0.4.77 im Docker-Testsystem prüfen.
- [ ] Bestehende Touren und Freigaben prüfen.
- [ ] Little Planet aktivieren, speichern und erneut öffnen.
- [ ] Flugdauer und Drehung serverseitig validieren.
- [ ] Startanimation mit und ohne Little Planet prüfen.
- [ ] Wasserzeichen und Startansicht prüfen.
- [ ] Manuelle und automatische Highlight-Zählung prüfen.
- [ ] Unsichtbare und deaktivierte Highlights prüfen.
- [ ] Countdown und Panoramawechsel prüfen.
- [ ] Mobile Darstellung, Desktop und Vollbild prüfen.
- [ ] Öffentliche Tour mit und ohne Passwort prüfen.
- [ ] Nextcloud-Protokoll und App-Integrität prüfen.
- [ ] Kompatibilitätsangaben für Nextcloud 34 und 35 überprüfen.

## Veröffentlichung

- [ ] Abschließende Freigabe zur Veröffentlichung.
- [ ] Git-Tag v0.4.77 erstellen und veröffentlichen.
- [ ] GitHub Release mit signiertem Paket erstellen.
- [ ] Öffentlichen Download und SHA256-Prüfsumme prüfen.
- [ ] Nextcloud App Store aktualisieren.

---

# Veröffentlichungsvorbereitung – Photo Sphere 0.4.76

Status **In Vorbereitung – noch nicht veröffentlicht**

## Abgeschlossene Entwicklungsprüfungen

- [x] Entwicklungsbranch develop/0.4.76 geprüft.
- [x] JavaScript-Syntax aller 11 Dateien geprüft.
- [x] PHP-Syntax aller 33 Dateien geprüft.
- [x] XML-Ausgangsstand geprüft.
- [x] Alle 58 verglichenen Entwicklungsdateien stimmen mit dem Docker-Testsystem überein.
- [x] Bestehende Signaturdatei im Docker-Testsystem als zusätzliche Datei dokumentiert.
- [x] 66 serverseitige Validierungstests der Wiedergabeeinstellungen bestanden.
- [x] Git-Integrität und Formatierungsprüfung bestanden.
- [x] Entwicklung mit Commit 40334be gesichert.
- [x] Git-Bundle erstellt und Wiederherstellung erfolgreich geprüft.

## Dokumentation und Release-Metadaten

- [ ] Versionsnummer 0.4.76 und App-Beschreibung abschließend prüfen.
- [ ] README und beide Changelogs abschließend prüfen.
- [ ] App-Store-Screenshots und Funktionsbeschreibung prüfen.
- [ ] Lizenzhinweise und Paketinhalt prüfen.
- [ ] Release-Commit erstellen und prüfen.

## Installation und Funktionsprüfung

- [ ] Release-Paket erstellen und signieren.
- [ ] Signatur und Paketinhalt prüfen.
- [ ] Upgrade von 0.4.75 auf 0.4.76 im Docker-Testsystem prüfen.
- [ ] Bestehende Touren und Freigaben nach dem Upgrade prüfen.
- [ ] Neue Tour und Speicherung der Wiedergabeeinstellungen prüfen.
- [ ] Berechtigungen und Schutz vor konkurrierenden Änderungen prüfen.
- [ ] Automatische Wiedergabe mit allen vier Wechselbedingungen prüfen.
- [ ] Individuelle Route und Verknüpfungsnavigation prüfen.
- [ ] Durchgangsstationen und Wiederholung prüfen.
- [ ] Sichtbare, unsichtbare und deaktivierte Highlights prüfen.
- [ ] Countdown, Pause und automatische Fortsetzung prüfen.
- [ ] Übergänge, Autorotation und manuelle Navigation prüfen.
- [ ] Mobile Darstellung, Desktop und Vollbild prüfen.
- [ ] Öffentliche Tour mit und ohne Passwort prüfen.
- [ ] Rückkehr zur Startseite prüfen.
- [ ] Nextcloud-Protokoll und App-Integrität prüfen.
- [ ] Kompatibilitätsangaben für Nextcloud 34 und 35 überprüfen.

## Veröffentlichung

- [ ] Abschließende Freigabe zur Veröffentlichung.
- [ ] Git-Tag v0.4.76 erstellen und veröffentlichen.
- [ ] GitHub Release mit geprüftem signiertem Paket erstellen.
- [ ] Download und SHA256-Prüfsumme überprüfen.
- [ ] Nextcloud App Store aktualisieren.

---

## Historische Checkliste

Die nachfolgenden Einträge dokumentieren einen früheren Entwicklungsstand.

# Veröffentlichungsvorbereitung – Photo Sphere 0.4.62.92

Status: **UNSIGNIERTER VERÖFFENTLICHUNGSKANDIDAT – NOCH NICHT IM APP STORE EINREICHEN**

## Bereits belegt
- [x] Nextcloud 35.0.3 + PostgreSQL auf ARM64, PHP 8.5 – App im Alltag getestet.
- [x] Nextcloud 35.0.3 + MariaDB 11.4 auf ARM64, PHP 8.5 – App aktiviert, Touren und App-Cache sowie Cron geprüft.
- [x] Öffentliche Tourlinks: Passworttrennung, Link deaktivieren/widerrufen, Bild-URL nach Widerruf und manipulierte Panorama-ID praktisch geprüft.
- [x] Mehrbenutzer-Trennung in der Tourenübersicht und Anonymisierung fremder Cache-Namen in der Adminstatistik geprüft.

## Vor Veröffentlichung offen
- [ ] Signierte offizielle App-Zertifikatsdatei (.crt) und privaten Signierschlüssel sicher vorliegen haben; Schlüssel nie dem Chat oder Repository anvertrauen.
- [ ] Datei-Lizenzhinweise, Bild-/Icon-Rechte und externe Komponenten prüfen; die im Repository vorhandene AGPL-3.0-Lizenz ins Release übernehmen.
- [ ] Testinstallation von 0.4.62.92 in separater Testinstanz; kein Upgrade der produktiven Version ungeprüft.
- [ ] Kompatibilität mit mindestens einer weiteren für Nextcloud 35 unterstützten PHP-Version prüfen.
- [ ] x86-64 Praxischeck; SQLite optional ergänzen.
- [ ] Automatische Löschung nach der siebentägigen Cache-Schutzfrist kontrollieren (geplanter Termin 28.11.2026).
- [ ] Unberechtigte direkte API-Zugriffe auf fremde Touren und Schreibfunktionen testen.
- [ ] Release-Screenshots prüfen und Tour-Ansichten ergänzen.
- [ ] README, CHANGELOG, info.xml-Version und Git-Tag abgleichen.
- [ ] Release-Dateien nach letzter Änderung mit `occ integrity:sign-app` signieren und `occ integrity:check-app` in einer Testinstanz prüfen.
- [ ] Erst dann die signierte .tar.gz auf eine stabile HTTPS-URL (z. B. GitHub Release) hochladen und im Nextcloud App Store registrieren.

## Geprüfte offizielle Quellen
- https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/release_process.html
- https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/code_signing.html
- https://nextcloudappstore.readthedocs.io/en/latest/developer.html
