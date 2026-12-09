<?php
/**
 * Template Name: News
 *
 * "All Stories" from Figma, filled with stories from the Cricket Sansar news
 * site: masthead with search and category tabs, featured story, "Fresh off
 * the press" cards, "More stories" with Load More, sidebar and Trust Strip.
 * Stories open on cricketsansar.com. Data: inc/newspage.php.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cs_filters    = cs_news_filters();
$cs_result     = cs_news_stories( $cs_filters );
$cs_categories = cs_news_categories();
$cs_items      = is_wp_error( $cs_result ) ? array() : $cs_result['items'];
$cs_total      = is_wp_error( $cs_result ) ? 0 : $cs_result['total'];
$cs_featured   = $cs_items ? array_shift( $cs_items ) : null;
$cs_cards      = array_slice( $cs_items, 0, 6 );
$cs_list       = array_slice( $cs_items, 6 );
$cs_shown      = ( $cs_featured ? 1 : 0 ) + count( $cs_cards ) + count( $cs_list );
$cs_site       = 'https://cricketsansar.com/cricket-news';
$cs_ext        = ' target="_blank" rel="noopener"';
// Stories open on this site, or in a new tab on the news site.
$cs_story_ext  = cs_news_settings()['local'] ? '' : $cs_ext;
$cs_searching  = '' !== $cs_filters['q'];

while ( have_posts() ) :
	the_post();
	?>
	<section class="cs-nhead">
		<div class="cs-container cs-nhead__inner">
			<nav class="cs-nhead__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>

			<div class="cs-nhead__top">
				<div class="cs-nhead__titles">
					<p class="cs-eyebrow cs-news-eyebrow"><?php esc_html_e( 'Stories & news', 'cricketsansar' ); ?></p>
					<h1 class="cs-news-title">
						<span class="cs-desktop-only"><?php esc_html_e( 'The Cricket Sansar', 'cricketsansar' ); ?></span>
						<span class="cs-mobile-only"><?php esc_html_e( 'The Sansar', 'cricketsansar' ); ?></span>
						<span class="cs-hl"><?php esc_html_e( 'newsroom', 'cricketsansar' ); ?></span>
					</h1>
					<p class="cs-nhead__text"><?php esc_html_e( 'Squad news, fixtures, domestic cricket and more — straight from the Cricket Sansar newsroom.', 'cricketsansar' ); ?></p>
				</div>

				<form class="cs-nsearch" role="search" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
					<?php cs_icon( 'search-18', 'cs-nsearch__icon' ); ?>
					<label class="screen-reader-text" for="cs-nsearch-q"><?php esc_html_e( 'Search stories', 'cricketsansar' ); ?></label>
					<input id="cs-nsearch-q" type="search" name="q" value="<?php echo esc_attr( $cs_filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Search stories', 'cricketsansar' ); ?>">
					<?php if ( $cs_filters['category'] ) : ?>
						<input type="hidden" name="category" value="<?php echo esc_attr( $cs_filters['category'] ); ?>">
					<?php endif; ?>
					<button type="submit"><?php esc_html_e( 'Search', 'cricketsansar' ); ?></button>
				</form>
			</div>

			<?php if ( $cs_categories ) : ?>
				<ul class="cs-ntabs" data-cs-news-tabs aria-label="<?php esc_attr_e( 'Categories', 'cricketsansar' ); ?>">
					<li>
						<a class="cs-ntab<?php echo $cs_filters['category'] ? '' : ' is-active'; ?>" href="<?php echo esc_url( cs_news_url( array( 'category' => '', 'shown' => CS_NEWS_FIRST ) ) ); ?>"<?php echo $cs_filters['category'] ? '' : ' aria-current="page"'; ?>>
							<span class="cs-desktop-only"><?php esc_html_e( 'All stories', 'cricketsansar' ); ?></span>
							<span class="cs-mobile-only"><?php esc_html_e( 'All', 'cricketsansar' ); ?></span>
							<span class="cs-ntab__count"><?php echo esc_html( number_format_i18n( cs_news_total() ) ); ?></span>
						</a>
					</li>
					<?php foreach ( $cs_categories as $cs_cat ) : ?>
						<?php $cs_on = $cs_cat['slug'] === $cs_filters['category']; ?>
						<li>
							<a class="cs-ntab<?php echo $cs_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( cs_news_url( array( 'category' => $cs_cat['slug'], 'shown' => CS_NEWS_FIRST ) ) ); ?>"<?php echo $cs_on ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $cs_cat['name'] ); ?>
								<span class="cs-ntab__count"><?php echo esc_html( number_format_i18n( $cs_cat['count'] ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</section>

	<?php // Everything below the masthead: swapped in place by news.js when filters change. ?>
	<div class="cs-nresults" data-cs-news-results>
	<?php if ( is_wp_error( $cs_result ) || ! $cs_featured ) : ?>
		<section class="cs-nempty">
			<div class="cs-container">
				<div class="cs-nempty__box">
					<?php if ( is_wp_error( $cs_result ) ) : ?>
						<h2><?php esc_html_e( 'The newsroom is taking a moment', 'cricketsansar' ); ?></h2>
						<p><?php esc_html_e( 'We couldn’t load the latest stories right now. Read them on cricketsansar.com, or try again in a minute.', 'cricketsansar' ); ?></p>
					<?php elseif ( $cs_searching ) : ?>
						<h2>
							<?php
							/* translators: %s: search text. */
							echo esc_html( sprintf( __( 'No stories found for "%s"', 'cricketsansar' ), $cs_filters['q'] ) );
							?>
						</h2>
						<p><?php esc_html_e( 'Try a shorter word, a player’s name or a team.', 'cricketsansar' ); ?></p>
					<?php else : ?>
						<h2><?php esc_html_e( 'No stories here yet', 'cricketsansar' ); ?></h2>
						<p><?php esc_html_e( 'Check back soon, or browse all stories.', 'cricketsansar' ); ?></p>
					<?php endif; ?>
					<div class="cs-nempty__actions">
						<a class="cs-btn cs-news-btn cs-news-btn--dark" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'All Stories', 'cricketsansar' ); ?></a>
						<a class="cs-btn cs-news-btn cs-news-btn--ghost" href="<?php echo esc_url( $cs_site ); ?>"<?php echo $cs_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'Visit cricketsansar.com', 'cricketsansar' ); ?></a>
					</div>
				</div>
			</div>
		</section>
	<?php else : ?>

		<section class="cs-nfeat">
			<div class="cs-container cs-nfeat__inner">
				<a class="cs-nfeat__media" href="<?php echo esc_url( $cs_featured['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> tabindex="-1" aria-hidden="true">
					<?php cs_news_image( $cs_featured ); ?>
				</a>
				<div class="cs-nfeat__text">
					<div class="cs-nfeat__tags">
						<span class="cs-ntag cs-ntag--solid"><?php echo $cs_searching ? esc_html__( 'Top result', 'cricketsansar' ) : esc_html__( 'Featured', 'cricketsansar' ); ?></span>
						<?php cs_news_meta( $cs_featured ); ?>
					</div>
					<h2 class="cs-nfeat__title"><a href="<?php echo esc_url( $cs_featured['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $cs_featured['title'] ); ?></a></h2>
					<?php if ( $cs_featured['excerpt'] ) : ?>
						<p class="cs-nfeat__excerpt"><?php echo esc_html( $cs_featured['excerpt'] ); ?></p>
					<?php endif; ?>
					<?php if ( $cs_featured['author'] ) : ?>
						<div class="cs-nauthor">
							<span class="cs-nauthor__avatar" aria-hidden="true"><?php echo esc_html( cs_story_initials( $cs_featured['author'] ) ); ?></span>
							<span class="cs-nauthor__who">
								<strong><?php echo esc_html( $cs_featured['author'] ); ?></strong>
								<span><?php echo esc_html( $cs_featured['category'] ? $cs_featured['category'] : __( 'Newsroom', 'cricketsansar' ) ); ?></span>
							</span>
						</div>
					<?php endif; ?>
					<a class="cs-btn cs-news-btn cs-news-btn--dark" href="<?php echo esc_url( $cs_featured['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php esc_html_e( 'Read The Full Story', 'cricketsansar' ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				</div>
			</div>
		</section>

		<?php if ( $cs_cards ) : ?>
			<section class="cs-nlatest">
				<div class="cs-container">
					<div class="cs-nlatest__head">
						<div class="cs-nlatest__titles">
							<p class="cs-eyebrow cs-news-eyebrow"><?php echo $cs_searching ? esc_html__( 'Results', 'cricketsansar' ) : esc_html__( 'Latest', 'cricketsansar' ); ?></p>
							<h2 class="cs-news-title cs-news-title--section"><?php esc_html_e( 'Fresh off the', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'press', 'cricketsansar' ); ?></span></h2>
						</div>
						<form class="cs-nsort" method="get" action="<?php echo esc_url( get_permalink() ); ?>" data-cs-news-sort>
							<?php foreach ( array( 'category', 'q' ) as $cs_keep ) : ?>
								<?php if ( $cs_filters[ $cs_keep ] ) : ?>
									<input type="hidden" name="<?php echo esc_attr( $cs_keep ); ?>" value="<?php echo esc_attr( $cs_filters[ $cs_keep ] ); ?>">
								<?php endif; ?>
							<?php endforeach; ?>
							<label class="screen-reader-text" for="cs-nsort"><?php esc_html_e( 'Sort stories', 'cricketsansar' ); ?></label>
							<select id="cs-nsort" name="sort">
								<option value="newest"<?php selected( $cs_filters['sort'], 'newest' ); ?>><?php esc_html_e( 'Sort: Newest', 'cricketsansar' ); ?></option>
								<option value="oldest"<?php selected( $cs_filters['sort'], 'oldest' ); ?>><?php esc_html_e( 'Sort: Oldest', 'cricketsansar' ); ?></option>
							</select>
							<?php cs_icon( 'chevron-down-14', 'cs-nsort__chev' ); ?>
							<noscript><button type="submit"><?php esc_html_e( 'Sort', 'cricketsansar' ); ?></button></noscript>
						</form>
					</div>

					<ul class="cs-ngrid">
						<?php foreach ( $cs_cards as $cs_i => $cs_story ) : ?>
							<li>
								<a class="cs-ncard" href="<?php echo esc_url( $cs_story['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<span class="cs-ncard__media">
										<?php cs_news_image( $cs_story, 'image_url', $cs_i + 1 ); ?>
										<?php if ( $cs_story['category'] ) : ?>
											<span class="cs-ntag"><?php echo esc_html( $cs_story['category'] ); ?></span>
										<?php endif; ?>
									</span>
									<span class="cs-ncard__body">
										<?php if ( $cs_story['category'] ) : ?>
											<span class="cs-ncard__cat"><?php echo esc_html( $cs_story['category'] ); ?></span>
										<?php endif; ?>
										<?php cs_news_meta( $cs_story ); ?>
										<span class="cs-ncard__title"><?php echo esc_html( $cs_story['title'] ); ?></span>
										<?php if ( $cs_story['excerpt'] ) : ?>
											<span class="cs-ncard__excerpt"><?php echo esc_html( $cs_story['excerpt'] ); ?></span>
										<?php endif; ?>
										<span class="cs-nread"><?php esc_html_e( 'Read Story', 'cricketsansar' ); ?><?php cs_icon( 'arrow-right-18' ); ?></span>
									</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<section class="cs-nmore">
			<div class="cs-container cs-nmore__inner">
				<div class="cs-nmore__main" data-cs-news-more>
					<?php if ( $cs_list ) : ?>
						<h2 class="cs-nmore__title"><?php esc_html_e( 'More stories', 'cricketsansar' ); ?></h2>
						<ul class="cs-nlist" data-cs-news-list>
							<?php foreach ( $cs_list as $cs_i => $cs_story ) : ?>
								<li>
									<a class="cs-nrow" href="<?php echo esc_url( $cs_story['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<span class="cs-nrow__media"><?php cs_news_image( $cs_story, 'thumb_url', $cs_i ); ?></span>
										<span class="cs-nrow__text">
											<span class="cs-nrow__top">
												<?php if ( $cs_story['category'] ) : ?>
													<span class="cs-ntag"><?php echo esc_html( $cs_story['category'] ); ?></span>
												<?php endif; ?>
												<?php cs_news_meta( $cs_story ); ?>
											</span>
											<span class="cs-nrow__title"><?php echo esc_html( $cs_story['title'] ); ?></span>
										</span>
										<?php cs_icon( 'arrow-right-18', 'cs-nrow__arrow' ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<div class="cs-nload" data-cs-news-load>
						<?php if ( $cs_shown < $cs_total && $cs_filters['shown'] < 100 ) : ?>
							<a class="cs-btn cs-news-btn cs-news-btn--ghost" href="<?php echo esc_url( cs_news_url( array( 'shown' => min( 100, $cs_filters['shown'] + CS_NEWS_STEP ) ) ) ); ?>" data-cs-news-next>
								<?php esc_html_e( 'Load More Stories', 'cricketsansar' ); ?>
								<?php cs_icon( 'arrow-right-18' ); ?>
							</a>
						<?php elseif ( $cs_shown < $cs_total ) : ?>
							<a class="cs-btn cs-news-btn cs-news-btn--ghost" href="<?php echo esc_url( $cs_site ); ?>"<?php echo $cs_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php esc_html_e( 'More On cricketsansar.com', 'cricketsansar' ); ?>
								<?php cs_icon( 'arrow-right-18' ); ?>
							</a>
						<?php endif; ?>
						<p class="cs-nload__count">
							<?php
							/* translators: 1: stories shown, 2: total stories. */
							echo esc_html( sprintf( _n( 'Showing %1$s of %2$s story', 'Showing %1$s of %2$s stories', $cs_total, 'cricketsansar' ), number_format_i18n( $cs_shown ), number_format_i18n( $cs_total ) ) );
							?>
						</p>
					</div>
				</div>

				<aside class="cs-nside">
					<?php $cs_top = cs_news_category_latest( 'nepal-cricket', 5 ); ?>
					<?php if ( $cs_top ) : ?>
						<div class="cs-ntop">
							<h2 class="cs-ntop__title"><?php esc_html_e( 'Latest in Nepal cricket', 'cricketsansar' ); ?></h2>
							<ol class="cs-ntop__list">
								<?php foreach ( $cs_top as $cs_i => $cs_story ) : ?>
									<li>
										<a href="<?php echo esc_url( $cs_story['url'] ); ?>"<?php echo $cs_story_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
											<span class="cs-ntop__num"><?php echo esc_html( sprintf( '%02d', $cs_i + 1 ) ); ?></span>
											<span class="cs-ntop__name"><?php echo esc_html( $cs_story['title'] ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					<?php endif; ?>

					<div class="cs-nletter">
						<p class="cs-nletter__eyebrow"><?php esc_html_e( 'The Sansar Dispatch', 'cricketsansar' ); ?></p>
						<h2 class="cs-nletter__title"><?php esc_html_e( 'Cricket news and new drops, once a week.', 'cricketsansar' ); ?></h2>
						<?php
						$cs_form = cs_newsletter_form_id();
						if ( $cs_form ) {
							echo do_shortcode( '[contact-form-7 id="' . $cs_form . '" html_class="cs-nletter__form"]' );
						}
						?>
						<p class="cs-nletter__note"><?php esc_html_e( 'No spam. Unsubscribe any time.', 'cricketsansar' ); ?></p>
					</div>
				</aside>
			</div>
		</section>

	<?php endif; ?>
	</div>

	<?php
	get_template_part( 'template-parts/common/trust-strip' );
endwhile;

get_footer();
