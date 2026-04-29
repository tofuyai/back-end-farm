<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Farm',
            'email' => 'admin@farm.com',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'phone' => '08123456789',
        ]);

        User::create([
            'name' => 'Karyawan 1',
            'email' => 'karyawan1@farm.com',
            'password' => Hash::make('password'),
            'role' => UserRole::KARYAWAN,
            'phone' => '08123456788',
        ]);
    }
}
