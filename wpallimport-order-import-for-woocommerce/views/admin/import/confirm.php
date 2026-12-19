<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<?php if($post['custom_type'] == 'shop_order'): ?>
<ul style="padding-left: 35px;">
    <?php if ( $post['is_update_status']): ?>
        <li> <?php esc_html_e('Order status', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_excerpt']): ?>
        <li> <?php esc_html_e('Customer Note', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_dates']): ?>
        <li> <?php esc_html_e('Dates', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_billing_details']): ?>
        <li> <?php esc_html_e('Billing Details', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_shipping_details']): ?>
        <li> <?php esc_html_e('Shipping Details', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_payment']): ?>
        <li> <?php esc_html_e('Payment Details', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
<?php do_action('pmwoi_order_confirm_options', $post, 'is_update_notes'); ?>

    <?php if ( $post['is_update_products']): ?>
        <li>
            <?php
            switch($post['update_products_logic']){
                case 'full_update':
                    esc_html_e('Update all products', 'wpallimport-order-import-for-woocommerce');
                    break;
                case 'add_new':
                    esc_html_e('Don\'t touch existing products, append new products', 'wpallimport-order-import-for-woocommerce');
                    break;
            } ?>
        </li>
    <?php endif; ?>
    <?php if ( $post['is_update_fees']): ?>
        <li> <?php esc_html_e('Fees Items', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_coupons']): ?>
        <li> <?php esc_html_e('Coupon Items', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_shipping']): ?>
        <li> <?php esc_html_e('Shipping Items', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( $post['is_update_taxes']): ?>
        <li> <?php esc_html_e('Tax Items', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
<?php do_action('pmwoi_order_confirm_options', $post, 'is_update_refunds'); ?>

    <?php if ( $post['is_update_total']): ?>
        <li> <?php esc_html_e('Order Total', 'wpallimport-order-import-for-woocommerce'); ?></li>
    <?php endif; ?>
    <?php if ( ! empty($post['is_update_acf'])): ?>
        <li>
            <?php
            switch($post['update_acf_logic']){
                case 'full_update':
                    esc_html_e('All advanced custom fields', 'wpallimport-order-import-for-woocommerce');
                    break;
                case 'mapped':
                    esc_html_e('Only ACF presented in import options', 'wpallimport-order-import-for-woocommerce');
                    break;
                case 'only':
                    /* translators: %s: comma-separated list of field names */ echo esc_html(sprintf(__('Only these ACF : %s', 'wpallimport-order-import-for-woocommerce'), $post['acf_only_list']));
                    break;
                case 'all_except':
                    /* translators: %s: comma-separated list of field names */ echo esc_html(sprintf(__('All ACF except these: %s', 'wpallimport-order-import-for-woocommerce'), $post['acf_except_list']));
                    break;
            } ?>
        </li>
    <?php endif; ?>
    <?php if ( ! empty($post['is_update_custom_fields'])): ?>
        <li>
            <?php
            switch($post['update_custom_fields_logic']){
                case 'full_update':
                    esc_html_e('All custom fields', 'wpallimport-order-import-for-woocommerce');
                    break;
                case 'only':
                    /* translators: %s: comma-separated list of field names */ echo esc_html(sprintf(__('Only these custom fields : %s', 'wpallimport-order-import-for-woocommerce'), $post['custom_fields_only_list']));
                    break;
                case 'all_except':
                    /* translators: %s: comma-separated list of field names */ echo esc_html(sprintf(__('All custom fields except these: %s', 'wpallimport-order-import-for-woocommerce'), $post['custom_fields_except_list']));
                    break;
            } ?>
        </li>
    <?php endif; ?>
</ul>
<?php endif;
