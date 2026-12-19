<?php
/** The included core missing-records view expects its controller context. GPL-2.0-or-later. */
class PMWOI_Admin_Import {
    protected $errors;
    protected $baseUrl;
    public function __construct() {
        $this->errors = new WP_Error();
        $this->baseUrl = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : admin_url('admin.php');
    }
    public function options($isWizard, $post) {
    // Same legacy meta-key lookup as 4.0.8's order controller.
    $existing_meta_keys = array();
    $hide_fields = array('_wp_page_template', '_edit_lock', '_edit_last', '_wp_trash_meta_status', '_wp_trash_meta_time');
    foreach (get_posts(array('post_type' => 'shop_order')) as $record) {
        foreach (get_post_meta($record->ID, '') as $key => $value) {
            if (!in_array($key, $existing_meta_keys) && !in_array($key, $hide_fields)) {
                $existing_meta_keys[] = $key;
            }
        }
    }
    // Core's admin.js reads this global for the custom field autocomplete.
    wp_add_inline_script('pmwoi-admin', 'var __META_KEYS = ' . wp_json_encode($existing_meta_keys) . ';', 'before');
    include PMWOI_ROOT_DIR . '/views/admin/import/options.php';
    }
}
