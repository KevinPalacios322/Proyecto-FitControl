<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membresia extends ModelBase
{
    protected $table = 'membresias';

    protected $fillable = ['codigo', 'cliente_id', 'tipo_membresia_id', 'estado_membresia_id', 'fecha_inicio', 'fecha_fin', 'precio_contratado'];

    protected function casts(): array
    {
        return ['fecha_inicio' => 'date', 'fecha_fin' => 'date', 'precio_contratado' => 'decimal:2'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function tipoMembresia(): BelongsTo
    {
        return $this->belongsTo(TipoMembresia::class, 'tipo_membresia_id');
    }

    public function estadoMembresia(): BelongsTo
    {
        return $this->belongsTo(EstadoMembresia::class, 'estado_membresia_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'membresia_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'membresia_id');
    }
}
