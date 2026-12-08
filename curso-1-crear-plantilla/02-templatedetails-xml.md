# Lección 2 · templateDetails.xml, el manifiesto

**Objetivo:** escribir el archivo que le dice a Joomla qué es tu plantilla y cómo instalarla.

Archivo completo: [`codigo/miplantilla/templateDetails.xml`](../codigo/miplantilla/templateDetails.xml)

## Bloque a bloque

### 1. La etiqueta raíz

```xml
<extension type="template" client="site" method="upgrade">
```

- `type="template"`: es una plantilla (no un módulo ni un componente).
- `client="site"`: es para la parte pública. (`administrator` sería para el panel).
- `method="upgrade"`: al instalar una versión nueva encima, **actualiza** en vez de fallar. Ponlo siempre.

### 2. Identidad

```xml
<name>miplantilla</name>
<version>1.0.0</version>
<description>TPL_MIPLANTILLA_XML_DESCRIPTION</description>
```

- `<name>` en **minúsculas y sin espacios**: será el nombre de la carpeta (`templates/miplantilla`).
- La descripción es una **clave de idioma**; el texto real está en el `.sys.ini`.

### 3. ¿Se puede heredar?

```xml
<inheritable>1</inheritable>
```

Permite crear **plantillas hijas** de la tuya (las verás en el curso 2).

### 4. Archivos y medios

```xml
<files>
    <filename>index.php</filename>
    <folder>html</folder>
    ...
</files>

<media destination="templates/site/miplantilla" folder="media">
    <folder>css</folder>
    <folder>js</folder>
    <folder>images</folder>
</media>
```

- `<files>` → se copian a `templates/miplantilla/`.
- `<media>` → la carpeta `media` del ZIP se copia a `media/templates/site/miplantilla/`.
- ⚠️ Si un archivo de la lista **no existe** en el ZIP, la instalación falla. Y si existe pero **no está en la lista**, no se instala.

### 5. Posiciones

```xml
<positions>
    <position>menu</position>
    <position>sidebar-right</position>
    ...
</positions>
```

Son los nombres que verás en el desplegable "Posición" al editar un módulo. Deben coincidir con los `name="…"` de `index.php`. El texto bonito que aparece en el panel sale del `.sys.ini`:

```ini
TPL_MIPLANTILLA_POSITION_SIDEBAR-RIGHT="Lateral derecho"
```

### 6. Idiomas

```xml
<languages folder="language">
    <language tag="es-ES">es-ES/tpl_miplantilla.ini</language>
    <language tag="es-ES">es-ES/tpl_miplantilla.sys.ini</language>
</languages>
```

- `.ini` → textos que usa la plantilla y la pantalla de edición del estilo.
- `.sys.ini` → textos que el panel necesita **sin cargar la plantilla**: su nombre, descripción y posiciones.

### 7. Parámetros (opciones del panel)

```xml
<config>
    <fields name="params">
        <fieldset name="advanced">
            <field name="primaryColor" type="color" default="#1f6feb" label="TPL_MIPLANTILLA_COLOR_LABEL" />
        </fieldset>
    </fields>
</config>
```

Cada `<field>` se convierte en un control en **Sistema → Estilos de plantillas del sitio → miplantilla**. Los tipos más útiles para plantillas: `text`, `color`, `media` (imagen), `radio` (sí/no), `list` (desplegable), `number`. En la lección 6 los leeremos desde PHP.

## Ejercicio

1. Añade una posición nueva `top-bar` al XML y su texto en los dos `.sys.ini`.
2. Añade un parámetro `list` llamado `containerWidth` con las opciones `1160px` y `1400px`.
   (Lo usarás en la lección 6.)

➡️ Siguiente: [03 · index.php y las etiquetas jdoc](03-index-php-y-jdoc.md)
