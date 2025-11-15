<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Infinity
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'infinity' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'infinity' ); ?></p>

			<?php get_search_form(); ?>

			<?php
			the_widget(
				'WP_Widget_Recent_Posts',
				array(
					'title'  => esc_html__( 'Recent Posts', 'infinity' ),
					'number' => 5,
				)
			);
			?>

			<div class="widget widget_categories">
				<h2 class="widget-title"><?php esc_html_e( 'Most Used Categories', 'infinity' ); ?></h2>
				<ul>
					<?php
					wp_list_categories(
						array(
							'orderby'    => 'count',
							'order'      => 'DESC',
							'show_count' => 1,
							'title_li'   => '',
							'number'     => 10,
						)
					);
					?>
				</ul>
			</div>

			<?php
			the_widget(
				'WP_Widget_Archives',
				array(
					'title' => esc_html__( 'Archives', 'infinity' ),
					'count' => 0,
				)
			);

			the_widget(
				'WP_Widget_Tag_Cloud',
				array(
					'title' => esc_html__( 'Tags', 'infinity' ),
				)
			);
			?>

		</div>
	</section>

</main>

<?php
get_footer();
