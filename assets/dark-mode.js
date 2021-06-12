(function () {
	'use strict';

	var KEY = 'wpdmt-theme';
	var root = document.documentElement;

	function save(theme) {
		try { localStorage.setItem(KEY, theme); } catch (e) {}
	}

	function apply(dark) {
		root.classList.toggle('wpdmt-dark', dark);
		document.querySelectorAll('.wpdmt-toggle').forEach(function (btn) {
			btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
		});
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.wpdmt-toggle');
		if (!btn) return;
		var dark = !root.classList.contains('wpdmt-dark');
		apply(dark);
		save(dark ? 'dark' : 'light');
	});

	// Follow OS changes only while the visitor has not picked a theme.
	if (window.wpdmtSettings && wpdmtSettings.followOs && window.matchMedia) {
		var mq = window.matchMedia('(prefers-color-scheme: dark)');
		var onChange = function (ev) {
			var saved = null;
			try { saved = localStorage.getItem(KEY); } catch (e) {}
			if (!saved) apply(ev.matches);
		};
		if (mq.addEventListener) mq.addEventListener('change', onChange);
		else if (mq.addListener) mq.addListener(onChange);
	}

	apply(root.classList.contains('wpdmt-dark'));
})();
