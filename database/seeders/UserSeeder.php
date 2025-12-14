<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'nip' => '123456',
            'role' => 'admin',
            'jabatan' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'hrd',
            'email' => 'hrd@gmail.com',
            'password' => Hash::make('password123'),
            'nip' => '123456',
            'role' => 'hrd',
            'jabatan' => 'hrd',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'karyawan',
            'email' => 'karyawan@gmail.com',
            'password' => Hash::make('password123'),
            'nip' => '123456',
            'role' => 'karyawan',
            'jabatan' => 'karyawan',
            'status' => 'active',
        ]);
    }
}
