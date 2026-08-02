# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A single-site WordPress "core functionality" plugin for [casalunayelapa.com](https://casalunayelapa.com). Its purpose is to hold site behavior (post types, shortcodes, security headers, analytics) that must survive a theme change. It is not distributed on wordpress.org.

**There is currently no self-update mechanism.** Three competing GitHub-updater implementations, the external `info.json` builder, and the tag-triggered release workflow were all removed on the `4-fix-updater-and-tooling` branch (see issue #4) — none of them actually worked. A replacement approach is planned but not yet implemented. Do not resurrect the deleted files; check with the maintainer before adding update logic.

## Commands

```bash
npm i && composer install   # setup (both are required)

composer lint               # phpcs
composer lint-fix           # phpcbf --extensions=php .
npm run format              # wp-scripts format (Prettier, @wordpress/prettier-config)
npm run lint:js             # wp-scripts lint-js
npm run lint:style          # wp-scripts lint-style

npm run zip                 # wp-scripts build && wp-scripts plugin-zip -> casaluna-core-functionality.zip
php -l plugin.php           # there is no test suite; syntax-check changed PHP files
```

There are no tests; `npm test` runs `lint-staged` over staged JS only. `composer lint` reads [phpcs.xml](phpcs.xml), which supplies its own `<file>.</file>` because the script passes no path, and excludes `vendor/`, `node_modules/`, and `build/`. The configured global prefix is `casaluna` (plus `CL_DIR`) — WPCS rejects prefixes shorter than three characters outright, so do not shorten it.

There is no `src/` directory, so `wp-scripts build` is a no-op. Packaging is driven entirely by the `files` array in [package.json](package.json), which **must** keep `vendor` in it — see below.

## Architecture

[plugin.php](plugin.php) is the only entry point. It defines `CL_DIR` and then does a guarded `include_once` of each feature file in [lib/functions/](lib/functions/). There is no autoloader, no bootstrap class, and no activation/deactivation hooks — each included file registers its own `add_action`/`add_filter` calls at load time.

Every file in `lib/functions/` is loaded — `disable-xmlrpc.php`, `security-headers.php`, `gtm.php`. There is no dormant code left; `post-types.php` and `shortcodes.php` were deleted rather than left commented out. Keep it that way: add features as loaded files, not as commented-out includes.

Function names are prefixed `casaluna_`; docblocks use `@package Casaluna_Custom_Functionality`.

### Versioning and distribution

`commit-and-tag-version` bumps the version, writes [CHANGELOG.md](CHANGELOG.md) from Conventional Commits, and tags. Its `bumpFiles` config covers `package.json`, `package-lock.json`, and — via [wp-plugin-version-updater.js](wp-plugin-version-updater.js) — the `Version:` header in plugin.php, which is what WordPress actually reads. Pushing a `v*.*.*` tag triggers [.github/workflows/release.yml](.github/workflows/release.yml), which packages the zip and attaches it to a GitHub release.

Updates are delivered by [plugin-update-checker](https://github.com/YahnisElsts/plugin-update-checker) (PUC v5, a Composer *runtime* dependency), wired up in [plugin.php](plugin.php) and pointed at this repo's releases.

**The single most important invariant: `vendor/` must reach the released zip.** `vendor/` is gitignored, so the release workflow runs `composer install --no-dev` before packaging, and `vendor` is listed in the `files` array. If either is dropped, the plugin still installs and runs — the update checker is behind a `file_exists()` guard — but it silently loses the ability to ever update itself again, discoverable only when the *next* release fails to appear. The workflow's "Verify update checker is bundled" step exists to fail the build instead. Do not remove it.

PUC is configured with `REQUIRE_RELEASE_ASSETS` for the same reason: the default preference falls back to GitHub's source tarball, which has no `vendor/`.

`wp-scripts plugin-zip` writes files at the archive root with no top-level folder. That is fine — WordPress derives the install directory from the zip filename, and PUC additionally hooks `upgrader_source_selection` to correct it.

### Security headers / CSP

[security-headers.php](lib/functions/security-headers.php) sets the full header set (including a long `Content-Security-Policy`) via the `wp_headers` filter, front-end only (`! is_admin()`). Any new third-party script — analytics, embeds, fonts, CDN — needs its host added to that CSP string or it will be blocked. The GTM container ID in [gtm.php](lib/functions/gtm.php) is hardcoded (`GTM-5B45RKN`) and its domain is already allowed in the policy.

## Known issues

- **A revoked GitHub token remains in git history.** It lived in `lib/functions/casaluna-info-json-builder.php`, added in `03cb859` and deleted on this branch. The token was revoked at GitHub on 2026-08-02, so the string in history is inert and no history rewrite is needed. Noted here only so a future secret-scanning hit on `03cb859` is recognizable as already handled.
- Indentation is inconsistent across `lib/functions/` (tabs vs. 4 spaces) despite [.editorconfig](.editorconfig) specifying tabs. `composer lint` reports ~116 errors / 24 warnings, most of them this sort of formatting noise and most auto-fixable with `composer lint-fix`. Nobody has run it wholesale yet, so expect a large diff if you do.
- Watch for `<?` short open tags in any PHP added here. Neither `php -l` nor phpcs will error on one — the file parses as inline HTML, and phpcs reports `Internal.NoCodeFound`, so a broken file looks *clean* rather than failing. A file deleted for exactly this reason was `shortcodes.php`.
