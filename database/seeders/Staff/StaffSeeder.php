<?php

namespace Database\Seeders\Staff;

use App\Models\Staff\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffs = [
            [
                'first_name' => 'رضا',
                'last_name' => 'کاظمی',
                'user_name' => '1111111111',
                'mobile' => '09121112233',
                'address' => 'تهران، خیابان ولیعصر',
                'status' => 1,
            ],
            [
                'first_name' => 'فاطمه',
                'last_name' => 'سعیدی',
                'user_name' => '2222222222',
                'mobile' => '09123334455',
                'address' => 'اصفهان، خیابان چهارباغ',
                'status' => 1,
            ],
        ];

        foreach ($staffs as $staff) {
            Staff::create($staff);
        }
    }
}
