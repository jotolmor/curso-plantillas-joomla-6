<?php

/**
 * Module chrome "destacado" para la plantilla hija.
 * Aparece como opción en el módulo: pestaña Avanzado > Estilo del módulo.
 */

\defined('_JEXEC') or die;

$module = $displayData['module'];
$params = $displayData['params'];

if ((string) $module->content === '') {
    return;
}

$headerTag   = htmlspecialchars($params->get('header_tag', 'h3'), ENT_QUOTES, 'UTF-8');
$moduleClass = htmlspecialchars($params->get('moduleclass_sfx', ''), ENT_QUOTES, 'UTF-8');
?>
<div class="destacado <?php echo $moduleClass; ?>">
    <?php if ($module->showtitle) : ?>
        <<?php echo $headerTag; ?> class="destacado__titulo"><?php echo $module->title; ?></<?php echo $headerTag; ?>>
    <?php endif; ?>
    <?php echo $module->content; ?>
</div>
