# Roadmap

Working plan for the Casa Luna core functionality plugin. Ordered by what blocks
what, not by size. Items are struck from the list when they ship, not archived.

Status: the plugin loads three feature files, `composer lint` exits clean, and
**the release and update path is proven end to end** — `v1.4.0` was released and
applied as an in-dashboard update on the live site, over a copy running
`v1.4.0-rc.0`. That was the piece every previous attempt got wrong.

What remains is hardening and cleanup. Active work is tracked in
[issues](https://github.com/Herm71/casaluna-core-functionality/issues); this
file holds the ordering and the things not worth an issue yet.

## Recently shipped

- Removed three non-functional GitHub-updater implementations, the external
  `info.json` builder, and the tag-triggered release workflow that fed them
  ([#5](https://github.com/Herm71/casaluna-core-functionality/pull/5))
- Rebuilt the release pipeline on `commit-and-tag-version` + GitHub Actions +
  [plugin-update-checker](https://github.com/YahnisElsts/plugin-update-checker)
  ([#6](https://github.com/Herm71/casaluna-core-functionality/issues/6))
- Version drift closed: `wp-plugin-version-updater.js` keeps the `Version:`
  header in step with `package.json`
- Relicensed to GPL-2.0-or-later with a real `LICENSE` file, replacing the
  inaccurate `ISC` in `package.json`
- Added `phpcs.xml`; deleted two dormant files; `composer lint` went from
  unrunnable to 0 violations
- Revoked the GitHub token that had been committed to history
- Cut `v1.4.0-rc.0`, then `v1.4.0` — the workflow ran, the zip shipped `vendor/`
  with no dev dependencies (192K), the plugin header carried the prerelease
  suffix correctly, and **the stable release was applied as an in-dashboard
  update over the RC on the live site**, with PUC's "Check for updates" link
  still present afterwards — confirming `vendor/` survived the upgrade
  ([#10](https://github.com/Herm71/casaluna-core-functionality/issues/10))
- Deleted every merged branch; the repository is `main`-only
- Declared `Requires at least: 6.0`, `Requires PHP: 7.4` and `Update URI:`,
  closing the wordpress.org-hijack gap left when `general.php` was deleted; also
  dropped the inert `GitHub Plugin URI:` header
  ([#11](https://github.com/Herm71/casaluna-core-functionality/issues/11))
- Linting enforced on pull requests and staged PHP; `lint.yml` runs `php -l`,
  phpcs, `lint:js` and `lint:pkg-json` on every PR
  ([#12](https://github.com/Herm71/casaluna-core-functionality/issues/12))
- Pruned the npm scripts targeting a `src/` that never existed, and relicensed
  to GPL-2.0-or-later to match the WordPress ecosystem norm
  ([#13](https://github.com/Herm71/casaluna-core-functionality/issues/13))
- Dropped `http://*` from the CSP and removed a malformed `blob` source that
  had never matched anything; the policy is now built from a directive map
  rather than one 400-character string
  ([#14](https://github.com/Herm71/casaluna-core-functionality/issues/14))

## Next

- [ ] **Confirm which CSP hosts are still used.** `*.siteimproveanalytics.com`,
      `*.netlify.com`, `unpkg.com`, `*.unpkg.com` and the two FontAwesome hosts
      are allowlisted, but nothing in this plugin loads them — they would come
      from the theme, which lives in another repository. Each one that is not
      actually used is a host permitted to run script for no reason. Needs
      checking against the live site's network panel, not guesswork.
- [ ] **Move Google Tag Manager to a nonce.** That is what stands between the
      policy and dropping `'unsafe-inline'` and `'unsafe-eval'`, which are the
      two values doing the most damage to it. GTM injects inline script and
      evaluates tag templates at runtime, so this needs verifying against the
      live site rather than reasoning about.
- [ ] **Split `default-src` into per-type directives.** Only `default-src` is
      declared, so every allowlisted host is permitted for *every* resource
      type — a font CDN can currently serve script. `script-src`, `style-src`,
      `img-src` and `font-src` would narrow that considerably.

## Watch on the next release candidate

Not worth an issue, but easy to forget:

- [ ] **Confirm the `prerelease` flag fires.** `v1.4.0` correctly published as a
      normal release, but that is the trivial branch of
      `contains(github.ref_name, '-rc.')`. No `-rc.` tag has been cut since the
      fix landed, so the true branch has never executed. `v1.4.0-rc.0` predates
      it and is still marked `prerelease=false` on GitHub — meaning it is still
      being offered to any site that checks. Consider editing that release's
      flag by hand.

## Later / undecided

- [ ] **Testing.** There is no test suite and no obvious seam for one — the
      plugin is three files of hooks with no pure logic. `php -l` plus `phpcs`
      may genuinely be proportionate here. Worth revisiting only if this grows.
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
