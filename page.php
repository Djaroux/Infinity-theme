<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 *
 * @package Infinity
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	while ( have_posts() ) :
		the_post();

		the_content();

	endwhile; // End of the loop.
	?>

</main>

<?php
get_footer();
