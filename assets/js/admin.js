/**
 * Giuliari Elements Admin JS
 */

(function($) {
	'use strict';

	$(document).ready(function() {
		// Activar Todos
		$('#giuliari-enable-all').on('click', function(e) {
			e.preventDefault();
			$('.giuliari-widget-toggle').prop('checked', true).trigger('change');
		});

		// Desactivar Todos
		$('#giuliari-disable-all').on('click', function(e) {
			e.preventDefault();
			$('.giuliari-widget-toggle').prop('checked', false).trigger('change');
		});

		// Cambio de estado individual
		$('.giuliari-widget-toggle').on('change', function() {
			var $card = $(this).closest('.giuliari-card');
			var $status = $card.find('.giuliari-card-status-text');
			if ($(this).is(':checked')) {
				$card.addClass('is-active');
				$status.text('Habilitado');
			} else {
				$card.removeClass('is-active');
				$status.text('Deshabilitado');
			}
		});
	});
})(jQuery);
