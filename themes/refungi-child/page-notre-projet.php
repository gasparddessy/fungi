<?php
/**
 * Template Name: Refungi - Notre projet
 * Mockup notre-projet.html. Editor content, if any, prints first so
 * live copy can be managed in WordPress without code changes.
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
<section class="hero-img hero-img--projet">
	<div class="hero-img__bg" data-hero-parallax="0.1" aria-hidden="true">
		<img src="<?php echo esc_url( refungi_child_asset( 'img/projet-hero.jpg' ) ); ?>" alt="" width="1376" height="768" fetchpriority="high">
	</div>
	<div class="hero-img__fade hero-img__fade--mobile" aria-hidden="true"></div>
	<div class="container hero-img__content" data-hero-drift="0.1">
		<h1 class="t-xl" data-reveal style="--d:.1s"><?php esc_html_e( 'Ce que Bruxelles jette, on le fait pousser.', 'refungi-child' ); ?></h1>
		<p class="t-lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Le marc de café de la ville devient des pleurotes. Le nom change, la démarche reste la même.', 'refungi-child' ); ?></p>
		<div class="actions" data-reveal style="--d:.16s">
			<a class="btn btn--primary" href="<?php echo esc_url( refungi_child_page_url( 'box' ) ); ?>"><?php esc_html_e( 'Découvrir notre box', 'refungi-child' ); ?></a>
			<a class="btn btn--outline" href="#partenaire"><?php esc_html_e( 'Devenir partenaire', 'refungi-child' ); ?></a>
		</div>
	</div>
</section>

<?php if ( apply_filters( 'refungi_child_projet_show_editor_content', false ) && trim( get_the_content() ) !== '' ) : ?>
<section class="section container"><div class="refungi-entry entry-content"><?php the_content(); ?></div></section>
<?php endif; ?>

<section class="section container">
	<div class="intro">
		<h2 class="t-l" data-reveal><?php esc_html_e( 'Votre ferme urbaine de Tour & Taxis devient Refungi.', 'refungi-child' ); ?></h2>
		<p class="t-lead" data-reveal style="--d:.08s"><?php esc_html_e( 'Même lieu, même marc, mêmes pleurotes. Le marc de café est riche en nutriments et finit pourtant à la poubelle après une seule tasse. Chez nous, il repart pour un tour.', 'refungi-child' ); ?></p>
	</div>
</section>

<section class="section container" id="partenaire" aria-labelledby="partner-title">
	<article class="split-card split-card--partner" data-reveal>
		<div class="media split-card__media" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/restaurants.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Un barista vide le marc d’un porte-filtre', 'refungi-child' ); ?>" width="1376" height="768" loading="lazy" style="object-position: 35.5% 50%;"></div>
		<div class="split-card__body">
			<h2 class="t-l" id="partner-title"><?php esc_html_e( 'Votre marc, notre matière première.', 'refungi-child' ); ?></h2>
			<p class="t-text"><?php esc_html_e( 'Restos, cafés, hôtels, bureaux : vous gardez le marc de côté, on passe le récupérer. Il devient des pleurotes à quelques kilomètres de chez vous. Et vos clients le sauront.', 'refungi-child' ); ?></p>
			<dl class="dl">
				<div class="dl__row"><dt><?php esc_html_e( 'Pour qui', 'refungi-child' ); ?></dt><dd><?php esc_html_e( 'Restos, cafés, hôtels, bureaux', 'refungi-child' ); ?></dd></div>
				<div class="dl__row"><dt><?php esc_html_e( 'Où', 'refungi-child' ); ?></dt><dd><?php esc_html_e( 'Bruxelles et alentours', 'refungi-child' ); ?></dd></div>
				<div class="dl__row"><dt><?php esc_html_e( 'Rythme', 'refungi-child' ); ?></dt><dd><?php esc_html_e( 'Un passage régulier, calé sur votre volume', 'refungi-child' ); ?></dd></div>
			</dl>
			<div class="actions"><a class="btn btn--primary" href="mailto:hello@refungi.be?subject=<?php echo esc_attr( rawurlencode( __( 'Devenir partenaire', 'refungi-child' ) ) ); ?>"><?php esc_html_e( 'Devenir partenaire', 'refungi-child' ); ?></a></div>
		</div>
	</article>
</section>

<section class="section fullbleed" aria-label="<?php esc_attr_e( 'Des pleurotes en gros plan', 'refungi-child' ); ?>">
	<img src="<?php echo esc_url( refungi_child_asset( 'img/pleurotes-gros-plan.jpg' ) ); ?>" alt="" width="1440" height="960" loading="lazy" data-parallax="0.16">
</section>

<section class="section container grow" id="culture" aria-labelledby="grow-title">
	<div class="intro">
		<h2 class="t-l2" id="grow-title" data-reveal><?php esc_html_e( 'Des pleurotes bio, en 3 étapes', 'refungi-child' ); ?></h2>
		<p class="t-text" data-reveal style="--d:.06s"><?php esc_html_e( 'Chaque année, le monde produit 7 millions de tonnes de marc de café. Un déchet qui peut pourtant nourrir une nouvelle récolte : celle des champignons.', 'refungi-child' ); ?></p>
		<p class="t-text" data-reveal style="--d:.1s"><?php esc_html_e( 'Chaque jour, nous collectons le marc de café bio de notre partenaire Le Pain Quotidien, dans ses 30 restaurants. Il devient le substrat de nos pleurotes, elles aussi certifiées bio.', 'refungi-child' ); ?></p>
	</div>
	<div class="how__grid grow__grid">
		<article class="step-card" data-reveal>
			<div class="media r-18" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/etape-inoculation.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Une personne en tenue stérile remplit un sac de culture', 'refungi-child' ); ?>" width="1200" height="920" loading="lazy"></div>
			<h3><?php esc_html_e( '1. Inoculation', 'refungi-child' ); ?></h3>
			<p><?php esc_html_e( 'À l’atelier, on mélange le marc à de la paille et à du mycélium, la « semence » du champignon. Tout se fait en milieu stérile, pour qu’aucun autre micro-organisme ne prenne la place du pleurote. Le mélange part ensuite dans de grands sacs, façon punching-ball.', 'refungi-child' ); ?></p>
		</article>
		<article class="step-card" data-reveal style="--d:.1s">
			<div class="media r-18" data-reveal="media" style="--d:.1s"><img src="<?php echo esc_url( refungi_child_asset( 'img/incubation-sacs.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Quatre sacs de culture, du marc tout juste ensemencé au substrat entièrement blanchi par le mycélium', 'refungi-child' ); ?>" width="1170" height="1555" loading="lazy"></div>
			<h3><?php esc_html_e( '2. Incubation', 'refungi-child' ); ?></h3>
			<p><?php esc_html_e( 'Les sacs passent environ deux semaines dans une salle d’incubation, propre et plongée dans le noir. Le mycélium y colonise le substrat en « mangeant » le marc : noir au départ, le sac blanchit petit à petit.', 'refungi-child' ); ?></p>
		</article>
		<article class="step-card" data-reveal style="--d:.2s">
			<div class="media r-18" data-reveal="media" style="--d:.2s"><img src="<?php echo esc_url( refungi_child_asset( 'img/fructification-pleurotes-bleues.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Des petites pleurotes bleues sortent d’un sac de culture blanchi par le mycélium', 'refungi-child' ); ?>" width="1200" height="1600" loading="lazy"></div>
			<h3><?php esc_html_e( '3. Fructification', 'refungi-child' ); ?></h3>
			<p><?php esc_html_e( 'Quand tout le substrat est colonisé, on pousse le mycélium à se reproduire : un choc de lumière, de fraîcheur et d’humidité, dans la salle de fructification. Quelques jours plus tard, les pleurotes sont prêtes à cueillir. Et le substrat usé sert ensuite de terreau pour faire pousser d’autres légumes.', 'refungi-child' ); ?></p>
		</article>
	</div>
	<aside class="did-you-know" data-reveal aria-label="<?php esc_attr_e( 'Le saviez-vous ?', 'refungi-child' ); ?>">
		<div class="media did-you-know__media"><img src="<?php echo esc_url( refungi_child_asset( 'img/tartine-latte.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Une tartine de pleurotes poêlées et un latte avec un champignon dessiné dans la mousse', 'refungi-child' ); ?>" width="1400" height="1037" loading="lazy"></div>
		<div>
			<p class="did-you-know__label"><?php esc_html_e( 'Le saviez-vous ?', 'refungi-child' ); ?></p>
			<p class="t-text"><?php esc_html_e( 'Le pleurote est riche en vitamines (B2, B3, B5 et D) et en minéraux : cuivre, zinc, fer, phosphore et potassium.', 'refungi-child' ); ?></p>
		</div>
	</aside>
</section>

<section class="section container team" id="equipe" aria-labelledby="team-title">
	<div class="intro">
		<h2 class="t-l2" id="team-title" data-reveal><?php esc_html_e( 'Notre équipe', 'refungi-child' ); ?></h2>
		<p class="t-text" data-reveal style="--d:.06s"><?php esc_html_e( 'Celles et ceux qui font pousser Refungi, de la collecte du marc à la récolte.', 'refungi-child' ); ?></p>
	</div>
	<div class="media team__photo" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/equipe.jpg' ) ); ?>" alt="<?php esc_attr_e( 'L’équipe Refungi tient un sac de culture de pleurotes, sous une grande halle de verre et de bois', 'refungi-child' ); ?>" width="2000" height="1500" loading="lazy" style="object-position: 50% 62%;"></div>
	<ul class="team__list" role="list">
		<li data-reveal><span class="team__name">Christopher</span><span class="team__role"><?php esc_html_e( 'Maraîcher urbain', 'refungi-child' ); ?></span></li>
		<li data-reveal style="--d:.08s"><span class="team__name">Morgane</span><span class="team__role"><?php esc_html_e( 'Équipe production', 'refungi-child' ); ?></span></li>
		<li data-reveal style="--d:.16s"><span class="team__name">Bastian</span><span class="team__role"><?php esc_html_e( 'Équipe production', 'refungi-child' ); ?></span></li>
	</ul>
</section>

<section class="section container partners" aria-labelledby="partners-title">
	<div class="intro">
		<h2 class="t-l2" id="partners-title" data-reveal><?php esc_html_e( 'Ils travaillent avec nous', 'refungi-child' ); ?></h2>
		<p class="t-text" data-reveal style="--d:.06s"><?php esc_html_e( 'Les entreprises avec qui nous collaborons.', 'refungi-child' ); ?></p>
	</div>
	<ul class="partners__grid" role="list">
		<li class="partners__logo" data-reveal><img src="<?php echo esc_url( refungi_child_asset( 'partenaires/crema-and-more.png' ) ); ?>" alt="Crema and More" width="354" height="127" loading="lazy" style="--w:118px"></li>
		<li class="partners__logo" data-reveal style="--d:0.05s"><img src="<?php echo esc_url( refungi_child_asset( 'partenaires/le-pain-quotidien.png' ) ); ?>" alt="Le Pain Quotidien" width="569" height="694" loading="lazy" style="--w:59px"></li>
		<li class="partners__logo" data-reveal style="--d:0.1s"><img src="<?php echo esc_url( refungi_child_asset( 'partenaires/ciano.png' ) ); ?>" alt="Ciano" width="283" height="81" loading="lazy" style="--w:132px"></li>
		<li class="partners__logo" data-reveal style="--d:0.15s"><img src="<?php echo esc_url( refungi_child_asset( 'partenaires/freres-debekker.png' ) ); ?>" alt="Les Frères Debekker" width="312" height="143" loading="lazy" style="--w:104px"></li>
		<li class="partners__logo" data-reveal style="--d:0.2s"><img src="<?php echo esc_url( refungi_child_asset( 'partenaires/cabas.png' ) ); ?>" alt="Cabas" width="246" height="118" loading="lazy" style="--w:102px"></li>
	</ul>
</section>
<?php
endwhile;
get_footer();
