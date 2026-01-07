<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin QuickQ',
            'email' => 'admin@quickq.com',
            'password' => Hash::make('admin123'), // Password admin
            'role' => 'admin',
        ]);
    }
}