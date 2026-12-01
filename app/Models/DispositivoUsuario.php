<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispositivoUsuario extends Model
{
    protected $table = 'dispositivos_usuario';

    protected $fillable = [
        'id_usuario',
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