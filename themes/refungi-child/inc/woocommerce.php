<?php
/**
 * WooCommerce integration: fragments, drawer, stepped progress UI, wrappers.
 * Visual and structural glue only. This file never registers a payment
 * gateway, never registers or alters a shipping method or rate, never
 * changes a price; only FR checkout label/placeholder wording (keys,
 * required flags, types unchanged). Live engines stay:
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

	ob_start();
	echo '<div class="refungi-drawer-cart" data-refungi-drawer-body>';
	if ( function_exists( 'woocommerce_mini_cart' ) ) {
		woocommerce_mini_cart();
	}
	echo '</div>';
	$fragments['[data-refungi-drawer-body]'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'refungi_child_cart_fragments' );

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
add_action( 'wp_footer', 'refungi_child_mini_cart_drawer', 20 );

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
		return esc_html( __( 'La box à pleurotes', 'refungi-child' ) );
	}
	return $name;
}
add_filter( 'woocommerce_cart_item_name', 'refungi_child_cart_item_display_name', 10, 3 );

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
			'placeholder' => 'Adresse',
		),
		'address_2'  => array(
			'label'       => 'Complément d’adresse',
			'placeholder' => 'Complément d’adresse',
		),
		'city'       => array(
			'label'       => 'Ville',
			'placeholder' => 'Ville',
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
				$fields[ $section ][ $field_key ]['label']       = $label;
				$fields[ $section ][ $field_key ]['placeholder'] = $label;
			}
		}
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['label']       = 'Adresse e-mail';
		$fields['billing']['billing_email']['placeholder'] = 'nom@exemple.be';
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label']       = 'Téléphone';
		$fields['billing']['billing_phone']['placeholder'] = 'Téléphone';
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'refungi_child_checkout_fields_fr' );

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
