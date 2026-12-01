<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DispositivoUsuario;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class DispositivoController extends Controller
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
        $solicitud = DispositivoUsuario::find($id);

        if (!$solicitud) {
            return redirect()->route('login')->with(
                'error',
                'Este enlace ya no es válido.'
            );
        }

        return DB::transaction(function () use (
            $solicitud,
            $clave,
            $autorizar
        ) {
            $usuario = User::whereKey($solicitud->id_usuario)
                ->lockForUpdate()
                ->first();

            $dispositivo = DispositivoUsuario::whereKey($solicitud->id)
                ->lockForUpdate()
                ->first();

            if (
                !$usuario || !$dispositivo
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
                return redirect()->route('login')->with(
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
                $usuario->estatus !== 'ACTIVO'
                || !$usuario->hasVerifiedEmail()
            ) {
                return redirect()->route('login')->with(
                    'error',
                    'No se pudo autorizar este dispositivo.'
                );
            }

            // La sesión anterior termina solo después de confirmar.
            $usuario->tokens()->delete();

            DB::table('suscripciones_push')
                ->where('id_usuario', $usuario->id)
                ->delete();

            DispositivoUsuario::where('id_usuario', $usuario->id)
                ->where('estado', 'ACTIVO')
                ->update(['estado' => 'REEMPLAZADO']);

            $dispositivo->update([
                'estado' => 'ACTIVO',
                'enlace_hash' => null,
                'enlace_expira_at' => null,
                'confirmado_at' => now(),
            ]);

            return redirect()->route('login')->with(
                'success',
                'Dispositivo verificado. Ya puedes iniciar sesión.'
            );
        });
    }
}
