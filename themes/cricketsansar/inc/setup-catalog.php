<?php
/**
 * One-time catalog setup: product categories, brands, attributes and
 * currency settings. Safe to run more than once; existing items are skipped.
 *
 * Run from the Local Site shell:
 *   wp eval-file wp-content/themes/cricketsansar/inc/setup-catalog.php
 *
 * This file is not loaded by functions.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	echo "Run this script with: wp eval-file wp-content/themes/cricketsansar/inc/setup-catalog.php\n";
	return;
}

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_create_attribute' ) ) {
	WP_CLI::error( 'WooCommerce must be active before running this script.' );
}

if ( ! taxonomy_exists( 'product_brand' ) ) {
	WP_CLI::error( sprintf( 'The product_brand taxonomy does not exist. WooCommerce version: %s', WC_VERSION ) );
}

$GLOBALS['cs_report'] = array(
	'categories' => array(
		'created' => 0,
		'skipped' => 0,
	),
	'brands'     => array(
		'created' => 0,
		'skipped' => 0,
	),
	'attributes' => array(
		'created' => 0,
		'skipped' => 0,
	),
	'terms'      => array(
		'created' => 0,
		'skipped' => 0,
	),
);

/**
 * Clean slug from a label: "T-shirts and polos" becomes "t-shirts-polos".
 *
 * @param string $name Term name.
 * @return string
 */
function cs_setup_slug( $name ) {
	return sanitize_title( preg_replace( '/\s+and\s+/i', ' ', $name ) );
}

/**
 * Create a term unless a term with the same slug already exists.
 *
 * @param string $name     Term name.
 * @param string $taxonomy Taxonomy.
 * @param int    $parent   Parent term id.
 * @param string $group    Report group.
 * @return int Term id, or 0 on failure.
 */
function cs_setup_term( $name, $taxonomy, $parent, $group ) {
	$slug     = cs_setup_slug( $name );
	$existing = term_exists( $slug, $taxonomy );

	if ( $existing ) {
		++$GLOBALS['cs_report'][ $group ]['skipped'];
		$term_id = (int) $existing['term_id'];
		$term    = get_term( $term_id, $taxonomy );
		if ( $term && (int) $term->parent !== (int) $parent ) {
			WP_CLI::warning( sprintf( '%s "%s" already exists with a different parent; left unchanged.', $taxonomy, $slug ) );
		} else {
			WP_CLI::log( sprintf( 'Exists:  %s %s', $taxonomy, $slug ) );
		}
		return $term_id;
	}

	$result = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'slug'   => $slug,
			'parent' => (int) $parent,
		)
	);

	if ( is_wp_error( $result ) ) {
		WP_CLI::warning( sprintf( 'Could not create %s "%s": %s', $taxonomy, $name, $result->get_error_message() ) );
		return 0;
	}

	++$GLOBALS['cs_report'][ $group ]['created'];
	WP_CLI::log( sprintf( 'Created: %s %s', $taxonomy, $slug ) );
	return (int) $result['term_id'];
}

/* --------------------------------------------------------------------------
   1. Product categories
   -------------------------------------------------------------------------- */
$cs_categories = array(
	'Bats'        => array( 'English willow', 'Kashmir willow', 'Junior bats', 'Tennis-ball bats', 'Bat care and accessories' ),
	'Pads'        => array( 'Batting pads', 'Wicket-keeping pads', 'Junior pads', 'Thigh guards' ),
	'Gloves'      => array( 'Batting gloves', 'Keeping gloves', 'Inner gloves', 'Junior gloves' ),
	'Helmets'     => array( 'Senior helmets', 'Junior helmets', 'Neck guards', 'Helmet spares' ),
	'Shoes'       => array( 'Spike shoes', 'Rubber-sole shoes', 'All-rounder shoes', 'Replacement spikes' ),
	'Kit Bags'    => array( 'Wheelie bags', 'Duffle bags', 'Backpacks', 'Bat covers' ),
	'Balls'       => array( 'Leather balls', 'Tennis balls', 'Training balls', 'Wind balls' ),
	'Kit'         => array( 'Jerseys', 'Hoodies', 'T-shirts and polos', 'Whites and trousers' ),
	'Accessories' => array( 'Grips and cones', 'Bat tape and oil', 'Protective gear', 'Stumps and bails' ),
	'Bundles'     => array(),
	'Gift Cards'  => array(),
);

WP_CLI::log( '--- Product categories ---' );
foreach ( $cs_categories as $cs_parent_name => $cs_children ) {
	$cs_parent_id = cs_setup_term( $cs_parent_name, 'product_cat', 0, 'categories' );
	if ( ! $cs_parent_id ) {
		continue;
	}
	foreach ( $cs_children as $cs_child_name ) {
		cs_setup_term( $cs_child_name, 'product_cat', $cs_parent_id, 'categories' );
	}
}

/* --------------------------------------------------------------------------
   2. Brands
   -------------------------------------------------------------------------- */
$cs_brands = array( 'MRF', 'SG', 'SS', 'DSC', 'Kookaburra', 'GM', 'New Balance', 'Shrey', 'Asics', 'Yonker', 'Morrant', 'Adidas', 'SOMI' );

WP_CLI::log( '--- Brands ---' );
foreach ( $cs_brands as $cs_brand ) {
	cs_setup_term( $cs_brand, 'product_brand', 0, 'brands' );
}

/* --------------------------------------------------------------------------
   3. Product attributes and terms
   -------------------------------------------------------------------------- */
$cs_attributes = array(
	'bat-type' => array(
		'name'  => 'Bat type',
		'terms' => array( 'English willow', 'Kashmir willow', 'Junior bats', 'Tennis-ball bats' ),
	),
	'size'     => array(
		'name'  => 'Size',
		'terms' => array( 'SH', 'LH', 'Harrow', 'Size 6', 'Size 5', 'Size 4' ),
	),
	'weight'   => array(
		'name'  => 'Weight',
		'terms' => array(),
	),
	'grains'   => array(
		'name'  => 'Grains',
		'terms' => array(),
	),
);

WP_CLI::log( '--- Attributes ---' );
foreach ( $cs_attributes as $cs_slug => $cs_attribute ) {
	$cs_taxonomy = wc_attribute_taxonomy_name( $cs_slug );

	if ( wc_attribute_taxonomy_id_by_name( $cs_slug ) ) {
		++$GLOBALS['cs_report']['attributes']['skipped'];
		WP_CLI::log( sprintf( 'Exists:  attribute %s', $cs_taxonomy ) );
	} else {
		$cs_result = wc_create_attribute(
			array(
				'name'         => $cs_attribute['name'],
				'slug'         => $cs_slug,
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			)
		);

		if ( is_wp_error( $cs_result ) ) {
			WP_CLI::warning( sprintf( 'Could not create attribute %s: %s', $cs_slug, $cs_result->get_error_message() ) );
			continue;
		}

		++$GLOBALS['cs_report']['attributes']['created'];
		WP_CLI::log( sprintf( 'Created: attribute %s', $cs_taxonomy ) );
	}

	// A new attribute taxonomy is only registered on the next request, so
	// register it here to be able to add its terms now.
	if ( ! taxonomy_exists( $cs_taxonomy ) ) {
		register_taxonomy( $cs_taxonomy, array( 'product' ), array( 'hierarchical' => false ) );
	}

	foreach ( $cs_attribute['terms'] as $cs_term ) {
		cs_setup_term( $cs_term, $cs_taxonomy, 0, 'terms' );
	}
}

/* --------------------------------------------------------------------------
   4. Currency settings
   -------------------------------------------------------------------------- */
WP_CLI::log( '--- Currency ---' );
$cs_options = array(
	'woocommerce_currency'           => 'NPR',
	'woocommerce_price_thousand_sep' => ',',
	'woocommerce_price_num_decimals' => '0',
	'woocommerce_currency_pos'       => 'left_space',
);

foreach ( $cs_options as $cs_option => $cs_value ) {
	$cs_old = (string) get_option( $cs_option );
	if ( $cs_old === $cs_value ) {
		WP_CLI::log( sprintf( 'Unchanged: %s = "%s"', $cs_option, $cs_value ) );
		continue;
	}
	update_option( $cs_option, $cs_value );
	WP_CLI::log( sprintf( 'Updated:   %s "%s" to "%s"', $cs_option, $cs_old, $cs_value ) );
}

/* --------------------------------------------------------------------------
   5. Summary
   -------------------------------------------------------------------------- */
WP_CLI::log( '--- Summary ---' );
foreach ( $GLOBALS['cs_report'] as $cs_group => $cs_counts ) {
	WP_CLI::log( sprintf( '%-11s created: %2d   already existed: %2d', ucfirst( $cs_group ), $cs_counts['created'], $cs_counts['skipped'] ) );
}
WP_CLI::success( 'Catalog setup finished.' );
