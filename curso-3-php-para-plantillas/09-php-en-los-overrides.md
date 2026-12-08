# Lección 9 · PHP en los overrides: qué datos tienes y cómo descubrirlos

**Objetivo:** saber qué variables recibe cada tipo de override, descubrir las que no conoces y usar campos personalizados en un artículo.

Archivo: [`html/com_content/article/default.php`](../codigo/miplantilla/html/com_content/article/default.php)

## Recordatorio: qué es un override

Copias un archivo de vista de Joomla a la carpeta `html/` de tu plantilla y lo cambias. Joomla usa tu copia en lugar de la original (curso 2, lecciones 6 a 8). Lo nuevo aquí es **entender el PHP** de esa copia.

## Tres tipos de override, tres formas de recibir datos

| Tipo | Ruta en la plantilla | Los datos llegan en… |
|---|---|---|
| Componente | `html/com_content/article/default.php` | `$this` (la vista): `$this->item`, `$this->params`, `$this->items`… |
| Módulo | `html/mod_menu/default.php` | variables sueltas: `$module`, `$params`, `$app`, `$list`… |
| Layout | `html/layouts/joomla/content/info_block.php` | un array: `$displayData['item']`, `$displayData['params']`… |

### Componente: `$this`

En la vista de un artículo:

```php
$this->item              // el artículo: title, text, created, author, catid, jcfields…
$this->item->params      // opciones del artículo YA combinadas con las del menú y la categoría
$this->params            // opciones de la página (elemento de menú)
$this->escape($texto)    // escapar
$this->loadTemplate('links')   // carga default_links.php, un sub-archivo de la misma vista
```

En un blog o lista de categoría, en lugar de `$this->item` tienes `$this->items` (un array) y `$this->category`.

### Módulo: variables sueltas

El *dispatcher* del módulo prepara un array, y Joomla convierte cada clave en una variable. Siempre tienes estas:

```php
$module    // el módulo: id, title, position, showtitle…
$params    // sus opciones (pestañas Módulo y Avanzado)
$app       // la aplicación
$input     // la URL
```

Además, cada módulo añade las suyas. `mod_menu`, por ejemplo, añade `$list`, `$active_id`, `$default_id`, `$path` y `$base`. Están en el método `getLayoutData()` de `modules/mod_menu/src/Dispatcher/Dispatcher.php`.

### Layout: `$displayData`

```php
$item   = $displayData['item'];
$params = $displayData['params'];
```

Quien llama al layout decide qué mete en el array:

```php
echo LayoutHelper::render('joomla.content.info_block', [
    'item'     => $this->item,
    'params'   => $params,
    'position' => 'above',
]);
```

## Descubrir qué variables hay

Tres trucos, de más rápido a más completo. Úsalos **temporalmente** y bórralos después.

```php
// 1. En un override de MÓDULO: todas las variables disponibles
echo '<pre>' . implode(', ', array_keys(get_defined_vars())) . '</pre>';

// 2. En un override de COMPONENTE: las propiedades de la vista
echo '<pre>' . implode(', ', array_keys(get_object_vars($this))) . '</pre>';

// 3. Lo que hay dentro de un objeto concreto
echo '<pre>' . htmlspecialchars(print_r(array_keys((array) $this->item), true)) . '</pre>';
```

No hagas `print_r($this)`: la vista contiene la aplicación entera y la salida tiene miles de líneas.

## Llamar a un layout desde tu override

```php
use Joomla\CMS\Layout\LayoutHelper;

echo LayoutHelper::render('joomla.content.readmore', ['item' => $item, 'params' => $params, 'link' => $link]);
```

`'joomla.content.readmore'` es la ruta `layouts/joomla/content/readmore.php` con puntos. Si tu plantilla tiene `html/layouts/joomla/content/readmore.php`, se usa el tuyo. Así puedes cambiar un trozo pequeño (el botón "Leer más") sin copiar la vista entera.

## Campos personalizados en un override

Si creas campos en **Contenido → Campos**, Joomla los añade al artículo en `$this->item->jcfields`. El array va **indexado por el id** del campo, que no conoces al escribir el override. Por eso `miplantilla` trae una utilidad que lo reindexa por **nombre**:

```php
$campos = MiplantillaUtilidades::camposPorNombre($this->item);
// ['subtitulo' => objeto del campo, 'precio' => objeto del campo, …]
```

Cada campo tiene:

| Propiedad | Qué es |
|---|---|
| `->name` | nombre interno (`subtitulo`) |
| `->label` | etiqueta visible (`Subtítulo`) |
| `->rawvalue` | lo que escribió el editor, sin procesar |
| `->value` | el valor ya convertido en HTML por el plugin del campo |

Regla: **`->value` se imprime tal cual** porque ya es HTML del plugin, y **`->rawvalue` se escapa** porque es texto en bruto. En el override de artículo de `miplantilla`:

```php
$subtitulo = trim((string) ($campos['subtitulo']->rawvalue ?? ''));
```

```php
<?php if ($subtitulo !== '') : ?>
    <p class="articulo__subtitulo"><?php echo $this->escape($subtitulo); ?></p>
<?php endif; ?>
```

Para que el campo no salga **dos veces**, en el propio campo pon **Opciones → Visualización automática: No mostrar automáticamente**. Así solo lo pinta tu override.

> Lo de este apartado no está probado con un campo real: el Joomla del curso no tiene campos personalizados y no quise tocar su base de datos. El código pasa `php -l` y la página del artículo se pinta sin errores cuando el campo no existe. Pruébalo con el ejercicio 2.

## Ejercicio

1. Pon el truco 2 en el override de artículo, abre un artículo y localiza en la lista `item`, `params` y `pageclass_sfx`. Bórralo.
2. Crea un campo de texto con nombre `subtitulo` en **Contenido → Campos**, con *Visualización automática* en *No mostrar automáticamente*. Rellénalo en un artículo y ábrelo con `miplantilla`.
3. Crea un override de `mod_menu` y usa el truco 1 para ver sus variables. ¿Cuál dice qué elemento está activo?
4. Haz un override del layout `joomla.content.readmore` que cambie el texto del botón a "Seguir leyendo".

➡️ Siguiente: [10 · Proyecto final: utilidades y tiempo de lectura](10-proyecto-final.md)
