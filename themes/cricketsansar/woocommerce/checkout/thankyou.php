<?php
/**
 * Order received: confirmation card with the order overview, "What happens
 * next", then WooCommerce's order details and addresses (styled in checkout.css).
 * A failed order gets a retry card instead.
 *
 * Based on woocommerce/templates/checkout/thankyou.php.
 *
 * @package cricketsansar
 * @version 11.2.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-order cs-thanks">
	<?php
	if ( $order ) :
		do_action( 'woocommerce_before_thankyou', $order->get_id() );
		?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>
			<?php
			$default_order_failed_text = esc_html__( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' );
			$order_failed_text         = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order );
			$order_failed_text         = is_string( $order_failed_text ) ? $order_failed_text : $default_order_failed_text;
			?>
			<div class="cs-thanks__card cs-thanks__card--failed">
				<span class="cs-thanks__badge" aria-hidden="true"><?php cs_icon( 'close-18' ); ?></span>
				<h2 class="cs-thanks__title"><?php esc_html_e( 'Payment didn’t go through', 'cricketsansar' ); ?></h2>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed cs-thanks__text"><?php echo wp_kses_post( $order_failed_text ); ?></p>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions cs-thanks__actions">
					<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="cs-btn cs-flow-btn pay"><?php esc_html_e( 'Try Payment Again', 'cricketsansar' ); ?><?php cs_icon( 'arrow-right-18' ); ?></a>
					<?php if ( is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="cs-btn cs-flow-btn cs-flow-btn--ghost pay"><?php esc_html_e( 'My Account', 'cricketsansar' ); ?></a>
					<?php endif; ?>
				</p>
			</div>

		<?php else : ?>
			<div class="cs-thanks__card">
				<span class="cs-thanks__badge" aria-hidden="true"><?php cs_icon( 'check-18' ); ?></span>
				<h2 class="cs-thanks__title">
					<?php
					$cs_first = $order->get_billing_first_name();
					if ( $cs_first ) {
						/* translators: %s: customer first name. */
						echo esc_html( sprintf( __( 'Thank you, %s!', 'cricketsansar' ), $cs_first ) );
					} else {
						esc_html_e( 'Thank you!', 'cricketsansar' );
					}
					?>
				</h2>
				<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received cs-thanks__text">
					<?php
					echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'woocommerce_thankyou_order_received_text',
						esc_html__( 'Your order has been received. The CS team will call or WhatsApp you to confirm it before it ships.', 'cricketsansar' ),
						$order
					);
					?>
				</p>

				<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details cs-thanks__overview">
					<li class="woocommerce-order-overview__order order">
						<span><?php esc_html_e( 'Order number', 'cricketsansar' ); ?></span>
						<strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>
					<li class="woocommerce-order-overview__date date">
						<span><?php esc_html_e( 'Date', 'cricketsansar' ); ?></span>
						<strong><?php echo wc_format_datetime( $order->get_date_created() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>
					<li class="woocommerce-order-overview__total total">
						<span><?php esc_html_e( 'Total', 'cricketsansar' ); ?></span>
						<strong><?php echo $order->get_formatted_order_total(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>
					<?php if ( $order->get_payment_method_title() ) : ?>
						<li class="woocommerce-order-overview__payment-method method">
							<span><?php esc_html_e( 'Payment', 'cricketsansar' ); ?></span>
							<strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
						</li>
					<?php endif; ?>
				</ul>

				<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
					<p class="woocommerce-order-overview__email email cs-thanks__email">
						<?php
						/* translators: %s: customer email. */
						echo wp_kses_post( sprintf( __( 'A confirmation is on its way to %s.', 'cricketsansar' ), '<strong>' . esc_html( $order->get_billing_email() ) . '</strong>' ) );
						?>
					</p>
				<?php endif; ?>
			</div>

			<div class="cs-thanks__next">
				<h2 class="cs-thanks__h"><?php esc_html_e( 'What happens next', 'cricketsansar' ); ?></h2>
				<ol class="cs-thanks__steps">
					<li>
						<span class="cs-thanks__step-icon" aria-hidden="true"><?php cs_icon( 'contact-phone' ); ?></span>
						<strong><?php esc_html_e( 'We confirm your order', 'cricketsansar' ); ?></strong>
						<span><?php esc_html_e( 'A quick call or WhatsApp to check your size and address.', 'cricketsansar' ); ?></span>
					</li>
					<li>
						<span class="cs-thanks__step-icon" aria-hidden="true"><?php cs_icon( 'bag' ); ?></span>
						<strong><?php esc_html_e( 'Packed and dispatched', 'cricketsansar' ); ?></strong>
						<span><?php esc_html_e( 'Genuine gear, checked and packed by the CS team.', 'cricketsansar' ); ?></span>
					</li>
					<li>
						<span class="cs-thanks__step-icon" aria-hidden="true"><?php cs_icon( 'trust-truck' ); ?></span>
						<strong><?php esc_html_e( 'Delivered to your door', 'cricketsansar' ); ?></strong>
						<span><?php esc_html_e( 'Kathmandu valley in 1–2 days, the rest of Nepal soon after.', 'cricketsansar' ); ?></span>
					</li>
				</ol>
			</div>
		<?php endif; ?>

		<div class="cs-thanks__more">
			<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
			<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
		</div>

		<div class="cs-thanks__actions cs-thanks__actions--end">
			<a class="cs-btn cs-flow-btn" href="<?php echo esc_url( cs_shop_url() ); ?>"><?php esc_html_e( 'Continue Shopping', 'cricketsansar' ); ?><?php cs_icon( 'arrow-right-18' ); ?></a>
			<a class="cs-btn cs-flow-btn cs-flow-btn--ghost" href="<?php echo esc_url( cs_page_url( 'contact', home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Questions? Contact Us', 'cricketsansar' ); ?></a>
		</div>

	<?php else : ?>

		<div class="cs-thanks__card">
			<span class="cs-thanks__badge" aria-hidden="true"><?php cs_icon( 'check-18' ); ?></span>
			<h2 class="cs-thanks__title"><?php esc_html_e( 'Thank you!', 'cricketsansar' ); ?></h2>
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
		</div>

	<?php endif; ?>
</div>
