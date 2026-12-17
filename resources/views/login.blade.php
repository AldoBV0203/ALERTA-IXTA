<!DOCTYPE html>
<html lang="es">

<style>
    .aviso-dispositivo .boton {
        background: #691C32;
        color: white;
    }

    .aviso-dispositivo .boton:hover {
        background: #9F2241;
    }

    .aviso-dispositivo {
        width: min(360px, calc(100% - 32px));
        padding: 22px;
        border: 1px solid #691C32;
        border-radius: 14px;
        background: #fff7f9;
        color: #171717;
        box-sizing: border-box;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
    }

    .aviso-dispositivo::backdrop {
        background: rgba(0, 0, 0, 0.5);
    }

    .aviso-dispositivo h2 {
        margin: 0 0 12px;
        color: #691C32;
        font-size: 20px;
    }

    .aviso-dispositivo p {
        margin: 0 0 14px;
        line-height: 1.45;
    }

    .aviso-dispositivo button {
        width: 100%;
        margin-top: 8px;
    }

    .app .boton.boton-login {
        display: block;
        width: 270px;
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
        background-color: #691C32 !important;
        color: white;
    }

    .app .boton.boton-login:hover {
        background-color: #9F2241 !important;
    }

    .app #btnReenviarCorreo {
        margin-top: 14px;
        font-size: 14px;
    }

    .app #btnReenviarCorreo[hidden] {
        display: none !important;
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALERTA IXTA - Inicio de sesión</title>

    <link rel="stylesheet" href="{{ asset('css/alerta.css') }}?v=4">
    <link rel="stylesheet" href="{{ asset('css/ver-contrasena.css') }}?v=1">
</head>

<body>

    <dialog id="avisoDispositivo" class="aviso-dispositivo" aria-labelledby="tituloAvisoDispositivo">
        <h2 id="tituloAvisoDispositivo">Confirma este dispositivo</h2>

        <p>Detectamos un intento de entrar a tu cuenta desde un dispositivo nuevo.</p>

        <p>Te enviamos un correo. Ábrelo y presiona «Sí, soy yo» para autorizar el acceso.</p>

        <button
            type="button"
            class="boton"
            onclick="document.getElementById('avisoDispositivo').close()">
            Entendido
        </button>
    </dialog>

    <div class="contenedor contenedor-app-movil">

        <div class="app app-movil">

            <header class="app-cabecera">

                <img
                    src="{{ asset('images/logoIxtapaluca2025.png') }}"
                    alt="Gobierno de Ixtapaluca"
                    class="app-cabecera-logo">

                <div class="app-cabecera-texto">

                    <h1 class="app-cabecera-titulo">
                        ALERTA IXTA
                    </h1>

                    <p class="app-cabecera-subtitulo">
                        Sistema Municipal de Alerta
                    </p>

                </div>

                <div aria-hidden="true"></div>

            </header>

            <main class="app-contenido">

                <h2>Iniciar sesión</h2>

                @if (session('success'))
                <p role="status" style="color: #235B4E;">
                    {{ session('success') }}
                </p>
                @endif

                @if (session('error'))
                <p role="alert" style="color: #9F2241;">
                    {{ session('error') }}
                </p>
                @endif

                <div class="campo">
                    <label>CURP</label>

                    <input
                        type="text"
                        id="curp"
                        placeholder="Ingresa tu CURP"
                        maxlength="18"
                        autocomplete="username">
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>

                    <input
                        type="password"
                        id="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        data-ver-contrasena>
                </div>

                <button
                    type="button"
                    class="boton boton-login"
                    id="btnLogin"
                    onclick="iniciarSesion()">
                    Iniciar sesión
                </button>

                <div
                    id="mensajeLogin"
                    style="
                    margin-top: 15px;
                    text-align: center;
                    font-size: 14px;
                    font-weight: bold;
                ">
                </div>

                <button
                    type="button"
                    class="boton boton-login"
                    id="btnReenviarCorreo"
                    onclick="reenviarCorreoVerificacion()"
                    hidden>
                    Reenviar correo de verificación
                </button>

                <div class="aviso">

                    ¿No tienes una cuenta?

                    <a href="{{ route('registro') }}">
                        Regístrate
                    </a>

                </div>

                <div class="aviso">
                    Gobierno de Ixtapaluca 2025–2027
                </div>
            </main>

        </div>

    </div>

    <script src="{{ asset('js/ver-contrasena.js') }}?v=1"></script>

    <script>
        function obtenerIdDispositivo() {
            const clave = 'alerta_ixta_id_dispositivo';
            let id = localStorage.getItem(clave);

            if (!id || !/^[a-f0-9]{64}$/.test(id)) {
                const bytes = new Uint8Array(32);
                crypto.getRandomValues(bytes);

                id = Array.from(
                    bytes,
                    byte => byte.toString(16).padStart(2, '0')
                ).join('');

                localStorage.setItem(clave, id);
            }

            return id;
        }

        async function iniciarSesion() {

            const curpInput =
                document.getElementById('curp');

            const passwordInput =
                document.getElementById('password');

            const mensaje =
                document.getElementById('mensajeLogin');

            const boton =
                document.getElementById('btnLogin');


            const curp =
                curpInput.value
                .trim()
                .toUpperCase();

            const password =
                passwordInput.value;


            mensaje.textContent = '';
            document.getElementById('btnReenviarCorreo').hidden = true;


            if (curp === '' || password === '') {

                mensaje.style.color = '#9F2241';

                mensaje.textContent =
                    'Ingresa tu CURP y contraseña.';

                return;
            }


            boton.disabled = true;
            boton.textContent = 'Iniciando sesión...';


            try {

                const respuesta = await fetch(
                    '/api/login', {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',

                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({
                            curp: curp,
                            password: password,
                            id_dispositivo: obtenerIdDispositivo()
                        })
                    }
                );


                const datos =
                    await respuesta.json();

                if (respuesta.status === 202 &&
                    datos.requiere_confirmacion_dispositivo === true) {
                    mensaje.style.color = '#235B4E';
                    mensaje.textContent =
                        'Te enviamos un correo para autorizar este dispositivo.';

                    document.getElementById('avisoDispositivo').showModal();
                    return;
                }


                if (!respuesta.ok) {

                    mensaje.style.color =
                        '#9F2241';

                    mensaje.textContent =
                        datos.message ??
                        'CURP o contraseña incorrectos.';
                    document.getElementById('btnReenviarCorreo').hidden =
                        datos.codigo !== 'CORREO_SIN_VERIFICAR';

                    return;
                }


                // Guardar token de autenticación.
                sessionStorage.removeItem('alerta_ixta_token');
                localStorage.setItem(
                    'alerta_ixta_token',
                    datos.token
                );


                mensaje.style.color =
                    '#235B4E';

                mensaje.textContent =
                    'Inicio de sesión correcto.';


                // Recuperar la alerta que abrió la persona antes de iniciar sesión.
                const siguiente = sessionStorage.getItem(
                    'alerta_ixta_destino_sos'
                );

                sessionStorage.removeItem('alerta_ixta_destino_sos');

                window.location.href =
                    siguiente && /^\/inicio\?notificacion=[1-9]\d*$/.test(siguiente) ?
                    siguiente :
                    "{{ route('inicio') }}";


            } catch (error) {

                mensaje.style.color =
                    '#9F2241';

                mensaje.textContent =
                    'No fue posible conectar con el servidor.';

            } finally {

                boton.disabled = false;
                boton.textContent =
                    'Iniciar sesión';

            }

        }

        async function reenviarCorreoVerificacion() {
            const boton = document.getElementById('btnReenviarCorreo');
            const mensaje = document.getElementById('mensajeLogin');

            boton.disabled = true;
            mensaje.style.color = '#235B4E';
            mensaje.textContent = 'Enviando correo...';

            try {
                const respuesta = await fetch('/api/correo-verificacion/reenviar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        curp: document.getElementById('curp').value.trim().toUpperCase(),
                        password: document.getElementById('password').value
                    })
                });

                const datos = await respuesta.json();

                mensaje.style.color = respuesta.ok ? '#235B4E' : '#9F2241';
                mensaje.textContent = datos.message ??
                    'No se pudo solicitar otro correo. Intenta nuevamente.';
            } catch (error) {
                mensaje.style.color = '#9F2241';
                mensaje.textContent =
                    'No fue posible conectar con el servidor.';
            } finally {
                boton.disabled = false;
            }
        }

        document.addEventListener('DOMContentLoaded', async function() {
            // Si el servidor mostró un resultado del correo, dejarlo visible.
            if (document.querySelector(
                    '.app-contenido > p[role="status"], .app-contenido > p[role="alert"]'
                )) {
                return;
            }

            const tokenGuardado = localStorage.getItem('alerta_ixta_token');

            if (!tokenGuardado) return;

            try {
                const respuesta = await fetch('/api/usuario', {
                    headers: {
                        'Authorization': 'Bearer ' + tokenGuardado,
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                });

                if (respuesta.status === 401) {
                    localStorage.removeItem('alerta_ixta_token');
                    return;
                }

                if (respuesta.ok) {
                    window.location.replace('/inicio?seccion=sos');
                }
            } catch (error) {
                console.warn('No se pudo comprobar la sesión.');
            }
        });

        // Permitir iniciar sesión presionando Enter.
        document.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Enter') {
                    iniciarSesion();
                }

            }
        );
    </script>

</body>

</html>