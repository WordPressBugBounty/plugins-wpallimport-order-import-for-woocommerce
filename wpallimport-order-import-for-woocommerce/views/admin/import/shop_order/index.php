<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!-- Order Details Section -->

<?php include( 'order_details_section.php' ); ?>

<!-- Billing & Shipping Details Section -->

<?php include( 'order_bs_section.php' ); ?>

<!-- Order Items Section -->

<?php include( 'order_items_section.php' ); ?>

<!-- Order Notes Section -->

<?php do_action('pmwoi_order_sections', $post); pmwoi_pro_notice('notes'); ?>

<input type="hidden" name="woo_add_on_version" value="<?php echo esc_attr(PMWOI_VERSION); ?>"/>

<?php pmwoi_preserve_paid_settings($post); ?>
