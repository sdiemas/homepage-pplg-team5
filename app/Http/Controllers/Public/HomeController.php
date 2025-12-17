<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Beranda;
use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
    {
        $beranda = Beranda::first();

        // hanya ambil berita yang featured = 1 (tampil di highlight)
        $news = Berita::where('featured', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('beranda', 'news'));
    }
}
