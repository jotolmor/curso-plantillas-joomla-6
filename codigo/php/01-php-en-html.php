<?php
/*
 * Lección 1 · PHP dentro del HTML
 *
 * Ejecútalo desde la carpeta del curso:
 *   C:\xampp\php\php.exe codigo\php\01-php-en-html.php
 *
 * O guarda la salida como página y ábrela en el navegador:
 *   C:\xampp\php\php.exe codigo\php\01-php-en-html.php > prueba.html
 *
 * Todo lo que está FUERA de <?php ... ?> sale tal cual.
 * Todo lo que está DENTRO se ejecuta, y solo sale lo que imprimas con echo.
 */

$titulo   = 'Mi primera página con PHP';
$usuario  = 'Ana';
$conectado = true;
$secciones = ['Inicio', 'La carta', 'Reservas'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?php echo $titulo; ?></title>
</head>
<body>
    <h1><?= $titulo ?></h1>

    <?php // Sintaxis alternativa: if (...) : ... endif; — la que usan las plantillas de Joomla ?>
    <?php if ($conectado) : ?>
        <p>Hola, <?php echo $usuario; ?>.</p>
    <?php else : ?>
        <p>No has iniciado sesión.</p>
    <?php endif; ?>

    <nav>
        <ul>
            <?php foreach ($secciones as $seccion) : ?>
                <li><?php echo $seccion; ?></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <footer>&copy; <?php echo date('Y'); ?></footer>
</body>
</html>
