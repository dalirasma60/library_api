<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            '$user_name' => 'required|string|size:10|unique:staff,user_name,' . $this->id,
            'mobile'     => 'required|string|regex:/^09[0-9]{9}$/',
            'address'    => 'nullable|string',
            'status'     => 'nullable|boolean',
        ];
    }
}
