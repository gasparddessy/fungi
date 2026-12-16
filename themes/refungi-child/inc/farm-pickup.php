<?php
/**
 * Farm pickup next to Bpost, matching Dimitri's cart and checkout.
 *
 * Does not register a shipping method, does not change a Bpost rate,
 * and does not write shipping-zone settings. WooCommerce Local pickup
 * (method id local_pickup or pickup_location) is the free farm choice
 * once it is enabled for Belgium in wp-admin. Every other rate stays
 * the postal method, priced by Bpost.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cart page, checkout, or the AJAX call that refreshes one of them.
 *
 * @return string ''|'cart'|'checkout'
 */
function refungi_child_shipping_context() {
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
		return '';
	}
	$ajax = '';
	if ( isset( $_REQUEST['wc-ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ajax = sanitize_key( wp_unslash( $_REQUEST['wc-ajax'] ) );
	}
	if ( in_array( $ajax, array( 'update_order_review', 'checkout' ), true ) ) {
		return 'checkout';
	}
	if ( in_array( $ajax, array( 'get_cart_totals', 'update_shipping_method', 'update_cart' ), true ) ) {
		return 'cart';
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return 'checkout';
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return 'cart';
	}
	if ( '' !== $ajax || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		$ref = wp_get_referer();
		if ( is_string( $ref ) ) {
			$checkout = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '';
			$cart     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
			if ( $checkout && 0 === strpos( $ref, $checkout ) ) {
				return 'checkout';
			}
			if ( $cart && 0 === strpos( $ref, $cart ) ) {
				return 'cart';
			}
		}
	}
	return '';
}

/**
 * WooCommerce local pickup, classic or the newer pickup-location method.
 *
 * @param mixed $rate Rate object or method id string.
 * @return bool
 */
function refungi_child_is_farm_pickup_rate( $rate ) {
	$id = '';
	if ( is_object( $rate ) ) {
		if ( method_exists( $rate, 'get_method_id' ) ) {
			$id = (string) $rate->get_method_id();
		}
		if ( '' === $id && method_exists( $rate, 'get_id' ) ) {
			$id = (string) $rate->get_id();
		}
	} else {
		$id = (string) $rate;
	}
	$id   = strtolower( $id );
	$base = strstr( $id, ':', true );
	if ( false === $base || '' === $base ) {
		$base = $id;
	}
	return in_array( $base, array( 'local_pickup', 'pickup_location' ), true );
}

/**
 * Shipping method ids posted on checkout, else the session choice.
 *
 * @return string[]
 */
function refungi_child_request_shipping_methods() {
	$methods = array();
	if ( isset( $_POST['shipping_method'] ) && is_array( $_POST['shipping_method'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$methods = wp_unslash( $_POST['shipping_method'] );
	}
	if ( ! $methods && isset( $_POST['post_data'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$parsed = array();
		parse_str( (string) wp_unslash( $_POST['post_data'] ), $parsed );
		if ( ! empty( $parsed['shipping_method'] ) && is_array( $parsed['shipping_method'] ) ) {
			$methods = $parsed['shipping_method'];
		}
	}
	if ( ! $methods && function_exists( 'WC' ) && WC()->session ) {
		$session = WC()->session->get( 'chosen_shipping_methods', array() );
		if ( is_array( $session ) ) {
			$methods = $session;
		}
	}
	$clean = array();
	foreach ( (array) $methods as $method ) {
		if ( is_string( $method ) || is_numeric( $method ) ) {
			$clean[] = function_exists( 'wc_clean' ) ? wc_clean( (string) $method ) : sanitize_text_field( (string) $method );
		}
	}
	return $clean;
}

/**
 * The shopper's current choice is farm pickup.
 *
 * @return bool
 */
function refungi_child_checkout_is_pickup() {
	foreach ( refungi_child_request_shipping_methods() as $method ) {
		if ( refungi_child_is_farm_pickup_rate( $method ) ) {
			return true;
		}
	}
	return false;
}

/**
 * First non-pickup rate in a list of packages or a rates array.
 *
 * @param array $packages Packages from WooCommerce, or a rates list.
 * @return object|null
 */
function refungi_child_first_postal_rate( $packages ) {
	if ( ! is_array( $packages ) ) {
		return null;
	}
	foreach ( $packages as $package ) {
		$rates = array();
		if ( is_object( $package ) ) {
			$rates = array( $package );
		} elseif ( is_array( $package ) && isset( $package['rates'] ) && is_array( $package['rates'] ) ) {
			$rates = $package['rates'];
		} elseif ( is_array( $package ) ) {
			$rates = $package;
		}
		foreach ( $rates as $rate ) {
			if ( is_object( $rate ) && ! refungi_child_is_farm_pickup_rate( $rate ) ) {
				return $rate;
			}
		}
	}
	return null;
}

/**
 * Live postal rate. Uses rates WooCommerce already calculated, then a
 * Belgium quote stored under its own session key so the cart package
 * is left alone. Never writes a Bpost price.
 *
 * @return object|null
 */
function refungi_child_find_postal_rate() {
	static $running = false;
	if ( $running || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->shipping() || WC()->cart->is_empty() ) {
		return null;
	}
	if ( ! method_exists( WC()->shipping(), 'get_packages' ) ) {
		return null;
	}
	$running = true;
	$found   = refungi_child_first_postal_rate( WC()->shipping()->get_packages() );
	if ( $found ) {
		$running = false;
		return $found;
	}
	$base = WC()->cart->get_shipping_packages();
	if ( empty( $base[0] ) || ! is_array( $base[0] ) ) {
		$running = false;
		return null;
	}
	$package = $base[0];
	if ( empty( $package['destination'] ) || ! is_array( $package['destination'] ) ) {
		$package['destination'] = array();
	}
	if ( empty( $package['destination']['country'] ) ) {
		$package['destination']['country'] = 'BE';
	}
	if ( empty( $package['destination']['postcode'] ) ) {
		$package['destination']['postcode'] = '1000';
	}
	if ( empty( $package['destination']['city'] ) ) {
		$package['destination']['city'] = 'Bruxelles';
	}
	if ( ! isset( $package['destination']['state'] ) ) {
		$package['destination']['state'] = '';
	}
	$found = null;
	if ( method_exists( WC()->shipping(), 'calculate_shipping_for_package' ) ) {
		$calculated = WC()->shipping()->calculate_shipping_for_package( $package, 'refungi_quote' );
		if ( ! empty( $calculated['rates'] ) && is_array( $calculated['rates'] ) ) {
			$found = refungi_child_first_postal_rate( array( $calculated['rates'] ) );
		}
	}
	$running = false;
	return $found;
}

/**
 * Display amount for a WooCommerce rate. Zero is the CSV word "Gratuit".
 *
 * @param object $rate Shipping rate.
 * @return string HTML.
 */
function refungi_child_rate_price_html( $rate ) {
	if ( ! is_object( $rate ) || ! method_exists( $rate, 'get_cost' ) || ! function_exists( 'wc_price' ) ) {
		return '';
	}
	$taxes  = method_exists( $rate, 'get_taxes' ) ? $rate->get_taxes() : array();
	$tax    = is_array( $taxes ) ? (float) array_sum( $taxes ) : 0.0;
	$cost   = (float) $rate->get_cost();
	$incl   = function_exists( 'WC' ) && WC()->cart ? WC()->cart->display_prices_including_tax() : true;
	$amount = $incl ? $cost + $tax : $cost;
	if ( $amount <= 0.00001 ) {
		return esc_html__( 'Gratuit', 'refungi-child' );
	}
	return wp_kses_post( wc_price( $amount ) );
}

/**
 * Plain postal price for sentences. Empty when Bpost has not returned a rate.
 *
 * @return string
 */
function refungi_child_postal_price_text() {
	$rate = refungi_child_find_postal_rate();
	if ( ! $rate ) {
		return '';
	}
	$html = refungi_child_rate_price_html( $rate );
	if ( '' === $html ) {
		return '';
	}
	return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Drawer note. The price is the live postal rate, never a hardcoded 3,99 or 4,99.
 *
 * @return string
 */
function refungi_child_drawer_shipping_note() {
	$price = refungi_child_postal_price_text();
	if ( '' === $price ) {
		return __( 'Envoi par la poste en Belgique, ou retrait gratuit à la ferme : tu choisis à l’étape suivante.', 'refungi-child' );
	}
	$note = __( 'Envoi par la poste en Belgique ({price}) ou retrait gratuit à la ferme : tu choisis à l’étape suivante.', 'refungi-child' );
	return str_replace( '{price}', $price, $note );
}

/**
 * Cart perks under the totals: postal price from Bpost, and free farm pickup.
 */
function refungi_child_cart_perks() {
	if ( 'cart' !== refungi_child_shipping_context() ) {
		return;
	}
	$check = '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5l3 3 7-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	echo '<ul class="summary__perks refungi-cart-perks" role="list">';
	$price = refungi_child_postal_price_text();
	if ( '' !== $price ) {
		$before = __( 'Envoi par la poste en Belgique :', 'refungi-child' );
		$after  = __( ', on prend une partie des frais à notre charge', 'refungi-child' );
		echo '<li>' . $check . '<span>' . esc_html( $before . ' ' . $price . $after ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG is static.
	}
	echo '<li>' . $check . '<span>' . esc_html__( 'Retrait gratuit à la ferme', 'refungi-child' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG is static.
	echo '</ul>';
}
add_action( 'woocommerce_after_cart_totals', 'refungi_child_cart_perks', 20 );

/**
 * Cart total on screen excludes shipping. The rate is chosen at checkout.
 * The session total is unchanged.
 *
 * @param string $html Order total HTML.
 * @return string
 */
function refungi_child_cart_total_without_shipping( $html ) {
	if ( 'cart' !== refungi_child_shipping_context() || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $html;
	}
	$shipping     = (float) WC()->cart->get_shipping_total();
	$shipping_tax = (float) WC()->cart->get_shipping_tax();
	if ( ( $shipping + $shipping_tax ) <= 0 ) {
		return $html;
	}
	$total = (float) WC()->cart->get_total( 'edit' ) - $shipping - $shipping_tax;
	if ( $total < 0 ) {
		$total = 0;
	}
	$value = '<strong>' . wc_price( $total ) . '</strong> ';
	if ( function_exists( 'wc_tax_enabled' ) && wc_tax_enabled() && WC()->cart->display_prices_including_tax() ) {
		$tax = (float) WC()->cart->get_taxes_total( true, true ) - $shipping_tax;
		if ( $tax > 0 && function_exists( 'WC' ) && WC()->countries ) {
			$label = sprintf(
				/* translators: %s: tax amount and label, from WooCommerce. */
				__( '(includes %s)', 'woocommerce' ),
				wp_strip_all_tags( wc_price( $tax ) ) . ' ' . WC()->countries->tax_or_vat()
			);
			$value .= '<small class="includes_tax">' . esc_html( $label ) . '</small>';
		}
	}
	return $value;
}
add_filter( 'woocommerce_cart_totals_order_total_html', 'refungi_child_cart_total_without_shipping', 20 );

/**
 * When nothing is chosen yet, start on postal delivery, as the mockup does.
 * A choice already stored in the session is left as it is.
 *
 * @param string $default     Chosen method id, or false.
 * @param array  $rates       Available rates.
 * @param int    $package_key Package index.
 * @return string|false
 */
function refungi_child_default_postal_method( $default, $rates, $package_key = 0 ) {
	if ( ! is_array( $rates ) ) {
		return $default;
	}
	if ( function_exists( 'WC' ) && WC()->session ) {
		$chosen = WC()->session->get( 'chosen_shipping_methods', array() );
		if ( is_array( $chosen ) && isset( $chosen[ $package_key ] ) && isset( $rates[ $chosen[ $package_key ] ] ) ) {
			return $chosen[ $package_key ];
		}
	}
	foreach ( $rates as $id => $rate ) {
		if ( ! refungi_child_is_farm_pickup_rate( $rate ) ) {
			return (string) $id;
		}
	}
	return $default;
}
add_filter( 'woocommerce_shipping_chosen_method', 'refungi_child_default_postal_method', 20, 3 );

/**
 * First paint: hide the postal address when pickup is already chosen.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function refungi_child_pickup_body_class( $classes ) {
	if ( 'checkout' === refungi_child_shipping_context() && refungi_child_checkout_is_pickup() ) {
		$classes[] = 'refungi-pickup';
	}
	return $classes;
}
add_filter( 'body_class', 'refungi_child_pickup_body_class' );

/**
 * Street, postcode and city are required only for postal delivery.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function refungi_child_pickup_address_requirements( $fields ) {
	if ( 'checkout' !== refungi_child_shipping_context() || ! refungi_child_checkout_is_pickup() ) {
		return $fields;
	}
	$optional = array( 'address_1', 'address_2', 'postcode', 'city', 'state' );
	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( empty( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
			continue;
		}
		foreach ( $optional as $key ) {
			$field_key = $section . '_' . $key;
			if ( isset( $fields[ $section ][ $field_key ] ) && is_array( $fields[ $section ][ $field_key ] ) ) {
				$fields[ $section ][ $field_key ]['required'] = false;
			}
		}
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'refungi_child_pickup_address_requirements', 120 );

/**
 * Country locale must not put the Belgian postcode back as required
 * while farm pickup is the chosen method.
 *
 * @param array $locale Country locale.
 * @return array
 */
function refungi_child_pickup_country_locale( $locale ) {
	if ( 'checkout' !== refungi_child_shipping_context() || ! refungi_child_checkout_is_pickup() || ! is_array( $locale ) ) {
		return $locale;
	}
	foreach ( $locale as $country => $config ) {
		if ( ! is_array( $config ) ) {
			continue;
		}
		foreach ( array( 'address_1', 'postcode', 'city', 'state' ) as $key ) {
			if ( ! isset( $locale[ $country ][ $key ] ) || ! is_array( $locale[ $country ][ $key ] ) ) {
				$locale[ $country ][ $key ] = array();
			}
			$locale[ $country ][ $key ]['required'] = false;
		}
	}
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'refungi_child_pickup_country_locale', 40 );

/**
 * Remember the language and write the farm as the shipping address
 * when the order is collected there. Billing is filled only when the
 * shopper did not type an address.
 *
 * @param WC_Order $order Order.
 * @param array    $data  Posted checkout data.
 */
function refungi_child_pickup_order_address( $order, $data ) {
	unset( $data );
	if ( ! is_object( $order ) || ! method_exists( $order, 'set_shipping_address_1' ) ) {
		return;
	}
	$lang = function_exists( 'refungi_child_current_language' ) ? refungi_child_current_language() : 'fr';
	$order->update_meta_data( 'refungi_language', $lang );
	if ( ! refungi_child_checkout_is_pickup() ) {
		$order->update_meta_data( 'refungi_reception', 'postal' );
		return;
	}
	$order->update_meta_data( 'refungi_reception', 'pickup' );
	$lines = function_exists( 'refungi_child_farm_address_lines' ) ? refungi_child_farm_address_lines( $lang ) : array();
	$street = isset( $lines[1] ) ? $lines[1] : '';
	$city   = isset( $lines[2] ) ? $lines[2] : '';
	$parts  = preg_split( '/\s+/', $city, 2 );
	$postcode = isset( $parts[0] ) ? $parts[0] : '';
	$city     = isset( $parts[1] ) ? $parts[1] : '';
	if ( ! $order->get_shipping_first_name() ) {
		$order->set_shipping_first_name( $order->get_billing_first_name() );
	}
	if ( ! $order->get_shipping_last_name() ) {
		$order->set_shipping_last_name( $order->get_billing_last_name() );
	}
	$order->set_shipping_company( isset( $lines[0] ) ? $lines[0] : 'Tour & Taxis' );
	$order->set_shipping_address_1( $street );
	$order->set_shipping_address_2( '' );
	$order->set_shipping_postcode( $postcode );
	$order->set_shipping_city( $city );
	$order->set_shipping_state( '' );
	$order->set_shipping_country( 'BE' );
	if ( '' === (string) $order->get_billing_address_1() ) {
		$order->set_billing_address_1( $street );
		$order->set_billing_postcode( $postcode );
		$order->set_billing_city( $city );
		$order->set_billing_country( 'BE' );
		$order->set_billing_company( isset( $lines[0] ) ? $lines[0] : 'Tour & Taxis' );
	}
}
add_action( 'woocommerce_checkout_create_order', 'refungi_child_pickup_order_address', 20, 2 );

/**
 * Store the mockup name on the shipping line. The method id and the cost stay.
 *
 * @param WC_Order_Item_Shipping $item        Shipping line.
 * @param string                 $package_key Package key.
 * @param array                  $package     Package.
 * @param WC_Order               $order       Order.
 */
function refungi_child_pickup_shipping_item_title( $item, $package_key, $package, $order ) {
	unset( $package_key, $order );
	if ( ! is_object( $item ) || ! method_exists( $item, 'get_method_id' ) || ! method_exists( $item, 'set_method_title' ) ) {
		return;
	}
	if ( refungi_child_is_farm_pickup_rate( $item->get_method_id() ) ) {
		$item->set_method_title( __( 'Retrait à la ferme', 'refungi-child' ) );
		return;
	}
	$rates = ( is_array( $package ) && isset( $package['rates'] ) && is_array( $package['rates'] ) ) ? $package['rates'] : array();
	$postal = 0;
	foreach ( $rates as $rate ) {
		if ( ! refungi_child_is_farm_pickup_rate( $rate ) ) {
			++$postal;
		}
	}
	if ( 1 === $postal ) {
		$item->set_method_title( __( 'Livraison par la poste', 'refungi-child' ) );
	}
}
add_action( 'woocommerce_checkout_create_order_shipping_item', 'refungi_child_pickup_shipping_item_title', 20, 4 );

/**
 * An order is collected at the farm.
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function refungi_child_order_is_pickup( $order ) {
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_meta' ) ) {
		return false;
	}
	if ( 'pickup' === (string) $order->get_meta( 'refungi_reception' ) ) {
		return true;
	}
	if ( ! method_exists( $order, 'get_shipping_methods' ) ) {
		return false;
	}
	foreach ( $order->get_shipping_methods() as $item ) {
		if ( is_object( $item ) && method_exists( $item, 'get_method_id' ) && refungi_child_is_farm_pickup_rate( $item->get_method_id() ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Next-step note for the thank-you page and the order email.
 *
 * @param WC_Order $order      Order.
 * @param bool     $plain_text Plain-text email.
 * @return string
 */
function refungi_child_shipping_note_html( $order, $plain_text = false ) {
	$lang   = 'fr';
	if ( is_object( $order ) && method_exists( $order, 'get_meta' ) ) {
		$stored = (string) $order->get_meta( 'refungi_language' );
		if ( '' !== $stored ) {
			$lang = substr( $stored, 0, 2 );
		} elseif ( function_exists( 'refungi_child_current_language' ) ) {
			$lang = refungi_child_current_language();
		}
	}
	$pickup = refungi_child_order_is_pickup( $order );
	if ( $pickup ) {
		$text = __( 'On t’écrit dès que ta box est prête, avec l’adresse de la ferme et les horaires de retrait.', 'refungi-child' );
		$lines = function_exists( 'refungi_child_farm_address_lines' ) ? refungi_child_farm_address_lines( $lang ) : array();
		$lines[] = '8 h–16 h';
	} else {
		$text  = __( 'On prépare ta box à la ferme, puis elle part par la poste. Le suivi d’envoi arrive par e-mail.', 'refungi-child' );
		$lines = array();
	}
	if ( $plain_text ) {
		$out = $text;
		if ( $lines ) {
			$out .= "\n" . implode( "\n", $lines );
		}
		return $out;
	}
	$html = '<div class="refungi-shipping-next"><p>' . esc_html( $text ) . '</p>';
	if ( $lines ) {
		$html .= '<p>' . implode( '<br>', array_map( 'esc_html', $lines ) ) . '</p>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Thank-you page, under the order.
 *
 * @param int $order_id Order id.
 */
function refungi_child_thankyou_shipping_note( $order_id ) {
	if ( ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	echo refungi_child_shipping_note_html( $order, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
}
add_action( 'woocommerce_thankyou', 'refungi_child_thankyou_shipping_note', 5 );

/**
 * Same note in the order emails.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param object   $email         Email object.
 */
function refungi_child_email_shipping_note( $order, $sent_to_admin, $plain_text, $email ) {
	unset( $sent_to_admin );
	$allowed = array(
		'new_order',
		'customer_processing_order',
		'customer_completed_order',
		'customer_on_hold_order',
		'customer_invoice',
	);
	$id = ( is_object( $email ) && isset( $email->id ) ) ? (string) $email->id : '';
	if ( '' !== $id && ! in_array( $id, $allowed, true ) ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . refungi_child_shipping_note_html( $order, true ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text escaped in the helper.
		return;
	}
	echo refungi_child_shipping_note_html( $order, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
}
add_action( 'woocommerce_email_after_order_table', 'refungi_child_email_shipping_note', 15, 4 );

/**
 * Move the reception choices next to the address and drop the address
 * requirement while farm pickup is selected.
 */
function refungi_child_reception_script() {
	if ( 'checkout' !== refungi_child_shipping_context() ) {
		return;
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) ) ) {
		return;
	}
	?>
	<script>
	(function () {
		var HIDE_ADDRESS = ['billing_address_1', 'billing_address_2', 'billing_postcode', 'billing_city', 'billing_state', 'shipping_address_1', 'shipping_address_2', 'shipping_postcode', 'shipping_city', 'shipping_state'];
		var REQUIRED_ADDRESS = ['billing_address_1', 'billing_postcode', 'billing_city', 'shipping_address_1', 'shipping_postcode', 'shipping_city'];
		var POSTAL_EXTRA = '.refungi-postal-extra, [data-refungi-postal-extra], #bpost_shipping_method, .bpost-shipping, .shippingmanager, .bpost-shm, #bpost-shm-container';
		function setPickupHidden(el, hide) {
			if (!el) { return; }
			if (hide) {
				if (!el.hasAttribute('data-refungi-pickup-hidden')) {
					el.setAttribute('data-refungi-prev-display', el.style.display || '');
					el.setAttribute('data-refungi-pickup-hidden', '1');
				}
				el.hidden = true;
				el.style.setProperty('display', 'none', 'important');
			} else if (el.hasAttribute('data-refungi-pickup-hidden')) {
				var prev = el.getAttribute('data-refungi-prev-display') || '';
				el.removeAttribute('data-refungi-pickup-hidden');
				el.removeAttribute('data-refungi-prev-display');
				el.hidden = false;
				if (prev) {
					el.style.display = prev;
				} else {
					el.style.removeProperty('display');
				}
			} else if (el.hasAttribute('data-refungi-postal-extra')) {
				el.hidden = false;
				el.style.removeProperty('display');
			}
		}
		function place() {
			var blocks = Array.prototype.slice.call(document.querySelectorAll('[data-refungi-reception]'));
			blocks.forEach(function (el) {
				if (!el.closest('tr.shipping, .woocommerce-shipping-totals') && el.parentNode) {
					el.parentNode.removeChild(el);
				}
			});
			var anchor = document.getElementById('billing_address_1_field');
			if (!anchor || !anchor.parentNode) { return; }
			Array.prototype.slice.call(document.querySelectorAll('tr.shipping [data-refungi-reception], .woocommerce-shipping-totals [data-refungi-reception]')).forEach(function (el) {
				anchor.parentNode.insertBefore(el, anchor);
			});
		}
		function selected() {
			var radios = document.querySelectorAll('[data-refungi-reception] input.shipping_method[type="radio"]');
			if (radios.length) {
				var checked = document.querySelector('[data-refungi-reception] input.shipping_method[type="radio"]:checked');
				return checked || null;
			}
			return document.querySelector('[data-refungi-reception] input.shipping_method');
		}
		function sync() {
			var input = selected();
			var pickup = !!(input && input.getAttribute('data-farm-pickup') === '1');
			document.body.classList.toggle('refungi-pickup', pickup);
			document.querySelectorAll('[data-refungi-reception] .choice').forEach(function (choice) {
				var field = choice.querySelector('input.shipping_method');
				var on = !!(field && (field.type === 'hidden' || field.checked));
				choice.classList.toggle('is-checked', on);
			});
			var hint = document.querySelector('[data-refungi-pickup-hint]');
			if (hint) {
				hint.hidden = !pickup;
				if (pickup) {
					hint.style.removeProperty('display');
				} else {
					hint.style.setProperty('display', 'none', 'important');
				}
			}
			HIDE_ADDRESS.forEach(function (id) {
				setPickupHidden(document.getElementById(id + '_field'), pickup);
			});
			REQUIRED_ADDRESS.forEach(function (id) {
				var row = document.getElementById(id + '_field');
				var control = document.getElementById(id);
				if (!row) { return; }
				if (pickup) {
					row.classList.remove('validate-required', 'woocommerce-invalid', 'woocommerce-invalid-required-field', 'refungi-invalid');
					if (control) {
						if (control.hasAttribute('required')) {
							control.setAttribute('data-refungi-had-required', '1');
						}
						control.removeAttribute('required');
						control.removeAttribute('aria-required');
						control.removeAttribute('aria-invalid');
					}
					var error = row.querySelector('.refungi-field-error');
					if (error && error.parentNode) { error.parentNode.removeChild(error); }
				} else {
					row.classList.add('validate-required');
					if (control) {
						control.setAttribute('aria-required', 'true');
						if (control.getAttribute('data-refungi-had-required') === '1') {
							control.setAttribute('required', 'required');
							control.removeAttribute('data-refungi-had-required');
						}
					}
				}
			});
			document.querySelectorAll(POSTAL_EXTRA).forEach(function (el) {
				setPickupHidden(el, pickup);
			});
			setPickupHidden(document.getElementById('ship-to-different-address'), pickup);
			setPickupHidden(document.querySelector('.woocommerce-shipping-fields'), pickup);
		}
		function refresh() {
			place();
			sync();
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', refresh);
		} else {
			refresh();
		}
		document.addEventListener('change', function (event) {
			if (event.target && event.target.classList && event.target.classList.contains('shipping_method')) {
				sync();
			}
		});
		if (window.jQuery) {
			window.jQuery(document.body).on('updated_checkout country_to_state_changed', function () {
				window.setTimeout(refresh, 0);
			});
		}
	}());
	</script>
	<?php
}
add_action( 'wp_footer', 'refungi_child_reception_script', 25 );
