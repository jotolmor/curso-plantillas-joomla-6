# Lección 2 · Variables, tipos y arrays

**Objetivo:** guardar datos en variables, convertir los parámetros de Joomla al tipo correcto y construir listas como las clases del `<body>`.

Ejemplo: [`codigo/php/02-variables-y-arrays.php`](../codigo/php/02-variables-y-arrays.php)

## Variables

Empiezan por `$`, distinguen mayúsculas (`$logo` ≠ `$Logo`) y no se declaran: se crean al asignarles un valor.

```php
$sitename = 'Casa Toledo';
$columnas = 3;
```

Joomla escribe los nombres en *camelCase* (`$primaryColor`, `$stickyHeader`). En el curso usamos nombres en español para lo nuestro (`$esPortada`, `$rejilla`) y así se distingue de un vistazo qué es de Joomla y qué es tuyo.

## Textos: comillas simples, dobles y el punto

```php
$saludo  = "Bienvenido a $sitio";    // dobles: sustituyen variables
$literal = 'Bienvenido a $sitio';    // simples: texto tal cual
$unido   = 'view-' . $view;          // el punto concatena
$clases .= ' cuerpo--izq';           // .= añade al final
```

Joomla usa **comillas simples y el punto** casi siempre: es lo más fácil de leer cuando hay HTML con comillas dobles dentro.

## Los tipos que te encontrarás

| Tipo | Ejemplo | Dónde aparece |
|---|---|---|
| `string` | `'menu'` | nombres de posición, parámetros de texto |
| `int` | `3` | `countModules()`, ids |
| `float` | `12.5` | poco en plantillas |
| `bool` | `true`, `false` | interruptores Sí/No |
| `null` | `null` | "no hay": menú activo inexistente, imagen vacía |
| `array` | `['a', 'b']` | listas de clases, artículos |
| `object` | `$this->item` | casi todo en Joomla |

## Convertir tipos (*cast*): los parámetros llegan como texto

Joomla guarda los parámetros en JSON, y un interruptor Sí/No llega como `'1'` o `'0'`. Conviértelo antes de usarlo:

```php
$stickyHeader = (bool) $this->params->get('stickyHeader', 0);   // '1' → true
$columnas     = (int) $this->params->get('columnas', 3);         // '4' → 4
$brandText    = (string) $this->params->get('brandText', '');    // null → ''
```

Ojo con `(bool)`: `'0'` y `''` son `false`, pero **`'false'` es `true`** (texto no vacío).

## `??` y el ternario

```php
$marca = $brandText !== '' ? $brandText : $sitename;   // condición ? sí : no
$vista = $menu->query['view'] ?? '';                   // si no existe o es null, usa ''
```

`??` no da aviso si la clave no existe. Por eso es la forma segura de leer un array que quizá no tenga esa clave.

## Arrays: listas y arrays asociativos

```php
$posiciones = ['menu', 'banner', 'footer'];    // lista: claves 0, 1, 2
echo $posiciones[0];                            // menu
echo count($posiciones);                        // 3

$pagina = ['option' => 'com_content', 'view' => 'article'];   // asociativo
echo $pagina['view'];                                          // article
$pagina['layout'] = 'blog';                                    // añadir
```

## La receta de las clases del `<body>`, línea a línea

```php
$bodyClasses = implode(' ', array_filter([
    'site',
    $option,
    $view ? 'view-' . $view : '',
    $layout ? 'layout-' . $layout : '',
    $itemid ? 'itemid-' . $itemid : '',
    $pageclass,
]));
```

1. Se crea un array con todas las clases posibles. Las que no aplican quedan como `''`.
2. `array_filter()` sin segundo argumento **quita los valores "vacíos"** (`''`, `null`, `0`, `false`).
3. `implode(' ', …)` une lo que queda con espacios.

Resultado: `site com_content view-article itemid-101`, sin espacios dobles.

## Depurar: ¿qué hay dentro de esta variable?

```php
var_dump($stickyHeader);   // tipo y valor: bool(true)
print_r($pagina);           // arrays legibles
```

Dentro de una plantilla, envuélvelo en `<pre>` para que se lea: `<pre><?php print_r($pagina); ?></pre>`. Y bórralo antes de terminar.

## Ejercicio

1. Ejecuta el ejemplo. ¿Por qué la línea de `$literal` muestra `$sitio` sin sustituir?
2. Añade al array de clases del ejemplo una clase `con-logo` que solo aparezca si una variable `$logo` no es `null`.
3. Prueba `var_dump((bool) 'false');` y explica el resultado.
4. En `index.php`, ¿por qué `$brandText` usa `trim()` antes de comparar con `''`?

➡️ Siguiente: [03 · Condiciones y bucles](03-condiciones-y-bucles.md)
