<?php
/*
 * Lección 2 · Variables, tipos y arrays
 *
 *   C:\xampp\php\php.exe codigo\php\02-variables-y-arrays.php
 */

// --- Textos (strings) ---
$sitio = 'Casa Toledo';
$saludo = "Bienvenido a $sitio";            // comillas dobles: sustituyen variables
$literal = 'Bienvenido a $sitio';           // comillas simples: texto literal
$unido = 'Bienvenido' . ' a ' . $sitio;     // el punto concatena

echo $saludo, PHP_EOL;
echo $literal, PHP_EOL;
echo $unido, PHP_EOL;

// --- Números, booleanos y null ---
$modulos = 3;
$precio = 12.5;
$fija = false;
$logo = null;

var_dump($modulos, $precio, $fija, $logo);

// --- Convertir tipos (cast): los parámetros de Joomla llegan casi siempre como texto ---
$parametro = '1';
var_dump((bool) $parametro);   // true
var_dump((int) '4 columnas');  // 4
var_dump((string) 25);         // "25"

// --- ?? (null coalescing) y ternario ---
$marca = null;
echo $marca ?? $sitio, PHP_EOL;                         // si $marca es null, usa $sitio
echo $modulos > 2 ? 'muchos' : 'pocos', PHP_EOL;        // condición ? sí : no
echo trim('   ') !== '' ? 'tiene texto' : 'vacío', PHP_EOL;

// --- Arrays: lista e índice con nombre (asociativo) ---
$posiciones = ['menu', 'banner', 'footer'];
echo $posiciones[0], PHP_EOL;            // menu
echo count($posiciones), PHP_EOL;        // 3

$pagina = [
    'option' => 'com_content',
    'view'   => 'article',
    'layout' => '',
    'itemid' => '101',
];
echo $pagina['view'], PHP_EOL;           // article

// --- La receta de las clases del <body> (index.php de miplantilla) ---
$clases = implode(' ', array_filter([
    'site',
    $pagina['option'],
    $pagina['view'] ? 'view-' . $pagina['view'] : '',
    $pagina['layout'] ? 'layout-' . $pagina['layout'] : '',   // vacío: array_filter lo quita
    'itemid-' . $pagina['itemid'],
]));

echo $clases, PHP_EOL;   // site com_content view-article itemid-101

// --- Ver el contenido de un array para depurar ---
print_r($pagina);
