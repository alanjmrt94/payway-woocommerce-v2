# 10. Seguridad operativa

Este plugin cobra con tarjeta. En producción un error de configuración puede filtrar datos de pago o keys. Esta sección resume qué se verificó en lab (2026-12-24, plugin **2.2.0**, celda `recommended`) y qué **no** se puede garantizar desde el plugin.

## Controles verificados

- La **Private Key** no aparece en el HTML/JS del checkout. El storefront solo recibe `site_id` + **Public Key** (necesario para tokenizar en el navegador).
- El monto cobrado sale del **total del pedido en servidor**, no del DOM.
- Admin Payway exige `manage_woocommerce` + nonce. Sin login, `/wp-admin/` redirige.
- El plugin no guarda PAN ni CVV. La tokenización es en el navegador contra Payway.
- Meta `_payway_payment_data` del pedido #48: método, marca, cuotas, status, detalle y Cybersource. Sin token ni PAN.
- `_payway_full_response` solo se escribe con Debug ON y con subset (`id`, `site_transaction_id`, status, amount, etc.).
- Logs: no aparecieron `private_key` ni `public_key` en el log Payway del 2026-12-24.
- Desde **2.2.0**, Debug viene **apagado** y el logger redacta `[token] => …` además del JSON.
- REST no autenticado no devolvió settings del gateway.
- El ZIP de release (`ci/bin/package-plugin-zip.sh`) excluye `resources/` del SDK (ejemplos con keys de muestra).

## Advertencias (producción)

1. **Debug Mode.** Desde 2.2.0 el default es **no** y el logger redacta tokens. Si una tienda ya tenía Debug = sí, el upgrade **no** lo apaga solo: hay que desmarcarlo. Con Debug ON el log puede seguir teniendo BIN y otros datos de diagnóstico. En producción: Debug = **no**. Si lo prendés por un incidente, borrá logs después y no los mandes a tickets.
2. **Public Key en el navegador.** Es esperable (Decidir.js). No es la Private Key. Igual: HTTPS obligatorio; no copies el HTML del checkout a tickets públicos.
3. **No instales desde el árbol git completo en un servidor público.** El lab monta `resources/` del SDK; esas URLs responden y el HTML de ejemplo incluye una Public Key de muestra y un PAN de prueba. Usá el ZIP de release.
4. **PHP 7.4** está en el mínimo declarado, pero esa rama ya no recibe parches de seguridad. En producción usá **PHP 8.2 u 8.3**.
5. **WP/WC viejos** (mínimo 5.8.3 / 6.0) sirven para compatibilidad, no como baseline segura de un checkout de pago.
6. Cybersource / 10734: si el comercio exige Fraud Detection, CS tiene que estar ON. Apagarlo no es un workaround seguro.

## Lo que este plugin no puede probar ni garantizar

- Infraestructura Payway/Decidir, WAF, ni el portal Mi Payway.
- PCI-DSS del hosting, del tema o de otros plugins.
- Que un administrador comprometido no lea keys en WooCommerce → Pagos (ahí sí están, como en cualquier gateway).
- Pentest completo de WordPress/WooCommerce core.
- Rotación automática de keys.

Si algo de esa lista aplica a tu tienda, tratalo fuera de este plugin (hosting, WAF, backups, 2FA admin).

## Checklist producción

1. HTTPS en todo el checkout.
2. Sandbox **off**; keys de **producción**.
3. Debug **off**.
4. Cybersource alineado al comercio.
5. PHP 8.2+ · WP y WooCommerce **últimas estables** · HPOS on.
6. Instalar solo el ZIP `alanjmrt94-community-gateway-payway-<versión>.zip`.
7. Revisar que `wc-logs` no sea público (`uploads/wc-logs` no debe servirse por HTTP).
8. 2FA en cuentas admin; no reutilizar passwords del lab (`admin`/`admin`).

## Matriz recomendada para operar con seguridad

Detalle: [`../compatibility-matrix.md`](../compatibility-matrix.md).

| Uso | Celda / stack | Por qué |
|---|---|---|
| **Producción** | WP última estable + WC última estable + **PHP 8.2/8.3** + MariaDB 10.11 + HPOS on + HTTPS | Parches de seguridad al día |
| Lab diario / UAT | `recommended`: WP 6.7.2 / WC 9.4.0 / PHP 8.1 / HPOS on | Celda fija y repetible |
| No usar en prod | `min` y `wp60-wc60-php74` (PHP 7.4) | PHP EOL; solo piso de compatibilidad |
