<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function refungi_child_setup() {
	load_child_theme_textdomain( 'refungi-child', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 68, 'width' => 68, 'flex-height' => true, 'flex-width' => true ) );

	// Visual WooCommerce support only. No catalog, price, shipping or
	// payment setting is changed here (live: kit live price, bpost rates,
	// Stripe Bancontact/iDEAL + bank transfer stay as configured).
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'refungi-primary' => __( 'Refungi - navigation principale', 'refungi-child' ),
			'refungi-footer'  => __( 'Refungi - pied de page', 'refungi-child' ),
		)
	);

	// Mockup crops (guide section 9). WordPress generates sizes; the
	// transparent hero-pleurotes.png must never be flattened to JPEG.
	add_image_size( 'refungi-hero', 1376, 768, false );
	add_image_size( 'refungi-card', 1200, 900, false );
	add_image_size( 'refungi-product', 1360, 1396, false );
}
add_action( 'after_setup_theme', 'refungi_child_setup' );

/**
 * Document title overrides for home, kit product, project, visits,
 * cart, checkout and legal notice (WP title-tag). Titles come from
 * the mockup translation table, per language, so the WPML page titles
 * in the database do not need editing. CGV and WooCommerce order
 * endpoints keep their own titles.
 *
 * @param string $title Incoming document title.
 * @return string
 */
function refungi_child_pre_get_document_title( $title ) {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return __( 'Refungi — Le café d’aujourd’hui, les champignons de demain', 'refungi-child' );
	}
	if ( function_exists( 'is_product' ) && is_product() && function_exists( 'refungi_child_is_kit_product' ) && refungi_child_is_kit_product() ) {
		return __( 'La box à pleurotes — Refungi', 'refungi-child' );
	}
	if ( function_exists( 'refungi_child_is_projet_page' ) && refungi_child_is_projet_page() ) {
		return __( 'Notre projet — Refungi', 'refungi-child' );
	}
	if ( function_exists( 'refungi_child_is_visites_page' ) && refungi_child_is_visites_page() ) {
		return __( 'Visites de la ferme — Refungi', 'refungi-child' );
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return __( 'Mon panier — Refungi', 'refungi-child' );
	}
	$is_order_endpoint = function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) );
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! $is_order_endpoint ) {
		return __( 'Finaliser ma commande — Refungi', 'refungi-child' );
	}
	if ( function_exists( 'refungi_child_is_legal_notice_page' ) && refungi_child_is_legal_notice_page() ) {
		return __( 'Mentions légales — Refungi', 'refungi-child' );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'refungi_child_pre_get_document_title', 100 );

/**
 * Output `<meta name="description">` per page from the mockup
 * translation table when no SEO plugin is active.
 */
function refungi_child_meta_description() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	if ( ! apply_filters( 'refungi_child_emit_meta_description', true ) ) {
		return;
	}

	$description       = '';
	$is_order_endpoint = function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) );

	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		$description = __( 'Refungi collecte le marc de café des restos et des bureaux bruxellois et y fait pousser des pleurotes. Avec notre box, fais pareil chez toi.', 'refungi-child' );
	} elseif ( function_exists( 'is_product' ) && is_product() && function_exists( 'refungi_child_is_kit_product' ) && refungi_child_is_kit_product() ) {
		$description = __( 'Des pleurotes qui poussent chez toi, sur du marc de café bruxellois. La box à pleurotes Refungi, 24,95 €.', 'refungi-child' );
		if ( function_exists( 'refungi_child_box_product' ) ) {
			$box = refungi_child_box_product();
			if ( $box && method_exists( $box, 'get_price' ) && '' !== (string) $box->get_price() ) {
				$live_price = (float) $box->get_price();
				if ( abs( $live_price - 24.95 ) > 0.001 ) {
					$description = str_replace(
						array( '24,95', '24.95' ),
						array( number_format( $live_price, 2, ',', '' ), number_format( $live_price, 2, '.', '' ) ),
						$description
					);
				}
			}
		}
	} elseif ( function_exists( 'refungi_child_is_projet_page' ) && refungi_child_is_projet_page() ) {
		$description = __( 'Votre ferme urbaine de Tour & Taxis devient Refungi. Même lieu, même marc de café bruxellois, mêmes pleurotes.', 'refungi-child' );
	} elseif ( function_exists( 'refungi_child_is_visites_page' ) && refungi_child_is_visites_page() ) {
		$description = __( 'Une visite guidée de la ferme Refungi, en équipe, en classe ou entre amis. Du marc au champignon, on vous montre tout.', 'refungi-child' );
	} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
		$description = __( 'Ton panier Refungi.', 'refungi-child' );
	} elseif ( function_exists( 'is_checkout' ) && is_checkout() && ! $is_order_endpoint ) {
		$description = __( 'Finalise ta commande Refungi.', 'refungi-child' );
	} elseif ( function_exists( 'refungi_child_is_legal_notice_page' ) && refungi_child_is_legal_notice_page() ) {
		$description = __( 'Qui édite le site Refungi, comment nous protégeons tes données et quels cookies nous utilisons.', 'refungi-child' );
	}

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'refungi_child_meta_description', 1 );
