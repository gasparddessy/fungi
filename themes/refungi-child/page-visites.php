<?php
/**
 * Template Name: Refungi - Visites
 * Mockup visites.html offers (no EUR prices in the mockup; live Bookly
 * prices stay inside Bookly). Live engine is Bookly: when editor content
 * contains a Bookly widget, only the Bookly widget block renders inside
 * #reserver so legacy WPBakery sections never clutter the mockup layout.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$raw_content      = trim( (string) get_the_content() );
	$rendered_content = '' !== $raw_content ? apply_filters( 'the_content', $raw_content ) : '';
	$bookly_markup    = function_exists( 'refungi_child_extract_bookly_markup' ) ? refungi_child_extract_bookly_markup( $rendered_content ) : '';
	$is_legacy        = function_exists( 'refungi_child_is_legacy_builder_content' ) ? refungi_child_is_legacy_builder_content( $rendered_content ) : false;
	$endpoint         = (string) apply_filters( 'refungi_child_visite_endpoint', '' );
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
			<p class="t-text"><?php esc_html_e( 'Dites-nous la formule qui vous intéresse et quand vous aimeriez venir. On revient vers vous très vite. Tarification minimum pour 10 personnes.', 'refungi-child' ); ?></p>
			<p class="t-text refungi-booking-note"><?php esc_html_e( 'Vous pouvez aussi écrire à', 'refungi-child' ); ?> <a href="mailto:hello@refungi.be">hello@refungi.be</a>.</p>
		</div>
		<?php if ( '' !== $bookly_markup ) : ?>
			<div class="refungi-booking-content entry-content"><?php echo $bookly_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- verbatim Bookly widget markup from the_content. ?></div>
		<?php elseif ( '' !== $rendered_content && ! $is_legacy ) : ?>
			<div class="refungi-booking-content entry-content"><?php echo $rendered_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered post content. ?></div>
		<?php elseif ( '' !== $endpoint ) : ?>
			<form class="booking__form" data-form="visite" data-endpoint="<?php echo esc_url( $endpoint ); ?>" novalidate>
				<div class="fields">
					<div class="field"><label class="visually-hidden" for="v-nom"><?php esc_html_e( 'Nom et prénom', 'refungi-child' ); ?></label><span class="field__control"><input id="v-nom" name="nom" type="text" placeholder="<?php esc_attr_e( 'Nom et prénom', 'refungi-child' ); ?>" autocomplete="name" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-email">E-mail</label><span class="field__control"><input id="v-email" name="email" type="email" placeholder="E-mail" autocomplete="email" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-orga"><?php esc_html_e( 'Entreprise, école ou asbl', 'refungi-child' ); ?></label><span class="field__control"><input id="v-orga" name="organisation" type="text" placeholder="<?php esc_attr_e( 'Entreprise, école ou asbl', 'refungi-child' ); ?>" autocomplete="organization"></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-nb"><?php esc_html_e( 'Nombre de participants', 'refungi-child' ); ?></label><span class="field__control"><input id="v-nb" name="participants" type="number" min="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Nombre de participants', 'refungi-child' ); ?>" required></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-date"><?php esc_html_e( 'Date souhaitée', 'refungi-child' ); ?></label><span class="field__control"><input id="v-date" name="date" type="text" placeholder="<?php esc_attr_e( 'Date souhaitée', 'refungi-child' ); ?>" data-date-input></span><span class="field__error"></span></div>
					<div class="field"><label class="visually-hidden" for="v-tel"><?php esc_html_e( 'Téléphone', 'refungi-child' ); ?></label><span class="field__control"><input id="v-tel" name="telephone" type="tel" placeholder="<?php esc_attr_e( 'Téléphone', 'refungi-child' ); ?>" autocomplete="tel"></span><span class="field__error"></span></div>
					<div class="field field--full"><label class="visually-hidden" for="v-msg"><?php esc_html_e( 'Votre message', 'refungi-child' ); ?></label><span class="field__control"><textarea id="v-msg" name="message" placeholder="<?php esc_attr_e( 'Votre message', 'refungi-child' ); ?>" rows="3"></textarea></span><span class="field__error"></span></div>
				</div>
				<div class="form-actions">
					<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Envoyer la demande', 'refungi-child' ); ?></button>
					<p class="form-msg" data-msg aria-live="polite"></p>
				</div>
			</form>
		<?php else : ?>
			<div class="refungi-booking-email">
				<p class="t-lead"><?php esc_html_e( 'Les réservations se font uniquement par e-mail via', 'refungi-child' ); ?> <a href="mailto:hello@refungi.be">hello@refungi.be</a>.</p>
				<div class="actions"><a class="btn btn--primary" href="mailto:hello@refungi.be?subject=<?php echo esc_attr( rawurlencode( __( 'Réserver une visite', 'refungi-child' ) ) ); ?>"><?php esc_html_e( 'Écrire à hello@refungi.be', 'refungi-child' ); ?></a></div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
endwhile;
get_footer();
