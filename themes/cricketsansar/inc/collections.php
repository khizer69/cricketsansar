<?php
/**
 * All Collections page helpers.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sort product categories by their manual order (Products > Categories),
 * then by creation order.
 *
 * @param WP_Term[] $terms Terms.
 * @return WP_Term[]
 */
function cs_sort_product_cats( $terms ) {
	usort(
		$terms,
		function ( $a, $b ) {
			$order_a = (int) get_term_meta( $a->term_id, 'order', true );
			$order_b = (int) get_term_meta( $b->term_id, 'order', true );
			return $order_a === $order_b ? $a->term_id - $b->term_id : $order_a - $order_b;
		}
	);
	return $terms;
}

/**
 * Top level product categories for the directory, without Uncategorized,
 * Bundles and Gift Cards.
 *
 * @return WP_Term[]
 */
function cs_collections_categories() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$skip  = apply_filters( 'cs_collections_exclude', array( 'uncategorized', 'bundles', 'gift-cards' ) );
	$terms = array_filter(
		$terms,
		function ( $term ) use ( $skip ) {
			return ! in_array( $term->slug, $skip, true ) && (int) get_option( 'default_product_cat' ) !== (int) $term->term_id;
		}
	);

	return cs_sort_product_cats( array_values( $terms ) );
}

/**
 * Child categories of a category, in the same order, limited to $limit.
 *
 * @param WP_Term $term  Parent category.
 * @param int     $limit Maximum number.
 * @return WP_Term[]
 */
function cs_collections_children( $term, $limit = 4 ) {
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $children ) ) {
		return array();
	}

	return array_slice( cs_sort_product_cats( $children ), 0, $limit );
}

/**
 * Number of products in a category, including its subcategories.
 *
 * @param WP_Term $term Category.
 * @return int
 */
function cs_collections_count( $term ) {
	$total = get_term_meta( $term->term_id, 'product_count_product_cat', true );
	return '' !== $total ? (int) $total : (int) $term->count;
}

/**
 * Stat value as shown in the banner: exact below 10, otherwise rounded
 * down to the nearest ten with a plus, for example 380+.
 *
 * @param int $number Number.
 * @return string
 */
function cs_collections_stat( $number ) {
	$number = (int) $number;
	if ( $number < 10 ) {
		return number_format_i18n( $number );
	}
	return number_format_i18n( floor( $number / 10 ) * 10 ) . '+';
}
