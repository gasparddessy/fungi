<?php
/**
 * Front page (mockup index.html). Price and product link come from
 * WooCommerce, never from mockup values (live kit stays live price
 * until Gaspard/Chris decide otherwise).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$box = refungi_child_box_product();
$box_url = refungi_child_page_url( 'box' );
?>
<section class="hero-home">
	<div class="hero-home__visual" aria-hidden="true">
		<img src="<?php echo esc_url( refungi_child_asset( 'img/hero-pleurotes.png' ) ); ?>" alt="" width="1376" height="768" fetchpriority="high" data-scroll-zoom="0.08" style="transform-origin: 50% 0;">
	</div>
	<div class="container hero-home__inner">
		<div class="hero-home__content" data-hero-drift="0.12">
			<h1>
				<span class="visually-hidden">Refungi</span>
				<svg class="wordmark" viewBox="0 0 573.5 155" width="573.5" height="155" aria-hidden="true" focusable="false"><path style="--i:0" d="M0 128.537V30.6098H24.0016L25.8374 43.1566C33.0219 31.8339 44.1821 27.0905 58.8592 29.2327V57.8456C55.6479 56.9275 51.6734 56.4685 48.0045 56.4685C37.7621 56.4685 29.0474 61.2118 29.0474 73.6056V128.537H0Z"/><path style="--i:1" d="M112.927 130.805C83.1387 130.805 59.6134 111.871 59.6134 78.7745C59.6134 48.1413 80.8471 27.9756 110.33 27.9756C138.59 27.9756 158.601 47.3715 159.976 76.6194L93.6795 95.2456C97.9561 102.173 105.593 106.329 116.898 106.329C128.508 106.329 140.729 102.481 148.978 96.0153L147.909 122.03C138.285 127.88 125.606 130.805 112.927 130.805ZM89.4016 76.4654L128.05 65.8438C125.758 57.5313 118.579 52.2975 109.566 52.2975C98.2614 52.2975 89.7069 60.4561 89.4016 76.4654Z"/><path style="--i:2" d="M174.58 128.537V69.0025H162.24V42.6112H174.58V37.3944C174.58 15.4528 188.138 3.02439 209.161 3.02439C215.863 3.02439 221.957 4.25188 227.136 6.40001V30.3363C223.785 28.9553 220.282 28.0346 216.016 28.0346C207.789 28.0346 203.524 32.0241 203.524 40.0028V42.6112H226.832V69.0025H203.524V128.537H174.58Z"/><path style="--i:3" d="M325.235 128.502H301.222L299.693 116.987C293.27 125.738 283.941 130.805 271.858 130.805C250.904 130.805 233.928 115.605 233.928 89.5054V30.2439H262.987V84.5926C262.987 96.8747 270.481 103.169 279.504 103.169C288.682 103.169 296.176 96.7212 296.176 84.5926V30.2439H325.235V128.502Z"/><path style="--i:4" d="M338.062 30.2786H362.075L363.605 41.7931C370.027 33.0421 379.357 27.9756 391.44 27.9756C412.394 27.9756 429.37 43.1749 429.37 69.2746V128.537H400.311V74.1875C400.311 61.9052 392.816 55.6106 383.792 55.6106C374.616 55.6106 367.122 62.0588 367.122 74.1875V128.537H338.062V30.2786Z"/><path style="--i:5" d="M437.976 74.2936C437.976 49.1883 456.938 30.2439 483.854 30.2439H529.732V51.8066L520.555 53.1928C526.367 58.4295 529.732 66.5925 529.732 76.2957C529.732 100.939 510.31 118.959 484.006 118.959H472.842C469.478 118.959 466.572 121.116 466.572 124.35C466.572 127.892 469.172 130.048 472.842 130.048H528.814L525.755 155H466.726C447.915 155 437.67 142.524 437.67 129.125C437.67 120.037 442.564 110.334 451.892 106.022C443.481 99.2448 437.976 87.6933 437.976 74.2936ZM467.337 74.6016C467.337 84.6129 474.677 91.2357 483.854 91.2357C493.029 91.2357 500.369 84.6129 500.369 74.6016C500.369 64.5902 493.029 57.9674 483.854 57.9674C474.677 57.9674 467.337 64.5902 467.337 74.6016Z"/><path style="--i:6" d="M540.514 128.537V42.4355H569.799V128.537H540.514ZM555.465 35.5166C544.984 35.5166 537.277 27.9827 537.277 17.8351C537.277 7.53382 545.138 0 555.465 0C565.792 0 573.498 7.53382 573.498 17.8351C573.498 27.9827 565.792 35.5166 555.465 35.5166Z"/></svg>
			</h1>
			<p class="hero-home__title" data-reveal style="--d:.5s"><?php esc_html_e( 'Le café d’aujourd’hui, les champignons de demain.', 'refungi-child' ); ?></p>
			<p class="t-lead hero-home__lead" data-reveal style="--d:.55s"><?php esc_html_e( 'On collecte le marc de café des restos et des bureaux bruxellois, et on y fait pousser des pleurotes. Avec notre box, tu peux faire pareil chez toi.', 'refungi-child' ); ?></p>
			<div class="actions hero-home__actions" data-reveal style="--d:.55s">
				<a class="btn btn--primary" href="<?php echo esc_url( $box_url ); ?>"><?php esc_html_e( 'Découvrir notre box', 'refungi-child' ); ?></a>
				<a class="btn btn--outline" href="<?php echo esc_url( refungi_child_page_url( 'projet' ) ); ?>"><?php esc_html_e( 'Notre projet', 'refungi-child' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section container">
	<div class="manifeste">
		<h2 class="t-manifeste" data-reveal><?php esc_html_e( 'De la tasse à l’assiette, sans passer par la poubelle.', 'refungi-child' ); ?></h2>
		<p class="t-text" data-reveal style="--d:.1s"><?php esc_html_e( 'Un espresso n’utilise que 0,2 % du café. Le reste, le marc est jeté. Pour nous, c’est le début de l’histoire.', 'refungi-child' ); ?></p>
	</div>
	<div class="how section">
		<div class="how__head" data-reveal>
			<h2 class="how__title"><?php esc_html_e( 'Comment ça marche, en 3 étapes', 'refungi-child' ); ?></h2>
			<p class="t-text"><?php esc_html_e( 'Tout se passe à Bruxelles, en circuit court.', 'refungi-child' ); ?></p>
		</div>
		<div class="how__grid">
			<article class="step-card" data-reveal>
				<div class="media r-18" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/etape-cafe.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Un barista tasse le café moulu dans un porte-filtre', 'refungi-child' ); ?>" width="1400" height="781" loading="lazy"></div>
				<h3><?php esc_html_e( '1. Le café', 'refungi-child' ); ?></h3>
				<p><?php esc_html_e( 'Les restos et les bureaux bruxellois gardent leur marc au lieu de le jeter.', 'refungi-child' ); ?></p>
			</article>
			<article class="step-card" data-reveal style="--d:.1s">
				<div class="media r-18" data-reveal="media" style="--d:.1s"><img src="<?php echo esc_url( refungi_child_asset( 'img/etape-marc.png' ) ); ?>" alt="<?php esc_attr_e( 'Du marc de café dans un bol en verre, à côté de grains de café', 'refungi-child' ); ?>" width="643" height="654" loading="lazy"></div>
				<h3><?php esc_html_e( '2. Le marc', 'refungi-child' ); ?></h3>
				<p><?php esc_html_e( 'On le collecte, on le mélange à de la paille et au mycélium. Direction la ferme.', 'refungi-child' ); ?></p>
			</article>
			<article class="step-card" data-reveal style="--d:.2s">
				<div class="media r-18" data-reveal="media" style="--d:.2s"><img src="<?php echo esc_url( refungi_child_asset( 'img/boucle-pleurotes.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Une grappe de pleurotes blanches', 'refungi-child' ); ?>" width="1280" height="720" loading="lazy" style="object-position: 63.4% 50%;"></div>
				<h3><?php esc_html_e( '3. Les pleurotes', 'refungi-child' ); ?></h3>
				<p><?php esc_html_e( 'Quelques jours plus tard, les pleurotes percent. Il n’y a plus qu’à cueillir.', 'refungi-child' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section container" aria-labelledby="box-title">
	<article class="split-card" data-reveal>
		<a class="media split-card__media" href="<?php echo esc_url( $box_url ); ?>" data-reveal="media" aria-label="<?php esc_attr_e( 'Voir la box à pleurotes', 'refungi-child' ); ?>">
			<img src="<?php echo esc_url( refungi_child_asset( 'img/packshot.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box à pleurotes Refungi', 'refungi-child' ); ?>" width="1200" height="1600" loading="lazy">
		</a>
		<div class="split-card__body">
			<h2 class="t-l" id="box-title"><?php esc_html_e( 'La box à pleurotes', 'refungi-child' ); ?></h2>
			<p class="t-text"><?php esc_html_e( 'Posez-la sur une étagère, une table basse, un plan de travail. Ouvrez sa fenêtre, brumisez matin et soir : en une douzaine de jours, une grappe de pleurotes s’en échappe, plus vivante qu’un bouquet. Avant d’arriver chez vous, cette box a déjà eu une vie, celle d’un café bu à Bruxelles. Elle décore, puis elle se mange. Rien ne se perd.', 'refungi-child' ); ?></p>
			<ul class="specs">
				<li><?php esc_html_e( 'Marc de café collecté à Bruxelles', 'refungi-child' ); ?></li>
				<li><?php esc_html_e( 'Préparée à la main, à la ferme', 'refungi-child' ); ?></li>
				<li><?php esc_html_e( 'Première récolte en 7 à 12 jours', 'refungi-child' ); ?></li>
			</ul>
			<?php if ( $box ) : ?>
				<p class="price"><?php echo wp_kses_post( $box->get_price_html() ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<?php if ( $box ) : ?>
					<?php $refungi_ajax_atc = $box->is_type( 'simple' ) && $box->is_purchasable() && $box->is_in_stock(); ?>
					<a class="btn btn--primary<?php echo $refungi_ajax_atc ? ' button add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url( $box->add_to_cart_url() ); ?>"<?php if ( $refungi_ajax_atc ) : ?> data-quantity="1" data-product_sku="<?php echo esc_attr( $box->get_sku() ); ?>" aria-label="<?php echo esc_attr( $box->get_name() ); ?>" rel="nofollow"<?php endif; ?> data-product_id="<?php echo esc_attr( $box->get_id() ); ?>"><?php esc_html_e( 'Ajouter au panier', 'refungi-child' ); ?></a>
				<?php endif; ?>
				<a class="btn btn--outline" href="<?php echo esc_url( $box_url ); ?>"><?php esc_html_e( 'Voir la box', 'refungi-child' ); ?></a>
			</div>
		</div>
	</article>
</section>

<section class="section fullbleed" aria-label="<?php esc_attr_e( 'Chaque tasse a un avenir', 'refungi-child' ); ?>">
	<img src="<?php echo esc_url( refungi_child_asset( 'img/domes.jpg' ) ); ?>" alt="" width="1376" height="768" loading="lazy" data-parallax="0.16">
	<div class="fullbleed__veil"></div>
	<div class="container fullbleed__title"><p class="t-xl" data-reveal><?php esc_html_e( 'Chaque tasse a un avenir.', 'refungi-child' ); ?></p></div>
</section>

<section class="section container" aria-labelledby="ensemble-title">
	<h2 class="t-l" id="ensemble-title" data-reveal><?php esc_html_e( 'Travaillons ensemble.', 'refungi-child' ); ?></h2>
	<div class="duo">
		<article class="duo__item zoom-group" data-reveal>
			<a class="media" href="<?php echo esc_url( refungi_child_page_url( 'projet' ) . '#partenaire' ); ?>" data-reveal="media" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( refungi_child_asset( 'img/restaurants.jpg' ) ); ?>" alt="" width="1376" height="768" loading="lazy"></a>
			<h3 class="t-m"><?php esc_html_e( 'Restos & bureaux', 'refungi-child' ); ?></h3>
			<p class="t-text"><?php esc_html_e( 'Gardez votre marc, on passe le chercher. Votre café a une seconde vie, et vos clients le sauront.', 'refungi-child' ); ?></p>
			<div class="link-wrap"><a class="link" href="<?php echo esc_url( refungi_child_page_url( 'projet' ) . '#partenaire' ); ?>"><?php esc_html_e( 'Devenir partenaire', 'refungi-child' ); ?> <span class="arrow">&rarr;</span></a></div>
		</article>
		<article class="duo__item zoom-group" data-reveal style="--d:.12s">
			<a class="media" href="<?php echo esc_url( refungi_child_page_url( 'visites' ) . '#reserver' ); ?>" data-reveal="media" style="--d:.12s" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( refungi_child_asset( 'img/ecoles.jpg' ) ); ?>" alt="" width="1376" height="768" loading="lazy"></a>
			<h3 class="t-m"><?php esc_html_e( 'Visites & ateliers', 'refungi-child' ); ?></h3>
			<p class="t-text"><?php esc_html_e( 'Découvrez le monde fascinant des champignons, du marc à la récolte. Un team building ludique et enrichissant pour vos équipes, ou une sortie qui cultive la curiosité de vos élèves.', 'refungi-child' ); ?></p>
			<div class="link-wrap"><a class="link" href="<?php echo esc_url( refungi_child_page_url( 'visites' ) . '#reserver' ); ?>"><?php esc_html_e( 'Réserver une visite', 'refungi-child' ); ?> <span class="arrow">&rarr;</span></a></div>
		</article>
	</div>
</section>

<section class="section container" aria-labelledby="noel-title">
	<article class="gift-card" data-reveal>
		<div class="gift-card__body">
			<h2 class="t-l" id="noel-title"><?php esc_html_e( 'À chaque Noël, un champignon.', 'refungi-child' ); ?></h2>
			<p class="t-lead"><?php esc_html_e( 'Un cadeau qui ne finit pas au placard : il pousse, puis il se mange.', 'refungi-child' ); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url( $box_url ); ?>"><?php esc_html_e( 'Offrir la box', 'refungi-child' ); ?></a>
		</div>
		<div class="media gift-card__media" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/noel-sapin.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box Refungi dans un décor de Noël', 'refungi-child' ); ?>" width="1328" height="1176" loading="lazy"></div>
	</article>
</section>
<?php
get_footer();
