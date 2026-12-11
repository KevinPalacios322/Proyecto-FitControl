<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoEjercicio extends ModelBase
{
    public const ACTIVO = 'activo';

    public const INACTIVO = 'inactivo';

    protected $table = 'estados_ejercicio';

    protected $fillable = ['codigo', 'nombre'];

    public function ejercicios(): HasMany
    {
        return $this->hasMany(Ejercicio::class, 'estado_ejercicio_id');
    }
}
