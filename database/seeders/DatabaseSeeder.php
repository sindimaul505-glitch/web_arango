<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin & Member
        User::create([
            'name' => 'Admin Arango',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Budi Member',
            'email' => 'member@gmail.com',
            'password' => Hash::make('member123'),
            'role' => 'member'
        ]);

        // 2. Buat Kategori (PASTIKAN ID-nya urut 1, 2, 3, 4)
        Category::create(['category_name' => 'Nasi & Hidangan Utama']); // ID 1
        Category::create(['category_name' => 'Aneka Sate (Grill)']);    // ID 2
        Category::create(['category_name' => 'Bacem & Gorengan']);      // ID 3
        Category::create(['category_name' => 'Minuman Signature']);     // ID 4

        // 3. Panggil ProductSeeder yang isinya banyak tadi
        $this->call(ProductSeeder::class);
    }
}