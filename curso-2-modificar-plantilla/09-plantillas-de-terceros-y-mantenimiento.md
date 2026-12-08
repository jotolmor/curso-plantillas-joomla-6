# Lección 9 · Modificar plantillas de terceros y mantenerlas al día

**Objetivo:** aplicar todo lo anterior a **cualquier** plantilla (comprada, gratuita o hecha por otra persona) y sobrevivir a las actualizaciones.

## Antes de tocar nada: inspección en 5 minutos

1. **¿Es compatible con Joomla 6?** Mira la ficha del desarrollador. Una plantilla pensada para Joomla 3 no funcionará; una de Joomla 4/5 normalmente sí, aunque conviene comprobarlo.
2. **Abre su `templateDetails.xml`**:
   - ¿Tiene `<inheritable>1</inheritable>`? → puedes crear una **hija**.
   - ¿Qué posiciones declara?
   - ¿Qué parámetros ofrece?
3. **¿Usa un framework?** (Helix, T4, Gantry, YOOtheme, etc.) Los frameworks suelen tener **su propio sistema** de CSS personalizado, de diseños y a veces de overrides. **Usa el suyo primero**: lee su documentación.
4. **¿Trae `user.css`, `custom.css` o un campo "CSS personalizado"** en sus opciones? Úsalo.
5. **¿Ya trae overrides?** Mira su carpeta `html/`: los tuyos deberán partir de *los suyos*, no de los de Joomla.

## Árbol de decisión

```
¿Tiene opción de CSS personalizado o user.css? ── sí ──► CSS ahí
        │ no
¿Es heredable (inheritable)? ── sí ──► crea una hija y trabaja en ella
        │ no
¿Tiene framework con sistema propio? ── sí ──► usa el sistema del framework
        │ no
Overrides en su carpeta html/ + un CSS propio cargado por un módulo
o un plugin, y documenta TODO lo que cambies (ver abajo)
```

> Si la plantilla no es heredable y tienes que añadir archivos en su carpeta `html/`, ten en cuenta que una actualización de la plantilla **podría** sobrescribir sus overrides. Guarda copia de tus archivos y lleva un registro.

## Mantener las modificaciones tras actualizar

Después de actualizar Joomla o la plantilla:

1. **Sistema → Plantillas del sitio → (tu plantilla) Detalles y archivos**: Joomla avisa de los **overrides cuyo original ha cambiado**.
2. Abre cada uno y usa la vista **comparar** (diff) para ver qué cambió en el original.
3. Lleva los cambios nuevos del original a tu override (sobre todo los de **seguridad**: tokens, escapado), conservando tus marcas `// AÑADIDO`.
4. Marca el override como revisado.

## Registro de cambios (hazlo siempre)

Crea un `CAMBIOS.md` en la raíz de tu plantilla o de tu proyecto:

```markdown
| Fecha      | Archivo                                   | Qué y por qué                          |
|------------|-------------------------------------------|----------------------------------------|
| 2026-12-08 | html/mod_login/default_logout.php         | Muestra hora de caducidad de sesión    |
| 2026-12-08 | media/css/user.css                        | Colores corporativos                   |
```

Dentro de seis meses no recordarás qué tocaste.

## Copias y control de versiones

- Antes de cualquier cambio grande: copia de seguridad (por ejemplo con Akeeba Backup).
- Mejor aún: guarda tu plantilla hija en un repositorio **git**. Cada cambio queda registrado y puedes volver atrás.

## Ejercicio

1. Descarga una plantilla gratuita compatible con Joomla 5/6 en tu sitio local y hazle la inspección de 5 minutos.
2. Decide con el árbol qué camino seguir y cambia el color de los enlaces y el texto de "Leer más".
3. Escribe su `CAMBIOS.md`.

➡️ Siguiente: [10 · Proyecto final](10-proyecto-final.md)
