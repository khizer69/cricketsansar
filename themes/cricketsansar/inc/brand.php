<?php
/**
 * Brand page helpers (WooCommerce product_brand archive) and the brand
 * banner field on Products > Brands.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * IDs of the published products of a brand.
 *
 * @param WP_Term $brand Brand term.
 * @return int[]
 */
function cs_brand_product_ids( $brand ) {
	if ( ! post_type_exists( 'product' ) || ! taxonomy_exists( 'product_brand' ) ) {
		return array();
	}

	return get_posts(
		array(
			'post_type'        => 'product',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => false,
			'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy'         => 'product_brand',
					'field'            => 'term_id',
					'terms'            => $brand->term_id,
					'include_children' => true,
				),
			),
		)
	);
}

/**
 * Top level product categories that hold products of a brand. Products in a
 * child category count towards its top level parent. Sorted by count,
 * highest first.
 *
 * @param int[] $product_ids Products of the brand.
 * @return array[] List of array( 'term' => WP_Term, 'count' => int ).
 */
function cs_brand_categories( $product_ids ) {
	if ( ! $product_ids || ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = wp_get_object_terms( $product_ids, 'product_cat', array( 'fields' => 'all_with_object_id' ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$skip     = apply_filters( 'cs_collections_exclude', array( 'uncategorized', 'bundles', 'gift-cards' ) );
	$default  = (int) get_option( 'default_product_cat' );
	$products = array();

	foreach ( $terms as $term ) {
		$ancestors = get_ancestors( $term->term_id, 'product_cat', 'taxonomy' );
		$top_id    = $ancestors ? (int) end( $ancestors ) : (int) $term->term_id;

		// A product in two subcategories of the same parent counts once.
		$products[ $top_id ][ $term->object_id ] = true;
	}

	$categories = array();
	foreach ( $products as $top_id => $ids ) {
		$top = get_term( $top_id, 'product_cat' );
		if ( ! $top instanceof WP_Term || $default === $top_id || in_array( $top->slug, $skip, true ) ) {
			continue;
		}
		$categories[] = array(
			'term'  => $top,
			'count' => count( $ids ),
		);
	}

	usort(
		$categories,
		function ( $a, $b ) {
			return $b['count'] === $a['count'] ? strcasecmp( $a['term']->name, $b['term']->name ) : $b['count'] - $a['count'];
		}
	);

	return apply_filters( 'cs_brand_categories', $categories, $product_ids );
}

/**
 * Card subtitle: the category description, otherwise the names of its first
 * two child categories, for example "English willow & Kashmir willow".
 *
 * @param WP_Term $term Category.
 * @return string
 */
function cs_brand_category_subtitle( $term ) {
	$text = trim( wp_strip_all_tags( $term->description ) );
	if ( '' !== $text ) {
		return $text;
	}

	$children = function_exists( 'cs_collections_children' ) ? cs_collections_children( $term, 2 ) : array();
	return implode( ' & ', wp_list_pluck( $children, 'name' ) );
}

/**
 * Layout classes for each category card, so the grid stays balanced for any
 * number of cards.
 *
 * Desktop (12 column grid): one large card on the left over two rows, two
 * cards stacked on the right, then rows of four. A short last row shares the
 * full width. With one or two cards they simply share one row.
 * Tablet and mobile: the first card is full width, the rest go two per row,
 * and an odd last card is full width.
 *
 * @param int $total Number of cards.
 * @return string[] Classes per card.
 */
function cs_brand_card_classes( $total ) {
	$classes = array();

	for ( $i = 0; $i < $total; $i++ ) {
		$list = array();

		if ( $total < 3 ) {
			$list[] = 'cs-bcats__card--row';
			$list[] = 'cs-bcats__card--span-' . ( 12 / $total );
		} elseif ( 0 === $i ) {
			$list[] = 'cs-bcats__card--feature';
		} elseif ( $i < 3 ) {
			$list[] = 'cs-bcats__card--side';
		} else {
			$rest   = $total - 3;
			$full   = (int) floor( $rest / 4 ) * 4;
			$left   = $rest - $full;
			$span   = ( $i - 3 ) < $full ? 3 : 12 / $left;
			$list[] = 'cs-bcats__card--row';
			$list[] = 'cs-bcats__card--span-' . $span;
		}

		if ( 0 === $i || ( $i === $total - 1 && 1 === ( $total - 1 ) % 2 ) ) {
			$list[] = 'cs-bcats__card--m-full';
		}

		$classes[] = implode( ' ', $list );
	}

	return $classes;
}

/**
 * URL for the "Brands" breadcrumb: the All Collections page if there is one,
 * otherwise the shop page.
 *
 * @return string
 */
function cs_brand_parent_url() {
	$pages = get_pages(
		array(
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => 'page-templates/template-all-collections.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'number'      => 1,
			'post_status' => 'publish',
		)
	);
	if ( $pages ) {
		return get_permalink( $pages[0] );
	}

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}

	return home_url( '/' );
}

/*
 * --------------------------------------------------------------------------
 * Brand banner field (Products > Brands): term meta cs_brand_banner.
 * --------------------------------------------------------------------------
 */

/**
 * Field on the "Add new brand" form.
 */
function cs_brand_banner_add_field() {
	?>
	<div class="form-field term-cs-brand-banner-wrap">
		<label><?php esc_html_e( 'Brand page banner', 'cricketsansar' ); ?></label>
		<?php cs_term_image_picker( 'cs_brand_banner', 0, cs_brand_banner_help() ); ?>
	</div>
	<?php
}
add_action( 'product_brand_add_form_fields', 'cs_brand_banner_add_field', 20 );

/**
 * Field on the "Edit brand" form.
 *
 * @param WP_Term $term Brand.
 */
function cs_brand_banner_edit_field( $term ) {
	?>
	<tr class="form-field term-cs-brand-banner-wrap">
		<th scope="row"><label><?php esc_html_e( 'Brand page banner', 'cricketsansar' ); ?></label></th>
		<td><?php cs_term_image_picker( 'cs_brand_banner', (int) get_term_meta( $term->term_id, 'cs_brand_banner', true ), cs_brand_banner_help() ); ?></td>
	</tr>
	<?php
}
add_action( 'product_brand_edit_form_fields', 'cs_brand_banner_edit_field', 20 );

/**
 * Save the banner.
 *
 * @param int $term_id Brand ID.
 */
function cs_brand_banner_save( $term_id ) {
	cs_term_image_save( $term_id, 'cs_brand_banner' );
}
add_action( 'created_product_brand', 'cs_brand_banner_save' );
add_action( 'edited_product_brand', 'cs_brand_banner_save' );

/**
 * Help text under the brand banner picker.
 *
 * @return string
 */
function cs_brand_banner_help() {
	return __( 'Background image for the brand page hero. Wide images work best (1920 x 450 or larger). Leave empty for the plain navy background.', 'cricketsansar' );
}
