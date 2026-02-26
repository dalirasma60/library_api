<?php

namespace App\Http\Requests\Loan;

use Illuminate\Foundation\Http\FormRequest;

class LoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lecture_ids' => 'required|array',
            'lecture_ids.*' => 'exists:lectures,id',
            'member_id' => 'required|exists:members,id',
            'staff_id' => 'required|exists:staffs,id',
            'hall_id' => 'nullable|exists:halls,id',
            'due_date' => 'required|date|after_or_equal:today',
            'returned_at' => 'nullable|date|after_or_equal:created_at',
            'loan_status_id' => 'required|exists:loan_statuses,id',
            'fine' => 'nullable|integer|min:0',
        ];
    }
}
