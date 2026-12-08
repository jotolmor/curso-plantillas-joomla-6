/**
 * miplantilla — JavaScript de la plantilla
 * Se carga con "defer" desde joomla.asset.json (asset "template.miplantilla", type script).
 *
 * Abre y cierra el menú principal en pantallas pequeñas.
 */
document.addEventListener('DOMContentLoaded', () => {
    const boton = document.querySelector('.cabecera__boton-menu');
    const menu = document.getElementById('menu-principal');

    if (!boton || !menu) {
        return;
    }

    boton.addEventListener('click', () => {
        const abierto = menu.classList.toggle('is-abierto');
        boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
    });
});
