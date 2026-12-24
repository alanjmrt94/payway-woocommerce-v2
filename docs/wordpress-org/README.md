# WordPress.org store assets

Archivos listos para el SVN `/assets` de WordPress.org (fuera del ZIP del plugin).

| Archivo | Uso |
|---|---|
| `banner-772x250.png` / `banner-1544x500.png` | Banner del directorio |
| `icon-128x128.png` / `icon-256x256.png` / `icon.svg` | Ícono del plugin |
| `screenshots/screenshot-*.png` | Capturas del listing |
| `readme.txt` | Listing en inglés (también copiado a `wc-gateway-payway/readme.txt`) |

Fuente de diseño: [`../../assets/wordpress-org/`](../../assets/wordpress-org/) · brand: [`../../assets/`](../../assets/).

Mantenedor: Alan Martinez ([alanjmrt94](https://github.com/alanjmrt94)).

Versión del kit alineada a **Stable tag 2.2.2** (`readme.txt`). El ZIP se genera en local con `ci/bin/package-plugin-zip.sh` → `ci/dist/community-gateway-payway-2.2.2.zip`. No subir a WordPress.org hasta pedido explícito.

## Submit

- Slug WordPress.org: **`community-gateway-payway`** (libre al 2026-12-24)
- Cuenta WordPress.org del contributor `alanjmrt94` (¿ya creada / verificada?)
- Subida SVN `assets/` + `trunk/` (solo con pedido explícito)
