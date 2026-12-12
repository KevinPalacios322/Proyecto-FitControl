<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends ModelBase
{
    protected $table = 'asistencias';

    protected $fillable = ['cliente_id', 'membresia_id', 'fecha_entrada', 'fecha_salida', 'metodo_registro', 'observaciones'];

    protected function casts(): array
    {
        return ['fecha_entrada' => 'datetime', 'fecha_salida' => 'datetime'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function membresia(): BelongsTo
    {
        return $this->belongsTo(Membresia::class, 'membresia_id');
    }
}
