jQuery(function ($) {
	// The Portfolio Grid's "Scroll" pagination (portfolio-infinite-scroll-el.js) appends
	// new cards via AJAX but never re-initializes Magnific Popup on them, so any
	// "open in lightbox" card loaded that way silently does nothing when clicked.
	// Bind it here instead, once new cards for that specific request have landed.
	$(document).ajaxComplete(function (event, xhr, settings) {
		if (!settings.data || settings.data.indexOf('action=infinite_scroll_el') === -1) {
			return;
		}

		$('.js-portfolio [data-magnific-inline]').each(function () {
			var $el = $(this);
			if ($el.data('magnificPopup')) {
				return;
			}
			$el.magnificPopup({
				type: 'inline',
				overflowY: 'auto',
				preloader: false,
				callbacks: {
					beforeOpen: function () {
						this.st.mainClass = 'mfp-zoom-in';
					}
				}
			});
		});
	});
});
