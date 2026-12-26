/* global $altcha */

(function (script) {
	'use strict';

	// A separate worker file: the widget's embedded one is refused by strict content security policies.
	var workerUrl = new URL('pbkdf2.js', script.src);
	$altcha.algorithms.set('PBKDF2/SHA-256', function () {
		return new Worker(workerUrl);
	});

	document.querySelectorAll('altcha-widget[data-strings]').forEach(function (widget) {
		var strings = Object.assign({}, $altcha.i18n.get('en'), JSON.parse(widget.dataset.strings));
		$altcha.i18n.set(widget.getAttribute('language'), strings);
	});
})(document.currentScript);
