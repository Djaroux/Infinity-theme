<?php
/**
 * Helper Functions
 *
 * General utility helper functions for the Infinity theme.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get SVG icon
 *
 * Returns an SVG icon from the theme's icons directory.
 *
 * @since 1.0.0
 *
 * @param string $icon Icon name (without .svg extension).
 * @param string $size Icon size class (e.g., 'small', 'medium', 'large'). Default 'medium'.
 * @return string SVG markup or empty string if icon not found.
 */
function infinity_get_svg( $icon, $size = 'medium' ) {
	if ( empty( $icon ) ) {
		return '';
	}

	$icon_path = get_template_directory() . '/assets/icons/' . sanitize_file_name( $icon ) . '.svg';

	if ( ! file_exists( $icon_path ) ) {
		return '';
	}

	$svg_content = file_get_contents( $icon_path );

	if ( false === $svg_content ) {
		return '';
	}

	// Sanitize SVG content.
	$allowed_tags = array(
		'svg'      => array(
			'class'           => true,
			'aria-hidden'     => true,
			'aria-labelledby' => true,
			'role'            => true,
			'xmlns'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
		),
		'g'        => array( 'fill' => true ),
		'title'    => array( 'title' => true ),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'rect'     => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'fill'   => true,
			'stroke' => true,
		),
		'polygon'  => array(
			'points' => true,
			'fill'   => true,
			'stroke' => true,
		),
		'polyline' => array(
			'points' => true,
			'fill'   => true,
			'stroke' => true,
		),
		'line'     => array(
			'x1'     => true,
			'y1'     => true,
			'x2'     => true,
			'y2'     => true,
			'stroke' => true,
		),
	);

	// Add size class to SVG.
	$size_class = 'icon icon--' . sanitize_html_class( $size );
	$svg_content = str_replace( '<svg', '<svg class="' . esc_attr( $size_class ) . '"', $svg_content );

	return wp_kses( $svg_content, $allowed_tags );
}

/**
 * Get attachment image by ID
 *
 * Returns an image element with lazy loading and responsive attributes.
 *
 * @since 1.0.0
 *
 * @param int          $id   Attachment ID.
 * @param string|array $size Image size. Default 'full'.
 * @return string Image HTML markup or empty string if image not found.
 */
function infinity_get_attachment_image_by_id( $id, $size = 'full' ) {
	if ( empty( $id ) || ! is_numeric( $id ) ) {
		return '';
	}

	$id = absint( $id );

	if ( ! wp_attachment_is_image( $id ) ) {
		return '';
	}

	$attr = array(
		'loading' => 'lazy',
		'class'   => 'infinity-image',
	);

	$image = wp_get_attachment_image( $id, $size, false, $attr );

	return $image;
}

/**
 * Get custom excerpt
 *
 * Returns a custom excerpt with specified length and more text.
 *
 * @since 1.0.0
 *
 * @param int    $length Excerpt length in words. Default 55.
 * @param string $more   'Read more' text. Default '...'.
 * @return string Custom excerpt.
 */
function infinity_get_excerpt( $length = 55, $more = '...' ) {
	$excerpt = get_the_excerpt();

	if ( empty( $excerpt ) ) {
		return '';
	}

	$length = absint( $length );
	$more   = sanitize_text_field( $more );

	$excerpt_words = explode( ' ', $excerpt );

	if ( count( $excerpt_words ) > $length ) {
		$excerpt_words = array_slice( $excerpt_words, 0, $length );
		$excerpt       = implode( ' ', $excerpt_words ) . $more;
	}

	return wp_kses_post( $excerpt );
}

/**
 * Get estimated reading time
 *
 * Calculates and returns the estimated reading time for a post.
 *
 * @since 1.0.0
 *
 * @param WP_Post|int|null $post    Post object or ID. Default current post.
 * @param int              $wpm     Words per minute. Default 200.
 * @return string Estimated reading time with localized text.
 */
function infinity_estimated_reading_time( $post = null, $wpm = 200 ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return '';
	}

	$wpm = absint( $wpm );
	if ( $wpm < 1 ) {
		$wpm = 200;
	}

	$content    = get_post_field( 'post_content', $post );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = ceil( $word_count / $wpm );

	if ( $minutes < 1 ) {
		$minutes = 1;
	}

	/* translators: %d: Number of minutes */
	return sprintf( _n( '%d min read', '%d mins read', $minutes, 'infinity' ), $minutes );
}

/**
 * Check if current page is a blog page
 *
 * Determines if the current page is a blog-related page.
 *
 * @since 1.0.0
 *
 * @return bool True if on a blog page, false otherwise.
 */
function infinity_is_blog() {
	return ( is_home() || is_archive() || is_single() && 'post' === get_post_type() ) && ! is_front_page();
}
