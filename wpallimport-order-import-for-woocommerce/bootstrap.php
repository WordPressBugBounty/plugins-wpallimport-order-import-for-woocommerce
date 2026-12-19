<?php
/** Dependency checks work before the order plugin class exists. GPL-2.0-or-later. */
if (!defined('ABSPATH')) {
    return;
}

function pmwoi_product_update_required() {
    return defined('PMWI_EDITION') && PMWI_EDITION === 'free'
        && defined('PMWI_FREE_VERSION') && version_compare(PMWI_FREE_VERSION, '2.0.0', '<');
}

function pmwoi_required_core() {
    return defined('PMXI_EDITION') && PMXI_EDITION === 'paid' ? array('WP All Import Pro', '6.1.0') : array('WP All Import', '4.2.0');
}

// Older cores read order data only from the paid add-on, so runs on them write empty orders. Pre-releases of the floor version already have the order engine.
function pmwoi_core_update_required() {
    list(, $version) = pmwoi_required_core();
    return defined('PMXI_EDITION') && in_array(PMXI_EDITION, array('free', 'paid'), true)
        && defined('PMXI_VERSION') && version_compare(PMXI_VERSION, $version . '-beta', '<');
}

function pmwoi_core_update_message() {
    list($core, $version) = pmwoi_required_core();
    /* translators: 1: WP All Import or WP All Import Pro, 2: version number */
    return sprintf(__('%1$s must be updated to version %2$s or later to import orders.', 'wpallimport-order-import-for-woocommerce'), $core, $version);
}

function pmwoi_update_required_message() {
    if (pmwoi_product_update_required()) {
        return pmwoi_product_update_message();
    }
    return pmwoi_core_update_required() ? pmwoi_core_update_message() : '';
}

function pmwoi_boot() {
    // The old all-in-one owns orders; this plugin stands aside silently.
    if (defined('PMWOI_BOOTED') || (defined('PMWI_EDITION') && PMWI_EDITION === 'paid')) {
        return;
    }
    if (pmwoi_product_update_required() || pmwoi_core_update_required()) {
        // Keep saved order runs and screens out of the old product adapter and old cores.
        // These dependency callbacks do not load the order engine.
        add_action('pmxi_before_xml_import', 'pmwoi_refuse_import_needing_update', 0);
        foreach (array('pmxi_extend_options_main', 'pmxi_options_tab', 'pmxi_confirm_data_to_import') as $hook) {
            add_action($hook, 'pmwoi_refuse_screen_needing_update', 0, 2);
        }
        add_action('admin_init', 'pmwoi_redirect_manage_screen_needing_update', 0);
    }
    if (pmwoi_product_update_required() || pmwoi_core_update_required()
        || !class_exists('PMXI_Plugin') || !class_exists('WooCommerce')) {
        add_action('admin_notices', 'pmwoi_dependency_notice');
        return;
    }
    spl_autoload_register(function ($class) {
        $prefix = 'wpai_woocommerce_order_add_on\\';
        if (strpos($class, $prefix) === 0) {
            $file = PMWOI_ROOT_DIR . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        } else {
            $classes = array('PMWOI_Plugin' => 'classes/plugin.php', 'PMWOI_Import_Record' => 'models/import/record.php', 'PMWOI_Admin_Import' => 'controllers/admin/import.php');
            $file = isset($classes[$class]) ? PMWOI_ROOT_DIR . '/' . $classes[$class] : '';
        }
        if ($file && is_file($file)) {
            require_once $file;
        }
    });
    define('PMWOI_EDITION', 'free');
    PMWOI_Plugin::getInstance();
    define('PMWOI_BOOTED', true);
}

function pmwoi_dependency_notice() {
    if (defined('PMWOI_BOOTED') || (defined('PMWI_EDITION') && PMWI_EDITION === 'paid')
        || !current_user_can('activate_plugins')) {
        return;
    }
    $notices = array();
    if (pmwoi_product_update_required()) {
        $notices[] = array(
            'message' => pmwoi_product_update_message(),
        );
    }
    if (pmwoi_core_update_required()) {
        list($core) = pmwoi_required_core();
        $notices[] = array(
            'message' => pmwoi_core_update_message(),
            'url' => admin_url('plugins.php?plugin_status=upgrade'),
            /* translators: %s: WP All Import or WP All Import Pro */
            'label' => sprintf(__('Update %s', 'wpallimport-order-import-for-woocommerce'), $core),
        );
    }
    if (!class_exists('PMXI_Plugin')) {
        $notices[] = array(
            'message' => __('WP All Import must be installed and activated to import orders.', 'wpallimport-order-import-for-woocommerce'),
            'url' => admin_url('plugin-install.php?tab=search&type=term&s=wp-all-import'),
            'label' => __('Install WP All Import', 'wpallimport-order-import-for-woocommerce'),
        );
    }
    if (!class_exists('WooCommerce')) {
        $notices[] = array(
            'message' => __('WooCommerce must be installed and activated to import orders.', 'wpallimport-order-import-for-woocommerce'),
            'url' => admin_url('plugin-install.php?tab=search&type=term&s=woocommerce'),
            'label' => __('Install WooCommerce', 'wpallimport-order-import-for-woocommerce'),
        );
    }
    foreach ($notices as $notice) {
        echo '<div class="notice notice-error"><p><strong>' . esc_html__('WP All Import - Order Import for WooCommerce', 'wpallimport-order-import-for-woocommerce') . ':</strong> ' . esc_html($notice['message']);
        if (isset($notice['url'])) {
            echo ' <a href="' . esc_url($notice['url']) . '">' . esc_html($notice['label']) . '</a>';
        }
        echo '</p></div>';
    }
}

function pmwoi_product_update_message() {
    return __('WP All Import - Product Import for WooCommerce must be updated to version 2.0.0 or later to import orders. Before 2.0.0 it is listed on the Plugins screen as WP All Import - WooCommerce Add-On.', 'wpallimport-order-import-for-woocommerce');
}

function pmwoi_refuse_import_needing_update($import_id) {
    $message = pmwoi_update_required_message();
    if ($message === '' || !class_exists('PMXI_Import_Record')) {
        return;
    }
    $import = new PMXI_Import_Record();
    $import->getById($import_id);
    if (!$import->isEmpty() && ($import->options['custom_type'] ?? '') === 'shop_order') {
        // Release the run as the companion installer does, so it can be retried.
        $import->set(array('executing' => 0, 'processing' => 0, 'triggered' => 0))->update();
        wp_die(esc_html($message));
    }
}

// WP All Import renders its screens on admin_init and the template refusal fires halfway through, so a saved order import's screens send the user back to Manage Imports first, where the requirement notice shows.
function pmwoi_redirect_manage_screen_needing_update() {
    // phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only routing on WP All Import's own screen links.
    $page = isset($_GET['page']) && is_scalar($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    $action = isset($_GET['action']) && is_scalar($_GET['action']) ? sanitize_key(wp_unslash($_GET['action'])) : '';
    $id = isset($_GET['id']) && is_scalar($_GET['id']) ? absint($_GET['id']) : 0;
    // phpcs:enable WordPress.Security.NonceVerification.Recommended
    if ($page !== 'pmxi-admin-manage' || !in_array($action, array('edit', 'options'), true) || $id === 0
        || wp_doing_ajax() || pmwoi_update_required_message() === '' || !class_exists('PMXI_Import_Record')) {
        return;
    }
    $import = new PMXI_Import_Record();
    $import->getById($id);
    if ($import->isEmpty() || ($import->options['custom_type'] ?? '') !== 'shop_order') {
        return;
    }
    wp_safe_redirect(admin_url('admin.php?page=pmxi-admin-manage'));
    exit;
}

function pmwoi_refuse_screen_needing_update($entry, $post = array()) {
    $message = pmwoi_update_required_message();
    if ($message !== '' && ($entry === 'shop_order' || ($post['custom_type'] ?? '') === 'shop_order')) {
        wp_die(esc_html($message));
    }
}
