<?php

namespace Database\Seeders\Hall;

use App\Models\Hall\Hall;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hallNames = [
            'سالن 1',
            'سالن 2',
            'سالن 3'
        ];

        foreach ($hallNames as $name) {
            Hall::create(['name' => $name]);
        }
    }
}
