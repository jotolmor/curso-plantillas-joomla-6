# Lección 4 · Funciones y closures

**Objetivo:** usar las funciones de PHP que más aparecen en plantillas y escribir las tuyas sin provocar errores de "función ya declarada".

Ejemplo: [`codigo/php/04-funciones.php`](../codigo/php/04-funciones.php)

## Funciones de PHP que verás a diario

| Función | Qué hace | Ejemplo |
|---|---|---|
| `trim()` | quita espacios al principio y al final | `trim('  hola ')` → `'hola'` |
| `strtolower()` / `ucfirst()` | minúsculas / primera mayúscula | |
| `str_replace()` | reemplazar | `str_replace(' ', '-', $t)` |
| `mb_substr()` / `mb_strlen()` | cortar y medir texto **con tildes** | `mb_substr($t, 0, 80)` |
| `strip_tags()` | quitar etiquetas HTML | para resúmenes |
| `implode()` / `explode()` | unir / partir por un separador | |
| `count()` | elementos de un array | |
| `min()` / `max()` | menor / mayor | `min($n, 4)` |
| `in_array()` | ¿está en la lista? | `in_array($view, ['article', 'category'], true)` |
| `date()` | fecha del servidor | `date('Y')` |
| `sprintf()` | texto con huecos | `sprintf('%d módulos', $n)` |

Usa las versiones `mb_` para todo lo que mida o corte texto. `substr('Galería', 0, 5)` corta bytes, y una `í` ocupa dos.

## Escribir una función

```php
function tiempoLectura(string $html, int $palabrasPorMinuto = 200): int
{
    $palabras = count(preg_split('/\s+/u', trim(strip_tags($html)), -1, PREG_SPLIT_NO_EMPTY));

    return max(1, (int) ceil($palabras / $palabrasPorMinuto));
}
```

- `string $html`: **tipo del parámetro**. Si alguien pasa un array, PHP avisa en vez de fallar más adelante.
- `= 200`: **valor por defecto**. Puedes llamarla con uno o con dos argumentos.
- `: int`: **tipo del resultado**.
- `return`: devuelve el valor y termina la función.

Se llama así: `tiempoLectura($texto)` o, con argumentos con nombre, `tiempoLectura(html: $texto, palabrasPorMinuto: 150)`.

## El problema de `function` en una plantilla

`index.php` puede ejecutarse **dos veces** en la misma petición: por ejemplo, si un error hace que Joomla pinte después la página de error con la misma plantilla. Una función declarada dos veces provoca un error fatal:

```
Cannot redeclare function miFuncion()
```

Tres salidas, de peor a mejor:

1. Protegerla: `if (!function_exists('miplantilla_x')) { function miplantilla_x() { … } }`.
2. Usar una **closure** (abajo) cuando solo la necesitas en ese archivo.
3. Meterla como método estático en una **clase propia** en un archivo aparte, cargado con `require_once` (lección 10).

## Closures: funciones guardadas en una variable

```php
$rejilla = function (string $position): int {
    return min($this->countModules($position), 4);
};

if ($n = $rejilla('bloques')) { … }
```

Es la de `miplantilla`. Una variable no "se redeclara": si el archivo se ejecuta otra vez, simplemente se vuelve a asignar.

Dentro de una closure, las variables de fuera **no se ven** salvo que las pases con `use`:

```php
$maximo = 4;
$rejilla = function (string $position) use ($maximo): int {
    return min($this->countModules($position), $maximo);
};
```

`$this` sí se ve sin `use`: PHP enlaza la closure con el objeto donde se crea, que en `index.php` es el documento.

## Funciones flecha `fn`

Para una sola expresión. Ven las variables de fuera sin `use`:

```php
$prefijo = 'pos-';
$clases  = array_map(fn ($p) => $prefijo . $p, ['menu', 'footer']);   // ['pos-menu', 'pos-footer']
```

Muy útiles con `array_map()` (transformar cada elemento) y `array_filter()` (quedarse con algunos):

```php
$conModulos = array_filter($posiciones, fn ($p) => $this->countModules($p) > 0);
```

## Ejercicio

1. Ejecuta el ejemplo. ¿Por qué cambia el resultado al pasar `100` como segundo argumento?
2. Escribe una closure `$resumen` que reciba un texto HTML y devuelva los primeros 120 caracteres sin etiquetas, terminados en `…` solo si se ha cortado algo.
3. Con `array_filter()` y `fn`, obtén de `['menu', 'banner', 'footer']` solo las posiciones con módulos, usando un array de conteos como el del ejemplo.
4. Declara dos veces la misma función en un script y lee el error. Después protégela con `function_exists`.

➡️ Siguiente: [05 · Clases, objetos y namespaces](05-clases-objetos-y-namespaces.md)
