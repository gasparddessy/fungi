# Checkout regression checklist (Bpost + Stripe + WooCommerce)

Run on staging first, then again after any production theme
activation, before announcing the new design. Use test or low-value
real orders as Chris directs. Never test with the mockup cart:
every step below starts from the real WooCommerce product page.

Gate (Chris, 1 Dec 2026): no theme switch is done until the bpost
and Stripe journeys pass end to end. This theme changes presentation
only, so any failure here is a stop signal, not a reason to patch
gateway or shipping settings inside the theme.

## 0. Baseline before touching the theme

- [ ] Active theme recorded (Appearance > Themes screenshot/name).
      Expected today: Bridge Child active, Refungi Child installed
      but unused. Rollback target is Bridge Child.
- [ ] JetBackup full backup taken and restorable.
- [ ] Product in cart is the live kit at 17,95 EUR (not 24,95 EUR).
- [ ] Checkout is not served from page cache (place a test order and
      confirm totals, shipping and payment sections are fresh).
      Confirm W3TC page-cache exclusions cover the real slugs
      /panier-2/, /commander/, /mon-compte/ and WPML equivalents.
      Leftover /checkout/ and /panier/ are already page-cached live
      (pre-existing): exclude or retire them deliberately, never by
      importing the 301 CSV and never with a full cache flush.
- [ ] Stripe dashboard in the same mode (test/live) as the site
      setting being verified. Enabled methods recorded (expect
      Bancontact and iDEAL as seen live; note card wording vs actual
      enabled methods and resolve before go-live).

## 1. Cart and mini-cart (fragments)

- [ ] Add the kit from the product page: header count increments,
      drawer opens with the right product, quantity and subtotal.
- [ ] Add the kit from the home split-card button (0.2.4): no page
      reload, header count increments, drawer opens with the kit.
      With JS off, the same button still adds via the classic URL.
- [ ] Mini-cart product name shows in normal casing (not uppercase).
- [ ] Cart page (FR/NL/EN): "Mon panier" / "Mijn mandje" / "My basket"
      heading, mockup line rows and summary card; coupon and update
      buttons still apply / refresh, shipping calculator still works.
- [ ] Cart at exactly 960px (0.2.5): totals card stacks below the
      line items in one column (Bridge floats it right at 26.3%
      otherwise); PayPal express button still shows on the cart.
- [ ] Home AJAX add (0.2.6): after W3TC page + minify purge, test in a
      fresh incognito window (or with DevTools "Disable cache" on first
      load so no pre-0.2.6 `45cf2.js` minify bundle is served from the
      1-year browser cache). Scroll to the home kit card (header hidden),
      click "Ajouter au panier": no reload/redirect, drawer slides open
      automatically with `.is-empty` cleared, kit item + subtotal shown,
      and header count incremented even when marketing cookies / `fbq`
      are blocked.
- [ ] Change quantity in the drawer and on the cart page: totals
      refresh through WooCommerce fragments, no stale price.
- [ ] Remove the item: empty state shows, count hides.
- [ ] Reload and use browser back (bfcache): cart state matches
      WooCommerce, no duplicate or resurrected lines.
- [ ] Repeat in FR, NL and EN (WPML cart URLs stay in-language).

## 2. Bpost shipping (Shipping Manager)

- [ ] Belgian address: bpost method appears with the live rate
      (from 5,50 EUR as seen live, or current live grid). Total
      updates: product + shipping + tax matches the order review.
- [ ] Shipping Manager widget (SHM) opens, delivery options load,
      no JS error blocks selection (check browser console).
- [ ] Home delivery flow: choose it, place order, confirm the order
      stores the expected delivery method and address fields
      (bpost hidden fields populated, no empty delivery point ID
      where one is required).
- [ ] Pickup-point flow, if enabled live: select a point, place
      order, confirm point ID and label are on the order.
- [ ] Change address postcode: shipping refreshes, no cached rate.
- [ ] Non-Belgian address behaves exactly as live today (no new
      3,99 EUR flat rate, no farm-pickup method appears unless it
      already exists live and Chris confirms it).

## 3. Stripe payments

- [ ] Stripe is the preselected gateway when it is live today;
      bank transfer remains available and unchanged.
- [ ] Bancontact: full redirect to Stripe/bank, approve, return to
      the WooCommerce thank-you page (not home, not a 404, not a
      language redirect). Order is Processing/Completed as per live
      settings, stock and totals correct.
- [ ] Bancontact failure/cancel path: return lands on checkout with
      a clear notice, cart intact, can retry and succeed.
- [ ] iDEAL (if enabled): same success and failure journeys as
      Bancontact, bank selection completes.
- [ ] Return URLs keep language and order key: FR, NL and EN
      checkouts return to the matching thank-you page.
- [ ] No duplicate order on refresh of the thank-you page; payment
      intent in Stripe matches one WooCommerce order.
- [ ] Order e-mails (customer and admin) sent with correct totals,
      shipping method and payment label.

## 4. Bank transfer and other gateways

- [ ] Bank transfer order completes with on-hold status and the
      live instructions (order number reference) unchanged.
- [ ] PayPal Payments stays in its live state (enabled, hidden or
      Express) exactly as recorded in Phase 0. Not disabled by the
      theme switch.

## 5. Checkout fields and thank-you

- [ ] All live checkout fields present and required as before
      (name, e-mail, phone, street, postcode, town). No mockup field
      replaced a WooCommerce field.
- [ ] Terms checkbox still links to the live CGV page and blocks
      ordering when unchecked.
- [ ] Coupon field applies and removes correctly.
- [ ] Thank-you page shows order number, items, bpost method,
      payment method and totals; the 3-step how-to block does not
      replace any WooCommerce order detail.
- [ ] My-account order view opens (never redirected to home).

## 6. Presentation and rollback

- [ ] Checkout (FR/NL/EN): "Finaliser ma commande" heading, numbered
      cards, bpost heading no longer in English on FR/NL, and at
      375px no payment element extends past the right edge.
- [ ] Legal pages and CGV (FR/NL/EN): white 760px left-aligned
      article, no beige WPBakery band, no horizontal overflow at
      375px, wording unchanged. The beige lives on the WPBakery
      column (.vc_column-inner.vc_custom_…) and the 1100px width on
      Bridge .section_inner, not on .vc_row (0.2.5); the builder's
      duplicate first h1 stays hidden under the theme title.
- [ ] Header stays fixed at 960px and 375px, hides on scroll down
      and returns on scroll up; mobile menu, cart drawer and
      skip-link still stack above it.
- [ ] Header, footer, home, Notre projet, Visites and product pages
      match the mockup on desktop and mobile; Sora loads locally
      (no fonts.googleapis.com request in network tab).
- [ ] No second cookie banner appears; footer Cookies link behaves
      as live.
- [ ] Page cache purged (page cache only) after activation.
- [ ] Rollback drill: re-activate the previous theme, confirm home,
      shop, cart and checkout work, then decide go or no-go.
