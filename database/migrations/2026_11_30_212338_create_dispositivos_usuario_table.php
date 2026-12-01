<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispositivos_usuario', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_usuario')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('identificador_hash', 64);
            $table->string('estado', 20)->default('PENDIENTE');

            $table->string('enlace_hash', 64)->nullable();
            $table->timestamp('enlace_expira_at')->nullable();

            $table->timestamp('confirmado_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['id_usuario', 'identificador_hash'],
                'dispositivo_usuario_identificador_unico'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositivos_usuario');
    }
};