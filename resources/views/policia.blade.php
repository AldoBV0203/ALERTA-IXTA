<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>ALERTA IXTA - Policía</title>

    <script>
        try {
            if (
                localStorage.getItem('alerta_ixta_token_policia') ||
                sessionStorage.getItem('alerta_ixta_token_policia')
            ) {
                const estilo = document.createElement('style');
                estilo.id = 'ocultarLoginPoliciaMientrasRestaura';
                estilo.textContent = '#loginPolicia { display: none !important; }';
                document.head.appendChild(estilo);
            }
        } catch (error) {
            // Si el almacenamiento no está disponible, se mostrará el acceso normal.
        }
    </script>

    <link
        rel="stylesheet"
        href="{{ asset('css/alerta.css') }}?v=mapa-policia-1">
        <link rel="stylesheet" href="{{ asset('css/ver-contrasena.css') }}?v=1">

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        #mapaPolicia {
            display: none;
            width: 100%;
            height: 350px;
            border-radius: 12px;
            margin: 15px 0;
        }

        .app-movil.vista-mapa>#mapaPolicia {
            display: block;
            height: auto;
            margin: 0;
            border-radius: 0;
        }

        .app-movil:not(.vista-mapa) #asaMapaPolicia {
            display: none;
        }

        .oculto {
            display: none;
        }

        .alerta-policia {
            background: #f4f4f4;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
            cursor: pointer;
        }

        .alerta-policia:hover {
            background: #e9e9e9;
        }

        .alerta-seleccionada {
            border-left: 5px solid #9F2241;
        }

        .estado-policia {
            background: #eef5f3;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
        }

        .mensaje {
            text-align: center;
            margin: 12px 0;
            font-weight: bold;
        }

        .btn-aceptar {
            background: #9F2241;
            color: white;
            width: 100%;
            margin-top: 10px;
        }

        .marcador-ciudadano {
            width: 26px;
            height: 26px;
            background: #d32f2f;
            border: 4px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 rgba(211, 47, 47, 0.7);
            animation: pulsoEmergencia 1.5s infinite;
        }

        .marcador-policia {
            width: 36px;
            height: 36px;
            background: #1565c0;
            border: 3px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }

        @keyframes pulsoEmergencia {
            0% {
                box-shadow: 0 0 0 0 rgba(211, 47, 47, 0.7);
            }

            70% {
                box-shadow: 0 0 0 18px rgba(211, 47, 47, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(211, 47, 47, 0);
            }
        }

        .btn-rechazar {
            width: 100%;
            margin-top: 8px;
            background: #9F2241;
            color: white;
            font-weight: bold;
        }

        .btn-finalizar {
            width: 100%;
            margin-top: 15px;
            background: #235B4E;
            color: white;
            font-weight: bold;
        }

        .contador-alertas {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            margin-left: 4px;
            background: #9F2241;
            color: white;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .contador-alertas.oculto {
            display: none;
        }

        /* Aviso visible cuando existe una oferta policial pendiente. */
        .aviso-oferta-policia {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #F8E8EC;
            border-top: 2px solid #9F2241;
            padding: 12px;
            flex-shrink: 0;
        }

        .aviso-oferta-policia.oculto {
            display: none;
        }

        .aviso-oferta-texto {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
            color: #691C32;
        }

        .aviso-oferta-texto strong {
            font-size: 13px;
        }

        .aviso-oferta-policia button {
            background: #691C32;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .indicador-disponibilidad {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .indicador-disponibilidad.disponible {
            background: #E8F5EE;
            color: #235B4E;
        }

        .indicador-disponibilidad.en-servicio {
            background: #FFF2DD;
            color: #956014;
        }

        #loginPolicia .boton {
            display: block;
            width: 270px;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            background: var(--vino-oscuro);
        }

        #loginPolicia #btnReenviarCorreoPolicia {
            margin-top: 14px;
            font-size: 14px;
        }

        #loginPolicia #btnReenviarCorreoPolicia[hidden] {
            display: none !important;
        }

        #loginPolicia .boton:hover {
            background: var(--vino-principal);
        }

        #btnSubirEvidenciaPolicial,
        #btnFinalizar {
            background: #691C32;
            color: #FFFFFF;
        }

        #btnSubirEvidenciaPolicial:hover:not(:disabled),
        #btnFinalizar:hover:not(:disabled) {
            background: #9F2241;
        }

        #loginPolicia .registro-pie-policia {
            margin: 24px 0 0;
            text-align: center;
            font-size: 13px;
            color: #62676C;
        }

        #loginPolicia .registro-pie-policia a {
            color: #691C32;
            font-weight: 600;
            text-decoration: none;
        }

        #loginPolicia .registro-pie-policia a:hover {
            text-decoration: underline;
        }

        .ventana-notificaciones-policia {
            width: min(240px, 62vw);
            max-height: calc(100vh - 36px);
            padding: 0;
            border: 1px solid #eadce0;
            border-radius: 20px;
            background: #fffdfa;
            color: #261c20;
            box-shadow: 0 18px 50px rgba(35, 15, 24, .25);
        }

        .ventana-notificaciones-policia::backdrop {
            background: rgba(25, 12, 19, .62);
        }

        .contenido-ventana-notificaciones {
            padding: 18px 16px 14px;
            text-align: center;
        }

        .contenido-ventana-notificaciones h3 {
            margin: 0 0 8px;
            color: #691c32;
            font-size: 17px;
            line-height: 1.2;
        }

        .contenido-ventana-notificaciones p {
            margin: 0;
            font-size: 14px;
            line-height: 1.35;
        }

        #mensajeNotificacionesPolicia:not(:empty) {
            margin-top: 12px;
            color: #235b4e;
            font-size: 14px;
        }

        .acciones-ventana-notificaciones {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-top: 1px solid #eadce0;
        }

        .acciones-ventana-notificaciones button {
            min-height: 44px;
            padding: 10px;
            border: 0;
            background: transparent;
            color: #691c32;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .acciones-ventana-notificaciones button+button {
            border-left: 1px solid #eadce0;
            background: #691c32;
            color: white;
        }
    </style>

</head>

<body>

    <div class="contenedor contenedor-app-movil">

        <div class="app app-movil" id="appPolicia">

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

            <div id="mapaPolicia" class="mapa-pantalla"></div>

            <main class="app-contenido" id="pantallaContenidoPolicia">

                <button
                    type="button"
                    class="ficha-mapa-asa"
                    id="asaMapaPolicia"
                    aria-label="Desliza para mostrar u ocultar las opciones">
                </button>

                <div id="loginPolicia">

                    <h2>
                        Acceso policial
                    </h2>

                    @if (session('success'))
                    <p role="status" style="color: #235B4E;">
                        {{ session('success') }}
                    </p>
                    @endif

                    <div class="campo">
                        <label for="cuipPolicia">
                            CUIP
                        </label>

                        <input
                            type="text"
                            id="cuipPolicia"
                            placeholder="Ingresa tu CUIP"
                            maxlength="50"
                            autocomplete="username"
                            autocapitalize="off"
                            spellcheck="false"
                            required>
                    </div>

                    <div class="campo">

                        <label>
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="passwordPolicia"
                            placeholder="Contraseña"
                            data-ver-contrasena>

                    </div>

                    <button
                        type="button"
                        class="boton"
                        onclick="iniciarSesionPolicia()">

                        Iniciar sesión

                    </button>

                    <div
                        id="mensajeLoginPolicia"
                        class="mensaje">
                    </div>

                    <button
                        id="btnReenviarCorreoPolicia"
                        type="button"
                        class="boton"
                        onclick="reenviarCorreoPolicia()"
                        hidden>
                        Reenviar correo de verificación
                    </button>

                    <p class="registro-pie-policia">
                        ¿No tienes cuenta?
                        <a href="{{ route('registro.policia') }}">Registrarme</a>
                    </p>

                </div>


                <div
                    id="panelPolicia"
                    class="oculto">

                    <div id="vistaTrabajoPolicia">

                        <section id="vistaInicioPolicia">

                            <h2 id="saludoPolicia">
                                Policía
                            </h2>

                            <div
                                id="indicadorDisponibilidadPolicia"
                                class="indicador-disponibilidad disponible">
                                Disponible
                            </div>

                            <div
                                id="servicioActual"
                                class="estado-policia oculto">

                                <h3>
                                    Mi servicio actual
                                </h3>

                                <p>
                                    <strong>Folio:</strong>
                                    <span id="folioServicio">-</span>
                                </p>

                                <p>
                                    <strong>Tipo:</strong>
                                    <span id="tipoServicio">-</span>
                                </p>

                                <p>
                                    <strong>Estado:</strong>
                                    <span id="estadoServicio">-</span>
                                </p>

                                <p>
                                    <strong>Mi ubicación:</strong>
                                    <span id="ubicacionPoliciaTexto">
                                        Esperando ubicación...
                                    </span>
                                </p>

                                <p>
                                    <strong>Dirección:</strong>
                                    <span id="direccionServicio">
                                        Obteniendo...
                                    </span>
                                </p>

                                <p>
                                    <strong>Distancia:</strong>
                                    <span id="distanciaServicio">
                                        -
                                    </span>
                                </p>

                                <p>
                                    <strong>Tiempo estimado:</strong>
                                    <span id="tiempoServicio">
                                        -
                                    </span>
                                </p>

                                <form id="formEvidenciaPolicial" onsubmit="subirEvidenciaPolicial(event)" hidden>
                                    @include('componentes.selector-foto', [
                                    'idCampoFoto' => 'fotoEvidenciaPolicial',
                                    'nombreCampoFoto' => 'evidencia_foto',
                                    'etiquetaFoto' => 'Foto de evidencia',
                                    ])

                                    <button type="submit" id="btnSubirEvidenciaPolicial" class="boton btn-finalizar">
                                        Subir evidencia
                                    </button>

                                    <p id="mensajeCargaEvidencia" class="info" role="status"></p>
                                </form>

                                <p id="evidenciaGuardadaPolicial" class="info" role="status" hidden>
                                    Evidencia guardada.
                                </p>

                                <button
                                    type="button"
                                    id="btnFinalizar"
                                    class="boton btn-finalizar"
                                    onclick="abrirLectorQrPolicia()"
                                    style="display: none;">
                                    Escanear QR y finalizar atención
                                </button>

                                <div
                                    id="panelLectorQrPolicia"
                                    hidden
                                    style="background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 15px; margin-top: 12px;">

                                    <h3>Escanear QR de atención</h3>

                                    <p class="info">
                                        Coloca el QR del ciudadano frente a la cámara.
                                    </p>

                                    <div style="position: relative; overflow: hidden; border-radius: 8px;">
                                        <video
                                            id="videoQrPolicia"
                                            autoplay
                                            muted
                                            playsinline
                                            aria-label="Cámara para escanear el QR de atención"
                                            style="display: block; width: 100%; background: #000;">
                                        </video>
                                    </div>

                                    <p
                                        id="mensajeLectorQrPolicia"
                                        class="info"
                                        role="status">
                                    </p>

                                    <button
                                        type="button"
                                        id="btnCerrarLectorQrPolicia"
                                        class="boton boton-secundario"
                                        onclick="cerrarLectorQrPolicia()">
                                        Cerrar escáner
                                    </button>
                                </div>

                            </div>

                        </section>

                        <section
                            id="vistaAlertasPolicia"
                            class="oculto">

                            <p class="info">
                                Alertas de seguridad pendientes
                            </p>


                            <div id="listaAlertas">

                                Cargando alertas...

                            </div>

                        </section>


                        <button
                            type="button"
                            class="boton boton-secundario"
                            onclick="volverAUbicacionPolicia()">

                            Volver a mi ubicación

                        </button>

                        <button
                            type="button"
                            class="boton boton-secundario"
                            onclick="corregirUbicacionPolicia()">
                            Corregir mi ubicación
                        </button>


                        <div
                            id="detalleAlerta"
                            class="estado-policia oculto">

                            <p>
                                <strong>Folio:</strong>
                                <span id="folioPolicia">-</span>
                            </p>

                            <p>
                                <strong>Tipo:</strong>
                                <span id="tipoPolicia">-</span>
                            </p>

                            <p>
                                <strong>Estado:</strong>
                                <span id="estadoPolicia">-</span>
                            </p>

                            <button
                                type="button"
                                id="btnAceptar"
                                class="boton btn-aceptar"
                                onclick="aceptarAlerta()">

                                Aceptar alerta

                            </button>

                            <button
                                type="button"
                                id="btnRechazar"
                                class="boton btn-rechazar"
                                onclick="rechazarAlerta()">

                                Rechazar alerta

                            </button>

                        </div>


                        <div
                            id="mensajePolicia"
                            class="mensaje">
                        </div>

                    </div>

                    <div
                        id="panelCuentaPolicia"
                        class="estado-policia oculto">

                        <h3>Mi cuenta</h3>

                        <p>
                            <strong>Nombre:</strong>
                            <span id="nombreCuentaPolicia">Policía</span>
                        </p>

                        <p>
                            <strong>Rol:</strong>
                            Policía
                        </p>

                        <button
                            type="button"
                            class="boton"
                            style="background: #691C32; margin-top: 20px;"
                            onclick="cerrarSesionPolicia()">
                            Cerrar sesión
                        </button>

                    </div>
                    <dialog
                        id="ventanaNotificacionesPolicia"
                        class="ventana-notificaciones-policia"
                        aria-labelledby="tituloNotificacionesPolicia"
                        aria-describedby="descripcionNotificacionesPolicia">

                        <div class="contenido-ventana-notificaciones">
                            <h3 id="tituloNotificacionesPolicia">
                                Recibe alertas
                            </h3>

                            <p id="descripcionNotificacionesPolicia">
                                Activa las notificaciones para enterarte de nuevas alertas
                            </p>

                            <p id="mensajeNotificacionesPolicia" role="status"></p>
                        </div>

                        <div class="acciones-ventana-notificaciones">
                            <button type="button" onclick="cerrarVentanaNotificacionesPolicia()">
                                Ahora no
                            </button>
                            <button type="button" onclick="activarNotificacionesPolicia()">
                                Activar
                            </button>
                        </div>
                    </dialog>

                </div>

            </main>

            <!-- Aviso de oferta policial pendiente -->
            <div
                id="avisoOfertaPolicia"
                class="aviso-oferta-policia oculto"
                role="alert">

                <div class="aviso-oferta-texto">
                    <strong>Nueva alerta de Seguridad</strong>
                    <span>Tienes una solicitud de ayuda pendiente.</span>
                </div>

                <button
                    type="button"
                    onclick="abrirOfertaPolicia()">
                    Ver alerta
                </button>

            </div>

            <nav
                id="navPolicia"
                class="app-nav-inferior"
                aria-label="Navegación policial"
                style="display: none;">

                <button
                    type="button"
                    class="activo"
                    onclick="navegarPolicia('inicio', this)">
                    Inicio
                </button>

                <button
                    type="button"
                    id="pestanaAlertasPolicia"
                    onclick="navegarPolicia('alertas', this)">
                    Alertas
                    <span id="contadorAlertasPolicia" class="contador-alertas oculto">0</span>
                </button>

                <button
                    type="button"
                    onclick="navegarPolicia('cuenta', this)">
                    Cuenta
                </button>

            </nav>

        </div>

    </div>


    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>

    <script src="{{ asset('js/ficha-mapa.js') }}"></script>
    <script src="{{ asset('js/ver-contrasena.js') }}?v=1"></script>


    <script>
        const API = '/api';

        let tokenPolicia =
            localStorage.getItem('alerta_ixta_token_policia') ??
            sessionStorage.getItem('alerta_ixta_token_policia');

        function convertirClavePushPolicia(clave) {
            const base64 = clave.replace(/-/g, '+').replace(/_/g, '/');
            const relleno = '='.repeat((4 - base64.length % 4) % 4);
            const binario = atob(base64 + relleno);

            return Uint8Array.from(binario, caracter => caracter.charCodeAt(0));
        }

        async function activarNotificacionesPolicia() {
            const mensaje = document.getElementById('mensajeNotificacionesPolicia');

            if (
                !tokenPolicia ||
                !window.isSecureContext ||
                !('serviceWorker' in navigator) ||
                !('PushManager' in window) ||
                !('Notification' in window)
            ) {
                mensaje.textContent = 'Este navegador no permite activar las notificaciones.';
                return;
            }

            const ventana = document.getElementById('ventanaNotificacionesPolicia');
            if (ventana?.open) ventana.close();

            try {
                const permiso = Notification.permission === 'granted' ?
                    'granted' :
                    await Notification.requestPermission();

                if (permiso !== 'granted') {
                    mensaje.textContent = 'Permiso de notificaciones no concedido.';
                    if (ventana && !ventana.open) ventana.showModal();
                    return;
                }

                const respuestaClave = await fetch(
                    API + '/suscripciones-push/clave-publica', {
                        headers: {
                            'Authorization': 'Bearer ' + tokenPolicia,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!respuestaClave.ok) {
                    throw new Error('No se pudo obtener la clave pública.');
                }

                const {
                    publicKey
                } = await respuestaClave.json();

                const registro = await navigator.serviceWorker.register(
                    '/sw-policia.js', {
                        scope: '/policia'
                    }
                );

                await navigator.serviceWorker.ready;

                let suscripcion = await registro.pushManager.getSubscription();

                if (!suscripcion) {
                    suscripcion = await registro.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: convertirClavePushPolicia(publicKey)
                    });
                }

                const respuestaRegistro = await fetch(
                    API + '/suscripciones-push-policia', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + tokenPolicia,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(suscripcion.toJSON())
                    }
                );

                if (!respuestaRegistro.ok) {
                    throw new Error('No se pudo guardar la suscripción.');
                }

                localStorage.setItem(
                    'alerta_ixta_push_policia_activado_' + idPoliciaNotificaciones,
                    '1'
                );
                mensaje.textContent = '';
                return true;
            } catch (error) {
                console.error('Error al activar notificaciones policiales:', error);
                mensaje.textContent = 'No se pudieron activar las notificaciones.';
                if (ventana && !ventana.open) ventana.showModal();
            }
        }

        function cerrarVentanaNotificacionesPolicia() {
            sessionStorage.setItem('alerta_ixta_omitir_push_policia', tokenPolicia);
            document.getElementById('ventanaNotificacionesPolicia').close();
        }

        async function mostrarVentanaNotificacionesPolicia() {
            const ventana = document.getElementById('ventanaNotificacionesPolicia');

            if (!ventana || ventana.open || !tokenPolicia || !idPoliciaNotificaciones) {
                return;
            }

            const omitida =
                sessionStorage.getItem('alerta_ixta_omitir_push_policia') ===
                tokenPolicia;

            if (omitida) return;

            const activadasEnEsteNavegador =
                localStorage.getItem(
                    'alerta_ixta_push_policia_activado_' + idPoliciaNotificaciones
                ) === '1' &&
                'Notification' in window &&
                Notification.permission === 'granted';

            if (activadasEnEsteNavegador && 'serviceWorker' in navigator) {
                try {
                    const registro =
                        await navigator.serviceWorker.getRegistration('/policia');

                    const suscripcion =
                        await registro?.pushManager.getSubscription();

                    const respuesta = await fetch(
                        API + '/suscripciones-push-policia/estado', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + tokenPolicia,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                endpoint: suscripcion?.endpoint ?? null
                            })
                        }
                    );

                    if (respuesta.ok) {
                        const estado = await respuesta.json();

                        if (estado.registrada) return;
                        if (await activarNotificacionesPolicia()) return;
                    }
                } catch (error) {
                    console.error('No se pudo comprobar la suscripción policial:', error);
                }
            }

            ventana.showModal();
        }

        let idPoliciaNotificaciones = null;
        let mapaPolicia = null;
        const ajustarFichaPolicia = configurarFichaMapa(
            document.getElementById('appPolicia'),
            document.getElementById('asaMapaPolicia'),
            () => mapaPolicia
        );

        let marcadorAlerta = null;

        let marcadorPolicia = null;

        let idAlertaSeleccionada = null;

        let idServicioActual = null;

        let latitudPolicia = null;

        let longitudPolicia = null;

        let precisionPolicia = null;

        let intervaloUbicacion = null;

        let ubicacionManual = false;

        let operacionPoliciaEnCurso = false;

        let modoMapaPolicia = 'POLICIA';

        let mostrarRutaCompletaUnaVez = false;

        let seguirPoliciaEnMapa = true;

        let rutaPolicia = null;

        let latitudDestino = null;

        let longitudDestino = null;

        const iconoCiudadano = L.divIcon({
            className: '',
            html: '<div class="marcador-ciudadano"></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });

        const iconoPolicia = L.divIcon({
            className: '',
            html: '<div class="marcador-policia">🚓</div>',
            iconSize: [42, 42],
            iconAnchor: [21, 21]
        });

        // Abrir las alertas pendientes desde el aviso.
        function abrirOfertaPolicia() {

            const botonAlertas = document.getElementById(
                'pestanaAlertasPolicia'
            );

            if (botonAlertas) {
                navegarPolicia('alertas', botonAlertas);
            }
        }

        // Navegar entre las secciones del panel policial.
        // Cambiar entre Inicio, Alertas y Cuenta.
        function navegarPolicia(seccion, boton) {

            const contenido = document.getElementById(
                'pantallaContenidoPolicia'
            );

            const vistaTrabajo = document.getElementById(
                'vistaTrabajoPolicia'
            );

            const vistaInicio = document.getElementById(
                'vistaInicioPolicia'
            );

            const vistaAlertas = document.getElementById(
                'vistaAlertasPolicia'
            );

            const vistaCuenta = document.getElementById(
                'panelCuentaPolicia'
            );

            document.getElementById('appPolicia').classList.toggle(
                'vista-mapa',
                seccion !== 'cuenta'
            );

            // Mostrar únicamente la sección seleccionada.
            if (seccion === 'cuenta') {

                vistaTrabajo.classList.add('oculto');
                vistaCuenta.classList.remove('oculto');

            } else {

                vistaCuenta.classList.add('oculto');
                vistaTrabajo.classList.remove('oculto');

                if (seccion === 'inicio') {
                    vistaInicio.classList.remove('oculto');
                    vistaAlertas.classList.add('oculto');
                }

                if (seccion === 'alertas') {
                    vistaInicio.classList.add('oculto');
                    vistaAlertas.classList.remove('oculto');
                }

                // Ajustar el mapa después de cambiar de sección.
                if (mapaPolicia) {
                    requestAnimationFrame(function() {
                        mapaPolicia.invalidateSize();
                    });
                }
            }

            // Regresar al principio del contenido.
            contenido.scrollTo({
                top: 0,
                behavior: 'auto'
            });

            // Actualizar la pestaña seleccionada.
            document.querySelectorAll('#navPolicia button')
                .forEach(function(elemento) {
                    elemento.classList.remove('activo');
                });

            boton.classList.add('activo');
        }

        // Cerrar la sesión del policía.
        async function cerrarSesionPolicia() {

            // No cerrar sesión mientras se atiende una emergencia.
            if (idServicioActual !== null) {
                alert('No puedes cerrar sesión mientras atiendes una alerta.');
                return;
            }

            const confirmar = confirm(
                '¿Deseas cerrar tu sesión?'
            );

            if (!confirmar) {
                return;
            }

            try {

                const respuesta = await fetch(
                    API + '/logout', {
                        method: 'POST',

                        headers: {
                            'Authorization': 'Bearer ' + tokenPolicia,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!respuesta.ok) {
                    alert('No fue posible cerrar la sesión. Intenta nuevamente.');
                    return;
                }

                if ('serviceWorker' in navigator) {
                    try {
                        const registro =
                            await navigator.serviceWorker.getRegistration('/policia');
                        const suscripcion =
                            await registro?.pushManager.getSubscription();

                        if (suscripcion) {
                            await suscripcion.unsubscribe();
                        }
                    } catch (error) {
                        console.error('No se pudo retirar el Push del navegador:', error);
                    }
                }

                // Detener el envío automático de ubicación.
                if (intervaloUbicacion !== null) {
                    clearInterval(intervaloUbicacion);
                    intervaloUbicacion = null;
                }

                // Eliminar el token guardado en el navegador.
                sessionStorage.removeItem(
                    'alerta_ixta_token_policia'
                );
                localStorage.removeItem('alerta_ixta_token_policia');

                tokenPolicia = null;

                // Regresar a la pantalla de acceso policial.
                window.location.reload();

            } catch (error) {

                console.error('Error al cerrar sesión:', error);

                alert('No fue posible conectar con el servidor.');

            }
        }

        function obtenerIdDispositivoPolicia() {
            const clave = 'alerta_ixta_id_dispositivo_policia';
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

        async function abrirPanelPolicia(personal) {
            idPoliciaNotificaciones = personal.id_operador;
            document.getElementById('loginPolicia').classList.add('oculto');
            document.getElementById('panelPolicia').classList.remove('oculto');
            document.getElementById('navPolicia').style.display = 'flex';

            const nombre = personal.nombre ?? 'Policía';
            document.getElementById('nombreCuentaPolicia').textContent = nombre;
            document.getElementById('saludoPolicia').textContent = 'Hola, ' + nombre;

            document.getElementById('appPolicia').classList.add('vista-mapa');
            ajustarFichaPolicia(55);
            iniciarMapaPolicia();

            await cargarServicioActual();
            await cargarAlertas();
            obtenerUbicacionPolicia();
            mostrarVentanaNotificacionesPolicia();
        }

        async function restaurarSesionPolicia() {
            if (!tokenPolicia) return;

            const mensaje = document.getElementById('mensajeLoginPolicia');

            try {
                const respuesta = await fetch(API + '/policia/sesion', {
                    headers: {
                        'Authorization': 'Bearer ' + tokenPolicia,
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                });

                if (respuesta.status === 401 || respuesta.status === 403) {
                    localStorage.removeItem('alerta_ixta_token_policia');
                    sessionStorage.removeItem('alerta_ixta_token_policia');
                    tokenPolicia = null;
                    mensaje.textContent = 'Tu sesión terminó. Inicia sesión de nuevo.';
                    return;
                }

                if (!respuesta.ok) {
                    throw new Error('No se pudo comprobar la sesión.');
                }

                const datos = await respuesta.json();

                localStorage.setItem('alerta_ixta_token_policia', tokenPolicia);
                sessionStorage.removeItem('alerta_ixta_token_policia');

                await abrirPanelPolicia(datos.personal);
                mensaje.textContent = '';
            } catch (error) {
                mensaje.textContent =
                    'No pudimos comprobar tu sesión. Revisa la conexión e intenta de nuevo.';
            } finally {
                document.getElementById('ocultarLoginPoliciaMientrasRestaura')?.remove();
            }
        }

        document.addEventListener('DOMContentLoaded', restaurarSesionPolicia);

        async function iniciarSesionPolicia() {

            const identificador = document
                .getElementById('cuipPolicia')
                .value
                .trim();

            const password =
                document
                .getElementById(
                    'passwordPolicia'
                )
                .value;

            const mensaje = document.getElementById('mensajeLoginPolicia');
            document.getElementById('btnReenviarCorreoPolicia').hidden = true;

            if (identificador === '' || password === '') {
                mensaje.textContent = 'Ingresa tu CUIP y contraseña.';
                return;
            }


            try {

                const respuesta = await fetch(
                    API + '/personal/login', {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',

                            'Accept': 'application/json'
                        },

                        body: JSON.stringify(
                            identificador.toLowerCase().startsWith('policia.') ? {
                                usuario: identificador.toLowerCase(),
                                password: password,
                                id_dispositivo: obtenerIdDispositivoPolicia()
                            } : {
                                cuip: identificador.toUpperCase(),
                                password: password,
                                id_dispositivo: obtenerIdDispositivoPolicia()
                            }
                        )
                    }
                );


                const datos =
                    await respuesta.json();

                if (respuesta.status === 202 &&
                    datos.requiere_confirmacion_dispositivo === true) {
                    mensaje.textContent =
                        'Te enviamos un correo para autorizar este dispositivo.';
                    return;
                }

                if (!respuesta.ok) {

                    mensaje.textContent =
                        datos.message ??
                        'No fue posible iniciar sesión.';

                    document.getElementById('btnReenviarCorreoPolicia').hidden =
                        datos.codigo !== 'CORREO_SIN_VERIFICAR';
                    return;
                }


                const personal =
                    datos.personal ??
                    datos.usuario ??
                    datos;


                if (
                    personal.rol &&
                    personal.rol !== 'POLICIA'
                ) {

                    mensaje.textContent =
                        'Esta interfaz es exclusiva para policías.';

                    return;
                }


                tokenPolicia =
                    datos.token;

                localStorage.setItem(
                    'alerta_ixta_token_policia',
                    tokenPolicia
                );
                sessionStorage.removeItem('alerta_ixta_token_policia');
                await abrirPanelPolicia(personal);


            } catch (error) {

                mensaje.textContent =
                    'No fue posible conectar con el servidor.';

            }

        }

        async function reenviarCorreoPolicia() {
            const boton = document.getElementById('btnReenviarCorreoPolicia');
            const mensaje = document.getElementById('mensajeLoginPolicia');

            boton.disabled = true;
            mensaje.textContent = 'Enviando correo...';

            try {
                const respuesta = await fetch(
                    API + '/personal/correo-verificacion/reenviar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            cuip: document.getElementById('cuipPolicia')
                                .value.trim().toUpperCase(),
                            password: document.getElementById('passwordPolicia').value
                        })
                    }
                );

                const datos = await respuesta.json();

                mensaje.textContent = datos.message ??
                    'No se pudo solicitar otro correo. Intenta nuevamente.';
            } catch (error) {
                mensaje.textContent =
                    'No fue posible conectar con el servidor.';
            } finally {
                boton.disabled = false;
            }
        }


        function iniciarMapaPolicia() {

            if (mapaPolicia) {
                return;
            }


            mapaPolicia =
                L.map(
                    'mapaPolicia'
                )
                .setView(
                    [19.3132, -98.8843],
                    14
                );


            L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }
                )
                .addTo(
                    mapaPolicia
                );

            /*
             * Si el policía mueve manualmente
             * el mapa durante un servicio,
             * dejamos de seguirlo automáticamente.
             */
            mapaPolicia.on(
                'dragstart',
                function() {

                    if (
                        modoMapaPolicia ===
                        'SERVICIO'
                    ) {

                        seguirPoliciaEnMapa =
                            false;

                    }

                }
            );


            /*
             * También detectamos otras interacciones
             * manuales sobre el mapa.
             */
            mapaPolicia
                .getContainer()
                .addEventListener(
                    'pointerdown',
                    function() {

                        if (
                            modoMapaPolicia ===
                            'SERVICIO'
                        ) {

                            seguirPoliciaEnMapa =
                                false;

                        }

                    }
                );

            mapaPolicia.on(
                'dragstart',
                function() {

                    if (
                        modoMapaPolicia ===
                        'SERVICIO'
                    ) {

                        seguirPoliciaEnMapa =
                            false;

                    }

                }
            );

        }

        // Actualizar el indicador según el servicio policial.
        function actualizarDisponibilidadVisual() {

            const indicador = document.getElementById(
                'indicadorDisponibilidadPolicia'
            );

            if (!indicador) {
                return;
            }

            indicador.classList.remove(
                'disponible',
                'en-servicio'
            );

            if (idServicioActual !== null) {

                indicador.textContent = 'En servicio';

                indicador.classList.add('en-servicio');

            } else {

                indicador.textContent = 'Disponible';

                indicador.classList.add('disponible');
            }
        }

        let ultimaConsultaServicio = 0;

        function mostrarControlesEvidencia(servicio) {
            const enSitio = servicio?.estado === 'EN_SITIO';
            const tieneEvidencia = enSitio && servicio.tiene_evidencia === true;

            document.getElementById('formEvidenciaPolicial').hidden = !enSitio || tieneEvidencia;

            document.getElementById('evidenciaGuardadaPolicial').hidden = !tieneEvidencia;

            document.getElementById('btnFinalizar').style.display =
                tieneEvidencia ? 'block' : 'none';

            if (
                !tieneEvidencia ||
                (
                    idAlertaLectorQr !== null &&
                    idAlertaLectorQr !== idServicioActual
                )
            ) {
                cerrarLectorQrPolicia();
            }
        }

        async function cargarServicioActual() {
            if (operacionPoliciaEnCurso) {
                return;
            }

            const consulta = ++ultimaConsultaServicio;
            const idAlConsultar = idServicioActual;

            try {
                const respuesta = await fetch(API + '/policia/servicio-actual', {
                    headers: {
                        'Authorization': 'Bearer ' + tokenPolicia,
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                });

                if (!respuesta.ok) {
                    return;
                }

                const {
                    servicio
                } = await respuesta.json();

                if (
                    consulta !== ultimaConsultaServicio ||
                    operacionPoliciaEnCurso ||
                    idAlConsultar !== idServicioActual
                ) {
                    return;
                }

                const idNuevo = servicio?.id_alerta ?? null;

                if (idNuevo !== idServicioActual) {
                    document.getElementById('formEvidenciaPolicial').reset();
                    document.getElementById('mensajeCargaEvidencia').textContent = '';
                }

                idServicioActual = idNuevo;
                actualizarDisponibilidadVisual();

                document.getElementById('servicioActual')
                    .classList.toggle('oculto', !servicio);

                mostrarControlesEvidencia(servicio);

                if (!servicio) {
                    return;
                }

                document.getElementById('folioServicio').textContent = servicio.folio;
                document.getElementById('tipoServicio').textContent = servicio.tipo;
                document.getElementById('estadoServicio').textContent = servicio.estado;

                if (servicio.ubicacion?.latitud && servicio.ubicacion?.longitud) {
                    mostrarDestinoEnMapa(
                        parseFloat(servicio.ubicacion.latitud),
                        parseFloat(servicio.ubicacion.longitud)
                    );
                }
            } catch (error) {
                console.error('Error al cargar servicio:', error);
            }
        }

        function mostrarDestinoEnMapa(
            latitud,
            longitud
        ) {

            latitudDestino =
                latitud;

            longitudDestino =
                longitud;


            if (!marcadorAlerta) {

                marcadorAlerta =
                    L.marker(
                        [
                            latitud,
                            longitud
                        ], {
                            icon: iconoCiudadano
                        }
                    )
                    .addTo(
                        mapaPolicia
                    )
                    .bindPopup(
                        'Ciudadano solicitando ayuda'
                    );

            } else {

                marcadorAlerta
                    .setLatLng([
                        latitud,
                        longitud
                    ]);

            }

            if (
                latitudPolicia !== null &&
                longitudPolicia !== null
            ) {

                calcularRuta();

            }


            obtenerDireccionDestino();

        }


        async function cargarAlertas() {

            const contenedor =
                document.getElementById(
                    'listaAlertas'
                );


            try {

                const respuesta = await fetch(
                    API + '/monitoreo/alertas', {
                        headers: {
                            'Authorization': 'Bearer ' +
                                tokenPolicia,

                            'Accept': 'application/json'
                        }
                    }
                );


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {

                    contenedor.textContent =
                        datos.message ??
                        'No fue posible consultar alertas.';

                    return;
                }


                const alertas =
                    datos.alertas ?? [];


                // Por ahora el policía solamente verá
                // alertas nuevas de Seguridad.
                const disponibles =
                    alertas.filter(
                        function(alerta) {

                            return (
                                alerta.tipo ===
                                'Seguridad' &&

                                alerta.estado ===
                                'NUEVA'
                            );

                        }
                    );

                // Mostrar cuántas ofertas tiene pendientes este policía.
                const contador = document.getElementById(
                    'contadorAlertasPolicia'
                );

                if (contador) {

                    contador.textContent = disponibles.length;

                    contador.classList.toggle(
                        'oculto',
                        disponibles.length === 0
                    );

                }

                // Mostrar el aviso si el policía tiene ofertas pendientes.
                const avisoOferta = document.getElementById(
                    'avisoOfertaPolicia'
                );

                if (avisoOferta) {
                    avisoOferta.classList.toggle(
                        'oculto',
                        disponibles.length === 0
                    );
                }

                /*
                  Si el policía tenía una alerta seleccionada pero ya no aparece entre sus ofertas,
                  cerrar automáticamente el detalle.
                  Puede ocurrir porque:
                  - el ciudadano la canceló,
                  - venció la oferta,
                  - fue enviada a otro policía,
                  - o cambió de estado.
                 */
                if (
                    idAlertaSeleccionada !== null &&
                    idServicioActual === null
                ) {

                    const sigueDisponible =
                        disponibles.some(
                            function(alerta) {

                                return (
                                    Number(
                                        alerta.id_alerta
                                    ) ===
                                    Number(
                                        idAlertaSeleccionada
                                    )
                                );
                            }
                        );


                    if (!sigueDisponible) {

                        idAlertaSeleccionada =
                            null;


                        modoMapaPolicia =
                            'POLICIA';


                        document
                            .getElementById(
                                'detalleAlerta'
                            )
                            .classList
                            .add('oculto');


                        document
                            .getElementById(
                                'btnAceptar'
                            )
                            .style.display =
                            'none';


                        document
                            .getElementById(
                                'btnRechazar'
                            )
                            .style.display =
                            'none';


                        /*
                         * Quitar del mapa al ciudadano
                         * de la oferta que ya terminó.
                         */
                        if (marcadorAlerta) {

                            mapaPolicia.removeLayer(
                                marcadorAlerta
                            );

                            marcadorAlerta =
                                null;
                        }


                        /*
                         * Quitar una posible ruta
                         * de revisión.
                         */
                        if (rutaPolicia) {

                            mapaPolicia.removeLayer(
                                rutaPolicia
                            );

                            rutaPolicia =
                                null;
                        }


                        latitudDestino =
                            null;

                        longitudDestino =
                            null;


                        document
                            .getElementById(
                                'mensajePolicia'
                            )
                            .textContent =
                            'La alerta seleccionada ya no está disponible para atención.';
                    }
                }


                contenedor.innerHTML = '';


                if (
                    disponibles.length === 0
                ) {

                    contenedor.textContent =
                        'No hay alertas de seguridad pendientes.';

                    return;
                }


                disponibles.forEach(
                    function(alerta) {

                        const tarjeta =
                            document.createElement(
                                'div'
                            );


                        tarjeta.className =
                            'alerta-policia';


                        tarjeta.innerHTML =
                            '<strong>' +
                            alerta.folio +
                            '</strong><br>' +

                            'Tipo: ' +
                            alerta.tipo +
                            '<br>' +

                            'Estado: ' +
                            alerta.estado;


                        tarjeta.onclick =
                            function() {

                                seleccionarAlerta(
                                    alerta.id_alerta,
                                    tarjeta
                                );

                            };


                        contenedor.appendChild(
                            tarjeta
                        );

                    }
                );


            } catch (error) {

                contenedor.textContent =
                    'Error al consultar las alertas.';

            }

        }


        async function seleccionarAlerta(
            idAlerta,
            tarjeta
        ) {

            idAlertaSeleccionada =
                idAlerta;

            modoMapaPolicia =
                'REVISANDO';

            const detallePanel =
                document.getElementById(
                    'detalleAlerta'
                );


            const btnAceptar =
                document.getElementById(
                    'btnAceptar'
                );

            const btnRechazar =
                document.getElementById(
                    'btnRechazar'
                );


            detallePanel
                .classList
                .remove('oculto');


            btnAceptar.style.display =
                'block';


            btnAceptar.disabled =
                true;


            btnAceptar.textContent =
                'Cargando alerta...';


            document
                .querySelectorAll(
                    '.alerta-policia'
                )
                .forEach(
                    function(elemento) {

                        elemento.classList.remove(
                            'alerta-seleccionada'
                        );

                    }
                );


            tarjeta.classList.add(
                'alerta-seleccionada'
            );


            const respuesta = await fetch(
                API +
                '/monitoreo/alertas/' +
                idAlerta, {
                    headers: {
                        'Authorization': 'Bearer ' +
                            tokenPolicia,

                        'Accept': 'application/json'
                    }
                }
            );


            const datos =
                await respuesta.json();


            if (!respuesta.ok) {
                return;
            }


            const alerta =
                datos.alerta;


            document
                .getElementById(
                    'detalleAlerta'
                )
                .classList
                .remove('oculto');


            document
                .getElementById(
                    'folioPolicia'
                )
                .textContent =
                alerta.folio;


            document
                .getElementById(
                    'tipoPolicia'
                )
                .textContent =
                alerta.tipo;


            document
                .getElementById(
                    'estadoPolicia'
                )
                .textContent =
                alerta.estado;




            if (
                alerta.estado ===
                'NUEVA'
            ) {

                btnAceptar.style.display =
                    'block';

                btnAceptar.disabled =
                    false;

                btnAceptar.textContent =
                    'Aceptar alerta';

                btnRechazar.style.display =
                    'block';

                btnRechazar.disabled =
                    false;

                btnRechazar.textContent =
                    'Rechazar alerta';

            } else {

                btnAceptar.style.display =
                    'none';

                btnRechazar.style.display =
                    'none';


            }


            if (
                alerta.ubicacion &&
                alerta.ubicacion.latitud &&
                alerta.ubicacion.longitud
            ) {

                const latitud =
                    parseFloat(
                        alerta.ubicacion.latitud
                    );


                const longitud =
                    parseFloat(
                        alerta.ubicacion.longitud
                    );


                if (!marcadorAlerta) {

                    marcadorAlerta =
                        L.marker([
                            latitud,
                            longitud
                        ])
                        .addTo(
                            mapaPolicia
                        )
                        .bindPopup(
                            'Ciudadano solicitando ayuda'
                        );

                } else {

                    marcadorAlerta
                        .setLatLng([
                            latitud,
                            longitud
                        ]);

                }


                mapaPolicia.setView(
                    [
                        latitud,
                        longitud
                    ],
                    16
                );

            }

        }


        async function aceptarAlerta() {

            if (!idAlertaSeleccionada) {
                return;
            }

            const confirmar =
                window.confirm(
                    '¿Confirmas que deseas aceptar esta alerta?'
                );


            if (!confirmar) {
                return;
            }


            const mensaje =
                document.getElementById(
                    'mensajePolicia'
                );


            const respuesta = await fetch(
                API +
                '/monitoreo/alertas/' +
                idAlertaSeleccionada +
                '/aceptar', {
                    method: 'POST',

                    headers: {
                        'Authorization': 'Bearer ' +
                            tokenPolicia,

                        'Accept': 'application/json'
                    }
                }
            );


            const datos =
                await respuesta.json();


            if (!respuesta.ok) {

                mensaje.style.color =
                    '#9F2241';

                mensaje.textContent =
                    datos.message ??
                    'No fue posible aceptar la alerta.';

                return;
            }


            mensaje.style.color =
                '#235B4E';


            mensaje.textContent =
                'Alerta aceptada. Dirígete al ciudadano.';


            document
                .getElementById(
                    'estadoPolicia'
                )
                .textContent =
                'EN_CAMINO';


            document
                .getElementById(
                    'btnAceptar'
                )
                .style.display =
                'none';

            document
                .getElementById(
                    'btnRechazar'
                )
                .style.display =
                'none';

            idServicioActual =
                idAlertaSeleccionada;

            actualizarDisponibilidadVisual();

            modoMapaPolicia =
                'SERVICIO';

            mostrarRutaCompletaUnaVez = true;
            seguirPoliciaEnMapa = true;

            // Ir automáticamente a Inicio cuando el policía acepta la alerta.
            const botonInicioPolicia = document.querySelector(
                '#navPolicia button'
            );

            if (botonInicioPolicia) {
                navegarPolicia('inicio', botonInicioPolicia);
            }

            // Cargar el servicio aceptado y su ubicación.
            await cargarServicioActual();

            await cargarAlertas();

        }

        async function rechazarAlerta() {

            if (!idAlertaSeleccionada) {
                return;
            }

            const confirmar =
                window.confirm(
                    'Rechazar alerta'
                );


            if (!confirmar) {
                return;
            }


            const boton =
                document.getElementById(
                    'btnRechazar'
                );


            const mensaje =
                document.getElementById(
                    'mensajePolicia'
                );


            boton.disabled =
                true;


            boton.textContent =
                'Rechazando...';


            try {

                const respuesta =
                    await fetch(
                        API +
                        '/monitoreo/alertas/' +
                        idAlertaSeleccionada +
                        '/rechazar', {

                            method: 'POST',

                            headers: {

                                'Authorization': 'Bearer ' +
                                    tokenPolicia,

                                'Accept': 'application/json'

                            }

                        }
                    );


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {

                    mensaje.style.color =
                        '#9F2241';


                    mensaje.textContent =
                        datos.message ??
                        'No fue posible rechazar la alerta.';


                    boton.disabled =
                        false;


                    boton.textContent =
                        'Rechazar alerta';


                    return;
                }


                mensaje.style.color =
                    '#235B4E';


                mensaje.textContent =
                    'Oferta rechazada. Se buscará otro policía disponible.';


                /*
                 * Limpiar la alerta que
                 * acaba de rechazar.
                 */
                if (marcadorAlerta) {

                    mapaPolicia.removeLayer(
                        marcadorAlerta
                    );

                    marcadorAlerta =
                        null;

                }


                if (rutaPolicia) {

                    mapaPolicia.removeLayer(
                        rutaPolicia
                    );

                    rutaPolicia =
                        null;

                }


                latitudDestino =
                    null;


                longitudDestino =
                    null;


                idAlertaSeleccionada =
                    null;


                document
                    .getElementById(
                        'detalleAlerta'
                    )
                    .classList
                    .add('oculto');


                await cargarAlertas();


            } catch (error) {

                console.error(
                    'Error rechazando alerta:',
                    error
                );


                mensaje.style.color =
                    '#9F2241';


                mensaje.textContent =
                    'No fue posible conectar con el servidor.';


                boton.disabled =
                    false;


                boton.textContent =
                    'Rechazar alerta';

            }

        }

        function obtenerUbicacionPolicia() {

            if (!navigator.geolocation) {

                document
                    .getElementById(
                        'ubicacionPoliciaTexto'
                    )
                    .textContent =
                    'GPS no disponible';

                return;
            }


            navigator.geolocation.getCurrentPosition(

                async function(posicion) {

                        if (ubicacionManual) {
                            return;
                        }


                        latitudPolicia =
                            posicion.coords.latitude;

                        longitudPolicia =
                            posicion.coords.longitude;

                        precisionPolicia =
                            posicion.coords.accuracy;


                        actualizarMarcadorPolicia();


                        await enviarUbicacionPolicia();


                        iniciarEnvioAutomaticoUbicacion();

                    },


                    function(error) {

                        document
                            .getElementById(
                                'ubicacionPoliciaTexto'
                            )
                            .textContent =
                            'No se pudo obtener la ubicación.';

                    },


                    {
                        enableHighAccuracy: true,
                        timeout: 30000,
                        maximumAge: 5000
                    }

            );

        }

        function actualizarMarcadorPolicia() {

            if (
                latitudPolicia === null ||
                longitudPolicia === null
            ) {
                return;
            }


            if (!marcadorPolicia) {

                marcadorPolicia =
                    L.marker(
                        [
                            latitudPolicia,
                            longitudPolicia
                        ], {
                            icon: iconoPolicia,
                            zIndexOffset: 1000
                        }
                    )
                    .addTo(
                        mapaPolicia
                    )
                    .bindPopup(
                        'Mi ubicación'
                    );

            } else {

                marcadorPolicia
                    .setLatLng([
                        latitudPolicia,
                        longitudPolicia
                    ]);

            }


            document
                .getElementById(
                    'ubicacionPoliciaTexto'
                )
                .textContent =
                latitudPolicia.toFixed(6) +
                ', ' +
                longitudPolicia.toFixed(6);

            if (
                modoMapaPolicia ===
                'POLICIA'
            ) {

                mapaPolicia.setView(
                    [
                        latitudPolicia,
                        longitudPolicia
                    ],
                    16
                );

            }


            if (
                modoMapaPolicia ===
                'SERVICIO' &&
                latitudDestino !== null &&
                longitudDestino !== null
            ) {

                calcularRuta();

            }

        }

        async function enviarUbicacionPolicia() {

            if (
                latitudPolicia === null ||
                longitudPolicia === null
            ) {
                return;
            }


            try {

                const respuesta = await fetch(
                    API + '/policia/ubicacion', {
                        method: 'POST',

                        headers: {
                            'Authorization': 'Bearer ' +
                                tokenPolicia,

                            'Content-Type': 'application/json',

                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({
                            latitud: latitudPolicia,

                            longitud: longitudPolicia,

                            precision_m: precisionPolicia
                        })
                    }
                );


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {

                    console.error(
                        datos
                    );

                    return;
                }


                if (datos.alerta) {

                    document
                        .getElementById(
                            'estadoServicio'
                        )
                        .textContent =
                        datos.alerta.estado;

                }


            } catch (error) {

                console.error(
                    'Error enviando ubicación:',
                    error
                );

            }

        }

        function iniciarEnvioAutomaticoUbicacion() {

            if (intervaloUbicacion) {

                clearInterval(
                    intervaloUbicacion
                );

            }


            intervaloUbicacion =
                setInterval(
                    async function() {

                            if (
                                operacionPoliciaEnCurso
                            ) {
                                return;
                            }

                            if (!ubicacionManual) {

                                navigator.geolocation
                                    .getCurrentPosition(

                                        async function(
                                            posicion
                                        ) {

                                            latitudPolicia =
                                                posicion
                                                .coords
                                                .latitude;

                                            longitudPolicia =
                                                posicion
                                                .coords
                                                .longitude;

                                            precisionPolicia =
                                                posicion
                                                .coords
                                                .accuracy;


                                            actualizarMarcadorPolicia();

                                            await enviarUbicacionPolicia();

                                            await cargarServicioActual();

                                        }

                                    );

                            } else {

                                await enviarUbicacionPolicia();

                                await cargarServicioActual();

                            }

                        },

                        5000
                );

        }

        function volverAUbicacionPolicia() {

            if (
                latitudPolicia === null ||
                longitudPolicia === null
            ) {
                return;
            }


            /*
             * Si está atendiendo un servicio,
             * regresamos al policía y volvemos
             * a activar su seguimiento.
             */
            if (
                idServicioActual
            ) {

                modoMapaPolicia =
                    'SERVICIO';


                seguirPoliciaEnMapa =
                    true;

            } else {

                modoMapaPolicia =
                    'POLICIA';


                seguirPoliciaEnMapa =
                    true;

            }


            mapaPolicia.setView(
                [
                    latitudPolicia,
                    longitudPolicia
                ],
                16
            );

        }

        function corregirUbicacionPolicia() {

            ubicacionManual = true;

            // Enfocar el mapa sin desplazar el panel.
            mapaPolicia.getContainer().focus({
                preventScroll: true
            });

            document
                .getElementById(
                    'ubicacionPoliciaTexto'
                )
                .textContent =
                'Haz clic en el mapa sobre la ubicación del policía.';


            mapaPolicia.once(
                'click',
                async function(evento) {

                    latitudPolicia =
                        evento.latlng.lat;

                    longitudPolicia =
                        evento.latlng.lng;

                    precisionPolicia =
                        null;


                    actualizarMarcadorPolicia();


                    await enviarUbicacionPolicia();


                    iniciarEnvioAutomaticoUbicacion();

                }
            );

        }

        async function calcularRuta() {

            if (
                latitudPolicia === null ||
                longitudPolicia === null ||
                latitudDestino === null ||
                longitudDestino === null
            ) {
                return;
            }


            try {

                const url =
                    'https://router.project-osrm.org/route/v1/driving/' +
                    longitudPolicia + ',' +
                    latitudPolicia + ';' +
                    longitudDestino + ',' +
                    latitudDestino +
                    '?overview=full&geometries=geojson';


                const respuesta =
                    await fetch(url);


                const datos =
                    await respuesta.json();


                if (
                    !datos.routes ||
                    datos.routes.length === 0
                ) {
                    return;
                }


                const ruta =
                    datos.routes[0];


                const coordenadas =
                    ruta.geometry.coordinates.map(
                        function(coordenada) {

                            return [
                                coordenada[1],
                                coordenada[0]
                            ];

                        }
                    );


                if (rutaPolicia) {

                    mapaPolicia.removeLayer(
                        rutaPolicia
                    );

                }


                rutaPolicia =
                    L.polyline(
                        coordenadas, {
                            weight: 5
                        }
                    )
                    .addTo(
                        mapaPolicia
                    );


                if (
                    mostrarRutaCompletaUnaVez
                ) {

                    mapaPolicia.fitBounds(
                        rutaPolicia.getBounds(), {
                            padding: [
                                30,
                                30
                            ]
                        }
                    );


                    mostrarRutaCompletaUnaVez =
                        false;


                    setTimeout(
                        function() {

                            if (
                                modoMapaPolicia ===
                                'SERVICIO' &&
                                seguirPoliciaEnMapa &&
                                latitudPolicia !== null &&
                                longitudPolicia !== null
                            ) {

                                mapaPolicia.setView(
                                    [
                                        latitudPolicia,
                                        longitudPolicia
                                    ],
                                    16
                                );

                            }

                        },
                        2000
                    );


                } else if (
                    modoMapaPolicia === 'SERVICIO' && seguirPoliciaEnMapa && latitudPolicia !== null &&
                    longitudPolicia !== null
                ) {

                    mapaPolicia.setView(
                        [
                            latitudPolicia,
                            longitudPolicia
                        ],
                        16
                    );

                }


                const distanciaKm =
                    ruta.distance / 1000;


                const minutos =
                    Math.ceil(
                        ruta.duration / 60
                    );


                document
                    .getElementById(
                        'distanciaServicio'
                    )
                    .textContent =
                    distanciaKm.toFixed(2) +
                    ' km';


                document
                    .getElementById(
                        'tiempoServicio'
                    )
                    .textContent =
                    minutos +
                    ' min';


            } catch (error) {

                console.error(
                    'No se pudo calcular la ruta:',
                    error
                );

            }

        }

        async function obtenerDireccionDestino() {

            if (
                latitudDestino === null ||
                longitudDestino === null
            ) {
                return;
            }


            try {

                const url =
                    'https://nominatim.openstreetmap.org/reverse' +
                    '?format=json' +
                    '&lat=' +
                    latitudDestino +
                    '&lon=' +
                    longitudDestino;


                const respuesta =
                    await fetch(url);


                const datos =
                    await respuesta.json();


                document
                    .getElementById(
                        'direccionServicio'
                    )
                    .textContent =
                    datos.display_name ??
                    'Dirección no disponible';


            } catch (error) {

                document
                    .getElementById(
                        'direccionServicio'
                    )
                    .textContent =
                    'Dirección no disponible';

            }

        }

        async function subirEvidenciaPolicial(evento) {
            evento.preventDefault();

            const idAlerta = idServicioActual;
            const formulario = evento.currentTarget;
            const campoFoto = document.getElementById('fotoEvidenciaPolicial');
            const boton = document.getElementById('btnSubirEvidenciaPolicial');
            const mensaje = document.getElementById('mensajeCargaEvidencia');
            const foto = campoFoto.files[0];

            if (!idAlerta || operacionPoliciaEnCurso || !foto) {
                return;
            }

            if (foto.size > 2 * 1024 * 1024) {
                mensaje.style.color = '#9F2241';
                mensaje.textContent = 'Selecciona una foto de hasta 2 MB.';
                return;
            }

            const datosFoto = new FormData(formulario);
            operacionPoliciaEnCurso = true;
            ultimaConsultaServicio++;
            campoFoto.disabled = true;
            boton.disabled = true;
            mensaje.style.color = '#252A30';
            mensaje.textContent = 'Subiendo evidencia...';

            try {
                const respuesta = await fetch(API + '/monitoreo/alertas/' + idAlerta + '/evidencia', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + tokenPolicia,
                        'Accept': 'application/json'
                    },
                    body: datosFoto
                });

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    mensaje.style.color = '#9F2241';
                    mensaje.textContent = datos.errors?.evidencia_foto?.[0] ??
                        datos.message ??
                        'No se pudo subir la evidencia.';
                    return;
                }

                formulario.reset();
                mensaje.textContent = '';

                if (idServicioActual === idAlerta) {
                    mostrarControlesEvidencia({
                        estado: 'EN_SITIO',
                        tiene_evidencia: true
                    });
                }
            } catch (error) {
                mensaje.style.color = '#9F2241';
                mensaje.textContent = 'No fue posible subir la evidencia. Intenta nuevamente.';
            } finally {
                campoFoto.disabled = false;
                boton.disabled = false;
                operacionPoliciaEnCurso = false;
            }
        }

        let lectorQrPolicia = null;
        let idAlertaLectorQr = null;
        let iniciandoLectorQr = false;
        let versionLectorQr = 0;

        async function abrirLectorQrPolicia() {
            await iniciarCamaraQrPolicia();
        }

        async function iniciarCamaraQrPolicia() {
            const boton = document.getElementById('btnFinalizar');
            const panel = document.getElementById('panelLectorQrPolicia');
            const video = document.getElementById('videoQrPolicia');
            const mensaje = document.getElementById('mensajeLectorQrPolicia');
            const contenedor = document.getElementById('contenedorVideoQrPolicia');

            if (
                !idServicioActual ||
                operacionPoliciaEnCurso ||
                iniciandoLectorQr ||
                lectorQrPolicia ||
                boton.style.display === 'none'
            ) {
                return;
            }

            const idAlerta = idServicioActual;
            const version = ++versionLectorQr;

            idAlertaLectorQr = idAlerta;
            iniciandoLectorQr = true;
            boton.disabled = true;
            panel.hidden = false;

            if (contenedor) {
                contenedor.hidden = false;
            }

            mensaje.style.color = '#252A30';
            mensaje.textContent = 'Abriendo cámara...';

            try {
                const modulo = await import(
                    "{{ asset('js/vendor/qr-scanner/qr-scanner.min.js') }}"
                );

                if (
                    version !== versionLectorQr ||
                    idServicioActual !== idAlerta ||
                    panel.hidden
                ) {
                    return;
                }

                const QrScanner = modulo.default;

                const lector = new QrScanner(
                    video,
                    async function(resultado) {
                        if (
                            version !== versionLectorQr ||
                            idServicioActual !== idAlerta ||
                            operacionPoliciaEnCurso
                        ) {
                            return;
                        }

                        const codigo = resultado.data;

                        if (
                            typeof codigo !== 'string' ||
                            !/^AIX-CIERRE:\d+:[a-f0-9]{64}$/.test(codigo)
                        ) {
                            mensaje.style.color = '#9F2241';
                            mensaje.textContent = 'Ese QR no es un código de atención de ALERTA IXTA.';
                            return;
                        }

                        if (!codigo.startsWith('AIX-CIERRE:' + idAlerta + ':')) {
                            mensaje.style.color = '#9F2241';
                            mensaje.textContent = 'Ese QR pertenece a otra alerta.';
                            return;
                        }

                        cerrarLectorQrPolicia();

                        await finalizarAtencion(codigo, idAlerta);
                    }, {
                        preferredCamera: 'environment',
                        maxScansPerSecond: 3,
                        highlightScanRegion: true,
                        highlightCodeOutline: true,
                        returnDetailedScanResult: true,
                        onDecodeError: function() {
                            // Es normal que algunos cuadros de la cámara no contengan un QR.
                        }
                    }
                );

                lectorQrPolicia = lector;

                await lector.start();

                if (
                    version !== versionLectorQr ||
                    lectorQrPolicia !== lector ||
                    idServicioActual !== idAlerta
                ) {
                    lector.destroy();
                    return;
                }

                mensaje.style.color = '#235B4E';
                mensaje.textContent = 'Coloca el QR completo dentro del recuadro.';
            } catch (error) {
                if (version !== versionLectorQr) {
                    return;
                }

                if (lectorQrPolicia) {
                    lectorQrPolicia.destroy();
                    lectorQrPolicia = null;
                }

                mensaje.style.color = '#9F2241';

                if (error.name === 'NotAllowedError') {
                    mensaje.textContent = 'Permite el acceso a la cámara e intenta nuevamente.';
                } else if (error.name === 'NotFoundError') {
                    mensaje.textContent = 'No se encontró una cámara disponible.';
                } else {
                    mensaje.textContent = 'No fue posible abrir el lector. Revisa que la cámara esté disponible e intenta nuevamente.';
                }
            } finally {
                if (version === versionLectorQr) {
                    iniciandoLectorQr = false;
                    boton.disabled = false;
                }
            }
        }

        function cerrarLectorQrPolicia() {
            versionLectorQr++;
            iniciandoLectorQr = false;
            idAlertaLectorQr = null;

            if (lectorQrPolicia) {
                lectorQrPolicia.destroy();
                lectorQrPolicia = null;
            }

            const video = document.getElementById('videoQrPolicia');

            if (video.srcObject) {
                video.srcObject.getTracks().forEach(function(pista) {
                    pista.stop();
                });
            }

            video.pause();
            video.srcObject = null;

            document.getElementById('panelLectorQrPolicia').hidden = true;
            document.getElementById('btnFinalizar').disabled = operacionPoliciaEnCurso;
        }

        window.addEventListener('pagehide', cerrarLectorQrPolicia);

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                cerrarLectorQrPolicia();
            }
        });

        document.getElementById('navPolicia')?.addEventListener(
            'click',
            cerrarLectorQrPolicia
        );

        async function finalizarAtencion(codigoQr, idAlerta) {
            if (
                !idAlerta ||
                idServicioActual !== idAlerta ||
                operacionPoliciaEnCurso ||
                typeof codigoQr !== 'string' ||
                !codigoQr
            ) {
                return;
            }

            const boton = document.getElementById('btnFinalizar');
            const mensaje = document.getElementById('mensajePolicia');
            let cierreCompletado = false;

            cerrarLectorQrPolicia();

            operacionPoliciaEnCurso = true;
            ultimaConsultaServicio++;

            boton.disabled = true;
            boton.textContent = 'Validando QR...';
            mensaje.style.color = '#252A30';
            mensaje.textContent = 'Validando el QR y finalizando la atención...';

            try {
                const respuesta = await fetch(
                    API + '/monitoreo/alertas/' + idAlerta + '/cerrar', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + tokenPolicia,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            codigo_qr: codigoQr,
                            observaciones: 'El policía finalizó la atención mediante el QR del ciudadano.'
                        })
                    }
                );

                const datos = await respuesta.json();

                if (idServicioActual !== idAlerta) {
                    return;
                }

                if (!respuesta.ok) {
                    mensaje.style.color = '#9F2241';
                    mensaje.textContent = datos.errors?.codigo_qr?.[0] ??
                        datos.message ??
                        'No fue posible validar el QR.';
                    return;
                }

                if (datos.alerta?.estado !== 'CERRADA') {
                    mensaje.style.color = '#9F2241';
                    mensaje.textContent = 'El servidor no confirmó el cierre. Consulta nuevamente el servicio.';
                    return;
                }

                cierreCompletado = true;

                mensaje.style.color = '#235B4E';
                mensaje.textContent = datos.message ?? 'La alerta quedó cerrada correctamente.';

                if (marcadorAlerta) {
                    mapaPolicia.removeLayer(marcadorAlerta);
                    marcadorAlerta = null;
                }

                if (rutaPolicia) {
                    mapaPolicia.removeLayer(rutaPolicia);
                    rutaPolicia = null;
                }

                latitudDestino = null;
                longitudDestino = null;
                idServicioActual = null;
                idAlertaSeleccionada = null;

                actualizarDisponibilidadVisual();

                document.getElementById('servicioActual').classList.add('oculto');
                document.getElementById('detalleAlerta').classList.add('oculto');

                boton.style.display = 'none';

                if (
                    latitudPolicia !== null &&
                    longitudPolicia !== null
                ) {
                    mapaPolicia.setView(
                        [latitudPolicia, longitudPolicia],
                        16
                    );
                }
            } catch (error) {
                mensaje.style.color = '#9F2241';
                mensaje.textContent = 'No fue posible confirmar el cierre. Revisa la conexión y el estado de la alerta antes de intentar nuevamente.';
            } finally {
                operacionPoliciaEnCurso = false;
                boton.disabled = false;
                boton.textContent = 'Escanear QR y finalizar atención';
            }

            if (cierreCompletado) {
                await cargarServicioActual();
                await cargarAlertas();
            }
        }

        // Actualizar automáticamente las alertas pendientes.
        setInterval(
            function() {

                if (
                    tokenPolicia &&
                    !operacionPoliciaEnCurso
                ) {

                    cargarAlertas();

                }

            },
            5000
        );
    </script>

</body>

</html>