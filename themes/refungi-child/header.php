<?php
/**
 * Refungi header (mockup site-header).
 * Cart button opens the WooCommerce mini-cart drawer and also links to
 * the cart page when JS is unavailable (progressive enhancement).
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$refungi_cart_count = 0;
if ( class_exists( 'WooCommerce' ) && function_exists( 'WC' ) && WC()->cart ) {
	$refungi_cart_count = (int) WC()->cart->get_cart_contents_count();
}
$refungi_is_box = function_exists( 'is_product' ) && is_product() && ( ! function_exists( 'refungi_child_is_kit_product' ) || refungi_child_is_kit_product() );
$refungi_is_projet = function_exists( 'refungi_child_is_projet_page' ) ? refungi_child_is_projet_page() : is_page( array( 'notre-projet', 'ons-project', 'our-project', 'projet', 'project' ) );
$refungi_is_visites = function_exists( 'refungi_child_is_visites_page' ) ? refungi_child_is_visites_page() : is_page( array( 'visites-guidees', 'rondleidingen', 'guidedtours', 'guided-tours', 'bezoeken', 'visits' ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( $refungi_is_visites ? 'refungi-page refungi-visites' : 'refungi-page' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'refungi-child' ); ?></a>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Refungi - accueil', 'refungi-child' ); ?>">
			<img src="<?php echo esc_url( refungi_child_asset( 'icons/symbole.svg' ) ); ?>" width="68" height="68" alt="">
			<svg class="logo-word" viewBox="0 0 573.5 155" width="156" height="42" aria-hidden="true" focusable="false"><path style="--i:0" d="M0 128.537V30.6098H24.0016L25.8374 43.1566C33.0219 31.8339 44.1821 27.0905 58.8592 29.2327V57.8456C55.6479 56.9275 51.6734 56.4685 48.0045 56.4685C37.7621 56.4685 29.0474 61.2118 29.0474 73.6056V128.537H0Z"/><path style="--i:1" d="M112.927 130.805C83.1387 130.805 59.6134 111.871 59.6134 78.7745C59.6134 48.1413 80.8471 27.9756 110.33 27.9756C138.59 27.9756 158.601 47.3715 159.976 76.6194L93.6795 95.2456C97.9561 102.173 105.593 106.329 116.898 106.329C128.508 106.329 140.729 102.481 148.978 96.0153L147.909 122.03C138.285 127.88 125.606 130.805 112.927 130.805ZM89.4016 76.4654L128.05 65.8438C125.758 57.5313 118.579 52.2975 109.566 52.2975C98.2614 52.2975 89.7069 60.4561 89.4016 76.4654Z"/><path style="--i:2" d="M174.58 128.537V69.0025H162.24V42.6112H174.58V37.3944C174.58 15.4528 188.138 3.02439 209.161 3.02439C215.863 3.02439 221.957 4.25188 227.136 6.40001V30.3363C223.785 28.9553 220.282 28.0346 216.016 28.0346C207.789 28.0346 203.524 32.0241 203.524 40.0028V42.6112H226.832V69.0025H203.524V128.537H174.58Z"/><path style="--i:3" d="M325.235 128.502H301.222L299.693 116.987C293.27 125.738 283.941 130.805 271.858 130.805C250.904 130.805 233.928 115.605 233.928 89.5054V30.2439H262.987V84.5926C262.987 96.8747 270.481 103.169 279.504 103.169C288.682 103.169 296.176 96.7212 296.176 84.5926V30.2439H325.235V128.502Z"/><path style="--i:4" d="M338.062 30.2786H362.075L363.605 41.7931C370.027 33.0421 379.357 27.9756 391.44 27.9756C412.394 27.9756 429.37 43.1749 429.37 69.2746V128.537H400.311V74.1875C400.311 61.9052 392.816 55.6106 383.792 55.6106C374.616 55.6106 367.122 62.0588 367.122 74.1875V128.537H338.062V30.2786Z"/><path style="--i:5" d="M437.976 74.2936C437.976 49.1883 456.938 30.2439 483.854 30.2439H529.732V51.8066L520.555 53.1928C526.367 58.4295 529.732 66.5925 529.732 76.2957C529.732 100.939 510.31 118.959 484.006 118.959H472.842C469.478 118.959 466.572 121.116 466.572 124.35C466.572 127.892 469.172 130.048 472.842 130.048H528.814L525.755 155H466.726C447.915 155 437.67 142.524 437.67 129.125C437.67 120.037 442.564 110.334 451.892 106.022C443.481 99.2448 437.976 87.6933 437.976 74.2936ZM467.337 74.6016C467.337 84.6129 474.677 91.2357 483.854 91.2357C493.029 91.2357 500.369 84.6129 500.369 74.6016C500.369 64.5902 493.029 57.9674 483.854 57.9674C474.677 57.9674 467.337 64.5902 467.337 74.6016Z"/><path style="--i:6" d="M540.514 128.537V42.4355H569.799V128.537H540.514ZM555.465 35.5166C544.984 35.5166 537.277 27.9827 537.277 17.8351C537.277 7.53382 545.138 0 555.465 0C565.792 0 573.498 7.53382 573.498 17.8351C573.498 27.9827 565.792 35.5166 555.465 35.5166Z"/></svg>
		</a>
		<nav class="nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'refungi-child' ); ?>">
			<?php if ( has_nav_menu( 'refungi-primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'refungi-primary',
						'container'      => false,
						'menu_class'     => 'nav__links',
						'items_wrap'     => '<ul class="%2$s" role="list">%3$s</ul>',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="nav__links" role="list">
					<li><a href="<?php echo esc_url( refungi_child_page_url( 'box' ) ); ?>"<?php echo $refungi_is_box ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'La box', 'refungi-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( refungi_child_page_url( 'projet' ) ); ?>"<?php echo $refungi_is_projet ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Notre projet', 'refungi-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( refungi_child_page_url( 'visites' ) ); ?>"<?php echo $refungi_is_visites ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Visites', 'refungi-child' ); ?></a></li>
				</ul>
			<?php endif; ?>
			<a class="cart-btn<?php echo class_exists( 'WooCommerce' ) ? '' : ' is-disabled'; ?>" href="<?php echo esc_url( refungi_child_page_url( 'cart' ) ); ?>" data-cart-open aria-label="<?php echo esc_attr( 0 === $refungi_cart_count ? __( 'Mon panier', 'refungi-child' ) : str_replace( '{n}', (string) $refungi_cart_count, __( 1 === $refungi_cart_count ? 'Mon panier, {n} article' : 'Mon panier, {n} articles', 'refungi-child' ) ) ); ?>">
				<img src="<?php echo esc_url( refungi_child_asset( 'icons/cart-outline.svg' ) ); ?>" width="24" height="24" alt="">
				<span class="cart-btn__label"><?php esc_html_e( 'mon panier', 'refungi-child' ); ?></span>
				<span class="cart-btn__count" data-cart-count<?php echo 0 === $refungi_cart_count ? ' hidden' : ''; ?>><?php echo esc_html( $refungi_cart_count ); ?></span>
			</a>
			<button class="burger" type="button" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'refungi-child' ); ?>" aria-expanded="false" aria-controls="menu-mobile" data-burger><span></span><span></span></button>
		</nav>
	</div>
</header>

<main id="contenu">
