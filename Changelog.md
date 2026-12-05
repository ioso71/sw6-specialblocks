# Changelog

Alle wichtigen Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

## [Unveröffentlicht]

### Geändert
- README (Deutsch und Englisch): Installation per Composer (Packagist `wendelken/special-blocks`) freigeschaltet, `bin/console theme:compile` in den Installations- und Update-Schritten ergänzt, Installationsvarianten neu nummeriert.

## [1.5.3] - 2026-12-05

### Geändert
- Storefront-CSS: Die Styles liegen jetzt als `app/storefront/src/scss/base.scss` (Shopware lädt diese Datei automatisch) und werden mit dem Theme kompiliert. Der `meta.html.twig`-Override mit dem `<link>` auf `public/css/special-blocks.css` entfällt. Nach dem Update das Theme neu kompilieren (`bin/console theme:compile`); der Inhalt der Styles ist unverändert.
- Die gebauten Admin-Dateien (`public/administration/`, auch `.vite`) sind nicht mehr im Git-Repository, sie entstehen beim Admin-Build und liegen im Release-ZIP. `.gitignore` ist jetzt Teil des Repositorys.
- README (Deutsch und Englisch): Hinweise zu Video-Autoplay (nur stumm), zur ungefilterten Ausgabe des Code-Elements und zum Theme-Styling.

## [1.5.2] - 2026-12-05

### Geändert
- Aufräumen: Nicht mehr genutzte Altlasten entfernt: `Resources/config/administration.xml` (verwies auf eine nicht vorhandene Datei, das Admin-JS baut Shopware 6.7 per Vite aus `main.js`), `app/administration/build.js` und `package.json` (alter esbuild-Build), leere Platzhalter im Storefront-Ordner (`app/storefront/src/main.js` und die leere `dist`-Datei). Auf Installationen, die per Datei-Kopie aktualisiert werden, bleiben die alten Dateien liegen, sie sind ohne Wirkung.
- Debug-Ausgabe (`console.debug`) im Admin entfernt, Code-Kommentar ohne interne Verweise.
- `composer.json`: `shopware/administration` und `shopware/storefront` (`~6.7`) als Abhängigkeiten ergänzt.
- `.gitattributes` mit `export-ignore` (`docs/`, `images/` u. a.), damit Entwicklungsdateien nicht im Release-Archiv landen.
- README (Deutsch und Englisch): Abschnitte „Hinweise“ (Cache-Effekt beim Öffnungszeiten-Status, Grenzen der Twig-Sandbox) und „Update und Deinstallation“ (inklusive Medienordner), doppelte Variantennummer im auskommentierten Composer-Block bereinigt.

## [1.5.1] - 2026-12-03

### Behoben
- Video-Element: Der Dateidialog beim Hochladen bot nur Bilddateien an (Standardfilter `image/*`). Er filtert jetzt auf Videodateien (`video/*`).
- Video-Element: Der Knopf zur Medienauswahl (Bibliothek) filterte ebenfalls nur auf Bilder und zeigte ein Bild-Icon, ebenso die leere Vorschau links. Beides zeigt jetzt Videos bzw. ein Video-Icon (eigene Upload-Komponente `sw-cms-el-special-video-upload`, erweitert `sw-media-compact-upload-v2`). Die Auswahl aus der Bibliothek wird jetzt auch übernommen; sie war zuvor an ein Ereignis gebunden, das diese Komponente nie auslöste.
- Video-Element: Das Upload-Feld erlaubt nur noch eine Datei (`allowMultiSelect` war am Upload-Feld aktiv, am Medien-Dialog nicht).

### Geändert
- Admin: Die Einstellungen des Video-Elements (Autoplay, Steuerung, Stumm, Schleife, Breite, Höhe) nutzen Shopware-Komponenten (`sw-switch-field`, `sw-text-field`) statt nativer Felder mit Inline-Styles und sind übersetzt (Deutsch und Englisch, Snippets existierten bereits).

## [1.5.0] - 2026-12-02

### Geändert
- Mehrsprachigkeit: Die Storefront-Ausgabe von Öffnungszeiten, Tabelle und Video ist nicht mehr fest deutsch, sondern kommt aus den Snippets (Deutsch und Englisch). Für alle anderen Sprachen greift der englische Rückfall des Shops. Neue Snippet-Schlüssel `specialBlocks.openingHours.openUntil` und `specialBlocks.openingHours.noData`.
- Admin: Auswahllisten, Beschriftungen und Platzhalter der Elemente Öffnungszeiten, Tabelle und Code sind übersetzt (Deutsch und Englisch). Bisher standen sie fest deutsch im Code.
- Hinweis: Die Startwerte eines neuen Tabellen-Elements („Spalte 1“, „Zeile 1, Spalte 1“) bleiben deutsch, sie sind Inhalt und keine Oberfläche.

## [1.4.2] - 2026-12-02

### Behoben
- Öffnungszeiten-Element: Die Auswahlfelder „Darstellungsart“ und „Uhrzeitformat“ im Admin zeigten den gespeicherten Wert nicht an und ließen sich nicht ändern (`v-model` statt `v-model:value` an `sw-single-select`, dazu entfernter Vue-2-Aufruf `this.$set`). Die Felder sind wieder bedienbar.

### Geändert
- Dokumentation: README jetzt zweisprachig (`README.md` englisch, `README.de.md` deutsch), Screenshots unter `docs/screenshots/` vorgesehen.
- `composer.json`: PHP-Mindestversion `>=8.2` (Voraussetzung von Shopware 6.7) ergänzt, englische Beschreibung, `keywords`, Support-Link auf GitHub Issues.

## [1.4.1] - 2026-08-08

### Sicherheit
- **HTML/Twig-Element**: `TwigStringCompiler` rendert den vom Admin eingegebenen Twig-Code jetzt in einer eigenen, dauerhaft sandboxed Twig-Environment mit fester Tag-/Filter-/Funktions-Allowlist statt in der vollen App-Twig-Environment. Verhindert Missbrauch von Konstrukten wie `{% include %}` beliebiger Dateien oder `{{ dump() }}`. Zugriff auf Kontextvariablen (`page`, `context`) bleibt wie beworben erhalten. Verifiziert per isoliertem Test gegen echten Twig 3.28.
- `special_blocks_render_string()` reicht nur noch `page`/`context` an das Snippet durch statt des kompletten äußeren Twig-Kontexts.
- Farbwerte aus der System-Konfiguration werden jetzt gegen ein Hex-Format validiert, bevor sie in generiertes CSS interpoliert werden (Schutz vor CSS/HTML-Injection bei API-seitiger Config-Manipulation).

### Behoben
- Zeitformat-Einstellung (12h/24h) im Öffnungszeiten-Element wirkte sich bisher nicht auf die Storefront-Anzeige aus – jetzt implementiert.
- Uninstall entfernt jetzt den beim Install angelegten "Video"-Medienordner (sofern der Nutzer die Daten nicht explizit behalten möchte).

### Entfernt
- Toten/nie verlinkten Controller-Endpunkt `/special-blocks/css` sowie den `ThemeCompilerSubscriber` entfernt – beide lieferten redundant dieselben Statusfarben wie die tatsächlich genutzte `special_blocks_css()`-Twig-Funktion, ohne selbst irgendwo eingebunden zu sein.

## [1.4.0] - 2026-08-08

### Korrigiert
- **Hinweis:** Frühere Fassungen dieses Changelogs beschrieben für 1.4.0 eine „intelligente Produkt-Ladung" im HTML/Twig-Element (Kategorie-basiertes Laden, Produkt-Limit, Sortierung, Angebotsfilter über einen neuen `CodeElementResolver`). Diese Funktionalität wurde **nie implementiert** – sie existierte nur als Dokumentation ohne zugehörigen Code. Der Eintrag wurde entfernt, um den Changelog wieder mit dem tatsächlichen Funktionsumfang in Einklang zu bringen. Das HTML/Twig-Element (`special-code`) bleibt weiterhin rein config-basiert (kein Element Resolver), wie seit 1.2.0.

### Entfernt
- Toter Code des nie verwendeten `special-twig-code`-Elements (Vorläufer von `special-code`, war nie im kompilierten Admin-Bundle enthalten)

## [1.3.3] - 2025-12-27

### Behoben
- **KRITISCH**: Template-Name korrigiert von `cms-element-special-html-twig.html.twig` → `cms-element-special-code.html.twig` (muss Element-Typ `special-code` entsprechen)
- HTML/Twig-Element rendert jetzt korrekt auf der Storefront (Fehler: `element.translated.config.htmlCode.value` → `element.config.htmlCode.value`)
- Einstellungen-Tab im HTML/Twig-Element zeigt jetzt korrekt den Twig-Toggle-Schalter (`sw-switch` → `sw-switch-field` mit korrektem v-model)
- Twig-Funktion `special_blocks_render_string` wird jetzt mit korrekten Parametern aufgerufen
- Info-Box im Einstellungen-Tab erklärt die Twig-Funktionalität

## [1.3.2] - 2025-12-26

### Behoben
- Administration-Bundle wird wieder ausgeliefert (esbuild-Build erzeugt `Resources/public/administration/js/special-blocks.js`).
- Alle CMS-Elemente (Video, Tabelle, Öffnungszeiten, HTML/Twig) erscheinen erneut im Admin.

## [1.3.1] - 2025-12-26

### Behoben
- Admin-Konfiguration des HTML/Twig-Blocks speichert Änderungen (inkl. Twig-Toggle) wieder zuverlässig.
- Administration-Asset wird direkt geladen (administration.xml + fertiges JS), damit das Element sichtbar bleibt.

## [1.3.0] - 2025-12-26

### Hinzugefügt
- Twig-String-Compiler-Service mit Logging und Fallback für das HTML/Twig-Element
- Neue Twig-Funktion `special_blocks_render_string` für kontextbewusstes Rendering dynamischer Inhalte

### Geändert
- HTML/Twig-Storefront-Template nutzt die neue Rendering-Pipeline anstelle von `template_from_string()`

## [1.2.0] - 2025-12-25

### Hinzugefügt
- **HTML/Twig Code Block**: Neues CMS-Element für benutzerdefinierten HTML, CSS und JavaScript Code
- Code-Editor mit Syntax-Highlighting für HTML, CSS und JavaScript im Admin
- Optional aktivierbare Twig-Template-Kompilierung für dynamische Inhalte
- Twig StringLoader-Extension Integration (`template_from_string()`)
- Tab-basierte Code-Verwaltung im Admin-Interface (HTML, CSS, JS, Einstellungen)
- Getrennte Eingabefelder für HTML, CSS und JavaScript Code
- Toggle-Schalter zum Aktivieren/Deaktivieren der Twig-Kompilierung

### Technische Details
- Registrierung der `Twig\Extension\StringLoaderExtension` in services.xml
- Admin-Komponenten: Preview, Component, Config mit Vue.js
- Storefront Template mit bedingter Twig-Verarbeitung
- Keine zusätzlichen Abhängigkeiten erforderlich

## [1.1.0] - 2024-XX-XX

### Geändert
- Verbesserungen und Bugfixes
- Performance-Optimierungen

## [1.0.0] - 2024-XX-XX

### Hinzugefügt
- Erstveröffentlichung des Plugins
- **Video Block**: MP4-Video-Integration mit vollständigen Steuerungsoptionen
  - Autoplay, Loop, Mute, Controls Konfiguration
  - Individuelle Dimensionen und Seitenverhältnisse
  - Automatische Medienverwaltungs-Ordner-Erstellung
- **Tabellen Block**: Dynamische Tabellenerstellung
  - Konfigurierbare Zeilen und Spalten
  - Mehrere Styling-Optionen (Standard, Primary, Dark)
  - Gestreifte und umrandete Layouts
  - Vollständig responsive
- **Öffnungszeiten Block**: Wochenplan mit Status-Anzeige
  - Vormittag/Nachmittag-Aufteilung
  - Echtzeit-Status-Indikator (Geöffnet/Geschlossen)
  - Flexible Anzeigemodi (Tabellen- oder Listenansicht)
  - 12h und 24h Zeitformate
  - Anpassbare Status-Farben
- Vollständige Shopware 6.7+ Kompatibilität
- Theme-agnostische Integration ohne CSS-Framework-Abhängigkeiten
- Element Resolvers (keine veralteten Block Resolvers)
- Mehrsprachige Unterstützung (Deutsch, Englisch)

---

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.0.0/),
und dieses Projekt folgt [Semantic Versioning](https://semver.org/lang/de/).
