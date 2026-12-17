/* TTC — small progressive enhancements. No dependencies. */
(function () {
	'use strict';

	var header = document.getElementById('site-header');

	function toggle(btn, panel, force) {
		var open = typeof force === 'boolean' ? force : btn.getAttribute('aria-expanded') !== 'true';
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) {
			panel.removeAttribute('hidden');
		} else {
			panel.setAttribute('hidden', '');
		}
		return open;
	}

	// Mobile menu.
	var navBtn = document.querySelector('.nav-toggle');
	var mobileNav = document.getElementById('mobile-nav');
	if (navBtn && mobileNav) {
		navBtn.addEventListener('click', function () {
			var open = toggle(navBtn, mobileNav);
			document.body.classList.toggle('nav-open', open);
		});
	}

	// Search panel.
	var searchBtn = document.querySelector('.search-toggle');
	var searchPanel = document.getElementById('search-panel');
	if (searchBtn && searchPanel) {
		searchBtn.addEventListener('click', function () {
			if (toggle(searchBtn, searchPanel)) {
				var input = searchPanel.querySelector('input[type="search"]');
				if (input) { input.focus(); }
			}
		});
	}

	// Escape closes panels.
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (navBtn && navBtn.getAttribute('aria-expanded') === 'true') { toggle(navBtn, mobileNav, false); navBtn.focus(); }
		if (searchBtn && searchBtn.getAttribute('aria-expanded') === 'true') { toggle(searchBtn, searchPanel, false); searchBtn.focus(); }
	});

	// Header shadow on scroll.
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}
})();
