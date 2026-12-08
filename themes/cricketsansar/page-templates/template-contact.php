<?php
/**
 * Template Name: Contact Us
 *
 * Contact page: hero with the contact channels, the Contact Form 7 form with
 * quick answers and the store card, FAQ and the social links. Copy lives in
 * inc/contact.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();

	$cs_contact = cs_contact_content();

	get_template_part( 'template-parts/contact/hero', null, $cs_contact );
	get_template_part( 'template-parts/contact/form', null, $cs_contact );
	get_template_part( 'template-parts/contact/faq', null, $cs_contact['faq'] );
	get_template_part( 'template-parts/contact/follow', null, $cs_contact['follow'] );
}

get_footer();
