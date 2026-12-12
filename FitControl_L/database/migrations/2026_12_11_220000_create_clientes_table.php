<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('estado_cliente_id')->constrained('estados_cliente')->restrictOnDelete();
            $table->string('numero_socio')->unique();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('documento_identidad')->unique();
            $table->string('telefono', 25);
            $table->string('correo')->unique();
            $table->date('fecha_nacimiento');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
