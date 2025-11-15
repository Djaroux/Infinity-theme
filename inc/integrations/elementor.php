<?php
/**
 * Elementor Integration
 *
 * Integration with Elementor page builder.
 * Declares theme support and registers custom Elementor locations.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare Elementor support.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_elementor_support() {
	// Add support for Elementor.
	add_theme_support( 'elementor' );

	// Add support for Elementor Pro features.
	add_theme_support( 'elementor-pro' );
}
add_action( 'after_setup_theme', 'infinity_elementor_support' );

/**
 * Register Elementor locations.
 *
 * Registers custom theme locations for Elementor templates.
 * This allows users to create custom header and footer templates.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_register_elementor_locations() {
	// Check if Elementor is active.
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Check if Elementor Pro is active and has the Theme Builder module.
	if ( ! function_exists( 'elementor_pro_load_plugin' ) ) {
		return;
	}

	// Register header location.
	\Elementor\Plugin::instance()->modules_manager->get_modules( 'theme-builder' )->get_locations_manager()->register_location(
		'header',
		array(
			'label'    => esc_html__( 'Header', 'infinity' ),
			'multiple' => true,
		)
	);

	// Register footer location.
	\Elementor\Plugin::instance()->modules_manager->get_modules( 'theme-builder' )->get_locations_manager()->register_location(
		'footer',
		array(
			'label'    => esc_html__( 'Footer', 'infinity' ),
			'multiple' => true,
		)
	);
}
add_action( 'elementor/theme/register_locations', 'infinity_register_elementor_locations' );

/**
 * Add Elementor default settings.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_elementor_default_settings() {
	// Check if Elementor plugin is installed and active.
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	// Check if Elementor is loaded.
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Set default color schemes.
	update_option(
		'elementor_scheme_color',
		array(
			'1' => '#0073aa', // Primary.
			'2' => '#23282d', // Secondary.
			'3' => '#ff6900', // Accent.
			'4' => '#ffffff', // White.
			'5' => '#000000', // Black.
		)
	);

	// Set default typography schemes.
	update_option(
		'elementor_scheme_typography',
		array(
			'1' => array(
				'font_family' => 'system-ui',
				'font_weight' => '600',
			),
			'2' => array(
				'font_family' => 'system-ui',
				'font_weight' => '400',
			),
			'3' => array(
				'font_family' => 'system-ui',
				'font_weight' => '400',
			),
			'4' => array(
				'font_family' => 'system-ui',
				'font_weight' => '600',
			),
		)
	);
}
add_action( 'after_switch_theme', 'infinity_elementor_default_settings' );

/**
 * Disable Elementor default colors and fonts.
 *
 * Forces usage of theme colors and fonts instead of Elementor defaults.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_elementor_disable_defaults() {
	// Check if Elementor plugin is installed and active.
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	// Disable default colors.
	update_option( 'elementor_disable_color_schemes', 'yes' );

	// Disable default fonts.
	update_option( 'elementor_disable_typography_schemes', 'yes' );
}
add_action( 'after_switch_theme', 'infinity_elementor_disable_defaults' );

/**
 * Add custom Elementor widgets category.
 *
 * @since 1.0.0
 * @param object $elements_manager Elementor elements manager.
 * @return void
 */
function infinity_add_elementor_widget_category( $elements_manager ) {
	$elements_manager->add_category(
		'infinity-elements',
		array(
			'title' => esc_html__( 'Infinity Elements', 'infinity' ),
			'icon'  => 'fa fa-plug',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'infinity_add_elementor_widget_category' );

/**
 * Enqueue Elementor custom styles.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_enqueue_elementor_styles() {
	// Check if Elementor is loaded.
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Check if Elementor Plugin class exists.
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	// Check if instance is available.
	if ( ! \Elementor\Plugin::$instance ) {
		return;
	}

	// Check if preview and editor properties exist.
	if ( ! isset( \Elementor\Plugin::$instance->preview ) || ! isset( \Elementor\Plugin::$instance->editor ) ) {
		return;
	}

	// Only load on Elementor pages.
	if ( ! \Elementor\Plugin::$instance->preview->is_preview_mode() && ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
		return;
	}

	// Check if the CSS file exists before enqueueing.
	$elementor_css = get_template_directory() . '/assets/css/elementor.css';
	if ( file_exists( $elementor_css ) ) {
		wp_enqueue_style(
			'infinity-elementor-styles',
			get_template_directory_uri() . '/assets/css/elementor.css',
			array(),
			INFINITY_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'infinity_enqueue_elementor_styles' );
