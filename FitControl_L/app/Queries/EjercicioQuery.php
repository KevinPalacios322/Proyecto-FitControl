<?php

namespace App\Queries;

use App\Models\Ejercicio;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EjercicioQuery
{
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return Ejercicio::query()->with(['grupoMuscular', 'estadoEjercicio', 'equipamientos'])
            ->when($filtros['q'] ?? null, function ($query, string $busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%");
                });
            })
            ->when($filtros['grupo_muscular_id'] ?? null, fn ($query, $grupo) => $query->where('grupo_muscular_id', $grupo))
            ->when($filtros['estado_ejercicio_id'] ?? null, fn ($query, $estado) => $query->where('estado_ejercicio_id', $estado))
            ->when($filtros['equipamiento_id'] ?? null, fn ($query, $equipamiento) => $query->whereHas('equipamientos', fn ($relacion) => $relacion->where('equipamientos.id', $equipamiento)))
            ->orderBy('nombre')
            ->paginate($filtros['per_page'] ?? 15)->withQueryString();
    }
}
