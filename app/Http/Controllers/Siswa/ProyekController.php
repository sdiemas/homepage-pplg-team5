<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Proyek::where('user_id', $userId);

        if ($search = $request->search) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%");
            });
        }

        $proyeks = $query->latest()->paginate(10)->withQueryString();

        return view('siswa.proyek.index', compact('proyeks'));
    }

    public function create()
    {
        return view('siswa.proyek.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'nama_siswa'        => 'required|string|max:255',
            'kelas'             => 'required|string|max:50',
            'nis'               => 'required|string|max:50',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'         => 'nullable|string',
            'link_demo'         => 'nullable|url',
            'thumbnail'         => 'nullable|image|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['judul']) . '-' . uniqid();

        // ✅ keamanan: siswa upload selalu pending & tidak publish
        $validated['status'] = 'pending';
        $validated['is_published'] = 0;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('proyek_thumbnails', 'public');
        }

        Proyek::create($validated);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan. Menunggu verifikasi admin.');
    }

    public function show($idOrSlug)
    {
        $proyek = Proyek::where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        if ($proyek->user_id !== auth()->id()) {
            abort(403);
        }

        // ✅ siswa boleh lihat detail publik hanya kalau sudah diterima & dipublish
        if (!($proyek->status === 'diterima' && $proyek->is_published)) {
            return redirect()->route('siswa.proyek.index')
                ->with('error', 'Proyek ini belum dipublikasikan (masih menunggu / ditolak).');
        }

        return redirect()->route('proyek.show', $proyek->slug);
    }

    public function edit($idOrSlug)
    {
        $proyek = Proyek::where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        if ($proyek->user_id !== auth()->id()) {
            abort(403);
        }

        return view('siswa.proyek.edit', compact('proyek'));
    }

    public function update(Request $request, $idOrSlug)
    {
        $proyek = Proyek::where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        if ($proyek->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'nama_siswa'        => 'required|string|max:255',
            'kelas'             => 'required|string|max:50',
            'nis'               => 'required|string|max:50',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'         => 'nullable|string',
            'link_demo'         => 'nullable|url',
            'thumbnail'         => 'nullable|image|max:2048',
        ]);

        // ✅ kalau siswa edit setelah ditolak/diterima: reset jadi pending (opsional tapi umum)
        // Kalau kamu gak mau reset, hapus blok ini.
        $validated['status'] = 'pending';
        $validated['is_published'] = 0;

        if ($request->hasFile('thumbnail')) {
            if ($proyek->thumbnail && Storage::disk('public')->exists($proyek->thumbnail)) {
                Storage::disk('public')->delete($proyek->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('proyek_thumbnails', 'public');
        }

        $proyek->update($validated);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil diperbarui. Menunggu verifikasi admin.');
    }

    public function destroy($idOrSlug)
    {
        $proyek = Proyek::where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        if ($proyek->user_id !== auth()->id()) {
            abort(403);
        }

        if ($proyek->thumbnail && Storage::disk('public')->exists($proyek->thumbnail)) {
            Storage::disk('public')->delete($proyek->thumbnail);
        }

        $proyek->delete();

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
