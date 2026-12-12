<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutina_dias', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rutina_id')->constrained('rutinas')->restrictOnDelete();
            $table->unsignedTinyInteger('dia_semana');
            $table->string('titulo')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['rutina_id', 'dia_semana']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutina_dias');
    }
};
