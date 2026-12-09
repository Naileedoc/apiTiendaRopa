<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $r = $this->isMethod('POST') ? 'required' : 'sometimes|required';

        return [
            'nombre'   => $r.'|min:3|max:150',
            'correo'   => [...explode('|', $r), 'email', 'max:150', Rule::unique('clientes', 'correo')->ignore($this->route('cliente'))],
            'telefono' => 'nullable|string|max:20',
        ];
    }
}