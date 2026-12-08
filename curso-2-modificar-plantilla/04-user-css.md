# Lección 4 · `user.css`: cambiar el aspecto con CSS

**Objetivo:** modificar cualquier estilo visual sin tocar los archivos de la plantilla.

Ejemplo: [`codigo/cassiopeia_mihija/media/css/user.css`](../codigo/cassiopeia_mihija/media/css/user.css)

## Cómo funciona

Cassiopeia (y muchas plantillas modernas) busca un archivo `user.css` y, **si existe**, lo carga **después** de su propio CSS. Por eso tus reglas ganan.

```
media/templates/site/cassiopeia/css/user.css          ← para Cassiopeia directamente
media/templates/site/cassiopeia_mihija/css/user.css   ← para tu plantilla hija (recomendado)
```

Ese archivo no existe al instalar Joomla, así que ninguna actualización lo sobrescribe.

## Crearlo desde el panel

1. **Sistema → Plantillas del sitio → Cassiopeia Detalles y archivos**.
2. Navega a `media → css` (en el árbol de la izquierda).
3. **Nuevo archivo** → nombre `user`, tipo `css` → *Crear*.
4. Escribe tu CSS → **Guardar**. Recarga el sitio.

## Lo más potente: las variables CSS de Cassiopeia

Cassiopeia define sus colores y fuentes como variables. Cambiándolas en `:root` cambias todo el sitio de una vez:

```css
:root {
    --cassiopeia-color-primary: #0b3d2e;
    --cassiopeia-color-link: #0f7a55;
    --cassiopeia-color-hover: #0b5e42;
    --cassiopeia-font-family-body: "Segoe UI", Roboto, system-ui, sans-serif;
    --cassiopeia-font-family-headings: Georgia, serif;
}
```

> Para ver la lista completa: abre el sitio, F12 → *Elementos* → selecciona `<html>` → en *Estilos* busca las propiedades que empiezan por `--cassiopeia-`.

## Método para cualquier plantilla

1. F12 → herramienta de selección → clic en el elemento que quieres cambiar.
2. Mira qué **selector** le da el estilo (p. ej. `.header .navbar-brand`).
3. Copia ese selector en `user.css` con tu valor.
4. ¿No gana tu regla? Usa un selector **igual de específico o más** (`body .header .navbar-brand`). Evita `!important` salvo como último recurso.

## Recetas rápidas

```css
/* Ocultar un elemento */
.container-header .site-description { display: none; }

/* Botones redondeados */
.btn { border-radius: 999px; }

/* Ancho máximo del contenido */
.site-grid { max-width: 1280px; margin-inline: auto; }

/* Estilo para un módulo con la clase "destacado" puesta en Avanzado > Clase del módulo */
.destacado { border-left: 6px solid var(--cassiopeia-color-link); padding: 1rem; }
```

## Receta: 1 → 2 → N columnas en Cassiopeia (tablets)

Cassiopeia es *desktop-first* en sus zonas de módulos y en el blog. Hasta 992px pone todo en **1 columna**, y a partir de ahí salta de golpe a **todas**:

| Zona | Móvil | Tablet (576–991px) | Escritorio (≥ 992px) |
|---|---|---|---|
| Módulos en `top-a`, `top-b`, `bottom-a`, `bottom-b` | 1 | **1** 😕 | todos en una fila |
| Blog con *Columnas: 3* | 1 | **1** 😕 | 3 |
| main + barras laterales | 1 (contenido primero) | 1 | izq · main · der |

En una tablet, 4 módulos de `top-a` salen apilados en una columna larguísima. Con `user.css` añadimos el **paso intermedio de 2 columnas** sin tocar Cassiopeia:

```css
@media (width >= 576px) and (width < 992px) {
    /* Módulos: pasan de columna a fila con salto, de 2 en 2 */
    .container-top-a,
    .container-top-b,
    .container-bottom-a,
    .container-bottom-b {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .container-top-a > *,
    .container-top-b > *,
    .container-bottom-a > *,
    .container-bottom-b > * {
        flex: 1 1 calc(50% - .5em);   /* 2 por fila; si son 3, el tercero ocupa la fila */
    }

    /* Blog: 2 columnas en tablet */
    .blog-items.columns-2,
    .blog-items.columns-3,
    .blog-items.columns-4 {
        grid-template-columns: 1fr 1fr;
    }

    .blog-items.masonry-2,
    .blog-items.masonry-3,
    .blog-items.masonry-4 {
        column-count: 2;
    }
}
```

Cómo funciona:

- Cassiopeia ya pone `display: flex` en esos contenedores (`.grid-child`) y por debajo de 992px les cambia la dirección a `column`. Nosotros, **solo en el tramo de tablet**, la devolvemos a `row` con `flex-wrap`.
- `flex: 1 1 calc(50% - .5em)` significa "ocupa la mitad, menos la mitad del hueco entre módulos". El hueco (`column-gap: 1em`) ya lo pone Cassiopeia.
- Al limitar la media query con `width < 992px` no tocamos el escritorio: allí Cassiopeia sigue mandando.

> La sintaxis `(width >= 576px)` es la moderna (*media queries range syntax*) y es la que usa el CSS de Cassiopeia en Joomla 6. Equivale a `(min-width: 576px)`.

Esta receta ya está incluida en el `user.css` de la plantilla hija del curso. El diseño mobile-first explicado desde cero, con container queries para el main, está en la [lección 6 del curso 1](../curso-1-crear-plantilla/06-responsive-mobile-first.md).

## Ejercicio

1. Crea `user.css` y cambia los colores con las variables.
2. Pon una fuente distinta para los títulos.
3. Añade la clase `destacado` a un módulo y dale estilo.
4. Publica 4 módulos en `top-a`, añade la receta de columnas y compara una tablet (768px) antes y después con F12.

➡️ Siguiente: [05 · Plantillas hijas](05-plantillas-hijas.md)
