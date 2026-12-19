/** Order UI handlers copied from WooCommerce Import Add-On Pro 4.0.8. */
(function($){$(function () {
	if (!$('body.wpallimport-plugin').length) return;
	$('.product_data_tabs').find('a').click(function(){
		var $parent = $(this).parents('.product_data_tabs').first();
		$parent.find('li').removeClass('active');
		$(this).parent('li').addClass('active');
		$(this).parents('.panel-wrap').first().find('.panel').hide();
		$('#' + $(this).attr('rel')).show();
	});
	// [ WC Orders View ]
	// swither show/hide logic
	$('select.switcher').on('change', function (e) {
		var $targets = $('.switcher-target-' + $(this).attr('id'));
		var is_show = $(this).val() == 'xpath'; if ($(this).is('.switcher-reversed')) is_show = ! is_show;
		if (is_show) {
			$targets.slideDown();
		} else {
			$targets.slideUp().find('.clear-on-switch').add($targets.filter('.clear-on-switch')).val('');
		}
	}).change();

	$(document).on('click', 'a.add-new-line', function(){
		var $parent = $(this).parents('table').first();
		var $template = $parent.children('tbody').children('tr.template');
		var $clone = $template.clone(true);
		var $number = parseInt($parent.find('tbody:first').children().not('.template').length) - 1;	
		
		var $cloneHtml = $clone.html().replace(/ROWNUMBER/g, $number).replace(/CELLNUMBER/g, 'ROWNUMBER').replace('date-picker', 'datepicker');

		$clone.html($cloneHtml);		

		$clone.insertBefore($template).css('display', 'none').removeClass('template').fadeIn();

		$parent.on("change", "input.switcher", function (e) {
			if ($(this).is(':radio:checked')) {
				$(this).parents('form').find('input.switcher:radio[name="' + $(this).attr('name') + '"]').not(this).change();
			}
			let $targets = $('.switcher-target-' + $(this).attr('id'));
			let is_show = $(this).is(':checked'); if ($(this).is('.switcher-reversed')) is_show = ! is_show;
			if (is_show) {
				$targets.slideDown('fast', function(){
					$(this).css({'overflow': 'visible'});
				});
			} else {
				$targets.slideUp().find('.clear-on-switch').add($targets.filter('.clear-on-switch')).val('');
			}
		}).change();

		$parent.on("change", "select.switcher", function (e) {
			var $targets = $('.switcher-target-' + $(this).attr('id'));
			var is_show = $(this).val() == 'xpath'; if ($(this).is('.switcher-reversed')) is_show = ! is_show;
			if (is_show) {
				$targets.slideDown();
			} else {
				$targets.slideUp().find('.clear-on-switch').add($targets.filter('.clear-on-switch')).val('');
			}
		}).change();

		// datepicker
		$parent.find('input.datepicker').removeClass('date-picker').addClass('datepicker').datepicker({
			dateFormat: 'yy-mm-dd',
			showOn: 'button',
			buttonText: '',
			constrainInput: false,
			showAnim: 'fadeIn',
			showOptions: 'fast'
		}).bind('change', function () {
			var selectedDate = $(this).val();
			var instance = $(this).data('datepicker');
			var date = null;
			if ('' != selectedDate) {
				try {
					date = $.datepicker.parseDate(instance.settings.dateFormat || $.datepicker._defaults.dateFormat, selectedDate, instance.settings);
				} catch (e) {
					date = null;
				}
			}
			if ($(this).hasClass('range-from')) {
				$(this).parent().find('.datepicker.range-to').datepicker("option", "minDate", date);
			}
			if ($(this).hasClass('range-to')) {
				$(this).parent().find('.datepicker.range-from').datepicker("option", "maxDate", date);
			}
		}).change();
		$('.ui-datepicker').hide(); // fix: make sure datepicker doesn't break wordpress wpallimport-layout upon initialization		

		return false;
	});	

	$('a.add-new-line').each(function(){
		var $parent = $(this).parents('table:first');
		if ($(this).parents('table').length < 4 && $parent.children('tbody').children('tr').length == 2) {
			$(this).click();
		}
	});

	$('a.switcher').on('click', function (e) {
		var $targets = $('.switcher-target-' + $(this).attr('id'));
		var is_show = $(this).find('span').html() == '+'; if ($(this).is('.switcher-reversed')) is_show = ! is_show;
		if (is_show) {
			$(this).find('span').html('-').addClass('expanded');
				if ($targets.find('a.add-new-line').length){
					var $parent = $targets.find('a.add-new-line').parents('table:first');
					if ($parent.children('tbody').children('tr').length == 2){
						$targets.find('a.add-new-line').click();
					}
				}
			$targets.slideDown('slow');
		} else {
			$(this).find('span').html('+').removeClass('expanded');
			$targets.slideUp().find('.clear-on-switch').add($targets.filter('.clear-on-switch')).val('');
		}
	}).click();	

	$('.variable_repeater_mode').on('change', function(){
		// if variable mode
		if ($(this).is(':checked')) {
			var $parent = $(this).parents('.options_group:first');
			if ($(this).val() == 'xml' || $(this).val() == 'csv') {
				$parent.find('table.wpallimport_variable_table').find('tr.wpallimport-row-actions').hide();			
			} else {
				$parent.find('table.wpallimport_variable_table').find('tr.wpallimport-row-actions').show();
			}
		}
	}).change();

	$('#billing_source_match_by').on('change', function(){
		$('.wpallimport-select-switcher-target').hide();
		$('.wpallimport-select-switcher-target[rel='+ $(this).val() +']').slideDown();
	}).change();

	$('#billing_is_guest_matching').on('change', function(){
		if ($(this).is(':checked')){
			$('.is_guest_matching_notice').hide();
		} else {
			$('.is_guest_matching_notice').slideDown();
		}
	}).change();

});})(jQuery);
