# Lección 1 · PHP dentro del HTML

**Objetivo:** entender cómo se mezclan PHP y HTML en un archivo de plantilla y leer sin miedo cualquier `index.php` u override.

Ejemplo: [`codigo/php/01-php-en-html.php`](../codigo/php/01-php-en-html.php)

## Dos modos en el mismo archivo

Un archivo `.php` empieza en **modo HTML**: todo sale tal cual hacia el navegador. Al encontrar `<?php` pasa a **modo PHP**, y `?>` lo devuelve a modo HTML.

```php
<h1>Esto sale tal cual</h1>
<?php $nombre = 'Ana'; ?>
<p>Hola, <?php echo $nombre; ?></p>
```

El navegador recibe:

```html
<h1>Esto sale tal cual</h1>
<p>Hola, Ana</p>
```

El navegador **nunca ve el PHP**: solo el HTML que queda después de ejecutarlo. Por eso no puedes "ver el código fuente" de una plantilla desde el navegador.

## `echo` y su atajo `<?=`

`echo` imprime. `<?= ... ?>` es lo mismo que `<?php echo ...; ?>`:

```php
<title><?php echo $titulo; ?></title>
<title><?= $titulo ?></title>
```

Joomla usa casi siempre la forma larga, y es la que verás en el curso.

## La sintaxis alternativa: la de las plantillas

Las llaves `{ }` se pierden entre el HTML. Por eso en las plantillas se usa la **sintaxis alternativa**: dos puntos para abrir y `endif`, `endforeach`… para cerrar.

```php
<?php if ($this->countModules('banner')) : ?>
    <div class="banner">
        <jdoc:include type="modules" name="banner" style="none" />
    </div>
<?php endif; ?>
```

| Con llaves | Sintaxis alternativa |
|---|---|
| `if (…) { … }` | `if (…) : … endif;` |
| `} else {` | `else :` |
| `} elseif (…) {` | `elseif (…) :` |
| `foreach (…) { … }` | `foreach (…) : … endforeach;` |

Regla práctica: **llaves** en los bloques de solo PHP (arriba del archivo), **sintaxis alternativa** cuando hay HTML dentro.

## Comentarios

```php
<?php
// Comentario de una línea
# También de una línea (poco usado en Joomla)
/* Comentario
   de varias líneas */
/** @var \Joomla\CMS\Document\HtmlDocument $this */   // DocBlock: lo lee tu editor
```

El último no es decoración: le dice a VS Code qué es `$this`, y así te autocompleta `$this->countModules()`.

Para comentar HTML que no quieres que llegue al navegador, usa un comentario PHP, no `<!-- -->`:

```php
<?php // Este comentario no sale en el código fuente de la página ?>
<!-- Este sí sale -->
```

## La primera línea de cada archivo

```php
\defined('_JEXEC') or die;
```

Joomla define la constante `_JEXEC` al arrancar. Si alguien abre `templates/miplantilla/index.php` directamente en el navegador, la constante no existe y `die` corta la ejecución. Así nadie ejecuta tu archivo fuera de Joomla.

La barra inicial (`\defined`) le dice a PHP que use la función global sin buscarla primero en el *namespace*. Es una micro-optimización: funciona igual sin ella.

## ¿Cerrar con `?>` al final?

- En un archivo que **termina en HTML** (como `index.php`), el último `?>` ya está antes del HTML, así que no hay nada que decidir.
- En un archivo que es **solo PHP** (como `utilidades.php`), **no** pongas `?>` al final. Un espacio o salto de línea después de `?>` se enviaría al navegador y puede romper cabeceras y redirecciones.

## Ejercicio

1. Ejecuta el ejemplo y guárdalo como `prueba.html`. Ábrelo y mira el código fuente: no queda ni rastro de PHP.
2. En el ejemplo, cambia `$conectado` a `false` y vuelve a ejecutarlo.
3. Añade a `$secciones` una cuarta sección y comprueba que aparece en el menú.
4. Abre `codigo/miplantilla/index.php` y localiza: un `echo`, un bloque `if : endif;` y el DocBlock `@var`.

➡️ Siguiente: [02 · Variables, tipos y arrays](02-variables-tipos-y-arrays.md)
