<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$custom_type = get_post_type_object( $post['custom_type'] );
// Check if $isWizard is defined
$isWizard = isset($isWizard) ? $isWizard : false;

// Set up $cpt_name for consistent labeling
if (!empty($post['custom_type'])){
    switch($post['custom_type']) {
        case 'product':
            $cpt_name = 'WooCommerce products';
            break;
        case 'shop_coupon':
            $cpt_name = 'WooCommerce coupons';
            break;
        case 'shop_order':
            $cpt_name = 'WooCommerce orders';
            break;
        default:
            if (in_array($post['custom_type'], ['post', 'page'])) {
                $cpt_name = 'WordPress ' . strtolower($custom_type->label);
            } else {
                $cpt_name = ( ! empty($custom_type)) ? strtolower($custom_type->label) : '';
            }
            break;
    }
}
else{
    $cpt_name = '';
}
?>
<div class="wpallimport-collapsed wpallimport-section">
	<div class="wpallimport-content-section">
		<div class="wpallimport-collapsed-header">
			<h3><?php /* translators: %s: post type label */ echo esc_html(sprintf(__('Configure how WP All Import will handle %s matching', 'wpallimport-order-import-for-woocommerce'), $custom_type->labels->name)); ?></h3>
		</div>
		<div class="wpallimport-collapsed-content" style="padding: 0;">
			<div class="wpallimport-collapsed-content-inner">
				<table class="form-table" style="max-width:none;">
					<tr>
						<td>
							<input type="hidden" name="duplicate_matching" value="<?php echo esc_attr($post['duplicate_matching']); ?>"/>
							<!-- First Radio Option: New Items Import -->
							<div>
								<label>
									<input type="radio" id="wizard_type_new" name="wizard_type" value="new" <?php echo ($post['wizard_type'] == 'new' || empty($post['wizard_type'])) ? 'checked="checked"' : ''; ?> class="switcher"/>
									<h4 style="margin: 0; display: inline-block; font-size: 14px;"><?php /* translators: %s: post type label */ echo esc_html(sprintf(__('Create new %s for each record in this import file', 'wpallimport-order-import-for-woocommerce'), $cpt_name)); ?></h4>
								</label>
							</div>
							<div class="wpallimport-wizard-description">
								<?php /* translators: %1$s: post type label, %2$s: post type label */ echo esc_html(sprintf(__('First run creates new %1$s. Re-running this import will update those same %2$s using the Unique Identifier.', 'wpallimport-order-import-for-woocommerce'), $cpt_name, $cpt_name)); ?>
							</div>
								<div class="switcher-target-wizard_type_new" <?php if ($post['wizard_type'] != 'new' && !empty($post['wizard_type'])) { ?> style="display: none;" <?php } ?>>
									<div class="wpallimport-wizard-content-wrapper">
										<div class="wpallimport-unique-key-wrapper" <?php if (!empty(PMXI_Plugin::$session->deligate)):?>style="display:none;"<?php endif; ?>>
											<label style="font-weight: bold;"><?php esc_html_e("Unique Identifier", "wpallimport-order-import-for-woocommerce"); ?></label>
											<input type="text" class="smaller-text wpallimport-unique-key-input" name="unique_key" value="<?php if ( ! $isWizard ) echo esc_attr($post['unique_key']); elseif ($post['tmp_unique_key']) echo esc_attr($post['unique_key']); ?>" <?php echo  ( ! $isWizard and ! empty($post['unique_key']) ) ? 'disabled="disabled"' : '' ?>/>

											<?php if ( $isWizard ): ?>
											<input type="hidden" name="tmp_unique_key" value="<?php echo ($post['unique_key']) ? esc_attr($post['unique_key']) : esc_attr($post['tmp_unique_key']); ?>"/>
											<a href="javascript:void(0);" class="wpallimport-auto-detect-unique-key"><?php esc_html_e('Auto-detect', 'wpallimport-order-import-for-woocommerce'); ?></a>
											<a href="#help" class="wpallimport-help" style="position: relative; top: -2px;" title="<?php /* translators: %s: post type label */ echo esc_attr(sprintf(__('Adjusting the Unique Identifier<br/><br/>If you run this import again with an updated file, the Unique Identifier allows WP All Import to correctly link the records in your updated file with the %s it will create right now. If multiple records in this import file have the same Unique Identifier, only the first will be created. The others will be detected as duplicates.<br/><br/>If you find that the autodetected Unique Identifier is not unique enough you can drag in any combination of elements. The Unique Identifier should be unique for each record in this import file, and should stay the same even if this import file is updated. Things like product IDs, titles, and SKUs are good Unique Identifiers because they probably won\'t change. Don\'t use a description or price, since that might later change.', 'wpallimport-order-import-for-woocommerce'), $custom_type->labels->name)); ?>">?</a>
											<?php else: ?>
												<?php if ( ! empty($post['unique_key']) ): ?>
												<a href="javascript:void(0);" class="wpallimport-change-unique-key"><?php esc_html_e('Edit', 'wpallimport-order-import-for-woocommerce'); ?></a>
												<div id="dialog-confirm" title="<?php esc_attr_e('Warning: Are you sure you want to edit the Unique Identifier?','wpallimport-order-import-for-woocommerce');?>" style="display:none;">
													<p><?php /* translators: %s: post type label */ echo esc_html(sprintf(__('It is recommended you delete all %s associated with this import before editing the unique identifier.', 'wpallimport-order-import-for-woocommerce'), strtolower($custom_type->labels->name))); ?></p>
													<p><?php /* translators: %1$s: post type label, %2$s: post type label */ echo esc_html(sprintf(__('Editing the unique identifier will dissociate all existing %1$s linked to this import. Future runs of the import will result in duplicates, as WP All Import will no longer be able to update these %2$s.', 'wpallimport-order-import-for-woocommerce'), strtolower($custom_type->labels->name), strtolower($custom_type->labels->name))); ?></p>
													<p><?php esc_html_e('You really should just re-create your import, and pick the right unique identifier to start with.', 'wpallimport-order-import-for-woocommerce'); ?></p>
												</div>
												<?php else:?>
												<input type="hidden" name="tmp_unique_key" value="<?php echo ($post['unique_key']) ? esc_attr($post['unique_key']) : esc_attr($post['tmp_unique_key']); ?>"/>
												<a href="javascript:void(0);" class="wpallimport-auto-detect-unique-key"><?php esc_html_e('Auto-detect', 'wpallimport-order-import-for-woocommerce'); ?></a>
												<a href="#help" class="wpallimport-help" style="position: relative; top: -2px;" title="<?php /* translators: %s: post type label */ echo esc_attr(sprintf(__('Adjusting the Unique Identifier<br/><br/>If you run this import again with an updated file, the Unique Identifier allows WP All Import to correctly link the records in your updated file with the %s it will create right now. If multiple records in this import file have the same Unique Identifier, only the first will be created. The others will be detected as duplicates.<br/><br/>If you find that the autodetected Unique Identifier is not unique enough you can drag in any combination of elements. The Unique Identifier should be unique for each record in this import file, and should stay the same even if this import file is updated. Things like product IDs, titles, and SKUs are good Unique Identifiers because they probably won\'t change. Don\'t use a description or price, since that might later change.', 'wpallimport-order-import-for-woocommerce'), $custom_type->labels->name)); ?>">?</a>
												<?php endif; ?>
											<?php endif; ?>


										</div>
									</div>
								</div>
							</div>

							<!-- Second Radio Option: Existing Items Import -->
							<div class="wpallimport-wizard-section-spacing">
								<label>
									<input type="radio" id="wizard_type_matching" name="wizard_type" value="matching" <?php echo ($post['wizard_type'] == 'matching') ? 'checked="checked"' : ''; ?> class="switcher"/>
									<h4 style="margin: 0; display: inline-block; font-size: 14px;"><?php /* translators: %s: post type label */ echo esc_html(sprintf(__('Attempt to match to existing %s before creating new ones', 'wpallimport-order-import-for-woocommerce'), $cpt_name)); ?></h4>
								</label>
							</div>
							<div class="wpallimport-wizard-description">
								<?php /* translators: %s: post type label */ echo esc_html(sprintf(__('Records in this import file will be matched with %s on your site based on...', 'wpallimport-order-import-for-woocommerce'), $cpt_name)); ?>
							</div>
							<div class="switcher-target-wizard_type_matching" <?php if ($post['wizard_type'] != 'matching') { ?> style="display: none;" <?php } ?>>
								<div class="wpallimport-wizard-type-options">
										<input type="radio" id="duplicate_indicator_title" class="switcher" name="duplicate_indicator" value="title" <?php echo 'title' == $post['duplicate_indicator'] ? 'checked="checked"': '' ?>/>
										<label for="duplicate_indicator_title"><?php esc_html_e('Title', 'wpallimport-order-import-for-woocommerce' )?></label><br>

										<input type="radio" id="duplicate_indicator_content" class="switcher" name="duplicate_indicator" value="content" <?php echo 'content' == $post['duplicate_indicator'] ? 'checked="checked"': '' ?>/>
										<label for="duplicate_indicator_content"><?php esc_html_e('Content', 'wpallimport-order-import-for-woocommerce' )?></label><br>

										<input type="radio" id="duplicate_indicator_custom_field" class="switcher" name="duplicate_indicator" value="custom field" <?php echo 'custom field' == $post['duplicate_indicator'] ? 'checked="checked"': '' ?>/>
										<label for="duplicate_indicator_custom_field"><?php esc_html_e('Custom field', 'wpallimport-order-import-for-woocommerce' )?></label><br>
										<span class="switcher-target-duplicate_indicator_custom_field" style="padding-left: 24px;">
											<?php esc_html_e('Name', 'wpallimport-order-import-for-woocommerce') ?>
											<input type="text" name="custom_duplicate_name" value="<?php echo esc_attr($post['custom_duplicate_name']) ?>" />
											<?php esc_html_e('Value', 'wpallimport-order-import-for-woocommerce') ?>
											<input type="text" name="custom_duplicate_value" value="<?php echo esc_attr($post['custom_duplicate_value']) ?>" />
										</span>

												<input type="radio" id="duplicate_indicator_pid" class="switcher" name="duplicate_indicator" value="pid" <?php echo 'pid' == $post['duplicate_indicator'] ? 'checked="checked"': '' ?>/>
												<label for="duplicate_indicator_pid"><?php
                                                    if( 'shop_order' == $post['custom_type'] ) {
	                                                    esc_html_e( 'Order ID', 'wpallimport-order-import-for-woocommerce' );
                                                    }else if( 'product' == $post['custom_type'] ) {
                                                        esc_html_e( 'Product ID', 'wpallimport-order-import-for-woocommerce' );
                                                    } else {
                                                        /* translators: %s: post type label */ echo esc_html(sprintf( __( '%s ID', 'wpallimport-order-import-for-woocommerce' ), ucfirst(strtolower($custom_type->labels->singular_name)) ));
                                                    }

                                                    ?></label><br>
												<span class="switcher-target-duplicate_indicator_pid" style="padding-left: 24px;">
													<input type="text" name="pid_xpath" value="<?php echo esc_attr($post['pid_xpath']) ?>" />
												</span>

										</div>



									</div>
								</div>

							</div>

							<?php
                            if( file_exists(__DIR__.'/_reimport_options_'.$post['custom_type'].'.php')){
                                include('_reimport_options_'.$post['custom_type'].'.php');
                            }else {
                                include( '_reimport_options.php' );
                            }

                            ?>

							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
<div class="wpallimport-collapsed wpallimport-section">
	<div class="wpallimport-content-section">
		<div class="wpallimport-collapsed-header">
			<h3><?php esc_html_e('Email Notifications for Customers', 'wpallimport-order-import-for-woocommerce'); ?></h3>
		</div>
		<div class="wpallimport-collapsed-content" style="padding: 0;">
			<div class="wpallimport-collapsed-content-inner">
				<div class="input">
					<input type="hidden" name="do_not_send_order_notifications" value="0" />
					<input type="checkbox" id="do_not_send_order_notifications" name="do_not_send_order_notifications" value="1" <?php echo empty($post['do_not_send_order_notifications']) ? '': 'checked="checked"' ?> class="switcher"/>
					<label for="do_not_send_order_notifications"><?php esc_html_e('Block email notifications during import', 'wpallimport-order-import-for-woocommerce') ?></label>
					<a href="#help" class="wpallimport-help" title="<?php esc_attr_e('If enabled, WP All Import will prevent WordPress from sending notification emails to customers when their orders are imported or updated.', 'wpallimport-order-import-for-woocommerce') ?>" style="position:relative; top: 0;">?</a>
				</div>

			</div>
		</div>
	</div>
</div>
