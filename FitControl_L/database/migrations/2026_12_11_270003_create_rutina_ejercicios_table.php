<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutina_ejercicios', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rutina_dia_id')->constrained('rutina_dias')->restrictOnDelete();
            $table->foreignId('ejercicio_id')->constrained('ejercicios')->restrictOnDelete();
            $table->unsignedSmallInteger('orden');
            $table->unsignedSmallInteger('series_objetivo');
            $table->string('repeticiones_objetivo', 30);
            $table->unsignedSmallInteger('descanso_segundos');
            $table->boolean('parametros_definidos')->default(false);
            $table->text('notas')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['rutina_dia_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutina_ejercicios');
    }
};
