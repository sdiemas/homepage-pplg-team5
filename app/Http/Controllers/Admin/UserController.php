<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // dropdown filter kelas
        $kelasList = Kelas::orderBy('nama')->get();

        $query = User::query();

        // filter role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // filter kelas (string)
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // search prefix
        if ($request->filled('search')) {
            $s = trim($request->search);

            $query->where(function ($q) use ($s) {
                $q->where('nama', 'like', "{$s}%")
                  ->orWhere('username', 'like', "{$s}%")
                  ->orWhere('kelas', 'like', "{$s}%");
            });
        }

        $users = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama')->get();
        return view('admin.users.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'nama'     => ['required', 'string', 'max:255'],
            'role'     => ['required', 'in:siswa,admin'],
            'kelas'    => [$request->role === 'siswa' ? 'required' : 'nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($data['role'] === 'admin') {
            $data['kelas'] = null;
        }

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('admin.users.index', ['role' => $data['role']])
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $kelasList = Kelas::orderBy('nama')->get();
        return view('admin.users.edit', compact('user', 'kelasList'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'nama'     => ['required', 'string', 'max:255'],
            'role'     => ['required', 'in:siswa,admin'],
            'kelas'    => [$request->role === 'siswa' ? 'required' : 'nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($data['role'] === 'admin') {
            $data['kelas'] = null;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index', ['role' => $data['role']])
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $role = $user->role;
        $user->delete();

        return redirect()
            ->route('admin.users.index', ['role' => $role])
            ->with('success', 'User berhasil dihapus.');
    }

    // =========================
    // ✅ EXPORT
    // =========================
    public function export(Request $request)
    {
        // biar export ngikutin filter yang sedang dipakai di index
        $role   = $request->get('role');
        $kelas  = $request->get('kelas');
        $search = $request->get('search');

        $filename = 'users_' . now()->format('Ymd_His') . '.xlsx';

        // kalau UsersExport kamu versi collection() tanpa constructor,
        // kamu bisa pakai: return Excel::download(new UsersExport, $filename);

        return Excel::download(new UsersExport($role, $kelas, $search), $filename);
    }

    // =========================
    // ✅ IMPORT
    // =========================
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new UsersImport, $request->file('file'));

        return redirect()
            ->route('admin.users.index', $request->only(['role', 'kelas', 'search']))
            ->with('success', 'Import user berhasil.');
    }
}
