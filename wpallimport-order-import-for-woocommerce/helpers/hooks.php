<?php
/** WP All Import integration. GPL-2.0-or-later. */
if (!defined('ABSPATH')) {
    exit;
}
// Core merges each add-on's defaults with +, so another plugin's shorter pmwi_order block can win.
function pmwoi_with_default_options($post) {
    $defaults = PMWOI_Plugin::get_default_import_options();
    $post = (array) $post + $defaults;
    $post['pmwi_order'] = (is_array($post['pmwi_order']) ? $post['pmwi_order'] : array()) + $defaults['pmwi_order'];
    return $post;
}
function pmwoi_template($entry, $post = array()) {
    if ($entry === 'shop_order') {
        pmwoi_admin_assets();
        $post = pmwoi_with_default_options($post);
        include PMWOI_ROOT_DIR . '/views/admin/import/shop_order/index.php';
    }
}
function pmwoi_options($isWizard, $post) {
    if ($post['custom_type'] !== 'shop_order') {
        return;
    }
    pmwoi_admin_assets();
    (new PMWOI_Admin_Import())->options($isWizard, pmwoi_with_default_options($post));
}
function pmwoi_confirm($isWizard, $post) {
    if ($post['custom_type'] === 'shop_order') {
        pmwoi_admin_assets();
        $post = pmwoi_with_default_options($post);
        include PMWOI_ROOT_DIR . '/views/admin/import/confirm.php';
    }
}
function pmwoi_template_sections($sections, $type) {
    return $type === 'shop_order' ? array('main', 'cf') : $sections;
}
function pmwoi_options_sections($sections, $type) {
    return $type === 'shop_order' ? array('settings') : $sections;
}
function pmwoi_confirm_sections($sections, $type) {
    return $type === 'shop_order' ? array() : $sections;
}
function pmwoi_save_options($post) {
    if (($post['custom_type'] ?? '') === 'shop_order') {
        foreach (array('products', 'manual_products', 'taxes', 'refunds', 'notes') as $key) {
            if (isset($post['pmwi_order'][$key])) {
                $post['pmwi_order'][$key] = pmwoi_decode_mapping($post['pmwi_order'][$key]);
            }
        }
    }
    return $post;
}
function pmwoi_encode_mapping($value) {
    return is_array($value) ? wp_json_encode($value) : $value;
}

/** Hidden mapping fields carry JSON; forms rendered before the switch carry serialize(). */
function pmwoi_decode_mapping($value) {
    if (!is_string($value)) {
        return pmwoi_sanitize_mapping($value);
    }
    $decoded = json_decode($value, true);
    if (is_array($decoded)) {
        return pmwoi_sanitize_mapping($decoded);
    }
    if (is_serialized($value)) {
        // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize -- legacy forms only; objects are refused.
        $decoded = unserialize(trim($value), array('allowed_classes' => false));
        return is_array($decoded) ? pmwoi_sanitize_mapping($decoded) : array();
    }
    return $value;
}

/** Mapping values are templates with markup and functions, so only the shape is enforced. */
function pmwoi_sanitize_mapping($value) {
    if (is_array($value)) {
        $clean = array();
        foreach ($value as $key => $item) {
            $item = pmwoi_sanitize_mapping($item);
            if ($item !== null) {
                $clean[is_int($key) ? $key : sanitize_text_field($key)] = $item;
            }
        }
        return $clean;
    }
    return is_scalar($value) ? $value : null;
}

function pmwoi_article_data($articleData, $import, $post_to_update) {
    if (!empty($articleData['post_type']) && $articleData['post_type'] === 'shop_order' && !empty($post_to_update)) {
        $articleData['post_status'] = $post_to_update->post_status;
    }
    return $articleData;
}
function pmwoi_pro_notice($context) {
    if (apply_filters('pmwoi_is_show_pro_notice', true, $context)) {
        $message = $context === 'refunds' ? __('Upgrade to the WooCommerce Import Add-On Pro to import refunds', 'wpallimport-order-import-for-woocommerce') : __('Upgrade to the WooCommerce Import Add-On Pro to import order notes', 'wpallimport-order-import-for-woocommerce');
        echo '<div class="pmwoi-free-edition-notice pmwoi-free-edition-notice-' . esc_attr($context) . '">';
        echo '<a href="' . esc_url('https://www.wpallimport.com/woocommerce-product-import/') . '" target="_blank" class="pmwoi-upgrade-link">' . esc_html($message) . '</a>';
        echo '<p>' . esc_html__('If you already own it, ensure it\'s installed and activated.', 'wpallimport-order-import-for-woocommerce') . '</p></div>';
    }
}
function pmwoi_admin_assets() {
    // The product add-on's legacy controller can enqueue its shared script on an
    // order screen. Let this order-only copy register the handlers once.
    wp_dequeue_script('pmwi-admin-script');
    wp_enqueue_script('pmwoi-admin', PMWOI_ROOT_URL . '/static/js/admin.js', array('jquery', 'jquery-ui-datepicker', 'pmxi-admin-script'), PMWOI_VERSION, false);
    wp_enqueue_style('pmwoi-admin', PMWOI_ROOT_URL . '/static/css/admin.css', array(), PMWOI_VERSION);
    wp_enqueue_style('pmwoi-admin-wp', PMWOI_ROOT_URL . '/static/css/admin-wp-3.8.css', array('pmwoi-admin'), PMWOI_VERSION);
    wp_enqueue_style('pmwoi-woo', WC()->plugin_url() . '/assets/css/admin.css', array(), WC()->version);
}

function pmwoi_admin_footer() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page check.
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if (in_array($page, array('pmxi-admin-import', 'pmxi-admin-manage'), true)) {
        wp_dequeue_script('wc-admin-meta-boxes');
    }
}

/** Keep existing paid mappings when Step 3 is saved with only the free forms. */
function pmwoi_preserve_paid_settings($post) {
    foreach ($post['pmwi_order'] as $key => $value) {
        $context = null;
        if ($key === 'refunds' || strpos($key, 'refunds_') === 0 || strpos($key, 'order_refund_') === 0) {
            $context = 'refunds';
        } elseif (($key === 'notes' || strpos($key, 'notes_') === 0) && $key !== 'notes_add_auto_order_status_notes') {
            $context = 'notes';
        }
        if ($context && apply_filters('pmwoi_is_show_pro_notice', true, $context)) {
            echo '<input type="hidden" name="pmwi_order[' . esc_attr($key) . ']" value="' . esc_attr(pmwoi_encode_mapping($value)) . '" />';
        }
    }
}

/** The order-only part of 4.0.8's before-import housekeeping. */
function pmwoi_before_xml_import($import_id) {
    delete_option('wp_all_import_previously_updated_order_' . $import_id);
}
/** The order-only part of 4.0.8's post-type labels. */
function pmwoi_custom_types($types) {
    if (!empty($types['shop_order'])) {
        $types['shop_order']->labels->name = __('WooCommerce Orders', 'wpallimport-order-import-for-woocommerce');
    }
    unset($types['shop_order_refund']);
    return $types;
}
