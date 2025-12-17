<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        // dummy staf cuma untuk tampilan front, di index admin kita pakai data asli saja
        return view('admin.profile.index', compact('profile', 'staffs'));
    }

    public function edit()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        // dummy untuk preview jika belum ada data staf sama sekali (opsional)
        $defaultStaff = [
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
        ];

        return view('admin.profile.edit', compact('profile', 'staffs', 'defaultStaff'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'about'              => 'nullable|string',
            'hero_image'         => 'nullable|image|max:2048',
            'vision'             => 'nullable|string',
            'mission'            => 'nullable|string',
            'goal'               => 'nullable|string',
            'prospects_title'    => 'nullable|string|max:255',
            'prospects_subtitle' => 'nullable|string|max:255',
            'staff_title'        => 'nullable|string|max:255',
            'staff_subtitle'     => 'nullable|string|max:255',
        ]);

        $profile = Profile::first();

        if (!$profile) {
            $profile = new Profile();
        }

        $profile->about              = $request->input('about');
        $profile->vision             = $request->input('vision');
        $profile->mission            = $request->input('mission');
        $profile->goal               = $request->input('goal');
        $profile->prospects_title    = $request->input('prospects_title');
        $profile->prospects_subtitle = $request->input('prospects_subtitle');
        $profile->staff_title        = $request->input('staff_title');
        $profile->staff_subtitle     = $request->input('staff_subtitle');

        // Hero image upload
        if ($request->hasFile('hero_image')) {
            // hapus lama
            if ($profile->hero_image && Storage::disk('public')->exists($profile->hero_image)) {
                Storage::disk('public')->delete($profile->hero_image);
            }

            $path = $request->file('hero_image')->store('profile', 'public');
            $profile->hero_image = $path;
        }

        $profile->save();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil jurusan berhasil diperbarui.');
    }
}
