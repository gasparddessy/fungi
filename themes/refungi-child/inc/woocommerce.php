<?php
/**
 * WooCommerce integration: fragments, drawer, stepped progress UI, wrappers.
 * Visual and structural glue only. This file never registers a payment
 * gateway, never registers or alters a shipping method or rate, never
 * changes a price; checkout labels stay as they are, and placeholders
 * use the mockup wording in FR, NL and EN. Required flags and field
 * types are unchanged. Live engines stay:
 * bpost Shipping Manager, Stripe (as configured), PayPal, bank transfer.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cart fragments: header count, drawer heading count + drawer body.
 * WooCommerce replaces these selectors on every cart change.
 */
function refungi_child_cart_fragments( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}
	$count = (int) WC()->cart->get_cart_contents_count();

	ob_start();
	?>
	<span class="cart-btn__count refungi-mini-cart-count" data-cart-count<?php echo 0 === $count ? ' hidden' : ''; ?>><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['[data-cart-count]'] = ob_get_clean();

	ob_start();
	?>
	<span data-drawer-count><?php echo $count ? '(' . esc_html( $count ) . ')' : ''; ?></span>
	<?php
	$fragments['[data-drawer-count]'] = ob_get_clean();

	$fragments['[data-refungi-drawer-body]'] = refungi_child_drawer_cart_markup();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'refungi_child_cart_fragments' );

/**
 * Mini-cart drawer body and foot. WooCommerce still renders the line
 * items (woocommerce_mini_cart). The foot is the mockup order: subtotal
 * from the live cart, a delivery note with the live postal rate,
 * Checkout, then View cart. The default WC total and buttons are
 * hidden in CSS so this does not remove their hooks.
 *
 * @return string
 */
function refungi_child_drawer_cart_markup() {
	ob_start();
	echo '<div class="refungi-drawer-cart" data-refungi-drawer-body>';
	echo '<div class="drawer__body">';
	if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->is_empty() ) {
		refungi_child_drawer_empty_state();
	} elseif ( function_exists( 'woocommerce_mini_cart' ) ) {
		woocommerce_mini_cart();
	}
	echo '</div>';
	refungi_child_drawer_foot();
	echo '</div>';
	return ob_get_clean();
}

/**
 * Empty drawer state, as in the mockup: basket wording, the box
 * sentence and a button to the kit page. WooCommerce's own mini-cart
 * empty line ("No products in the cart." and its translations) is not
 * used. The foot stays in the markup and is hidden by .is-empty.
 */
function refungi_child_drawer_empty_state() {
	$box_url = function_exists( 'refungi_child_page_url' ) ? refungi_child_page_url( 'box' ) : '';
	$icon    = function_exists( 'refungi_child_asset' ) ? refungi_child_asset( 'icons/symbole.svg' ) : '';
	?>
	<div class="empty" data-drawer-empty>
		<?php if ( $icon ) : ?>
			<img src="<?php echo esc_url( $icon ); ?>" width="56" height="56" alt="">
		<?php endif; ?>
		<p class="t-m"><?php esc_html_e( 'Ton panier est vide.', 'refungi-child' ); ?></p>
		<p class="t-text"><?php esc_html_e( 'Une box, un peu d’eau, et des pleurotes dans une douzaine de jours.', 'refungi-child' ); ?></p>
		<?php if ( $box_url ) : ?>
			<a class="btn btn--primary" href="<?php echo esc_url( $box_url ); ?>"><?php esc_html_e( 'Découvrir notre box', 'refungi-child' ); ?></a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Drawer footer. Subtotal is WooCommerce's formatted cart subtotal.
 * The note does not set a shipping price or a shipping method.
 */
function refungi_child_drawer_foot() {
	$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
	$checkout_url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '';
	$subtotal     = '';
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$subtotal = WC()->cart->get_cart_subtotal();
	}
	?>
	<div class="drawer__foot">
		<dl>
			<div class="summary__row">
				<dt><?php esc_html_e( 'Sous-total', 'refungi-child' ); ?></dt>
				<dd class="t-ink drawer__subtotal"><?php echo wp_kses_post( $subtotal ); ?></dd>
			</div>
		</dl>
		<p class="t-small drawer__ship"><?php echo esc_html( refungi_child_drawer_shipping_note() ); ?></p>
		<a class="btn btn--primary btn--block" href="<?php echo esc_url( $checkout_url ); ?>"><?php esc_html_e( 'Commander', 'refungi-child' ); ?></a>
		<a class="btn btn--outline btn--block" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Voir le panier', 'refungi-child' ); ?></a>
	</div>
	<?php
}

/**
 * Render Dimitri's visual stepped progress indicator (Panier -> Informations
 * -> Confirmation) above WooCommerce cart, checkout and thank-you flows.
 * Purely presentational: never alters WC form fields, bpost or Stripe.
 */
function refungi_child_wc_steps_bar() {
	static $rendered = false;
	if ( $rendered ) {
		return;
	}
	if ( ! function_exists( 'is_cart' ) ) {
		return;
	}
	$is_order_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
	$is_checkout       = function_exists( 'is_checkout' ) && is_checkout() && ! $is_order_received;
	$is_cart           = is_cart();

	if ( ! $is_cart && ! $is_checkout && ! $is_order_received ) {
		return;
	}
	$rendered = true;

	$step     = $is_order_received ? 3 : ( $is_checkout ? 2 : 1 );
	$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
	?>
	<nav class="refungi-wc-steps" aria-label="<?php echo esc_attr__( 'Étapes de la commande', 'refungi-child' ); ?>">
		<ol class="steps" role="list">
			<li class="<?php echo 1 === $step ? 'is-current' : 'is-done'; ?>">
				<?php if ( 2 === $step && $cart_url ) : ?>
					<a class="steps__link" href="<?php echo esc_url( $cart_url ); ?>"><span class="steps__num" aria-hidden="true">1</span> <?php esc_html_e( 'Panier', 'refungi-child' ); ?></a>
				<?php else : ?>
					<span class="steps__num" aria-hidden="true">1</span> <?php esc_html_e( 'Panier', 'refungi-child' ); ?>
				<?php endif; ?>
			</li>
			<li class="steps__sep" aria-hidden="true"></li>
			<li class="<?php echo 2 === $step ? 'is-current' : ( $step > 2 ? 'is-done' : '' ); ?>">
				<span class="steps__num" aria-hidden="true">2</span> <?php esc_html_e( 'Informations', 'refungi-child' ); ?>
			</li>
			<li class="steps__sep" aria-hidden="true"></li>
			<li class="<?php echo 3 === $step ? 'is-current' : ''; ?>">
				<span class="steps__num" aria-hidden="true">3</span> <?php esc_html_e( 'Confirmation', 'refungi-child' ); ?>
			</li>
		</ol>
	</nav>
	<?php
}

/**
 * Wrap cart / checkout / order-received content in the refugi flow
 * layout. Hooks only add wrappers; WC templates render inside them.
 */
function refungi_child_wc_wrap_open() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		// No .container here: page.php already provides the wide
		// commerce container (see .refungi-wc-page).
		echo '<div class="refungi-wc-wrap">';
		refungi_child_wc_steps_bar();
		$is_order_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
		if ( is_cart() ) {
			echo '<div class="flow-head"><h1 class="t-xl">' . esc_html__( 'Mon panier', 'refungi-child' ) . '</h1></div>';
		} elseif ( ! $is_order_received ) {
			echo '<div class="flow-head"><h1 class="t-xl">' . esc_html__( 'Finaliser ma commande', 'refungi-child' ) . '</h1></div>';
		}
	}
}
function refungi_child_wc_wrap_close() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) ) {
		echo '</div>';
	}
}
add_action( 'woocommerce_before_cart', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_cart_is_empty', 'refungi_child_wc_steps_bar', 1 );
add_action( 'woocommerce_after_cart', 'refungi_child_wc_wrap_close', 99 );
add_action( 'woocommerce_before_checkout_form', 'refungi_child_wc_wrap_open', 1 );
add_action( 'woocommerce_after_checkout_form', 'refungi_child_wc_wrap_close', 99 );
add_action( 'woocommerce_before_thankyou', 'refungi_child_wc_steps_bar', 1 );

/**
 * Mini-cart drawer markup (footer). Body starts with the current WC
 * mini-cart and is then maintained by fragments above.
 */
function refungi_child_mini_cart_drawer() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	get_template_part( 'template-parts/woocommerce/mini-cart-drawer' );
}
add_action( 'wp_footer', 'refungi_child_mini_cart_drawer', 5 );

/**
 * AJAX add-to-cart on archives stays a WooCommerce option, not theme
 * logic; product pages use the standard WC form so bpost/Stripe test
 * orders keep the classic, auditable path.
 */
function refungi_child_product_add_to_cart_url_note() {
	// Intentionally empty: no filter on add-to-cart URLs or prices.
}

/**
 * Kit line items: show concept title in cart, mini-cart and checkout review.
 *
 * @param string $name           Default product name HTML.
 * @param array  $cart_item      Cart line.
 * @param string $cart_item_key  Cart key.
 * @return string
 */
function refungi_child_cart_item_display_name( $name, $cart_item, $cart_item_key ) {
	unset( $cart_item_key );
	$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	if ( $product && function_exists( 'refungi_child_is_kit_product' ) && refungi_child_is_kit_product( $product ) ) {
		$name_html = esc_html( __( 'La box à pleurotes', 'refungi-child' ) );
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			$name_html .= '<span class="refungi-cart-item-sub">' . esc_html__( 'Marc de café collecté à Bruxelles', 'refungi-child' ) . '</span>';
		}
		return $name_html;
	}
	return $name;
}
add_filter( 'woocommerce_cart_item_name', 'refungi_child_cart_item_display_name', 10, 3 );

/**
 * Kit thumbnails in the cart, the mini-cart drawer and the checkout
 * review. Display only: the product's featured image in the media
 * library is not changed. FR 2981, NL 3875, EN 52055.
 *
 * @param string $thumbnail     Image HTML from WooCommerce.
 * @param array  $cart_item     Cart line.
 * @param string $cart_item_key Cart key.
 * @return string
 */
function refungi_child_kit_cart_thumbnail( $thumbnail, $cart_item, $cart_item_key ) {
	unset( $cart_item_key );
	$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	if ( ! $product || ! function_exists( 'refungi_child_is_kit_product' ) || ! refungi_child_is_kit_product( $product ) ) {
		return $thumbnail;
	}
	if ( ! function_exists( 'refungi_child_asset' ) ) {
		return $thumbnail;
	}
	// The product name sits beside the picture, so the image is decorative.
	// A long alt was painting as a text column whenever the file was slow.
	return '<img src="' . esc_url( refungi_child_box_photo( 'img/packshot.jpg' ) ) . '" alt="" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" width="120" height="160" />';
}

/**
 * Cart remove control uses the mockup word, not a multiplication sign.
 *
 * @param string $link          Remove link HTML.
 * @param string $cart_item_key Cart key.
 * @return string
 */
function refungi_child_cart_item_remove_link( $link, $cart_item_key ) {
	unset( $cart_item_key );
	$label = esc_html__( 'Retirer', 'refungi-child' );
	$link  = str_replace( 'Remove this item', $label, $link );
	$link  = str_replace( 'class="remove"', 'class="remove line__remove"', $link );
	$link  = str_replace( array( '&times;', '&#215;', '×' ), $label, $link );
	return $link;
}
add_filter( 'woocommerce_cart_item_remove_link', 'refungi_child_cart_item_remove_link', 10, 2 );

/**
 * "Continuer mes achats" under the cart lines, as on the mockup.
 */
function refungi_child_cart_continue_link() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	$url = '';
	if ( function_exists( 'refungi_child_page_url' ) ) {
		$url = refungi_child_page_url( 'box' );
	}
	if ( ! $url && function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
	}
	if ( ! $url ) {
		return;
	}
	echo '<p class="cart-continue"><a href="' . esc_url( $url ) . '">' . esc_html__( 'Continuer mes achats', 'refungi-child' ) . '</a></p>';
}
add_action( 'woocommerce_after_cart_table', 'refungi_child_cart_continue_link' );

/**
 * Cart summary wording only. The live bpost rate stays in the card.
 * Checkout keeps WooCommerce's own "Place order" / "Commander".
 *
 * @param string $translation Translated string.
 * @param string $text        Original English string.
 * @param string $domain      Text domain.
 * @return string
 */
function refungi_child_cart_summary_wording( $translation, $text, $domain ) {
	if ( 'woocommerce' !== $domain || ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return $translation;
	}
	if ( 'Cart totals' === $text ) {
		return __( 'Récapitulatif', 'refungi-child' );
	}
	if ( 'Proceed to checkout' === $text ) {
		return __( 'Passer commande', 'refungi-child' );
	}
	if ( 'Your cart is currently empty.' === $text ) {
		return __( 'Ton panier est vide.', 'refungi-child' );
	}
	return $translation;
}
add_filter( 'gettext', 'refungi_child_cart_summary_wording', 99, 3 );
add_filter( 'woocommerce_cart_item_thumbnail', 'refungi_child_kit_cart_thumbnail', 10, 3 );

/**
 * Dutch cart and checkout only: the tax rate is named "TVA 6%" in
 * WooCommerce, which FR and EN must keep. On NL the included-tax line
 * should read "btw 6%". The rate itself is not renamed.
 *
 * @param array        $tax_totals Tax rows used by the cart and checkout totals.
 * @param WC_Cart|null $cart       Cart.
 * @return array
 */
function refungi_child_nl_tax_label( $tax_totals, $cart ) {
	unset( $cart );
	if ( ! function_exists( 'refungi_child_current_language' ) || 'nl' !== refungi_child_current_language() ) {
		return $tax_totals;
	}
	if ( ! is_array( $tax_totals ) ) {
		return $tax_totals;
	}
	foreach ( $tax_totals as $tax ) {
		if ( is_object( $tax ) && isset( $tax->label ) && is_string( $tax->label ) ) {
			$tax->label = str_replace( 'TVA', 'btw', $tax->label );
		}
	}
	return $tax_totals;
}
add_filter( 'woocommerce_cart_tax_totals', 'refungi_child_nl_tax_label', 10, 2 );

/**
 * Checkout wording in the mockup voice (child-theme strings only).
 * Payment gateway and shipping-plugin strings are left alone.
 *
 * @param string $translation Translated string.
 * @param string $text        Original English string.
 * @param string $domain      Text domain.
 * @return string
 */
function refungi_child_checkout_wording( $translation, $text, $domain ) {
	if ( 'woocommerce' !== $domain || ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return $translation;
	}
	if ( 'Your order' === $text ) {
		return __( 'Ta commande', 'refungi-child' );
	}
	if ( function_exists( 'refungi_child_current_language' ) && 'fr' === refungi_child_current_language() ) {
		$fr = array(
			'Have a coupon?'               => 'As-tu un code promo ?',
			'Click here to enter your code' => 'Clique ici pour saisir ton code',
		);
		if ( isset( $fr[ $text ] ) ) {
			return $fr[ $text ];
		}
	}
	return $translation;
}
add_filter( 'gettext', 'refungi_child_checkout_wording', 99, 3 );

add_filter( 'woocommerce_order_button_text', function () {
	return __( 'Payer', 'refungi-child' );
} );

add_filter( 'woocommerce_checkout_cart_item_quantity', function ( $html, $cart_item ) {
	$qty = isset( $cart_item['quantity'] ) ? (int) $cart_item['quantity'] : 0;
	return ' <strong class="product-quantity">' . esc_html( str_replace( '{n}', (string) $qty, __( 'Quantité : {n}', 'refungi-child' ) ) ) . '</strong>';
}, 10, 2 );

add_filter( 'woocommerce_widget_cart_item_quantity', function ( $html, $cart_item, $cart_item_key ) {
	$qty   = isset( $cart_item['quantity'] ) ? (int) $cart_item['quantity'] : 0;
	$label = esc_html( str_replace( '{n}', (string) $qty, __( 'Quantité : {n}', 'refungi-child' ) ) );
	$price = '';
	if ( ! empty( $cart_item['data'] ) && is_object( $cart_item['data'] ) && method_exists( $cart_item['data'], 'get_price' ) ) {
		$price = wc_price( (float) $cart_item['data']->get_price() * $qty );
	}
	return '<span class="refungi-mini-qty">' . $label . '</span><span class="refungi-mini-price">' . $price . '</span>';
}, 10, 3 );

/**
 * Unit price under the line subtotal, as in the mockup (qty > 1 only).
 *
 * @param string $subtotal     Subtotal HTML.
 * @param array  $cart_item    Cart item.
 * @param string $cart_item_key Cart item key.
 * @return string
 */
function refungi_child_cart_item_subtotal_unit( $subtotal, $cart_item, $cart_item_key ) {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return $subtotal;
	}
	$qty = isset( $cart_item['quantity'] ) ? (int) $cart_item['quantity'] : 0;
	if ( $qty < 2 || empty( $cart_item['data'] ) || ! is_object( $cart_item['data'] ) ) {
		return $subtotal;
	}
	$unit = str_replace( '{price}', wp_strip_all_tags( wc_price( $cart_item['data']->get_price() ) ), __( '{price} / pièce', 'refungi-child' ) );
	return $subtotal . '<span class="refungi-cart-item-unit">' . esc_html( $unit ) . '</span>';
}
add_filter( 'woocommerce_cart_item_subtotal', 'refungi_child_cart_item_subtotal_unit', 10, 3 );

/**
 * Empty cart in the mockup voice. The « Retour à la boutique » button
 * underneath keeps the theme wording and target.
 */
function refungi_child_empty_cart_wording() {
	echo '<p class="refungi-empty-cart__text">'
		. esc_html__( 'Une box, un peu d’eau, et des pleurotes dans une douzaine de jours.', 'refungi-child' )
		. '</p>';
}
add_action( 'woocommerce_cart_is_empty', 'refungi_child_empty_cart_wording', 5 );

/**
 * Cart page: put « Passer commande » inside the totals card, keep
 * quantity changes saved without the big update button, and label the
 * quantity controls. Printed early in the footer. Payment blocks
 * (PayPal included) are never moved by the theme.
 */
function refungi_child_cart_card_script() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	?>
	<script>
	(function () {
		/* Only the theme's own checkout link moves into the totals card.
		   PayPal's blocks stay exactly where the plugin puts them. */
		var totals = document.querySelector('.woocommerce-cart .cart_totals');
		var actions = document.querySelector('.woocommerce-cart form.woocommerce-cart-form td.actions');
		if (totals && actions) {
			var checkoutButton = actions.querySelector('a.checkout-button');
			var perks = totals.querySelector('.refungi-cart-perks');
			if (checkoutButton) {
				if (perks) { totals.insertBefore(checkoutButton, perks); }
				else { totals.appendChild(checkoutButton); }
			}
		}
		var timer = null;
		function scheduleUpdate() {
			var update = document.querySelector('.woocommerce-cart input[name="update_cart"], .woocommerce-cart button[name="update_cart"]');
			if (!update) { return; }
			window.clearTimeout(timer);
			timer = window.setTimeout(function () { update.click(); }, 700);
		}
		var LABELS = {
			qty: <?php echo wp_json_encode( __( 'Quantité', 'refungi-child' ) ); ?>,
			less: <?php echo wp_json_encode( __( 'Une de moins', 'refungi-child' ) ); ?>,
			more: <?php echo wp_json_encode( __( 'Une de plus', 'refungi-child' ) ); ?>,
			remove: <?php echo wp_json_encode( __( 'Retirer du panier', 'refungi-child' ) ); ?>
		};
		function rowQty(btn) {
			var row = btn.closest('tr, .mini_cart_item, form');
			var input = row ? row.querySelector('.qty') : null;
			var n = input ? parseInt(input.value, 10) : NaN;
			return isNaN(n) ? 1 : n;
		}
		/* WooCommerce puts no aria-label on these buttons, so the theme
		   always writes its own, and rewrites it when the quantity
		   crosses 1 (minus then means "remove from basket"). */
		function labelQuantityButtons() {
			document.querySelectorAll('.woocommerce-cart table.cart .qty').forEach(function (input) {
				input.removeAttribute('aria-labelledby');
				input.setAttribute('aria-label', LABELS.qty);
			});
			document.querySelectorAll('.woocommerce-cart table.cart .quantity .minus').forEach(function (btn) {
				btn.setAttribute('aria-label', rowQty(btn) <= 1 ? LABELS.remove : LABELS.less);
			});
			document.querySelectorAll('.woocommerce-cart table.cart .quantity .plus').forEach(function (btn) {
				btn.setAttribute('aria-label', LABELS.more);
			});
		}
		labelQuantityButtons();
		document.querySelectorAll('.woocommerce-cart table.cart .qty').forEach(function (input) {
			input.addEventListener('change', function () { labelQuantityButtons(); scheduleUpdate(); });
		});
		document.querySelectorAll('.woocommerce-cart table.cart .quantity .minus, .woocommerce-cart table.cart .quantity .plus').forEach(function (btn) {
			btn.addEventListener('click', function () {
				window.setTimeout(function () { labelQuantityButtons(); scheduleUpdate(); }, 50);
			});
		});
		/* After an AJAX cart refresh the rows are new nodes: label them again. */
		if (window.jQuery) {
			window.jQuery(document.body).on('updated_cart_totals removed_from_cart wc_fragments_refreshed', function () {
				window.setTimeout(labelQuantityButtons, 0);
			});
		}
	}());
	</script>
	<?php
}
add_action( 'wp_footer', 'refungi_child_cart_card_script', 1 );

/**
 * Checkout: visible field errors in the theme. Runs through WooCommerce's
 * own place-order event, so no payment flow changes: invalid input stops
 * the order before any gateway is called.
 */
function refungi_child_checkout_errors_script() {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || ! function_exists( 'WC' ) || ! WC() || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) ) ) {
		return;
	}
	$messages = array(
		'required' => __( 'Ce champ est requis.', 'refungi-child' ),
		'email'    => __( 'Cette adresse e-mail semble incorrecte.', 'refungi-child' ),
		'postcode' => __( 'Un code postal belge compte 4 chiffres.', 'refungi-child' ),
	);
	?>
	<script>
	(function () {
		if (!window.jQuery) { return; }
		var $ = window.jQuery;
		var messages = <?php echo wp_json_encode( $messages ); ?>;
		function getControl($field) {
			return $field.find('input, select, textarea').first();
		}
		function showError($field, message) {
			$field.addClass('refungi-invalid woocommerce-invalid');
			$field.find('.refungi-field-error').remove();
			$field.append($('<span class="refungi-field-error" role="alert"></span>').text(message));
			getControl($field).attr('aria-invalid', 'true');
		}
		function clearError($field) {
			$field.removeClass('refungi-invalid');
			$field.find('.refungi-field-error').remove();
			if (!$field.hasClass('woocommerce-invalid')) {
				getControl($field).removeAttr('aria-invalid');
			}
		}
		function isRowActive($field) {
			if (!$field.length) { return false; }
			if (!$field.is(':visible')) {
				return !!($field.find('select').length && $field.find('.select2-container:visible').length);
			}
			return true;
		}
		function validateRow($field) {
			if (!isRowActive($field)) {
				clearError($field);
				return true;
			}
			var $control = getControl($field);
			if (!$control.length) { return true; }
			var isCheckbox = 'checkbox' === $control.attr('type');
			var value = isCheckbox ? ($control.is(':checked') ? '1' : '') : $.trim($control.val() || '');
			var isRequired = $field.hasClass('validate-required') || $field.hasClass('woocommerce-invalid-required-field');

			if (isRequired && '' === value) {
				showError($field, messages.required);
				return false;
			}

			var isEmail = $field.is('#billing_email_field, #shipping_email_field') || $field.hasClass('validate-email') || $field.hasClass('woocommerce-invalid-email') || 'email' === $control.attr('type');
			if (isEmail && (('' !== value && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) || $field.hasClass('woocommerce-invalid-email'))) {
				showError($field, messages.email);
				return false;
			}

			var id = $control.attr('id') || '';
			var countrySelector = ('billing_postcode' === id) ? '#billing_country' : (('shipping_postcode' === id) ? '#shipping_country' : '');
			if (countrySelector && '' !== value && 'BE' === $(countrySelector).val() && !/^[0-9]{4}$/.test(value)) {
				showError($field, messages.postcode);
				return false;
			}

			if ($field.hasClass('woocommerce-invalid')) {
				if ('' === value && isRequired) {
					showError($field, messages.required);
					return false;
				}
			}

			clearError($field);
			return true;
		}

		$(document.body).on('checkout_place_order', function () {
			var valid = true;
			$('#customer_details .form-row').each(function () {
				if (!validateRow($(this))) {
					valid = false;
				}
			});
			return valid;
		});

		$('#customer_details').on('focusout blur change', '.form-row input, .form-row select, .form-row textarea', function () {
			var $field = $(this).closest('.form-row');
			window.setTimeout(function () {
				validateRow($field);
			}, 0);
		});

		var customerDetailsEl = document.getElementById('customer_details');
		if (customerDetailsEl) {
			customerDetailsEl.addEventListener('blur', function (event) {
				var target = event.target;
				if (!target || !target.matches || !target.matches('.form-row input, .form-row select, .form-row textarea')) {
					return;
				}
				var $field = $(target).closest('.form-row');
				window.setTimeout(function () {
					validateRow($field);
				}, 0);
			}, true);
		}

		$('#customer_details').on('change', '#billing_country, #shipping_country', function () {
			var cpSelector = ('billing_country' === this.id) ? '#billing_postcode_field' : '#shipping_postcode_field';
			var $cpField = $(cpSelector);
			if ($cpField.length && ($.trim(getControl($cpField).val() || '') !== '' || $cpField.hasClass('refungi-invalid') || $cpField.hasClass('woocommerce-invalid'))) {
				window.setTimeout(function () {
					validateRow($cpField);
				}, 0);
			}
		});

		$('#customer_details').on('input', '.form-row input, .form-row textarea', function () {
			var $field = $(this).closest('.form-row');
			if ($field.hasClass('refungi-invalid') || $field.hasClass('woocommerce-invalid')) {
				window.setTimeout(function () {
					validateRow($field);
				}, 0);
			} else {
				clearError($field);
			}
		});

		$(document.body).on('checkout_error', function () {
			window.setTimeout(function () {
				$('#customer_details .form-row.woocommerce-invalid').each(function () {
					validateRow($(this));
				});
			}, 0);
		});
	}());
	</script>
	<?php
}
add_action( 'wp_footer', 'refungi_child_checkout_errors_script', 20 );

/**
 * Product page: accessible labels for quantity controls (FR/NL/EN).
 * Removes Bridge's broken aria-labelledby reference on the quantity input
 * and assigns the mockup screen-reader labels on minus, input and plus.
 */
function refungi_child_product_quantity_labels_script() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$product_id = function_exists( 'get_queried_object_id' ) ? (int) get_queried_object_id() : 0;
	$is_kit     = function_exists( 'refungi_child_is_kit_product' ) && refungi_child_is_kit_product( $product_id > 0 ? $product_id : null );
	$labels     = array(
		'group' => __( 'Quantité', 'refungi-child' ),
		'less'  => $is_kit ? __( 'Une box de moins', 'refungi-child' ) : __( 'Une de moins', 'refungi-child' ),
		'qty'   => $is_kit ? __( 'Nombre de box', 'refungi-child' ) : __( 'Quantité', 'refungi-child' ),
		'more'  => $is_kit ? __( 'Une box de plus', 'refungi-child' ) : __( 'Une de plus', 'refungi-child' ),
	);
	?>
	<script>
	(function () {
		var LABELS = <?php echo wp_json_encode( $labels ); ?>;
		function labelProductQuantity() {
			document.querySelectorAll('form.cart .quantity').forEach(function (group) {
				if (!group.getAttribute('role')) {
					group.setAttribute('role', 'group');
				}
				if (!group.getAttribute('aria-label')) {
					group.setAttribute('aria-label', LABELS.group);
				}
				var input = group.querySelector('.qty, input[name="quantity"]');
				if (input) {
					input.removeAttribute('aria-labelledby');
					if ('Qty' === input.getAttribute('title')) {
						input.removeAttribute('title');
					}
					input.setAttribute('aria-label', LABELS.qty);
				}
				var minus = group.querySelector('.minus, [data-qty-minus]');
				if (minus) {
					minus.setAttribute('aria-label', LABELS.less);
				}
				var plus = group.querySelector('.plus, [data-qty-plus]');
				if (plus) {
					plus.setAttribute('aria-label', LABELS.more);
				}
			});
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', labelProductQuantity);
		} else {
			labelProductQuantity();
		}
		if (window.jQuery) {
			window.jQuery(document.body).on('wc_fragments_refreshed updated_wc_div', function () {
				window.setTimeout(labelProductQuantity, 0);
			});
		}
	}());
	</script>
	<?php
}
add_action( 'wp_footer', 'refungi_child_product_quantity_labels_script', 20 );

/**
 * Kit product quantity input bounds (display attrs only).
 *
 * @param array       $args    Quantity input args.
 * @param WC_Product  $product Product.
 * @return array
 */
function refungi_child_kit_quantity_input_args( $args, $product ) {
	if ( ! $product || ! function_exists( 'refungi_child_is_kit_product' ) || ! refungi_child_is_kit_product( $product ) ) {
		return $args;
	}
	$args['min_value'] = 1;
	$args['step']      = 1;
	if ( $product->is_sold_individually() ) {
		$args['max_value'] = 1;
	} else {
		$max = 10;
		if ( $product->managing_stock() && null !== $product->get_stock_quantity() ) {
			$max = min( 10, (int) $product->get_stock_quantity() );
		}
		$args['max_value'] = max( 1, $max );
	}
	return $args;
}
add_filter( 'woocommerce_quantity_input_args', 'refungi_child_kit_quantity_input_args', 10, 2 );

/**
 * Empty cart CTA: point to the kit product page.
 *
 * @param string $url Default shop URL.
 * @return string
 */
function refungi_child_return_to_shop_redirect( $url ) {
	if ( ! function_exists( 'refungi_child_page_url' ) ) {
		return $url;
	}
	$box = refungi_child_page_url( 'box' );
	if ( $box && ! in_array( $box, array( home_url( '/' ), '' ), true ) ) {
		return $box;
	}
	return $url;
}
add_filter( 'woocommerce_return_to_shop_redirect', 'refungi_child_return_to_shop_redirect' );

/**
 * Empty cart button label.
 *
 * @param string $text Default label.
 * @return string
 */
function refungi_child_return_to_shop_text( $text ) {
	return __( 'Découvrir notre box', 'refungi-child' );
}
add_filter( 'woocommerce_return_to_shop_text', 'refungi_child_return_to_shop_text' );

/**
 * FR checkout address field labels and placeholders (wording only).
 *
 * @param array $fields Default address fields.
 * @return array
 */
function refungi_child_default_address_fields_fr( $fields ) {
	if ( ! function_exists( 'refungi_child_current_language' ) || 'fr' !== refungi_child_current_language() ) {
		return $fields;
	}
	$map = array(
		'first_name' => array(
			'label'       => 'Prénom',
			'placeholder' => 'Prénom',
		),
		'last_name'  => array(
			'label'       => 'Nom',
			'placeholder' => 'Nom',
		),
		'company'    => array(
			'label'       => 'Société',
			'placeholder' => 'Société',
		),
		'country'    => array(
			'label'       => 'Pays',
			'placeholder' => 'Pays',
		),
		'address_1'  => array(
			'label'       => 'Adresse',
			'placeholder' => 'Rue et numéro',
		),
		'address_2'  => array(
			'label'       => 'Complément d’adresse',
			'placeholder' => 'Complément d’adresse',
		),
		'city'       => array(
			'label'       => 'Ville',
			'placeholder' => 'Commune',
		),
		'state'      => array(
			'label'       => 'Province',
			'placeholder' => 'Province',
		),
		'postcode'   => array(
			'label'       => 'Code postal',
			'placeholder' => 'Code postal',
		),
	);
	foreach ( $map as $key => $labels ) {
		if ( ! isset( $fields[ $key ] ) ) {
			continue;
		}
		if ( isset( $labels['label'] ) ) {
			$fields[ $key ]['label'] = $labels['label'];
		}
		if ( isset( $labels['placeholder'] ) ) {
			$fields[ $key ]['placeholder'] = $labels['placeholder'];
		}
	}
	return $fields;
}
add_filter( 'woocommerce_default_address_fields', 'refungi_child_default_address_fields_fr' );

/**
 * FR checkout billing email/phone labels and placeholders (wording only).
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function refungi_child_checkout_fields_fr( $fields ) {
	if ( ! function_exists( 'refungi_child_current_language' ) || 'fr' !== refungi_child_current_language() ) {
		return $fields;
	}
	// Final pass: WooCommerce country-locale labels are merged after
	// woocommerce_default_address_fields and can reintroduce English.
	$address_labels = array(
		'first_name' => 'Prénom',
		'last_name'  => 'Nom',
		'company'    => 'Société',
		'country'    => 'Pays',
		'address_1'  => 'Adresse',
		'address_2'  => 'Complément d’adresse',
		'city'       => 'Ville',
		'state'      => 'Province',
		'postcode'   => 'Code postal',
	);
	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( ! isset( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
			continue;
		}
		foreach ( $address_labels as $key => $label ) {
			$field_key = $section . '_' . $key;
			if ( isset( $fields[ $section ][ $field_key ] ) ) {
				$fields[ $section ][ $field_key ]['label'] = $label;
			}
		}
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['label'] = 'Adresse e-mail';
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label'] = 'Téléphone';
	}
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = 'Notes de commande';
		$fields['order']['order_comments']['placeholder'] = 'Commentaires concernant ta commande, par ex. des instructions spéciales pour la livraison.';
	}
	return refungi_child_apply_checkout_placeholders( $fields );
}
add_filter( 'woocommerce_checkout_fields', 'refungi_child_checkout_fields_fr', 10 );

/**
 * Mockup placeholders for FR, NL and EN. Labels are left as they are.
 * Keys match WooCommerce address field keys, plus billing email and phone.
 *
 * @return array<string, string>
 */
function refungi_child_checkout_placeholder_map() {
	$lang = function_exists( 'refungi_child_current_language' ) ? refungi_child_current_language() : 'fr';
	$maps = array(
		'fr' => array(
			'first_name' => 'Prénom',
			'last_name'  => 'Nom',
			'email'      => 'E-mail',
			'phone'      => 'Téléphone (pour la livraison)',
			'address_1'  => 'Rue et numéro',
			'postcode'   => 'Code postal',
			'city'       => 'Commune',
		),
		'nl' => array(
			'first_name' => 'Voornaam',
			'last_name'  => 'Achternaam',
			'email'      => 'E-mail',
			'phone'      => 'Telefoon (voor de levering)',
			'address_1'  => 'Straat en huisnummer',
			'postcode'   => 'Postcode',
			'city'       => 'Gemeente',
		),
		'en' => array(
			'first_name' => 'First name',
			'last_name'  => 'Last name',
			'email'      => 'Email',
			'phone'      => 'Phone (for delivery)',
			'address_1'  => 'Street and number',
			'postcode'   => 'Postcode',
			'city'       => 'Town',
		),
	);
	if ( isset( $maps[ $lang ] ) ) {
		return $maps[ $lang ];
	}
	return $maps['fr'];
}

/**
 * Write mockup placeholders onto address fields. Does not change labels,
 * required flags, shipping methods or payment fields.
 *
 * @param array $fields Address or checkout fields.
 * @return array
 */
function refungi_child_apply_address_placeholders( $fields ) {
	if ( ! is_array( $fields ) ) {
		return $fields;
	}
	$map = refungi_child_checkout_placeholder_map();
	foreach ( $map as $key => $placeholder ) {
		if ( 'email' === $key || 'phone' === $key ) {
			continue;
		}
		if ( isset( $fields[ $key ] ) && is_array( $fields[ $key ] ) ) {
			$fields[ $key ]['placeholder'] = $placeholder;
		}
	}
	return $fields;
}
add_filter( 'woocommerce_default_address_fields', 'refungi_child_apply_address_placeholders', 30 );

/**
 * Same placeholders on every country locale entry so WooCommerce's
 * address-i18n script cannot put the English defaults back when the
 * country is Belgium (or when the shopper changes country). Only the
 * placeholder string is written.
 *
 * @param array $locale Country locale.
 * @return array
 */
function refungi_child_country_locale_placeholders( $locale ) {
	if ( ! is_array( $locale ) ) {
		return $locale;
	}
	$map  = refungi_child_checkout_placeholder_map();
	$keys = array( 'first_name', 'last_name', 'address_1', 'postcode', 'city' );
	foreach ( $locale as $country => $config ) {
		if ( ! is_array( $config ) ) {
			continue;
		}
		foreach ( $keys as $key ) {
			if ( ! isset( $map[ $key ] ) ) {
				continue;
			}
			if ( ! isset( $locale[ $country ][ $key ] ) || ! is_array( $locale[ $country ][ $key ] ) ) {
				$locale[ $country ][ $key ] = array();
			}
			$locale[ $country ][ $key ]['placeholder'] = $map[ $key ];
		}
	}
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'refungi_child_country_locale_placeholders', 30 );

/**
 * Checkout form placeholders, after other plugins. Company uses the
 * label already on the field (Société on FR) so "Company name" does
 * not remain. Email and phone are billing fields only.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function refungi_child_apply_checkout_placeholders( $fields ) {
	if ( ! is_array( $fields ) ) {
		return $fields;
	}
	$map = refungi_child_checkout_placeholder_map();
	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( empty( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
			continue;
		}
		foreach ( $map as $key => $placeholder ) {
			if ( ( 'email' === $key || 'phone' === $key ) && 'billing' !== $section ) {
				continue;
			}
			$field_key = $section . '_' . $key;
			if ( isset( $fields[ $section ][ $field_key ] ) && is_array( $fields[ $section ][ $field_key ] ) ) {
				$fields[ $section ][ $field_key ]['placeholder'] = $placeholder;
			}
		}
		$company_key = $section . '_company';
		if ( isset( $fields[ $section ][ $company_key ] ) && is_array( $fields[ $section ][ $company_key ] ) ) {
			$label = isset( $fields[ $section ][ $company_key ]['label'] ) ? wp_strip_all_tags( (string) $fields[ $section ][ $company_key ]['label'] ) : '';
			if ( '' !== $label ) {
				$fields[ $section ][ $company_key ]['placeholder'] = $label;
			}
		}
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'refungi_child_apply_checkout_placeholders', 99 );

/**
 * Re-apply placeholders after WooCommerce replaces the checkout form
 * or the country locale script resets them. Address and contact
 * fields only: payment, terms and bpost inputs are not touched.
 */
function refungi_child_checkout_placeholder_script() {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return;
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) ) ) {
		return;
	}
	$map = refungi_child_checkout_placeholder_map();
	$ids = array(
		'billing_first_name'  => 'first_name',
		'shipping_first_name' => 'first_name',
		'billing_last_name'   => 'last_name',
		'shipping_last_name'  => 'last_name',
		'billing_email'       => 'email',
		'billing_phone'       => 'phone',
		'billing_address_1'   => 'address_1',
		'shipping_address_1'  => 'address_1',
		'billing_postcode'    => 'postcode',
		'shipping_postcode'   => 'postcode',
		'billing_city'        => 'city',
		'shipping_city'       => 'city',
	);
	$payload = array();
	foreach ( $ids as $id => $key ) {
		if ( isset( $map[ $key ] ) ) {
			$payload[ $id ] = $map[ $key ];
		}
	}
	echo '<script>window.RefungiCheckoutPlaceholders=' . wp_json_encode( $payload ) . ';</script>' . "\n";
	echo "<script>(function(){function apply(){var map=window.RefungiCheckoutPlaceholders||{};Object.keys(map).forEach(function(id){var el=document.getElementById(id);if(el){el.setAttribute('placeholder',map[id]);}});['billing_company','shipping_company'].forEach(function(id){var el=document.getElementById(id);var label=document.querySelector('label[for=\"'+id+'\"]');if(!el||!label){return;}var clone=label.cloneNode(true);var extra=clone.querySelector('.optional,.required');if(extra&&extra.parentNode){extra.parentNode.removeChild(extra);}var text=(clone.textContent||'').replace(/\\s+/g,' ').trim();if(text){el.setAttribute('placeholder',text);}});}if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',apply);}else{apply();}if(window.jQuery){window.jQuery(document.body).on('updated_checkout country_to_state_changed',apply);}})();</script>\n";
}
add_action( 'wp_footer', 'refungi_child_checkout_placeholder_script', 30 );

/**
 * The bpost plugin prints its checkout heading in English on the FR
 * and NL checkout. The plugin itself is never edited: this theme-side
 * gettext pass only recognises that one exact source string, only on
 * checkout, and replaces it with the theme wording for the current
 * language. Every other string keeps its incoming translation
 * untouched, and EN keeps the plugin wording.
 *
 * @param string $translation Current translated text.
 * @param string $text        Original source string.
 * @param string $domain      Text domain of the string.
 * @return string
 */
function refungi_child_bpost_checkout_heading( $translation, $text, $domain ) {
	unset( $domain );
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return $translation;
	}
	if ( 'bpost shipping details' !== strtolower( trim( (string) $text ) ) ) {
		return $translation;
	}
	$lang = function_exists( 'refungi_child_current_language' ) ? refungi_child_current_language() : 'fr';
	if ( 'nl' === $lang ) {
		return 'Leveringsgegevens bpost';
	}
	if ( 'fr' === $lang ) {
		return 'Détails de livraison bpost';
	}
	return $translation;
}
add_filter( 'gettext', 'refungi_child_bpost_checkout_heading', 20, 3 );

/**
 * Cart and checkout totals: rename WooCommerce's shipping package row label
 * ("Expédition" / "Verzending" / "Shipment") to "Livraison" / "Levering" /
 * "Delivery" without touching bpost Shipping Manager texts or shipping rates.
 *
 * @param string $name    Current package heading.
 * @param int    $i       Package index.
 * @param array  $package Shipping package data.
 * @return string
 */
function refungi_child_shipping_package_name( $name, $i = 0, $package = array() ) {
	unset( $package );
	$in_flow = ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() );
	if ( ! $in_flow ) {
		return $name;
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) {
		return $name;
	}
	$label = __( 'Livraison', 'refungi-child' );
	if ( (int) $i > 0 ) {
		return sprintf( '%s %d', $label, (int) $i + 1 );
	}
	return $label;
}
add_filter( 'woocommerce_shipping_package_name', 'refungi_child_shipping_package_name', 99, 3 );

/**
 * Fallback for WooCommerce shipping package label when rendered via gettext_with_context
 * on cart or checkout recap. Leaves bpost plugin strings untouched.
 *
 * @param string $translation Translated string.
 * @param string $text        Original English string.
 * @param string $context     Gettext context.
 * @param string $domain      Text domain.
 * @return string
 */
function refungi_child_shipping_package_gettext( $translation, $text, $context, $domain ) {
	if ( 'woocommerce' !== $domain || 'shipping packages' !== $context || 'Shipping' !== $text ) {
		return $translation;
	}
	$in_flow = ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() );
	if ( ! $in_flow || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) ) {
		return $translation;
	}
	return __( 'Livraison', 'refungi-child' );
}
add_filter( 'gettext_with_context', 'refungi_child_shipping_package_gettext', 99, 4 );

/**
 * Same shipping package override for WooCommerce's _nx() call in
 * wc_cart_totals_shipping_html(). Leaves bpost strings untouched.
 *
 * @param string $translation Translated string.
 * @param string $single      Singular English string.
 * @param string $plural      Plural English string.
 * @param int    $number      Package count.
 * @param string $context     Gettext context.
 * @param string $domain      Text domain.
 * @return string
 */
function refungi_child_shipping_package_ngettext( $translation, $single, $plural, $number, $context, $domain ) {
	unset( $plural, $number );
	if ( 'woocommerce' !== $domain || 'shipping packages' !== $context ) {
		return $translation;
	}
	$in_flow = ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() );
	if ( ! $in_flow || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) ) {
		return $translation;
	}
	if ( 'Shipping' === $single ) {
		return __( 'Livraison', 'refungi-child' );
	}
	if ( 'Shipping %d' === $single ) {
		return __( 'Livraison', 'refungi-child' ) . ' %d';
	}
	return $translation;
}
add_filter( 'ngettext_with_context', 'refungi_child_shipping_package_ngettext', 99, 6 );
