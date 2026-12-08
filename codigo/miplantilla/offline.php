<?php

/**
 * offline.php — página que se ve cuando el sitio está "fuera de línea"
 * (Sistema > Configuración global > Sitio fuera de línea = Sí).
 * Incluye un formulario para que los administradores puedan entrar.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

$app      = Factory::getApplication();
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

$this->getWebAssetManager()->useStyle('template.miplantilla');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site pagina-offline">
    <main class="contenedor offline">
        <h1><?php echo $sitename; ?></h1>

        <jdoc:include type="message" />

        <div class="offline__mensaje">
            <?php if ((int) $app->get('display_offline_message', 1) === 1 && trim((string) $app->get('offline_message')) !== '') : ?>
                <?php echo $app->get('offline_message'); ?>
            <?php elseif ((int) $app->get('display_offline_message', 1) === 2) : ?>
                <?php echo Text::_('JOFFLINE_MESSAGE'); ?>
            <?php endif; ?>
        </div>

        <form class="offline__formulario" action="<?php echo Route::_('index.php', true); ?>" method="post" id="form-login">
            <label for="username"><?php echo Text::_('JGLOBAL_USERNAME'); ?></label>
            <input name="username" id="username" type="text" autocomplete="username" required>

            <label for="password"><?php echo Text::_('JGLOBAL_PASSWORD'); ?></label>
            <input name="password" id="password" type="password" autocomplete="current-password" required>

            <button type="submit" name="Submit" class="boton"><?php echo Text::_('JLOGIN'); ?></button>

            <input type="hidden" name="option" value="com_users">
            <input type="hidden" name="task" value="user.login">
            <input type="hidden" name="return" value="<?php echo base64_encode(Uri::base()); ?>">
            <?php echo HTMLHelper::_('form.token'); ?>
        </form>
    </main>
</body>
</html>
