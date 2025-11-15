<?php
/**
 * WooCommerce Integration
 *
 * Integration with WooCommerce plugin.
 * Declares theme support, modifies default settings, and customizes WooCommerce behavior.
 *
 * @package Infinity
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce support.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_woocommerce_support() {
	// Add WooCommerce support.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 300,
			'single_image_width'    => 600,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 2,
				'max_rows'        => 8,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 5,
			),
		)
	);

	// Add support for WooCommerce gallery features.
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'infinity_woocommerce_support' );

/**
 * Disable default WooCommerce styles.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_disable_woocommerce_styles() {
	// Disable WooCommerce default styles.
	add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
}
add_action( 'init', 'infinity_disable_woocommerce_styles' );

/**
 * Enqueue custom WooCommerce styles.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_enqueue_woocommerce_styles() {
	// Only load on WooCommerce pages.
	if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page() ) {
		return;
	}

	// Check if the CSS file exists before enqueueing.
	$woocommerce_css = get_template_directory() . '/assets/css/woocommerce.css';
	if ( file_exists( $woocommerce_css ) ) {
		wp_enqueue_style(
			'infinity-woocommerce-styles',
			get_template_directory_uri() . '/assets/css/woocommerce.css',
			array(),
			INFINITY_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'infinity_enqueue_woocommerce_styles' );

/**
 * Set number of products per page.
 *
 * @since 1.0.0
 * @param int $cols Number of products per page.
 * @return int Modified number of products per page.
 */
function infinity_woocommerce_products_per_page( $cols ) {
	return 12;
}
add_filter( 'loop_shop_per_page', 'infinity_woocommerce_products_per_page', 20 );

/**
 * Set number of product columns.
 *
 * @since 1.0.0
 * @return int Number of columns.
 */
function infinity_woocommerce_product_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'infinity_woocommerce_product_columns' );

/**
 * Set number of related products.
 *
 * @since 1.0.0
 * @param array $args Related products arguments.
 * @return array Modified arguments.
 */
function infinity_woocommerce_related_products_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'infinity_woocommerce_related_products_args' );

/**
 * Set number of upsell products.
 *
 * @since 1.0.0
 * @param array $args Upsell products arguments.
 * @return array Modified arguments.
 */
function infinity_woocommerce_upsell_products_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
}
add_filter( 'woocommerce_upsell_display_args', 'infinity_woocommerce_upsell_products_args' );

/**
 * Set number of cross-sell products.
 *
 * @since 1.0.0
 * @param array $args Cross-sell products arguments.
 * @return array Modified arguments.
 */
function infinity_woocommerce_cross_sell_products_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
}
add_filter( 'woocommerce_cross_sells_columns', 'infinity_woocommerce_cross_sell_products_args' );

/**
 * Customize WooCommerce breadcrumb defaults.
 *
 * @since 1.0.0
 * @param array $defaults Breadcrumb defaults.
 * @return array Modified breadcrumb defaults.
 */
function infinity_woocommerce_breadcrumb_defaults( $defaults ) {
	$defaults['delimiter']   = '<span class="breadcrumb-separator"> / </span>';
	$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'infinity' ) . '">';
	$defaults['wrap_after']  = '</nav>';
	$defaults['before']      = '<span class="breadcrumb-item">';
	$defaults['after']       = '</span>';
	$defaults['home']        = esc_html__( 'Home', 'infinity' );
	return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'infinity_woocommerce_breadcrumb_defaults' );

/**
 * Add wrapper div to WooCommerce content.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_woocommerce_wrapper_start() {
	echo '<div id="primary" class="content-area">';
	echo '<main id="main" class="site-main" role="main">';
}
add_action( 'woocommerce_before_main_content', 'infinity_woocommerce_wrapper_start', 10 );

/**
 * Close wrapper div for WooCommerce content.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_woocommerce_wrapper_end() {
	echo '</main>';
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'infinity_woocommerce_wrapper_end', 10 );

/**
 * Remove default WooCommerce wrappers.
 *
 * @since 1.0.0
 * @return void
 */
function infinity_remove_woocommerce_wrappers() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
}
add_action( 'init', 'infinity_remove_woocommerce_wrappers' );

/**
 * Customize add to cart button text for archive pages.
 *
 * @since 1.0.0
 * @param string $text Button text.
 * @return string Modified button text.
 */
function infinity_woocommerce_add_to_cart_text( $text ) {
	global $product;

	if ( $product ) {
		$product_type = $product->get_type();

		switch ( $product_type ) {
			case 'simple':
				return esc_html__( 'Add to cart', 'infinity' );
			case 'variable':
				return esc_html__( 'Select options', 'infinity' );
			case 'grouped':
				return esc_html__( 'View products', 'infinity' );
			case 'external':
				return esc_html__( 'Buy product', 'infinity' );
			default:
				return $text;
		}
	}

	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'infinity_woocommerce_add_to_cart_text' );
