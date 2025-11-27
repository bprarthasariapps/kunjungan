<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // ===== Data hasil import dari Excel =====
            ['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@gmail.com', 'password' => '4567', 'role' => 'admin', 'cabang' => 'none'],
            ['name' => 'Register', 'username' => 'register', 'email' => 'register@gmail.com', 'password' => '1234', 'role' => 'register', 'cabang' => 'pusat'],
        ];

        foreach ($users as $data) {
            User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => strtolower($data['role']),
                'cabang' => $data['cabang'] === 'Tidak Ada (admin)' ? 'none' : strtolower($data['cabang']),
            ]);
        }
    }
}
