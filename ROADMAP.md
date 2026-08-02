# Roadmap

Working plan for the Casa Luna core functionality plugin. Ordered by what blocks
what, not by size. Items are struck from the list when they ship, not archived.

Status: the plugin loads three feature files, `composer lint` exits clean, and
the release pipeline has produced its first artifact — `v1.4.0-rc.0`, installed
and running on the live site. **The update path itself is still unproven**: no
install has yet moved from one version to a newer one.

## Recently shipped

- Removed three non-functional GitHub-updater implementations, the external
  `info.json` builder, and the tag-triggered release workflow that fed them
  ([#5](https://github.com/Herm71/casaluna-core-functionality/pull/5))
- Rebuilt the release pipeline on `commit-and-tag-version` + GitHub Actions +
  [plugin-update-checker](https://github.com/YahnisElsts/plugin-update-checker)
  ([#6](https://github.com/Herm71/casaluna-core-functionality/issues/6))
- Version drift closed: `wp-plugin-version-updater.js` keeps the `Version:`
  header in step with `package.json`
- Relicensed to GPL-2.0-only with a real `LICENSE` file, replacing the
  inaccurate `ISC` in `package.json`
- Added `phpcs.xml`; deleted two dormant files; `composer lint` went from
  unrunnable to 0 violations
- Revoked the GitHub token that had been committed to history
- Cut `v1.4.0-rc.0` — the workflow ran, the zip shipped `vendor/` with no dev
  dependencies (192K), the plugin header carried the `1.4.0-rc.0` prerelease
  suffix correctly, and the RC installed on the live site with PUC's
  "Check for updates" link present

## Next: prove the update path works

Installing is proven. Updating is not — an install has never moved from one
version to a newer one, which is the part that actually matters and the part
every previous attempt got wrong.

- [ ] **Apply an update in anger.** Cut `v1.4.0-rc.1` and, on the site running
      `rc.0`, use "Check for updates" to find and install it. Confirm afterwards
      that `vendor/` survived the upgrade — if PUC ever falls back to the source
      tarball, the update will appear to succeed and leave behind a plugin that
      can never update again.
- [ ] **Then cut `v1.4.0` proper** and confirm a site on `rc.1` is offered the
      stable release. `version_compare()` treats `1.4.0-rc.1 < 1.4.0`, so this
      should work, but it is worth seeing once.
- [x] ~~Decide the version number~~ — went with `1.4.0`, a minor bump.
- [ ] **Add the missing plugin headers.** `plugin.php` declares no
      `Requires at least:`, no `Requires PHP:`, and no `Update URI:`. The first
      two mean WordPress cannot warn before a bad install. The third matters
      more than it looks: `general.php` used to hand-roll protection against
      wordpress.org serving updates for a same-named plugin, and it was deleted
      with the old updater. `Update URI:` is the supported replacement
      (WP 5.8+). PUC does not set it, so nothing covers this today.
- [ ] **Watch the first non-RC release.** `v1.4.0-rc.0` was published with
      `prerelease: false` and so became GitHub's "Latest" — meaning it was
      offered to production as a normal update. The workflow now sets
      `prerelease` from the tag name, so verify the next `-rc.` tag lands as a
      pre-release and the next plain `v*.*.*` tag does not.
- [ ] **Reconcile the declared WordPress minimum.** `phpcs.xml` asserts
      `minimum_wp_version` 6.0; the old release metadata claimed 5.6; the plugin
      header claims nothing. Pick one and make all three agree.

## Soon

- [ ] **Re-add a PHP hook to `lint-staged`.** It was deliberately left out while
      `composer lint` was unreliable. That reason is gone. Note `phpcbf` exits 1
      whenever it fixes something, so a `lint-fix` hook needs `|| true` or it
      will read as a failure.
- [ ] **Run `composer lint` in CI.** It only runs locally today, so nothing stops
      a lint regression from reaching `main`.
- [ ] **Prune the dead npm scripts.** `build`, `start`, `start:hot` and
      `format:src` all target a `src/` directory that does not exist, and `main`
      points at `build/index.js`, which does not exist either. `zip` invokes
      `wp-scripts build` for no reason. Either add a `src/` or drop them.
- [ ] **Tighten the Content-Security-Policy.** It currently allows `http://*`
      alongside `'unsafe-inline'` and `'unsafe-eval'` in `default-src`, which is
      close to no policy at all for script execution. Removing `http://*` is the
      cheap win; dropping the `unsafe-*` values needs GTM to be reworked around
      a nonce and should be measured against what actually breaks.

## Later / undecided

- [ ] **Testing.** There is no test suite and no obvious seam for one — the
      plugin is three files of hooks with no pure logic. `php -l` plus `phpcs`
      may genuinely be proportionate here. Worth revisiting only if this grows.
- [ ] **Decide the fate of the `GitHub Plugin URI` header.** Left in `plugin.php`
      from the removed update attempts. Inert unless a third-party updater reads
      it. Remove it, or keep it deliberately and say why.
- [ ] **Hardcoded GTM container ID.** `GTM-5B45RKN` is inline in `gtm.php`. Fine
      for a single-site plugin; a constant or filter would be better if this is
      ever reused.
- [ ] **`CHANGELOG.md` history.** Entries before `1.3.0` were generated by
      `standard-version`. `commit-and-tag-version` picks up from here; the older
      entries are kept as-is and are not being backfilled.

## Decided against

- **Reviving any of the deleted updaters.** See PR #5 for what each one was and
  why it was broken. Start from PUC, not from those.
- **Rewriting git history to purge the leaked token.** It was revoked at the
  provider on 2026-08-02, so the string is inert. A force-push across a public
  repo costs more than it buys.
- **Shipping `vendor/` in git.** It stays gitignored; CI installs it with
  `composer install --no-dev` before packaging.
