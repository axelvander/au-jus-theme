jQuery(function ($) {
	// Category filter bar for the Portfolio grid ([portfolio_filters] shortcode).
	// Buttons toggle independently; the grid shows items in ANY selected category,
	// or everything when none are selected ("All").
	//
	// The selection is mirrored in the URL hash so a filtered view can be linked to:
	//   /portfolio/#filter=video            one category
	//   /portfolio/#filter=video,website    several (category slugs, comma separated)
	var $bar = $('.pixy-filters');
	var $grid = $('.portfolio-grid');

	if (!$bar.length || !$grid.length) {
		return;
	}

	var HASH_PREFIX = '#filter=';
	var $all = $bar.find('.pixy-filter[data-filter="*"]');
	var $cats = $bar.find('.pixy-filter').not($all);

	function setActive($btn, on) {
		$btn.toggleClass('is-active', on).attr('aria-pressed', String(on));
	}

	function slugOf($btn) {
		return $btn.attr('data-filter').replace(/^\.cat-/, '');
	}

	function applyFilter() {
		var $active = $cats.filter('.is-active');
		var filter = $active.length
			? $active.map(function () { return $(this).attr('data-filter'); }).get().join(',')
			: '*';

		setActive($all, !$active.length);

		// The theme's main.js creates the Isotope instance once images have loaded. Passing
		// the same options here is harmless if it exists, and creates it if it doesn't yet.
		$grid.isotope({
			itemSelector: '.portfolio-grid-item',
			percentPosition: true,
			filter: filter
		});
	}

	// Keep the address bar in step with the buttons (without adding history entries).
	function writeHash() {
		var slugs = $cats.filter('.is-active').map(function () { return slugOf($(this)); }).get();
		var url = window.location.pathname + window.location.search + (slugs.length ? HASH_PREFIX + slugs.join(',') : '');
		window.history.replaceState(null, '', url);
	}

	// Turn on the buttons named in the hash. Unknown slugs are ignored.
	function readHash() {
		var hash = window.location.hash;
		var wanted = [];

		if (hash.indexOf(HASH_PREFIX) === 0) {
			try {
				wanted = decodeURIComponent(hash.slice(HASH_PREFIX.length)).split(',');
			} catch (e) {
				wanted = [];
			}
		}

		$cats.each(function () {
			var $btn = $(this);
			setActive($btn, wanted.indexOf(slugOf($btn)) !== -1);
		});
	}

	$bar.on('click', '.pixy-filter', function () {
		var $btn = $(this);

		if ($btn.is($all)) {
			setActive($cats, false);
		} else {
			setActive($btn, !$btn.hasClass('is-active'));
		}

		applyFilter();
		writeHash();
	});

	// Filtering changes the page height, so scroll-triggered animations need re-measuring.
	$grid.on('arrangeComplete', function () {
		if (window.ScrollTrigger) {
			window.ScrollTrigger.refresh();
		}
	});

	// Arriving on a link like /portfolio/#filter=video, or following one while already on the page
	// (hashchange does not fire for the replaceState calls above, so there's no loop).
	readHash();
	if ($cats.filter('.is-active').length) {
		applyFilter();
	}
	$(window).on('hashchange', function () {
		readHash();
		applyFilter();
	});
});
