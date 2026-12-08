<?php
/**
 * Cart page: item cards on the left, coupon and order summary on the right,
 * "Goes well with" below.
 *
 * Keeps the classes WooCommerce's cart script relies on (form, contents,
 * .product-remove links, quantity inputs, update_cart and #coupon_code), so
 * quantity changes, removing items and coupons update in place. The form is
 * display: contents in checkout.css so its parts can sit in the page grid.
 *
 * Based on woocommerce/templates/cart/cart.php.
 *
 * @package cricketsansar
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

$cs_count = WC()->cart->get_cart_contents_count();
?>
<div class="cs-cartpage">
	<form class="woocommerce-cart-form cs-cart__form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<div class="cs-cart__main">
			<div class="cs-cart__head">
				<h2 class="cs-cart__title">
					<?php esc_html_e( 'Items', 'cricketsansar' ); ?>
					<span>
						<?php
						/* translators: %s: number of items. */
						echo esc_html( sprintf( _n( '%s item', '%s items', $cs_count, 'cricketsansar' ), number_format_i18n( $cs_count ) ) );
						?>
					</span>
				</h2>
				<a class="cs-cart__continue" href="<?php echo esc_url( cs_shop_url() ); ?>">
					<?php cs_icon( 'arrow-left-16' ); ?>
					<?php esc_html_e( 'Continue shopping', 'cricketsansar' ); ?>
				</a>
			</div>

			<div class="shop_table cart woocommerce-cart-form__contents cs-cart__list">
				<?php do_action( 'woocommerce_before_cart_contents' ); ?>

				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
					$visible    = apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key );

					if ( ! ( $_product instanceof WC_Product && $_product->exists() && $cart_item['quantity'] > 0 && $visible ) ) {
						continue;
					}

					$cart_item_name    = WC()->cart->get_item_product_name( $cart_item, $_product );
					$product_name      = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
					$cs_single         = $_product->is_sold_individually();
					?>
					<div class="cs-citem woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
						<div class="cs-citem__img product-thumbnail">
							<?php
							if ( $product_permalink ) {
								printf( '<a href="%s" tabindex="-1" aria-hidden="true">%s</a>', esc_url( $product_permalink ), $thumbnail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered product image HTML.
							} else {
								echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered product image HTML.
							}
							?>
						</div>

						<div class="cs-citem__info">
							<div class="cs-citem__top">
								<div class="cs-citem__name product-name">
									<?php
									if ( $product_permalink ) {
										echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $cart_item_name ), $cart_item, $cart_item_key ) );
									} else {
										echo wp_kses_post( $product_name );
									}

									do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

									echo wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

									if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
										echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id, $cart_item, $cart_item_key ) );
									}
									?>
								</div>

								<div class="cs-citem__remove product-remove">
									<?php
									echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										'woocommerce_cart_item_remove_link',
										sprintf(
											'<a role="button" href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s<span>%s</span></a>',
											esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
											/* translators: %s: product name. */
											esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
											esc_attr( $product_id ),
											esc_attr( $_product->get_sku() ),
											cs_get_icon( 'x-14' ),
											esc_html__( 'Remove', 'cricketsansar' )
										),
										$cart_item_key
									);
									?>
								</div>
							</div>

							<div class="cs-citem__row">
								<p class="cs-citem__unit product-price">
									<?php
									echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
									<span><?php esc_html_e( 'each', 'cricketsansar' ); ?></span>
								</p>

								<div class="cs-citem__qty product-quantity">
									<?php
									$product_quantity = woocommerce_quantity_input(
										array(
											'input_name'   => "cart[{$cart_item_key}][qty]",
											'input_value'  => $cart_item['quantity'],
											'max_value'    => $cs_single ? 1 : $_product->get_max_purchase_quantity(),
											'min_value'    => $cs_single ? 1 : 0,
											'product_name' => $product_name,
										),
										$_product,
										false
									);
									$product_quantity = apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item );

									if ( $cs_single ) {
										echo '<span class="cs-citem__single">' . esc_html__( 'Qty 1', 'cricketsansar' ) . '</span>';
										echo '<div class="cs-qty-hidden">' . $product_quantity . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									} else {
										?>
										<div class="cs-qty" data-cs-qty>
											<button type="button" data-cs-qty-step="-1" aria-label="<?php esc_attr_e( 'One less', 'cricketsansar' ); ?>"><?php cs_icon( 'pdp-minus' ); ?></button>
											<?php echo $product_quantity; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<button type="button" data-cs-qty-step="1" aria-label="<?php esc_attr_e( 'One more', 'cricketsansar' ); ?>"><?php cs_icon( 'pdp-plus' ); ?></button>
										</div>
										<?php
									}
									?>
								</div>

								<p class="cs-citem__total product-subtotal">
									<?php
									echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								</p>
							</div>
						</div>
					</div>
					<?php
				}
				?>

				<?php do_action( 'woocommerce_cart_contents' ); ?>
			</div>

			<div class="cs-cart__actions actions">
				<?php // Quantities update by themselves (checkout.js); the button stays for when scripts are off. ?>
				<button type="submit" class="cs-btn cs-cart__update" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'woocommerce' ); ?></button>
				<?php do_action( 'woocommerce_cart_actions' ); ?>
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
			</div>

			<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		</div>

		<?php if ( wc_coupons_enabled() ) : ?>
			<div class="cs-cart__coupon coupon">
				<label for="coupon_code" class="cs-cart__coupon-label"><?php cs_icon( 'tag' ); ?><?php esc_html_e( 'Have a coupon?', 'cricketsansar' ); ?></label>
				<div class="cs-cart__coupon-row">
					<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Enter code', 'cricketsansar' ); ?>" autocomplete="off" />
					<button type="submit" class="cs-btn cs-cart__apply" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'Apply', 'cricketsansar' ); ?></button>
				</div>
				<?php do_action( 'woocommerce_cart_coupon' ); ?>
			</div>
		<?php endif; ?>

		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>

	<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

	<div class="cart-collaterals cs-cart__side">
		<?php woocommerce_cart_totals(); ?>
		<?php do_action( 'woocommerce_cart_collaterals' ); ?>
	</div>
</div>

<?php woocommerce_cross_sell_display( 4, 4 ); ?>

<?php do_action( 'woocommerce_after_cart' ); ?>
