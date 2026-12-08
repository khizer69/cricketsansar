<?php
/**
 * Live search for the header search bar: a REST endpoint that returns
 * matching products, product categories and blog posts.
 *
 * GET /wp-json/cs/v1/search?q=bat
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the endpoint.
 */
function cs_search_register_route() {
	register_rest_route(
		'cs/v1',
		'/search',
		array(
			'methods'             => 'GET',
			'callback'            => 'cs_search_rest',
			'permission_callback' => '__return_true',
			'args'                => array(
				'q' => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'cs_search_register_route' );

/**
 * URL of the full results page for a search.
 *
 * @param string $query     Search text.
 * @param string $post_type product or post.
 * @return string
 */
function cs_search_results_url( $query, $post_type ) {
	return add_query_arg(
		array(
			's'         => rawurlencode( $query ),
			'post_type' => $post_type,
		),
		home_url( '/' )
	);
}

/**
 * Search results for the dropdown.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function cs_search_rest( $request ) {
	$query = trim( (string) $request->get_param( 'q' ) );
	$query = function_exists( 'mb_substr' ) ? mb_substr( $query, 0, 80 ) : substr( $query, 0, 80 );

	$data = array(
		'query'      => $query,
		'products'   => array(),
		'categories' => array(),
		'posts'      => array(),
		'counts'     => array(
			'products' => 0,
			'posts'    => 0,
		),
		'links'      => array(
			'products' => cs_search_results_url( $query, 'product' ),
			'posts'    => cs_search_results_url( $query, 'post' ),
		),
	);

	if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $query ) : strlen( $query ) ) < 2 ) {
		return rest_ensure_response( $data );
	}

	// Products.
	if ( post_type_exists( 'product' ) && function_exists( 'wc_get_product' ) ) {
		$tax_query = array();
		if ( taxonomy_exists( 'product_visibility' ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-search' ),
				'operator' => 'NOT IN',
			);
		}
		$products = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				's'              => $query,
				'posts_per_page' => 5,
				'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			)
		);

		$data['counts']['products'] = (int) $products->found_posts;
		foreach ( $products->posts as $post ) {
			$product = wc_get_product( $post );
			if ( ! $product ) {
				continue;
			}
			$price              = function_exists( 'cs_product_price_parts' ) ? cs_product_price_parts( $product ) : array( 'price' => $product->get_price_html(), 'regular' => '' );
			$image              = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_gallery_thumbnail' );
			$data['products'][] = array(
				'title'    => html_entity_decode( $product->get_name(), ENT_QUOTES, 'UTF-8' ),
				'url'      => $product->get_permalink(),
				'image'    => $image ? $image : wc_placeholder_img_src( 'woocommerce_gallery_thumbnail' ),
				'category' => function_exists( 'cs_product_first_category' ) ? html_entity_decode( cs_product_first_category( $product ), ENT_QUOTES, 'UTF-8' ) : '',
				'price'    => trim( html_entity_decode( wp_strip_all_tags( $price['price'] ), ENT_QUOTES, 'UTF-8' ) ),
				'was'      => trim( html_entity_decode( wp_strip_all_tags( $price['regular'] ), ENT_QUOTES, 'UTF-8' ) ),
				'inStock'  => $product->is_in_stock(),
			);
		}
	}

	// Product categories whose name matches.
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'name__like' => $query,
				'hide_empty' => true,
				'number'     => 4,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$link = get_term_link( $term );
				if ( is_wp_error( $link ) ) {
					continue;
				}
				$parent               = $term->parent ? get_term( $term->parent, 'product_cat' ) : null;
				$data['categories'][] = array(
					'title'  => html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ),
					'url'    => $link,
					'parent' => $parent instanceof WP_Term ? html_entity_decode( $parent->name, ENT_QUOTES, 'UTF-8' ) : '',
					'count'  => function_exists( 'cs_collections_count' ) ? cs_collections_count( $term ) : (int) $term->count,
				);
			}
		}
	}

	// Blog posts.
	$posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			's'                   => $query,
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		)
	);

	$data['counts']['posts'] = (int) $posts->found_posts;
	foreach ( $posts->posts as $post ) {
		$image           = get_the_post_thumbnail_url( $post, 'thumbnail' );
		$data['posts'][] = array(
			'title' => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'url'   => get_permalink( $post ),
			'image' => $image ? $image : '',
			'date'  => get_the_date( '', $post ),
		);
	}

	$response = rest_ensure_response( $data );
	$response->header( 'Cache-Control', 'public, max-age=60' );
	return $response;
}

/**
 * Settings for the live search script.
 */
function cs_search_script_data() {
	wp_localize_script(
		'cs-main',
		'csSearch',
		array(
			'endpoint' => esc_url_raw( rest_url( 'cs/v1/search' ) ),
			'i18n'     => array(
				'products'   => __( 'Products', 'cricketsansar' ),
				'categories' => __( 'Categories', 'cricketsansar' ),
				'posts'      => __( 'From the blog', 'cricketsansar' ),
				/* translators: %s: number of products. */
				'allProducts' => __( 'See all %s products', 'cricketsansar' ),
				/* translators: %s: number of posts. */
				'allPosts'   => __( 'See all %s posts', 'cricketsansar' ),
				/* translators: %s: search text. */
				'none'       => __( 'No results for "%s"', 'cricketsansar' ),
				'noneHint'   => __( 'Check the spelling or try a shorter word, like bat or gloves.', 'cricketsansar' ),
				'loading'    => __( 'Searching...', 'cricketsansar' ),
				'inStock'    => __( 'In stock', 'cricketsansar' ),
				'outOfStock' => __( 'Out of stock', 'cricketsansar' ),
				/* translators: %s: number of results. */
				'results'    => __( '%s results', 'cricketsansar' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cs_search_script_data', 20 );
