<?php
/**
 * Cart: "Proceed to Checkout" button.
 *
 * Based on woocommerce/templates/cart/proceed-to-checkout-button.php.
 *
 * @package cricketsansar
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button cs-btn cs-flow-btn cs-flow-btn--block wc-forward">
	<?php esc_html_e( 'Proceed to Checkout', 'cricketsansar' ); ?>
	<?php cs_icon( 'arrow-right-18' ); ?>
</a>
