<?php
/**
 * Custom Post Types Registration
 *
 * Register all custom post types for the Infinity theme.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types.
 *
 * This function registers all custom post types used by the theme.
 * Hook into 'init' action to register post types.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_register_post_types() {
	/**
	 * Example: Register a custom post type
	 *
	 * Uncomment and modify the code below to register your custom post type.
	 *
	 * $labels = array(
	 *     'name'                  => _x( 'Projects', 'Post type general name', 'infinity' ),
	 *     'singular_name'         => _x( 'Project', 'Post type singular name', 'infinity' ),
	 *     'menu_name'             => _x( 'Projects', 'Admin Menu text', 'infinity' ),
	 *     'name_admin_bar'        => _x( 'Project', 'Add New on Toolbar', 'infinity' ),
	 *     'add_new'               => __( 'Add New', 'infinity' ),
	 *     'add_new_item'          => __( 'Add New Project', 'infinity' ),
	 *     'new_item'              => __( 'New Project', 'infinity' ),
	 *     'edit_item'             => __( 'Edit Project', 'infinity' ),
	 *     'view_item'             => __( 'View Project', 'infinity' ),
	 *     'all_items'             => __( 'All Projects', 'infinity' ),
	 *     'search_items'          => __( 'Search Projects', 'infinity' ),
	 *     'parent_item_colon'     => __( 'Parent Projects:', 'infinity' ),
	 *     'not_found'             => __( 'No projects found.', 'infinity' ),
	 *     'not_found_in_trash'    => __( 'No projects found in Trash.', 'infinity' ),
	 *     'featured_image'        => _x( 'Project Cover Image', 'Overrides the "Featured Image" phrase', 'infinity' ),
	 *     'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'infinity' ),
	 *     'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'infinity' ),
	 *     'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'infinity' ),
	 *     'archives'              => _x( 'Project archives', 'The post type archive label used in nav menus', 'infinity' ),
	 *     'insert_into_item'      => _x( 'Insert into project', 'Overrides the "Insert into post" phrase', 'infinity' ),
	 *     'uploaded_to_this_item' => _x( 'Uploaded to this project', 'Overrides the "Uploaded to this post" phrase', 'infinity' ),
	 *     'filter_items_list'     => _x( 'Filter projects list', 'Screen reader text for the filter links', 'infinity' ),
	 *     'items_list_navigation' => _x( 'Projects list navigation', 'Screen reader text for the pagination', 'infinity' ),
	 *     'items_list'            => _x( 'Projects list', 'Screen reader text for the items list', 'infinity' ),
	 * );
	 *
	 * $args = array(
	 *     'labels'             => $labels,
	 *     'public'             => true,
	 *     'publicly_queryable' => true,
	 *     'show_ui'            => true,
	 *     'show_in_menu'       => true,
	 *     'query_var'          => true,
	 *     'rewrite'            => array( 'slug' => 'projects' ),
	 *     'capability_type'    => 'post',
	 *     'has_archive'        => true,
	 *     'hierarchical'       => false,
	 *     'menu_position'      => 5,
	 *     'menu_icon'          => 'dashicons-portfolio',
	 *     'show_in_rest'       => true, // Enable Gutenberg editor
	 *     'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	 * );
	 *
	 * register_post_type( 'project', $args );
	 */
}
add_action( 'init', 'infinity_register_post_types' );
