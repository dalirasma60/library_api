<?php

namespace Database\Seeders\Storage;

use App\Models\Storage\Storage;
use Illuminate\Database\Seeder;

class StorageSeeder extends Seeder
{
    public function run(): void
    {
        $storages = [
            ['name' => 'مخزن مرکزی'],
            ['name' => 'مخزن فرعی'],
            ['name' => 'مخزن دیجیتال']
        ];

        foreach ($storages as $storage) {
            Storage::create($storage);
        }
    }
}
