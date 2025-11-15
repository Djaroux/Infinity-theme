<?php
/**
 * The template for displaying archive pages
 *
 * @package Infinity
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php if ( have_posts() ) : ?>

		<header class="page-header">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>

		<?php
		// Start the Loop.
		while ( have_posts() ) :
			the_post();

			/*
			 * Include the Post-Type-specific template for the content.
			 * If you want to override this in a child theme, then include a file
			 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
			 */
			get_template_part( 'template-parts/content/content', get_post_type() );

		endwhile;

		// Pagination.
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => __( 'Previous', 'infinity' ),
				'next_text' => __( 'Next', 'infinity' ),
			)
		);

	else :

		// If no content, include the "No posts found" template.
		get_template_part( 'template-parts/content/content', 'none' );

	endif;
	?>

</main>

<?php
get_footer();
