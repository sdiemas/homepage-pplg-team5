@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="https://cdn-icons-png.flaticon.com/512/6295/6295417.png" 
                 alt="Logo PPLG" 
                 style="height: 80px; margin-bottom: 16px;">
            <h3 class="fw-bold mb-2" style="color: #295A60; font-size: 28px;">Login Admin PPLG</h3>
            <p class="text-muted mb-0" style="font-size: 14px;">Silakan login untuk melanjutkan ke dashboard</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="mt-4">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Oops!</strong> Ada masalah dengan login Anda.
                    <ul class="mb-0 mt-2" style="font-size: 14px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #374151; font-size: 14px;">
                    NIS / Username
                </label>
                <input type="text" 
                       class="form-control @error('username') is-invalid @enderror" 
                       name="username" 
                       value="{{ old('username') }}" 
                       required 
                       autofocus
                       placeholder="Masukkan NIS / Username Anda"
                       style="padding: 12px; border-radius: 10px; font-size: 14px;">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label fw-semibold" style="color: #374151; font-size: 14px;">
                    Password
                </label>
                <input type="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror" 
                       name="password" 
                       required
                       placeholder="Masukkan password Anda"
                       style="padding: 12px 44px 12px 12px; border-radius: 10px; font-size: 14px;">

                {{-- Icon Mata --}}
                <span id="togglePassword"
                      style="position: absolute; right: 14px; top: 43px; cursor: pointer; color: #6B7280;">
                    <i class="bi bi-eye"></i>
                </span>

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" 
                       class="form-check-input" 
                       name="remember" 
                       id="remember"
                       style="cursor: pointer;">
                <label class="form-check-label" for="remember" style="font-size: 14px; cursor: pointer;">
                    Ingat saya selama 30 hari
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-login-submit w-100 text-white">
                <span style="position: relative; z-index: 1;">Login ke Dashboard</span>
            </button>

            @if (Route::has('password.request'))
                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" 
                       class="text-decoration-none" 
                       style="color: #295A60; font-size: 14px; font-weight: 500;">
                        Lupa password?
                    </a>
                </div>
            @endif
        </form>

        <hr class="my-4">

        <div class="text-center">
            <p class="text-muted mb-0" style="font-size: 13px;">
                © {{ date('Y') }} Jurusan PPLG - SMKN 1 Kawali
            </p>
        </div>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('password');
        const btn = document.getElementById('togglePassword');
        if (!input || !btn) return;

        btn.addEventListener('click', function () {
            const icon = this.querySelector('i');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            if (icon) {
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            }
        });
    })();
</script>
@endsection
