<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'kegiatan');
        
        // Validasi category hanya kegiatan atau prestasi
        if (!in_array($category, ['kegiatan', 'prestasi'])) {
            $category = 'kegiatan';
        }
        
        // Get galleries berdasarkan kategori dengan pagination 12 per halaman
        $galleries = Gallery::where('category', $category)
                           ->latest()
                           ->paginate(12)
                           ->withQueryString(); // Keep category parameter in pagination
        
        // Count untuk setiap kategori (untuk display di tab)
        $kegiatanCount = Gallery::where('category', 'kegiatan')->count();
        $prestasiCount = Gallery::where('category', 'prestasi')->count();
        
        return view('gallery', compact(
            'galleries', 
            'category', 
            'kegiatanCount', 
            'prestasiCount'
        ));
    }
    
    // Optional: Show single gallery detail (jika dibutuhkan halaman detail terpisah)
    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        
        // Get related galleries (same category, exclude current)
        $relatedGalleries = Gallery::where('category', $gallery->category)
                                   ->where('id', '!=', $gallery->id)
                                   ->latest()
                                   ->take(6)
                                   ->get();
        
        return view('gallery.show', compact('gallery', 'relatedGalleries'));
    }
}