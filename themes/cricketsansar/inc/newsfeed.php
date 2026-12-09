<?php
/**
 * News from the Cricket Sansar news site (its own WordPress), shown in the
 * home page newsroom. Stories open on cricketsansar.com.
 *
 * The latest posts are read through the news site's WordPress REST API and
 * kept in an option. Visitors always get the stored copy; when it is older
 * than 15 minutes a background refresh is scheduled (WP-Cron), so a slow or
 * offline news site never slows the store down. If a refresh fails, the last
 * good copy stays.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CS_NEWS_OPTION  = 'cs_news_feed';
const CS_NEWS_REFRESH = 15 * MINUTE_IN_SECONDS;

/**
 * Settings from the Customizer ("News from cricketsansar.com").
 *
 * @return array{enabled: bool, api: string, story: string, all: string, categories: string}
 */
function cs_news_settings() {
	return apply_filters(
		'cs_news_settings',
		array(
			'enabled'    => (bool) get_theme_mod( 'cs_news_enabled', true ),
			'api'        => untrailingslashit( get_theme_mod( 'cs_news_api', 'https://wordpress-api.cricketsansar.com' ) ),
			'story'      => get_theme_mod( 'cs_news_story_url', 'https://cricketsansar.com/cricket-news/{slug}' ),
			// Open stories on this site (the News page's story view) instead of the news site.
			'local'      => (bool) get_theme_mod( 'cs_news_local', true ),
			// "View All Stories": the store's News page when there is one.
			'all'        => get_theme_mod( 'cs_news_all_url', '' ) ? get_theme_mod( 'cs_news_all_url' ) : cs_page_url( 'news', 'https://cricketsansar.com/cricket-news' ),
			'categories' => get_theme_mod( 'cs_news_categories', '' ),
		)
	);
}

/**
 * The stored stories: up to four, newest first. Schedules a background
 * refresh when the copy is stale; fetches right away only when there is no
 * copy yet.
 *
 * @return array<int, array{title: string, url: string, category: string, excerpt: string, image_url: string}>
 */
function cs_news_items() {
	$settings = cs_news_settings();
	if ( ! $settings['enabled'] || ! $settings['api'] ) {
		return array();
	}

	$stored = get_option( CS_NEWS_OPTION );
	$key    = md5( $settings['api'] . '|' . $settings['categories'] . '|' . (int) $settings['local'] );

	if ( ! is_array( $stored ) || ! isset( $stored['key'] ) || $stored['key'] !== $key ) {
		// First run, or the source changed: fetch now (once).
		$stored = cs_news_refresh();
	} elseif ( time() - (int) $stored['checked'] > CS_NEWS_REFRESH && ! wp_next_scheduled( 'cs_news_refresh' ) ) {
		wp_schedule_single_event( time(), 'cs_news_refresh' );
	}

	return is_array( $stored ) && ! empty( $stored['items'] ) ? $stored['items'] : array();
}

/**
 * Fetch the latest posts and store them. Keeps the previous copy when the
 * news site cannot be reached.
 *
 * @return array|false The stored data.
 */
function cs_news_refresh() {
	$settings = cs_news_settings();
	$stored   = get_option( CS_NEWS_OPTION );
	$key      = md5( $settings['api'] . '|' . $settings['categories'] . '|' . (int) $settings['local'] );

	$args = array(
		'per_page' => 4,
		'_embed'   => 'wp:featuredmedia,wp:term',
		'_fields'  => 'id,date,slug,link,title,excerpt,_links,_embedded',
	);
	$categories = preg_replace( '/[^0-9,]/', '', (string) $settings['categories'] );
	if ( $categories ) {
		$args['categories'] = $categories;
	}

	$response = wp_remote_get(
		add_query_arg( $args, $settings['api'] . '/wp-json/wp/v2/posts' ),
		array(
			'timeout'    => 8,
			'user-agent' => 'CricketSansarStore/' . CS_VERSION . '; ' . home_url( '/' ),
		)
	);

	$posts = ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response )
		? json_decode( wp_remote_retrieve_body( $response ), true )
		: null;

	if ( ! is_array( $posts ) ) {
		// Keep the last good copy and try again after the usual interval.
		if ( is_array( $stored ) && isset( $stored['key'] ) && $stored['key'] === $key ) {
			$stored['checked'] = time();
			update_option( CS_NEWS_OPTION, $stored, false );
			return $stored;
		}
		return false;
	}

	$items = array();
	foreach ( $posts as $post ) {
		$items[] = cs_news_item( $post, $settings );
	}

	$stored = array(
		'key'     => $key,
		'checked' => time(),
		'items'   => array_values( array_filter( $items ) ),
	);
	update_option( CS_NEWS_OPTION, $stored, false );

	return $stored;
}
add_action( 'cs_news_refresh', 'cs_news_refresh' );

/**
 * One story from a REST API post.
 *
 * @param array $post     Post from the API.
 * @param array $settings News settings.
 * @return array|null
 */
function cs_news_item( $post, $settings ) {
	if ( empty( $post['slug'] ) || empty( $post['title']['rendered'] ) ) {
		return null;
	}

	$decode = function ( $text ) {
		return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) );
	};

	// Public address on cricketsansar.com (the API reports its own domain),
	// and where the store links to: its own story page, or that address.
	$source = $settings['story'] ? str_replace( '{slug}', rawurlencode( $post['slug'] ), $settings['story'] ) : ( isset( $post['link'] ) ? $post['link'] : '' );
	$url    = $settings['local'] && function_exists( 'cs_news_story_url' ) ? cs_news_story_url( $post['slug'] ) : $source;

	// Photo for cards (large) and a smaller one for list thumbnails.
	$image = '';
	$thumb = '';
	if ( ! empty( $post['_embedded']['wp:featuredmedia'][0] ) ) {
		$media = $post['_embedded']['wp:featuredmedia'][0];
		$sizes = isset( $media['media_details']['sizes'] ) ? $media['media_details']['sizes'] : array();
		foreach ( array( 'large', 'medium_large', 'full' ) as $size ) {
			if ( ! empty( $sizes[ $size ]['source_url'] ) ) {
				$image = $sizes[ $size ]['source_url'];
				break;
			}
		}
		if ( ! $image && ! empty( $media['source_url'] ) ) {
			$image = $media['source_url'];
		}
		foreach ( array( 'medium_large', 'medium', 'large' ) as $size ) {
			if ( ! empty( $sizes[ $size ]['source_url'] ) ) {
				$thumb = $sizes[ $size ]['source_url'];
				break;
			}
		}
	}

	// Reading time from the text, when the request asked for it.
	$minutes = 0;
	if ( ! empty( $post['content']['rendered'] ) ) {
		$minutes = max( 1, (int) round( str_word_count( wp_strip_all_tags( $post['content']['rendered'] ) ) / 220 ) );
	}

	// First category, skipping WordPress's default "Uncategorized".
	$category = '';
	if ( ! empty( $post['_embedded']['wp:term'][0] ) ) {
		foreach ( $post['_embedded']['wp:term'][0] as $term ) {
			if ( ! empty( $term['name'] ) && ( empty( $term['slug'] ) || 'uncategorized' !== $term['slug'] ) ) {
				$category = $decode( $term['name'] );
				break;
			}
		}
	}

	return array(
		'title'     => $decode( $post['title']['rendered'] ),
		'url'       => esc_url_raw( $url ),
		'source'    => esc_url_raw( $source ),
		'slug'      => sanitize_title( $post['slug'] ),
		'category'  => $category,
		'excerpt'   => wp_trim_words( $decode( isset( $post['excerpt']['rendered'] ) ? $post['excerpt']['rendered'] : '' ), 18 ),
		'image_url' => esc_url_raw( $image ),
		'thumb_url' => esc_url_raw( $thumb ? $thumb : $image ),
		'date'      => ! empty( $post['date'] ) ? strtotime( $post['date'] ) : 0,
		'minutes'   => $minutes,
		'author'    => ! empty( $post['_embedded']['author'][0]['name'] ) ? $decode( $post['_embedded']['author'][0]['name'] ) : '',
	);
}

/**
 * Customizer: "News from cricketsansar.com".
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function cs_news_register_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'cs_news',
		array(
			'title'       => __( 'News from cricketsansar.com', 'cricketsansar' ),
			'description' => __( 'The home page newsroom and the News page show the latest stories from the Cricket Sansar news site. Stories open on this site (the original stays the official copy for search engines) or on the news site. Updates every 15 minutes.', 'cricketsansar' ),
			'priority'    => 48,
		)
	);

	$fields = array(
		'cs_news_enabled'    => array( __( 'Show stories from the news site (off: this site’s own posts)', 'cricketsansar' ), 'checkbox', true, 'rest_sanitize_boolean' ),
		'cs_news_api'        => array( __( 'News site WordPress address', 'cricketsansar' ), 'url', 'https://wordpress-api.cricketsansar.com', 'esc_url_raw' ),
		'cs_news_local'      => array( __( 'Open stories on this site (off: on the news site)', 'cricketsansar' ), 'checkbox', true, 'rest_sanitize_boolean' ),
		'cs_news_story_url'  => array( __( 'Story address on the news site ({slug} is replaced with the story)', 'cricketsansar' ), 'text', 'https://cricketsansar.com/cricket-news/{slug}', 'sanitize_text_field' ),
		'cs_news_all_url'    => array( __( '"View All Stories" link (empty: the News page)', 'cricketsansar' ), 'url', '', 'esc_url_raw' ),
		'cs_news_categories' => array( __( 'Only these category IDs (comma separated, empty for all)', 'cricketsansar' ), 'text', '', 'sanitize_text_field' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[2],
				'sanitize_callback' => $field[3],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'cs_news',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'cs_news_register_customizer' );

/**
 * Refresh right away after the news settings are saved.
 */
function cs_news_settings_saved() {
	delete_option( CS_NEWS_OPTION );
}
add_action( 'customize_save_after', 'cs_news_settings_saved' );
