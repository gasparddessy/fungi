<?php
/**
 * WooCommerce wrapper: shop, archives and endpoints render inside the
 * refugi container with the standard WC hooks intact. Product pages
 * use woocommerce/single-product.php. Cart, checkout and thank-you
 * keep their native WC templates (visual layer only), so bpost and
 * Stripe markup, fields and hooks are never replaced.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
