<?php

namespace App\Imports;

use App\Models\Staff;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StaffImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $inserted = 0;
        $updated  = 0;
        $skipped  = [];

        // ✅ kumpulin nip duplikat (buat ringkas)
        $duplicateNips = [];

        foreach ($rows as $i => $row) {
            $nip     = trim((string)($row['nip'] ?? ''));
            $nama    = trim((string)($row['nama'] ?? ''));
            $jabatan = trim((string)($row['jabatan'] ?? ''));

            // skip row kosong
            if ($nip === '' && $nama === '' && $jabatan === '') continue;

            // validasi minimal
            if ($nip === '' || $nama === '' || $jabatan === '') {
                $skipped[] = "Baris " . ($i + 2) . " diskip: nip/nama/jabatan wajib diisi.";
                continue;
            }

            $exists = Staff::where('nip', $nip)->exists();

            Staff::updateOrCreate(
                ['nip' => $nip],
                [
                    'name'     => $nama,
                    'position' => $jabatan,
                ]
            );

            if ($exists) {
                $updated++;
                $duplicateNips[] = $nip;
            } else {
                $inserted++;
            }
        }

        // ✅ notif errors (tetap detail aman)
        if (!empty($skipped)) {
            Session::flash('import_errors', $skipped);
        }

        // ✅ notif duplicate dibuat ringkas
        if ($updated > 0) {
            // tampilkan max 3 contoh nip saja
            $examples = array_slice(array_values(array_unique($duplicateNips)), 0, 3);

            Session::flash('import_duplicates_count', $updated);
            Session::flash('import_duplicates_examples', $examples);
        }

        Session::flash(
            'success',
            "Import selesai. Ditambahkan: $inserted, Diupdate: $updated, Diskip: " . count($skipped)
        );
    }
}
