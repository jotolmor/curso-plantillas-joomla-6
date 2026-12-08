# Lección 3 · Diseñar la página con módulos (sin código)

**Objetivo:** cambiar radicalmente cómo se ve un sitio moviendo solo módulos.

## Ver las posiciones de cualquier plantilla

1. **Sistema → Plantillas del sitio → Opciones → Vista previa de posiciones de módulos: Activada**.
2. Visita el sitio con `?tp=1` al final de la URL.

Cassiopeia ofrece, entre otras: `topbar`, `below-top`, `menu`, `search`, `banner`, `top-a`, `top-b`, `main-top`, `main-bottom`, `breadcrumbs`, `sidebar-left`, `sidebar-right`, `bottom-a`, `bottom-b`, `footer`, `debug`.

## Cinco ajustes de módulo que cambian el diseño

En cada módulo (**Contenido → Módulos del sitio**):

| Pestaña | Ajuste | Efecto |
|---|---|---|
| Módulo | **Posición** | Dónde aparece |
| Módulo | **Mostrar título** | Con o sin encabezado |
| Asignación de menú | **En qué páginas** | Solo portada, todas excepto…, etc. |
| Avanzado | **Estilo del módulo** (*chrome*) | Tarjeta, sin envoltorio, o uno propio de la plantilla |
| Avanzado | **Clase del módulo** / **Diseño** | Añadir clases CSS o elegir un *layout alternativo* (lección 7) |

## Receta: una portada tipo "landing"

1. `banner` → *HTML personalizado* con titular, texto y botón. Asignado **solo a Inicio**.
2. `top-a` → tres módulos *HTML personalizado* (servicios). Cassiopeia los reparte en columnas.
3. Menú *Inicio* → tipo *Artículos destacados* con 0 artículos y los módulos llevan todo el peso, o un artículo único de presentación.
4. `bottom-a` → *Artículos - Últimos* con 3 noticias.
5. `footer` → *HTML personalizado* con dirección y un *Menú* con aviso legal.

## Trucos

- **Clases en el módulo:** escribe ` text-center` o ` bg-light` en *Clase del módulo*. Cassiopeia carga Bootstrap, así que muchas utilidades funcionan sin CSS.
- **Módulo dentro de un artículo:** escribe `{loadmoduleid 92}` o `{loadposition miposicion}` en el texto del artículo.
- **Posición inventada:** escribe un nombre nuevo en *Posición* (p. ej. `dentro-articulo`) y cárgala con `{loadposition dentro-articulo}`; no hace falta que exista en la plantilla.

## Ejercicio

Monta la portada "landing" de la receta en tu sitio local usando solo el panel. Haz una captura antes y después.

➡️ Siguiente: [04 · user.css](04-user-css.md)
