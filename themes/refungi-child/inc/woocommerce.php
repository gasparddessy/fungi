<?php
/**
 * WooCommerce integration: fragments, drawer, stepped progress UI, wrappers.
 * Visual and structural glue only. This file never registers a payment
 * gateway, never registers or alters a shipping method or rate, never
 * changes a price, and never touches checkout fields. Live engines stay:
 * bpost Shipping Manager, Stripe (as configured), PayPal, bank transfer.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cart fragments: header count, drawer heading count + drawer body.
 * WooCommerce replaces these selectors on every cart change.
 */
function refungi_child_cart_fragments( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}
	$count = (int) WC()->cart->get_cart_contents_count();

	ob_start();
	?>
	<span class="cart-btn__count refungi-mini-cart-count" data-cart-count<?php echo 0 === $count ? ' hidden' : ''; ?>><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['[data-cart-count]'] = ob_get_clean();

	ob_start();
	?>
	<span data-drawer-count><?php echo $count ? '(' . esc_html( $count ) . ')' : ''; ?></span>
	<?php
	$fragments['[data-drawer-count]'] = ob_get_clean();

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
 * Render Dimitri's visual stepped progress indicator (Panier -> Informations
 * -> Confirmation) above WooCommerce cart, checkout and thank-you flows.
 * Purely presentational: never alters WC form fields, bpost or Stripe.
 */
function refungi_child_wc_steps_bar() {
	static $rendered = false;
	if ( $rendered ) {
		return;
	}
	if ( ! function_exists( 'is_cart' ) ) {
		return;
	}
	$is_order_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
	$is_checkout       = function_exists( 'is_checkout' ) && is_checkout() && ! $is_order_received;
	$is_cart           = is_cart();

	if ( ! $is_cart && ! $is_checkout && ! $is_order_received ) {
		return;
	}
	$rendered = true;

	$step     = $is_order_received ? 3 : ( $is_checkout ? 2 : 1 );
	$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
	?>
	<nav class="refungi-wc-steps" aria-label="<?php echo esc_attr__( 'Étapes de la commande', 'refungi-child' ); ?>">
		<ol class="steps" role="list">
			<li class="<?php echo 1 === $step ? 'is-current' : 'is-done'; ?>">
				<?php if ( 2 === $step && $cart_url ) : ?>
					<a class="steps__link" href="<?php echo esc_url( $cart_url ); ?>"><span class="steps__num" aria-hidden="true">1</span> <?php esc_html_e( 'Panier', 'refungi-child' ); ?></a>
				<?php else : ?>
					<span class="steps__num" aria-hidden="true">1</span> <?php esc_html_e( 'Panier', 'refungi-child' ); ?>
				<?php endif; ?>
			</li>
			<li class="steps__sep" aria-hidden="true"></li>
			<li class="<?php echo 2 === $step ? 'is-current' : ( $step > 2 ? 'is-done' : '' ); ?>">
				<span class="steps__num" aria-hidden="true">2</span> <?php esc_html_e( 'Informations', 'refungi-child' ); ?>
			</li>
			<li class="steps__sep" aria-hidden="true"></li>
			<li class="<?php echo 3 === $step ? 'is-current' : ''; ?>">
				<span class="steps__num" aria-hidden="true">3</span> <?php esc_html_e( 'Confirmation', 'refungi-child' ); ?>
			</li>
		</ol>
	</nav>
	<?php
}

/**
 * Wrap cart / checkout / order-received content in the refugi flow
 * layout. Hooks only add wrappers; WC templates render inside them.
 */
function refungi_child_wc_wrap_open() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		// No .container here: page.php already provides the wide
		// commerce container (see .refungi-wc-page).
		echo '<div class="refungi-wc-wrap">';
		refungi_child_wc_steps_bar();
	}
}
function refungi_child_wc_wrap_close() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		echo '</div>';
	}
}
add_action( 'woocommerce_before_cart', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_cart_is_empty', 'refungi_child_wc_steps_bar', 1 );
add_action( 'woocommerce_after_cart', 'refungi_child_wc_wrap_close', 99 );
add_action( 'woocommerce_before_checkout_form', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_after_checkout_form', 'refungi_child_wc_wrap_close', 99 );
add_action( 'woocommerce_before_thankyou', 'refungi_child_wc_steps_bar', 1 );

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
