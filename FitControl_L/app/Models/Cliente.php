<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cliente extends ModelBase
{
    protected $table = 'clientes';

    protected $fillable = ['user_id', 'numero_socio', 'nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento'];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class, 'cliente_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'cliente_id');
    }

    public function rutinas(): HasMany
    {
        return $this->hasMany(Rutina::class, 'cliente_id');
    }

    public function entrenadores(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'entrenador_cliente', 'cliente_id', 'entrenador_id');
    }

    public function objetivo(): HasOne
    {
        return $this->hasOne(ObjetivoCliente::class, 'cliente_id');
    }

    public function progresos(): HasMany
    {
        return $this->hasMany(ProgresoCliente::class, 'cliente_id')->orderByDesc('fecha');
    }

    public function notasEntrenador(): HasMany
    {
        return $this->hasMany(NotaEntrenador::class, 'cliente_id')->latest();
    }
    public function tarjeta(): HasOne { return $this->hasOne(TarjetaCliente::class, 'cliente_id'); }
}
