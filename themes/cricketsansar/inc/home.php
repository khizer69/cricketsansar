<?php
/**
 * Home page: editable settings (ACF or Customizer) and data helpers.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editable home page fields with their design defaults.
 *
 * @return array<string, array{label: string, type: string, default: mixed}>
 */
function cs_home_fields() {
	$fields = array(
		'hero_image'           => array(
			'label'   => __( 'Hero background image', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'hero_image_mobile'    => array(
			'label'   => __( 'Hero background image (mobile)', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'hero_eyebrow'         => array(
			'label'   => __( 'Hero eyebrow', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( '100% official Cricket Sansar gear', 'cricketsansar' ),
		),
		'hero_title_1'         => array(
			'label'   => __( 'Hero heading line 1', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'The cricket store', 'cricketsansar' ),
		),
		'hero_title_2'         => array(
			'label'   => __( 'Hero heading line 2', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'built for Nepal’s fans.', 'cricketsansar' ),
		),
		'hero_title_highlight' => array(
			'label'   => __( 'Hero heading line 3 (red highlight)', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'Since day one.', 'cricketsansar' ),
		),
		'hero_text'            => array(
			'label'   => __( 'Hero paragraph', 'cricketsansar' ),
			'type'    => 'textarea',
			'default' => __( 'Official jerseys, hoodies, bats and gear from Cricket Sansar, delivered to every province of Nepal.', 'cricketsansar' ),
		),
		'hero_btn1_label'      => array(
			'label'   => __( 'Primary button label', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'Shop Jerseys', 'cricketsansar' ),
		),
		'hero_btn1_url'        => array(
			'label'   => __( 'Primary button link', 'cricketsansar' ),
			'type'    => 'url',
			'default' => '',
		),
		'hero_btn2_label'      => array(
			'label'   => __( 'Secondary button label', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'New Arrivals', 'cricketsansar' ),
		),
		'hero_btn2_url'        => array(
			'label'   => __( 'Secondary button link', 'cricketsansar' ),
			'type'    => 'url',
			'default' => '',
		),
		'hero_card_label'      => array(
			'label'   => __( 'Product card label', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'As worn in the stands', 'cricketsansar' ),
		),
		'hero_card_product'    => array(
			'label'   => __( 'Product card product', 'cricketsansar' ),
			'type'    => 'product',
			'default' => 0,
		),
		'gear_bats_text'       => array(
			'label'   => __( 'Bats card small text', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'Home & away', 'cricketsansar' ),
		),
		'range_1_image'        => array(
			'label'   => __( 'Range card 1 image', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'range_1_label'        => array(
			'label'   => __( 'Range card 1 title', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'Women', 'cricketsansar' ),
		),
		'range_1_url'          => array(
			'label'   => __( 'Range card 1 link', 'cricketsansar' ),
			'type'    => 'url',
			'default' => '',
		),
		'range_2_image'        => array(
			'label'   => __( 'Range card 2 image', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'range_2_label'        => array(
			'label'   => __( 'Range card 2 title', 'cricketsansar' ),
			'type'    => 'text',
			'default' => __( 'Juniors', 'cricketsansar' ),
		),
		'range_2_url'          => array(
			'label'   => __( 'Range card 2 link', 'cricketsansar' ),
			'type'    => 'url',
			'default' => '',
		),
		'match_image'          => array(
			'label'   => __( 'Match-ready photo', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'kit_image'            => array(
			'label'   => __( 'Matchday kit photo', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
		'kit_image_mobile'     => array(
			'label'   => __( 'Matchday kit photo (mobile)', 'cricketsansar' ),
			'type'    => 'image',
			'default' => 0,
		),
	);

	for ( $number = 1; $number <= 6; $number++ ) {
		$fields[ 'fans_' . $number . '_image' ] = array(
			/* translators: %d: photo number. */
			'label'   => sprintf( __( 'Fans in CS gear photo %d', 'cricketsansar' ), $number ),
			'type'    => 'image',
			'default' => 0,
		);
	}

	foreach ( cs_home_custom_defaults() as $index => $item ) {
		$number = $index + 1;

		$fields[ 'custom_' . $number . '_image' ] = array(
			/* translators: %d: card number. */
			'label'   => sprintf( __( 'Make it yours card %d image', 'cricketsansar' ), $number ),
			'type'    => 'image',
			'default' => 0,
		);
		$fields[ 'custom_' . $number . '_title' ] = array(
			/* translators: %d: card number. */
			'label'   => sprintf( __( 'Make it yours card %d title', 'cricketsansar' ), $number ),
			'type'    => 'text',
			'default' => $item['title'],
		);
		$fields[ 'custom_' . $number . '_url' ] = array(
			/* translators: %d: card number. */
			'label'   => sprintf( __( 'Make it yours card %d link', 'cricketsansar' ), $number ),
			'type'    => 'url',
			'default' => '',
		);
	}

	foreach ( cs_home_kit_defaults() as $index => $item ) {
		$number = $index + 1;

		$fields[ 'kit_' . $number . '_product' ] = array(
			/* translators: %d: kit item number. */
			'label'   => sprintf( __( 'Matchday kit item %d product', 'cricketsansar' ), $number ),
			'type'    => 'product',
			'default' => 0,
		);
		$fields[ 'kit_' . $number . '_option' ] = array(
			/* translators: %d: kit item number. */
			'label'   => sprintf( __( 'Matchday kit item %d option text', 'cricketsansar' ), $number ),
			'type'    => 'text',
			'default' => $item['option'],
		);
	}

	return $fields;
}

/**
 * Make It Yours card defaults from the design. The image position keeps the
 * Figma crop of each bundled photo.
 *
 * @return array
 */
function cs_home_custom_defaults() {
	return array(
		array(
			'eyebrow'  => __( 'Made for you', 'cricketsansar' ),
			'title'    => __( 'Custom your bat', 'cricketsansar' ),
			'slug'     => 'custom-bat',
			'image'    => 'make-bat.jpg',
			'size'     => array( 736, 981 ),
			'position' => '50% 34%',
		),
		array(
			'eyebrow'  => __( 'Made for you', 'cricketsansar' ),
			'title'    => __( 'Customise your jersey', 'cricketsansar' ),
			'slug'     => 'custom-jersey',
			'image'    => 'make-jersey.jpg',
			'size'     => array( 736, 920 ),
			'position' => '50% 31%',
		),
		array(
			'eyebrow'  => __( 'Your logo', 'cricketsansar' ),
			'title'    => __( 'Custom cricket ball', 'cricketsansar' ),
			'slug'     => 'custom-ball',
			'image'    => 'make-ball.jpg',
			'size'     => array( 1040, 1300 ),
			'position' => '50% 44%',
		),
	);
}

/**
 * Matchday kit defaults from the design: product slug, option text and the
 * position of the numbered dot on the desktop and mobile photos (in %).
 *
 * @return array
 */
function cs_home_kit_defaults() {
	return array(
		array(
			'slug'   => 'mrf-genius-cricket-bat',
			'option' => __( 'Short handle', 'cricketsansar' ),
			'dot'    => array( 43.56, 14.08, 43.30, 6.67 ),
		),
		array(
			'slug'   => 'shrey-cricket-helmet-navy',
			'option' => __( 'M', 'cricketsansar' ),
			'dot'    => array( 66.67, 22.67, 61.73, 17.67 ),
		),
		array(
			'slug'   => 'adidas-training-jersey-navy',
			'option' => __( 'M', 'cricketsansar' ),
			'dot'    => array( 62.78, 38.30, 58.94, 37.00 ),
		),
		array(
			'slug'   => 'somi-cricket-batting-gloves',
			'option' => __( 'Men’s · Right hand', 'cricketsansar' ),
			'dot'    => array( 31.67, 42.05, 33.80, 43.33 ),
		),
		array(
			'slug'   => 'mrf-batting-pads',
			'option' => __( 'Men’s', 'cricketsansar' ),
			'dot'    => array( 73.67, 66.00, 40.78, 72.00 ),
		),
		array(
			'slug'   => 'adidas-cricket-spike-shoes',
			'option' => __( 'UK 9', 'cricketsansar' ),
			'dot'    => array( 72.44, 91.86, 65.64, 97.00 ),
		),
	);
}

/**
 * The Matchday kit items that exist and can be shown: product, option and
 * dot position. Products come from the settings, or the design defaults.
 *
 * @return array
 */
function cs_home_kit_items() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}

	$items = array();
	foreach ( cs_home_kit_defaults() as $index => $default ) {
		$number  = $index + 1;
		$id      = (int) cs_home_get( 'kit_' . $number . '_product' );
		$product = $id ? wc_get_product( $id ) : null;

		if ( ! $product ) {
			$post    = get_page_by_path( $default['slug'], OBJECT, 'product' );
			$product = $post ? wc_get_product( $post->ID ) : null;
		}

		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}

		$items[] = array(
			'number'  => $number,
			'product' => $product,
			'option'  => cs_home_get( 'kit_' . $number . '_option' ),
			'dot'     => $default['dot'],
		);
	}

	return apply_filters( 'cs_home_kit_items', $items );
}

/**
 * Bundle discount in percent when every kit item is in the cart.
 *
 * @return int
 */
function cs_home_kit_discount() {
	return (int) apply_filters( 'cs_home_kit_discount', 10 );
}

/**
 * Handle the "Add All To Cart" link: add every kit item and open the cart drawer.
 */
function cs_home_kit_add_all() {
	if ( empty( $_GET['cs_add_kit'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Same as WooCommerce add-to-cart links.
		return;
	}

	$added = 0;
	foreach ( cs_home_kit_items() as $item ) {
		$product = $item['product'];
		if ( $product->is_purchasable() && $product->is_in_stock() && WC()->cart->add_to_cart( $product->get_id(), 1 ) ) {
			++$added;
		}
	}

	// Back to the page with the cart drawer open (see inc/cart-drawer.php).
	$back = wp_get_referer();
	wp_safe_redirect( $added && $back ? remove_query_arg( 'cs_add_kit', $back ) : wc_get_cart_url() );
	exit;
}
add_action( 'wp_loaded', 'cs_home_kit_add_all', 30 );

/**
 * Take the bundle discount off when every kit item is in the cart.
 *
 * @param WC_Cart $cart Cart.
 */
function cs_home_kit_cart_discount( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	$items = cs_home_kit_items();
	$rate  = cs_home_kit_discount();
	if ( count( $items ) < 2 || $rate <= 0 ) {
		return;
	}

	// Unit price and quantity of each kit product in the cart.
	$found = array();
	foreach ( $cart->get_cart() as $line ) {
		$id = (int) $line['product_id'];
		if ( ! isset( $found[ $id ] ) ) {
			$found[ $id ] = array(
				'qty'   => 0,
				'price' => (float) $line['data']->get_price(),
			);
		}
		$found[ $id ]['qty'] += (int) $line['quantity'];
	}

	$sets  = PHP_INT_MAX;
	$total = 0;
	foreach ( $items as $item ) {
		$id = $item['product']->get_id();
		if ( empty( $found[ $id ] ) ) {
			return;
		}
		$sets   = min( $sets, $found[ $id ]['qty'] );
		$total += $found[ $id ]['price'];
	}

	$cart->add_fee(
		/* translators: %d: discount percentage. */
		sprintf( __( 'Matchday kit bundle (%d%% off)', 'cricketsansar' ), $rate ),
		-1 * round( $total * $sets * $rate / 100, wc_get_price_decimals() )
	);
}
add_action( 'woocommerce_cart_calculate_fees', 'cs_home_kit_cart_discount' );

/**
 * Whether home settings are stored in ACF fields on the front page.
 * Needs ACF and a static front page; otherwise the Customizer is used.
 *
 * @return bool
 */
function cs_home_uses_acf() {
	return function_exists( 'acf_add_local_field_group' ) && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' );
}

/**
 * Get a home page setting, falling back to the design default.
 *
 * @param string $key Field key without prefix.
 * @return mixed
 */
function cs_home_get( $key ) {
	$fields = cs_home_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return '';
	}

	if ( cs_home_uses_acf() && function_exists( 'get_field' ) ) {
		$value = get_field( 'cs_' . $key, (int) get_option( 'page_on_front' ) );
	} else {
		$value = get_theme_mod( 'cs_home_' . $key, '' );
	}

	if ( null === $value || false === $value || '' === $value || 0 === $value || '0' === $value ) {
		$value = $fields[ $key ]['default'];
	}

	// Link defaults depend on the store setup, so resolve them at runtime.
	if ( '' === $value && 'hero_btn1_url' === $key ) {
		$value = cs_category_url( 'jerseys', __( 'Jerseys', 'cricketsansar' ) );
	}
	if ( '' === $value && 'hero_btn2_url' === $key ) {
		$value = add_query_arg( 'orderby', 'date', cs_shop_url() );
	}
	if ( '' === $value && preg_match( '/^custom_(\d)_url$/', $key, $match ) ) {
		$defaults = cs_home_custom_defaults();
		$card     = $defaults[ (int) $match[1] - 1 ];
		$value    = cs_category_url( $card['slug'], $card['title'] );
	}
	if ( '' === $value && in_array( $key, array( 'range_1_url', 'range_2_url' ), true ) ) {
		$label = 'range_1_url' === $key ? __( 'Women', 'cricketsansar' ) : __( 'Juniors', 'cricketsansar' );
		$value = cs_category_url( sanitize_title( $label ), $label );
	}

	return $value;
}

/**
 * Register the ACF field group for the front page.
 */
function cs_home_register_acf() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$acf_fields = array();
	foreach ( cs_home_fields() as $key => $field ) {
		$acf = array(
			'key'   => 'field_cs_' . $key,
			'name'  => 'cs_' . $key,
			'label' => $field['label'],
		);

		switch ( $field['type'] ) {
			case 'image':
				$acf['type']          = 'image';
				$acf['return_format'] = 'id';
				$acf['preview_size']  = 'medium';
				break;
			case 'textarea':
				$acf['type']        = 'textarea';
				$acf['rows']        = 3;
				$acf['placeholder'] = $field['default'];
				break;
			case 'product':
				$acf['type']          = 'post_object';
				$acf['post_type']     = array( 'product' );
				$acf['return_format'] = 'id';
				$acf['allow_null']    = 1;
				break;
			case 'url':
				// Plain text so relative links like /shop/ are accepted.
				$acf['type']         = 'text';
				$acf['instructions'] = __( 'Leave empty to use the default link.', 'cricketsansar' );
				break;
			default:
				$acf['type']        = 'text';
				$acf['placeholder'] = $field['default'];
		}

		$acf_fields[] = $acf;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_cs_home',
			'title'    => __( 'Home page sections', 'cricketsansar' ),
			'fields'   => $acf_fields,
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'cs_home_register_acf' );

/**
 * Register Customizer settings when ACF is not used.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function cs_home_register_customizer( $wp_customize ) {
	if ( cs_home_uses_acf() ) {
		return;
	}

	$wp_customize->add_section(
		'cs_home',
		array(
			'title'       => __( 'Home page sections', 'cricketsansar' ),
			'description' => __( 'Empty fields use the text from the design.', 'cricketsansar' ),
			'priority'    => 30,
		)
	);

	$products = array( 0 => __( 'Use the design default', 'cricketsansar' ) );
	if ( function_exists( 'wc_get_products' ) ) {
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 200, 'orderby' => 'title', 'order' => 'ASC' ) ) as $product ) {
			$products[ $product->get_id() ] = $product->get_name();
		}
	}

	foreach ( cs_home_fields() as $key => $field ) {
		$id = 'cs_home_' . $key;

		switch ( $field['type'] ) {
			case 'image':
			case 'product':
				$sanitize = 'absint';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => $sanitize,
			)
		);

		if ( 'image' === $field['type'] ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$id,
					array(
						'label'     => $field['label'],
						'section'   => 'cs_home',
						'mime_type' => 'image',
					)
				)
			);
			continue;
		}

		$control = array(
			'label'   => $field['label'],
			'section' => 'cs_home',
			'type'    => 'textarea' === $field['type'] ? 'textarea' : 'text',
		);

		if ( 'product' === $field['type'] ) {
			$control['type']    = 'select';
			$control['choices'] = $products;
		} elseif ( 'url' === $field['type'] ) {
			$control['type']        = 'url';
			$control['description'] = __( 'Leave empty to use the default link.', 'cricketsansar' );
		} else {
			$control['input_attrs'] = array( 'placeholder' => $field['default'] );
		}

		$wp_customize->add_control( $id, $control );
	}
}
add_action( 'customize_register', 'cs_home_register_customizer' );

/**
 * Product categories shown in the Gear Up section, in order. Missing
 * categories are skipped.
 *
 * @return WP_Term[] Keyed by slug.
 */
function cs_home_gear_categories() {
	$terms = array();
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return $terms;
	}

	foreach ( array( 'bats', 'pads', 'gloves', 'helmets', 'shoes', 'kit-bags', 'balls', 'kit', 'accessories' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$terms[ $slug ] = $term;
		}
	}

	return $terms;
}

/**
 * Up to $limit featured product ids, topped up with the latest products.
 *
 * @param int $limit Number of products.
 * @return int[]
 */
function cs_home_featured_product_ids( $limit = 10 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$base = array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'return'     => 'ids',
	);

	$ids = wc_get_products(
		array_merge(
			$base,
			array(
				'featured' => true,
				'limit'    => $limit,
				// Manual order from Products > Sorting first, newest next.
				'orderby'  => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		)
	);

	if ( count( $ids ) < $limit ) {
		$latest = wc_get_products(
			array_merge(
				$base,
				array(
					'limit'   => $limit - count( $ids ),
					'exclude' => $ids,
					'orderby' => 'date',
					'order'   => 'DESC',
				)
			)
		);
		$ids    = array_merge( $ids, $latest );
	}

	return array_map( 'intval', $ids );
}

/**
 * URL of the posts page (Settings > Reading), or '' when none is set.
 *
 * @return string
 */
function cs_posts_page_url() {
	$blog = (int) get_option( 'page_for_posts' );
	return $blog && 'publish' === get_post_status( $blog ) ? get_permalink( $blog ) : '';
}

/**
 * Stories for the newsroom section, in this order of preference:
 * 1. the latest stories from the Cricket Sansar news site (inc/newsfeed.php),
 *    which open on cricketsansar.com;
 * 2. this site's four latest published posts (a post without a featured image
 *    uses one of the bundled design photos);
 * 3. the stories from the design, only while there is nothing else.
 *
 * @return array{items: array, more: string} "more" is '' when there is no page to link to.
 */
function cs_home_stories() {
	$news = function_exists( 'cs_news_items' ) ? cs_news_items() : array();
	if ( $news ) {
		$photos = array( 'story-lead.jpg', 'story-1.jpg', 'story-2.jpg', 'story-3.jpg' );
		$items  = array();
		foreach ( $news as $i => $story ) {
			$items[] = $story + array(
				'image_id' => 0,
				'image'    => $story['image_url'] ? '' : $photos[ $i % 4 ],
			);
		}
		return apply_filters(
			'cs_home_stories',
			array(
				'items' => $items,
				'more'  => cs_news_settings()['all'],
			)
		);
	}

	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->posts ) {
		$photos = array( 'story-lead.jpg', 'story-1.jpg', 'story-2.jpg', 'story-3.jpg' );
		$items  = array();
		foreach ( $query->posts as $i => $post ) {
			$categories = get_the_category( $post->ID );
			$image_id   = (int) get_post_thumbnail_id( $post );
			$items[]    = array(
				'title'    => get_the_title( $post ),
				'url'      => get_permalink( $post ),
				'category' => $categories ? $categories[0]->name : '',
				'excerpt'  => wp_trim_words( get_the_excerpt( $post ), 18 ),
				'image_id' => $image_id,
				'image'    => $image_id ? '' : $photos[ $i ],
			);
		}

		$more = cs_posts_page_url();
	} else {
		$site  = 'https://cricketsansar.com/';
		$items = array(
			array(
				'title'    => __( 'Nepal name 15-man squad for crucial Cricket World Cup fixtures', 'cricketsansar' ),
				'url'      => $site,
				'category' => __( 'Latest story', 'cricketsansar' ),
				'excerpt'  => __( 'Who made the cut, who missed out, and what it means for the road ahead.', 'cricketsansar' ),
				'image_id' => 0,
				'image'    => 'story-lead.jpg',
			),
			array(
				'title'    => __( 'Stuart Law resigns as Nepal head coach', 'cricketsansar' ),
				'url'      => $site,
				'category' => __( 'News', 'cricketsansar' ),
				'excerpt'  => '',
				'image_id' => 0,
				'image'    => 'story-1.jpg',
			),
			array(
				'title'    => __( 'Nepal A fixtures announced for Gelephu T20 Championship 2026', 'cricketsansar' ),
				'url'      => $site,
				'category' => __( 'Fixtures', 'cricketsansar' ),
				'excerpt'  => '',
				'image_id' => 0,
				'image'    => 'story-2.jpg',
			),
			array(
				'title'    => __( 'Tribhuwan Army and APF set up 10th National Games women’s final', 'cricketsansar' ),
				'url'      => $site,
				'category' => __( 'Domestic', 'cricketsansar' ),
				'excerpt'  => '',
				'image_id' => 0,
				'image'    => 'story-3.jpg',
			),
		);
		$more  = $site;
	}

	return apply_filters(
		'cs_home_stories',
		array(
			'items' => $items,
			'more'  => $more,
		)
	);
}

/**
 * Print a story image: the news site's photo, the post's featured image or a
 * bundled design photo.
 *
 * @param array  $story Story from cs_home_stories().
 * @param string $size  Image size for featured images.
 */
function cs_home_story_image( $story, $size ) {
	if ( ! empty( $story['image_url'] ) ) {
		printf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $story['image_url'] ) );
	} elseif ( $story['image_id'] ) {
		echo wp_get_attachment_image( $story['image_id'], $size, false, array( 'alt' => '' ) );
	} elseif ( $story['image'] ) {
		printf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( cs_img( $story['image'] ) ) );
	}
}

/**
 * Latest published product ids for the New Arrivals carousel.
 *
 * @param int $limit Number of products.
 * @return int[]
 */
function cs_home_new_arrival_ids( $limit = 10 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	return array_map(
		'intval',
		wc_get_products(
			array(
				'status'     => 'publish',
				'visibility' => 'catalog',
				'limit'      => $limit,
				'orderby'    => 'date',
				'order'      => 'DESC',
				'return'     => 'ids',
			)
		)
	);
}

/**
 * Price parts for the product card.
 *
 * @param WC_Product $product Product.
 * @return array{price: string, regular: string, save: int}
 */
function cs_product_price_parts( $product ) {
	$parts = array(
		'price'   => '',
		'regular' => '',
		'save'    => 0,
	);

	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices( true );
		if ( ! empty( $prices['price'] ) ) {
			$min            = min( $prices['price'] );
			$max            = max( $prices['price'] );
			// A range does not fit on a card: show the lowest price.
			/* translators: %s: lowest price of the product's options. */
			$parts['price'] = $min === $max ? wc_price( $min ) : sprintf( __( 'From %s', 'cricketsansar' ), wc_price( $min ) );
			foreach ( $prices['price'] as $variation_id => $price ) {
				$regular = isset( $prices['regular_price'][ $variation_id ] ) ? (float) $prices['regular_price'][ $variation_id ] : 0;
				if ( $regular > (float) $price ) {
					$parts['save'] = max( $parts['save'], (int) round( ( $regular - (float) $price ) / $regular * 100 ) );
				}
			}
		}
		return $parts;
	}

	if ( '' === $product->get_price() ) {
		$parts['price'] = $product->get_price_html();
		return $parts;
	}

	$price          = (float) wc_get_price_to_display( $product );
	$parts['price'] = wc_price( $price );

	if ( $product->is_on_sale() && '' !== $product->get_regular_price() ) {
		$regular = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
		if ( $regular > $price ) {
			$parts['regular'] = wc_price( $regular );
			$parts['save']    = (int) round( ( $regular - $price ) / $regular * 100 );
		}
	}

	return $parts;
}

/**
 * Name of the product's first category, skipping Uncategorized.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function cs_product_first_category( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	$default = (int) get_option( 'default_product_cat' );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id !== $default ) {
			return $term->name;
		}
	}

	return $terms[0]->name;
}
