<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Beranda;
use App\Models\Profile;
use App\Models\News;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Beranda::where('is_active', true)->latest()->first() ?? Beranda::latest()->first();

        $featured = News::where('is_featured', true)
                        ->orderByDesc('published_at')
                        ->take(3)
                        ->get();

        if ($featured->isEmpty()) {
            $featured = News::orderByDesc('published_at')->take(3)->get();
        }

        return view('profile', compact('profile', 'featured'));
    }
}
