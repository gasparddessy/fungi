# Refungi Child

Child theme for [refungi.be](https://refungi.be). Parent is Bridge
(`Template: bridge`, folder `wp-content/themes/bridge`). This theme's
own folder is `refungi-child`. Do not deploy it over `bridge` or
`bridge-child`, and do not commit the parent theme.

Version 0.2.0 prepares Dimitri's mockup design without activating
anything by itself. Deploying the folder does not switch the theme;
production keeps its currently active theme until someone activates
Refungi Child in wp-admin after the Bpost + Stripe gate. Per the
1 Dec 2026 independent review, the live active theme is Bridge
Child (a v0.1 Refungi Child folder sits unused on the server), so
the visual rollback is re-activating Bridge Child.

## What is inside

- `header.php`, `footer.php`: mockup chrome, WPML footer switcher.
- `front-page.php`, `page-notre-projet.php`, `page-visites.php`
  (plus slug aliases for the live translated Visites pages): mockup
  pages. Visites shows the mockup request form (wp_mail to
  hello@refungi.be). Bookly stays installed and is not the public
  card. `page.php` sends WooCommerce cart, checkout and
  account pages to a wide commerce layout, never the 760px legal
  column, and the mockup button reset / no-vt link interceptor are
  disabled or narrowed there.
- `woocommerce/single-product.php`: La box layout around WooCommerce
  data and the standard add-to-cart form. Dynamic price only.
- `woocommerce.php`, `inc/woocommerce.php`,
  `assets/css/woocommerce.css`: visual WooCommerce layer. Cart,
  checkout and thank-you keep native WC templates, fields and hooks.
  The mini-cart drawer is refreshed by WC cart fragments.
- `assets/css/style.css`: mockup stylesheet. `assets/css/fonts.css`
  plus `assets/fonts/sora/`: self-hosted Sora (OFL). No Google Fonts.
- `assets/js/main.js`: mockup interactions, with mockup cart hooks
  unbound. `assets/js/mini-cart.js`: drawer open/close on fragments.
- `reference/`: mockup `cart.js`, `lang.js`, `consent.js` kept as
  `.txt` references only. Never enqueue them.
- `docs/mockup-integration.md`: what landed, what is blocked, and
  the pre-activation steps. `docs/checkout-regression-checklist.md`:
  Bpost, Stripe, bank-transfer and cart tests for staging and for
  production activation. `docs/redirections-301-UNUSED.csv`: proposed
  redirects, annotated, not imported. Never 301 an account page to a
  home page.

## Hard lines kept in code

- Live kit price stays in WooCommerce (17,95 EUR today). The mockup
  24,95 EUR appears nowhere in enqueued code or templates.
- bpost Shipping Manager and its live rates stay. No 3,99 EUR flat
  rate, no new farm-pickup method in code.
- Stripe (Bancontact and iDEAL as enabled live) plus bank transfer
  stay. No gateway is added, removed or simulated.
- Live legal and CGV content is untouched.
- No first-visit language redirect. WPML owns FR/NL/EN URLs.

Deploy and activation steps are in the repository root README.
