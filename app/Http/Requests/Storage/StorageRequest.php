<?php

namespace App\Http\Requests\Storage;

use Illuminate\Foundation\Http\FormRequest;

class StorageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $storageId = $this->route('storage');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:storages,name' . ($storageId ? ",$storageId" : ''),
            ],
            'hall_id' => [
                'required',
                'exists:halls,id',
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
            'name.required' => 'نام مخزن الزامی است.',
            'name.unique' => 'این نام مخزن قبلاً استفاده شده است.',
            'name.max' => 'نام مخزن نباید بیش از ۲۵۵ کاراکتر باشد.',
            'hall_id.required' => 'لطفاً سالن مربوط به مخزن را انتخاب کنید.',
            'hall_id.exists' => 'سالن انتخاب شده معتبر نیست.',
            'status.boolean' => 'وضعیت باید صحیح یا غلط باشد.',
        ];
    }
}
