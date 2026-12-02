<?php
/**
 * Legal pages (Mentions légales, CGV, every WPML language).
 *
 * Mockup structure: .container.page-top > article.legal, max-width
 * 760px, left aligned, white background. The page content itself is
 * rendered untouched: wording, links and any WPBakery markup inside
 * it stay as authored in wp-admin. The beige full-width rows, the
 * negative .vc_row margins and the centred builder headings that
 * WPBakery adds around that content are neutralised in
 * assets/css/wordpress.css, scoped to .legal / .refungi-legal-page.
 * Routed here by refungi_child_template_include() so a Bridge page
 * template saved on the page cannot bypass this wrapper.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="container page-top">
		<article class="legal refungi-entry entry-content">
			<h1 class="t-l"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	</div>
	<?php
endwhile;
get_footer();
