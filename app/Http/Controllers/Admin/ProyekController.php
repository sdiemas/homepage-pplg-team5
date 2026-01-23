<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $query = Proyek::query();

        if ($request->filled('status') && in_array($request->status, ['pending', 'diterima', 'ditolak'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $proyeks = $query->latest()->paginate(12)->withQueryString();
        return view('admin.proyek.index', compact('proyeks'));
    }

    public function create()
    {
        $siswa = User::query()
            ->where('role', 'siswa')
            ->select('id', 'nama', 'kelas', 'username')
            ->orderBy('nama')
            ->get();

        return view('admin.proyek.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'nama_siswa'        => ['required', 'string', 'max:255'],
            'nis'               => ['required', 'string', 'max:50'],
            'kelas'             => ['required', 'string', 'max:50'],
            'deskripsi'         => ['nullable', 'string'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
            'is_published'      => ['nullable'],
        ]);

        // ✅ upload thumbnail ke disk public
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek', 'public');
            // hasil: "proyek/namafile.jpg"
        }

        $data['slug'] = $this->uniqueSlug($data['judul']);
        $data['status'] = 'diterima';
        $data['is_published'] = true;

        Proyek::create($data);

        return redirect()->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan dan langsung dipublikasikan.');
    }

    public function edit(Proyek $proyek)
    {
        $siswa = User::query()
            ->where('role', 'siswa')
            ->select('id', 'nama', 'kelas', 'username')
            ->orderBy('nama')
            ->get();

        return view('admin.proyek.edit', compact('proyek', 'siswa'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        // ✅ VALIDASI: detail proyek saja (data siswa kita kunci dari DB)
        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
            'is_published'      => ['nullable'],
        ]);

        // ✅ kunci data siswa: ambil dari DB, bukan request
        $data['nama_siswa'] = $proyek->nama_siswa;
        $data['nis'] = $proyek->nis;
        $data['kelas'] = $proyek->kelas;

        // ✅ slug update kalau judul berubah
        if ($proyek->judul !== $data['judul']) {
            $data['slug'] = $this->uniqueSlug($data['judul']);
        }

        // ✅ handle upload thumbnail baru (hapus lama, simpan baru)
        if ($request->hasFile('thumbnail')) {
            $this->deletePublicFileIfExists($proyek->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek', 'public');
        }

        $data['status'] = 'diterima';
        $data['is_published'] = true;

        $proyek->update($data);

        return redirect()->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        // ✅ hapus file thumbnail juga
        $this->deletePublicFileIfExists($proyek->thumbnail);

        $proyek->delete();
        return back()->with('success', 'Proyek berhasil dihapus.');
    }

    public function preview(Proyek $proyek)
    {
        return view('admin.proyek.preview', compact('proyek'));
    }

    public function approve(Proyek $proyek)
    {
        $proyek->update([
            'status' => 'diterima',
            'is_published' => true,
        ]);

        return back()->with('success', 'Proyek disetujui.');
    }

    public function reject(Proyek $proyek)
    {
        $proyek->update([
            'status' => 'ditolak',
            'is_published' => false,
        ]);

        return back()->with('success', 'Proyek ditolak.');
    }

    private function uniqueSlug(string $judul): string
    {
        $base = Str::slug($judul);
        $slug = $base;

        $i = 1;
        while (Proyek::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    /**
     * ✅ Aman hapus file di disk public.
     * Menerima value thumbnail dalam format:
     * - "proyek/abc.jpg"
     * - "public/proyek/abc.jpg"
     * - "storage/proyek/abc.jpg"
     * - "/storage/proyek/abc.jpg"
     */
    private function deletePublicFileIfExists(?string $path): void
    {
        if (!$path) return;

        $p = trim($path);

        // normalisasi berbagai format yang sering kejadian
        $p = preg_replace('#^/storage/#', '', $p);
        $p = preg_replace('#^storage/#', '', $p);
        $p = preg_replace('#^public/#', '', $p);

        // sekarang harusnya jadi "proyek/abc.jpg"
        if ($p && Storage::disk('public')->exists($p)) {
            Storage::disk('public')->delete($p);
        }
    }
}
