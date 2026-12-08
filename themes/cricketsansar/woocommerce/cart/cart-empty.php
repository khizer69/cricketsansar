<?php
/**
 * Empty cart. The wc-empty-cart-message class lets WooCommerce's cart script
 * swap this in when the last item is removed.
 *
 * Based on woocommerce/templates/cart/cart-empty.php.
 *
 * @package cricketsansar
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );
?>
<div class="cs-cart-empty wc-empty-cart-message">
	<span class="cs-cart-empty__icon" aria-hidden="true"><?php cs_icon( 'bag' ); ?></span>
	<h2 class="cs-cart-empty__title"><?php esc_html_e( 'Your cart is empty', 'cricketsansar' ); ?></h2>
	<p class="cs-cart-empty__text"><?php esc_html_e( 'Bats, pads, gloves and official CS teamwear, delivered across Nepal.', 'cricketsansar' ); ?></p>
	<div class="cs-cart-empty__actions">
		<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
			<a class="cs-btn cs-flow-btn wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
				<?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Start Shopping', 'cricketsansar' ) ) ); ?>
				<?php cs_icon( 'arrow-right-18' ); ?>
			</a>
		<?php endif; ?>
		<a class="cs-btn cs-flow-btn cs-flow-btn--ghost" href="<?php echo esc_url( cs_page_url( 'all-collections', home_url( '/' ) ) ); ?>">
			<?php esc_html_e( 'Browse Collections', 'cricketsansar' ); ?>
		</a>
	</div>
</div>
