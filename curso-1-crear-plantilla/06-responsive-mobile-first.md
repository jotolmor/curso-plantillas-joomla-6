# Lección 6 · Diseño responsive mobile-first: 1, 2, 3 o 4 columnas

**Objetivo:** que la página y los módulos se repartan en 1, 2, 3 o 4 columnas según el tamaño del dispositivo, empezando por el móvil.

Archivos: [`media/css/template.css`](../codigo/miplantilla/media/css/template.css) (secciones 5 y 6) · [`index.php`](../codigo/miplantilla/index.php) (apartado 3 y el `<body>`)

## Qué significa "mobile-first"

Escribes el CSS **primero para el móvil**, sin ninguna media query, y cada pantalla más grande **añade** cambios:

```css
/* Sin @media: esto es el MÓVIL */
.rejilla { grid-template-columns: 1fr; }

/* A partir de cierto ancho, AÑADO columnas */
@media (min-width: 48em) { .rejilla { grid-template-columns: 1fr 1fr; } }
```

Lo contrario, *desktop-first*, escribe primero el escritorio y luego "quita" cosas con `max-width`. Cassiopeia lo hace así en varias zonas, y por eso salta directamente de 1 columna a 3 o 4 a partir de 992px, sin paso intermedio en las tablets.

Ventajas de mobile-first:

- El móvil (la mayoría de visitas) recibe el CSS más simple.
- Cada `min-width` solo **suma**: es más fácil de leer y de depurar.
- Te obliga a decidir el **orden** del contenido, que es lo que manda en una pantalla estrecha.

> Usa `em` o `rem` en los puntos de corte, no `px`: así respetan el tamaño de letra que el usuario elija en su navegador. `48em` = 768px con la letra por defecto.

## Los dos niveles de columnas de nuestra plantilla

| Nivel | Qué se reparte | Herramienta | Decide según… |
|---|---|---|---|
| **1 · La página** | main + barras laterales | `@media` | el ancho de la **pantalla** |
| **2 · Las rejillas** | módulos de `bloques`, `main-top`, `main-bottom` y artículos del blog | `@container` | el ancho de **su contenedor** |

Resultado medido en la plantilla del curso (con las dos barras laterales, 4 bloques, 3 módulos en `main-top` y un blog de 3 columnas):

| Dispositivo | Ancho | Página | `bloques` (4) | `main-top` (3) | Blog `columns-3` |
|---|---|---|---|---|---|
| 📱 Móvil | 375px | 1 | 1 | 1 | 1 |
| Tablet | 768px | 2 | 2 | 2 | 2 |
| 💻 Portátil | 1024px | 3 | 4 | 2 | 2 |
| 🖥️ Escritorio | 1440px | 3 | 4 | 3 | 3 |

Fíjate en el portátil: los bloques a todo el ancho ya tienen 4 columnas, pero dentro del main (estrecho porque hay dos barras) los módulos siguen en 2. Eso es justo lo que consiguen las *container queries*.

---

## Nivel 1 · La página: main y barras laterales

### Paso 1: el HTML en el orden del móvil

En móvil todo va en una columna y **se lee en el orden del HTML**. Por eso en `index.php` el contenido va **primero** y las barras después, aunque en escritorio la izquierda se vea a la izquierda:

```php
<div class="<?php echo $cuerpoClasses; ?>">
    <main id="contenido" class="principal"> … </main>
    <?php if ($hasRight) : ?><aside class="lateral lateral--der"> … </aside><?php endif; ?>
    <?php if ($hasLeft) : ?><aside class="lateral lateral--izq"> … </aside><?php endif; ?>
</div>
```

### Paso 2: PHP le dice al CSS qué barras hay

```php
$hasLeft  = $this->countModules('sidebar-left') > 0;
$hasRight = $this->countModules('sidebar-right') > 0;

$cuerpoClasses = 'contenedor cuerpo'
    . ($hasLeft ? ' cuerpo--izq' : '')
    . ($hasRight ? ' cuerpo--der' : '');
```

Así el CSS sabe si tiene que dejar sitio para 0, 1 o 2 barras, y nunca deja una columna vacía.

### Paso 3: el CSS, de menos a más

```css
/* MÓVIL: 1 columna */
.cuerpo {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
}
.principal    { grid-area: main; }
.lateral--der { grid-area: der; }
.lateral--izq { grid-area: izq; }

/* TABLET (≥ 768px): 2 columnas. Si hay dos barras, se apilan a la derecha */
@media (min-width: 48em) {
    .cuerpo--der:not(.cuerpo--izq) {
        grid-template-columns: minmax(0, 1fr) var(--mp-lateral);
        grid-template-areas: "main der";
    }
    .cuerpo--izq.cuerpo--der {
        grid-template-columns: minmax(0, 1fr) var(--mp-lateral);
        grid-template-rows: auto 1fr;
        grid-template-areas:
            "main der"
            "main izq";
    }
}

/* PORTÁTIL (≥ 1024px): 3 columnas */
@media (min-width: 64em) {
    .cuerpo--izq.cuerpo--der {
        grid-template-columns: var(--mp-lateral) minmax(0, 1fr) var(--mp-lateral);
        grid-template-areas: "izq main der";
    }
}
```

Dos trucos que conviene entender:

- **`grid-template-areas`** dibuja el diseño con nombres. Para cambiar la colocación solo cambias el "dibujo", no el HTML.
- **`minmax(0, 1fr)`** en lugar de `1fr`: evita que una tabla o una imagen ancha dentro del main rompa la rejilla.

```
 Móvil            Tablet                 Portátil
┌────────┐      ┌──────────┬─────┐     ┌─────┬──────────┬─────┐
│  main  │      │          │ der │     │     │          │     │
├────────┤      │   main   ├─────┤     │ izq │   main   │ der │
│  der   │      │          │ izq │     │     │          │     │
├────────┤      └──────────┴─────┘     └─────┴──────────┴─────┘
│  izq   │
└────────┘
```

---

## Nivel 2 · Las rejillas de módulos: 1 → 2 → 3 → 4

### Paso 1: PHP cuenta los módulos

```php
$rejilla = function (string $position): int {
    return min($this->countModules($position), 4);   // máximo 4
};
```

```php
<?php if ($n = $rejilla('bloques')) : ?>
    <div class="contenedor rejilla-zona">
        <div class="rejilla rejilla--<?php echo $n; ?>">
            <jdoc:include type="modules" name="bloques" style="caja" />
        </div>
    </div>
<?php endif; ?>
```

Con 3 módulos publicados se genera `rejilla--3`. Así el CSS nunca pone 4 columnas si solo hay 3 módulos, y no quedan huecos.

### Paso 2: ¿media query o container query?

Una media query mira la **pantalla**. Pero la misma posición puede estar en un sitio ancho (`bloques`, a todo el ancho) o estrecho (`main-top`, entre dos barras). Con `@media` tendrías que escribir reglas distintas para cada caso.

Una **container query** mira el ancho **del contenedor**. Basta con marcar quién es el contenedor:

```css
.rejilla-zona,
.principal {
    container-type: inline-size;
}
```

### Paso 3: el CSS de la rejilla, mobile-first

```css
/* MÓVIL: 1 columna */
.rejilla {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: var(--mp-espacio);
}

/* Contenedor ≥ 416px: 2 columnas */
@container (min-width: 26rem) {
    .rejilla--2, .rejilla--3, .rejilla--4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    /* 3 módulos en 2 columnas dejarían un hueco: el último ocupa la fila entera */
    .rejilla--3 > :last-child { grid-column: 1 / -1; }
}

/* Contenedor ≥ 704px: 3 columnas */
@container (min-width: 44rem) {
    .rejilla--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .rejilla--3 > :last-child { grid-column: auto; }
}

/* Contenedor ≥ 896px: 4 columnas */
@container (min-width: 56rem) {
    .rejilla--4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
```

Observa que **4 módulos pasan de 2 a 4 columnas** sin pasar por 3: con 3 columnas el cuarto quedaría solo en una fila.

### Paso 4: los artículos del blog en el main

Cuando en una categoría tipo **Blog** eliges *Columnas: 3* (pestaña **Blog** del elemento de menú o de las opciones de Artículos), Joomla genera:

```html
<div class="com-content-category-blog__items blog-items columns-3"> … </div>
```

(o `masonry-3` si el orden de las columnas es "hacia abajo"). Nuestra plantilla aplica el mismo patrón:

```css
.blog-items { display: grid; grid-template-columns: minmax(0, 1fr); }

@container (min-width: 26rem) {
    .blog-items.columns-2, .blog-items.columns-3, .blog-items.columns-4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@container (min-width: 44rem) {
    .blog-items.columns-3, .blog-items.columns-4 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@container (min-width: 56rem) {
    .blog-items.columns-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
```

El administrador elige el **máximo** de columnas en el panel, y la plantilla decide cuántas **caben** en cada dispositivo.

## La alternativa sin puntos de corte

Si no necesitas controlar el número exacto de columnas:

```css
.rejilla {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr));
}
```

"Mete tantas columnas de al menos 14rem como quepan". Es rápido, pero no evita huecos (3 + 1 en la última fila) ni respeta el número de módulos. Por eso en la plantilla usamos las clases `rejilla--N`.

## Cómo probarlo

1. Instala la versión 1.1 de `miplantilla` (lección 9, o `extension:install` desde la consola).
2. Crea 4 módulos *HTML personalizado* en la posición **bloques**, 3 en **main-top** y uno en **sidebar-left** y otro en **sidebar-right**.
3. Abre el sitio, pulsa **F12 → modo dispositivo** (Ctrl+Mayús+M) y prueba 375, 768, 1024 y 1440 de ancho.
4. En la consola de F12 puedes medir las columnas de cualquier rejilla:
   ```js
   getComputedStyle(document.querySelector('.rejilla')).gridTemplateColumns.split(' ').length
   ```
5. Despublica uno de los módulos de `bloques` y comprueba que la rejilla pasa a `rejilla--3`.

## Ejercicio

1. Añade la posición `bottom` (antes del pie) con su propia rejilla `rejilla--N`.
2. Haz que en la tablet, cuando solo haya barra izquierda, la barra vaya **debajo** del main en vez de al lado (pista: solo cambia el `grid-template-areas` de `.cuerpo--izq:not(.cuerpo--der)` en la media query de 48em).
3. Crea una categoría tipo Blog con *Columnas: 4* y comprueba en qué anchos ves 1, 2, 3 y 4 columnas con y sin barras laterales.

➡️ Siguiente: [07 · Parámetros de la plantilla](07-parametros-de-plantilla.md)
