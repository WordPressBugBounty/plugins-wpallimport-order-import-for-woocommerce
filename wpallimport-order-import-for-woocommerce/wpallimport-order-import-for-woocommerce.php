<?php
/**
 * Plugin Name: WP All Import - Order Import for WooCommerce
 * Plugin URI: https://www.wpallimport.com/
 * Description: Import WooCommerce orders from CSV, XML and Excel with WP All Import. Refunds and order notes require the WooCommerce Import Add-On Pro.
 * Version: 1.0.0
 * Author: Soflyy
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpallimport-order-import-for-woocommerce
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 7.0
 * WC tested up to: 11.2
 *
 * Copyright (c) Soflyy. Distributed under the GNU General Public License v2 or later.
 */
if (!defined('ABSPATH')) {
    exit;
}
if (defined('PMWOI_ROOT_DIR')) {
    return;
}
define('PMWOI_VERSION', '1.0.0');
define('PMWOI_ROOT_DIR', __DIR__);
define('PMWOI_ROOT_URL', rtrim(plugin_dir_url(__FILE__), '/'));
define('PMWOI_PREFIX', 'pmwoi_');

require_once PMWOI_ROOT_DIR . '/bootstrap.php';
// The installer may include a freshly installed copy after plugins_loaded.
if (did_action('plugins_loaded')) {
    pmwoi_boot();
} else {
    add_action('plugins_loaded', 'pmwoi_boot');
}
add_action('before_woocommerce_init', function () {
    if (class_exists('Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});
