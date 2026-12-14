<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejercicios', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->text('instrucciones');
            $table->string('video_url', 2048)->nullable();
            $table->foreignId('grupo_muscular_id')->constrained('grupos_musculares')->restrictOnDelete();
            $table->foreignId('estado_ejercicio_id')->constrained('estados_ejercicio')->restrictOnDelete();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejercicios');
    }
};
