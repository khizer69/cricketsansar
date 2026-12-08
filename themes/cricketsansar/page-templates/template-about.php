<?php
/**
 * Template Name: About Us
 *
 * About page: hero, our story, numbers, what we do, our promise, Fans in CS
 * Gear, the contact band and the Trust Strip. Copy lives in inc/about.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();

	$cs_about = cs_about_content();

	get_template_part( 'template-parts/about/hero', null, $cs_about['hero'] );
	get_template_part( 'template-parts/about/story', null, $cs_about['story'] );
	get_template_part( 'template-parts/about/numbers', null, array( 'items' => $cs_about['numbers'] ) );
	get_template_part( 'template-parts/about/pillars', null, $cs_about['pillars'] );
	get_template_part( 'template-parts/about/promise', null, $cs_about['promise'] );
	get_template_part( 'template-parts/home/fans' );
	get_template_part( 'template-parts/about/contact', null, $cs_about['contact'] );
	get_template_part( 'template-parts/common/trust-strip' );
}

get_footer();
