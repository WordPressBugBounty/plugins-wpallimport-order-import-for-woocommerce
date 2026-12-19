<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wpallimport-collapsed <?php echo esc_attr(pmwoi_section_closed_class('order-items', $post)); ?>">
 <div class="wpallimport-content-section">
  <div class="wpallimport-collapsed-header"><h3><?php esc_html_e('Order Items','wpallimport-order-import-for-woocommerce'); ?></h3></div>
  <div class="wpallimport-collapsed-content" style="padding:0;"><div class="wpallimport-collapsed-content-inner">
   <table class="form-table" style="max-width:none;"><tr><td colspan="3">
    <div class="postbox woocommerce-order-data" id="woocommerce-product-data"><div class="clear"></div>
     <div><div class="panel-wrap product_data" style="min-height:295px;">
      <?php $tabs = apply_filters('pmwoi_order_item_tabs', array(
       'products' => array('label' => __('Products', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/_tabs/_order_item_products.php'),
       'fees' => array('label' => __('Fees', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/_tabs/_order_item_fees.php'),
       'coupons' => array('label' => __('Coupons', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/_tabs/_order_item_coupons.php'),
       'shipping' => array('label' => __('Shipping', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/_tabs/_order_item_shipping.php'),
       'refunds' => array('label' => __('Refunds', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/refunds-upsell.php'),
       'total' => array('label' => __('Total', 'wpallimport-order-import-for-woocommerce'), 'view' => __DIR__ . '/_tabs/_order_total.php'),
      )); ?>
      <ul class="product_data_tabs wc-tabs shop_order_tabs">
       <?php foreach ($tabs as $key => $tab): ?>
        <li class="woocommerce-order-<?php echo esc_attr($key); ?>-data <?php echo $key === 'products' ? 'active' : ''; ?>">
         <a href="javascript:void(0);" rel="order_<?php echo esc_attr($key); ?>"><?php echo esc_html($tab['label']); ?></a>
        </li>
       <?php endforeach; ?>
      </ul>
      <?php foreach ($tabs as $tab) { include $tab['view']; } ?>
     </div></div>
    </div><div class="clear"></div>
   </td></tr></table>
  </div></div>
 </div>
</div>
