<?php

namespace App\Models\Storage;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Hall\Hall;
use App\Models\Book\Book;
use App\Models\Lecture\Lecture;

class Storage extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];


    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class);
    }
}
