<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Akun Admin (Developer)
        User::create([
            'name' => 'Developer Admin',
            'email' => 'admin@gmail.com', // Email login kamu
            'password' => Hash::make('password123'), // Password login kamu
            'role' => 'admin',
        ]);

        // Opsional: Bikin 1 user tenant dummy buat ngetes nanti
        // User::create([
        //     'name' => 'Tenant Contoh',
        //     'email' => 'tenant@gmail.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'tenant',
        // ]);
    }
}