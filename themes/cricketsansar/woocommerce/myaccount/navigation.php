<?php
/**
 * My account menu: the customer's initials, name and email, then the pages
 * with icons. Log out sits apart at the bottom.
 *
 * Based on woocommerce/templates/myaccount/navigation.php.
 *
 * @package cricketsansar
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_user  = wp_get_current_user();
$cs_name  = $cs_user->display_name;
$cs_items = wc_get_account_menu_items();
$cs_out   = isset( $cs_items['customer-logout'] ) ? $cs_items['customer-logout'] : '';
unset( $cs_items['customer-logout'] );

do_action( 'woocommerce_before_account_navigation' );
?>
<nav class="woocommerce-MyAccount-navigation cs-anav" aria-label="<?php esc_html_e( 'Account pages', 'woocommerce' ); ?>">
	<div class="cs-anav__user">
		<span class="cs-anav__avatar" aria-hidden="true"><?php echo esc_html( function_exists( 'cs_story_initials' ) ? cs_story_initials( $cs_name ) : mb_substr( $cs_name, 0, 2 ) ); ?></span>
		<span class="cs-anav__who">
			<strong><?php echo esc_html( $cs_name ); ?></strong>
			<span><?php echo esc_html( $cs_user->user_email ); ?></span>
		</span>
	</div>

	<ul class="cs-anav__list">
		<?php foreach ( $cs_items as $endpoint => $label ) : ?>
			<li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>>
					<?php cs_icon( cs_account_menu_icon( $endpoint ) ); ?>
					<span><?php echo esc_html( $label ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( $cs_out ) : ?>
		<a class="cs-anav__logout <?php echo wc_get_account_menu_item_classes( 'customer-logout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" href="<?php echo esc_url( wc_get_account_endpoint_url( 'customer-logout' ) ); ?>">
			<?php cs_icon( 'account-logout' ); ?>
			<span><?php echo esc_html( $cs_out ); ?></span>
		</a>
	<?php endif; ?>
</nav>
<?php do_action( 'woocommerce_after_account_navigation' ); ?>
