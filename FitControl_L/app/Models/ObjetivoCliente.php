<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjetivoCliente extends ModelBase
{
    protected $table = 'objetivos_cliente';

    protected $fillable = ['cliente_id', 'tipo', 'peso_meta', 'fecha_meta', 'notas'];

    protected function casts(): array
    {
        return ['peso_meta' => 'decimal:2', 'fecha_meta' => 'date'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
