<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejercicio_equipamiento', function (Blueprint $table): void {
            $table->foreignId('ejercicio_id')->constrained('ejercicios')->restrictOnDelete();
            $table->foreignId('equipamiento_id')->constrained('equipamientos')->restrictOnDelete();
            $table->primary(['ejercicio_id', 'equipamiento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejercicio_equipamiento');
    }
};
