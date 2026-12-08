<?php
/**
 * My account dashboard: greeting, quick links to orders, addresses and
 * account details, and a way to reach the team.
 *
 * Based on woocommerce/templates/myaccount/dashboard.php.
 *
 * @package cricketsansar
 * @version 4.4.0
 *
 * @var WP_User $current_user
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_orders = function_exists( 'wc_get_customer_order_count' ) ? wc_get_customer_order_count( $current_user->ID ) : 0;
$cs_first  = $current_user->first_name ? $current_user->first_name : $current_user->display_name;

$cs_tiles = array(
	array(
		'icon'  => 'bag',
		'title' => __( 'Orders', 'cricketsansar' ),
		/* translators: %s: number of orders. */
		'text'  => $cs_orders ? sprintf( _n( '%s order so far', '%s orders so far', $cs_orders, 'cricketsansar' ), number_format_i18n( $cs_orders ) ) : __( 'Track and view your orders', 'cricketsansar' ),
		'url'   => wc_get_endpoint_url( 'orders' ),
	),
	array(
		'icon'  => 'contact-pin',
		'title' => wc_shipping_enabled() ? __( 'Addresses', 'cricketsansar' ) : __( 'Address', 'cricketsansar' ),
		'text'  => __( 'Where we deliver your gear', 'cricketsansar' ),
		'url'   => wc_get_endpoint_url( 'edit-address' ),
	),
	array(
		'icon'  => 'user-20',
		'title' => __( 'Account details', 'cricketsansar' ),
		'text'  => __( 'Name, email and password', 'cricketsansar' ),
		'url'   => wc_get_endpoint_url( 'edit-account' ),
	),
);
?>
<div class="cs-dash">
	<div class="cs-dash__hello">
		<h2 class="cs-dash__title">
			<?php
			/* translators: %s: customer first name. */
			echo esc_html( sprintf( __( 'Hello, %s!', 'cricketsansar' ), $cs_first ) );
			?>
		</h2>
		<p class="cs-dash__text">
			<?php
			printf(
				/* translators: 1: user display name, 2: logout URL. */
				wp_kses( __( 'Follow your orders, keep your delivery address up to date and manage your details. Not %1$s? <a href="%2$s">Log out</a>', 'cricketsansar' ), array( 'a' => array( 'href' => array() ) ) ),
				esc_html( $current_user->display_name ),
				esc_url( wc_logout_url() )
			);
			?>
		</p>
	</div>

	<ul class="cs-dash__tiles">
		<?php foreach ( $cs_tiles as $cs_tile ) : ?>
			<li>
				<a class="cs-dash__tile" href="<?php echo esc_url( $cs_tile['url'] ); ?>">
					<span class="cs-dash__icon" aria-hidden="true"><?php cs_icon( $cs_tile['icon'] ); ?></span>
					<span class="cs-dash__tile-text">
						<strong><?php echo esc_html( $cs_tile['title'] ); ?></strong>
						<span><?php echo esc_html( $cs_tile['text'] ); ?></span>
					</span>
					<?php cs_icon( 'arrow-right-18', 'cs-dash__arrow' ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="cs-dash__help">
		<p>
			<strong><?php esc_html_e( 'Need help with an order?', 'cricketsansar' ); ?></strong>
			<?php esc_html_e( 'The CS team usually replies within the hour.', 'cricketsansar' ); ?>
		</p>
		<a class="cs-btn cs-flow-btn cs-flow-btn--ghost" href="<?php echo esc_url( cs_page_url( 'contact', home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Contact Us', 'cricketsansar' ); ?></a>
	</div>
</div>
<?php
	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );
