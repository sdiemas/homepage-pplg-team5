<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    /**
     * Struktur kolom Excel (heading):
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

        $passwordRaw = $row['password'] ?? null;

        // Baris yang duplikat akan "failure" karena unique() -> otomatis diskip, bukan update.
        return new User([
            'username' => $username,
            'nama'     => $row['nama'] ?? null,
            'kelas'    => $kelas,
            'role'     => $role,
            'password' => Hash::make(!empty($passwordRaw) ? $passwordRaw : '12345678'),
        ]);
    }

    public function rules(): array
    {
        return [
            '*.username' => [
                'required',
                Rule::unique('users', 'username'), // ✅ duplikat -> failure -> diskip
            ],
            '*.nama' => ['required'],
            '*.role' => ['nullable', Rule::in(['admin', 'siswa'])],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            '*.username.required' => 'Username wajib diisi',
            '*.username.unique'   => 'Data sudah ada (username sudah terdaftar) — diskip',
            '*.nama.required'     => 'Nama wajib diisi',
            '*.role.in'           => 'Role harus admin atau siswa',
        ];
    }
}
