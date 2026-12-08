<?php
/**
 * Default page template.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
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
