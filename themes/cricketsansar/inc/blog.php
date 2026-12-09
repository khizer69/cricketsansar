<?php
/**
 * Stories (blog posts): helpers for the single story page, the "Shop the
 * story" fields and the block styles writers use in the editor.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current request is a single story.
 *
 * @return bool
 */
function cs_is_story() {
	return is_singular( 'post' ) || ( function_exists( 'cs_news_story_slug' ) && cs_news_story_slug() );
}

/**
 * Reading time in minutes, at 220 words a minute.
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function cs_story_minutes( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post ) ) ) );
	return max( 1, (int) round( $words / 220 ) );
}

/**
 * The story's main category (the first one), or null.
 *
 * @param int|WP_Post|null $post Post.
 * @return WP_Term|null
 */
function cs_story_category( $post = null ) {
	$categories = get_the_category( $post ? get_post( $post )->ID : 0 );
	return $categories ? $categories[0] : null;
}

/**
 * Initials for an avatar circle: the capitals in the name ("CricketSansar"
 * gives "CS"), otherwise the first letters of the first two words.
 *
 * @param string $name Name.
 * @return string
 */
function cs_story_initials( $name ) {
	$name = trim( wp_strip_all_tags( $name ) );
	if ( preg_match_all( '/\p{Lu}/u', $name, $caps ) && count( $caps[0] ) >= 2 ) {
		return implode( '', array_slice( $caps[0], 0, 2 ) );
	}
	$words = preg_split( '/\s+/', $name );
	$out   = '';
	foreach ( array_slice( $words, 0, 2 ) as $word ) {
		$out .= mb_substr( $word, 0, 1 );
	}
	return mb_strtoupper( $out ? $out : 'CS' );
}

/**
 * URL of all stories: the posts page (Settings > Reading), else the News page,
 * or '' when there is neither, so the story page never sends readers to
 * another site.
 *
 * @return string
 */
function cs_stories_url() {
	$posts = function_exists( 'cs_posts_page_url' ) ? cs_posts_page_url() : '';
	return $posts ? $posts : cs_page_url( 'news', '' );
}

/**
 * Story content with ids on its H2 headings, and those headings for
 * "In this story".
 *
 * @param string|null $html Ready HTML (a news site story), or null for the current post.
 * @return array{html: string, toc: array<int, array{id: string, title: string}>}
 */
function cs_story_content( $html = null ) {
	if ( null === $html ) {
		$html = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core filter.
		$html = str_replace( ']]>', ']]&gt;', $html );
	}
	$toc  = array();
	$used = array();

	$html = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $match ) use ( &$toc, &$used ) {
			$attrs = $match[1];
			$title = trim( wp_strip_all_tags( $match[2] ) );
			if ( '' === $title ) {
				return $match[0];
			}

			if ( preg_match( '/\sid=["\']([^"\']+)["\']/', $attrs, $id_match ) ) {
				$id = $id_match[1];
			} else {
				$id   = sanitize_title( $title );
				$base = $id;
				$n    = 2;
				while ( in_array( $id, $used, true ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}

			$used[] = $id;
			$toc[]  = array(
				'id'    => $id,
				'title' => $title,
			);
			return '<h2' . $attrs . '>' . $match[2] . '</h2>';
		},
		$html
	);

	return array(
		'html' => $html,
		'toc'  => $toc,
	);
}

/**
 * Share links for a story.
 *
 * @param string $url   Story URL (default: the current post).
 * @param string $title Story title (default: the current post).
 * @return array<string, array{0: string, 1: string, 2: string}> Key => label, URL, icon.
 */
function cs_story_share_links( $url = '', $title = '' ) {
	$url   = rawurlencode( $url ? $url : get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( $title ? $title : get_the_title() ) );

	return array(
		'x'        => array( __( 'Share on X', 'cricketsansar' ), 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title, 'share-x' ),
		'facebook' => array( __( 'Share on Facebook', 'cricketsansar' ), 'https://www.facebook.com/sharer/sharer.php?u=' . $url, 'share-facebook' ),
		'whatsapp' => array( __( 'Share on WhatsApp', 'cricketsansar' ), 'https://wa.me/?text=' . $title . '%20' . $url, 'share-whatsapp' ),
	);
}

/**
 * Print the share buttons (X, Facebook, WhatsApp, copy link).
 *
 * @param string $url   Story URL (default: the current post).
 * @param string $title Story title (default: the current post).
 */
function cs_story_share_buttons( $url = '', $title = '' ) {
	foreach ( cs_story_share_links( $url, $title ) as $cs_key => $cs_share ) {
		printf(
			'<a class="cs-share__btn cs-share__btn--%1$s" href="%2$s" target="_blank" rel="noopener" aria-label="%3$s">%4$s</a>',
			esc_attr( $cs_key ),
			esc_url( $cs_share[1] ),
			esc_attr( $cs_share[0] ),
			cs_get_icon( $cs_share[2] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme SVG.
		);
	}
	printf(
		'<button class="cs-share__btn" type="button" data-cs-copy-link="%1$s" aria-label="%2$s" data-cs-copied="%3$s">%4$s</button>',
		esc_url( $url ? $url : get_permalink() ),
		esc_attr__( 'Copy link', 'cricketsansar' ),
		esc_attr__( 'Link copied', 'cricketsansar' ),
		cs_get_icon( 'share-link' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme SVG.
	);
}

/* ==========================================================================
   Shop the story
   ========================================================================== */

/**
 * "Shop the story" for a story: heading, products, button.
 * Products are picked per story; without a pick, featured products are shown.
 *
 * @param int $post_id Post ID; 0 for a news site story (featured products).
 * @return array{heading: string, products: WC_Product[], label: string, url: string}
 */
function cs_story_shop( $post_id ) {
	$get = function ( $key ) use ( $post_id ) {
		if ( ! $post_id ) {
			return '';
		}
		return function_exists( 'get_field' ) ? get_field( $key, $post_id ) : get_post_meta( $post_id, $key, true );
	};

	$products = array();
	if ( function_exists( 'wc_get_product' ) ) {
		$ids = array_filter( array_map( 'absint', (array) $get( 'cs_story_products' ) ) );
		if ( ! $ids ) {
			$ids = wc_get_featured_product_ids();
			shuffle( $ids );
		}
		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );
			if ( $product && $product->is_visible() ) {
				$products[] = $product;
			}
			if ( count( $products ) >= 3 ) {
				break;
			}
		}
	}

	$heading = trim( (string) $get( 'cs_story_shop_heading' ) );
	$label   = trim( (string) $get( 'cs_story_shop_label' ) );
	$url     = trim( (string) $get( 'cs_story_shop_url' ) );

	return apply_filters(
		'cs_story_shop',
		array(
			'heading'  => $heading ? $heading : __( 'Gear the squad trains in', 'cricketsansar' ),
			'products' => $products,
			'label'    => $label ? $label : __( 'Shop All Team Gear', 'cricketsansar' ),
			'url'      => $url ? $url : cs_shop_url(),
		),
		$post_id
	);
}

/**
 * ACF fields on stories: the products, heading and button of "Shop the story".
 */
function cs_story_register_acf() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_cs_story',
			'title'    => __( 'Shop the story', 'cricketsansar' ),
			'position' => 'side',
			'fields'   => array(
				array(
					'key'           => 'field_cs_story_products',
					'name'          => 'cs_story_products',
					'label'         => __( 'Products (up to 3)', 'cricketsansar' ),
					'instructions'  => __( 'Leave empty to show featured products.', 'cricketsansar' ),
					'type'          => 'relationship',
					'post_type'     => array( 'product' ),
					'filters'       => array( 'search' ),
					'max'           => 3,
					'return_format' => 'id',
				),
				array(
					'key'         => 'field_cs_story_shop_heading',
					'name'        => 'cs_story_shop_heading',
					'label'       => __( 'Heading', 'cricketsansar' ),
					'type'        => 'text',
					'placeholder' => __( 'Gear the squad trains in', 'cricketsansar' ),
				),
				array(
					'key'         => 'field_cs_story_shop_label',
					'name'        => 'cs_story_shop_label',
					'label'       => __( 'Button text', 'cricketsansar' ),
					'type'        => 'text',
					'placeholder' => __( 'Shop All Team Gear', 'cricketsansar' ),
				),
				array(
					'key'          => 'field_cs_story_shop_url',
					'name'         => 'cs_story_shop_url',
					'label'        => __( 'Button link', 'cricketsansar' ),
					'instructions' => __( 'Leave empty to link to the shop.', 'cricketsansar' ),
					'type'         => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'cs_story_register_acf' );

/* ==========================================================================
   Related stories
   ========================================================================== */

/**
 * Up to three other stories: same category first, then the latest.
 *
 * @param int $post_id Post ID.
 * @return WP_Post[]
 */
function cs_story_related( $post_id ) {
	$args  = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$cat   = cs_story_category( $post_id );
	$posts = $cat ? get_posts( $args + array( 'cat' => $cat->term_id ) ) : array();

	if ( count( $posts ) < 3 ) {
		$args['posts_per_page'] = 3 - count( $posts );
		$args['post__not_in']   = array_merge( array( $post_id ), wp_list_pluck( $posts, 'ID' ) );
		$posts                  = array_merge( $posts, get_posts( $args ) );
	}

	return $posts;
}

/* ==========================================================================
   Block styles for writers
   ========================================================================== */

/**
 * Styles in the editor's block "Styles" panel:
 * - Group "Grey panel": the "Squad at a glance" box.
 * - Columns "Stat boxes": white boxes with a big red number and a label.
 */
function cs_story_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'cs-panel',
			'label' => __( 'Grey panel', 'cricketsansar' ),
		)
	);
	register_block_style(
		'core/columns',
		array(
			'name'  => 'cs-stats',
			'label' => __( 'Stat boxes', 'cricketsansar' ),
		)
	);
}
add_action( 'init', 'cs_story_block_styles' );

/**
 * Styles and script for the single story page.
 */
function cs_story_assets() {
	if ( ! cs_is_story() ) {
		return;
	}
	wp_enqueue_style( 'cs-blog', get_theme_file_uri( 'assets/css/blog.css' ), array( 'cs-style' ), CS_VERSION );
	wp_enqueue_script( 'cs-blog', get_theme_file_uri( 'assets/js/blog.js' ), array(), CS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'cs_story_assets', 30 );
