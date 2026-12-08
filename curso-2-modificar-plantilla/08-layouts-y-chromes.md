# Lección 8 · Layouts de Joomla (JLayouts) y module chromes

**Objetivo:** modificar piezas pequeñas que se repiten en muchas páginas, como el botón "Leer más" o la información del artículo.

## Qué son los layouts

Son trozos reutilizables de HTML en la carpeta `/layouts` de Joomla. Varias vistas los usan, así que **un override cambia todas a la vez**.

```
layouts/joomla/content/readmore.php            ← original: botón "Leer más"
templates/TU_PLANTILLA/html/layouts/joomla/content/readmore.php   ← override
```

Algunos útiles:

| Layout | Qué es |
|---|---|
| `joomla/content/readmore.php` | Botón "Leer más" |
| `joomla/content/info_block.php` | Autor, fecha, categoría, visitas |
| `joomla/content/intro_image.php` | Imagen de introducción |
| `joomla/content/full_image.php` | Imagen completa del artículo |
| `joomla/content/tags.php` | Etiquetas |
| `joomla/pagination/…` | Paginación |

## Paso a paso: cambiar el botón "Leer más"

1. **Crear modificaciones** → columna **Layouts** → `joomla` → `content`. Joomla copia la carpeta a `html/layouts/joomla/content/`.
2. Borra todo excepto `readmore.php`.
3. Edítalo: por ejemplo, cambia la clase del botón y añade un icono de flecha al final del texto.
4. Comprueba un blog: **todos** los "Leer más" cambian.

> Truco para encontrar qué layout pinta algo: busca en `components/com_content/tmpl/` el texto `LayoutHelper::render('joomla.content.` y el nombre que siga te dice el archivo (`joomla.content.readmore` → `layouts/joomla/content/readmore.php`).

## Module chromes en una plantilla que no es tuya

Los chromes son también layouts, en `html/layouts/chromes/`. Si creas uno en tu hija, aparece en **Avanzado → Estilo del módulo** de cada módulo:

Ejemplo: [`html/layouts/chromes/destacado.php`](../codigo/cassiopeia_mihija/html/layouts/chromes/destacado.php)

```php
$module = $displayData['module'];
$params = $displayData['params'];
// … HTML con $module->title y $module->content
```

Diferencia con un layout alternativo de módulo (lección 7):

| | Chrome | Layout alternativo |
|---|---|---|
| Cambia | El **envoltorio** (caja + título) | El **interior** del módulo |
| Sirve para | Cualquier tipo de módulo | Un tipo de módulo concreto |
| Se elige en | Avanzado → Estilo del módulo | Avanzado → Diseño |

## Ejercicio

1. Haz el override de `readmore.php` del paso a paso.
2. Haz un override de `info_block.php` que muestre solo la fecha de publicación con formato largo.
3. Instala la hija del curso y aplica el chrome `destacado` a un módulo.

➡️ Siguiente: [09 · Plantillas de terceros y mantenimiento](09-plantillas-de-terceros-y-mantenimiento.md)
