=== alanjmrt94 Community Payment Gateway for Payway ===
Contributors: alanjmrt94
Donate link: https://github.com/alanjmrt94
Tags: woocommerce, payments, payway, decidir, argentina
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.2.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Independent WooCommerce payment gateway for Payway/Decidir. Community fork — not an official Payway product.

== Description ==

**alanjmrt94 Community Payment Gateway for Payway** connects your WooCommerce store to Payway/Decidir (browser tokenization + server-side charge).

This is an **independent community fork** maintained by Alan Martinez (https://github.com/alanjmrt94). It is **not** developed, endorsed, or supported by Payway.

Based on https://github.com/payway-ar/plugin-woocommerce 0.3.3. Settings and tables (`prisma_payway_*`) are reused so you can migrate without losing banks, cards, promotions, or keys. WordPress slug: `alanjmrt94-community-gateway-payway`.

= Highlights =

* Classic checkout and WooCommerce Blocks
* Amounts from the server-side order total (not the DOM)
* PHP SDK Decidir/Payway 2.0.10 — amounts in **cents**
* Admin menu: Setup, Banks, Cards, Promotions, Recent Payments, Status
* Cybersource support when your merchant site requires Fraud Detection
* HPOS compatible
* Private key never sent to the storefront

= Manuals =

* Spanish PDF: `docs/payway-woo-v2-manual-es.pdf`
* English PDF: `docs/payway-woo-v2-manual-en.pdf`
* Markdown source: `docs/manual/` and `docs/manual/en/`

= Disclaimer =

Not an official Payway product. Obtain Site Id and API keys from your Payway merchant portal. The fork author does not issue credentials.

== Installation ==

1. Upload the plugin ZIP so the folder `alanjmrt94-community-gateway-payway` lands in `wp-content/plugins/`, or install via **Plugins → Add New → Upload Plugin**.
2. Activate **alanjmrt94 Community Payment Gateway for Payway**.
3. Go to **WooCommerce → Settings → Payments → alanjmrt94 Community Payment Gateway for Payway** and enable the method with Sandbox or Production keys.
4. Open **Payway → Setup**: apply recommended config and seed banks/cards/promotions if needed.
5. Set WooCommerce decimals to **2** and currency to ARS or USD.
6. Run a sandbox payment before going live.

== Frequently Asked Questions ==

= Is this official Payway software? =

No. It is a community fork by Alan Martinez (https://github.com/alanjmrt94).

= Where do I get API keys? =

From the Payway developer portal / merchant backoffice. Sandbox and Production keys differ. This plugin does not create keys.

= Why is the method missing at checkout? =

Check Enabled, keys for the active environment, at least one applicable promotion, ARS/USD currency, decimals = 2, and **Payway → Status**.

= Cybersource error 10734? =

Some merchant sites require Fraud Detection. Keep Cybersource ON and complete billing address (street + door number). Do not turn CS off as a generic fix.

= Does it support refunds from WooCommerce? =

Not yet. The gateway does not declare `refunds` in `supports` in 2.2.x.

== External services ==

This plugin connects to Payway / Decidir (Payway S.A.U.) to tokenize cards in the shopper browser and to create or query payments. The merchant must have a Payway online-sales account and API keys. The plugin does not send data until the merchant enables the gateway and a shopper pays (or an admin opens Recent Payments).

= decidir.js (browser tokenization) =

Loaded on checkout from `https://ventasonline.payway.com.ar/static/v2.6.4/decidir.js` (sandbox and production share this script host; the public key selects the environment).

Card number, expiry, CVV, and cardholder name are sent from the shopper browser to Payway so a one-time token can be created. The private API key is not sent to the browser.

= Payway REST API =

Server-side calls use:

* Sandbox: `https://developers-ventasonline.payway.com.ar/api/v2`
* Production: `https://ventasonline.payway.com.ar/api/v2`

When a shopper places an order, the store sends the payment token, amount (in cents), currency, installments, Site Id, merchant transaction id, customer email and billing data required by the API, and (if enabled) Cybersource fraud-detection fields. The merchant private key authenticates those requests. Recent Payments in wp-admin lists transactions for the configured Site Id.

These services are provided by Payway S.A.U.: [terms of service](https://ayuda.payway.com.ar/legales), [privacy policy](https://ayuda.payway.com.ar/legales).

== Screenshots ==

1. Setup checklist (Payway → Setup)
2. Gateway settings (WooCommerce → Payments)
3. Recent Payments panel
4. Status / diagnostics

== Changelog ==

= 2.2.4 =
* Keep end dates when migrating existing promotions (`no_expiry` default 0)
* Sanitize checkout payment fields before filters; escape admin bank/card/promotion lists
* Terms and privacy links: https://ayuda.payway.com.ar/legales

= 2.2.3 =
* Directory review: display name alanjmrt94 Community Payment Gateway for Payway, slug alanjmrt94-community-gateway-payway

= 2.2.2 =
* Tested up to WordPress 7.2

= 2.2.1 =
* Directory review: display name Community Payment Gateway for Payway, slug community-gateway-payway
* Enqueue admin scripts; Requires at least 5.8; document Payway external services

= 2.2.0 =
* Debug Mode off by default; logger redacts payment tokens in debug logs
* WordPress slug, plugin folder, and text domain: payway-payment-community

= 2.1.0 =
* Checkout decidir.js v2.6.4 from ventasonline.payway.com.ar
* Developers API: https://developers-ventasonline.payway.com.ar/api/v2
* Production API: https://ventasonline.payway.com.ar/api/v2

= 2.0.7 =
* Spanish (es_AR) labels on Blocks checkout; default title Checkout Payway → Pago con Payway

= 2.0.5 =
* Plugin Check plugin_repo readiness: escaping, prepared SQL, translators comments, ABSPATH guards
* Bump Tested up to WordPress 7.1

= 2.0.4 =
* WordPress Coding Standards file names for scoped includes (class-wc-payway-*)
* PHPStan 2 cleanup in gateway error formatting

= 2.0.3 =
* Community brand assets; official Payway checkout icon
* Bilingual manuals/PDFs and WordPress.org store kit

= 2.0.2 =
* Admin notices, pagination, bank ordering, Blocks i18n, Setup blockers
* Cybersource unit_price from line totals; typed payment errors
* Spanish/English manuals and store assets preparation

= 2.0.0 =
* Breaking: PHP SDK V2.0.10 — amounts in cents
* Recent Payments, admin UX refresh, HPOS smoke

== Upgrade Notice ==

= 2.0.0 =
Breaking SDK change: amounts are sent in cents. Re-test a sandbox payment after upgrading.

== Store assets ==

WordPress.org SVN `/assets` (not inside the plugin ZIP):

* `banner-772x250.png`, `banner-1544x500.png`
* `icon-128x128.png`, `icon-256x256.png`, `icon.svg`
* Screenshots: `screenshot-1.png` … `screenshot-4.png`

Copies live in this repository under `docs/wordpress-org/` (and source brand under `assets/wordpress-org/`).
