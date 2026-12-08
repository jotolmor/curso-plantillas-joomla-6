# Lección 3 · Condiciones y bucles

**Objetivo:** decidir qué se pinta según la página y recorrer listas de módulos o artículos.

Ejemplo: [`codigo/php/03-condiciones-y-bucles.php`](../codigo/php/03-condiciones-y-bucles.php)

## Comparar: `===` mejor que `==`

| Operador | Significa | Ejemplo |
|---|---|---|
| `===` | igual **y del mismo tipo** | `$view === 'article'` |
| `!==` | distinto o de otro tipo | `$brandText !== ''` |
| `==` | igual tras convertir tipos | `'1' == 1` es `true` |
| `>` `<` `>=` `<=` | mayor, menor… | `$this->countModules('menu') > 0` |
| `&&` `\|\|` `!` | y, o, no | `$hasLeft && $hasRight` |

Usa `===` siempre que puedas. Con `==`, `'abc' == 0` era `true` en PHP 7. En PHP 8 ya no lo es, pero `===` evita la duda.

## `if` en una plantilla

```php
<?php if ($this->countModules('sidebar-right')) : ?>
    <aside class="lateral lateral--der">
        <jdoc:include type="modules" name="sidebar-right" style="caja" />
    </aside>
<?php endif; ?>
```

`countModules()` devuelve un número. En un `if`, `0` cuenta como falso y cualquier otro número como verdadero. Por eso no hace falta escribir `> 0`.

Con varias ramas:

```php
<?php if ($hasLeft && $hasRight) : ?>
    <div class="cuerpo tres-columnas">
<?php elseif ($hasLeft || $hasRight) : ?>
    <div class="cuerpo dos-columnas">
<?php else : ?>
    <div class="cuerpo">
<?php endif; ?>
```

Funciona, pero repite el `<div>`. Por eso en `miplantilla` se calcula la clase arriba y se imprime una vez (`$cuerpoClasses`). **Calcula arriba, imprime abajo**: es la regla que más ordena una plantilla.

## `match`: elegir un valor entre varios

```php
$icono = match ($view) {
    'article'  => 'documento',
    'category' => 'carpeta',
    'featured' => 'estrella',
    default    => 'pagina',
};
```

Diferencias con `switch`: `match` **devuelve un valor**, compara con `===` y no necesita `break`. Si no hay `default` y nada coincide, lanza un error, así que ponlo siempre.

## `foreach`: recorrer una lista

```php
<ul>
    <?php foreach ($this->items as $item) : ?>
        <li><?php echo $this->escape($item->title); ?></li>
    <?php endforeach; ?>
</ul>
```

Así recorre un override de blog sus artículos. Con clave y valor:

```php
<?php foreach ($this->items as $i => $item) : ?>
    <article class="articulo articulo--<?php echo $i + 1; ?>">
```

## `continue` y `break`

```php
foreach ($this->items as $item) {
    if ((int) $item->featured === 1) {
        continue;    // salta este y sigue con el siguiente
    }
    if (++$mostrados > 3) {
        break;       // sale del bucle
    }
    // ...
}
```

## Un caso real: listas vacías

Antes de abrir un `<ul>`, comprueba que hay algo que listar. Si no, te queda una lista vacía en el HTML:

```php
<?php if (!empty($this->items)) : ?>
    <ul class="lista">
        <?php foreach ($this->items as $item) : ?>
            <li><?php echo $this->escape($item->title); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else : ?>
    <p><?php echo Text::_('COM_CONTENT_NO_ARTICLES'); ?></p>
<?php endif; ?>
```

`empty()` es verdadero para `[]`, `null`, `''`, `0` y para una variable que no existe, y no da aviso.

## Ejercicio

1. Ejecuta el ejemplo. Cambia `sidebar-left` a `1` y comprueba que el diseño pasa a "tres columnas".
2. Añade al `match` del ejemplo la vista `'archive'` con la etiqueta "Archivo".
3. Modifica el bucle de artículos para que los destacados salgan **primero** (pista: dos `foreach`, uno con `continue` para los no destacados y otro al revés).
4. En `codigo/miplantilla/index.php`, localiza el único sitio donde se usa `$n = $rejilla(...)` dentro de un `if`. ¿Por qué funciona aunque sea una asignación y no una comparación?

➡️ Siguiente: [04 · Funciones y closures](04-funciones-y-closures.md)
