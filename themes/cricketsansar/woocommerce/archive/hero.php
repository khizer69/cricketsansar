<?php
/**
 * Catalog: collection hero with breadcrumb, heading and intro text.
 * Background image from the category's cs_banner term meta.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_object  = get_queried_object();
$cs_term    = $cs_object instanceof WP_Term ? $cs_object : null;
$cs_banner  = $cs_term ? (int) get_term_meta( $cs_term->term_id, 'cs_banner', true ) : 0;
$cs_text    = $cs_term ? trim( wp_strip_all_tags( $cs_term->description ) ) : '';
// Mobile shows only the first sentence, as in the design.
$cs_short   = preg_split( '/(?<=[.!?])\s+/', $cs_text, 2 )[0];
$cs_heading = cs_catalog_heading();
$cs_shop    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="cs-chero<?php echo $cs_banner ? ' cs-chero--image' : ''; ?>">
	<?php
	if ( $cs_banner ) {
		echo wp_get_attachment_image(
			$cs_banner,
			'full',
			false,
			array(
				'class'         => 'cs-chero__img',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '100vw',
			)
		);
	}
	?>
	<div class="cs-container cs-chero__inner">
		<nav class="cs-chero__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<?php if ( $cs_term ) : ?>
				<a href="<?php echo esc_url( $cs_shop ); ?>"><?php esc_html_e( 'Shop', 'cricketsansar' ); ?></a>
				<span aria-hidden="true">/</span>
				<?php foreach ( array_reverse( get_ancestors( $cs_term->term_id, $cs_term->taxonomy, 'taxonomy' ) ) as $cs_ancestor_id ) : ?>
					<?php
					$cs_ancestor = get_term( $cs_ancestor_id, $cs_term->taxonomy );
					$cs_link     = $cs_ancestor instanceof WP_Term ? get_term_link( $cs_ancestor ) : '';
					if ( ! $cs_link || is_wp_error( $cs_link ) ) {
						continue;
					}
					?>
					<a href="<?php echo esc_url( $cs_link ); ?>"><?php echo esc_html( $cs_ancestor->name ); ?></a>
					<span aria-hidden="true">/</span>
				<?php endforeach; ?>
				<span aria-current="page"><?php echo esc_html( $cs_term->name ); ?></span>
			<?php elseif ( is_search() ) : ?>
				<a href="<?php echo esc_url( $cs_shop ); ?>"><?php esc_html_e( 'Shop', 'cricketsansar' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php esc_html_e( 'Search', 'cricketsansar' ); ?></span>
			<?php else : ?>
				<span aria-current="page"><?php esc_html_e( 'Shop', 'cricketsansar' ); ?></span>
			<?php endif; ?>
		</nav>

		<h1 class="cs-chero__title">
			<?php if ( '' !== $cs_heading['first'] ) : ?>
				<span><?php echo esc_html( $cs_heading['first'] ); ?></span>
			<?php endif; ?>
			<span class="cs-chero__hl"><?php echo esc_html( $cs_heading['last'] ); ?></span>
		</h1>

		<?php if ( '' !== $cs_text ) : ?>
			<p class="cs-chero__text">
				<span class="cs-desktop-only"><?php echo esc_html( $cs_text ); ?></span>
				<span class="cs-mobile-only"><?php echo esc_html( $cs_short ); ?></span>
			</p>
		<?php endif; ?>
	</div>
</section>
