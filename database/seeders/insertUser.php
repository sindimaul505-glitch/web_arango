<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class insertUser extends Seeder
{
    public function run(): void
    {
        // Buat user member1 hanya jika belum ada
        User::firstOrCreate(
            ['email' => 'member1@gmail.com'], // cek email dulu
            [
                'name' => 'Member1',
                'password' => Hash::make('member'), // password hashed
                'role' => 'member',
            ]
        );

        // Contoh tambahan member lain
        User::firstOrCreate(
            ['email' => 'member2@gmail.com'],
            [
                'name' => 'Member2',
                'password' => Hash::make('member'),
                'role' => 'member',
            ]
        );
    }
}
