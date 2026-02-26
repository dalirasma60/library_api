<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name' . ($categoryId ? ",$categoryId" : '')
            ],
            'status' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام دسته‌بندی الزامی است.',
            'name.unique' => 'این نام قبلاً استفاده شده است.',
            'name.max' => 'نام دسته‌بندی نباید بیش از ۲۵۵ کاراکتر باشد.',
            'status.boolean' => 'وضعیت باید درست یا غلط باشد.',
        ];
    }
}
