<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\ProyekPengaturan;

class ProyekController extends Controller
{
    public function index()
    {
        $proyeks = Proyek::public()
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $pengaturan = ProyekPengaturan::first();

        return view('proyek.index', compact('proyeks', 'pengaturan'));
    }

    public function show(Proyek $proyek)
    {
        // Guard: public hanya boleh lihat yang diterima + published
        if (!($proyek->status === 'diterima' && (bool) $proyek->is_published)) {
            abort(404);
        }

        // Ambil nama depan siswa (buat judul "oleh Alfin")
        $firstName = trim((string) ($proyek->nama_siswa ?? ''));
        $firstName = $firstName !== '' ? explode(' ', $firstName)[0] : 'Siswa';

        // 1) Coba ambil proyek lain milik siswa ini dulu (prioritas)
        // Prefer pakai user_id kalau ada, fallback ke nama_siswa jika user_id kosong.
        $mineQuery = Proyek::public()
            ->where('id', '!=', $proyek->id);

        if (!empty($proyek->user_id)) {
            $mineQuery->where('user_id', $proyek->user_id);
        } else {
            $mineQuery->where('nama_siswa', $proyek->nama_siswa);
        }

        $mine = $mineQuery
            ->latest()
            ->take(6)
            ->get();

        // 2) Kalau tidak ada proyek lain dari siswa tsb → ambil random max 1 bulan terakhir
        if ($mine->isEmpty()) {
            $relatedProyeks = Proyek::public()
                ->where('id', '!=', $proyek->id)
                ->where('created_at', '>=', now()->subMonth())
                ->inRandomOrder()
                ->take(6)
                ->get();

            $relatedTitle = 'Rekomendasi Proyek (Terbaru 1 Bulan)';
        } else {
            $relatedProyeks = $mine;
            $relatedTitle   = "Proyek lainnya oleh {$firstName}";
        }

        return view('proyek.show', compact('proyek', 'relatedProyeks', 'relatedTitle', 'firstName'));
    }
}
