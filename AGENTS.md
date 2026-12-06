# Fill It Up (for WordPress) — Agent Context

## Overview
- **Plugin**: Fill It Up (for WordPress) v2.0.0
- **Owner / Copyright**: Nuevvo Webware P.C. (Copyright 2010–2026)
- **Repository**: `https://github.com/fevangelou/fill-it-up-for-wordpress` (`master` branch)
- **Main Plugin File**: `fill-it-up.php`

## Architecture & Conventions
- **PHP**: Target PHP `7.4` through `8.6` (`declare(strict_types=1);`, typed properties/methods, PSR-12 enforced via `.php-cs-fixer.dist.php`).
- **PHP CS Fixer**: `~/.config/composer/vendor/bin/php-cs-fixer fix --verbose` (remove `.php-cs-fixer.cache` before committing).
- **Frontend**: Pure Vanilla JS (`admin/assets/js/fillitup.js`, zero jQuery) and modern CSS Grid/Flexbox (`admin/assets/css/fillitup.css`) in a Shadcn/Vercel aesthetic.
- **Translations**: Stored as a PHP associative array in `languages/en.php` and loaded via `fillitup_t($key, ...$args)` in `fill-it-up.php`.
- **Sample Data & Media**:
  - 75 bundled `1920x1280` `.webp` images in `sample-data/images/<category>/` + `sample-data/definitions.json`.
  - Settings submenu (`fillitup-settings`) under the main **Fill It Up** sidebar menu supports `bundled`, `picsum` (Lorem Picsum WebP API), and `custom_url` (`.json`).
  - User avatars are fetched from `https://this-person-does-not-exist.com` and served via `pre_get_avatar_data`.
  - Generated posts, attachments, newly created terms, and users are tagged with `_fillitup_generated = '1'` meta so `FillItUpController::clear()` can restore the site to its pre-generation state.

## Pending Handoff Tasks
1. Remove the legacy preview screenshot `admin/assets/images/kdk_fill_it_up_preview_20200122.png` and add a new v2.0 screenshot at `admin/assets/images/fill-it-up-preview-v2.0.webp` (and reference it in `README.md` if desired).
2. Run `~/.config/composer/vendor/bin/php-cs-fixer fix --verbose`, remove `.php-cs-fixer.cache`, and run `php -l` on all PHP files.
3. Commit and push the latest changes (including the Settings saved alert fix, `languages/en.php`, and `AGENTS.md`) to `origin master`.
