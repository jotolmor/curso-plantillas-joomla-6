<?php

/**
 * error.php — se muestra cuando ocurre un error (404, 403, 500...).
 * $this->error contiene la excepción con su código y mensaje.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

/** @var \Joomla\CMS\Document\ErrorDocument $this */

$app      = Factory::getApplication();
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');
$code     = (int) $this->error->getCode();

$this->getWebAssetManager()->useStyle('template.miplantilla');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site pagina-error">
    <main class="contenedor error">
        <p class="error__codigo"><?php echo $code; ?></p>
        <h1 class="error__titulo"><?php echo htmlspecialchars($this->error->getMessage(), ENT_QUOTES, 'UTF-8'); ?></h1>
        <p>
            <a class="boton" href="<?php echo $this->baseurl; ?>/">
                <?php echo Text::_('JERROR_LAYOUT_GO_TO_THE_HOME_PAGE'); ?>
            </a>
        </p>
        <p class="error__sitio"><?php echo $sitename; ?></p>

        <?php if ($this->debug) : ?>
            <div class="error__depuracion">
                <?php echo $this->renderBacktrace(); ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
