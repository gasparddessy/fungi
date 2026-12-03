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
	var THEME_FRAGMENT_SELECTORS = [
		'[data-cart-count]',
		'[data-drawer-count]',
		'[data-refungi-drawer-body]'
	];
	var pendingAjaxAddAt = 0;
	var fragmentsAppliedForAdd = false;
	var openTimer = null;

	function ensure() {
		$drawer = $('[data-refungi-drawer]');
		$overlay = $('[data-refungi-overlay]');
		return $drawer.length > 0;
	}
	function lock(lockIt) {
		document.documentElement.classList.toggle('is-locked', !!lockIt);
		document.documentElement.classList.toggle('drawer-open', !!lockIt);
	}
	function syncCartButtonLabel() {
		// The badge is refreshed by cart fragments; the aria-label on the
		// header button is not, so rewrite it from the same count.
		var t = (window.Refungi && window.Refungi.t) ? window.Refungi.t : function (s, vars) {
			var out = s;
			if (vars) out = out.replace(/\{(\w+)\}/g, function (m, k) { return vars[k] != null ? vars[k] : m; });
			return out;
		};
		var $badge = $('[data-cart-count]').first();
		var n = parseInt(($badge.text() || '').replace(/\D/g, ''), 10);
		if (isNaN(n) || $badge.prop('hidden')) n = 0;
		var label = !n ? t('Mon panier') : t(n > 1 ? 'Mon panier, {n} articles' : 'Mon panier, {n} article', { n: n });
		$('a.cart-btn[data-cart-open]').attr('aria-label', label);
	}
	function syncState(bumpBadge) {
		syncCartButtonLabel();
		if (bumpBadge) {
			var $count = $('[data-cart-count]');
			$count.removeClass('bump');
			void ($count.get(0) && $count.get(0).offsetWidth);
			$count.addClass('bump');
		}
		if (ensure()) {
			var hasItems = $drawer.find('.mini_cart_item').length > 0;
			$drawer.toggleClass('is-empty', !hasItems);
		}
	}
	function applyThemeFragments(fragments) {
		if (!fragments || typeof fragments !== 'object') return;
		// Only apply our own 3 drawer/header selectors when WooCommerce's
		// updateFragments has not replaced them yet (or was interrupted by a
		// third-party listener). Never evaluate plugin script placeholders
		// such as div.wc-facebook-pixel-event-placeholder here.
		for (var i = 0; i < THEME_FRAGMENT_SELECTORS.length; i++) {
			var sel = THEME_FRAGMENT_SELECTORS[i];
			if (typeof fragments[sel] === 'string' && $(sel).length) {
				$(sel).replaceWith(fragments[sel]);
			}
		}
	}
	function open() {
		if (!ensure()) return;
		syncState(false);
		if (!$drawer.hasClass('is-open')) {
			lastFocus = document.activeElement;
		}
		$('.site-header').removeClass('is-hidden');
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$overlay.addClass('is-open');
		$drawer[0].inert = false;
		lock(true);
		var btn = $drawer.find('[data-drawer-close]').get(0);
		if (btn) setTimeout(function () { btn.focus({ preventScroll: true }); }, 80);
	}
	function scheduleOpen(delay, fragments) {
		if (openTimer) clearTimeout(openTimer);
		openTimer = setTimeout(function () {
			openTimer = null;
			if (fragments && !fragmentsAppliedForAdd) {
				applyThemeFragments(fragments);
				fragmentsAppliedForAdd = true;
			}
			syncState(true);
			open();
		}, typeof delay === 'number' ? delay : 60);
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

	// Track AJAX add-to-cart intent in capture phase before any plugin
	// listener runs, so wc_fragments_loaded / XHR completion can still
	// open the drawer even if an earlier added_to_cart listener throws.
	document.addEventListener('click', function (e) {
		if (!e.target || !e.target.closest) return;
		var btn = e.target.closest('.ajax_add_to_cart[data-product_id]');
		if (btn) {
			pendingAjaxAddAt = Date.now();
			fragmentsAppliedForAdd = false;
		}
	}, true);

	$(function () {
		if (ensure()) {
			$drawer[0].inert = !$drawer.hasClass('is-open');
			syncState(false);
		}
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
		$(document.body).on('adding_to_cart', function () {
			pendingAjaxAddAt = Date.now();
			fragmentsAppliedForAdd = false;
		});
		$(document.body).on('added_to_cart', function (e, fragments) {
			pendingAjaxAddAt = 0;
			try { sessionStorage.removeItem(OPEN_CART_KEY); } catch (err) {}
			scheduleOpen(60, fragments);
		});
		// WooCommerce add-to-cart.min.js triggers wc_fragments_loaded (not
		// wc_fragments_refreshed) after updateFragments(). Sync .is-empty +
		// badge on both, and open if an AJAX add was in flight.
		$(document.body).on('wc_fragments_loaded wc_fragments_refreshed', function (e) {
			if (e && e.type === 'wc_fragments_loaded') {
				fragmentsAppliedForAdd = true;
			}
			syncState(true);
			if (e && e.type === 'wc_fragments_loaded' && pendingAjaxAddAt && (Date.now() - pendingAjaxAddAt < 15000)) {
				pendingAjaxAddAt = 0;
				scheduleOpen(40);
			}
		});
		// Fallback if a third-party listener throws synchronously inside
		// added_to_cart before our jQuery listener is reached (in jQuery 3.x,
		// a throw inside settings.success exits before jqXHR Deferred callbacks
		// resolve, whereas jqXHR.readyState === 4 and responseJSON are already set).
		$(document).on('ajaxSend', function (e, jqXHR, settings) {
			if (!settings || typeof settings.url !== 'string' || settings.url.indexOf('wc-ajax=add_to_cart') === -1) return;
			if (!jqXHR) return;
			pendingAjaxAddAt = Date.now();
			fragmentsAppliedForAdd = false;
			var polls = 0;
			var timer = setInterval(function () {
				polls++;
				if (!pendingAjaxAddAt || polls > 50) {
					clearInterval(timer);
					return;
				}
				if (jqXHR.readyState === 4) {
					clearInterval(timer);
					setTimeout(function () {
						if (!pendingAjaxAddAt) return;
						var resp = jqXHR.responseJSON;
						if (resp && !resp.error && resp.fragments) {
							pendingAjaxAddAt = 0;
							scheduleOpen(20, resp.fragments);
						}
					}, 100);
				}
			}, 100);
		});
		var shouldOpen = null;
		try { shouldOpen = sessionStorage.getItem(OPEN_CART_KEY); } catch (err) {}
		if (shouldOpen === '1') {
			try { sessionStorage.removeItem(OPEN_CART_KEY); } catch (err2) {}
			if (document.querySelector('.woocommerce-message') && ensure() && $drawer.find('.mini_cart_item').length > 0) {
				setTimeout(open, 150);
			}
		}
	});
})(window.jQuery);
