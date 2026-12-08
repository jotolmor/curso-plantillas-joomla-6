# Lección 5 · Clases, objetos y namespaces

**Objetivo:** entender `$this`, `->`, `::` y los `use` del principio de cada archivo, y saber buscar en la API de Joomla qué puede hacer un objeto.

Ejemplo: [`codigo/php/05-objetos.php`](../codigo/php/05-objetos.php)

## Clase y objeto en una frase

Una **clase** es el molde: dice qué datos guarda (**propiedades**) y qué sabe hacer (**métodos**). Un **objeto** es una cosa concreta hecha con ese molde.

Joomla está hecho casi entero de objetos. En una plantilla los usas constantemente aunque no escribas ninguna clase.

## `->`: lo de un objeto

```php
$this->language                         // propiedad
$this->countModules('menu')             // método (lleva paréntesis)
$this->params->get('brandText', '')     // encadenado: params es otro objeto
```

## `$this`: depende del archivo

| Archivo | `$this` es… | Lo más usado |
|---|---|---|
| `index.php`, `error.php`, `component.php` | el documento: `Joomla\CMS\Document\HtmlDocument` | `countModules()`, `params`, `language`, `getWebAssetManager()` |
| Override de componente (`html/com_content/article/default.php`) | la vista: `…\Site\View\Article\HtmlView` | `item`, `params`, `escape()`, `loadTemplate()` |
| Override de módulo (`html/mod_menu/default.php`) | no se usa: tienes `$module`, `$params`, `$list`… | |
| Layout (`html/layouts/...`) | el objeto `FileLayout` | los datos vienen en `$displayData` |

Por eso los archivos de Joomla empiezan con un DocBlock `/** @var … $this */`: documenta qué es `$this` en ese archivo.

## `::`: lo de la clase (estático) y las constantes

```php
Text::_('TPL_MIPLANTILLA_MENU_TOGGLE')       // método estático: no hace falta objeto
Factory::getApplication()                    // devuelve la aplicación
ContentComponent::CONDITION_UNPUBLISHED      // constante de clase
MiplantillaUtilidades::class                 // nombre completo de la clase, como texto
```

Regla: si empieza por un **nombre de clase** usa `::`; si empieza por una **variable** (`$this`, `$app`, `$item`) usa `->`.

## `$this->params` es un `Registry`

Los parámetros de la plantilla no son un array: son un objeto `Joomla\Registry\Registry`.

```php
$this->params->get('primaryColor', '#1f6feb');   // leer, con valor por defecto
$this->params->get('noExiste');                  // null, sin aviso
```

El ejemplo de la lección crea un `Registry` en miniatura para que veas cómo funciona por dentro: guarda un array privado y `get()` devuelve `$datos[$clave] ?? $porDefecto`.

## Namespaces y `use`

Hay miles de clases en Joomla. Para que no choquen los nombres, cada una vive en un *namespace*, como si fuera una carpeta:

```
Joomla\CMS\Factory
Joomla\CMS\Language\Text
Joomla\CMS\HTML\HTMLHelper
```

Los `use` del principio son **atajos**: te dejan escribir `Text::_()` en lugar de `\Joomla\CMS\Language\Text::_()`.

```php
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
```

Si usas una clase y olvidas su `use`, el error es:

```
Class "Text" not found
```

Solución: añade el `use` que falta. Un override de componente ya trae los suyos al copiarlo; si añades código nuevo, comprueba que sus clases estén en la lista.

## `?->`: el operador *nullsafe*

Algunos métodos devuelven un objeto **o `null`**. El caso típico es el menú activo, que no existe en la página de error:

```php
$menu = $app->getMenu()->getActive();
$titulo = $menu?->title ?? '';     // si $menu es null, no da error: devuelve null y ?? pone ''
```

Sin `?->`, `$menu->title` con `$menu = null` da un *warning* y la variable queda en `null`.

## Saber qué puede hacer un objeto

1. **El código fuente** de tu Joomla, que siempre coincide con tu versión: `libraries/src/` sigue el namespace. `Joomla\CMS\Document\HtmlDocument` está en `libraries/src/Document/HtmlDocument.php`. Encima de cada método, el DocBlock explica parámetros y resultado.
2. **API de Joomla:** https://api.joomla.org (comprueba que la versión documentada coincide con la tuya).
3. **Tu editor**: con el DocBlock `@var` y la extensión *PHP Intelephense*, VS Code te lista los métodos al escribir `$this->`.
4. **Sobre la marcha**: `echo get_class($algo);` te dice qué es.

## Ejercicio

1. Ejecuta el ejemplo y relaciona cada línea de salida con su línea de código.
2. Añade a la clase `Documento` del ejemplo un método `tieneModulos(string ...$posiciones): bool` que devuelva `true` si alguna posición tiene módulos.
3. Abre `libraries/src/Document/HtmlDocument.php` en tu Joomla y busca el método `countModules`. ¿Qué tipo devuelve? ¿Para qué sirve su segundo parámetro, `$withContentOnly`?
4. En `codigo/miplantilla/index.php`, haz una lista de cada `::` y cada `->` y apunta si es estático, método o propiedad.

➡️ Siguiente: [06 · El contexto de la página](06-el-contexto-de-la-pagina.md)
