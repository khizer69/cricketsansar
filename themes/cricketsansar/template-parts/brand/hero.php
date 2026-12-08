<?php
/**
 * Brand page: hero with breadcrumb, "Gear by [logo]", description and stats.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_brand = isset( $args['brand'] ) ? $args['brand'] : null;
if ( ! $cs_brand instanceof WP_Term ) {
	return;
}

$cs_products   = isset( $args['product_ids'] ) ? count( $args['product_ids'] ) : 0;
$cs_categories = isset( $args['categories'] ) ? count( $args['categories'] ) : 0;
$cs_logo       = (int) get_term_meta( $cs_brand->term_id, 'thumbnail_id', true );
$cs_banner     = (int) get_term_meta( $cs_brand->term_id, 'cs_brand_banner', true );
$cs_text       = trim( wp_strip_all_tags( $cs_brand->description ) );

$cs_stats = array(
	array( number_format_i18n( $cs_products ), _n( 'Product', 'Products', $cs_products, 'cricketsansar' ) ),
	array( number_format_i18n( $cs_categories ), _n( 'Category', 'Categories', $cs_categories, 'cricketsansar' ) ),
	array( __( '100%', 'cricketsansar' ), __( 'Genuine', 'cricketsansar' ) ),
);
?>
<section class="cs-bhero<?php echo $cs_banner ? ' cs-bhero--image' : ''; ?>">
	<?php
	if ( $cs_banner ) {
		echo wp_get_attachment_image(
			$cs_banner,
			'full',
			false,
			array(
				'class'         => 'cs-bhero__img',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '100vw',
			)
		);
	}
	?>

	<div class="cs-container cs-bhero__inner">
		<nav class="cs-bhero__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( cs_brand_parent_url() ); ?>"><?php esc_html_e( 'Brands', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $cs_brand->name ); ?></span>
		</nav>

		<h1 class="cs-bhero__title">
			<span><?php esc_html_e( 'Gear by', 'cricketsansar' ); ?></span>
			<?php if ( $cs_logo ) : ?>
				<?php
				echo wp_get_attachment_image(
					$cs_logo,
					'medium',
					false,
					array(
						'class' => 'cs-bhero__logo',
						'alt'   => $cs_brand->name,
					)
				);
				?>
			<?php else : ?>
				<span class="cs-hl"><?php echo esc_html( $cs_brand->name ); ?></span>
			<?php endif; ?>
		</h1>

		<?php if ( '' !== $cs_text ) : ?>
			<p class="cs-bhero__text"><?php echo esc_html( $cs_text ); ?></p>
		<?php endif; ?>

		<ul class="cs-bhero__stats">
			<?php foreach ( $cs_stats as $cs_stat ) : ?>
				<li>
					<strong><?php echo esc_html( $cs_stat[0] ); ?></strong>
					<span><?php echo esc_html( $cs_stat[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
