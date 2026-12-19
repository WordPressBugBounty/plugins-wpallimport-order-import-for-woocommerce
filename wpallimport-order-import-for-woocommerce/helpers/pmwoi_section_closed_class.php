<?php
if (!defined('ABSPATH')) {
    exit;
}

if ( ! function_exists('pmwoi_has_mapped_field') ) {
	/**
	 * Whether any of $keys in $values holds a value bound to the import file. For
	 * fields whose default is non-empty, where a literal is indistinguishable from
	 * an untouched option.
	 *
	 * @param array $values
	 * @param array $keys
	 * @return bool
	 */
	function pmwoi_has_mapped_field($values, $keys) {
		foreach ($keys as $key) {
			if ( isset($values[$key]) && wp_all_import_has_template_token($values[$key]) ) {
				return TRUE;
			}
		}
		return FALSE;
	}
}

if ( ! function_exists('pmwoi_has_filled_field') ) {
	/**
	 * Whether any of $keys in $values is filled. Only for free text whose default is
	 * empty, where filling it at all is deliberate and a literal is as much a mapping
	 * as a token.
	 *
	 * @param array $values
	 * @param array $keys
	 * @return bool
	 */
	function pmwoi_has_filled_field($values, $keys) {
		foreach ($keys as $key) {
			if ( isset($values[$key]) && wp_all_import_has_mapped_value($values[$key]) ) {
				return TRUE;
			}
		}
		return FALSE;
	}
}

if ( ! function_exists('pmwoi_has_mapped_choice') ) {
	/**
	 * Whether a mode control sits on the choice that reveals an XPath field and that
	 * field is filled. $pairs maps the mode key to its companion field.
	 *
	 * @param array  $values
	 * @param array  $pairs
	 * @param string $mode Value the mode control takes for the XPath choice.
	 * @return bool
	 */
	function pmwoi_has_mapped_choice($values, $pairs, $mode) {
		foreach ($pairs as $key => $companion) {
			if ( isset($values[$key]) && $mode == $values[$key]
				&& isset($values[$companion]) && wp_all_import_is_mapped_value($values[$companion]) ) {
				return TRUE;
			}
		}
		return FALSE;
	}
}

if ( ! function_exists('pmwoi_first_repeater_row') ) {
	/**
	 * Whether a repeater row the user explicitly filled in exists. Only the first row is
	 * rendered on step 3; the rest are added client side.
	 *
	 * @param array $order
	 * @param string $key
	 * @return array
	 */
	function pmwoi_first_repeater_row($order, $key) {
		$rows = ( isset($order[$key]) && is_array($order[$key]) ) ? $order[$key] : array();
		$row = $rows ? array_shift($rows) : array();
		return is_array($row) ? $row : array();
	}
}

if ( ! function_exists('pmwoi_section_has_mapping') ) {
	/**
	 * Whether a step 3 section holds at least one value the user bound to their import
	 * file, as opposed to an option left at or statically changed from its default.
	 *
	 * @param string $section
	 * @param array  $post
	 * @return bool
	 */
	function pmwoi_section_has_mapping($section, $post) {

		if ( ! function_exists('wp_all_import_has_template_token')
			|| ! function_exists('wp_all_import_is_mapped_value')
			|| ! function_exists('wp_all_import_has_mapped_value') ) {
			return FALSE;
		}

		$order = ( isset($post['pmwi_order']) && is_array($post['pmwi_order']) ) ? $post['pmwi_order'] : array();

		switch ($section) {

			case 'order-billing-shipping':

				if ( pmwoi_has_mapped_choice($order, array('payment_method' => 'payment_method_xpath'), 'xpath') ) {
					return TRUE;
				}

				// The payment date defaults to 'now', so only a token counts.
				if ( pmwoi_has_mapped_field($order, array('payment_date')) ) {
					return TRUE;
				}

				$fields = array(
					'billing_first_name', 'billing_last_name', 'billing_company', 'billing_address_1', 'billing_address_2',
					'billing_city', 'billing_postcode', 'billing_country', 'billing_state', 'billing_email', 'billing_phone',
					'guest_billing_first_name', 'guest_billing_last_name', 'guest_billing_company',
					'guest_billing_address_1', 'guest_billing_address_2', 'guest_billing_city', 'guest_billing_postcode',
					'guest_billing_country', 'guest_billing_state', 'guest_billing_email', 'guest_billing_phone',
					'billing_source_username', 'billing_source_email', 'billing_source_id',
					'billing_source_cf_name', 'billing_source_cf_value',
					'customer_provided_note', 'transaction_id',
				);

				// The shipping fields are only submitted when the shipping address is imported.
				if ( isset($order['shipping_source']) && 'guest' == $order['shipping_source'] ) {
					$fields = array_merge($fields, array(
						'shipping_first_name', 'shipping_last_name', 'shipping_company',
						'shipping_address_1', 'shipping_address_2', 'shipping_city', 'shipping_postcode',
						'shipping_country', 'shipping_state', 'shipping_phone',
					));
				}

				return pmwoi_has_filled_field($order, $fields);

			case 'order-items':

				if ( pmwoi_has_mapped_choice($order, array(
					'products_repeater_mode' => 'products_repeater_mode_foreach',
					'fees_repeater_mode'     => 'fees_repeater_mode_foreach',
					'coupons_repeater_mode'  => 'coupons_repeater_mode_foreach',
					'shipping_repeater_mode' => 'shipping_repeater_mode_foreach',
					'refunds_repeater_mode'  => 'refunds_repeater_mode_foreach',
				), 'xml') ) {
					return TRUE;
				}

				$rows = array(
					'product_items' => array('unique_key', 'sku', 'qty', 'price_per_unit'),
					'fees'          => array('name', 'amount'),
					'coupons'       => array('code', 'amount', 'amount_tax'),
					'shipping'      => array('name', 'amount'),
					'refunds'       => array(
						'full_reason', 'full_date', 'full_amount',
						'partial_reason', 'partial_date', 'partial_amount',
						'order_item_name', 'item_refund_quantity', 'item_refund_amount', 'item_refund_tax_amount',
						'shipping_name', 'shipping_refund_amount', 'shipping_refund_tax_amount',
						'fee_name', 'fee_refund_amount', 'fee_refund_tax_amount',
					),
				);

				// Pre-2023 order item rows. The 4.0 migration copies them into
				// product_items, but only for the matching products_source and only for
				// an import the upgrade routine actually walked, so the legacy rows stay
				// the sole record of the mapping for the rest.
				$legacy_rows = array(
					'products'        => array('unique_key', 'sku', 'qty', 'price_per_unit'),
					'manual_products' => array('unique_key', 'sku', 'qty', 'price_per_unit'),
				);

				foreach (array_merge($rows, $legacy_rows) as $key => $fields) {
					$row = pmwoi_first_repeater_row($order, $key);

					if ( pmwoi_has_filled_field($row, $fields) ) {
						return TRUE;
					}

					if ( isset($row['meta_name']) && wp_all_import_has_mapped_value($row['meta_name']) ) {
						return TRUE;
					}

					// Legacy tax rate rows carry calculate_logic, a select defaulting to
					// 'percentage', so they cannot be tested for mere non-emptiness.
					foreach ( (array) ( isset($row['tax_rates']) ? $row['tax_rates'] : array() ) as $tax_rate ) {
						if ( is_array($tax_rate)
							&& pmwoi_has_filled_field($tax_rate, array('code', 'percentage_value', 'amount_per_unit')) ) {
							return TRUE;
						}
					}
				}

				$shipping_row = pmwoi_first_repeater_row($order, 'shipping');

				if ( pmwoi_has_mapped_choice($shipping_row, array('class' => 'class_xpath'), 'xpath') ) {
					return TRUE;
				}

				// Pre-2023 order total, superseded by order_total_amount.
				if ( pmwoi_has_mapped_choice($order, array('order_total_logic' => 'order_total_xpath'), 'xpath') ) {
					return TRUE;
				}

				return pmwoi_has_filled_field($order, array(
					'order_total_amount', 'order_total_tax_amount',
					'order_refund_reason', 'order_refund_amount', 'order_refund_date',
					'order_refund_issued_username', 'order_refund_issued_email',
					'order_refund_issued_cf_name', 'order_refund_issued_cf_value', 'order_refund_issued_id',
				));


		}

		return apply_filters('pmwoi_order_section_has_mapping', FALSE, $section, $post);
	}
}

if ( ! function_exists('pmwoi_section_closed_class') ) {
	/**
	 * Returns the `closed` class for a step 3 section, omitting it when the section holds
	 * mappings so it renders expanded. Falls back to `closed` when the core helpers are
	 * unavailable.
	 *
	 * @param string $section
	 * @param array  $post
	 * @return string
	 */
	function pmwoi_section_closed_class($section, $post) {
		return pmwoi_section_has_mapping($section, $post) ? '' : 'closed';
	}
}
