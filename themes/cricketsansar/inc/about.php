<?php
/**
 * About page: copy and links, with the Figma text as defaults.
 *
 * Every string can be changed with the `cs_about_content` filter. Where the
 * mobile design uses shorter copy, the item has a `*_mobile` key.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of the stories (blog) page, or cricketsansar.com when there is none.
 *
 * @return string
 */
function cs_about_stories_url() {
	$blog = (int) get_option( 'page_for_posts' );
	return $blog ? get_permalink( $blog ) : 'https://cricketsansar.com/';
}

/**
 * WhatsApp chat link using the number from the Catalog help banner settings,
 * or the contact page when no number is set.
 *
 * @return string
 */
function cs_about_whatsapp_url() {
	$number = function_exists( 'cs_catalog_cta_settings' ) ? cs_catalog_cta_settings()['number'] : '';
	if ( '' !== $number ) {
		return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( __( 'Hi Cricket Sansar team,', 'cricketsansar' ) );
	}
	return cs_page_url( 'contact', home_url( '/' ) );
}

/**
 * About page content.
 *
 * @return array
 */
function cs_about_content() {
	$stories = cs_about_stories_url();

	return apply_filters(
		'cs_about_content',
		array(
			'hero'     => array(
				'eyebrow'     => __( 'About Cricket Sansar', 'cricketsansar' ),
				'title'       => __( 'Built by fans,', 'cricketsansar' ),
				'highlight'   => __( 'for Nepal’s cricket', 'cricketsansar' ),
				'text'        => __( 'Cricket Sansar started in the stands, following every Nepal match, every domestic final and every new name coming through. The store is the next step: genuine gear, from the brands players trust, delivered to every province.', 'cricketsansar' ),
				'text_mobile' => __( 'Cricket Sansar started in the stands. The store is the next step: genuine gear from the brands players trust, delivered to every province.', 'cricketsansar' ),
				'image'       => 'about-hero.jpg',
				'buttons'     => array(
					array( __( 'Shop The Store', 'cricketsansar' ), cs_shop_url() ),
					array( __( 'Read Our Stories', 'cricketsansar' ), $stories ),
				),
			),
			'story'    => array(
				'eyebrow'    => __( 'Our story', 'cricketsansar' ),
				'title'      => __( 'From the stands', 'cricketsansar' ),
				'highlight'  => __( 'to the store', 'cricketsansar' ),
				'paragraphs' => array(
					array(
						__( 'What began as a place to follow Nepal cricket grew into a community of fans who live the game, in the stands, in the nets and on every weekend ground across the country.', 'cricketsansar' ),
						__( 'What began as a place to follow Nepal cricket grew into a community of fans who live the game — in the stands, in the nets and on every weekend ground.', 'cricketsansar' ),
					),
					array(
						__( 'Fans kept asking the same question: where do I get genuine gear without guessing? So we built the Cricket Sansar store, official CS teamwear alongside bats, pads, gloves and helmets from the brands Nepal’s players actually use, with real cricketers on hand to help you choose.', 'cricketsansar' ),
						__( 'Fans kept asking where to get genuine gear without guessing. So we built the store — official CS teamwear and gear from the brands Nepal’s players use, with real cricketers on hand to help.', 'cricketsansar' ),
					),
				),
				'signature'  => __( 'The Cricket Sansar team', 'cricketsansar' ),
				'location'   => __( 'Kathmandu, Nepal', 'cricketsansar' ),
				'images'     => array( 'about-story-1.jpg', 'about-story-2.jpg', 'about-story-3.jpg' ),
			),
			'numbers'  => array(
				array( '7', __( 'Provinces we deliver to', 'cricketsansar' ), '' ),
				array( '20+', __( 'Brands on the shelves', 'cricketsansar' ), '' ),
				array( '380+', __( 'Products in the store', 'cricketsansar' ), '' ),
				array( '100%', __( 'Genuine, straight from the brand', 'cricketsansar' ), __( 'Genuine gear', 'cricketsansar' ) ),
			),
			'pillars'  => array(
				'eyebrow'   => __( 'What we do', 'cricketsansar' ),
				'title'     => __( 'One home for', 'cricketsansar' ),
				'highlight' => __( 'Nepal cricket', 'cricketsansar' ),
				'text'      => __( 'News, games and gear — everything a Nepal cricket fan needs, in one place.', 'cricketsansar' ),
				'items'     => array(
					array(
						'title'       => __( 'The Newsroom', 'cricketsansar' ),
						'text'        => __( 'Squad news, fixtures, domestic finals and the stories behind them.', 'cricketsansar' ),
						'text_mobile' => __( 'Squad news, fixtures and the stories behind them.', 'cricketsansar' ),
						'link'        => __( 'Read Stories', 'cricketsansar' ),
						'url'         => $stories,
						'image'       => 'about-newsroom.jpg',
					),
					array(
						'title'       => __( 'Prediction League', 'cricketsansar' ),
						'text'        => __( 'Call the results, climb the leaderboard and win CS gear.', 'cricketsansar' ),
						'text_mobile' => __( 'Call the results and win CS gear.', 'cricketsansar' ),
						'link'        => __( 'Play Now', 'cricketsansar' ),
						'url'         => 'https://cricketsansar.com/',
						'image'       => 'about-story-2.jpg',
					),
					array(
						'title'       => __( 'The Store', 'cricketsansar' ),
						'text'        => __( 'Official CS teamwear and genuine gear from 20+ cricket brands.', 'cricketsansar' ),
						'text_mobile' => __( 'Official CS teamwear and gear from 20+ brands.', 'cricketsansar' ),
						'link'        => __( 'Shop Now', 'cricketsansar' ),
						'url'         => cs_shop_url(),
						'image'       => 'about-store.jpg',
					),
				),
			),
			'promise'  => array(
				'eyebrow'   => __( 'Our promise', 'cricketsansar' ),
				'title'     => __( 'What you can', 'cricketsansar' ),
				'highlight' => __( 'count on', 'cricketsansar' ),
				'text'      => __( 'Four things we won’t compromise on, whether you’re buying a jersey or your first English willow bat.', 'cricketsansar' ),
				'items'     => array(
					array(
						'icon'        => 'about-shield',
						'title'       => __( '100% genuine', 'cricketsansar' ),
						'text'        => __( 'Every product comes straight from the brand or its official distributor.', 'cricketsansar' ),
						'text_mobile' => __( 'Straight from the brand or its official distributor.', 'cricketsansar' ),
					),
					array(
						'icon'        => 'about-chat',
						'title'       => __( 'Cricketers helping cricketers', 'cricketsansar' ),
						'text'        => __( 'Our team plays the game. Ask about sizing, bat weight or grains and get a real answer.', 'cricketsansar' ),
						'text_mobile' => __( 'Ask about sizing, weight or grains and get a real answer.', 'cricketsansar' ),
					),
					array(
						'icon'        => 'about-truck',
						'title'       => __( 'Delivered across Nepal', 'cricketsansar' ),
						'text'        => __( 'Valley orders in 1–2 days and every province covered, with cash on delivery.', 'cricketsansar' ),
						'text_mobile' => __( 'Valley in 1–2 days, every province covered, COD available.', 'cricketsansar' ),
					),
					array(
						'icon'        => 'about-swap',
						'title'       => __( 'Easy swaps', 'cricketsansar' ),
						'text'        => __( 'Wrong size? Swap it within 7 days and we’ll help you get the right fit.', 'cricketsansar' ),
						'text_mobile' => __( 'Wrong size? Swap it within 7 days.', 'cricketsansar' ),
					),
				),
			),
			'contact'  => array(
				'title'       => __( 'Got a question? Talk to the CS team.', 'cricketsansar' ),
				'text'        => __( 'Orders, sizing, custom kits or partnerships — we usually reply within the hour.', 'cricketsansar' ),
				'text_mobile' => __( 'Orders, sizing, custom kits or partnerships.', 'cricketsansar' ),
				'contact_url' => cs_page_url( 'contact', home_url( '/' ) ),
				'chat_url'    => cs_about_whatsapp_url(),
			),
		)
	);
}

/**
 * Print a text with its shorter mobile version, when the design has one.
 *
 * @param string $text        Desktop text.
 * @param string $text_mobile Mobile text.
 */
function cs_about_text( $text, $text_mobile = '' ) {
	if ( '' === $text_mobile || $text_mobile === $text ) {
		echo esc_html( $text );
		return;
	}
	printf(
		'<span class="cs-desktop-only">%s</span><span class="cs-mobile-only">%s</span>',
		esc_html( $text ),
		esc_html( $text_mobile )
	);
}
