# Lección 8 · El Web Asset Manager desde PHP

**Objetivo:** cargar CSS y JS según la página o los parámetros, pasar datos de PHP a JavaScript y no repetir lo que ya hace `joomla.asset.json`.

Archivos: [`index.php`](../codigo/miplantilla/index.php) (apartado 4) · [`joomla.asset.json`](../codigo/miplantilla/joomla.asset.json)

## Dos sitios, dos trabajos

| Dónde | Para qué |
|---|---|
| `joomla.asset.json` | **declarar** qué CSS y JS existen, sus dependencias y sus presets |
| PHP (`$wa`) | **decidir** cuáles se usan en esta página y añadir lo que depende de datos |

Lo que siempre se carga va en un *preset* y se activa con una línea. Lo condicional se declara en el JSON y se activa desde PHP.

## Obtener el gestor

```php
$wa = $this->getWebAssetManager();                                 // en index.php
$wa = Factory::getApplication()->getDocument()->getWebAssetManager(); // en un override o layout
```

## Los métodos que vas a usar

```php
$wa->usePreset('template.miplantilla');                 // activa un grupo declarado en el JSON
$wa->useStyle('template.miplantilla.portada');          // activa un CSS declarado
$wa->useScript('bootstrap.collapse');                   // activa un JS (incluso uno de Joomla)
$wa->disableStyle('template.miplantilla.user');         // lo desactiva aunque otro lo pidiera

$wa->registerAndUseStyle('miplantilla.extra', 'extra.css');           // declarar y usar a la vez
$wa->addInlineStyle(':root { --mp-color-primario: #2747b8; }');      // CSS en <style>
$wa->addInlineScript('console.log("hola")', [], ['type' => 'module']); // JS en <script>
```

Todos devuelven `$wa`, así que se pueden **encadenar**, como hace Cassiopeia:

```php
$wa->usePreset('template.miplantilla')
   ->useStyle('template.miplantilla.portada');
```

## Cargar un CSS solo en la portada

1. Declara el asset en `joomla.asset.json`, **sin** meterlo en el preset:
   ```json
   {
       "name": "template.miplantilla.portada",
       "type": "style",
       "uri": "portada.css",
       "dependencies": ["template.miplantilla"]
   }
   ```
2. Crea `media/css/portada.css`.
3. En `index.php`, después del preset:
   ```php
   if ($esPortada) {
       $wa->useStyle('template.miplantilla.portada');
   }
   ```

La `dependencies` garantiza que `portada.css` sale **después** de `template.css` y que sus reglas ganan.

> **Rutas relativas.** `"uri": "portada.css"` se busca en `media/templates/site/miplantilla/css/` porque la plantilla tiene `<inheritable>1</inheritable>`. Si no fuera heredable, Joomla buscaría en `templates/miplantilla/css/`. Lo comprobé en el código de Joomla 6.2 (`HTMLHelper::includeRelativeFiles`).

## Valores de los parámetros como variables CSS

Es el patrón de `miplantilla` y de Cassiopeia: PHP no genera reglas CSS, solo **variables**. El CSS ya las usa:

```php
$wa->addInlineStyle(':root {'
    . ' --mp-color-primario: ' . $primaryColor . ';'
    . ' --mp-ancho: ' . (int) $this->params->get('anchoMaximo', 72) . 'rem;'
    . ' }');
```

```css
.contenedor { max-width: var(--mp-ancho, 72rem); }
```

Recuerda la lección 7: valida cada valor antes de meterlo en CSS. Un `(int)` basta para un número.

## Pasar datos de PHP a JavaScript

No construyas JavaScript concatenando texto. Joomla tiene un canal para esto:

```php
$this->addScriptOptions('tpl_miplantilla', [
    'cabeceraFija' => $stickyHeader,
    'idioma'       => $this->language,
]);
$wa->useScript('core');   // necesario para Joomla.getOptions()
```

```js
const opciones = Joomla.getOptions('tpl_miplantilla', {});
if (opciones.cabeceraFija) { /* … */ }
```

Para **textos traducidos** en JavaScript:

```php
Text::script('TPL_MIPLANTILLA_MENU_TOGGLE');
```

```js
Joomla.Text._('TPL_MIPLANTILLA_MENU_TOGGLE');   // 'Menú'
```

En los dos casos Joomla escapa los datos por ti.

## Desde un override

Un override puede pedir sus propios assets. Se cargan aunque el override se pinte **antes** que `<jdoc:include type="styles" />`: Joomla procesa los `jdoc:include` al final, cuando ya se ha ejecutado todo el PHP.

```php
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->useStyle('template.miplantilla.articulo');
```

## Ver qué se ha cargado

- Código fuente de la página (Ctrl+U): busca `<link` y `<script`.
- F12 → *Red*, filtrando por CSS o JS: ves también los archivos que no se encuentran (404).
- Si pides un asset que no existe (`useStyle('nombre-mal-escrito')`), Joomla lanza un error que incluye ese nombre. Con el informe de errores en *Máximo* lo ves en pantalla.

## Ejercicio

1. Haz el CSS solo-portada de arriba y comprueba en el código fuente que `portada.css` aparece en la portada y no en un artículo.
2. Añade un parámetro numérico `anchoMaximo` (campo `number` en `templateDetails.xml`) y pásalo a `--mp-ancho`.
3. Pasa `cabeceraFija` a JavaScript con `addScriptOptions()` y, en `template.js`, escribe en la consola su valor con `Joomla.getOptions()`.
4. Activa `Text::script()` para el texto del botón del menú y úsalo en `template.js` en lugar de leer el texto del botón.

➡️ Siguiente: [09 · PHP en los overrides](09-php-en-los-overrides.md)
