<?php

namespace App\Http\Controllers\Loan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Loan\LoanRequest;
use App\Models\Loan\Loan;
use App\Http\Resources\Loan\LoanResource;
use App\Http\Resources\Loan\LoanReturnResource;


class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['lectures', 'member', 'staff', 'hall', 'loanStatus'])
                     ->latest()
                     ->get();

        return LoanResource::collection($loans);
    }

    public function store(LoanRequest $request)
    {
        $loanData = $request->except('lecture_ids'); 
        $loan = Loan::create($loanData);

        if ($request->has('lecture_ids')) {
            $loan->lectures()->sync($request->lecture_ids);
        }

        $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

        return new LoanResource($loan);
    }

    public function show(Loan $loan)
    {
        $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

        return new LoanResource($loan);
    }

    public function update(LoanRequest $request, Loan $loan)
    {
        $loanData = $request->except('lecture_ids');
        $loan->update($loanData);

        if ($request->has('lecture_ids')) {
            $loan->lectures()->sync($request->lecture_ids);
        }

        $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

        return new LoanResource($loan);
    }

public function returnLoan(Loan $loan)
{
    $now = now();

    $loan->returned_at = $now;
    $loan->loan_status_id = 2; // برگشت شده

    $dueDate = $loan->due_date;
    $daysLate = $now->diffInDays($dueDate, false); // مقدار منفی اگر زودتر برگشته باشه

    $fine = 0;
    if ($daysLate < 0) {
        $fine = abs($daysLate) * 1000; // 1000 تومن جریمه هر روز دیرکرد
    }

    // تبدیل اعشار به عدد صحیح
    $fine = intval($fine);
    $daysLateInt = $daysLate < 0 ? intval(abs($daysLate)) : 0;
 
    $loan->fine = $fine;
    $loan->save();

    $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

    return new LoanResource($loan);
}


    public function destroy(Loan $loan)
    {
        $loan->delete();

        return response()->json([
            'message' => 'Loan deleted successfully'
        ]);
    }

    public function changeStatus(LoanRequest $request, Loan $loan)
    {
        $loan->update([
            'loan_status_id' => $request->input('loan_status_id', $loan->loan_status_id)
        ]);

        $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

        return new LoanResource($loan);
    }

    public function trash()
    {
        $loans = Loan::onlyTrashed()->with(['lectures', 'member', 'staff', 'hall', 'loanStatus'])->get();

        return LoanResource::collection($loans);
    }

    public function restore($id)
    {
        $loan = Loan::onlyTrashed()->findOrFail($id);
        $loan->restore();
        $loan->load(['lectures', 'member', 'staff', 'hall', 'loanStatus']);

        return new LoanResource($loan);
    }

    public function forceDelete($id)
    {
        $loan = Loan::onlyTrashed()->findOrFail($id);
        $loan->forceDelete();

        return response()->json([
            'message' => 'Loan permanently deleted'
        ]);
    }
}
