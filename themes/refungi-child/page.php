<?php
/**
 * Generic page fallback (legal, CGV and other live pages keep their
 * WordPress content untouched; only the refugi chrome wraps it).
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
	<article class="legal refugi-entry entry-content">
		<h1 class="t-l"><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</article>
</div>
<?php
endwhile;
get_footer();
