<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaEntrenador extends ModelBase
{
    protected $table = 'notas_entrenador';

    protected $fillable = ['cliente_id', 'rutina_id', 'entrenador_id', 'contenido', 'leida_en'];

    protected function casts(): array
    {
        return ['leida_en' => 'datetime'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entrenador_id');
    }

    public function rutina(): BelongsTo
    {
        return $this->belongsTo(Rutina::class, 'rutina_id');
    }
}
