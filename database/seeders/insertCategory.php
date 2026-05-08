<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class InsertCategory extends Seeder
{
    public function run(): void
    {
        // ID 1
        Category::create([
            'category_name' => 'Nasi'
        ]);

        // ID 2
        Category::create([
            'category_name' => 'Sate'
        ]);

        // ID 3
        Category::create([
            'category_name' => 'Gorengan Bacem'
        ]);

        // ID 4
        Category::create([
            'category_name' => 'Minuman'
        ]);
    }
}