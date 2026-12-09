<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DevolucionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'             => 'required|array|min:1',
            'items.*.prenda_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('detalle_ventas', 'prenda_id')
                    ->where('venta_id', $this->route('venta')->id),
            ],
            'items.*.cantidad'  => 'required|integer|min:1',
            'observaciones'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.prenda_id.exists' => 'La prenda no pertenece a esta venta.',
        ];
    }
}