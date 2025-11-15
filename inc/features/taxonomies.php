<?php
/**
 * Taxonomies Registration
 *
 * Register all custom taxonomies for the Infinity theme.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom taxonomies.
 *
 * This function registers all custom taxonomies used by the theme.
 * Hook into 'init' action to register taxonomies.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_register_taxonomies() {
	/**
	 * Example: Register a custom taxonomy
	 *
	 * Uncomment and modify the code below to register your custom taxonomy.
	 *
	 * $labels = array(
	 *     'name'                       => _x( 'Project Categories', 'Taxonomy general name', 'infinity' ),
	 *     'singular_name'              => _x( 'Project Category', 'Taxonomy singular name', 'infinity' ),
	 *     'menu_name'                  => __( 'Project Categories', 'infinity' ),
	 *     'all_items'                  => __( 'All Categories', 'infinity' ),
	 *     'parent_item'                => __( 'Parent Category', 'infinity' ),
	 *     'parent_item_colon'          => __( 'Parent Category:', 'infinity' ),
	 *     'new_item_name'              => __( 'New Category Name', 'infinity' ),
	 *     'add_new_item'               => __( 'Add New Category', 'infinity' ),
	 *     'edit_item'                  => __( 'Edit Category', 'infinity' ),
	 *     'update_item'                => __( 'Update Category', 'infinity' ),
	 *     'view_item'                  => __( 'View Category', 'infinity' ),
	 *     'separate_items_with_commas' => __( 'Separate categories with commas', 'infinity' ),
	 *     'add_or_remove_items'        => __( 'Add or remove categories', 'infinity' ),
	 *     'choose_from_most_used'      => __( 'Choose from the most used', 'infinity' ),
	 *     'popular_items'              => __( 'Popular Categories', 'infinity' ),
	 *     'search_items'               => __( 'Search Categories', 'infinity' ),
	 *     'not_found'                  => __( 'Not Found', 'infinity' ),
	 *     'no_terms'                   => __( 'No categories', 'infinity' ),
	 *     'items_list'                 => __( 'Categories list', 'infinity' ),
	 *     'items_list_navigation'      => __( 'Categories list navigation', 'infinity' ),
	 * );
	 *
	 * $args = array(
	 *     'labels'            => $labels,
	 *     'hierarchical'      => true, // Set to false for tag-like taxonomy
	 *     'public'            => true,
	 *     'show_ui'           => true,
	 *     'show_admin_column' => true,
	 *     'show_in_nav_menus' => true,
	 *     'show_tagcloud'     => true,
	 *     'show_in_rest'      => true, // Enable in Gutenberg editor
	 *     'rewrite'           => array( 'slug' => 'project-category' ),
	 * );
	 *
	 * register_taxonomy( 'project_category', array( 'project' ), $args );
	 */

	/**
	 * Example: Register a non-hierarchical taxonomy (tags)
	 *
	 * $labels = array(
	 *     'name'                       => _x( 'Project Tags', 'Taxonomy general name', 'infinity' ),
	 *     'singular_name'              => _x( 'Project Tag', 'Taxonomy singular name', 'infinity' ),
	 *     'menu_name'                  => __( 'Project Tags', 'infinity' ),
	 *     'all_items'                  => __( 'All Tags', 'infinity' ),
	 *     'new_item_name'              => __( 'New Tag Name', 'infinity' ),
	 *     'add_new_item'               => __( 'Add New Tag', 'infinity' ),
	 *     'edit_item'                  => __( 'Edit Tag', 'infinity' ),
	 *     'update_item'                => __( 'Update Tag', 'infinity' ),
	 *     'view_item'                  => __( 'View Tag', 'infinity' ),
	 *     'separate_items_with_commas' => __( 'Separate tags with commas', 'infinity' ),
	 *     'add_or_remove_items'        => __( 'Add or remove tags', 'infinity' ),
	 *     'choose_from_most_used'      => __( 'Choose from the most used', 'infinity' ),
	 *     'popular_items'              => __( 'Popular Tags', 'infinity' ),
	 *     'search_items'               => __( 'Search Tags', 'infinity' ),
	 *     'not_found'                  => __( 'Not Found', 'infinity' ),
	 *     'no_terms'                   => __( 'No tags', 'infinity' ),
	 *     'items_list'                 => __( 'Tags list', 'infinity' ),
	 *     'items_list_navigation'      => __( 'Tags list navigation', 'infinity' ),
	 * );
	 *
	 * $args = array(
	 *     'labels'            => $labels,
	 *     'hierarchical'      => false,
	 *     'public'            => true,
	 *     'show_ui'           => true,
	 *     'show_admin_column' => true,
	 *     'show_in_nav_menus' => true,
	 *     'show_tagcloud'     => true,
	 *     'show_in_rest'      => true,
	 *     'rewrite'           => array( 'slug' => 'project-tag' ),
	 * );
	 *
	 * register_taxonomy( 'project_tag', array( 'project' ), $args );
	 */
}
add_action( 'init', 'infinity_register_taxonomies' );
