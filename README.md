# Fill It Up (for WordPress) — v2.0.0

Fill It Up (for WordPress) is a fast, lightweight plugin to mass generate realistic dummy content & users in WordPress for rapid project prototyping.

## What's New in v2.0.0

- **Modern PHP (7.4 – 8.6)**: Strict typing, modern syntax, proper WordPress nonces, capability checks, and input sanitization/output escaping.
- **Bundled 1920px WebP Sample Pack**: 75 high-resolution (`1920×1280`) `.webp` images across 15 curated categories bundled directly with the plugin (~14 MB total), plus optional dynamic fetching from **Lorem Picsum** or a **Custom Remote JSON Definitions URL**.
- **Purpose-Built Data Generator**: Replaced the legacy Faker library with a lightweight, zero-dependency `FillItUpGenerator` class.
- **AI-Generated User Avatars**: Generated users automatically receive unique portrait avatars via [this-person-does-not-exist.com](https://this-person-does-not-exist.com), served seamlessly through WordPress's `get_avatar()` filter.
- **Shadcn-Inspired Admin UI**: Clean, modern interface built with CSS Grid/Flexbox and pure Vanilla JS (zero jQuery), featuring an informative progress bar with elapsed time, estimated time remaining, and a live activity log.
- **Settings Submenu**: Plugin settings now live directly under the **Fill It Up** sidebar menu in WordPress Admin.
- **PSR-12 Compliant**: Formatted and verified with PHP CS Fixer.

## Usage

1. Install and activate **Fill It Up (for WordPress)** in WordPress.
2. Open **Fill It Up → Settings** to choose your preferred image/content source:
   - **Bundled WebP Sample Pack** (default, works offline)
   - **Dynamic Public API (Lorem Picsum)**
   - **Custom Remote Definitions URL (.json)**
3. Open **Fill It Up → Generator**, select the post type, item count, media options, and optional random users, then click **Start Generating**.

## Custom Content Definitions

You can host your own JSON definitions file (see `sample-data/definitions.json` for reference). Each category entry supports `name`, `slug`, `images` (URL to a `.zip` archive of images), `tags`, `media` (oEmbed video URLs), and optional `galleries`.

## License & Credits

Licensed under the GNU/GPL license (https://www.gnu.org/copyleft/gpl.html).

Copyright (c) 2010 - 2026 Nuevvo Webware P.C. All rights reserved.
