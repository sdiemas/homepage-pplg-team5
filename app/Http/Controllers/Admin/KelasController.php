<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = Kelas::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $kelas = $query->orderBy('nama')->paginate(15)->withQueryString();

        return view('admin.kelas.index', compact('kelas', 'search'));
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kelas,nama'],
        ]);

        Kelas::create($data);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela) // default resource param dari "kelas" => $kela
    {
        return view('admin.kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kelas,nama,' . $kela->id],
        ]);

        $kela->update($data);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diupdate.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}
