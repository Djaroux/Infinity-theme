<?php
/**
 * Block Helpers
 * Shared PHP functions for Gutenberg blocks
 *
 * @package Infinity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get block attribute with fallback
 *
 * @param array  $attributes Block attributes.
 * @param string $key Attribute key.
 * @param mixed  $default Default value.
 * @return mixed Attribute value or default.
 */
function infinity_get_block_attribute( $attributes, $key, $default = '' ) {
	return isset( $attributes[ $key ] ) ? $attributes[ $key ] : $default;
}

/**
 * Generate block wrapper classes
 *
 * @param string $base_class Base CSS class.
 * @param array  $modifiers Array of modifiers.
 * @param array  $attributes Block attributes for additional classes.
 * @return string Combined class names.
 */
function infinity_get_block_classes( $base_class, $modifiers = array(), $attributes = array() ) {
	$classes = array( $base_class );

	// Add modifiers
	foreach ( $modifiers as $key => $value ) {
		if ( ! empty( $value ) ) {
			$classes[] = $base_class . '--' . $key . '-' . $value;
		}
	}

	// Add custom className from block
	if ( ! empty( $attributes['className'] ) ) {
		$classes[] = $attributes['className'];
	}

	// Add alignment class
	if ( ! empty( $attributes['align'] ) ) {
		$classes[] = 'align' . $attributes['align'];
	}

	return implode( ' ', array_filter( $classes ) );
}

/**
 * Sanitize block text content
 *
 * @param string $content Content to sanitize.
 * @return string Sanitized content.
 */
function infinity_sanitize_block_text( $content ) {
	return wp_kses_post( $content );
}

/**
 * Sanitize block URL
 *
 * @param string $url URL to sanitize.
 * @return string Sanitized URL.
 */
function infinity_sanitize_block_url( $url ) {
	return esc_url( $url );
}

/**
 * Get image HTML from attachment ID
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size Image size.
 * @param array  $attr Additional attributes.
 * @return string Image HTML.
 */
function infinity_get_block_image( $attachment_id, $size = 'full', $attr = array() ) {
	if ( empty( $attachment_id ) ) {
		return '';
	}

	$default_attr = array(
		'loading' => 'lazy',
	);

	$attr = array_merge( $default_attr, $attr );

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Get block wrapper attributes
 *
 * @param array  $attributes Block attributes.
 * @param string $class Additional classes.
 * @return string Wrapper attributes string.
 */
function infinity_get_block_wrapper_attributes( $attributes = array(), $class = '' ) {
	$wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => $class,
		)
	);

	return $wrapper_attributes;
}

/**
 * Render block component
 *
 * @param string $component Component name.
 * @param array  $args Component arguments.
 * @return void
 */
function infinity_render_block_component( $component, $args = array() ) {
	get_template_part( 'template-parts/components/' . $component, null, $args );
}

/**
 * Format block content
 *
 * @param string $content Content to format.
 * @return string Formatted content.
 */
function infinity_format_block_content( $content ) {
	return wpautop( wp_kses_post( $content ) );
}

/**
 * Get attachment alt text
 *
 * @param int $attachment_id Attachment ID.
 * @return string Alt text.
 */
function infinity_get_attachment_alt( $attachment_id ) {
	$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	return $alt ? $alt : get_the_title( $attachment_id );
}

/**
 * Check if block has content
 *
 * @param array $attributes Block attributes.
 * @param array $required_keys Required attribute keys.
 * @return bool True if has required content.
 */
function infinity_block_has_content( $attributes, $required_keys = array() ) {
	foreach ( $required_keys as $key ) {
		if ( empty( $attributes[ $key ] ) ) {
			return false;
		}
	}
	return true;
}
