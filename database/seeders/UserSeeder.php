<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator',
                'email' => 'admin@pplg.test',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'kelas' => null,
            ]
        );

        // Siswa
        User::updateOrCreate(
            ['username' => 'siswa'],
            [
                'nama' => 'Siswa PPLG',
                'email' => 'siswa@pplg.com',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
                'kelas' => 'XII PPLG 2',
            ]
        );
    }
}