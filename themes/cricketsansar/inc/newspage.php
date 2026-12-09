<?php
/**
 * News page ("All Stories" in Figma): stories from the Cricket Sansar news
 * site, with search, category tabs, sort and "Load More". Stories open on
 * cricketsansar.com. Uses the settings and story format of inc/newsfeed.php.
 *
 * Each API answer is cached for 15 minutes (transients), so only the first
 * visitor for a given search or category waits for the news site.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CS_NEWS_FIRST = 11; // Featured + 6 cards + 4 list rows.
const CS_NEWS_STEP  = 10; // Stories added by "Load More".

/**
 * Whether the current request is the News page template.
 *
 * @return bool
 */
function cs_is_news_page() {
	return is_page_template( 'page-templates/template-news.php' );
}

/**
 * GET request to the news site's REST API, cached.
 *
 * Answers are kept for a week but count as fresh for $ttl. A stale answer is
 * still returned straight away and a background refresh is scheduled, so only
 * a request that was never made before waits for the news site.
 *
 * @param string $path  Route after /wp-json/wp/v2/.
 * @param array  $args  Query arguments.
 * @param int    $ttl   Seconds an answer counts as fresh.
 * @return array{body: mixed, total: int}|WP_Error
 */
function cs_news_api( $path, $args, $ttl = 15 * MINUTE_IN_SECONDS ) {
	$settings = cs_news_settings();
	$url      = add_query_arg( $args, $settings['api'] . '/wp-json/wp/v2/' . $path );
	$key      = 'cs_news_' . md5( $url );

	$cached = get_transient( $key );
	if ( is_array( $cached ) && isset( $cached['body'] ) ) {
		$age = time() - ( isset( $cached['time'] ) ? (int) $cached['time'] : 0 );
		if ( $age > $ttl && ! wp_next_scheduled( 'cs_news_api_refresh', array( $path, $args, $ttl ) ) ) {
			wp_schedule_single_event( time(), 'cs_news_api_refresh', array( $path, $args, $ttl ) );
		}
		return $cached;
	}

	return cs_news_api_fetch( $path, $args, $ttl );
}

/**
 * Fetch and cache one API answer (also the background refresh).
 *
 * @param string $path Route after /wp-json/wp/v2/.
 * @param array  $args Query arguments.
 * @param int    $ttl  Seconds an answer counts as fresh (unused here, part of the cron key).
 * @return array{body: mixed, total: int, time: int}|WP_Error
 */
function cs_news_api_fetch( $path, $args, $ttl = 0 ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	$settings = cs_news_settings();
	$url      = add_query_arg( $args, $settings['api'] . '/wp-json/wp/v2/' . $path );
	$key      = 'cs_news_' . md5( $url );

	$response = wp_remote_get(
		$url,
		array(
			'timeout'    => 10,
			'user-agent' => 'CricketSansarStore/' . CS_VERSION . '; ' . home_url( '/' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'cs_news_http', 'News site answered ' . wp_remote_retrieve_response_code( $response ) );
	}

	$result = array(
		'body'  => json_decode( wp_remote_retrieve_body( $response ), true ),
		'total' => (int) wp_remote_retrieve_header( $response, 'x-wp-total' ),
		'time'  => time(),
	);
	set_transient( $key, $result, WEEK_IN_SECONDS );
	return $result;
}
add_action( 'cs_news_api_refresh', 'cs_news_api_fetch', 10, 3 );

/**
 * Categories with stories, largest first ("Uncategorized" left out).
 *
 * @return array<int, array{id: int, name: string, slug: string, count: int}>
 */
function cs_news_categories() {
	$result = cs_news_api(
		'categories',
		array(
			'per_page'   => 50,
			'hide_empty' => 'true',
			'orderby'    => 'count',
			'order'      => 'desc',
			'_fields'    => 'id,name,slug,count',
		),
		HOUR_IN_SECONDS
	);
	if ( is_wp_error( $result ) || ! is_array( $result['body'] ) ) {
		return array();
	}

	$out = array();
	foreach ( $result['body'] as $cat ) {
		if ( empty( $cat['slug'] ) || 'uncategorized' === $cat['slug'] || empty( $cat['count'] ) ) {
			continue;
		}
		$out[] = array(
			'id'    => (int) $cat['id'],
			'name'  => html_entity_decode( $cat['name'], ENT_QUOTES, 'UTF-8' ),
			'slug'  => $cat['slug'],
			'count' => (int) $cat['count'],
		);
	}
	return $out;
}

/**
 * The filters from the address: category slug, search, sort and how many
 * stories are shown.
 *
 * @return array{category: string, q: string, sort: string, shown: int}
 */
function cs_news_filters() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only listing filters.
	$shown = isset( $_GET['shown'] ) ? absint( $_GET['shown'] ) : CS_NEWS_FIRST;
	return array(
		'category' => isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '',
		'q'        => isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '',
		'sort'     => isset( $_GET['sort'] ) && 'oldest' === $_GET['sort'] ? 'oldest' : 'newest',
		'shown'    => min( 100, max( CS_NEWS_FIRST, $shown ) ),
	);
	// phpcs:enable
}

/**
 * API query for the filters. Shared by the page and the background warm-up,
 * so both hit the same cached answers.
 *
 * @param array $filters From cs_news_filters().
 * @return array
 */
function cs_news_story_args( $filters ) {
	$args = array(
		'per_page' => $filters['shown'],
		'order'    => 'oldest' === $filters['sort'] ? 'asc' : 'desc',
		'_embed'   => 'wp:featuredmedia,wp:term,author',
		'_fields'  => 'id,date,slug,link,title,excerpt,content,_links,_embedded',
	);

	if ( $filters['category'] ) {
		foreach ( cs_news_categories() as $cat ) {
			if ( $cat['slug'] === $filters['category'] ) {
				$args['categories'] = $cat['id'];
			}
		}
	}
	if ( $filters['q'] ) {
		$args['search'] = $filters['q'];
	}

	return $args;
}

/**
 * Background warm-up: fetch the first page of every category tab (and "All")
 * when its stored copy is missing or older than 15 minutes, so clicking a tab
 * is served from the store's copy instead of waiting for the news site.
 * Runs through WP-Cron, scheduled at most every 10 minutes by a page view.
 */
function cs_news_warm() {
	$base  = array(
		'category' => '',
		'q'        => '',
		'sort'     => 'newest',
		'shown'    => CS_NEWS_FIRST,
	);
	$slugs = array_merge( array( '' ), wp_list_pluck( cs_news_categories(), 'slug' ) );

	foreach ( $slugs as $slug ) {
		$args   = cs_news_story_args( array_merge( $base, array( 'category' => $slug ) ) );
		$url    = add_query_arg( $args, cs_news_settings()['api'] . '/wp-json/wp/v2/posts' );
		$cached = get_transient( 'cs_news_' . md5( $url ) );
		if ( ! is_array( $cached ) || time() - (int) $cached['time'] > 15 * MINUTE_IN_SECONDS ) {
			cs_news_api_fetch( 'posts', $args );
		}
	}
}
add_action( 'cs_news_warm', 'cs_news_warm' );

/**
 * Schedule the warm-up from a News page view, at most every 10 minutes.
 */
function cs_news_schedule_warm() {
	if ( get_transient( 'cs_news_warm_lock' ) || wp_next_scheduled( 'cs_news_warm' ) ) {
		return;
	}
	set_transient( 'cs_news_warm_lock', 1, 10 * MINUTE_IN_SECONDS );
	wp_schedule_single_event( time(), 'cs_news_warm' );
}

/**
 * Stories for the filters.
 *
 * @param array $filters From cs_news_filters().
 * @return array{items: array, total: int}|WP_Error
 */
function cs_news_stories( $filters ) {
	$result = cs_news_api( 'posts', cs_news_story_args( $filters ) );
	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$settings = cs_news_settings();
	$items    = array();
	foreach ( (array) $result['body'] as $post ) {
		$item = cs_news_item( $post, $settings );
		if ( $item ) {
			$items[] = $item;
		}
	}

	return array(
		'items' => $items,
		'total' => $result['total'],
	);
}

/**
 * Number of all stories on the news site.
 *
 * @return int
 */
function cs_news_total() {
	$result = cs_news_api(
		'posts',
		array(
			'per_page' => 1,
			'_fields'  => 'id',
		),
		HOUR_IN_SECONDS
	);
	return is_wp_error( $result ) ? 0 : $result['total'];
}

/**
 * Latest stories of one category for the sidebar.
 *
 * @param string $slug  Category slug.
 * @param int    $limit Number of stories.
 * @return array
 */
function cs_news_category_latest( $slug, $limit = 5 ) {
	$id = 0;
	foreach ( cs_news_categories() as $cat ) {
		if ( $cat['slug'] === $slug ) {
			$id = $cat['id'];
		}
	}
	if ( ! $id ) {
		return array();
	}

	$result = cs_news_api(
		'posts',
		array(
			'per_page'   => $limit,
			'categories' => $id,
			'_fields'    => 'id,slug,title',
		)
	);
	if ( is_wp_error( $result ) ) {
		return array();
	}

	$settings = cs_news_settings();
	$items    = array();
	foreach ( (array) $result['body'] as $post ) {
		$item = cs_news_item( $post, $settings );
		if ( $item ) {
			$items[] = $item;
		}
	}
	return $items;
}

/**
 * Link to the News page with changed filters.
 *
 * @param array $changes Filter changes (null removes one).
 * @return string
 */
function cs_news_url( $changes ) {
	$filters = array_merge( cs_news_filters(), $changes );
	$args    = array(
		'category' => $filters['category'],
		'q'        => $filters['q'],
		'sort'     => 'oldest' === $filters['sort'] ? 'oldest' : '',
		'shown'    => CS_NEWS_FIRST === (int) $filters['shown'] ? '' : $filters['shown'],
	);
	return add_query_arg( array_filter( $args ), get_permalink() );
}

/**
 * "2 Dec 2026 · 6 min read".
 *
 * @param array $story Story.
 */
function cs_news_meta( $story ) {
	$parts = array();
	if ( $story['date'] ) {
		$parts[] = '<span>' . esc_html( wp_date( 'j M Y', $story['date'] ) ) . '</span>';
	}
	if ( $story['minutes'] ) {
		/* translators: %d: minutes. */
		$parts[] = '<span>' . esc_html( sprintf( __( '%d min read', 'cricketsansar' ), $story['minutes'] ) ) . '</span>';
	}
	echo '<span class="cs-nmeta">' . implode( '<span class="cs-nmeta__dot" aria-hidden="true"></span>', $parts ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
}

/**
 * Story photo, or a bundled design photo when the story has none.
 *
 * @param array  $story Story.
 * @param string $which image_url or thumb_url.
 * @param int    $index Position, to vary the stand-in photo.
 */
function cs_news_image( $story, $which = 'image_url', $index = 0 ) {
	$photos = array( 'story-lead.jpg', 'story-1.jpg', 'story-2.jpg', 'story-3.jpg' );
	$src    = ! empty( $story[ $which ] ) ? $story[ $which ] : cs_img( $photos[ $index % 4 ] );
	printf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $src ) );
}

/* ==========================================================================
   Newsletter ("The Sansar Dispatch") through Contact Form 7
   ========================================================================== */

const CS_NEWSLETTER_FORM_SLUG = 'cs-newsletter';

/**
 * ID of the theme's newsletter form, or 0.
 *
 * @return int
 */
function cs_newsletter_form_id() {
	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
		return 0;
	}
	$forms = get_posts(
		array(
			'post_type'   => 'wpcf7_contact_form',
			'name'        => CS_NEWSLETTER_FORM_SLUG,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return $forms ? (int) $forms[0] : 0;
}

/**
 * Create the newsletter form once: an email field and a Subscribe button.
 * Each signup is emailed to the site admin.
 */
function cs_newsletter_create_form() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) || ! current_user_can( 'manage_options' ) || cs_newsletter_form_id() ) {
		return;
	}

	$form = WPCF7_ContactForm::get_template( array( 'title' => __( 'Newsletter (Sansar Dispatch)', 'cricketsansar' ) ) );
	$form->set_properties(
		array(
			'form'     => '<label class="screen-reader-text" for="cs-nl-email">' . __( 'Your email address', 'cricketsansar' ) . '</label>
[email* newsletter-email id:cs-nl-email autocomplete:email placeholder "' . __( 'Your email address', 'cricketsansar' ) . '"]
<button type="submit" class="cs-btn cs-nletter__btn wpcf7-submit">' . __( 'Subscribe', 'cricketsansar' ) . ' ' . cs_get_icon( 'arrow-right-18' ) . '</button>',
			'mail'     => array(
				'active'             => true,
				'subject'            => '[_site_title] ' . __( 'newsletter signup', 'cricketsansar' ) . ': [newsletter-email]',
				'sender'             => '[_site_title] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
				'recipient'          => '[_site_admin_email]',
				'body'               => __( 'New signup for The Sansar Dispatch:', 'cricketsansar' ) . "\n\n[newsletter-email]\n\n-- \n" . __( 'From the News page on', 'cricketsansar' ) . ' [_site_title] ([_site_url])',
				'additional_headers' => 'Reply-To: [newsletter-email]',
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => false,
			),
			'messages' => array(
				'mail_sent_ok' => __( 'You’re in! Look out for the next Sansar Dispatch.', 'cricketsansar' ),
			) + WPCF7_ContactFormTemplate::get_default( 'messages' ),
		)
	);
	$id = $form->save();
	if ( $id ) {
		wp_update_post(
			array(
				'ID'        => $id,
				'post_name' => CS_NEWSLETTER_FORM_SLUG,
			)
		);
	}
}
add_action( 'admin_init', 'cs_newsletter_create_form' );

/**
 * Styles and script for the News page. Contact Form 7's script loads here too
 * for the newsletter form.
 */
function cs_news_page_assets() {
	if ( ! cs_is_news_page() ) {
		return;
	}
	wp_enqueue_style( 'cs-common', get_theme_file_uri( 'assets/css/common.css' ), array( 'cs-style' ), CS_VERSION );
	wp_enqueue_style( 'cs-news', get_theme_file_uri( 'assets/css/news.css' ), array( 'cs-common' ), CS_VERSION );
	wp_enqueue_script( 'cs-news', get_theme_file_uri( 'assets/js/news.js' ), array(), CS_VERSION, true );

	cs_news_schedule_warm();
}
add_action( 'wp_enqueue_scripts', 'cs_news_page_assets', 30 );

add_filter(
	'wpcf7_load_js',
	function ( $load ) {
		return $load || cs_is_news_page();
	},
	20
);
