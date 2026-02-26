<?php

namespace App\Http\Requests\Hall;

use Illuminate\Foundation\Http\FormRequest;

class HallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hallId = $this->route('hall');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:halls,name' . ($hallId ? ",$hallId" : ''),
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام سالن الزامی است.',
            'name.unique' => 'این نام سالن قبلاً استفاده شده است.',
            'name.max' => 'نام سالن نباید بیش از ۲۵۵ کاراکتر باشد.',
            'status.boolean' => 'وضعیت باید صحیح یا غلط باشد.',
        ];
    }
}
