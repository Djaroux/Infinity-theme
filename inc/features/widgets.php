<?php
/**
 * Widget Areas Registration
 *
 * Register widget areas (sidebars) for the Infinity theme.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register widget areas.
 *
 * This function registers all widget areas (sidebars) used by the theme.
 * Hook into 'widgets_init' action to register widget areas.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_register_widgets() {
	// Register primary sidebar.
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'infinity' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'infinity' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	/**
	 * Example: Register additional widget areas
	 *
	 * Uncomment and modify the code below to register more widget areas.
	 *
	 * register_sidebar(
	 *     array(
	 *         'name'          => esc_html__( 'Footer Widget Area 1', 'infinity' ),
	 *         'id'            => 'footer-1',
	 *         'description'   => esc_html__( 'Add widgets here to appear in footer column 1.', 'infinity' ),
	 *         'before_widget' => '<div id="%1$s" class="widget %2$s">',
	 *         'after_widget'  => '</div>',
	 *         'before_title'  => '<h3 class="widget-title">',
	 *         'after_title'   => '</h3>',
	 *     )
	 * );
	 *
	 * register_sidebar(
	 *     array(
	 *         'name'          => esc_html__( 'Footer Widget Area 2', 'infinity' ),
	 *         'id'            => 'footer-2',
	 *         'description'   => esc_html__( 'Add widgets here to appear in footer column 2.', 'infinity' ),
	 *         'before_widget' => '<div id="%1$s" class="widget %2$s">',
	 *         'after_widget'  => '</div>',
	 *         'before_title'  => '<h3 class="widget-title">',
	 *         'after_title'   => '</h3>',
	 *     )
	 * );
	 *
	 * register_sidebar(
	 *     array(
	 *         'name'          => esc_html__( 'Footer Widget Area 3', 'infinity' ),
	 *         'id'            => 'footer-3',
	 *         'description'   => esc_html__( 'Add widgets here to appear in footer column 3.', 'infinity' ),
	 *         'before_widget' => '<div id="%1$s" class="widget %2$s">',
	 *         'after_widget'  => '</div>',
	 *         'before_title'  => '<h3 class="widget-title">',
	 *         'after_title'   => '</h3>',
	 *     )
	 * );
	 */
}
add_action( 'widgets_init', 'infinity_register_widgets' );
