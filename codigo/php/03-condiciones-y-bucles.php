<?php
/*
 * Lección 3 · Condiciones y bucles
 *
 *   C:\xampp\php\php.exe codigo\php\03-condiciones-y-bucles.php
 */

// Simulamos lo que devolvería $this->countModules() para cada posición
$modulosPorPosicion = [
    'sidebar-left'  => 0,
    'sidebar-right' => 2,
    'bloques'       => 5,
    'main-top'      => 3,
];

// --- if / elseif / else ---
$izq = $modulosPorPosicion['sidebar-left'] > 0;
$der = $modulosPorPosicion['sidebar-right'] > 0;

if ($izq && $der) {
    $diseno = 'tres columnas';
} elseif ($izq || $der) {
    $diseno = 'dos columnas';
} else {
    $diseno = 'una columna';
}

echo "Diseño: $diseno", PHP_EOL;

// --- match: como switch, pero devuelve un valor y compara con === ---
$vista = 'category';

$etiqueta = match ($vista) {
    'article'  => 'Artículo',
    'category' => 'Categoría',
    'featured' => 'Destacados',
    default    => 'Otra página',
};

echo "Vista: $etiqueta", PHP_EOL;

// --- foreach con clave y valor ---
foreach ($modulosPorPosicion as $posicion => $cantidad) {
    $columnas = min($cantidad, 4);        // nunca más de 4 columnas
    echo str_pad($posicion, 14) . " → $cantidad módulos → rejilla--$columnas", PHP_EOL;
}

// --- continue y break ---
echo PHP_EOL, 'Posiciones con módulos: ';
foreach ($modulosPorPosicion as $posicion => $cantidad) {
    if ($cantidad === 0) {
        continue;    // salta a la siguiente vuelta
    }
    echo $posicion, ' ';
}
echo PHP_EOL;

// --- Recorrer una lista de "artículos" como hace un override de blog ---
$articulos = [
    ['titulo' => 'Nuestra historia', 'destacado' => true],
    ['titulo' => 'La carta',         'destacado' => false],
    ['titulo' => 'Reservas',         'destacado' => false],
];

foreach ($articulos as $i => $articulo) {
    $numero = $i + 1;
    $marca = $articulo['destacado'] ? ' ★' : '';
    echo "$numero. {$articulo['titulo']}$marca", PHP_EOL;
}

// --- for clásico: útil cuando necesitas un contador ---
for ($n = 1; $n <= 4; $n++) {
    echo "rejilla--$n ";
}
echo PHP_EOL;
