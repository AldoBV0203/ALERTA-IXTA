<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suscripciones_push_policia', function (Blueprint $table) {
            $table->id();

            $table->integer('id_operador');
            $table->foreign('id_operador')
                ->references('id_operador')
                ->on('operadores')
                ->cascadeOnDelete();

            $table->char('endpoint_hash', 64)->unique();
            $table->text('suscripcion_cifrada');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suscripciones_push_policia');
    }
};
