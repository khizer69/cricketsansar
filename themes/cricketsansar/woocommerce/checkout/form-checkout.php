<?php
/**
 * Checkout: numbered cards for the customer details on the left, the order
 * summary with payment and "Place Order" on the right.
 *
 * Keeps WooCommerce's ids and classes (#customer_details, #order_review,
 * .woocommerce-checkout) so its checkout script and payment plugins work.
 *
 * Based on woocommerce/templates/checkout/form-checkout.php.
 *
 * @package cricketsansar
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="cs-checkout__pre">
	<?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>
</div>
<?php
// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo '<p class="cs-checkout__login">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ) . '</p>';
	return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout cs-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

	<div class="cs-checkout__main">
		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<div class="col2-set cs-checkout__details" id="customer_details">
				<section class="col-1 cs-co-card">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
				</section>

				<section class="col-2 cs-co-card cs-co-card--more">
					<h3 class="cs-co-card__title">
						<span class="cs-co-card__num" aria-hidden="true">2</span>
						<?php
						// The "deliver to a different address" option only shows when an address is needed.
						if ( WC()->cart && WC()->cart->needs_shipping_address() ) {
							esc_html_e( 'Delivery address & notes', 'cricketsansar' );
						} else {
							esc_html_e( 'Order notes', 'cricketsansar' );
						}
						?>
					</h3>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</section>
			</div>

			<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

		<?php endif; ?>
	</div>

	<aside class="cs-checkout__side">
		<div class="cs-sum cs-co-sum">
			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

			<h3 id="order_review_heading" class="cs-sum__title"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>

			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>

			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
		</div>

		<div class="cs-co-help">
			<p class="cs-sum__secure"><?php cs_icon( 'trust-shield' ); ?><?php esc_html_e( 'Secure checkout · 100% genuine gear', 'cricketsansar' ); ?></p>
			<?php cs_payment_logos( 'cs-sum__pay' ); ?>
			<p class="cs-co-help__text">
				<?php esc_html_e( 'Need help with your order?', 'cricketsansar' ); ?>
				<a href="<?php echo esc_url( cs_page_url( 'contact', home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Talk to the CS team', 'cricketsansar' ); ?></a>
			</p>
		</div>
	</aside>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
