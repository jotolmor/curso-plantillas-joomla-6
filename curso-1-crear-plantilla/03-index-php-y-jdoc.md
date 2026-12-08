# Lección 3 · index.php y las etiquetas `<jdoc:include>`

**Objetivo:** construir el esqueleto HTML del sitio.

Archivo completo: [`codigo/miplantilla/index.php`](../codigo/miplantilla/index.php)

## Paso 1: la versión mínima que funciona

Empieza con esto y comprueba que se ve **antes** de añadir nada más:

```php
<?php
\defined('_JEXEC') or die;

/** @var \Joomla\CMS\Document\HtmlDocument $this */
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body>
    <jdoc:include type="modules" name="menu" style="none" />
    <jdoc:include type="message" />
    <jdoc:include type="component" />
</body>
</html>
```

| Línea | Qué hace |
|---|---|
| `\defined('_JEXEC') or die;` | Seguridad: el archivo solo funciona si lo carga Joomla. **Siempre la primera línea.** |
| `$this` | Dentro de `index.php`, `$this` es el *documento* HTML: idioma, parámetros, posiciones… |
| `metas / styles / scripts` | Joomla escribe aquí el `<title>`, las metaetiquetas y **todo** el CSS/JS registrado. |
| `message` | Avisos tipo "Artículo guardado" o "Usuario incorrecto". Si lo olvidas, el usuario no verá errores. |
| `component` | El contenido principal de la página. **Solo uno por página.** |
| `modules name="menu"` | Todos los módulos publicados en la posición `menu`. |

## Paso 2: no pintar posiciones vacías

```php
<?php if ($this->countModules('sidebar-right')) : ?>
    <aside class="lateral">
        <jdoc:include type="modules" name="sidebar-right" style="caja" />
    </aside>
<?php endif; ?>
```

`countModules()` devuelve cuántos módulos hay publicados en esa posición **para la página actual**. Así el diseño pasa a una sola columna cuando no hay barra lateral. En `index.php` lo guardamos en `$hasLeft` y `$hasRight` para poner clases en el contenedor (`cuerpo--izq`, `cuerpo--der`) y que el CSS decida cuántas columnas usar (lección 6).

## Paso 3: clases útiles en `<body>`

```php
$option = $input->getCmd('option', '');   // com_content
$view   = $input->getCmd('view', '');     // article, category, featured…
```

Con esto el `<body>` queda como `class="site com_content view-article itemid-101"` y desde el CSS puedes dar estilos distintos a la portada, a los artículos, etc. También añadimos el **sufijo de clase de página** que se escribe en cada elemento de menú (pestaña *Visualización de la página*).

## Paso 4: accesibilidad básica

- `lang` y `dir` en `<html>` (los da Joomla).
- Enlace "Saltar al contenido" al principio de `<body>`.
- `<header>`, `<nav aria-label>`, `<main id="contenido">`, `<aside>`, `<footer>`.

## Probar la plantilla mientras la escribes (sin ZIP)

1. Copia la carpeta `codigo/miplantilla` a `templates/miplantilla` de tu Joomla, **sin** la subcarpeta `media`.
2. Copia `codigo/miplantilla/media` a `media/templates/site/miplantilla`.
3. Panel: **Sistema → Mantenimiento → Descubrir** → marca *miplantilla* → **Instalar**.
4. **Sistema → Estilos de plantillas del sitio** → estrella en *miplantilla - Default* para hacerla predeterminada.

A partir de aquí, edita los archivos directamente en tu Joomla y recarga el navegador.

## Errores típicos

| Síntoma | Causa probable |
|---|---|
| Página en blanco | Error de PHP: activa *Informe de errores: Máximo*. |
| No sale ningún estilo | Falta `<jdoc:include type="styles" />` o el CSS no está en `media/templates/site/…`. |
| Un módulo no aparece | Posición mal escrita, módulo no asignado a ese elemento de menú, o no publicado. |

## Ejercicio

Añade la posición `top-bar` (de la lección 2) encima de la cabecera, envuelta en `countModules`. Crea un módulo *HTML personalizado* con un teléfono de contacto y publícalo ahí.

➡️ Siguiente: [04 · CSS y JS con el Web Asset Manager](04-css-js-web-asset-manager.md)
