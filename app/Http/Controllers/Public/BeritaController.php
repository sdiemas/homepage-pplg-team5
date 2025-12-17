<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        // Ambil keyword & rapikan spasi
        $search = trim($request->get('q', ''));

        $posts = Berita::query()
            ->latest()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%"); // ❗ cuma cek judul
            })
            ->paginate(6)
            ->withQueryString(); // biar ?q= ikut di pagination

        return view('berita.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Berita::where('slug', $slug)->firstOrFail();

        $relatedPosts = Berita::where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('berita.show', compact('post', 'relatedPosts'));
    }
}
