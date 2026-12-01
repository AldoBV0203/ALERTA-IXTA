<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirma tu dispositivo — ALERTA IXTA</title>
</head>

<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial,sans-serif; color:#272b30;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
        style="background-color:#f3f4f6;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                    style="max-width:560px; background-color:#ffffff; border-radius:16px;">
                    <tr>
                        <td align="center"
                            style="padding:26px 20px; background-color:#691C32; border-radius:16px 16px 0 0;">
                            <img
                                src="{{ $message->embed(public_path('images/logoIxtapaluca2025.png')) }}"
                                alt="Gobierno de Ixtapaluca"
                                width="64"
                                style="display:block; width:64px; height:auto; background-color:#ffffff; padding:8px; border-radius:10px;">

                            <h1 style="margin:16px 0 6px; color:#ffffff; font-size:26px;">
                                ALERTA IXTA
                            </h1>
                            <p style="margin:0; color:#ffffff; font-size:13px;">
                                Sistema Municipal de Alerta
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px 26px;">
                            <h2 style="margin:0 0 18px; font-size:23px; color:#691C32;">
                                ¿Estás intentando entrar desde otro dispositivo?
                            </h2>

                            <p style="margin:0 0 16px; font-size:16px; line-height:1.6;">
                                Recibimos un intento de inicio de sesión en tu cuenta
                                desde un dispositivo nuevo. Confirma si fuiste tú.
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" align="center"
                                style="margin:26px auto;">
                                <tr>
                                    <td align="center" valign="middle"
                                        style="background-color:#691C32; border-radius:8px;">
                                        <a href="{{ $urlConfirmar }}"
                                            style="display:block; padding:15px 18px; color:#ffffff; font-size:15px; font-weight:bold; text-decoration:none; white-space:nowrap;">
                                            Sí, soy yo
                                        </a>
                                    </td>

                                    <td width="10" style="font-size:0; line-height:0;">&nbsp;</td>

                                    <td align="center" valign="middle"
                                        style="background-color:#f1f1f1; border-radius:8px;">
                                        <a href="{{ $urlRechazar }}"
                                            style="display:block; padding:15px 18px; color:#691C32; font-size:15px; font-weight:bold; text-decoration:none; white-space:nowrap;">
                                            No soy yo
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
                                Si confirmas, la sesión del dispositivo anterior se cerrará.
                                Estos enlaces vencen en 15 minutos.
                            </p>

                            <p style="margin:0; font-size:14px; line-height:1.6; color:#59616b;">
                                Si no reconoces este intento, presiona «No soy yo».
                                No compartas este correo.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center"
                            style="padding:20px; border-top:1px solid #e5e7eb;">
                            <p style="margin:0; color:#59616b; font-size:12px; line-height:1.6;">
                                ALERTA IXTA<br>
                                Gobierno de Ixtapaluca
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>