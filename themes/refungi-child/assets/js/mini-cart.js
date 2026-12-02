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
	var OPEN_CART_KEY = 'refungi_open_cart';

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
		$(document).on('submit', 'form.cart', function () {
			try { sessionStorage.setItem(OPEN_CART_KEY, '1'); } catch (err) {}
		});
		$(document.body).on('added_to_cart', function () {
			try { sessionStorage.removeItem(OPEN_CART_KEY); } catch (err) {}
			// Open directly. WooCommerce applies the response
			// fragments before it triggers added_to_cart, so the
			// drawer body is already fresh here. Waiting for the
			// next wc_fragments_refreshed missed the opening on
			// live: the cart-fragments listener is bound before
			// this one and can fire that event during this same
			// added_to_cart dispatch, before a .one() registered
			// here would ever see it (0.2.4 live check).
			setTimeout(open, 120);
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
		var shouldOpen = null;
		try { shouldOpen = sessionStorage.getItem(OPEN_CART_KEY); } catch (err) {}
		if (shouldOpen === '1') {
			try { sessionStorage.removeItem(OPEN_CART_KEY); } catch (err2) {}
			if (document.querySelector('.woocommerce-message') && $drawer.find('.mini_cart_item').length > 0) {
				setTimeout(open, 150);
			}
		}
	});
})(window.jQuery);
