<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RutinaDia extends ModelBase
{
    public const DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes'];

    protected $table = 'rutina_dias';

    protected $fillable = ['rutina_id', 'dia_semana', 'titulo'];

    public function rutina(): BelongsTo
    {
        return $this->belongsTo(Rutina::class, 'rutina_id');
    }

    public function ejercicios(): HasMany
    {
        return $this->hasMany(RutinaEjercicio::class, 'rutina_dia_id')->orderBy('orden');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionEntrenamiento::class, 'rutina_dia_id');
    }

    public function nombreDia(): string
    {
        return self::DIAS[$this->dia_semana];
    }
}
