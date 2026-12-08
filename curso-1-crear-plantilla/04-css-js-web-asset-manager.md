# Lección 4 · CSS y JavaScript con el Web Asset Manager

**Objetivo:** cargar los estilos y scripts como lo hace Joomla 6, sin `<link>` escritos a mano.

Archivos: [`joomla.asset.json`](../codigo/miplantilla/joomla.asset.json) · [`media/css/template.css`](../codigo/miplantilla/media/css/template.css) · [`media/js/template.js`](../codigo/miplantilla/media/js/template.js)

## Por qué no escribir `<link rel="stylesheet">` a mano

Joomla 6 gestiona todos los recursos con el **Web Asset Manager (WAM)**:

- evita cargar el mismo archivo dos veces,
- respeta dependencias (primero Bootstrap, luego tu CSS…),
- permite que una **plantilla hija** o un override sustituya un recurso,
- encuentra automáticamente las versiones `.min.css`/`.min.js` cuando la depuración está desactivada.

Las funciones antiguas `addStyleSheet()` y `addScript()` quedaron obsoletas y la plantilla debe usar el WAM.

## Paso 1: declarar los recursos en `joomla.asset.json`

```json
{
    "$schema": "https://developer.joomla.org/schemas/json-schema/web_assets.json",
    "name": "miplantilla",
    "version": "1.0.0",
    "assets": [
        { "name": "template.miplantilla", "type": "style",  "uri": "template.css" },
        { "name": "template.miplantilla", "type": "script", "uri": "template.js",
          "attributes": { "defer": true } },
        { "name": "template.miplantilla", "type": "preset",
          "dependencies": ["template.miplantilla#style", "template.miplantilla#script"] }
    ]
}
```

- `uri` **relativo** (`template.css`): Joomla lo busca en `media/templates/site/miplantilla/css/`. Para scripts, en `…/js/`.
- Un **preset** agrupa varios recursos para activarlos de una vez.
- `#style` / `#script` indica de qué tipo es la dependencia cuando dos recursos se llaman igual.

## Paso 2: activarlos en `index.php`

```php
$wa = $this->getWebAssetManager();
$wa->usePreset('template.miplantilla');
```

`<jdoc:include type="styles" />` y `type="scripts"` imprimen después todo lo activado.

## Paso 3: CSS inline calculado desde PHP

El color elegido en el panel se pasa a una variable CSS:

```php
$wa->addInlineStyle(':root { --mp-color-primario: ' . $primaryColor . '; }');
```

Y en `template.css` todo usa `var(--mp-color-primario)`. Así **un solo parámetro** cambia el color de todo el sitio.

> Valida siempre lo que venga de un parámetro antes de imprimirlo. En `index.php` se comprueba con una expresión regular que sea un color hexadecimal.

## Paso 4: un `user.css` opcional

Declaramos `template.miplantilla.user` con `"uri": "user.css"` y `"weight": 500`, para que se cargue el último. Si el archivo **no existe**, Joomla simplemente no lo imprime. Así quien use tu plantilla puede añadir su CSS sin tocar el tuyo, igual que hace Cassiopeia.

## Paso 5: usar recursos del núcleo (opcional)

¿Quieres Bootstrap o los iconos de Font Awesome que trae Joomla?

```php
$wa->useStyle('fontawesome');
$wa->useScript('bootstrap.collapse');
```

O como dependencia en tu JSON: `"dependencies": ["fontawesome"]`. Nuestra plantilla **no** usa Bootstrap a propósito, para que aprendas CSS propio. Ten en cuenta que muchas vistas del núcleo generan clases de Bootstrap (`btn`, `card`, `row`…): si no lo cargas, tendrás que dar estilo tú a esas clases.

> 🐞 **Caso real visto al probar en Joomla 6.2:** sin Bootstrap, el botón de paginación de un artículo mostraba *"Artículo anterior: Nuestra historia Anterior"*. Joomla añade texto para lectores de pantalla con la clase `visually-hidden`, que normalmente oculta Bootstrap. La solución está en `template.css`: definir `.visually-hidden` nosotros. Es la primera clase del núcleo que debe tener cualquier plantilla sin Bootstrap.

## Estructura del CSS de ejemplo

`template.css` está dividido en secciones numeradas: variables → base → cabecera → banner → cuerpo → module chrome → mensajes → pie → botones → móvil. Léelo de arriba abajo con el sitio abierto y cambia valores para ver el efecto.

## Ejercicio

1. Crea `media/templates/site/miplantilla/css/user.css` en tu Joomla con `body { background: #fffbe6; }` y comprueba que se aplica sin tocar nada más.
2. Añade Font Awesome como dependencia del estilo de la plantilla y pon un icono `<span class="icon-home" aria-hidden="true"></span>` en la marca.

➡️ Siguiente: [05 · Posiciones y module chrome](05-posiciones-y-module-chrome.md)
