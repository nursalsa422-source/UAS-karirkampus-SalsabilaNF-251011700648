<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Perusahaan',
            'email' => 'perusahaan@test.com',
            'password' => Hash::make('password'),
            'role' => 'perusahaan',
        ]);

        User::create([
            'name' => 'Pelamar',
            'email' => 'pelamar@test.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar',
        ]);
    }
}