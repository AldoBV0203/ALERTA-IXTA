<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        ALERTA IXTA | Centro de Monitoreo
    </title>

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        :root {
            --vino: #691C32;
            --vino-claro: #9F2241;
            --verde: #235B4E;
            --verde-oscuro: #10312B;
            --dorado: #BC955C;
            --beige: #DDC9A3;

            --fondo: #F4F6F8;
            --blanco: #FFFFFF;
            --gris-borde: #E3E7EB;
            --gris-texto: #5B6470;
            --texto: #252A30;

            --rojo: #C62828;
            --azul: #1565C0;
            --ambar: #EF6C00;
            --verde-estado: #2E7D32;
        }


        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family:
                Arial,
                Helvetica,
                sans-serif;
            background: var(--fondo);
            color: var(--texto);
        }


        button,
        input,
        select {
            font-family: inherit;
        }


        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        #pantallaLogin {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg,
                    var(--verde-oscuro),
                    var(--vino));
        }


        .login-caja {
            width: 430px;
            max-width: calc(100% - 40px);

            background: white;
            border-radius: 10px;

            box-shadow:
                0 20px 50px rgba(0, 0, 0, .25);

            overflow: hidden;
        }


        .login-encabezado {
            padding: 28px;
            text-align: center;

            border-bottom:
                1px solid var(--gris-borde);
        }


        .login-encabezado img {
            width: 125px;
            margin-bottom: 14px;
        }


        .login-encabezado h1 {
            margin: 0;

            font-size: 24px;
            color: var(--vino);
        }


        .login-encabezado p {
            margin:
                6px 0 0 0;

            color: var(--gris-texto);
        }


        .login-formulario {
            padding: 28px;
        }


        .campo {
            margin-bottom: 18px;
        }


        .campo label {
            display: block;

            margin-bottom: 7px;

            font-size: 14px;
            font-weight: bold;
        }


        .campo input {
            width: 100%;

            padding:
                12px 14px;

            border:
                1px solid #CCD2D8;

            border-radius: 6px;

            font-size: 15px;
        }


        .campo input:focus {
            outline: none;

            border-color:
                var(--vino-claro);
        }


        .boton-principal {
            width: 100%;

            padding: 13px;

            border: none;
            border-radius: 6px;

            background:
                var(--vino);

            color: white;

            font-size: 15px;
            font-weight: bold;

            cursor: pointer;
        }


        .boton-principal:hover {
            background:
                var(--vino-claro);
        }


        #mensajeLogin {
            min-height: 20px;

            margin-top: 14px;

            text-align: center;

            font-size: 14px;
            color: var(--rojo);
        }


        /*
        |--------------------------------------------------------------------------
        | SISTEMA
        |--------------------------------------------------------------------------
        */

        #sistemaMonitoreo {
            display: none;
            min-height: 100vh;
        }


        .barra-superior {
            height: 64px;

            background: white;

            border-bottom:
                1px solid var(--gris-borde);

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding:
                0 28px;

            position: fixed;
            top: 0;
            left: 170px;
            right: 0;

            z-index: 1000;
        }


        .barra-superior h1 {
            margin: 0;

            font-size: 20px;
            font-weight: 600;

            color: var(--vino);
        }


        .barra-superior-derecha {
            display: flex;
            align-items: center;
            gap: 18px;

            font-size: 14px;
        }


        .estado-sistema {
            display: flex;
            align-items: center;
            gap: 7px;

            color: var(--verde);
            font-weight: bold;
        }


        .punto-online {
            width: 9px;
            height: 9px;

            border-radius: 50%;

            background:
                var(--verde-estado);
        }


        .btn-salir {
            padding:
                8px 14px;

            border:
                1px solid var(--gris-borde);

            border-radius: 5px;

            background: white;

            color: var(--texto);

            cursor: pointer;
        }


        .btn-salir:hover {
            background:
                #F0F2F4;
        }


        /*
        |--------------------------------------------------------------------------
        | BARRA LATERAL
        |--------------------------------------------------------------------------
        */

        .barra-lateral {
            width: 170px;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            background: var(--vino);

            color: white;

            z-index: 1100;
        }


        .marca {
            height: 165px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 15px;

            text-align: center;

            border-bottom:
                1px solid rgba(255, 255, 255, .18);
        }


        .marca img {
            width: 72px;

            background: white;

            padding: 4px;

            border-radius: 5px;

            margin-bottom: 10px;
        }


        .marca-texto strong {
            display: block;

            font-size: 16px;

            letter-spacing: .3px;
        }


        .marca-texto span {
            display: block;

            margin-top: 4px;

            font-size: 10px;

            letter-spacing: .8px;

            color:
                rgba(255, 255, 255, .75);
        }


        .menu-titulo {
            padding:
                22px 20px 8px 20px;

            font-size: 11px;

            color:
                rgba(255, 255, 255, .55);

            text-transform: uppercase;

            letter-spacing: 1px;
        }


        .menu-opcion {
            padding:
                13px 20px;

            border-left:
                4px solid transparent;

            font-size: 15px;

            cursor: default;

            color:
                rgba(255, 255, 255, .85);
        }

        button.menu-opcion {
            display: block;
            width: 100%;
            border: 0;
            border-left: 4px solid transparent;
            background: transparent;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }


        .menu-opcion.activa {
            background: var(--vino-claro);

            border-left-color:
                var(--dorado);

            color: white;

            font-weight: bold;
        }


        .menu-opcion-futura {
            opacity: .52;
        }


        /*
        |--------------------------------------------------------------------------
        | CONTENIDO
        |--------------------------------------------------------------------------
        */

        .contenido {
            margin-left: 170px;

            padding:
                80px 20px 25px 20px;
        }


        .titulo-pagina {
            margin-bottom: 22px;
        }


        .titulo-pagina h2 {
            margin: 0;

            font-size: 24px;
        }


        .titulo-pagina p {
            margin:
                6px 0 0 0;

            color:
                var(--gris-texto);

            font-size: 14px;
        }


        /*
        |--------------------------------------------------------------------------
        | INDICADORES
        |--------------------------------------------------------------------------
        */

        .indicadores {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 20px;
        }


        .indicador {
            background: white;

            border:
                1px solid var(--gris-borde);

            border-radius: 8px;

            padding: 14px;

            min-height: 105px;

            position: relative;
        }


        .indicador-label {
            color:
                var(--gris-texto);

            font-size: 13px;

            margin-bottom: 12px;
        }


        .indicador-numero {
            font-size: 29px;

            font-weight: bold;
        }


        .indicador-linea {
            position: absolute;

            left: 0;
            top: 0;

            bottom: 0;

            width: 5px;

            border-radius:
                8px 0 0 8px;
        }


        .linea-total {
            background:
                var(--vino);
        }


        .linea-nueva {
            background:
                var(--rojo);
        }


        .linea-atencion {
            background:
                var(--azul);
        }


        .linea-cerrada {
            background:
                var(--verde-estado);
        }


        /*
        |--------------------------------------------------------------------------
        | MAPA
        |--------------------------------------------------------------------------
        */

        .panel {
            background: white;

            border:
                1px solid var(--gris-borde);

            border-radius: 8px;
        }


        .panel-encabezado {
            min-height: 48px;

            padding:
                10px 14px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            border-bottom:
                1px solid var(--gris-borde);
        }


        .panel-encabezado h3 {
            margin: 0;

            font-size: 16px;
        }


        .panel-encabezado span {
            color:
                var(--gris-texto);

            font-size: 12px;
        }

        .operacion-principal {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(260px, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }


        .panel-alertas-activas {
            min-width: 0;
        }


        #listaAlertasActivas {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
        }


        .alerta-activa-item {
            border: 1px solid #dddddd;
            border-left: 5px solid #691C32;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            background: white;
            transition: 0.2s;
        }


        .alerta-activa-item:hover {
            background: #f7f7f7;
            transform: translateY(-1px);
        }


        .alerta-activa-folio {
            font-weight: bold;
            font-size: 14px;
            color: #691C32;
        }


        .alerta-activa-tipo {
            margin-top: 5px;
            font-size: 13px;
        }


        .alerta-activa-estado {
            margin-top: 6px;
            font-size: 12px;
            font-weight: bold;
        }


        .alerta-activa-NUEVA {
            border-left-color: #C62828;
        }


        .alerta-activa-EN_CAMINO {
            border-left-color: #1565C0;
        }


        .alerta-activa-EN_SITIO {
            border-left-color: #EF6C00;
        }


        .sin-alertas-activas {
            padding: 20px 10px;
            text-align: center;
            color: #777777;
        }


        @media (max-width: 1000px) {

            .operacion-principal {
                grid-template-columns: 1fr;
            }

            #listaAlertasActivas {
                max-height: 300px;
            }

        }


        .mapa-panel {
            margin-bottom: 20px;
        }


        #mapaMonitoreo {
            width: 100%;
            height: 400px;
        }


        /*
        |--------------------------------------------------------------------------
        | TABLA
        |--------------------------------------------------------------------------
        */

        .seccion-inferior {
            display: grid;

            grid-template-columns:
                minmax(0, 1.5fr) minmax(330px, .7fr);

            gap: 20px;
        }


        .tabla-contenedor {
            overflow-x: auto;
        }


        table {
            width: 100%;

            border-collapse: collapse;

            font-size: 13px;
        }


        th {
            background:
                #F8F9FA;

            color:
                var(--gris-texto);

            text-align: left;

            padding:
                12px 14px;

            border-bottom:
                1px solid var(--gris-borde);

            font-size: 12px;

            text-transform: uppercase;
        }


        td {
            padding:
                13px 14px;

            border-bottom:
                1px solid var(--gris-borde);
        }


        tbody tr {
            cursor: pointer;
        }


        tbody tr:hover {
            background:
                #F8F9FA;
        }


        .estado {
            display: inline-block;

            padding:
                5px 8px;

            border-radius: 4px;

            font-size: 11px;
            font-weight: bold;
        }


        .estado-NUEVA {
            color:
                #9B1C1C;

            background:
                #FDE8E8;
        }


        .estado-EN_CAMINO {
            color:
                #174EA6;

            background:
                #E8F0FE;
        }


        .estado-EN_SITIO,
        .estado-PENDIENTE_CONFIRMACION {
            color:
                #A14800;

            background:
                #FFF0D8;
        }


        .estado-CERRADA {
            color:
                #1B5E20;

            background:
                #E7F4E8;
        }


        /*
        |--------------------------------------------------------------------------
        | DETALLE
        |--------------------------------------------------------------------------
        */

        .detalle-contenido {
            padding: 18px;
        }


        .sin-seleccion {
            color:
                var(--gris-texto);

            text-align: center;

            padding:
                45px 20px;
        }


        .dato {
            margin-bottom: 15px;
        }


        .dato-etiqueta {
            display: block;

            margin-bottom: 4px;

            color:
                var(--gris-texto);

            font-size: 11px;

            text-transform: uppercase;
        }


        .dato-valor {
            font-size: 14px;

            font-weight: bold;
        }


        .historial {
            margin-top: 22px;

            border-top:
                1px solid var(--gris-borde);

            padding-top: 17px;
        }


        .historial h4 {
            margin:
                0 0 14px 0;
        }


        .historial-item {
            padding:
                10px 0 10px 13px;

            margin-bottom: 4px;

            border-left:
                3px solid var(--vino-claro);

            font-size: 12px;
        }


        .historial-item strong {
            display: block;

            margin-bottom: 3px;
        }


        .historial-item span {
            color:
                var(--gris-texto);
        }


        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 1050px) {

            .indicadores {
                grid-template-columns:
                    1fr 1fr;
            }


            .seccion-inferior {
                grid-template-columns:
                    1fr;
            }

        }


        @media (max-width: 750px) {

            .barra-lateral {
                display: none;
            }


            .barra-superior {
                left: 0;
            }


            .contenido {
                margin-left: 0;
            }


            .indicadores {
                grid-template-columns:
                    1fr;
            }

        }

        .leaflet-interactive:focus {
            outline: none;
        }

        .marcador-policia-mapa {
            background: transparent;
            border: none;
        }

        .policia-circulo {
            width: 34px;
            height: 34px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            color: white;

            font-size: 14px;
            font-weight: bold;

            border: 3px solid white;

            box-shadow:
                0 2px 7px rgba(0, 0, 0, .35);
        }

        .policia-disponible {
            background: #00897B;
        }

        .policia-servicio {
            background: #0D47A1;
        }

        .policia-desactualizado {
            background: #757575;
        }

        /* Filtros y acciones del historial */
        #panelHistorialMonitoreo form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
            padding: 18px;
            background: #faf8f9;
            border-bottom: 1px solid var(--gris-borde);
        }

        #panelHistorialMonitoreo form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            color: var(--gris-texto);
            font-size: 13px;
            font-weight: bold;
        }

        #panelHistorialMonitoreo input,
        #panelHistorialMonitoreo select {
            height: 40px;
            min-width: 150px;
            padding: 8px 10px;
            border: 1px solid #cbd1d6;
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font: inherit;
        }

        #panelHistorialMonitoreo #filtroHistorialFolio {
            width: 220px;
        }

        #panelHistorialMonitoreo button {
            min-height: 40px;
            padding: 8px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--vino);
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        #panelHistorialMonitoreo button:hover {
            background: var(--vino-claro);
        }

        #panelHistorialMonitoreo input:focus-visible,
        #panelHistorialMonitoreo select:focus-visible,
        #panelHistorialMonitoreo button:focus-visible {
            outline: 2px solid var(--dorado);
            outline-offset: 2px;
        }

        #panelHistorialMonitoreo .tabla-contenedor {
            overflow-x: auto;
        }

        @media (max-width: 650px) {

            #panelHistorialMonitoreo form label,
            #panelHistorialMonitoreo form input,
            #panelHistorialMonitoreo form select,
            #panelHistorialMonitoreo form button {
                width: 100%;
            }
        }

        /* Controles del reporte */
        #panelReportesMonitoreo form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
            padding: 18px;
            background: #faf8f9;
            border-bottom: 1px solid var(--gris-borde);
        }

        #panelReportesMonitoreo form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            color: var(--gris-texto);
            font-size: 13px;
            font-weight: bold;
        }

        #panelReportesMonitoreo form input {
            height: 40px;
            min-width: 160px;
            padding: 8px 10px;
            border: 1px solid #cbd1d6;
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font: inherit;
        }

        #panelReportesMonitoreo form button {
            min-height: 40px;
            padding: 8px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--vino);
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        #panelReportesMonitoreo form button:hover:not(:disabled) {
            background: var(--vino-claro);
        }

        #panelReportesMonitoreo form button:disabled {
            opacity: .5;
            cursor: default;
        }

        #periodoReporteMonitoreo {
            margin: 14px 18px;
            color: var(--verde);
            font-size: 14px;
        }

        #panelReportesMonitoreo .indicadores {
            margin-top: 20px;
        }

        @media (max-width: 650px) {

            #panelReportesMonitoreo form label,
            #panelReportesMonitoreo form input,
            #panelReportesMonitoreo form button {
                width: 100%;
            }
        }

        /* Filtros y paginación de auditoría */
        #panelAuditoriaMonitoreo form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
            padding: 18px;
            background: #faf8f9;
            border-bottom: 1px solid var(--gris-borde);
        }

        #panelAuditoriaMonitoreo form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            color: var(--gris-texto);
            font-size: 13px;
            font-weight: bold;
        }

        #panelAuditoriaMonitoreo form input {
            height: 40px;
            min-width: 160px;
            padding: 8px 10px;
            border: 1px solid #cbd1d6;
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font: inherit;
        }

        #panelAuditoriaMonitoreo button {
            min-height: 40px;
            padding: 8px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--vino);
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        #panelAuditoriaMonitoreo button:hover:not(:disabled) {
            background: var(--vino-claro);
        }

        #panelAuditoriaMonitoreo button:disabled {
            opacity: .5;
            cursor: default;
        }

        #panelAuditoriaMonitoreo .tabla-contenedor {
            overflow-x: auto;
        }

        #mensajeAuditoria {
            margin: 12px 18px;
            color: var(--gris-texto);
        }

        #mensajeAuditoria:empty {
            display: none;
        }

        #paginacionAuditoria {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding: 14px 18px;
        }

        @media (max-width: 650px) {

            #panelAuditoriaMonitoreo form label,
            #panelAuditoriaMonitoreo form input,
            #panelAuditoriaMonitoreo form button {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/ver-contrasena.css') }}?v=1">

</head>


<body>


    <!-- =========================================================
     LOGIN DEL CENTRO DE MONITOREO
========================================================= -->

    <div id="pantallaLogin">

        <div class="login-caja">

            <div class="login-encabezado">

                <img
                    src="{{ asset('images/logoIxtapaluca2025.png') }}"
                    alt="Gobierno de Ixtapaluca">

                <h1>
                    ALERTA IXTA
                </h1>

                <p>
                    Centro de Monitoreo
                </p>

            </div>


            <div class="login-formulario">

                <div class="campo">

                    <label for="usuarioMonitoreo">
                        Usuario
                    </label>

                    <input
                        type="text"
                        id="usuarioMonitoreo"
                        autocomplete="username">

                </div>


                <div class="campo">

                    <label for="passwordMonitoreo">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="passwordMonitoreo"
                        autocomplete="current-password"
                        data-ver-contrasena>

                </div>


                <button
                    type="button"
                    id="btnLoginMonitoreo"
                    class="boton-principal"
                    onclick="iniciarSesionMonitoreo()">

                    Iniciar sesión

                </button>


                <div id="mensajeLogin"></div>

            </div>

        </div>

    </div>



    <!-- =========================================================
     SISTEMA DE MONITOREO
========================================================= -->

    <div id="sistemaMonitoreo">


        <!-- BARRA LATERAL -->

        <aside class="barra-lateral">

            <div class="marca">

                <img
                    src="{{ asset('images/logoIxtapaluca2025.png') }}"
                    alt="Ixtapaluca">

                <div class="marca-texto">

                    <strong>
                        ALERTA IXTA
                    </strong>

                    <span>
                        SISTEMA MUNICIPAL
                    </span>

                </div>

            </div>


            <div class="menu-titulo">
                Operación
            </div>


            <button
                type="button"
                id="menuPanelGeneral"
                class="menu-opcion activa"
                onclick="mostrarSeccionMonitoreo('general')">
                Panel general
            </button>

            <button
                type="button"
                id="menuCiudadanos"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('ciudadanos')">
                <span>Ciudadanos</span>
                <span
                    class="contador-identidad"
                    data-contador-identidad
                    hidden></span>
            </button>


            <button
                type="button"
                id="menuAlertas"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('alertas')">
                Alertas
            </button>


            <button
                type="button"
                id="menuPolicias"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('policias')">
                Policías
            </button>


            <div class="menu-titulo">
                Consulta
            </div>


            <button
                type="button"
                id="menuHistorial"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('historial')">
                Historial
            </button>


            <button
                type="button"
                id="menuReportes"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('reportes')">
                Reportes
            </button>


            <button
                type="button"
                id="menuAuditoria"
                class="menu-opcion"
                onclick="mostrarSeccionMonitoreo('auditoria')">
                Auditoría
            </button>

        </aside>



        <!-- BARRA SUPERIOR -->

        <header class="barra-superior">

            <h1>
                Centro de Monitoreo
            </h1>


            <div class="barra-superior-derecha">

                <div class="estado-sistema">

                    <span class="punto-online"></span>

                    Sistema conectado

                </div>


                <span id="nombrePersonal">
                    Personal autorizado
                </span>


                <button
                    type="button"
                    class="btn-salir"
                    onclick="cerrarSesionMonitoreo()">

                    Cerrar sesión

                </button>

            </div>

        </header>



        <!-- CONTENIDO -->

        <main class="contenido">
            <div id="panelGeneralMonitoreo">

                <!-- INDICADORES -->

                <section class="indicadores">


                    <div class="indicador">

                        <div
                            class="
                        indicador-linea
                        linea-total">
                        </div>

                        <div class="indicador-label">
                            Total de alertas
                        </div>

                        <div
                            class="indicador-numero"
                            id="totalAlertas">

                            0

                        </div>

                    </div>



                    <div class="indicador">

                        <div
                            class="
                        indicador-linea
                        linea-nueva">
                        </div>

                        <div class="indicador-label">
                            Alertas nuevas
                        </div>

                        <div
                            class="indicador-numero"
                            id="totalNuevas">

                            0

                        </div>

                    </div>



                    <div class="indicador">

                        <div
                            class="
                        indicador-linea
                        linea-atencion">
                        </div>

                        <div class="indicador-label">
                            En atención
                        </div>

                        <div
                            class="indicador-numero"
                            id="totalAtencion">

                            0

                        </div>

                    </div>



                    <div class="indicador">

                        <div
                            class="
                        indicador-linea
                        linea-cerrada">
                        </div>

                        <div class="indicador-label">
                            Alertas cerradas
                        </div>

                        <div
                            class="indicador-numero"
                            id="totalCerradas">

                            0

                        </div>

                    </div>


                </section>



                <!-- MAPA Y ALERTAS ACTIVAS -->

                <section class="operacion-principal">


                    <!-- MAPA -->

                    <div class="panel mapa-panel">

                        <div class="panel-encabezado">

                            <h3>
                                Mapa general de operaciones
                            </h3>

                            <span id="ultimaActualizacion">
                                Sin actualizar
                            </span>

                        </div>

                        <div id="mapaMonitoreo"></div>

                    </div>


                    <!-- ALERTAS ACTIVAS -->

                    <div class="panel panel-alertas-activas">

                        <div class="panel-encabezado">

                            <h3>
                                Alertas activas
                            </h3>

                            <span id="cantidadAlertasActivas">
                                0
                            </span>

                        </div>


                        <div id="listaAlertasActivas">

                            <div class="sin-alertas-activas">
                                No existen alertas activas.
                            </div>

                        </div>

                    </div>


                </section>

                <!-- SOLICITUDES DE CANCELACIÓN -->

                <section
                    id="panelSolicitudesCancelacion"
                    class="panel"
                    style="margin-bottom: 20px;">

                    <div class="panel-encabezado">
                        <h3>Solicitudes de cancelación</h3>

                        <span id="cantidadSolicitudesCancelacion">
                            Sin consultar
                        </span>
                    </div>

                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Ciudadano</th>
                                    <th>Teléfono</th>
                                    <th>Motivo</th>
                                    <th>Estado de solicitud</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody id="tablaSolicitudesCancelacion">
                                <tr>
                                    <td colspan="6">
                                        Las solicitudes aparecerán aquí.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p
                        id="mensajeCodigoCancelacion"
                        class="detalle-contenido"
                        style="white-space: pre-wrap;"
                        role="status"></p>

                    <p
                        id="mensajeRechazoCancelacion"
                        style="margin: 0 16px;"
                        role="status"></p>

                </section>


                <!-- PARTE INFERIOR -->

                <section class="seccion-inferior">


                    <!-- TABLA -->

                    <div class="panel">

                        <div class="panel-encabezado">

                            <h3>
                                Registro reciente
                            </h3>

                            <span>
                                Seleccione una alerta para consultar su detalle
                            </span>

                        </div>


                        <div class="tabla-contenedor">

                            <table>

                                <thead>

                                    <tr>

                                        <th>
                                            Folio
                                        </th>

                                        <th>
                                            Tipo
                                        </th>

                                        <th>
                                            Estado
                                        </th>

                                        <th>
                                            Prioridad
                                        </th>

                                    </tr>

                                </thead>


                                <tbody id="tablaAlertas">

                                    <tr>

                                        <td colspan="4">
                                            Cargando información...
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>



                    <!-- DETALLE -->

                    <div class="panel">

                        <div class="panel-encabezado">

                            <h3>
                                Detalle de la alerta
                            </h3>

                        </div>


                        <div
                            class="detalle-contenido"
                            id="detalleAlerta">

                            <div class="sin-seleccion">

                                Seleccione una alerta de la tabla.

                            </div>

                        </div>
                        @include('monitoreo.evidencia-policial')

                    </div>


                </section>

            </div>

            <section id="panelAlertasMonitoreo" hidden>
                <h2>Alertas en operación</h2>
                <p>Consulta las alertas vigentes y abre su detalle para atenderlas.</p>

                <div class="panel">
                    <div class="panel-encabezado">
                        <h3>Alertas vigentes</h3>
                        <span id="contadorSeccionAlertas">0 alertas</span>
                    </div>

                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Prioridad</th>
                                    <th>Detalle</th>
                                </tr>
                            </thead>
                            <tbody id="tablaSeccionAlertas">
                                <tr>
                                    <td colspan="6">Cargando alertas...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="panelHistorialMonitoreo" hidden>
                <h2>Historial de alertas</h2>
                <p>Consulta las alertas cerradas y canceladas.</p>

                <div class="panel">
                    <div class="panel-encabezado">
                        <h3>Alertas finalizadas</h3>
                        <span id="contadorHistorial">0 alertas</span>
                    </div>

                    <form onsubmit="event.preventDefault(); filtrarHistorialMonitoreo();">
                        <label>Folio
                            <input id="filtroHistorialFolio" type="search">
                        </label>
                        <label>Estado
                            <select id="filtroHistorialEstado">
                                <option value="">Todos</option>
                                <option value="CERRADA">Cerrada</option>
                                <option value="CANCELADA">Cancelada</option>
                            </select>
                        </label>
                        <label>Desde
                            <input id="filtroHistorialDesde" type="date">
                        </label>
                        <label>Hasta
                            <input id="filtroHistorialHasta" type="date">
                        </label>
                        <button type="submit">Buscar</button>
                    </form>

                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Prioridad</th>
                                    <th>Detalle</th>
                                </tr>
                            </thead>
                            <tbody id="tablaHistorialMonitoreo">
                                <tr>
                                    <td colspan="6">Cargando historial...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="panelReportesMonitoreo" hidden>
                <h2>Reportes de alertas</h2>
                <p>Resumen de las alertas registradas en el periodo seleccionado.</p>

                <div class="panel">
                    <div class="panel-encabezado">
                        <h3>Seleccionar periodo</h3>
                    </div>

                    <form onsubmit="event.preventDefault(); generarReporteMonitoreo();">
                        <label>Desde
                            <input id="reporteDesde" type="date">
                        </label>
                        <label>Hasta
                            <input id="reporteHasta" type="date">
                        </label>
                        <button type="submit">Generar reporte</button>
                        <button type="button" id="descargarReporteMonitoreo"
                            onclick="exportarReporteMonitoreo()" disabled>
                            Descargar CSV
                        </button>
                    </form>

                    <p id="periodoReporteMonitoreo" role="status"></p>
                </div>

                <div id="resumenReporteMonitoreo" class="indicadores"></div>

                <div class="panel">
                    <div class="panel-encabezado">
                        <h3>Alertas por tipo</h3>
                    </div>
                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tipo de alerta</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                            <tbody id="tablaTiposReporteMonitoreo"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="panelAuditoriaMonitoreo" hidden>
                <h2>Auditoría</h2>
                <p>Acciones registradas por el personal autorizado.</p>

                <div class="panel">
                    <div class="panel-encabezado">
                        <h3>Registro de acciones</h3>
                        <span id="contadorAuditoria">Sin consultar</span>
                    </div>

                    <form onsubmit="event.preventDefault(); cargarAuditoriaMonitoreo(1);">
                        <label>Acción
                            <input
                                id="filtroAuditoriaAccion"
                                type="search"
                                oninput="if (!this.value.trim()) cargarAuditoriaMonitoreo(1)">
                        </label>
                        <label>Desde
                            <input id="filtroAuditoriaDesde" type="date">
                        </label>
                        <label>Hasta
                            <input id="filtroAuditoriaHasta" type="date">
                        </label>
                        <button type="submit">Buscar</button>
                    </form>

                    <p id="mensajeAuditoria" role="status"></p>

                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th>Acción</th>
                                    <th>Entidad</th>
                                    <th>ID</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody id="tablaAuditoriaMonitoreo">
                                <tr>
                                    <td colspan="6">Cargando auditoría...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="paginacionAuditoria">
                        <button type="button" id="auditoriaAnterior"
                            onclick="cargarAuditoriaMonitoreo(paginaAuditoriaMonitoreo - 1)"
                            disabled>Anterior</button>
                        <span id="paginaAuditoriaTexto"></span>
                        <button type="button" id="auditoriaSiguiente"
                            onclick="cargarAuditoriaMonitoreo(paginaAuditoriaMonitoreo + 1)"
                            disabled>Siguiente</button>
                    </div>
                </div>
            </section>

            @include('monitoreo.ciudadanos')
            @include('monitoreo.policias')

        </main>

    </div>



    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>


    <script>
        const API =
            '/api';


        let tokenMonitoreo =
            sessionStorage.getItem(
                'alerta_ixta_token_monitoreo'
            );


        let mapaMonitoreo =
            null;


        let marcadorAlerta =
            null;

        let marcadoresAlertasActivas = [];

        let limiteIxtapaluca =
            null;

        let marcadoresPolicias = [];

        let rutaAlertaPolicia =
            null;

        let solicitudRutaMonitoreo = 0;

        let idAlertaSeleccionada =
            null;
        let ultimoDetalleConsultado = null;

        let ajustarVistaRuta =
            false;


        /*
        |--------------------------------------------------------------------------
        | INICIAR SESIÓN
        |--------------------------------------------------------------------------
        */

        async function iniciarSesionMonitoreo() {

            const usuario =
                document
                .getElementById(
                    'usuarioMonitoreo'
                )
                .value
                .trim();


            const password =
                document
                .getElementById(
                    'passwordMonitoreo'
                )
                .value;


            const mensaje =
                document.getElementById(
                    'mensajeLogin'
                );


            mensaje.textContent =
                '';

            const boton =
                document.getElementById(
                    'btnLoginMonitoreo'
                );


            boton.disabled =
                true;


            boton.textContent =
                'Iniciando sesión...';


            boton.style.opacity =
                '.75';


            try {

                const respuesta =
                    await fetch(
                        API +
                        '/personal/login', {

                            method: 'POST',

                            headers: {

                                'Content-Type': 'application/json',

                                'Accept': 'application/json'

                            },

                            body: JSON.stringify({

                                usuario: usuario,

                                password: password

                            })

                        }
                    );


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {

                    mensaje.textContent =
                        datos.message ??
                        'No fue posible iniciar sesión.';

                    return;

                }


                const personal =
                    datos.personal ??
                    datos.usuario ??
                    datos;


                if (
                    personal.rol ===
                    'POLICIA'
                ) {

                    mensaje.textContent =
                        'Esta cuenta corresponde a personal policial.';

                    return;

                }


                if (
                    personal.rol ===
                    'PENDIENTE'
                ) {

                    mensaje.textContent =
                        'La cuenta todavía no está autorizada.';

                    return;

                }


                tokenMonitoreo =
                    datos.token;


                sessionStorage.setItem(
                    'alerta_ixta_token_monitoreo',
                    tokenMonitoreo
                );


                if (
                    personal.nombre
                ) {

                    sessionStorage.setItem(
                        'alerta_ixta_nombre_monitoreo',
                        personal.nombre
                    );

                }


                mostrarSistema();


            } catch (error) {

                mensaje.textContent =
                    'No fue posible conectar con el servidor.';

            } finally {

                boton.disabled =
                    false;


                boton.textContent =
                    'Iniciar sesión';


                boton.style.opacity =
                    '1';

            }

        }


        //mostrar el sistema

        function mostrarSistema() {

            document
                .getElementById(
                    'pantallaLogin'
                )
                .style.display =
                'none';


            document
                .getElementById(
                    'sistemaMonitoreo'
                )
                .style.display =
                'block';


            const nombre =
                sessionStorage.getItem(
                    'alerta_ixta_nombre_monitoreo'
                );


            if (nombre) {

                document
                    .getElementById(
                        'nombrePersonal'
                    )
                    .textContent =
                    nombre;

            }


            if (!mapaMonitoreo) {

                iniciarMapa();

            }


            cargarAlertas();
            cargarSolicitudesCancelacion();
            cargarResumenCiudadanos();
        }



        //mapa

        function iniciarMapa() {

            mapaMonitoreo =
                L.map(
                    'mapaMonitoreo'
                )
                .setView(
                    [
                        19.3132,
                        -98.8843
                    ],
                    12
                );


            L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                        maxZoom: 19,

                        attribution: '© OpenStreetMap'

                    }
                )
                .addTo(
                    mapaMonitoreo
                );


            cargarLimiteIxtapaluca();

        }

        async function cargarLimiteIxtapaluca() {

            try {

                const respuesta =
                    await fetch(
                        '/data/ixtapaluca.geojson'
                    );


                if (!respuesta.ok) {

                    console.error(
                        'No fue posible cargar el límite de Ixtapaluca.'
                    );

                    return;

                }


                const datos =
                    await respuesta.json();


                limiteIxtapaluca =
                    L.geoJSON(
                        datos, {

                            style: {

                                color: '#691C32',

                                weight: 3,

                                opacity: 1,

                                fillColor: '#9F2241',

                                fillOpacity: 0.06

                            }

                        }
                    )
                    .addTo(
                        mapaMonitoreo
                    );


                mapaMonitoreo.fitBounds(
                    limiteIxtapaluca.getBounds(), {

                        padding: [
                            20,
                            20
                        ]

                    }
                );

            } catch (error) {

                console.error(
                    'Error cargando el límite municipal:',
                    error
                );

            }

        }

        let procesandoSolicitudCancelacion = false;
        let avisoCodigoCancelacion = null;

        async function generarCodigoCancelacion(idSolicitud, folio) {
            if (procesandoSolicitudCancelacion) {
                return;
            }

            const mensaje = document.getElementById('mensajeCodigoCancelacion');
            avisoCodigoCancelacion = null;

            procesandoSolicitudCancelacion = true;
            mensaje.style.color = '#252A30';
            mensaje.textContent = 'Generando código...';

            document.querySelectorAll('#tablaSolicitudesCancelacion button')
                .forEach(boton => boton.disabled = true);

            try {
                const respuesta = await fetch(
                    API + '/monitoreo/solicitudes-cancelacion/' +
                    idSolicitud + '/generar-codigo', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + tokenMonitoreo,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            contacto_verificado: true,
                        })
                    }
                );

                if (respuesta.status === 401) {
                    cerrarSesionMonitoreo();
                    return;
                }

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(datos.message ?? 'No fue posible generar el código.');
                }

                const vencimiento = new Date(datos.codigo_expira_at)
                    .toLocaleTimeString('es-MX');

                avisoCodigoCancelacion = {
                    idSolicitud: idSolicitud,
                    expiraEn: Date.parse(datos.codigo_expira_at)
                };

                mensaje.style.color = '#235B4E';
                mensaje.textContent =
                    'Folio: ' + folio +
                    '\nCódigo: ' + datos.codigo +
                    '\nVence a las: ' + vencimiento +
                    '\nComunícalo al ciudadano durante la llamada. La alerta continúa activa.';

            } catch (error) {
                mensaje.style.color = '#C62828';
                mensaje.textContent = error.message;
            } finally {
                procesandoSolicitudCancelacion = false;
                await cargarSolicitudesCancelacion();
            }
        }

        async function rechazarSolicitudCancelacion(idSolicitud, folio) {
            if (procesandoSolicitudCancelacion) {
                return;
            }

            const texto = window.prompt(
                'Escribe el motivo para rechazar la solicitud del folio ' +
                folio + '. La alerta continuará activa.'
            );

            if (texto === null) {
                return;
            }

            const motivo = texto.trim();
            const mensaje = document.getElementById('mensajeRechazoCancelacion');

            if (!motivo || motivo.length > 1000) {
                mensaje.style.color = '#C62828';
                mensaje.textContent = 'Escribe un motivo de entre 1 y 1000 caracteres.';
                return;
            }

            procesandoSolicitudCancelacion = true;
            mensaje.style.color = '#252A30';
            mensaje.textContent = 'Rechazando solicitud...';

            document.querySelectorAll('#tablaSolicitudesCancelacion button')
                .forEach(boton => boton.disabled = true);

            try {
                const respuesta = await fetch(
                    API + '/monitoreo/solicitudes-cancelacion/' +
                    idSolicitud + '/rechazar', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + tokenMonitoreo,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            observaciones_operador: motivo
                        })
                    }
                );

                if (respuesta.status === 401) {
                    cerrarSesionMonitoreo();
                    return;
                }

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(datos.message ?? 'No fue posible rechazar la solicitud.');
                }

                mensaje.style.color = '#235B4E';
                mensaje.textContent = 'Solicitud de cancelación rechazada para el folio ' + folio + '.';
            } catch (error) {
                mensaje.style.color = '#C62828';
                mensaje.textContent = error.message;
            } finally {
                procesandoSolicitudCancelacion = false;
                await cargarSolicitudesCancelacion();
            }
        }

        async function cargarSolicitudesCancelacion() {
            const tabla = document.getElementById('tablaSolicitudesCancelacion');
            const contador = document.getElementById('cantidadSolicitudesCancelacion');
            const avisoConsultado = avisoCodigoCancelacion;

            try {
                const respuesta = await fetch(
                    API + '/monitoreo/solicitudes-cancelacion', {
                        headers: {
                            'Authorization': 'Bearer ' + tokenMonitoreo,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (respuesta.status === 401) {
                    cerrarSesionMonitoreo();
                    return;
                }

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(
                        datos.message ?? 'No fue posible consultar las solicitudes.'
                    );
                }

                const solicitudes = datos.solicitudes;
                if (avisoConsultado && avisoCodigoCancelacion === avisoConsultado) {
                    const solicitudSiguePendiente = solicitudes.some(
                        solicitud => solicitud.id === avisoConsultado.idSolicitud
                    );

                    if (!solicitudSiguePendiente || Date.now() >= avisoConsultado.expiraEn) {
                        document.getElementById('mensajeCodigoCancelacion').textContent = '';
                        avisoCodigoCancelacion = null;
                    }
                }
                const contenido = document.createDocumentFragment();

                if (solicitudes.length === 0) {
                    const fila = document.createElement('tr');
                    const celda = document.createElement('td');

                    celda.colSpan = 6;
                    celda.textContent = 'No hay solicitudes de cancelación pendientes.';

                    fila.appendChild(celda);
                    contenido.appendChild(fila);
                }

                solicitudes.forEach(function(solicitud) {
                    const fila = document.createElement('tr');

                    const valores = [
                        solicitud.alerta.folio,
                        solicitud.ciudadano.nombre ?? 'Sin nombre registrado',
                        solicitud.ciudadano.telefono ?? 'Sin teléfono registrado',
                        solicitud.motivo,
                        solicitud.estado
                    ];

                    valores.forEach(function(valor) {
                        const celda = document.createElement('td');

                        celda.textContent = valor;
                        celda.style.overflowWrap = 'anywhere';

                        fila.appendChild(celda);
                    });

                    const acciones = document.createElement('td');
                    const boton = document.createElement('button');

                    const codigoVigente =
                        solicitud.estado === 'CODIGO_GENERADO' &&
                        Date.parse(solicitud.codigo_expira_at) > Date.now();

                    boton.type = 'button';
                    boton.className = 'btn-salir';
                    boton.textContent = codigoVigente ?
                        'Código vigente' :
                        'Verificar y generar código';

                    boton.disabled = procesandoSolicitudCancelacion || codigoVigente;

                    boton.addEventListener('click', function() {
                        generarCodigoCancelacion(
                            solicitud.id,
                            solicitud.alerta.folio
                        );
                    });

                    acciones.appendChild(boton);
                    const botonRechazar = document.createElement('button');

                    botonRechazar.type = 'button';
                    botonRechazar.className = 'btn-salir';
                    botonRechazar.textContent = 'Rechazar solicitud';
                    botonRechazar.style.marginLeft = '6px';
                    botonRechazar.disabled = procesandoSolicitudCancelacion;

                    botonRechazar.addEventListener('click', function() {
                        rechazarSolicitudCancelacion(
                            solicitud.id,
                            solicitud.alerta.folio
                        );
                    });

                    acciones.appendChild(botonRechazar);

                    fila.appendChild(acciones);
                    contenido.appendChild(fila);
                });

                tabla.replaceChildren(contenido);

                contador.textContent = solicitudes.length === 1 ?
                    '1 solicitud' :
                    solicitudes.length + ' solicitudes';

            } catch (error) {
                console.error('Error consultando cancelaciones:', error);
                contador.textContent = 'No fue posible actualizar';
            }
        }


        //CARGAR ALERTAS

        async function cargarAlertas() {

            try {

                const respuesta =
                    await fetch(
                        API +
                        '/monitoreo/alertas', {

                            headers: {

                                'Authorization': 'Bearer ' +
                                    tokenMonitoreo,

                                'Accept': 'application/json'

                            }

                        }
                    );


                if (
                    respuesta.status ===
                    401
                ) {

                    cerrarSesionMonitoreo();

                    return;

                }


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {
                    return;
                }


                const alertas =
                    datos.alertas ?? [];
                mostrarAlertasEnSeccion(alertas);
                alertasHistorialMonitoreo = alertas;
                filtrarHistorialMonitoreo();
                alertasReporteMonitoreo = alertas;


                actualizarIndicadores(
                    alertas
                );

                mostrarListaAlertasActivas(
                    alertas
                );

                mostrarTablaAlertas(
                    alertas
                );

                mostrarAlertasActivasEnMapa(
                    alertas
                );

                cargarPolicias();

                actualizarHora();

            } catch (error) {

                console.error(
                    error
                );

            }

        }



        /*
        |--------------------------------------------------------------------------
        | INDICADORES
        |--------------------------------------------------------------------------
        */

        function mostrarAlertasEnSeccion(alertas) {
            const vigentes = alertas.filter(alerta => ['NUEVA', 'EN_CAMINO', 'EN_SITIO', 'PENDIENTE_CONFIRMACION']
                .includes(alerta.estado)
            );

            const tabla = document.getElementById('tablaSeccionAlertas');
            tabla.replaceChildren();

            document.getElementById('contadorSeccionAlertas').textContent =
                `${vigentes.length} alerta${vigentes.length === 1 ? '' : 's'}`;

            if (vigentes.length === 0) {
                const fila = tabla.insertRow();
                const celda = fila.insertCell();
                celda.colSpan = 6;
                celda.textContent = 'No hay alertas vigentes.';
                return;
            }

            vigentes.forEach(alerta => {
                const fila = tabla.insertRow();

                [
                    alerta.folio,
                    alerta.fecha_hora ?
                    new Date(alerta.fecha_hora).toLocaleString('es-MX') :
                    '—',
                    alerta.tipo,
                    alerta.estado,
                    alerta.prioridad
                ].forEach(valor => {
                    const celda = fila.insertCell();
                    celda.textContent = valor ?? '—';
                });

                const boton = document.createElement('button');
                boton.type = 'button';
                boton.textContent = 'Ver detalle';
                boton.onclick = () => {
                    mostrarSeccionMonitoreo('general');
                    cargarDetalle(alerta.id_alerta);
                };

                fila.insertCell().appendChild(boton);
            });
        }

        let alertasHistorialMonitoreo = [];

        function filtrarHistorialMonitoreo() {
            const folio = document.getElementById('filtroHistorialFolio')
                .value.trim().toLowerCase();
            const estado = document.getElementById('filtroHistorialEstado').value;
            const desde = document.getElementById('filtroHistorialDesde').value;
            const hasta = document.getElementById('filtroHistorialHasta').value;

            const filtradas = alertasHistorialMonitoreo.filter(alerta => {
                if (!['CERRADA', 'CANCELADA'].includes(alerta.estado)) return false;

                const fecha = alerta.fecha_hora ?
                    new Date(alerta.fecha_hora) :
                    null;

                const dia = fecha && !Number.isNaN(fecha.getTime()) ? [
                        fecha.getFullYear(),
                        String(fecha.getMonth() + 1).padStart(2, '0'),
                        String(fecha.getDate()).padStart(2, '0')
                    ].join('-') :
                    '';

                return String(alerta.folio ?? '').toLowerCase().includes(folio) &&
                    (!estado || alerta.estado === estado) &&
                    (!desde || dia >= desde) &&
                    (!hasta || dia <= hasta);
            });

            const tabla = document.getElementById('tablaHistorialMonitoreo');
            tabla.replaceChildren();

            document.getElementById('contadorHistorial').textContent =
                `${filtradas.length} alerta${filtradas.length === 1 ? '' : 's'}`;

            if (filtradas.length === 0) {
                const fila = tabla.insertRow();
                const celda = fila.insertCell();
                celda.colSpan = 6;
                celda.textContent = 'No se encontraron alertas finalizadas.';
                return;
            }

            filtradas.forEach(alerta => {
                const fila = tabla.insertRow();
                const fecha = alerta.fecha_hora ?
                    new Date(alerta.fecha_hora).toLocaleString('es-MX') :
                    '—';

                [
                    alerta.folio, fecha, alerta.tipo,
                    alerta.estado, alerta.prioridad
                ].forEach(valor => {
                    fila.insertCell().textContent = valor ?? '—';
                });

                const boton = document.createElement('button');
                boton.type = 'button';
                boton.textContent = 'Ver detalle';
                boton.onclick = () => {
                    mostrarSeccionMonitoreo('general');
                    cargarDetalle(alerta.id_alerta);
                };

                fila.insertCell().appendChild(boton);
            });
        }

        let alertasReporteMonitoreo = [];
        let reporteMonitoreoActual = null;

        function generarReporteMonitoreo() {
            const desde = document.getElementById('reporteDesde').value;
            const hasta = document.getElementById('reporteHasta').value;
            const mensaje = document.getElementById('periodoReporteMonitoreo');

            if (desde && hasta && desde > hasta) {
                mensaje.textContent = 'La fecha inicial debe ser anterior a la final.';
                return;
            }

            const inicio = desde ? new Date(desde + 'T00:00:00') : null;
            const fin = hasta ? new Date(hasta + 'T23:59:59') : null;

            const alertas = alertasReporteMonitoreo.filter(alerta => {
                const fecha = alerta.fecha_hora ?
                    new Date(alerta.fecha_hora) :
                    null;

                if ((inicio || fin) && (!fecha || Number.isNaN(fecha.getTime()))) {
                    return false;
                }

                return (!inicio || fecha >= inicio) && (!fin || fecha <= fin);
            });

            const estados = {};
            const tipos = {};

            alertas.forEach(alerta => {
                const estado = alerta.estado || 'SIN ESTADO';
                const tipo = alerta.tipo || 'Sin tipo';

                estados[estado] = (estados[estado] || 0) + 1;
                tipos[tipo] = (tipos[tipo] || 0) + 1;
            });

            const resumen = document.getElementById('resumenReporteMonitoreo');
            resumen.replaceChildren();

            [
                ['Total de alertas', alertas.length], ...Object.entries(estados)
            ]
            .forEach(([nombre, cantidad]) => {
                const tarjeta = document.createElement('div');
                tarjeta.className = 'indicador';

                const titulo = document.createElement('div');
                titulo.className = 'indicador-label';
                titulo.textContent = nombre;

                const numero = document.createElement('div');
                numero.className = 'indicador-numero';
                numero.textContent = cantidad;

                tarjeta.append(titulo, numero);
                resumen.appendChild(tarjeta);
            });

            const tabla = document.getElementById('tablaTiposReporteMonitoreo');
            tabla.replaceChildren();

            Object.entries(tipos)
                .sort(([a], [b]) => a.localeCompare(b, 'es'))
                .forEach(([tipo, cantidad]) => {
                    const fila = tabla.insertRow();
                    fila.insertCell().textContent = tipo;
                    fila.insertCell().textContent = cantidad;
                });

            if (tabla.rows.length === 0) {
                const celda = tabla.insertRow().insertCell();
                celda.colSpan = 2;
                celda.textContent = 'No hay alertas en este periodo.';
            }

            reporteMonitoreoActual = {
                desde: desde || 'Inicio',
                hasta: hasta || 'Hoy',
                total: alertas.length,
                estados,
                tipos
            };

            mensaje.textContent =
                `Periodo: ${reporteMonitoreoActual.desde} a ${reporteMonitoreoActual.hasta}`;
            document.getElementById('descargarReporteMonitoreo').disabled = false;
        }

        function exportarReporteMonitoreo() {
            if (!reporteMonitoreoActual) return;

            const reporte = reporteMonitoreoActual;
            const filas = [
                ['Sección', 'Concepto', 'Cantidad'],
                ['Periodo', 'Desde', reporte.desde],
                ['Periodo', 'Hasta', reporte.hasta],
                ['Resumen', 'Total de alertas', reporte.total],
                ...Object.entries(reporte.estados)
                .map(([estado, cantidad]) => ['Estado', estado, cantidad]),
                ...Object.entries(reporte.tipos)
                .map(([tipo, cantidad]) => ['Tipo', tipo, cantidad])
            ];

            const csv = '\uFEFF' + filas.map(fila =>
                fila.map(valor => {
                    const texto = String(valor ?? '');
                    const seguro = /^[=+\-@]/.test(texto) ? "'" + texto : texto;
                    return '"' + seguro.replaceAll('"', '""') + '"';
                }).join(',')
            ).join('\r\n');

            const url = URL.createObjectURL(
                new Blob([csv], {
                    type: 'text/csv;charset=utf-8'
                })
            );

            const enlace = document.createElement('a');
            enlace.href = url;
            enlace.download = 'reporte-alerta-ixta.csv';
            document.body.appendChild(enlace);
            enlace.click();
            enlace.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        let paginaAuditoriaMonitoreo = 1;

        async function cargarAuditoriaMonitoreo(pagina = 1) {
            if (pagina < 1) return;

            const mensaje = document.getElementById('mensajeAuditoria');
            const desde = document.getElementById('filtroAuditoriaDesde').value;
            const hasta = document.getElementById('filtroAuditoriaHasta').value;
            const accion = document.getElementById('filtroAuditoriaAccion').value.trim();

            if (desde && hasta && desde > hasta) {
                mensaje.textContent = 'La fecha inicial debe ser anterior a la final.';
                return;
            }

            const parametros = new URLSearchParams({
                page: pagina
            });
            if (accion) parametros.set('accion', accion);
            if (desde) parametros.set('desde', desde);
            if (hasta) parametros.set('hasta', hasta);

            mensaje.textContent = 'Consultando acciones...';

            try {
                const respuesta = await fetch(
                    API + '/monitoreo/auditoria?' + parametros.toString(), {
                        headers: {
                            'Authorization': 'Bearer ' + tokenMonitoreo,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (respuesta.status === 401) {
                    cerrarSesionMonitoreo();
                    return;
                }

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    mensaje.textContent =
                        datos.message ?? 'No fue posible consultar la auditoría.';
                    return;
                }

                paginaAuditoriaMonitoreo = datos.current_page;

                const tabla = document.getElementById('tablaAuditoriaMonitoreo');
                tabla.replaceChildren();

                datos.data.forEach(registro => {
                    const fila = tabla.insertRow();
                    const fecha = registro.fecha_hora ?
                        new Date(registro.fecha_hora).toLocaleString('es-MX') :
                        '—';

                    [
                        fecha,
                        registro.nombre_personal || registro.usuario_sistema,
                        registro.accion,
                        registro.entidad,
                        registro.id_entidad,
                        registro.ip
                    ].forEach(valor => {
                        fila.insertCell().textContent = valor ?? '—';
                    });
                });

                if (datos.data.length === 0) {
                    const celda = tabla.insertRow().insertCell();
                    celda.colSpan = 6;
                    celda.textContent = 'No se encontraron acciones.';
                }

                document.getElementById('contadorAuditoria').textContent =
                    `${datos.total} registros`;

                document.getElementById('paginaAuditoriaTexto').textContent =
                    `Página ${datos.current_page} de ${datos.last_page}`;

                document.getElementById('auditoriaAnterior').disabled =
                    datos.current_page <= 1;

                document.getElementById('auditoriaSiguiente').disabled =
                    datos.current_page >= datos.last_page;

                mensaje.textContent = '';
            } catch (error) {
                console.error(error);
                mensaje.textContent = 'No fue posible conectar con el servidor.';
            }
        }

        function actualizarIndicadores(
            alertas
        ) {

            document
                .getElementById(
                    'totalAlertas'
                )
                .textContent =
                alertas.length;


            document
                .getElementById(
                    'totalNuevas'
                )
                .textContent =
                alertas.filter(
                    alerta =>
                    alerta.estado ===
                    'NUEVA'
                ).length;


            document
                .getElementById(
                    'totalAtencion'
                )
                .textContent =
                alertas.filter(
                    alerta =>
                    alerta.estado ===
                    'EN_CAMINO' ||
                    alerta.estado ===
                    'EN_SITIO'
                ).length;


            document
                .getElementById(
                    'totalCerradas'
                )
                .textContent =
                alertas.filter(
                    alerta =>
                    alerta.estado ===
                    'CERRADA'
                ).length;

        }

        function mostrarListaAlertasActivas(
            alertas
        ) {

            const contenedor =
                document.getElementById(
                    'listaAlertasActivas'
                );


            const cantidad =
                document.getElementById(
                    'cantidadAlertasActivas'
                );


            const alertasActivas =
                alertas.filter(
                    function(alerta) {

                        return [
                            'NUEVA',
                            'EN_CAMINO',
                            'EN_SITIO'
                        ].includes(
                            alerta.estado
                        );

                    }
                );


            cantidad.textContent =
                alertasActivas.length;


            contenedor.innerHTML =
                '';


            if (
                alertasActivas.length === 0
            ) {

                contenedor.innerHTML =
                    `
            <div class="sin-alertas-activas">
                No existen alertas activas.
            </div>
            `;

                return;
            }


            alertasActivas.forEach(
                function(alerta) {

                    const elemento =
                        document.createElement(
                            'div'
                        );


                    elemento.className =
                        'alerta-activa-item ' +
                        'alerta-activa-' +
                        alerta.estado;


                    elemento.innerHTML =
                        `
                <div class="alerta-activa-folio">
                    ${alerta.folio}
                </div>

                <div class="alerta-activa-tipo">
                    ${alerta.tipo}
                </div>

                <div class="alerta-activa-estado">
                    ${alerta.estado}
                </div>
                `;


                    elemento.onclick =
                        function() {

                            cargarDetalle(
                                alerta.id_alerta
                            );

                        };


                    contenedor.appendChild(
                        elemento
                    );

                }
            );

        }



        /*
        |--------------------------------------------------------------------------
        | TABLA
        |--------------------------------------------------------------------------
        */

        function mostrarTablaAlertas(
            alertas
        ) {

            const tabla =
                document.getElementById(
                    'tablaAlertas'
                );


            tabla.innerHTML =
                '';


            if (
                alertas.length ===
                0
            ) {

                tabla.innerHTML =
                    `
                <tr>
                    <td colspan="4">
                        No existen alertas registradas.
                    </td>
                </tr>
                `;

                return;

            }


            alertas.slice(0, 15).forEach(
                function(alerta) {

                    const fila =
                        document.createElement(
                            'tr'
                        );


                    fila.innerHTML =
                        `
                    <td>
                        <strong>
                            ${alerta.folio}
                        </strong>
                    </td>

                    <td>
                        ${alerta.tipo}
                    </td>

                    <td>
                        <span
                            class="
                                estado
                                estado-${alerta.estado}
                            ">
                            ${alerta.estado === 'PENDIENTE_CONFIRMACION' ? 'Pendiente de confirmación' : alerta.estado}
                            ${alerta.estado === 'EN_SITIO' && alerta.atencion_confirmada
                            ? '<br><small>El ciudadano confirmó. Falta que el policía finalice.</small>'
                            : ''}
                        </span>
                    </td>

                    <td>
                        ${alerta.prioridad}
                    </td>
                    `;


                    fila.onclick =
                        function() {

                            cargarDetalle(
                                alerta.id_alerta
                            );

                        };


                    tabla.appendChild(
                        fila
                    );

                }
            );

        }

        async function mostrarAlertasActivasEnMapa(
            alertas
        ) {

            marcadoresAlertasActivas
                .forEach(
                    function(marcador) {

                        mapaMonitoreo
                            .removeLayer(
                                marcador
                            );

                    }
                );


            marcadoresAlertasActivas = [];


            const alertasActivas =
                alertas.filter(
                    function(alerta) {

                        return [
                            'NUEVA',
                            'EN_CAMINO',
                            'EN_SITIO'
                        ].includes(
                            alerta.estado
                        );

                    }
                );


            for (
                const alerta of
                    alertasActivas
            ) {

                try {

                    const respuesta =
                        await fetch(
                            API +
                            '/monitoreo/alertas/' +
                            alerta.id_alerta, {

                                headers: {

                                    'Authorization': 'Bearer ' +
                                        tokenMonitoreo,

                                    'Accept': 'application/json'

                                }

                            }
                        );


                    const datos =
                        await respuesta.json();


                    if (!respuesta.ok) {
                        continue;
                    }


                    const detalle =
                        datos.alerta;


                    if (
                        !detalle.ubicacion ||
                        !detalle.ubicacion.latitud ||
                        !detalle.ubicacion.longitud
                    ) {

                        continue;

                    }


                    const latitud =
                        parseFloat(
                            detalle.ubicacion.latitud
                        );


                    const longitud =
                        parseFloat(
                            detalle.ubicacion.longitud
                        );


                    let color =
                        '#616161';


                    if (
                        detalle.estado ===
                        'NUEVA'
                    ) {

                        color =
                            '#E53935';

                    }


                    if (
                        detalle.estado ===
                        'EN_ATENCION'
                    ) {

                        color =
                            '#8E24AA';

                    }


                    if (
                        detalle.estado ===
                        'EN_CAMINO'
                    ) {

                        color =
                            '#1976D2';

                    }


                    if (
                        detalle.estado ===
                        'EN_SITIO'
                    ) {

                        color =
                            '#FB8C00';

                    }


                    const marcador =
                        L.circleMarker(
                            [
                                latitud,
                                longitud
                            ], {

                                radius: 9,

                                color: '#FFFFFF',

                                weight: 3,

                                fillColor: color,

                                fillOpacity: 1

                            }
                        )
                        .addTo(
                            mapaMonitoreo
                        );


                    marcador.bindPopup(
                        `
                <strong>
                    ${detalle.folio}
                </strong>
                <br>

                ${detalle.tipo}
                <br>

                Estado:
                ${detalle.estado}
                `
                    );


                    marcador.on(
                        'click',
                        function() {

                            cargarDetalle(
                                detalle.id_alerta
                            );

                        }
                    );


                    marcadoresAlertasActivas
                        .push(
                            marcador
                        );


                } catch (error) {

                    console.error(
                        'Error cargando alerta en mapa:',
                        error
                    );

                }

            }

        }

        async function cargarPolicias() {

            try {

                const respuesta =
                    await fetch(
                        API +
                        '/monitoreo/policias', {

                            headers: {

                                'Authorization': 'Bearer ' +
                                    tokenMonitoreo,

                                'Accept': 'application/json'

                            }

                        }
                    );


                const datos =
                    await respuesta.json();


                if (!respuesta.ok) {
                    return;
                }


                marcadoresPolicias.forEach(
                    function(marcador) {

                        mapaMonitoreo.removeLayer(
                            marcador
                        );

                    }
                );


                marcadoresPolicias = [];


                const policias =
                    datos.policias ?? [];


                policias.forEach(
                    function(policia) {

                        if (
                            !policia.ubicacion ||
                            !policia.ubicacion.latitud ||
                            !policia.ubicacion.longitud
                        ) {
                            return;
                        }


                        const latitud =
                            parseFloat(
                                policia.ubicacion.latitud
                            );


                        const longitud =
                            parseFloat(
                                policia.ubicacion.longitud
                            );


                        let ubicacionReciente =
                            false;


                        if (
                            policia.ubicacion_actualizada_at
                        ) {

                            const ultimaUbicacion =
                                new Date(
                                    policia.ubicacion_actualizada_at
                                );


                            const diferencia =
                                Date.now() -
                                ultimaUbicacion.getTime();


                            ubicacionReciente =
                                diferencia >= -5000 &&
                                diferencia <= 30000;

                        }

                        // No mostrar policías que llevan más de 30 segundos sin actualizar ubicación.
                        if (!ubicacionReciente) {
                            return;
                        }

                        let claseEstado =
                            'policia-desactualizado';


                        let textoEstado =
                            'Ubicación desactualizada';


                        if (
                            ubicacionReciente &&
                            policia.disponible
                        ) {

                            claseEstado =
                                'policia-disponible';

                            textoEstado =
                                'Disponible';

                        }


                        if (
                            ubicacionReciente &&
                            !policia.disponible
                        ) {

                            claseEstado =
                                'policia-servicio';

                            textoEstado =
                                'En servicio';

                        }


                        const icono =
                            L.divIcon({

                                className: 'marcador-policia-mapa',

                                html: `
                                <div
                                    class="
                                        policia-circulo
                                        ${claseEstado}
                                    ">
                                    P
                                </div>
                                `,

                                iconSize: [
                                    34,
                                    34
                                ],

                                iconAnchor: [
                                    17,
                                    17
                                ]

                            });


                        const marcador =
                            L.marker(
                                [
                                    latitud,
                                    longitud
                                ], {

                                    icon: icono

                                }
                            )
                            .addTo(
                                mapaMonitoreo
                            );


                        let fechaTexto =
                            'Sin información';


                        if (
                            policia.ubicacion_actualizada_at
                        ) {

                            fechaTexto =
                                new Date(
                                    policia.ubicacion_actualizada_at
                                )
                                .toLocaleString(
                                    'es-MX'
                                );

                        }


                        marcador.bindPopup(
                            `
                    <strong>
                        ${policia.nombre}
                    </strong>

                    <br>

                    Estado:
                    ${textoEstado}

                    <br>

                    Última ubicación:
                    ${fechaTexto}
                    `
                        );


                        marcadoresPolicias.push(
                            marcador
                        );

                    }
                );


            } catch (error) {

                console.error(
                    'Error cargando policías:',
                    error
                );

            }

        }

        //DETALLE
        async function cargarDetalle(
            idAlerta
        ) {
            if (
                idAlertaSeleccionada !==
                idAlerta
            ) {

                ajustarVistaRuta =
                    true;

            }

            idAlertaSeleccionada =
                idAlerta;


            const respuesta =
                await fetch(
                    API +
                    '/monitoreo/alertas/' +
                    idAlerta, {

                        headers: {

                            'Authorization': 'Bearer ' +
                                tokenMonitoreo,

                            'Accept': 'application/json'

                        }

                    }
                );


            const datos =
                await respuesta.json();

            // Ignorar detalles de alertas que ya no están seleccionadas.
            if (
                Number(idAlerta) !== Number(idAlertaSeleccionada)
            ) {
                return;
            }


            if (!respuesta.ok) {
                return;
            }


            const alerta =
                datos.alerta;
            ultimoDetalleConsultado = alerta;
            actualizarEvidenciaMonitoreo(alerta);

            const detalle =
                document.getElementById(
                    'detalleAlerta'
                );

            const historialAnterior =
                detalle.dataset.idAlerta === String(idAlerta) ?
                document.getElementById('historialAlerta') :
                null;

            detalle.innerHTML =
                `
            <div class="dato">

                <span class="dato-etiqueta">
                    Folio
                </span>

                <span class="dato-valor">
                    ${alerta.folio}
                </span>

            </div>


            <div class="dato">

                <span class="dato-etiqueta">
                    Tipo de emergencia
                </span>

                <span class="dato-valor">
                    ${alerta.tipo}
                </span>

            </div>


            <div class="dato">

                <span class="dato-etiqueta">
                    Estado
                </span>

                <span
                    class="
                        estado
                        estado-${alerta.estado}
                    ">

                    ${alerta.estado === 'PENDIENTE_CONFIRMACION' ? 'Pendiente de confirmación' : alerta.estado}
                    ${alerta.estado === 'EN_SITIO' && alerta.atencion_confirmada
                    ? '<br><small>El ciudadano confirmó. Falta que el policía finalice.</small>'
                    : ''}

                </span>

            </div>


            <div class="dato">

                <span class="dato-etiqueta">
                    Prioridad
                </span>

                <span class="dato-valor">
                    ${alerta.prioridad}
                </span>

            </div>


            <div class="dato">

                <span class="dato-etiqueta">
                    Policía asignado
                </span>

                <span
                    class="dato-valor"
                    id="detallePolicia">

                    Sin asignar

                </span>

            </div>


            <div class="historial">

                <h4>
                    Seguimiento
                </h4>

                <div id="historialAlerta">
                    Cargando...
                </div>

            </div>
            `;

            detalle.dataset.idAlerta = String(idAlerta);

            if (historialAnterior) {
                document.getElementById('historialAlerta')
                    .replaceWith(historialAnterior);
            }

            // Mostrar ubicación y ruta solamente si la alerta sigue activa.
            if (
                alerta.estado === 'NUEVA' ||
                alerta.estado === 'EN_CAMINO' ||
                alerta.estado === 'EN_SITIO'
            ) {
                mostrarUbicacionAlerta(alerta);
                mostrarRutaAlertaPolicia(alerta);
            } else {

                // Evitar que una solicitud anterior vuelva a dibujar la ruta.
                solicitudRutaMonitoreo++;

                // Eliminar la ruta cuando la alerta termina o se cancela.
                if (rutaAlertaPolicia) {
                    mapaMonitoreo.removeLayer(rutaAlertaPolicia);
                    rutaAlertaPolicia = null;
                }

                // Eliminar el marcador del ciudadano de la alerta seleccionada.
                if (marcadorAlerta) {
                    mapaMonitoreo.removeLayer(marcadorAlerta);
                    marcadorAlerta = null;
                }

                ajustarVistaRuta = false;
            }

            if (
                alerta.policia
            ) {

                const campoPolicia =
                    document.getElementById(
                        'detallePolicia'
                    );


                if (campoPolicia) {

                    campoPolicia.textContent =
                        alerta.policia.nombre;

                }

            }

            cargarHistorial(
                idAlerta
            );

        }



        // MOSTRAR UBICACIÓN

        function mostrarUbicacionAlerta(
            alerta
        ) {

            if (
                !alerta.ubicacion ||
                !alerta.ubicacion.latitud ||
                !alerta.ubicacion.longitud
            ) {
                return;
            }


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
                    L.circleMarker(
                        [
                            latitud,
                            longitud
                        ], {

                            radius: 9,

                            color: '#9F2241',

                            fillColor: '#9F2241',

                            fillOpacity: .90

                        }
                    )
                    .addTo(
                        mapaMonitoreo
                    );

            } else {

                marcadorAlerta
                    .setLatLng(
                        [
                            latitud,
                            longitud
                        ]
                    );

            }


            marcadorAlerta
                .bindPopup(
                    `
                <strong>
                    ${alerta.folio}
                </strong>
                <br>
                ${alerta.tipo}
                <br>
                Estado:
                ${alerta.estado}
                `
                );

        }

        async function mostrarRutaAlertaPolicia(
            alerta
        ) {
            const solicitudActual = ++solicitudRutaMonitoreo;

            /*
             * Eliminar la ruta anterior.
             */
            if (
                rutaAlertaPolicia
            ) {

                mapaMonitoreo.removeLayer(
                    rutaAlertaPolicia
                );

                rutaAlertaPolicia =
                    null;

            }


            /*
             * Necesitamos ubicación del ciudadano
             * y del policía.
             */
            if (
                !alerta.ubicacion ||
                !alerta.ubicacion.latitud ||
                !alerta.ubicacion.longitud ||
                !alerta.policia ||
                !alerta.policia.ubicacion ||
                !alerta.policia.ubicacion.latitud ||
                !alerta.policia.ubicacion.longitud
            ) {

                return;

            }


            const latitudCiudadano =
                parseFloat(
                    alerta.ubicacion.latitud
                );


            const longitudCiudadano =
                parseFloat(
                    alerta.ubicacion.longitud
                );


            const latitudPolicia =
                parseFloat(
                    alerta.policia
                    .ubicacion
                    .latitud
                );


            const longitudPolicia =
                parseFloat(
                    alerta.policia
                    .ubicacion
                    .longitud
                );


            try {

                const url =
                    'https://router.project-osrm.org/route/v1/driving/' +
                    longitudPolicia + ',' +
                    latitudPolicia + ';' +
                    longitudCiudadano + ',' +
                    latitudCiudadano +
                    '?overview=full&geometries=geojson';


                const respuesta =
                    await fetch(
                        url
                    );


                const datos =
                    await respuesta.json();

                // Ignorar rutas de solicitudes anteriores.
                if (
                    solicitudActual !== solicitudRutaMonitoreo ||
                    Number(alerta.id_alerta) !== Number(idAlertaSeleccionada)
                ) {
                    return;
                }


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


                rutaAlertaPolicia =
                    L.polyline(
                        coordenadas, {
                            weight: 5
                        }
                    )
                    .addTo(
                        mapaMonitoreo
                    );


                // Mostrar completa la ruta seleccionada.
                if (
                    ajustarVistaRuta
                ) {

                    mapaMonitoreo.fitBounds(
                        rutaAlertaPolicia.getBounds(), {
                            padding: [
                                40,
                                40
                            ]
                        }
                    );


                    ajustarVistaRuta =
                        false;

                }


            } catch (error) {

                console.error(
                    'No fue posible calcular la ruta en el centro:',
                    error
                );

            }

        }



        /*
        |--------------------------------------------------------------------------
        | HISTORIAL
        |--------------------------------------------------------------------------
        */

        async function cargarHistorial(
            idAlerta
        ) {

            const respuesta =
                await fetch(
                    API +
                    '/monitoreo/alertas/' +
                    idAlerta +
                    '/seguimiento', {

                        headers: {

                            'Authorization': 'Bearer ' +
                                tokenMonitoreo,

                            'Accept': 'application/json'

                        }

                    }
                );


            const datos =
                await respuesta.json();

            if (
                Number(idAlerta) !== Number(idAlertaSeleccionada) ||
                document.getElementById('detalleAlerta').dataset.idAlerta !== String(idAlerta)
            ) {
                return;
            }

            if (!respuesta.ok) {
                return;
            }


            const historial =
                datos.historial ?? [];


            const contenedor =
                document.getElementById(
                    'historialAlerta'
                );


            contenedor.innerHTML =
                '';


            let policia =
                'Sin asignar';


            if (
                historial.length ===
                0
            ) {

                contenedor.innerHTML =
                    '<span>No existe seguimiento registrado.</span>';

            }


            historial.forEach(
                function(registro) {

                    if (
                        registro.accion ===
                        'ACEPTO_ALERTA'
                    ) {

                        policia =
                            registro.operador;

                    }


                    const item =
                        document.createElement(
                            'div'
                        );


                    item.className =
                        'historial-item';


                    item.innerHTML =
                        `
                    <strong>
                        ${registro.accion}
                    </strong>

                    <span>
                        ${registro.operador ?? ''}
                    </span>

                    ${
                        registro.observaciones
                        ?
                        '<br><span>' +
                        registro.observaciones +
                        '</span>'
                        :
                        ''
                    }
                    `;


                    contenedor
                        .appendChild(
                            item
                        );

                }
            );


            const campoPolicia =
                document.getElementById(
                    'detallePolicia'
                );


            if (campoPolicia) {

                campoPolicia.textContent =
                    policia;

            }

        }



        /*
        |--------------------------------------------------------------------------
        | HORA DE ACTUALIZACIÓN
        |--------------------------------------------------------------------------
        */

        function actualizarHora() {

            const ahora =
                new Date();


            document
                .getElementById(
                    'ultimaActualizacion'
                )
                .textContent =
                'Última actualización: ' +
                ahora.toLocaleTimeString(
                    'es-MX', {

                        hour: '2-digit',

                        minute: '2-digit',

                        second: '2-digit'

                    }
                );

        }



        /*
        |--------------------------------------------------------------------------
        | CERRAR SESIÓN
        |--------------------------------------------------------------------------
        */

        function cerrarSesionMonitoreo() {

            sessionStorage.removeItem(
                'alerta_ixta_token_monitoreo'
            );


            sessionStorage.removeItem(
                'alerta_ixta_nombre_monitoreo'
            );


            location.reload();

        }

        //recarga automatica

        setInterval(function() {
            if (!tokenMonitoreo) {
                return;
            }

            cargarAlertas();
            cargarSolicitudesCancelacion();

            const detalleFinalizado =
                ultimoDetalleConsultado &&
                Number(ultimoDetalleConsultado.id_alerta) ===
                Number(idAlertaSeleccionada) && ['CERRADA', 'CANCELADA'].includes(
                    ultimoDetalleConsultado.estado
                );

            if (idAlertaSeleccionada !== null && !detalleFinalizado) {
                cargarDetalle(idAlertaSeleccionada);
            }
        }, 5000);



        /*
        |--------------------------------------------------------------------------
        | RECUPERAR SESIÓN
        |--------------------------------------------------------------------------
        */

        if (
            tokenMonitoreo
        ) {

            mostrarSistema();

        }
    </script>
    <script src="{{ asset('js/ver-contrasena.js') }}?v=1"></script>

</body>

</html>