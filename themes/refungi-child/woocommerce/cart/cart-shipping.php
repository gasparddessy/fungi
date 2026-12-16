<?php
/**
 * Shipping row. Cart shows no method choice. Checkout shows the mockup
 * radios and keeps each WooCommerce rate id, so Bpost prices are unchanged.
 *
 * @package Refungi_Child
 * @version 8.8.0
 */

defined( 'ABSPATH' ) || exit;

$formatted_destination   = isset( $formatted_destination ) ? $formatted_destination : WC()->countries->get_formatted_address( $package['destination'], ', ' );
$has_calculated_shipping = ! empty( $has_calculated_shipping );
$available_methods       = isset( $available_methods ) && is_array( $available_methods ) ? $available_methods : array();
$package_name            = isset( $package_name ) ? $package_name : '';
$index                   = isset( $index ) ? $index : 0;
$chosen_method           = isset( $chosen_method ) ? (string) $chosen_method : '';
$context                 = function_exists( 'refungi_child_shipping_context' ) ? refungi_child_shipping_context() : '';
?>
<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo wp_kses_post( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( 'cart' === $context ) : ?>
			<span class="refungi-cart-shipping-next t-small"><?php esc_html_e( 'Calculée à l’étape suivante', 'refungi-child' ); ?></span>
		<?php elseif ( $available_methods ) : ?>
			<?php
			if ( '' === $chosen_method || ! isset( $available_methods[ $chosen_method ] ) ) {
				$chosen_method = '';
				foreach ( $available_methods as $method ) {
					if ( ! refungi_child_is_farm_pickup_rate( $method ) ) {
						$chosen_method = (string) $method->id;
						break;
					}
				}
				if ( '' === $chosen_method ) {
					$first         = reset( $available_methods );
					$chosen_method = $first ? (string) $first->id : '';
				}
			}
			$chosen_rate  = isset( $available_methods[ $chosen_method ] ) ? $available_methods[ $chosen_method ] : reset( $available_methods );
			$postal_count = 0;
			foreach ( $available_methods as $method ) {
				if ( ! refungi_child_is_farm_pickup_rate( $method ) ) {
					++$postal_count;
				}
			}
			?>
			<span class="refungi-shipping-price"><?php echo refungi_child_rate_price_html( $chosen_rate ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_price HTML. ?></span>
			<div class="refungi-reception" data-refungi-reception>
				<h3 class="refungi-reception__title" id="refungi-reception-title-<?php echo esc_attr( (string) $index ); ?>"><?php esc_html_e( 'Réception', 'refungi-child' ); ?></h3>
				<div class="choices" role="radiogroup" aria-labelledby="refungi-reception-title-<?php echo esc_attr( (string) $index ); ?>">
					<?php foreach ( $available_methods as $method ) : ?>
						<?php
						$is_pickup = refungi_child_is_farm_pickup_rate( $method );
						$checked   = (string) $method->id === $chosen_method;
						$method_id = esc_attr( sanitize_title( $method->id ) );
						$input_id  = 'shipping_method_' . esc_attr( (string) $index ) . '_' . $method_id;
						if ( $is_pickup ) {
							$title = __( 'Retrait à la ferme', 'refungi-child' );
							$desc  = __( 'On te prévient dès que ta box est prête', 'refungi-child' );
							$note  = '';
						} elseif ( 1 === $postal_count ) {
							$title = __( 'Livraison par la poste', 'refungi-child' );
							$desc  = __( 'Partout en Belgique, à domicile.', 'refungi-child' );
							$note  = __( 'Refungi prend une partie des frais à sa charge, pour que tout le monde puisse cultiver ses propres champignons.', 'refungi-child' );
						} else {
							$title = $method->get_label();
							$desc  = '';
							$note  = '';
						}
						?>
						<label class="choice<?php echo $checked ? ' is-checked' : ''; ?>">
							<input type="radio" name="shipping_method[<?php echo esc_attr( (string) $index ); ?>]" data-index="<?php echo esc_attr( (string) $index ); ?>" id="<?php echo esc_attr( $input_id ); ?>" value="<?php echo esc_attr( $method->id ); ?>" class="shipping_method" data-farm-pickup="<?php echo $is_pickup ? '1' : '0'; ?>" <?php checked( $checked ); ?> />
							<span>
								<span class="choice__title"><?php echo esc_html( $title ); ?></span>
								<?php if ( '' !== $desc ) : ?>
									<span class="t-small choice__desc"><?php echo esc_html( $desc ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $note ) : ?>
									<span class="t-small choice__desc choice__note"><?php echo esc_html( $note ); ?></span>
								<?php endif; ?>
							</span>
							<span class="choice__price"><?php echo refungi_child_rate_price_html( $method ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_price HTML. ?></span>
						</label>
					<?php endforeach; ?>
				</div>
				<?php
				$chosen_is_pickup = refungi_child_is_farm_pickup_rate( $chosen_method );
				foreach ( $available_methods as $method ) :
					$is_pickup = refungi_child_is_farm_pickup_rate( $method );
					ob_start();
					do_action( 'woocommerce_after_shipping_rate', $method, $index );
					$after_html = trim( (string) ob_get_clean() );
					if ( '' === $after_html ) {
						continue;
					}
					if ( ! $is_pickup ) :
						?>
						<div class="refungi-postal-extra" data-refungi-postal-extra<?php echo $chosen_is_pickup ? ' hidden style="display:none"' : ''; ?>>
							<?php echo $after_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of woocommerce_after_shipping_rate. ?>
						</div>
						<?php
					else :
						echo $after_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of woocommerce_after_shipping_rate.
					endif;
				endforeach;
				?>
				<p class="t-text refungi-pickup-hint" data-refungi-pickup-hint<?php echo $chosen_is_pickup ? '' : ' hidden style="display:none"'; ?>><?php esc_html_e( 'On t’envoie l’adresse de la ferme et les horaires de retrait par e-mail. Le retrait est gratuit.', 'refungi-child' ); ?></p>
			</div>
		<?php elseif ( ! $has_calculated_shipping || ! $formatted_destination ) : ?>
			<?php echo wp_kses_post( apply_filters( 'woocommerce_shipping_may_be_available_html', __( 'Enter your address to view shipping options.', 'woocommerce' ) ) ); ?>
		<?php else : ?>
			<?php echo wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' ) ) ); ?>
		<?php endif; ?>
	</td>
</tr>
