<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TarjetaCliente extends Model {protected $table='tarjetas_cliente';protected $fillable=['cliente_id','titular','marca','ultimos_cuatro','activa'];protected function casts():array{return ['activa'=>'boolean'];} public function cliente():BelongsTo{return $this->belongsTo(Cliente::class);}}
