<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));

        $featuredCount = Berita::where('featured', true)->count();

        $beritas = Berita::query()
            ->latest()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "{$search}%"))
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('beritas', 'featuredCount'));
    }

    public function create()
    {
        $featuredCount = Berita::where('featured', true)->count();
        return view('admin.berita.create', compact('featuredCount'));
    }

    public function store(Request $request)
    {
        if ($request->boolean('featured')) {
            $featuredCount = Berita::where('featured', true)->count();
            if ($featuredCount >= 3) {
                return back()->withInput()->with('error', 'Maksimal hanya 3 berita yang bisa ditampilkan di halaman utama!');
            }
        }

        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'photo_landscape' => 'nullable|image|max:2048',
            'photo_square'    => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->title);
        if (Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $photoLandscapePath = $request->hasFile('photo_landscape')
            ? $request->file('photo_landscape')->store('berita', 'public')
            : null;

        $photoSquarePath = $request->hasFile('photo_square')
            ? $request->file('photo_square')->store('berita', 'public')
            : null;

        $thumbnail = $photoLandscapePath ?: $photoSquarePath;

        Berita::create([
            'title'           => $request->title,
            'slug'            => $slug,
            'content'         => $request->description,
            'description'     => $request->description,
            'photo_landscape' => $photoLandscapePath,
            'photo_square'    => $photoSquarePath,
            'thumbnail'       => $thumbnail,
            'featured'        => $request->boolean('featured'),
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(Berita $berita)
    {
        $featuredCount = Berita::where('featured', true)
            ->where('id', '!=', $berita->id)
            ->count();

        return view('admin.berita.edit', compact('berita', 'featuredCount'));
    }

    public function update(Request $request, Berita $berita)
    {
        if ($request->boolean('featured') && !$berita->featured) {
            $featuredCount = Berita::where('featured', true)->where('id', '!=', $berita->id)->count();
            if ($featuredCount >= 3) {
                return back()->withInput()->with('error', 'Maksimal hanya 3 berita yang bisa ditampilkan di halaman utama!');
            }
        }

        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'photo_landscape' => 'nullable|image|max:2048',
            'photo_square'    => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->title);
        if ($slug !== $berita->slug && Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        if ($request->hasFile('photo_landscape')) {
            if ($berita->photo_landscape && Storage::disk('public')->exists($berita->photo_landscape)) {
                Storage::disk('public')->delete($berita->photo_landscape);
            }
            $berita->photo_landscape = $request->file('photo_landscape')->store('berita', 'public');
        }

        if ($request->hasFile('photo_square')) {
            if ($berita->photo_square && Storage::disk('public')->exists($berita->photo_square)) {
                Storage::disk('public')->delete($berita->photo_square);
            }
            $berita->photo_square = $request->file('photo_square')->store('berita', 'public');
        }

        $berita->title       = $request->title;
        $berita->slug        = $slug;
        $berita->description = $request->description;
        $berita->content     = $request->description;
        $berita->featured    = $request->boolean('featured');
        $berita->thumbnail   = $berita->photo_landscape ?: $berita->photo_square;

        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->photo_landscape && Storage::disk('public')->exists($berita->photo_landscape)) {
            Storage::disk('public')->delete($berita->photo_landscape);
        }
        if ($berita->photo_square && Storage::disk('public')->exists($berita->photo_square)) {
            Storage::disk('public')->delete($berita->photo_square);
        }
        if ($berita->thumbnail && Storage::disk('public')->exists($berita->thumbnail)) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function toggleFeatured($id)
    {
        $berita = Berita::findOrFail($id);

        if (!$berita->featured) {
            $featuredCount = Berita::where('featured', true)->count();
            if ($featuredCount >= 3) {
                return back()->with('error', 'Maksimal hanya 3 berita yang bisa ditampilkan di halaman utama!');
            }
        }

        $berita->featured = !$berita->featured;
        $berita->save();

        return back()->with('success', 'Status tampilan berita berhasil diubah.');
    }
}
