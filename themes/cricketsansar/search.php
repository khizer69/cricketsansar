<?php
/**
 * Search results for posts and pages. Product searches
 * (?post_type=product) use the catalog in woocommerce/archive-product.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;

$cs_query    = get_search_query( false );
$cs_total    = (int) $wp_query->found_posts;
$cs_products = 0;
if ( post_type_exists( 'product' ) && '' !== $cs_query ) {
	$cs_count_query = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			's'              => $cs_query,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$cs_products    = (int) $cs_count_query->found_posts;
}
?>
<section class="cs-sresults">
	<div class="cs-container">
		<header class="cs-sresults__head">
			<p class="cs-eyebrow"><?php esc_html_e( 'Search', 'cricketsansar' ); ?></p>
			<h1 class="cs-sresults__title">
				<?php esc_html_e( 'Results for', 'cricketsansar' ); ?>
				<span>&ldquo;<?php echo esc_html( $cs_query ); ?>&rdquo;</span>
			</h1>
			<p class="cs-sresults__count">
				<?php
				/* translators: %s: number of results. */
				echo esc_html( sprintf( _n( '%s article', '%s articles', $cs_total, 'cricketsansar' ), number_format_i18n( $cs_total ) ) );
				?>
				<?php if ( $cs_products ) : ?>
					<span aria-hidden="true">&middot;</span>
					<a href="<?php echo esc_url( cs_search_results_url( $cs_query, 'product' ) ); ?>">
						<?php
						/* translators: %s: number of products. */
						echo esc_html( sprintf( _n( 'See %s matching product', 'See %s matching products', $cs_products, 'cricketsansar' ), number_format_i18n( $cs_products ) ) );
						?>
					</a>
				<?php endif; ?>
			</p>
			<?php cs_search_form( 'cs-search-results', 'page' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul class="cs-sresults__list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<a class="cs-sresult" href="<?php the_permalink(); ?>">
							<span class="cs-sresult__media">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'medium', array( 'alt' => '' ) );
								}
								?>
							</span>
							<span class="cs-sresult__body">
								<span class="cs-sresult__type"><?php echo esc_html( 'page' === get_post_type() ? __( 'Page', 'cricketsansar' ) : __( 'Blog', 'cricketsansar' ) ); ?></span>
								<span class="cs-sresult__title"><?php the_title(); ?></span>
								<span class="cs-sresult__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
								<span class="cs-sresult__date"><?php echo esc_html( get_the_date() ); ?></span>
							</span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( 'Previous', 'cricketsansar' ),
					'next_text' => __( 'Next', 'cricketsansar' ),
				)
			);
			?>
		<?php else : ?>
			<div class="cs-sresults__empty">
				<p class="cs-sresults__empty-title">
					<?php
					/* translators: %s: search text. */
					echo esc_html( sprintf( __( 'No articles found for "%s"', 'cricketsansar' ), $cs_query ) );
					?>
				</p>
				<p><?php esc_html_e( 'Check the spelling or try a shorter word.', 'cricketsansar' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
