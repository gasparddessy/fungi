/* ==========================================================================
   Refungi - mini-cart drawer (WooCommerce)
   The drawer body is server-rendered by WooCommerce (woocommerce_mini_cart)
   and refreshed through WooCommerce cart fragments
   (woocommerce_add_to_cart_fragments in inc/woocommerce.php). This file
   only opens/closes the drawer and reacts to fragment refresh events.
   It never stores a cart, never prices anything and never simulates an
   order. The mockup js/cart.js localStorage engine is NOT used live.
   ========================================================================== */
(function ($) {
	'use strict';
	if (!$) return;
	var $drawer, $overlay, lastFocus = null;

	function ensure() {
		$drawer = $('[data-refungi-drawer]');
		$overlay = $('[data-refungi-overlay]');
		return $drawer.length > 0;
	}
	function lock(lockIt) {
		document.documentElement.classList.toggle('is-locked', !!lockIt);
		document.documentElement.classList.toggle('drawer-open', !!lockIt);
	}
	function open() {
		if (!ensure()) return;
		lastFocus = document.activeElement;
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$overlay.addClass('is-open');
		$drawer[0].inert = false;
		lock(true);
		var btn = $drawer.find('[data-drawer-close]').get(0);
		if (btn) setTimeout(function () { btn.focus({ preventScroll: true }); }, 80);
	}
	function close() {
		if (!ensure() || !$drawer.hasClass('is-open')) return;
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$overlay.removeClass('is-open');
		$drawer[0].inert = true;
		lock(false);
		if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
	}
	window.Refungi = window.Refungi || {};
	window.Refungi.openCart = open;
	window.Refungi.closeCart = close;

	$(function () {
		if (!ensure()) return;
		$drawer[0].inert = true;
		$(document).on('click', '[data-cart-open]', function (e) {
			e.preventDefault();
			open();
		});
		$(document).on('click', '[data-drawer-close]', function () { close(); });
		$(document).on('keydown', function (e) {
			if (e.key === 'Escape') close();
		});
		$(document.body).on('added_to_cart', function () {
			// WC refreshes fragments itself; open once they land.
			$(document.body).one('wc_fragments_refreshed', function () {
				setTimeout(open, 120);
			});
		});
		$(document.body).on('wc_fragments_refreshed', function () {
			var $count = $('[data-cart-count]');
			$count.removeClass('bump');
			void ($count.get(0) && $count.get(0).offsetWidth);
			$count.addClass('bump');
			if (ensure()) {
				var hasItems = $drawer.find('.mini_cart_item').length > 0;
				$drawer.toggleClass('is-empty', !hasItems);
			}
		});
	});
})(window.jQuery);
