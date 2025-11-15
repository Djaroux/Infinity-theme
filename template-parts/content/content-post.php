<?php
/**
 * Template part for displaying post content in loop
 *
 * @package Infinity
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="content-post__thumbnail">
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail(
					'large',
					array(
						'class' => 'content-post__thumbnail-image',
						'alt'   => the_title_attribute( array( 'echo' => false ) ),
					)
				);
				?>
			</a>
		</div>
	<?php endif; ?>

	<header class="content-post__header">
		<?php
		the_title(
			sprintf( '<h2 class="content-post__title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ),
			'</a></h2>'
		);
		?>

		<div class="content-post__meta">
			<time class="content-post__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>

			<span class="content-post__author">
				<?php
				printf(
					/* translators: %s: Author name */
					esc_html__( 'By %s', 'infinity' ),
					'<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
				);
				?>
			</span>

			<?php if ( has_category() ) : ?>
				<span class="content-post__categories">
					<?php
					printf(
						/* translators: %s: Categories list */
						esc_html__( 'In %s', 'infinity' ),
						get_the_category_list( ', ' )
					);
					?>
				</span>
			<?php endif; ?>
		</div>
	</header>

	<div class="content-post__excerpt">
		<?php the_excerpt(); ?>
	</div>

	<footer class="content-post__footer">
		<a href="<?php the_permalink(); ?>" class="content-post__read-more">
			<?php esc_html_e( 'Read More', 'infinity' ); ?>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</footer>
</article>
