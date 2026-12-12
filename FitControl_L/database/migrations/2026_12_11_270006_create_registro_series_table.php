<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro_series', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('registro_ejercicio_id')->constrained('registros_ejercicio')->restrictOnDelete();
            $table->unsignedSmallInteger('numero');
            $table->decimal('peso', 6, 2)->nullable();
            $table->unsignedSmallInteger('repeticiones');
            $table->unsignedSmallInteger('descanso_segundos')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['registro_ejercicio_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_series');
    }
};
