<?php
/**
 * Asset loading for the mockup design.
 *
 * Order: Bridge parent stylesheet, child header stylesheet, self-hosted
 * Sora (@font-face), mockup style.css, WordPress bridge, WooCommerce
 * visual layer, legacy overrides. No Google Fonts, no mockup cart.js,
 * no mockup lang.js, no mockup consent.js (live cookie banner stays the
 * single banner in v1; GA_ID was empty in the mockup anyway).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function refungi_child_file_ver( $relative ) {
	$path = get_stylesheet_directory() . $relative;
	return file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
}

function refungi_child_enqueue_styles() {
	$theme          = wp_get_theme();
	$parent         = $theme->parent();
	$parent_version = ( $parent instanceof WP_Theme ) ? $parent->get( 'Version' ) : null;
	$deps           = array();

	wp_enqueue_style(
		'refungi-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		$parent_version
	);
	$deps[] = 'refungi-parent-style';

	$bridge_main = refungi_child_enqueue_bridge_stylesheet( $parent_version );
	if ( $bridge_main !== '' ) {
		$deps[] = $bridge_main;
	}

	wp_enqueue_style( 'refungi-child-style', get_stylesheet_uri(), $deps, $theme->get( 'Version' ) );

	wp_enqueue_style(
		'refungi-fonts',
		get_stylesheet_directory_uri() . '/assets/css/fonts.css',
		array( 'refungi-child-style' ),
		refungi_child_file_ver( '/assets/css/fonts.css' )
	);
	wp_enqueue_style(
		'refungi-design',
		get_stylesheet_directory_uri() . '/assets/css/style.css',
		array( 'refungi-fonts' ),
		refungi_child_file_ver( '/assets/css/style.css' )
	);
	wp_enqueue_style(
		'refungi-wordpress',
		get_stylesheet_directory_uri() . '/assets/css/wordpress.css',
		array( 'refungi-design' ),
		refungi_child_file_ver( '/assets/css/wordpress.css' )
	);

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'refungi-woocommerce',
			get_stylesheet_directory_uri() . '/assets/css/woocommerce.css',
			array( 'refungi-wordpress' ),
			refungi_child_file_ver( '/assets/css/woocommerce.css' )
		);
	}

	wp_enqueue_style(
		'refungi-child-overrides',
		get_stylesheet_directory_uri() . '/assets/css/overrides.css',
		array( 'refungi-wordpress' ),
		refungi_child_file_ver( '/assets/css/overrides.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'refungi_child_enqueue_styles', 20 );

function refungi_child_enqueue_scripts() {
	$theme_uri = get_stylesheet_directory_uri();
	$is_wc     = class_exists( 'WooCommerce' );

	wp_enqueue_script(
		'refungi-i18n',
		$theme_uri . '/assets/js/i18n.js',
		array(),
		refungi_child_file_ver( '/assets/js/i18n.js' ),
		true
	);
	wp_localize_script(
		'refungi-i18n',
		'RefungiL10n',
		array(
			'lang'        => refungi_child_current_language(),
			'locale'      => refungi_child_current_locale(),
			'root'        => trailingslashit( $theme_uri ),
			'cartUrl'     => $is_wc && function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'checkoutUrl' => $is_wc && function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
			// Commerce pages (cart/checkout/account, any language) are
			// excluded from the no-vt link interceptor in main.js.
			'isCommerce'  => refungi_child_is_commerce_page(),
			// JS-created strings, FR source keys (mockup js/i18n.js).
			// WPML String Translation overrides win when present;
			// inc/i18n.php provides the NL/EN fallback dictionary.
			'strings'     => function_exists( 'refungi_child_js_strings' ) ? refungi_child_js_strings() : array(),
		)
	);

	wp_enqueue_script(
		'refungi-main',
		$theme_uri . '/assets/js/main.js',
		array( 'refungi-i18n' ),
		refungi_child_file_ver( '/assets/js/main.js' ),
		true
	);

	if ( $is_wc && function_exists( 'is_front_page' ) && is_front_page() && wp_script_is( 'wc-add-to-cart', 'registered' ) ) {
		// WooCommerce's own AJAX add-to-cart handler for the home kit
		// CTA (.ajax_add_to_cart in front-page.php). This is a
		// WooCommerce core handle, not the mockup cart.js.
		wp_enqueue_script( 'wc-add-to-cart' );
	}

	if ( $is_wc ) {
		$mini_cart_ver  = refungi_child_file_ver( '/assets/js/mini-cart.js' );
		$mini_cart_args = version_compare( get_bloginfo( 'version' ), '6.3', '>=' )
			? array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
			: true;
		wp_enqueue_script(
			'refungi-mini-cart',
			$theme_uri . '/assets/js/mini-cart.js',
			array( 'jquery', 'refungi-i18n', 'wc-cart-fragments' ),
			$mini_cart_ver,
			$mini_cart_args
		);
		// Keep an inline before-script between wc-cart-fragments and
		// refungi-mini-cart so W3TC Auto-Minify splits them out of the
		// cached 0.2.4 bundle URL (45cf2.js, max-age=31536000) and keeps
		// defer execution order after wc-add-to-cart (bce91.js).
		wp_add_inline_script(
			'refungi-mini-cart',
			'window.RefungiMiniCartVer=' . wp_json_encode( wp_get_theme()->get( 'Version' ) ) . ';',
			'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'refungi_child_enqueue_scripts', 20 );

/**
 * Favicon fallback: WordPress Site Icon wins when set (Settings >
 * General). Otherwise serve the mockup favicon files from the theme
 * (guide section 9). No hardcoded production URL.
 */
function refungi_child_favicon_fallback() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$uri = esc_url( get_stylesheet_directory_uri() );
	echo '<link rel="icon" href="' . $uri . '/assets/icons/favicon.ico" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . $uri . '/assets/icons/favicon.svg" type="image/svg+xml">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . $uri . '/assets/icons/apple-touch-icon.png">' . "\n";
}
add_action( 'wp_head', 'refungi_child_favicon_fallback', 2 );

/**
 * Early js class (same behaviour as the mockup head snippet).
 * The no-vt fallback class is never added on WooCommerce cart,
 * checkout or account pages: main.js uses it to intercept same-origin
 * link clicks with a 300ms delayed navigation, and nothing may delay
 * or re-route clicks around bpost, Stripe or account widgets there.
 */
function refungi_child_js_class() {
	echo "<script>document.documentElement.classList.add('js');";
	if ( ! refungi_child_is_commerce_page() ) {
		echo "if(!('onpagereveal' in window))document.documentElement.classList.add('no-vt');";
	}
	echo "</script>\n";
}
add_action( 'wp_head', 'refungi_child_js_class', 1 );

/**
 * Drop Bridge's enqueued Google Fonts (Raleway / Source Sans Pro) so the
 * child theme's self-hosted Sora stylesheet stays the single webfont.
 *
 * @param string|false $src    Stylesheet URL.
 * @param string       $handle Registered handle.
 * @return string|false
 */
function refungi_child_strip_bridge_google_fonts( $src, $handle ) {
	unset( $handle );
	if ( is_string( $src ) && false !== strpos( $src, 'fonts.googleapis.com' ) && ( false !== strpos( $src, 'Raleway' ) || false !== strpos( $src, 'Source+Sans+Pro' ) ) ) {
		return false;
	}
	return $src;
}
add_filter( 'style_loader_src', 'refungi_child_strip_bridge_google_fonts', 20, 2 );
