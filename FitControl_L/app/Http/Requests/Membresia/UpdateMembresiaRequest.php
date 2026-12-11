<?php

namespace App\Http\Requests\Membresia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMembresiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'tipo_membresia_id' => ['required', 'integer', Rule::exists('tipos_membresia', 'id')->whereNull('deleted_at')],
            'fecha_inicio' => ['required', 'date'],
            'precio_contratado' => ['nullable', 'numeric', 'gt:0'],
        ];
    }
}
