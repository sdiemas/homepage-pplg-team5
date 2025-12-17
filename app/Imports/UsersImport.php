<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
     * Struktur kolom di Excel (heading):
     * username | nama | kelas | password | role
     */
    public function model(array $row)
    {
        $username = trim($row['username'] ?? '');
        if ($username === '') {
            return null; // skip baris kosong
        }

        $role = strtolower(trim($row['role'] ?? 'siswa'));
        $role = in_array($role, ['admin', 'siswa']) ? $role : 'siswa';

        $kelas = $row['kelas'] ?? null;
        if ($role === 'admin') {
            $kelas = null;
        }

        $payload = [
            'nama'  => $row['nama'] ?? null,
            'kelas' => $kelas,
            'role'  => $role,
        ];

        $passwordRaw = $row['password'] ?? null;

        $user = User::where('username', $username)->first();

        if ($user) {
            // update: jangan timpa kolom jadi null
            $payload = array_filter($payload, fn($v) => $v !== null);

            // update password hanya kalau diisi
            if (!empty($passwordRaw)) {
                $payload['password'] = Hash::make($passwordRaw);
            }

            $user->update($payload);
            return $user;
        }

        // create baru
        $payload['username'] = $username;
        $payload['password'] = Hash::make(!empty($passwordRaw) ? $passwordRaw : '12345678');

        return new User($payload);
    }
}
