<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroSerie extends ModelBase
{
    protected $table = 'registro_series';

    protected $fillable = ['registro_ejercicio_id', 'numero', 'peso', 'repeticiones', 'descanso_segundos'];

    protected function casts(): array
    {
        return ['peso' => 'decimal:2'];
    }

    public function registroEjercicio(): BelongsTo
    {
        return $this->belongsTo(RegistroEjercicio::class, 'registro_ejercicio_id');
    }
}
