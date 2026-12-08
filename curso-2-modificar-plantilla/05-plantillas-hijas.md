# Lección 5 · Plantillas hijas

**Objetivo:** tener tu propia versión de Cassiopeia (o de cualquier plantilla *heredable*) que puedas modificar a fondo sin perder las actualizaciones de la original.

Ejemplo completo: [`codigo/cassiopeia_mihija`](../codigo/cassiopeia_mihija)

## La idea

Una plantilla hija **hereda todo** de su madre y solo contiene los archivos que quieres cambiar:

```
Joomla busca un archivo…
   1. ¿Está en templates/cassiopeia_mihija/?   → usa ese
   2. Si no, lo coge de templates/cassiopeia/
```

Así:

- Cassiopeia se actualiza con Joomla (correcciones de seguridad, mejoras) ✅
- Tus cambios viven en la hija y no se tocan ✅

## Requisitos

- La madre debe permitirlo: `<inheritable>1</inheritable>` en su XML (Cassiopeia lo tiene; nuestra `miplantilla` del curso 1 también).
- Una hija **no puede tener hijas** (solo hay un nivel).

## Crearla desde el panel (recomendado)

1. **Sistema → Plantillas del sitio → Cassiopeia Detalles y archivos**.
2. Botón **Crear plantilla hija** → nombre, p. ej. `mihija` → Joomla crea `cassiopeia_mihija`.
3. Ve a **Estilos de plantillas del sitio**: aparece un estilo nuevo para la hija. Hazlo predeterminado.
4. La hija empieza **vacía**: el sitio se ve exactamente igual. A partir de ahí añades lo que quieras.

## Su templateDetails.xml

```xml
<extension type="template" client="site" method="upgrade">
    <name>cassiopeia_mihija</name>
    <parent>cassiopeia</parent>
    <files>
        <filename>templateDetails.xml</filename>
        <folder>html</folder>
    </files>
    <media destination="templates/site/cassiopeia_mihija" folder="media">
        <folder>css</folder>
    </media>
</extension>
```

La línea clave es `<parent>cassiopeia</parent>`.

## Qué puedes poner en la hija

| Archivo en la hija | Efecto |
|---|---|
| `media/css/user.css` | Tu CSS (lección 4), aislado de la madre |
| `index.php` | Sustituye la estructura completa de la página (cópialo de la madre y modifícalo) |
| `html/mod_xxx/…` | Overrides de módulos (lección 6) |
| `html/com_xxx/…` | Overrides de componentes (lección 7) |
| `html/layouts/…` | Overrides de layouts y chromes propios (lección 8) |
| `templateDetails.xml` | Puedes añadir posiciones nuevas |

## Ejemplo: añadir una posición nueva

1. Copia `templates/cassiopeia/index.php` a `templates/cassiopeia_mihija/index.php`, con el explorador de archivos o con el gestor de archivos de la plantilla en el panel.
2. Añade donde quieras:
   ```php
   <?php if ($this->countModules('aviso-superior')) : ?>
       <div class="container-aviso">
           <jdoc:include type="modules" name="aviso-superior" style="none" />
       </div>
   <?php endif; ?>
   ```
3. Escribe `aviso-superior` como posición de un módulo y publícalo.

> Copiar `index.php` a la hija significa que **ese archivo** ya no recibe las mejoras de Cassiopeia. Copia solo lo que necesites cambiar.

## Instalar el ejemplo del curso como ZIP

```powershell
cd codigo; .\empaquetar.ps1
```

Sube `codigo/dist/tpl_cassiopeia_mihija.zip` en **Sistema → Instalar → Extensiones**. Incluye `user.css`, un chrome `destacado`, un layout alternativo `aviso` para HTML personalizado y el override de `mod_login`.

## Ejercicio

1. Crea tu hija desde el panel y hazla predeterminada.
2. Mueve tu `user.css` de la lección 4 a la hija.
3. Añade la posición `aviso-superior` como en el ejemplo.

➡️ Siguiente: [06 · Overrides de módulos](06-overrides-de-modulos.md)
