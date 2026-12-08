# Lección 10 · Proyecto final: utilidades propias y tiempo de lectura

**Objetivo:** reunir todo el curso en una mejora real de `miplantilla` (versión 1.2.0): una clase de utilidades, un parámetro nuevo y un override que lo usa.

Archivos: [`utilidades.php`](../codigo/miplantilla/utilidades.php) · [`html/com_content/article/default.php`](../codigo/miplantilla/html/com_content/article/default.php) · [`index.php`](../codigo/miplantilla/index.php) · [`templateDetails.xml`](../codigo/miplantilla/templateDetails.xml)

## Qué vas a construir

| Pieza | Lecciones que usa |
|---|---|
| `utilidades.php`: una clase con funciones propias | 4, 5 |
| Clase `es-portada` en el `<body>` | 2, 3, 6 |
| Parámetro "Mostrar el tiempo de lectura" | 2, 5 |
| Override de artículo con tiempo de lectura y subtítulo | 3, 7, 9 |
| Textos con `Text::plural()` en los `.ini` | 7 |

## Paso 1: la clase de utilidades

`utilidades.php` está en la raíz de la plantilla, al lado de `index.php`:

```php
\defined('_JEXEC') or die;

if (!class_exists('MiplantillaUtilidades')) {
    final class MiplantillaUtilidades
    {
        public const PALABRAS_POR_MINUTO = 200;

        public static function tiempoLectura(string $html, int $palabrasPorMinuto = self::PALABRAS_POR_MINUTO): int
        {
            $texto    = trim(strip_tags($html));
            $palabras = $texto === '' ? 0 : count(preg_split('/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY));

            return max(1, (int) ceil($palabras / max(1, $palabrasPorMinuto)));
        }

        public static function esColorHex(string $valor): bool { … }

        public static function camposPorNombre(object $item): array { … }
    }
}
```

Por qué así:

- **Una clase con métodos estáticos**: se llaman con `MiplantillaUtilidades::tiempoLectura()` y su nombre lleva el de la plantilla, así que no choca con nada.
- **`class_exists`** protege contra la doble carga (lección 4).
- **`final`**: nadie va a heredar de ella. Es una pista para quien lea el código.
- **Sin `?>` al final**: es un archivo solo PHP (lección 1).
- `max(1, …)` evita dividir por cero si alguien pasa `0` palabras por minuto.

Regístrala en `templateDetails.xml` o **no se instalará**:

```xml
<files>
    …
    <filename>utilidades.php</filename>
    <folder>html</folder>
</files>
```

## Paso 2: cargarla

En `index.php`, después del DocBlock:

```php
require_once __DIR__ . '/utilidades.php';
```

`__DIR__` es la carpeta del archivo actual: `templates/miplantilla`. `require_once` no la vuelve a cargar si ya se cargó.

En el override, el archivo está tres carpetas más abajo (`html/com_content/article/`), así que se sube con `dirname()`:

```php
require_once dirname(__DIR__, 3) . '/utilidades.php';
```

Y la validación del color de `index.php` pasa a usar la utilidad:

```php
if (MiplantillaUtilidades::esColorHex($primaryColor)) {
    $wa->addInlineStyle(':root { --mp-color-primario: ' . $primaryColor . '; }');
}
```

## Paso 3: el parámetro

En `templateDetails.xml`, dentro del `<fieldset name="advanced">`:

```xml
<field
    name="readingTime"
    type="radio"
    layout="joomla.form.field.radio.switcher"
    default="1"
    label="TPL_MIPLANTILLA_READING_TIME_LABEL"
    >
    <option value="0">JNO</option>
    <option value="1">JYES</option>
</field>
```

## Paso 4: el override lee el parámetro de la plantilla

Dentro de un override, `$this->params` son los parámetros **de la página**, no los de la plantilla. Los de la plantilla se piden a la aplicación:

```php
$tplParams      = Factory::getApplication()->getTemplate(true)->params;
$verLectura     = (bool) $tplParams->get('readingTime', 1);
$minutosLectura = MiplantillaUtilidades::tiempoLectura((string) $this->item->text);
```

Y se pinta justo antes del cuerpo del artículo:

```php
<?php if ($verLectura) : ?>
    <p class="articulo__lectura"><?php echo Text::plural('TPL_MIPLANTILLA_N_MINUTES_READ', $minutosLectura); ?></p>
<?php endif; ?>
```

Todos los cambios del override van marcados con `[miplantilla]`. Cuando actualices Joomla, compara tu copia con la original nueva y busca esas marcas para saber qué tienes que conservar (curso 2, lección 9).

## Paso 5: los textos

`language/es-ES/tpl_miplantilla.ini`:

```ini
TPL_MIPLANTILLA_READING_TIME_LABEL="Mostrar el tiempo de lectura en los artículos"
TPL_MIPLANTILLA_N_MINUTES_READ="%d minutos de lectura"
TPL_MIPLANTILLA_N_MINUTES_READ_1="1 minuto de lectura"
TPL_MIPLANTILLA_N_MINUTES_READ_MORE="%d minutos de lectura"
```

Y lo mismo en `en-GB`. La clave sin sufijo es la de reserva por si un idioma usa sufijos distintos.

## Paso 6: la clase `es-portada`

Está explicada en la lección 6. Se añade al array de clases del `<body>`:

```php
$esPortada ? 'es-portada' : '',
```

## Probarlo

1. Comprueba la sintaxis de los tres archivos PHP:
   ```powershell
   C:\xampp\php\php.exe -l codigo\miplantilla\index.php
   C:\xampp\php\php.exe -l codigo\miplantilla\utilidades.php
   C:\xampp\php\php.exe -l codigo\miplantilla\html\com_content\article\default.php
   ```
2. Empaqueta e instala la versión 1.2.0:
   ```powershell
   .\codigo\empaquetar.ps1
   ```
   ```powershell
   C:\xampp\php\php.exe C:\xampp\htdocs\joomla\cli\joomla.php extension:install --path="$PWD\codigo\dist\tpl_miplantilla.zip"
   ```
3. Abre un artículo con `?templateStyle=ID`: debajo del título aparece "1 minuto de lectura" (o los que salgan).
4. Desactiva el parámetro en el estilo de la plantilla y recarga: el texto desaparece.
5. Abre la portada y busca `es-portada` en el `<body>` (Ctrl+U). Abre otro artículo: no debe estar.

Resultado en el Joomla del curso (6.2.2, PHP 8.5): la portada lleva `es-portada` y el artículo 5 no; los dos muestran "1 minuto de lectura" (son artículos cortos) y no hay errores ni avisos de PHP.

## Retos

1. Añade a `MiplantillaUtilidades` un método `resumen(string $html, int $caracteres = 160): string` y úsalo en un override de blog (`html/com_content/category/blog_item.php`) en lugar del texto de introducción completo.
2. Haz que las palabras por minuto sean un parámetro numérico de la plantilla.
3. Muestra el tiempo de lectura también en cada artículo del blog.
4. Carga un `portada.css` solo cuando `$esPortada` sea verdadero (lección 8).
5. Escribe un script en `codigo/php/` que llame a `tiempoLectura()` con textos de 0, 1, 199, 200 y 201 palabras y compruebe el resultado. Para cargar la clase fuera de Joomla tendrás que definir antes la constante: `define('_JEXEC', 1);`.

🎉 Has terminado el curso de PHP para plantillas. Ya puedes leer y escribir el PHP de cualquier plantilla u override. Vuelve al [índice](../README.md).
