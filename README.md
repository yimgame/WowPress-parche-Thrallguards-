# WowPress (parche Thrallguards)

Continuación de **WowPress**, el plugin de WordPress creado por **Matt «The Yeti» Burnett** (Yeti Cave Studio) que agrega los globitos de [Wowhead](https://www.wowhead.com) a los ítems de World of Warcraft.

El plugin quedó en la versión 1.0.0, con una vulnerabilidad publicada y sin corrección oficial, y los sitios de su autor (theyeticave.net y yeticavestudio.com) ya no están en línea. Este repositorio lo retoma desde ahí: conserva su trabajo y lo mantiene seguro.

## Qué corrige

**CVE-2026-5508** — XSS almacenado, gravedad media ([ficha en WPScan](https://wpscan.com/vulnerability/deca6dd0-ccd0-4c79-94b9-1f30238921fc/)).

El shortcode `[wowpress]` ponía los atributos `id` y `extra` directo en el HTML, sin limpiarlos. Un usuario con rol Colaborador o superior podía meter código que se ejecutaba en el navegador de quien viera la nota.

En la 1.0.1:

- `id` acepta solo números (`absint`).
- `extra` se escapa (`esc_attr`).
- Los enlaces y el script de Wowhead van por `https`.
- El archivo no se puede abrir directo desde el navegador.
- `Update URI: false`, para que una actualización automática no pise el parche.

El primer commit es el original sin tocar: acá se ve [todo lo que cambió](../../compare/2bc4327...main).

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

- **Autor original:** Matt «The Yeti» Burnett — [WowPress 1.0.0 en WordPress.org](https://wordpress.org/plugins/wowpress/). La idea y casi todo el código son suyos.
- **Continuación:** Thrallguards ([yimgame](https://github.com/yimgame)), desde la 1.0.1 (2026-12-25). Parche escrito con [Claude Code](https://claude.com/claude-code). No es una versión oficial del autor ni está avalada por él. Si Matt quiere retomarlo o sugerir algo, es bienvenido: puede abrir un issue.

Licencia [GPLv2](LICENSE), la misma del original. Se ofrece sin garantía.
