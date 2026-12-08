<?php
/**
 * My account > Orders: one card per order with its number, date, status,
 * item photos, total and actions (view, pay, cancel). Extra columns added by
 * plugins through wc_get_account_orders_columns() show in the card's footer.
 *
 * Based on woocommerce/templates/myaccount/orders.php.
 *
 * @package cricketsansar
 * @version 9.5.0
 *
 * @var bool     $has_orders
 * @var stdClass $customer_orders
 * @var int      $current_page
 */

defined( 'ABSPATH' ) || exit;

$cs_standard = array( 'order-number', 'order-date', 'order-status', 'order-total', 'order-actions' );

do_action( 'woocommerce_before_account_orders', $has_orders ); ?>

<?php if ( $has_orders ) : ?>

	<ul class="woocommerce-orders-table woocommerce-MyAccount-orders my_account_orders account-orders-table cs-orders">
		<?php
		foreach ( $customer_orders->orders as $customer_order ) {
			$order = $customer_order instanceof WC_Order ? $customer_order : wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			if ( ! $order ) {
				continue;
			}

			$item_count = $order->get_item_count() - $order->get_item_count_refunded();
			$items      = $order->get_items();
			$status     = $order->get_status();
			$actions    = wc_get_account_orders_actions( $order );
			$view_url   = $order->get_view_order_url();
			?>
			<li class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php echo esc_attr( $status ); ?> order cs-ocard">
				<div class="cs-ocard__head">
					<div class="cs-ocard__id">
						<?php if ( has_action( 'woocommerce_my_account_my_orders_column_order-number' ) ) : ?>
							<?php do_action( 'woocommerce_my_account_my_orders_column_order-number', $order ); ?>
						<?php else : ?>
							<a class="cs-ocard__number" href="<?php echo esc_url( $view_url ); ?>" aria-label="<?php /* translators: %s: order number. */ echo esc_attr( sprintf( __( 'View order number %s', 'woocommerce' ), $order->get_order_number() ) ); ?>">
								<?php
								/* translators: %s: order number. */
								echo esc_html( sprintf( __( 'Order #%s', 'cricketsansar' ), $order->get_order_number() ) );
								?>
							</a>
						<?php endif; ?>
						<span class="cs-ocard__date">
							<?php if ( has_action( 'woocommerce_my_account_my_orders_column_order-date' ) ) : ?>
								<?php do_action( 'woocommerce_my_account_my_orders_column_order-date', $order ); ?>
							<?php elseif ( $order->get_date_created() ) : ?>
								<?php esc_html_e( 'Placed', 'cricketsansar' ); ?>
								<time datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></time>
							<?php endif; ?>
						</span>
					</div>

					<span class="cs-status cs-status--<?php echo esc_attr( cs_account_status_tone( $status ) ); ?>">
						<?php
						if ( has_action( 'woocommerce_my_account_my_orders_column_order-status' ) ) {
							do_action( 'woocommerce_my_account_my_orders_column_order-status', $order );
						} else {
							echo esc_html( wc_get_order_status_name( $status ) );
						}
						?>
					</span>
				</div>

				<div class="cs-ocard__body">
					<a class="cs-ocard__thumbs" href="<?php echo esc_url( $view_url ); ?>" tabindex="-1" aria-hidden="true">
						<?php
						$cs_shown = 0;
						foreach ( $items as $item ) {
							if ( $cs_shown >= 4 ) {
								break;
							}
							$cs_product = $item->get_product();
							echo '<span class="cs-ocard__thumb">' . ( $cs_product ? wp_kses_post( $cs_product->get_image( 'woocommerce_gallery_thumbnail' ) ) : '' ) . '</span>';
							++$cs_shown;
						}
						if ( count( $items ) > 4 ) {
							echo '<span class="cs-ocard__thumb cs-ocard__thumb--more">+' . esc_html( count( $items ) - 4 ) . '</span>';
						}
						?>
					</a>

					<p class="cs-ocard__items">
						<?php
						$cs_names = array();
						foreach ( $items as $item ) {
							$cs_names[] = $item->get_name();
						}
						echo esc_html( wp_trim_words( implode( ', ', $cs_names ), 14 ) );
						?>
					</p>

					<div class="cs-ocard__total">
						<?php if ( has_action( 'woocommerce_my_account_my_orders_column_order-total' ) ) : ?>
							<?php do_action( 'woocommerce_my_account_my_orders_column_order-total', $order ); ?>
						<?php else : ?>
							<strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
							<span>
								<?php
								/* translators: %s: number of items. */
								echo esc_html( sprintf( _n( '%s item', '%s items', $item_count, 'cricketsansar' ), number_format_i18n( $item_count ) ) );
								?>
							</span>
						<?php endif; ?>
					</div>
				</div>

				<div class="cs-ocard__foot">
					<?php
					// Columns added by plugins.
					foreach ( wc_get_account_orders_columns() as $column_id => $column_name ) {
						if ( in_array( $column_id, $cs_standard, true ) || ! has_action( 'woocommerce_my_account_my_orders_column_' . $column_id ) ) {
							continue;
						}
						echo '<div class="cs-ocard__extra"><span>' . esc_html( $column_name ) . '</span> ';
						do_action( 'woocommerce_my_account_my_orders_column_' . $column_id, $order );
						echo '</div>';
					}
					?>
					<div class="cs-ocard__actions">
						<?php
						if ( has_action( 'woocommerce_my_account_my_orders_column_order-actions' ) ) {
							do_action( 'woocommerce_my_account_my_orders_column_order-actions', $order );
						} else {
							foreach ( $actions as $key => $action ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
								if ( empty( $action['aria-label'] ) ) {
									/* translators: %1$s Action name, %2$s Order number. */
									$action_aria_label = sprintf( __( '%1$s order number %2$s', 'woocommerce' ), $action['name'], $order->get_order_number() );
								} else {
									$action_aria_label = $action['aria-label'];
								}
								$cs_style = 'pay' === $key ? '' : ' cs-flow-btn--ghost';
								echo '<a href="' . esc_url( $action['url'] ) . '" class="woocommerce-button button cs-btn cs-flow-btn cs-ocard__btn' . esc_attr( $cs_style ) . ' ' . sanitize_html_class( $key ) . '" aria-label="' . esc_attr( $action_aria_label ) . '">' . esc_html( $action['name'] ) . '</a>';
								unset( $action_aria_label );
							}
						}
						?>
					</div>
				</div>
			</li>
			<?php
		}
		?>
	</ul>

	<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>

	<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
		<div class="woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination cs-orders__pages">
			<?php if ( 1 !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--previous woocommerce-Button woocommerce-Button--previous button cs-btn cs-flow-btn cs-flow-btn--ghost" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php cs_icon( 'arrow-left-16' ); ?><?php esc_html_e( 'Previous', 'woocommerce' ); ?></a>
			<?php endif; ?>

			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--next woocommerce-Button woocommerce-Button--next button cs-btn cs-flow-btn cs-flow-btn--ghost" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><?php esc_html_e( 'Next', 'woocommerce' ); ?><?php cs_icon( 'arrow-right-16' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

<?php else : ?>

	<div class="cs-account-empty">
		<span class="cs-account-empty__icon" aria-hidden="true"><?php cs_icon( 'bag' ); ?></span>
		<h2 class="cs-account-empty__title"><?php esc_html_e( 'No orders yet', 'cricketsansar' ); ?></h2>
		<p class="cs-account-empty__text"><?php esc_html_e( 'When you place an order, it shows up here so you can follow it from packing to your door.', 'cricketsansar' ); ?></p>
		<a class="cs-btn cs-flow-btn wc-forward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			<?php esc_html_e( 'Start Shopping', 'cricketsansar' ); ?>
			<?php cs_icon( 'arrow-right-18' ); ?>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
