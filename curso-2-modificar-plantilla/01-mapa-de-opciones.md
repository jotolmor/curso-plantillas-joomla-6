# Lección 1 · El mapa: cinco formas de modificar una plantilla

**Objetivo:** elegir siempre la forma **menos invasiva** que resuelva tu problema.

## La regla de oro

> **Nunca edites los archivos originales de una plantilla** (ni de Cassiopeia ni de ninguna de terceros).
> La siguiente actualización los sobrescribe y pierdes tu trabajo.

Joomla ofrece cinco niveles. Sube de nivel solo cuando el anterior no basta:

| Nivel | Qué cambias | ¿Código? | Sobrevive a actualizaciones | Lección |
|---|---|---|---|---|
| 1. Opciones del estilo | Logo, colores, fuentes, ancho… | No | ✅ | [02](02-opciones-y-cassiopeia-extended.md) |
| 2. Módulos y posiciones | Qué contenido va en cada zona | No | ✅ | [03](03-disenar-con-modulos.md) |
| 3. `user.css` | Cualquier estilo visual | CSS | ✅ | [04](04-user-css.md) |
| 4. Plantilla hija | Archivos de la plantilla (`index.php`, CSS, JS…) | PHP/CSS | ✅ | [05](05-plantillas-hijas.md) |
| 5. Overrides | HTML de módulos, componentes y layouts | PHP | ✅* | [06](06-overrides-de-modulos.md)–[08](08-layouts-y-chromes.md) |

\* Los overrides sobreviven, pero si la extensión original cambia mucho en una actualización puede que tengas que revisarlos (lección 9).

## ¿Qué nivel necesito? Preguntas rápidas

```
¿Lo puedo cambiar en las opciones de la plantilla?   → Nivel 1
¿Es "poner/quitar/mover un bloque"?                  → Nivel 2
¿Es solo aspecto (color, tamaño, márgenes, ocultar)?  → Nivel 3
¿Necesito cambiar la ESTRUCTURA de la página?         → Nivel 4 (hija + index.php)
¿Necesito cambiar el HTML que genera una extensión?   → Nivel 5 (override)
```

## Ejemplos reales

| Quiero… | Nivel |
|---|---|
| Cambiar el logo y el color de los enlaces | 1 |
| Poner un buscador en la cabecera | 2 |
| Que los títulos usen otra fuente y los botones sean redondos | 3 (o 1 si la plantilla lo ofrece) |
| Añadir una posición nueva entre el banner y el contenido | 4 |
| Que el blog muestre la fecha encima del título | 5 |
| Mostrar a qué hora caduca la sesión en el módulo de acceso | 5 (ejemplo de la guía oficial) |

## Dónde está cada cosa (Cassiopeia)

```
templates/cassiopeia/                       ← NO TOCAR
media/templates/site/cassiopeia/css/user.css ← nivel 3 (lo creas tú)
templates/cassiopeia_mihija/                 ← nivel 4 (tu hija)
templates/cassiopeia_mihija/html/            ← nivel 5 (tus overrides)
```

➡️ Siguiente: [02 · Opciones y Cassiopeia Extended](02-opciones-y-cassiopeia-extended.md)
