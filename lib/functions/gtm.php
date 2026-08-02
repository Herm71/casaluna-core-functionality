<?php
/**
 * Google Tag Manager
 *
 * This file contains the functions necessary to add the casaluna Google Analytics and Tag Manager snippets to the site.
 *
 * @package   Casaluna_Custom_Functionality
 * @since     1.0.0
 * @link      https://github.com/Herm71/casaluna-core-functionality.git
 * @author    Jason Chafin
 * @copyright Copyright (c) 2023, Blackbird Consulting
 * @license   http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

add_action( 'wp_head', 'casaluna_google_tag_manager_head', -1 );
add_action( 'wp_body_open', 'casaluna_google_tag_manager_body', -1 );

/**
 * Prints the Google Tag Manager container snippet.
 *
 * Hooked to wp_head at priority -1 so it lands as early in the <head> as
 * possible, per GTM's installation guidance.
 *
 * @since 1.0.0
 *
 * @return void
 */
function casaluna_google_tag_manager_head() {
	?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-5B45RKN');</script>
	<!-- End Google Tag Manager -->
	<?php
}

/**
 * Prints the Google Tag Manager noscript fallback.
 *
 * Hooked to wp_body_open, so it only fires on themes that call that action.
 *
 * @since 1.0.0
 *
 * @return void
 */
function casaluna_google_tag_manager_body() {
	?>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5B45RKN"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<?php
}

