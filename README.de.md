# Special Blocks für Shopware 6.7

🇬🇧 [English version](README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Shopware Version](https://img.shields.io/badge/Shopware-6.7-blue.svg)](https://www.shopware.com/)
[![Latest Release](https://img.shields.io/github/v/release/ioso71/sw6-specialblocks)](https://github.com/ioso71/sw6-specialblocks/releases)

Ein **kostenloses, quelloffenes** Plugin, das die Shopware-Erlebniswelten um vier Elemente erweitert, die im Standard fehlen: **MP4-Video, Tabelle, Öffnungszeiten und HTML/CSS/JS-Code mit optionalem Twig**. Kein zusätzliches CSS-Framework: Die Elemente übernehmen das Design Ihres Themes.

## Community-Geschenk

Dieses Plugin ist mein **Dankeschön** an die Shopware-Community, die immer hilfsbereit war. Es ist komplett kostenlos und steht unter MIT-Lizenz: nutzen, anpassen, weitergeben.

## Die Elemente

### Video

MP4-Videos aus der Medienverwaltung einbinden, mit Autoplay, Loop, Stummschaltung und Steuerelementen. Responsiv, mit individueller Breite und Höhe.

### Tabelle

Tabellen mit frei konfigurierbaren Zeilen und Spalten. Stile Standard, Primary und Dark in Ihren Theme-Farben, gestreift oder umrandet, voll responsiv. Ideal für Preis- und Vergleichstabellen.

### Öffnungszeiten

Wochenplan mit Vormittag/Nachmittag, Live-Anzeige „Geöffnet/Geschlossen“, Tabellen- oder Listenansicht, 12h- oder 24h-Format und eigene Statusfarben. Ideal für Ladengeschäfte, Restaurants und Dienstleister.

### HTML/CSS/JS-Code mit Twig

Eigener HTML-, CSS- und JavaScript-Code direkt in der Erlebniswelt, mit Code-Editor und Syntax-Highlighting im Admin. Optional wird der Code als Twig gerendert, in einer **abgesicherten Sandbox** mit Zugriff auf `page` und `context`. Bei Template-Fehlern greift ein Fallback, Fehler werden geloggt.

## Screenshots

![Übersicht: alle Elemente im Admin und in der Storefront](docs/screenshots/overview.png)

![Video-Element: Einstellungen und Storefront](docs/screenshots/video.png)

![Tabellen-Element](docs/screenshots/table.png)

![Öffnungszeiten mit Status Geöffnet/Geschlossen](docs/screenshots/opening-hours.png)

![HTML/CSS/JS-Code-Element mit Twig](docs/screenshots/code.png)

### Video-Nachweis

Die Demo-Videos in den Screenshots sind Testclips von [test-videos.co.uk](https://test-videos.co.uk/): *Big Buck Bunny* (Vorschau) und *Sintel* (Storefront), beide © Blender Foundation, [Creative Commons Attribution 3.0](https://creativecommons.org/licenses/by/3.0/) ([peach.blender.org](https://peach.blender.org), [durian.blender.org](https://durian.blender.org)). Die Videos sind nicht Teil des Plugins.

## Systemanforderungen

- Shopware 6.7
- PHP 8.2 oder höher (Voraussetzung von Shopware 6.7)
- Keine weiteren Abhängigkeiten

## Installation

### Variante 1: Release-ZIP (empfohlen)

1. Die neueste ZIP von den [GitHub Releases](https://github.com/ioso71/sw6-specialblocks/releases) herunterladen.
2. Im Shopware-Admin unter **Erweiterungen > Meine Erweiterungen > Erweiterung hochladen** hochladen, installieren und aktivieren.

Oder per Konsole: ZIP nach `custom/plugins/` entpacken, dann

```bash
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/console theme:compile
bin/console cache:clear
```

### Variante 2: Composer

Das Paket ist auf [Packagist](https://packagist.org/packages/wendelken/special-blocks) verfügbar. Composer installiert den Quellcode von GitHub, die Administration muss danach gebaut werden:

```bash
composer require wendelken/special-blocks
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/build-administration.sh
bin/console theme:compile
bin/console cache:clear
```

### Variante 3: Git (für Entwickler)

```bash
cd custom/plugins
git clone https://github.com/ioso71/sw6-specialblocks.git SpecialBlocks
cd ../..
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/build-administration.sh
bin/build-storefront.sh
bin/console cache:clear
```

## Verwendung

1. Im Admin **Inhalte > Erlebniswelten** öffnen und eine Erlebniswelt anlegen oder bearbeiten.
2. Einen Block einfügen und über **Element austauschen** eines der vier Special-Blocks-Elemente wählen.
3. Das Element über das Zahnrad konfigurieren.
4. Speichern. Fertig.

### Einstellungen je Element

**Video:** Video-Datei (bei der Installation wird ein Medienordner „Video“ angelegt), Autoplay, Controls, Muted, Loop, Breite und Höhe.

**Tabelle:** Kopfzeilen, Zeilen, Stil (Standard, Primary, Dark), gestreifte Zeilen, Rahmen, Kopfzeile ein/aus.

**Öffnungszeiten:** Zeiten je Tag (Vormittag/Nachmittag), geschlossene Tage, Tabellen- oder Listenansicht, Statusanzeige, 12h/24h. Die Statusfarben stehen in der Plugin-Konfiguration.

**HTML/Twig-Code:** getrennte Tabs für HTML, CSS (wird in `<style>` eingebettet) und JavaScript (wird in `<script>` eingebettet), Schalter für Twig-Rendering.

### Hinweise

**Öffnungszeiten und Cache:** Der Status „geöffnet/geschlossen“ wird beim Rendern der Seite auf dem Server berechnet, mit der Zeitzone des Servers. Wird die Seite aus dem HTTP-Cache von Shopware ausgeliefert, bleibt der Status auf dem Stand zum Zeitpunkt des Cachens. Die Cache-Dauer von Seiten mit diesem Element daher kurz halten oder einen leicht veralteten Status in Kauf nehmen.

**Video-Autoplay:** Browser erlauben Autoplay nur bei stummen Videos. „Muted“ zusammen mit „Autoplay“ aktivieren.

**Code-Element und Sicherheit:** HTML, CSS und JavaScript des Code-Elements werden ungefiltert ausgegeben. Das Bearbeiten von Erlebniswelten nur vertrauenswürdigen Nutzern erlauben.

**Styling:** Die Storefront-Styles werden mit dem Theme kompiliert (`base.scss`). Nach einem Update das Theme neu kompilieren (`bin/console theme:compile`), falls die Elemente ungestylt aussehen.

**Twig-Sandbox:** Twig-Code im Code-Element hat nur Zugriff auf `page` und `context` sowie auf die Core-Tags, -Filter und -Funktionen von Twig. Shopware-spezifische Funktionen wie `seoUrl()` oder `asset()` stehen nicht zur Verfügung.

## Update und Deinstallation

**Update:** Neue ZIP über die alte installieren (bei Git-Installation `git pull`), dann `bin/console plugin:update SpecialBlocks`, `bin/console theme:compile` und `bin/console cache:clear`. Bei Git- und Composer-Installation zusätzlich `bin/build-administration.sh` (bei Composer vorher `composer update wendelken/special-blocks`).

**Deinstallation:** Wird ohne die Option „Daten behalten“ deinstalliert, entfernt das Plugin den Medienordner „Video“. Die Videodateien selbst löscht das Plugin nicht, sie bleiben in der Medienverwaltung. Gespeicherte Erlebniswelten behalten die Elementdaten.

## Fehlerbehebung

**Elemente erscheinen nicht im Admin:** Cache leeren (`bin/console cache:clear`) und bei Git-Installation die Administration neu bauen (`bin/build-administration.sh`).

**Element wird in der Storefront nicht angezeigt:** Erlebniswelt gespeichert und der Seite zugewiesen? Logs in `var/log/` prüfen.

**Fehlermeldung „Class AbstractCmsBlockResolver not found“:** Das Plugin benötigt Shopware 6.7.

## Mitwirken

Bugs und Feature-Wünsche bitte als [GitHub Issue](https://github.com/ioso71/sw6-specialblocks/issues) melden, mit Shopware-Version, PHP-Version, Theme und Schritten zur Reproduktion. Pull Requests sind willkommen.

Alle Änderungen stehen im [Changelog](Changelog.md).

## Entwicklung

Dieses Plugin wurde mit Unterstützung von Claude Code (Anthropic) entwickelt. Der Code wird vom Autor geprüft und auf einem Shopware-6.7-Testsystem getestet.

## Lizenz

[MIT](LICENSE): frei nutzbar, veränderbar und weitergebbar unter Beibehaltung des Copyright-Hinweises.

---

**Autor:** Wendelken Dienstleistungen · [wendelken.net](https://wendelken.net)

Wenn Ihnen das Plugin hilft: Ein ⭐ auf GitHub hilft anderen, es zu finden. Und wer mag, spendiert einen Kaffee ☕

<a href="https://www.buymeacoffee.com/mwendelken" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/default-orange.png" alt="Buy Me A Coffee" height="41" width="174"></a>
