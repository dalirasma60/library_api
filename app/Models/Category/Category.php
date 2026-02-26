<?php

namespace App\Models\Category;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Lecture\Lecture;

class Category extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function lectures()
    {
        return $this->belongsToMany(Lecture::class);
    }
}
