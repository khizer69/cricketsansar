<?php
/**
 * Single story layout: reading progress, header, hero image, the story with
 * "In this story" and "Shop the story" beside it, and "More from the
 * newsroom". Used by single.php (this site's posts) and news-story.php
 * (stories from the Cricket Sansar news site).
 *
 * $args:
 * - title, subtitle (string), url (string, for sharing), classes (string)
 * - category (array{name, url}|null)
 * - author, bio (string), date (timestamp), minutes (int)
 * - hero (img HTML or ''), caption (string)
 * - content (HTML), toc (array of {id, title}), after_content (HTML)
 * - tags (array of {name, url})
 * - shop (from cs_story_shop())
 * - related (array of {url, title, image (HTML), category, date, minutes})
 * - stories_url (string, "Stories" link; '' for none)
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_s        = $args;
$cs_initials = cs_story_initials( $cs_s['author'] );
$cs_date     = $cs_s['date'] ? wp_date( 'j M Y', $cs_s['date'] ) : '';
/* translators: %d: minutes. */
$cs_read = sprintf( _n( '%d minute', '%d minutes', $cs_s['minutes'], 'cricketsansar' ), $cs_s['minutes'] );
/* translators: %d: minutes. */
$cs_read_short = sprintf( __( '%d min read', 'cricketsansar' ), $cs_s['minutes'] );
$cs_shop       = $cs_s['shop'];
?>
<div class="cs-progress" aria-hidden="true"><span data-cs-progress></span></div>

<article class="<?php echo esc_attr( trim( 'cs-story ' . $cs_s['classes'] ) ); ?>">
	<?php // Two columns from the top: header, image and text on the left, "In this story" and "Shop the story" on the right. ?>
	<div class="cs-container cs-story__body">
		<div class="cs-story__main">
			<header class="cs-story__head">
				<nav class="cs-story__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
					<span aria-hidden="true">/</span>
					<?php if ( $cs_s['stories_url'] ) : ?>
						<a href="<?php echo esc_url( $cs_s['stories_url'] ); ?>"><?php esc_html_e( 'Stories', 'cricketsansar' ); ?></a>
					<?php else : ?>
						<span><?php esc_html_e( 'Stories', 'cricketsansar' ); ?></span>
					<?php endif; ?>
					<?php if ( $cs_s['category'] ) : ?>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( $cs_s['category']['url'] ); ?>" aria-current="page"><?php echo esc_html( $cs_s['category']['name'] ); ?></a>
					<?php endif; ?>
				</nav>

				<?php if ( $cs_s['category'] ) : ?>
					<a class="cs-story__tag" href="<?php echo esc_url( $cs_s['category']['url'] ); ?>"><?php echo esc_html( $cs_s['category']['name'] ); ?></a>
				<?php endif; ?>

				<h1 class="cs-story__title"><?php echo esc_html( $cs_s['title'] ); ?></h1>

				<?php if ( $cs_s['subtitle'] ) : ?>
					<p class="cs-story__sub"><?php echo esc_html( $cs_s['subtitle'] ); ?></p>
				<?php endif; ?>

				<div class="cs-story__byline">
					<div class="cs-story__author">
						<span class="cs-story__avatar" aria-hidden="true"><?php echo esc_html( $cs_initials ); ?></span>
						<span class="cs-story__who">
							<strong><?php echo esc_html( $cs_s['author'] ); ?></strong>
							<span class="cs-story__role"><?php esc_html_e( 'Newsroom', 'cricketsansar' ); ?></span>
							<span class="cs-story__meta-short"><?php echo esc_html( trim( $cs_date . ' · ' . $cs_read_short, ' ·' ) ); ?></span>
						</span>
					</div>
					<?php if ( $cs_date ) : ?>
						<span class="cs-story__rule" aria-hidden="true"></span>
						<div class="cs-story__fact">
							<span><?php esc_html_e( 'Published', 'cricketsansar' ); ?></span>
							<time datetime="<?php echo esc_attr( wp_date( 'c', $cs_s['date'] ) ); ?>"><?php echo esc_html( $cs_date ); ?></time>
						</div>
					<?php endif; ?>
					<span class="cs-story__rule" aria-hidden="true"></span>
					<div class="cs-story__fact">
						<span><?php esc_html_e( 'Reading time', 'cricketsansar' ); ?></span>
						<strong><?php echo esc_html( $cs_read ); ?></strong>
					</div>
					<div class="cs-story__byshare" aria-label="<?php esc_attr_e( 'Share', 'cricketsansar' ); ?>">
						<?php cs_story_share_buttons( $cs_s['url'], $cs_s['title'] ); ?>
					</div>
					<button class="cs-story__share" type="button" data-cs-share data-title="<?php echo esc_attr( $cs_s['title'] ); ?>" data-url="<?php echo esc_url( $cs_s['url'] ); ?>" aria-label="<?php esc_attr_e( 'Share this story', 'cricketsansar' ); ?>">
						<?php cs_icon( 'share-16' ); ?>
					</button>
				</div>
			</header>

			<?php if ( $cs_s['hero'] ) : ?>
				<figure class="cs-story__hero">
					<?php echo $cs_s['hero']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image HTML built with escaping by the caller. ?>
					<?php if ( $cs_s['caption'] ) : ?>
						<figcaption><?php echo esc_html( $cs_s['caption'] ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="cs-article" data-cs-article>
				<?php echo $cs_s['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered post content. ?>
				<?php echo $cs_s['after_content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Page links from wp_link_pages(). ?>
			</div>

			<?php if ( $cs_s['tags'] ) : ?>
				<div class="cs-story__tags">
					<span><?php esc_html_e( 'Tagged', 'cricketsansar' ); ?></span>
					<?php foreach ( $cs_s['tags'] as $cs_tag ) : ?>
						<a href="<?php echo esc_url( $cs_tag['url'] ); ?>"><?php echo esc_html( $cs_tag['name'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="cs-story__share-row">
				<p class="cs-share__label"><?php esc_html_e( 'Share', 'cricketsansar' ); ?></p>
				<?php cs_story_share_buttons( $cs_s['url'], $cs_s['title'] ); ?>
			</div>

			<div class="cs-story__authorbox">
				<span class="cs-story__avatar cs-story__avatar--lg" aria-hidden="true"><?php echo esc_html( $cs_initials ); ?></span>
				<div>
					<p class="cs-story__authorname">
						<?php
						/* translators: %s: author name. */
						echo esc_html( sprintf( __( 'Written by %s', 'cricketsansar' ), $cs_s['author'] ) );
						?>
					</p>
					<p class="cs-story__authorbio">
						<?php echo esc_html( $cs_s['bio'] ? $cs_s['bio'] : __( 'The Cricket Sansar newsroom covers Nepal cricket, domestic leagues and the gear players trust — from the stands and the nets.', 'cricketsansar' ) ); ?>
					</p>
				</div>
			</div>
		</div>

		<aside class="cs-story__side">
			<?php if ( $cs_shop['products'] ) : ?>
				<section class="cs-shopstory" aria-labelledby="cs-shopstory-title">
					<p class="cs-shopstory__eyebrow"><?php esc_html_e( 'Shop the story', 'cricketsansar' ); ?></p>
					<h2 class="cs-shopstory__title" id="cs-shopstory-title"><?php echo esc_html( $cs_shop['heading'] ); ?></h2>
					<ul class="cs-shopstory__list">
						<?php foreach ( $cs_shop['products'] as $cs_product ) : ?>
							<?php
							$cs_cats   = wc_get_product_terms( $cs_product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
							$cs_simple = $cs_product->is_type( 'simple' ) && $cs_product->is_purchasable() && $cs_product->is_in_stock();
							?>
							<li class="cs-shopstory__item">
								<a class="cs-shopstory__img" href="<?php echo esc_url( $cs_product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
									<?php echo wp_kses_post( $cs_product->get_image( 'woocommerce_thumbnail' ) ); ?>
								</a>
								<span class="cs-shopstory__text">
									<?php if ( $cs_cats ) : ?>
										<span class="cs-shopstory__cat"><?php echo esc_html( $cs_cats[0] ); ?></span>
									<?php endif; ?>
									<a class="cs-shopstory__name" href="<?php echo esc_url( $cs_product->get_permalink() ); ?>"><?php echo esc_html( $cs_product->get_name() ); ?></a>
									<span class="cs-shopstory__price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $cs_product ) ) ); ?></span>
								</span>
								<?php if ( $cs_simple ) : ?>
									<button class="cs-shopstory__add" type="button" data-cs-cart-add="<?php echo esc_attr( $cs_product->get_id() ); ?>">
										<?php cs_icon( 'plus-14-bold' ); ?>
										<span class="screen-reader-text">
											<?php
											/* translators: %s: product name. */
											echo esc_html( sprintf( __( 'Add %s to cart', 'cricketsansar' ), $cs_product->get_name() ) );
											?>
										</span>
									</button>
								<?php else : ?>
									<a class="cs-shopstory__add" href="<?php echo esc_url( $cs_product->get_permalink() ); ?>">
										<?php cs_icon( 'arrow-right-16' ); ?>
										<span class="screen-reader-text">
											<?php
											/* translators: %s: product name. */
											echo esc_html( sprintf( __( 'Choose options for %s', 'cricketsansar' ), $cs_product->get_name() ) );
											?>
										</span>
									</a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<a class="cs-btn cs-story-btn cs-shopstory__btn" href="<?php echo esc_url( $cs_shop['url'] ); ?>">
						<?php echo esc_html( $cs_shop['label'] ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				</section>
			<?php endif; ?>

			<?php if ( count( $cs_s['toc'] ) > 1 ) : ?>
				<nav class="cs-toc" aria-labelledby="cs-toc-title" data-cs-toc>
					<p class="cs-toc__title" id="cs-toc-title"><?php esc_html_e( 'In this story', 'cricketsansar' ); ?></p>
					<ol>
						<?php foreach ( $cs_s['toc'] as $cs_i => $cs_item ) : ?>
							<li><a href="#<?php echo esc_attr( $cs_item['id'] ); ?>"<?php echo 0 === $cs_i ? ' class="is-active"' : ''; ?>><?php echo esc_html( $cs_item['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>
		</aside>
	</div>
</article>

<?php if ( $cs_s['related'] ) : ?>
	<section class="cs-related">
		<div class="cs-container">
			<div class="cs-related__head">
				<div class="cs-related__titles">
					<p class="cs-eyebrow cs-related__eyebrow"><?php esc_html_e( 'Keep reading', 'cricketsansar' ); ?></p>
					<h2 class="cs-related__title"><?php esc_html_e( 'More from the', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'newsroom', 'cricketsansar' ); ?></span></h2>
				</div>
				<?php if ( $cs_s['stories_url'] ) : ?>
					<a class="cs-btn cs-story-btn cs-related__all" href="<?php echo esc_url( $cs_s['stories_url'] ); ?>">
						<?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<ul class="cs-related__list">
				<?php foreach ( $cs_s['related'] as $cs_card ) : ?>
					<li>
						<a class="cs-rcard" href="<?php echo esc_url( $cs_card['url'] ); ?>">
							<span class="cs-rcard__media">
								<?php echo $cs_card['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image HTML built with escaping by the caller. ?>
								<?php if ( $cs_card['category'] ) : ?>
									<span class="cs-rcard__tag"><?php echo esc_html( $cs_card['category'] ); ?></span>
								<?php endif; ?>
							</span>
							<span class="cs-rcard__body">
								<?php // No whitespace inside: the meta keeps its double spaces (white-space: pre). ?>
								<span class="cs-rcard__meta"><?php
									/* translators: 1: date, 2: minutes. */
									echo esc_html( sprintf( __( '%1$s  ·  %2$d min read', 'cricketsansar' ), $cs_card['date'] ? wp_date( 'j M Y', $cs_card['date'] ) : '', max( 1, (int) $cs_card['minutes'] ) ) );
								?></span>
								<span class="cs-rcard__title"><?php echo esc_html( $cs_card['title'] ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( $cs_s['stories_url'] ) : ?>
				<a class="cs-btn cs-story-btn cs-related__all cs-related__all--mobile" href="<?php echo esc_url( $cs_s['stories_url'] ); ?>">
					<?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
