<?php
/**
 * Page shell for the cart, checkout, order pay and order received pages:
 * breadcrumb, heading and step indicator, then the classic WooCommerce
 * cart or checkout (templates in woocommerce/cart and woocommerce/checkout).
 * Loaded by cs_flow_template() in inc/checkout.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cs_step  = cs_flow_step();
$cs_title = cs_flow_title();
$cs_crumb = 'cart' === $cs_step ? __( 'Cart', 'cricketsansar' ) : ( 'received' === $cs_step ? __( 'Order received', 'cricketsansar' ) : __( 'Checkout', 'cricketsansar' ) );
?>
<section class="cs-flow-head cs-flow-head--<?php echo esc_attr( $cs_step ); ?>">
	<div class="cs-container cs-flow-head__inner">
		<div class="cs-flow-head__titles">
			<nav class="cs-flow-head__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
				<span aria-hidden="true">/</span>
				<?php if ( 'cart' !== $cs_step && 'received' !== $cs_step ) : ?>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'cricketsansar' ); ?></a>
					<span aria-hidden="true">/</span>
				<?php endif; ?>
				<span aria-current="page"><?php echo esc_html( $cs_crumb ); ?></span>
			</nav>
			<h1 class="cs-flow-head__title"><?php echo esc_html( $cs_title[0] ); ?> <span class="cs-hl"><?php echo esc_html( $cs_title[1] ); ?></span></h1>
		</div>
		<?php cs_flow_steps(); ?>
	</div>
</section>

<div class="cs-flow cs-flow--<?php echo esc_attr( $cs_step ); ?>">
	<div class="cs-container">
		<?php
		while ( have_posts() ) {
			the_post();
			echo do_shortcode( 'cart' === $cs_step ? '[woocommerce_cart]' : '[woocommerce_checkout]' );
		}
		?>
	</div>
</div>
<?php
get_footer();
