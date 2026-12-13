<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'login' => ['nullable', 'string', 'max:255', 'required_without:username'],
            // Se conserva el campo para la API y compatibilidad con clientes existentes.
            'username' => ['nullable', 'string', 'max:255', 'required_without:login'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ];
    }
}
