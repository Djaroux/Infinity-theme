<?php
/**
 * Infinity 2025 - Functions
 * Point d'entrée principal du thème
 *
 * @package Infinity
 * @since 1.0.0
 */

// Ne pas accéder directement à ce fichier
if (!defined('ABSPATH')) {
    exit;
}

// Charger les constantes
require_once get_template_directory() . '/config/constants.php';

// Charger Composer autoload
if (file_exists(INFINITY_DIR . '/vendor/autoload.php')) {
    require_once INFINITY_DIR . '/vendor/autoload.php';
}

// ========== Setup du thème ==========
require_once INFINITY_DIR . '/inc/setup/theme-supports.php';
require_once INFINITY_DIR . '/inc/setup/enqueue.php';
require_once INFINITY_DIR . '/inc/setup/menus.php';

// ========== Utilitaires ==========
require_once INFINITY_DIR . '/inc/utilities/helpers.php';
require_once INFINITY_DIR . '/inc/utilities/sanitize.php';
require_once INFINITY_DIR . '/inc/utilities/template-tags.php';

// ========== Features ==========
require_once INFINITY_DIR . '/inc/features/custom-post-types.php';
require_once INFINITY_DIR . '/inc/features/taxonomies.php';
require_once INFINITY_DIR . '/inc/features/widgets.php';

// ========== Intégrations ==========
require_once INFINITY_DIR . '/inc/integrations/gutenberg.php';
require_once INFINITY_DIR . '/inc/integrations/elementor.php';

// Charger WooCommerce uniquement si actif
if (class_exists('WooCommerce')) {
    require_once INFINITY_DIR . '/inc/integrations/woocommerce.php';
}

// ========== Admin ==========
if (is_admin()) {
    require_once INFINITY_DIR . '/inc/admin/customizer.php';
    require_once INFINITY_DIR . '/inc/admin/theme-options.php';
}
