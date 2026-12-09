<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PromocionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $r = $this->isMethod('POST') ? 'required' : 'sometimes|required';

        return [
            'titulo' => $r.'|min:3|max:150',
            'texto'  => $r.'|min:3',
            'fecha'  => $r.'|date_format:Y-m-d',
        ];
    }
}