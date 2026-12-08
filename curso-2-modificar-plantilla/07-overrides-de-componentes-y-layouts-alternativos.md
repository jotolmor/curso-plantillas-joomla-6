# Lección 7 · Overrides de componentes y layouts alternativos

**Objetivo:** cambiar cómo se ven los artículos, blogs y categorías, y crear variantes que se eligen desde el panel.

## Overrides de componentes

Igual que con módulos, pero la ruta incluye la **vista**:

```
components/com_content/tmpl/article/default.php        ← original
templates/TU_PLANTILLA/html/com_content/article/default.php  ← override
```

Las vistas de `com_content` más usadas:

| Vista | Qué pinta | Archivos clave |
|---|---|---|
| `article` | Un artículo | `default.php` |
| `category` | Blog o lista de una categoría | `blog.php`, `blog_item.php`, `default.php` (lista) |
| `featured` | Artículos destacados (portada) | `default.php`, `default_item.php` |

**Crear el override:** pestaña *Crear modificaciones* → columna **Componentes** → `com_content` → vista. Luego borra los archivos que no vayas a tocar.

### Ejemplo: mover la fecha encima del título en el blog

En `html/com_content/category/blog_item.php`, localiza el bloque del título y el de la información del artículo (`$info == 0` …) y cambia su orden. Pista: busca las llamadas a `LayoutHelper::render('joomla.content.blog_style_default_item_title', …)` y `LayoutHelper::render('joomla.content.info_block', …)`.

> Muchas piezas de un artículo **no** están en el archivo de la vista sino en **layouts** compartidos (`joomla.content.…`). Si no encuentras algo, está en un layout: lección 8.

## Layouts alternativos: variantes, no reemplazos

Si das al archivo un nombre **distinto** del original, no reemplaza nada: aparece como **opción nueva** en el panel.

### Para módulos

Ejemplo del curso: [`html/mod_custom/aviso.php`](../codigo/cassiopeia_mihija/html/mod_custom/aviso.php)

```
html/mod_custom/default.php   ← (no existe) se usa el original
html/mod_custom/aviso.php     ← variante nueva
```

En el módulo *HTML personalizado* → **Avanzado → Diseño** → aparece **aviso**. Ahora puedes tener avisos con un estilo y textos normales con otro, con el mismo tipo de módulo.

### Para componentes

```
html/com_content/article/ficha.php
```

En el **elemento de menú** o en el propio **artículo** (pestaña *Opciones* → *Diseño*) eliges `ficha`. Muy útil para, por ejemplo, fichas de producto o de miembros del equipo.

### Para categorías y artículos

Un artículo puede tener su propio layout alternativo, y una categoría también (*Opciones → Diseño*), así que puedes tener un blog normal y un blog "portafolio" con el mismo componente.

## El editor de overrides del panel

Tras una actualización de Joomla, el gestor de plantillas **avisa** de los overrides cuyo original ha cambiado y muestra un comparador (*diff*) entre tu versión y la nueva. Revisa ahí antes de dar un override por bueno (más en la lección 9).

## Ejercicio

1. Crea un layout alternativo `ficha.php` para artículos que muestre la imagen de introducción a la izquierda y el texto a la derecha.
2. Asígnalo solo a un artículo.
3. Instala la hija del curso y aplica el diseño `aviso` a un módulo *HTML personalizado*.

➡️ Siguiente: [08 · Layouts de Joomla y module chromes](08-layouts-y-chromes.md)
