<?php
/** Saved order settings conversion copied from the Woo Import add-on 4.0.8. */
if (!defined('ABSPATH')) {
    exit;
}
final class PMWOI_Migration {
    private static $converted_imports = array();

    public function migrate_options(){

			$installed_ver = get_option( "wp_all_import_woocommerce_addon_db_version" );

			// The product plugin owns the legacy marker. Our completion flag prevents
			// repeating the conversion when product is absent or migrates later.
			if ( get_option('wp_all_import_woocommerce_order_addon_db_version') === '4.0.0-beta-1.0'
				|| version_compare((string) $installed_ver, '4.0.0-beta-1.0', '>=')
				|| ! class_exists( 'PMXI_Plugin' ) ) return true;

			// WP All Import loads its models only for admin, scheduled and CLI requests; admin_init retries.
			if ( ! class_exists( 'PMXI_Import_List' ) || ! class_exists( 'PMXI_Template_List' ) ) return false;

			$imports   = new PMXI_Import_List();

			$templates = new PMXI_Template_List();

			foreach ($imports->setColumns($imports->getTable() . '.*')->getBy(array('id !=' => ''))->convertRecords() as $imp){
				$imp->getById($imp->id);
				if ( ! $imp->isEmpty() && ! self::is_current_format($imp->options) ){
					$options = $imp->options;
					$this->migrate($options, $installed_ver);
                    if ($options !== $imp->options) {
                        self::$converted_imports[$imp->id] = array($imp->options, $options);
                    }
					$imp->set(array(
						'options' => $options
					))->update();
				}
			}

			foreach ($templates->setColumns($templates->getTable() . '.*')->getBy(array('id !=' => ''))->convertRecords() as $tpl){
				$tpl->getById($tpl->id);
				if ( ! $tpl->isEmpty() && ! self::is_current_format($tpl->options) ) {
					$options = ( empty($tpl->options) ) ? array() : $tpl->options;
					$this->migrate($options, $installed_ver);
					$tpl->set(array(
						'options' => $options
					))->update();
				}
			}
			update_option( 'wp_all_import_woocommerce_order_addon_db_version', '4.0.0-beta-1.0' );
		}

    // 3.x never saved these keys, so their presence means the mapping is already 4.x even when the product marker is missing.
    private static function is_current_format($options) {
        $order = is_array($options) && isset($options['pmwi_order']) && is_array($options['pmwi_order']) ? $options['pmwi_order'] : array();
        foreach (array('refunds', 'product_items', 'order_total_amount') as $key) {
            if (array_key_exists($key, $order)) {
                return true;
            }
        }
        return false;
    }

    /** Refresh a run's record loaded before a late installation, without converting twice. */
    public static function refresh_options($options, $import_id) {
        if (isset(self::$converted_imports[$import_id])) {
            list($before, $after) = self::$converted_imports[$import_id];
            foreach (($after['pmwi_order'] ?? array()) as $key => $value) {
                $had_key = array_key_exists($key, $before['pmwi_order'] ?? array());
                if ((!$had_key || $before['pmwi_order'][$key] !== $value)
                    && (!array_key_exists($key, $options['pmwi_order'] ?? array())
                        || ($had_key && $options['pmwi_order'][$key] === $before['pmwi_order'][$key]))) {
                    $options['pmwi_order'][$key] = $value;
                }
            }
        }
        return $options;
    }

    private function migrate(&$options, $version) {
            if ( version_compare($version, '4.0.0-beta-1.0') < 0  ) {
                if (!empty($options['pmwi_order']['order_refund_reason'])) {
                    $options['pmwi_order']['refunds'] = [];
                    $options['pmwi_order']['refunds'][] = [
                        'full_reason' => $options['pmwi_order']['order_refund_reason'],
                        'full_date' => $options['pmwi_order']['order_refund_date']
                    ];
                }
                if (!empty($options['pmwi_order']['order_total_xpath'])) {
                    $options['pmwi_order']['order_total_amount'] = $options['pmwi_order']['order_total_xpath'];
                }
                if (!empty($options['pmwi_order']['taxes'][0]['tax_amount'])) {
                    $options['pmwi_order']['order_total_tax_amount'] = $options['pmwi_order']['taxes'][0]['tax_amount'];
                }
                if (!empty($options['pmwi_order']['taxes'][0]['shipping_tax_amount'])) {
                    if ($options['pmwi_order']['taxes'][0]['tax_code'] == 'xpath') {
                        $options['pmwi_order']['shipping'][0]['tax_rates'][0]['code'] = $options['pmwi_order']['taxes'][0]['tax_code_xpath'];
                    } else {
                        $options['pmwi_order']['shipping'][0]['tax_rates'][0]['code'] = $options['pmwi_order']['taxes'][0]['tax_code'];
                    }
                    $options['pmwi_order']['shipping'][0]['tax_rates'][0]['amount_per_unit'] = $options['pmwi_order']['taxes'][0]['shipping_tax_amount'];
                }
                if (!empty($options['pmwi_order']['taxes'][0]['tax_code'])) {
                    $options['pmwi_order']['fees'][0]['tax_rates'][0]['code'] = $options['pmwi_order']['taxes'][0]['tax_code'];
                }
                if (!empty($options['pmwi_order']['products_source']) && $options['pmwi_order']['products_source'] == 'existing') {
                    if (!empty($options['pmwi_order']['products'])) {
                        $options['pmwi_order']['product_items'][0]['unique_key'] = $options['pmwi_order']['products'][0]['unique_key'];
                        $options['pmwi_order']['product_items'][0]['sku'] = $options['pmwi_order']['products'][0]['sku'];
                        $options['pmwi_order']['product_items'][0]['price_per_unit'] = $options['pmwi_order']['products'][0]['price_per_unit'];
                        $options['pmwi_order']['product_items'][0]['qty'] = $options['pmwi_order']['products'][0]['qty'];
                        $tax_rates = [];
                        $tax_amounts = [];
                        foreach ($options['pmwi_order']['products'] as $product) {
                            if (!empty($product['tax_rates'])) {
                                foreach ($product['tax_rates'] as $tax_rate) {
                                    if ($tax_rate['calculate_logic'] == 'per_unit') {
                                        $tax_rates[] = $tax_rate['code'];
                                        $tax_amounts[] = $tax_rate['amount_per_unit'];
                                    }
                                }
                            }
                        }
                        $options['pmwi_order']['product_items'][0]['tax_rates'][0]['code'] = implode("|", $tax_rates);
                        $options['pmwi_order']['product_items'][0]['tax_rates'][0]['amount_per_unit'] = implode("|", $tax_amounts);
                    }
                }
                if (!empty($options['pmwi_order']['products_source']) && $options['pmwi_order']['products_source'] == 'new') {
                    if (!empty($options['pmwi_order']['manual_products'])) {
                        $options['pmwi_order']['product_items'][0]['unique_key'] = $options['pmwi_order']['manual_products'][0]['unique_key'];
                        $options['pmwi_order']['product_items'][0]['sku'] = $options['pmwi_order']['manual_products'][0]['sku'];
                        $options['pmwi_order']['product_items'][0]['price_per_unit'] = $options['pmwi_order']['manual_products'][0]['price_per_unit'];
                        $options['pmwi_order']['product_items'][0]['qty'] = $options['pmwi_order']['manual_products'][0]['qty'];
                        $tax_rates = [];
                        $tax_amounts = [];
                        foreach ($options['pmwi_order']['manual_products'] as $product) {
                            if (!empty($product['tax_rates'])) {
                                foreach ($product['tax_rates'] as $tax_rate) {
                                    if ($tax_rate['calculate_logic'] == 'per_unit') {
                                        $tax_rates[] = $tax_rate['code'];
                                        $tax_amounts[] = $tax_rate['amount_per_unit'];
                                    }
                                }
                            }
                        }
                        $options['pmwi_order']['product_items'][0]['tax_rates'][0]['code'] = implode("|", $tax_rates);
                        $options['pmwi_order']['product_items'][0]['tax_rates'][0]['amount_per_unit'] = implode("|", $tax_amounts);
                    }
                }
            }
    }

    /** Warn on Manage Imports about order imports saved by Woo Import add-on 3.3.7 or older. */
    public function adminInit() {
        $input = new PMXI_Input();
        if ('pmxi-admin-manage' !== strtolower((string) $input->getpost('page', ''))) {
            return;
        }

        global $wpdb;
        $version_key = 's:18:"woo_add_on_version";';
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $ids = $wpdb->get_col($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}pmxi_imports WHERE options LIKE %s AND ((options LIKE %s AND (options LIKE %s OR options LIKE %s)) OR options NOT LIKE %s)",
            '%' . $wpdb->esc_like('s:11:"custom_type";s:10:"shop_order";') . '%',
            '%' . $wpdb->esc_like($version_key) . '%',
            '%' . $wpdb->esc_like($version_key . 's:5:"3.3.6";') . '%',
            '%' . $wpdb->esc_like($version_key . 's:5:"3.3.7";') . '%',
            '%' . $wpdb->esc_like($version_key) . '%'
        ));
        if (empty($ids)) {
            return;
        }

        $import_id = $input->get('id');
        $single = null !== $import_id;
        if ($single && !in_array(absint($import_id), array_map('absint', $ids), true)) {
            return;
        }

        // WP All Import releases before the current notice handling stored the dismissal under this name.
        $old_value = get_option('wpai_dismiss_warnings_wpai_woocommerce_addon_plugin_33857_notice_ignore', 'not-exists');
        if ('not-exists' !== $old_value && 'not-exists' === get_option('wpai_dismiss_warnings_wpai_woocommerce_addon_plugin_33857', 'not-exists')) {
            update_option('wpai_dismiss_warnings_wpai_woocommerce_addon_plugin_33857', $old_value, false);
        }

        $heading = $single
            ? __('This import was created with a previous version of the WooCommerce Import Add-On.', 'wpallimport-order-import-for-woocommerce')
            : __('You have WooCommerce order imports created with a previous version of the WooCommerce Import Add-On.', 'wpallimport-order-import-for-woocommerce');
        $body = $single
            ? __('The UI has been updated and while we have mapped your import settings over, some import configurations will result in different behavior. We highly recommend that you run this import in a testing environment to ensure orders are imported as expected before running it in production.', 'wpallimport-order-import-for-woocommerce')
            : __('The UI has been updated and while we have mapped your import settings over, some import configurations will result in different behavior. We highly recommend that you run these imports in a testing environment to ensure orders are imported as expected before running them in production.', 'wpallimport-order-import-for-woocommerce');
        $support = 'https://www.wpallimport.com/support/';
        $downloads = 'https://www.wpallimport.com/portal/downloads/';
        $help = wp_kses(sprintf(
            /* translators: 1: support page link, 2: downloads page link */
            esc_html__('We are available at %1$s if you encounter any issues. You can also download the previous version of the WooCommerce Import Add-On at %2$s.', 'wpallimport-order-import-for-woocommerce'),
            '<a target="_blank" href="' . esc_url($support) . '">' . esc_html($support) . '</a>',
            '<a target="_blank" href="' . esc_url($downloads) . '">' . esc_html($downloads) . '</a>'
        ), array('a' => array('target' => true, 'href' => true)));

        $notice = '<div id="wpai-wooco-beta-notice" rel="wpai_dismiss_warnings_wpai_woocommerce_addon_plugin_33857" style="padding-left:15px;padding-right:15px;margin:0 auto;"><span style="font-weight:600;font-size:14px;">'
            . esc_html($heading) . '</span><br/> ' . esc_html($body) . "<br/><br/>\n\n"
            . $help . "\n\n</div>\n";
        // Escaped piecewise: kses on the whole notice rewrites its style and <br/> markup.
        PMXI_Plugin::getInstance()->showDismissibleNotice($notice, 'wpai_woocommerce_addon_plugin_33857');
    }
}
