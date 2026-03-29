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
        // Admin
        User::create([
            'name' => 'Admin Staff',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User Biasa (Siswa)
        User::create([
            'name' => 'Siswa Budi',
            'email' => 'siswa@sekolah.id',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
