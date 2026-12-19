<p align="center">
  <img src=".github/assets/banner.svg" alt="NexCode Light — a featherweight, Elementor-first multipurpose WordPress theme" width="100%">
</p>

<h1 align="center">NexCode Light</h1>

<p align="center">
  <strong>A featherweight, Elementor-first multipurpose WordPress theme.</strong><br>
  Fast before you touch a single setting.
</p>

<p align="center">
  <img alt="Version" src="https://img.shields.io/badge/version-1.0.0-e8532b">
  <img alt="WordPress" src="https://img.shields.io/badge/WordPress-6.0%20–%207.1-21759b">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-7.4%2B-777bb4">
  <img alt="Elementor" src="https://img.shields.io/badge/Elementor-ready-92003b">
  <img alt="WooCommerce" src="https://img.shields.io/badge/WooCommerce-ready-7f54b3">
  <img alt="License" src="https://img.shields.io/badge/license-GPL--2.0--or--later-14213d">
</p>

<p align="center">
  <img src="screenshot.png" alt="NexCode Light – Agency starter site" width="860">
</p>

---

## Contents

- [Why NexCode Light](#why-nexcode-light)
- [Features](#features)
- [Performance](#performance)
- [Starter sites](#starter-sites)
- [Blog layouts](#blog-layouts)
- [Installation](#installation)
- [Quick start](#quick-start)
- [Requirements](#requirements)
- [Project structure](#project-structure)
- [Developer notes](#developer-notes)
- [FAQ](#faq)
- [License](#license)

## Why NexCode Light

Most multipurpose themes ship megabytes of CSS and JavaScript and ask you to switch things off afterwards. NexCode Light works the other way round: every page starts with one small stylesheet and one tiny script, and anything else loads only on the pages that use it.

- **No jQuery** on the front end
- **No icon font** – icons are inline SVG
- **No slider or animation library**
- **System fonts by default** – Google Fonts are requested only when you pick one
- Built around **Elementor**: design the header, footer and pages visually, with the free version of the plugin

## Features

### Elementor first

- **Header & Footer Builder** – design headers and footers with Elementor and activate them site wide with one click, or per page. Elementor Pro Theme Builder locations are supported as well.
- **8 site widgets** for Elementor: Site Logo, Nav Menu (with burger and off-canvas panel), Site Search, Copyright, Page Title, Breadcrumb, Posts and Cart Icon (WooCommerce).
- **8 one-click starter sites** – pages, header, footer, menu and color palette.
- Elementor pages run edge to edge automatically; container width and global colors stay in sync with the theme.

### Built-in header and footer

- **9 header layouts**, top bar, sticky ("always" or "show on scroll up") and overlay modes
- Mega menu, four dropdown skins, three mobile menu types (dropdown, off-canvas, fullscreen)
- Footer with **10 widget column layouts**, a call-out bar, **5 bottom bar layouts** and a reveal effect

### Content

- **10 blog layouts** – classic, list (left, right, alternating), minimal, grid, masonry, timeline, land and tiles – each also available as a page template
- Single posts: content width, meta, tags, share links without third-party scripts, author box, four post navigation skins, related posts
- **6 sidebar arrangements** with three sidebar styles and optional sticky sidebar
- **Title bar** with six presets, background image or video, overlay and parallax
- Numbered, previous/next, "load more" and infinite scroll pagination

### Control

- Around 460 Customizer options, grouped as General, Appearance, Header, Blog, Page, Footer and Extras
- **Per-page settings** for layout, title bar, header, footer and colors
- WooCommerce, WPML / Polylang, Contact Form 7, Yoast SEO and Rank Math breadcrumbs supported
- Translation ready; RTL friendly (logical CSS properties throughout)

<p align="center">
  <img src=".github/assets/admin.jpg" alt="Starter sites importer, Customizer and the header builder in Elementor" width="100%">
</p>

## Performance

Measured on a local install with default settings (gzip sizes):

| Asset | Size | Loaded |
| --- | --- | --- |
| `main.min.css` | 8.0 KB | every page |
| `nexcode.min.js` | 2.0 KB | every page, deferred |
| `blog.min.css` | 2.7 KB | post lists and single posts only |
| `widgets.min.css` | 1.3 KB | only when a sidebar or footer widget area is shown |
| `comments.min.css` | 0.9 KB | only when comments are shown |
| `woocommerce.min.css` | 1.0 KB | shop pages only |

A standard page without Elementor: **4 requests, about 18 KB** for HTML, CSS and JavaScript together.

The theme also removes the emoji script, loads block styles only for blocks in use, and skips block editor CSS on pages built with Elementor. Each switch can be turned off in *Customize → Extras → Performance*.

> Pages built with Elementor load Elementor's own assets (including jQuery); that part is outside the theme's control.

## Starter sites

Eight ready-made sites, each with Home, About, Services, Contact and Blog pages, a header and a footer built with Elementor, a menu and a matching palette. Images are neutral placeholders and all copy is sample text.

<p align="center">
  <img src=".github/assets/starter-sites.jpg" alt="Agency, Medical Clinic, Dental Studio, Law Firm, Contractor, Restaurant, SaaS and Portfolio starter sites" width="100%">
</p>

| Agency | Medical Clinic | Dental Studio | Law Firm |
| --- | --- | --- | --- |
| **Contractor** | **Restaurant** | **SaaS** | **Portfolio** |

Import from *Appearance → NexCode Light → Starter Sites*. Importing never deletes existing content.

## Blog layouts

<p align="center">
  <img src=".github/assets/blog-layouts.jpg" alt="Grid, masonry, timeline, tiles, land and zigzag blog layouts" width="100%">
</p>

Choose the default in *Customize → Blog → Blog Page*, or assign a "Blog – …" template to any page.

## Installation

**From the repository**

```bash
cd wp-content/themes
git clone https://github.com/Mostafijemon24/NexCode-Light.git nexcode-light
```

**From a zip**

1. Click **Code → Download ZIP** on this page.
2. Rename the extracted folder to `nexcode-light`.
3. Upload it to `wp-content/themes/` (or zip it again and use *Appearance → Themes → Add New → Upload Theme*).

Then activate **NexCode Light** in *Appearance → Themes*.

## Quick start

1. Install **Elementor** when prompted (optional – needed for the builder and the starter sites).
2. Open *Appearance → NexCode Light → Starter Sites* and import a site, or
3. set things up by hand in *Appearance → Customize*.

**Build a header with Elementor**

1. *Appearance → Header & Footer Builder → Add New*
2. Choose **Header** as the template type and publish.
3. Click **Edit with Elementor** and design it with the NexCode Light widgets.
4. Back in the list, click **Use as site header**.

**Mega menu**

In *Appearance → Menus*, enable "CSS Classes" under Screen Options and give a top-level item the class `mega` (or `mega-2` … `mega-5` for a column count). Its second-level items become column headings.

## Requirements

| | |
| --- | --- |
| WordPress | 6.0 or newer (tested up to 7.1) |
| PHP | 7.4 or newer |
| Elementor | optional, free version is enough |
| WooCommerce | optional |

## Project structure

```
nexcode-light/
├── assets/          CSS, JavaScript and placeholder images (sources and minified files)
├── content/         option definitions – every Customizer setting is declared here
├── core/            framework
│   ├── classes/     options, Customizer, dynamic CSS, meta box, breadcrumb, menu walker
│   ├── compat/      Elementor, WooCommerce and other plugin integrations
│   ├── elementor/   Elementor widgets
│   ├── starter/     starter site definitions and importer
│   └── admin/       Appearance → NexCode Light screen
├── templates/       template parts and page templates
├── languages/       translation template (.pot)
└── style.css        theme header
```

## Developer notes

- Everything is prefixed with `nexcode_` / `NexCode_`; the text domain is `nexcode-light`.
- Options are read with `nexcode_opt( 'option_id' )`; per-page overrides resolve through `nexcode_setting( 'key' )`.
- Add or change options with the `nexcode_option_fields` filter – the Customizer control, default value and generated CSS all follow from the definition.
- Common hooks: `nexcode_before_header`, `nexcode_after_header`, `nexcode_header_tools`, `nexcode_content_top`, `nexcode_content_bottom`, `nexcode_before_footer`, `nexcode_after_footer`.
- Common filters: `nexcode_listing_args`, `nexcode_sidebar_position`, `nexcode_starter_sites`, `nexcode_elementor_widgets`, `nexcode_dynamic_css`.
- Unminified sources are loaded when `SCRIPT_DEBUG` is on.
- Use a child theme for your own changes.

## FAQ

**Does it work without Elementor?**
Yes. The built-in header, footer, blog and page layouts need no plugin. Elementor adds the visual header/footer builder and the starter sites.

**Do I need Elementor Pro?**
No. The header and footer builder works with the free plugin. If you use Elementor Pro, its Theme Builder templates take precedence.

**Will the starter sites slow my site down?**
Starter sites choose Google Fonts to match their style. Set the font families back to "Default" in *Customize → General → Typography* for the fastest result.

**Can I translate it?**
Yes – use `languages/nexcode-light.pot`.

## License

NexCode Light is free software, released under the [GNU General Public License v2 or later](LICENSE).

Icons are drawn after the Feather and Tabler icon sets (MIT). Placeholder images in `assets/img` are released under CC0.

---

<p align="center">Made by <a href="https://github.com/Mostafijemon24">NexCode</a></p>

---

<div align="center">

### Author

**Md Mostafijur Rahman (Mostafij Emon)**<br>
Lead Website Designer &amp; full-stack developer · Dhaka, Bangladesh

[![Portfolio](https://img.shields.io/badge/Portfolio-mostafijemon.com-0D152C?style=flat-square)](https://mostafijemon.com)
[![GitHub](https://img.shields.io/badge/GitHub-Mostafijemon24-181717?style=flat-square&logo=github)](https://github.com/Mostafijemon24)
[![Email](https://img.shields.io/badge/Email-hello%40mostafijemon.com-EA4335?style=flat-square&logo=gmail&logoColor=white)](mailto:hello@mostafijemon.com)

If this project is useful to you, please give it a ⭐. It helps other people find it.

</div>
