# Curso de plantillas Joomla 6

Dos cursos prácticos para aprender a **crear una plantilla desde cero** y a **modificar cualquier plantilla** sin perder los cambios al actualizar. Cada lección combina el camino del panel (sin código) con el camino del código.

🌐 **Léelo como web:** https://jotolmor.github.io/curso-plantillas-joomla-6/

La web se genera a partir de estas mismas lecciones (`web/build.mjs`) y se publica sola con GitHub Actions en cada push a `main`. Para verla en local:

```powershell
npm install; npm run build; php -S localhost:8765 -t _site
```

## Ruta de aprendizaje

### Curso 1 · Crear una plantilla desde cero

| # | Lección | Aprendes |
|---|---|---|
| 0 | [Preparar el entorno](curso-1-crear-plantilla/00-preparar-el-entorno.md) | Joomla 6 en local, ajustes de desarrollo |
| 1 | [Anatomía de una plantilla](curso-1-crear-plantilla/01-anatomia-de-una-plantilla.md) | Qué hace cada archivo, cómo se monta una página |
| 2 | [templateDetails.xml](curso-1-crear-plantilla/02-templatedetails-xml.md) | Manifiesto, posiciones, parámetros, idiomas |
| 3 | [index.php y jdoc](curso-1-crear-plantilla/03-index-php-y-jdoc.md) | Esqueleto HTML, `countModules`, instalar con *Descubrir* |
| 4 | [CSS y JS con el Web Asset Manager](curso-1-crear-plantilla/04-css-js-web-asset-manager.md) | `joomla.asset.json`, presets, `user.css` |
| 5 | [Posiciones y module chrome](curso-1-crear-plantilla/05-posiciones-y-module-chrome.md) | Chromes propios, montar la portada con módulos |
| 6 | [Diseño responsive mobile-first](curso-1-crear-plantilla/06-responsive-mobile-first.md) | 1, 2, 3 o 4 columnas según el dispositivo: página y rejillas del main |
| 7 | [Parámetros de la plantilla](curso-1-crear-plantilla/07-parametros-de-plantilla.md) | Logo, color, opciones; estilos por página |
| 8 | [Páginas especiales e idiomas](curso-1-crear-plantilla/08-paginas-especiales-e-idiomas.md) | `error.php`, `offline.php`, `component.php`, `.ini` |
| 9 | [Empaquetar, instalar y depurar](curso-1-crear-plantilla/09-empaquetar-instalar-depurar.md) | ZIP, actualizaciones, errores típicos |
| 10 | [Proyecto final](curso-1-crear-plantilla/10-proyecto-final.md) | Tu propia plantilla con rúbrica |

### Curso 2 · Modificar cualquier plantilla

| # | Lección | Aprendes |
|---|---|---|
| 1 | [Mapa de opciones](curso-2-modificar-plantilla/01-mapa-de-opciones.md) | Los 5 niveles de modificación y cuál elegir |
| 2 | [Opciones y Cassiopeia Extended](curso-2-modificar-plantilla/02-opciones-y-cassiopeia-extended.md) | Estilos de plantilla, la hija oficial de Joomla 6 |
| 3 | [Diseñar con módulos](curso-2-modificar-plantilla/03-disenar-con-modulos.md) | Rediseñar sin código |
| 4 | [user.css](curso-2-modificar-plantilla/04-user-css.md) | Variables CSS de Cassiopeia, método para cualquier plantilla |
| 5 | [Plantillas hijas](curso-2-modificar-plantilla/05-plantillas-hijas.md) | Heredar y modificar a fondo con seguridad |
| 6 | [Overrides de módulos](curso-2-modificar-plantilla/06-overrides-de-modulos.md) | Ejemplo de la guía oficial (`mod_login`) |
| 7 | [Overrides de componentes y layouts alternativos](curso-2-modificar-plantilla/07-overrides-de-componentes-y-layouts-alternativos.md) | Artículos, blogs, variantes elegibles |
| 8 | [Layouts y chromes](curso-2-modificar-plantilla/08-layouts-y-chromes.md) | "Leer más", bloque de información, envoltorios |
| 9 | [Plantillas de terceros y mantenimiento](curso-2-modificar-plantilla/09-plantillas-de-terceros-y-mantenimiento.md) | Inspección, frameworks, revisar overrides tras actualizar |
| 10 | [Proyecto final](curso-2-modificar-plantilla/10-proyecto-final.md) | Rediseño completo sin tocar el núcleo |

## Código de ejemplo

```
codigo/
├── miplantilla/          ← plantilla completa del curso 1 (instalable)
├── cassiopeia_mihija/    ← plantilla hija de Cassiopeia del curso 2 (instalable)
├── empaquetar.ps1        ← crea los ZIP en codigo/dist/
└── dist/                 ← ZIP listos para Sistema → Instalar → Extensiones
```

Para regenerar los ZIP después de cambiar algo:

```powershell
cd codigo; .\empaquetar.ps1
```

## Antes de empezar: qué está comprobado y qué no

- ✅ Todo el PHP pasa `php -l` (sintaxis), el XML y el JSON son válidos, y los ZIP tienen `templateDetails.xml` en la raíz.
- ✅ **Probado en Joomla 6.2.2** (XAMPP, PHP 8.5): las dos plantillas se instalan desde ZIP. La portada, `tmpl=component` y el 404 se ven con su diseño, sin errores de PHP. El CSS, el JS y el color del panel se cargan con el Web Asset Manager.
- ⏳ Sin probar todavía: la página fuera de línea, el override de `mod_login` con un usuario conectado y los parámetros guardados desde el panel. Son ejercicios de las lecciones.
- ℹ️ El override de `mod_login` parte del original de Joomla 6.2. En tu sitio, genéralo siempre con *Crear modificaciones* y añade solo los bloques marcados.
- ⚠️ Los nombres exactos de algunas opciones del panel y de Cassiopeia Extended pueden variar entre versiones menores de Joomla 6.

## Fuentes oficiales

- Guía de usuario de Joomla · Plantillas modificadas: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/plantillas-modificadas-es-es
- Plantillas hijas: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/plantillas-secundarias
- Personalización de Cassiopeia: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/personalizacion-de-casiopea
- Web Asset Manager (manual del desarrollador): https://manual.joomla.org/docs/general-concepts/web-asset-manager/
- Cassiopeia Extended en Joomla 6 (Joomla Magazine, octubre 2025): https://magazine.joomla.org/all-issues/october-2025/cassiopeia’s-child-learns-to-dress-itself-colors-and-font-sizes-in-joomla’s-core-template
