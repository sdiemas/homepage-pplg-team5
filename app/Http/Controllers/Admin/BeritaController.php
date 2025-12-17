<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));

        $featuredCount = Berita::where('featured', true)->count();

        $beritas = Berita::query()
            ->latest()
            ->when($search !== '', function ($query) use ($search) {
                // ✅ PREFIX ONLY (inisial depan)
                $query->where('title', 'like', "{$search}%");
            })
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
        // batasi featured max 3
        if ($request->boolean('featured')) {
            $featuredCount = Berita::where('featured', true)->count();
            if ($featuredCount >= 3) {
                return back()->withInput()->with('error', 'Maksimal hanya 3 berita yang bisa ditampilkan di halaman utama!');
            }
        }

        $request->validate([
            'title'            => 'required|string|max:255',
            'description_1'    => 'required|string',
            'description_2'    => 'nullable|string',
            'description_3'    => 'nullable|string',
            'photo_landscape'  => 'nullable|image|max:2048',
            'photo_square'     => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->title);
        if (Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $photoLandscapePath = null;
        if ($request->hasFile('photo_landscape')) {
            $photoLandscapePath = $request->file('photo_landscape')->store('berita', 'public');
        }

        $photoSquarePath = null;
        if ($request->hasFile('photo_square')) {
            $photoSquarePath = $request->file('photo_square')->store('berita', 'public');
        }

        $contentParts = array_filter([
            $request->description_1,
            $request->description_2,
            $request->description_3,
        ]);
        $content = implode("\n\n", $contentParts);

        // ✅ thumbnail = landscape jika ada, jika tidak pakai square
        $thumbnail = $photoLandscapePath ?: $photoSquarePath;

        Berita::create([
            'title'            => $request->title,
            'slug'             => $slug,
            'content'          => $content,
            'description_1'    => $request->description_1,
            'description_2'    => $request->description_2,
            'description_3'    => $request->description_3,
            'photo_landscape'  => $photoLandscapePath,
            'photo_square'     => $photoSquarePath,
            'thumbnail'        => $thumbnail,
            'featured'         => $request->boolean('featured'),
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dibuat.');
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
        // jika mau set featured dari false -> true, cek batas max 3
        if ($request->boolean('featured') && !$berita->featured) {
            $featuredCount = Berita::where('featured', true)
                ->where('id', '!=', $berita->id)
                ->count();

            if ($featuredCount >= 3) {
                return back()->withInput()->with('error', 'Maksimal hanya 3 berita yang bisa ditampilkan di halaman utama!');
            }
        }

        $request->validate([
            'title'            => 'required|string|max:255',
            'description_1'    => 'required|string',
            'description_2'    => 'nullable|string',
            'description_3'    => 'nullable|string',
            'photo_landscape'  => 'nullable|image|max:2048',
            'photo_square'     => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->title);
        if ($slug !== $berita->slug && Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // handle upload landscape
        if ($request->hasFile('photo_landscape')) {
            if ($berita->photo_landscape && Storage::disk('public')->exists($berita->photo_landscape)) {
                Storage::disk('public')->delete($berita->photo_landscape);
            }
            $berita->photo_landscape = $request->file('photo_landscape')->store('berita', 'public');
        }

        // handle upload square
        if ($request->hasFile('photo_square')) {
            if ($berita->photo_square && Storage::disk('public')->exists($berita->photo_square)) {
                Storage::disk('public')->delete($berita->photo_square);
            }
            $berita->photo_square = $request->file('photo_square')->store('berita', 'public');
        }

        $contentParts = array_filter([
            $request->description_1,
            $request->description_2,
            $request->description_3,
        ]);
        $content = implode("\n\n", $contentParts);

        $berita->title         = $request->title;
        $berita->slug          = $slug;
        $berita->description_1 = $request->description_1;
        $berita->description_2 = $request->description_2;
        $berita->description_3 = $request->description_3;
        $berita->content       = $content;
        $berita->featured      = $request->boolean('featured');

        // ✅ thumbnail selalu diset ulang
        $berita->thumbnail = $berita->photo_landscape ?: $berita->photo_square;

        $berita->save();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        // kalau kamu punya event model buat hapus file, ini cukup
        $berita->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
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
