<?php
/**
 * Single story (blog post): reading progress, header, hero image, the story
 * with a share rail and a sidebar ("Shop the story", "In this story"), and
 * "More from the newsroom". Other post types use the simple layout below.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! cs_is_story() ) :
	?>
	<div class="cs-container cs-entry">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1 class="cs-entry__title"><?php the_title(); ?></h1>
				<div class="cs-entry__content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
	get_footer();
	return;
endif;

while ( have_posts() ) :
	the_post();

	$cs_id       = get_the_ID();
	$cs_category = cs_story_category();
	$cs_author   = get_the_author();
	$cs_initials = cs_story_initials( $cs_author );
	$cs_minutes  = cs_story_minutes();
	$cs_content  = cs_story_content();
	$cs_toc      = $cs_content['toc'];
	$cs_shop     = cs_story_shop( $cs_id );
	$cs_tags     = get_the_tags();
	$cs_subtitle = has_excerpt() ? get_the_excerpt() : '';
	/* translators: %d: minutes. */
	$cs_read = sprintf( _n( '%d minute', '%d minutes', $cs_minutes, 'cricketsansar' ), $cs_minutes );
	/* translators: %d: minutes. */
	$cs_read_short = sprintf( __( '%d min read', 'cricketsansar' ), $cs_minutes );
	?>
	<div class="cs-progress" aria-hidden="true"><span data-cs-progress></span></div>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'cs-story' ); ?>>
		<?php // Two columns from the top: header, image and text on the left, "In this story" and "Shop the story" on the right. ?>
		<div class="cs-container cs-story__body">
			<div class="cs-story__main">
				<header class="cs-story__head">
					<nav class="cs-story__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
						<span aria-hidden="true">/</span>
						<?php if ( cs_stories_url() ) : ?>
							<a href="<?php echo esc_url( cs_stories_url() ); ?>"><?php esc_html_e( 'Stories', 'cricketsansar' ); ?></a>
						<?php else : ?>
							<span><?php esc_html_e( 'Stories', 'cricketsansar' ); ?></span>
						<?php endif; ?>
						<?php if ( $cs_category ) : ?>
							<span aria-hidden="true">/</span>
							<a href="<?php echo esc_url( get_category_link( $cs_category ) ); ?>" aria-current="page"><?php echo esc_html( $cs_category->name ); ?></a>
						<?php endif; ?>
					</nav>

					<?php if ( $cs_category ) : ?>
						<a class="cs-story__tag" href="<?php echo esc_url( get_category_link( $cs_category ) ); ?>"><?php echo esc_html( $cs_category->name ); ?></a>
					<?php endif; ?>

					<h1 class="cs-story__title"><?php the_title(); ?></h1>

					<?php if ( $cs_subtitle ) : ?>
						<p class="cs-story__sub"><?php echo esc_html( $cs_subtitle ); ?></p>
					<?php endif; ?>

					<div class="cs-story__byline">
						<div class="cs-story__author">
							<span class="cs-story__avatar" aria-hidden="true"><?php echo esc_html( $cs_initials ); ?></span>
							<span class="cs-story__who">
								<strong><?php echo esc_html( $cs_author ); ?></strong>
								<span class="cs-story__role"><?php esc_html_e( 'Newsroom', 'cricketsansar' ); ?></span>
								<span class="cs-story__meta-short"><?php echo esc_html( get_the_date( 'j M Y' ) . ' · ' . $cs_read_short ); ?></span>
							</span>
						</div>
						<span class="cs-story__rule" aria-hidden="true"></span>
						<div class="cs-story__fact">
							<span><?php esc_html_e( 'Published', 'cricketsansar' ); ?></span>
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
						</div>
						<span class="cs-story__rule" aria-hidden="true"></span>
						<div class="cs-story__fact">
							<span><?php esc_html_e( 'Reading time', 'cricketsansar' ); ?></span>
							<strong><?php echo esc_html( $cs_read ); ?></strong>
						</div>
						<div class="cs-story__byshare" aria-label="<?php esc_attr_e( 'Share', 'cricketsansar' ); ?>">
							<?php cs_story_share_buttons(); ?>
						</div>
						<button class="cs-story__share" type="button" data-cs-share data-title="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Share this story', 'cricketsansar' ); ?>">
							<?php cs_icon( 'share-16' ); ?>
						</button>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="cs-story__hero">
						<?php
						the_post_thumbnail(
							'full',
							array(
								'class'         => 'cs-story__hero-img',
								'fetchpriority' => 'high',
								'sizes'         => '(max-width: 1024px) 100vw, 900px',
							)
						);
						$cs_caption = wp_get_attachment_caption( get_post_thumbnail_id() );
						if ( $cs_caption ) :
							?>
							<figcaption><?php echo esc_html( $cs_caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<div class="cs-article" data-cs-article>
					<?php echo $cs_content['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered post content. ?>
					<?php
					wp_link_pages(
						array(
							'before' => '<nav class="cs-article__pages">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( $cs_tags ) : ?>
					<div class="cs-story__tags">
						<span><?php esc_html_e( 'Tagged', 'cricketsansar' ); ?></span>
						<?php foreach ( $cs_tags as $cs_tag ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $cs_tag ) ); ?>"><?php echo esc_html( $cs_tag->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="cs-story__share-row">
					<p class="cs-share__label"><?php esc_html_e( 'Share', 'cricketsansar' ); ?></p>
					<?php cs_story_share_buttons(); ?>
				</div>

				<div class="cs-story__authorbox">
					<span class="cs-story__avatar cs-story__avatar--lg" aria-hidden="true"><?php echo esc_html( $cs_initials ); ?></span>
					<div>
						<p class="cs-story__authorname">
							<?php
							/* translators: %s: author name. */
							echo esc_html( sprintf( __( 'Written by %s', 'cricketsansar' ), $cs_author ) );
							?>
						</p>
						<p class="cs-story__authorbio">
							<?php
							$cs_bio = get_the_author_meta( 'description' );
							echo esc_html( $cs_bio ? $cs_bio : __( 'The Cricket Sansar newsroom covers Nepal cricket, domestic leagues and the gear players trust — from the stands and the nets.', 'cricketsansar' ) );
							?>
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

				<?php if ( count( $cs_toc ) > 1 ) : ?>
					<nav class="cs-toc" aria-labelledby="cs-toc-title" data-cs-toc>
						<p class="cs-toc__title" id="cs-toc-title"><?php esc_html_e( 'In this story', 'cricketsansar' ); ?></p>
						<ol>
							<?php foreach ( $cs_toc as $cs_i => $cs_item ) : ?>
								<li><a href="#<?php echo esc_attr( $cs_item['id'] ); ?>"<?php echo 0 === $cs_i ? ' class="is-active"' : ''; ?>><?php echo esc_html( $cs_item['title'] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
			</aside>
		</div>
	</article>

	<?php
	$cs_related = cs_story_related( $cs_id );
	if ( $cs_related ) :
		?>
		<section class="cs-related">
			<div class="cs-container">
				<div class="cs-related__head">
					<div class="cs-related__titles">
						<p class="cs-eyebrow cs-related__eyebrow"><?php esc_html_e( 'Keep reading', 'cricketsansar' ); ?></p>
						<h2 class="cs-related__title"><?php esc_html_e( 'More from the', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'newsroom', 'cricketsansar' ); ?></span></h2>
					</div>
					<?php if ( cs_stories_url() ) : ?>
						<a class="cs-btn cs-story-btn cs-related__all" href="<?php echo esc_url( cs_stories_url() ); ?>">
							<?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?>
							<?php cs_icon( 'arrow-right-18' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<ul class="cs-related__list">
					<?php foreach ( $cs_related as $cs_post ) : ?>
						<?php $cs_post_cat = cs_story_category( $cs_post ); ?>
						<li>
							<a class="cs-rcard" href="<?php echo esc_url( get_permalink( $cs_post ) ); ?>">
								<span class="cs-rcard__media">
									<?php
									if ( has_post_thumbnail( $cs_post ) ) {
										echo get_the_post_thumbnail( $cs_post, 'large', array( 'alt' => '' ) );
									} else {
										// Same stand-in photo as the home page newsroom.
										printf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( cs_img( 'story-1.jpg' ) ) );
									}
									?>
									<?php if ( $cs_post_cat ) : ?>
										<span class="cs-rcard__tag"><?php echo esc_html( $cs_post_cat->name ); ?></span>
									<?php endif; ?>
								</span>
								<span class="cs-rcard__body">
									<?php // No whitespace inside: the meta keeps its double spaces (white-space: pre). ?>
									<span class="cs-rcard__meta"><?php
										/* translators: 1: date, 2: minutes. */
										echo esc_html( sprintf( __( '%1$s  ·  %2$d min read', 'cricketsansar' ), get_the_date( 'j M Y', $cs_post ), cs_story_minutes( $cs_post ) ) );
									?></span>
									<span class="cs-rcard__title"><?php echo esc_html( get_the_title( $cs_post ) ); ?></span>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php if ( cs_stories_url() ) : ?>
					<a class="cs-btn cs-story-btn cs-related__all cs-related__all--mobile" href="<?php echo esc_url( cs_stories_url() ); ?>">
						<?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
