<?php
/**
 * Single story (blog post): the shared story layout (template-parts/story/layout.php)
 * with this post's data. Stories from the news site use news-story.php.
 * Other post types use the simple layout below.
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
	$cs_content  = cs_story_content();
	$cs_hero     = '';
	$cs_caption  = '';
	if ( has_post_thumbnail() ) {
		$cs_hero    = get_the_post_thumbnail(
			null,
			'full',
			array(
				'class'         => 'cs-story__hero-img',
				'fetchpriority' => 'high',
				'sizes'         => '(max-width: 1024px) 100vw, 900px',
			)
		);
		$cs_caption = (string) wp_get_attachment_caption( get_post_thumbnail_id() );
	}

	$cs_related = array();
	foreach ( cs_story_related( $cs_id ) as $cs_post ) {
		$cs_post_cat  = cs_story_category( $cs_post );
		$cs_related[] = array(
			'url'      => get_permalink( $cs_post ),
			'title'    => get_the_title( $cs_post ),
			// Same stand-in photo as the home page newsroom when there's none.
			'image'    => has_post_thumbnail( $cs_post )
				? get_the_post_thumbnail( $cs_post, 'large', array( 'alt' => '' ) )
				: sprintf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( cs_img( 'story-1.jpg' ) ) ),
			'category' => $cs_post_cat ? $cs_post_cat->name : '',
			'date'     => get_post_timestamp( $cs_post ),
			'minutes'  => cs_story_minutes( $cs_post ),
		);
	}

	$cs_tags = array();
	foreach ( (array) get_the_tags() as $cs_tag ) {
		if ( $cs_tag instanceof WP_Term ) {
			$cs_tags[] = array(
				'name' => $cs_tag->name,
				'url'  => get_tag_link( $cs_tag ),
			);
		}
	}

	get_template_part(
		'template-parts/story/layout',
		null,
		array(
			'title'         => wp_strip_all_tags( get_the_title() ),
			'subtitle'      => has_excerpt() ? get_the_excerpt() : '',
			'url'           => get_permalink(),
			'classes'       => implode( ' ', get_post_class() ),
			'category'      => $cs_category ? array(
				'name' => $cs_category->name,
				'url'  => get_category_link( $cs_category ),
			) : null,
			'author'        => get_the_author(),
			'bio'           => (string) get_the_author_meta( 'description' ),
			'date'          => get_post_timestamp(),
			'minutes'       => cs_story_minutes(),
			'hero'          => $cs_hero,
			'caption'       => $cs_caption,
			'content'       => $cs_content['html'],
			'toc'           => $cs_content['toc'],
			'after_content' => wp_link_pages(
				array(
					'before' => '<nav class="cs-article__pages">',
					'after'  => '</nav>',
					'echo'   => 0,
				)
			),
			'tags'          => $cs_tags,
			'shop'          => cs_story_shop( $cs_id ),
			'related'       => $cs_related,
			'stories_url'   => cs_stories_url(),
		)
	);
endwhile;

get_footer();
