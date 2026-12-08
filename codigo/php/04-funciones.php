<?php
/*
 * Lección 4 · Funciones y closures
 *
 *   C:\xampp\php\php.exe codigo\php\04-funciones.php
 */

declare(strict_types=1);

// --- Función con tipos en los parámetros y en el resultado ---
function tiempoLectura(string $html, int $palabrasPorMinuto = 200): int
{
    // Quitamos las etiquetas HTML y partimos el texto por los espacios (/u = UTF-8)
    $palabras = count(preg_split('/\s+/u', trim(strip_tags($html)), -1, PREG_SPLIT_NO_EMPTY));

    return max(1, (int) ceil($palabras / $palabrasPorMinuto));
}

$texto = '<p>' . str_repeat('Joomla es un gestor de contenidos. ', 120) . '</p>';
echo tiempoLectura($texto), ' min', PHP_EOL;          // valor por defecto: 200 ppm
echo tiempoLectura($texto, 100), ' min', PHP_EOL;     // pasando el segundo parámetro
echo tiempoLectura(palabrasPorMinuto: 300, html: $texto), ' min', PHP_EOL; // argumentos con nombre

// --- Por qué en una plantilla se evita "function" suelta ---
// index.php se puede cargar dos veces en la misma petición (p. ej. página de error).
// Declarar dos veces la misma función es un error fatal. Si la necesitas, protégela:
if (!function_exists('miplantilla_saludo')) {
    function miplantilla_saludo(string $nombre): string
    {
        return "Hola, $nombre";
    }
}
echo miplantilla_saludo('Ana'), PHP_EOL;

// --- Closure: función guardada en una variable (no choca con nada) ---
$conteo = ['bloques' => 6, 'main-top' => 3, 'main-bottom' => 0];

$rejilla = function (string $posicion) use ($conteo): int {
    return min($conteo[$posicion] ?? 0, 4);
};

echo 'bloques → rejilla--', $rejilla('bloques'), PHP_EOL;
echo 'main-top → rejilla--', $rejilla('main-top'), PHP_EOL;

// En index.php la closure usa $this (el documento) sin "use", porque PHP la enlaza solo:
//   $rejilla = function (string $position): int {
//       return min($this->countModules($position), 4);
//   };

// --- Función flecha (fn): una sola expresión, ve las variables de fuera sin "use" ---
$prefijo = 'pos-';
$clases = array_map(fn (string $p): string => $prefijo . $p, array_keys($conteo));
echo implode(' ', $clases), PHP_EOL;

// --- Funciones de PHP que verás mucho en plantillas ---
echo strtolower('Casa Toledo'), PHP_EOL;
echo str_replace(' ', '-', 'la carta del día'), PHP_EOL;
echo ucfirst('reservas'), PHP_EOL;
echo mb_substr('Bienvenido a Casa Toledo', 0, 10) . '…', PHP_EOL;
echo number_format(1234.5, 2, ',', '.'), PHP_EOL;     // 1.234,50
echo date('d/m/Y'), PHP_EOL;
