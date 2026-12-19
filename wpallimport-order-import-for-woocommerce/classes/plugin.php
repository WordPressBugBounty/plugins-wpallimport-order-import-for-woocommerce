<?php
/** Order integration for WP All Import. GPL-2.0-or-later. */
if (!defined('ABSPATH')) {
    exit;
}
final class PMWOI_Plugin {
    const FILE = PMWOI_ROOT_DIR . '/wpallimport-order-import-for-woocommerce.php';
    const ROOT_DIR = PMWOI_ROOT_DIR;
    const ROOT_URL = PMWOI_ROOT_URL;
    const PREFIX = PMWOI_PREFIX;
    const TEXT_DOMAIN = 'wpallimport-order-import-for-woocommerce';
    private static $instance;

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function get_default_import_options() {
        return require PMWOI_ROOT_DIR . '/config/defaults.php';
    }

    private function __construct() {
        require_once PMWOI_ROOT_DIR . '/helpers/pmwoi_section_closed_class.php';
        require_once PMWOI_ROOT_DIR . '/helpers/hooks.php';
        add_action('pmxi_extend_options_main', 'pmwoi_template', 20, 2);
        add_action('pmxi_options_tab', 'pmwoi_options', 20, 2);
        add_action('pmxi_confirm_data_to_import', 'pmwoi_confirm', 20, 2);
        add_filter('pmxi_visible_template_sections', 'pmwoi_template_sections', 10, 2);
        add_filter('pmxi_visible_options_sections', 'pmwoi_options_sections', 10, 2);
        add_filter('pmxi_visible_confirm_sections', 'pmwoi_confirm_sections', 10, 2);
        add_action('pmxi_before_xml_import', 'pmwoi_before_xml_import');
        add_filter('pmxi_custom_types', 'pmwoi_custom_types');
        add_filter('pmxi_save_options', 'pmwoi_save_options');
        add_filter('pmxi_article_data', 'pmwoi_article_data', 10, 3);
        add_action('admin_footer', 'pmwoi_admin_footer');
        require_once PMWOI_ROOT_DIR . '/classes/migration.php';
        $migration = new PMWOI_Migration();
        // Cron/CLI have no admin_init; a late SDK include can happen after it.
        // Finish before PMWOI_BOOTED lets the installer admit the operation.
        $migration->migrate_options();
        // Keep the released admin hook, ahead of the product marker update.
        add_action('admin_init', array($migration, 'migrate_options'), 9);
        add_action('admin_init', array($migration, 'adminInit'));
    }
}
