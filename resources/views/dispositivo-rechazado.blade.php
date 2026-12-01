<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dispositivo rechazado — ALERTA IXTA</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            color: #272b30;
        }

        .tarjeta {
            width: min(100%, 430px);
            overflow: hidden;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 8px 24px #00000018;
        }

        .encabezado {
            padding: 26px 20px;
            background: #691c32;
            color: #ffffff;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .contenido { padding: 30px 26px; }

        h1 {
            margin: 0 0 16px;
            color: #691c32;
            font-size: 22px;
        }

        p { line-height: 1.5; }

        .nota {
            margin-bottom: 0;
            color: #59616b;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="tarjeta">
        <div class="encabezado">ALERTA IXTA</div>
        <div class="contenido">
            <h1>Dispositivo rechazado</h1>
            <p>Rechazamos el intento de ingresar desde el nuevo dispositivo. Tu sesión anterior sigue activa.</p>
            <p class="nota">Ya puedes cerrar esta pestaña.</p>
        </div>
    </main>
</body>
</html>