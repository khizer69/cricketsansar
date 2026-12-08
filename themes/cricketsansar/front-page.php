<?php
/**
 * Front page.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/gear-up' );
get_template_part( 'template-parts/home/featured-products' );
get_template_part( 'template-parts/home/shop-range' );
get_template_part( 'template-parts/home/trust-strip' );
get_template_part( 'template-parts/home/shop-by-brand' );
get_template_part( 'template-parts/home/new-arrivals' );
get_template_part( 'template-parts/home/match-ready' );
get_template_part( 'template-parts/home/matchday-kit' );
get_template_part( 'template-parts/home/make-it-yours' );
get_template_part( 'template-parts/home/fans' );
get_template_part( 'template-parts/home/stories' );

get_footer();
