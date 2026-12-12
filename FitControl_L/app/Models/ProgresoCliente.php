<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresoCliente extends ModelBase
{
    protected $table = 'progresos_cliente';

    protected $fillable = ['cliente_id', 'fecha', 'peso', 'cintura', 'pecho', 'brazo', 'pierna', 'observaciones'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'peso' => 'decimal:2', 'cintura' => 'decimal:2', 'pecho' => 'decimal:2', 'brazo' => 'decimal:2', 'pierna' => 'decimal:2'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
