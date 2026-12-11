<?php

namespace App\Http\Requests\Cliente;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estado_cliente_id' => ['required', 'integer', Rule::exists('estados_cliente', 'id')->whereNull('deleted_at')],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'documento_identidad' => ['required', 'string', 'max:30', 'unique:clientes,documento_identidad'],
            'telefono' => ['required', 'string', 'max:25'],
            'correo' => ['nullable', 'email', 'max:255'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
