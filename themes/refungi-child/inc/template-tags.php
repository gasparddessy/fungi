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
 * Resolve a refugi destination without hardcoding .html or any future
 * slug change (guide section 3 proposals vs live slugs in plan notes).
 * Falls back home so a missing page never 404s from chrome links.
 */
function refungi_child_page_url( $key ) {
	$slugs = array(
		'box'    => array( 'la-box', 'de-box', 'the-box', 'boutique', 'shop', 'winkel' ),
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
	if ( isset( $slugs[ $key ] ) ) {
		foreach ( $slugs[ $key ] as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page instanceof WP_Post ) {
				return get_permalink( $page );
			}
		}
	}
	// Product page: first published product is the La box destination
	// until a dedicated page exists. Price/name stay WooCommerce data.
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
