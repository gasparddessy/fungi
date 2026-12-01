<?php
/**
 * Template helpers: URLs, WPML switcher, farm address.
 * Language structure is owned by WPML (FR/NL/EN). Tour & Taxis is never
 * translated; the NL street line is Havenlaan (guide sections 5 and 10).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function refungi_child_current_language() {
	if ( defined( 'ICL_LANGUAGE_CODE' ) && ICL_LANGUAGE_CODE ) {
		return (string) ICL_LANGUAGE_CODE;
	}
	$locale = get_locale();
	return $locale ? substr( $locale, 0, 2 ) : 'fr';
}

function refungi_child_current_locale() {
	$map = array( 'fr' => 'fr-BE', 'nl' => 'nl-BE', 'en' => 'en-IE' );
	$lang = refungi_child_current_language();
	return isset( $map[ $lang ] ) ? $map[ $lang ] : 'fr-BE';
}

function refungi_child_asset( $relative ) {
	return get_stylesheet_directory_uri() . '/assets/' . ltrim( $relative, '/' );
}

/**
 * True on WooCommerce cart, checkout (incl. order-received / order-pay
 * endpoints) and my-account pages, in every WPML language, because the
 * check uses WooCommerce page assignment rather than URL slugs.
 * These pages must never get the legal-article layout, the no-vt link
 * interceptor, or other mockup chrome that could touch bpost Shipping
 * Manager, Stripe, PayPal/WooPayments widgets or account navigation.
 */
function refungi_child_is_commerce_page() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return false;
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return true;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return true;
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return true;
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) {
		return true;
	}
	return false;
}

/**
 * Resolve a refugi destination without hardcoding .html or any future
 * slug change (guide section 3 proposals vs live slugs in plan notes).
 * Falls back home so a missing page never 404s from chrome links.
 */
function refungi_child_page_url( $key ) {
	$slugs = array(
		// Dedicated La box page only. Shop slugs (boutique/shop/winkel)
		// are deliberately absent: the live shop page exists and would
		// win over the product fallback below, sending CTAs to the
		// catalog instead of the kit product page.
		'box'    => array( 'la-box', 'de-box', 'the-box' ),
		'projet' => array( 'notre-projet', 'ons-project', 'our-project', 'projet', 'project' ),
		'visites' => array( 'visites', 'bezoeken', 'visits', 'visites-guidees', 'guidedtours', 'rondleidingen' ),
		'legal'  => array( 'mentions-legales', 'wettelijke-vermeldingen', 'legal-notices' ),
		'cgv'    => array( 'cgv', 'algemene-verkoopsvoorwaarden', 'gsc', 'conditions-generales-de-vente', 'terms-of-sale' ),
	);
	if ( 'cart' === $key && function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}
	if ( 'checkout' === $key && function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	if ( 'shop' === $key && function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	// La box destination is the product itself, so CTAs land where
	// woocommerce/single-product.php applies. Resolve the product
	// before any page slug: a dedicated page is only a fallback for
	// when WooCommerce has no published product yet.
	if ( 'box' === $key && class_exists( 'WooCommerce' ) ) {
		$products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			)
		);
		if ( ! empty( $products ) ) {
			return get_permalink( $products[0] );
		}
	}
	if ( isset( $slugs[ $key ] ) ) {
		foreach ( $slugs[ $key ] as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page instanceof WP_Post ) {
				return get_permalink( $page );
			}
		}
	}
	return home_url( '/' );
}

function refungi_child_box_product() {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) ) {
		return null;
	}
	$found = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 1,
			'orderby' => 'menu_order',
			'order'   => 'ASC',
		)
	);
	return ! empty( $found ) ? $found[0] : null;
}

/**
 * Footer language switcher: WPML active languages when available.
 * Renders FR / NL / EN pills matching the mockup footer switcher.
 */
function refungi_child_language_switcher() {
	$langs = array();
	if ( function_exists( 'apply_filters' ) ) {
		$wpml = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		if ( is_array( $wpml ) && ! empty( $wpml ) ) {
			foreach ( $wpml as $code => $lang ) {
				$langs[] = array(
					'code'   => isset( $lang['language_code'] ) ? $lang['language_code'] : $code,
					'url'    => isset( $lang['url'] ) ? $lang['url'] : '',
					'active' => ! empty( $lang['active'] ),
					'label'  => strtoupper( substr( (string) $code, 0, 2 ) ),
					'name'   => isset( $lang['native_name'] ) ? $lang['native_name'] : strtoupper( (string) $code ),
				);
			}
		}
	}
	if ( empty( $langs ) ) {
		return;
	}
	echo '<nav class="lang-switch" aria-label="' . esc_attr__( 'Langue', 'refungi-child' ) . '">';
	foreach ( $langs as $lang ) {
		if ( '' === $lang['url'] ) {
			continue;
		}
		$current = $lang['active'] ? ' aria-current="page"' : '';
		printf(
			'<a href="%1$s" hreflang="%2$s" lang="%2$s" aria-label="%3$s" data-lang-link%4$s>%5$s</a>',
			esc_url( $lang['url'] ),
			esc_attr( $lang['code'] ),
			esc_attr( $lang['name'] ),
			$current,
			esc_html( $lang['label'] )
		);
	}
	echo '</nav>';
}

/**
 * Farm address lines. NL uses Havenlaan / Brussel; other languages use
 * Avenue du Port / Bruxelles. Tour & Taxis is never translated.
 */
function refungi_child_farm_address_lines() {
	if ( 'nl' === refungi_child_current_language() ) {
		return array( 'Tour & Taxis', 'Havenlaan 86C/99', '1000 Brussel' );
	}
	return array( 'Tour & Taxis', 'Avenue du Port 86C/99', '1000 Bruxelles' );
}

function refungi_child_maps_url() {
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Avenue du Port 86C, 1000 Bruxelles' );
}
