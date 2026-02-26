<?php

namespace App\Http\Requests\Lecture;

use Illuminate\Foundation\Http\FormRequest;

class LectureRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'storage_id' => 'required|exists:storages,id',
            'category_ids' => 'array',
            'category_ids.*' => 'exists:categories,id',
        ];
    }
}
