<?php

namespace App\Http\Controllers\Loan;

use App\Http\Controllers\Controller;
use App\Models\Loan\LoanStatus;
use App\Http\Resources\Loan\LoanStatusResource;

class LoanStatusController extends Controller
{
    public function index()
    {
        $statuses = LoanStatus::all();
        return LoanStatusResource::collection($statuses);
    }
}
