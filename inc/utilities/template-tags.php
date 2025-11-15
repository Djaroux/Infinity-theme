<?php
/**
 * Custom Template Tags
 *
 * Custom template tags for displaying post meta and other theme elements.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display post publication date
 *
 * Prints HTML with meta information for the current post date/time.
 *
 * @since 1.0.0
 *
 * @return void
 */
function infinity_posted_on() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

	// Check if post was modified.
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
	}

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_attr( get_the_modified_date( DATE_W3C ) ),
		esc_html( get_the_modified_date() )
	);

	$posted_on = sprintf(
		/* translators: %s: post date */
		esc_html_x( 'Posted on %s', 'post date', 'infinity' ),
		'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
	);

	echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Display post author
 *
 * Prints HTML with meta information for the current post author.
 *
 * @since 1.0.0
 *
 * @return void
 */
function infinity_posted_by() {
	$author_id   = get_the_author_meta( 'ID' );
	$author_name = get_the_author();
	$author_url  = get_author_posts_url( $author_id );

	$byline = sprintf(
		/* translators: %s: post author */
		esc_html_x( 'by %s', 'post author', 'infinity' ),
		'<span class="author vcard"><a class="url fn n" href="' . esc_url( $author_url ) . '">' . esc_html( $author_name ) . '</a></span>'
	);

	echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Display entry footer
 *
 * Prints HTML with meta information for categories, tags and comments.
 *
 * @since 1.0.0
 *
 * @return void
 */
function infinity_entry_footer() {
	// Hide category and tag text for pages.
	if ( 'post' === get_post_type() ) {
		// Get categories.
		$categories_list = get_the_category_list( esc_html__( ', ', 'infinity' ) );
		if ( $categories_list ) {
			printf(
				'<span class="cat-links">' .
				/* translators: %s: list of categories */
				esc_html__( 'Posted in %s', 'infinity' ) .
				'</span>',
				$categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}

		// Get tags.
		$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'infinity' ) );
		if ( $tags_list ) {
			printf(
				'<span class="tags-links">' .
				/* translators: %s: list of tags */
				esc_html__( 'Tagged %s', 'infinity' ) .
				'</span>',
				$tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}
	}

	// Display edit link.
	edit_post_link(
		sprintf(
			wp_kses(
				/* translators: %s: post title */
				__( 'Edit <span class="screen-reader-text">%s</span>', 'infinity' ),
				array(
					'span' => array(
						'class' => array(),
					),
				)
			),
			get_the_title()
		),
		'<span class="edit-link">',
		'</span>'
	);
}

/**
 * Display post thumbnail
 *
 * Prints the post thumbnail/featured image with proper markup.
 *
 * @since 1.0.0
 *
 * @param string|array $size Image size. Default 'post-thumbnail'.
 * @return void
 */
function infinity_post_thumbnail( $size = 'post-thumbnail' ) {
	if ( ! has_post_thumbnail() ) {
		return;
	}

	if ( is_singular() ) {
		?>
		<div class="post-thumbnail">
			<?php
			the_post_thumbnail(
				$size,
				array(
					'loading' => 'eager',
					'class'   => 'infinity-featured-image',
				)
			);
			?>
		</div>
		<?php
	} else {
		?>
		<div class="post-thumbnail">
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail(
					$size,
					array(
						'loading' => 'lazy',
						'class'   => 'infinity-featured-image',
						'alt'     => the_title_attribute( array( 'echo' => false ) ),
					)
				);
				?>
			</a>
		</div>
		<?php
	}
}

/**
 * Display custom pagination
 *
 * Prints custom pagination with WordPress the_posts_pagination function.
 *
 * @since 1.0.0
 *
 * @param array $args Optional. Array of arguments for pagination.
 * @return void
 */
function infinity_pagination( $args = array() ) {
	global $wp_query;

	// Don't print empty markup if there's only one page.
	if ( $wp_query->max_num_pages < 2 ) {
		return;
	}

	$defaults = array(
		'mid_size'           => 2,
		'prev_text'          => __( 'Previous', 'infinity' ),
		'next_text'          => __( 'Next', 'infinity' ),
		'screen_reader_text' => __( 'Posts navigation', 'infinity' ),
		'type'               => 'list',
		'class'              => 'infinity-pagination',
	);

	$args = wp_parse_args( $args, $defaults );

	// Add custom class to pagination.
	$args['before_page_number'] = '<span class="meta-nav screen-reader-text">' . __( 'Page', 'infinity' ) . ' </span>';

	the_posts_pagination( $args );
}
