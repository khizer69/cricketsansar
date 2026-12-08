<?php
/**
 * Cart, checkout and order received pages.
 *
 * The pages are rendered with the classic WooCommerce templates (overridden in
 * woocommerce/cart, woocommerce/checkout), inside the theme's own page shell
 * with a step header. This works whatever the Cart and Checkout pages contain,
 * so blocks left in those pages do not change the design.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which step of the cart flow is shown: cart, checkout, pay or received. Empty
 * when the page is not part of it.
 *
 * @return string
 */
function cs_flow_step() {
	if ( ! function_exists( 'is_cart' ) ) {
		return '';
	}
	if ( is_cart() ) {
		return 'cart';
	}
	if ( is_checkout() ) {
		if ( is_wc_endpoint_url( 'order-received' ) ) {
			return 'received';
		}
		if ( is_wc_endpoint_url( 'order-pay' ) ) {
			return 'pay';
		}
		return 'checkout';
	}
	return '';
}

/**
 * Use the theme's page shell for the cart and checkout pages.
 *
 * @param string $template Template path.
 * @return string
 */
function cs_flow_template( $template ) {
	if ( cs_flow_step() ) {
		$shell = locate_template( 'woocommerce/flow-page.php' );
		if ( $shell ) {
			return $shell;
		}
	}
	return $template;
}
add_filter( 'template_include', 'cs_flow_template', 20 );

/**
 * Styles and scripts for the cart flow. WooCommerce's general stylesheet is
 * dropped there: the theme styles every part of these pages.
 */
function cs_flow_assets() {
	if ( ! cs_flow_step() ) {
		return;
	}
	wp_dequeue_style( 'woocommerce-general' );
	wp_dequeue_style( 'woocommerce-layout' );
	wp_dequeue_style( 'woocommerce-smallscreen' );

	// Product cards for "Goes well with" on the cart.
	wp_enqueue_style( 'cs-common', get_theme_file_uri( 'assets/css/common.css' ), array( 'cs-style' ), CS_VERSION );
	wp_enqueue_style( 'cs-checkout', get_theme_file_uri( 'assets/css/checkout.css' ), array( 'cs-common' ), CS_VERSION );
	wp_enqueue_script( 'cs-checkout', get_theme_file_uri( 'assets/js/checkout.js' ), array( 'jquery' ), CS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'cs_flow_assets', 30 );

/**
 * Heading for the current step.
 *
 * @return array{0: string, 1: string} Text and highlighted word.
 */
function cs_flow_title() {
	switch ( cs_flow_step() ) {
		case 'checkout':
			return array( __( 'Secure', 'cricketsansar' ), __( 'checkout', 'cricketsansar' ) );
		case 'pay':
			return array( __( 'Pay for', 'cricketsansar' ), __( 'your order', 'cricketsansar' ) );
		case 'received':
			return array( __( 'Order', 'cricketsansar' ), __( 'received', 'cricketsansar' ) );
		default:
			return array( __( 'Your', 'cricketsansar' ), __( 'cart', 'cricketsansar' ) );
	}
}

/**
 * Step indicator: Cart, Checkout, Confirmation.
 */
function cs_flow_steps() {
	$step    = cs_flow_step();
	$current = 'cart' === $step ? 1 : ( 'received' === $step ? 3 : 2 );
	$steps   = array(
		1 => array( __( 'Cart', 'cricketsansar' ), wc_get_cart_url() ),
		2 => array( __( 'Checkout', 'cricketsansar' ), wc_get_checkout_url() ),
		3 => array( __( 'Confirmation', 'cricketsansar' ), '' ),
	);
	?>
	<ol class="cs-steps" aria-label="<?php esc_attr_e( 'Checkout steps', 'cricketsansar' ); ?>">
		<?php foreach ( $steps as $cs_n => $cs_step ) : ?>
			<?php
			$cs_state = $cs_n < $current ? 'is-done' : ( $cs_n === $current ? 'is-current' : '' );
			// Earlier steps link back, except once the order is placed.
			$cs_link = $cs_n < $current && 3 !== $current ? $cs_step[1] : '';
			?>
			<li class="cs-steps__item <?php echo esc_attr( $cs_state ); ?>"<?php echo $cs_n === $current ? ' aria-current="step"' : ''; ?>>
				<?php if ( $cs_link ) : ?>
					<a href="<?php echo esc_url( $cs_link ); ?>">
				<?php endif; ?>
				<span class="cs-steps__num" aria-hidden="true">
					<?php
					if ( $cs_n < $current ) {
						cs_icon( 'tick-12' );
					} else {
						echo esc_html( $cs_n );
					}
					?>
				</span>
				<span class="cs-steps__label"><?php echo esc_html( $cs_step[0] ); ?></span>
				<?php if ( $cs_link ) : ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php
}

/**
 * Payment logos, as in the footer.
 *
 * @param string $class List class.
 */
function cs_payment_logos( $class = '' ) {
	?>
	<ul class="<?php echo esc_attr( trim( 'cs-pay-list ' . $class ) ); ?>">
		<li class="cs-pay cs-pay--esewa"><img src="<?php echo esc_url( cs_img( 'pay-esewa.png' ) ); ?>" alt="<?php esc_attr_e( 'eSewa', 'cricketsansar' ); ?>" loading="lazy" decoding="async"></li>
		<li class="cs-pay cs-pay--khalti"><img src="<?php echo esc_url( cs_img( 'pay-khalti.png' ) ); ?>" alt="<?php esc_attr_e( 'Khalti', 'cricketsansar' ); ?>" loading="lazy" decoding="async"></li>
		<li class="cs-pay cs-pay--visa"><?php cs_icon( 'visa' ); ?><span class="screen-reader-text"><?php esc_html_e( 'VISA', 'cricketsansar' ); ?></span></li>
		<li class="cs-pay cs-pay--mastercard"><span class="cs-pay__clip"><?php cs_icon( 'mastercard' ); ?></span><span class="screen-reader-text"><?php esc_html_e( 'Mastercard', 'cricketsansar' ); ?></span></li>
		<li class="cs-pay cs-pay--cod"><?php cs_icon( 'cash' ); ?><?php esc_html_e( 'Cash on Delivery', 'cricketsansar' ); ?></li>
	</ul>
	<?php
}

/**
 * Cart: the totals and "Goes well with" are placed by woocommerce/cart/cart.php,
 * and the empty cart message by woocommerce/cart/cart-empty.php.
 */
function cs_flow_unhook_defaults() {
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cart_totals', 10 );
	remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
}
add_action( 'wp', 'cs_flow_unhook_defaults' );

/**
 * Free delivery progress, when a "Free shipping" method has a minimum amount.
 */
function cs_flow_free_delivery() {
	$free = function_exists( 'cs_cart_free_delivery_amount' ) ? cs_cart_free_delivery_amount() : 0;
	if ( $free <= 0 || ! WC()->cart ) {
		return;
	}
	$cart = WC()->cart;
	$have = (float) $cart->get_displayed_subtotal() - (float) $cart->get_discount_total();
	$left = max( 0, $free - $have );
	$pct  = min( 100, round( $have / $free * 100 ) );
	?>
	<div class="cs-free<?php echo $left ? '' : ' is-done'; ?>">
		<p>
			<?php
			if ( $left ) {
				/* translators: %s: amount still needed for free delivery. */
				echo wp_kses_post( sprintf( __( 'Add %s more for <strong>free delivery</strong>', 'cricketsansar' ), wc_price( $left ) ) );
			} else {
				echo wp_kses_post( __( 'You have unlocked <strong>free delivery</strong>', 'cricketsansar' ) );
			}
			?>
		</p>
		<span class="cs-free__bar"><span style="width: <?php echo esc_attr( $pct ); ?>%"></span></span>
	</div>
	<?php
}

/**
 * Checkout: "Payment" heading above the payment methods. It sits outside
 * #payment, so it stays when WooCommerce refreshes the payment block.
 */
function cs_flow_payment_heading() {
	if ( is_checkout() ) {
		echo '<h3 class="cs-co-pay__title">' . esc_html__( 'Payment', 'cricketsansar' ) . '</h3>';
	}
}
add_action( 'woocommerce_review_order_before_payment', 'cs_flow_payment_heading' );

/**
 * "Place Order" in title case, like the theme's other buttons.
 *
 * @param string $text Button text.
 * @return string
 */
function cs_flow_order_button_text( $text ) {
	return __( 'Place Order', 'woocommerce' ) === $text || __( 'Place order', 'woocommerce' ) === $text ? __( 'Place Order', 'cricketsansar' ) : $text;
}
add_filter( 'woocommerce_order_button_text', 'cs_flow_order_button_text' );

/**
 * Show the checkout fields with the theme's placeholders where WooCommerce has none.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function cs_flow_field_placeholders( $fields ) {
	$placeholders = array(
		'billing_phone' => __( '98XX XXX XXX', 'cricketsansar' ),
		'billing_email' => __( 'you@example.com', 'cricketsansar' ),
	);
	foreach ( $placeholders as $key => $text ) {
		if ( isset( $fields['billing'][ $key ] ) && empty( $fields['billing'][ $key ]['placeholder'] ) ) {
			$fields['billing'][ $key ]['placeholder'] = $text;
		}
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'cs_flow_field_placeholders' );
