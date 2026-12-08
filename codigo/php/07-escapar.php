<?php
/*
 * Lección 7 · Seguridad: escapar la salida y filtrar la entrada
 *
 *   C:\xampp\php\php.exe codigo\php\07-escapar.php
 *
 * Simulamos un dato que viene de fuera (URL, formulario, parámetro escrito por
 * un editor...) y que alguien ha manipulado.
 */

declare(strict_types=1);

$deFuera = '"><script>alert("hackeado")</script>';

// MAL: se imprime tal cual y el navegador ejecutaría el <script>
echo '<input value="' . $deFuera . '">', PHP_EOL;

// BIEN: htmlspecialchars convierte < > " ' & en entidades: se ve como texto
$seguro = htmlspecialchars($deFuera, ENT_QUOTES, 'UTF-8');
echo '<input value="' . $seguro . '">', PHP_EOL;

// --- Filtrar según lo que esperas (lo que hace $input->getCmd(), getInt()...) ---
$deUrl = ['view' => 'article<script>', 'id' => '42abc', 'color' => 'red;}body{display:none'];

$view = preg_replace('/[^A-Z0-9_\.-]/i', '', $deUrl['view']);   // como getCmd()
$id = (int) $deUrl['id'];                                         // como getInt()
$color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $deUrl['color']) ? $deUrl['color'] : '#1f6feb';

echo "view: $view", PHP_EOL;     // articlescript
echo "id: $id", PHP_EOL;         // 42
echo "color: $color", PHP_EOL;   // #1f6feb (el valor malo se descarta)

// --- Escapar en atributos de URL ---
$busqueda = 'tapas & vinos "caseros"';
echo '<a href="/buscar?q=' . htmlspecialchars(rawurlencode($busqueda), ENT_QUOTES, 'UTF-8') . '">Buscar</a>', PHP_EOL;

// --- Escapar para JSON / JavaScript ---
$datos = ['mensaje' => '</script><b>hola</b>'];
echo '<script>const datos = ' . json_encode($datos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>', PHP_EOL;
