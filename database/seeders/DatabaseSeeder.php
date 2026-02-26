<?php

namespace Database\Seeders;

use Database\Seeders\Lecture\LectureSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\Hall\HallSeeder;
use Database\Seeders\Storage\StorageSeeder;
use Database\Seeders\Category\CategorySeeder;
use Database\Seeders\Member\MemberSeeder;
use Database\Seeders\Staff\StaffSeeder;
use Database\Seeders\LoanStatusSeeder;




class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HallSeeder::class,
            StorageSeeder::class,
            CategorySeeder::class,
            MemberSeeder::class,
            StaffSeeder::class,
            LectureSeeder::class,
            LoanStatusSeeder::class,

        ]);
    }
}
