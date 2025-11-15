<?php
/**
 * Enqueue Scripts and Styles
 *
 * Handles asset loading for both development (Vite) and production modes.
 *
 * @package Infinity
 * @since 1.0.0
 */

namespace Infinity\Setup;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue frontend scripts and styles
 *
 * @since 1.0.0
 * @return void
 */
function enqueue_assets() {
	// Check if we're in development mode.
	$is_dev_mode = defined( 'INFINITY_DEV_MODE' ) && INFINITY_DEV_MODE;

	if ( $is_dev_mode ) {
		// Development mode - load from Vite dev server.
		enqueue_vite_dev_assets();
	} else {
		// Production mode - load from manifest.
		enqueue_production_assets();
	}

	// Localize script with AJAX URL and nonce (only if script is registered).
	if ( wp_script_is( 'infinity-main', 'registered' ) || wp_script_is( 'infinity-main', 'enqueued' ) ) {
		wp_localize_script(
			'infinity-main',
			'infinityData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'infinity-nonce' ),
				'siteUrl' => get_site_url(),
				'themeUrl' => get_template_directory_uri(),
			)
		);
	}

	// Remove default WordPress block library styles if needed.
	// Uncomment if you want to provide your own block styles.
	// wp_dequeue_style( 'wp-block-library' );
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Enqueue assets for Vite development mode
 *
 * @since 1.0.0
 * @return void
 */
function enqueue_vite_dev_assets() {
	$vite_server_url = 'http://localhost:3000';

	// Enqueue Vite client for HMR.
	wp_enqueue_script(
		'vite-client',
		$vite_server_url . '/@vite/client',
		array(),
		null,
		false
	);

	// Enqueue main JavaScript entry point.
	wp_enqueue_script(
		'infinity-main',
		$vite_server_url . '/js/main.js',
		array(),
		null,
		false
	);
}

/**
 * Enqueue assets for production mode
 *
 * @since 1.0.0
 * @return void
 */
function enqueue_production_assets() {
	$manifest_path = get_template_directory() . '/assets/dist/.vite/manifest.json';

	// Check if manifest file exists.
	if ( ! file_exists( $manifest_path ) ) {
		// Log error if in debug mode.
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			error_log( 'Infinity Theme: manifest.json not found at ' . $manifest_path );
		}
		return;
	}

	// Read and decode manifest.
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$manifest_content = file_get_contents( $manifest_path );
	$manifest         = json_decode( $manifest_content, true );

	if ( ! $manifest || json_last_error() !== JSON_ERROR_NONE ) {
		// Log error if in debug mode.
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			error_log( 'Infinity Theme: Failed to parse manifest.json' );
		}
		return;
	}

	$dist_uri = get_template_directory_uri() . '/assets/dist/';

	// Enqueue main CSS.
	if ( isset( $manifest['css/main.css']['file'] ) ) {
		wp_enqueue_style(
			'infinity-main',
			$dist_uri . $manifest['css/main.css']['file'],
			array(),
			INFINITY_VERSION
		);
	}

	// Enqueue main JavaScript.
	if ( isset( $manifest['js/main.js']['file'] ) ) {
		wp_enqueue_script(
			'infinity-main',
			$dist_uri . $manifest['js/main.js']['file'],
			array(),
			INFINITY_VERSION,
			true
		);
	}
}

/**
 * Add type="module" to scripts
 *
 * @since 1.0.0
 * @param string $tag Script tag.
 * @param string $handle Script handle.
 * @return string Modified script tag.
 */
function add_type_module( $tag, $handle ) {
	if ( 'vite-client' === $handle || 'infinity-main' === $handle ) {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}

add_filter( 'script_loader_tag', __NAMESPACE__ . '\add_type_module', 10, 2 );

/**
 * Enqueue block editor assets
 *
 * @since 1.0.0
 * @return void
 */
function enqueue_editor_assets() {
	// Check if editor.css exists.
	$editor_css_path = get_template_directory() . '/assets/dist/css/editor.css';
	$editor_css_uri  = get_template_directory_uri() . '/assets/dist/css/editor.css';

	if ( file_exists( $editor_css_path ) ) {
		// Enqueue editor styles.
		wp_enqueue_style(
			'infinity-editor-styles',
			$editor_css_uri,
			array(),
			filemtime( $editor_css_path )
		);
	}
}

add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\enqueue_editor_assets' );
