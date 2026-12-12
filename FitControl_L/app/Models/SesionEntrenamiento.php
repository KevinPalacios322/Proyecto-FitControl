<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesionEntrenamiento extends ModelBase
{
    protected $table = 'sesiones_entrenamiento';

    protected $fillable = ['cliente_id', 'rutina_dia_id', 'fecha', 'finalizada_en'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'finalizada_en' => 'datetime'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function dia(): BelongsTo
    {
        return $this->belongsTo(RutinaDia::class, 'rutina_dia_id');
    }

    public function registrosEjercicio(): HasMany
    {
        return $this->hasMany(RegistroEjercicio::class, 'sesion_entrenamiento_id');
    }
}
