<?php 

namespace App\Models\Loan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Lecture\Lecture;
use App\Models\Member\Member;
use App\Models\Staff\Staff;
use App\Models\Hall\Hall;
use App\Models\Loan\LoanStatus;

class Loan extends Model
{
    use SoftDeletes;

    protected $table = 'loans';

    protected $guarded = ['id'];

    public function lectures()
    {
        return $this->belongsToMany(Lecture::class, 'lecture_loan', 'loan_id', 'lecture_id')->withTimestamps();
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function loanStatus()
    {
        return $this->belongsTo(LoanStatus::class, 'loan_status_id');
    }
}

