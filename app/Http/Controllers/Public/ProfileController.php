<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Staff;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        $defaultProspects = [
            'Software Engineer',
            'Game Developer',
            'UI/UX Designer',
            'Data Scientist',
            'Cybersecurity Analyst',
            'IT Consultant',
        ];

        $prospects = $defaultProspects;

        if ($profile && !empty($profile->prospects)) {
            $raw = $profile->prospects;

            if (is_array($raw)) {
                $prospects = $raw;
            } else {
                $decoded = json_decode($raw, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $prospects = array_values(array_filter(array_map('trim', $decoded)));
                } else {
                    $parts = preg_split("/\r\n|\r|\n|,/", $raw);
                    $prospects = array_values(array_filter(array_map('trim', $parts)));
                }
            }
        }

        return view('profile', compact('profile', 'staffs', 'prospects'));
    }
}
