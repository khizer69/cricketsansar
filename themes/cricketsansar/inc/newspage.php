<?php
/**
 * News page ("All Stories" in Figma): stories from the Cricket Sansar news
 * site, with search, category tabs, sort and "Load More". Stories open on this
 * site at /news/{slug}/ (news-story.php), or on cricketsansar.com when that is
 * turned off. Uses the settings and story format of inc/newsfeed.php.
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
	return is_page_template( 'page-templates/template-news.php' ) && ! cs_news_story_slug();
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

	// A full list (News page) also stores each story, so opening one is instant.
	if ( 'posts' === $path && empty( $args['slug'] ) && isset( $args['_fields'] ) && is_array( $result['body'] ) && function_exists( 'cs_news_story_query' ) ) {
		$query = cs_news_story_query( '' );
		if ( $args['_fields'] === $query['_fields'] && $args['_embed'] === $query['_embed'] ) {
			foreach ( $result['body'] as $post ) {
				if ( ! empty( $post['slug'] ) ) {
					$story_url = add_query_arg( cs_news_story_query( $post['slug'] ), $settings['api'] . '/wp-json/wp/v2/posts' );
					set_transient(
						'cs_news_' . md5( $story_url ),
						array(
							'body'  => array( $post ),
							'total' => 1,
							'time'  => $result['time'],
						),
						WEEK_IN_SECONDS
					);
				}
			}
		}
	}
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

/* ==========================================================================
   Single story at /news/{slug}/: a news site story shown with the store's
   story layout (template-parts/story/layout.php) by news-story.php.
   ========================================================================== */

/**
 * The page using the News template, or null.
 *
 * @return WP_Post|null
 */
function cs_news_page() {
	static $page = false;
	if ( false === $page ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One lookup, kept for the request.
				'meta_value'     => 'page-templates/template-news.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'no_found_rows'  => true,
			)
		);
		$page  = $pages ? $pages[0] : null;
	}
	return $page;
}

/**
 * Address of a story on this site: the News page address plus the story's slug.
 *
 * @param string $slug Story slug on the news site.
 * @return string
 */
function cs_news_story_url( $slug ) {
	$page = cs_news_page();
	$base = $page ? get_permalink( $page ) : home_url( '/news/' );
	return trailingslashit( $base ) . sanitize_title( $slug ) . '/';
}

/**
 * Route /news/{slug}/ to the News page with the story's slug.
 */
function cs_news_story_rewrite() {
	$page = cs_news_page();
	if ( ! $page ) {
		return;
	}
	$regex = '^' . preg_quote( get_page_uri( $page ), '#' ) . '/([^/]+)/?$';
	add_rewrite_rule( $regex, 'index.php?page_id=' . $page->ID . '&cs_news_story=$matches[1]', 'top' );

	// Save the rule once (new site, or the News page moved).
	$rules = get_option( 'rewrite_rules' );
	if ( is_array( $rules ) && ! isset( $rules[ $regex ] ) ) {
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'cs_news_story_rewrite' );

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'cs_news_story';
		return $vars;
	}
);

/**
 * Slug of the story being viewed, or ''.
 *
 * @return string
 */
function cs_news_story_slug() {
	return sanitize_title( (string) get_query_var( 'cs_news_story' ) );
}

/**
 * API query for one story. The same fields as the News page lists, so a list
 * answer can store each of its stories too (see cs_news_api_fetch()).
 *
 * @param string $slug Story slug.
 * @return array
 */
function cs_news_story_query( $slug ) {
	return array(
		'slug'    => $slug,
		'_embed'  => 'wp:featuredmedia,wp:term,author',
		'_fields' => 'id,date,slug,link,title,excerpt,content,_links,_embedded',
	);
}

/**
 * The story being viewed, from the news site's API (cached like the News page).
 *
 * @return array|null|WP_Error Post from the API, null when there's no such story.
 */
function cs_news_story() {
	static $story = false;
	if ( false !== $story ) {
		return $story;
	}

	$slug  = cs_news_story_slug();
	$story = null;
	if ( $slug ) {
		$result = cs_news_api( 'posts', cs_news_story_query( $slug ) );
		if ( is_wp_error( $result ) ) {
			$story = $result;
		} elseif ( ! empty( $result['body'][0]['content']['rendered'] ) ) {
			$story = $result['body'][0];
		}
	}
	return $story;
}

/**
 * Before the page is drawn: no such story is a 404; when the news site can't
 * be reached the reader is sent to the story on cricketsansar.com.
 */
function cs_news_story_redirect() {
	$slug = cs_news_story_slug();
	if ( ! $slug ) {
		return;
	}

	// The News page's own canonical and shortlink don't apply to a story.
	remove_action( 'wp_head', 'rel_canonical' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

	$story = cs_news_story();
	if ( is_wp_error( $story ) ) {
		$settings = cs_news_settings();
		wp_redirect( str_replace( '{slug}', rawurlencode( $slug ), $settings['story'] ), 302 ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- The news site's own address.
		exit;
	}
	if ( ! $story ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'cs_news_story_redirect' );

add_filter(
	'template_include',
	function ( $template ) {
		if ( cs_news_story_slug() && is_array( cs_news_story() ) ) {
			$story_template = locate_template( 'news-story.php' );
			return $story_template ? $story_template : $template;
		}
		return $template;
	},
	20
);

/**
 * The story's data for the shared story layout.
 *
 * @param array $post Post from the API.
 * @return array
 */
function cs_news_story_data( $post ) {
	$settings = cs_news_settings();
	$item     = cs_news_item( $post, $settings );
	$embedded = isset( $post['_embedded'] ) ? $post['_embedded'] : array();
	$decode   = function ( $text ) {
		return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) );
	};

	// Category (the first that isn't "Uncategorized") and tags.
	$category = null;
	$tags     = array();
	foreach ( isset( $embedded['wp:term'] ) ? $embedded['wp:term'] : array() as $group ) {
		foreach ( (array) $group as $term ) {
			if ( empty( $term['name'] ) || empty( $term['taxonomy'] ) ) {
				continue;
			}
			if ( 'category' === $term['taxonomy'] && ! $category && 'uncategorized' !== $term['slug'] ) {
				$category = $term;
			} elseif ( 'post_tag' === $term['taxonomy'] ) {
				$tags[] = array(
					'name' => $decode( $term['name'] ),
					'url'  => add_query_arg( 'q', rawurlencode( $decode( $term['name'] ) ), cs_stories_url() ),
				);
			}
		}
	}

	// Hero photo with the sizes the news site made.
	$hero    = '';
	$caption = '';
	if ( ! empty( $embedded['wp:featuredmedia'][0]['source_url'] ) ) {
		$media  = $embedded['wp:featuredmedia'][0];
		$srcset = array();
		foreach ( isset( $media['media_details']['sizes'] ) ? $media['media_details']['sizes'] : array() as $size ) {
			if ( ! empty( $size['source_url'] ) && ! empty( $size['width'] ) ) {
				$srcset[ (int) $size['width'] ] = esc_url( $size['source_url'] ) . ' ' . (int) $size['width'] . 'w';
			}
		}
		ksort( $srcset );
		$hero    = sprintf(
			'<img class="cs-story__hero-img" src="%1$s"%2$s%3$s sizes="(max-width: 1024px) 100vw, 900px" alt="%4$s" fetchpriority="high" decoding="async">',
			esc_url( $media['source_url'] ),
			$srcset ? ' srcset="' . esc_attr( implode( ', ', $srcset ) ) . '"' : '',
			! empty( $media['media_details']['width'] ) ? sprintf( ' width="%d" height="%d"', (int) $media['media_details']['width'], (int) $media['media_details']['height'] ) : '',
			esc_attr( isset( $media['alt_text'] ) ? $media['alt_text'] : '' )
		);
		$caption = isset( $media['caption']['rendered'] ) ? $decode( $media['caption']['rendered'] ) : '';
	}

	// The text: links to other stories open here too; video embeds are kept.
	$html    = (string) $post['content']['rendered'];
	$pattern = $settings['story'] ? explode( '{slug}', $settings['story'] ) : array();
	if ( $settings['local'] && 2 === count( $pattern ) && '' !== $pattern[0] ) {
		$html = preg_replace_callback(
			'#href=(["\'])' . preg_quote( $pattern[0], '#' ) . '([a-z0-9\-%]+)' . preg_quote( rtrim( $pattern[1], '/' ), '#' ) . '/?\1#i',
			function ( $match ) {
				return 'href=' . $match[1] . esc_url( cs_news_story_url( rawurldecode( $match[2] ) ) ) . $match[1];
			},
			$html
		);
	}
	$allowed           = wp_kses_allowed_html( 'post' );
	$allowed['iframe'] = array_fill_keys( array( 'src', 'width', 'height', 'title', 'frameborder', 'allow', 'allowfullscreen', 'loading', 'referrerpolicy', 'style' ), true );
	$content           = cs_story_content( wp_kses( $html, $allowed ) );

	// "More from the newsroom": the latest in the same category, then the latest.
	// Uses the News page's lists, which the background warm-up keeps loaded.
	$related = array();
	$lists   = $category ? array( $category['slug'], '' ) : array( '' );
	foreach ( $lists as $slug ) {
		$result = cs_news_stories(
			array(
				'category' => $slug,
				'q'        => '',
				'sort'     => 'newest',
				'shown'    => CS_NEWS_FIRST,
			)
		);
		foreach ( is_wp_error( $result ) ? array() : $result['items'] as $card ) {
			if ( count( $related ) < 3 && $card['slug'] !== $post['slug'] && ! isset( $related[ $card['slug'] ] ) ) {
				$related[ $card['slug'] ] = array(
					'url'      => $card['url'],
					'title'    => $card['title'],
					'image'    => sprintf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $card['image_url'] ? $card['image_url'] : cs_img( 'story-1.jpg' ) ) ),
					'category' => $card['category'],
					'date'     => $card['date'],
					'minutes'  => $card['minutes'],
				);
			}
		}
	}

	$author = isset( $embedded['author'][0] ) ? $embedded['author'][0] : array();

	return array(
		'title'         => $item['title'],
		'subtitle'      => '',
		'url'           => cs_news_story_url( $post['slug'] ),
		'classes'       => 'cs-story--news',
		'category'      => $category ? array(
			'name' => $decode( $category['name'] ),
			'url'  => add_query_arg( 'category', $category['slug'], cs_stories_url() ),
		) : null,
		'author'        => ! empty( $author['name'] ) ? $decode( $author['name'] ) : __( 'Cricket Sansar', 'cricketsansar' ),
		'bio'           => ! empty( $author['description'] ) ? $decode( $author['description'] ) : '',
		'date'          => $item['date'],
		'minutes'       => max( 1, $item['minutes'] ),
		'hero'          => $hero,
		'caption'       => $caption,
		'content'       => $content['html'],
		'toc'           => $content['toc'],
		'after_content' => '',
		'tags'          => $tags,
		'shop'          => cs_story_shop( 0 ),
		'related'       => array_values( $related ),
		'stories_url'   => cs_stories_url(),
	);
}

add_filter(
	'document_title_parts',
	function ( $parts ) {
		$story = cs_news_story_slug() ? cs_news_story() : null;
		if ( is_array( $story ) ) {
			$parts['title'] = html_entity_decode( wp_strip_all_tags( $story['title']['rendered'] ), ENT_QUOTES, 'UTF-8' );
		}
		return $parts;
	}
);

/**
 * For a story: the canonical link telling search engines the original is on
 * cricketsansar.com (so the two sites don't compete in search results), a
 * description, and the sharing preview.
 */
function cs_news_story_head() {
	$story = cs_news_story_slug() ? cs_news_story() : null;
	$item  = is_array( $story ) ? cs_news_item( $story, cs_news_settings() ) : null;
	if ( ! $item ) {
		return;
	}
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $item['source'] ) );
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $item['excerpt'] ) );
	echo '<meta property="og:type" content="article">' . "\n";
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $item['title'] ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $item['excerpt'] ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( cs_news_story_url( $story['slug'] ) ) );
	if ( $item['image_url'] ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $item['image_url'] ) );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}
add_action( 'wp_head', 'cs_news_story_head', 1 );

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
