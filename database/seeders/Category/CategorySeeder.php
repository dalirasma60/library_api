<?php

namespace Database\Seeders\Category;

use App\Models\Category\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categoryNames = [
            'اشپزی',
            'ورزشی',
            'اجتماعی'
        ];

        foreach ($categoryNames as $name) {
            Category::create(['name' => $name]);
        }
    }
}
