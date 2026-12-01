<?php
/**
 * Generic page fallback.
 *
 * WooCommerce cart, checkout and my-account pages (any WPML language,
 * detected by WooCommerce page assignment, not slugs) get a wide
 * commerce layout: no .legal article column (760px in the mockup CSS),
 * no extra theme <h1> above WooCommerce content, so bpost Shipping
 * Manager, Stripe, the order review and the account area keep their
 * full width. Other pages keep their WordPress content untouched
 * (legal, CGV) inside the legal-article layout.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	if ( refungi_child_is_commerce_page() ) :
		?>
		<div class="container page-top refungi-wc-page">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
		<?php
	else :
		?>
		<div class="container page-top">
			<article class="legal refungi-entry entry-content">
				<h1 class="t-l"><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		</div>
		<?php
	endif;
endwhile;
get_footer();
