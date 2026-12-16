<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Operador;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class SuscripcionPushPoliciaController extends Controller
{
    public function guardar(Request $request): JsonResponse
    {
        $policia = $request->user();

        if (
            !$policia instanceof Operador ||
            $policia->rol !== 'POLICIA' ||
            !$policia->activo ||
            !$policia->disponible
        ) {
            return response()->json(['message' => 'Acceso no permitido.'], 403);
        }

        $datos = $request->validate([
            'endpoint' => ['required', 'url', 'starts_with:https://', 'max:2048'],
            'keys' => ['required', 'array'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
        ]);

        $suscripcion = [
            'endpoint' => $datos['endpoint'],
            'keys' => [
                'p256dh' => $datos['keys']['p256dh'],
                'auth' => $datos['keys']['auth'],
            ],
        ];

        DB::table('suscripciones_push_policia')->updateOrInsert(
            ['endpoint_hash' => hash('sha256', $datos['endpoint'])],
            [
                'id_operador' => $policia->id_operador,
                'suscripcion_cifrada' => Crypt::encryptString(
                    json_encode($suscripcion, JSON_THROW_ON_ERROR)
                ),
                'updated_at' => now(),
            ]
        );

        return response()->json(['registrada' => true]);
    }

    public function estado(Request $request): JsonResponse
    {
        $policia = $request->user();

        if (
            !$policia instanceof Operador ||
            $policia->rol !== 'POLICIA' ||
            !$policia->activo
        ) {
            return response()->json(['message' => 'Acceso no permitido.'], 403);
        }

        $datos = $request->validate([
            'endpoint' => ['nullable', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        $registrada = !empty($datos['endpoint'])
            && DB::table('suscripciones_push_policia')
            ->where('id_operador', $policia->id_operador)
            ->where('endpoint_hash', hash('sha256', $datos['endpoint']))
            ->exists();

        return response()->json([
            'id_operador' => $policia->id_operador,
            'registrada' => $registrada,
        ]);
    }

    public function eliminar(Request $request): JsonResponse
    {
        $policia = $request->user();

        if (!$policia instanceof Operador || $policia->rol !== 'POLICIA') {
            return response()->json(['message' => 'Acceso no permitido.'], 403);
        }

        $datos = $request->validate([
            'endpoint' => ['required', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        DB::table('suscripciones_push_policia')
            ->where('id_operador', $policia->id_operador)
            ->where('endpoint_hash', hash('sha256', $datos['endpoint']))
            ->delete();

        return response()->json(['eliminada' => true]);
    }
}
