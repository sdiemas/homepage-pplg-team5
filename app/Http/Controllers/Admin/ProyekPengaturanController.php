<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProyekPengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyekPengaturanController extends Controller
{
    public function edit()
    {
        $pengaturan = ProyekPengaturan::first();

        if (! $pengaturan) {
            $pengaturan = ProyekPengaturan::create([
                'hero_judul'    => 'Proyek Pembuatan Aplikasi dan Website Siswa PPLG SMKN 1 Kawali',
                'hero_subjudul' => 'Proyek ini bertujuan mengembangkan aplikasi dan website sebagai implementasi kompetensi siswa PPLG SMKN 1 Kawali dalam bidang teknologi.',
            ]);
        }

        return view('admin.proyek.pengaturan', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = ProyekPengaturan::firstOrFail();

        $data = $request->validate([
            'hero_judul'      => 'required|string|max:255',
            'hero_subjudul'   => 'nullable|string|max:255',
            'hero_background' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('hero_background')) {
            if ($pengaturan->hero_background) {
                Storage::disk('public')->delete($pengaturan->hero_background);
            }

            $data['hero_background'] = $request->file('hero_background')
                ->store('hero_proyek', 'public');
        }

        $pengaturan->update($data);

        return redirect()
            ->route('admin.proyek.pengaturan.edit')
            ->with('success', 'Pengaturan hero proyek berhasil diperbarui.');
    }
}
