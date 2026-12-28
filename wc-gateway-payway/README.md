# alanjmrt94 Community Payment Gateway for Payway

Plugin WooCommerce para Payway/Decidir — **fork independiente** (no oficial de Payway).  
Disclaimer y licencia: ver el [README del repositorio](../README.md). Mantenedor: Alan Martinez ([alanjmrt94](https://github.com/alanjmrt94)).

**Versión:** **2.2.3** — header `Version:` de `index.php` (única fuente de verdad).  
**SDK PHP:** 2.0.10 (montos en **centavos**).

**No lo uses en producción** sin probar antes en un clon del sitio.

## Requisitos

- WordPress >= 5.8.3  
- WooCommerce >= 6.0 (probado hasta lo declarado en el header del plugin; lab hasta 11.x)  
- PHP >= 7.4  
- MySQL >= 5.7 o MariaDB >= 10.2  
- Checkout **clásico** (`[woocommerce_checkout]`) y **WooCommerce Blocks** (si existe la API de payment methods)  
- Compatible con **HPOS** (meta vía CRUD; ver manual §8 del repo)

## Instalación

El ZIP debe traer la carpeta `alanjmrt94-community-gateway-payway` en la raíz. Subilo en **Plugins → Añadir nuevo → Subir plugin** o copialo a `wp-content/plugins/`.

## Configuración

1. WooCommerce → Ajustes → Pagos → **alanjmrt94 Community Payment Gateway for Payway** (Enabled + claves)
2. **Payway → Instalación**: checklist y defaults (banco Todos, tarjetas, promos)
3. Menú Payway: Banks / Cards / Promotions / **Recent Payments** / Status
4. Moneda ARS o USD; decimales de WooCommerce en **2**
5. Si falla: **Payway → Status**

### Credenciales

Salen del portal / backoffice Payway del comercio (sandbox y prod son distintas). Este fork no emite claves; si el portal no está claro, consultá a tu contacto comercial o a la mesa de Payway.

## Checkout y cuotas

- El monto enviado a Decidir sale del **pedido en servidor** (no del DOM).
- En checkout clásico, al cambiar envío o cupones (`updated_checkout`) se refresca el total usado para armar las cuotas.
- En Blocks, el total viene del carrito de la Store API; si cambia, se recalculan / limpian las cuotas.

## Cuándo no aparece el formulario

- Gateway deshabilitado o sin claves  
- Sin promociones aplicables (activas; con **Sin vencimiento** o fechas vigentes)  
- Checkout Blocks sin la API de payment methods (en WC recientes con Blocks, el medio sí se registra)

## Migración desde el plugin original

Slug WordPress `alanjmrt94-community-gateway-payway`. Se reutilizan options y tablas `prisma_payway_*` (el gateway id sigue siendo `payway_gateway`).

1. Anotá settings / bancos / promos (o backup de DB)  
2. Desactivá el original  
3. Reemplazá la carpeta por este fork (o subí el ZIP)  
4. Activá **alanjmrt94 Community Payment Gateway for Payway**  
5. Probá una operación en sandbox

## Docs y cambios

- [`docs/README.md`](../docs/README.md)  
- [`CHANGELOG.md`](../CHANGELOG.md)  
- [`LICENSE`](../LICENSE) (`GPL-2.0-or-later`)
