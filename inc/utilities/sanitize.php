<?php
/**
 * Sanitization Functions
 *
 * Functions for sanitizing and validating user input.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize text input
 *
 * Removes all HTML tags and strips all whitespace from text.
 *
 * @since 1.0.0
 *
 * @param string $input Text input to sanitize.
 * @return string Sanitized text.
 */
function infinity_sanitize_text( $input ) {
	if ( empty( $input ) ) {
		return '';
	}

	return sanitize_text_field( $input );
}

/**
 * Sanitize HTML input
 *
 * Sanitizes HTML content using WordPress allowed post tags.
 *
 * @since 1.0.0
 *
 * @param string $input HTML input to sanitize.
 * @return string Sanitized HTML content.
 */
function infinity_sanitize_html( $input ) {
	if ( empty( $input ) ) {
		return '';
	}

	return wp_kses_post( $input );
}

/**
 * Sanitize URL
 *
 * Validates and sanitizes a URL.
 *
 * @since 1.0.0
 *
 * @param string $input URL to sanitize.
 * @return string Sanitized URL or empty string if invalid.
 */
function infinity_sanitize_url( $input ) {
	if ( empty( $input ) ) {
		return '';
	}

	$url = esc_url_raw( $input );

	// Return empty string if URL is not valid.
	if ( empty( $url ) ) {
		return '';
	}

	return $url;
}

/**
 * Sanitize email address
 *
 * Validates and sanitizes an email address.
 *
 * @since 1.0.0
 *
 * @param string $input Email address to sanitize.
 * @return string Sanitized email or empty string if invalid.
 */
function infinity_sanitize_email( $input ) {
	if ( empty( $input ) ) {
		return '';
	}

	$email = sanitize_email( $input );

	// Validate email address.
	if ( ! is_email( $email ) ) {
		return '';
	}

	return $email;
}

/**
 * Sanitize checkbox value
 *
 * Converts checkbox input to boolean value.
 *
 * @since 1.0.0
 *
 * @param mixed $input Checkbox value to sanitize.
 * @return bool True if checked, false otherwise.
 */
function infinity_sanitize_checkbox( $input ) {
	// Check for various "truthy" values.
	if ( true === $input || 'true' === $input || '1' === $input || 1 === $input || 'on' === $input || 'yes' === $input ) {
		return true;
	}

	return false;
}
