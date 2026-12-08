# Lección 6 · Parámetros de la plantilla (opciones sin tocar código)

**Objetivo:** que logo, color o cabecera fija se cambien desde el panel.

## El recorrido de un parámetro

```
templateDetails.xml           Panel                          index.php
<field name="primaryColor" →  Sistema > Estilos de plantillas →  $this->params->get('primaryColor', '#1f6feb')
       type="color" …/>       (el usuario elige un color)
```

## Leerlos en `index.php`

```php
$primaryColor = (string) $this->params->get('primaryColor', '#1f6feb');
$stickyHeader = (bool)   $this->params->get('stickyHeader', 0);
```

- El segundo argumento es el **valor por defecto** si nadie ha guardado el estilo todavía.
- Convierte el tipo (`(bool)`, `(int)`, `(string)`) para no llevarte sorpresas.

## Los cuatro usos típicos

### 1. Texto → escapar SIEMPRE

```php
$brandText = htmlspecialchars($brandText, ENT_QUOTES, 'UTF-8');
```

### 2. Imagen (`type="media"`)

El campo guarda algo como `images/logo.png#joomlaimage://local-images/logo.png?width=…`. Hay que limpiarlo:

```php
$logoImg  = HTMLHelper::_('cleanImageURL', $logoParam);
$logoHtml = HTMLHelper::_('image', Uri::root(true) . '/' . ltrim($logoImg->url, '/'), $brandText, [...], false, 0);
```

### 3. Sí/No → añadir una clase

```php
<header class="cabecera<?php echo $stickyHeader ? ' cabecera--fija' : ''; ?>">
```

Y el CSS hace el resto (`.cabecera--fija { position: sticky; }`).

### 4. Valor de diseño → variable CSS

```php
$wa->addInlineStyle(':root { --mp-color-primario: ' . $primaryColor . '; }');
```

## Estilos de plantilla: una plantilla, varios aspectos

En **Sistema → Estilos de plantillas del sitio** puedes **duplicar** el estilo *miplantilla - Default*, cambiarle el color y, en la pestaña **Asignación de menú**, asignarlo solo a ciertas páginas. Resultado: la sección "Tienda" en verde y el resto en azul, con la misma plantilla.

## Organizar en pestañas

Cada `<fieldset name="…">` es una pestaña. `advanced` es la estándar; puedes crear otras:

```xml
<fieldset name="cabecera" label="TPL_MIPLANTILLA_FIELDSET_CABECERA"> … </fieldset>
<fieldset name="colores"  label="TPL_MIPLANTILLA_FIELDSET_COLORES"> … </fieldset>
```

(No olvides las claves de idioma en el `.ini`.)

## Ejercicio

1. Usa el parámetro `containerWidth` que creaste en la lección 2 para cambiar `--mp-ancho`.
2. Añade un `<field type="textarea" name="footerText">` y muéstralo en el pie si no está vacío (¡escapado!).
3. Duplica el estilo y asígnalo a una sola página con otro color.

➡️ Siguiente: [07 · Páginas especiales e idiomas](07-paginas-especiales-e-idiomas.md)
