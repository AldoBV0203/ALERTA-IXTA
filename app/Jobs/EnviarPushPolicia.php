<?php

namespace App\Jobs;

use App\Models\Alerta;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class EnviarPushPolicia implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $idAlerta) {}

    public function handle(): void
    {
        $alerta = Alerta::with('tipo:id_tipo,nombre')
            ->find($this->idAlerta);

        if (
            !$alerta ||
            $alerta->estado !== 'NUEVA' ||
            $alerta->tipo?->nombre !== 'Seguridad'
        ) {
            return;
        }

        $configuracion = config('services.webpush');

        if (
            empty($configuracion['subject']) ||
            empty($configuracion['public_key']) ||
            empty($configuracion['private_key'])
        ) {
            Log::warning('No se enviaron alertas Push policiales: falta Web Push.');
            return;
        }

        $suscripciones = DB::table('suscripciones_push_policia')
            ->join(
                'operadores',
                'operadores.id_operador',
                '=',
                'suscripciones_push_policia.id_operador'
            )
            ->where('operadores.rol', 'POLICIA')
            ->where('operadores.activo', true)
            ->where('operadores.disponible', true)
            ->select(
                'suscripciones_push_policia.id',
                'suscripciones_push_policia.id_operador',
                'suscripciones_push_policia.suscripcion_cifrada'
            )
            ->get();

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => $configuracion['subject'],
                'publicKey' => $configuracion['public_key'],
                'privateKey' => $configuracion['private_key'],
            ],
        ]);

        $payload = json_encode([
            'titulo' => 'Nueva alerta de Seguridad',
            'cuerpo' => 'Hay una alerta SOS. Abre la aplicación para consultar su atención.',
            'destino' => '/policia',
            'alertaId' => $alerta->id_alerta,
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        foreach ($suscripciones as $registro) {
            try {
                $datos = json_decode(
                    Crypt::decryptString($registro->suscripcion_cifrada),
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

                $host = strtolower(
                    (string) parse_url($datos['endpoint'], PHP_URL_HOST)
                );

                $hostPermitido = in_array($host, [
                    'fcm.googleapis.com',
                    'updates.push.services.mozilla.com',
                    'web.push.apple.com',
                ], true) || str_ends_with($host, '.notify.windows.com');

                if (!$hostPermitido) {
                    Log::warning('Proveedor Push policial no admitido.', [
                        'suscripcion_id' => $registro->id,
                    ]);
                    continue;
                }

                $reporte = $webPush->sendOneNotification(
                    Subscription::create($datos),
                    $payload,
                    ['TTL' => 86400, 'urgency' => 'high']
                );

                if ($reporte->isSubscriptionExpired()) {
                    DB::table('suscripciones_push_policia')
                        ->where('id', $registro->id)
                        ->where('id_operador', $registro->id_operador)
                        ->delete();
                } elseif (!$reporte->isSuccess()) {
                    Log::warning('Falló un Push policial.', [
                        'alerta_id' => $alerta->id_alerta,
                        'suscripcion_id' => $registro->id,
                    ]);
                } else {
                    Log::info('Proveedor aceptó Push policial.', [
                        'alerta_id' => $alerta->id_alerta,
                        'suscripcion_id' => $registro->id,
                    ]);
                }
            } catch (\Throwable $error) {
                Log::warning('No se pudo procesar una suscripción policial.', [
                    'alerta_id' => $alerta->id_alerta,
                    'suscripcion_id' => $registro->id,
                ]);
            }
        }
    }
}