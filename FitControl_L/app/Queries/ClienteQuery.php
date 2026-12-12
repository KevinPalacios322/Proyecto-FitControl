<?php

namespace App\Queries;

use App\Models\Cliente;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClienteQuery
{
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return Cliente::query()
            ->when($filtros['q'] ?? null, function ($query, string $busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('numero_socio', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('apellido', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('apellido')->orderBy('nombre')
            ->paginate($filtros['per_page'] ?? 15)->withQueryString();
    }
}
