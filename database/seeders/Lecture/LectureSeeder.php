<?php

namespace Database\Seeders\Lecture;

use App\Models\Lecture\Lecture;
use Illuminate\Database\Seeder;

class LectureSeeder extends Seeder
{
    public function run(): void
    {
        $lectures = [
            [
                'name' => 'َشاهنامه',
                'author' => 'فردوسی',
                'storage_id' => 1,
            ],
            [
                'name' => 'دیوان حافظ',
                'author' => 'حافظ',
                'storage_id' => 1,
            ],
        ];

        foreach ($lectures as $lecture) {
            Lecture::create($lecture);
        }
    }
}
