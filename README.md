# Special Blocks für Shopware 6.7+

[![Lizenz: MIT](https://img.shields.io/github/license/ioso71/sw6-specialblocks?style=flat-square)](https://github.com/ioso71/sw6-specialblocks/blob/main/LICENSE)
[![Letztes Release](https://img.shields.io/github/v/release/ioso71/sw6-specialblocks?style=flat-square)](https://github.com/ioso71/sw6-specialblocks/releases)
[![Shopware 6.7+](https://img.shields.io/badge/Shopware-6.7%2B-189EFF?style=flat-square&logo=shopware&logoColor=white)](https://www.shopware.com/)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
[![Sterne](https://img.shields.io/github/stars/ioso71/sw6-specialblocks?style=flat-square)](https://github.com/ioso71/sw6-specialblocks/stargazers)

Vier zusätzliche Blöcke für die Shopware-Erlebniswelten: Video, Tabelle, Öffnungszeiten mit Live-Status und HTML/Twig. Kostenlos, ohne zusätzliches CSS-Framework und im Design Ihres Themes.

> Mein Dankeschön an die großartige Shopware-Community: komplett kostenlos und Open Source. Nutzen, verändern und weitergeben ausdrücklich erwünscht.

## Die Blöcke

| Block | Das kann er |
|---|---|
| Video | MP4 mit Autoplay, Loop, Stumm und Steuerung, eigene Maße und Seitenverhältnis |
| Tabelle | Zeilen und Spalten frei wählbar, Stile Standard, Primary und Dark, gestreift oder umrandet |
| Öffnungszeiten | Wochenplan mit Vor- und Nachmittag, Status "Geöffnet" oder "Geschlossen" in Echtzeit, Tabellen- oder Listenansicht, 12h oder 24h |
| HTML/Twig | Eigener HTML-, CSS- und JavaScript-Code direkt in der Erlebniswelt, optional mit Twig |

Mehr dazu unter [Funktionen im Detail](#funktionen-im-detail).

## Schnellstart

1. Die neueste Version von den [Releases](../../releases) herunterladen
2. ZIP in `custom/plugins/` entpacken
3. Installieren und aktivieren:

```bash
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/console cache:clear
```

Alle Wege und die Asset-Kompilierung stehen unter [Installation](#installation).

## Anforderungen

- Shopware 6.7+
- PHP 8.2+
- Keine zusätzlichen Abhängigkeiten

Änderungen: [Changelog](Changelog.md) · MIT-Lizenz: [LICENSE](LICENSE) · Weitere Projekte: [wendelken.net/projekte](https://wendelken.net/projekte/)

## Funktionen im Detail

### Video Block

- **MP4-Video-Integration** mit vollständigen Steuerungsoptionen
- Konfiguration für Autoplay, Loop, Mute und Controls
- Responsive Design, das sich an Ihr Theme anpasst
- Individuelle Dimensionen und Seitenverhältnisse

### Tabellen Block

- **Dynamische Tabellenerstellung** mit konfigurierbaren Zeilen und Spalten
- Mehrere Styling-Optionen (Standard, Primary, Dark), die Ihre Theme-Farben respektieren
- Gestreifte und umrandete Layouts
- Vollständig responsive auf allen Geräten
- Perfekt für Preistabellen, Vergleiche oder Datendarstellung

### Öffnungszeiten Block

- **Wochenplan-Anzeige** mit Vormittag/Nachmittag-Aufteilung
- Echtzeit-Status-Indikator (Geöffnet/Geschlossen)
- Flexible Anzeigemodi (Tabellen- oder Listenansicht)
- Unterstützung für 12h und 24h Zeitformate
- Anpassbare Status-Farben über das Admin-Interface
- Perfekt für Geschäfte, Restaurants oder Dienstleistungsunternehmen

### HTML/Twig Code Block

- **Benutzerdefinierter HTML, CSS und JavaScript Code** direkt in den Erlebniswelten
- Optional **Twig-Kompilierung** für dynamische Inhalte
- Code-Editor mit Syntax-Highlighting im Admin
- Getrennte Eingabe für HTML, CSS und JavaScript
- Perfekt für individuelle Anpassungen, Tracking-Codes oder spezielle Widgets
- Nutzt Twig's Template-Engine für Zugriff auf Shopware-Variablen und -Funktionen
- Twig-String-Compiler mit Logging und Fallback bei Template-Fehlern

## Theme-Integration

**Keine CSS-Framework-Abhängigkeiten!** Dieses Plugin funktioniert nahtlos mit:

- Standard-Shopware-Theme
- Individuellen Themes
- Themes von Drittanbietern
- Ihrem bestehenden Design-System

Die Blöcke passen sich automatisch an das Styling und Farbschema Ihres Themes an und sorgen so für ein konsistentes Erscheinungsbild in Ihrem gesamten Shop.

## Installation

### Methode 1: Direkter Download (Empfohlen)

1. Laden Sie die neueste Version von [GitHub Releases](../../releases) herunter
2. Entpacken Sie die ZIP-Datei in Ihr Shopware `custom/plugins/` Verzeichnis
3. Installieren und aktivieren Sie das Plugin:

```bash
cd /pfad/zu/ihrem/shopware
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/console cache:clear
```

4. Kompilieren Sie die Assets:

```bash
bin/console bundle:dump
bin/console assets:install
```

### Methode 2: Git Clone

```bash
cd /pfad/zu/ihrem/shopware/custom/plugins
git clone https://github.com/ioso71/sw6-specialblocks.git SpecialBlocks
cd /pfad/zu/ihrem/shopware
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/console cache:clear
bin/console bundle:dump
bin/console assets:install
bin/console theme:compile
bin/build-administration.sh
bin/build-storefront.sh
```

## Verwendung

### Special Blocks zu Ihren Seiten hinzufügen

1. Gehen Sie zu **Inhalte > Erlebniswelten** in Ihrem Shopware-Admin
2. Erstellen Sie eine neue Erlebniswelt oder bearbeiten Sie eine bestehende
3. Finden Sie die vier neuen Elemente in der Elementübersicht
4. Verfügbare Blöcke:
   - **Video Block** - MP4-Video-Integration
   - **Tabellen Block** - Dynamische Tabellen
   - **Öffnungszeiten Block** - Wochenplan mit Status-Anzeige
   - **HTML/Twig Code Block** - Benutzerdefinierter HTML, CSS und JavaScript Code
5. Tauschen Sie das Element über die Schaltfläche "Element austauschen"
6. Konfigurieren Sie den Block über das Zahnrad-Symbol
7. Speichern und publizieren Sie die Erlebniswelt

### Block-Konfiguration

#### Video Block-Konfiguration

- **Video-Datei**: MP4-Video aus der Shopware Medienverwaltung auswählen oder hochladen (automatischer "Video"-Ordner bei Installation)
- **Autoplay**: Automatische Wiedergabe aktivieren/deaktivieren
- **Controls**: Video-Steuerelemente anzeigen/verbergen
- **Muted**: Video stumm starten
- **Loop**: Kontinuierliche Wiedergabe aktivieren
- **Dimensionen**: Individuelle Breite und Höhe festlegen

#### Tabellen Block-Konfiguration

- **Kopfzeilen**: Spaltentitel definieren
- **Zeilen**: Tabelleninhalt Zeile für Zeile hinzufügen
- **Stil**: Wählen Sie zwischen Standard, Primary oder Dark Themes
- **Layout-Optionen**: Gestreifte Zeilen, Rahmen oder Kopfzeilen-Sichtbarkeit aktivieren

#### Öffnungszeiten-Konfiguration

- **Wochenplan**: Vormittag/Nachmittag-Zeiten für jeden Tag festlegen
- **Geschlossene Tage**: Bestimmte Tage als geschlossen markieren
- **Anzeigemodus**: Zwischen Tabellen- oder Listenlayout wählen
- **Status-Anzeige**: Aktuellen Geöffnet/Geschlossen-Status anzeigen
- **Zeitformat**: 12h oder 24h Format auswählen
- **Status-Farben**: Farben in den Plugin-Einstellungen anpassen

#### HTML/Twig Code-Konfiguration

- **HTML Code**: Haupt-HTML-Code im integrierten Code-Editor
- **CSS Code**: Optionales CSS (wird automatisch in `<style>`-Tags eingebettet)
- **JavaScript Code**: Optionales JavaScript (wird automatisch in `<script>`-Tags eingebettet)
- **Twig aktivieren**: Toggle zum Ein-/Ausschalten der Twig-Template-Kompilierung
- Code-Editor mit Syntax-Highlighting für alle drei Sprachen
- Tab-basierte Organisation für übersichtliche Code-Verwaltung

## Architektur

Dieses Plugin folgt den Best Practices von Shopware 6.7+:

- **Nur Element Resolvers**: Keine veralteten Block Resolvers (in 6.7+ entfernt)
- **Moderne Architektur**: Klare Trennung zwischen Backend-Logik, Admin-Interface und Frontend-Templates
- **Theme-Kompatibel**: Respektiert bestehende Theme-Stile und Variablen
- **Performance-Optimiert**: Minimaler Footprint ohne externe Abhängigkeiten

## Mitwirken

### Probleme melden

Einen Bug gefunden oder einen Feature-Wunsch? Bitte erstellen Sie ein Issue auf GitHub mit:

- Shopware-Version
- PHP-Version
- Theme-Informationen
- Detaillierte Beschreibung des Problems
- Schritte zur Reproduktion

## Danksagungen

Besonderer Dank an:

- Die **Shopware-Community** für kontinuierliche Unterstützung und Inspiration
- Alle Mitwirkenden, die helfen, dieses Plugin zu verbessern
- Beta-Tester, die wertvolles Feedback gegeben haben

## Fehlerbehebung

### Häufige Probleme

**"Class AbstractCmsBlockResolver not found" Fehler:**

- Dieser Fehler tritt bei älteren Shopware-Versionen auf
- Das Plugin ist für Shopware 6.7+ optimiert und benötigt keine Block Resolvers mehr
- Lösung: Stellen Sie sicher, dass Sie Shopware 6.7+ verwenden

**Elemente erscheinen nicht im Admin:**

- Service-Registrierung in `services.xml` überprüfen
- Cache leeren: `bin/console cache:clear`
- Assets neu kompilieren: `bin/console bundle:dump && bin/console assets:install`

**Konfiguration wird nicht gespeichert:**

- Vue.js-Komponenten-Datenbindung überprüfen
- Browser-Konsole auf JavaScript-Fehler prüfen

**Frontend rendert nicht:**

- Twig-Template-Pfade überprüfen
- Datenzugriff auf Datenstrukturen in Templates prüfen
- Theme-Kompatibilität sicherstellen

### Allgemeine Fehlerbehebung

Bei Fragen oder Problemen:

1. Shopware-Logs in `var/log/` überprüfen
2. Sicherstellen, dass alle Dateien korrekt hochgeladen wurden
3. Cache leeren: `bin/console cache:clear`
4. Assets neu kompilieren

## Lizenz

Dieses Projekt ist unter der MIT-Lizenz lizenziert - siehe [LICENSE](LICENSE) Datei für Details.  
**Frei zu verwenden, zu modifizieren und zu verteilen** – unter Beibehaltung des Copyright-Hinweises.

---

Mit Herz für die Shopware-Community erstellt von [Wendelken Dienstleistungen](https://wendelken.net). Wenn Ihnen das Plugin hilft: Stern vergeben ⭐, Fehler melden oder Verbesserungen vorschlagen.

Hat dir das Plugin Zeit gespart oder graue Haare verhindert?
Dann sag einfach „Danke“ mit einem Kaffee ☕ 😄

<a href="https://www.buymeacoffee.com/mwendelken" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/default-orange.png" alt="Buy Me A Coffee" height="41" width="174"></a>
