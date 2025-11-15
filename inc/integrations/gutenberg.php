<?php
/**
 * Gutenberg Integration
 *
 * Integration with the WordPress block editor (Gutenberg).
 * Registers custom block category and auto-registers blocks from the blocks/ directory.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add theme support for Gutenberg editor features.
 *
 * NOTE: Basic Gutenberg supports (responsive-embeds, wp-block-styles, editor-styles, align-wide,
 * editor-color-palette, editor-font-sizes) are already declared in inc/setup/theme-supports.php
 * This function only adds Gutenberg-specific features not declared elsewhere.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_gutenberg_editor_support() {
	// Add editor stylesheet if it exists.
	$editor_style = get_template_directory() . '/assets/css/editor-style.css';
	if ( file_exists( $editor_style ) ) {
		add_editor_style( 'assets/css/editor-style.css' );
	}

	// Add custom gradient presets.
	add_theme_support(
		'editor-gradient-presets',
		array(
			array(
				'name'     => esc_html__( 'Primary to Secondary', 'infinity' ),
				'gradient' => 'linear-gradient(135deg, #0073aa 0%, #23282d 100%)',
				'slug'     => 'primary-to-secondary',
			),
		)
	);

	// Disable custom font sizes (uncomment if needed).
	// add_theme_support( 'disable-custom-font-sizes' );

	// Disable custom colors (uncomment if needed).
	// add_theme_support( 'disable-custom-colors' );
}
add_action( 'after_setup_theme', 'infinity_gutenberg_editor_support' );

/**
 * Register custom block category for Infinity blocks.
 *
 * @since 1.0.0
 * @param array $categories Array of block categories.
 * @return array Modified array of block categories.
 */
function infinity_register_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'infinity-blocks',
				'title' => esc_html__( 'Infinity Blocks', 'infinity' ),
				'icon'  => 'wordpress',
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'infinity_register_block_category', 10, 1 );

/**
 * Auto-register all blocks from the blocks/ directory.
 *
 * Scans the blocks/ directory and automatically registers each block
 * using register_block_type() with the block.json file.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_register_custom_blocks() {
	// Path to the blocks directory.
	$blocks_dir = get_template_directory() . '/blocks';

	// Check if blocks directory exists.
	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	// Scan the blocks directory.
	$blocks = array_diff( scandir( $blocks_dir ), array( '.', '..' ) );

	// Loop through each block directory.
	foreach ( $blocks as $block ) {
		$block_path = $blocks_dir . '/' . $block;

		// Check if it's a directory and contains block.json.
		if ( is_dir( $block_path ) && file_exists( $block_path . '/block.json' ) ) {
			// Register the block type.
			register_block_type( $block_path );
		}
	}
}
add_action( 'init', 'infinity_register_custom_blocks' );

/**
 * Enqueue block editor assets.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_enqueue_block_editor_assets() {
	// Enqueue custom block editor script if it exists.
	$block_editor_js = get_template_directory() . '/assets/js/block-editor.js';
	if ( file_exists( $block_editor_js ) ) {
		wp_enqueue_script(
			'infinity-block-editor',
			get_template_directory_uri() . '/assets/js/block-editor.js',
			array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
			INFINITY_VERSION,
			true
		);
	}

	// Enqueue custom block editor styles if it exists.
	$block_editor_css = get_template_directory() . '/assets/css/block-editor.css';
	if ( file_exists( $block_editor_css ) ) {
		wp_enqueue_style(
			'infinity-block-editor-styles',
			get_template_directory_uri() . '/assets/css/block-editor.css',
			array(),
			INFINITY_VERSION
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'infinity_enqueue_block_editor_assets' );
