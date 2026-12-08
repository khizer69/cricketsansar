<?php
/**
 * Page shell for My account (and the sign in form when signed out): head
 * band with breadcrumb and heading, then the classic WooCommerce account.
 * Loaded by cs_account_template() in inc/account.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cs_title    = cs_account_title();
$cs_endpoint = cs_account_endpoint();
?>
<section class="cs-flow-head cs-flow-head--account">
	<div class="cs-container cs-flow-head__inner">
		<div class="cs-flow-head__titles">
			<nav class="cs-flow-head__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
				<span aria-hidden="true">/</span>
				<?php if ( $cs_title[2] ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'cricketsansar' ); ?></a>
					<span aria-hidden="true">/</span>
					<?php if ( 'view-order' === $cs_endpoint ) : ?>
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'Orders', 'cricketsansar' ); ?></a>
						<span aria-hidden="true">/</span>
					<?php endif; ?>
					<span aria-current="page"><?php echo esc_html( $cs_title[2] ); ?></span>
				<?php else : ?>
					<span aria-current="page"><?php esc_html_e( 'My account', 'cricketsansar' ); ?></span>
				<?php endif; ?>
			</nav>
			<h1 class="cs-flow-head__title">
				<?php echo esc_html( $cs_title[0] ); ?>
				<?php if ( $cs_title[1] ) : ?>
					<span class="cs-hl"><?php echo esc_html( $cs_title[1] ); ?></span>
				<?php endif; ?>
			</h1>
		</div>
	</div>
</section>

<div class="cs-flow cs-flow--account cs-account-page cs-account-page--<?php echo esc_attr( $cs_endpoint ); ?>">
	<div class="cs-container">
		<?php
		while ( have_posts() ) {
			the_post();
			echo do_shortcode( '[woocommerce_my_account]' );
		}
		?>
	</div>
</div>
<?php
get_footer();
