// Interacciones de la web del curso.
document.addEventListener('DOMContentLoaded', () => {
    // 1. Portada: mostrar u ocultar las posiciones de la "plantilla"
    const maqueta = document.querySelector('.maqueta');
    const interruptor = document.querySelector('.interruptor');
    if (maqueta && interruptor) {
        interruptor.addEventListener('click', () => {
            const on = interruptor.getAttribute('aria-pressed') !== 'true';
            interruptor.setAttribute('aria-pressed', String(on));
            maqueta.dataset.posiciones = on ? 'on' : 'off';
        });
    }

    // 2. Lecciones: índice plegable en móvil
    const indice = document.querySelector('.indice');
    const abrir = document.querySelector('.indice__abrir');
    if (indice && abrir) {
        abrir.addEventListener('click', () => {
            const abierto = indice.classList.toggle('is-abierto');
            abrir.setAttribute('aria-expanded', String(abierto));
        });
    }

    // 3. Botón "Copiar" en los bloques de código
    document.querySelectorAll('.codigo__copiar').forEach((boton) => {
        boton.addEventListener('click', async () => {
            const code = boton.parentElement.querySelector('code').innerText;
            try {
                await navigator.clipboard.writeText(code);
                boton.textContent = 'Copiado';
            } catch {
                boton.textContent = 'No se pudo copiar';
            }
            setTimeout(() => { boton.textContent = 'Copiar'; }, 1800);
        });
    });
});
