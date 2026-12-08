<?php
/**
 * Catalog: shop page and product category / tag / attribute archives.
 * Brand archives use taxonomy-product_brand.php in the theme root.
 *
 * Overrides woocommerce/templates/archive-product.php without the default
 * wrappers, breadcrumb, result count and ordering.
 *
 * @package cricketsansar
 * @version 8.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;

$cs_state    = cs_catalog_state();
$cs_total    = (int) $wp_query->found_posts;
$cs_paged    = max( 1, (int) get_query_var( 'paged' ) );
$cs_per_page = (int) $wp_query->get( 'posts_per_page' );
if ( -1 === $cs_per_page ) {
	// Unlimited (shop page): everything is on one page.
	$cs_per_page = max( 1, $cs_total );
}
$cs_per_page = $cs_per_page > 0 ? $cs_per_page : CS_CATALOG_PER_PAGE;
$cs_object   = get_queried_object();
$cs_category = $cs_object instanceof WP_Term && 'product_cat' === $cs_object->taxonomy ? $cs_object : null;
$cs_count    = $wp_query->post_count;
$cs_args     = array(
	'state'    => $cs_state,
	'total'    => $cs_total,
	'paged'    => $cs_paged,
	'per_page' => $cs_per_page,
);

get_template_part( 'woocommerce/archive/hero' );
get_template_part( 'woocommerce/archive/subcategories' );
?>
<div class="cs-cat" id="cs-cat" data-cs-catalog>
	<div class="cs-container cs-cat__layout">
		<?php get_template_part( 'woocommerce/archive/filters', null, $cs_args ); ?>

		<div class="cs-cat__results">
			<?php get_template_part( 'woocommerce/archive/toolbar', null, $cs_args ); ?>

			<?php
			if ( function_exists( 'woocommerce_output_all_notices' ) ) {
				woocommerce_output_all_notices();
			}
			?>

			<div class="cs-cat__grid" id="cs-cat-grid" data-cs-region="grid">
				<?php if ( have_posts() ) : ?>
					<?php
					// The help banner sits after the 8th product (two rows of four) on desktop and the 4th on
					// mobile (or after the last one on short pages), first page only.
					$cs_cta     = $cs_category && 1 === $cs_paged;
					$cs_after_m = min( 4, $cs_count );
					$cs_after_d = min( 8, $cs_count );
					$cs_index   = 0;
					wc_set_loop_prop( 'name', 'cs-catalog' );
					?>
					<ul class="products cs-products cs-cat__products">
						<?php
						while ( have_posts() ) {
							the_post();
							wc_get_template_part( 'content', 'product' );
							++$cs_index;

							if ( $cs_cta && $cs_index === $cs_after_m ) {
								get_template_part( 'woocommerce/archive/cta-banner', null, array( 'variant' => 'mobile' ) );
							}
							if ( $cs_cta && $cs_index === $cs_after_d ) {
								get_template_part( 'woocommerce/archive/cta-banner', null, array( 'variant' => 'desktop' ) );
							}
						}
						?>
					</ul>
				<?php else : ?>
					<div class="cs-cat__empty">
						<?php if ( is_search() && ! cs_catalog_applied_count( $cs_state ) ) : ?>
							<p class="cs-cat__empty-title">
								<?php
								/* translators: %s: search text. */
								echo esc_html( sprintf( __( 'No products found for "%s"', 'cricketsansar' ), get_search_query( false ) ) );
								?>
							</p>
							<p><?php esc_html_e( 'Check the spelling or try a shorter word, like bat or gloves.', 'cricketsansar' ); ?></p>
							<a class="cs-btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'cricketsansar' ); ?></a>
						<?php else : ?>
							<p class="cs-cat__empty-title"><?php esc_html_e( 'No products match these filters', 'cricketsansar' ); ?></p>
							<p><?php esc_html_e( 'Try removing a filter or widening the price range.', 'cricketsansar' ); ?></p>
						<?php endif; ?>
						<?php if ( cs_catalog_applied_count( $cs_state ) ) : ?>
							<a class="cs-btn" href="<?php echo esc_url( cs_catalog_clear_url( $cs_state ) ); ?>" data-cs-link><?php esc_html_e( 'Clear all filters', 'cricketsansar' ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="cs-more" data-cs-region="more">
				<?php if ( $cs_total > 0 ) : ?>
					<?php
					$cs_shown = min( $cs_total, $cs_paged * $cs_per_page );
					$cs_ratio = $cs_total ? round( $cs_shown / $cs_total * 100, 2 ) : 0;
					?>
					<p class="cs-more__text">
						<?php
						/* translators: 1: products shown, 2: total products. */
						echo esc_html( sprintf( _n( 'Showing %1$s of %2$s product', 'Showing %1$s of %2$s products', $cs_total, 'cricketsansar' ), number_format_i18n( $cs_shown ), number_format_i18n( $cs_total ) ) );
						?>
					</p>
					<span class="cs-more__bar" aria-hidden="true"><span style="width: <?php echo esc_attr( $cs_ratio ); ?>%;"></span></span>
					<?php if ( $cs_paged < (int) $wp_query->max_num_pages ) : ?>
						<a class="cs-more__btn" href="<?php echo esc_url( get_pagenum_link( $cs_paged + 1 ) ); ?>" data-cs-more data-cs-next-count="<?php echo esc_attr( min( $cs_per_page, $cs_total - $cs_shown ) ); ?>">
							<?php esc_html_e( 'Load More Products', 'cricketsansar' ); ?>
							<?php cs_icon( 'arrow-right-18', 'cs-more__icon' ); ?>
						</a>
						<noscript>
							<?php
							the_posts_pagination(
								array(
									'mid_size'  => 1,
									'prev_text' => __( 'Previous', 'cricketsansar' ),
									'next_text' => __( 'Next', 'cricketsansar' ),
								)
							);
							?>
						</noscript>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php
if ( $cs_category ) {
	$cs_seo = get_term_meta( $cs_category->term_id, 'cs_seo_text', true );
	if ( $cs_seo ) {
		?>
		<section class="cs-cat-seo">
			<div class="cs-container">
				<h2 class="cs-cat-seo__title">
					<?php
					/* translators: %s: category name. */
					echo esc_html( sprintf( __( 'About %s', 'cricketsansar' ), $cs_category->name ) );
					?>
				</h2>
				<div class="cs-cat-seo__text"><?php echo wp_kses_post( wpautop( $cs_seo ) ); ?></div>
			</div>
		</section>
		<?php
	}
}

get_template_part( 'template-parts/common/trust-strip' );

get_footer();
