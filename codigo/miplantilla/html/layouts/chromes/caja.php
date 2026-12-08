<?php

/**
 * Module chrome "caja": el envoltorio HTML que rodea a cada módulo
 * cuando en index.php se usa  <jdoc:include type="modules" name="..." style="caja" />
 *
 * Joomla pasa los datos en $displayData.
 */

\defined('_JEXEC') or die;

$module = $displayData['module'];
$params = $displayData['params'];

// Si el módulo no genera contenido, no pintamos la caja vacía.
if ((string) $module->content === '') {
    return;
}

$headerTag   = htmlspecialchars($params->get('header_tag', 'h3'), ENT_QUOTES, 'UTF-8');
$headerClass = htmlspecialchars($params->get('header_class', ''), ENT_QUOTES, 'UTF-8');
$moduleClass = htmlspecialchars($params->get('moduleclass_sfx', ''), ENT_QUOTES, 'UTF-8');
?>
<section class="caja <?php echo $moduleClass; ?>" id="modulo-<?php echo (int) $module->id; ?>">
    <?php if ($module->showtitle) : ?>
        <<?php echo $headerTag; ?> class="caja__titulo <?php echo $headerClass; ?>"><?php echo $module->title; ?></<?php echo $headerTag; ?>>
    <?php endif; ?>
    <div class="caja__contenido">
        <?php echo $module->content; ?>
    </div>
</section>
