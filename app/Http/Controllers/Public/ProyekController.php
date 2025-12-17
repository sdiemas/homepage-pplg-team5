<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\ProyekPengaturan;

class ProyekController extends Controller
{
    public function index()
    {
        // ✅ tampilkan hanya proyek yang sudah diterima dan dipublish
        $proyeks = Proyek::public()
            ->latest()
            ->paginate(9);

        $pengaturan = ProyekPengaturan::first();

        return view('proyek.index', compact('proyeks', 'pengaturan'));
    }

    public function show(Proyek $proyek)
    {
        // ✅ kunci akses (pending/ditolak tidak bisa dibuka via URL)
        if (!($proyek->status === 'diterima' && (bool) $proyek->is_published)) {
            abort(404);
        }

        return view('proyek.show', compact('proyek'));
    }
}
