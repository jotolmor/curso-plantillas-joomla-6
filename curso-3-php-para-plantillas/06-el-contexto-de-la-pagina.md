# Lección 6 · El contexto de la página: aplicación, menú, usuario e idioma

**Objetivo:** averiguar desde PHP en qué página estás, quién la ve y en qué idioma, para que la plantilla cambie según el caso.

Archivo: [`codigo/miplantilla/index.php`](../codigo/miplantilla/index.php) (apartados 1 y 2)

## La aplicación: `Factory::getApplication()`

Es el objeto que dirige cada petición. Casi todo el contexto sale de él:

```php
use Joomla\CMS\Factory;

$app = Factory::getApplication();
```

| Quiero saber… | Código | Ejemplo de resultado |
|---|---|---|
| Nombre del sitio | `$app->get('sitename')` | `'Casa Toledo'` |
| Cualquier opción de la configuración global | `$app->get('offline')`, `$app->get('MetaDesc')` | |
| Los datos de la URL | `$app->getInput()` | objeto `Input` (abajo) |
| El menú | `$app->getMenu()` | objeto `SiteMenu` |
| El usuario | `$app->getIdentity()` | objeto `User` |
| El idioma | `$app->getLanguage()` | objeto `Language` |
| La plantilla y sus parámetros, desde un override | `$app->getTemplate(true)` | objeto con `->template` y `->params` |

## La URL: `$app->getInput()`

Cada página de Joomla se define por unas variables de la URL, aunque las URL amigables las escondan:

```
index.php?option=com_content&view=article&id=5&Itemid=101
```

```php
$input  = $app->getInput();
$option = $input->getCmd('option', '');   // 'com_content'
$view   = $input->getCmd('view', '');     // 'article'
$id     = $input->getInt('id');           // 5
```

Cada `get…()` **filtra** el valor según lo que esperas. Es la primera línea de defensa (lección 7):

| Método | Deja pasar | Úsalo para |
|---|---|---|
| `getCmd()` | letras, números, `_` `-` `.` | `option`, `view`, `layout`, `task` |
| `getInt()` | un número entero | `id`, `Itemid`, `limitstart` |
| `getBool()` | `true` / `false` | interruptores |
| `getString()` | texto sin etiquetas HTML | búsquedas |

No uses nunca `$_GET` ni `$_POST` directamente en una plantilla.

## El menú activo

```php
$menu = $app->getMenu()->getActive();   // MenuItem o null
```

El elemento de menú activo te da:

```php
$menu->id                                   // 101
$menu->title                                // 'Inicio'
$menu->home                                 // 1 si es el de inicio
$menu->query['view']                        // vista que muestra ese elemento
$menu->getParams()->get('pageclass_sfx')    // "Clase de la página" (pestaña Visualización de página)
```

Puede ser `null` (en la página de error, por ejemplo). Compruébalo antes de usarlo, o usa `?->`.

### ¿Estoy en la portada?

Mira solo `$menu->home` y fallarás: si desde la portada abres un artículo **sin elemento de menú propio**, Joomla deja activo el elemento de inicio. En la plantilla del curso se compara además la vista y el id:

```php
$esPortada = $menu !== null
    && (int) $menu->home === 1
    && $view === ($menu->query['view'] ?? '')
    && $input->getInt('id') === (int) ($menu->query['id'] ?? 0);
```

Con eso, `<body>` lleva la clase `es-portada` **solo** en la portada, y puedes escribir en CSS `.es-portada .banner { … }`.

> Probado en el Joomla del curso, cuyo inicio es un artículo (`view=article&id=1`). En la portada aparece `es-portada`, y en el artículo 5 abierto sin elemento de menú no aparece, aunque el menú activo sigue siendo el de inicio.

## El usuario

```php
$user = $app->getIdentity();

if ($user->guest) {
    // visitante sin iniciar sesión
} else {
    echo 'Hola, ' . htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8');
}

$esEditor = $user->authorise('core.edit', 'com_content');   // ¿puede editar artículos?
```

En un override de componente, la vista ya trae el usuario con `$this->getCurrentUser()`.

> La página que ven los visitantes puede salir de la caché de Joomla. Si muestras "Hola, Ana" y la caché de páginas está activa, otro visitante podría ver el saludo de Ana. Para contenido por usuario, usa un módulo (Login) en vez de la plantilla.

## El idioma

```php
$this->language                           // 'es-es' (en index.php, para <html lang>)
$this->direction                          // 'ltr' o 'rtl'
$app->getLanguage()->getTag()             // 'es-ES'
```

Útil para cargar un logo distinto por idioma en un sitio multilingüe:

```php
$logo = $app->getLanguage()->getTag() === 'en-GB' ? 'logo-en.svg' : 'logo-es.svg';
```

## URL del sitio

```php
use Joomla\CMS\Uri\Uri;

$this->baseurl          // '/joomla' (ruta, en index.php)
Uri::root()             // 'http://localhost/joomla/'
Uri::root(true)         // '/joomla'
Uri::current()          // URL de la página actual, sin la query
```

Para enlazar a una página interna, no escribas la URL a mano: usa `Route::_()` (lección 7).

## Ejercicio

1. En `index.php` de `miplantilla`, añade temporalmente al final del `<body>`:
   ```php
   <pre><?php print_r(['option' => $option, 'view' => $view, 'id' => $input->getInt('id'), 'home' => $menu?->home, 'esPortada' => $esPortada]); ?></pre>
   ```
   Navega por la portada, un artículo, una categoría y una URL que no existe. Apunta qué cambia y después **bórralo**.
2. Añade la clase `usuario-conectado` al `<body>` cuando el visitante haya iniciado sesión.
3. Usa `$menu->getParams()->get('pageclass_sfx')` para dar estilos distintos a la página "Reservas": escribe `reservas` en *Clase de la página* de su elemento de menú.

➡️ Siguiente: [07 · Seguridad: escapar y filtrar](07-seguridad-escapar-y-filtrar.md)
