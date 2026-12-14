<?php

namespace App\Http\Requests\Ejercicio;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEjercicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:30', 'unique:ejercicios,codigo'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'instrucciones' => ['required', 'string', 'max:5000'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'grupo_muscular_id' => ['required', 'integer', Rule::exists('grupos_musculares', 'id')->where('activo', true)->whereNull('deleted_at')],
            'estado_ejercicio_id' => ['required', 'integer', Rule::exists('estados_ejercicio', 'id')->whereNull('deleted_at')],
            'equipamientos' => ['required', 'array', 'min:1'],
            'equipamientos.*' => ['required', 'integer', 'distinct', Rule::exists('equipamientos', 'id')->where('activo', true)->whereNull('deleted_at')],
        ];
    }
}
