<?php
/**
 * Product page: match-ready add-ons (paid services on the bat), "Finish
 * the setup" accessories added in the same click, Buy It Now, product and
 * category fields, and the shared texts of the details accordion.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * --------------------------------------------------------------------------
 * Match-ready add-ons ("services"). Options on the product itself, not
 * separate products: their price is added to the cart line, and they are
 * saved on the order for the team.
 * --------------------------------------------------------------------------
 */

/**
 * Service definitions. Prices come from Appearance > Customize > Product
 * page; each service applies to products in the listed categories (and
 * their sub-categories).
 *
 * @return array[] Key => label, price, note, note_short, icon, text (needs a name), max, categories.
 */
function cs_product_services() {
	return apply_filters(
		'cs_product_services',
		array(
			'knock'       => array(
				'label'      => __( 'Knock & oil the bat', 'cricketsansar' ),
				'price'      => (float) get_theme_mod( 'cs_service_knock_price', 1000 ),
				'note'       => __( 'adds 3 days to delivery', 'cricketsansar' ),
				'note_short' => __( 'adds 3 days', 'cricketsansar' ),
				'icon'       => 'pdp-hammer',
				'text'       => false,
				'max'        => 0,
				'categories' => array( 'bats' ),
				'exclude'    => array( 'bat-care-accessories' ),
			),
			'personalise' => array(
				'label'      => __( 'Personalise your bat', 'cricketsansar' ),
				'price'      => (float) get_theme_mod( 'cs_service_personalise_price', 500 ),
				'note'       => __( 'name or initials on the bat', 'cricketsansar' ),
				'note_short' => __( 'name or initials', 'cricketsansar' ),
				'icon'       => 'pdp-pen',
				'text'       => true,
				'max'        => 12,
				'categories' => array( 'bats' ),
				'exclude'    => array( 'bat-care-accessories' ),
			),
		)
	);
}

/**
 * Services offered on a product.
 *
 * @param int $product_id Product ID (the parent for a variation).
 * @return array[]
 */
function cs_product_services_for( $product_id ) {
	if ( 'yes' === get_post_meta( $product_id, '_cs_services_off', true ) ) {
		return array();
	}

	$cats = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
	if ( is_wp_error( $cats ) ) {
		return array();
	}
	$slugs = array();
	foreach ( $cats as $cat_id ) {
		foreach ( array_merge( array( $cat_id ), get_ancestors( $cat_id, 'product_cat', 'taxonomy' ) ) as $id ) {
			$term = get_term( $id, 'product_cat' );
			if ( $term instanceof WP_Term ) {
				$slugs[] = $term->slug;
			}
		}
	}

	$services = array();
	foreach ( cs_product_services() as $key => $service ) {
		$exclude = isset( $service['exclude'] ) ? (array) $service['exclude'] : array();
		if ( $service['price'] >= 0 && array_intersect( $service['categories'], $slugs ) && ! array_intersect( $exclude, $slugs ) && 'no' !== get_theme_mod( 'cs_service_' . $key . '_on', 'yes' ) ) {
			$services[ $key ] = $service;
		}
	}
	return $services;
}

/**
 * Chosen services from the add to cart request, checked against the
 * product's own list (the browser never sets a price).
 *
 * @param int $product_id Product ID.
 * @return array[] Key => label, price, text.
 */
function cs_product_chosen_services( $product_id ) {
	// Only the product the form was sent for, not accessories added with it.
	$main = isset( $_POST['add-to-cart'] ) ? absint( $_POST['add-to-cart'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( $main !== (int) $product_id ) {
		return array();
	}

	$offered = cs_product_services_for( $product_id );
	$posted  = isset( $_POST['cs_service'] ) && is_array( $_POST['cs_service'] ) ? wp_unslash( $_POST['cs_service'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$chosen  = array();

	foreach ( $offered as $key => $service ) {
		if ( empty( $posted[ $key ] ) || '1' !== (string) $posted[ $key ] ) {
			continue;
		}
		$item = array(
			'label' => $service['label'],
			'price' => (float) $service['price'],
			'text'  => '',
		);
		if ( $service['text'] ) {
			$text = isset( $_POST['cs_service_text'][ $key ] ) ? sanitize_text_field( wp_unslash( $_POST['cs_service_text'][ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$max  = (int) $service['max'];
			if ( $max > 0 && function_exists( 'mb_substr' ) ) {
				$text = mb_substr( $text, 0, $max );
			}
			$item['text'] = $text;
		}
		$chosen[ $key ] = $item;
	}

	return $chosen;
}

/**
 * Personalisation needs a name or initials.
 *
 * @param bool $passed     Valid so far.
 * @param int  $product_id Product ID.
 * @return bool
 */
function cs_product_validate_services( $passed, $product_id ) {
	foreach ( cs_product_chosen_services( $product_id ) as $key => $service ) {
		if ( isset( cs_product_services()[ $key ] ) && cs_product_services()[ $key ]['text'] && '' === $service['text'] ) {
			/* translators: %s: add-on name, for example Personalise your bat. */
			wc_add_notice( sprintf( __( '%s: please enter the name or initials.', 'cricketsansar' ), $service['label'] ), 'error' );
			return false;
		}
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'cs_product_validate_services', 10, 2 );

/**
 * Keep the chosen services with the cart line. Lines with different
 * services stay separate.
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product ID.
 * @return array
 */
function cs_product_cart_item_data( $data, $product_id ) {
	$chosen = cs_product_chosen_services( $product_id );
	if ( $chosen ) {
		$data['cs_services'] = $chosen;
	}
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'cs_product_cart_item_data', 10, 2 );

/**
 * Line price = product price + services.
 *
 * @param WC_Cart $cart Cart.
 */
function cs_product_cart_prices( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['cs_services'] ) ) {
			continue;
		}
		$fresh = wc_get_product( $item['variation_id'] ? $item['variation_id'] : $item['product_id'] );
		if ( ! $fresh ) {
			continue;
		}
		$extra = array_sum( wp_list_pluck( $item['cs_services'], 'price' ) );
		$item['data']->set_price( (float) $fresh->get_price() + $extra );
	}
}
add_action( 'woocommerce_before_calculate_totals', 'cs_product_cart_prices', 20 );

/**
 * Show the services under the product in the cart and checkout.
 *
 * @param array $rows Rows.
 * @param array $item Cart item.
 * @return array
 */
function cs_product_cart_item_rows( $rows, $item ) {
	if ( empty( $item['cs_services'] ) ) {
		return $rows;
	}
	foreach ( $item['cs_services'] as $service ) {
		$value  = '' !== $service['text'] ? '"' . $service['text'] . '"' : __( 'Yes', 'cricketsansar' );
		$price  = html_entity_decode( wp_strip_all_tags( wc_price( $service['price'] ) ), ENT_QUOTES, 'UTF-8' );
		$rows[] = array(
			'key'     => $service['label'],
			'name'    => $service['label'],
			'value'   => $value . ' (+' . $price . ')',
			'display' => esc_html( $value . ' (+' . $price . ')' ),
		);
	}
	return $rows;
}
add_filter( 'woocommerce_get_item_data', 'cs_product_cart_item_rows', 10, 2 );

/**
 * Save the services on the order line (admin, emails, My account).
 *
 * @param WC_Order_Item_Product $order_item Order line.
 * @param string                $key        Cart item key.
 * @param array                 $item       Cart item.
 */
function cs_product_order_item_meta( $order_item, $key, $item ) {
	if ( empty( $item['cs_services'] ) ) {
		return;
	}
	foreach ( $item['cs_services'] as $service ) {
		$value = '' !== $service['text'] ? '"' . $service['text'] . '"' : __( 'Yes', 'cricketsansar' );
		$order_item->add_meta_data( $service['label'], $value . ' (+' . wp_strip_all_tags( wc_price( $service['price'] ) ) . ')' );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'cs_product_order_item_meta', 10, 3 );

/*
 * --------------------------------------------------------------------------
 * "Finish the setup": accessories (real products) added with the bat.
 * --------------------------------------------------------------------------
 */

/**
 * Accessories for a product: its Cross-sells, otherwise the "Finish the
 * setup" products of its category (or a parent category). Only products
 * that can be bought are listed.
 *
 * @param WC_Product $product Product.
 * @param int        $limit   Maximum.
 * @return WC_Product[]
 */
function cs_product_setup_items( $product, $limit = 4 ) {
	$ids = $product->get_cross_sell_ids();

	if ( ! $ids ) {
		$cats = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );
		foreach ( is_wp_error( $cats ) ? array() : $cats as $cat_id ) {
			foreach ( array_merge( array( $cat_id ), get_ancestors( $cat_id, 'product_cat', 'taxonomy' ) ) as $id ) {
				$list = get_term_meta( $id, 'cs_setup_products', true );
				if ( $list ) {
					$ids = array_map( 'absint', explode( ',', $list ) );
					break 2;
				}
			}
		}
	}

	$items = array();
	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		$item = wc_get_product( $id );
		if ( $item && $item->get_id() !== $product->get_id() && $item->is_type( 'simple' ) && $item->is_purchasable() && $item->is_in_stock() && 'publish' === $item->get_status() ) {
			$items[] = $item;
		}
		if ( count( $items ) >= $limit ) {
			break;
		}
	}
	return $items;
}

/**
 * Add the ticked accessories when the bat is added (same click).
 *
 * @param string $cart_item_key Key of the line just added.
 * @param int    $product_id    Product ID.
 */
function cs_product_add_setup_items( $cart_item_key, $product_id ) {
	static $running = false;
	if ( $running || empty( $_POST['cs_setup'] ) || ! is_array( $_POST['cs_setup'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}
	$main = isset( $_POST['add-to-cart'] ) ? absint( $_POST['add-to-cart'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( $main !== (int) $product_id ) {
		return;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return;
	}

	// Only accessories that are offered on this product can be added.
	$allowed = array_map(
		function ( $item ) {
			return $item->get_id();
		},
		cs_product_setup_items( $product, 8 )
	);

	$running = true;
	foreach ( array_map( 'absint', wp_unslash( $_POST['cs_setup'] ) ) as $id ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( in_array( $id, $allowed, true ) ) {
			WC()->cart->add_to_cart( $id, 1 );
		}
	}
	$running = false;
}
add_action( 'woocommerce_add_to_cart', 'cs_product_add_setup_items', 20, 2 );

/**
 * Buy It Now: after adding, go straight to checkout.
 *
 * @param string $url Redirect URL.
 * @return string
 */
function cs_product_buy_now_redirect( $url ) {
	if ( ! empty( $_REQUEST['cs_buy_now'] ) && function_exists( 'wc_get_checkout_url' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		// The "added to your cart" message is not needed on the way to checkout.
		$notices = WC()->session ? WC()->session->get( 'wc_notices', array() ) : array();
		if ( isset( $notices['success'] ) ) {
			unset( $notices['success'] );
			WC()->session->set( 'wc_notices', $notices );
		}
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'cs_product_buy_now_redirect', 20 );

/*
 * --------------------------------------------------------------------------
 * Fields: product (Product data > General) and category.
 * --------------------------------------------------------------------------
 */

/**
 * Product fields: video, image badge, add-ons switch.
 */
function cs_product_admin_fields() {
	echo '<div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_cs_video_url',
			'label'       => __( 'Product video URL', 'cricketsansar' ),
			'placeholder' => 'https://www.youtube.com/watch?v=...',
			'desc_tip'    => true,
			'description' => __( 'YouTube link or an .mp4 file. Shows a play tile after the photos.', 'cricketsansar' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cs_badge',
			'label'       => __( 'Image badge', 'cricketsansar' ),
			'placeholder' => __( 'Grade A willow', 'cricketsansar' ),
			'desc_tip'    => true,
			'description' => __( 'Short label on the main photo. "Low stock" is added on its own when stock is low.', 'cricketsansar' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_cs_services_off',
			'label'       => __( 'Hide match-ready add-ons', 'cricketsansar' ),
			'description' => __( 'Do not offer knocking, oiling or personalisation on this product.', 'cricketsansar' ),
		)
	);
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'cs_product_admin_fields' );

/**
 * Save the product fields.
 *
 * @param WC_Product $product Product.
 */
function cs_product_admin_save( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checks the product form nonce.
	$product->update_meta_data( '_cs_video_url', isset( $_POST['_cs_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['_cs_video_url'] ) ) : '' );
	$product->update_meta_data( '_cs_badge', isset( $_POST['_cs_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['_cs_badge'] ) ) : '' );
	$product->update_meta_data( '_cs_services_off', isset( $_POST['_cs_services_off'] ) ? 'yes' : 'no' );
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'cs_product_admin_save' );

/**
 * Category field: default "Finish the setup" products.
 *
 * @param WP_Term $term Category.
 */
function cs_product_cat_setup_field( $term ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_term_meta( $term->term_id, 'cs_setup_products', true ) ) ) );
	wp_nonce_field( 'cs_setup_products', 'cs_setup_products_nonce' );
	?>
	<tr class="form-field term-cs-setup-wrap">
		<th scope="row"><label for="cs_setup_products"><?php esc_html_e( 'Finish the setup products', 'cricketsansar' ); ?></label></th>
		<td>
			<select class="wc-product-search" multiple="multiple" style="width: 100%;" id="cs_setup_products" name="cs_setup_products[]" data-placeholder="<?php esc_attr_e( 'Search for a product', 'cricketsansar' ); ?>" data-action="woocommerce_json_search_products">
				<?php foreach ( $ids as $id ) : ?>
					<?php $item = wc_get_product( $id ); ?>
					<?php if ( $item ) : ?>
						<option value="<?php echo esc_attr( $id ); ?>" selected="selected"><?php echo esc_html( wp_strip_all_tags( $item->get_formatted_name() ) ); ?></option>
					<?php endif; ?>
				<?php endforeach; ?>
			</select>
			<p class="description"><?php esc_html_e( 'Accessories offered with every product in this category (and its sub-categories) on the product page. A product\'s own Cross-sells come first.', 'cricketsansar' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'product_cat_edit_form_fields', 'cs_product_cat_setup_field', 30 );

/**
 * Save the category field.
 *
 * @param int $term_id Category ID.
 */
function cs_product_cat_setup_save( $term_id ) {
	if ( ! isset( $_POST['cs_setup_products_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cs_setup_products_nonce'] ) ), 'cs_setup_products' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$ids = isset( $_POST['cs_setup_products'] ) ? array_filter( array_map( 'absint', (array) wp_unslash( $_POST['cs_setup_products'] ) ) ) : array();
	if ( $ids ) {
		update_term_meta( $term_id, 'cs_setup_products', implode( ',', $ids ) );
	} else {
		delete_term_meta( $term_id, 'cs_setup_products' );
	}
}
add_action( 'edited_product_cat', 'cs_product_cat_setup_save' );

/**
 * WooCommerce product search on the category edit screen.
 *
 * @param string $hook Admin page.
 */
function cs_product_cat_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( 'term.php' === $hook && $screen && 'product_cat' === $screen->taxonomy ) {
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'woocommerce_admin_styles' );
	}
}
add_action( 'admin_enqueue_scripts', 'cs_product_cat_admin_assets' );

/*
 * --------------------------------------------------------------------------
 * Shared texts (Customizer > Product page) and helpers for the templates.
 * --------------------------------------------------------------------------
 */

/**
 * Accordion texts shared by all products, with defaults.
 *
 * @return array Key => title, text.
 */
function cs_product_info_sections() {
	return array(
		'shipping'     => array(
			'title' => __( 'Shipping & delivery', 'cricketsansar' ),
			'text'  => get_theme_mod( 'cs_pdp_shipping', __( "Kathmandu valley orders arrive in 1-2 days and the rest of Nepal in 3-5 days.\nKnocked bats leave 3 days later, as the bat is prepared by hand.\nTrack your order from your account.", 'cricketsansar' ) ),
		),
		'returns'      => array(
			'title' => __( 'Easy returns', 'cricketsansar' ),
			'text'  => get_theme_mod( 'cs_pdp_returns', __( "Wrong size? Swap it within 7 days of delivery.\nItems must be unused, with tags and the original packing.\nKnocked or personalised bats can not be returned, but faults are always covered.", 'cricketsansar' ) ),
		),
		'authenticity' => array(
			'title' => __( 'Authenticity & warranty', 'cricketsansar' ),
			'text'  => get_theme_mod( 'cs_pdp_authenticity', __( "Every product is 100% original, sourced from the brand or its official distributor.\nManufacturing faults are covered by the brand warranty.\nKeep your invoice: we help you with any claim.", 'cricketsansar' ) ),
		),
	);
}

/**
 * Customizer: add-on prices and the shared texts.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function cs_product_register_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'cs_pdp',
		array(
			'title'    => __( 'Product page', 'cricketsansar' ),
			'priority' => 47,
		)
	);

	$fields = array(
		'cs_service_knock_on'          => array( __( 'Offer "Knock & oil the bat" on bats', 'cricketsansar' ), 'select', 'yes' ),
		'cs_service_knock_price'       => array( __( 'Knock & oil price', 'cricketsansar' ), 'number', 1000 ),
		'cs_service_personalise_on'    => array( __( 'Offer "Personalise your bat" on bats', 'cricketsansar' ), 'select', 'yes' ),
		'cs_service_personalise_price' => array( __( 'Personalise price', 'cricketsansar' ), 'number', 500 ),
	);
	foreach ( cs_product_info_sections() as $key => $section ) {
		$fields[ 'cs_pdp_' . $key ] = array( $section['title'] . ' ' . __( '(one point per line)', 'cricketsansar' ), 'textarea', $section['text'] );
	}

	foreach ( $fields as $id => $field ) {
		$sanitize = 'number' === $field[1] ? 'absint' : ( 'select' === $field[1] ? 'cs_product_sanitize_yes_no' : 'sanitize_textarea_field' );
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[2],
				'sanitize_callback' => $sanitize,
			)
		);
		$control = array(
			'label'   => $field[0],
			'section' => 'cs_pdp',
			'type'    => $field[1],
		);
		if ( 'select' === $field[1] ) {
			$control['choices'] = array(
				'yes' => __( 'Yes', 'cricketsansar' ),
				'no'  => __( 'No', 'cricketsansar' ),
			);
		}
		$wp_customize->add_control( $id, $control );
	}
}
add_action( 'customize_register', 'cs_product_register_customizer' );

/**
 * Sanitize a yes/no select.
 *
 * @param string $value Value.
 * @return string
 */
function cs_product_sanitize_yes_no( $value ) {
	return 'no' === $value ? 'no' : 'yes';
}

/**
 * Brand of a product (first product_brand term).
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function cs_product_brand( $product_id ) {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return null;
	}
	$terms = get_the_terms( $product_id, 'product_brand' );
	return $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
}

/**
 * Top level category of a product (for the breadcrumb).
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function cs_product_top_category( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	$default = (int) get_option( 'default_product_cat' );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id === $default ) {
			continue;
		}
		$ancestors = get_ancestors( $term->term_id, 'product_cat', 'taxonomy' );
		$top       = $ancestors ? get_term( end( $ancestors ), 'product_cat' ) : $term;
		return $top instanceof WP_Term ? $top : null;
	}
	return null;
}

/**
 * Description as list items when it is a list or short lines, otherwise
 * null (the template prints it as text).
 *
 * @param string $html Description HTML.
 * @return string[]|null
 */
function cs_product_description_points( $html ) {
	if ( preg_match_all( '#<li[^>]*>(.*?)</li>#si', $html, $m ) ) {
		return array_map( 'wp_strip_all_tags', $m[1] );
	}
	return null;
}

/**
 * Price settings for the product page script.
 *
 * @return array
 */
function cs_product_price_format() {
	return array(
		'symbol'    => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
		'position'  => get_option( 'woocommerce_currency_pos', 'left' ),
		'decimals'  => wc_get_price_decimals(),
		'thousand'  => wc_get_price_thousand_separator(),
		'decimal'   => wc_get_price_decimal_separator(),
	);
}
