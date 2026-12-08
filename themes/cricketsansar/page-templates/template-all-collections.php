<?php
/**
 * Template Name: All Collections
 *
 * Collections directory: intro banner, every top level category with its
 * sub-categories, Shop by Brand and the Trust Strip.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();

	get_template_part( 'template-parts/collections/intro-banner' );
	get_template_part( 'template-parts/collections/directory' );
	get_template_part( 'template-parts/common/brand-strip' );
	get_template_part( 'template-parts/common/trust-strip' );
}

get_footer();
