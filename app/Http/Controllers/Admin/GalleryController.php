<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $search   = trim($request->get('search', ''));

        $query = Gallery::query();

        // Filter kategori
        if ($category && in_array($category, ['kegiatan', 'prestasi'])) {
            $query->where('category', $category);
        }

        // ✅ Filter pencarian (PREFIX ONLY / inisial depan)
        if ($search !== '') {
            $query->where('title', 'like', "{$search}%");
        }

        $galleries = $query->latest()->paginate(12)->withQueryString();

        return view('admin.gallery.index', compact('galleries', 'category', 'search'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:kegiatan,prestasi',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan file ke storage/public/galleries
        $path = $request->file('image')->store('galleries', 'public');
        $validated['image'] = $path;

        Gallery::create($validated);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:kegiatan,prestasi',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }

            $path = $request->file('image')->store('galleries', 'public');
            $validated['image'] = $path;
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        // Sekarang cukup ini: event deleting di Model akan hapus file
        $gallery->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
