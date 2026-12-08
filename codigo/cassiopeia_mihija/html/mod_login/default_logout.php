<?php

/**
 * OVERRIDE de mod_login (vista de "usuario conectado").
 * Basado en el ejemplo de la guía oficial: mostrar a qué hora caduca la sesión.
 *
 * Partimos del original de Joomla 6.2 (modules/mod_login/tmpl/default_logout.php)
 * y solo añadimos los bloques marcados "AÑADIDO".
 *
 * IMPORTANTE: en tu sitio, genera el archivo con
 *   Sistema > Plantillas del sitio > (tu plantilla) Detalles y archivos > Crear modificaciones > mod_login
 * y añade solo los bloques "AÑADIDO". Así partes siempre del original exacto de tu versión.
 *
 * Variables que el módulo pone a tu disposición: $module, $params, $return, $user
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->useScript('keepalive');

// --- AÑADIDO: calcular la hora de caducidad de la sesión ---
$minutos   = (int) Factory::getApplication()->get('lifetime', 15); // Configuración global > Sistema > Duración de la sesión
$horaFinal = HTMLHelper::_('date', '+' . $minutos . ' minutes', 'H:i');
// --- FIN AÑADIDO ---

?>
<form class="mod-login-logout form-vertical" action="<?php echo Route::_('index.php', true); ?>" method="post" id="login-form-<?php echo $module->id; ?>">
<?php if ($params->get('greeting', 1)) : ?>
    <div class="mod-login-logout__login-greeting login-greeting">
    <?php if (!$params->get('name', 0)) : ?>
        <?php echo Text::sprintf('MOD_LOGIN_HINAME', htmlspecialchars($user->name, ENT_COMPAT, 'UTF-8')); ?>
    <?php else : ?>
        <?php echo Text::sprintf('MOD_LOGIN_HINAME', htmlspecialchars($user->username, ENT_COMPAT, 'UTF-8')); ?>
    <?php endif; ?>
    </div>
<?php endif; ?>

<?php // --- AÑADIDO --- ?>
    <p class="mod-login-logout__expira">
        Tu sesión caduca a las <strong><?php echo $horaFinal; ?></strong> si no hay actividad.
    </p>
<?php // --- FIN AÑADIDO --- ?>

<?php if ($params->get('profilelink', 0)) : ?>
    <ul class="mod-login-logout__options list-unstyled">
        <li>
            <a href="<?php echo Route::_('index.php?option=com_users&view=profile'); ?>">
            <?php echo Text::_('MOD_LOGIN_PROFILE'); ?></a>
        </li>
    </ul>
<?php endif; ?>
    <div class="mod-login-logout__button logout-button">
        <button type="submit" name="Submit" class="btn btn-primary"><?php echo Text::_('JLOGOUT'); ?></button>
        <input type="hidden" name="option" value="com_users">
        <input type="hidden" name="task" value="user.logout">
        <input type="hidden" name="return" value="<?php echo $return; ?>">
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>
