<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispositivoOperador extends Model
{
    protected $table = 'dispositivos_operador';

    protected $fillable = [
        'id_operador',
        'identificador_hash',
        'estado',
        'enlace_hash',
        'enlace_expira_at',
        'confirmado_at',
    ];

    protected $hidden = [
        'enlace_hash',
    ];

    protected function casts(): array
    {
        return [
            'enlace_expira_at' => 'datetime',
            'confirmado_at' => 'datetime',
        ];
    }
}