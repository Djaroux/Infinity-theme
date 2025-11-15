<?php
/**
 * Theme Options Panel Configuration
 *
 * This file is reserved for advanced theme options using ACF (Advanced Custom Fields)
 * or Carbon Fields. Currently empty, ready for future implementation.
 *
 * @package    Infinity
 * @subpackage Admin
 * @since      1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ============================================================================
 * HOW TO USE THIS FILE
 * ============================================================================
 *
 * This file is designed to house advanced theme options panels using either
 * ACF (Advanced Custom Fields) or Carbon Fields plugins.
 *
 * ----------------------------------------------------------------------------
 * OPTION 1: USING ACF (ADVANCED CUSTOM FIELDS)
 * ----------------------------------------------------------------------------
 *
 * To create a theme options page with ACF:
 *
 * 1. Install and activate ACF Pro plugin
 *
 * 2. Add the following code to register an options page:
 *
 * if ( function_exists( 'acf_add_options_page' ) ) {
 *     acf_add_options_page(
 *         array(
 *             'page_title' => esc_html__( 'Infinity Theme Settings', 'infinity' ),
 *             'menu_title' => esc_html__( 'Theme Settings', 'infinity' ),
 *             'menu_slug'  => 'infinity-theme-settings',
 *             'capability' => 'edit_theme_options',
 *             'redirect'   => false,
 *             'icon_url'   => 'dashicons-admin-generic',
 *             'position'   => 60,
 *         )
 *     );
 * }
 *
 * 3. Create field groups in the WordPress admin under Custom Fields
 *
 * 4. Retrieve options in your templates using:
 *    $value = get_field( 'field_name', 'option' );
 *
 * Documentation: https://www.advancedcustomfields.com/resources/options-page/
 *
 * ----------------------------------------------------------------------------
 * OPTION 2: USING CARBON FIELDS
 * ----------------------------------------------------------------------------
 *
 * To create a theme options page with Carbon Fields:
 *
 * 1. Install Carbon Fields via Composer:
 *    composer require htmlburger/carbon-fields
 *
 * 2. Load Carbon Fields in your theme:
 *
 * use Carbon_Fields\Container;
 * use Carbon_Fields\Field;
 *
 * add_action( 'carbon_fields_register_fields', 'infinity_attach_theme_options' );
 * function infinity_attach_theme_options() {
 *     Container::make( 'theme_options', esc_html__( 'Infinity Settings', 'infinity' ) )
 *         ->set_page_parent( 'themes.php' )
 *         ->add_fields(
 *             array(
 *                 Field::make( 'text', 'infinity_site_phone', esc_html__( 'Phone Number', 'infinity' ) ),
 *                 Field::make( 'text', 'infinity_site_email', esc_html__( 'Email Address', 'infinity' ) ),
 *                 Field::make( 'textarea', 'infinity_footer_text', esc_html__( 'Footer Text', 'infinity' ) ),
 *                 Field::make( 'image', 'infinity_logo', esc_html__( 'Site Logo', 'infinity' ) ),
 *             )
 *         );
 * }
 *
 * add_action( 'after_setup_theme', 'infinity_load_carbon_fields' );
 * function infinity_load_carbon_fields() {
 *     \Carbon_Fields\Carbon_Fields::boot();
 * }
 *
 * 3. Retrieve options in your templates using:
 *    $value = carbon_get_theme_option( 'infinity_site_phone' );
 *
 * Documentation: https://carbonfields.net/docs/containers-theme-options/
 *
 * ----------------------------------------------------------------------------
 * BEST PRACTICES
 * ----------------------------------------------------------------------------
 *
 * - Always prefix option names with 'infinity_' to avoid conflicts
 * - Use proper sanitization and validation for all fields
 * - Organize fields into tabs/sections for better UX
 * - Add helpful descriptions to guide users
 * - Use conditional logic to show/hide fields when appropriate
 * - Check if the plugin is active before using its functions
 * - Provide fallback values when retrieving options
 *
 * ----------------------------------------------------------------------------
 * SECURITY CONSIDERATIONS
 * ----------------------------------------------------------------------------
 *
 * - Always use proper capability checks (edit_theme_options)
 * - Sanitize all input data appropriately
 * - Escape all output data in templates
 * - Use nonces for form submissions
 * - Validate data types and formats
 *
 * ============================================================================
 */

/**
 * Example: Check if ACF is active
 *
 * Use this pattern to safely check if ACF is available before using its functions.
 *
 * @since 1.0.0
 *
 * @return bool True if ACF is active, false otherwise.
 */
function infinity_is_acf_active() {
	return function_exists( 'acf_add_options_page' );
}

/**
 * Example: Check if Carbon Fields is active
 *
 * Use this pattern to safely check if Carbon Fields is available.
 *
 * @since 1.0.0
 *
 * @return bool True if Carbon Fields is active, false otherwise.
 */
function infinity_is_carbon_fields_active() {
	return class_exists( '\Carbon_Fields\Carbon_Fields' );
}

/**
 * Example: Get theme option with fallback
 *
 * Safely retrieve a theme option with a fallback value if the option doesn't exist
 * or if the required plugin is not active.
 *
 * @since 1.0.0
 *
 * @param string $option_name The name of the option to retrieve.
 * @param mixed  $default     Default value to return if option doesn't exist.
 *
 * @return mixed The option value or default.
 */
function infinity_get_theme_option( $option_name, $default = '' ) {
	// Try ACF first.
	if ( infinity_is_acf_active() ) {
		$value = get_field( $option_name, 'option' );
		return $value ? $value : $default;
	}

	// Try Carbon Fields.
	if ( infinity_is_carbon_fields_active() ) {
		$value = carbon_get_theme_option( $option_name );
		return $value ? $value : $default;
	}

	// Fallback to WordPress options.
	return get_option( $option_name, $default );
}

// Add your theme options registration code below this line.
// ============================================================================
