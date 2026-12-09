<?php
/**
 * Cricket Sansar theme functions.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CS_VERSION', '0.8.10' );

require_once get_template_directory() . '/inc/home.php';
require_once get_template_directory() . '/inc/collections.php';
require_once get_template_directory() . '/inc/term-fields.php';
require_once get_template_directory() . '/inc/brand.php';
require_once get_template_directory() . '/inc/catalog.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/product.php';
require_once get_template_directory() . '/inc/cart-drawer.php';
require_once get_template_directory() . '/inc/size-guide.php';
require_once get_template_directory() . '/inc/about.php';
require_once get_template_directory() . '/inc/contact.php';
require_once get_template_directory() . '/inc/checkout.php';
require_once get_template_directory() . '/inc/blog.php';
require_once get_template_directory() . '/inc/account.php';
require_once get_template_directory() . '/inc/newsfeed.php';
require_once get_template_directory() . '/inc/newspage.php';

/**
 * Theme setup.
 */
function cs_setup() {
	load_theme_textdomain( 'cricketsansar', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'        => __( 'Primary menu', 'cricketsansar' ),
			'footer_shop'    => __( 'Footer: Shop', 'cricketsansar' ),
			'footer_help'    => __( 'Footer: Help', 'cricketsansar' ),
			'footer_account' => __( 'Footer: Your account', 'cricketsansar' ),
			'footer_company' => __( 'Footer: Cricket Sansar', 'cricketsansar' ),
			'footer_legal'   => __( 'Footer: Legal', 'cricketsansar' ),
		)
	);
}
add_action( 'after_setup_theme', 'cs_setup' );

/**
 * Enqueue styles and scripts.
 */
function cs_enqueue_assets() {
	wp_enqueue_style(
		'cs-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700&display=swap',
		array(),
		null
	);

	// Devanagari glyphs for the rupee sign (रु), subset to just those letters.
	wp_enqueue_style(
		'cs-fonts-devanagari',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap&text=' . rawurlencode( 'रु' ),
		array(),
		null
	);

	wp_enqueue_style( 'cs-style', get_stylesheet_uri(), array( 'cs-fonts', 'cs-fonts-devanagari' ), CS_VERSION );

	$cs_collections = is_page_template( 'page-templates/template-all-collections.php' );
	$cs_about       = is_page_template( 'page-templates/template-about.php' );
	$cs_brand       = taxonomy_exists( 'product_brand' ) && cs_is_brand_page();
	$cs_catalog     = cs_is_catalog();

	// Parts shared by several pages: product card, Trust Strip and Shop by Brand.
	if ( is_front_page() || $cs_collections || $cs_about || $cs_brand || $cs_catalog ) {
		wp_enqueue_style( 'cs-common', get_theme_file_uri( 'assets/css/common.css' ), array( 'cs-style' ), CS_VERSION );
	}

	if ( is_front_page() ) {
		wp_enqueue_style( 'cs-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'cs-common' ), CS_VERSION );
	}

	if ( $cs_collections ) {
		wp_enqueue_style( 'cs-collections', get_theme_file_uri( 'assets/css/collections.css' ), array( 'cs-common' ), CS_VERSION );
	}

	// About: section headings and Fans in CS Gear (home), and the page itself.
	if ( $cs_about ) {
		wp_enqueue_style( 'cs-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'cs-common' ), CS_VERSION );
		wp_enqueue_style( 'cs-about', get_theme_file_uri( 'assets/css/about.css' ), array( 'cs-home' ), CS_VERSION );
	}

	if ( cs_is_contact_page() ) {
		wp_enqueue_style( 'cs-contact', get_theme_file_uri( 'assets/css/contact.css' ), array( 'cs-style' ), CS_VERSION );
		wp_enqueue_script( 'cs-contact', get_theme_file_uri( 'assets/js/contact.js' ), array(), CS_VERSION, true );
	}

	if ( $cs_brand ) {
		wp_enqueue_style( 'cs-brand', get_theme_file_uri( 'assets/css/brand.css' ), array( 'cs-common' ), CS_VERSION );
	}

	// Product page: card styles (common), Make It Yours and Fans in CS Gear
	// sections (home), and the page itself.
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'cs-common', get_theme_file_uri( 'assets/css/common.css' ), array( 'cs-style' ), CS_VERSION );
		wp_enqueue_style( 'cs-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'cs-common' ), CS_VERSION );
		wp_enqueue_style( 'cs-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'cs-home' ), CS_VERSION );
		wp_enqueue_script( 'cs-product', get_theme_file_uri( 'assets/js/product.js' ), array(), CS_VERSION, true );
	}

	if ( $cs_catalog ) {
		wp_enqueue_style( 'cs-catalog', get_theme_file_uri( 'assets/css/catalog.css' ), array( 'cs-common' ), CS_VERSION );
		wp_enqueue_script( 'cs-catalog', get_theme_file_uri( 'assets/js/catalog.js' ), array(), CS_VERSION, true );
	}

	$js = get_template_directory() . '/assets/js/main.js';
	if ( file_exists( $js ) ) {
		wp_enqueue_script(
			'cs-main',
			get_template_directory_uri() . '/assets/js/main.js',
			array(),
			CS_VERSION,
			true
		);
	}

	// Keeps the header cart count live after AJAX add to cart.
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}
add_action( 'wp_enqueue_scripts', 'cs_enqueue_assets' );

/**
 * Scroll animations: mark the page before it renders so sections and cards
 * start hidden (no flash), unless the visitor prefers reduced motion. The
 * reveal itself is in main.js; if that script never runs, everything is
 * shown after 3 seconds. Not used on cart, checkout and account pages.
 */
function cs_motion_head_script() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return;
	}
	?>
	<script>
	( function ( d ) {
		if ( ! ( 'IntersectionObserver' in window ) || ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) ) {
			return;
		}
		d.documentElement.classList.add( 'cs-anim' );
		window.setTimeout( function () {
			if ( ! d.documentElement.classList.contains( 'cs-anim-ready' ) ) {
				d.documentElement.classList.remove( 'cs-anim' );
			}
		}, 3000 );
	}( document ) );
	</script>
	<?php
}
add_action( 'wp_head', 'cs_motion_head_script', 1 );

/**
 * Product category IDs of the current page and their parents: the category
 * being viewed, or the categories of the product being viewed.
 *
 * @return int[]
 */
function cs_current_category_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$ids = array();
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return $ids;
	}

	$terms  = array();
	$object = get_queried_object();
	if ( $object instanceof WP_Term && 'product_cat' === $object->taxonomy ) {
		$terms[] = (int) $object->term_id;
	} elseif ( is_singular( 'product' ) ) {
		$terms = wp_get_post_terms( get_queried_object_id(), 'product_cat', array( 'fields' => 'ids' ) );
		$terms = is_wp_error( $terms ) ? array() : $terms;
	}

	foreach ( $terms as $term_id ) {
		$ids[] = (int) $term_id;
		$ids   = array_merge( $ids, array_map( 'intval', get_ancestors( $term_id, 'product_cat', 'taxonomy' ) ) );
	}

	$ids = array_unique( $ids );
	return $ids;
}

/**
 * Product category IDs the current page is directly in: the category being
 * viewed, or the categories of the product being viewed (no parents).
 *
 * @return int[]
 */
function cs_current_category_ids_exact() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$ids = array();
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return $ids;
	}

	$object = get_queried_object();
	if ( $object instanceof WP_Term && 'product_cat' === $object->taxonomy ) {
		$ids = array( (int) $object->term_id );
	} elseif ( is_singular( 'product' ) ) {
		$terms = wp_get_post_terms( get_queried_object_id(), 'product_cat', array( 'fields' => 'ids' ) );
		$ids   = is_wp_error( $terms ) ? array() : array_map( 'intval', $terms );
	}

	return $ids;
}

/**
 * Whether a mega menu row is the category of the current page.
 *
 * @param object $item Menu item.
 * @return bool
 */
function cs_nav_item_is_current_category( $item ) {
	if ( ! empty( $item->current ) ) {
		return true;
	}
	return cs_nav_item_in_current_section( $item, cs_current_category_ids_exact() );
}

/**
 * Whether a top level menu item is the section of the current page, for
 * example Bats on a sub-category of Bats or on a bat's product page.
 *
 * @param object $item    Menu item.
 * @param int[]  $current Category IDs to match (default: the current page and its parents).
 * @return bool
 */
function cs_nav_item_in_current_section( $item, $current = null ) {
	$current = null === $current ? cs_current_category_ids() : $current;
	if ( ! $current ) {
		return false;
	}

	if ( isset( $item->object, $item->object_id ) && 'product_cat' === $item->object ) {
		return in_array( (int) $item->object_id, $current, true );
	}

	// Fallback menu items only have a URL: compare it with the category links.
	$url = isset( $item->url ) ? untrailingslashit( strtok( (string) $item->url, '?#' ) ) : '';
	if ( '' === $url ) {
		return false;
	}
	foreach ( $current as $term_id ) {
		$link = get_term_link( $term_id, 'product_cat' );
		if ( ! is_wp_error( $link ) && untrailingslashit( $link ) === $url ) {
			return true;
		}
	}
	return false;
}

/**
 * Whether the current page is a brand archive (and not a category filtered
 * by brand).
 *
 * @return bool
 */
function cs_is_brand_page() {
	$object = get_queried_object();
	return $object instanceof WP_Term && 'product_brand' === $object->taxonomy;
}

/**
 * Show NPR prices with the rupee sign used in the design.
 *
 * @param string $symbol   Currency symbol.
 * @param string $currency Currency code.
 * @return string
 */
function cs_currency_symbol( $symbol, $currency ) {
	return 'NPR' === $currency ? 'रु' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'cs_currency_symbol', 10, 2 );

/* ==========================================================================
   Icons
   ========================================================================== */

/**
 * Inline SVG markup for every icon in the design, exported from Figma.
 *
 * @return array<string, string>
 */
function cs_icon_svgs() {
	return array(
		'search' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M15 9.16667C15 12.3883 12.3883 15 9.16667 15C5.94501 15 3.33333 12.3883 3.33333 9.16667C3.33333 5.94501 5.94501 3.33333 9.16667 3.33333C12.3883 3.33333 15 5.94501 15 9.16667Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> <path d="M16.6667 16.6667L13.75 13.75" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'bag' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M5 8H19L18 20H6L5 8Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> <path d="M9 8V6C9 5.20435 9.31607 4.44129 9.87868 3.87868C10.4413 3.31607 11.2044 3 12 3C12.7956 3 13.5587 3.31607 14.1213 3.87868C14.6839 4.44129 15 5.20435 15 6V8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'flag' => '<svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <g> <path d="M1 1V19ZM1 1L14 9H5L14 18H1" fill="#C8102E"/> <path d="M1 19V1L14 9H5L14 18H1" stroke-width="1.4" stroke-linejoin="round" stroke="#0B1033"/> </g> </g> </svg>',
		'chevron-down' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.5 5.25L7 8.75L10.5 5.25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'arrow-right-red' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.33333 8H12.6667M8.66667 12L12.6667 8L8.66667 4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'arrow-right-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.75 9H14.25M9.75 13.5L14.25 9L9.75 4.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'tag' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M12.8333 3.66667L18.3333 9.16667L10.0833 17.4167L4.58333 11.9167L12.8333 3.66667Z" stroke-width="1.55833" stroke-linejoin="round" stroke="#C8102E"/> </g> </svg>',
		'arrow-right-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.33333 8H12.6667M8.66667 12L12.6667 8L8.66667 4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'arrow-right-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.16667 10H15.8333M10.8333 15L15.8333 10L10.8333 5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'perk-truck' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M10.5 7.5V5.25H2.25V12H10.5M10.5 7.5V12M10.5 7.5H13.5L15.75 9.75V12H10.5" stroke-width="1.275" stroke-linejoin="round" stroke="#C8102E"/> </g> </svg>',
		'perk-shield' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M9 2.25L14.25 4.5V8.25C14.25 11.625 12 14.25 9 15.75C6 14.25 3.75 11.625 3.75 8.25V4.5L9 2.25Z" stroke-width="1.275" stroke-linejoin="round" stroke="#C8102E"/> </g> </svg>',
		'perk-chat' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M9 2.25C7.81476 2.24924 6.65022 2.56058 5.62348 3.1527C4.59675 3.74483 3.74403 4.59687 3.15108 5.62313C2.55813 6.64938 2.24586 7.81368 2.24567 8.99892C2.24548 10.1842 2.55738 11.3486 3.15 12.375L2.25 15.75L5.7 14.85C6.59948 15.3677 7.6062 15.6709 8.64194 15.7363C9.67768 15.8016 10.7145 15.6273 11.6719 15.2267C12.6293 14.8262 13.4815 14.2103 14.1622 13.427C14.8429 12.6436 15.3337 11.7138 15.5967 10.7098C15.8596 9.70591 15.8875 8.65486 15.6782 7.63839C15.4689 6.62191 15.0281 5.66739 14.3899 4.84899C13.7518 4.03059 12.9335 3.37036 11.9987 2.9196C11.0639 2.46885 10.0377 2.23971 9 2.25Z" stroke-width="1.275" stroke-linejoin="round" stroke="#C8102E"/> </g> </svg>',
		'menu' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.66667 6.41667H18.3333M3.66667 11H18.3333M3.66667 15.5833H12.8333" stroke-width="1.83333" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'search-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M16.0417 10.0833C16.0417 13.374 13.374 16.0417 10.0833 16.0417C6.79264 16.0417 4.125 13.374 4.125 10.0833C4.125 6.79264 6.79264 4.125 10.0833 4.125C13.374 4.125 16.0417 6.79264 16.0417 10.0833Z" stroke-width="1.74167" stroke="currentColor"/> <path d="M14.6667 14.6667L18.3333 18.3333" stroke-width="1.74167" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'user-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M14.2083 7.33333C14.2083 9.10525 12.7719 10.5417 11 10.5417C9.22809 10.5417 7.79167 9.10525 7.79167 7.33333C7.79167 5.56142 9.22809 4.125 11 4.125C12.7719 4.125 14.2083 5.56142 14.2083 7.33333Z" stroke-width="1.74167" stroke="currentColor"/> <path d="M4.58333 18.3333C5.5 15.125 8.06667 13.2917 11 13.2917C13.9333 13.2917 16.5 15.125 17.4167 18.3333" stroke-width="1.74167" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'bag-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M4.58333 7.33333H17.4167L16.5 18.3333H5.5L4.58333 7.33333Z" stroke-width="1.74167" stroke-linejoin="round" stroke="currentColor"/> <path d="M8.25 7.33333V6.41667C8.25 5.68732 8.53973 4.98785 9.05546 4.47212C9.57118 3.9564 10.2707 3.66667 11 3.66667C11.7293 3.66667 12.4288 3.9564 12.9445 4.47212C13.4603 4.98785 13.75 5.68732 13.75 6.41667V7.33333" stroke-width="1.74167" stroke="currentColor"/> </g> </svg>',
		'plus' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M4 8H12M8 4V12" stroke-width="1.33333" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'close' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M4.5 4.5L13.5 13.5M13.5 4.5L4.5 13.5" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'search-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M13.125 8.25C13.125 10.9424 10.9424 13.125 8.25 13.125C5.55761 13.125 3.375 10.9424 3.375 8.25C3.375 5.55761 5.55761 3.375 8.25 3.375C10.9424 3.375 13.125 5.55761 13.125 8.25Z" stroke-width="1.425" stroke="#6B6685"/> <path d="M12 12L15 15" stroke-width="1.425" stroke-linecap="round" stroke="#6B6685"/> </g> </svg>',
		'chevron-right' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M6.75 4.5L11.25 9L6.75 13.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'user-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M12.9167 6.66667C12.9167 8.2775 11.6108 9.58333 10 9.58333C8.38917 9.58333 7.08333 8.2775 7.08333 6.66667C7.08333 5.05584 8.38917 3.75 10 3.75C11.6108 3.75 12.9167 5.05584 12.9167 6.66667Z" stroke-width="1.5" stroke="currentColor"/> <path d="M4.16667 16.6667C5 13.75 7.33333 12.0833 10 12.0833C12.6667 12.0833 15 13.75 15.8333 16.6667" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/> </g> </svg>',
		'truck-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M11.6667 8.33333V5.83333H2.5V13.3333H11.6667M11.6667 8.33333V13.3333M11.6667 8.33333H15L17.5 10.8333V13.3333H11.6667" stroke-width="1.41667" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'help-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M10 2.5C8.68307 2.49916 7.38913 2.84509 6.24831 3.50301C5.1075 4.16092 4.16003 5.10763 3.5012 6.24792C2.84237 7.3882 2.4954 8.68186 2.49519 9.9988C2.49498 11.3157 2.84153 12.6095 3.5 13.75L2.5 17.5L6.33333 16.5C7.33275 17.0752 8.45133 17.4122 9.60216 17.4848C10.753 17.5574 11.905 17.3636 12.9688 16.9186C14.0326 16.4736 14.9794 15.7893 15.7357 14.9188C16.4921 14.0484 17.0375 13.0153 17.3296 11.8998C17.6218 10.7843 17.6528 9.61651 17.4202 8.4871C17.1877 7.35768 16.6979 6.2971 15.9888 5.38776C15.2797 4.47843 14.3705 3.74484 13.3319 3.244C12.2932 2.74316 11.1531 2.48857 10 2.5Z" stroke-width="1.5" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'back' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M11.25 4.5L6.75 9L11.25 13.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/> </g> </svg>',
		'chevron-right-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M6 4L10 8L6 12" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" stroke="#6B6685"/> </g> </svg>',
		'x' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M16.6304 0C7.44602 0 0 7.44602 0 16.6304C0 25.8149 7.44602 33.2609 16.6304 33.2609C25.8149 33.2609 33.2609 25.8149 33.2609 16.6304C33.2609 7.44602 25.8149 0 16.6304 0Z" fill="white"/> <path d="M18.4492 15.1252L25.5685 6.84966H23.8815L17.6998 14.0353L12.7625 6.84966H7.06793L14.5341 17.7155L7.06793 26.3938H8.75508L15.2831 18.8055L20.4972 26.3938H26.1918L18.4488 15.1252H18.4492ZM9.36296 8.11973H11.9543L23.8822 25.1815H21.2909L9.36296 8.11973Z" fill="#16181F"/> </g> </svg>',
		'instagram' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M16.6314 19.262C18.0828 19.262 19.2594 18.0854 19.2594 16.634C19.2594 15.1826 18.0828 14.0059 16.6314 14.0059C15.18 14.0059 14.0033 15.1826 14.0033 16.634C14.0033 18.0854 15.18 19.262 16.6314 19.262Z" fill="white"/> <path d="M19.9906 9.98865H13.2684C12.3979 9.98865 11.563 10.3345 10.9474 10.95C10.3319 11.5656 9.98606 12.4005 9.98606 13.271V19.991C9.98606 20.8615 10.3319 21.6964 10.9474 22.3119C11.563 22.9275 12.3979 23.2733 13.2684 23.2733H19.9906C20.8611 23.2733 21.696 22.9275 22.3115 22.3119C22.9271 21.6964 23.2729 20.8615 23.2729 19.991V13.2688C23.2723 12.3986 22.9262 11.5643 22.3108 10.9493C21.6953 10.3342 20.8607 9.98865 19.9906 9.98865ZM16.6295 20.9319C15.7785 20.9324 14.9466 20.6804 14.2388 20.208C13.531 19.7355 12.9793 19.0638 12.6534 18.2777C12.3274 17.4917 12.2419 16.6266 12.4077 15.7919C12.5734 14.9573 12.983 14.1905 13.5845 13.5887C14.1861 12.9868 14.9526 12.5769 15.7872 12.4107C16.6218 12.2445 17.4869 12.3296 18.2731 12.6551C19.0593 12.9807 19.7313 13.5321 20.2041 14.2396C20.677 14.9471 20.9293 15.7789 20.9293 16.6299C20.9282 17.7701 20.4748 18.8634 19.6688 19.6698C18.8627 20.4763 17.7697 20.9302 16.6295 20.9319ZM20.9556 13.3913C20.7451 13.3918 20.5391 13.3297 20.3639 13.213C20.1887 13.0963 20.0521 12.9303 19.9713 12.7358C19.8905 12.5414 19.8693 12.3274 19.9102 12.1209C19.9512 11.9144 20.0525 11.7247 20.2014 11.5759C20.3503 11.427 20.54 11.3257 20.7465 11.2847C20.953 11.2437 21.167 11.265 21.3614 11.3458C21.5558 11.4265 21.7219 11.5632 21.8385 11.7384C21.9552 11.9136 22.0173 12.1195 22.0169 12.33C22.0163 12.6113 21.9043 12.8809 21.7054 13.0798C21.5065 13.2788 21.2369 13.3908 20.9556 13.3913Z" fill="white"/> <path d="M16.6304 0C13.3413 0 10.1259 0.975358 7.39107 2.80273C4.65621 4.63011 2.52464 7.22743 1.26592 10.2662C0.00720567 13.3051 -0.322132 16.6489 0.319557 19.8749C0.961246 23.1009 2.54514 26.0641 4.87095 28.3899C7.19676 30.7157 10.16 32.2996 13.386 32.9413C16.612 33.583 19.9558 33.2537 22.9946 31.995C26.0334 30.7362 28.6308 28.6047 30.4581 25.8698C32.2855 23.135 33.2609 19.9196 33.2609 16.6304C33.2609 12.2198 31.5087 7.98975 28.3899 4.87094C25.2711 1.75213 21.0411 0 16.6304 0ZM24.9457 19.9915C24.9445 21.3051 24.4222 22.5645 23.4934 23.4933C22.5645 24.4222 21.3051 24.9445 19.9915 24.9457H13.2693C11.956 24.9439 10.6969 24.4214 9.76817 23.4927C8.83947 22.564 8.31696 21.3049 8.31522 19.9915V13.2693C8.31696 11.956 8.83947 10.6969 9.76817 9.76816C10.6969 8.83946 11.956 8.31696 13.2693 8.31522H19.9915C21.3049 8.31696 22.564 8.83946 23.4927 9.76816C24.4214 10.6969 24.9439 11.956 24.9457 13.2693V19.9915Z" fill="white"/> </g> </svg>',
		'youtube' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M14.6426 13.4447L19.8308 16.6307L14.6426 19.8189V13.4447Z" fill="white"/> <path d="M16.6304 0C13.3413 0 10.1259 0.975358 7.39107 2.80273C4.65621 4.63011 2.52464 7.22743 1.26592 10.2662C0.00720567 13.3051 -0.322132 16.6489 0.319557 19.8749C0.961246 23.1009 2.54514 26.0641 4.87095 28.3899C7.19676 30.7157 10.16 32.2996 13.386 32.9413C16.612 33.583 19.9558 33.2537 22.9946 31.995C26.0334 30.7362 28.6308 28.6047 30.4581 25.8698C32.2855 23.135 33.2609 19.9196 33.2609 16.6304C33.2609 12.2198 31.5087 7.98975 28.3899 4.87094C25.2711 1.75213 21.0411 0 16.6304 0ZM24.5562 20.6327C24.2235 21.6546 23.1229 22.276 22.1097 22.4183C18.4671 22.8056 14.7937 22.8056 11.1512 22.4183C10.138 22.276 9.03734 21.6546 8.70473 20.6327C8.18614 17.9905 8.18614 15.2726 8.70473 12.6304C9.03734 11.5975 10.138 10.987 11.1599 10.8448C14.8025 10.4575 18.4759 10.4575 22.1185 10.8448C23.1316 10.987 24.2323 11.6063 24.5649 12.6304C25.0806 15.2732 25.0776 17.991 24.5562 20.6327Z" fill="white"/> </g> </svg>',
		'facebook' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M16.6304 0C13.3413 0 10.1259 0.975358 7.39107 2.80273C4.65621 4.63011 2.52464 7.22743 1.26592 10.2662C0.00720567 13.3051 -0.322132 16.6489 0.319557 19.8749C0.961246 23.1009 2.54514 26.0641 4.87095 28.3899C7.19676 30.7157 10.16 32.2996 13.386 32.9413C16.612 33.583 19.9558 33.2537 22.9946 31.995C26.0334 30.7362 28.6308 28.6047 30.4581 25.8698C32.2855 23.135 33.2609 19.9196 33.2609 16.6304C33.2609 12.2198 31.5087 7.98975 28.3899 4.87094C25.2711 1.75213 21.0411 0 16.6304 0ZM20.8449 15.0549L20.5692 17.3722C20.5573 17.4798 20.506 17.5791 20.4252 17.651C20.3444 17.723 20.2398 17.7624 20.1316 17.7617H17.7245V24.6327C17.7251 24.7148 17.6933 24.7937 17.6359 24.8523C17.5785 24.911 17.5002 24.9445 17.4182 24.9457H14.9674C14.9266 24.9451 14.8863 24.9365 14.8488 24.9203C14.8113 24.9042 14.7774 24.8808 14.749 24.8516C14.7205 24.8223 14.6981 24.7877 14.683 24.7498C14.6679 24.7119 14.6605 24.6714 14.661 24.6306L14.6742 17.7617H12.8514C12.7353 17.7617 12.624 17.7156 12.5419 17.6336C12.4599 17.5515 12.4138 17.4402 12.4138 17.3241V15.009C12.4138 14.8929 12.4599 14.7816 12.5419 14.6995C12.624 14.6174 12.7353 14.5713 12.8514 14.5713H14.661V12.3262C14.661 9.72881 16.2081 8.31522 18.4685 8.31522H20.322C20.438 8.31522 20.5493 8.36133 20.6314 8.4434C20.7135 8.52547 20.7596 8.63679 20.7596 8.75286V10.7026C20.7596 10.8186 20.7135 10.9299 20.6314 11.012C20.5493 11.0941 20.438 11.1402 20.322 11.1402H19.1863C17.9565 11.1599 17.7245 11.7485 17.7245 12.6282V14.5648H20.4204C20.4815 14.5662 20.5416 14.5803 20.5968 14.6063C20.6521 14.6323 20.7013 14.6696 20.7413 14.7158C20.7813 14.7619 20.8112 14.816 20.829 14.8744C20.8469 14.9328 20.8523 14.9943 20.8449 15.0549Z" fill="white"/> </g> </svg>',
		'visa' => '<svg width="36.8985" height="11.9167" viewBox="0 0 36.8985 11.9167" fill="none" xmlns="http://www.w3.org/2000/svg"> <g clip-path="url(#clip0_0_119)"> <path d="M14.0091 0.212167L9.17849 11.7368H6.02675L3.64987 2.53831C3.50535 1.97253 3.38082 1.76498 2.94112 1.52667C2.22467 1.1377 1.04084 0.773331 0 0.545791L0.0707221 0.212167H5.14426C5.47581 0.211834 5.79655 0.330034 6.04859 0.545428C6.30064 0.760823 6.46738 1.05922 6.51873 1.38677L7.77481 8.05617L10.8774 0.212167H14.0091ZM26.3593 7.97468C26.3716 4.9321 22.1529 4.76451 22.1821 3.40542C22.1914 2.99185 22.5849 2.55215 23.4459 2.43991C24.4549 2.34408 25.4711 2.52256 26.387 2.95649L26.9097 0.511966C26.018 0.176721 25.0735 0.00334641 24.1208 0C21.1736 0 19.0996 1.56818 19.0811 3.8113C19.0627 5.4702 20.5617 6.3942 21.6917 6.94767C22.854 7.51191 23.2445 7.87475 23.2383 8.37903C23.2307 9.1539 22.3128 9.49367 21.4549 9.5075C19.9559 9.53057 19.0873 9.10316 18.3923 8.7803L17.8527 11.3048C18.5492 11.6246 19.8345 11.9044 21.1674 11.9167C24.2992 11.9167 26.3486 10.37 26.3593 7.97468ZM34.1403 11.7368H36.8985L34.4924 0.212167H31.9464C31.6743 0.209646 31.4078 0.288913 31.1814 0.439689C30.955 0.590466 30.779 0.805795 30.6765 1.05776L26.2041 11.7368H29.3343L29.9569 10.0149H33.7821L34.1403 11.7368ZM30.8148 7.65336L32.383 3.32547L33.287 7.65336H30.8148ZM18.2694 0.212167L15.8048 11.7368H12.8222L15.2898 0.212167H18.2694Z" fill="#1434CB"/> </g> <defs> <clipPath id="clip0_0_119"> <rect width="36.8985" height="11.9167" fill="white"/> </clipPath> </defs> </svg>',
		'mastercard' => '<svg width="33.5842" height="26.0822" viewBox="0 0 33.5842 26.0822" fill="none" xmlns="http://www.w3.org/2000/svg"> <g clip-path="url(#clip0_0_113)"> <path d="M6.08701 26.0251V24.2941C6.08701 23.632 5.68367 23.1984 4.99129 23.1984C4.64509 23.1984 4.26865 23.3127 4.00984 23.6891C3.80817 23.3732 3.51912 23.1984 3.08554 23.1984C2.79648 23.1984 2.50742 23.2858 2.27887 23.6017V23.2555H1.67387V26.0251H2.27887V24.4958C2.27887 24.0051 2.53767 23.7731 2.94101 23.7731C3.34434 23.7731 3.54601 24.0319 3.54601 24.4958V26.0251H4.15101V24.4958C4.15101 24.0051 4.44006 23.7731 4.81315 23.7731C5.21648 23.7731 5.41815 24.0319 5.41815 24.4958V26.0251H6.08701ZM15.0612 23.2555H14.0797V22.4186H13.4747V23.2555H12.9269V23.8034H13.4747V25.0739C13.4747 25.7091 13.7335 26.0822 14.4259 26.0822C14.6847 26.0822 14.9738 25.9948 15.1755 25.8806L15.0007 25.3596C14.8259 25.4739 14.6242 25.5041 14.4797 25.5041C14.1906 25.5041 14.0764 25.3293 14.0764 25.0436V23.8034H15.0578V23.2555H15.0612ZM20.197 23.195C19.8508 23.195 19.6188 23.3698 19.4743 23.5984V23.2522H18.8693V26.0217H19.4743V24.4622C19.4743 24.0017 19.676 23.7395 20.0524 23.7395C20.1667 23.7395 20.3112 23.7698 20.4289 23.7967L20.6036 23.2186C20.4826 23.195 20.3112 23.195 20.197 23.195ZM12.4361 23.4841C12.1471 23.2824 11.7438 23.195 11.3102 23.195C10.6178 23.195 10.1573 23.5412 10.1573 24.0891C10.1573 24.5496 10.5035 24.8117 11.1085 24.8958L11.3976 24.926C11.7135 24.9831 11.8883 25.0705 11.8883 25.2151C11.8883 25.4167 11.6564 25.5613 11.253 25.5613C10.8497 25.5613 10.5304 25.4167 10.3287 25.2722L10.0397 25.7327C10.3556 25.9646 10.7892 26.0789 11.2228 26.0789C12.0295 26.0789 12.4933 25.7024 12.4933 25.1848C12.4933 24.6941 12.1168 24.4353 11.5421 24.3479L11.253 24.3176C10.9942 24.2874 10.7926 24.2303 10.7926 24.0588C10.7926 23.8572 10.9942 23.7429 11.3135 23.7429C11.6597 23.7429 12.0059 23.8874 12.1807 23.9748L12.4361 23.4841ZM28.5325 23.195C28.1863 23.195 27.9544 23.3698 27.8099 23.5984V23.2522H27.2049V26.0217H27.8099V24.4622C27.8099 24.0017 28.0115 23.7395 28.388 23.7395C28.5023 23.7395 28.6468 23.7698 28.7644 23.7967L28.9392 23.2253C28.8216 23.195 28.6501 23.195 28.5325 23.195ZM20.802 24.6403C20.802 25.4772 21.3801 26.0822 22.2741 26.0822C22.6775 26.0822 22.9665 25.9948 23.2556 25.7663L22.9665 25.2756C22.7346 25.4503 22.506 25.5344 22.2439 25.5344C21.7531 25.5344 21.407 25.1882 21.407 24.6403C21.407 24.1193 21.7531 23.7731 22.2439 23.7463C22.5027 23.7463 22.7346 23.8336 22.9665 24.0051L23.2556 23.5143C22.9665 23.2824 22.6775 23.1984 22.2741 23.1984C21.3801 23.195 20.802 23.8034 20.802 24.6403ZM26.3982 24.6403V23.2555H25.7932V23.6017C25.5915 23.3429 25.3025 23.1984 24.926 23.1984C24.1463 23.1984 23.5413 23.8034 23.5413 24.6403C23.5413 25.4772 24.1463 26.0822 24.926 26.0822C25.3294 26.0822 25.6184 25.9377 25.7932 25.6789V26.0251H26.3982V24.6403ZM24.1765 24.6403C24.1765 24.1496 24.4925 23.7463 25.0134 23.7463C25.5041 23.7463 25.8503 24.1227 25.8503 24.6403C25.8503 25.131 25.5041 25.5344 25.0134 25.5344C24.4958 25.5041 24.1765 25.1277 24.1765 24.6403ZM16.9367 23.195C16.13 23.195 15.5519 23.7731 15.5519 24.6369C15.5519 25.5041 16.13 26.0789 16.9669 26.0789C17.3703 26.0789 17.7736 25.9646 18.0929 25.7024L17.8038 25.2688C17.5719 25.4436 17.2829 25.5579 16.9972 25.5579C16.6207 25.5579 16.2476 25.3831 16.1603 24.8958H18.2072C18.2072 24.8084 18.2072 24.7512 18.2072 24.6638C18.2341 23.7731 17.7131 23.195 16.9367 23.195ZM16.9367 23.716C17.3131 23.716 17.5719 23.9479 17.6291 24.3781H16.1871C16.2443 24.0051 16.5031 23.716 16.9367 23.716ZM31.9676 24.6403V22.1598H31.3626V23.6017C31.1609 23.3429 30.8718 23.1984 30.4954 23.1984C29.7156 23.1984 29.1106 23.8034 29.1106 24.6403C29.1106 25.4772 29.7156 26.0822 30.4954 26.0822C30.8987 26.0822 31.1878 25.9377 31.3626 25.6789V26.0251H31.9676V24.6403ZM29.7459 24.6403C29.7459 24.1496 30.0618 23.7463 30.5828 23.7463C31.0735 23.7463 31.4197 24.1227 31.4197 24.6403C31.4197 25.131 31.0735 25.5344 30.5828 25.5344C30.0618 25.5041 29.7459 25.1277 29.7459 24.6403ZM9.49181 24.6403V23.2555H8.88681V23.6017C8.68515 23.3429 8.39609 23.1984 8.01965 23.1984C7.23987 23.1984 6.63487 23.8034 6.63487 24.6403C6.63487 25.4772 7.23987 26.0822 8.01965 26.0822C8.42298 26.0822 8.71204 25.9377 8.88681 25.6789V26.0251H9.49181V24.6403ZM7.24323 24.6403C7.24323 24.1496 7.55917 23.7463 8.08015 23.7463C8.57087 23.7463 8.91706 24.1227 8.91706 24.6403C8.91706 25.131 8.57087 25.5344 8.08015 25.5344C7.55917 25.5041 7.24323 25.1277 7.24323 24.6403Z" fill="black"/> <g> <path d="M21.3229 2.22169H12.2345V18.55H21.3229V2.22169Z" fill="#FF5A00"/> <path d="M12.8394 10.3858C12.8394 7.06842 14.399 4.12408 16.7921 2.22169C15.0309 0.836917 12.8092 0 10.3858 0C4.64505 0 0 4.64506 0 10.3858C0 16.1266 4.64505 20.7717 10.3858 20.7717C12.8092 20.7717 15.0309 19.9348 16.7921 18.55C14.3956 16.6745 12.8394 13.7032 12.8394 10.3858Z" fill="#EB001B"/> <path d="M33.5842 10.3858C33.5842 16.1266 28.9392 20.7717 23.1984 20.7717C20.775 20.7717 18.5533 19.9348 16.7921 18.55C19.2155 16.6442 20.7448 13.7032 20.7448 10.3858C20.7448 7.06842 19.1852 4.12408 16.7921 2.22169C18.55 0.836917 20.7717 0 23.195 0C28.9392 0 33.5842 4.67531 33.5842 10.3858Z" fill="#F79E1B"/> </g> </g> <defs> <clipPath id="clip0_0_113"> <rect width="33.5842" height="26.0822" fill="white"/> </clipPath> </defs> </svg>',
		'cash' => '<svg width="18.3333" height="18.3333" viewBox="0 0 18.3333 18.3333" fill="none" xmlns="http://www.w3.org/2000/svg"> <g> <path d="M3.66667 4.58333H14.6667C15.6792 4.58333 16.5 5.40414 16.5 6.41667V11.9167C16.5 12.9292 15.6792 13.75 14.6667 13.75H3.66667C2.65414 13.75 1.83333 12.9292 1.83333 11.9167V6.41667C1.83333 5.40414 2.65414 4.58333 3.66667 4.58333Z" stroke-width="1.46667" stroke="#1F8A4C"/> <path d="M11.1833 9.16667C11.1833 10.2804 10.2804 11.1833 9.16667 11.1833C8.05289 11.1833 7.15 10.2804 7.15 9.16667C7.15 8.05289 8.05289 7.15 9.16667 7.15C10.2804 7.15 11.1833 8.05289 11.1833 9.16667Z" stroke-width="1.46667" stroke="#1F8A4C"/> <path d="M4.58333 7.33333V11M13.75 7.33333V11" stroke-width="1.46667" stroke-linecap="round" stroke="#1F8A4C"/> </g> </svg>',
		'google-play' => '<svg width="148.501" height="44" viewBox="0 0 148.501 44" fill="none" xmlns="http://www.w3.org/2000/svg"> <g clip-path="url(#clip0_0_69)"> <path d="M142.998 44H5.50278C2.47782 44 0.00288752 41.5251 0.00288752 38.5001V5.50072C0.00288752 2.47576 2.47782 0.000825005 5.50278 0.000825005H142.998C146.023 0.000825005 148.498 2.47576 148.498 5.50072V38.5001C148.498 41.5251 146.023 44 142.998 44Z" fill="#100F0D"/> <path d="M142.998 0.000825005H5.50278C2.47782 0.000825005 0.00288752 2.47576 0.00288752 5.50072V38.5001C0.00288752 41.5251 2.47782 44 5.50278 44H142.998C146.023 44 148.498 41.5251 148.498 38.5001V5.50072C148.498 2.47576 146.023 0.000825005 142.998 0.000825005ZM142.998 0.880363C145.546 0.880363 147.618 2.95319 147.618 5.50072V38.5001C147.618 41.0476 145.546 43.1205 142.998 43.1205H5.50278C2.95525 43.1205 0.883333 41.0476 0.883333 38.5001V5.50072C0.883333 2.95319 2.95525 0.880363 5.50278 0.880363H142.998Z" fill="#A2A2A1"/> <path d="M117.629 33.0002H119.682V19.2482H117.629V33.0002ZM136.117 24.2024L133.764 30.1642H133.694L131.252 24.2024H129.041L132.704 32.5349L130.615 37.1702H132.755L138.399 24.2028L136.117 24.2024ZM124.476 31.4381C123.805 31.4381 122.867 31.1017 122.867 30.2703C122.867 29.2089 124.035 28.802 125.042 28.802C125.944 28.802 126.37 28.9963 126.918 29.2618C126.758 30.5358 125.662 31.4381 124.476 31.4381ZM124.725 23.9016C123.238 23.9016 121.7 24.5564 121.063 26.0071L122.884 26.7676C123.274 26.007 123.999 25.7596 124.76 25.7596C125.821 25.7596 126.9 26.3959 126.918 27.5286V27.6699C126.546 27.4576 125.75 27.1393 124.777 27.1393C122.813 27.1393 120.814 28.2181 120.814 30.235C120.814 32.075 122.425 33.2604 124.228 33.2604C125.608 33.2604 126.37 32.6412 126.846 31.9156H126.918V32.9777H128.9V27.7051C128.9 25.2636 127.076 23.9016 124.725 23.9016ZM112.039 25.8764H109.12V21.1629H112.039C113.574 21.1629 114.445 22.433 114.445 23.5196C114.445 24.5852 113.574 25.8764 112.039 25.8764ZM111.986 19.2485H107.068V33.0005H109.12V27.7907H111.987C114.261 27.7907 116.498 26.1442 116.498 23.5201C116.498 20.8965 114.261 19.2485 111.986 19.2485ZM85.168 31.4405C83.75 31.4405 82.5632 30.2528 82.5632 28.6231C82.5632 26.9744 83.75 25.7699 85.168 25.7699C86.568 25.7699 87.6666 26.9745 87.6666 28.6231C87.6666 30.2528 86.568 31.4405 85.168 31.4405ZM87.5248 24.9722H87.4539C86.9933 24.4229 86.1068 23.9267 84.991 23.9267C82.6514 23.9267 80.5072 25.9827 80.5072 28.6231C80.5072 31.2454 82.6514 33.2833 84.991 33.2833C86.1068 33.2833 86.9933 32.787 87.4539 32.2203H87.5248V32.8932C87.5248 34.6837 86.568 35.6401 85.0262 35.6401C83.7685 35.6401 82.9887 34.7365 82.6694 33.9746L80.8799 34.7188C81.3934 35.9588 82.7575 37.4834 85.0263 37.4834C87.4368 37.4834 89.4747 36.0654 89.4747 32.6095V24.2101H87.5249L87.5248 24.9722ZM90.8927 32.9998H92.9474V19.2478H90.8927V32.9998ZM95.978 28.4633C95.9251 26.6556 97.3787 25.7343 98.4237 25.7343C99.2392 25.7343 99.9297 26.1421 100.161 26.7265L95.978 28.4633ZM102.357 26.9035C101.968 25.8585 100.781 23.9267 98.3528 23.9267C95.9423 23.9267 93.94 25.8228 93.94 28.6051C93.94 31.2278 95.9251 33.2834 98.5827 33.2834C100.727 33.2834 101.968 31.9725 102.482 31.2102L100.887 30.1468C100.355 30.9266 99.629 31.4405 98.5827 31.4405C97.5377 31.4405 96.7931 30.9619 96.3153 30.0227L102.57 27.4355L102.357 26.9035ZM52.5197 25.3622V27.3469H57.2688C57.127 28.4633 56.7549 29.2784 56.1877 29.8456C55.4964 30.5365 54.4154 31.2987 52.5196 31.2987C49.5955 31.2987 47.3097 28.9419 47.3097 26.0179C47.3097 23.094 49.5955 20.7368 52.5196 20.7368C54.0969 20.7368 55.2485 21.3572 56.0991 22.1547L57.4995 20.7544C56.3118 19.6204 54.7349 18.7521 52.5196 18.7521C48.514 18.7521 45.1471 22.0129 45.1471 26.0179C45.1471 30.0226 48.514 33.2834 52.5196 33.2834C54.6813 33.2834 56.3119 32.5745 57.5876 31.2455C58.899 29.9341 59.3068 28.0912 59.3068 26.6024C59.3068 26.1421 59.271 25.7168 59.2002 25.3622H52.5197ZM64.7067 31.4405C63.2886 31.4405 62.0658 30.2708 62.0658 28.6051C62.0658 26.9216 63.2886 25.77 64.7067 25.77C66.1241 25.77 67.3469 26.9216 67.3469 28.6051C67.3469 30.2708 66.1241 31.4405 64.7067 31.4405ZM64.7067 23.9267C62.1186 23.9267 60.0102 25.8937 60.0102 28.6051C60.0102 31.2987 62.1186 33.2834 64.7067 33.2834C67.2937 33.2834 69.4026 31.2987 69.4026 28.6051C69.4026 25.8937 67.2937 23.9267 64.7067 23.9267ZM74.9508 31.4405C73.5337 31.4405 72.3105 30.2708 72.3105 28.6051C72.3105 26.9216 73.5338 25.77 74.9508 25.77C76.3688 25.77 77.5912 26.9216 77.5912 28.6051C77.5912 30.2708 76.3688 31.4405 74.9508 31.4405ZM74.9508 23.9267C72.3637 23.9267 70.2552 25.8937 70.2552 28.6051C70.2552 31.2987 72.3637 33.2834 74.9508 33.2834C77.5388 33.2834 79.6473 31.2987 79.6473 28.6051C79.6473 25.8937 77.5388 23.9267 74.9508 23.9267Z" fill="white"/> <path d="M22.7883 21.3668L11.0782 33.7963C11.0786 33.7989 11.0795 33.801 11.0799 33.8037C11.439 35.1534 12.6718 36.1472 14.1349 36.1472C14.7198 36.1472 15.2689 35.9891 15.7398 35.7115L15.7772 35.6896L28.9591 28.083L22.7883 21.3668Z" fill="#EB3131"/> <path d="M34.6362 19.2507L34.625 19.243L28.9339 15.9438L22.5222 21.6492L28.9562 28.0824L34.6172 24.816C35.6097 24.2802 36.2835 23.2339 36.2835 22.0273C36.2835 20.8294 35.6188 19.7882 34.6362 19.2507Z" fill="#F6B60B"/> <path d="M11.0765 10.2053C11.0061 10.4649 10.9691 10.7368 10.9691 11.0192V32.9833C10.9691 33.2651 11.0057 33.538 11.077 33.7967L23.1913 21.6847L11.0765 10.2053Z" fill="#5778C5"/> <path d="M22.8749 22.0012L28.9365 15.9415L15.7694 8.30739C15.2908 8.02073 14.7322 7.85529 14.1345 7.85529C12.6714 7.85529 11.437 8.85091 11.0778 10.2022C11.0773 10.2035 11.0773 10.2044 11.0773 10.2056L22.8749 22.0012Z" fill="#3BAD49"/> <path d="M52.1346 10.7597H48.9257V11.5538H51.3303C51.2649 12.2018 51.0071 12.7105 50.5723 13.0801C50.1374 13.4496 49.5822 13.6352 48.9257 13.6352C48.2056 13.6352 47.5954 13.3843 47.0954 12.8859C46.6054 12.3772 46.3563 11.7481 46.3563 10.9901C46.3563 10.2323 46.6054 9.60313 47.0954 9.09444C47.5954 8.59603 48.2056 8.34678 48.9257 8.34678C49.2953 8.34678 49.6476 8.41037 49.9707 8.54962C50.2938 8.68876 50.5533 8.88302 50.7562 9.13228L51.3663 8.52212C51.0896 8.20753 50.739 7.96696 50.304 7.79163C49.8692 7.61629 49.4155 7.53214 48.9256 7.53214C47.9649 7.53214 47.1503 7.86554 46.4851 8.53073C45.8199 9.19754 45.4865 10.0191 45.4865 10.9901C45.4865 11.9612 45.8199 12.7845 46.4851 13.4497C47.1502 14.1148 47.9649 14.4483 48.9256 14.4483C49.9345 14.4483 50.7389 14.1252 51.3577 13.4685C51.9025 12.9221 52.1809 12.183 52.1809 11.2584C52.1809 11.1019 52.1621 10.9351 52.1346 10.7597ZM53.3777 7.67981V14.3004H57.243V13.4874H54.2284V11.3872H56.9475V10.5931H54.2284V8.49454H57.243V7.67978L53.3777 7.67981ZM62.6631 8.49457V7.67981H58.1136V8.49457H59.963V14.3004H60.8138V8.49457H62.6631ZM66.7819 7.67981H65.9312V14.3004H66.7819V7.67981ZM72.3974 8.49457V7.67981H67.848V8.49457H69.6973V14.3004H70.548V8.49457H72.3974ZM80.9824 8.54098C80.3258 7.86549 79.5215 7.53208 78.5607 7.53208C77.5983 7.53208 76.794 7.86548 76.1373 8.53067C75.4808 9.18725 75.1577 10.0105 75.1577 10.9901C75.1577 11.9697 75.4808 12.7931 76.1373 13.4497C76.7939 14.1147 77.5983 14.4483 78.5607 14.4483C79.5128 14.4483 80.3258 14.1147 80.9824 13.4497C81.639 12.7931 81.962 11.9698 81.962 10.9901C81.962 10.0191 81.639 9.19744 80.9824 8.54098ZM76.7475 9.09438C77.2373 8.59598 77.8389 8.34673 78.5607 8.34673C79.2809 8.34673 79.8824 8.59598 80.3637 9.09438C80.8535 9.5842 81.0941 10.2235 81.0941 10.9901C81.0941 11.7584 80.8535 12.396 80.3637 12.8859C79.8824 13.3843 79.2809 13.6352 78.5607 13.6352C77.8389 13.6352 77.2373 13.3842 76.7475 12.8859C76.2679 12.3857 76.0274 11.7584 76.0274 10.9901C76.0274 10.2235 76.2679 9.5945 76.7475 9.09438ZM83.9833 10.1772L83.9472 8.90009H83.9833L87.3486 14.3003H88.2371V7.67974H87.3864V11.5537L87.4224 12.8308H87.3864L84.1689 7.67974H83.1325V14.3003H83.9833V10.1772Z" fill="white" stroke-width="0.219996" stroke-miterlimit="10" stroke="white"/> </g> <defs> <clipPath id="clip0_0_69"> <rect width="148.501" height="44" fill="white"/> </clipPath> </defs> </svg>',
		'logo' => '<svg width="45.2903" height="52" viewBox="0 0 45.2903 52" fill="none" xmlns="http://www.w3.org/2000/svg"><g> <path d="M15.0965 16.25V11.9167C15.0965 9.90545 15.8918 7.9766 17.3074 6.55445C18.723 5.13229 20.643 4.33334 22.6449 4.33334C24.6469 4.33334 26.5669 5.13229 27.9824 6.55445C29.398 7.9766 30.1933 9.90545 30.1933 11.9167V16.25" stroke-width="4.67021" stroke-linecap="round" stroke="#C8102E"/> <path d="M6.6855 15.1669H38.6044C39.1409 15.1642 39.6592 15.3624 40.058 15.723C40.4567 16.0836 40.7074 16.5806 40.7611 17.1169L43.1334 47.6669C43.1946 48.1857 43.1453 48.7116 42.9886 49.2098C42.832 49.708 42.5716 50.167 42.2249 50.5563C41.8781 50.9456 41.4529 51.2564 40.9774 51.468C40.5019 51.6796 39.9871 51.7871 39.4671 51.7835H5.82283C5.30281 51.7871 4.78797 51.6796 4.3125 51.468C3.83702 51.2564 3.41179 50.9456 3.06504 50.5563C2.71828 50.167 2.45794 49.708 2.30129 49.2098C2.14464 48.7116 2.09528 48.1857 2.15647 47.6669L4.52882 17.1169C4.58247 16.5806 4.83316 16.0836 5.23195 15.723C5.63074 15.3624 6.14899 15.1642 6.6855 15.1669Z" fill="#C8102E"/> <path d="M15.0966 20.2585C15.7517 20.2585 16.2828 19.725 16.2828 19.0668C16.2828 18.4087 15.7517 17.8752 15.0966 17.8752C14.4415 17.8752 13.9104 18.4087 13.9104 19.0668C13.9104 19.725 14.4415 20.2585 15.0966 20.2585Z" fill="white"/> <path d="M30.1938 20.2585C30.8489 20.2585 31.3799 19.725 31.3799 19.0668C31.3799 18.4087 30.8489 17.8752 30.1938 17.8752C29.5386 17.8752 29.0076 18.4087 29.0076 19.0668C29.0076 19.725 29.5386 20.2585 30.1938 20.2585Z" fill="white"/> </g><svg x="6.1221" y="26.0189" width="33.4474" height="21.2443" viewBox="0 0 33.4474 21.2443" fill="none"><g> <path d="M13.5643 2.07186C13.4711 2.30756 13.2679 2.91245 13.4244 3.66554C13.5586 4.31131 13.8901 4.74183 14.0587 4.93345C13.441 5.00116 12.5992 5.17299 11.6953 5.61692C11.1614 5.87944 10.43 6.248 9.76824 7.03366C9.25852 7.63856 8.97747 8.26772 8.81906 8.76722C8.6434 9.3223 8.61147 9.91633 8.75902 10.4791C8.80756 10.6649 8.87783 10.861 8.97747 11.0603C9.47889 12.0632 10.3738 12.4471 10.6024 12.5371C9.27321 12.4726 8.2493 12.1596 7.60224 11.9086C6.78017 11.5899 6.01687 11.2833 5.36343 10.5161C5.35896 10.511 5.35449 10.5059 5.35001 10.5008C4.67422 9.69852 4.41361 8.62925 4.60523 7.59831C4.61034 7.57213 4.61545 7.54594 4.62056 7.51975C4.98848 5.72486 6.38095 4.67029 7.06633 4.15163C7.94206 3.4886 8.72772 3.18392 9.39649 2.91884C11.0432 2.26668 12.5302 2.09933 13.5637 2.07186H13.5643Z" fill="white"/> <path d="M6.97369 3.49561C6.32791 3.89163 5.08938 4.78141 4.29988 6.3917C4.11401 6.77047 3.97923 7.13712 3.88086 7.47565C3.64836 8.27409 3.65219 9.1281 3.93835 9.90929C3.95113 9.94442 3.96454 9.98019 3.97923 10.0153C4.66014 11.7157 6.30811 12.3378 6.62238 12.4502C7.16276 12.6412 7.74594 12.8169 8.36935 12.9663C10.7896 13.5457 12.9683 13.5201 14.6598 13.3234C16.1749 13.1797 17.4964 12.9721 18.5842 12.7651C19.6758 12.5569 20.6985 12.3167 21.6489 12.0606C22.6435 11.8223 23.7594 11.4915 24.9538 11.0284C25.9841 10.6285 26.9276 10.1871 27.7298 9.76174C27.7956 9.8914 27.8365 10.0306 27.9023 10.161L25.1736 11.4563C23.8213 12.09 22.2673 12.73 20.5216 13.3042C18.8416 13.8574 17.2697 14.2566 15.851 14.5472C14.9887 14.7261 13.7879 14.9305 12.3392 15.0352C11.5459 15.0927 10.6522 15.1572 9.52102 15.08C8.55268 15.0135 7.15956 14.8264 5.51862 14.2732C5.08491 14.1186 3.34943 13.4428 2.50436 11.6269C2.48712 11.5892 2.47051 11.5522 2.4539 11.5151C2.05468 10.5953 2.03935 9.5535 2.38428 8.61199C2.60401 8.01284 2.92274 7.33257 3.39031 6.63698C4.60521 4.82932 6.1612 3.90505 6.97369 3.49625V3.49561Z" fill="url(#paint0_linear_0_19)"/> <path d="M2.50272 6.48486C2.13672 6.88983 1.46348 7.74384 1.12494 9.02964C0.937148 9.74312 0.903933 10.3927 0.932676 10.9235C0.972279 11.6504 1.19648 12.3582 1.58803 12.972C1.58995 12.9752 1.5925 12.9784 1.59442 12.9822C2.79655 14.8576 4.75878 15.5672 5.68752 15.8291C6.33458 15.9901 7.05764 16.1325 7.84841 16.2315C9.16487 16.3963 10.3472 16.3995 11.3417 16.3344C10.4596 16.5745 9.45742 16.8122 8.16076 16.8914C6.73763 16.9782 5.39561 16.8524 4.43494 16.6965C3.85112 16.5752 3.0035 16.3248 2.10861 15.7704C2.10286 15.7665 2.09648 15.7627 2.09073 15.7589C0.98697 15.0696 0.235801 13.9237 0.0563126 12.6347C0.0492863 12.5868 0.0435371 12.5376 0.0377883 12.4885C-0.130841 11.0078 0.305425 9.84532 0.54815 9.30941C0.773628 8.83865 1.07384 8.29955 1.47306 7.73362C1.82245 7.23922 2.17632 6.82468 2.50272 6.48486Z" fill="white"/> <path d="M0.808875 14.5426C1.22342 14.9534 1.72101 15.4605 2.45493 15.87C3.97962 16.7201 5.45769 16.8734 6.36024 16.8805C6.53909 16.8817 6.7173 16.8875 6.89615 16.8958C7.48636 16.9239 8.17621 16.9143 8.93951 16.8243C9.58273 16.7489 10.1634 16.6294 10.6731 16.4947C11.2313 16.3471 11.7986 16.2372 12.3709 16.16C13.1987 16.0482 14.077 15.9 14.9961 15.7052C16.1765 15.4554 17.2618 15.1635 18.2448 14.8569C19.5587 14.4181 20.955 13.8962 22.412 13.2715C23.5764 12.7727 24.6655 12.2572 25.6773 11.7411C25.7667 11.8382 25.8568 11.9353 25.9462 12.0324L22.9211 13.7947C21.634 14.4864 20.1464 15.1916 18.4633 15.8367C16.418 16.6205 14.5171 17.1494 12.8525 17.5109C12.0279 17.7076 10.9017 17.9165 9.55335 17.9893C8.77727 18.0315 7.83511 18.0775 6.63746 17.9114C5.28906 17.7249 3.33385 17.4541 1.80341 15.9677C1.27836 15.458 1.01008 14.9042 0.807598 14.542L0.808875 14.5426Z" fill="white"/> <path d="M17.7694 16.8142L17.4373 18.977C16.3208 19.2983 15.0049 19.5934 13.5173 19.7754C12.4065 19.9115 11.38 19.9619 10.459 19.9626C9.67011 19.96 8.65513 19.8827 7.5105 19.6004C6.56323 19.3666 5.76671 19.0517 5.13882 18.7521C6.49744 18.8665 8.07451 18.8939 9.81638 18.7317C10.687 18.6506 11.5008 18.5305 12.2538 18.3887C13.0855 18.2156 13.9644 18.0048 14.8823 17.7467C15.9177 17.4555 16.8809 17.1393 17.7688 16.8142H17.7694Z" fill="white"/> <path d="M31.0579 13.4376C30.9084 13.9569 30.612 14.756 30.0014 15.5736C29.15 16.7125 28.1465 17.2733 27.4074 17.6763C26.8153 17.9983 25.9026 18.416 24.7004 18.6658C23.8049 18.8778 22.6136 19.0682 21.209 19.0433C20.0305 19.0222 19.0162 18.8555 18.2171 18.6658L18.5627 16.5119L20.1934 15.7626C21.3061 16.1261 23.4121 16.609 25.5902 15.7601C25.9307 15.6272 26.2417 15.4739 26.526 15.3098C27.2158 14.8665 27.6074 14.1549 27.4892 13.5245C27.3755 12.9221 26.8204 12.5172 26.6416 12.3862C26.3765 12.1927 26.121 12.0892 25.9466 12.0324L25.6777 11.7411L27.9427 10.2617L27.8999 10.1608L27.8852 10.127L27.8252 9.98644L27.7294 9.76096L27.7038 9.70156C26.1146 10.1519 24.5248 10.6022 22.9356 11.0525C22.6813 11.0008 19.5163 10.3173 18.9306 8.07978C18.8591 7.80639 18.8156 7.47169 18.8508 7.07503C18.9261 6.61321 19.119 5.85629 19.6664 5.1096C20.1302 4.4766 20.6495 4.12337 20.882 3.96815C21.3783 3.63728 21.8324 3.46354 22.1422 3.34729C22.5159 3.20676 23.0218 3.1052 23.2652 3.0541C24.482 2.7986 25.4465 2.73473 26.9622 2.77625C28.4997 2.81777 29.8219 3.03877 30.8663 3.28661C30.575 4.13487 30.2837 4.98312 29.9931 5.83138C29.3467 5.61996 28.5859 5.42258 27.7275 5.29483C26.899 5.13706 25.9626 5.07383 25.1188 5.07127C24.9023 5.07063 24.6851 5.0751 24.473 5.11662C24.2341 5.16325 24.0036 5.25779 23.8107 5.40598C23.6184 5.5548 23.4651 5.75793 23.3923 5.98979C23.2709 6.37624 23.3891 6.82272 23.6714 7.11399C23.9001 7.35097 24.2143 7.48319 24.5235 7.59816C24.9815 7.76935 25.4484 7.91562 25.9224 8.03698C26.4097 8.16218 27.205 8.37807 27.8399 8.63421C28.3394 8.86416 28.7903 9.10497 29.1915 9.34195C29.4719 9.50163 30.538 10.1525 30.9691 11.4971C31.2393 12.3409 31.1365 13.0735 31.0579 13.4376Z" fill="white"/> <path d="M32.4724 10.9535C32.6353 11.2058 32.9234 11.7308 32.9528 12.4443C33.0032 13.6541 32.2725 14.4768 32.1102 14.6512C31.7149 15.0907 31.384 15.4388 30.8391 15.9083C30.1614 16.4927 29.5936 16.8613 29.2486 17.0836C27.4914 18.2148 25.3567 19.0745 24.6656 19.3454C23.2463 19.843 21.6373 20.3163 19.8533 20.6957C18.7534 20.9301 17.7045 21.1032 16.7183 21.231C17.8738 21.1984 19.1596 21.1006 20.547 20.8962C22.3035 20.6369 23.864 20.2594 25.2003 19.8557C26.2644 19.59 27.6914 19.0445 29.356 18.0992C30.7765 17.2924 31.7538 16.2845 32.4386 15.5327C32.5376 15.4273 33.808 14.0297 33.3469 12.3619C33.1533 11.6606 32.7311 11.1943 32.4711 10.9535H32.4724Z" fill="white"/> <g> <path d="M17.7766 5.15056C17.7881 5.38307 17.7779 5.61493 17.7453 5.84424C17.4841 5.91898 17.2082 5.95858 16.9233 5.95858C15.2772 5.95858 13.9435 4.62423 13.9435 2.97881C13.9435 2.43205 14.0911 1.91977 14.3478 1.47967C14.8065 1.56015 15.3405 1.72623 15.87 2.05135C16.4365 2.39947 16.7968 2.80635 16.961 3.01842C17.4637 3.66675 17.7383 4.38342 17.7773 5.15056H17.7766Z" fill="white"/> <path d="M18.288 4.79173C18.3027 5.083 18.2829 5.37299 18.228 5.65851C18.1302 5.70578 18.0299 5.74858 17.9258 5.78499C17.9514 5.57164 17.9584 5.35702 17.9475 5.14113C17.9073 4.33886 17.6205 3.58897 17.0961 2.91253C16.9249 2.69216 16.5493 2.26739 15.9591 1.90458C15.4334 1.58202 14.9052 1.41083 14.4453 1.32269C14.5002 1.24093 14.559 1.16172 14.6209 1.08571C15.1262 1.14703 15.756 1.30863 16.3807 1.69252C16.9479 2.04064 17.3082 2.44752 17.4717 2.65959C17.975 3.30792 18.249 4.02523 18.288 4.79173Z" fill="white"/> <path d="M18.7856 4.3836C18.8022 4.71511 18.7734 5.04598 18.6993 5.37175C18.6099 5.43881 18.5166 5.50014 18.4196 5.55635C18.4592 5.30085 18.4726 5.04279 18.4598 4.7841C18.4189 3.98183 18.1328 3.23194 17.6083 2.5555C17.312 2.17417 16.9089 1.81647 16.4707 1.54756C15.8684 1.17708 15.2616 1.0059 14.7576 0.932441C14.8458 0.839183 14.9403 0.751036 15.0406 0.669276C15.5573 0.72357 16.2203 0.881342 16.8776 1.28503C17.2979 1.54372 17.6856 1.88673 17.9692 2.2521C18.4719 2.90043 18.7466 3.6171 18.7856 4.38424V4.3836Z" fill="white"/> <path d="M19.9022 2.97912C19.9022 3.86188 19.5183 4.65456 18.909 5.20006C18.955 4.92731 18.9709 4.65137 18.9562 4.37479C18.9154 3.57252 18.6292 2.82199 18.1048 2.1462C17.8084 1.76422 17.4047 1.40652 16.9672 1.13825C16.3585 0.763942 15.7453 0.593398 15.2387 0.521219C15.7178 0.191625 16.2978 0 16.9225 0C18.5679 0 19.9022 1.33435 19.9022 2.97976V2.97912Z" fill="white"/> </g> <path d="M9.58131 3.49996L9.79402 4.06143L10.259 3.68137L10.1626 4.27413L10.7553 4.17768L10.3753 4.64269L10.9374 4.85539L10.3753 5.06809L10.7553 5.5331L10.1626 5.43601L10.259 6.02941L9.79402 5.64872L9.58131 6.21082L9.36861 5.64872L8.9036 6.02941L9.00069 5.43601L8.40729 5.5331L8.78799 5.06809L8.22589 4.85539L8.78799 4.64269L8.40729 4.17768L9.00069 4.27413L8.9036 3.68137L9.36861 4.06143L9.58131 3.49996Z" fill="#C8102E"/> <path d="M31.2561 17.5332C30.1511 18.3949 28.887 19.0726 27.6095 19.6436C26.9886 19.9049 26.2726 20.1891 25.6294 20.3827C24.7383 20.6701 23.8147 20.8873 22.8911 21.0387C22.6624 21.0668 22.0703 21.1575 21.8442 21.1734C21.5075 21.1964 21.1275 21.2265 20.7921 21.2443C24.4982 20.803 28.1103 19.5491 31.2561 17.5332Z" fill="white"/> <path d="M21.8919 5.06731C22.0452 4.9913 22.203 4.93637 22.3627 4.90124C21.6651 5.49464 21.4326 6.50705 21.858 7.36426C22.2835 8.22146 23.2307 8.64814 24.125 8.45141C24.0004 8.55744 23.8612 8.65006 23.7085 8.72607C22.698 9.22749 21.4729 8.81485 20.9708 7.80499C20.4688 6.79513 20.882 5.56937 21.8919 5.06731Z" fill-rule="evenodd" clip-rule="evenodd" fill="#C8102E"/> </g> <defs> <linearGradient id="paint0_linear_0_19" x1="2.139" y1="9.30503" x2="27.9017" y2="9.30503" gradientUnits="userSpaceOnUse"> <stop stop-color="white"/> <stop offset="0.81" stop-color="white"/> <stop offset="0.93" stop-color="white"/> <stop offset="0.94" stop-color="white"/> </linearGradient> </defs></svg></svg>',
		'app-store' => '<svg width="148.5" height="44" viewBox="0 0 148.5 44" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M143.217 44H5.2019C2.3342 44 0 41.6592 0 38.7937V5.1986C0 2.332 2.3342 0 5.2019 0H143.217C146.083 0 148.5 2.332 148.5 5.1986V38.7937C148.5 41.6592 146.083 44 143.217 44Z" fill="#A6A6A6"/><svg x="0.980" y="0.977" width="146.451" height="42.033" viewBox="0 0 146.456 42.0288" fill="none"><path d="M146.456 37.8158C146.456 40.1434 144.571 42.0288 142.239 42.0288H4.2229C1.892 42.0288 0 40.1434 0 37.8158V4.2185C0 1.892 1.892 0 4.2229 0H142.238C144.571 0 146.455 1.892 146.455 4.2185L146.456 37.8158Z" fill="black"/></svg><svg x="14.078" y="6.838" width="22.824" height="28.063" viewBox="0 0 22.8317 28.0627" fill="none"><g> <path d="M19.0697 14.9237C19.0378 11.3784 21.9726 9.6536 22.1068 9.5733C20.4447 7.15 17.8685 6.8189 16.9632 6.7925C14.7995 6.5648 12.7007 8.0872 11.5985 8.0872C10.4743 8.0872 8.77701 6.8145 6.94771 6.8519C4.59371 6.8882 2.39151 8.2511 1.18371 10.3675C-1.30889 14.6828 0.550106 21.0243 2.93821 24.5124C4.13281 26.2207 5.52871 28.1281 7.35581 28.061C9.14331 27.9873 9.81101 26.9214 11.9681 26.9214C14.1054 26.9214 14.7324 28.061 16.5958 28.0181C18.5142 27.9873 19.722 26.3021 20.8748 24.5784C22.2553 22.6204 22.8097 20.6921 22.8317 20.5931C22.7866 20.5777 19.106 19.173 19.0697 14.9237Z" fill="white"/> <path d="M15.5497 4.4979C16.5111 3.2956 17.1689 1.6599 16.9863 1.90735e-07C15.5948 0.0616002 13.8546 0.9625 12.8525 2.1384C11.9659 3.1746 11.1739 4.873 11.3785 6.4702C12.9416 6.5868 14.5465 5.6815 15.5497 4.4979Z" fill="white"/> </g></svg><svg x="46.644" y="19.800" width="87.734" height="19.158" viewBox="0 0 87.7206 19.1543" fill="none"><g> <path d="M12.3585 14.8533H9.8604L8.492 10.5534H3.7356L2.4321 14.8533H0L4.7124 0.2145H7.623L12.3585 14.8533ZM8.0795 8.7494L6.842 4.9269C6.7111 4.5364 6.4658 3.6168 6.1039 2.1692H6.0599C5.9158 2.7918 5.6837 3.7114 5.3647 4.9269L4.1492 8.7494H8.0795Z" fill="white"/> <path d="M24.4772 9.4457C24.4772 11.2409 23.9921 12.6599 23.0219 13.7016C22.1529 14.6289 21.0738 15.092 19.7857 15.092C18.3953 15.092 17.3965 14.5926 16.7882 13.5938H16.7442V19.1543H14.399V7.7726C14.399 6.644 14.3693 5.4857 14.3121 4.2977H16.3746L16.5055 5.9708H16.5495C17.3316 4.7102 18.5185 4.081 20.1113 4.081C21.3565 4.081 22.396 4.5727 23.2276 5.5572C24.0614 6.5428 24.4772 7.8386 24.4772 9.4457ZM22.088 9.5315C22.088 8.5041 21.857 7.6571 21.3928 6.9905C20.8857 6.2953 20.2048 5.9477 19.3512 5.9477C18.7726 5.9477 18.2468 6.1413 17.7771 6.523C17.3063 6.908 16.9983 7.4107 16.8542 8.0333C16.7816 8.3237 16.7453 8.5613 16.7453 8.7483V10.5083C16.7453 11.2761 16.9807 11.924 17.4515 12.4531C17.9223 12.9822 18.5339 13.2462 19.2863 13.2462C20.1696 13.2462 20.8571 12.9052 21.3488 12.2254C21.8416 11.5445 22.088 10.6469 22.088 9.5315Z" fill="white"/> <path d="M36.6179 9.4457C36.6179 11.2409 36.1328 12.6599 35.1615 13.7016C34.2936 14.6289 33.2145 15.092 31.9264 15.092C30.536 15.092 29.5372 14.5926 28.93 13.5938H28.886V19.1543H26.5408V7.7726C26.5408 6.644 26.5111 5.4857 26.4539 4.2977H28.5164L28.6473 5.9708H28.6913C29.4723 4.7102 30.6592 4.081 32.2531 4.081C33.4972 4.081 34.5367 4.5727 35.3705 5.5572C36.201 6.5428 36.6179 7.8386 36.6179 9.4457ZM34.2287 9.5315C34.2287 8.5041 33.9966 7.6571 33.5324 6.9905C33.0253 6.2953 32.3466 5.9477 31.4919 5.9477C30.9122 5.9477 30.3875 6.1413 29.9167 6.523C29.4459 6.908 29.139 7.4107 28.9949 8.0333C28.9234 8.3237 28.886 8.5613 28.886 8.7483V10.5083C28.886 11.2761 29.1214 11.924 29.59 12.4531C30.0608 12.9811 30.6724 13.2462 31.427 13.2462C32.3103 13.2462 32.9978 12.9052 33.4895 12.2254C33.9823 11.5445 34.2287 10.6469 34.2287 9.5315Z" fill="white"/> <path d="M50.1919 10.7481C50.1919 11.9933 49.7596 13.0064 48.8917 13.7885C47.938 14.6432 46.6103 15.07 44.9042 15.07C43.329 15.07 42.0662 14.7664 41.1103 14.1581L41.6537 12.2034C42.6833 12.826 43.813 13.1384 45.0439 13.1384C45.9272 13.1384 46.6147 12.9382 47.1086 12.54C47.6003 12.1418 47.8456 11.6072 47.8456 10.9406C47.8456 10.3466 47.6432 9.8461 47.2373 9.4402C46.8336 9.0343 46.1593 8.657 45.2177 8.3083C42.6547 7.3524 41.3743 5.9521 41.3743 4.1107C41.3743 2.9073 41.8231 1.9206 42.7218 1.1528C43.6172 0.3839 44.8118 0 46.3056 0C47.6377 0 48.7443 0.2321 49.6276 0.6952L49.0413 2.607C48.2163 2.1582 47.2835 1.9338 46.2396 1.9338C45.4146 1.9338 44.77 2.1373 44.308 2.5421C43.9175 2.904 43.7217 3.3451 43.7217 3.8676C43.7217 4.4462 43.945 4.9247 44.3938 5.3009C44.7843 5.6485 45.4938 6.0247 46.5234 6.4306C47.7829 6.9377 48.708 7.5306 49.3031 8.2104C49.896 8.888 50.1919 9.7361 50.1919 10.7481Z" fill="white"/> <path d="M57.9458 6.0577H55.3608V11.1826C55.3608 12.4861 55.8162 13.1373 56.7292 13.1373C57.1483 13.1373 57.4959 13.101 57.7709 13.0284L57.8358 14.8093C57.3738 14.982 56.7655 15.0689 56.012 15.0689C55.0858 15.0689 54.362 14.7862 53.8395 14.2219C53.3192 13.6565 53.0574 12.7083 53.0574 11.3762V6.0555H51.5174V4.2955H53.0574V2.3628L55.3608 1.6676V4.2955H57.9458V6.0577Z" fill="white"/> <path d="M69.6091 9.4886C69.6091 11.1111 69.1449 12.4432 68.2187 13.4849C67.2474 14.5574 65.9582 15.092 64.3511 15.092C62.8023 15.092 61.5692 14.5783 60.6496 13.5509C59.73 12.5235 59.2702 11.2266 59.2702 9.6635C59.2702 8.0278 59.7432 6.688 60.6925 5.6463C61.6396 4.6035 62.9178 4.0821 64.5249 4.0821C66.0737 4.0821 67.32 4.5958 68.2605 5.6243C69.1603 6.622 69.6091 7.9101 69.6091 9.4886ZM67.1759 9.5645C67.1759 8.591 66.968 7.7561 66.5467 7.0598C66.055 6.2172 65.3521 5.797 64.4413 5.797C63.4986 5.797 62.7825 6.2183 62.2908 7.0598C61.8695 7.7572 61.6616 8.6053 61.6616 9.6085C61.6616 10.582 61.8695 11.4169 62.2908 12.1121C62.7979 12.9547 63.5063 13.3749 64.4204 13.3749C65.3158 13.3749 66.0187 12.9459 66.5258 12.0901C66.9581 11.3806 67.1759 10.5369 67.1759 9.5645Z" fill="white"/> <path d="M77.2321 6.3602C77 6.3173 76.7525 6.2953 76.4929 6.2953C75.6679 6.2953 75.0299 6.6066 74.5811 7.2303C74.1906 7.7803 73.9948 8.4755 73.9948 9.3148V14.8533H71.6507L71.6727 7.6219C71.6727 6.4053 71.643 5.2976 71.5847 4.2988H73.6274L73.7132 6.3184H73.7781C74.0256 5.6243 74.4161 5.0655 74.9507 4.6464C75.4732 4.2691 76.0375 4.081 76.6458 4.081C76.8625 4.081 77.0583 4.0964 77.2321 4.1239V6.3602Z" fill="white"/> <path d="M87.7206 9.0761C87.7206 9.4963 87.6931 9.8505 87.6348 10.1398H80.5992C80.6267 11.1826 80.9666 11.9801 81.62 12.5301C82.2129 13.0218 82.9796 13.2682 83.9212 13.2682C84.9629 13.2682 85.9133 13.1021 86.768 12.7688L87.1354 14.3968C86.1366 14.8324 84.9574 15.0491 83.5967 15.0491C81.9599 15.0491 80.6751 14.5673 79.7401 13.6048C78.8073 12.6423 78.3398 11.3498 78.3398 9.7284C78.3398 8.1367 78.7743 6.8112 79.6444 5.7541C80.5552 4.6255 81.7861 4.0612 83.3349 4.0612C84.8562 4.0612 86.0079 4.6255 86.79 5.7541C87.4093 6.6506 87.7206 7.7594 87.7206 9.0761ZM85.4843 8.4678C85.4997 7.7726 85.3468 7.172 85.0289 6.6649C84.623 6.0126 83.9993 5.687 83.16 5.687C82.3933 5.687 81.7696 6.0049 81.2933 6.6429C80.9028 7.15 80.6707 7.7583 80.5992 8.4667L85.4843 8.4678Z" fill="white"/> </g></svg><svg x="48.040" y="7.212" width="85.284" height="7.682" viewBox="0 0 85.2841 7.6824" fill="none"><g> <path d="M5.9114 3.7983C5.9114 5.093 5.5231 6.0676 4.7476 6.7221C4.0293 7.326 3.0085 7.6285 1.6863 7.6285C1.0307 7.6285 0.4697 7.5999 3.8147e-07 7.5427V0.4686C0.6127 0.3696 1.2727 0.319 1.9855 0.319C3.245 0.319 4.1943 0.5929 4.8345 1.1407C5.5517 1.76 5.9114 2.6455 5.9114 3.7983ZM4.6959 3.8302C4.6959 2.9909 4.4737 2.3474 4.0293 1.8986C3.5849 1.4509 2.9359 1.2265 2.0812 1.2265C1.7182 1.2265 1.4091 1.2507 1.1528 1.3013V6.6792C1.2947 6.7012 1.5543 6.7111 1.9316 6.7111C2.8138 6.7111 3.4947 6.4658 3.9743 5.9752C4.4539 5.4846 4.6959 4.7696 4.6959 3.8302Z" fill="white"/> <path d="M12.3563 4.9291C12.3563 5.7266 12.1286 6.38 11.6732 6.8926C11.1958 7.4195 10.5633 7.6824 9.7735 7.6824C9.0123 7.6824 8.4062 7.4305 7.9541 6.9245C7.5031 6.4196 7.2776 5.7827 7.2776 5.0149C7.2776 4.2119 7.5097 3.553 7.9761 3.0415C8.4425 2.53 9.0695 2.2737 9.8593 2.2737C10.6205 2.2737 11.2321 2.5256 11.6952 3.0305C12.1352 3.5211 12.3563 4.1547 12.3563 4.9291ZM11.1606 4.9665C11.1606 4.488 11.0572 4.0777 10.8515 3.7356C10.6095 3.322 10.2652 3.1152 9.8175 3.1152C9.3544 3.1152 9.0024 3.322 8.7604 3.7356C8.5536 4.0777 8.4513 4.4946 8.4513 4.9874C8.4513 5.4659 8.5547 5.8762 8.7604 6.2183C9.0101 6.6319 9.3577 6.8387 9.8065 6.8387C10.2465 6.8387 10.5919 6.6286 10.8405 6.2073C11.0539 5.8586 11.1606 5.445 11.1606 4.9665Z" fill="white"/> <path d="M20.9979 2.3793L19.3754 7.5647H18.3194L17.6473 5.313C17.4768 4.7509 17.3382 4.1921 17.2304 3.6377H17.2095C17.1094 4.2075 16.9708 4.7652 16.7926 5.313L16.0787 7.5647H15.0106L13.4849 2.3793H14.6696L15.2559 4.8444C15.3978 5.4274 15.5144 5.9829 15.6079 6.5087H15.6288C15.7146 6.0753 15.8565 5.5231 16.0567 4.8554L16.7926 2.3804H17.732L18.4371 4.8026C18.6076 5.3933 18.7462 5.962 18.8529 6.5098H18.8848C18.9629 5.9763 19.0806 5.4076 19.2368 4.8026L19.866 2.3804H20.9979V2.3793Z" fill="white"/> <path d="M26.9742 7.5647H25.8214V4.5947C25.8214 3.6795 25.4738 3.2219 24.7764 3.2219C24.4343 3.2219 24.1582 3.3473 23.9437 3.5992C23.7314 3.8511 23.6236 4.1481 23.6236 4.488V7.5636H22.4708V3.861C22.4708 3.4056 22.4565 2.9117 22.429 2.3771H23.4421L23.496 3.1878H23.5279C23.6621 2.9359 23.8623 2.728 24.1252 2.5619C24.4376 2.3683 24.7874 2.2704 25.1702 2.2704C25.6542 2.2704 26.0568 2.4266 26.3769 2.7401C26.7751 3.124 26.9742 3.6971 26.9742 4.4583V7.5647Z" fill="white"/> <path d="M30.1532 7.5647H29.0015V0H30.1532V7.5647Z" fill="white"/> <path d="M36.9402 4.9291C36.9402 5.7266 36.7125 6.38 36.2571 6.8926C35.7797 7.4195 35.1461 7.6824 34.3574 7.6824C33.5951 7.6824 32.989 7.4305 32.538 6.9245C32.087 6.4196 31.8615 5.7827 31.8615 5.0149C31.8615 4.2119 32.0936 3.553 32.56 3.0415C33.0264 2.53 33.6534 2.2737 34.4421 2.2737C35.2044 2.2737 35.8149 2.5256 36.2791 3.0305C36.7191 3.5211 36.9402 4.1547 36.9402 4.9291ZM35.7434 4.9665C35.7434 4.488 35.64 4.0777 35.4343 3.7356C35.1934 3.322 34.848 3.1152 34.4014 3.1152C33.9372 3.1152 33.5852 3.322 33.3443 3.7356C33.1375 4.0777 33.0352 4.4946 33.0352 4.9874C33.0352 5.4659 33.1386 5.8762 33.3443 6.2183C33.594 6.6319 33.9416 6.8387 34.3904 6.8387C34.8304 6.8387 35.1747 6.6286 35.4233 6.2073C35.6378 5.8586 35.7434 5.445 35.7434 4.9665Z" fill="white"/> <path d="M42.5194 7.5647H41.4843L41.3985 6.9674H41.3666C41.0124 7.4437 40.5075 7.6824 39.8519 7.6824C39.3624 7.6824 38.9664 7.5251 38.6683 7.2127C38.3977 6.9289 38.2624 6.5758 38.2624 6.1567C38.2624 5.5231 38.5264 5.0402 39.0577 4.7058C39.5879 4.3714 40.3337 4.2075 41.294 4.2152V4.1184C41.294 3.4353 40.9354 3.0943 40.2171 3.0943C39.7056 3.0943 39.2546 3.223 38.8652 3.4782L38.6309 2.7214C39.1127 2.4233 39.7078 2.2737 40.4096 2.2737C41.7648 2.2737 42.4446 2.9887 42.4446 4.4187V6.3283C42.4446 6.8464 42.4699 7.2589 42.5194 7.5647ZM41.3226 5.7827V4.983C40.051 4.961 39.4152 5.3097 39.4152 6.028C39.4152 6.2986 39.4878 6.501 39.6363 6.6363C39.7848 6.7716 39.974 6.8387 40.1995 6.8387C40.4525 6.8387 40.689 6.7584 40.9046 6.5989C41.1213 6.4383 41.2544 6.2348 41.3039 5.9851C41.316 5.929 41.3226 5.8608 41.3226 5.7827Z" fill="white"/> <path d="M49.0699 7.5647H48.0469L47.993 6.732H47.9611C47.6344 7.3656 47.0778 7.6824 46.2957 7.6824C45.6709 7.6824 45.1506 7.4371 44.7381 6.9465C44.3256 6.4559 44.1199 5.819 44.1199 5.0369C44.1199 4.1976 44.3432 3.5178 44.792 2.9986C45.2265 2.5146 45.7589 2.2726 46.3925 2.2726C47.0888 2.2726 47.5761 2.5069 47.8533 2.9766H47.8753V0H49.0292V6.1677C49.0292 6.6726 49.0424 7.1379 49.0699 7.5647ZM47.8753 5.3779V4.5133C47.8753 4.3637 47.8643 4.2427 47.8434 4.1503C47.7785 3.8731 47.6388 3.6399 47.4265 3.4518C47.212 3.2637 46.9535 3.1691 46.6554 3.1691C46.2253 3.1691 45.8887 3.3396 45.6412 3.6817C45.3959 4.0238 45.2716 4.4605 45.2716 4.994C45.2716 5.5066 45.3893 5.9224 45.6258 6.2425C45.8755 6.5835 46.2121 6.754 46.6334 6.754C47.0118 6.754 47.3143 6.6121 47.5442 6.3272C47.7664 6.0643 47.8753 5.7475 47.8753 5.3779Z" fill="white"/> <path d="M58.9292 4.9291C58.9292 5.7266 58.7015 6.38 58.2461 6.8926C57.7687 7.4195 57.1373 7.6824 56.3464 7.6824C55.5863 7.6824 54.9802 7.4305 54.527 6.9245C54.076 6.4196 53.8505 5.7827 53.8505 5.0149C53.8505 4.2119 54.0826 3.553 54.549 3.0415C55.0154 2.53 55.6424 2.2737 56.4333 2.2737C57.1934 2.2737 57.8061 2.5256 58.2681 3.0305C58.7081 3.5211 58.9292 4.1547 58.9292 4.9291ZM57.7346 4.9665C57.7346 4.488 57.6312 4.0777 57.4255 3.7356C57.1824 3.322 56.8392 3.1152 56.3904 3.1152C55.9284 3.1152 55.5764 3.322 55.3333 3.7356C55.1265 4.0777 55.0242 4.4946 55.0242 4.9874C55.0242 5.4659 55.1276 5.8762 55.3333 6.2183C55.583 6.6319 55.9306 6.8387 56.3794 6.8387C56.8194 6.8387 57.1659 6.6286 57.4145 6.2073C57.6268 5.8586 57.7346 5.445 57.7346 4.9665Z" fill="white"/> <path d="M65.1277 7.5647H63.976V4.5947C63.976 3.6795 63.6284 3.2219 62.9299 3.2219C62.5878 3.2219 62.3117 3.3473 62.0983 3.5992C61.8849 3.8511 61.7782 4.1481 61.7782 4.488V7.5636H60.6243V3.861C60.6243 3.4056 60.6111 2.9117 60.5836 2.3771H61.5956L61.6495 3.1878H61.6814C61.8167 2.9359 62.0169 2.728 62.2787 2.5619C62.5922 2.3683 62.9409 2.2704 63.3248 2.2704C63.8077 2.2704 64.2103 2.4266 64.5304 2.7401C64.9297 3.124 65.1277 3.6971 65.1277 4.4583V7.5647Z" fill="white"/> <path d="M72.886 3.2428H71.6166V5.7618C71.6166 6.402 71.8421 6.7221 72.2887 6.7221C72.4955 6.7221 72.6671 6.7045 72.8024 6.6682L72.8321 7.5427C72.6044 7.6285 72.3052 7.6714 71.9367 7.6714C71.4813 7.6714 71.1271 7.5328 70.8708 7.2556C70.6134 6.9784 70.4858 6.512 70.4858 5.8575V3.2428H69.7279V2.3793H70.4858V1.4289L71.6155 1.0879V2.3782H72.8849L72.886 3.2428Z" fill="white"/> <path d="M78.9888 7.5647H77.8349V4.6167C77.8349 3.6872 77.4873 3.2219 76.791 3.2219C76.2564 3.2219 75.8912 3.4914 75.691 4.0304C75.6569 4.1437 75.6371 4.2823 75.6371 4.4451V7.5636H74.4854V0H75.6371V3.1251H75.6591C76.0221 2.5564 76.5424 2.2726 77.2167 2.2726C77.6941 2.2726 78.089 2.4288 78.4025 2.7423C78.793 3.1328 78.9888 3.7136 78.9888 4.4814V7.5647Z" fill="white"/> <path d="M85.2841 4.7267C85.2841 4.9335 85.2687 5.1073 85.2412 5.2492H81.7839C81.7993 5.7618 81.9643 6.1523 82.2844 6.4229C82.577 6.6649 82.9543 6.7859 83.4163 6.7859C83.9278 6.7859 84.3942 6.7045 84.8144 6.5406L84.9948 7.3414C84.5031 7.5548 83.9245 7.6615 83.2546 7.6615C82.4516 7.6615 81.8191 7.425 81.3615 6.952C80.9017 6.479 80.674 5.8443 80.674 5.0479C80.674 4.2658 80.8863 3.6146 81.3142 3.0954C81.7608 2.541 82.3647 2.2638 83.127 2.2638C83.8728 2.2638 84.4393 2.541 84.8221 3.0954C85.1312 3.5354 85.2841 4.0799 85.2841 4.7267ZM84.1841 4.4286C84.1929 4.0865 84.117 3.7917 83.9608 3.5431C83.7606 3.223 83.4559 3.0624 83.0434 3.0624C82.6672 3.0624 82.3603 3.2186 82.126 3.5321C81.9346 3.7818 81.8213 4.0799 81.7839 4.4286H84.1841Z" fill="white"/> </g></svg></svg>',
		'arrow-bold-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.75 9H14.25M9.75 13.5L14.25 9L9.75 4.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'arrow-bold-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.33333 8H12.6667M8.66667 12L12.6667 8L8.66667 4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'arrow-bold-14' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M2.91667 7H11.0833M7.58333 10.5L11.0833 7L7.58333 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'plus-14' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.5 7H10.5M7 3.5V10.5" stroke-width="1.28333" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'arrow-bold-24' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M5 12H19M13 18L19 12L13 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-truck' => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.3333 10.5V7H2.33333V18.6667H16.3333M16.3333 10.5V18.6667M16.3333 10.5H21L25.6667 15.1667V18.6667H16.3333" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M9.33333 21C9.33333 22.2887 8.28866 23.3333 7 23.3333C5.71134 23.3333 4.66667 22.2887 4.66667 21C4.66667 19.7113 5.71134 18.6667 7 18.6667C8.28866 18.6667 9.33333 19.7113 9.33333 21Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M23.3333 21C23.3333 22.2887 22.2887 23.3333 21 23.3333C19.7113 23.3333 18.6667 22.2887 18.6667 21C18.6667 19.7113 19.7113 18.6667 21 18.6667C22.2887 18.6667 23.3333 19.7113 23.3333 21Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-shield' => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M14 3.5L4.66667 7V14C4.66667 19.25 8.63333 23.3333 14 24.5C19.3667 23.3333 23.3333 19.25 23.3333 14V7L14 3.5Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M9.91667 14L12.8333 16.9167L18.0833 11.0833" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-star' => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M14 3.5L17.0333 10.0333L24.0333 10.85L18.7833 15.6333L20.1833 22.6333L14 19.25L7.81667 22.6333L9.21667 15.6333L3.96667 10.85L10.9667 10.0333L14 3.5Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-card' => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M5.83333 7H22.1667C23.4553 7 24.5 8.04467 24.5 9.33333V19.8333C24.5 21.122 23.4553 22.1667 22.1667 22.1667H5.83333C4.54467 22.1667 3.5 21.122 3.5 19.8333V9.33333C3.5 8.04467 4.54467 7 5.83333 7Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M3.5 11.6667H24.5M18.6667 16.9167H21" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-chat' => '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M24.5 14C24.4912 15.589 24.0769 17.1495 23.2963 18.5336C22.5156 19.9176 21.3945 21.0795 20.0392 21.909C18.6839 22.7386 17.1392 23.2084 15.5515 23.2739C13.9638 23.3394 12.3857 22.9984 10.9667 22.2833L4.66667 23.3333L5.83333 17.9667C5.30732 15.4913 5.78618 12.9084 7.16457 10.7861C8.54297 8.66381 10.708 7.17601 13.1833 6.65C15.6587 6.12399 18.2416 6.60285 20.3639 7.98124C22.4862 9.35963 23.974 11.5246 24.5 14Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'trust-truck-m' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M11.6667 8.33333V5.83333H2.5V13.3333H11.6667M11.6667 8.33333V13.3333M11.6667 8.33333H15L17.5 10.8333V13.3333H11.6667" stroke-width="1.41667" stroke-linejoin="round" stroke="currentColor"/><path d="M7.33333 14.5833C7.33333 15.4118 6.66176 16.0833 5.83333 16.0833C5.00491 16.0833 4.33333 15.4118 4.33333 14.5833C4.33333 13.7549 5.00491 13.0833 5.83333 13.0833C6.66176 13.0833 7.33333 13.7549 7.33333 14.5833Z" stroke-width="1.41667" stroke="currentColor"/><path d="M15.6667 14.5833C15.6667 15.4118 14.9951 16.0833 14.1667 16.0833C13.3382 16.0833 12.6667 15.4118 12.6667 14.5833C12.6667 13.7549 13.3382 13.0833 14.1667 13.0833C14.9951 13.0833 15.6667 13.7549 15.6667 14.5833Z" stroke-width="1.41667" stroke="currentColor"/></g></svg>',
		'trust-shield-m' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M10 2.5L15.8333 5V9.16667C15.8333 12.9167 13.3333 15.8333 10 17.5C6.66667 15.8333 4.16667 12.9167 4.16667 9.16667V5L10 2.5Z" stroke-width="1.41667" stroke-linejoin="round" stroke="currentColor"/><path d="M7.5 10L9.16667 11.6667L12.5 8.33333" stroke-width="1.41667" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'trust-card-m' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.16667 5H15.8333C16.7538 5 17.5 5.74619 17.5 6.66667V13.3333C17.5 14.2538 16.7538 15 15.8333 15H4.16667C3.24619 15 2.5 14.2538 2.5 13.3333V6.66667C2.5 5.74619 3.24619 5 4.16667 5Z" stroke-width="1.41667" stroke="currentColor"/><path d="M2.5 8.33333H17.5" stroke-width="1.41667" stroke="currentColor"/></g></svg>',
		'trust-headset-m' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.16667 15V10C4.16667 8.4529 4.78125 6.96917 5.87521 5.87521C6.96917 4.78125 8.4529 4.16667 10 4.16667C11.5471 4.16667 13.0308 4.78125 14.1248 5.87521C15.2188 6.96917 15.8333 8.4529 15.8333 10V15" stroke-width="1.41667" stroke="currentColor"/><path d="M3.75 10.8333H4.58333C5.27369 10.8333 5.83333 11.393 5.83333 12.0833V14.5833C5.83333 15.2737 5.27369 15.8333 4.58333 15.8333H3.75C3.05964 15.8333 2.5 15.2737 2.5 14.5833V12.0833C2.5 11.393 3.05964 10.8333 3.75 10.8333Z" stroke-width="1.41667" stroke="currentColor"/><path d="M15.4167 10.8333H16.25C16.9404 10.8333 17.5 11.393 17.5 12.0833V14.5833C17.5 15.2737 16.9404 15.8333 16.25 15.8333H15.4167C14.7263 15.8333 14.1667 15.2737 14.1667 14.5833V12.0833C14.1667 11.393 14.7263 10.8333 15.4167 10.8333Z" stroke-width="1.41667" stroke="currentColor"/></g></svg>',
		'chevron-left-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M13.75 5.5L8.25 11L13.75 16.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'chevron-right-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M8.25 5.5L13.75 11L8.25 16.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'arrow-left-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M12.6667 8H3.33333M7.33333 12L3.33333 8L7.33333 4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'chevron-down-17' => '<svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.25 6.375L8.5 10.625L12.75 6.375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'chevron-down-14' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.5 5.25L7 8.75L10.5 5.25" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'check-circle-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_8)"><path d="M9 17.25C13.5563 17.25 17.25 13.5563 17.25 9C17.25 4.44365 13.5563 0.75 9 0.75C4.44365 0.75 0.75 4.44365 0.75 9C0.75 13.5563 4.44365 17.25 9 17.25Z" fill="#C8102E"/><path d="M5.625 9.375L7.875 11.625L12.375 6.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/></g><defs><clipPath id="clip0_0_8"><rect width="18" height="18" fill="white"/></clipPath></defs></svg>',
		'arrow-right-14' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M2.91667 7H11.0833M7.58333 10.5L11.0833 7L7.58333 3.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'chevron-down-14-bold' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.5 5.25L7 8.75L10.5 5.25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'plus-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M9 3.75V14.25M3.75 9H14.25" stroke-width="2" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'linkedin' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.6304 0C7.44602 0 0 7.44602 0 16.6304C0 25.8149 7.44602 33.2609 16.6304 33.2609C25.8149 33.2609 33.2609 25.8149 33.2609 16.6304C33.2609 7.44602 25.8149 0 16.6304 0Z" fill="white"/><path d="M11.4 12.5C12.45 12.5 13.3 11.65 13.3 10.6C13.3 9.55 12.45 8.7 11.4 8.7C10.35 8.7 9.5 9.55 9.5 10.6C9.5 11.65 10.35 12.5 11.4 12.5ZM9.7 13.6H13.1V24H9.7V13.6ZM15.4 13.6H18.6V15.05C19.1 14.15 20.3 13.3 22.1 13.3C25.5 13.3 26.1 15.5 26.1 18.4V24H22.7V19C22.7 17.8 22.7 16.25 21 16.25C19.3 16.25 19.05 17.55 19.05 18.9V24H15.4V13.6Z" fill="#16181F"/></g></svg>',
		// Product page.
		'pdp-hammer' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.8333 5.5L16.5 9.16667M2.75 19.25L11 11M11 2.75L19.25 11L16.5 13.75L8.25 5.5L11 2.75Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-pen' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.66667 18.3333H7.33333L17.4167 8.25L13.75 4.58333L3.66667 14.6667V18.3333Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-camera' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.66667 7.33333H6.41667L8.25 4.58333H13.75L15.5833 7.33333H18.3333V17.4167H3.66667V7.33333Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M14.2083 11.9167C14.2083 13.6886 12.7719 15.125 11 15.125C9.22809 15.125 7.79167 13.6886 7.79167 11.9167C7.79167 10.1448 9.22809 8.70833 11 8.70833C12.7719 8.70833 14.2083 10.1448 14.2083 11.9167Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-shield' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 2.75L3.66667 5.5V11C3.66667 15.125 6.78333 18.3333 11 19.25C15.2167 18.3333 18.3333 15.125 18.3333 11V5.5L11 2.75Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M7.79167 11L10.0833 13.2917L14.2083 8.70833" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-truck' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.8333 8.25V5.5H1.83333V14.6667H12.8333M12.8333 8.25V14.6667M12.8333 8.25H16.5L20.1667 11.9167V14.6667H12.8333" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M7.33333 16.5C7.33333 17.5125 6.51252 18.3333 5.5 18.3333C4.48748 18.3333 3.66667 17.5125 3.66667 16.5C3.66667 15.4875 4.48748 14.6667 5.5 14.6667C6.51252 14.6667 7.33333 15.4875 7.33333 16.5Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M18.3333 16.5C18.3333 17.5125 17.5125 18.3333 16.5 18.3333C15.4875 18.3333 14.6667 17.5125 14.6667 16.5C14.6667 15.4875 15.4875 14.6667 16.5 14.6667C17.5125 14.6667 18.3333 15.4875 18.3333 16.5Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-chat' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.25 11C19.2431 12.2485 18.9176 13.4746 18.3042 14.5621C17.6909 15.6496 16.81 16.5625 15.7451 17.2142C14.6802 17.866 13.4665 18.2351 12.2191 18.2866C10.9716 18.3381 9.73163 18.0702 8.61667 17.5083L3.66667 18.3333L4.58333 14.1167C4.17004 12.1717 4.54629 10.1423 5.62931 8.47479C6.71233 6.80728 8.41341 5.6383 10.3583 5.225C12.3033 4.8117 14.3327 5.18795 16.0002 6.27098C17.6677 7.354 18.8367 9.05508 19.25 11Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-share' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.0846 4.16634C17.0846 5.31693 16.1519 6.24967 15.0013 6.24967C13.8507 6.24967 12.918 5.31693 12.918 4.16634C12.918 3.01575 13.8507 2.08301 15.0013 2.08301C16.1519 2.08301 17.0846 3.01575 17.0846 4.16634Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M7.08464 10.0003C7.08464 11.1509 6.1519 12.0837 5.0013 12.0837C3.85071 12.0837 2.91797 11.1509 2.91797 10.0003C2.91797 8.84973 3.85071 7.91699 5.0013 7.91699C6.1519 7.91699 7.08464 8.84973 7.08464 10.0003Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M17.0846 15.8333C17.0846 16.9839 16.1519 17.9167 15.0013 17.9167C13.8507 17.9167 12.918 16.9839 12.918 15.8333C12.918 14.6827 13.8507 13.75 15.0013 13.75C16.1519 13.75 17.0846 14.6827 17.0846 15.8333Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M6.83203 8.99967L13.1654 5.33301M6.83203 10.9997L13.1654 14.6663" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-play' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 5V19L19 12L8 5Z" fill="currentColor"/></svg>',
		'pdp-star' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 2L9.73333 5.73333L13.7333 6.2L10.7333 8.93333L11.5333 12.9333L8 11L4.46667 12.9333L5.26667 8.93333L2.26667 6.2L6.26667 5.73333L8 2Z" fill="currentColor"/></svg>',
		'pdp-minus' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.75 9H14.25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-plus' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 3.75V14.25M3.75 9H14.25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'pdp-acc' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path class="cs-acc-v" d="M8 3.33333V12.6667" stroke-width="2" stroke-linecap="round" stroke="currentColor"/><path d="M3.33333 8H12.6667" stroke-width="2" stroke-linecap="round" stroke="currentColor"/></svg>',
		'pdp-check' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 7.29167L5.83333 9.625L10.5 4.375" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'filter-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 5H17M6 10H14M8.5 15H11.5" stroke-width="1.7" stroke-linecap="round" stroke="currentColor"/></svg>',
		'filter-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 5.25H15M5.25 9H12.75M7.5 12.75H10.5" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/></svg>',
		'sliders-22' => '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.66667 6.41667H12.8333M16.5 6.41667H18.3333M3.66667 15.5833H7.33333M11 15.5833H18.3333" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M16.5 6.41667C16.5 7.42919 15.6792 8.25 14.6667 8.25C13.6541 8.25 12.8333 7.42919 12.8333 6.41667C12.8333 5.40414 13.6541 4.58333 14.6667 4.58333C15.6792 4.58333 16.5 5.40414 16.5 6.41667Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M11 15.5833C11 16.5959 10.1792 17.4167 9.16667 17.4167C8.15414 17.4167 7.33333 16.5959 7.33333 15.5833C7.33333 14.5708 8.15414 13.75 9.16667 13.75C10.1792 13.75 11 14.5708 11 15.5833Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'chevron-up-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 10L8 6L12 10" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'chevron-down-16b' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6L8 10L12 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'tick-12' => '<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 6.2L5 8.5L9.5 3.5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'search-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.5 7C11.5 9.48528 9.48528 11.5 7 11.5C4.51472 11.5 2.5 9.48528 2.5 7C2.5 4.51472 4.51472 2.5 7 2.5C9.48528 2.5 11.5 4.51472 11.5 7Z" stroke-width="1.5" stroke="currentColor"/><path d="M10.5 10.5L13.5 13.5" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/></svg>',
		'x-14' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 3.5L10.5 10.5M10.5 3.5L3.5 10.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'x-12' => '<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 3.5L8.5 8.5M8.5 3.5L3.5 8.5" stroke-width="1.1" stroke-linecap="round" stroke="currentColor"/></svg>',
		'close-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 4.5L13.5 13.5M13.5 4.5L4.5 13.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'close-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.66667 4.66667L11.3333 11.3333M11.3333 4.66667L4.66667 11.3333" stroke-width="1.33333" stroke-linecap="round" stroke="currentColor"/></svg>',
		'check-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 9.375L7.5 12.375L13.5 5.625" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'size-bat-3' => '<svg width="28" height="96" viewBox="0 0 28 96" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_27)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V37C11 38.6569 12.3431 40 14 40C15.6569 40 17 38.6569 17 37V3Z" fill="#C9D6E3"/><path d="M19.5 34H8.5C7.67157 34 7 34.6716 7 35.5C7 36.3284 7.67157 37 8.5 37H19.5C20.3284 37 21 36.3284 21 35.5C21 34.6716 20.3284 34 19.5 34Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 36H9C6.79086 36 5 37.7909 5 40V92C5 94.2091 6.79086 96 9 96H19C21.2091 96 23 94.2091 23 92V40C23 37.7909 21.2091 36 19 36Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_27"><rect width="28" height="96" fill="white"/></clipPath></defs></svg>',
		'size-bat-4' => '<svg width="28" height="106" viewBox="0 0 28 106" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_23)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V41C11 42.6569 12.3431 44 14 44C15.6569 44 17 42.6569 17 41V3Z" fill="#C9D6E3"/><path d="M19.5 38H8.5C7.67157 38 7 38.6716 7 39.5C7 40.3284 7.67157 41 8.5 41H19.5C20.3284 41 21 40.3284 21 39.5C21 38.6716 20.3284 38 19.5 38Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 40H9C6.79086 40 5 41.7909 5 44V102C5 104.209 6.79086 106 9 106H19C21.2091 106 23 104.209 23 102V44C23 41.7909 21.2091 40 19 40Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_23"><rect width="28" height="106" fill="white"/></clipPath></defs></svg>',
		'size-bat-5' => '<svg width="28" height="116" viewBox="0 0 28 116" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_18)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V45C11 46.6569 12.3431 48 14 48C15.6569 48 17 46.6569 17 45V3Z" fill="#C9D6E3"/><path d="M19.5 42H8.5C7.67157 42 7 42.6716 7 43.5C7 44.3284 7.67157 45 8.5 45H19.5C20.3284 45 21 44.3284 21 43.5C21 42.6716 20.3284 42 19.5 42Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 44H9C6.79086 44 5 45.7909 5 48V112C5 114.209 6.79086 116 9 116H19C21.2091 116 23 114.209 23 112V48C23 45.7909 21.2091 44 19 44Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_18"><rect width="28" height="116" fill="white"/></clipPath></defs></svg>',
		'size-bat-6' => '<svg width="28" height="126" viewBox="0 0 28 126" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_31)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V49C11 50.6569 12.3431 52 14 52C15.6569 52 17 50.6569 17 49V3Z" fill="#C9D6E3"/><path d="M19.5 46H8.5C7.67157 46 7 46.6716 7 47.5C7 48.3284 7.67157 49 8.5 49H19.5C20.3284 49 21 48.3284 21 47.5C21 46.6716 20.3284 46 19.5 46Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 48H9C6.79086 48 5 49.7909 5 52V122C5 124.209 6.79086 126 9 126H19C21.2091 126 23 124.209 23 122V52C23 49.7909 21.2091 48 19 48Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_31"><rect width="28" height="126" fill="white"/></clipPath></defs></svg>',
		'size-bat-h' => '<svg width="28" height="136" viewBox="0 0 28 136" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_10)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V53C11 54.6569 12.3431 56 14 56C15.6569 56 17 54.6569 17 53V3Z" fill="#C9D6E3"/><path d="M19.5 50H8.5C7.67157 50 7 50.6716 7 51.5C7 52.3284 7.67157 53 8.5 53H19.5C20.3284 53 21 52.3284 21 51.5C21 50.6716 20.3284 50 19.5 50Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 52H9C6.79086 52 5 53.7909 5 56V132C5 134.209 6.79086 136 9 136H19C21.2091 136 23 134.209 23 132V56C23 53.7909 21.2091 52 19 52Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_10"><rect width="28" height="136" fill="white"/></clipPath></defs></svg>',
		'size-bat-sh' => '<svg width="28" height="146" viewBox="0 0 28 146" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_14)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V56C11 57.6569 12.3431 59 14 59C15.6569 59 17 57.6569 17 56V3Z" fill="#C8102E"/><path d="M19.5 53H8.5C7.67157 53 7 53.6716 7 54.5C7 55.3284 7.67157 56 8.5 56H19.5C20.3284 56 21 55.3284 21 54.5C21 53.6716 20.3284 53 19.5 53Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 55H9C6.79086 55 5 56.7909 5 59V142C5 144.209 6.79086 146 9 146H19C21.2091 146 23 144.209 23 142V59C23 56.7909 21.2091 55 19 55Z" fill="#E8D3A8" stroke-width="2" stroke="#C8102E"/></g><defs><clipPath id="clip0_0_14"><rect width="28" height="146" fill="white"/></clipPath></defs></svg>',
		'size-bat-lh' => '<svg width="28" height="156" viewBox="0 0 28 156" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_0_6)"><path class="cs-sg-bat__handle" d="M17 3C17 1.34315 15.6569 0 14 0C12.3431 0 11 1.34315 11 3V60C11 61.6569 12.3431 63 14 63C15.6569 63 17 61.6569 17 60V3Z" fill="#C9D6E3"/><path d="M19.5 57H8.5C7.67157 57 7 57.6716 7 58.5C7 59.3284 7.67157 60 8.5 60H19.5C20.3284 60 21 59.3284 21 58.5C21 57.6716 20.3284 57 19.5 57Z" fill="#0A061A"/><path class="cs-sg-bat__blade" d="M19 59H9C6.79086 59 5 60.7909 5 63V152C5 154.209 6.79086 156 9 156H19C21.2091 156 23 154.209 23 152V63C23 60.7909 21.2091 59 19 59Z" fill="#E8D3A8" stroke="#D4BE92"/></g><defs><clipPath id="clip0_0_6"><rect width="28" height="156" fill="white"/></clipPath></defs></svg>',
		'whatsapp-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M17.5 10C17.4937 11.135 17.1978 12.2496 16.6402 13.2383C16.0826 14.2269 15.2818 15.0568 14.3137 15.6493C13.3456 16.2419 12.2423 16.5774 11.1082 16.6242C9.97417 16.671 8.84694 16.4274 7.83333 15.9167L3.33333 16.6667L4.16667 12.8333C3.79094 11.0652 4.13299 9.22028 5.11755 7.70436C6.10212 6.18844 7.64856 5.12572 9.41667 4.75C11.1848 4.37428 13.0297 4.71632 14.5456 5.70089C16.0616 6.68545 17.1243 8.23189 17.5 10Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'whatsapp-18' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.75 9C15.7444 10.0215 15.478 11.0247 14.9762 11.9144C14.4743 12.8042 13.7536 13.5511 12.8824 14.0844C12.0111 14.6177 11.0181 14.9197 9.99741 14.9618C8.97675 15.0039 7.96224 14.7847 7.05 14.325L3 15L3.75 11.55C3.41185 9.9587 3.71969 8.29825 4.6058 6.93392C5.49191 5.56959 6.8837 4.61315 8.475 4.275C10.0663 3.93685 11.7268 4.24469 13.0911 5.1308C14.4554 6.01691 15.4118 7.4087 15.75 9Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'tiktok' => '<svg width="33.2609" height="33.2609" viewBox="0 0 33.2609 33.2609" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.6304 0C7.44602 0 0 7.44602 0 16.6304C0 25.8149 7.44602 33.2609 16.6304 33.2609C25.8149 33.2609 33.2609 25.8149 33.2609 16.6304C33.2609 7.44602 25.8149 0 16.6304 0Z" fill="white"/><path d="M19.6 7.8H16.3V20.4C16.3 21.92 15.07 23.15 13.55 23.15C12.03 23.15 10.8 21.92 10.8 20.4C10.8 18.88 12.03 17.65 13.55 17.65C13.84 17.65 14.12 17.7 14.38 17.78V14.38C14.11 14.34 13.83 14.32 13.55 14.32C10.18 14.32 7.45 17.04 7.45 20.4C7.45 23.76 10.18 26.48 13.55 26.48C16.92 26.48 19.6 23.76 19.6 20.4V13.9C20.85 14.8 22.38 15.33 24.05 15.33V12.03C21.6 12.03 19.6 10.13 19.6 7.8Z" fill="#16181F"/></g></svg>',
		'about-shield' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M13 3.25L20.5833 6.5V11.9167C20.5833 16.7917 17.3333 20.5833 13 22.75C8.66667 20.5833 5.41667 16.7917 5.41667 11.9167V6.5L13 3.25Z" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/><path d="M9.75 13L11.9167 15.1667L16.25 10.8333" stroke-width="1.84167" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'about-truck' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M15.1667 10.8333V7.58333H3.25V17.3333H15.1667M15.1667 10.8333V17.3333M15.1667 10.8333H19.5L22.75 14.0833V17.3333H15.1667" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/><path d="M9.53333 18.9583C9.53333 20.0353 8.66029 20.9083 7.58333 20.9083C6.50638 20.9083 5.63333 20.0353 5.63333 18.9583C5.63333 17.8814 6.50638 17.0083 7.58333 17.0083C8.66029 17.0083 9.53333 17.8814 9.53333 18.9583Z" stroke-width="1.84167" stroke="currentColor"/><path d="M20.3667 18.9583C20.3667 20.0353 19.4936 20.9083 18.4167 20.9083C17.3397 20.9083 16.4667 20.0353 16.4667 18.9583C16.4667 17.8814 17.3397 17.0083 18.4167 17.0083C19.4936 17.0083 20.3667 17.8814 20.3667 18.9583Z" stroke-width="1.84167" stroke="currentColor"/></g></svg>',
		'about-chat' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M13 3.25C11.288 3.2489 9.60587 3.69861 8.12281 4.55391C6.63975 5.4092 5.40804 6.63992 4.55156 8.12229C3.69508 9.60466 3.24402 11.2864 3.24375 12.9984C3.24347 14.7105 3.69399 16.3924 4.55 17.875L3.25 22.75L8.23333 21.45C9.53258 22.1977 10.9867 22.6358 12.4828 22.7302C13.9789 22.8246 15.4766 22.5727 16.8595 21.9942C18.2424 21.4157 19.4733 20.526 20.4565 19.3945C21.4397 18.2629 22.1487 16.9199 22.5285 15.4698C22.9083 14.0196 22.9486 12.5015 22.6463 11.0332C22.344 9.56499 21.7072 8.18622 20.7854 7.00409C19.8637 5.82196 18.6817 4.86829 17.3314 4.2172C15.9812 3.56611 14.499 3.23514 13 3.25Z" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'about-swap' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.33333 13C4.33146 11.2388 4.86619 9.51889 5.86631 8.06924C6.86643 6.61958 8.28447 5.50903 9.93156 4.88549C11.5787 4.26195 13.3766 4.15501 15.086 4.57892C16.7954 5.00282 18.3351 5.93745 19.5 7.25833M21.6667 13C21.6685 14.7612 21.1338 16.4811 20.1337 17.9308C19.1336 19.3804 17.7155 20.491 16.0684 21.1145C14.4213 21.738 12.6234 21.845 10.914 21.4211C9.20458 20.9972 7.6649 20.0625 6.5 18.7417" stroke-width="1.84167" stroke-linecap="round" stroke="currentColor"/><path d="M19.5 3.25V7.58333H15.1667M6.5 22.75V18.4167H10.8333" stroke-width="1.84167" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'contact-whatsapp' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M13 3.25C11.288 3.2489 9.60587 3.69861 8.12281 4.55391C6.63975 5.4092 5.40804 6.63992 4.55156 8.12229C3.69508 9.60466 3.24402 11.2864 3.24375 12.9984C3.24347 14.7105 3.69399 16.3924 4.55 17.875L3.25 22.75L8.23333 21.45C9.53258 22.1977 10.9867 22.6358 12.4828 22.7302C13.9789 22.8246 15.4766 22.5727 16.8595 21.9942C18.2424 21.4157 19.4733 20.526 20.4565 19.3945C21.4397 18.2629 22.1487 16.9199 22.5285 15.4698C22.9083 14.0196 22.9486 12.5015 22.6463 11.0332C22.344 9.56499 21.7072 8.18622 20.7854 7.00409C19.8637 5.82196 18.6817 4.86829 17.3314 4.2172C15.9812 3.56611 14.499 3.23514 13 3.25Z" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/><path d="M9.75 10.2917C10.2917 12.4583 12.4583 14.625 14.625 15.1667L15.7083 14.0833L17.6583 14.95L17.225 16.6833C13.4333 17.0083 9.64167 13.2167 9.96667 9.425L11.7 8.66667L12.5667 10.6167L11.4833 11.7" stroke-width="1.3" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'contact-phone' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M5.41667 4.33333H9.75L11.9167 9.75L9.20833 11.375C10.3685 13.7275 12.2725 15.6315 14.625 16.7917L16.25 14.0833L21.6667 16.25V20.5833C21.6667 21.158 21.4384 21.7091 21.0321 22.1154C20.6257 22.5217 20.0746 22.75 19.5 22.75C15.2742 22.4932 11.2885 20.6987 8.2949 17.7051C5.3013 14.7115 3.5068 10.7258 3.25 6.5C3.25 5.92536 3.47827 5.37426 3.8846 4.96793C4.29093 4.56161 4.84203 4.33333 5.41667 4.33333Z" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'contact-mail' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M5.95833 5.41667H20.0417C21.5374 5.41667 22.75 6.62923 22.75 8.125V17.875C22.75 19.3708 21.5374 20.5833 20.0417 20.5833H5.95833C4.46256 20.5833 3.25 19.3708 3.25 17.875V8.125C3.25 6.62923 4.46256 5.41667 5.95833 5.41667Z" stroke-width="1.84167" stroke="currentColor"/><path d="M3.79167 7.04167L13 14.0833L22.2083 7.04167" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'contact-pin' => '<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M13 22.75C13 22.75 5.41667 16.0333 5.41667 10.2917C5.41667 8.28044 6.21562 6.35159 7.63777 4.92944C9.05992 3.50729 10.9888 2.70833 13 2.70833C15.0112 2.70833 16.9401 3.50729 18.3622 4.92944C19.7844 6.35159 20.5833 8.28044 20.5833 10.2917C20.5833 16.0333 13 22.75 13 22.75Z" stroke-width="1.84167" stroke-linejoin="round" stroke="currentColor"/><path d="M15.7083 10.2917C15.7083 11.7874 14.4958 13 13 13C11.5042 13 10.2917 11.7874 10.2917 10.2917C10.2917 8.7959 11.5042 7.58333 13 7.58333C14.4958 7.58333 15.7083 8.7959 15.7083 10.2917Z" stroke-width="1.84167" stroke="currentColor"/></g></svg>',
		'contact-pin-24' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M12 21C12 21 5 14.8 5 9.5C5 7.64348 5.7375 5.86301 7.05025 4.55025C8.36301 3.2375 10.1435 2.5 12 2.5C13.8565 2.5 15.637 3.2375 16.9497 4.55025C18.2625 5.86301 19 7.64348 19 9.5C19 14.8 12 21 12 21Z" stroke-width="1.7" stroke-linejoin="round" stroke="currentColor"/><path d="M14.5 9.5C14.5 10.8807 13.3807 12 12 12C10.6193 12 9.5 10.8807 9.5 9.5C9.5 8.11929 10.6193 7 12 7C13.3807 7 14.5 8.11929 14.5 9.5Z" stroke-width="1.7" stroke="currentColor"/></g></svg>',
		'contact-clip' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.6667 9.58333L10 16.25C9.19762 16.8518 8.20509 17.144 7.20463 17.0729C6.20417 17.0018 5.26294 16.5722 4.55372 15.8629C3.84451 15.1537 3.41492 14.2125 3.34382 13.212C3.27272 12.2116 3.56488 11.2191 4.16667 10.4167L11.25 3.33333C11.7694 2.81395 12.4738 2.52217 13.2083 2.52217C13.9429 2.52217 14.6473 2.81395 15.1667 3.33333C15.686 3.85272 15.9778 4.55715 15.9778 5.29167C15.9778 6.02618 15.686 6.73062 15.1667 7.25L8.08333 14.1667C7.81327 14.4067 7.46172 14.5344 7.10057 14.5238C6.73943 14.5132 6.396 14.365 6.14052 14.1095C5.88505 13.854 5.73684 13.5106 5.72621 13.1494C5.71557 12.7883 5.84333 12.4367 6.08333 12.1667L12.5 5.83333" stroke-width="1.41667" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'contact-whatsapp-20' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M10 2.5C8.68307 2.49916 7.38913 2.84509 6.24831 3.50301C5.1075 4.16092 4.16003 5.10763 3.5012 6.24792C2.84237 7.3882 2.4954 8.68186 2.49519 9.9988C2.49498 11.3157 2.84153 12.6095 3.5 13.75L2.5 17.5L6.33333 16.5C7.33275 17.0752 8.45133 17.4122 9.60216 17.4848C10.753 17.5574 11.905 17.3636 12.9688 16.9186C14.0326 16.4736 14.9794 15.7893 15.7357 14.9188C16.4921 14.0484 17.0375 13.0153 17.3296 11.8998C17.6218 10.7843 17.6528 9.61651 17.4202 8.4871C17.1877 7.35768 16.6979 6.2971 15.9888 5.38776C15.2797 4.47843 14.3705 3.74484 13.3319 3.244C12.2932 2.74316 11.1531 2.48857 10 2.5Z" stroke-width="1.41667" stroke-linejoin="round" stroke="currentColor"/><path d="M7.5 7.91667C7.91667 9.58333 9.58333 11.25 11.25 11.6667L12.0833 10.8333L13.5833 11.5L13.25 12.8333C10.3333 13.0833 7.41667 10.1667 7.66667 7.25L9 6.66667L9.66667 8.16667L8.83333 9" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'plus-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4 8H12M8 4V12" stroke-width="1.33333" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'minus-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4 8H12" stroke-width="1.33333" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'social-instagram' => '<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M10.2708 4.22917H18.7292C22.0659 4.22917 24.7708 6.93411 24.7708 10.2708V18.7292C24.7708 22.0659 22.0659 24.7708 18.7292 24.7708H10.2708C6.93411 24.7708 4.22917 22.0659 4.22917 18.7292V10.2708C4.22917 6.93411 6.93411 4.22917 10.2708 4.22917Z" stroke-width="2.175" stroke="currentColor"/><path d="M19.3333 14.5C19.3333 17.1694 17.1694 19.3333 14.5 19.3333C11.8306 19.3333 9.66667 17.1694 9.66667 14.5C9.66667 11.8306 11.8306 9.66667 14.5 9.66667C17.1694 9.66667 19.3333 11.8306 19.3333 14.5Z" stroke-width="2.175" stroke="currentColor"/><path d="M20.9042 9.425C21.6382 9.425 22.2333 8.82991 22.2333 8.09583C22.2333 7.36175 21.6382 6.76667 20.9042 6.76667C20.1701 6.76667 19.575 7.36175 19.575 8.09583C19.575 8.82991 20.1701 9.425 20.9042 9.425Z" fill="currentColor"/></g></svg>',
		'social-facebook' => '<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.9167 9.66667H19.9375V5.4375H16.9167C13.8958 5.4375 12.0833 7.37083 12.0833 10.2708V13.2917H9.0625V17.5208H12.0833V25.375H16.3125V17.5208H19.3333L19.9375 13.2917H16.3125V10.6333C16.3125 10.0292 16.5542 9.66667 16.9167 9.66667Z" fill="currentColor"/></g></svg>',
		'social-youtube' => '<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M7.85417 6.64583H21.1458C23.8152 6.64583 25.9792 8.80979 25.9792 11.4792V17.5208C25.9792 20.1902 23.8152 22.3542 21.1458 22.3542H7.85417C5.18479 22.3542 3.02083 20.1902 3.02083 17.5208V11.4792C3.02083 8.80979 5.18479 6.64583 7.85417 6.64583Z" stroke-width="2.175" stroke="currentColor"/><path d="M12.0833 11.1167V17.8833L18.125 14.5L12.0833 11.1167Z" fill="currentColor"/></g></svg>',
		'social-x' => '<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M4.83333 4.83333H10.2708L24.1667 24.1667H18.7292L4.83333 4.83333Z" stroke-width="1.93333" stroke-linejoin="round" stroke="currentColor"/><path d="M23.5625 4.83333L16.4333 12.8083M12.5667 16.1917L5.4375 24.1667" stroke-width="1.93333" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'share-x' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M3.33333 3.33333L16.6667 16.6667M16.6667 3.33333L3.33333 16.6667" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'share-facebook' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M11.6667 6.66667H13.3333V3.75H11.25C9.16667 3.75 8.33333 5 8.33333 6.66667V8.33333H6.66667V11.25H8.33333V16.6667H11.25V11.25H13.3333L13.75 8.33333H11.25V7.08333C11.25 6.83333 11.4167 6.66667 11.6667 6.66667Z" fill="currentColor"/></g></svg>',
		'share-whatsapp' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M10 2.5C8.68307 2.49916 7.38913 2.84509 6.24831 3.50301C5.1075 4.16092 4.16003 5.10763 3.5012 6.24792C2.84237 7.3882 2.4954 8.68186 2.49519 9.9988C2.49498 11.3157 2.84153 12.6095 3.5 13.75L2.5 17.5L6.33333 16.5C7.33275 17.0752 8.45133 17.4122 9.60216 17.4848C10.753 17.5574 11.905 17.3636 12.9688 16.9186C14.0326 16.4736 14.9794 15.7893 15.7357 14.9188C16.4921 14.0484 17.0375 13.0153 17.3296 11.8998C17.6218 10.7843 17.6528 9.61651 17.4202 8.4871C17.1877 7.35768 16.6979 6.2971 15.9888 5.38776C15.2797 4.47843 14.3705 3.74484 13.3319 3.244C12.2932 2.74316 11.1531 2.48857 10 2.5Z" stroke-width="1.5" stroke-linejoin="round" stroke="currentColor"/></g></svg>',
		'share-link' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M8.33333 11.6667C8.6435 11.9816 9.01321 12.2317 9.42094 12.4025C9.82868 12.5732 10.2663 12.6611 10.7083 12.6611C11.1504 12.6611 11.588 12.5732 11.9957 12.4025C12.4035 12.2317 12.7732 11.9816 13.0833 11.6667L15.5833 9.16667C16.2132 8.53678 16.5671 7.68246 16.5671 6.79167C16.5671 5.90087 16.2132 5.04656 15.5833 4.41667C14.9534 3.78678 14.0991 3.43291 13.2083 3.43291C12.3175 3.43291 11.4632 3.78678 10.8333 4.41667L10 5.25M11.6667 8.33333C11.3565 8.01838 10.9868 7.76827 10.5791 7.59755C10.1713 7.42683 9.7337 7.33891 9.29167 7.33891C8.84963 7.33891 8.41201 7.42683 8.00428 7.59755C7.59654 7.76827 7.22683 8.01838 6.91667 8.33333L4.41667 10.8333C3.78678 11.4632 3.43291 12.3175 3.43291 13.2083C3.43291 14.0991 3.78678 14.9534 4.41667 15.5833C5.04656 16.2132 5.90087 16.5671 6.79167 16.5671C7.68246 16.5671 8.53678 16.2132 9.16667 15.5833L10 14.75" stroke-width="1.5" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'share-16' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M5.66667 8C5.66667 8.92047 4.92047 9.66667 4 9.66667C3.07953 9.66667 2.33333 8.92047 2.33333 8C2.33333 7.07953 3.07953 6.33333 4 6.33333C4.92047 6.33333 5.66667 7.07953 5.66667 8Z" stroke-width="1.2" stroke="currentColor"/><path d="M13 4C13 4.92047 12.2538 5.66667 11.3333 5.66667C10.4129 5.66667 9.66667 4.92047 9.66667 4C9.66667 3.07953 10.4129 2.33333 11.3333 2.33333C12.2538 2.33333 13 3.07953 13 4Z" stroke-width="1.2" stroke="currentColor"/><path d="M13 12C13 12.9205 12.2538 13.6667 11.3333 13.6667C10.4129 13.6667 9.66667 12.9205 9.66667 12C9.66667 11.0795 10.4129 10.3333 11.3333 10.3333C12.2538 10.3333 13 11.0795 13 12Z" stroke-width="1.2" stroke="currentColor"/><path d="M5.53333 7.2L9.8 4.8M5.53333 8.8L9.8 11.2" stroke-width="1.2" stroke="currentColor"/></g></svg>',
		'plus-14-bold' => '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M2.5 7H11.5M7 2.5V11.5" stroke-width="1.8" stroke-linecap="round" stroke="currentColor"/></g></svg>',
		'account-grid' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.25" y="3.25" width="5.5" height="5.5" rx="1.5" stroke-width="1.8" stroke="currentColor"/><rect x="11.25" y="3.25" width="5.5" height="5.5" rx="1.5" stroke-width="1.8" stroke="currentColor"/><rect x="3.25" y="11.25" width="5.5" height="5.5" rx="1.5" stroke-width="1.8" stroke="currentColor"/><rect x="11.25" y="11.25" width="5.5" height="5.5" rx="1.5" stroke-width="1.8" stroke="currentColor"/></svg>',
		'account-download' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 3.33V12.5M10 12.5L6.25 8.75M10 12.5L13.75 8.75M3.33 14.17V15.83C3.33 16.29 3.71 16.67 4.17 16.67H15.83C16.29 16.67 16.67 16.29 16.67 15.83V14.17" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
		'account-card' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2.5" y="4.17" width="15" height="11.67" rx="2" stroke-width="1.8" stroke="currentColor"/><path d="M2.5 8.33H17.5M5.83 12.5H8.33" stroke-width="1.8" stroke-linecap="round" stroke="currentColor"/></svg>',
		'account-logout' => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.33 16.67H4.17C3.71 16.67 3.33 16.29 3.33 15.83V4.17C3.33 3.71 3.71 3.33 4.17 3.33H8.33M13.33 13.33L16.67 10M16.67 10L13.33 6.67M16.67 10H7.5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>',
	);
}

/**
 * Tags and attributes allowed when printing inline SVG.
 *
 * @return array
 */
function cs_svg_kses() {
	$attrs = array_fill_keys(
		array(
			'class', 'id', 'width', 'height', 'viewbox', 'fill', 'xmlns', 'x', 'y', 'd', 'stroke', 'stroke-width',
			'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'fill-rule', 'clip-rule', 'clip-path',
			'gradientunits', 'gradienttransform', 'x1', 'y1', 'x2', 'y2', 'offset', 'stop-color', 'stop-opacity',
			'opacity', 'transform', 'aria-hidden', 'focusable', 'role',
		),
		true
	);

	return array_fill_keys( array( 'svg', 'g', 'path', 'rect', 'defs', 'clippath', 'lineargradient', 'stop' ), $attrs );
}

/**
 * Get an icon as inline SVG. Internal ids get a unique suffix so the same
 * icon can appear more than once on a page.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class for the svg element.
 * @return string
 */
function cs_get_icon( $name, $class = '' ) {
	static $count = 0;

	$icons = cs_icon_svgs();
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$svg = $icons[ $name ];

	if ( false !== strpos( $svg, ' id="' ) ) {
		++$count;
		$svg = preg_replace( '/ id="([^"]+)"/', ' id="$1-' . $count . '"', $svg );
		$svg = preg_replace( '/url\(#([^)]+)\)/', 'url(#$1-' . $count . ')', $svg );
	}

	$class = trim( 'cs-icon cs-icon--' . $name . ' ' . $class );

	return preg_replace( '/^<svg /', '<svg class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" ', $svg, 1 );
}

/**
 * Print an icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class.
 */
function cs_icon( $name, $class = '' ) {
	echo wp_kses( cs_get_icon( $name, $class ), cs_svg_kses() );
}

/**
 * URL of an image shipped with the theme.
 *
 * @param string $file File name inside assets/img.
 * @return string
 */
function cs_img( $file ) {
	return get_theme_file_uri( 'assets/img/' . $file );
}

/* ==========================================================================
   Header and footer helpers
   ========================================================================== */

/**
 * Print the site logo: the custom logo when set, otherwise the CS Store mark
 * with the "Store" word as text.
 *
 * @param string $variant header, drawer or footer.
 */
function cs_logo( $variant = 'header' ) {
	if ( has_custom_logo() ) {
		echo '<div class="cs-logo cs-logo--' . esc_attr( $variant ) . ' cs-logo--custom">';
		the_custom_logo();
		echo '</div>';
		return;
	}
	?>
	<a class="cs-logo cs-logo--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php cs_icon( 'logo', 'cs-logo__mark' ); ?>
		<span class="cs-logo__text" aria-hidden="true"><?php esc_html_e( 'Store', 'cricketsansar' ); ?></span>
		<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
	</a>
	<?php
}

/**
 * Print a product search form.
 *
 * @param string $id      Unique input id.
 * @param string $variant header or drawer.
 */
function cs_search_form( $id, $variant = 'header' ) {
	?>
	<form role="search" method="get" class="cs-search cs-search--<?php echo esc_attr( $variant ); ?>" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search products', 'cricketsansar' ); ?></label>
		<?php if ( 'drawer' === $variant ) : ?>
			<?php cs_icon( 'search-18', 'cs-search__icon' ); ?>
		<?php endif; ?>
		<input id="<?php echo esc_attr( $id ); ?>" class="cs-search__input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search jerseys, bats, hoodies…', 'cricketsansar' ); ?>">
		<?php // The search results page (search.php) searches articles; the header searches products. ?>
		<?php if ( 'page' === $variant ) : ?>
			<input type="hidden" name="post_type" value="post">
		<?php elseif ( class_exists( 'WooCommerce' ) ) : ?>
			<input type="hidden" name="post_type" value="product">
		<?php endif; ?>
		<?php if ( 'drawer' !== $variant ) : ?>
			<button class="cs-search__submit" type="submit" aria-label="<?php esc_attr_e( 'Search', 'cricketsansar' ); ?>"><?php cs_icon( 'search' ); ?></button>
		<?php endif; ?>
	</form>
	<?php
}

/**
 * Number of items in the WooCommerce cart.
 *
 * @return int
 */
function cs_cart_count() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}
	return (int) WC()->cart->get_cart_contents_count();
}

/**
 * Cart count badge markup. Updated by WooCommerce cart fragments.
 *
 * @return string
 */
function cs_cart_count_html() {
	$count = cs_cart_count();
	return sprintf(
		'<span class="cs-cart-count" data-count="%1$d" aria-hidden="true">%1$d</span>',
		$count
	);
}

/**
 * Send the new cart count with every cart fragment refresh.
 *
 * @param array $fragments Fragments keyed by selector.
 * @return array
 */
function cs_cart_fragments( $fragments ) {
	$fragments['span.cs-cart-count'] = cs_cart_count_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'cs_cart_fragments' );

/**
 * Print a cart link with the live count.
 *
 * @param string $icon  Icon name.
 * @param string $class Link class.
 */
function cs_cart_link( $icon = 'bag', $class = 'cs-icon-link cs-cart' ) {
	$count = cs_cart_count();
	?>
	<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( cs_cart_url() ); ?>">
		<?php cs_icon( $icon ); ?>
		<?php echo wp_kses( cs_cart_count_html(), array( 'span' => array( 'class' => true, 'data-count' => true, 'aria-hidden' => true ) ) ); ?>
		<span class="screen-reader-text">
			<?php
			/* translators: %d: number of items in the cart. */
			echo esc_html( sprintf( _n( 'Cart, %d item', 'Cart, %d items', $count, 'cricketsansar' ), $count ) );
			?>
		</span>
	</a>
	<?php
}

/**
 * Cart page URL.
 *
 * @return string
 */
function cs_cart_url() {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
}

/**
 * My account page URL, or the login page without WooCommerce.
 *
 * @return string
 */
function cs_account_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
}

/**
 * Shop page URL.
 *
 * @return string
 */
function cs_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * URL of a page by slug, with a fallback when the page does not exist.
 *
 * @param string $slug     Page slug.
 * @param string $fallback Fallback URL.
 * @return string
 */
function cs_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return $fallback ? $fallback : home_url( '/' );
}

/**
 * URL for a product category slug: the category archive when it exists,
 * otherwise a product search for the label.
 *
 * @param string $slug  Category slug.
 * @param string $label Category label used for the search fallback.
 * @return string
 */
function cs_category_url( $slug, $label ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}

	$args = array( 's' => $label );
	if ( class_exists( 'WooCommerce' ) ) {
		$args['post_type'] = 'product';
	}
	return add_query_arg( $args, home_url( '/' ) );
}

/**
 * Brand tiles shown in the mega menu and the mobile submenu. The crop values
 * place each logo inside its box exactly as in the design.
 *
 * @return array
 */
function cs_brands() {
	$brands = array(
		array( 'MRF', 'brand-mrf.png', '' ),
		array( 'Yonker', 'brand-yonker.png', 'left:17.24%;top:8.75%;width:65.53%;height:82.51%' ),
		array( 'New Balance', 'brand-new-balance.png', 'left:16.58%;top:11.08%;width:66.84%;height:77.83%' ),
		array( 'Shrey', 'brand-shrey.png', 'left:15.53%;top:-22.58%;width:68.95%;height:145.56%' ),
		array( 'Asics', 'brand-asics.png', 'left:7.4%;top:18.33%;width:85.21%;height:63.33%' ),
		array( 'Morrant', 'brand-morrant.png', 'left:5.13%;top:13.72%;width:89.74%;height:72.55%' ),
	);

	$items = array();
	foreach ( $brands as $brand ) {
		// Link to the WooCommerce brand page when the brand exists.
		$term = taxonomy_exists( 'product_brand' ) ? get_term_by( 'slug', sanitize_title( $brand[0] ), 'product_brand' ) : false;

		$items[] = array(
			'name'  => $brand[0],
			'image' => cs_img( $brand[1] ),
			'crop'  => $brand[2],
			'url'   => $term && ! is_wp_error( $term ) ? get_term_link( $term ) : cs_category_url( sanitize_title( $brand[0] ), $brand[0] ),
		);
	}

	return apply_filters( 'cs_brands', $items );
}

/**
 * Print the brand tiles.
 *
 * @param string $class List class.
 */
function cs_brand_tiles( $class ) {
	?>
	<ul class="<?php echo esc_attr( $class ); ?>">
		<?php foreach ( cs_brands() as $brand ) : ?>
			<li>
				<a class="cs-brand" href="<?php echo esc_url( $brand['url'] ); ?>">
					<span class="cs-brand__logo<?php echo $brand['crop'] ? ' cs-brand__logo--crop' : ''; ?>">
						<img src="<?php echo esc_url( $brand['image'] ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" loading="lazy" decoding="async"<?php echo $brand['crop'] ? ' style="' . esc_attr( $brand['crop'] ) . '"' : ''; ?>>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/* ==========================================================================
   Primary navigation
   ========================================================================== */

/**
 * Design defaults per top level item, keyed by the item slug. Used for the
 * mobile subtitle, the featured card and the service card.
 *
 * @param string $slug Item slug.
 * @return array
 */
function cs_nav_extras( $slug ) {
	$extras = array(
		'jerseys'  => array(
			'desc'  => __( 'Home & away kits', 'cricketsansar' ),
			'image' => 'tile-jerseys.jpg',
		),
		'bats'     => array(
			'desc'     => __( 'English & Kashmir willow', 'cricketsansar' ),
			'image'    => 'mega-featured-bats.jpg',
			'banner'   => 'banner-bats.jpg',
			'featured' => array(
				'tag'   => __( 'Bat of the month', 'cricketsansar' ),
				'title' => __( 'MRF Genius Grand Edition', 'cricketsansar' ),
				'text'  => __( 'Grade 1 English willow · from रु 52,999', 'cricketsansar' ),
			),
			'service'  => array(
				'title' => __( 'Knocking & oiling service', 'cricketsansar' ),
				'text'  => __( 'Match-ready in 3 days · add it at checkout', 'cricketsansar' ),
			),
			'genuine'  => __( '100% genuine bats', 'cricketsansar' ),
		),
		'sale'     => array(
			'desc' => __( 'Up to 15% off', 'cricketsansar' ),
		),
	);

	$item = isset( $extras[ $slug ] ) ? $extras[ $slug ] : array();

	return apply_filters( 'cs_nav_extras', $item, $slug );
}

/**
 * Product count for a menu item that points at a product category,
 * including products in its subcategories.
 *
 * @param object $item Menu item.
 * @return int|null Null when the item is not a product category.
 */
function cs_nav_item_count( $item ) {
	if ( empty( $item->object ) || 'product_cat' !== $item->object || empty( $item->object_id ) ) {
		return null;
	}

	$total = get_term_meta( (int) $item->object_id, 'product_count_product_cat', true );
	if ( '' !== $total ) {
		return (int) $total;
	}

	$term = get_term( (int) $item->object_id, 'product_cat' );
	return ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : null;
}

/**
 * Walker for the primary menu. Prints the desktop bar with mega menu panels,
 * or the mobile drawer list with its submenu views.
 */
class CS_Walker_Nav extends Walker_Nav_Menu {

	/**
	 * Output mode: desktop or drawer.
	 *
	 * @var string
	 */
	public $variant;

	/**
	 * Top level item whose submenu is being printed.
	 *
	 * @var object|null
	 */
	protected $parent_item;

	/**
	 * Constructor.
	 *
	 * @param string $variant desktop or drawer.
	 */
	public function __construct( $variant = 'desktop' ) {
		$this->variant = $variant;
	}

	/**
	 * Slug used to look up design defaults for an item.
	 *
	 * @param object $item Menu item.
	 * @return string
	 */
	protected function slug( $item ) {
		return sanitize_title( $item->title );
	}

	/**
	 * Whether the item should be styled as the sale link.
	 *
	 * @param object $item Menu item.
	 * @return bool
	 */
	protected function is_sale( $item ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		return in_array( 'cs-sale', $classes, true ) || 'sale' === $this->slug( $item );
	}

	/**
	 * Image for the featured card and submenu banner.
	 *
	 * @param object $item Menu item.
	 * @param string $key  image or banner.
	 * @return string
	 */
	protected function image( $item, $key = 'image' ) {
		if ( isset( $item->object ) && 'product_cat' === $item->object ) {
			$thumb = (int) get_term_meta( (int) $item->object_id, 'thumbnail_id', true );
			if ( $thumb ) {
				$src = wp_get_attachment_image_url( $thumb, 'large' );
				if ( $src ) {
					return $src;
				}
			}
		}

		$extras = cs_nav_extras( $this->slug( $item ) );
		if ( ! empty( $extras[ $key ] ) ) {
			return cs_img( $extras[ $key ] );
		}
		if ( ! empty( $extras['image'] ) ) {
			return cs_img( $extras['image'] );
		}
		return cs_img( 'banner' === $key ? 'banner-bats.jpg' : 'tile-new-in.jpg' );
	}

	/**
	 * Starts a submenu.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth || ! $this->parent_item ) {
			return;
		}

		$item  = $this->parent_item;
		$count = cs_nav_item_count( $item );

		ob_start();
		if ( 'drawer' === $this->variant ) {
			$this->drawer_sub_start( $item, $count );
		} else {
			$this->mega_start( $item, $count );
		}
		$output .= ob_get_clean();
	}

	/**
	 * Ends a submenu.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth || ! $this->parent_item ) {
			return;
		}

		$item  = $this->parent_item;
		$count = cs_nav_item_count( $item );

		ob_start();
		if ( 'drawer' === $this->variant ) {
			$this->drawer_sub_end( $item, $count );
		} else {
			$this->mega_end( $item, $count );
		}
		$output .= ob_get_clean();
	}

	/**
	 * Starts a menu item.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 * @param int      $current_object_id Current object id.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item = $data_object;

		ob_start();
		if ( 0 === $depth ) {
			$this->parent_item = $this->has_children ? $item : null;
			if ( 'drawer' === $this->variant ) {
				$this->drawer_item( $item );
			} else {
				$this->desktop_item( $item );
			}
		} elseif ( 1 === $depth ) {
			$count = cs_nav_item_count( $item );
			if ( 'drawer' === $this->variant ) {
				?>
				<li>
					<a class="cs-sub__row" href="<?php echo esc_url( $item->url ); ?>">
						<span class="cs-sub__row-title"><?php echo esc_html( $item->title ); ?></span>
						<?php if ( null !== $count ) : ?>
							<span class="cs-sub__count"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
						<?php endif; ?>
						<?php cs_icon( 'chevron-right-16' ); ?>
					</a>
				<?php
			} else {
				?>
				<li>
					<a class="cs-mega__link<?php echo cs_nav_item_is_current_category( $item ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( $item->url ); ?>"<?php echo cs_nav_item_is_current_category( $item ) ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $item->title ); ?>
						<span class="cs-mega__right">
							<?php if ( null !== $count ) : ?>
								<span class="cs-mega__count"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
							<?php endif; ?>
							<?php cs_icon( 'arrow-right-red', 'cs-mega__arrow' ); ?>
						</span>
					</a>
				<?php
			}
		}
		$output .= ob_get_clean();
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( $depth <= 1 ) {
			$output .= '</li>';
		}
	}

	/**
	 * Desktop top level item.
	 *
	 * @param object $item Menu item.
	 */
	protected function desktop_item( $item ) {
		$classes = array( 'cs-nav__item' );
		if ( $this->has_children ) {
			$classes[] = 'cs-nav__item--mega';
		}
		if ( $this->is_sale( $item ) ) {
			$classes[] = 'cs-nav__item--sale';
		}
		if ( ! empty( $item->current ) || ! empty( $item->current_item_ancestor ) || cs_nav_item_in_current_section( $item ) ) {
			$classes[] = 'is-current';
		}
		?>
		<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<a class="cs-nav__link" href="<?php echo esc_url( $item->url ); ?>"<?php echo $this->has_children ? ' aria-expanded="false" aria-controls="cs-mega-' . esc_attr( $item->ID ) . '"' : ''; ?><?php echo ! empty( $item->current ) ? ' aria-current="page"' : ''; ?>>
				<?php echo esc_html( $item->title ); ?>
				<?php if ( $this->has_children ) : ?>
					<?php cs_icon( 'chevron-down' ); ?>
				<?php endif; ?>
			</a>
		<?php
	}

	/**
	 * Opens a desktop mega menu panel.
	 *
	 * @param object   $item  Parent item.
	 * @param int|null $count Product count.
	 */
	protected function mega_start( $item, $count ) {
		?>
		<div class="cs-mega" id="cs-mega-<?php echo esc_attr( $item->ID ); ?>">
			<div class="cs-container cs-mega__inner">
				<div class="cs-mega__cols">
					<div class="cs-mega__col cs-mega__col--types">
						<p class="cs-mega__label"><?php esc_html_e( 'Shop by type', 'cricketsansar' ); ?></p>
						<ul class="cs-mega__links">
							<li>
								<a class="cs-mega__link cs-mega__link--all is-current" href="<?php echo esc_url( $item->url ); ?>">
									<?php
									/* translators: %s: category name, for example Bats. */
									echo esc_html( sprintf( __( 'All %s', 'cricketsansar' ), strtolower( $item->title ) ) );
									?>
									<span class="cs-mega__right">
										<?php if ( null !== $count ) : ?>
											<span class="cs-mega__count"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
										<?php endif; ?>
										<?php cs_icon( 'arrow-right-red', 'cs-mega__arrow' ); ?>
									</span>
								</a>
							</li>
		<?php
	}

	/**
	 * Closes a desktop mega menu panel.
	 *
	 * @param object   $item  Parent item.
	 * @param int|null $count Product count.
	 */
	protected function mega_end( $item, $count ) {
		$extras   = cs_nav_extras( $this->slug( $item ) );
		$featured = isset( $extras['featured'] ) ? $extras['featured'] : array(
			'tag'   => __( 'Featured', 'cricketsansar' ),
			/* translators: %s: category name. */
			'title' => sprintf( __( 'Shop %s', 'cricketsansar' ), $item->title ),
			'text'  => null !== $count
				/* translators: %s: number of products. */
				? sprintf( _n( '%s product', '%s products', $count, 'cricketsansar' ), number_format_i18n( $count ) )
				: __( '100% official Cricket Sansar merchandise', 'cricketsansar' ),
		);
		$perks    = array(
			array( 'perk-truck', __( 'Valley delivery in 1-2 days', 'cricketsansar' ) ),
			array( 'perk-shield', isset( $extras['genuine'] ) ? $extras['genuine'] : __( '100% official merchandise', 'cricketsansar' ) ),
			array( 'perk-chat', __( 'Ask a cricketer on WhatsApp', 'cricketsansar' ) ),
		);
		?>
						</ul>
					</div>

					<div class="cs-mega__col cs-mega__col--brands">
						<p class="cs-mega__label"><?php esc_html_e( 'Top brands', 'cricketsansar' ); ?></p>
						<?php cs_brand_tiles( 'cs-mega__brands' ); ?>
					</div>

					<div class="cs-mega__col cs-mega__col--featured">
						<a class="cs-mega__feature" href="<?php echo esc_url( $item->url ); ?>">
							<img class="cs-mega__feature-img" src="<?php echo esc_url( $this->image( $item ) ); ?>" alt="" loading="lazy" decoding="async">
							<span class="cs-mega__feature-text">
								<span class="cs-mega__tag"><?php echo esc_html( $featured['tag'] ); ?></span>
								<span class="cs-mega__feature-title"><?php echo esc_html( $featured['title'] ); ?></span>
								<span class="cs-mega__feature-sub"><?php echo esc_html( $featured['text'] ); ?></span>
								<span class="cs-mega__feature-btn"><?php esc_html_e( 'Shop Now', 'cricketsansar' ); ?><?php cs_icon( 'arrow-right-18' ); ?></span>
							</span>
						</a>
						<?php if ( ! empty( $extras['service'] ) ) : ?>
							<a class="cs-mega__service" href="<?php echo esc_url( $item->url ); ?>">
								<span class="cs-mega__service-icon"><?php cs_icon( 'tag' ); ?></span>
								<span class="cs-mega__service-text">
									<strong><?php echo esc_html( $extras['service']['title'] ); ?></strong>
									<span><?php echo esc_html( $extras['service']['text'] ); ?></span>
								</span>
								<?php cs_icon( 'arrow-right-18' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<div class="cs-mega__strip">
					<ul class="cs-mega__perks">
						<?php foreach ( $perks as $perk ) : ?>
							<li><?php cs_icon( $perk[0] ); ?><?php echo esc_html( $perk[1] ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="cs-mega__viewall" href="<?php echo esc_url( $item->url ); ?>">
						<?php echo esc_html( $this->view_all_label( $item, $count ) ); ?>
						<?php cs_icon( 'arrow-right-16' ); ?>
					</a>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * "View All 48 Bats" label.
	 *
	 * @param object   $item  Parent item.
	 * @param int|null $count Product count.
	 * @return string
	 */
	protected function view_all_label( $item, $count ) {
		if ( null !== $count && $count > 0 ) {
			/* translators: 1: number of products, 2: category name. */
			return sprintf( __( 'View All %1$s %2$s', 'cricketsansar' ), number_format_i18n( $count ), $item->title );
		}
		/* translators: %s: category name. */
		return sprintf( __( 'View All %s', 'cricketsansar' ), $item->title );
	}

	/**
	 * Drawer top level item.
	 *
	 * @param object $item Menu item.
	 */
	protected function drawer_item( $item ) {
		$extras  = cs_nav_extras( $this->slug( $item ) );
		$desc    = trim( (string) $item->description );
		$desc    = '' !== $desc ? wp_trim_words( $desc, 6, '' ) : ( isset( $extras['desc'] ) ? $extras['desc'] : '' );
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$tag     = $this->has_children ? 'button' : 'a';
		?>
		<li class="cs-drawer__item<?php echo $this->is_sale( $item ) ? ' cs-drawer__item--sale' : ''; ?>">
			<?php if ( $this->has_children ) : ?>
				<button class="cs-drawer__row" type="button" data-cs-sub="cs-sub-<?php echo esc_attr( $item->ID ); ?>" aria-expanded="false" aria-controls="cs-sub-<?php echo esc_attr( $item->ID ); ?>">
			<?php else : ?>
				<a class="cs-drawer__row" href="<?php echo esc_url( $item->url ); ?>">
			<?php endif; ?>
				<span class="cs-drawer__text">
					<span class="cs-drawer__title"><?php echo esc_html( $item->title ); ?></span>
					<?php if ( $desc ) : ?>
						<span class="cs-drawer__desc"><?php echo esc_html( $desc ); ?></span>
					<?php endif; ?>
				</span>
				<?php if ( in_array( 'cs-badge-new', $classes, true ) ) : ?>
					<span class="cs-badge"><?php esc_html_e( 'New', 'cricketsansar' ); ?></span>
				<?php endif; ?>
				<?php cs_icon( 'chevron-right' ); ?>
			<?php echo 'button' === $tag ? '</button>' : '</a>'; ?>
		<?php
	}

	/**
	 * Opens a drawer submenu view.
	 *
	 * @param object   $item  Parent item.
	 * @param int|null $count Product count.
	 */
	protected function drawer_sub_start( $item, $count ) {
		?>
		<div class="cs-sub" id="cs-sub-<?php echo esc_attr( $item->ID ); ?>" aria-label="<?php echo esc_attr( $item->title ); ?>">
			<div class="cs-drawer__head">
				<button class="cs-round-btn" type="button" data-cs-sub-back>
					<?php cs_icon( 'back' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Back to menu', 'cricketsansar' ); ?></span>
				</button>
				<p class="cs-sub__title"><?php echo esc_html( $item->title ); ?></p>
				<?php cs_cart_link( 'bag-22', 'cs-icon-link cs-cart cs-cart--drawer' ); ?>
			</div>
			<div class="cs-sub__body">
				<a class="cs-sub__banner" href="<?php echo esc_url( $item->url ); ?>">
					<img src="<?php echo esc_url( $this->image( $item, 'banner' ) ); ?>" alt="" loading="lazy" decoding="async">
					<span class="cs-sub__banner-text">
						<strong>
							<?php
							/* translators: %s: category name. */
							echo esc_html( sprintf( __( 'Shop all %s', 'cricketsansar' ), strtolower( $item->title ) ) );
							?>
						</strong>
						<?php if ( null !== $count ) : ?>
							<span>
								<?php
								/* translators: %s: number of products. */
								echo esc_html( sprintf( _n( '%s product', '%s products', $count, 'cricketsansar' ), number_format_i18n( $count ) ) );
								?>
							</span>
						<?php endif; ?>
					</span>
					<span class="cs-sub__banner-btn"><?php cs_icon( 'arrow-right-18' ); ?></span>
				</a>
				<div class="cs-sub__section">
					<p class="cs-drawer__label"><?php esc_html_e( 'Shop by type', 'cricketsansar' ); ?></p>
					<ul class="cs-sub__list">
		<?php
	}

	/**
	 * Closes a drawer submenu view.
	 *
	 * @param object   $item  Parent item.
	 * @param int|null $count Product count.
	 */
	protected function drawer_sub_end( $item, $count ) {
		?>
					</ul>
				</div>
				<div class="cs-sub__section">
					<p class="cs-drawer__label"><?php esc_html_e( 'Top brands', 'cricketsansar' ); ?></p>
					<?php cs_brand_tiles( 'cs-sub__brands' ); ?>
				</div>
			</div>
			<div class="cs-sub__foot">
				<a class="cs-sub__viewall" href="<?php echo esc_url( $item->url ); ?>">
					<?php echo esc_html( $this->view_all_label( $item, $count ) ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}

/**
 * Build a fake menu item for the fallback menus.
 *
 * @param int    $id        Unique id.
 * @param int    $parent    Parent id, 0 for top level.
 * @param string $title     Label.
 * @param string $url       Link.
 * @param array  $extra     Extra fields (object, object_id, description, classes).
 * @return object
 */
function cs_fake_menu_item( $id, $parent, $title, $url, $extra = array() ) {
	return (object) array_merge(
		array(
			'ID'                    => $id,
			'db_id'                 => $id,
			'menu_item_parent'      => $parent,
			'title'                 => $title,
			'url'                   => $url,
			'description'           => '',
			'classes'               => array(),
			'object'                => 'custom',
			'object_id'             => 0,
			'type'                  => 'custom',
			'current'               => false,
			'current_item_ancestor' => false,
		),
		$extra
	);
}

/**
 * Menu items used when no menu is assigned to the primary location:
 * WooCommerce product categories, or the design categories as a last resort.
 *
 * @return array
 */
function cs_fallback_menu_items() {
	$items = array();

	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'menu_order',
			)
		);

		if ( ! is_wp_error( $terms ) ) {
			$ids = wp_list_pluck( $terms, 'term_id' );
			foreach ( $terms as $term ) {
				// Keep top level categories and their direct children only.
				if ( $term->parent && ! in_array( $term->parent, $ids, true ) ) {
					continue;
				}
				$items[] = cs_fake_menu_item(
					1000000 + $term->term_id,
					$term->parent ? 1000000 + $term->parent : 0,
					$term->name,
					get_term_link( $term ),
					array(
						'object'      => 'product_cat',
						'object_id'   => $term->term_id,
						'type'        => 'taxonomy',
						'current'     => is_tax( 'product_cat', $term->term_id ),
						'description' => '',
					)
				);
			}
		}
	}

	if ( $items ) {
		return apply_filters( 'cs_fallback_menu_items', $items );
	}

	$defaults = array(
		'jerseys'     => __( 'Jerseys', 'cricketsansar' ),
		'hoodies'     => __( 'Hoodies', 'cricketsansar' ),
		't-shirts'    => __( 'T-Shirts & Polos', 'cricketsansar' ),
		'bats'        => __( 'Bats', 'cricketsansar' ),
		'balls'       => __( 'Balls', 'cricketsansar' ),
		'accessories' => __( 'Accessories', 'cricketsansar' ),
		'bundles'     => __( 'Bundles', 'cricketsansar' ),
		'gift-cards'  => __( 'Gift cards', 'cricketsansar' ),
		'sale'        => __( 'Sale', 'cricketsansar' ),
	);
	$children = array(
		'bats' => array(
			'english-willow' => __( 'English willow', 'cricketsansar' ),
			'kashmir-willow' => __( 'Kashmir willow', 'cricketsansar' ),
			'junior-bats'    => __( 'Junior bats', 'cricketsansar' ),
			'tennis-bats'    => __( 'Tennis-ball bats', 'cricketsansar' ),
			'bat-care'       => __( 'Bat care & accessories', 'cricketsansar' ),
		),
	);

	$id = 1;
	foreach ( $defaults as $slug => $label ) {
		$parent_id = $id++;
		$classes   = array();
		if ( 'sale' === $slug ) {
			$classes[] = 'cs-sale';
		}
		if ( 'bats' === $slug ) {
			$classes[] = 'cs-badge-new';
		}
		$items[] = cs_fake_menu_item( $parent_id, 0, $label, cs_category_url( $slug, $label ), array( 'classes' => $classes ) );

		if ( isset( $children[ $slug ] ) ) {
			foreach ( $children[ $slug ] as $child_slug => $child_label ) {
				$items[] = cs_fake_menu_item( $id++, $parent_id, $child_label, cs_category_url( $child_slug, $child_label ) );
			}
		}
	}

	return apply_filters( 'cs_fallback_menu_items', $items );
}

/**
 * Fallback for the primary menu location.
 *
 * @param array $args wp_nav_menu() arguments.
 */
function cs_primary_menu_fallback( $args ) {
	$args = (object) $args;
	$html = walk_nav_menu_tree( cs_fallback_menu_items(), 2, $args );

	printf( '<ul class="%s">%s</ul>', esc_attr( $args->menu_class ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the walker.
}

/**
 * Print the primary menu.
 *
 * @param string $variant desktop or drawer.
 */
function cs_primary_menu( $variant = 'desktop' ) {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'drawer' === $variant ? 'cs-drawer__list' : 'cs-nav__list',
			'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			'depth'          => 2,
			'walker'         => new CS_Walker_Nav( $variant ),
			'fallback_cb'    => 'cs_primary_menu_fallback',
		)
	);
}

/* ==========================================================================
   Footer menus
   ========================================================================== */

/**
 * Default footer links per menu location.
 *
 * @param string $location Menu location.
 * @return array Pairs of label and URL.
 */
function cs_footer_default_links( $location ) {
	$wc = function_exists( 'wc_get_account_endpoint_url' );

	switch ( $location ) {
		case 'footer_shop':
			$links = array();
			foreach ( array(
				'jerseys'     => __( 'Jerseys', 'cricketsansar' ),
				'hoodies'     => __( 'Hoodies', 'cricketsansar' ),
				't-shirts'    => __( 'T-Shirts & Polos', 'cricketsansar' ),
				'bats'        => __( 'Bats', 'cricketsansar' ),
				'balls'       => __( 'Balls', 'cricketsansar' ),
				'accessories' => __( 'Accessories', 'cricketsansar' ),
			) as $slug => $label ) {
				$links[] = array( $label, cs_category_url( $slug, $label ) );
			}
			break;

		case 'footer_help':
			$links = array(
				array( __( 'Contact us', 'cricketsansar' ), cs_page_url( 'contact' ) ),
				array( __( 'Delivery', 'cricketsansar' ), cs_page_url( 'delivery' ) ),
				array( __( 'Returns & exchanges', 'cricketsansar' ), cs_page_url( 'returns' ) ),
				array( __( 'Size guide', 'cricketsansar' ), cs_page_url( 'size-guide' ) ),
				array( __( 'Track order', 'cricketsansar' ), cs_page_url( 'track-order', $wc ? wc_get_account_endpoint_url( 'orders' ) : '' ) ),
			);
			break;

		case 'footer_account':
			$links = array(
				array( __( 'Sign in', 'cricketsansar' ), cs_account_url() ),
				array( __( 'Orders', 'cricketsansar' ), $wc ? wc_get_account_endpoint_url( 'orders' ) : cs_account_url() ),
				array( __( 'Cart', 'cricketsansar' ), cs_cart_url() ),
			);
			break;

		case 'footer_company':
			$links = array(
				array( __( 'About', 'cricketsansar' ), cs_page_url( 'about' ) ),
				array( __( 'All Stories', 'cricketsansar' ), function_exists( 'cs_news_page' ) && cs_news_page() ? get_permalink( cs_news_page() ) : cs_page_url( 'news' ) ),
				array( 'cricketsansar.com', 'https://cricketsansar.com/' ),
				array( __( 'Prediction League', 'cricketsansar' ), 'https://cricketsansar.com/' ),
				array( __( 'Download the app', 'cricketsansar' ), '#cs-app' ),
			);
			break;

		case 'footer_legal':
			$privacy = get_privacy_policy_url();
			$terms   = function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id() ? get_permalink( wc_terms_and_conditions_page_id() ) : '';
			$links   = array(
				array( __( 'Privacy policy', 'cricketsansar' ), $privacy ? $privacy : cs_page_url( 'privacy-policy' ) ),
				array( __( 'Terms of service', 'cricketsansar' ), $terms ? $terms : cs_page_url( 'terms-of-service' ) ),
				array( __( 'Shipping policy', 'cricketsansar' ), cs_page_url( 'shipping-policy' ) ),
				array( __( 'Refund policy', 'cricketsansar' ), cs_page_url( 'refund_returns', cs_page_url( 'refund-policy' ) ) ),
			);
			break;

		default:
			$links = array();
	}

	return apply_filters( 'cs_footer_default_links', $links, $location );
}

/**
 * Fallback for footer menu locations.
 *
 * @param array $args wp_nav_menu() arguments.
 */
function cs_footer_menu_fallback( $args ) {
	$links = cs_footer_default_links( $args['theme_location'] );
	if ( ! $links ) {
		return;
	}

	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $links as $link ) {
		echo '<li><a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Print a footer menu.
 *
 * @param string $location Menu location.
 * @param string $class    List class.
 */
function cs_footer_menu( $location, $class = 'cs-footer__links' ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => 1,
			'fallback_cb'    => 'cs_footer_menu_fallback',
		)
	);
}

/**
 * Social profile links shown in the footer.
 *
 * @return array
 */
function cs_social_links() {
	return apply_filters(
		'cs_social_links',
		array(
			'instagram' => array( 'Instagram', 'https://www.instagram.com/cricketsansarapp/' ),
			'facebook'  => array( 'Facebook', 'https://www.facebook.com/Cricketsansarapp' ),
			'linkedin'  => array( 'LinkedIn', 'https://www.linkedin.com/company/cricketsansarapp' ),
			'youtube'   => array( 'YouTube', 'https://www.youtube.com/@CricketSansarapp' ),
			'tiktok'    => array( 'TikTok', 'https://www.tiktok.com/@cricketsansarapp' ),
		)
	);
}

/**
 * App store links shown in the footer.
 *
 * @return array
 */
function cs_app_links() {
	return apply_filters(
		'cs_app_links',
		array(
			'app-store'   => array( __( 'Download on the App Store', 'cricketsansar' ), 'https://apps.apple.com/pk/app/cricket-sansar/id6783618406' ),
			'google-play' => array( __( 'Get it on Google Play', 'cricketsansar' ), 'https://play.google.com/store/apps/details?id=com.cricketsansar' ),
		)
	);
}
