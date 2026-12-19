<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="panel woocommerce_options_panel" id="billing_order_data">
	<div class="options_group hide_if_grouped">																						
		<div class="input">
			<div class="form-field wpallimport-radio-field">
				<input type="radio" id="billing_source_existing" name="pmwi_order[billing_source]" value="existing" <?php echo 'existing' == $post['pmwi_order']['billing_source'] ? 'checked="checked"' : '' ?> class="switcher"/>
				<label for="billing_source_existing" style="width:auto;"><?php esc_html_e('Try to load data from existing customer', 'wpallimport-order-import-for-woocommerce') ?></label>
				<a href="#help" class="wpallimport-help" title="<?php esc_attr_e('If no customer is found the order will be skipped.', 'wpallimport-order-import-for-woocommerce') ?>" style="position:relative; top: 4px;left:6px;">?</a>
			</div>
			<span class="wpallimport-clear"></span>
			<div class="switcher-target-billing_source_existing" style="padding-left:27px;">															
				<span class="wpallimport-slide-content" style="padding-left:0;">
					<div class="wpallimport-billing-user-try-match">
						<div class="wpallimport-billing-user-try-match-selector">
							<label for=""><?php esc_html_e('Match by:', 'wpallimport-order-import-for-woocommerce'); ?></label>
							<select name="pmwi_order[billing_source_match_by]" id="billing_source_match_by" class="rad4">
								<option value="username" <?php echo 'username' == $post['pmwi_order']['billing_source_match_by'] ? 'selected="selected"' : '' ?>><?php esc_html_e('Username', 'wpallimport-order-import-for-woocommerce'); ?></option>
								<option value="email" <?php echo 'email' == $post['pmwi_order']['billing_source_match_by'] ? 'selected="selected"' : '' ?>><?php esc_html_e('Email', 'wpallimport-order-import-for-woocommerce'); ?></option>
								<option value="cf" <?php echo 'cf' == $post['pmwi_order']['billing_source_match_by'] ? 'selected="selected"' : '' ?>><?php esc_html_e('Custom Field', 'wpallimport-order-import-for-woocommerce'); ?></option>
								<option value="id" <?php echo 'id' == $post['pmwi_order']['billing_source_match_by'] ? 'selected="selected"' : '' ?>><?php esc_html_e('User ID', 'wpallimport-order-import-for-woocommerce'); ?></option>
							</select>
						</div>
						<div class="clear"></div>
						<!-- Match user by Username -->
						<div class="form-field wpallimport-radio-field wpallimport-select-switcher-target" rel="username">
							<span class="wpallimport-clear"></span>
							<div class="switcher-target-billing_source_match_by_username set_with_xpath">
								<span class="wpallimport-slide-content" style="padding-left:0;">
									<input type="text" class="short rad4" name="pmwi_order[billing_source_username]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_source_username']) ?>" placeholder="<?php esc_attr_e('Username', 'wpallimport-order-import-for-woocommerce'); ?>"/>
								</span>
							</div>
						</div>
						<div class="clear"></div>
						<!-- Match user by Email -->
						<div class="form-field wpallimport-radio-field wpallimport-select-switcher-target" rel="email">
							<span class="wpallimport-clear"></span>
							<div class="switcher-target-billing_source_match_by_email set_with_xpath">
								<span class="wpallimport-slide-content" style="padding-left:0;">
									<input type="text" class="short rad4" name="pmwi_order[billing_source_email]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_source_email']) ?>" placeholder="<?php esc_attr_e('Email Address', 'wpallimport-order-import-for-woocommerce'); ?>"/>
								</span>
							</div>
						</div>
						<div class="clear"></div>
						<!-- Match user by Custom Field -->
						<div class="form-field wpallimport-radio-field wpallimport-select-switcher-target" rel="cf">
							<span class="wpallimport-clear"></span>
							<div class="switcher-target-billing_source_match_by_cf set_with_xpath">
								<span class="wpallimport-slide-content" style="padding-left:0;">
									<p style="padding: 0;">
										<input type="text" class="short rad4" name="pmwi_order[billing_source_cf_name]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_source_cf_name']) ?>" placeholder="<?php esc_attr_e('Field Name', 'wpallimport-order-import-for-woocommerce'); ?>"/>
									</p>
									<p style="padding: 0;">
										<input type="text" class="short rad4" name="pmwi_order[billing_source_cf_value]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_source_cf_value']) ?>" placeholder="<?php esc_attr_e('Field Value', 'wpallimport-order-import-for-woocommerce'); ?>"/>
									</p>
								</span>
							</div>
						</div>
						<div class="clear"></div>
						<!-- Match user by user ID -->
						<div class="form-field wpallimport-radio-field wpallimport-select-switcher-target" rel="id">
							<span class="wpallimport-clear"></span>
							<div class="switcher-target-billing_source_match_by_id set_with_xpath">
								<span class="wpallimport-slide-content" style="padding-left:0;">
									<input type="text" class="short rad4" name="pmwi_order[billing_source_id]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_source_id']) ?>" placeholder="<?php esc_attr_e('User ID', 'wpallimport-order-import-for-woocommerce'); ?>"/>
								</span>
							</div>
						</div>
						<div class="form-field wpallimport-radio-field">
							<input type="hidden" name="pmwi_order[is_guest_matching]" value="0"/>
							<input type="checkbox" id="billing_is_guest_matching" name="pmwi_order[is_guest_matching]" value="1" <?php echo $post['pmwi_order']['is_guest_matching'] ? 'checked="checked"' : '' ?> class="switcher"/>
							<label for="billing_is_guest_matching" style="width:auto;"><?php esc_html_e('If no match found, import as guest customer', 'wpallimport-order-import-for-woocommerce') ?></label>
							<span class="wpallimport-clear"></span>
								<div class="switcher-target-billing_is_guest_matching">
									<table cellspacing="5" class="wpallimport-order-billing-fields">
										<tr>
											<td>
												<label><?php esc_html_e('First Name', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_first_name]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_first_name']) ?>"/>
												</div>
											</td>
											<td>
												<label><?php esc_html_e('Last Name', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_last_name]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_last_name']) ?>"/>
												</div>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<label><?php esc_html_e('Company', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_company]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_company']) ?>"/>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<label><?php esc_html_e('Address 1', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_address_1]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_address_1']) ?>"/>
												</div>
											</td>
											<td>
												<label><?php esc_html_e('Address 2', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_address_2]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_address_2']) ?>"/>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<label><?php esc_html_e('City', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_city]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_city']) ?>"/>
												</div>
											</td>
											<td>
												<label><?php esc_html_e('Postcode', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_postcode]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_postcode']) ?>"/>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<label><?php esc_html_e('Country', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_country]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_country']) ?>"/>
												</div>
											</td>
											<td>
												<label><?php esc_html_e('State/County', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_state]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_state']) ?>"/>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<label><?php esc_html_e('Email', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_email]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_email']) ?>"/>
												</div>
											</td>
											<td>
												<label><?php esc_html_e('Phone', 'wpallimport-order-import-for-woocommerce'); ?></label>
												<div class="clear">
													<input type="text" class="rad4" name="pmwi_order[guest_billing_phone]" style="" value="<?php echo esc_attr($post['pmwi_order']['guest_billing_phone']) ?>"/>
												</div>
											</td>
										</tr>
									</table>
								</div>
							</span>
							<p class="is_guest_matching_notice" style="padding: 5px 0 10px;"><i><?php esc_html_e('Orders without a match will be skipped', 'wpallimport-order-import-for-woocommerce'); ?></i></p>
						</div>
					</div>
				</span>																	
			</div>
		</div>
		<div class="clear"></div>
		<div style="margin-top:0; padding-left:8px;">
			<div class="form-field wpallimport-radio-field">
				<input type="radio" id="billing_source_guest" name="pmwi_order[billing_source]" value="guest" <?php echo 'guest' == $post['pmwi_order']['billing_source'] ? 'checked="checked"' : '' ?> class="switcher"/>
				<label for="billing_source_guest" style="width:auto;"><?php esc_html_e('Import as guest customer', 'wpallimport-order-import-for-woocommerce') ?></label>
			</div>
			<span class="wpallimport-clear"></span>
			<div class="switcher-target-billing_source_guest" style="padding-left:45px;">
				<span class="wpallimport-slide-content" style="padding-left:0;">
					<table cellspacing="5" class="wpallimport-order-billing-fields">
						<tr>
							<td>																		
								<label><?php esc_html_e('First Name', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_first_name]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_first_name']) ?>"/>									
								</div>
							</td>
							<td>																		
								<label><?php esc_html_e('Last Name', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_last_name]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_last_name']) ?>"/>									
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="2">																		
								<label><?php esc_html_e('Company', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_company]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_company']) ?>"/>
								</div>																		
							</td>
						</tr>
						<tr>
							<td>																		
								<label><?php esc_html_e('Address 1', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_address_1]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_address_1']) ?>"/>					
								</div>
							</td>
							<td>																		
								<label><?php esc_html_e('Address 2', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_address_2]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_address_2']) ?>"/>					
								</div>
							</td>
						</tr>
						<tr>
							<td>																		
								<label><?php esc_html_e('City', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_city]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_city']) ?>"/>
								</div>
							</td>
							<td>																		
								<label><?php esc_html_e('Postcode', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_postcode]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_postcode']) ?>"/>					
								</div>
							</td>
						</tr>
						<tr>
							<td>																		
								<label><?php esc_html_e('Country', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_country]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_country']) ?>"/>
								</div>
							</td>
							<td>																		
								<label><?php esc_html_e('State/County', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_state]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_state']) ?>"/>							
								</div>
							</td>
						</tr>
						<tr>
							<td>																		
								<label><?php esc_html_e('Email', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_email]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_email']) ?>"/>							
								</div>
							</td>
							<td>																		
								<label><?php esc_html_e('Phone', 'wpallimport-order-import-for-woocommerce'); ?></label>
								<div class="clear">
									<input type="text" class="rad4" name="pmwi_order[billing_phone]" style="" value="<?php echo esc_attr($post['pmwi_order']['billing_phone']) ?>"/>							
								</div>
							</td>
						</tr>
					</table>
				</span>
			</div>
		</div>																														
		<div class="clear"></div>
	</div>
</div>
