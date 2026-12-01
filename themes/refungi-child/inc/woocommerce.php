<?php
/**
 * WooCommerce integration: fragments, drawer, wrappers.
 * Visual and structural glue only. This file never registers a payment
 * gateway, never registers or alters a shipping method or rate, never
 * changes a price, and never touches checkout fields. Live engines stay:
 * bpost Shipping Manager, Stripe (as configured), bank transfer.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cart fragments: header count + drawer body. WooCommerce replaces
 * these selectors on every cart change (add, remove, quantity, coupon).
 */
function refungi_child_cart_fragments( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}
	$count = (int) WC()->cart->get_cart_contents_count();

	ob_start();
	?>
	<span class="cart-btn__count refugi-mini-cart-count" data-cart-count<?php echo 0 === $count ? ' hidden' : ''; ?>><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['[data-cart-count]'] = ob_get_clean();

	ob_start();
	echo '<div class="refungi-drawer-cart" data-refungi-drawer-body>';
	if ( function_exists( 'woocommerce_mini_cart' ) ) {
		woocommerce_mini_cart();
	}
	echo '</div>';
	$fragments['[data-refungi-drawer-body]'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'refungi_child_cart_fragments' );

/**
 * Wrap cart / checkout / order-received content in the refugi flow
 * layout. Hooks only add wrappers; WC templates render inside them.
 */
function refungi_child_wc_wrap_open() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		// No .container here: page.php already provides the wide
		// commerce container (see .refungi-wc-page).
		echo '<div class="refungi-wc-wrap">';
	}
}
function refungi_child_wc_wrap_close() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		echo '</div>';
	}
}
add_action( 'woocommerce_before_cart', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_after_cart', 'refungi_child_wc_wrap_close', 99 );
add_action( 'woocommerce_before_checkout_form', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_after_checkout_form', 'refungi_child_wc_wrap_close', 99 );

/**
 * Mini-cart drawer markup (footer). Body starts with the current WC
 * mini-cart and is then maintained by fragments above.
 */
function refungi_child_mini_cart_drawer() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	get_template_part( 'template-parts/woocommerce/mini-cart-drawer' );
}
add_action( 'wp_footer', 'refungi_child_mini_cart_drawer', 20 );

/**
 * AJAX add-to-cart on archives stays a WooCommerce option, not theme
 * logic; product pages use the standard WC form so bpost/Stripe test
 * orders keep the classic, auditable path.
 */
function refungi_child_product_add_to_cart_url_note() {
	// Intentionally empty: no filter on add-to-cart URLs or prices.
}
