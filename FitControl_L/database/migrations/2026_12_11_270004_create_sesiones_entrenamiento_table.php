<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_entrenamiento', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('rutina_dia_id')->constrained('rutina_dias')->restrictOnDelete();
            $table->date('fecha');
            $table->dateTime('finalizada_en')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['cliente_id', 'rutina_dia_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_entrenamiento');
    }
};
