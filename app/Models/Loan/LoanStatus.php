<?php

namespace App\Models\Loan;

use Illuminate\Database\Eloquent\Model;

class LoanStatus extends Model
{
    protected $table = 'loan_statuses';

    protected $guarded = ['id'];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'loan_status_id');
    }
}
