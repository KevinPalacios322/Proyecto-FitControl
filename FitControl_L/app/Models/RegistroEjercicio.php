<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistroEjercicio extends ModelBase
{
    protected $table = 'registros_ejercicio';

    protected $fillable = ['sesion_entrenamiento_id', 'rutina_ejercicio_id'];

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(SesionEntrenamiento::class, 'sesion_entrenamiento_id');
    }

    public function rutinaEjercicio(): BelongsTo
    {
        return $this->belongsTo(RutinaEjercicio::class, 'rutina_ejercicio_id');
    }

    public function series(): HasMany
    {
        return $this->hasMany(RegistroSerie::class, 'registro_ejercicio_id')->orderBy('numero');
    }
}
