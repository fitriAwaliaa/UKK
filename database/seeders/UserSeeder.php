<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
    if (!User::where('email', 'admin@gmail.com')->exists()) {
    User::create([
        'nama' => 'Admin',
        'username' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('admin123'), 
        'role' => 'admin',
    ]);
}

        // Petugas
        User::updateOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'nama' => 'Petugas',
                'username' => 'Petugas',
                'password' => bcrypt('petugas123'),
                'role' => 'petugas'
            ]
        );

        // Peminjam
        User::updateOrCreate(
            ['email' => 'Peminjam@gmail.com'],
            [
                'nama' => 'Peminjam',
                'username' => 'Peminjam',
                'password' => bcrypt('Peminjam123'),
                'role' => 'peminjam'
            ]
        );
    }
}