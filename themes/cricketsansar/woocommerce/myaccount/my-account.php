<?php
/**
 * My account: menu card on the left, the current page on the right.
 *
 * Based on woocommerce/templates/myaccount/my-account.php.
 *
 * @package cricketsansar
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="cs-myaccount">
	<?php do_action( 'woocommerce_account_navigation' ); ?>

	<div class="woocommerce-MyAccount-content cs-myaccount__content">
		<?php do_action( 'woocommerce_account_content' ); ?>
	</div>
</div>
