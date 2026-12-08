<?php
/*
 * Lección 5 · Clases, objetos y namespaces
 *
 *   C:\xampp\php\php.exe codigo\php\05-objetos.php
 *
 * Joomla no está cargado aquí: creamos versiones MINI de dos clases de Joomla
 * para entender cómo funcionan las de verdad.
 */

declare(strict_types=1);

namespace Curso\Ejemplo;

// --- Una clase es un molde; un objeto es una cosa hecha con ese molde ---

/** Versión mini de Joomla\Registry\Registry (lo que es $this->params) */
class Registry
{
    public function __construct(private array $datos = [])
    {
    }

    public function get(string $clave, mixed $porDefecto = null): mixed
    {
        return $this->datos[$clave] ?? $porDefecto;
    }

    public function set(string $clave, mixed $valor): static
    {
        $this->datos[$clave] = $valor;

        return $this;   // devolver $this permite encadenar: ->set()->set()
    }
}

/** Versión mini de Joomla\CMS\Document\HtmlDocument (lo que es $this en index.php) */
class Documento
{
    public string $language = 'es-es';
    public Registry $params;

    public function __construct(private array $modulos)
    {
        $this->params = new Registry(['brandText' => '', 'stickyHeader' => '1']);
    }

    public function countModules(string $posicion): int
    {
        return $this->modulos[$posicion] ?? 0;
    }
}

// --- Usar objetos: new, -> para propiedades y métodos ---
$doc = new Documento(['sidebar-right' => 2]);

echo $doc->language, PHP_EOL;                              // propiedad
echo $doc->countModules('sidebar-right'), PHP_EOL;        // método
echo $doc->params->get('brandText', 'Casa Toledo'), PHP_EOL; // vacío ≠ null: devuelve ''
echo (bool) $doc->params->get('stickyHeader') ? 'Cabecera fija' : 'Normal', PHP_EOL;
echo $doc->params->get('noExiste', 'valor por defecto'), PHP_EOL;

$doc->params->set('logo', 'images/logo.svg')->set('primaryColor', '#2747b8');
echo $doc->params->get('primaryColor'), PHP_EOL;

// --- :: para lo estático (de la clase, no de un objeto) ---
final class Util
{
    public const PALABRAS_POR_MINUTO = 200;

    public static function esColorHex(string $valor): bool
    {
        return (bool) preg_match('/^#[0-9a-fA-F]{3,8}$/', $valor);
    }
}

var_dump(Util::esColorHex('#2747b8'));     // true
var_dump(Util::esColorHex('red;}body{')); // false
echo Util::PALABRAS_POR_MINUTO, PHP_EOL;

// --- Operador nullsafe ?-> : si el objeto es null, no rompe ---
$menuActivo = null;   // en Joomla: $app->getMenu()->getActive() puede ser null
echo $menuActivo?->title ?? 'Sin elemento de menú', PHP_EOL;

// --- Nombre completo de la clase (namespace + nombre) ---
echo Registry::class, PHP_EOL;   // Curso\Ejemplo\Registry
echo $doc::class, PHP_EOL;       // Curso\Ejemplo\Documento
