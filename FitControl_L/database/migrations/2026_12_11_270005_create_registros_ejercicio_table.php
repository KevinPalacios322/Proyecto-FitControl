<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_ejercicio', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sesion_entrenamiento_id')->constrained('sesiones_entrenamiento')->restrictOnDelete();
            $table->foreignId('rutina_ejercicio_id')->constrained('rutina_ejercicios')->restrictOnDelete();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['sesion_entrenamiento_id', 'rutina_ejercicio_id'], 'registro_sesion_ejercicio_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_ejercicio');
    }
};
