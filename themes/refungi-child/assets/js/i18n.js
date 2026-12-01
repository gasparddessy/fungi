/* ==========================================================================
   Refungi - JS string lookup (WordPress version)
   FR is the source language. PHP localizes window.RefungiL10n with the
   active language dictionary (translated in WPML / theme text domain).
   No language redirect lives here: WPML owns FR/NL/EN URLs (guide s.5,
   plan: never enqueue a first-visit redirect that can hit bots or
   payment return URLs).
   ========================================================================== */
(function () {
	'use strict';
	var R = (window.Refungi = window.Refungi || {});
	var dict = window.RefungiL10n || {};
	R.locale = dict.locale || 'fr-BE';
	R.lang = dict.lang || 'fr';
	R.root = dict.root || '';
	R.cartUrl = dict.cartUrl || '';
	R.checkoutUrl = dict.checkoutUrl || '';
	R.isCommerce = !!dict.isCommerce;
	R.t = function (s, vars) {
		var out = dict.strings && dict.strings[s] ? dict.strings[s] : s;
		if (vars) {
			out = out.replace(/\{(\w+)\}/g, function (m, k) {
				return vars[k] != null ? vars[k] : m;
			});
		}
		return out;
	};
})();
