# Curso de plantillas Joomla 6

Tres cursos prácticos para aprender a **crear una plantilla desde cero**, a **modificar cualquier plantilla** sin perder los cambios al actualizar y a **entender y escribir el PHP** de plantillas y overrides. Cada lección combina el camino del panel (sin código) con el camino del código.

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

### Curso 3 · PHP para plantillas

| # | Lección | Aprendes |
|---|---|---|
| 0 | [Preparar PHP para practicar](curso-3-php-para-plantillas/00-preparar-php.md) | PHP de XAMPP en la consola, `php -l`, ver los errores de Joomla |
| 1 | [PHP dentro del HTML](curso-3-php-para-plantillas/01-php-dentro-del-html.md) | `<?php ?>`, `echo`, sintaxis alternativa, `_JEXEC` |
| 2 | [Variables, tipos y arrays](curso-3-php-para-plantillas/02-variables-tipos-y-arrays.md) | Casts de parámetros, `??`, las clases del `<body>` línea a línea |
| 3 | [Condiciones y bucles](curso-3-php-para-plantillas/03-condiciones-y-bucles.md) | `===`, `if`, `match`, `foreach`, listas vacías |
| 4 | [Funciones y closures](curso-3-php-para-plantillas/04-funciones-y-closures.md) | Funciones con tipos, "cannot redeclare", closures y `fn` |
| 5 | [Clases, objetos y namespaces](curso-3-php-para-plantillas/05-clases-objetos-y-namespaces.md) | `$this`, `->`, `::`, `use`, `?->`, leer la API |
| 6 | [El contexto de la página](curso-3-php-para-plantillas/06-el-contexto-de-la-pagina.md) | Aplicación, URL, menú activo, portada, usuario, idioma |
| 7 | [Seguridad: escapar y filtrar](curso-3-php-para-plantillas/07-seguridad-escapar-y-filtrar.md) | XSS, `htmlspecialchars`, `Text::_/sprintf/plural`, `Route::_` |
| 8 | [El Web Asset Manager desde PHP](curso-3-php-para-plantillas/08-assets-desde-php.md) | CSS por página, variables CSS, datos y textos para JS |
| 9 | [PHP en los overrides](curso-3-php-para-plantillas/09-php-en-los-overrides.md) | Datos de componente, módulo y layout; campos personalizados |
| 10 | [Proyecto final](curso-3-php-para-plantillas/10-proyecto-final.md) | Clase de utilidades, tiempo de lectura, `miplantilla` 1.2.0 |

## Código de ejemplo

```
codigo/
├── miplantilla/          ← plantilla completa del curso 1, ampliada en el curso 3 (instalable)
├── cassiopeia_mihija/    ← plantilla hija de Cassiopeia del curso 2 (instalable)
├── php/                  ← scripts de práctica del curso 3 (se ejecutan sin Joomla)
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
- ✅ Curso 3: los seis scripts de `codigo/php/` se ejecutan con PHP 8.5. `miplantilla` 1.2.0 se instala en Joomla 6.2.2. En la portada el `<body>` lleva `es-portada` y en otro artículo no. El tiempo de lectura se pinta sin avisos de PHP.
- ⏳ Sin probar todavía: el subtítulo desde un campo personalizado real (el Joomla de pruebas no tiene campos), la página fuera de línea, el override de `mod_login` con un usuario conectado y los parámetros guardados desde el panel. Son ejercicios de las lecciones.
- ℹ️ El override de `mod_login` parte del original de Joomla 6.2. En tu sitio, genéralo siempre con *Crear modificaciones* y añade solo los bloques marcados.
- ⚠️ Los nombres exactos de algunas opciones del panel y de Cassiopeia Extended pueden variar entre versiones menores de Joomla 6.

## Fuentes oficiales

- Guía de usuario de Joomla · Plantillas modificadas: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/plantillas-modificadas-es-es
- Plantillas hijas: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/plantillas-secundarias
- Personalización de Cassiopeia: https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/personalizacion-de-casiopea
- Web Asset Manager (manual del desarrollador): https://manual.joomla.org/docs/general-concepts/web-asset-manager/
- Cassiopeia Extended en Joomla 6 (Joomla Magazine, octubre 2025): https://magazine.joomla.org/all-issues/october-2025/cassiopeia’s-child-learns-to-dress-itself-colors-and-font-sizes-in-joomla’s-core-template
