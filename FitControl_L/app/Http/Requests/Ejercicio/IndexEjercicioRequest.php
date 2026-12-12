<?php

namespace App\Http\Requests\Ejercicio;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexEjercicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'grupo_muscular_id' => ['nullable', 'integer', Rule::exists('grupos_musculares', 'id')->whereNull('deleted_at')],
            'equipamiento_id' => ['nullable', 'integer', Rule::exists('equipamientos', 'id')->whereNull('deleted_at')],
            'estado_ejercicio_id' => ['nullable', 'integer', Rule::exists('estados_ejercicio', 'id')->whereNull('deleted_at')],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', Rule::in([10, 15, 25, 50])],
        ];
    }
}
