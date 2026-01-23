<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/* ===== IMPORT EXPORT ===== */
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffExport;
use App\Imports\StaffImport;
use Throwable;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));

        $staffs = Staff::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q2) use ($search) {
                    $q2->where('nip', 'like', "{$search}%")
                       ->orWhere('name', 'like', "{$search}%")
                       ->orWhere('position', 'like', "{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.staffs.index', compact('staffs', 'search'));
    }

    public function create()
    {
        return view('admin.staffs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'      => 'required|string|max:30|unique:staff,nip',
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('staffs', 'public');
        }

        Staff::create($validated);

        return redirect()
            ->route('admin.staffs.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staffs.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'nip'      => 'required|string|max:30|unique:staff,nip,' . $staff->id,
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }
            $validated['photo'] = $request->file('photo')->store('staffs', 'public');
        }

        $staff->update($validated);

        return redirect()
            ->route('admin.staffs.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staffs.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    /* =====================================================
       =================== EXPORT STAFF ====================
       ===================================================== */
    public function export(Request $request)
    {
        return Excel::download(
            new StaffExport($request->get('q')),
            'data-staff.xlsx'
        );
    }

    /* =====================================================
       =================== IMPORT STAFF ====================
       ===================================================== */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:10240', // 10MB
        ]);

        try {
            Excel::import(new StaffImport, $request->file('file'));

            return redirect()
                ->route('admin.staffs.index')
                ->with('success', 'Import selesai. Data staff berhasil diproses.');
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.staffs.index')
                ->withErrors([
                    'file' => 'Import gagal. Pastikan format file sesuai template. (' . $e->getMessage() . ')'
                ]);
        }
    }
}
