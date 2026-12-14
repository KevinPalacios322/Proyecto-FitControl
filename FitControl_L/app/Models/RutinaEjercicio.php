<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RutinaEjercicio extends ModelBase
{
    protected $table = 'rutina_ejercicios';

    protected $fillable = ['rutina_dia_id', 'ejercicio_id', 'orden', 'series_objetivo', 'repeticiones_objetivo', 'descanso_segundos', 'parametros_definidos', 'notas'];

    protected function casts(): array
    {
        return ['parametros_definidos' => 'boolean'];
    }

    public function dia(): BelongsTo
    {
        return $this->belongsTo(RutinaDia::class, 'rutina_dia_id');
    }

    public function ejercicio(): BelongsTo
    {
        return $this->belongsTo(Ejercicio::class, 'ejercicio_id');
    }
}
