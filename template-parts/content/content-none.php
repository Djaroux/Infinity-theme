<?php
/**
 * Template part for displaying a message when no content is found
 *
 * @package Infinity
 */
?>

<section class="content-none">
	<header class="content-none__header">
		<h1 class="content-none__title">
			<?php esc_html_e( 'Nothing Found', 'infinity' ); ?>
		</h1>
	</header>

	<div class="content-none__content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p class="content-none__message">
				<?php
				printf(
					/* translators: 1: Link to create a new post */
					wp_kses(
						__( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'infinity' ),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>

		<?php elseif ( is_search() ) : ?>
			<p class="content-none__message">
				<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'infinity' ); ?>
			</p>

			<div class="content-none__search">
				<?php get_search_form(); ?>
			</div>

		<?php else : ?>
			<p class="content-none__message">
				<?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'infinity' ); ?>
			</p>

			<div class="content-none__search">
				<?php get_search_form(); ?>
			</div>

		<?php endif; ?>
	</div>
</section>
