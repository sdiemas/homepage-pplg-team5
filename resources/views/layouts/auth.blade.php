<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PPLG</title>
    
    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }

        /* Left Side - Form */
        .login-left {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .logo-section img {
            width: 48px;
            height: 48px;
        }

        .logo-section h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }

        .login-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .input-wrapper:focus-within {
            border-color: #295A60;
            background: white;
            box-shadow: 0 0 0 4px rgba(41, 90, 96, 0.1);
        }

        .input-icon {
            padding: 16px;
            background: transparent;
            border-right: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        .input-wrapper:focus-within .input-icon {
            border-right-color: #295A60;
            color: #295A60;
        }

        .form-control {
            flex: 1;
            border: none;
            background: transparent;
            padding: 16px 20px;
            font-size: 15px;
            color: #1f2937;
            outline: none;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .btn-login {
            width: 100%;
            background: #295A60;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #1e4449;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(41, 90, 96, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Right Side - Illustration */
        .login-right {
            flex: 1;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 40px;
        }

        .illustration-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .illustration-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
        }

        /* Cyber decoration effects */
        .cyber-circle {
            position: absolute;
            border: 2px solid rgba(0, 255, 255, 0.2);
            border-radius: 50%;
            animation: pulse 3s ease-in-out infinite;
        }

        .cyber-circle:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation-delay: 0s;
        }

        .cyber-circle:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: -50px;
            left: -50px;
            animation-delay: 1s;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.3;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.6;
            }
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .login-container {
                flex-direction: column;
            }

            .login-right {
                min-height: 300px;
                order: -1;
            }

            .login-left {
                padding: 40px 30px;
            }

            .login-header h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 10px;
            }

            .login-container {
                border-radius: 16px;
            }

            .login-left {
                padding: 30px 20px;
            }

            .logo-section {
                margin-bottom: 30px;
            }

            .logo-section h1 {
                font-size: 20px;
            }

            .login-header h2 {
                font-size: 24px;
            }

            .login-header p {
                font-size: 14px;
                margin-bottom: 30px;
            }

            .form-control,
            .btn-login {
                font-size: 14px;
                padding: 14px 16px;
            }

            .input-icon {
                padding: 14px;
            }
        }

        /* Error Alert */
        .alert {
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* SVG Icons */
        .icon-user, .icon-lock {
            width: 20px;
            height: 20px;
        }

        /* ✅ Tambahan: tombol icon mata (tanpa ubah struktur) */
        .toggle-password {
            border: none;
            background: transparent;
            padding: 0 16px;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            cursor: pointer;
            user-select: none;
        }

        .input-wrapper:focus-within .toggle-password {
            color: #295A60;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Left Side - Form -->
        <div class="login-left">
            <div class="logo-section">
                <img src="https://cdn-icons-png.flaticon.com/512/6295/6295417.png" alt="Logo PPLG">
                <h1>Jurusan PPLG</h1>
            </div>

            <div class="login-header">
                <h2>Halaman Log In</h2>
                <p>Login untuk mengakses Dashboard</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Error!</strong> {{ $errors->first() }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="icon-user" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username"
                            name="username" 
                            value="{{ old('username') }}"
                            required 
                            autofocus
                            placeholder="Masukkan NIS / Username Anda">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="icon-lock" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password"
                            name="password" 
                            required
                            placeholder="Masukkan password Anda">

                        <!-- ✅ Icon Mata (langsung ada karena SVG inline) -->
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <!-- eye -->
                            <svg id="iconEye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <!-- eye-off (hidden by default) -->
                            <svg id="iconEyeOff" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3l18 18"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10.58 10.58A3 3 0 0012 15a3 3 0 002.42-4.42"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9.88 5.09A9.953 9.953 0 0112 5c4.48 0 8.27 2.94 9.54 7a9.99 9.99 0 01-4.12 5.36"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6.61 6.61A9.99 9.99 0 002.46 12c1.27 4.06 5.06 7 9.54 7 1.05 0 2.06-.16 3-.46"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Log In
                </button>

                <div style="text-align: center; margin-top: 24px;">
                    <a href="{{ route('home') }}" style="color: #295A60; text-decoration: none; font-size: 14px; font-weight: 500;">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>

        <!-- Right Side - Illustration -->
        <div class="login-right">
            <div class="cyber-circle"></div>
            <div class="cyber-circle"></div>
            <div class="illustration-wrapper">
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80" alt="Cyber Illustration">
            </div>
        </div>
    </div>

    <script>
        // ✅ Toggle show/hide password (tanpa dependency)
        (function () {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePassword');
            const eye = document.getElementById('iconEye');
            const eyeOff = document.getElementById('iconEyeOff');

            if (!input || !btn) return;

            btn.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';

                if (eye && eyeOff) {
                    eye.style.display = isHidden ? 'none' : 'block';
                    eyeOff.style.display = isHidden ? 'block' : 'none';
                }

                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
