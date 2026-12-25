# WowPress (parche Thrallguards)

Versión corregida de **WowPress**, el plugin de WordPress que agrega los globitos de [Wowhead](https://www.wowhead.com) a los ítems de World of Warcraft.

El plugin original (1.0.0) tiene una vulnerabilidad publicada, los sitios de su autor ya no existen y no hay una versión oficial corregida. Este repositorio la arregla.

## Qué corrige

**CVE-2026-5508** — XSS almacenado, gravedad media ([ficha en WPScan](https://wpscan.com/vulnerability/deca6dd0-ccd0-4c79-94b9-1f30238921fc/)).

El shortcode `[wowpress]` ponía los atributos `id` y `extra` directo en el HTML, sin limpiarlos. Un usuario con rol Colaborador o superior podía meter código que se ejecutaba en el navegador de quien viera la nota.

En la 1.0.1:

- `id` acepta solo números (`absint`).
- `extra` se escapa (`esc_attr`).
- Los enlaces y el script de Wowhead van por `https`.
- El archivo no se puede abrir directo desde el navegador.
- `Update URI: false`, para que una actualización automática no pise el parche.

El primer commit es el original sin tocar, así que el cambio completo se ve en el [historial](../../commits/main).

## Instalación

1. Bajá el código (**Code → Download ZIP**).
2. Copiá los archivos en `wp-content/plugins/wowpress/`, reemplazando los que haya.
3. Activá el plugin si no lo estaba.

La carpeta tiene que llamarse `wowpress` para reemplazar al original.

## Uso

```
[wowpress id="19019"]
[wowpress id="19019" extra="ilvl=100"]
```

Los enlaces comunes a Wowhead dentro de una nota también muestran el globito.

## Créditos y licencia

Plugin original de **Matt «The Yeti» Burnett** ([WordPress.org](https://wordpress.org/plugins/wowpress/)). Parche de Thrallguards, 2026-12-25. No es una versión oficial del autor.

Licencia [GPLv2](LICENSE), la misma del original. Se ofrece sin garantía.
