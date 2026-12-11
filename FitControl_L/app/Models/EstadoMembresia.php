<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoMembresia extends ModelBase
{
    public const PENDIENTE = 'pendiente';

    public const ACTIVA = 'activa';

    public const VENCIDA = 'vencida';

    public const CANCELADA = 'cancelada';

    protected $table = 'estados_membresia';

    protected $fillable = ['codigo', 'nombre', 'permite_acceso'];

    protected function casts(): array
    {
        return ['permite_acceso' => 'boolean'];
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class, 'estado_membresia_id');
    }
}
