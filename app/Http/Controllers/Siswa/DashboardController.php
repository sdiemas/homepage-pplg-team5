<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $totalProyek = Proyek::where('user_id', $userId)->count();
        $menunggu    = Proyek::where('user_id', $userId)->where('status', 'pending')->count();
        $disetujui   = Proyek::where('user_id', $userId)->where('status', 'diterima')->count();
        $ditolak     = Proyek::where('user_id', $userId)->where('status', 'ditolak')->count();

        // filter status untuk tabel
        $allowed = ['all', 'pending', 'diterima', 'ditolak'];
        $activeStatus = $request->get('status', 'pending'); // default pending biar sesuai judul awalmu
        if (!in_array($activeStatus, $allowed, true)) {
            $activeStatus = 'pending';
        }

        $query = Proyek::where('user_id', $userId);

        if ($activeStatus !== 'all') {
            $query->where('status', $activeStatus);
        }

        $proyeks = $query->latest()->paginate(10)->withQueryString();

        return view('siswa.dashboard', compact(
            'totalProyek',
            'menunggu',
            'disetujui',
            'ditolak',
            'proyeks',
            'activeStatus'
        ));
    }
}
