<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispositivos_operador', function (Blueprint $table) {
            $table->id();

            $table->integer('id_operador');
            $table->foreign('id_operador')
                ->references('id_operador')
                ->on('operadores')
                ->cascadeOnDelete();

            $table->string('identificador_hash', 64);
            $table->string('estado', 20)->default('PENDIENTE');
            $table->string('enlace_hash', 64)->nullable();
            $table->timestamp('enlace_expira_at')->nullable();
            $table->timestamp('confirmado_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['id_operador', 'identificador_hash'],
                'dispositivo_operador_identificador_unico'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositivos_operador');
    }
};