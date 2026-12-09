<?php
/**
 * A story from the Cricket Sansar news site at /news/{slug}/, shown with the
 * store's story layout. The text comes live from the news site's API
 * (inc/newspage.php); the original stays on cricketsansar.com.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/story/layout', null, cs_news_story_data( cs_news_story() ) );

get_footer();
