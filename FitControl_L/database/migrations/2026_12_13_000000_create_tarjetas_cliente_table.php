<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void{Schema::create('tarjetas_cliente',function(Blueprint $t){$t->id();$t->foreignId('cliente_id')->unique()->constrained('clientes')->cascadeOnDelete();$t->string('titular');$t->string('marca',30);$t->string('ultimos_cuatro',4);$t->boolean('activa')->default(true);$t->timestamps();});} public function down():void{Schema::dropIfExists('tarjetas_cliente');} };
