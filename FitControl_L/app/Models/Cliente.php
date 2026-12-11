<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends ModelBase
{
    protected $table = 'clientes';

    protected $fillable = ['estado_cliente_id', 'numero_socio', 'nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento'];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function estadoCliente(): BelongsTo
    {
        return $this->belongsTo(EstadoCliente::class, 'estado_cliente_id');
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class, 'cliente_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'cliente_id');
    }
}
