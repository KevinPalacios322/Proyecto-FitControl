<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progresos_cliente', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->date('fecha');
            $table->decimal('peso', 6, 2)->nullable();
            $table->decimal('cintura', 6, 2)->nullable();
            $table->decimal('pecho', 6, 2)->nullable();
            $table->decimal('brazo', 6, 2)->nullable();
            $table->decimal('pierna', 6, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['cliente_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progresos_cliente');
    }
};
