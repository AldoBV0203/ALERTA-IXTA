<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alerta;
use App\Models\TipoAlerta;
use App\Models\UbicacionAlerta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\SeguimientoAlerta;
use App\Models\Operador;
use App\Models\SolicitudCancelacion;
use App\Models\User;
use App\Jobs\EnviarPushSos;
use App\Services\TerritorioIxtapaluca;
use RuntimeException;
use App\Jobs\EnviarPushPolicia;

class AlertaController extends Controller
{
    // se obtiene los tipos de alerta activos.

    public function tipos()
    {
        $tipos = TipoAlerta::where('activo', true)
            ->select(
                'id_tipo',
                'nombre',
                'descripcion'
            )
            ->get();

        return response()->json([
            'tipos' => $tipos,
        ]);
    }


    //  Creamos la alerta nueva alerta.
    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_tipo' => [
                'required',
                'integer',
            ],

            'latitud' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitud' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'precision_m' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        // Comprobamos que el tipo de alerta exista y esté activo.
        $tipo = TipoAlerta::where(
            'id_tipo',
            $datos['id_tipo']
        )
            ->where('activo', true)
            ->first();

        if (!$tipo) {
            return response()->json([
                'message' => 'El tipo de alerta seleccionado no es válido.',
            ], 422);
        }

        try {
            $dentroDeIxtapaluca = app(TerritorioIxtapaluca::class)->contiene(
                (float) $datos['latitud'],
                (float) $datos['longitud']
            );
        } catch (RuntimeException $error) {
            report($error);
            return response()->json([
                'message' => 'No pudimos comprobar la cobertura de ALERTA IXTA. Intenta de nuevo.',
            ], 503);
        }

        if (!$dentroDeIxtapaluca) {
            return response()->json([
                'message' => 'La ubicación indicada está fuera de los límites de Ixtapaluca.',
            ], 422);
        }


        // usamos sanctum para auntenticar el usuario
        $usuario = $request->user();


        // Utilizamos una transacción para evitar guardar una alerta incompleta.
        $alerta = DB::transaction(function () use (
            $datos,
            $usuario
        ) {

            // Bloquear temporalmente el registro del ciudadano.
            // Esto evita que dos solicitudes simultaneas creen dos alertas.
            $usuario->newQuery()
                ->whereKey($usuario->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Buscar si el ciudadano ya tiene una alerta activa.
            $alertaActiva = Alerta::where(
                'id_usuario',
                $usuario->id
            )
                ->whereIn('estado', [
                    'NUEVA',
                    'EN_CAMINO',
                    'EN_SITIO'
                ])
                ->exists();

            // No crear otra alerta mientras exista una activa.
            if ($alertaActiva) {
                return null;
            }

            /*
             Folio temporal único.
             Después de guardar conocemos el ID y generamos el folio definitivo.
             */
            $folioTemporal = 'TMP-' . Str::uuid();


            $alerta = Alerta::create([
                'folio' => $folioTemporal,

                'id_usuario' => $usuario->id,

                'id_tipo' => $datos['id_tipo'],

                'latitud' => (string) $datos['latitud'],

                'longitud' => (string) $datos['longitud'],

                'prioridad' => 'ALTA',

                'estado' => 'NUEVA',
            ]);


            // Ejemplo: AIX-20261007-000001

            $folio = 'AIX-'
                . now()->format('Ymd')
                . '-'
                . str_pad(
                    $alerta->id_alerta,
                    6,
                    '0',
                    STR_PAD_LEFT
                );


            $alerta->folio = $folio;

            $alerta->save();


            /*
               Guardamos también la ubicación en el historial de ubicaciones.
               Las coordenadas serán cifradas automáticamente por el modelo.
             */
            UbicacionAlerta::create([
                'id_alerta' => $alerta->id_alerta,

                'latitud' => (string) $datos['latitud'],

                'longitud' => (string) $datos['longitud'],

                'precision_m' =>
                $datos['precision_m'] ?? null,
            ]);

            // Preparar una notificación para cada contacto vinculado.
            $destinatarios = [];

            foreach (
                [
                    'contactos_confianza' => 'CONFIANZA',
                    'contactos_vecinos' => 'VECINOS',
                ] as $tabla => $circulo
            ) {
                $vinculos = DB::table($tabla)
                    ->where('estado', 'ACEPTADA')
                    ->where(function ($consulta) use ($usuario) {
                        $consulta->where('id_usuario_1', $usuario->id)
                            ->orWhere('id_usuario_2', $usuario->id);
                    })
                    ->get(['id_usuario_1', 'id_usuario_2']);

                foreach ($vinculos as $vinculo) {
                    $otroId = (int) $vinculo->id_usuario_1 === (int) $usuario->id
                        ? (int) $vinculo->id_usuario_2
                        : (int) $vinculo->id_usuario_1;

                    // Si está en ambos círculos, recibirá una sola notificación.
                    $destinatarios[$otroId] ??= $circulo;
                }
            }

            foreach ($destinatarios as $idDestinatario => $circulo) {
                DB::table('notificaciones_sos')->insert([
                    'id_alerta' => $alerta->id_alerta,
                    'id_destinatario' => $idDestinatario,
                    'circulo' => $circulo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }


            return $alerta;
        });

        // Avisar al ciudadano si ya tiene una alerta activa.
        if ($alerta === null) {
            return response()->json([
                'message' => 'Ya tienes una alerta activa. No puedes generar otra hasta que la anterior termine o sea cancelada.'
            ], 409);
        }

        EnviarPushSos::dispatchAfterResponse((int) $alerta->id_alerta);
        EnviarPushPolicia::dispatchAfterResponse((int) $alerta->id_alerta);

        return response()->json([
            'message' => 'Alerta enviada correctamente.',

            'alerta' => [
                'id_alerta' => $alerta->id_alerta,

                'folio' => $alerta->folio,

                'estado' => $alerta->estado,
            ],
        ], 201);
    }

    // con este metodo obtenemos las alertas del ciudadano autenticado.

    // Obtener las alertas del ciudadano autenticado.
    public function misAlertas(Request $request)
    {
        $usuario = $request->user();

        $alertas = Alerta::with([
            'tipo:id_tipo,nombre'
        ])
            ->where('id_usuario', $usuario->id)
            ->orderByDesc('id_alerta')
            ->get();

        // Buscar quién aceptó cada alerta.
        $asignaciones = SeguimientoAlerta::whereIn(
            'id_alerta',
            $alertas->pluck('id_alerta')
        )
            ->where('accion', 'ACEPTO_ALERTA')
            ->orderBy('id')
            ->get()
            ->unique('id_alerta')
            ->keyBy('id_alerta');

        // Consultar los policías que atendieron las alertas.
        $policias = Operador::whereIn(
            'id_operador',
            $asignaciones->pluck('id_operador')->filter()->unique()
        )
            ->where('rol', 'POLICIA')
            ->get()
            ->keyBy('id_operador');

        // Preparar los datos del historial.
        $historial = $alertas->map(function ($alerta) use (
            $asignaciones,
            $policias
        ) {

            $asignacion = $asignaciones->get(
                $alerta->id_alerta
            );

            $policia = $asignacion
                ? $policias->get($asignacion->id_operador)
                : null;

            return [
                'id_alerta' => $alerta->id_alerta,

                'folio' => $alerta->folio,

                'tipo' => $alerta->tipo?->nombre,

                'fecha_hora' => $alerta->fecha_hora,

                'prioridad' => $alerta->prioridad,

                'estado' => $alerta->estado,

                'policia' => $policia ? [
                    'nombre' => $policia->nombre
                ] : null,
            ];
        });

        return response()->json([
            'alertas' => $historial,
        ]);
    }

    // Consultar el estado de una alerta propia del ciudadano.
    public function estado(Request $request, int $id)
    {
        $usuario = $request->user();

        // Esta consulta corresponde únicamente a ciudadanos activos.
        if (
            !($usuario instanceof User) ||
            $usuario->estatus !== 'ACTIVO'
        ) {
            return response()->json([
                'message' => 'No tienes permiso para consultar esta información.',
            ], 403);
        }

        // El ciudadano solamente puede consultar sus propias alertas.
        $alerta = Alerta::with([
            'tipo:id_tipo,nombre'
        ])
            ->where('id_alerta', $id)
            ->where('id_usuario', $usuario->id)
            ->first();

        if (!$alerta) {
            return response()->json([
                'message' => 'La alerta no existe o no pertenece al usuario.',
            ], 404);
        }

        // Buscar qué policía aceptó la alerta.
        $asignacion = SeguimientoAlerta::where(
            'id_alerta',
            $alerta->id_alerta
        )
            ->where('accion', 'ACEPTO_ALERTA')
            ->orderBy('id')
            ->first();

        $policia = null;

        if ($asignacion) {
            $personal = Operador::where(
                'id_operador',
                $asignacion->id_operador
            )
                ->where('rol', 'POLICIA')
                ->first();

            if ($personal) {

                // La ubicación del policía solamente se comparte
                // mientras la emergencia sigue activa.
                $mostrarUbicacion = in_array(
                    $alerta->estado,
                    [
                        'EN_CAMINO',
                        'EN_SITIO',
                    ],
                    true
                );

                $policia = [
                    'id_operador' => $personal->id_operador,
                    'nombre' => $personal->nombre,

                    'ubicacion' => $mostrarUbicacion ? [
                        'latitud' => $personal->latitud_actual,
                        'longitud' => $personal->longitud_actual,
                        'precision_m' => $personal->precision_m,
                        'actualizada_at' =>
                        $personal->ubicacion_actualizada_at,
                    ] : null,
                ];
            }
        }

        // Buscar la ubicación más reciente del ciudadano.
        $ultimaUbicacion =
            UbicacionAlerta::where(
                'id_alerta',
                $alerta->id_alerta
            )
            ->orderByDesc('id')
            ->first();


        $latitudCiudadano =
            $ultimaUbicacion
            ? $ultimaUbicacion->latitud
            : $alerta->latitud;


        $longitudCiudadano =
            $ultimaUbicacion
            ? $ultimaUbicacion->longitud
            : $alerta->longitud;

        // Consultar la solicitud de cancelación más reciente de esta alerta.
        $solicitudCancelacion = SolicitudCancelacion::where(
            'id_alerta',
            $alerta->id_alerta
        )
            ->orderByDesc('id')
            ->first();

        $atencionConfirmada = SeguimientoAlerta::where('id_alerta', $alerta->id_alerta)
            ->where('accion', 'ATENCION_CONFIRMADA_CIUDADANO')
            ->exists();


        return response()->json([
            'alerta' => [
                'id_alerta' => $alerta->id_alerta,
                'folio' => $alerta->folio,
                'tipo' => $alerta->tipo?->nombre,
                'estado' => $alerta->estado,
                'atencion_confirmada' => $atencionConfirmada,
                'prioridad' => $alerta->prioridad,

                'ubicacion' => [
                    'latitud' => $latitudCiudadano,
                    'longitud' => $longitudCiudadano,
                ],

                'policia' => $policia,

                'solicitud_cancelacion' => $solicitudCancelacion ? [
                    'id' => $solicitudCancelacion->id,
                    'estado' => $solicitudCancelacion->estado,
                    'codigo_expira_at' =>
                    $solicitudCancelacion->codigo_expira_at?->toIso8601String(),
                ] : null,
            ],
        ]);
    }

    public function generarQrAtencion(Request $request, int $id)
    {
        $usuario = $request->user();

        if (!($usuario instanceof User) || $usuario->estatus !== 'ACTIVO') {
            return response()->json([
                'message' => 'Necesitas una cuenta de ciudadano activa.',
            ], 403);
        }

        return DB::transaction(function () use ($id, $usuario) {
            $alerta = Alerta::whereKey($id)
                ->where('id_usuario', $usuario->id)
                ->lockForUpdate()
                ->first();

            if (!$alerta) {
                return response()->json([
                    'message' => 'La alerta no existe.',
                ], 404);
            }

            if ($alerta->estado !== 'EN_SITIO') {
                return response()->json([
                    'message' => 'Solo puedes generar el QR cuando el policía esté en sitio.',
                ], 409);
            }

            if ($alerta->cierre_qr_usado_at !== null) {
                return response()->json([
                    'message' => 'El QR de esta atención ya fue utilizado.',
                ], 409);
            }

            $contenido = 'AIX-CIERRE:'
                . $alerta->id_alerta
                . ':'
                . bin2hex(random_bytes(32));

            $alerta->cierre_qr_hash = hash('sha256', $contenido);
            $alerta->cierre_qr_expira_at = now()->addMinutes(5);
            $alerta->save();

            return response()->json([
                'message' => 'QR generado. Muéstralo al policía para finalizar la atención.',
                'qr' => [
                    'id_alerta' => $alerta->id_alerta,
                    'folio' => $alerta->folio,
                    'contenido' => $contenido,
                    'expira_at' => $alerta->cierre_qr_expira_at->toIso8601String(),
                ],
            ])->header('Cache-Control', 'no-store, private');
        });
    }

    public function confirmarAtencion(Request $request, int $id)
    {
        $usuario = $request->user();

        if (!($usuario instanceof User) || $usuario->estatus !== 'ACTIVO') {
            return response()->json([
                'message' => 'Necesitas una cuenta de ciudadano activa.',
            ], 403);
        }

        return DB::transaction(function () use ($id, $usuario) {
            $alerta = Alerta::whereKey($id)
                ->where('id_usuario', $usuario->id)
                ->lockForUpdate()
                ->first();

            if (!$alerta) {
                return response()->json(['message' => 'La alerta no existe.'], 404);
            }

            $yaConfirmada = SeguimientoAlerta::where('id_alerta', $id)
                ->where('accion', 'ATENCION_CONFIRMADA_CIUDADANO')
                ->exists();

            if (!$yaConfirmada) {
                if (!in_array($alerta->estado, ['EN_SITIO', 'PENDIENTE_CONFIRMACION'], true)) {
                    return response()->json([
                        'message' => 'Esta alerta aún no permite confirmar la atención.',
                    ], 409);
                }

                SeguimientoAlerta::create([
                    'id_alerta' => $id,
                    'id_operador' => null,
                    'accion' => 'ATENCION_CONFIRMADA_CIUDADANO',
                    'observaciones' => 'El ciudadano confirmó que recibió la atención.',
                    'fecha_hora' => now(),
                ]);
            }

            $alerta->cerrarSiAtencionConfirmada();

            return response()->json([
                'message' => $alerta->estado === 'CERRADA'
                    ? 'Confirmación registrada. La alerta quedó cerrada.'
                    : 'Confirmación registrada.',
                'atencion_confirmada' => true,
                'estado' => $alerta->estado,
            ]);
        });
    }

    // Cancelar una alerta creada por el ciudadano.
    public function cancelar(
        Request $request,
        int $id
    ) {

        $usuario =
            $request->user();


        if (!$usuario) {

            return response()->json([
                'message' =>
                'Debes iniciar sesión.',
            ], 401);
        }


        $resultado =
            \Illuminate\Support\Facades\DB::transaction(
                function () use (
                    $id,
                    $usuario
                ) {

                    /*
                 * Bloquear la alerta mientras
                 * se procesa la cancelación.
                 */
                    $alerta =
                        Alerta::where(
                            'id_alerta',
                            $id
                        )
                        ->lockForUpdate()
                        ->first();


                    if (!$alerta) {

                        return 'NO_EXISTE';
                    }


                    /*
                 * Verificar que la alerta
                 * pertenezca al ciudadano
                 * autenticado.
                 */
                    if (
                        (int) $alerta->id_usuario !==
                        (int) $usuario->getKey()
                    ) {

                        return 'NO_PERTENECE';
                    }


                    /*
                 * Por ahora solamente se puede
                 * cancelar una alerta NUEVA.
                 */
                    if (
                        $alerta->estado !==
                        'NUEVA'
                    ) {

                        return 'NO_CANCELABLE';
                    }


                    /*
                 * Cambiar el estado.
                 */
                    $alerta->estado =
                        'CANCELADA';

                    $alerta->save();


                    /*
                 * Registrar la cancelación
                 * en la bitácora.
                 *
                 * id_operador queda NULL porque
                 * la acción la realizó el ciudadano.
                 */
                    \App\Models\SeguimientoAlerta::create([

                        'id_alerta' =>
                        $alerta->id_alerta,

                        'id_operador' =>
                        null,

                        'accion' =>
                        'CANCELACION_CIUDADANO',

                        'observaciones' =>
                        'El ciudadano canceló la alerta antes de que fuera aceptada.',

                    ]);


                    return $alerta;
                }
            );


        if (
            $resultado ===
            'NO_EXISTE'
        ) {

            return response()->json([
                'message' =>
                'La alerta no existe.',
            ], 404);
        }


        if (
            $resultado ===
            'NO_PERTENECE'
        ) {

            return response()->json([
                'message' =>
                'No puedes cancelar una alerta que no te pertenece.',
            ], 403);
        }


        if (
            $resultado ===
            'NO_CANCELABLE'
        ) {

            return response()->json([
                'message' =>
                'La alerta ya fue aceptada y no puede cancelarse desde la aplicación.',
            ], 409);
        }


        return response()->json([

            'message' =>
            'Alerta cancelada correctamente.',

            'alerta' => [

                'id_alerta' =>
                $resultado->id_alerta,

                'folio' =>
                $resultado->folio,

                'estado' =>
                $resultado->estado,

            ],

        ]);
    }

    public function actualizarUbicacion(Request $request, int $id)
    {
        $usuario = $request->user();

        return DB::transaction(function () use ($request, $id, $usuario) {
            $alerta = Alerta::where('id_alerta', $id)
                ->where('id_usuario', $usuario->id)
                ->lockForUpdate()
                ->first();

            if (!$alerta) {
                return response()->json([
                    'message' => 'La alerta no existe o no pertenece al usuario.',
                ], 404);
            }

            if (!in_array($alerta->estado, ['NUEVA', 'EN_CAMINO', 'EN_SITIO'], true)) {
                return response()->json([
                    'message' => 'La alerta ya no admite actualizaciones de ubicación.',
                ], 409);
            }

            $datos = $request->validate([
                'latitud' => 'required|numeric|between:-90,90',
                'longitud' => 'required|numeric|between:-180,180',
                'precision_m' => 'nullable|numeric|min:0',
            ]);

            $ubicacion = UbicacionAlerta::create([
                'id_alerta' => $alerta->id_alerta,
                'latitud' => $datos['latitud'],
                'longitud' => $datos['longitud'],
                'precision_m' => $datos['precision_m'] ?? null,
                'fecha_hora' => now(),
            ]);

            return response()->json([
                'message' => 'Ubicación actualizada correctamente.',
                'ubicacion' => [
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'precision_m' => $ubicacion->precision_m,
                    'fecha_hora' => $ubicacion->fecha_hora,
                ],
            ]);
        }, 3);
    }
}
