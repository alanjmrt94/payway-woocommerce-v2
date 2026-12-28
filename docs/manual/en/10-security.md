# 10. Operational security

This plugin charges cards. In production a bad setting can leak payment data or keys. This section records what lab verified (2026-12-24, plugin **2.2.0**, `recommended` cell) and what the plugin **cannot** guarantee.

## Verified controls

- The **Private Key** does not appear in checkout HTML/JS. The storefront only receives `site_id` + **Public Key** (needed to tokenize in the browser).
- The charged amount comes from the **server-side order total**, not the DOM.
- Payway admin requires `manage_woocommerce` + nonce. Logged-out `/wp-admin/` redirects.
- The plugin does not store PAN or CVV. Tokenization happens in the browser against Payway.
- Order #48 `_payway_payment_data`: method, brand, installments, status, details, Cybersource. No token or PAN.
- `_payway_full_response` is written only with Debug ON, and only a subset (`id`, `site_transaction_id`, status, amount, etc.).
- Logs: no `private_key` or `public_key` in the 2026-12-24 Payway log.
- From **2.2.0**, Debug defaults to **off** and the logger redacts `[token] => …` as well as JSON.
- Unauthenticated REST did not return gateway settings.
- The release ZIP (`ci/bin/package-plugin-zip.sh`) excludes SDK `resources/` (samples with demo keys).

## Warnings (production)

1. **Debug Mode.** From 2.2.0 the default is **no** and the logger redacts tokens. If a store already had Debug = yes, the upgrade does **not** turn it off: uncheck it. With Debug ON the log may still contain BIN and other diagnostic data. In production: Debug = **no**. If you enable it for an incident, delete logs afterwards and do not paste them into tickets.
2. **Public Key in the browser.** Expected (Decidir.js). It is not the Private Key. Still: HTTPS is required; do not paste checkout HTML into public tickets.
3. **Do not install the full git tree on a public server.** Lab mounts SDK `resources/`; those URLs respond and the sample HTML includes a demo Public Key and a test PAN. Use the release ZIP.
4. **PHP 7.4** is the declared minimum, but that branch no longer gets security patches. In production use **PHP 8.2 or 8.3**.
5. **Old WP/WC** (minimum 5.8.3 / 6.0) is for compatibility, not a safe baseline for a payment checkout.
6. Cybersource / 10734: if the merchant requires Fraud Detection, CS must stay ON. Turning it off is not a safe workaround.

## What this plugin cannot test or guarantee

- Payway/Decidir infrastructure, WAF, or the Mi Payway portal.
- PCI-DSS of hosting, theme, or other plugins.
- That a compromised administrator cannot read keys under WooCommerce → Payments (they are stored there, as with any gateway).
- Full WordPress/WooCommerce core pentest.
- Automatic key rotation.

If any of that applies to your store, handle it outside this plugin (hosting, WAF, backups, admin 2FA).

## Production checklist

1. HTTPS on the whole checkout.
2. Sandbox **off**; **production** keys.
3. Debug **off**.
4. Cybersource aligned with the merchant.
5. PHP 8.2+ · **latest stable** WP and WooCommerce · HPOS on.
6. Install only the ZIP `alanjmrt94-community-gateway-payway-<version>.zip`.
7. Confirm `wc-logs` is not public (`uploads/wc-logs` must not be served over HTTP).
8. 2FA on admin accounts; do not reuse lab passwords (`admin`/`admin`).

## Recommended matrix for secure operation

Details: [`../../compatibility-matrix.md`](../../compatibility-matrix.md).

| Use | Cell / stack | Why |
|---|---|---|
| **Production** | Latest stable WP + latest stable WC + **PHP 8.2/8.3** + MariaDB 10.11 + HPOS on + HTTPS | Current security patches |
| Daily lab / UAT | `recommended`: WP 6.7.2 / WC 9.4.0 / PHP 8.1 / HPOS on | Fixed, repeatable cell |
| Do not use in prod | `min` and `wp60-wc60-php74` (PHP 7.4) | PHP EOL; compatibility floor only |
