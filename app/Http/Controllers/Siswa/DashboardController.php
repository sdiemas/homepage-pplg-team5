<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Proyek;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalProyek = Proyek::where('user_id', $userId)->count();
        $menunggu    = Proyek::where('user_id', $userId)->where('status', 'pending')->count();
        $disetujui   = Proyek::where('user_id', $userId)->where('status', 'diterima')->count();
        $ditolak     = Proyek::where('user_id', $userId)->where('status', 'ditolak')->count();

        $proyeks = Proyek::where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('siswa.dashboard', compact(
            'totalProyek',
            'menunggu',
            'disetujui',
            'ditolak',
            'proyeks'
        ));
    }
}
