<?php
/**
 * Navigation Menus Configuration
 *
 * Registers navigation menu locations for the theme.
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
 * Register navigation menu locations
 *
 * @since 1.0.0
 * @return void
 */
function register_nav_menus() {
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Navigation principale', 'infinity' ),
			'footer'  => esc_html__( 'Navigation footer', 'infinity' ),
		)
	);
}

add_action( 'after_setup_theme', __NAMESPACE__ . '\register_nav_menus' );

/**
 * Add custom CSS classes to menu items
 *
 * @since 1.0.0
 * @param array  $classes The CSS classes that are applied to the menu item's <li> element.
 * @param object $item    The current menu item.
 * @param object $args    An object of wp_nav_menu() arguments.
 * @return array Modified CSS classes.
 */
function add_menu_item_classes( $classes, $item, $args ) {
	// Add custom classes based on menu location.
	if ( isset( $args->theme_location ) ) {
		$classes[] = 'menu-item-' . $args->theme_location;
	}

	// Add active class to current menu item.
	if ( in_array( 'current-menu-item', $classes, true ) ) {
		$classes[] = 'is-active';
	}

	// Add class for menu items with children.
	if ( in_array( 'menu-item-has-children', $classes, true ) ) {
		$classes[] = 'has-dropdown';
	}

	return $classes;
}

add_filter( 'nav_menu_css_class', __NAMESPACE__ . '\add_menu_item_classes', 10, 3 );

/**
 * Add custom CSS classes to menu links
 *
 * @since 1.0.0
 * @param array  $atts  The HTML attributes applied to the menu item's <a> element.
 * @param object $item  The current menu item.
 * @param object $args  An object of wp_nav_menu() arguments.
 * @return array Modified HTML attributes.
 */
function add_menu_link_classes( $atts, $item, $args ) {
	// Add custom class to menu links.
	if ( isset( $args->theme_location ) ) {
		$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' menu-link' : 'menu-link';
	}

	// Add ARIA attributes for accessibility.
	if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
	}

	return $atts;
}

add_filter( 'nav_menu_link_attributes', __NAMESPACE__ . '\add_menu_link_classes', 10, 3 );

/**
 * Add dropdown toggle button to menu items with children
 *
 * @since 1.0.0
 * @param string $item_output The menu item's starting HTML output.
 * @param object $item        Menu item data object.
 * @param int    $depth       Depth of menu item.
 * @param object $args        An object of wp_nav_menu() arguments.
 * @return string Modified menu item HTML output.
 */
function add_dropdown_toggle( $item_output, $item, $depth, $args ) {
	// Only add toggle to items with children.
	if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
		$toggle = sprintf(
			'<button class="dropdown-toggle" aria-label="%s" aria-expanded="false"><span class="dropdown-icon"></span></button>',
			esc_attr__( 'Ouvrir le sous-menu', 'infinity' )
		);

		// Insert toggle button after the link.
		$item_output = str_replace( '</a>', '</a>' . $toggle, $item_output );
	}

	return $item_output;
}

add_filter( 'walker_nav_menu_start_el', __NAMESPACE__ . '\add_dropdown_toggle', 10, 4 );

/**
 * Get navigation menu by location
 *
 * Helper function to get menu by location.
 *
 * @since 1.0.0
 * @param string $location Menu location identifier.
 * @param array  $args     Optional. Array of wp_nav_menu() arguments.
 * @return string|void Menu HTML output or void if no menu is assigned.
 */
function get_nav_menu( $location, $args = array() ) {
	// Check if location has a menu assigned.
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	// Default arguments.
	$defaults = array(
		'theme_location'  => $location,
		'container'       => 'nav',
		'container_class' => 'menu-' . $location,
		'menu_class'      => 'menu',
		'fallback_cb'     => false,
		'depth'           => 3,
		'echo'            => false,
	);

	// Merge with provided arguments.
	$args = wp_parse_args( $args, $defaults );

	// Return the menu.
	return wp_nav_menu( $args );
}

/**
 * Display navigation menu by location
 *
 * Helper function to display menu by location.
 *
 * @since 1.0.0
 * @param string $location Menu location identifier.
 * @param array  $args     Optional. Array of wp_nav_menu() arguments.
 * @return void
 */
function display_nav_menu( $location, $args = array() ) {
	$menu = get_nav_menu( $location, $args );

	if ( $menu ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $menu;
	}
}
