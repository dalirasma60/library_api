<?php

namespace App\Http\Resources\Loan;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Lecture\LectureResource;
use App\Http\Resources\Member\MemberResource;
use App\Http\Resources\Staff\StaffResource;
use App\Http\Resources\Hall\HallResource;
use App\Http\Resources\Loan\LoanStatusResource;

class LoanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'lectures' => LectureResource::collection($this->whenLoaded('lectures')),
            'member' => new MemberResource($this->whenLoaded('member')),
            'staff' => new StaffResource($this->whenLoaded('staff')),
            'hall' => new HallResource($this->whenLoaded('hall')),
            'loan_status' => new LoanStatusResource($this->whenLoaded('loanStatus')),
            'due_date' => $this->due_date,
            'returned_at' => $this->returned_at,
            'fine' => intval($this->fine ?? 0),
            'created_at' => $this->created_at,
        ];
    }
}
