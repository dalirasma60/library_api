<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loan_statuses')->insert([
            [
                'title' => 'درب دست امانت',
                'created_at' => now(),
            ],
            [
                'title' => 'برگشت شده',
                'created_at' => now(),
            ],
            [
                'title' => 'معوق',
                'created_at' => now(),
            ],
        ]);
    }
}
