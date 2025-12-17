<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        // ambil keyword, trim biar ga ada spasi aneh
        $search = trim($request->get('q', ''));

        $staffs = Staff::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q2) use ($search) {
                    // ✅ PREFIX ONLY (inisial depan)
                    $q2->where('name', 'like', "{$search}%")
                       ->orWhere('position', 'like', "{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString(); // biar ?q= ikut saat pagination

        return view('admin.staffs.index', compact('staffs', 'search'));
    }

    public function create()
    {
        return view('admin.staffs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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
}
