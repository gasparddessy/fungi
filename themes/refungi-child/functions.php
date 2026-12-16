<?php
/**
 * Refungi child theme.
 *
 * Mockup preparation (Dimitri design): header/footer, home, Notre
 * projet, Visites and La box templates plus a visual WooCommerce layer.
 * The theme is not activated by deploying it; production keeps its
 * currently active theme until an explicit switch (see repo README).
 * Live prices, bpost shipping and Stripe/bank-transfer payments are
 * never changed by this theme code.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/setup.php';
require_once get_stylesheet_directory() . '/inc/i18n.php';
require_once get_stylesheet_directory() . '/inc/template-tags.php';
require_once get_stylesheet_directory() . '/inc/enqueue.php';
require_once get_stylesheet_directory() . '/inc/woocommerce.php';
require_once get_stylesheet_directory() . '/inc/farm-pickup.php';
require_once get_stylesheet_directory() . '/inc/visite-request.php';

/**
 * Enqueue Bridge's compiled stylesheet once.
 *
 * Reuses the handle Bridge already registered when its src is
 * css/stylesheet.min.css. Otherwise loads that file directly if it exists.
 *
 * @param string|null $version Parent theme version.
 * @return string Handle to depend on, or an empty string when the file is absent.
 */
function refungi_child_enqueue_bridge_stylesheet( $version ) {
	$relative = '/css/stylesheet.min.css';
	$handle   = refungi_child_find_style_handle( $relative );

	if ( $handle !== '' ) {
		wp_enqueue_style( $handle );
		return $handle;
	}

	if ( ! file_exists( get_template_directory() . $relative ) ) {
		return '';
	}

	wp_enqueue_style(
		'refungi-bridge-stylesheet',
		get_template_directory_uri() . $relative,
		array( 'refungi-parent-style' ),
		$version
	);

	return 'refungi-bridge-stylesheet';
}

/**
 * Find a registered stylesheet whose URL ends with $relative.
 *
 * @param string $relative Path suffix such as /css/stylesheet.min.css.
 * @return string
 */
function refungi_child_find_style_handle( $relative ) {
	if ( ! isset( $GLOBALS['wp_styles'] ) || ! ( $GLOBALS['wp_styles'] instanceof WP_Styles ) ) {
		return '';
	}

	$length = strlen( $relative );
	foreach ( $GLOBALS['wp_styles']->registered as $handle => $style ) {
		if ( ! isset( $style->src ) || ! is_string( $style->src ) ) {
			continue;
		}
		if ( strlen( $style->src ) >= $length && substr( $style->src, -$length ) === $relative ) {
			return (string) $handle;
		}
	}

	return '';
}
