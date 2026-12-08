<?php
/**
 * Catalog: sub-category chips. "All [Category]" first, then each child
 * category. On a child category the row of its parent is shown with the
 * current child active; on the shop page the top level categories are shown.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_object = get_queried_object();
$cs_parent = null;
$cs_items  = array();

if ( $cs_object instanceof WP_Term && 'product_cat' === $cs_object->taxonomy ) {
	$cs_items = cs_collections_children( $cs_object, 50 );
	if ( $cs_items ) {
		$cs_parent = $cs_object;
	} elseif ( $cs_object->parent ) {
		$cs_up = get_term( $cs_object->parent, 'product_cat' );
		if ( $cs_up instanceof WP_Term ) {
			$cs_parent = $cs_up;
			$cs_items  = cs_collections_children( $cs_up, 50 );
		}
	}
} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
	$cs_items = cs_collections_categories();
}

if ( ! $cs_items ) {
	return;
}

$cs_current = $cs_object instanceof WP_Term ? (int) $cs_object->term_id : 0;

if ( $cs_parent ) {
	$cs_all_link  = get_term_link( $cs_parent );
	/* translators: %s: category name in lower case, for example bats. */
	$cs_all_label = sprintf( __( 'All %s', 'cricketsansar' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $cs_parent->name ) : strtolower( $cs_parent->name ) );
	$cs_all_count = cs_collections_count( $cs_parent );
	$cs_all_thumb = (int) get_term_meta( $cs_parent->term_id, 'thumbnail_id', true );
	$cs_all_on    = $cs_current === (int) $cs_parent->term_id;
} else {
	$cs_all_link  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$cs_all_label = __( 'All products', 'cricketsansar' );
	$cs_all_count = (int) wp_count_posts( 'product' )->publish;
	$cs_all_thumb = 0;
	$cs_all_on    = true;
}
?>
<nav class="cs-subcats" aria-label="<?php esc_attr_e( 'Sub-categories', 'cricketsansar' ); ?>">
	<div class="cs-container">
		<ul class="cs-subcats__list">
			<?php if ( ! is_wp_error( $cs_all_link ) ) : ?>
				<li>
					<a class="cs-subcats__chip<?php echo $cs_all_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( $cs_all_link ); ?>"<?php echo $cs_all_on ? ' aria-current="page"' : ''; ?>>
						<span class="cs-subcats__img">
							<?php
							if ( $cs_all_thumb ) {
								echo wp_get_attachment_image( $cs_all_thumb, 'thumbnail', false, array( 'alt' => '' ) );
							}
							?>
						</span>
						<span class="cs-subcats__name"><?php echo esc_html( $cs_all_label ); ?></span>
						<span class="cs-subcats__count"><?php echo esc_html( number_format_i18n( $cs_all_count ) ); ?></span>
					</a>
				</li>
			<?php endif; ?>
			<?php foreach ( $cs_items as $cs_item ) : ?>
				<?php
				$cs_link = get_term_link( $cs_item );
				if ( is_wp_error( $cs_link ) ) {
					continue;
				}
				$cs_on    = $cs_current === (int) $cs_item->term_id;
				$cs_thumb = (int) get_term_meta( $cs_item->term_id, 'thumbnail_id', true );
				?>
				<li>
					<a class="cs-subcats__chip<?php echo $cs_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( $cs_link ); ?>"<?php echo $cs_on ? ' aria-current="page"' : ''; ?>>
						<span class="cs-subcats__img">
							<?php
							if ( $cs_thumb ) {
								echo wp_get_attachment_image( $cs_thumb, 'thumbnail', false, array( 'alt' => '' ) );
							}
							?>
						</span>
						<span class="cs-subcats__name"><?php echo esc_html( $cs_item->name ); ?></span>
						<span class="cs-subcats__count"><?php echo esc_html( number_format_i18n( cs_collections_count( $cs_item ) ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
