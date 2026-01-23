<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin - PPLG')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- Google Fonts - Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }

        /* ✅ kunci horizontal scroll halaman (biar yg geser cuma tabel) */
        html, body { overflow-x: hidden !important; }

        /* ✅ hilangin margin/padding default browser (biar sidebar nempel pinggir) */
        html, body { margin: 0 !important; padding: 0 !important; }

        /* ✅ fix flex overflow: child boleh shrink */
        .min-w-0 { min-width: 0; }

        /*
          OPTIONAL (tapi aman):
          kalau ada elemen #tableWrapper di halaman tertentu, swipe horizontal nempel ke tabel.
        */
        #tableWrapper{
            overflow-x: auto !important;
            overflow-y: hidden !important;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x;
            overscroll-behavior-x: contain;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F5F6FB] overflow-x-hidden">
    <div class="flex min-h-screen w-full">

        {{-- Overlay mobile --}}
        <div class="fixed inset-0 bg-black/50 z-[999] hidden" id="sidebarOverlay"></div>

        {{-- SIDEBAR --}}
        <aside
            id="sidebar"
            class="w-64 bg-white shadow-lg flex flex-col fixed left-0 top-0 h-screen overflow-y-auto z-[1000]
                   transition-transform duration-300 -translate-x-full lg:translate-x-0">

            {{-- Logo --}}
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-[#295A60] rounded-lg flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                    <h1 class="text-lg font-bold text-gray-800">Jurusan PPLG</h1>
                </div>
            </div>

            {{-- MENU --}}
            <nav class="p-4 flex-1">

                {{-- Beranda --}}
                <div class="mb-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.dashboard') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                            </path>
                        </svg>
                        <span>Beranda</span>
                    </a>
                </div>

                {{-- Data Pengguna --}}
                <div class="mb-1">
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.users.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z">
                                </path>
                            </svg>
                            <span>Data Pengguna</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>

                {{-- Data Berita --}}
                <div class="mb-1">
                    <a href="{{ route('admin.berita.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.berita.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z"
                                      clip-rule="evenodd"></path>
                                <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z"></path>
                            </svg>
                            <span>Data Berita</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>

                {{-- Data Proyek --}}
                <div class="mb-1">
                    <a href="{{ route('admin.proyek.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.proyek.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            <span>Data Proyek</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>

                {{-- Data Galeri --}}
                <div class="mb-1">
                    <a href="{{ route('admin.gallery.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.gallery.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            <span>Data Galeri</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>

                {{-- Data Guru --}}
                <div class="mb-1">
                    <a href="{{ route('admin.staffs.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('admin.staffs.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z"
                                      clip-rule="evenodd"></path>
                                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"></path>
                            </svg>
                            <span>Data Guru</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>

                {{-- Kelola Konten (dropdown) --}}
                <div class="mb-1">
                    <button type="button"
                            id="kelolaKontenBtn"
                            class="flex items-center justify-between w-full px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-[#295A60]
                                   rounded-lg text-sm font-medium transition-all duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            <span>Kelola Konten</span>
                        </div>
                        <svg class="w-4 h-4 opacity-40 transition-transform duration-300"
                             id="dropdownIcon"
                             fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>

                    <div id="kelolaKontenCollapse"
                         class="overflow-hidden transition-all duration-300"
                         style="max-height: 0;">
                        <div class="mt-1 space-y-1 pl-3">
                            <a href="{{ route('admin.beranda.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all duration-200
                                      {{ request()->routeIs('admin.beranda.*') ? 'text-[#295A60] bg-gray-50 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full flex-shrink-0"></span>
                                <span>Kelola Beranda</span>
                            </a>

                            <a href="{{ route('admin.profile.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all duration-200
                                      {{ request()->routeIs('admin.profile.*') ? 'text-[#295A60] bg-gray-50 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full flex-shrink-0"></span>
                                <span>Kelola Profil</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            {{-- Logout Button (seperti siswa) --}}
            <div class="p-4 border-t border-gray-200">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 text-red-600 hover:bg-red-50 w-full">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z"
                                  clip-rule="evenodd"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 ml-0 lg:ml-64 transition-all duration-300 min-w-0 w-full">

            {{-- ✅ Mobile Header (INI YANG KURANG DI LAYOUTMU) --}}
            <div class="lg:hidden bg-white shadow-sm p-4 sticky top-0 z-50 flex items-center justify-between">
                <button id="hamburgerBtn" class="text-gray-600 hover:text-[#295A60]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <span class="font-semibold text-gray-800">Jurusan PPLG</span>
                <div class="w-6"></div>
            </div>

            <div class="p-6 lg:p-10 min-w-0">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Toggle sidebar (mobile)
        const hamburger = document.getElementById('hamburgerBtn');
        const sidebar   = document.getElementById('sidebar');
        const overlay   = document.getElementById('sidebarOverlay');

        hamburger?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Kelola konten dropdown
        const kelolaBtn   = document.getElementById('kelolaKontenBtn');
        const kelolaDrop  = document.getElementById('kelolaKontenCollapse');
        const dropIcon    = document.getElementById('dropdownIcon');

        const isOnSubmenu = {{ request()->routeIs('admin.beranda.*', 'admin.profile.*') ? 'true' : 'false' }};

        if (isOnSubmenu && kelolaDrop) {
            kelolaDrop.style.maxHeight = kelolaDrop.scrollHeight + 'px';
            dropIcon.style.transform   = 'rotate(180deg)';
        }

        kelolaBtn?.addEventListener('click', () => {
            const open = kelolaDrop.style.maxHeight && kelolaDrop.style.maxHeight !== '0px';
            kelolaDrop.style.maxHeight = open ? '0' : kelolaDrop.scrollHeight + 'px';
            dropIcon.style.transform   = open ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    </script>

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
