function configurarFichaMapa(aplicacion, asa, obtenerMapa) {
    let inicioY = 0;
    let alturaInicial = 58;
    let movido = false;

    function fijarAltura(porcentaje) {
        const altura = Math.min(82, Math.max(8, porcentaje));
        aplicacion.classList.toggle('ficha-colapsada', altura <= 8);
        aplicacion.style.setProperty('--altura-ficha', altura + '%');

        setTimeout(() => {
            obtenerMapa()?.invalidateSize({ pan: false });
        }, 80);
    }

    asa.addEventListener('pointerdown', function(evento) {
        inicioY = evento.clientY;
        alturaInicial = parseFloat(
            aplicacion.style.getPropertyValue('--altura-ficha')
        ) || 58;
        movido = false;
        asa.setPointerCapture(evento.pointerId);
    });

    asa.addEventListener('pointermove', function(evento) {
        if (!asa.hasPointerCapture(evento.pointerId)) return;

        const distancia = inicioY - evento.clientY;
        if (Math.abs(distancia) > 7) movido = true;

        if (movido) {
            fijarAltura(
                alturaInicial + distancia * 100 / aplicacion.clientHeight
            );
        }
    });

    asa.addEventListener('pointerup', function(evento) {
        if (!asa.hasPointerCapture(evento.pointerId)) return;
        asa.releasePointerCapture(evento.pointerId);

        if (!movido) {
            fijarAltura(alturaInicial > 50 ? 8 : 72);
            return;
        }

        const altura = parseFloat(
            aplicacion.style.getPropertyValue('--altura-ficha')
        ) || 58;

        fijarAltura(altura < 40 ? 8 : altura > 68 ? 78 : 55);
    });

    return fijarAltura;
}