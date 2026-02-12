<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
        'name'     => 'Admin Ganteng',
        'email'    => 'admin@test.com',
        'password' => bcrypt('password123'), // Ini kuncinya biar gak error bcrypt!
        'role'     => 'superadmin',
    ]);

    // Buat Guru
    \App\Models\User::create([
        'name'     => 'Pak Guru',
        'email'    => 'guru@test.com',
        'password' => bcrypt('password123'),
        'role'     => 'guru',
    ]);

    // Buat Siswa
    \App\Models\User::create([
        'name'     => 'Siswa Rajin',
        'email'    => 'siswa@test.com',
        'password' => bcrypt('password123'),
        'role'     => 'siswa',
    ]);
    }
}
