<?php

namespace Database\Seeders\Member;

use App\Models\Member\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'first_name' => 'علی',
                'last_name' => 'رضایی',
                'user_name' => '1234567890',
                'mobile' => '09121234567',
                'address' => 'تهران، خیابان آزادی',
            ],
            [
                'first_name' => 'مریم',
                'last_name' => 'احمدی',
                'user_name' => '0987654321',
                'mobile' => '09129876543',
                'address' => 'مشهد، خیابان امام رضا',
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
