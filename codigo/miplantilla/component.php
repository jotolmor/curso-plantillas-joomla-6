<?php

/**
 * component.php — página "limpia" sin cabecera, módulos ni pie.
 * Joomla la usa cuando la URL lleva tmpl=component
 * (ventanas emergentes, versión para imprimir, modales del editor...).
 */

\defined('_JEXEC') or die;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

$this->getWebAssetManager()->useStyle('template.miplantilla');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="contentpane component">
    <jdoc:include type="message" />
    <jdoc:include type="component" />
</body>
</html>
