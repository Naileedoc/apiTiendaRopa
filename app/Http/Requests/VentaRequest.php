<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'        => 'required|integer|exists:clientes,id',
            'fecha'             => 'required|date_format:Y-m-d',
            'items'             => 'required|array|min:1',
            'items.*.prenda_id' => ['required', 'integer', 'distinct', Rule::exists('prendas', 'id')],
            'items.*.cantidad'  => 'required|integer|min:1',
        ];
    }
}
