<?php
/**
 * Mini-cart drawer. Body is WooCommerce-rendered and fragment-refreshed
 * (see inc/woocommerce.php). Never prices anything in JS.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$count = 0;
if ( function_exists( 'WC' ) && WC()->cart ) {
	$count = (int) WC()->cart->get_cart_contents_count();
}
?>
<div class="drawer-overlay" data-refungi-overlay data-drawer-close></div>
<aside class="drawer<?php echo 0 === $count ? ' is-empty' : ''; ?>" role="dialog" aria-modal="true" aria-labelledby="drawer-title" aria-hidden="true" data-refungi-drawer>
	<div class="drawer__head">
		<h2 class="t-m" id="drawer-title"><?php esc_html_e( 'Mon panier', 'refungi-child' ); ?> <span data-drawer-count><?php echo $count ? '(' . esc_html( $count ) . ')' : ''; ?></span></h2>
		<button class="icon-btn" type="button" data-drawer-close aria-label="<?php esc_attr_e( 'Fermer le panier', 'refungi-child' ); ?>">
			<svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M1 1l12 12M13 1L1 13"/></svg>
		</button>
	</div>
	<div class="drawer__body">
		<div class="refungi-drawer-cart" data-refungi-drawer-body>
			<?php if ( function_exists( 'woocommerce_mini_cart' ) ) { woocommerce_mini_cart(); } ?>
		</div>
	</div>
	<div class="drawer__foot">
		<a class="btn btn--primary btn--block" href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : refungi_child_page_url( 'checkout' ) ); ?>"><?php esc_html_e( 'Commander', 'refungi-child' ); ?></a>
		<a class="btn btn--outline btn--block" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : refungi_child_page_url( 'cart' ) ); ?>"><?php esc_html_e( 'Voir le panier', 'refungi-child' ); ?></a>
	</div>
</aside>
