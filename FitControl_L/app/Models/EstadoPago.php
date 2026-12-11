<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoPago extends ModelBase
{
    public const PENDIENTE = 'pendiente';

    public const CONFIRMADO = 'confirmado';

    public const ANULADO = 'anulado';

    protected $table = 'estados_pago';

    protected $fillable = ['codigo', 'nombre'];

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'estado_pago_id');
    }
}
