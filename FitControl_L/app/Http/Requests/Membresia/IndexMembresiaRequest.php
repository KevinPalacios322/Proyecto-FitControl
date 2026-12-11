<?php

namespace App\Http\Requests\Membresia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexMembresiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:100'], 'estado_membresia_id' => ['nullable', 'integer', Rule::exists('estados_membresia', 'id')->whereNull('deleted_at')], 'tipo_membresia_id' => ['nullable', 'integer', Rule::exists('tipos_membresia', 'id')->whereNull('deleted_at')], 'fecha_desde' => ['nullable', 'date'], 'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'], 'per_page' => ['nullable', 'integer', Rule::in([10, 15, 25, 50])]];
    }
}
