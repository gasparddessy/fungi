<?php
/**
 * WooCommerce wrapper: shop, archives and endpoints render inside the
 * refugi container with the standard WC hooks intact. Product pages
 * delegate directly to woocommerce/single-product.php so Bridge never
 * intercepts single-product output via woocommerce_content(). Cart,
 * checkout and thank-you keep their native WC templates (visual layer
 * only), so bpost and Stripe markup, fields and hooks stay intact.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( function_exists( 'is_product' ) && is_product() ) || is_singular( 'product' ) ) {
	$refungi_single = get_stylesheet_directory() . '/woocommerce/single-product.php';
	if ( file_exists( $refungi_single ) ) {
		require $refungi_single;
		return;
	}
}

get_header();
?>
<div class="container refungi-wc-wrap">
	<?php
	if ( function_exists( 'woocommerce_content' ) ) {
		woocommerce_content();
	}
	?>
</div>
<?php
get_footer();
