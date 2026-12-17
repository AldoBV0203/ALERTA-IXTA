function alternarContrasena(boton, idCampo) {
    const campo = document.getElementById(idCampo);
    if (!campo) return;

    const visible = campo.type === 'password';
    campo.type = visible ? 'text' : 'password';

    boton.setAttribute(
        'aria-label',
        visible ? 'Ocultar contraseña' : 'Mostrar contraseña'
    );
    boton.setAttribute('aria-pressed', String(visible));
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[data-ver-contrasena]').forEach(campo => {
        if (!campo.id || campo.parentElement.classList.contains('campo-contrasena')) {
            return;
        }

        const contenedor = document.createElement('div');
        contenedor.className = 'campo-contrasena';
        campo.before(contenedor);
        contenedor.append(campo);

        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'boton-ver-contrasena';
        boton.setAttribute('aria-label', 'Mostrar contraseña');
        boton.setAttribute('aria-controls', campo.id);
        boton.setAttribute('aria-pressed', 'false');
        boton.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" />
                <circle cx="12" cy="12" r="2.5" />
                <line class="raya-ojo" x1="3" y1="3" x2="21" y2="21" visibility="hidden" />
            </svg>
        `;
        boton.addEventListener('click', () => alternarContrasena(boton, campo.id));
        contenedor.append(boton);
    });
});