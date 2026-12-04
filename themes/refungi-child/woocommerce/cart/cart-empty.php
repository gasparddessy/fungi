<?php
/**
 * Empty cart page
 *
 * Child override of the WooCommerce template. Bridge replaces this
 * template in the parent theme and prints its own translated
 * "Return to shop" there, without ever calling the
 * woocommerce_return_to_shop_text filter, so the theme wording never
 * reached the button (the link did: Bridge does apply the redirect
 * filter). This copy keeps the WooCommerce 11.2 template structure
 * and its hooks, so both theme filters apply.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Refungi_Child
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * @hooked wc_empty_cart_message - 10
 */
do_action( 'woocommerce_cart_is_empty' );

if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
	<p class="return-to-shop">
		<a class="button wc-backward tiny" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			<?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Return to shop', 'woocommerce' ) ) ); ?>
		</a>
	</p>
<?php endif; ?>
