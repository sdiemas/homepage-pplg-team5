<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\User;
use App\Models\Berita; // kalau kamu punya

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();
        $totalProjects = Proyek::count();
        $totalNews     = class_exists(Berita::class) ? Berita::count() : 0;

        $pendingProjects = Proyek::where('status', 'pending')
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
