# Lección 5 · Posiciones de módulos y *module chrome*

**Objetivo:** controlar dónde van los módulos y con qué HTML se envuelven.

Archivo: [`html/layouts/chromes/caja.php`](../codigo/miplantilla/html/layouts/chromes/caja.php)

## Posiciones: el contrato entre plantilla y contenido

Una posición existe cuando:

1. está declarada en `templateDetails.xml` (para que salga en el desplegable), **y**
2. hay un `<jdoc:include type="modules" name="…" />` en `index.php` (para que se pinte).

Nuestra plantilla tiene este mapa (visto en un portátil grande; en la lección 6 veremos cómo se recoloca en móvil y tablet):

```
┌──────────────────────────── header ────────────────────────────┐
│ marca / logo                                          [menu]   │
└────────────────────────────────────────────────────────────────┘
┌──────────────────────────── banner ────────────────────────────┐
└────────────────────────────────────────────────────────────────┘
┌──────────────────────────── bloques ───────────────────────────┐
│  [módulo]   [módulo]   [módulo]   [módulo]   ← de 1 a 4 columnas│
└────────────────────────────────────────────────────────────────┘
┌ sidebar-left ┐ ┌──────────── main ────────────┐ ┌ sidebar-right ┐
│              │ │ breadcrumbs                  │ │               │
│              │ │ main-top     (1 a 4 col.)    │ │               │
│              │ │ (mensajes)                   │ │               │
│              │ │ COMPONENTE                   │ │               │
│              │ │ main-bottom  (1 a 4 col.)    │ │               │
└──────────────┘ └──────────────────────────────┘ └───────────────┘
┌──────────────────────────── footer ────────────────────────────┐
└────────────────────────────────────────────────────────────────┘
```

Consejo de nombres: usa nombres que describan **el lugar** (`sidebar-right`, `footer`), no el contenido (`noticias`), porque el contenido cambia y la posición no.

## El atributo `style`: el *module chrome*

```php
<jdoc:include type="modules" name="sidebar-right" style="caja" />
```

El *chrome* es el HTML que **rodea** a cada módulo (título + contenedor). Joomla trae estos:

| style | Resultado |
|---|---|
| `none` | Solo el contenido del módulo, sin envoltorio ni título. Ideal para menús. |
| `card` | Envoltorio tipo tarjeta de Bootstrap (el que usa Cassiopeia). |
| `noCard` | Contenedor sencillo con título. |
| `outline` | Muestra el nombre de la posición y del módulo; útil para depurar. |
| **propio** | Cualquier archivo en `html/layouts/chromes/NOMBRE.php` de tu plantilla. |

## Crear tu propio chrome

`html/layouts/chromes/caja.php` recibe `$displayData` con:

- `$displayData['module']` → `title`, `content`, `showtitle`, `id`, `module` (tipo)…
- `$displayData['params']` → parámetros del módulo: `header_tag`, `header_class`, `moduleclass_sfx`…
- `$displayData['attribs']` → atributos extra escritos en el `jdoc:include`.

```php
$module = $displayData['module'];
$params = $displayData['params'];

if ((string) $module->content === '') {
    return;                       // no pintamos cajas vacías
}
```

Y luego el HTML con `$module->title` y `$module->content`. Respeta `header_tag` y `moduleclass_sfx`: así el usuario puede cambiar el `h3` por un `h2` o añadir una clase desde la pestaña **Avanzado** del módulo, sin tocar código.

> Además de usarse en `index.php`, tu chrome aparece en **cada módulo → Avanzado → Estilo del módulo**, y el usuario puede forzarlo para ese módulo concreto.

## Construir la portada solo con módulos

Con las posiciones listas, la mayoría del sitio se monta **desde el panel**:

| Posición | Módulo | Para qué |
|---|---|---|
| `menu` | Menú | Navegación principal |
| `banner` | HTML personalizado | Titular + botón de la portada (asígnalo **solo** a Inicio) |
| `breadcrumbs` | Migas de pan | Saber dónde estás |
| `sidebar-right` | Artículos - Últimos, Buscar | Contenido lateral |
| `footer` | HTML personalizado, Menú | Datos de contacto, aviso legal |

La **asignación de menú** del módulo (pestaña *Asignación de menú*) decide en qué páginas aparece. Así, la portada tiene banner y las demás páginas no, sin una sola línea de código.

## Ejercicio

1. Crea un chrome `html/layouts/chromes/simple.php` que use `<div class="simple">` y ponga el título en un `<p class="simple__titulo">`.
2. Úsalo en la posición `footer`.
3. Monta la portada con la tabla de arriba y comprueba con `?tp=1` dónde cae cada cosa.

➡️ Siguiente: [06 · Diseño responsive mobile-first](06-responsive-mobile-first.md)
