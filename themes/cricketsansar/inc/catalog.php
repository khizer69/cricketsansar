<?php
/**
 * Catalog (shop and category archives): filter state, filter URLs, cached
 * option counts, query changes, category fields and Customizer settings.
 *
 * Filter URLs use the WooCommerce query vars, so they are shareable and work
 * without JavaScript:
 *   filter_{attribute}=slug1,slug2&query_type_{attribute}=or
 *   product_brand=slug1,slug2
 *   min_price=5000&max_price=45000
 *   instock=1
 *   orderby=popularity|date|price|price-desc|title
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Products per catalog page.
 */
const CS_CATALOG_PER_PAGE = 12;

/**
 * Whether the current page uses the catalog template (shop, category and
 * other product taxonomy archives, but not brand pages).
 *
 * @return bool
 */
function cs_is_catalog() {
	if ( ! function_exists( 'is_shop' ) ) {
		return false;
	}
	if ( function_exists( 'cs_is_brand_page' ) && cs_is_brand_page() ) {
		return false;
	}
	return is_shop() || is_product_category() || is_product_taxonomy();
}

/**
 * Filterable term taxonomies and the GET parameter for each.
 *
 * @return array Taxonomy => parameter.
 */
function cs_catalog_term_params() {
	static $params = null;
	if ( null !== $params ) {
		return $params;
	}

	$params = array();
	if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
			if ( taxonomy_exists( $taxonomy ) ) {
				$params[ $taxonomy ] = 'filter_' . $attribute->attribute_name;
			}
		}
	}
	if ( taxonomy_exists( 'product_brand' ) ) {
		$params['product_brand'] = 'product_brand';
	}

	return $params;
}

/**
 * Sort options: orderby value => label. Featured uses the manual order.
 *
 * @return array
 */
function cs_catalog_sort_options() {
	return array(
		'menu_order' => __( 'Featured', 'cricketsansar' ),
		'popularity' => __( 'Best selling', 'cricketsansar' ),
		'date'       => __( 'Newest', 'cricketsansar' ),
		'price'      => __( 'Price: low to high', 'cricketsansar' ),
		'price-desc' => __( 'Price: high to low', 'cricketsansar' ),
		'title'      => __( 'Name: A-Z', 'cricketsansar' ),
	);
}

/**
 * Filter groups in sidebar order. Built from the attributes and brands that
 * exist; groups without terms are skipped later.
 *
 * @return array[] Each: key, type (checks, brand, pills, price, stock), label, open.
 */
function cs_catalog_groups() {
	$params = cs_catalog_term_params();
	$labels = array();
	foreach ( array_keys( $params ) as $taxonomy ) {
		$labels[ $taxonomy ] = 'product_brand' === $taxonomy ? __( 'Brand', 'cricketsansar' ) : wc_attribute_label( $taxonomy );
	}

	$order  = array( 'pa_bat-type', 'product_brand', 'pa_size', 'price', 'availability', 'pa_weight', 'pa_grains' );
	$open   = array( 'product_brand', 'pa_size', 'price', 'availability' );
	$groups = array();

	foreach ( $order as $key ) {
		if ( 'price' === $key ) {
			$groups[] = array( 'key' => 'price', 'type' => 'price', 'label' => __( 'Price', 'cricketsansar' ) );
		} elseif ( 'availability' === $key ) {
			$groups[] = array( 'key' => 'availability', 'type' => 'stock', 'label' => __( 'Availability', 'cricketsansar' ) );
		} elseif ( isset( $labels[ $key ] ) ) {
			$type     = 'product_brand' === $key ? 'brand' : ( 'pa_size' === $key ? 'pills' : 'checks' );
			$groups[] = array( 'key' => $key, 'type' => $type, 'label' => $labels[ $key ] );
		}
	}

	// Any other attribute goes at the end, collapsed.
	foreach ( $labels as $taxonomy => $label ) {
		if ( ! in_array( $taxonomy, $order, true ) ) {
			$groups[] = array( 'key' => $taxonomy, 'type' => 'checks', 'label' => $label );
		}
	}

	foreach ( $groups as $index => $group ) {
		$groups[ $index ]['open'] = 0 === $index || in_array( $group['key'], $open, true );
	}

	return apply_filters( 'cs_catalog_groups', $groups );
}

/**
 * Read and whitelist the filter state from a list of request values.
 *
 * Term values may be a comma separated string (URL) or an array (the form
 * that is submitted without JavaScript).
 *
 * @param array $source Unslashed request values.
 * @return array terms (taxonomy => slug => WP_Term), min, max, instock, orderby.
 */
function cs_catalog_parse_state( $source ) {
	$state = array(
		'terms'   => array(),
		'min'     => null,
		'max'     => null,
		'instock' => false,
		'orderby' => '',
	);

	foreach ( cs_catalog_term_params() as $taxonomy => $param ) {
		if ( empty( $source[ $param ] ) ) {
			continue;
		}
		$raw   = is_array( $source[ $param ] ) ? $source[ $param ] : explode( ',', (string) $source[ $param ] );
		$slugs = array_unique( array_filter( array_map( 'sanitize_title', array_map( 'strval', $raw ) ) ) );
		foreach ( array_slice( $slugs, 0, 50 ) as $slug ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );
			if ( $term instanceof WP_Term ) {
				$state['terms'][ $taxonomy ][ $term->slug ] = $term;
			}
		}
	}

	foreach ( array( 'min' => 'min_price', 'max' => 'max_price' ) as $key => $param ) {
		// The form sends formatted values such as 5,000; keep digits and the decimal point.
		$value = isset( $source[ $param ] ) && is_scalar( $source[ $param ] ) ? preg_replace( '/[^0-9.]/', '', (string) $source[ $param ] ) : '';
		if ( '' !== $value && is_numeric( $value ) ) {
			$state[ $key ] = max( 0, (int) round( (float) $value ) );
		}
	}
	if ( null !== $state['min'] && null !== $state['max'] && $state['min'] > $state['max'] ) {
		list( $state['min'], $state['max'] ) = array( $state['max'], $state['min'] );
	}

	$state['instock'] = isset( $source['instock'] ) && '1' === (string) $source['instock'];

	if ( isset( $source['orderby'] ) && is_scalar( $source['orderby'] ) && array_key_exists( (string) $source['orderby'], cs_catalog_sort_options() ) ) {
		$state['orderby'] = (string) $source['orderby'];
	}

	return $state;
}

/**
 * Filter state of the current request.
 *
 * @return array
 */
function cs_catalog_state() {
	static $state = null;
	if ( null === $state ) {
		$state = cs_catalog_parse_state( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return $state;
}

/**
 * Query arguments for a filter state.
 *
 * @param array $state State.
 * @return array
 */
function cs_catalog_query_args( $state ) {
	$params = cs_catalog_term_params();
	$args   = array();

	foreach ( $state['terms'] as $taxonomy => $terms ) {
		if ( ! $terms || ! isset( $params[ $taxonomy ] ) ) {
			continue;
		}
		$param          = $params[ $taxonomy ];
		$args[ $param ] = implode( ',', array_map( 'rawurlencode', array_keys( $terms ) ) );
		if ( 0 === strpos( $param, 'filter_' ) ) {
			$args[ 'query_type_' . substr( $param, 7 ) ] = 'or';
		}
	}

	if ( null !== $state['min'] ) {
		$args['min_price'] = $state['min'];
	}
	if ( null !== $state['max'] ) {
		$args['max_price'] = $state['max'];
	}
	if ( $state['instock'] ) {
		$args['instock'] = 1;
	}
	if ( $state['orderby'] && cs_catalog_default_orderby() !== $state['orderby'] ) {
		$args['orderby'] = $state['orderby'];
	}

	return $args;
}

/**
 * The orderby used when the URL has none.
 *
 * @return string
 */
function cs_catalog_default_orderby() {
	$default = apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
	return array_key_exists( $default, cs_catalog_sort_options() ) ? $default : 'menu_order';
}

/**
 * Archive URL without filters (first page).
 *
 * @return string
 */
function cs_catalog_base_url() {
	// Product search results keep the search text in every filter link.
	if ( is_search() ) {
		return add_query_arg(
			array(
				's'         => rawurlencode( get_search_query( false ) ),
				'post_type' => 'product',
			),
			home_url( '/' )
		);
	}

	$object = get_queried_object();
	if ( $object instanceof WP_Term ) {
		$link = get_term_link( $object );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Archive URL for a filter state (first page).
 *
 * @param array $state State.
 * @return string
 */
function cs_catalog_url( $state ) {
	return add_query_arg( cs_catalog_query_args( $state ), cs_catalog_base_url() );
}

/**
 * Number of applied filters (sort order not included).
 *
 * @param array $state State.
 * @return int
 */
function cs_catalog_applied_count( $state ) {
	return count( cs_catalog_active_chips( $state ) );
}

/**
 * Price as plain text, for example "रु 5,000".
 *
 * @param int $amount Amount.
 * @return string
 */
function cs_catalog_money( $amount ) {
	$symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '';
	return trim( $symbol . ' ' . number_format_i18n( (int) $amount ) );
}

/**
 * Applied filters as removable chips.
 *
 * @param array $state State.
 * @return array[] Each: label, url (the same state without this filter), group
 *                 (filter group key: a taxonomy, price or availability).
 */
function cs_catalog_active_chips( $state ) {
	$chips = array();

	foreach ( $state['terms'] as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $term ) {
			$without = $state;
			unset( $without['terms'][ $taxonomy ][ $slug ] );
			$chips[] = array(
				'label' => $term->name,
				'url'   => cs_catalog_url( $without ),
				'group' => $taxonomy,
			);
		}
	}

	if ( null !== $state['min'] || null !== $state['max'] ) {
		if ( null !== $state['min'] && null !== $state['max'] ) {
			/* translators: 1: minimum price, 2: maximum price. */
			$label = sprintf( __( '%1$s to %2$s', 'cricketsansar' ), cs_catalog_money( $state['min'] ), cs_catalog_money( $state['max'] ) );
		} elseif ( null !== $state['min'] ) {
			/* translators: %s: minimum price. */
			$label = sprintf( __( 'From %s', 'cricketsansar' ), cs_catalog_money( $state['min'] ) );
		} else {
			/* translators: %s: maximum price. */
			$label = sprintf( __( 'Up to %s', 'cricketsansar' ), cs_catalog_money( $state['max'] ) );
		}
		$without        = $state;
		$without['min'] = null;
		$without['max'] = null;
		$chips[]        = array(
			'label' => $label,
			'url'   => cs_catalog_url( $without ),
			'group' => 'price',
		);
	}

	if ( $state['instock'] ) {
		$without            = $state;
		$without['instock'] = false;
		$chips[]            = array(
			'label' => __( 'In stock only', 'cricketsansar' ),
			'url'   => cs_catalog_url( $without ),
			'group' => 'availability',
		);
	}

	return $chips;
}

/**
 * Label of a filter group, for example "Bat type", "Brand" or "Price".
 *
 * @param string $key Group key: a taxonomy, price or availability.
 * @return string
 */
function cs_catalog_group_label( $key ) {
	static $labels = null;
	if ( null === $labels ) {
		$labels = array();
		foreach ( cs_catalog_groups() as $group ) {
			$labels[ $group['key'] ] = $group['label'];
		}
	}
	return isset( $labels[ $key ] ) ? $labels[ $key ] : '';
}

/**
 * Applied filters grouped by filter group, for the chips above the grid:
 * a group with one value is a single chip ("Brand: SG"), a group with more
 * values is one chip with a dropdown ("Bat type (2)").
 *
 * @param array $state State.
 * @return array[] Each: key, label, chips (from cs_catalog_active_chips), clear (URL without the group).
 */
function cs_catalog_chip_groups( $state ) {
	$groups = array();
	foreach ( cs_catalog_active_chips( $state ) as $chip ) {
		$key = $chip['group'];
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'key'   => $key,
				'label' => cs_catalog_group_label( $key ),
				'chips' => array(),
				'clear' => cs_catalog_group_clear_url( $state, $key ),
			);
		}
		$groups[ $key ]['chips'][] = $chip;
	}
	return array_values( $groups );
}

/**
 * URL with one filter group cleared (the other filters and the sort stay).
 *
 * @param array  $state State.
 * @param string $key   Group key: a taxonomy, price or availability.
 * @return string
 */
function cs_catalog_group_clear_url( $state, $key ) {
	if ( 'price' === $key ) {
		$state['min'] = null;
		$state['max'] = null;
	} elseif ( 'availability' === $key ) {
		$state['instock'] = false;
	} else {
		unset( $state['terms'][ $key ] );
	}
	return cs_catalog_url( $state );
}

/**
 * Faceted option counts: for each option, the products of this archive that
 * match every other active filter group and have this option. Options in
 * the same group are OR and groups are AND, as in the product query.
 *
 * @param array $state State.
 * @return array Taxonomy => term ID => count.
 */
function cs_catalog_facet_counts( $state ) {
	$data = cs_catalog_data();
	if ( empty( $data['ids'] ) ) {
		return array();
	}

	// Products allowed by each active group.
	$sets = array();
	foreach ( $state['terms'] as $taxonomy => $terms ) {
		if ( ! $terms ) {
			continue;
		}
		$allowed = array();
		foreach ( $terms as $term ) {
			if ( isset( $data['index'][ $taxonomy ][ $term->term_id ] ) ) {
				$allowed += array_flip( $data['index'][ $taxonomy ][ $term->term_id ] );
			}
		}
		$sets[ $taxonomy ] = $allowed;
	}
	if ( null !== $state['min'] || null !== $state['max'] ) {
		$allowed = array();
		foreach ( $data['price'] as $id => $range ) {
			// Same rule as the WooCommerce price filter: the price ranges overlap.
			if ( ( null === $state['max'] || $range[0] <= $state['max'] ) && ( null === $state['min'] || $range[1] >= $state['min'] ) ) {
				$allowed[ $id ] = true;
			}
		}
		$sets['price'] = $allowed;
	}
	if ( $state['instock'] ) {
		$sets['availability'] = array_filter( $data['stock'] );
	}

	$all    = array_flip( $data['ids'] );
	$counts = array();
	foreach ( $data['index'] as $taxonomy => $terms ) {
		$pool = $all;
		foreach ( $sets as $key => $allowed ) {
			if ( $key !== $taxonomy ) {
				$pool = array_intersect_key( $pool, $allowed );
			}
		}
		foreach ( $terms as $term_id => $ids ) {
			$counts[ $taxonomy ][ $term_id ] = count( array_intersect_key( $pool, array_flip( $ids ) ) );
		}
	}

	return $counts;
}

/**
 * URL with every filter removed (the sort order is kept).
 *
 * @param array $state State.
 * @return string
 */
function cs_catalog_clear_url( $state ) {
	return cs_catalog_url(
		array(
			'terms'   => array(),
			'min'     => null,
			'max'     => null,
			'instock' => false,
			'orderby' => $state['orderby'],
		)
	);
}

/*
 * --------------------------------------------------------------------------
 * Cached data for the current archive: option counts, price range and the
 * price histogram. Counts are the products of this archive with each term
 * (they do not change with the other filters).
 * --------------------------------------------------------------------------
 */

/**
 * Data for the current archive, cached in a transient.
 *
 * @return array count, counts (taxonomy => term_id => n), min, max, hist (16 bars).
 */
function cs_catalog_data() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}

	$object  = get_queried_object();
	$context = $object instanceof WP_Term ? $object->taxonomy . ':' . $object->term_id : 'shop';
	$key     = 'cs_catalog2_' . md5( $context . '|' . get_option( 'cs_catalog_cache_version', '1' ) );
	$cached  = get_transient( $key );
	if ( is_array( $cached ) ) {
		$data = $cached;
		return $data;
	}

	$tax_query = array();
	if ( taxonomy_exists( 'product_visibility' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		);
	}
	if ( $object instanceof WP_Term ) {
		$tax_query[] = array(
			'taxonomy'         => $object->taxonomy,
			'field'            => 'term_id',
			'terms'            => $object->term_id,
			'include_children' => true,
		);
	}

	$ids = get_posts(
		array(
			'post_type'        => 'product',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => true,
			'tax_query'        => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);

	$data = array(
		'count'  => count( $ids ),
		'counts' => array(),
		'min'    => 0,
		'max'    => 0,
		'hist'   => array_fill( 0, 16, 0 ),
		// For the faceted counts (cs_catalog_facet_counts).
		'ids'    => array_map( 'intval', $ids ),
		'index'  => array(),
		'price'  => array(),
		'stock'  => array(),
	);

	if ( $ids ) {
		foreach ( array_keys( cs_catalog_term_params() ) as $taxonomy ) {
			$terms = wp_get_object_terms( $ids, $taxonomy, array( 'fields' => 'all_with_object_id' ) );
			if ( is_wp_error( $terms ) ) {
				continue;
			}
			$seen = array();
			foreach ( $terms as $term ) {
				$seen[ $term->term_id ][ $term->object_id ] = true;
			}
			foreach ( $seen as $term_id => $products ) {
				$data['counts'][ $taxonomy ][ $term_id ] = count( $products );
				$data['index'][ $taxonomy ][ $term_id ]  = array_map( 'intval', array_keys( $products ) );
			}
		}

		global $wpdb;
		$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT product_id, min_price, max_price, stock_status FROM {$wpdb->wc_product_meta_lookup} WHERE product_id IN ( $placeholders )", $ids ) );

		$prices = array();
		$high   = 0;
		foreach ( (array) $rows as $row ) {
			$data['stock'][ (int) $row->product_id ] = 'instock' === $row->stock_status;
			if ( null === $row->min_price ) {
				continue;
			}
			$data['price'][ (int) $row->product_id ] = array( (float) $row->min_price, (float) $row->max_price );
			$prices[] = (float) $row->min_price;
			$high     = max( $high, (float) $row->max_price );
		}

		if ( $prices ) {
			$data['min'] = (int) floor( min( $prices ) / 100 ) * 100;
			$data['max'] = (int) ceil( max( $high, max( $prices ) ) / 100 ) * 100;
			if ( $data['max'] <= $data['min'] ) {
				$data['max'] = $data['min'] + 100;
			}
			$width = ( $data['max'] - $data['min'] ) / 16;
			foreach ( $prices as $price ) {
				$bar                   = min( 15, (int) floor( ( $price - $data['min'] ) / $width ) );
				$data['hist'][ $bar ] += 1;
			}
		}
	}

	set_transient( $key, $data, DAY_IN_SECONDS );
	return $data;
}

/**
 * Forget every cached catalog data set (the version is part of the key).
 */
function cs_catalog_flush_cache() {
	update_option( 'cs_catalog_cache_version', (string) microtime( true ), false );
}
add_action( 'save_post_product', 'cs_catalog_flush_cache' );
add_action( 'woocommerce_update_product', 'cs_catalog_flush_cache' );
add_action( 'woocommerce_product_set_stock_status', 'cs_catalog_flush_cache' );
add_action( 'woocommerce_variation_set_stock_status', 'cs_catalog_flush_cache' );
add_action( 'created_term', 'cs_catalog_flush_cache' );
add_action( 'edited_term', 'cs_catalog_flush_cache' );
add_action( 'delete_term', 'cs_catalog_flush_cache' );

/**
 * Flush when a product is trashed, restored or deleted.
 *
 * @param int $post_id Post ID.
 */
function cs_catalog_flush_on_post( $post_id ) {
	if ( 'product' === get_post_type( $post_id ) ) {
		cs_catalog_flush_cache();
	}
}
add_action( 'trashed_post', 'cs_catalog_flush_on_post' );
add_action( 'untrashed_post', 'cs_catalog_flush_on_post' );
add_action( 'deleted_post', 'cs_catalog_flush_on_post' );

/*
 * --------------------------------------------------------------------------
 * Query changes. WooCommerce already handles filter_*, query_type_*,
 * min_price, max_price and orderby. The theme adds product_brand (as a list
 * of product IDs, so the archive keeps its own term and template) and instock.
 * --------------------------------------------------------------------------
 */

/**
 * Whether a request is for the shop page or a product taxonomy archive
 * (other than a brand archive).
 *
 * @param array $query_vars Request query vars.
 * @return bool
 */
function cs_catalog_is_listing_request( $query_vars ) {
	if ( isset( $query_vars['post_type'] ) && 'product' === $query_vars['post_type'] ) {
		return true;
	}
	foreach ( array( 'product_cat', 'product_tag' ) as $var ) {
		if ( ! empty( $query_vars[ $var ] ) ) {
			return true;
		}
	}
	foreach ( array_keys( cs_catalog_term_params() ) as $taxonomy ) {
		if ( 0 === strpos( $taxonomy, 'pa_' ) && ! empty( $query_vars[ $taxonomy ] ) ) {
			return true;
		}
	}

	$shop_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
	if ( $shop_id > 0 ) {
		if ( isset( $query_vars['page_id'] ) && (int) $query_vars['page_id'] === $shop_id ) {
			return true;
		}
		if ( ! empty( $query_vars['pagename'] ) ) {
			$page = get_page_by_path( $query_vars['pagename'] );
			if ( $page && (int) $page->ID === $shop_id ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Keep ?product_brand= on listings from turning the page into the brand
 * archive: the brand is applied in cs_catalog_pre_get_posts() instead.
 *
 * @param array $query_vars Request query vars.
 * @return array
 */
function cs_catalog_request( $query_vars ) {
	if ( is_admin() || empty( $_GET['product_brand'] ) || empty( $query_vars['product_brand'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return $query_vars;
	}

	$rest = $query_vars;
	unset( $rest['product_brand'] );
	if ( cs_catalog_is_listing_request( $rest ) ) {
		$query_vars = $rest;
		if ( ! array_intersect( array_keys( $rest ), array( 'product_cat', 'product_tag', 'pagename', 'page_id', 'post_type' ) ) ) {
			$query_vars['post_type'] = 'product';
		}
	}

	return $query_vars;
}
add_filter( 'request', 'cs_catalog_request' );

/**
 * Apply the brand and stock filters and the page size to the main product
 * listing query.
 *
 * @param WP_Query $query Query.
 */
function cs_catalog_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	$taxonomies = array_diff( get_object_taxonomies( 'product' ), array( 'product_brand' ) );
	if ( ! $query->is_post_type_archive( 'product' ) && ! $query->is_tax( $taxonomies ) ) {
		return;
	}

	$state = cs_catalog_state();

	if ( ! empty( $state['terms']['product_brand'] ) ) {
		$ids = get_objects_in_term( wp_list_pluck( $state['terms']['product_brand'], 'term_id' ), 'product_brand' );
		$ids = is_wp_error( $ids ) ? array() : array_map( 'intval', $ids );
		$in  = (array) $query->get( 'post__in' );
		$in  = array_filter( $in );
		$ids = $in ? array_intersect( $in, $ids ) : $ids;
		$query->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
	}

	if ( $state['instock'] ) {
		$meta   = (array) $query->get( 'meta_query' );
		$meta[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$query->set( 'meta_query', $meta );
	}
}
add_action( 'pre_get_posts', 'cs_catalog_pre_get_posts', 20 );

/**
 * Products per page on the catalog. The main shop page lists every product.
 *
 * @return int
 */
function cs_catalog_per_page() {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return -1;
	}
	return CS_CATALOG_PER_PAGE;
}
add_filter( 'loop_shop_per_page', 'cs_catalog_per_page', 20 );

/**
 * The filters form submitted without JavaScript (Apply button) redirects to
 * the clean filter URL.
 */
function cs_catalog_form_redirect() {
	if ( empty( $_GET['cs_apply'] ) || ! cs_is_catalog() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$get    = wp_unslash( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$source = array();
	$params = cs_catalog_term_params();
	if ( isset( $get['cs_terms'] ) && is_array( $get['cs_terms'] ) ) {
		foreach ( $get['cs_terms'] as $taxonomy => $slugs ) {
			if ( isset( $params[ $taxonomy ] ) && is_array( $slugs ) ) {
				$source[ $params[ $taxonomy ] ] = $slugs;
			}
		}
	}
	foreach ( array( 'min_price', 'max_price', 'instock', 'orderby' ) as $key ) {
		if ( isset( $get[ $key ] ) ) {
			$source[ $key ] = $get[ $key ];
		}
	}

	$state = cs_catalog_parse_state( $source );
	$data  = cs_catalog_data();
	if ( null !== $state['min'] && $state['min'] <= $data['min'] ) {
		$state['min'] = null;
	}
	if ( null !== $state['max'] && $state['max'] >= $data['max'] ) {
		$state['max'] = null;
	}

	wp_safe_redirect( cs_catalog_url( $state ) );
	exit;
}
add_action( 'template_redirect', 'cs_catalog_form_redirect' );

/*
 * --------------------------------------------------------------------------
 * Helpers for the templates.
 * --------------------------------------------------------------------------
 */

/**
 * Hero heading words: the category name, with "Cricket" in front of one word
 * names (Bats becomes "Cricket Bats"). The last word gets the highlight.
 *
 * @return array first (string), last (string).
 */
function cs_catalog_heading() {
	if ( is_search() ) {
		return array(
			'first' => __( 'Results for', 'cricketsansar' ),
			/* translators: %s: search text. */
			'last'  => sprintf( __( '"%s"', 'cricketsansar' ), get_search_query( false ) ),
		);
	}

	$object = get_queried_object();
	if ( $object instanceof WP_Term ) {
		$name = $object->name;
		if ( 1 === count( preg_split( '/\s+/', trim( $name ) ) ) && 'product_cat' === $object->taxonomy ) {
			/* translators: %s: one word category name. */
			$name = sprintf( __( 'Cricket %s', 'cricketsansar' ), $name );
		}
	} else {
		$shop = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		$name = $shop > 0 ? get_the_title( $shop ) : __( 'Shop', 'cricketsansar' );
	}

	$name  = apply_filters( 'cs_catalog_heading', $name, $object );
	$words = preg_split( '/\s+/', trim( $name ) );
	$last  = array_pop( $words );

	return array(
		'first' => implode( ' ', $words ),
		'last'  => $last,
	);
}

/**
 * Singular, lower case form of a category name for the help banner, for
 * example Bats to "bat", Accessories to "accessory", Kit Bags to "kit bag".
 *
 * @param string $name Category name.
 * @return string
 */
function cs_catalog_singular( $name ) {
	$name = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $name ) ) : strtolower( trim( $name ) );
	if ( preg_match( '/ies$/', $name ) ) {
		$name = preg_replace( '/ies$/', 'y', $name );
	} elseif ( preg_match( '/(ss|x|ch|sh)es$/', $name ) ) {
		$name = preg_replace( '/es$/', '', $name );
	} elseif ( preg_match( '/[^s]s$/', $name ) ) {
		$name = substr( $name, 0, -1 );
	}
	return apply_filters( 'cs_catalog_singular', $name );
}

/**
 * Help banner settings with the Figma text as default.
 *
 * @return array heading, text, number.
 */
function cs_catalog_cta_settings() {
	return array(
		'heading' => get_theme_mod( 'cs_catalog_cta_heading', __( 'Not sure which {item}?', 'cricketsansar' ) ),
		'text'    => get_theme_mod( 'cs_catalog_cta_text', __( 'Tell us your level, weight preference and budget, and the CS team will suggest the right {item}.', 'cricketsansar' ) ),
		'number'  => get_theme_mod( 'cs_catalog_whatsapp', '' ),
	);
}

/**
 * Customizer: Catalog help banner.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function cs_catalog_register_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'cs_catalog',
		array(
			'title'       => __( 'Catalog help banner', 'cricketsansar' ),
			'description' => __( 'The "Not sure which bat?" banner in category product grids. Use {item} for the singular category name, for example bat or glove.', 'cricketsansar' ),
			'priority'    => 46,
		)
	);

	$defaults = cs_catalog_cta_settings();
	$fields   = array(
		'cs_catalog_cta_heading' => array( __( 'Heading', 'cricketsansar' ), 'text', $defaults['heading'], 'sanitize_text_field' ),
		'cs_catalog_cta_text'    => array( __( 'Text', 'cricketsansar' ), 'textarea', $defaults['text'], 'sanitize_textarea_field' ),
		'cs_catalog_whatsapp'    => array( __( 'WhatsApp number (with country code, for example 9779800000000)', 'cricketsansar' ), 'text', '', 'cs_catalog_sanitize_phone' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[2],
				'sanitize_callback' => $field[3],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'cs_catalog',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'cs_catalog_register_customizer' );

/**
 * Keep digits only in the WhatsApp number.
 *
 * @param string $value Value.
 * @return string
 */
function cs_catalog_sanitize_phone( $value ) {
	return preg_replace( '/\D+/', '', (string) $value );
}

/**
 * Link for the help banner button: WhatsApp chat with a short message, or the
 * contact page when no number is set.
 *
 * @param string $item Singular category name.
 * @return string
 */
function cs_catalog_cta_url( $item ) {
	$settings = cs_catalog_cta_settings();
	if ( '' !== $settings['number'] ) {
		/* translators: %s: singular category name, for example bat. */
		$message = sprintf( __( 'Hi, I need help choosing a %s.', 'cricketsansar' ), $item );
		return 'https://wa.me/' . rawurlencode( $settings['number'] ) . '?text=' . rawurlencode( $message );
	}
	return function_exists( 'cs_page_url' ) ? cs_page_url( 'contact', home_url( '/' ) ) : home_url( '/' );
}

/*
 * --------------------------------------------------------------------------
 * Category fields (Products > Categories): hero banner and the text block
 * shown below the products.
 * --------------------------------------------------------------------------
 */

/**
 * Help text under the category banner picker.
 *
 * @return string
 */
function cs_catalog_banner_help() {
	return __( 'Background image for the category hero. Wide images work best (1920 x 420 or larger). Leave empty for the plain navy background.', 'cricketsansar' );
}

/**
 * Fields on the "Add new category" form.
 */
function cs_catalog_cat_add_fields() {
	?>
	<div class="form-field term-cs-banner-wrap">
		<label><?php esc_html_e( 'Category page banner', 'cricketsansar' ); ?></label>
		<?php cs_term_image_picker( 'cs_banner', 0, cs_catalog_banner_help() ); ?>
	</div>
	<div class="form-field term-cs-seo-text-wrap">
		<label for="cs_seo_text"><?php esc_html_e( 'Text below the products', 'cricketsansar' ); ?></label>
		<?php wp_nonce_field( 'cs_seo_text', 'cs_seo_text_nonce' ); ?>
		<textarea name="cs_seo_text" id="cs_seo_text" rows="6"></textarea>
		<p class="description"><?php esc_html_e( 'Longer description shown at the bottom of the category page. Basic HTML is allowed.', 'cricketsansar' ); ?></p>
	</div>
	<?php
}
add_action( 'product_cat_add_form_fields', 'cs_catalog_cat_add_fields', 20 );

/**
 * Fields on the "Edit category" form.
 *
 * @param WP_Term $term Category.
 */
function cs_catalog_cat_edit_fields( $term ) {
	?>
	<tr class="form-field term-cs-banner-wrap">
		<th scope="row"><label><?php esc_html_e( 'Category page banner', 'cricketsansar' ); ?></label></th>
		<td><?php cs_term_image_picker( 'cs_banner', (int) get_term_meta( $term->term_id, 'cs_banner', true ), cs_catalog_banner_help() ); ?></td>
	</tr>
	<tr class="form-field term-cs-seo-text-wrap">
		<th scope="row"><label for="cs_seo_text"><?php esc_html_e( 'Text below the products', 'cricketsansar' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'cs_seo_text', 'cs_seo_text_nonce' ); ?>
			<textarea name="cs_seo_text" id="cs_seo_text" rows="8" class="large-text"><?php echo esc_textarea( get_term_meta( $term->term_id, 'cs_seo_text', true ) ); ?></textarea>
			<p class="description"><?php esc_html_e( 'Longer description shown at the bottom of the category page. Basic HTML is allowed.', 'cricketsansar' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'product_cat_edit_form_fields', 'cs_catalog_cat_edit_fields', 20 );

/**
 * Save the category fields.
 *
 * @param int $term_id Category ID.
 */
function cs_catalog_cat_save( $term_id ) {
	cs_term_image_save( $term_id, 'cs_banner' );

	if ( ! isset( $_POST['cs_seo_text_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cs_seo_text_nonce'] ) ), 'cs_seo_text' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}

	$text = isset( $_POST['cs_seo_text'] ) ? trim( wp_kses_post( wp_unslash( $_POST['cs_seo_text'] ) ) ) : '';
	if ( '' === $text ) {
		delete_term_meta( $term_id, 'cs_seo_text' );
	} else {
		update_term_meta( $term_id, 'cs_seo_text', $text );
	}
}
add_action( 'created_product_cat', 'cs_catalog_cat_save' );
add_action( 'edited_product_cat', 'cs_catalog_cat_save' );

/**
 * Mark the page as having JavaScript before it renders, so collapsed filter
 * groups and the extra brands start hidden instead of flashing open.
 */
function cs_catalog_js_class() {
	if ( cs_is_catalog() ) {
		echo "<script>document.documentElement.classList.add('cs-js');</script>\n";
	}
}
add_action( 'wp_head', 'cs_catalog_js_class', 1 );
