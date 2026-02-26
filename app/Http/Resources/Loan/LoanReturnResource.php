<?php

namespace App\Http\Resources\Loan;

use Illuminate\Http\Resources\Json\JsonResource;

class LoanReturnResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'loan_status' => [
                'id' => $this->loan_status_id,
                'title' => $this->loanStatus->title,
            ],
            'returned_at' => $this->returned_at,
            'fine' => intval($this->fine),
            'days_late' => $this->returned_at && $this->due_date
                ? intval(max(0, $this->returned_at->diffInDays($this->due_date, false) * -1))
                : 0,

        ];
    }
}
