<?php
/**
 * Cart drawer: slides in from the right when the cart icon is clicked or a
 * product is added. Lines can be changed or removed in place.
 *
 * Adding goes through WooCommerce's own add to cart handler (so variations,
 * add-ons and "Finish the setup" accessories all work), then
 * ?wc-ajax=cs_cart_add returns the new drawer.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the drawer is used on this page. The cart and checkout pages
 * have the full cart already.
 *
 * @return bool
 */
function cs_cart_drawer_enabled() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	return ! ( is_cart() || is_checkout() );
}

/**
 * Lowest order total for free delivery, from the enabled "Free shipping"
 * methods that need a minimum amount. 0 when there is none.
 *
 * @return float
 */
function cs_cart_free_delivery_amount() {
	static $amount = null;
	if ( null !== $amount ) {
		return $amount;
	}
	$amount = 0.0;
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return $amount;
	}
	$zones   = WC_Shipping_Zones::get_zones();
	$zones[] = array( 'shipping_methods' => WC_Shipping_Zones::get_zone( 0 )->get_shipping_methods() );
	foreach ( $zones as $zone ) {
		foreach ( $zone['shipping_methods'] as $method ) {
			if ( 'free_shipping' !== $method->id || 'yes' !== $method->enabled ) {
				continue;
			}
			$needs = $method->get_option( 'requires' );
			$min   = (float) $method->get_option( 'min_amount', 0 );
			if ( $min > 0 && in_array( $needs, array( 'min_amount', 'either' ), true ) && ( ! $amount || $min < $amount ) ) {
				$amount = $min;
			}
		}
	}
	$amount = (float) apply_filters( 'cs_cart_free_delivery_amount', $amount );
	return $amount;
}

/**
 * Drawer contents (everything below the header). Also sent as a
 * WooCommerce cart fragment so it stays fresh with page caching.
 *
 * @return string
 */
function cs_cart_drawer_inner() {
	$cart = WC()->cart;
	$cart->calculate_totals();
	$items = $cart->get_cart();

	ob_start();
	?>
	<div class="cs-cdrawer__inner" data-cs-cdrawer-inner data-count="<?php echo esc_attr( $cart->get_cart_contents_count() ); ?>">
		<?php if ( ! $items ) : ?>
			<div class="cs-cdrawer__empty">
				<span class="cs-cdrawer__empty-icon" aria-hidden="true"><?php cs_icon( 'bag' ); ?></span>
				<p class="cs-cdrawer__empty-title"><?php esc_html_e( 'Your cart is empty', 'cricketsansar' ); ?></p>
				<p class="cs-cdrawer__empty-text"><?php esc_html_e( 'Bats, pads, gloves and kit, delivered across Nepal.', 'cricketsansar' ); ?></p>
				<a class="cs-cdrawer__btn cs-cdrawer__btn--dark" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
					<?php esc_html_e( 'Start shopping', 'cricketsansar' ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			</div>
		<?php else : ?>
			<div class="cs-cdrawer__body">
				<?php
				$cs_free = cs_cart_free_delivery_amount();
				if ( $cs_free > 0 ) :
					$cs_have = (float) $cart->get_displayed_subtotal() - (float) $cart->get_discount_total();
					$cs_left = max( 0, $cs_free - $cs_have );
					$cs_pct  = min( 100, round( $cs_have / $cs_free * 100 ) );
					?>
					<div class="cs-cdrawer__free<?php echo $cs_left ? '' : ' is-done'; ?>">
						<p>
							<?php
							if ( $cs_left ) {
								/* translators: %s: amount still needed for free delivery. */
								echo wp_kses_post( sprintf( __( 'Add %s more for <strong>free delivery</strong>', 'cricketsansar' ), wc_price( $cs_left ) ) );
							} else {
								echo wp_kses_post( __( 'You have unlocked <strong>free delivery</strong>', 'cricketsansar' ) );
							}
							?>
						</p>
						<span class="cs-cdrawer__free-bar"><span style="width: <?php echo esc_attr( $cs_pct ); ?>%"></span></span>
					</div>
				<?php endif; ?>

				<ul class="cs-cdrawer__items">
					<?php
					foreach ( $items as $cs_key => $cs_item ) :
						$cs_product = $cs_item['data'];
						if ( ! $cs_product || ! $cs_product->exists() || $cs_item['quantity'] <= 0 ) {
							continue;
						}
						$cs_link = $cs_product->is_visible() ? $cs_product->get_permalink( $cs_item ) : '';
						$cs_max  = $cs_product->get_max_purchase_quantity();
						$cs_name = $cs_product->get_title();
						?>
						<li class="cs-cdrawer__item" data-key="<?php echo esc_attr( $cs_key ); ?>" data-qty="<?php echo esc_attr( $cs_item['quantity'] ); ?>">
							<a class="cs-cdrawer__img" href="<?php echo esc_url( $cs_link ? $cs_link : '#' ); ?>" tabindex="-1" aria-hidden="true">
								<?php echo wp_kses_post( $cs_product->get_image( 'woocommerce_thumbnail' ) ); ?>
							</a>
							<div class="cs-cdrawer__info">
								<div class="cs-cdrawer__top">
									<p class="cs-cdrawer__name">
										<?php if ( $cs_link ) : ?>
											<a href="<?php echo esc_url( $cs_link ); ?>"><?php echo esc_html( $cs_name ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $cs_name ); ?>
										<?php endif; ?>
									</p>
									<button class="cs-cdrawer__remove" type="button" data-cs-cart-qty="0">
										<?php cs_icon( 'x-14' ); ?>
										<span class="screen-reader-text">
											<?php
											/* translators: %s: product name. */
											echo esc_html( sprintf( __( 'Remove %s', 'cricketsansar' ), $cs_name ) );
											?>
										</span>
									</button>
								</div>
								<?php
								// The name above is the parent's, so list the size too.
								add_filter( 'woocommerce_is_attribute_in_product_name', '__return_false' );
								$cs_meta = wc_get_formatted_cart_item_data( $cs_item, true );
								remove_filter( 'woocommerce_is_attribute_in_product_name', '__return_false' );
								if ( $cs_meta ) :
									?>
									<p class="cs-cdrawer__meta"><?php echo nl2br( esc_html( trim( $cs_meta ) ) ); ?></p>
								<?php endif; ?>
								<div class="cs-cdrawer__row">
									<?php if ( $cs_product->is_sold_individually() ) : ?>
										<span class="cs-cdrawer__single"><?php esc_html_e( 'Qty 1', 'cricketsansar' ); ?></span>
									<?php else : ?>
										<div class="cs-cdrawer__qty">
											<button type="button" data-cs-cart-qty="<?php echo esc_attr( $cs_item['quantity'] - 1 ); ?>" aria-label="<?php esc_attr_e( 'One less', 'cricketsansar' ); ?>">
												<?php cs_icon( 'pdp-minus' ); ?>
											</button>
											<span aria-live="polite"><?php echo esc_html( $cs_item['quantity'] ); ?></span>
											<button type="button" data-cs-cart-qty="<?php echo esc_attr( $cs_item['quantity'] + 1 ); ?>" aria-label="<?php esc_attr_e( 'One more', 'cricketsansar' ); ?>"<?php disabled( $cs_max > 0 && $cs_item['quantity'] >= $cs_max ); ?>>
												<?php cs_icon( 'pdp-plus' ); ?>
											</button>
										</div>
									<?php endif; ?>
									<span class="cs-cdrawer__price"><?php echo wp_kses_post( $cart->get_product_subtotal( $cs_product, $cs_item['quantity'] ) ); ?></span>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				// "Goes well with": cross-sells of the products in the cart.
				$cs_more = array();
				foreach ( $cart->get_cross_sells() as $cs_id ) {
					$cs_extra = wc_get_product( $cs_id );
					if ( $cs_extra && $cs_extra->is_type( 'simple' ) && $cs_extra->is_purchasable() && $cs_extra->is_in_stock() && $cs_extra->is_visible() ) {
						$cs_more[] = $cs_extra;
					}
					if ( count( $cs_more ) >= 3 ) {
						break;
					}
				}
				if ( $cs_more ) :
					?>
					<div class="cs-cdrawer__more">
						<p class="cs-cdrawer__more-title"><?php esc_html_e( 'Goes well with', 'cricketsansar' ); ?></p>
						<ul>
							<?php foreach ( $cs_more as $cs_extra ) : ?>
								<li class="cs-cdrawer__extra">
									<a class="cs-cdrawer__extra-img" href="<?php echo esc_url( $cs_extra->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
										<?php echo wp_kses_post( $cs_extra->get_image( 'woocommerce_gallery_thumbnail' ) ); ?>
									</a>
									<span class="cs-cdrawer__extra-text">
										<a href="<?php echo esc_url( $cs_extra->get_permalink() ); ?>"><?php echo esc_html( $cs_extra->get_name() ); ?></a>
										<span><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $cs_extra ) ) ); ?></span>
									</span>
									<button class="cs-cdrawer__extra-add" type="button" data-cs-cart-add="<?php echo esc_attr( $cs_extra->get_id() ); ?>">
										<?php cs_icon( 'pdp-plus' ); ?>
										<?php esc_html_e( 'Add', 'cricketsansar' ); ?>
									</button>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<div class="cs-cdrawer__foot">
				<dl class="cs-cdrawer__totals">
					<div>
						<dt><?php esc_html_e( 'Subtotal', 'cricketsansar' ); ?></dt>
						<dd><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></dd>
					</div>
					<?php foreach ( $cart->get_fees() as $cs_fee ) : ?>
						<div class="<?php echo $cs_fee->total < 0 ? 'is-saving' : ''; ?>">
							<dt><?php echo esc_html( $cs_fee->name ); ?></dt>
							<dd><?php echo wp_kses_post( wc_price( $cs_fee->total ) ); ?></dd>
						</div>
					<?php endforeach; ?>
					<?php if ( $cart->get_discount_total() > 0 ) : ?>
						<div class="is-saving">
							<dt><?php esc_html_e( 'Discount', 'cricketsansar' ); ?></dt>
							<dd>-<?php echo wp_kses_post( wc_price( $cart->get_discount_total() ) ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>
				<p class="cs-cdrawer__note"><?php esc_html_e( 'Tax included. Delivery worked out at checkout.', 'cricketsansar' ); ?></p>
				<a class="cs-cdrawer__btn cs-cdrawer__btn--red" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">
					<?php esc_html_e( 'Checkout', 'cricketsansar' ); ?>
					<span class="cs-cdrawer__btn-sep" aria-hidden="true">·</span>
					<?php echo wp_kses_post( wc_price( $cart->get_total( 'edit' ) ) ); ?>
				</a>
				<a class="cs-cdrawer__link" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View full cart', 'cricketsansar' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * The drawer shell, printed once in the footer.
 */
function cs_cart_drawer_render() {
	if ( ! cs_cart_drawer_enabled() ) {
		return;
	}
	$count = WC()->cart->get_cart_contents_count();

	// Opened after a page load that added something (no-JS add, kit button).
	$open = WC()->session && WC()->session->get( 'cs_open_cart' );
	if ( $open ) {
		WC()->session->set( 'cs_open_cart', null );
	}
	?>
	<div class="cs-cdrawer" id="cs-cdrawer" data-cs-cdrawer<?php echo $open ? ' data-open-on-load' : ''; ?>>
		<div class="cs-cdrawer__overlay" data-cs-cdrawer-close></div>
		<div class="cs-cdrawer__panel" role="dialog" aria-modal="true" aria-labelledby="cs-cdrawer-title" tabindex="-1">
			<div class="cs-cdrawer__head">
				<p class="cs-cdrawer__title" id="cs-cdrawer-title">
					<?php esc_html_e( 'Your cart', 'cricketsansar' ); ?>
					<span class="cs-cdrawer__count" data-cs-cdrawer-count><?php echo esc_html( $count ); ?></span>
				</p>
				<button class="cs-cdrawer__close" type="button" data-cs-cdrawer-close>
					<?php cs_icon( 'close-18' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Close cart', 'cricketsansar' ); ?></span>
				</button>
			</div>
			<p class="cs-cdrawer__added" data-cs-cdrawer-added hidden>
				<?php cs_icon( 'pdp-check' ); ?>
				<?php esc_html_e( 'Added to your cart', 'cricketsansar' ); ?>
			</p>
			<div class="cs-cdrawer__errors" data-cs-cdrawer-errors role="alert" hidden></div>
			<?php echo cs_cart_drawer_inner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built. ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'cs_cart_drawer_render', 5 );

/**
 * Keep the drawer in WooCommerce's cart fragments.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function cs_cart_drawer_fragment( $fragments ) {
	$fragments['div.cs-cdrawer__inner'] = cs_cart_drawer_inner();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'cs_cart_drawer_fragment' );

/**
 * JSON answer for the drawer script.
 *
 * @param array $extra More fields.
 */
function cs_cart_drawer_send( $extra = array() ) {
	$errors = array();
	foreach ( wc_get_notices( 'error' ) as $notice ) {
		$errors[] = wp_strip_all_tags( is_array( $notice ) ? $notice['notice'] : $notice );
	}
	wc_clear_notices();

	wp_send_json(
		array_merge(
			array(
				'ok'     => ! $errors,
				'errors' => $errors,
				'count'  => WC()->cart->get_cart_contents_count(),
				'html'   => cs_cart_drawer_inner(),
				'nonce'  => wp_create_nonce( 'cs-cart' ),
			),
			$extra
		)
	);
}

/**
 * The add itself was done by WooCommerce's form handler earlier in this
 * request (it reads add-to-cart from the post). Send the result.
 */
function cs_cart_ajax_add() {
	if ( empty( $_POST['add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Same as WooCommerce add to cart.
		wc_add_notice( __( 'Please choose a product.', 'cricketsansar' ), 'error' );
	}
	cs_cart_drawer_send();
}
add_action( 'wc_ajax_cs_cart_add', 'cs_cart_ajax_add' );

/**
 * Change a line's quantity (0 removes it).
 */
function cs_cart_ajax_qty() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'cs-cart' ) ) {
		wc_add_notice( __( 'Your session expired. Please refresh the page.', 'cricketsansar' ), 'error' );
		cs_cart_drawer_send();
	}

	$key  = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty  = isset( $_POST['qty'] ) ? max( 0, absint( $_POST['qty'] ) ) : 0;
	$item = WC()->cart->get_cart_item( $key );

	if ( $item ) {
		if ( 0 === $qty ) {
			WC()->cart->remove_cart_item( $key );
		} else {
			$max = $item['data']->get_max_purchase_quantity();
			if ( $max > 0 && $qty > $max ) {
				$qty = $max;
				/* translators: %d: quantity available. */
				wc_add_notice( sprintf( __( 'Only %d available.', 'cricketsansar' ), $max ), 'error' );
			}
			WC()->cart->set_quantity( $key, $qty, true );
		}
	}
	cs_cart_drawer_send();
}
add_action( 'wc_ajax_cs_cart_qty', 'cs_cart_ajax_qty' );

/**
 * Current drawer (used when another script changed the cart).
 */
function cs_cart_ajax_get() {
	cs_cart_drawer_send();
}
add_action( 'wc_ajax_cs_cart_get', 'cs_cart_ajax_get' );

/**
 * Never redirect to the cart page from the drawer's add request.
 *
 * @param mixed $value Option value.
 * @return mixed
 */
function cs_cart_no_redirect( $value ) {
	return isset( $_GET['wc-ajax'] ) && 'cs_cart_add' === $_GET['wc-ajax'] ? 'no' : $value; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}
add_filter( 'option_woocommerce_cart_redirect_after_add', 'cs_cart_no_redirect' );

/**
 * After a normal (page load) add, open the drawer on the next page instead
 * of showing the "added to your cart" message. Not for Buy It Now.
 */
function cs_cart_open_after_add() {
	if ( wp_doing_ajax() || ! empty( $_REQUEST['cs_buy_now'] ) || ! WC()->session ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	WC()->session->set( 'cs_open_cart', 1 );
}
add_action( 'woocommerce_add_to_cart', 'cs_cart_open_after_add', 30 );

/**
 * The drawer says it was added; drop WooCommerce's message.
 *
 * @param string $message Message.
 * @return string
 */
function cs_cart_quiet_message( $message ) {
	if ( WC()->session && WC()->session->get( 'cs_open_cart' ) && empty( $_REQUEST['cs_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '';
	}
	return $message;
}
add_filter( 'wc_add_to_cart_message_html', 'cs_cart_quiet_message', 20 );

/**
 * Skip empty success notices left by the filter above.
 */
function cs_cart_drop_empty_notices() {
	if ( ! WC()->session ) {
		return;
	}
	$notices = WC()->session->get( 'wc_notices', array() );
	if ( empty( $notices['success'] ) ) {
		return;
	}
	$notices['success'] = array_values(
		array_filter(
			$notices['success'],
			function ( $notice ) {
				return '' !== trim( wp_strip_all_tags( is_array( $notice ) ? $notice['notice'] : $notice ) );
			}
		)
	);
	if ( ! $notices['success'] ) {
		unset( $notices['success'] );
	}
	WC()->session->set( 'wc_notices', $notices );
}
add_action( 'template_redirect', 'cs_cart_drop_empty_notices', 5 );

/**
 * Settings for the drawer script.
 */
function cs_cart_drawer_script_data() {
	if ( ! cs_cart_drawer_enabled() ) {
		return;
	}
	wp_localize_script(
		'cs-main',
		'csCart',
		array(
			'add'   => WC_AJAX::get_endpoint( 'cs_cart_add' ),
			'qty'   => WC_AJAX::get_endpoint( 'cs_cart_qty' ),
			'get'   => WC_AJAX::get_endpoint( 'cs_cart_get' ),
			'nonce' => wp_create_nonce( 'cs-cart' ),
			'error' => __( 'Something went wrong. Please try again.', 'cricketsansar' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cs_cart_drawer_script_data', 20 );
