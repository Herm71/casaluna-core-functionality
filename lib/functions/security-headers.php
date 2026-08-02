<?php
/**
 * Security Headers
 * This file contains the functions necessary to add security headers to the site.
 * see: https://pantheon.io/docs/wordpress-best-practices#security-headers
 *
 * @package   Casaluna_Custom_Functionality
 * @since     1.0.0
 * @link      https://github.com/Herm71/casaluna-core-functionality.git
 * @author    Jason Chafin
 * @copyright Copyright (c) 2023, Blackbird Consulting
 * @license   http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

/**
 * Adds security headers to front-end responses.
 *
 * Admin requests are skipped: the Content-Security-Policy here is scoped to
 * the front end, and applying it to wp-admin breaks editor functionality.
 *
 * Any new third-party script — analytics, embeds, fonts, CDN — needs its host
 * added to the Content-Security-Policy below or the browser will block it.
 *
 * @since 1.0.0
 *
 * @param  array $headers Headers WordPress is about to send.
 * @return array Headers with the security set applied.
 */
function casaluna_additional_securityheaders( $headers ) {
	if ( ! is_admin() ) {
		$headers['Referrer-Policy']         = 'no-referrer-when-downgrade'; // This is the default value, the same as if it were not set.
		$headers['X-Content-Type-Options']  = 'nosniff';
		$headers['X-XSS-Protection']        = '1; mode=block';
		$headers['Permissions-Policy']      = 'geolocation=(self), microphone=(self), camera=(self)';
		$headers['Content-Security-Policy'] = casaluna_content_security_policy();
		$headers['X-Frame-Options']         = 'SAMEORIGIN';
	}

	return $headers;
}
add_filter( 'wp_headers', 'casaluna_additional_securityheaders' );

/**
 * Builds the Content-Security-Policy header value.
 *
 * Kept as a directive map rather than one long string so a host can be added
 * or removed without re-reading 400 characters of policy. The output is a
 * single header value; the structure is purely for the reader.
 *
 * Every source here is permitted for *all* resource types, because only
 * `default-src` is declared. Splitting into `script-src`, `style-src`,
 * `img-src` and so on would tighten this considerably, but it changes what
 * loads and needs verifying against the live site rather than reasoning.
 *
 * @since 1.4.1
 *
 * @return string Policy value suitable for the Content-Security-Policy header.
 */
function casaluna_content_security_policy() {
	$policy = array(

		/*
		 * 'unsafe-inline' and 'unsafe-eval' are what Google Tag Manager needs:
		 * it injects inline script and evaluates tag templates at runtime.
		 * Removing them means moving GTM to a nonce and confirming nothing it
		 * loads still requires eval — worth doing, but not blind.
		 */
		'default-src'     => array(
			"'self'",
			"'unsafe-inline'",
			"'unsafe-eval'",
			'*.googletagmanager.com',
			'*.google-analytics.com',
			'*.google.com',
			'ajax.googleapis.com',
			'fonts.googleapis.com',
			'fonts.gstatic.com',
			'*.gravatar.com',
			'*.pantheonsite.io',
			'*.siteimproveanalytics.com',
			'use.fontawesome.com',
			'*.fontawesome.com',
			'unpkg.com',
			'*.unpkg.com',
			'*.netlify.com',
			'data:',
		),
		'frame-src'       => array( "'self'", '*.youtube.com', '*.google.com' ),
		'object-src'      => array( "'none'" ),
		'frame-ancestors' => array( "'self'", '*.google.com', '*.youtube.com' ),
	);

	$directives = array();

	foreach ( $policy as $directive => $sources ) {
		$directives[] = $directive . ' ' . implode( ' ', $sources );
	}

	return implode( '; ', $directives );
}
