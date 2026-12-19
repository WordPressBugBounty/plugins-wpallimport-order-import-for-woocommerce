<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wpallimport-collapsed wpallimport-section">
	<div class="wpallimport-content-section">
		<div class="wpallimport-collapsed-header">
			<h3><?php esc_html_e('Order Details','wpallimport-order-import-for-woocommerce');?></h3>
		</div>
		<div class="wpallimport-collapsed-content" style="padding:0;">
			<div class="wpallimport-collapsed-content-inner">
				<table class="form-table" style="max-width:none;">
					<tr>
						<td>
							<!-- Order Status -->
							<div class="input">
								<h4><?php esc_html_e('Order Status', 'wpallimport-order-import-for-woocommerce') ?></h4>
								<select id="order_status" name="pmwi_order[status]" style="width: 200px;" class="switcher">
									<?php
									$statuses = wc_get_order_statuses();
									$statuses_for_tooltip = array();
									foreach ( $statuses as $status => $status_name ) {
										echo '<option value="' . esc_attr( $status ) . '" ' . selected( $status, $post['pmwi_order']['status'], false ) . '>' . esc_html( $status_name ) . '</option>';
										$statuses_for_tooltip[] = esc_attr( $status );
									}
									?>
									<option value="xpath" <?php if ("xpath" == $post['pmwi_order']['status']) echo 'selected="selected"';?>><?php esc_html_e("Set with XPath", 'wpallimport-order-import-for-woocommerce'); ?></option>
								</select>				
								<span class="wpallimport-clear"></span>
								<div class="switcher-target-order_status" style="margin-top:10px;">
									<span class="wpallimport-slide-content" style="padding-left:0;">
										<input type="text" class="short" name="pmwi_order[status_xpath]" value="<?php echo esc_attr($post['pmwi_order']['status_xpath']) ?>"/>
										<a href="#help" class="wpallimport-help" title="<?php /* translators: %s: comma-separated list of accepted values */ echo esc_attr(sprintf(__('Order status can be matched by title or slug: %s. If order status is not found \'Pending Payment\' will be applied to order.', 'wpallimport-order-import-for-woocommerce'), implode(", ", $statuses_for_tooltip))); ?>" style="position:relative; top:-1px;left:4px;">?</a>
									</span>
								</div>								
							</div>	
						</td>
					</tr>
					<tr>
						<td>
							<!-- Order Date -->
							<div class="input">
								<h4><?php esc_html_e('Date', 'wpallimport-order-import-for-woocommerce') ?><a href="#help" class="wpallimport-help" style="position:relative; top: -1px;left:5px;" title="<?php esc_attr_e('Use any format supported by the PHP <b>strtotime</b> function. That means pretty much any human-readable date will work.', 'wpallimport-order-import-for-woocommerce') ?>">?</a></h4>
								<div class="input">
									<input type="text" class="datepicker" name="pmwi_order[date]" value="<?php echo esc_attr($post['pmwi_order']['date']) ?>"/>
								</div>								
							</div>
						</td>
					</tr>
				<tr><td>                            <input type="hidden" name="pmwi_order[notes_add_auto_order_status_notes]" value="0"/>
                            <div class="form-field input" style="padding-left: 5px;padding-top: 25px;">

                                <input id="pmwi_order[notes_add_auto_order_status_notes]" type="checkbox" class="short rad4 order-separator-input" name="pmwi_order[notes_add_auto_order_status_notes]" value="1" <?php if(!empty($post['pmwi_order']['notes_add_auto_order_status_notes'])){ echo 'checked="checked"';} ?>" style="width:10%; text-align: center;"/>

                                <label for="pmwi_order[notes_add_auto_order_status_notes]" class="order-separator-label" style="line-height: 30px;"><?php esc_html_e('Allow automatic order status change notes', 'wpallimport-order-import-for-woocommerce'); ?></label>
                                <a href="#help" class="wpallimport-help" style="top:0px;left:3px;" title="When checked, any order status changes made by WP All Import will have notes added automatically based on your WooCommerce configuration.">?</a>
                            </div></td></tr>
</table>
			</div>
		</div>
	</div>
</div>