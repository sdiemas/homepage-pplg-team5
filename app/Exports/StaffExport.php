<?php

namespace App\Exports;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StaffExport implements FromQuery, WithHeadings, WithMapping
{
    protected ?string $q;

    public function __construct(?string $q = null)
    {
        $this->q = $q ? trim($q) : null;
    }

    public function query()
    {
        return Staff::query()
            ->when($this->q, function (Builder $query) {
                $q = $this->q;

                $query->where(function ($q2) use ($q) {
                    // ✅ search by nip / name / position
                    $q2->where('nip', 'like', "{$q}%")
                       ->orWhere('name', 'like', "{$q}%")
                       ->orWhere('position', 'like', "{$q}%");
                });
            })
            ->orderBy('name');
    }

    public function headings(): array
    {
        // ✅ header harus sama dengan import
        return [
            'nip',
            'nama',
            'jabatan',
        ];
    }

    public function map($staff): array
    {
        return [
            (string) $staff->nip,
            (string) $staff->name,
            (string) $staff->position,
        ];
    }
}
