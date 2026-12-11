<?php

namespace App\Http\Requests\Pago;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['membresia_id' => ['required', 'integer', Rule::exists('membresias', 'id')->whereNull('deleted_at')], 'metodo_pago_id' => ['required', 'integer', Rule::exists('metodos_pago', 'id')->whereNull('deleted_at')], 'monto' => ['required', 'numeric', 'gt:0'], 'referencia' => ['nullable', 'string', 'max:100']];
    }
}
