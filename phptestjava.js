document.addEventListener('DOMContentLoaded', () => {
    const contenido = document.querySelector('.Contenido');
    const tarjetas = document.querySelectorAll('.TarjetaJuego');

    const ANCHO_PANEL = 260;   // mismo valor que width en .CapaHoverVertical
    const SOBRESALE_ARRIBA = 20; // mismo valor que top: -20px
    const SOBRESALE_ABAJO = 40;  // height: calc(100% + 60px) -> 60 - 20 arriba = 40 abajo

    tarjetas.forEach(tarjeta => {
        const panel = tarjeta.querySelector('.CapaHoverVertical');
        if (!panel || !contenido) return;

        tarjeta.addEventListener('mouseenter', () => {
            const t = tarjeta.getBoundingClientRect();
            const c = contenido.getBoundingClientRect();

            // Zona visible del contenido (sin contar la barra de scroll)
            const limiteDerecho = c.left + contenido.clientWidth;
            const limiteSuperior = c.top;
            const limiteInferior = c.top + contenido.clientHeight;

            // ---- Horizontal: derecha si cabe, si no izquierda ----
            const separacion = t.width * 0.05; // el 105% del CSS
            const cabeADerecha = t.right + separacion + ANCHO_PANEL <= limiteDerecho;
            tarjeta.classList.toggle('abre-izquierda', !cabeADerecha);

            // ---- Vertical: subir el panel si se saldría por abajo ----
            const alto = t.height + SOBRESALE_ARRIBA + SOBRESALE_ABAJO;
            let top = t.top - SOBRESALE_ARRIBA;

            if (top + alto > limiteInferior) top = limiteInferior - alto;
            if (top < limiteSuperior) top = limiteSuperior;

            const desplazamiento = (t.top - SOBRESALE_ARRIBA) - top;
            panel.style.setProperty('--dy', desplazamiento + 'px');
        });
    });
});
