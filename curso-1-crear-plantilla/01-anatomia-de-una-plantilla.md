# Lección 1 · Anatomía de una plantilla

**Objetivo:** saber qué hace cada archivo antes de escribir ninguno.

## Qué es una plantilla en Joomla

Joomla separa **contenido** (artículos, módulos, menús, guardados en la base de datos) de **presentación** (la plantilla). La plantilla decide:

- la estructura HTML de la página (cabecera, columnas, pie),
- **dónde** pueden ir los módulos (las *posiciones*),
- cómo se ve todo (CSS) y algo de comportamiento (JS),
- opcionalmente, cómo se pinta el HTML de cada extensión (*overrides*, curso 2).

## Cómo se construye una página

```
 Visitante pide /blog
        │
        ▼
 Joomla ejecuta el COMPONENTE (com_content) → genera el HTML del contenido principal
 Joomla ejecuta los MÓDULOS asignados a esa página → generan su HTML
        │
        ▼
 Joomla carga templates/miplantilla/index.php
 y sustituye cada <jdoc:include …/> por su trozo:
   type="metas"     → <title>, <meta>…
   type="styles"    → <link rel="stylesheet">
   type="scripts"   → <script>
   type="message"   → avisos del sistema
   type="component" → el contenido principal
   type="modules" name="X" → todos los módulos publicados en la posición X
        │
        ▼
 HTML final al navegador
```

## Los archivos de la plantilla que vamos a crear

Abre la carpeta [`codigo/miplantilla`](../codigo/miplantilla) para seguir la lección:

```
miplantilla/
├── templateDetails.xml     ← OBLIGATORIO. Manifiesto: nombre, archivos, posiciones, parámetros
├── index.php               ← OBLIGATORIO. Esqueleto HTML de todas las páginas
├── joomla.asset.json       ← Declara CSS y JS (Web Asset Manager)
├── component.php           ← Página "limpia" (imprimir, modales)
├── error.php               ← Página de error 404/500
├── offline.php             ← Página de "sitio en mantenimiento"
├── html/                   ← Overrides y module chromes
│   └── layouts/chromes/caja.php
├── language/
│   ├── es-ES/tpl_miplantilla.ini       ← textos de la plantilla
│   └── es-ES/tpl_miplantilla.sys.ini   ← textos del panel (nombre, posiciones)
└── media/                  ← se instala en /media/templates/site/miplantilla
    ├── css/template.css
    ├── js/template.js
    └── images/
```

Solo `templateDetails.xml` e `index.php` son estrictamente necesarios. Lo demás lo añadimos porque una plantilla profesional lo necesita: si falta `error.php`, Joomla usa una página de error genérica que no se parece a tu sitio.

## Ejercicio

1. Abre `templates/cassiopeia/` en tu Joomla local y localiza estos mismos archivos.
2. Abre `media/templates/site/cassiopeia/css/` y fíjate en que el CSS **no** está dentro de `templates/`.
3. Anota qué posiciones de módulos declara Cassiopeia en su `templateDetails.xml`.

➡️ Siguiente: [02 · templateDetails.xml](02-templatedetails-xml.md)
