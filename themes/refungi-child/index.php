<?php
/**
 * Fallback index.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<div class="container page-top">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="refungi-entry entry-content">
				<h1 class="t-l"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<p class="t-lead"><?php esc_html_e( 'Rien à afficher pour le moment.', 'refungi-child' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
