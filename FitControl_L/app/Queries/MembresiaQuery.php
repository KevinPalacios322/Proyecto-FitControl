<?php

namespace App\Queries;

use App\Models\Membresia;

class MembresiaQuery
{
    public function paginar(array $filtros)
    {
        return Membresia::with(['cliente', 'tipoMembresia', 'estadoMembresia'])->when($filtros['q'] ?? null, function ($q, $v) {
            $q->where('codigo', 'like', "%{$v}%")->orWhereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$v}%")->orWhere('apellido', 'like', "%{$v}%"));
        })->when($filtros['estado_membresia_id'] ?? null, fn ($q, $v) => $q->where('estado_membresia_id', $v))->when($filtros['tipo_membresia_id'] ?? null, fn ($q, $v) => $q->where('tipo_membresia_id', $v))->when($filtros['fecha_desde'] ?? null, fn ($q, $v) => $q->whereDate('fecha_inicio', '>=', $v))->when($filtros['fecha_hasta'] ?? null, fn ($q, $v) => $q->whereDate('fecha_fin', '<=', $v))->paginate($filtros['per_page'] ?? 15)->withQueryString();
    }
}
