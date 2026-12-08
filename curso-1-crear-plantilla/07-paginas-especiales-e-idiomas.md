# Lección 7 · Páginas especiales e idiomas

**Objetivo:** que los errores, el modo mantenimiento y las ventanas emergentes también lleven tu diseño, y que la plantilla hable cualquier idioma.

## Las tres páginas especiales

| Archivo | Cuándo se usa | Cómo probarlo |
|---|---|---|
| [`error.php`](../codigo/miplantilla/error.php) | Error 404, 403, 500… | Visita `/esta-pagina-no-existe` |
| [`offline.php`](../codigo/miplantilla/offline.php) | Sitio fuera de línea | Configuración global → *Sitio fuera de línea: Sí* (prueba en una ventana privada) |
| [`component.php`](../codigo/miplantilla/component.php) | URL con `tmpl=component` | Añade `?tmpl=component` a la URL de un artículo |

### error.php

- `$this->error` es la excepción: `getCode()` (404…) y `getMessage()`.
- `$this->debug` es verdadero si la depuración está activa: entonces mostramos `$this->renderBacktrace()` para ver dónde falló.
- Usa el WAM igual que `index.php` para cargar tu CSS.

### offline.php

Debe incluir un **formulario de acceso** (los administradores necesitan entrar aunque el sitio esté cerrado). Los campos clave son `option=com_users`, `task=user.login` y el token `HTMLHelper::_('form.token')`. **Nunca** quites el token: protege contra ataques CSRF.

### component.php

Solo `message` + `component`. Sin cabecera, módulos ni pie.

## Idiomas: nunca texto fijo en la plantilla

En lugar de escribir "Saltar al contenido" en el PHP:

```php
<?php echo Text::_('TPL_MIPLANTILLA_SKIP_TO_CONTENT'); ?>
```

y en `language/es-ES/tpl_miplantilla.ini`:

```ini
TPL_MIPLANTILLA_SKIP_TO_CONTENT="Saltar al contenido"
```

Reglas del formato `.ini`:

- Claves en MAYÚSCULAS con el prefijo `TPL_NOMBREPLANTILLA_`.
- Valores entre comillas dobles. Una comilla dentro se escribe `\"`.
- Los comentarios empiezan con `;`.
- Puedes reutilizar claves del núcleo: `JLOGIN`, `JGLOBAL_USERNAME`, `JERROR_LAYOUT_GO_TO_THE_HOME_PAGE`…

> 🔎 Para cambiar un texto del núcleo sin tocar archivos: **Sistema → Idiomas: Overrides**.

## Ejercicio

1. Provoca un 404 y comprueba que se ve con tu diseño.
2. Pon el sitio fuera de línea, entra con tu usuario desde `offline.php` y vuelve a ponerlo en línea.
3. Cambia el texto del botón del menú móvil solo en el `.ini` y verifica el cambio.

➡️ Siguiente: [08 · Empaquetar, instalar y depurar](08-empaquetar-instalar-depurar.md)
