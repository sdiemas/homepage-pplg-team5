<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $query = Proyek::query();

        if ($request->filled('status') && in_array($request->status, ['pending','diterima','ditolak'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "{$search}%")
                  ->orWhere('judul', 'like', "{$search}%")
                  ->orWhere('kelas', 'like', "{$search}%")
                  ->orWhere('nis', 'like', "{$search}%");
            });
        }

        $proyeks = $query->latest()->paginate(12)->withQueryString();

        return view('admin.proyek.index', compact('proyeks'));
    }

    public function approve(Proyek $proyek)
    {
        $proyek->update([
            'status'       => 'diterima',
            'is_published' => 1,
        ]);

        return back()->with('success', 'Proyek berhasil disetujui.');
    }

    public function reject(Proyek $proyek)
    {
        $proyek->update([
            'status'       => 'ditolak',
            'is_published' => 0,
        ]);

        return back()->with('success', 'Proyek berhasil ditolak.');
    }
}
