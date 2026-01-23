@php
    use Illuminate\Support\Facades\Storage;

    // supaya pendek: data setting beranda aktif
    $b = $berandaSettings ?? null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PPLG - Jurusan Pengembangan Perangkat Lunak dan Gim')</title>

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        'gray-custom': '#F5F5F5',
                        'orange-accent': '#FF8800',
                        'teal-custom': '#295A60',
                        'teal-hover': '#0F766E',
                    }
                }
            }
        }
    </script>

    <style>
        body { line-height: 1.6; }

        .hero-gradient {
            background: linear-gradient(to right, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
        }

        .burger-line {
            width: 28px;
            height: 3px;
            background-color: #1f2937;
            transition: all 0.3s;
            border-radius: 2px;
        }
        .burger-line:nth-child(1).active { transform: translateY(9px) rotate(45deg); }
        .burger-line:nth-child(2).active { opacity: 0; transform: translateX(-20px); }
        .burger-line:nth-child(3).active { transform: translateY(-9px) rotate(-45deg); }

        .glass-nav {
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.55);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            box-shadow: 0 10px 30px rgba(15,23,42,0.25);
            transition: color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .nav-color,
        .nav-link-base {
            color: #111827;
            transition: color 0.3s ease;
        }
        .nav-link-base:hover { color: #FF8800; }
        .nav-link-active { color: #FF8800; font-weight: 600; }

        /* NAV DARK MODE (di atas hero gelap) */
        .nav-dark .nav-color,
        .nav-dark .nav-link-base { color: #ffffff; }
        .nav-dark .nav-link-base:hover { color: #FF8800; }
        .nav-dark .nav-link-active { color: #FF8800; }
        .nav-dark .burger-line { background-color: #ffffff; }

        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s, opacity .3s, transform .25s;
            opacity: 0;
            transform: translateY(-6px);
        }
        .mobile-menu-panel {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 1rem;
            border: 1px solid rgba(229,231,235,0.9);
            margin-top: .5rem;
            padding: 1rem 1.25rem;
        }
        .mobile-menu.active {
            max-height: 500px;
            opacity: 1;
            transform: translateY(0);
        }

        .btn-login { position: relative; overflow: hidden; }
        .btn-login::before {
            content: '';
            position: absolute;
            top:50%; left:50%;
            width:0; height:0;
            border-radius:50%;
            background: rgba(255,255,255,.2);
            transform:translate(-50%,-50%);
            transition: width .6s, height .6s;
        }
        .btn-login:hover::before { width:300px; height:300px; }

        /* =========================
           CONTAINER STANDAR (BARU)
           - agar semua halaman bisa sejajar
           ========================= */
        :root{
            --container-w: 1280px; /* setara max-w-screen-xl */
            --container-px: 1.5rem; /* px-6 */
        }
        @media (min-width: 768px){
            :root{
                --container-px: 2rem; /* md:px-8 */
            }
        }

        .page-container{
            max-width: var(--container-w);
            margin-left: auto;
            margin-right: auto;
            padding-left: var(--container-px);
            padding-right: var(--container-px);
        }

        /* FOOTER */
        @media (max-width: 767px) {
            .footer-mobile-center { text-align: center !important; }
            .footer-logo-mobile {
                display: block;
                margin: 0 auto 1.5rem auto;
                height: 100px;
                width: auto;
                object-fit: contain;
            }
            .footer-logo-desktop { display: none; }
        }

        @media (min-width: 768px) {
            .footer-logo-mobile { display: none; }
            .footer-logo-desktop {
                display: block;
                height: 120px;
                width: auto;
                object-fit: contain;
                margin-left: auto;
            }
        }

        .footer-section-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .footer-text {
            font-size: 14px;
            line-height: 1.6;
        }
    </style>

    @stack('styles')
</head>

<body class="m-0 font-poppins bg-gray-custom text-gray-800">

<!-- HEADER / NAVBAR -->
<header class="sticky top-4 z-50">
    <nav class="page-container mb-4">
        <div id="nav-wrapper" class="glass-nav w-full h-[75px] rounded-2xl px-4 md:px-6 flex justify-between items-center">
            @php
                $navbarLogo = ($b && $b->logo_navbar)
                    ? Storage::url($b->logo_navbar)
                    : 'https://cdn-icons-png.flaticon.com/512/6295/6295417.png';
            @endphp

            <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline font-bold text-base md:text-lg">
                <img src="{{ $navbarLogo }}" alt="logo" class="h-10 w-10 object-contain rounded">
                <span class="nav-color">
                    {{ $b->title ?? 'Jurusan PPLG' }}
                </span>
            </a>

            <ul class="hidden lg:flex gap-8 items-center">
                <li>
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-semibold">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile') }}"
                       class="{{ request()->routeIs('profile') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                        Profil
                    </a>
                </li>
                <li>
                    <a href="{{ route('berita.index') }}"
                       class="{{ request()->routeIs('berita.*') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                        Berita
                    </a>
                </li>
                <li>
                    <a href="{{ route('gallery') }}"
                       class="{{ request()->routeIs('gallery') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                        Galeri
                    </a>
                </li>
                <li>
                    <a href="{{ route('proyek.index') }}"
                       class="{{ request()->routeIs('proyek.*') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                        Proyek
                    </a>
                </li>
            </ul>

            <div class="flex gap-4 items-center">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn-login bg-teal-custom text-white px-6 py-2.5 rounded-lg font-semibold hidden lg:flex">
                            Admin
                        </a>
                    @endif

                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('siswa.dashboard') }}"
                           class="btn-login bg-teal-custom text-white px-6 py-2.5 rounded-lg font-semibold hidden lg:flex">
                            Siswa
                        </a>
                    @endif

                    {{-- Logout hanya tampil di desktop, mobile pakai yang di menu burger --}}
                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button class="bg-teal-custom text-white px-6 py-2.5 rounded-lg font-semibold">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-login bg-teal-custom text-white px-6 py-2.5 rounded-lg font-semibold hidden lg:flex">
                        Login
                    </a>
                @endauth

                <button id="burger-btn" class="lg:hidden p-2 flex flex-col gap-1.5">
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu lg:hidden">
            <div class="mobile-menu-panel">
                <ul class="flex flex-col gap-3 pt-4 pb-4">
                    <li>
                        <a href="{{ route('home') }}"
                           class="{{ request()->routeIs('home') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile') }}"
                           class="{{ request()->routeIs('profile') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent">
                            Profil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('berita.index') }}"
                           class="{{ request()->routeIs('berita.*') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent">
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}"
                           class="{{ request()->routeIs('gallery') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent">
                            Galeri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('proyek.index') }}"
                           class="{{ request()->routeIs('proyek.*') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent">
                            Proyek
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li>
                                <a href="{{ route('admin.dashboard') }}"
                                   class="block bg-teal-custom text-white text-center px-6 py-2.5 rounded-lg">
                                    Admin
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->role === 'user')
                            <li>
                                <a href="{{ route('siswa.dashboard') }}"
                                   class="block bg-teal-custom text-white text-center px-6 py-2.5 rounded-lg">
                                    Siswa
                                </a>
                            </li>
                        @endif

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full bg-teal-custom text-white px-6 py-2.5 rounded-lg">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}"
                               class="block bg-teal-custom text-white text-center px-6 py-2.5 rounded-lg">
                                Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- CONTAINER (GLOBAL) -->
<div class="page-container py-4 md:py-8">
    @yield('content')

    {{-- FOOTER --}}
    <footer class="bg-white rounded-xl p-8 md:p-10 border shadow-sm mt-12">
        @php
            $footerLogo = ($b && $b->logo_footer)
                ? Storage::url($b->logo_footer)
                : 'https://cdn-icons-png.flaticon.com/512/6295/6295417.png';

            $socials = $b->socials ?? [];
        @endphp

        {{-- Logo mobile di atas --}}
        <div class="text-center mb-4">
            <img src="{{ $footerLogo }}" alt="logo footer" class="footer-logo-mobile">
        </div>

        <div class="row gy-4 gx-4 align-items-start">

            {{-- TITLE + ADDRESS --}}
            <div class="col-lg-3 col-md-6 footer-mobile-center">
                <div class="footer-section-title">
                    {!! nl2br(e("Jurusan Pengembangan\nPerangkat Lunak dan Gim")) !!}
                </div>

                <div class="footer-text text-gray-600">
                    {!! nl2br(e($b->footer_address ?? "SMKN 1 Kawali\nJalan. Talagasari, No. 35,\nKawalimukti, Kawali Ciamis 46253")) !!}
                </div>
            </div>

            {{-- SOSMED --}}
            <div class="col-lg-3 col-md-6 footer-mobile-center">
                <div class="footer-section-title">Media Digital</div>

                <div class="footer-text text-gray-600">
                    Instagram : {{ $socials['instagram'] ?? 'username_' }}<br>
                    Tiktok    : {{ $socials['tiktok'] ?? 'username_' }}<br>
                    Youtube   : {{ $socials['youtube'] ?? 'username_' }}
                </div>
            </div>

            {{-- KONTAK --}}
            <div class="col-lg-3 col-md-6 footer-mobile-center">
                <div class="footer-section-title">Kontak Kami</div>

                <div class="footer-text text-gray-600">
                    Email   : {{ $b->footer_email ?? 'sekolah@gmail.com' }}<br>
                    Telepon : {{ $b->footer_phone ?? '(089) 001-009-098' }}
                </div>
            </div>

            {{-- LOGO DESKTOP --}}
            <div class="col-lg-3 col-md-6 text-center text-lg-end footer-mobile-center">
                <img src="{{ $footerLogo }}" alt="logo footer" class="footer-logo-desktop" style="margin-top: 0;">
            </div>
        </div>
    </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navbar + Hero Scroll Logic -->
<script>
    const burgerBtn   = document.getElementById('burger-btn');
    const mobileMenu  = document.getElementById('mobile-menu');
    const burgerLines = document.querySelectorAll('.burger-line');
    const navWrapper  = document.getElementById('nav-wrapper');

    // hero bisa beda-beda halaman: #hero-section ATAU element yang punya data-hero="true"
    const heroSection =
        document.getElementById('hero-section') ||
        document.querySelector('[data-hero="true"]');

    if (burgerBtn) {
        burgerBtn.addEventListener('click', () => {
            if (mobileMenu) mobileMenu.classList.toggle('active');
            burgerLines.forEach(line => line.classList.toggle('active'));
        });
    }

    function updateNavTheme() {
        if (!heroSection || !navWrapper) return;

        const heroRect = heroSection.getBoundingClientRect();
        const navRect  = navWrapper.getBoundingClientRect();
        const navCenterY = navRect.top + navRect.height / 2;

        const overHero = navCenterY >= heroRect.top && navCenterY <= heroRect.bottom;

        if (overHero) navWrapper.classList.add('nav-dark');
        else navWrapper.classList.remove('nav-dark');
    }

    window.addEventListener('scroll', updateNavTheme);
    window.addEventListener('resize', updateNavTheme);
    window.addEventListener('load', updateNavTheme);
</script>

<!-- COPYRIGHT SHORT FOOTER -->
<footer class="py-6 text-center text-gray-600 text-sm">
    © {{ date('Y') }} PPLG — SMKN 1 Kawali
</footer>

@stack('scripts')
</body>
</html>
