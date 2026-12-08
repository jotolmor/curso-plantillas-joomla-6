<?php

/**
 * Layout ALTERNATIVO para el módulo "HTML personalizado" (mod_custom).
 *
 * Como el nombre (aviso.php) no coincide con el original (default.php),
 * no sustituye nada: aparece como opción nueva en el módulo,
 * pestaña Avanzado > Diseño > "aviso".
 *
 * Variables disponibles: $module, $params (como en el default.php original).
 */

\defined('_JEXEC') or die;
?>
<div id="mod-custom<?php echo (int) $module->id; ?>" class="mod-custom mod-custom-aviso" role="note">
    <?php echo $module->content; ?>
</div>
