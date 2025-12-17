<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Setelah login, default redirect.
     * Sebenarnya kita override di authenticated().
     */
    protected $redirectTo = '/';

    public function __construct()
    {
        // Hanya guest yang boleh akses login, kecuali logout
        $this->middleware('guest')->except('logout');
    }

    /**
     * GANTI field login default dari 'email' jadi 'username'
     * → ini yang dipakai Auth::attempt()
     */
    public function username()
    {
        return 'username';
    }

    /**
     * Dipanggil setelah user berhasil login.
     * Arahkan sesuai role.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'siswa') {
            // route dashboard siswa / user
            return redirect()->route('siswa.dashboard');
        }

        // fallback kalau role aneh
        return redirect()->route('home');
    }
}
