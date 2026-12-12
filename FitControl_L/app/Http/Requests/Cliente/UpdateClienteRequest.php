<?php

namespace App\Http\Requests\Cliente;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cliente = $this->route('cliente');

        return [
            'estado_cliente_id' => ['required', 'integer', Rule::exists('estados_cliente', 'id')->whereNull('deleted_at')],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'documento_identidad' => ['required', 'string', 'max:30', Rule::unique('clientes', 'documento_identidad')->ignore($cliente->id)],
            'telefono' => ['required', 'string', 'max:25'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('clientes', 'correo')->ignore($cliente->id), Rule::unique('users', 'email')->ignore($cliente->user_id)],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'username' => ['required', 'string', 'min:4', 'max:100', Rule::unique('users', 'username')->ignore($cliente->user_id)],
            'password' => ['nullable', 'string', 'min:8', 'max:255', 'confirmed'],
        ];
    }
}
