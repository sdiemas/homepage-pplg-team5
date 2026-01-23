<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(
        public ?string $role = null,
        public ?string $kelas = null,
        public ?string $search = null,
    ) {}

    public function query()
    {
        $q = User::query()->select('username', 'nama', 'kelas', 'role');

        if ($this->role)  $q->where('role', $this->role);
        if ($this->kelas) $q->where('kelas', $this->kelas);

        if ($this->search) {
            $s = trim($this->search);
            $q->where(function ($w) use ($s) {
                $w->where('nama', 'like', "{$s}%")
                  ->orWhere('username', 'like', "{$s}%")
                  ->orWhere('kelas', 'like', "{$s}%");
            });
        }

        return $q->latest(); // pastikan tabel punya created_at, kalau tidak ganti ->orderBy('username')
    }

    public function headings(): array
    {
        return ['username', 'nama', 'kelas', 'role'];
    }

    public function map($user): array
    {
        return [
            $user->username,
            $user->nama,
            $user->kelas,
            $user->role,
        ];
    }
}
