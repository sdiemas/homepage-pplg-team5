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
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'kelas' => null,
                'is_default_password' => 1,
            ]
        );

        // Siswa
        $siswas = [
            ['username' => '2324001', 'nama' => 'Dimas', 'kelas' => 'XI RPL 1', 'password' => '1'],
            ['username' => '2324002', 'nama' => 'Yoga', 'password' => '2'],
            ['username' => '2324003', 'nama' => 'Salsabila', 'password' => '3'],
            ['username' => '2324004', 'nama' => 'Alfin', 'password' => '4'],
            ['username' => '2324005', 'nama' => 'Wulan', 'password' => '5'],
            ['username' => '2324006', 'nama' => 'Alis', 'password' => '6'],
            ['username' => '2324007', 'nama' => 'Budi', 'password' => '7'],
            ['username' => '2324008', 'nama' => 'Citra', 'password' => '8'],
        ];

        foreach ($siswas as $siswa) {
            User::updateOrCreate(
                ['username' => $siswa['username']],
                [
                    'nama' => $siswa['nama'],
                    'password' => Hash::make($siswa['password']),
                    'role' => 'siswa',
                    'kelas' => null,
                    'is_default_password' => 1,
                ]
            );
        }
    }
}