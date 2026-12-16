<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DispositivoOperador;
use App\Models\Operador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class DispositivoOperadorController extends Controller
{
    public function confirmar(Request $request, int $id): RedirectResponse
    {
        return $this->resolver($request, $id, true);
    }

    public function rechazar(Request $request, int $id): RedirectResponse|Response
    {
        return $this->resolver($request, $id, false);
    }

    private function resolver(
        Request $request,
        int $id,
        bool $autorizar
    ): RedirectResponse|Response {
        $clave = $request->query('clave');
        $solicitud = DispositivoOperador::find($id);

        if (!$solicitud) {
            return redirect()->route('policia')->with(
                'error',
                'Este enlace ya no es válido.'
            );
        }

        return DB::transaction(function () use (
            $solicitud,
            $clave,
            $autorizar
        ) {
            $operador = Operador::whereKey($solicitud->id_operador)
                ->lockForUpdate()
                ->first();

            $dispositivo = DispositivoOperador::whereKey($solicitud->id)
                ->lockForUpdate()
                ->first();

            if (
                !$operador || !$dispositivo
                || $dispositivo->estado !== 'PENDIENTE'
                || !is_string($clave)
                || !preg_match('/^[a-f0-9]{64}$/', $clave)
                || !$dispositivo->enlace_hash
                || !$dispositivo->enlace_expira_at
                || $dispositivo->enlace_expira_at->isPast()
                || !hash_equals(
                    $dispositivo->enlace_hash,
                    hash('sha256', $clave)
                )
            ) {
                return redirect()->route('policia')->with(
                    'error',
                    'Este enlace venció o ya fue utilizado.'
                );
            }

            if (!$autorizar) {
                $dispositivo->update([
                    'estado' => 'RECHAZADO',
                    'enlace_hash' => null,
                    'enlace_expira_at' => null,
                ]);

                return response()->view('dispositivo-rechazado');
            }

            if (
                $operador->rol !== 'POLICIA'
                || !$operador->activo
                || !$operador->hasVerifiedEmail()
            ) {
                return redirect()->route('policia')->with(
                    'error',
                    'No se pudo autorizar este dispositivo.'
                );
            }

            // La sesión anterior termina únicamente al confirmar.
            $operador->tokens()->delete();

            DB::table('suscripciones_push_policia')
                ->where('id_operador', $operador->id_operador)
                ->delete();

            $operador->disponible = false;
            $operador->save();

            DispositivoOperador::where('id_operador', $operador->id_operador)
                ->where('estado', 'ACTIVO')
                ->update(['estado' => 'REEMPLAZADO']);

            $dispositivo->update([
                'estado' => 'ACTIVO',
                'enlace_hash' => null,
                'enlace_expira_at' => null,
                'confirmado_at' => now(),
            ]);

            return redirect()->route('policia')->with(
                'success',
                'Dispositivo verificado. Ya puedes iniciar sesión.'
            );
        });
    }
}
