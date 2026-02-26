<?php

namespace App\Models\Lecture;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category\Category;
use App\Models\Storage\Storage;
use App\Models\Loan\Loan;


class Lecture extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function storage()
    {
        return $this->belongsTo(Storage::class);
    }

    public function loans()
    {
        return $this->belongsToMany(Loan::class, 'lecture_loan', 'lecture_id', 'loan_id')->withTimestamps();
    }
}
