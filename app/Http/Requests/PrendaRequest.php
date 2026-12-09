<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $r = $this->isMethod('POST') ? 'required' : 'sometimes|required';

        return [
            'sku'       => [...explode('|', $r), 'max:30', Rule::unique('prendas', 'sku')->ignore($this->route('prenda'))],
            'nombre'    => $r.'|min:3|max:150',
            'categoria' => $r.'|min:3|max:80',
            'talla'     => $r.'|max:10',
            'color'     => $r.'|max:40',
            'precio'    => $r.'|numeric|min:0',
            'stock'     => $r.'|integer|min:0',
        ];
    }
}