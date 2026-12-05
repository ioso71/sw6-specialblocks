# Special Blocks for Shopware 6.7

🇩🇪 [Deutsche Version](README.de.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Shopware Version](https://img.shields.io/badge/Shopware-6.7-blue.svg)](https://www.shopware.com/)
[![Latest Release](https://img.shields.io/github/v/release/ioso71/sw6-specialblocks)](https://github.com/ioso71/sw6-specialblocks/releases)

A **free and open-source** plugin that adds four CMS elements to Shopware's Shopping Experiences that are missing out of the box: **MP4 video, table, opening hours, and custom HTML/CSS/JS code with optional Twig**. No extra CSS framework: the elements pick up your theme's styling.

## A gift to the community

This plugin is my way of saying **thank you** to the Shopware community, which has always been helpful and supportive. It is completely free and MIT licensed: use it, modify it, share it.

## Elements

### Video

Embed MP4 videos from the media library, with autoplay, loop, mute and controls. Responsive, with custom width and height.

### Table

Tables with freely configurable rows and columns. Default, Primary and Dark styles in your theme colors, striped or bordered, fully responsive. Great for pricing and comparison tables.

### Opening hours

Weekly schedule with morning/afternoon slots, a live "open/closed" indicator, table or list layout, 12h or 24h format, and custom status colors. Great for shops, restaurants and service businesses.

### HTML/CSS/JS code with Twig

Custom HTML, CSS and JavaScript right inside a Shopping Experience, with a syntax-highlighting code editor in the admin. Optionally the code is rendered as Twig, in a **locked-down sandbox** with access to `page` and `context`. Template errors fall back gracefully and are logged.

## Screenshots

![Overview: all elements in the admin and storefront](docs/screenshots/overview.png)

![Video element: settings and storefront](docs/screenshots/video.png)

![Table element](docs/screenshots/table.png)

![Opening hours with open/closed status](docs/screenshots/opening-hours.png)

![HTML/CSS/JS code element with Twig](docs/screenshots/code.png)

### Video credits

The demo videos in the screenshots are test clips from [test-videos.co.uk](https://test-videos.co.uk/): *Big Buck Bunny* (preview) and *Sintel* (storefront), both © Blender Foundation, [Creative Commons Attribution 3.0](https://creativecommons.org/licenses/by/3.0/) ([peach.blender.org](https://peach.blender.org), [durian.blender.org](https://durian.blender.org)). The videos are not part of the plugin.

## Requirements

- Shopware 6.7
- PHP 8.2 or higher (required by Shopware 6.7)
- No further dependencies

## Installation

### Option 1: Release ZIP (recommended)

1. Download the latest ZIP from [GitHub Releases](https://github.com/ioso71/sw6-specialblocks/releases).
2. In the Shopware admin, go to **Extensions > My extensions > Upload extension**, then install and activate it.

Or via the console: unzip into `custom/plugins/`, then

```bash
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/console theme:compile
bin/console cache:clear
```

### Option 2: Composer

The package is available on [Packagist](https://packagist.org/packages/wendelken/special-blocks). Composer installs the source from GitHub, so the administration has to be built afterwards:

```bash
composer require wendelken/special-blocks
bin/console plugin:refresh
bin/console plugin:install --activate SpecialBlocks
bin/build-administration.sh
bin/console theme:compile
bin/console cache:clear
```

### Option 3: Git (for developers)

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

## Usage

1. In the admin, open **Content > Shopping Experiences** and create or edit a layout.
2. Add a block and use **Replace element** to pick one of the four Special Blocks elements.
3. Configure the element via the cog icon.
4. Save. Done.

### Settings per element

**Video:** video file (a "Video" media folder is created on install), autoplay, controls, muted, loop, width and height.

**Table:** header row, rows, style (Default, Primary, Dark), striped rows, borders, header on/off.

**Opening hours:** times per day (morning/afternoon), closed days, table or list layout, status indicator, 12h/24h. Status colors are set in the plugin configuration.

**HTML/Twig code:** separate tabs for HTML, CSS (wrapped in `<style>`) and JavaScript (wrapped in `<script>`), plus a toggle for Twig rendering.

### Notes

**Opening hours and caching:** the "open/closed" status is calculated on the server when the page is rendered, using the server time zone. If the page is served from Shopware's HTTP cache, the status stays as it was when the page was cached. Keep the cache lifetime of pages with this element short, or accept a slightly outdated status.

**Video autoplay:** browsers only allow autoplay for muted videos. Enable "Muted" together with "Autoplay".

**Code element and security:** the HTML, CSS and JavaScript of the code element are output unescaped. Only let trusted users edit Shopping Experiences.

**Styling:** the storefront styles are compiled with your theme (`base.scss`). After an update, recompile the theme (`bin/console theme:compile`) if the elements look unstyled.

**Twig sandbox:** Twig code in the code element only has access to `page` and `context` and to Twig's core tags, filters and functions. Shopware-specific functions such as `seoUrl()` or `asset()` are not available.

## Updating and uninstalling

**Update:** install the new ZIP over the old one (or `git pull` for Git installs), then run `bin/console plugin:update SpecialBlocks`, `bin/console theme:compile` and `bin/console cache:clear`. Git and Composer installs also need `bin/build-administration.sh` (for Composer: `composer update wendelken/special-blocks` first).

**Uninstall:** when you uninstall without choosing to keep the data, the plugin removes the "Video" media folder. The video files themselves are not deleted by the plugin and stay in the media library. Your saved layouts keep the element data.

## Troubleshooting

**Elements don't show up in the admin:** clear the cache (`bin/console cache:clear`); for Git installs, rebuild the administration (`bin/build-administration.sh`).

**Element doesn't render in the storefront:** make sure the layout is saved and assigned to the page, and check the logs in `var/log/`.

**"Class AbstractCmsBlockResolver not found":** the plugin requires Shopware 6.7.

## Contributing

Please report bugs and feature requests as a [GitHub issue](https://github.com/ioso71/sw6-specialblocks/issues), including Shopware version, PHP version, theme and steps to reproduce. Pull requests are welcome.

See the [changelog](Changelog.md) for all changes.

## Development

This plugin was developed with the assistance of Claude Code (Anthropic). The code is reviewed and tested by the author on a Shopware 6.7 test system.

## License

[MIT](LICENSE): free to use, modify and distribute, provided the copyright notice is kept.

---

**Author:** Wendelken Dienstleistungen · [wendelken.net](https://wendelken.net)

If this plugin helps you, a ⭐ on GitHub helps others find it. And if you like, buy me a coffee ☕

<a href="https://www.buymeacoffee.com/mwendelken" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/default-orange.png" alt="Buy Me A Coffee" height="41" width="174"></a>
