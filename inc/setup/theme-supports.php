<?php
/**
 * Theme Supports Configuration
 *
 * Registers all WordPress theme supports and features.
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
 * Register theme supports and features
 *
 * @since 1.0.0
 * @return void
 */
function register_theme_supports() {
	// Load theme textdomain for translations.
	load_theme_textdomain( 'infinity', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Set default Post Thumbnail size.
	set_post_thumbnail_size( 1200, 9999 );

	// Add custom image sizes.
	add_image_size( 'infinity-featured', 1920, 1080, true );
	add_image_size( 'infinity-medium', 800, 600, true );
	add_image_size( 'infinity-thumbnail', 400, 400, true );

	// Switch default core markup to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add support for custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
		)
	);

	// Add support for custom background.
	add_theme_support(
		'custom-background',
		array(
			'default-color'      => 'ffffff',
			'default-image'      => '',
			'default-repeat'     => 'no-repeat',
			'default-position-x' => 'center',
			'default-attachment' => 'fixed',
		)
	);

	// Add support for editor styles.
	add_theme_support( 'editor-styles' );

	// Add editor stylesheet - use the correct path from assets/src/
	// Note: WordPress will automatically look in the theme root
	add_editor_style( 'assets/src/css/editor.css' );

	// Add support for wide alignment.
	add_theme_support( 'align-wide' );

	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

	// Add support for editor color palette.
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => esc_html__( 'Primary', 'infinity' ),
				'slug'  => 'primary',
				'color' => '#0073aa',
			),
			array(
				'name'  => esc_html__( 'Secondary', 'infinity' ),
				'slug'  => 'secondary',
				'color' => '#005177',
			),
			array(
				'name'  => esc_html__( 'Dark Gray', 'infinity' ),
				'slug'  => 'dark-gray',
				'color' => '#111111',
			),
			array(
				'name'  => esc_html__( 'Light Gray', 'infinity' ),
				'slug'  => 'light-gray',
				'color' => '#f4f4f4',
			),
			array(
				'name'  => esc_html__( 'White', 'infinity' ),
				'slug'  => 'white',
				'color' => '#ffffff',
			),
			array(
				'name'  => esc_html__( 'Black', 'infinity' ),
				'slug'  => 'black',
				'color' => '#000000',
			),
		)
	);

	// Add support for editor font sizes.
	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name' => esc_html__( 'Small', 'infinity' ),
				'size' => 14,
				'slug' => 'small',
			),
			array(
				'name' => esc_html__( 'Normal', 'infinity' ),
				'size' => 16,
				'slug' => 'normal',
			),
			array(
				'name' => esc_html__( 'Medium', 'infinity' ),
				'size' => 20,
				'slug' => 'medium',
			),
			array(
				'name' => esc_html__( 'Large', 'infinity' ),
				'size' => 28,
				'slug' => 'large',
			),
			array(
				'name' => esc_html__( 'Huge', 'infinity' ),
				'size' => 36,
				'slug' => 'huge',
			),
		)
	);

	// Disable custom colors in block editor.
	add_theme_support( 'disable-custom-colors' );

	// Disable custom font sizes in block editor.
	add_theme_support( 'disable-custom-font-sizes' );

	// Add support for block styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );

	// Add support for post formats (optional).
	add_theme_support(
		'post-formats',
		array(
			'aside',
			'gallery',
			'link',
			'image',
			'quote',
			'status',
			'video',
			'audio',
			'chat',
		)
	);
}

add_action( 'after_setup_theme', __NAMESPACE__ . '\register_theme_supports' );
