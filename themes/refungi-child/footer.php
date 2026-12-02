<?php
/**
 * Refungi footer (mockup site-footer).
 * Language switcher comes from WPML. Instagram points at the public
 * profile (same markup in FR, NL and EN). LinkedIn stays a data-todo
 * placeholder until a real URL is supplied. Bio label and AI notice
 * are mockup content (s.9-10).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$refungi_address = refungi_child_farm_address_lines();
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Refungi - accueil', 'refungi-child' ); ?>"><img src="<?php echo esc_url( refungi_child_asset( 'icons/logo-horizontal.svg' ) ); ?>" width="185" height="40" alt="Refungi"></a>
			<p><?php esc_html_e( 'Des pleurotes cultivées sur le marc de café de Bruxelles.', 'refungi-child' ); ?></p>
			<p class="site-footer__visit"><?php esc_html_e( 'Venez nous voir, acheter nos champignons en direct ou récupérer votre commande à la ferme :', 'refungi-child' ); ?></p>
			<address class="site-footer__address"><a href="<?php echo esc_url( refungi_child_maps_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $refungi_address[0] ); ?><br><?php echo esc_html( $refungi_address[1] ); ?><br><?php echo esc_html( $refungi_address[2] ); ?></a></address>
			<p class="site-footer__note"><?php esc_html_e( 'Certains visuels de ce site sont générés par intelligence artificielle.', 'refungi-child' ); ?></p>
		</div>
		<?php if ( has_nav_menu( 'refungi-footer' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'refungi-footer',
					'container'      => false,
					'menu_class'     => 'site-footer__links',
					'items_wrap'     => '<ul class="%2$s" role="list">%3$s</ul>',
					'depth'          => 1,
				)
			);
			?>
		<?php else : ?>
			<ul class="site-footer__links" role="list">
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'box' ) ); ?>"><?php esc_html_e( 'La box', 'refungi-child' ); ?></a></li>
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'projet' ) ); ?>"><?php esc_html_e( 'Notre projet', 'refungi-child' ); ?></a></li>
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'projet' ) . '#equipe' ); ?>"><?php esc_html_e( 'Notre équipe', 'refungi-child' ); ?></a></li>
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'visites' ) ); ?>"><?php esc_html_e( 'Visites', 'refungi-child' ); ?></a></li>
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'box' ) . '#faq' ); ?>">FAQ</a></li>
				<li><a href="<?php echo esc_url( refungi_child_page_url( 'projet' ) . '#partenaire' ); ?>"><?php esc_html_e( 'Devenir partenaire', 'refungi-child' ); ?></a></li>
			</ul>
		<?php endif; ?>
		<div class="site-footer__aside">
			<ul class="site-footer__links" role="list">
				<li><a href="<?php echo esc_url( 'https://www.instagram.com/refungi_bxl/' ); ?>" target="_blank" rel="noopener">Instagram</a></li>
				<li><a href="#" data-todo="lien LinkedIn">LinkedIn</a></li>
				<li><a href="mailto:hello@refungi.be"><?php esc_html_e( 'Contact', 'refungi-child' ); ?></a></li>
			</ul>
			<div class="site-footer__bio">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/label-bio-ue.png' ) ); ?>" width="96" height="64" alt="<?php esc_attr_e( 'Logo bio de l’Union européenne', 'refungi-child' ); ?>" loading="lazy">
				<p>BE-BIO-01 CERTISYS</p>
			</div>
		</div>
	</div>
	<div class="container site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Refungi</p>
		<p><a href="<?php echo esc_url( refungi_child_page_url( 'legal' ) ); ?>"><?php esc_html_e( 'Mentions légales', 'refungi-child' ); ?></a> &middot; <a href="<?php echo esc_url( refungi_child_page_url( 'cgv' ) ); ?>"><?php esc_html_e( 'Conditions générales', 'refungi-child' ); ?></a> &middot; <a href="<?php echo esc_url( refungi_child_page_url( 'legal' ) . '#confidentialite' ); ?>"><?php esc_html_e( 'Confidentialité', 'refungi-child' ); ?></a> &middot; <a href="#" data-cookie-settings><?php esc_html_e( 'Cookies', 'refungi-child' ); ?></a></p>
		<?php refungi_child_language_switcher(); ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
