jQuery(function ($) {
	function setChecked(selector, on) {
		$(selector).prop('checked', !!on);
	}
	$('#payway-cards-select-all').on('click', function () {
		setChecked('.payway-card-sps', true);
	});
	$('#payway-cards-select-none').on('click', function () {
		setChecked('.payway-card-sps', false);
	});
	$('#payway-periods-select-all').on('click', function () {
		setChecked('.payway-promo-period', true);
	});
	$('#payway-periods-select-none').on('click', function () {
		setChecked('.payway-promo-period', false);
	});
});
