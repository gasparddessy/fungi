<?php
/**
 * Template helpers: URLs, kit product resolver, template routing,
 * Bookly extractor, WPML switcher, farm address.
 * Language structure is owned by WPML (FR/NL/EN). Tour & Taxis is never
 * translated; the NL street line is Havenlaan (guide sections 5 and 10).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function refungi_child_current_language() {
	if ( function_exists( 'apply_filters' ) ) {
		$wpml_lang = apply_filters( 'wpml_current_language', null );
		if ( is_string( $wpml_lang ) && '' !== $wpml_lang && 'all' !== $wpml_lang ) {
			return substr( $wpml_lang, 0, 2 );
		}
	}
	if ( defined( 'ICL_LANGUAGE_CODE' ) && ICL_LANGUAGE_CODE ) {
		return substr( (string) ICL_LANGUAGE_CODE, 0, 2 );
	}
	$locale = get_locale();
	return $locale ? substr( $locale, 0, 2 ) : 'fr';
}

function refungi_child_current_locale() {
	$map  = array( 'fr' => 'fr-BE', 'nl' => 'nl-BE', 'en' => 'en-IE' );
	$lang = refungi_child_current_language();
	return isset( $map[ $lang ] ) ? $map[ $lang ] : 'fr-BE';
}

function refungi_child_asset( $relative ) {
	return get_stylesheet_directory_uri() . '/assets/' . ltrim( $relative, '/' );
}

/**
 * Studio box photo. Dutch pages use the NL print; French and English
 * keep the French files. Lifestyle shots are not in this map.
 *
 * @param string $file Path under assets/, French filename.
 * @return string
 */
function refungi_child_box_photo( $file ) {
	$dutch = array(
		'img/packshot.jpg'  => 'img/packshot-nl.jpg',
		'img/galerie-2.jpg' => 'img/galerie-2-nl.jpg',
		'img/galerie-3.jpg' => 'img/galerie-3-nl.jpg',
		'img/galerie-4.jpg' => 'img/galerie-4-nl.jpg',
	);
	if ( 'nl' === refungi_child_current_language() && isset( $dutch[ $file ] ) ) {
		$file = $dutch[ $file ];
	}
	return refungi_child_asset( $file );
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
 * Resolve the published WooCommerce kit product ID for a language.
 * Targets live FR product ID 2981 (WPML NL 3875, EN 52055) rather than
 * querying menu_order=0 (which returned 404/workshop/mug entries).
 *
 * @param string|null $lang Optional two-letter language code.
 * @return int Product ID, or 0 if no published kit exists.
 */
function refungi_child_box_product_id( $lang = null ) {
	$lang    = $lang ? (string) $lang : refungi_child_current_language();
	$base_id = (int) apply_filters( 'refungi_child_box_product_base_id', 2981 );

	if ( function_exists( 'apply_filters' ) ) {
		$wpml_id = (int) apply_filters( 'wpml_object_id', $base_id, 'product', false, $lang );
		if ( $wpml_id > 0 && 'product' === get_post_type( $wpml_id ) && 'publish' === get_post_status( $wpml_id ) ) {
			return $wpml_id;
		}
	}

	$known_ids = array(
		'fr' => 2981,
		'nl' => 3875,
		'en' => 52055,
	);
	if ( isset( $known_ids[ $lang ] ) ) {
		$kid = (int) $known_ids[ $lang ];
		if ( 'product' === get_post_type( $kid ) && 'publish' === get_post_status( $kid ) ) {
			return $kid;
		}
	}

	$lang_slugs = array(
		'fr' => array( 'kit-de-pleurotes-blancs' ),
		'nl' => array( 'witte-oesterzwammenkit', 'witte-oesterzwammenkit__trashed' ),
		'en' => array( 'white-oyster-mushroom-kit' ),
	);
	$candidates = isset( $lang_slugs[ $lang ] ) ? $lang_slugs[ $lang ] : array();
	$candidates = array_merge( $candidates, array( 'kit-de-pleurotes-blancs', 'witte-oesterzwammenkit', 'witte-oesterzwammenkit__trashed', 'white-oyster-mushroom-kit' ) );

	foreach ( array_unique( $candidates ) as $slug ) {
		$product_post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $product_post instanceof WP_Post && 'publish' === $product_post->post_status ) {
			$tid = (int) apply_filters( 'wpml_object_id', $product_post->ID, 'product', true, $lang );
			if ( $tid > 0 && 'product' === get_post_type( $tid ) && 'publish' === get_post_status( $tid ) ) {
				return $tid;
			}
			return (int) $product_post->ID;
		}
	}

	if ( 'product' === get_post_type( $base_id ) && 'publish' === get_post_status( $base_id ) ) {
		return $base_id;
	}

	return 0;
}

/**
 * Return the published WooCommerce kit product object (or null).
 *
 * @return WC_Product|null
 */
function refungi_child_box_product() {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	$id = refungi_child_box_product_id();
	if ( $id <= 0 ) {
		return null;
	}
	$product = wc_get_product( $id );
	if ( ! $product instanceof WC_Product || 'publish' !== $product->get_status() ) {
		return null;
	}
	return $product;
}

/**
 * True when the given (or current) product is the kit box product.
 *
 * @param WC_Product|int|null $product Product object or ID.
 * @return bool
 */
function refungi_child_is_kit_product( $product = null ) {
	if ( $product instanceof WC_Product ) {
		$id = (int) $product->get_id();
	} elseif ( is_numeric( $product ) ) {
		$id = (int) $product;
	} else {
		$id = (int) get_the_ID();
		if ( $id <= 0 && function_exists( 'get_queried_object_id' ) ) {
			$id = (int) get_queried_object_id();
		}
	}
	if ( $id <= 0 ) {
		return false;
	}
	$box_id = refungi_child_box_product_id();
	if ( $box_id > 0 && $id === $box_id ) {
		return true;
	}
	if ( in_array( $id, array( 2981, 3875, 52055 ), true ) ) {
		return true;
	}
	$slug = get_post_field( 'post_name', $id );
	return in_array( $slug, array( 'kit-de-pleurotes-blancs', 'witte-oesterzwammenkit__trashed', 'witte-oesterzwammenkit', 'white-oyster-mushroom-kit' ), true );
}

/**
 * Resolve a published WordPress page URL across WPML translations,
 * strictly restricting matches to post_type='page' & post_status='publish'
 * so attachments (such as media ID 20286 on /visites/) are never returned.
 *
 * @param array<int, string> $slugs    Candidate page slugs.
 * @param int                $base_id  Optional base FR page ID for WPML lookup.
 * @param array<string, int> $known_ids Optional per-language known IDs.
 * @return string
 */
function refungi_child_resolve_page_url( $slugs, $base_id = 0, $known_ids = array() ) {
	$lang = refungi_child_current_language();

	if ( $base_id > 0 && function_exists( 'apply_filters' ) ) {
		$wpml_id = (int) apply_filters( 'wpml_object_id', $base_id, 'page', false, $lang );
		if ( $wpml_id > 0 && 'page' === get_post_type( $wpml_id ) && 'publish' === get_post_status( $wpml_id ) ) {
			$url = get_permalink( $wpml_id );
			if ( $url ) {
				return $url;
			}
		}
	}

	if ( isset( $known_ids[ $lang ] ) ) {
		$kid = (int) $known_ids[ $lang ];
		if ( $kid > 0 && 'page' === get_post_type( $kid ) && 'publish' === get_post_status( $kid ) ) {
			$url = get_permalink( $kid );
			if ( $url ) {
				return $url;
			}
		}
	}

	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page instanceof WP_Post && 'page' === $page->post_type && 'publish' === $page->post_status ) {
			$translated_id = (int) apply_filters( 'wpml_object_id', $page->ID, 'page', true, $lang );
			$target        = ( $translated_id > 0 && 'page' === get_post_type( $translated_id ) && 'publish' === get_post_status( $translated_id ) ) ? $translated_id : $page->ID;
			$url           = get_permalink( $target );
			if ( $url ) {
				return $url;
			}
		}
	}

	return '';
}

/**
 * Resolve a Refungi destination without hardcoding .html or guessing slugs.
 * Falls back home only when no published destination exists.
 *
 * @param string $key Destination key: box, projet, visites, legal, cgv, cart, checkout, shop.
 * @return string
 */
function refungi_child_page_url( $key ) {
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

	if ( 'box' === $key ) {
		$box_id = refungi_child_box_product_id();
		if ( $box_id > 0 ) {
			$permalink = get_permalink( $box_id );
			if ( $permalink ) {
				return $permalink;
			}
		}
		$fallback_box = refungi_child_resolve_page_url( array( 'la-box', 'de-box', 'the-box' ) );
		return $fallback_box ? $fallback_box : home_url( '/' );
	}

	if ( 'projet' === $key ) {
		$lang   = refungi_child_current_language();
		$by_lang = array(
			'fr' => array( 'notre-projet', 'projet' ),
			'nl' => array( 'ons-project', 'project' ),
			'en' => array( 'our-project', 'project' ),
		);
		$slugs  = array_merge(
			isset( $by_lang[ $lang ] ) ? $by_lang[ $lang ] : array(),
			array( 'notre-projet', 'ons-project', 'our-project', 'projet', 'project' )
		);
		$url = refungi_child_resolve_page_url(
			array_unique( $slugs ),
			19938,
			array(
				'fr' => 19938,
				'nl' => 21010,
				'en' => 22526,
			)
		);
		return $url ? $url : home_url( '/' );
	}

	if ( 'visites' === $key ) {
		$lang   = refungi_child_current_language();
		$by_lang = array(
			'fr' => array( 'visites-guidees' ),
			'nl' => array( 'rondleidingen', 'bezoeken' ),
			'en' => array( 'guidedtours', 'guided-tours', 'visits' ),
		);
		// Dedicated visites-guidees / rondleidingen / guidedtours slugs
		// come before generic 'visites' and only post_type='page' matches,
		// preventing any collision with attachment ID 20286 (/visites/).
		$slugs  = array_merge(
			isset( $by_lang[ $lang ] ) ? $by_lang[ $lang ] : array(),
			array( 'visites-guidees', 'rondleidingen', 'guidedtours', 'guided-tours', 'bezoeken', 'visits' )
		);
		$url = refungi_child_resolve_page_url(
			array_unique( $slugs ),
			72786,
			array(
				'fr' => 72786,
				'nl' => 85755,
				'en' => 85721,
			)
		);
		return $url ? $url : home_url( '/' );
	}

	if ( 'legal' === $key ) {
		$url = refungi_child_resolve_page_url( array( 'mentions-legales', 'wettelijke-vermeldingen', 'legal-notices' ) );
		return $url ? $url : home_url( '/' );
	}

	if ( 'cgv' === $key ) {
		$url = refungi_child_resolve_page_url( array( 'cgv', 'algemene-verkoopsvoorwaarden', 'gsc', 'conditions-generales-de-vente', 'terms-of-sale' ) );
		return $url ? $url : home_url( '/' );
	}

	return home_url( '/' );
}

/**
 * True when the current main query is the live Projet page (any WPML language).
 */
function refungi_child_is_projet_page() {
	if ( is_page( array( 'notre-projet', 'ons-project', 'our-project', 'projet', 'project', 19938, 21010, 22526 ) ) ) {
		return true;
	}
	if ( is_page() && function_exists( 'apply_filters' ) ) {
		$translated = (int) apply_filters( 'wpml_object_id', 19938, 'page', false );
		if ( $translated > 0 && is_page( $translated ) ) {
			return true;
		}
	}
	return false;
}

/**
 * True when the current main query is the live Visites page (any WPML language).
 */
function refungi_child_is_visites_page() {
	if ( is_page( array( 'visites-guidees', 'rondleidingen', 'guidedtours', 'guided-tours', 'bezoeken', 'visits', 72786, 85755, 85721 ) ) ) {
		return true;
	}
	if ( is_page() && function_exists( 'apply_filters' ) ) {
		$translated = (int) apply_filters( 'wpml_object_id', 72786, 'page', false );
		if ( $translated > 0 && is_page( $translated ) ) {
			return true;
		}
	}
	return false;
}

/**
 * True when the current main query is the Mentions légales / legal notice
 * page (any WPML language, matched by slug). Excludes CGV.
 */
function refungi_child_is_legal_notice_page() {
	return is_page(
		array(
			'mentions-legales',
			'wettelijke-vermeldingen',
			'legal-notices',
		)
	);
}

/**
 * True when the current main query is a legal page (Mentions légales or
 * CGV, any WPML language, matched by slug so no page ID is assumed).
 */
function refungi_child_is_legal_page() {
	return refungi_child_is_legal_notice_page() || is_page(
		array(
			'cgv',
			'algemene-verkoopsvoorwaarden',
			'gsc',
			'conditions-generales-de-vente',
			'terms-of-sale',
		)
	);
}

function refungi_child_body_class( $classes ) {
	if ( refungi_child_is_legal_page() ) {
		$classes[] = 'refungi-legal-page';
	}
	return $classes;
}
add_filter( 'body_class', 'refungi_child_body_class' );

/**
 * Ensure Refungi mockup templates win over Bridge's saved full_width.php
 * page template metadata and Bridge/Qode single-product overrides on the
 * existing live slugs without requiring manual wp-admin template edits.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function refungi_child_template_include( $template ) {
	if ( refungi_child_is_projet_page() ) {
		$projet = get_stylesheet_directory() . '/page-notre-projet.php';
		if ( file_exists( $projet ) ) {
			return $projet;
		}
	}

	if ( refungi_child_is_visites_page() ) {
		$visites = get_stylesheet_directory() . '/page-visites.php';
		if ( file_exists( $visites ) ) {
			return $visites;
		}
	}

	if ( refungi_child_is_legal_page() ) {
		$legal = get_stylesheet_directory() . '/template-legal.php';
		if ( file_exists( $legal ) ) {
			return $legal;
		}
	}

	if ( ( function_exists( 'is_product' ) && is_product() ) || is_singular( 'product' ) ) {
		$single = get_stylesheet_directory() . '/woocommerce/single-product.php';
		if ( file_exists( $single ) ) {
			return $single;
		}
	}

	return $template;
}
add_filter( 'template_include', 'refungi_child_template_include', 999 );

/**
 * Route the mockup box URL aliases (/la-box/, /nl/de-box/, /en/the-box/)
 * cleanly to the published WooCommerce kit product when no WP page exists
 * at those slugs (404), without altering /mon-compte/ or importing 301s.
 */
function refungi_child_redirect_box_alias() {
	if ( is_admin() || ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$raw_uri = wp_unslash( $_SERVER['REQUEST_URI'] );
	$path    = wp_parse_url( $raw_uri, PHP_URL_PATH );
	if ( ! is_string( $path ) ) {
		return;
	}
	$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$home_path = is_string( $home_path ) ? trim( $home_path, '/' ) : '';
	$norm      = trim( $path, '/' );
	if ( '' !== $home_path && ( $norm === $home_path || 0 === strpos( $norm, $home_path . '/' ) ) ) {
		$norm = trim( substr( $norm, strlen( $home_path ) ), '/' );
	}

	$alias_lang = array(
		'la-box'     => 'fr',
		'fr/la-box'  => 'fr',
		'de-box'     => 'nl',
		'nl/de-box'  => 'nl',
		'the-box'    => 'en',
		'en/the-box' => 'en',
	);
	if ( ! isset( $alias_lang[ $norm ] ) ) {
		return;
	}

	$box_id = refungi_child_box_product_id( $alias_lang[ $norm ] );
	if ( $box_id <= 0 ) {
		return;
	}
	$target = get_permalink( $box_id );
	if ( $target ) {
		wp_safe_redirect( $target, 302 );
		exit;
	}
}
add_action( 'template_redirect', 'refungi_child_redirect_box_alias' );

/**
 * Extract Bookly booking widget markup (`<style>` + `.bookly-css-root`/`.bookly-form`
 * + inline init `<script>`) from rendered editor/WPBakery content so legacy
 * WPBakery sections ("VISITES GUIDEES / OPTION 1-3") are stripped while the
 * live Bookly engine keeps all of its markup, styling, and JS initialization.
 *
 * @param string $html Rendered post content (`apply_filters('the_content', ...)`).
 * @return string Extracted Bookly HTML, or empty string if no Bookly markup exists.
 */
function refungi_child_extract_bookly_markup( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return '';
	}
	if ( false === strpos( $html, 'bookly-css-root' ) && false === strpos( $html, 'bookly-form' ) ) {
		return '';
	}

	$offset = 0;
	$len    = strlen( $html );
	$chunks = array();

	while ( $offset < $len ) {
		if ( ! preg_match( '/<div\b[^>]*class\s*=\s*(["\'])(?:(?!\1).)*\b(?:bookly-css-root|bookly-form)\b(?:(?!\1).)*\1[^>]*>/is', $html, $match, PREG_OFFSET_CAPTURE, $offset ) ) {
			break;
		}
		$div_start = (int) $match[0][1];
		$chunk_start = $div_start;

		// Include an immediately preceding Bookly <style> block (e.g. --bookly-main-color) if present.
		$before = substr( $html, $offset, $div_start - $offset );
		if ( preg_match( '/(?:<!--(?:(?!-->)[\s\S])*?Bookly(?:(?!-->)[\s\S])*?-->\s*)?<style\b[^>]*>(?:(?!<\/style>)[\s\S])*?--bookly-(?:(?!<\/style>)[\s\S])*?<\/style>\s*$/is', $before, $style_match, PREG_OFFSET_CAPTURE ) ) {
			$chunk_start = $offset + (int) $style_match[0][1];
		}

		// Balance nested <div>...</div> to find the matching closing tag of the Bookly root container.
		$depth = 0;
		$pos   = $div_start;
		$div_end = -1;
		while ( preg_match( '/<\/?div\b[^>]*>/i', $html, $tag_match, PREG_OFFSET_CAPTURE, $pos ) ) {
			$tag = $tag_match[0][0];
			$tag_pos = (int) $tag_match[0][1];
			$tag_len = strlen( $tag );
			if ( 0 === stripos( $tag, '</div' ) ) {
				$depth--;
				if ( $depth <= 0 ) {
					$div_end = $tag_pos + $tag_len;
					break;
				}
			} elseif ( substr( $tag, -2 ) !== '/>' ) {
				$depth++;
			}
			$pos = $tag_pos + $tag_len;
		}

		if ( $div_end < 0 ) {
			break;
		}

		$chunk_end = $div_end;
		// Include immediately trailing Bookly initialization <script> tags.
		while ( preg_match( '/^\s*<script\b[^>]*>(?:(?!<\/script>)[\s\S])*?<\/script>/is', substr( $html, $chunk_end ), $script_match ) ) {
			if ( false === stripos( $script_match[0], 'bookly' ) ) {
				break;
			}
			$chunk_end += strlen( $script_match[0] );
		}

		$chunks[] = trim( substr( $html, $chunk_start, $chunk_end - $chunk_start ) );
		$offset   = $chunk_end;
	}

	return implode( "\n", $chunks );
}

/**
 * True when rendered post content contains legacy WPBakery / Bridge page-builder markup.
 *
 * @param string $html Rendered post content.
 * @return bool
 */
function refungi_child_is_legacy_builder_content( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return false;
	}
	return false !== strpos( $html, 'wpb-content-wrapper' )
		|| false !== strpos( $html, 'vc_row' )
		|| false !== strpos( $html, 'qode-workflow' )
		|| false !== strpos( $html, 'title_outer' );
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
 * Farm address lines. NL uses Havenlaan / Brussel; EN uses Brussels;
 * FR uses Avenue du Port / Bruxelles. Tour & Taxis is never translated.
 *
 * @param string|null $lang Language code, or null for the current language.
 * @return string[]
 */
function refungi_child_farm_address_lines( $lang = null ) {
	if ( ! is_string( $lang ) || '' === $lang ) {
		$lang = refungi_child_current_language();
	}
	$lang = substr( $lang, 0, 2 );
	if ( 'nl' === $lang ) {
		return array( 'Tour & Taxis', 'Havenlaan 86C/99', '1000 Brussel' );
	}
	if ( 'en' === $lang ) {
		return array( 'Tour & Taxis', 'Avenue du Port 86C/99', '1000 Brussels' );
	}
	return array( 'Tour & Taxis', 'Avenue du Port 86C/99', '1000 Bruxelles' );
}

function refungi_child_maps_url() {
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Avenue du Port 86C, 1000 Bruxelles' );
}
