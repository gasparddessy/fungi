<?php
/**
 * Template Name: Refungi - Visites
 * Mockup visites.html offers (no EUR prices). The #reserver card is the
 * 7-field request form in the page language. Sending it emails
 * hello@refungi.be via wp_mail and does not create a Bookly appointment.
 * Page content is not printed, so a Bookly shortcode stored on the page
 * never renders here. Bookly stays installed.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$visite_lang = function_exists( 'refungi_child_current_language' ) ? refungi_child_current_language() : 'fr';
	if ( ! in_array( $visite_lang, array( 'fr', 'nl', 'en' ), true ) ) {
		$visite_lang = 'fr';
	}
	$visite_status = '';
	if ( isset( $_GET['visite_request'] ) && ! is_array( $_GET['visite_request'] ) ) {
		$visite_flag = sanitize_key( wp_unslash( $_GET['visite_request'] ) );
		if ( 'ok' === $visite_flag || 'error' === $visite_flag ) {
			$visite_status = $visite_flag;
		}
	}
	$visite_redirect = get_permalink();
	if ( ! is_string( $visite_redirect ) || '' === $visite_redirect ) {
		$visite_redirect = home_url( '/' );
	}
	?>
<section class="hero-img hero-img--blur hero-img--offset">
	<div class="hero-img__bg" data-hero-parallax="0.1" aria-hidden="true">
		<img src="<?php echo esc_url( refungi_child_asset( 'img/visite-hero.jpg' ) ); ?>" alt="" width="1376" height="768" fetchpriority="high">
		<div class="pblur" data-pblur="0.5704,0.4142,0.9028,0.0881"><span></span><span></span><span></span></div>
	</div>
	<div class="hero-img__fade" aria-hidden="true"></div>
	<div class="container hero-img__content" data-hero-drift="0.1">
		<h1 class="t-xl" data-reveal style="--d:.1s"><?php esc_html_e( 'Venez voir pousser.', 'refungi-child' ); ?></h1>
		<p class="t-lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Une visite guidée de la ferme, en équipe, en classe ou entre amis. Du marc au champignon, on vous montre tout.', 'refungi-child' ); ?></p>
		<div class="actions" data-reveal style="--d:.16s"><a class="btn btn--primary" href="#reserver"><?php esc_html_e( 'Réserver une visite', 'refungi-child' ); ?></a></div>
	</div>
</section>

<section class="section container" aria-labelledby="offers-title">
	<div class="intro">
		<h2 class="t-l2" id="offers-title" data-reveal><?php esc_html_e( '3 formules de visite', 'refungi-child' ); ?></h2>
		<p class="t-text" data-reveal style="--d:.06s"><?php esc_html_e( 'Pour les entreprises, les écoles, les asbl et les particuliers. Visites en groupe, sur réservation : tarification minimum pour 10 personnes.', 'refungi-child' ); ?></p>
	</div>
	<div class="offers">
		<article class="offer" data-reveal>
			<p class="t-m" aria-hidden="true">1</p>
			<h3 class="t-l offer__title"><?php esc_html_e( 'Visite découverte', 'refungi-child' ); ?></h3>
			<p class="t-text"><?php esc_html_e( 'Le tour complet de la ferme : la collecte du marc, la culture, la récolte. Tout est expliqué sur place.', 'refungi-child' ); ?></p>
			<p class="offer__ideal"><?php esc_html_e( 'Idéal pour une première découverte.', 'refungi-child' ); ?></p>
		</article>
		<article class="offer" data-reveal style="--d:.1s">
			<p class="t-m" aria-hidden="true">2</p>
			<h3 class="t-l offer__title"><?php esc_html_e( 'Visite + box', 'refungi-child' ); ?></h3>
			<p class="t-text"><?php esc_html_e( 'La même visite, et chaque participant repart avec sa box de culture pour faire pousser ses pleurotes chez lui.', 'refungi-child' ); ?></p>
			<p class="offer__ideal"><?php esc_html_e( 'Idéal pour repartir avec un souvenir concret.', 'refungi-child' ); ?></p>
		</article>
		<article class="offer" data-reveal style="--d:.2s">
			<p class="t-m" aria-hidden="true">3</p>
			<h3 class="t-l offer__title"><?php esc_html_e( 'Visite + atelier', 'refungi-child' ); ?></h3>
			<p class="t-text"><?php esc_html_e( 'Après la visite, chacun prépare lui-même sa box, les mains dans le substrat, puis l’emporte.', 'refungi-child' ); ?></p>
			<p class="offer__ideal"><?php esc_html_e( 'Idéal pour allier la pratique à la théorie.', 'refungi-child' ); ?></p>
		</article>
	</div>
	<div class="offers-cta" data-reveal><a class="btn btn--primary" href="#reserver"><?php esc_html_e( 'Demander un devis', 'refungi-child' ); ?></a></div>
</section>

<section class="section container" id="reserver" aria-labelledby="booking-title">
	<div class="booking" data-reveal>
		<div class="booking__intro">
			<h2 class="t-l" id="booking-title"><?php esc_html_e( 'Réserver une visite', 'refungi-child' ); ?></h2>
			<p class="t-text">
				<?php esc_html_e( 'Dites-nous la formule qui vous intéresse et quand vous aimeriez venir.', 'refungi-child' ); ?><br>
				<?php esc_html_e( 'On revient vers vous très vite.', 'refungi-child' ); ?><br>
				<?php esc_html_e( 'Tarification minimum pour 10 personnes.', 'refungi-child' ); ?>
			</p>
		</div>
		<?php if ( 'ok' === $visite_status ) : ?>
			<div class="success booking__success" tabindex="-1">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/symbole.svg' ) ); ?>" width="56" height="56" alt="">
				<p class="t-m"><?php esc_html_e( 'Merci, c’est noté !', 'refungi-child' ); ?></p>
				<p class="t-text"><?php esc_html_e( 'On revient vers vous très vite pour caler la date de votre visite.', 'refungi-child' ); ?></p>
			</div>
		<?php else : ?>
			<form class="booking__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-form="visite" data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
				<?php wp_nonce_field( 'refungi_child_visite_request', 'visite_nonce' ); ?>
				<input type="hidden" name="action" value="refungi_child_visite_request">
				<input type="hidden" name="visite_lang" value="<?php echo esc_attr( $visite_lang ); ?>">
				<input type="hidden" name="redirect_to" value="<?php echo esc_url( $visite_redirect ); ?>">
				<div class="fields">
					<div class="field"><label class="visually-hidden" for="v-nom"><?php esc_html_e( 'Nom et prénom', 'refungi-child' ); ?></label><span class="field__control"><input id="v-nom" name="nom" type="text" placeholder="<?php esc_attr_e( 'Nom et prénom', 'refungi-child' ); ?>" autocomplete="name" maxlength="120" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-email"><?php esc_html_e( 'E-mail', 'refungi-child' ); ?></label><span class="field__control"><input id="v-email" name="email" type="email" placeholder="<?php esc_attr_e( 'E-mail', 'refungi-child' ); ?>" autocomplete="email" maxlength="160" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-orga"><?php esc_html_e( 'Entreprise, école ou asbl', 'refungi-child' ); ?></label><span class="field__control"><input id="v-orga" name="organisation" type="text" placeholder="<?php esc_attr_e( 'Entreprise, école ou asbl', 'refungi-child' ); ?>" autocomplete="organization" maxlength="160"></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-nb"><?php esc_html_e( 'Nombre de participants', 'refungi-child' ); ?></label><span class="field__control"><input id="v-nb" name="participants" type="number" min="1" max="99999" inputmode="numeric" placeholder="<?php esc_attr_e( 'Nombre de participants', 'refungi-child' ); ?>" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-date"><?php esc_html_e( 'Date souhaitée', 'refungi-child' ); ?></label><span class="field__control"><input id="v-date" name="date" type="text" placeholder="<?php esc_attr_e( 'Date souhaitée', 'refungi-child' ); ?>" maxlength="40" autocomplete="off" data-date-input></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-tel"><?php esc_html_e( 'Téléphone', 'refungi-child' ); ?></label><span class="field__control"><input id="v-tel" name="telephone" type="tel" placeholder="<?php esc_attr_e( 'Téléphone', 'refungi-child' ); ?>" autocomplete="tel" maxlength="40"></span><span class="field__error"></span></div>
					<div class="field field--full"><label class="visually-hidden" for="v-msg"><?php esc_html_e( 'Votre message', 'refungi-child' ); ?></label><span class="field__control"><textarea id="v-msg" name="message" placeholder="<?php esc_attr_e( 'Votre message', 'refungi-child' ); ?>" rows="3" maxlength="4000"></textarea></span><span class="field__error"></span></div>
				</div>
				<div class="visually-hidden" aria-hidden="true">
					<label for="v-refungi-hp">Website</label>
					<input id="v-refungi-hp" name="refungi_hp" type="text" tabindex="-1" autocomplete="off" value="">
				</div>
				<div class="form-actions">
					<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Envoyer la demande', 'refungi-child' ); ?></button>
					<p class="form-msg<?php echo 'error' === $visite_status ? ' is-error' : ''; ?>" data-msg aria-live="polite"><?php echo 'error' === $visite_status ? esc_html__( 'Oups, l’envoi n’a pas marché. Réessayez dans un instant.', 'refungi-child' ) : ''; ?></p>
				</div>
			</form>
		<?php endif; ?>
	</div>
</section>
	<?php
endwhile;
get_footer();
