# Lección 7 · Seguridad: escapar la salida y filtrar la entrada

**Objetivo:** que nada de lo que imprime tu plantilla permita colar HTML o JavaScript ajeno (XSS), y usar textos traducibles y URL correctas.

Ejemplo: [`codigo/php/07-escapar.php`](../codigo/php/07-escapar.php)

## El problema en una línea

```php
<input value="<?php echo $busqueda; ?>">
```

Si `$busqueda` vale `"><script>…</script>`, el navegador cierra el atributo y **ejecuta el script**. Esto es un XSS (*cross-site scripting*): alguien manda un enlace con ese valor y el script se ejecuta en el navegador de quien lo abre, con su sesión.

El script del ejemplo lo muestra: la primera línea de salida tiene un `<script>` de verdad, y la segunda solo texto inofensivo.

## Regla de oro: filtra al entrar, escapa al salir

| Momento | Qué haces | Con qué |
|---|---|---|
| **Entrada**: leer la URL | quedarte solo con lo que esperas | `$input->getCmd()`, `getInt()`… |
| **Entrada**: leer un parámetro | validar formato | `preg_match()`, `(int)`, lista de valores permitidos |
| **Salida**: imprimir en HTML | convertir `< > " ' &` en entidades | `htmlspecialchars()` o `$this->escape()` |

## Escapar al imprimir

En `index.php` y en los layouts:

```php
echo htmlspecialchars($brandText, ENT_QUOTES, 'UTF-8');
```

En un override de componente, la vista trae un atajo que hace lo mismo:

```php
echo $this->escape($this->item->title);
```

`ENT_QUOTES` escapa también las comillas simples. Sin él, un `'` dentro de un atributo `'…'` lo rompería.

### ¿Cuándo NO se escapa?

Cuando el valor **ya es HTML legítimo** generado por Joomla:

```php
echo $this->item->text;     // cuerpo del artículo: HTML del editor, ya filtrado al guardar
echo $module->content;      // salida del módulo
echo LayoutHelper::render(…);
echo HTMLHelper::_('image', …);
```

Si escapas eso, verás las etiquetas como texto (`<p>Hola</p>`). La pregunta es siempre: **¿este valor es texto o es HTML?** Título, nombre, parámetro de texto o dato de la URL son texto: se escapan. El HTML que ha generado Joomla no.

## Validar antes de meter un valor en CSS o JS

Escapar para HTML no sirve dentro de `<style>`. El color del panel se mete en CSS, así que se **valida** el formato y si no cuadra se descarta:

```php
if (MiplantillaUtilidades::esColorHex($primaryColor)) {
    $wa->addInlineStyle(':root { --mp-color-primario: ' . $primaryColor . '; }');
}
```

Para opciones con pocos valores posibles, usa una lista blanca:

```php
$ancho = $this->params->get('ancho', 'normal');
$ancho = in_array($ancho, ['estrecho', 'normal', 'ancho'], true) ? $ancho : 'normal';
```

Para pasar datos a JavaScript, `json_encode()` con las opciones `JSON_HEX_*` (las tienes en el ejemplo). O mejor, `$this->addScriptOptions()` (lección 8).

## Textos traducibles: `Text`

Nunca escribas textos de la interfaz a mano en la plantilla. Ponlos en `language/es-ES/tpl_miplantilla.ini`:

```ini
TPL_MIPLANTILLA_MENU_TOGGLE="Menú"
TPL_MIPLANTILLA_HELLO="Hola, %s"
TPL_MIPLANTILLA_N_MINUTES_READ_1="1 minuto de lectura"
TPL_MIPLANTILLA_N_MINUTES_READ_MORE="%d minutos de lectura"
```

```php
echo Text::_('TPL_MIPLANTILLA_MENU_TOGGLE');                              // Menú
echo Text::sprintf('TPL_MIPLANTILLA_HELLO', $this->escape($user->name));  // Hola, Ana
echo Text::plural('TPL_MIPLANTILLA_N_MINUTES_READ', $minutos);            // elige _1 o _MORE
```

- `%s` es un hueco para texto y `%d` para un número. El dato que metes en el hueco **se escapa antes**.
- `Text::plural()` añade un sufijo a la clave según el número: `_1` para uno y `_MORE` para varios, entre otros. Si no encuentra ninguna, usa la clave sin sufijo.
- Con el **Depurador del idioma** activo, las cadenas traducidas salen entre `**` y las que faltan entre `??`.

## URL internas: `Route::_()`

```php
use Joomla\CMS\Router\Route;

$url = Route::_('index.php?option=com_content&view=article&id=5&catid=2');
echo '<a href="' . $url . '">Reservas</a>';
```

`Route::_()` convierte la URL interna en la URL amigable (`/joomla/reservas`) y añade el `Itemid` correcto. Si cambias el alias del artículo o del menú, el enlace sigue funcionando. Por defecto ya devuelve la URL escapada para HTML: no la pases además por `htmlspecialchars()`.

## Lista de comprobación

- [ ] Cada `echo` de un dato que no es HTML lleva `htmlspecialchars()` o `$this->escape()`.
- [ ] Nada se lee de `$_GET`, `$_POST` o `$_REQUEST`.
- [ ] Todo valor que va a CSS o JS se valida antes.
- [ ] No hay textos de interfaz escritos a mano: todos en el `.ini`.
- [ ] Los enlaces internos usan `Route::_()`.

## Ejercicio

1. Ejecuta el ejemplo y compara la primera y la segunda línea de salida.
2. Busca en `codigo/miplantilla/index.php` todos los `echo` y clasifícalos: ¿texto escapado, HTML de Joomla o texto traducible?
3. Añade un parámetro de texto `avisoSuperior` a la plantilla y muéstralo encima de la cabecera, escapado. Prueba a escribir `<b>hola</b>` en el panel: tiene que verse con las etiquetas como texto.
4. Crea la cadena `TPL_MIPLANTILLA_HELLO` y saluda al usuario conectado con `Text::sprintf()`.

➡️ Siguiente: [08 · El Web Asset Manager desde PHP](08-assets-desde-php.md)
