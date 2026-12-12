<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaEntrenador extends ModelBase
{
    protected $table = 'notas_entrenador';

    protected $fillable = ['cliente_id', 'entrenador_id', 'contenido'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entrenador_id');
    }
}
