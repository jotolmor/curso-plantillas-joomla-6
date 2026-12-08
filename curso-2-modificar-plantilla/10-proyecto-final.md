# Lección 10 · Proyecto final: rediseñar un sitio sin tocar el núcleo

**Objetivo:** transformar un Joomla 6 con Cassiopeia en el sitio de una cafetería, usando los cinco niveles.

## Encargo

| Requisito | Nivel |
|---|---|
| Logo de la cafetería y esquema de colores marrón/crema | 1 (opciones) + 3 (`user.css`) |
| Portada con banner, 3 bloques de servicios y últimas noticias | 2 (módulos) |
| Tipografía serif en títulos | 3 |
| Una posición `horario` junto al menú | 4 (hija + `index.php`) |
| Botón "Leer más" con el texto "Seguir leyendo →" | 5 (layout `readmore`) + idioma |
| Fecha del artículo encima del título en el blog | 5 (override `blog_item`) |
| Variante `aviso` para HTML personalizado (avisos de cierre) | 5 (layout alternativo) |
| Hora de caducidad de sesión en el módulo de acceso | 5 (override `mod_login`) |

## Condiciones

- Todo en **tu propia plantilla hija** de Cassiopeia (no en Cassiopeia ni en Cassiopeia Extended).
- **Ningún archivo** fuera de `templates/cassiopeia_tuhija/`, `media/templates/site/cassiopeia_tuhija/` y overrides de idioma.
- `CAMBIOS.md` con cada archivo modificado.

## Prueba de fuego

1. Empaqueta tu hija como ZIP.
2. Instala un **Joomla 6 limpio**, instala tu ZIP y hazla predeterminada.
3. El sitio debe verse con tu diseño (salvo el contenido y los módulos, que están en la base de datos).
4. Actualiza Joomla a la siguiente versión menor cuando salga y revisa los avisos de overrides.

## Rúbrica

- [ ] Cassiopeia sin modificar (compara con un ZIP limpio de Joomla).
- [ ] Los overrides solo contienen los archivos que realmente cambian.
- [ ] Cambios marcados con comentarios en el código.
- [ ] Todo se escapa; los tokens de formulario siguen ahí.
- [ ] Funciona en móvil y con teclado.
- [ ] `CAMBIOS.md` completo.

🎉 Has terminado el curso 2. Si quieres entender a fondo el PHP de las plantillas y los overrides, sigue con el [Curso 3 · PHP para plantillas](../curso-3-php-para-plantillas/00-preparar-php.md).
