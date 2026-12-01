/* ==========================================================================
   REFUNGI - Interactions & animations (WordPress adaptation)
   - header qui se compacte / se cache au scroll
   - menu mobile (construit depuis le menu WordPress du header)
   - apparitions au scroll, parallaxe legere
   - accordeon, galerie produit, quantite (visuel uniquement)
   - formulaire de reservation de visite (aucun envoi simule: sans
     endpoint configure par le site, un message invite a ecrire a
     hello@refungi.be; Bookly reste le moteur live des visites)
   - transitions de page (repli pour les navigateurs sans View Transitions)
   Cart data-* hooks from the mockup (data-add-to-cart, data-price,
   data-ship) are intentionally NOT bound here: WooCommerce owns add to
   cart, prices and shipping. See assets/js/mini-cart.js.
   ========================================================================== */
(function () {
  'use strict';

  var R = (window.Refungi = window.Refungi || {});
  var doc = document.documentElement;
  var t = R.t || function (s) { return s; };   // traductions (js/i18n.js)
  var ROOT = R.root || '';
  var reduceQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  function reduced() { return reduceQuery.matches; }

  /* ------------------------------------------------------------------------
     Header
     ------------------------------------------------------------------------ */
  var header = document.querySelector('[data-header]');
  var lastY = window.scrollY;

  function updateHeader() {
    if (!header) return;
    var y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 24);
    var delta = y - lastY;
    if (Math.abs(delta) < 6) return;
    var locked = doc.classList.contains('menu-open') || doc.classList.contains('drawer-open');
    header.classList.toggle('is-hidden', !locked && delta > 0 && y > 480);
    lastY = y;
  }
  if (header) header.addEventListener('focusin', function () { header.classList.remove('is-hidden'); });

  /* ------------------------------------------------------------------------
     Menu mobile (construit à partir de la navigation)
     ------------------------------------------------------------------------ */
  var burger = document.querySelector('[data-burger]');
  if (burger && header) {
    var menu = document.createElement('div');
    menu.className = 'mobile-menu';
    menu.id = 'menu-mobile';
    menu.inert = true;
    var nav = document.createElement('nav');
    nav.setAttribute('aria-label', 'Menu');
    var ul = document.createElement('ul');
    header.querySelectorAll('.nav__links a').forEach(function (a) {
      var li = document.createElement('li');
      li.appendChild(a.cloneNode(true));
      ul.appendChild(li);
    });
    var liCart = document.createElement('li');
    var cartLink = document.createElement('a');
    cartLink.href = R.cartUrl || '#';
    cartLink.textContent = t('Panier');
    liCart.appendChild(cartLink);
    ul.appendChild(liCart);
    nav.appendChild(ul);
    menu.appendChild(nav);
    var foot = document.createElement('p');
    foot.className = 't-small mobile-menu__foot';
    foot.textContent = t('Des pleurotes cultivées sur le marc de café de Bruxelles.');
    menu.appendChild(foot);
    document.body.appendChild(menu);

    var setMenu = function (open) {
      doc.classList.toggle('menu-open', open);
      doc.classList.toggle('is-locked', open);
      menu.inert = !open;
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? t('Fermer le menu') : t('Ouvrir le menu'));
      if (open) header.classList.remove('is-hidden');
    };
    burger.addEventListener('click', function () { setMenu(!doc.classList.contains('menu-open')); });
    menu.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && doc.classList.contains('menu-open')) { setMenu(false); burger.focus(); }
    });
    var desktop = window.matchMedia('(min-width: 961px)');
    var onDesktop = function (e) { if (e.matches) setMenu(false); };
    if (desktop.addEventListener) desktop.addEventListener('change', onDesktop);
  }

  /* ------------------------------------------------------------------------
     Apparitions au scroll
     ------------------------------------------------------------------------ */
  var revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !reduced()) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px 80px 0px', threshold: 0.01 });
    var checkVisible = function () {
      var vh = window.innerHeight || document.documentElement.clientHeight;
      revealEls.forEach(function (el) {
        if (el.classList.contains('is-visible')) return;
        var rect = el.getBoundingClientRect();
        if (rect.top < vh + 40 && rect.bottom > -40) {
          el.classList.add('is-visible');
          io.unobserve(el);
        }
      });
    };
    revealEls.forEach(function (el) {
      var rect = el.getBoundingClientRect();
      var vh = window.innerHeight || document.documentElement.clientHeight;
      if (rect.top < vh + 40) el.classList.add('is-visible');
      else io.observe(el);
    });
    window.addEventListener('scroll', checkVisible, { passive: true });
    window.addEventListener('load', checkVisible, { once: true });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* ------------------------------------------------------------------------
     Parallaxe (volontairement très légère)
     data-parallax="0.16"      image plus haute que son cadre, glisse dedans (bornée)
     data-float="0.05"         l'élément dérive doucement par rapport au scroll
     data-hero-parallax="0.2"  fond de hero qui descend moins vite que la page
     data-scroll-zoom="0.08"   léger zoom pendant qu'on quitte le hero
     data-hero-drift="0.1"     le texte du hero remonte légèrement (sans fondu)
     ------------------------------------------------------------------------ */
  var items = [];
  function collect(attr, type, def) {
    document.querySelectorAll('[' + attr + ']').forEach(function (el) {
      items.push({ el: el, type: type, k: parseFloat(el.getAttribute(attr)) || def, y: 0 });
    });
  }
  collect('data-parallax', 'clamp', 0.16);
  collect('data-float', 'float', 0.05);
  collect('data-hero-parallax', 'hero', 0.2);
  collect('data-scroll-zoom', 'zoom', 0.08);
  collect('data-hero-drift', 'drift', 0.1);

  function updateParallax() {
    var vh = window.innerHeight;
    var sy = window.scrollY;
    for (var i = 0; i < items.length; i++) {
      var it = items[i];
      var el = it.el;
      var parent, r, y, max, h;
      if (it.type === 'clamp') {
        parent = el.parentElement;
        r = parent.getBoundingClientRect();
        if (r.bottom < -80 || r.top > vh + 80) continue;
        max = Math.max(0, (el.offsetHeight - parent.offsetHeight) / 2);
        y = -((r.top + r.height / 2) - vh / 2) * it.k;
        y = Math.max(-max, Math.min(max, y));
        el.style.translate = '0 ' + y.toFixed(1) + 'px';
      } else if (it.type === 'float') {
        r = el.getBoundingClientRect();
        var top = r.top - it.y;
        if (top + r.height < -150 || top > vh + 150) continue;
        y = -((top + r.height / 2) - vh / 2) * it.k;
        it.y = y;
        el.style.transform = 'translate3d(0,' + y.toFixed(1) + 'px,0)';
      } else if (it.type === 'hero') {
        h = el.parentElement.offsetHeight;
        if (sy > h + 100) continue;
        max = el.offsetHeight - h;
        y = Math.max(0, Math.min(max, sy * it.k));
        el.style.translate = '0 ' + y.toFixed(1) + 'px';
      } else if (it.type === 'zoom') {
        h = el.parentElement.offsetHeight || vh;
        if (sy > h + 100) continue;
        el.style.scale = (1 + Math.min(1, sy / h) * it.k).toFixed(4);
      } else if (it.type === 'drift') {
        if (sy > vh * 1.5) continue;
        el.style.transform = 'translate3d(0,' + (-sy * it.k).toFixed(1) + 'px,0)';
      }
    }
  }

  function resetParallax() {
    items.forEach(function (it) {
      it.el.style.translate = '';
      it.el.style.transform = '';
      it.el.style.scale = '';
      it.el.style.opacity = '';
    });
  }

  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      ticking = false;
      updateHeader();
      if (!reduced()) updateParallax();
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  if (reduceQuery.addEventListener) reduceQuery.addEventListener('change', function () { if (reduced()) resetParallax(); else onScroll(); });
  onScroll();

  /* ------------------------------------------------------------------------
     Flou progressif : convertit les points de départ / d'arrivée Figma
     (fractions du hero) en angle + positions de dégradé pour le calque.
     ------------------------------------------------------------------------ */
  function layoutProgressiveBlur() {
    document.querySelectorAll('[data-pblur]').forEach(function (el) {
      var pts = el.getAttribute('data-pblur').split(',').map(parseFloat);
      var box = el.parentElement;              // calque image (peut déborder du hero)
      var frame = box.offsetParent || box;     // hero = repère Figma
      var W = el.offsetWidth, H = el.offsetHeight;
      if (!W || !H) return;
      var ox = box.offsetLeft, oy = box.offsetTop;
      var sx = pts[0] * frame.offsetWidth - ox, sy = pts[1] * frame.offsetHeight - oy;
      var ex = pts[2] * frame.offsetWidth - ox, ey = pts[3] * frame.offsetHeight - oy;
      var ang = Math.atan2(ex - sx, -(ey - sy));       // 0 = vers le haut, sens horaire
      var dx = Math.sin(ang), dy = -Math.cos(ang);
      var L = Math.abs(W * dx) + Math.abs(H * dy);
      function pos(x, y) { return 50 + ((x - W / 2) * dx + (y - H / 2) * dy) / L * 100; }
      el.style.setProperty('--pb-angle', (ang * 180 / Math.PI).toFixed(2) + 'deg');
      el.style.setProperty('--pb-a', pos(sx, sy).toFixed(2) + '%');
      el.style.setProperty('--pb-b', pos(ex, ey).toFixed(2) + '%');
    });
  }
  layoutProgressiveBlur();
  window.addEventListener('resize', layoutProgressiveBlur);

  /* ------------------------------------------------------------------------
     Accordéon (un seul panneau ouvert à la fois)
     ------------------------------------------------------------------------ */
  document.querySelectorAll('[data-accordion]').forEach(function (acc) {
    acc.addEventListener('click', function (e) {
      var head = e.target.closest('.acc-head');
      if (!head) return;
      var item = head.closest('.acc-item');
      var open = !item.classList.contains('is-open');
      acc.querySelectorAll('.acc-item.is-open').forEach(function (other) {
        if (other !== item) {
          other.classList.remove('is-open');
          other.querySelector('.acc-head').setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.toggle('is-open', open);
      head.setAttribute('aria-expanded', String(open));
    });
  });

  /* ------------------------------------------------------------------------
     Galerie produit : la vignette cliquée passe en grand
     ------------------------------------------------------------------------ */
  document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
    var main = gallery.querySelector('[data-gallery-main]');
    if (!main) return;
    gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var thumb = btn.querySelector('img');
        var next = { src: thumb.getAttribute('src'), alt: thumb.alt };
        var prev = { src: main.getAttribute('src'), alt: main.alt };
        main.classList.add('is-swapping');
        setTimeout(function () {
          main.removeAttribute('srcset'); main.removeAttribute('sizes');
          thumb.removeAttribute('srcset'); thumb.removeAttribute('sizes');
          main.src = next.src; main.alt = next.alt;
          thumb.src = prev.src; thumb.alt = prev.alt;
          btn.setAttribute('aria-label', t('Afficher : {alt}', { alt: prev.alt }));
          var done = function () { main.classList.remove('is-swapping'); };
          if (main.complete) window.requestAnimationFrame(done);
          else main.addEventListener('load', done, { once: true });
        }, reduced() ? 0 : 260);
      });
    });
  });

  /* ------------------------------------------------------------------------
     Sélecteur de quantité (page produit)
     ------------------------------------------------------------------------ */
  document.querySelectorAll('[data-qty]').forEach(function (q) {
    var input = q.querySelector('input');
    var minus = q.querySelector('[data-qty-minus]');
    var plus = q.querySelector('[data-qty-plus]');
    if (!input || !minus || !plus) return;
    var min = parseInt(input.min, 10) || 1;
    var max = parseInt(input.max, 10) || 10;
    function sync() {
      var v = parseInt(input.value, 10);
      if (isNaN(v)) v = min;
      v = Math.max(min, Math.min(max, v));
      input.value = v;
      minus.disabled = v <= min;
      plus.disabled = v >= max;
    }
    minus.addEventListener('click', function () { input.value = (parseInt(input.value, 10) || min) - 1; sync(); });
    plus.addEventListener('click', function () { input.value = (parseInt(input.value, 10) || min) + 1; sync(); });
    input.addEventListener('change', sync);
    sync();
  });

  /* ------------------------------------------------------------------------
     Validation de formulaires
     ------------------------------------------------------------------------ */
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function validateField(input) {
    var wrap = input.closest('.field, .check-wrap');
    var msg = '';
    if (input.type === 'checkbox') {
      if (input.required && !input.checked) msg = t('Merci de cocher cette case pour continuer.');
    } else {
      var v = (input.value || '').trim();
      if (input.required && !v) msg = t('Ce champ est requis.');
      else if (v && input.type === 'email' && !EMAIL.test(v)) msg = t('Cette adresse e-mail semble incorrecte.');
      else if (v && input.dataset.pattern && !new RegExp(input.dataset.pattern).test(v)) msg = input.dataset.patternMsg || t('Format incorrect.');
      else if (v && input.type === 'number' && input.min && parseFloat(v) < parseFloat(input.min)) msg = t('Au moins {n}.', { n: input.min });
    }
    if (wrap) {
      wrap.classList.toggle('has-error', !!msg);
      var err = wrap.querySelector('.field__error');
      if (err) err.textContent = msg;
    }
    if (msg) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');
    return !msg;
  }

  function validateForm(form) {
    var firstInvalid = null;
    form.querySelectorAll('input, textarea, select').forEach(function (input) {
      if (input.disabled || input.type === 'radio' || input.closest('.collapsible:not(.is-open)')) return;
      if (!validateField(input) && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid) firstInvalid.focus();
    return !firstInvalid;
  }

  R.validateForm = validateForm;
  R.validateField = validateField;

  // Re-valide en direct un champ déjà en erreur
  document.addEventListener('input', function (e) {
    var wrap = e.target.closest && e.target.closest('.has-error');
    if (wrap && e.target.matches('input, textarea')) validateField(e.target);
  });
  document.addEventListener('change', function (e) {
    var wrap = e.target.closest && e.target.closest('.has-error');
    if (wrap && e.target.type === 'checkbox') validateField(e.target);
  });

  // Champ date : texte (placeholder du design) puis sélecteur natif au focus
  document.querySelectorAll('[data-date-input]').forEach(function (input) {
    var today = new Date().toISOString().slice(0, 10);
    input.addEventListener('focus', function () {
      if (input.type !== 'date') { input.type = 'date'; input.min = today; }
      if (input.showPicker) { try { input.showPicker(); } catch (err) { /* ignoré */ } }
    });
    input.addEventListener('blur', function () { if (!input.value) input.type = 'text'; });
  });

  // Envoi: POST only when the site configured a real endpoint via the
  // refungi_child_visite_endpoint filter / data-endpoint attribute.
  // No endpoint means no fake success: Bookly stays the live engine and
  // the visitor is told to write to hello@refungi.be.
  function send(form) {
    var endpoint = form.dataset.endpoint;
    if (!endpoint) return Promise.reject(new Error('no-endpoint'));
    return fetch(endpoint, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
      .then(function (res) { if (!res.ok) throw new Error('HTTP ' + res.status); });
  }

  // Réservation de visite
  document.querySelectorAll('[data-form="visite"]').forEach(function (form) {
    var btn = form.querySelector('button[type="submit"]');
    var msg = form.querySelector('[data-msg]');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      msg.className = 'form-msg';
      msg.textContent = '';
      if (!validateForm(form)) return;
      var label = btn.innerHTML;
      btn.classList.add('is-loading');
      btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> ' + t('Envoi…');
      send(form).then(function () {
        var success = document.createElement('div');
        success.className = 'success booking__success';
        success.setAttribute('tabindex', '-1');
        success.innerHTML =
          '<img src="' + ROOT + 'assets/icons/symbole.svg" width="56" height="56" alt="">' +
          '<p class="t-m">' + t('Merci, c’est noté !') + '</p>' +
          '<p class="t-text">' + t('On revient vers vous très vite pour caler la date de votre visite.') + '</p>';
        form.replaceWith(success);
        success.focus({ preventScroll: true });
      }).catch(function (err) {
        btn.classList.remove('is-loading');
        btn.innerHTML = label;
        msg.textContent = err && err.message === 'no-endpoint'
          ? t('La reservation en ligne arrive bientot. Ecrivez-nous a hello@refungi.be, on vous repond vite.')
          : t('Oups, l’envoi n’a pas marché. Réessayez dans un instant.');
        msg.classList.add('is-error');
      });
    });
  });

  /* ------------------------------------------------------------------------
     Liens temporaires (à compléter) : on évite le saut en haut de page
     ------------------------------------------------------------------------ */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[data-todo]');
    if (a && a.getAttribute('href') === '#') e.preventDefault();
  });

  /* ------------------------------------------------------------------------
     Transitions de page - repli quand View Transitions n'est pas supporte.
     Jamais sur les pages commerce WooCommerce (panier, commande,
     compte, corps de page ou lien dans .woocommerce / #payment) :
     aucun clic autour de bpost, Stripe ou du compte ne doit etre
     intercepte ni retarde. Double garde avec le PHP, qui n'ajoute
     pas la classe no-vt sur ces pages.
     ------------------------------------------------------------------------ */
  var isCommercePage = !!R.isCommerce || (document.body && /\bwoocommerce-(cart|checkout|account)\b/.test(document.body.className));
  if (doc.classList.contains('no-vt') && !isCommercePage) {
    document.addEventListener('click', function (e) {
      if (reduced() || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      var a = e.target.closest('a[href]');
      if (!a || a.closest('.woocommerce, #payment, .site-header, .drawer')) return;
      if (!a || (a.target && a.target !== '_self') || a.hasAttribute('download')) return;
      var url;
      try { url = new URL(a.getAttribute('href'), window.location.href); } catch (err) { return; }
      if (url.protocol !== window.location.protocol || url.host !== window.location.host) return;
      if (url.pathname === window.location.pathname && url.search === window.location.search) return;
      e.preventDefault();
      document.body.classList.add('is-leaving');
      setTimeout(function () { window.location.href = url.href; }, 300);
    });
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) document.body.classList.remove('is-leaving');
    });
  }
})();
