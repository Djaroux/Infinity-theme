<?php
/**
 * WordPress Customizer Configuration
 *
 * This file handles the WordPress Customizer settings for the Infinity theme.
 * It provides controls for theme customization options including colors and display settings.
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
 * Register WordPress Customizer settings and controls.
 *
 * This function adds a custom panel with sections for theme settings including
 * primary color selection and breadcrumb display toggle.
 *
 * @since 1.0.0
 *
 * @param WP_Customize_Manager $wp_customize WordPress Customizer manager instance.
 *
 * @return void
 */
function infinity_customize_register( $wp_customize ) {
	/**
	 * Add custom panel for Infinity theme options.
	 *
	 * This panel groups all theme-specific customization options in one place
	 * for better organization in the WordPress Customizer interface.
	 */
	$wp_customize->add_panel(
		'infinity_options',
		array(
			'title'       => esc_html__( 'Infinity Options', 'infinity' ),
			'description' => esc_html__( 'Configure Infinity theme settings and options.', 'infinity' ),
			'priority'    => 10,
			'capability'  => 'edit_theme_options',
		)
	);

	/**
	 * Add section for general Infinity settings.
	 *
	 * This section contains the main theme settings like colors and display options.
	 */
	$wp_customize->add_section(
		'infinity_settings',
		array(
			'title'       => esc_html__( 'General Settings', 'infinity' ),
			'description' => esc_html__( 'Customize general theme settings.', 'infinity' ),
			'panel'       => 'infinity_options',
			'priority'    => 10,
			'capability'  => 'edit_theme_options',
		)
	);

	/**
	 * Setting: Primary Color
	 *
	 * Allows users to select a custom primary color for the theme.
	 * Default value is set to #0073aa (WordPress blue).
	 */
	$wp_customize->add_setting(
		'infinity_primary_color',
		array(
			'default'           => '#0073aa',
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	/**
	 * Control: Primary Color Picker
	 *
	 * Provides a color picker interface for selecting the theme's primary color.
	 */
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'infinity_primary_color',
			array(
				'label'       => esc_html__( 'Primary Color', 'infinity' ),
				'description' => esc_html__( 'Select the primary color for your theme.', 'infinity' ),
				'section'     => 'infinity_settings',
				'priority'    => 10,
			)
		)
	);

	/**
	 * Setting: Display Breadcrumbs
	 *
	 * Toggle to show or hide breadcrumb navigation throughout the site.
	 * Default is set to true (enabled).
	 */
	$wp_customize->add_setting(
		'infinity_show_breadcrumbs',
		array(
			'default'           => true,
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
			'sanitize_callback' => 'infinity_sanitize_checkbox',
		)
	);

	/**
	 * Control: Breadcrumbs Checkbox
	 *
	 * Provides a checkbox control for toggling breadcrumb display.
	 */
	$wp_customize->add_control(
		'infinity_show_breadcrumbs',
		array(
			'label'       => esc_html__( 'Display Breadcrumbs', 'infinity' ),
			'description' => esc_html__( 'Show breadcrumb navigation on your site.', 'infinity' ),
			'section'     => 'infinity_settings',
			'type'        => 'checkbox',
			'priority'    => 20,
		)
	);
}
add_action( 'customize_register', 'infinity_customize_register' );

/**
 * Output custom CSS for Customizer settings.
 *
 * This function generates inline CSS based on Customizer settings,
 * particularly for the primary color setting.
 *
 * @since 1.0.0
 *
 * @return void
 */
function infinity_customizer_css() {
	// Get the primary color setting.
	$primary_color = get_theme_mod( 'infinity_primary_color', '#0073aa' );

	// Only output CSS if the color has been changed from default.
	if ( '#0073aa' !== $primary_color ) {
		?>
		<style type="text/css">
			:root {
				--infinity-primary-color: <?php echo esc_attr( $primary_color ); ?>;
			}

			/* Apply primary color to common elements */
			a,
			.site-title a:hover,
			.entry-title a:hover {
				color: <?php echo esc_attr( $primary_color ); ?>;
			}

			.button,
			.btn-primary,
			button[type="submit"],
			input[type="submit"] {
				background-color: <?php echo esc_attr( $primary_color ); ?>;
			}
		</style>
		<?php
	}
}
add_action( 'wp_head', 'infinity_customizer_css' );
