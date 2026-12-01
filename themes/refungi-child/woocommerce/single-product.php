<?php
/**
 * Single product: La box layout (mockup la-box.html) around standard
 * WooCommerce product data and hooks.
 * - Title, price HTML, gallery and add-to-cart form are WooCommerce.
 * - Price is never hardcoded (mockup mockup price is not used; live kit
 *   price stays whatever WooCommerce holds, currently live price).
 * - Shipping text never promises the mockup mockup flat rate rate or farm
 *   pickup: it points to the real rates shown at checkout (bpost).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		continue;
	}
	$gallery_ids = $product->get_gallery_image_ids();
	$main_id = $product->get_image_id();
?>
<div class="container">
	<section class="product" aria-labelledby="product-title">
		<div class="gallery" data-gallery>
			<div class="media gallery__main" data-reveal="media">
				<?php if ( $main_id ) : ?>
					<?php echo wp_get_attachment_image( $main_id, 'large', false, array( 'data-gallery-main' => '', 'fetchpriority' => 'high', 'alt' => get_post_meta( $main_id, '_wp_attachment_image_alt', true ) ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( refungi_child_asset( 'img/packshot.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box à pleurotes Refungi, vue de trois quarts', 'refungi-child' ); ?>" width="1200" height="1600" fetchpriority="high" data-gallery-main>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $gallery_ids ) ) : ?>
				<div class="gallery__thumbs">
					<?php foreach ( array_slice( $gallery_ids, 0, 3 ) as $gid ) : ?>
						<button class="media gallery__thumb" type="button" data-gallery-thumb data-reveal="media" aria-label="<?php echo esc_attr( wp_strip_all_tags( get_post_meta( $gid, '_wp_attachment_image_alt', true ) ) ); ?>">
							<?php echo wp_get_attachment_image( $gid, 'medium', false, array( 'loading' => 'lazy', 'alt' => get_post_meta( $gid, '_wp_attachment_image_alt', true ) ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php elseif ( ! $main_id ) : ?>
				<div class="gallery__thumbs">
					<?php foreach ( array( 'galerie-2.jpg', 'galerie-3.jpg', 'galerie-4.jpg' ) as $fallback ) : ?>
						<button class="media gallery__thumb" type="button" data-gallery-thumb data-reveal="media" aria-label="<?php esc_attr_e( 'Voir la box', 'refungi-child' ); ?>">
							<img src="<?php echo esc_url( refungi_child_asset( 'img/' . $fallback ) ); ?>" alt="" width="1200" height="1600" loading="lazy">
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="product__info">
			<?php
			// The custom refugi gallery replaces the default WC image
			// block, so do not let woocommerce_before_single_product_summary
			// print it a second time inside this column. Other callbacks
			// on the hook (sale flash etc.) keep firing.
			if ( has_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images' ) ) {
				remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
			}
			do_action( 'woocommerce_before_single_product_summary' );
			?>
			<h1 class="t-l" id="product-title" data-reveal><?php the_title(); ?></h1>
			<p class="price" data-reveal style="--d:.05s"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
			<div class="t-text product__desc" data-reveal style="--d:.1s">
				<?php
				$short = $product->get_short_description();
				echo $short ? wp_kses_post( wpautop( $short ) ) : esc_html__( 'Des pleurotes qui poussent chez toi, sur du marc de café bruxellois. Première récolte en 2 à 3 semaines.', 'refungi-child' );
				?>
			</div>
			<div data-reveal style="--d:.15s">
				<?php
				// Standard WC add-to-cart (quantity, variations, stock,
				// AJAX hooks). Do not replace with mockup data-add-to-cart.
				woocommerce_template_single_add_to_cart();
				?>
			</div>
			<p class="t-small product__note" data-reveal style="--d:.18s"><?php esc_html_e( 'Livraison en Belgique : les options et tarifs réels s’affichent à la commande.', 'refungi-child' ); ?></p>

			<div class="accordion" data-accordion data-reveal style="--d:.22s">
				<div class="acc-item is-open">
					<button class="acc-head" type="button" aria-expanded="true" aria-controls="acc-box" id="acc-box-h"><span><?php esc_html_e( 'Dans la box', 'refungi-child' ); ?></span><span class="acc-icon" aria-hidden="true"></span></button>
					<div class="acc-panel" id="acc-box" role="region" aria-labelledby="acc-box-h"><div><p><?php esc_html_e( 'Un sac de marc de café et de paille, ensemencé de mycélium de pleurote. Un pulvérisateur. Un mode d’emploi. C’est tout.', 'refungi-child' ); ?></p></div></div>
				</div>
				<div class="acc-item">
					<button class="acc-head" type="button" aria-expanded="false" aria-controls="acc-dimensions" id="acc-dimensions-h"><span><?php esc_html_e( 'Dimensions', 'refungi-child' ); ?></span><span class="acc-icon" aria-hidden="true"></span></button>
					<div class="acc-panel" id="acc-dimensions" role="region" aria-labelledby="acc-dimensions-h"><div><p>
						<?php
						$w = $product->get_weight();
						$dims = function_exists( 'wc_format_dimensions' ) ? wc_format_dimensions( $product->get_dimensions( false ) ) : '';
						echo $dims && 'N/A' !== $dims ? esc_html( $dims ) . '. ' : '';
						esc_html_e( 'Elle trouve sa place sur une étagère ou dans un coin du plan de travail.', 'refungi-child' );
						?>
					</p></div></div>
				</div>
				<div class="acc-item">
					<button class="acc-head" type="button" aria-expanded="false" aria-controls="acc-pousse" id="acc-pousse-h"><span><?php esc_html_e( 'Comment ça pousse', 'refungi-child' ); ?></span><span class="acc-icon" aria-hidden="true"></span></button>
					<div class="acc-panel" id="acc-pousse" role="region" aria-labelledby="acc-pousse-h"><div><p><?php esc_html_e( 'Le mycélium a déjà colonisé le marc. Dès que tu ouvres la fenêtre et que tu brumises, les pleurotes cherchent la lumière et sortent par l’ouverture : une première grappe en une douzaine de jours.', 'refungi-child' ); ?></p></div></div>
				</div>
				<div class="acc-item">
					<button class="acc-head" type="button" aria-expanded="false" aria-controls="acc-entretien" id="acc-entretien-h"><span><?php esc_html_e( 'Entretien', 'refungi-child' ); ?></span><span class="acc-icon" aria-hidden="true"></span></button>
					<div class="acc-panel" id="acc-entretien" role="region" aria-labelledby="acc-entretien-h"><div><p><?php esc_html_e( 'Brumise l’ouverture deux fois par jour, matin et soir. Garde la box à la lumière du jour, mais jamais en plein soleil ni contre un radiateur.', 'refungi-child' ); ?></p></div></div>
				</div>
				<div class="acc-item">
					<button class="acc-head" type="button" aria-expanded="false" aria-controls="acc-livraison" id="acc-livraison-h"><span><?php esc_html_e( 'Livraison & retrait', 'refungi-child' ); ?></span><span class="acc-icon" aria-hidden="true"></span></button>
					<div class="acc-panel" id="acc-livraison" role="region" aria-labelledby="acc-livraison-h"><div><p><?php esc_html_e( 'Les modes de livraison disponibles et leurs tarifs sont calculés à la commande selon ton adresse en Belgique.', 'refungi-child' ); ?></p></div></div>
				</div>
			</div>
		</div>
	</section>
</div>

<div class="container">
	<?php
	// Full-width below the buy column: product data tabs (including
	// the description), upsells and related products. This hook used
	// to fire inside the sticky .product__info column, which would
	// squeeze tabs/related into 480px and duplicate the description
	// printed separately. It now renders once, full width.
	do_action( 'woocommerce_after_single_product_summary' );
	?>
</div>

<section class="section container" aria-labelledby="howto-title">
	<div class="howto">
		<div class="howto__inner">
			<div class="howto__intro" data-reveal>
				<h2 class="t-m" id="howto-title"><?php esc_html_e( 'Mode d’emploi en 3 étapes', 'refungi-child' ); ?></h2>
				<p class="t-text"><?php esc_html_e( 'Aucune expérience nécessaire.', 'refungi-child' ); ?></p>
			</div>
			<div class="howto__step" data-reveal style="--d:.08s">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/picto-ouvrir.svg' ) ); ?>" width="48" height="48" alt="">
				<div><h3 class="t-s"><?php esc_html_e( 'Ouvre', 'refungi-child' ); ?></h3><p class="t-text"><?php esc_html_e( 'Découpe la fenêtre prédécoupée sur la face avant, puis incise le sac en croix juste derrière. Après la première récolte, tu peux ouvrir l’autre côté de la box pour lancer un nouveau cycle de culture : on conseille d’ouvrir un seul côté à la fois.', 'refungi-child' ); ?></p></div>
			</div>
			<span class="howto__sep" aria-hidden="true"></span>
			<div class="howto__step" data-reveal style="--d:.16s">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/picto-brumiser.svg' ) ); ?>" width="48" height="48" alt="">
				<div><h3 class="t-s"><?php esc_html_e( 'Brumise', 'refungi-child' ); ?></h3><p class="t-text"><?php esc_html_e( 'Vaporise de l’eau sur l’ouverture deux fois par jour, matin et soir.', 'refungi-child' ); ?></p></div>
			</div>
			<span class="howto__sep" aria-hidden="true"></span>
			<div class="howto__step" data-reveal style="--d:.24s">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/picto-recolter.svg' ) ); ?>" width="48" height="48" alt="">
				<div><h3 class="t-s"><?php esc_html_e( 'Récolte', 'refungi-child' ); ?></h3><p class="t-text"><?php esc_html_e( 'Coupe la grappe à la base quand le bord des chapeaux commence à s’aplatir, après une douzaine de jours.', 'refungi-child' ); ?></p></div>
			</div>
		</div>
	</div>
</section>

<section class="section container" aria-labelledby="life-title">
	<div class="life">
		<div class="life__text">
			<h2 class="t-l" id="life-title" data-reveal><?php esc_html_e( 'Pose-la, ouvre-la, regarde-la pousser.', 'refungi-child' ); ?></h2>
			<p class="t-lead" data-reveal style="--d:.08s"><?php esc_html_e( 'Pose-la sur une étagère, une table basse, un plan de travail. Ouvre sa fenêtre, brumise matin et soir : en une douzaine de jours, une grappe de pleurotes s’en échappe, plus vivante qu’un bouquet. Avant d’arriver chez toi, cette box a déjà eu une vie, celle d’un café bu à Bruxelles. Elle décore, puis elle se mange. Rien ne se perd.', 'refungi-child' ); ?></p>
			<p class="t-text" data-reveal style="--d:.16s"><?php esc_html_e( 'Son motif de demi-cercles raconte notre histoire en image : la tasse, le marc, le chapeau du champignon. Une petite œuvre graphique, imprimée et dorée à chaud, qui n’a pas besoin d’être rangée.', 'refungi-child' ); ?></p>
		</div>
		<div data-float="0.05"><div class="media life__shelf" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/chez-toi-etagere.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box posée sur une étagère en bois, près d’une fenêtre', 'refungi-child' ); ?>" width="1208" height="1500" loading="lazy"></div></div>
		<div data-float="0.025"><div class="media life__kitchen" data-reveal="media"><img src="<?php echo esc_url( refungi_child_asset( 'img/chez-toi-cuisine.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box sur un plan de travail de cuisine, à côté d’une planche en bois', 'refungi-child' ); ?>" width="1400" height="939" loading="lazy"></div></div>
		<div data-float="0.08"><div class="media life__machine" data-reveal="media" style="--d:.12s"><img src="<?php echo esc_url( refungi_child_asset( 'img/chez-toi-machine.jpg' ) ); ?>" alt="<?php esc_attr_e( 'La box à côté d’une machine à espresso', 'refungi-child' ); ?>" width="1400" height="939" loading="lazy"></div></div>
	</div>
</section>

<section class="section fullbleed" aria-label="<?php esc_attr_e( 'La box Refungi en gros plan', 'refungi-child' ); ?>">
	<img src="<?php echo esc_url( refungi_child_asset( 'img/box-plein-cadre.jpg' ) ); ?>" alt="" width="1512" height="1310" loading="lazy" data-parallax="0.16">
</section>

<section class="section container faq" id="faq" aria-labelledby="faq-title">
	<div class="faq__intro" data-reveal>
		<h2 class="t-l2" id="faq-title"><?php esc_html_e( 'Questions fréquentes', 'refungi-child' ); ?></h2>
		<p class="t-text"><?php esc_html_e( 'Une autre question ? Écris-nous à', 'refungi-child' ); ?> <a href="mailto:hello@refungi.be">hello@refungi.be</a>, <?php esc_html_e( 'on te répond vite.', 'refungi-child' ); ?></p>
	</div>
	<div class="accordion faq__list" data-accordion data-reveal style="--d:.1s">
		<?php
		$faqs = array(
			array( __( 'Où installer ma box ?', 'refungi-child' ), __( 'À l’intérieur : cuisine, bureau, salon… Elle aime la lumière du jour indirecte. Évite les radiateurs, la clim et les ventilateurs, qui la dessèchent.', 'refungi-child' ) ),
			array( __( 'Faut-il ouvrir la box des deux côtés ?', 'refungi-child' ), __( 'Pas en même temps : deux ouvertures à la fois dessèchent le substrat, sans donner plus de pleurotes. Après la première récolte, tu peux ouvrir l’autre côté pour lancer un nouveau cycle de culture.', 'refungi-child' ) ),
			array( __( 'Quand faut-il récolter ?', 'refungi-child' ), __( 'Environ 4 à 5 jours après le début de la pousse : quand les pleurotes ralentissent, juste avant que le bord des chapeaux ne commence à brunir. Pince la base de la grappe et tourne-la en tirant doucement vers toi (ou coupe-la au couteau) : elle se détache d’un seul bloc.', 'refungi-child' ) ),
			array( __( 'Combien de pleurotes vais-je récolter ?', 'refungi-child' ), __( 'Une récolte d’environ 200 g. Si ta box est vigoureuse, elle peut donner jusqu’à trois récoltes.', 'refungi-child' ) ),
			array( __( 'Rien ne pousse (ou ne repousse). Que faire ?', 'refungi-child' ), __( 'Pas de panique : certaines pleurotes prennent leur temps et ne se montrent qu’après une vingtaine de jours. Si rien n’apparaît après 20 jours, plonge le sac une nuit dans un seau d’eau, puis reprends la brumisation pendant 10 jours. Toujours rien ? Offre-lui une nuit au frigo (ou dehors s’il fait frais). Et si elle reste endormie malgré tout, écris-nous : on t’envoie une nouvelle box.', 'refungi-child' ) ),
			array( __( 'Il y a de la moisissure sur ma box.', 'refungi-child' ), __( 'C’est très rare, et presque toujours parce que l’ouverture est trop grande. Une petite croix d’environ 5 cm suffit : elle protège le substrat du dessèchement et des intrus. Si de la moisissure apparaît, ouvre le sac de l’autre côté avec un couteau propre, en faisant une petite ouverture.', 'refungi-child' ) ),
			array( __( 'Que faire du substrat après les récoltes ?', 'refungi-child' ), __( 'Mélange-le à de la paille ou du marc de café et dépose-le dans un coin ombragé du jardin : avec un peu de chance, de nouvelles grappes apparaîtront en quelques semaines. Sinon, mets-le au compost, il fera un excellent engrais.', 'refungi-child' ) ),
		);
		foreach ( $faqs as $i => $faq ) :
			$n = $i + 1;
			?>
			<div class="acc-item" data-faq>
				<h3><button class="acc-head" type="button" aria-expanded="false" aria-controls="faq-<?php echo esc_attr( $n ); ?>" id="faq-<?php echo esc_attr( $n ); ?>-h"><span><?php echo esc_html( $faq[0] ); ?></span><span class="acc-icon" aria-hidden="true"></span></button></h3>
				<div class="acc-panel" id="faq-<?php echo esc_attr( $n ); ?>" role="region" aria-labelledby="faq-<?php echo esc_attr( $n ); ?>-h"><div><p><?php echo esc_html( $faq[1] ); ?></p></div></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<div class="container">
	<?php do_action( 'woocommerce_after_single_product' ); ?>
</div>
<?php
endwhile;
get_footer();
