<?php
/**
 * My account: page shell, menu icons and order status colours.
 *
 * The account pages use the classic WooCommerce templates (overridden in
 * woocommerce/myaccount) inside the theme's head band, and reuse the cart and
 * checkout styles (checkout.css) for notices, forms and order details.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current request is an account page.
 *
 * @return bool
 */
function cs_is_account() {
	return function_exists( 'is_account_page' ) && is_account_page();
}

/**
 * Use the theme's shell for the account pages.
 *
 * @param string $template Template path.
 * @return string
 */
function cs_account_template( $template ) {
	if ( cs_is_account() ) {
		$shell = locate_template( 'woocommerce/account-page.php' );
		if ( $shell ) {
			return $shell;
		}
	}
	return $template;
}
add_filter( 'template_include', 'cs_account_template', 20 );

/**
 * Styles for the account pages. WooCommerce's general stylesheet is dropped
 * there, as on the cart and checkout.
 */
function cs_account_assets() {
	if ( ! cs_is_account() ) {
		return;
	}
	wp_dequeue_style( 'woocommerce-general' );
	wp_dequeue_style( 'woocommerce-layout' );
	wp_dequeue_style( 'woocommerce-smallscreen' );

	wp_enqueue_style( 'cs-common', get_theme_file_uri( 'assets/css/common.css' ), array( 'cs-style' ), CS_VERSION );
	wp_enqueue_style( 'cs-checkout', get_theme_file_uri( 'assets/css/checkout.css' ), array( 'cs-common' ), CS_VERSION );
	wp_enqueue_style( 'cs-account', get_theme_file_uri( 'assets/css/account.css' ), array( 'cs-checkout' ), CS_VERSION );
}
add_action( 'wp_enqueue_scripts', 'cs_account_assets', 30 );

/**
 * The account endpoint being shown: orders, view-order, edit-address and so
 * on, or "dashboard". "login" when signed out.
 *
 * @return string
 */
function cs_account_endpoint() {
	if ( ! is_user_logged_in() ) {
		return is_wc_endpoint_url( 'lost-password' ) ? 'lost-password' : 'login';
	}
	$current = WC()->query->get_current_endpoint();
	return $current ? $current : 'dashboard';
}

/**
 * Heading for the account page.
 *
 * @return array{0: string, 1: string, 2: string} Text, highlighted word, breadcrumb label.
 */
function cs_account_title() {
	global $wp;

	switch ( cs_account_endpoint() ) {
		case 'orders':
			return array( __( 'Your', 'cricketsansar' ), __( 'orders', 'cricketsansar' ), __( 'Orders', 'cricketsansar' ) );
		case 'view-order':
			$order = wc_get_order( isset( $wp->query_vars['view-order'] ) ? absint( $wp->query_vars['view-order'] ) : 0 );
			/* translators: %s: order number. */
			$number = $order ? sprintf( __( '#%s', 'cricketsansar' ), $order->get_order_number() ) : '';
			return array( __( 'Order', 'cricketsansar' ), $number, __( 'Order details', 'cricketsansar' ) );
		case 'edit-address':
			return array( __( 'Your', 'cricketsansar' ), __( 'addresses', 'cricketsansar' ), __( 'Addresses', 'cricketsansar' ) );
		case 'edit-account':
			return array( __( 'Account', 'cricketsansar' ), __( 'details', 'cricketsansar' ), __( 'Account details', 'cricketsansar' ) );
		case 'downloads':
			return array( __( 'Your', 'cricketsansar' ), __( 'downloads', 'cricketsansar' ), __( 'Downloads', 'cricketsansar' ) );
		case 'payment-methods':
		case 'add-payment-method':
			return array( __( 'Payment', 'cricketsansar' ), __( 'methods', 'cricketsansar' ), __( 'Payment methods', 'cricketsansar' ) );
		case 'login':
			return array( __( 'Welcome', 'cricketsansar' ), __( 'back', 'cricketsansar' ), __( 'Sign in', 'cricketsansar' ) );
		case 'lost-password':
			return array( __( 'Reset your', 'cricketsansar' ), __( 'password', 'cricketsansar' ), __( 'Lost password', 'cricketsansar' ) );
		default:
			return array( __( 'My', 'cricketsansar' ), __( 'account', 'cricketsansar' ), '' );
	}
}

/**
 * Icon for an account menu item.
 *
 * @param string $endpoint Endpoint key.
 * @return string Icon name.
 */
function cs_account_menu_icon( $endpoint ) {
	$icons = array(
		'dashboard'       => 'account-grid',
		'orders'          => 'bag',
		'downloads'       => 'account-download',
		'edit-address'    => 'contact-pin',
		'payment-methods' => 'account-card',
		'edit-account'    => 'user-20',
		'customer-logout' => 'account-logout',
	);
	return isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : 'arrow-right-18';
}

/**
 * Colour group for an order status pill.
 *
 * @param string $status Order status without "wc-".
 * @return string done, active, waiting or stopped.
 */
function cs_account_status_tone( $status ) {
	if ( 'completed' === $status ) {
		return 'done';
	}
	if ( 'processing' === $status ) {
		return 'active';
	}
	if ( in_array( $status, array( 'pending', 'on-hold', 'checkout-draft' ), true ) ) {
		return 'waiting';
	}
	return 'stopped';
}
