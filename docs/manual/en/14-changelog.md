# 14. Changelog

Merchant-oriented summary. Full detail: root [`CHANGELOG.md`](../../../CHANGELOG.md).

Notable changes versus original [payway-ar/plugin-woocommerce](https://github.com/payway-ar/plugin-woocommerce) **0.3.3**.

## [2.2.4] — 2026-12-30

### Fixed

- Upgrades from the original plugin keep promotion end dates.
- Checkout sanitization and escaped admin lists.
- Terms and privacy links: `https://ayuda.payway.com.ar/legales`.
- Version **2.2.4**.

## [2.2.3] — 2026-12-28

### Fixed

- Name **alanjmrt94 Community Payment Gateway for Payway** and slug **`alanjmrt94-community-gateway-payway`**.
- Version **2.2.3**.

## [2.2.2] — 2026-12-24

### Fixed

- `Tested up to: 7.2` (current stable WordPress).
- Version **2.2.2**.

## [2.2.1] — 2026-12-24

### Fixed

- Name **Community Payment Gateway for Payway** and slug **`community-gateway-payway`**.
- WordPress.org review fixes (admin scripts, minimum WP version, external services).
- Version **2.2.1**.

## [2.2.0] — 2026-12-24

### Fixed

- Debug **off by default**; the logger no longer leaves payment tokens in clear text.
- WordPress slug **`payway-payment-community`**.
- Version **2.2.0**.

## [2.1.0] — 2026-12-24

### Changed

- Checkout `decidir.js` **v2.6.4** from `ventasonline.payway.com.ar`.
- Developers API: `https://developers-ventasonline.payway.com.ar/api/v2`.
- Production API: `https://ventasonline.payway.com.ar/api/v2`.
- Version **2.1.0**.

## [2.0.7] — 2026-12-24

### Added

- Blocks checkout `es_AR`: Payway form labels and default title **Pago con Payway**.
- Version **2.0.7**.

## [2.0.5] — 2026-11-24

### Fixed

- Plugin Check / Tested up to 7.1.
- Version **2.0.5**.

## [2.0.4] — 2026-11-24

### Fixed

- WPCS file names and PHPStan 2 cleanup.
- Version **2.0.4**.

## [2.0.3] — 2026-11-23

### Added

- Community brand + official Payway checkout logo; EN manuals/PDFs; WordPress.org kit.
- Version **2.0.3**.

## [2.0.2] — 2026-11-23

### Added / Fixed (November lote)

- Key/promo notices, admin pagination, bank ordering, Blocks i18n, Setup blockers / debit 1-installment.
- CS `unit_price` from line totals; typed errors; Debug OFF without wide `full_response` meta.
- Spanish manual under `docs/manual/`; version **2.0.2**.

## [2.0.0] — 2026-11-23

### Changed

- **Breaking:** PHP SDK Decidir/Payway **V1.4.0 → V2.0.10**. Amounts in **cents** (SDK V2 no longer ×100).
- Unified vendor under `wc-gateway-payway/decidir/` (Composer bridge).
- SDK PHP prod endpoint: `https://ventasonline.payway.com.ar`.
- Admin: menu **Setup → Banks → Cards → Promotions → Recent Payments → Status**; WC settings sections; tips and notices.
- **Recent Payments** panel (`PaymentList`) with WC order link.
- Version **2.0.0**; SDK codebase `2.0.10`.

### Verified (UAT sandbox)

- Classic #14 and Blocks #16 approved (CS green).
- Typed decline PAN `…4999`.
- Smoke `min` / `recommended` / `latest-hpos-on` / `latest-hpos-off`.

### Migration

Replace folder/ZIP; re-test sandbox. No settings/table migration.
