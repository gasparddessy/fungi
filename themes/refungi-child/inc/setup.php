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
