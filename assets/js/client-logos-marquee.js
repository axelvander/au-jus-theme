(function ($) {
	// Turns the Elementor Image Carousel with the CSS class "client-logos" into a smooth,
	// continuously scrolling ticker. The logos, their count and the widget's settings are still
	// edited in Elementor as usual; this only changes how the carousel moves on the page.

	var PIXELS_PER_SECOND = 40; // scroll speed: higher is faster

	function buildMarquee($carousel) {
		var $wrapper = $carousel.children('.swiper-wrapper');

		// Swiper's loop mode leaves duplicate slides behind on some builds; start from the originals.
		$wrapper.children('.swiper-slide-duplicate').remove();

		var $slides = $wrapper.children('.swiper-slide');
		if (!$slides.length) {
			return;
		}

		// A second copy of the logos, so the track can loop with no visible seam.
		$slides.clone().addClass('is-clone').attr('aria-hidden', 'true').removeAttr('aria-label').appendTo($wrapper);

		$carousel.addClass('is-marquee');

		// The animation moves the track by half its width (one set of logos). Pick the duration
		// that makes that happen at a constant speed, whatever the number or width of the logos.
		var oneSetWidth = $wrapper[0].offsetWidth / 2;
		$carousel[0].style.setProperty('--marquee-duration', (oneSetWidth / PIXELS_PER_SECOND) + 's');
	}

	function whenSwiperReady($carousel, callback) {
		var tries = 0;
		var timer = window.setInterval(function () {
			tries++;
			if ($carousel[0].swiper) {
				window.clearInterval(timer);
				callback($carousel[0].swiper);
			} else if (tries > 100) {
				// Elementor's slider never started; leave things exactly as they are.
				window.clearInterval(timer);
				if (window.console) {
					console.warn('client-logos: Elementor\'s slider never started, so the logos were left as they are.');
				}
			}
		}, 100);
	}

	function start() {
		$('.client-logos .swiper').each(function () {
			var $carousel = $(this);
			whenSwiperReady($carousel, function (swiper) {
				swiper.destroy(true, true);
				buildMarquee($carousel);
			});
		});
	}

	// Wait for the images (the track width depends on them), then take over from Elementor's slider.
	// If the page has already finished loading by the time this runs, the "load" event is gone, so go now.
	if (document.readyState === 'complete') {
		start();
	} else {
		$(window).on('load', start);
	}
})(jQuery);
