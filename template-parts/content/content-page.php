<?php
/**
 * Template part for displaying page content
 *
 * @package Infinity
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-page' ); ?>>
	<header class="content-page__header">
		<?php the_title( '<h1 class="content-page__title">', '</h1>' ); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="content-page__thumbnail">
			<?php
			the_post_thumbnail(
				'full',
				array(
					'class' => 'content-page__thumbnail-image',
					'alt'   => the_title_attribute( array( 'echo' => false ) ),
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="content-page__content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="content-page__pagination">' . esc_html__( 'Pages:', 'infinity' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="content-page__footer">
			<?php
			edit_post_link(
				sprintf(
					/* translators: %s: Post title */
					esc_html__( 'Edit %s', 'infinity' ),
					'<span class="screen-reader-text">' . get_the_title() . '</span>'
				),
				'<span class="content-page__edit-link">',
				'</span>'
			);
			?>
		</footer>
	<?php endif; ?>
</article>
