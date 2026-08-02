<?php
/**
 * Plugin Name: Casa Luna Core Functionality
 * Plugin URI: https://github.com/Herm71/casaluna-core-functionality.git
 * GitHub Plugin URI: https://github.com/Herm71/casaluna-core-functionality
 * Description: Contains custom functionality. Theme independent.
 * Version: 1.3.0
 * Author: Jason Chafin
 * Author URI: https://github.com/Herm71
 * License: GPL-2.0-only
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 *
 * This program is free software; you can redistribute it and/or modify it under the terms of the GNU
 * General Public License version 2, as published by the Free Software Foundation.  You may NOT assume
 * that you can use any other version of the GPL.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without
 * even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

// Plugin Directory
define('CL_DIR', dirname(__FILE__));

/**
 * Plugin updates via GitHub releases.
 *
 * Only registered where an update can actually be surfaced or applied: the
 * dashboard, WP-Cron, and WP-CLI (`wp plugin update casaluna-core-functionality`).
 * Front-end requests skip it.
 *
 * Deliberately not gated on wp_is_auto_update_enabled_for_type('plugin').
 * That governs unattended background auto-updates only; the update notice and
 * the Update Now button both depend on the check itself running, so gating on
 * it would hide updates from any site that has auto-updates switched off.
 *
 * @see https://github.com/YahnisElsts/plugin-update-checker
 */
$casaluna_update_checker_path = CL_DIR
	. '/vendor/yahnis-elsts/plugin-update-checker/plugin-update-checker.php';

if ( ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) )
	&& file_exists( $casaluna_update_checker_path )
) {
	include_once $casaluna_update_checker_path;

	$casaluna_update_checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
		'https://github.com/Herm71/casaluna-core-functionality/',
		__FILE__,
		'casaluna-core-functionality'
	);

	// Install the release asset (casaluna-core-functionality.zip) and nothing else.
	// The default preference silently falls back to GitHub's source tarball,
	// which ships without vendor/ — installing that would leave the site with a
	// copy of this plugin that can no longer update itself.
	$casaluna_vcs_api = $casaluna_update_checker->getVcsApi();
	$casaluna_vcs_api->enableReleaseAssets(
		'/casaluna-core-functionality\.zip/',
		$casaluna_vcs_api::REQUIRE_RELEASE_ASSETS
	);
}

// Include Customization files:
// Shortcodes.
// if ( file_exists( CL_DIR . '/lib/functions/shortcodes.php' ) ) {
// 	include_once CL_DIR . '/lib/functions/shortcodes.php';
// }

// Disable XMLRPC
if ( file_exists( CL_DIR . '/lib/functions/disable-xmlrpc.php' ) ) {
	include_once CL_DIR . '/lib/functions/disable-xmlrpc.php';
}

// Security Headers
if ( file_exists( CL_DIR . '/lib/functions/security-headers.php' ) ) {
	include_once CL_DIR . '/lib/functions/security-headers.php';
}

// Google Tag Manager
if ( file_exists( CL_DIR . '/lib/functions/gtm.php' ) ) {
	include_once CL_DIR . '/lib/functions/gtm.php';
}
