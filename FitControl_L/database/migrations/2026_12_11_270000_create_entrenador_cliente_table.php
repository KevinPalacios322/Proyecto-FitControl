<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrenador_cliente', function (Blueprint $table): void {
            $table->foreignId('entrenador_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->primary(['entrenador_id', 'cliente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrenador_cliente');
    }
};
