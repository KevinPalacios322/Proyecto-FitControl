<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    public const ADMIN = 'admin';
    public const ENTRENADOR = 'entrenador';
    public const RECEPCIONISTA = 'recepcionista';
    public const CLIENTE = 'cliente';

    protected $table = 'roles';

    protected $fillable = ['codigo', 'nombre'];

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
