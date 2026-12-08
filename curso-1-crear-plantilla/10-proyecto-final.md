# Lección 10 · Proyecto final: tu propia plantilla

**Objetivo:** crear una plantilla nueva desde cero, sin copiar `miplantilla`, usando todo lo aprendido.

## Encargo

Una plantilla llamada **`estudio`** para un estudio de fotografía:

- Cabecera con logo a la izquierda y menú a la derecha; menú desplegable en móvil.
- Posición `hero` a pantalla completa (solo portada).
- Contenido a una columna, ancho máximo de 800px para leer cómodo.
- Posición `galeria` bajo el contenido con 3 columnas en escritorio y 1 en móvil.
- Pie con 3 posiciones: `footer-1`, `footer-2`, `footer-3` (solo se pinta el pie si alguna tiene módulos).
- Parámetros: logo, color de acento, modo oscuro (sí/no), texto del pie.
- Chrome propio `tarjeta`.
- `error.php`, `offline.php` y `component.php` con el mismo estilo.
- Todos los textos en `es-ES` y `en-GB`.

## Pasos recomendados

1. Dibuja en papel el mapa de posiciones (como el de la lección 5).
2. Escribe `templateDetails.xml`.
3. `index.php` mínimo → instala con **Descubrir** → comprueba que se ve.
4. `joomla.asset.json` + CSS base.
5. Posiciones con `countModules`.
6. Parámetros.
7. Páginas especiales.
8. Idiomas.
9. Empaqueta e instala en un Joomla **limpio** para asegurarte de que no falta nada.

## Rúbrica de autoevaluación

- [ ] Se instala desde ZIP sin errores en un Joomla nuevo.
- [ ] No hay texto fijo en PHP: todo pasa por `Text::_()`.
- [ ] Todo lo que viene de parámetros se escapa o se valida.
- [ ] Ninguna posición vacía deja huecos o contenedores vacíos.
- [ ] El CSS y el JS se cargan con el WAM (ningún `<link>`/`<script>` escrito a mano).
- [ ] Funciona en móvil (prueba con F12 → modo dispositivo).
- [ ] Se puede navegar con el teclado (Tab) y el enlace "Saltar al contenido" funciona.
- [ ] El 404 y el modo fuera de línea llevan tu diseño.

🎉 Has terminado el curso 1. Continúa con el [Curso 2 · Modificar cualquier plantilla](../curso-2-modificar-plantilla/01-mapa-de-opciones.md).
