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

## Ejercicio

1. Crea `user.css` y cambia los colores con las variables.
2. Pon una fuente distinta para los títulos.
3. Añade la clase `destacado` a un módulo y dale estilo.

➡️ Siguiente: [05 · Plantillas hijas](05-plantillas-hijas.md)
