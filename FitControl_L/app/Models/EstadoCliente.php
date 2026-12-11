<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoCliente extends ModelBase
{
    public const ACTIVO = 'activo';

    public const INACTIVO = 'inactivo';

    protected $table = 'estados_cliente';

    protected $fillable = ['codigo', 'nombre'];

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'estado_cliente_id');
    }
}
