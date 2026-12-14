<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends ModelBase
{
    protected $table = 'pagos';

    protected $fillable = ['membresia_id', 'metodo_pago_id', 'estado_pago_id', 'numero_recibo', 'monto', 'fecha_pago', 'referencia', 'motivo_anulacion', 'anulado_en'];

    protected function casts(): array
    {
        return ['monto' => 'decimal:2', 'fecha_pago' => 'datetime', 'anulado_en' => 'datetime'];
    }

    public function membresia(): BelongsTo
    {
        return $this->belongsTo(Membresia::class, 'membresia_id');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }

    public function estadoPago(): BelongsTo
    {
        return $this->belongsTo(EstadoPago::class, 'estado_pago_id');
    }
}
