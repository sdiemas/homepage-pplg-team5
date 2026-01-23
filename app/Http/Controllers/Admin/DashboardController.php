<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\User;
use App\Models\Berita;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();
        $totalProjects = Proyek::count();

        // kalau tabel Berita memang ada di project kamu, ini aman
        $totalNews     = class_exists(\App\Models\Berita::class) ? Berita::count() : 0;

        // ✅ proyek yang menunggu konfirmasi admin
        $pendingProjects = Proyek::query()
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProjects',
            'totalNews',
            'pendingProjects'
        ));
    }
}
