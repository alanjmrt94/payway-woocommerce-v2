jQuery(function ($) {
	var paywayPlanWrapperId = '#wrap-table-fee-plans';
	var planAddNewRowIdentifier = '#fee-plans-add-new';
	var planDeleteRowIdentifier = '.plans-remove-row';
	var config = window.paywayPromoPlans || {};
	var mipymeMap = config.mipymeMap || {};
	var deleteLabel = config.deleteLabel || 'Delete';
	var rowId = 0;
	var plans = config.plans || [];

	function addPlanRow(data) {
		$(paywayPlanWrapperId + ' tbody').append(getRowHtml(data));
	}

	function getRowHtml(data) {
		var rowFeePeriod = (data && data.fee_period) || '';
		var rowCoefficient = (data && data.coefficient) || '';
		var rowTea = (data && data.tea) || '';
		var rowCft = (data && data.cft) || '';
		var rowFeeToSend = (data && data.fee_to_send) || '';

		return (
			'<tr id="plan-row-' +
			rowId +
			'">' +
			'<td><input type="text" name="fee_plans[' +
			rowId +
			'][fee_period]" id="plan_' +
			rowId +
			'_fee_period" class="promotion-fee-plan-field field-fee-period" value="' +
			rowFeePeriod +
			'" /></td>' +
			'<td><input type="text" name="fee_plans[' +
			rowId +
			'][coefficient]" id="plan_' +
			rowId +
			'_coefficient" class="promotion-fee-plan-field field-coefficient" value="' +
			rowCoefficient +
			'" /></td>' +
			'<td><input type="text" name="fee_plans[' +
			rowId +
			'][tea]" id="plan_' +
			rowId +
			'_tea" class="promotion-fee-plan-field field-tea" value="' +
			rowTea +
			'" /></td>' +
			'<td><input type="text" name="fee_plans[' +
			rowId +
			'][cft]" id="plan_' +
			rowId +
			'_cft" class="promotion-fee-plan-field field-cft" value="' +
			rowCft +
			'"/></td>' +
			'<td><input type="text" name="fee_plans[' +
			rowId +
			'][fee_to_send]" id="plan_' +
			rowId +
			'_fee_to_send" class="promotion-fee-plan-field field-fee-to-send" value="' +
			rowFeeToSend +
			'" /></td>' +
			'<td><a href="#" class="plans-remove-row" id="fee-plans-remove-row" title="' +
			deleteLabel +
			'">' +
			deleteLabel +
			'</a></td>' +
			'</tr>'
		);
	}

	function plansHaveMipyme(list) {
		if (!list || !list.length) {
			return false;
		}
		for (var i = 0; i < list.length; i++) {
			var period = parseInt(list[i].fee_period, 10);
			var send = parseInt(list[i].fee_to_send, 10);
			if (mipymeMap[period] && mipymeMap[period] === send) {
				return true;
			}
		}
		return false;
	}

	function applyMipymeToRows(enabled) {
		$(paywayPlanWrapperId + ' tbody tr').each(function () {
			var $row = $(this);
			var period = parseInt($row.find('.field-fee-period').val(), 10);
			var $send = $row.find('.field-fee-to-send');
			if (!period || !$send.length) {
				return;
			}
			if (enabled && mipymeMap[period]) {
				$send.val(String(mipymeMap[period]));
			} else if (!enabled && mipymeMap[period] && parseInt($send.val(), 10) === mipymeMap[period]) {
				$send.val(String(period));
			}
		});
	}

	$(paywayPlanWrapperId + ' ' + planAddNewRowIdentifier).on('click', function (e) {
		e.preventDefault();
		++rowId;
		$(paywayPlanWrapperId + ' tbody').append(getRowHtml());
		if ($('#payway-mipyme-toggle').is(':checked')) {
			applyMipymeToRows(true);
		}
	});

	$(paywayPlanWrapperId + ' tbody').on('click', planDeleteRowIdentifier, function (e) {
		e.preventDefault();
		$(this).closest('tr').remove();
	});

	$('#payway-mipyme-toggle').on('change', function () {
		applyMipymeToRows($(this).is(':checked'));
	});

	if (plans && plans.length) {
		$.each(plans, function (index, data) {
			rowId++;
			addPlanRow(data);
		});
		if (plansHaveMipyme(plans)) {
			$('#payway-mipyme-toggle').prop('checked', true);
		}
	} else {
		$('#wrap-table-fee-plans #fee-plans-add-new').trigger('click');
	}
});
