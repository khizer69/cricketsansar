<?php
/**
 * All Collections: intro banner. The heading is the page title (its last word
 * gets the red highlight) and the text is the page content.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_title = trim( get_the_title() );
if ( '' === $cs_title ) {
	$cs_title = __( 'Everything for the game', 'cricketsansar' );
}
$cs_words = preg_split( '/\s+/', $cs_title );
$cs_last  = array_pop( $cs_words );
$cs_first = implode( ' ', $cs_words );

$cs_text = trim( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ) );
if ( '' === $cs_text ) {
	$cs_text = __( 'Nine collections, every brand we stock and every size in one place. Pick a collection to see its sub-categories, or jump straight to what you need.', 'cricketsansar' );
}
// Mobile shows only the first sentence, as in the design.
$cs_text_short = preg_split( '/(?<=[.!?])\s+/', $cs_text, 2 )[0];

$cs_categories = cs_collections_categories();
$cs_stats      = array();
if ( $cs_categories ) {
	$cs_products = post_type_exists( 'product' ) ? (int) wp_count_posts( 'product' )->publish : 0;
	$cs_brands   = taxonomy_exists( 'product_brand' ) ? (int) wp_count_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => false ) ) : 0;

	$cs_stats = array(
		array( cs_collections_stat( count( $cs_categories ) ), __( 'Collections', 'cricketsansar' ) ),
		array( cs_collections_stat( $cs_products ), __( 'Products', 'cricketsansar' ) ),
		array( cs_collections_stat( $cs_brands ), __( 'Brands', 'cricketsansar' ) ),
	);
}
?>
<section class="cs-cintro">
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			'full',
			array(
				'class' => 'cs-cintro__img',
				'alt'   => '',
			)
		);
	} else {
		printf( '<img class="cs-cintro__img cs-cintro__img--design" src="%s" alt="" width="1920" height="640">', esc_url( cs_img( 'collections-intro.jpg' ) ) );
	}
	?>

	<div class="cs-container cs-cintro__inner">
		<nav class="cs-cintro__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php esc_html_e( 'Collections', 'cricketsansar' ); ?></span>
		</nav>

		<div class="cs-cintro__top">
			<div class="cs-cintro__titles">
				<p class="cs-eyebrow cs-cintro__eyebrow"><?php esc_html_e( 'All collections', 'cricketsansar' ); ?></p>
				<h1 class="cs-cintro__title">
					<?php if ( $cs_first ) : ?>
						<span><?php echo esc_html( $cs_first ); ?></span>
					<?php endif; ?>
					<span class="cs-hl"><?php echo esc_html( $cs_last ); ?></span>
				</h1>
			</div>

			<div class="cs-cintro__side">
				<p class="cs-cintro__text">
					<span class="cs-desktop-only"><?php echo esc_html( $cs_text ); ?></span>
					<span class="cs-mobile-only"><?php echo esc_html( $cs_text_short ); ?></span>
				</p>
				<?php if ( $cs_stats ) : ?>
					<ul class="cs-cintro__stats">
						<?php foreach ( $cs_stats as $cs_stat ) : ?>
							<li>
								<strong><?php echo esc_html( $cs_stat[0] ); ?></strong>
								<span><?php echo esc_html( $cs_stat[1] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $cs_categories ) : ?>
			<div class="cs-cintro__jump">
				<p class="cs-cintro__jump-label"><?php esc_html_e( 'Jump to', 'cricketsansar' ); ?></p>
				<?php // The chips work as tabs that filter the directory below (see main.js). ?>
				<ul class="cs-cintro__chips" data-cs-tabs="cs-dir">
					<li>
						<a class="cs-cintro__chip cs-cintro__chip--all is-active" href="#cs-dir" data-cs-tab="all" aria-current="true">
							<span class="cs-cintro__chip-name"><?php esc_html_e( 'All', 'cricketsansar' ); ?></span>
							<span class="cs-cintro__chip-count"><?php echo esc_html( number_format_i18n( count( $cs_categories ) ) ); ?></span>
						</a>
					</li>
					<?php foreach ( $cs_categories as $cs_term ) : ?>
						<?php $cs_thumb = (int) get_term_meta( $cs_term->term_id, 'thumbnail_id', true ); ?>
						<li>
							<a class="cs-cintro__chip" href="#cs-col-<?php echo esc_attr( $cs_term->slug ); ?>" data-cs-tab="<?php echo esc_attr( $cs_term->slug ); ?>">
								<span class="cs-cintro__avatar">
									<?php
									if ( $cs_thumb ) {
										echo wp_get_attachment_image( $cs_thumb, 'thumbnail', false, array( 'alt' => '' ) );
									}
									?>
								</span>
								<span class="cs-cintro__chip-name"><?php echo esc_html( $cs_term->name ); ?></span>
								<span class="cs-cintro__chip-count"><?php echo esc_html( number_format_i18n( cs_collections_count( $cs_term ) ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
