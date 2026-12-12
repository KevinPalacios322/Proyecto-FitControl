<?php

namespace App\Http\Requests\Asistencia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['cliente_id' => ['required', 'integer', Rule::exists('clientes', 'id')->whereNull('deleted_at')], 'membresia_id' => ['required', 'integer', Rule::exists('membresias', 'id')->whereNull('deleted_at')], 'metodo_registro' => ['required', Rule::in(['manual', 'numero_socio'])], 'observaciones' => ['nullable', 'string', 'max:1000']];
    }
}
