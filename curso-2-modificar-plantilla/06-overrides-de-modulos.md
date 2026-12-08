# Lección 6 · Overrides de módulos

**Objetivo:** cambiar el HTML que genera un módulo sin tocar el módulo. Seguimos el ejemplo de la guía oficial de Joomla: mostrar a qué hora caduca la sesión en el módulo *Acceso* (`mod_login`).

Ejemplo: [`codigo/cassiopeia_mihija/html/mod_login/default_logout.php`](../codigo/cassiopeia_mihija/html/mod_login/default_logout.php)

## Cómo decide Joomla qué archivo usar

Cada módulo pinta su HTML con archivos de `modules/mod_xxx/tmpl/`. Antes de usarlos, Joomla mira en la plantilla activa:

```
templates/TU_PLANTILLA/html/mod_login/default_logout.php   ← si existe, usa ESTE
modules/mod_login/tmpl/default_logout.php                   ← si no, el original
```

Mismo nombre de carpeta (`mod_login`) y mismo nombre de archivo = **override**.

## Paso a paso (ejemplo de la guía)

### 1. Crear el override

1. **Sistema → Plantillas del sitio → (tu plantilla hija) Detalles y archivos**.
2. Pestaña **Crear modificaciones** (*Create Overrides*).
3. Columna **Módulos** → clic en **mod_login**.

Joomla copia **todos** los archivos de `tmpl` del módulo a `html/mod_login/` de tu plantilla:

```
html/mod_login/default.php          ← formulario de acceso (usuario NO conectado)
html/mod_login/default_logout.php   ← saludo + botón salir (usuario conectado)
```

### 2. Borrar lo que no vas a tocar

Solo vamos a cambiar la vista de usuario conectado. **Borra `default.php`** de tu override: así ese archivo sigue usando el original y recibirá las mejoras futuras de Joomla.

> Regla: en tus overrides deja **solo** los archivos que modificas.

### 3. Editar `default_logout.php`

Ábrelo en el editor del panel y añade, en la parte PHP del principio:

```php
use Joomla\CMS\Factory;

$app       = Factory::getApplication();
$minutos   = (int) $app->get('lifetime', 15);        // duración de la sesión en Configuración global
$horaFinal = HTMLHelper::_('date', '+' . $minutos . ' minutes', 'H:i');
```

Y donde quieras que aparezca (por ejemplo, tras el saludo):

```php
<p class="mod-login-logout__expira">
    Tu sesión caduca a las <strong><?php echo $horaFinal; ?></strong> si no hay actividad.
</p>
```

### 4. Guardar y probar

Publica un módulo *Acceso*, entra con un usuario en el sitio y verás el mensaje.

## Qué variables tengo disponibles

Mira la cabecera del archivo original y el código: en `mod_login` tienes `$module`, `$params`, `$return`, `$user`. En otros módulos, `$list`, `$items`… Para explorarlas temporalmente:

```php
<pre><?php var_dump(array_keys(get_defined_vars())); ?></pre>
```

(Bórralo después.)

## Buenas prácticas

- **Escapa** todo lo que imprimas: `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')`.
- **No borres** los tokens de formulario (`HTMLHelper::_('form.token')`) ni los campos ocultos `option`/`task`.
- Textos con `Text::_()` + **Sistema → Idiomas: Overrides** si quieres que sean traducibles.
- Marca tus cambios con comentarios (`// AÑADIDO`) para encontrarlos al revisar tras una actualización.

## Ejercicio

1. Reproduce el ejemplo de la guía en tu plantilla hija.
2. Haz un override de **mod_breadcrumbs** que use `»` como separador en vez del icono.
3. Haz un override de **mod_menu** (`default.php`) que añada `aria-current="page"` al enlace activo, si tu versión aún no lo hace.

➡️ Siguiente: [07 · Overrides de componentes y layouts alternativos](07-overrides-de-componentes-y-layouts-alternativos.md)
