<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ejercicio extends ModelBase
{
    protected $table = 'ejercicios';

    protected $fillable = ['codigo', 'nombre', 'descripcion', 'instrucciones', 'video_url', 'grupo_muscular_id', 'estado_ejercicio_id'];

    public function grupoMuscular(): BelongsTo
    {
        return $this->belongsTo(GrupoMuscular::class, 'grupo_muscular_id');
    }

    public function estadoEjercicio(): BelongsTo
    {
        return $this->belongsTo(EstadoEjercicio::class, 'estado_ejercicio_id');
    }

    public function equipamientos(): BelongsToMany
    {
        return $this->belongsToMany(Equipamiento::class, 'ejercicio_equipamiento', 'ejercicio_id', 'equipamiento_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
