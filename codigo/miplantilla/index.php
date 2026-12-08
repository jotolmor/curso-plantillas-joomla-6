<?php

/**
 * Plantilla "miplantilla" — creada desde cero para Joomla 6.
 *
 * index.php es el esqueleto HTML de TODAS las páginas del sitio.
 * Joomla sustituye cada etiqueta <jdoc:include ... /> por contenido real:
 * metadatos, CSS, JS, mensajes, el componente y los módulos.
 */

// Impide que alguien ejecute este archivo directamente desde el navegador.
\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

// Funciones propias de la plantilla (curso 3, lección 10).
require_once __DIR__ . '/utilidades.php';

$app   = Factory::getApplication();
$input = $app->getInput();
$wa    = $this->getWebAssetManager();

// --- 1. Parámetros de la plantilla (definidos en templateDetails.xml) ---
$sitename     = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');
$brandText    = trim((string) $this->params->get('brandText', ''));
$brandText    = $brandText !== '' ? htmlspecialchars($brandText, ENT_QUOTES, 'UTF-8') : $sitename;
$logoParam    = (string) $this->params->get('logo', '');
$primaryColor = (string) $this->params->get('primaryColor', '#1f6feb');
$stickyHeader = (bool) $this->params->get('stickyHeader', 0);

// El campo "media" guarda algo como "images/logo.png#joomlaimage://...": lo limpiamos.
$logoHtml = '';

if ($logoParam !== '') {
    $logoImg  = HTMLHelper::_('cleanImageURL', $logoParam);
    $logoHtml = HTMLHelper::_(
        'image',
        Uri::root(true) . '/' . ltrim($logoImg->url, '/'),
        $brandText,
        ['class' => 'cabecera__logo', 'loading' => 'eager', 'decoding' => 'async'],
        false,
        0
    );
}

// --- 2. Clases CSS en <body> según la página actual (útil para estilos por página) ---
$option    = $input->getCmd('option', '');
$view      = $input->getCmd('view', '');
$layout    = $input->getCmd('layout', '');
$itemid    = $input->getCmd('Itemid', '');
$menu      = $app->getMenu()->getActive();
$pageclass = $menu !== null ? (string) $menu->getParams()->get('pageclass_sfx', '') : '';

// ¿Portada? No basta con que el menú activo sea el de inicio: si abres otro artículo
// sin elemento de menú propio, Joomla deja activo el de inicio. Comparamos además
// la vista y el id de la página con los que guarda ese elemento de menú.
$esPortada = $menu !== null
    && (int) $menu->home === 1
    && $view === ($menu->query['view'] ?? '')
    && $input->getInt('id') === (int) ($menu->query['id'] ?? 0);

$bodyClasses = implode(' ', array_filter([
    'site',
    $option,
    $view ? 'view-' . $view : '',
    $layout ? 'layout-' . $layout : '',
    $itemid ? 'itemid-' . $itemid : '',
    $pageclass,
    $esPortada ? 'es-portada' : '',
]));

// --- 3. Columnas: contamos módulos para decidir el diseño (mobile-first, ver template.css) ---

// 3a. Main + barras laterales: 1, 2 o 3 columnas según el ancho y las barras que tengan módulos.
$hasLeft  = $this->countModules('sidebar-left') > 0;
$hasRight = $this->countModules('sidebar-right') > 0;

$cuerpoClasses = 'contenedor cuerpo'
    . ($hasLeft ? ' cuerpo--izq' : '')
    . ($hasRight ? ' cuerpo--der' : '');

// 3b. Rejillas de módulos: cuántos módulos hay (máx. 4) → clase rejilla--N.
//     El CSS decide cuántas columnas caben: 1 en móvil, 2 en tablet, hasta N si hay sitio.
$rejilla = function (string $position): int {
    return min($this->countModules($position), 4);
};

// --- 4. Cargar CSS y JS con el Web Asset Manager (definidos en joomla.asset.json) ---
$wa->usePreset('template.miplantilla');

// Pasamos el color elegido en el panel a una variable CSS.
if (MiplantillaUtilidades::esColorHex($primaryColor)) {
    $wa->addInlineStyle(':root { --mp-color-primario: ' . $primaryColor . '; }');
}

?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="<?php echo htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8'); ?>">

    <a class="saltar-contenido" href="#contenido"><?php echo Text::_('TPL_MIPLANTILLA_SKIP_TO_CONTENT'); ?></a>

    <header class="cabecera<?php echo $stickyHeader ? ' cabecera--fija' : ''; ?>">
        <div class="contenedor cabecera__fila">
            <a class="cabecera__marca" href="<?php echo $this->baseurl; ?>/">
                <?php echo $logoHtml !== '' ? $logoHtml : $brandText; ?>
            </a>

            <?php if ($this->countModules('menu')) : ?>
                <button class="cabecera__boton-menu" type="button" aria-controls="menu-principal" aria-expanded="false">
                    <?php echo Text::_('TPL_MIPLANTILLA_MENU_TOGGLE'); ?>
                </button>
                <nav id="menu-principal" class="cabecera__menu" aria-label="<?php echo Text::_('TPL_MIPLANTILLA_MAIN_NAV'); ?>">
                    <jdoc:include type="modules" name="menu" style="none" />
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($this->countModules('banner')) : ?>
        <div class="banner">
            <jdoc:include type="modules" name="banner" style="none" />
        </div>
    <?php endif; ?>

    <?php if ($n = $rejilla('bloques')) : ?>
        <!-- Franja a todo el ancho: 1 → 2 → 3 → 4 columnas según el dispositivo -->
        <div class="contenedor rejilla-zona">
            <div class="rejilla rejilla--<?php echo $n; ?>">
                <jdoc:include type="modules" name="bloques" style="caja" />
            </div>
        </div>
    <?php endif; ?>

    <!--
        Orden en el HTML = orden en el móvil: primero el contenido, luego las barras.
        En pantallas grandes el CSS las recoloca a los lados (grid-template-areas).
    -->
    <div class="<?php echo $cuerpoClasses; ?>">
        <main id="contenido" class="principal">
            <jdoc:include type="modules" name="breadcrumbs" style="none" />

            <?php if ($n = $rejilla('main-top')) : ?>
                <div class="rejilla rejilla--<?php echo $n; ?>">
                    <jdoc:include type="modules" name="main-top" style="caja" />
                </div>
            <?php endif; ?>

            <jdoc:include type="message" />
            <jdoc:include type="component" />

            <?php if ($n = $rejilla('main-bottom')) : ?>
                <div class="rejilla rejilla--<?php echo $n; ?>">
                    <jdoc:include type="modules" name="main-bottom" style="caja" />
                </div>
            <?php endif; ?>
        </main>

        <?php if ($hasRight) : ?>
            <aside class="lateral lateral--der">
                <jdoc:include type="modules" name="sidebar-right" style="caja" />
            </aside>
        <?php endif; ?>

        <?php if ($hasLeft) : ?>
            <aside class="lateral lateral--izq">
                <jdoc:include type="modules" name="sidebar-left" style="caja" />
            </aside>
        <?php endif; ?>
    </div>

    <footer class="pie">
        <div class="contenedor">
            <jdoc:include type="modules" name="footer" style="none" />
            <p class="pie__copy">&copy; <?php echo date('Y'); ?> <?php echo $sitename; ?></p>
        </div>
    </footer>

    <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>
