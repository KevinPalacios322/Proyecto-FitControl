<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMembresia extends ModelBase
{
    protected $table = 'tipos_membresia';

    protected $fillable = ['codigo', 'nombre', 'duracion_dias', 'precio_base', 'incluye_entrenador', 'activo'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'incluye_entrenador' => 'boolean',
            'precio_base' => 'decimal:2',
        ];
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class, 'tipo_membresia_id');
    }
}
