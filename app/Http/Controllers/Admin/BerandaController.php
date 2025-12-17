<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beranda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BerandaController extends Controller
{
    /**
     * Halaman kelola beranda (single-row).
     */
    public function index()
    {
        $beranda = Beranda::first();

        if (!$beranda) {
            // buat default row agar admin bisa langsung edit (safe defaults)
            $beranda = Beranda::create([
                'title'         => 'Jurusan Pengembangan Perangkat Lunak dan Gim',
                'hero_title'    => 'Selamat Datang di Jurusan Pengembangan Perangkat Lunak dan Gim',
                'hero_subtitle' => 'Membentuk masa depan teknologi melalui inovasi, dan pendidikan berkualitas.',
                'about'         => 'Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan disiplin ilmu komputer dengan kreativitas industri kreatif untuk mencetak solusi digital. Melalui kurikulum berbasis proyek nyata, kolaborasi industri, dan bimbingan praktisi, mahasiswa dibekali keterampilan mengembangkan perangkat lunak mutakhir dan gim imersif. Lulusannya tidak hanya siap menjadi software engineer atau game developer unggul, tetapi juga mampu mencipta dampak sosial melalui teknologi yang memadukan presisi kode dengan imajinasi tak terbatas.',
                'content'       => '',
                'footer_address'=> "SMKN 1 Kawali\nJalan. Talagasari, No. 35,\nKawalimukti, Kawali Ciamis 46253",
                'footer_email'  => 'sekolah@gmail.com',
                'footer_phone'  => '(089) 001-009-098',
                'logo_navbar'   => null,
                'logo_footer'   => null,
                'is_active'     => true,
                'socials'       => [
                    'instagram' => 'username_',
                    'tiktok'    => 'username_',
                    'youtube'   => 'username_',
                ],
            ]);
        }

        return view('admin.beranda.index', compact('beranda'));
    }

    /**
     * Halaman edit.
     */
    public function edit(Beranda $beranda)
    {
        return view('admin.beranda.edit', compact('beranda'));
    }

    /**
     * Update beranda.
     */
    public function update(Request $request, Beranda $beranda)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|max:5120',
            'about' => 'nullable|string',
            'content' => 'nullable|string',
            'footer_address' => 'nullable|string',
            'footer_email' => 'nullable|email',
            'footer_phone' => 'nullable|string',
            'socials' => 'nullable|array',
            'socials.instagram' => 'nullable|string|max:255',
            'socials.tiktok' => 'nullable|string|max:255',
            'socials.youtube' => 'nullable|string|max:255',
            'logo_navbar' => 'nullable|image|max:2048',
            'logo_footer' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        // normalize socials
        if (!empty($data['socials']) && is_array($data['socials'])) {
            $data['socials'] = array_filter($data['socials'], fn($v) => !is_null($v) && trim($v) !== '');
        } else {
            $data['socials'] = null;
        }

        // hero image
        if ($request->hasFile('hero_image')) {
            if ($beranda->hero_image && Storage::disk('public')->exists($beranda->hero_image)) {
                Storage::disk('public')->delete($beranda->hero_image);
            }
            $data['hero_image'] = $request->file('hero_image')->store('profiles', 'public');
        }

        // logo navbar
        if ($request->hasFile('logo_navbar')) {
            if ($beranda->logo_navbar && Storage::disk('public')->exists($beranda->logo_navbar)) {
                Storage::disk('public')->delete($beranda->logo_navbar);
            }
            $data['logo_navbar'] = $request->file('logo_navbar')->store('profiles', 'public');
        }

        // logo footer
        if ($request->hasFile('logo_footer')) {
            if ($beranda->logo_footer && Storage::disk('public')->exists($beranda->logo_footer)) {
                Storage::disk('public')->delete($beranda->logo_footer);
            }
            $data['logo_footer'] = $request->file('logo_footer')->store('profiles', 'public');
        }

        DB::transaction(function () use ($beranda, $data) {
            if (!empty($data['is_active'])) {
                Beranda::where('is_active', true)
                    ->where('id', '!=', $beranda->id)
                    ->update(['is_active' => false]);
            }
            $beranda->update($data);
        });

        return redirect()->route('admin.beranda.index')->with('success', 'Konten beranda berhasil diperbarui');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|max:5120',
            'about' => 'nullable|string',
            'content' => 'nullable|string',
            'footer_address' => 'nullable|string',
            'footer_email' => 'nullable|email',
            'footer_phone' => 'nullable|string',
            'socials' => 'nullable|array',
            'logo_navbar' => 'nullable|image|max:2048',
            'logo_footer' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->file('hero_image')->store('profiles', 'public');
        }
        if ($request->hasFile('logo_navbar')) {
            $data['logo_navbar'] = $request->file('logo_navbar')->store('profiles', 'public');
        }
        if ($request->hasFile('logo_footer')) {
            $data['logo_footer'] = $request->file('logo_footer')->store('profiles', 'public');
        }

        if (!empty($data['socials']) && is_array($data['socials'])) {
            $data['socials'] = array_filter($data['socials'], fn($v) => !is_null($v) && trim($v) !== '');
        } else {
            $data['socials'] = null;
        }

        DB::transaction(function () use ($data) {
            if (!empty($data['is_active'])) {
                Beranda::where('is_active', true)->update(['is_active' => false]);
            }
            Beranda::create($data);
        });

        return redirect()->route('admin.beranda.index')->with('success', 'Konten beranda berhasil dibuat');
    }

    public function destroy(Beranda $beranda)
    {
        if ($beranda->hero_image && Storage::disk('public')->exists($beranda->hero_image)) {
            Storage::disk('public')->delete($beranda->hero_image);
        }
        if ($beranda->logo_navbar && Storage::disk('public')->exists($beranda->logo_navbar)) {
            Storage::disk('public')->delete($beranda->logo_navbar);
        }
        if ($beranda->logo_footer && Storage::disk('public')->exists($beranda->logo_footer)) {
            Storage::disk('public')->delete($beranda->logo_footer);
        }

        $beranda->delete();

        return redirect()->route('admin.beranda.index')->with('success', 'Konten beranda dihapus');
    }
}
