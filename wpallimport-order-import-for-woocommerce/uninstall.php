<?php
/** Removes the options this plugin creates. GPL-2.0-or-later. */
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('wp_all_import_woocommerce_order_addon_db_version');

global $wpdb;
// Per-import scratch options; each import run recreates its own.
$pmwoi_options = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off uninstall lookup by prefix.
    $wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
        $wpdb->esc_like('wp_all_import_previously_updated_order_') . '%'
    )
);
foreach ($pmwoi_options as $pmwoi_option) {
    delete_option($pmwoi_option);
}
