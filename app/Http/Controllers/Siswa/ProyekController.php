<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    private function findMineOrFail(string|int $idOrSlug): Proyek
    {
        return Proyek::where('user_id', auth()->id())
            ->where(function ($q) use ($idOrSlug) {
                $q->where('slug', $idOrSlug)->orWhere('id', $idOrSlug);
            })
            ->firstOrFail();
    }

    /**
     * Buat slug unik (stabil). Dipakai saat judul berubah atau saat create.
     * $ignoreId dipakai saat update supaya slug milik dirinya sendiri tidak dihitung duplikat.
     */
    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $slug = $base;

        $i = 1;
        while (
            Proyek::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function deletePublicFileIfExists(?string $path): void
    {
        if (!$path) return;

        $p = trim((string) $path);

        // normalisasi kalau ada format lama
        $p = preg_replace('#^/storage/#', '', $p);
        $p = preg_replace('#^storage/#', '', $p);
        $p = preg_replace('#^public/#', '', $p);

        if ($p && Storage::disk('public')->exists($p)) {
            Storage::disk('public')->delete($p);
        }
    }

    public function index(Request $request)
    {
        $query = Proyek::where('user_id', auth()->id());

        if ($s = trim($request->search ?? '')) {
            $query->where(function ($q) use ($s) {
                $q->where('nama_siswa', 'like', "%{$s}%")
                  ->orWhere('kelas', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%")
                  ->orWhere('judul', 'like', "%{$s}%");
            });
        }

        $proyeks = $query->latest()->paginate(10)->withQueryString();

        return view('siswa.proyek.index', compact('proyeks'));
    }

    public function show(string $idOrSlug)
    {
        $proyek = $this->findMineOrFail($idOrSlug);
        return view('siswa.proyek.show', compact('proyek'));
    }

    public function create()
    {
        $user = auth()->user();

        $prefill = [
            'nama_siswa' => $user->nama ?? '',
            'kelas'      => $user->kelas ?? '',
            'nis'        => $user->username ?? ($user->nis ?? ''),
        ];

        return view('siswa.proyek.create', compact('prefill'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
        ]);

        $data['nama_siswa'] = $user->nama ?? '';
        $data['kelas']      = $user->kelas ?? '';
        $data['nis']        = $user->username ?? ($user->nis ?? '');
        $data['user_id']    = $user->id;

        // ✅ slug unik, stabil
        $data['slug'] = $this->uniqueSlug($data['judul']);

        // ✅ default: butuh verifikasi admin
        $data['status'] = 'pending';
        $data['is_published'] = 0;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek_thumbnails', 'public');
        }

        Proyek::create($data);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function edit(string $idOrSlug)
    {
        // ✅ sekarang boleh edit walaupun sudah diterima
        $proyek = $this->findMineOrFail($idOrSlug);

        $user = auth()->user();

        $prefill = [
            'nama_siswa' => $user->nama ?? $proyek->nama_siswa,
            'kelas'      => $user->kelas ?? $proyek->kelas,
            'nis'        => $user->username ?? ($user->nis ?? $proyek->nis),
        ];

        return view('siswa.proyek.edit', compact('proyek', 'prefill'));
    }

    public function update(Request $request, string $idOrSlug)
    {
        $proyek = $this->findMineOrFail($idOrSlug);

        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
        ]);

        $user = auth()->user();

        
        $data['nama_siswa'] = $user->nama ?? $proyek->nama_siswa;
        $data['kelas']      = $user->kelas ?? $proyek->kelas;
        $data['nis']        = $user->username ?? ($user->nis ?? $proyek->nis);

        // ✅ slug hanya berubah kalau judul berubah
        if (($proyek->judul ?? '') !== $data['judul']) {
            $data['slug'] = $this->uniqueSlug($data['judul'], $proyek->id);
        }

        // ✅ INI KUNCI: setelah edit, wajib verifikasi ulang admin
        $data['status'] = 'pending';
        $data['is_published'] = 0;

        // ✅ thumbnail baru: hapus lama, simpan baru
        if ($request->hasFile('thumbnail')) {
            $this->deletePublicFileIfExists($proyek->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek_thumbnails', 'public');
        }

        $proyek->update($data);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil diperbarui. Status kembali PENDING dan perlu verifikasi ulang admin.');
    }

    public function destroy(string $idOrSlug)
    {
        
        $proyek = $this->findMineOrFail($idOrSlug);

        $this->deletePublicFileIfExists($proyek->thumbnail);
        $proyek->delete();

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
