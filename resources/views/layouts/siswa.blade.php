<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- Google Fonts - Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>

    @stack('styles')
</head>

<body class="bg-[#F5F6FB]">
<div class="flex min-h-screen">

    {{-- ✅ Overlay: saat hidden, jangan tangkap klik --}}
    <div
        class="fixed inset-0 bg-black/50 z-[999] hidden pointer-events-none"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="w-64 bg-white shadow-lg flex flex-col fixed h-screen overflow-y-auto z-[1000]
                  transition-transform duration-300 -translate-x-full lg:translate-x-0">
        {{-- Logo --}}
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#295A60] rounded-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h1 class="text-lg font-bold text-gray-800">Jurusan PPLG</h1>
            </div>
        </div>

        {{-- MENU --}}
        <nav class="p-4 flex-1">
            {{-- Beranda --}}
            <div class="mb-1">
                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('siswa.dashboard') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    <span>Beranda</span>
                </a>
            </div>

            {{-- Data Proyek --}}
            <div class="mb-1">
                <a href="{{ route('siswa.proyek.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('siswa.proyek.*') ? 'text-white bg-[#295A60]' : 'text-gray-600 hover:bg-gray-50 hover:text-[#295A60]' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Data Proyek</span>
                </a>
            </div>
        </nav>

        {{-- Logout Button --}}
        <div class="p-4 border-t border-gray-200">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 text-red-600 hover:bg-red-50 w-full">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 ml-0 lg:ml-64 transition-all duration-300 overflow-x-hidden">
        {{-- Mobile Header --}}
        <div class="lg:hidden bg-white shadow-sm p-4 sticky top-0 z-50 flex items-center justify-between">
            <button id="hamburgerBtn" class="text-gray-600 hover:text-[#295A60]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <span class="font-semibold text-gray-800">Jurusan PPLG</span>
            <div class="w-6"></div>
        </div>

        <div class="p-6 lg:p-10">
            @yield('content')
        </div>
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('hamburgerBtn');

    function openSidebar(){
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        overlay.classList.remove('pointer-events-none');
    }

    function closeSidebar(){
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        overlay.classList.add('pointer-events-none');
    }

    btn?.addEventListener('click', () => {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        isClosed ? openSidebar() : closeSidebar();
    });

    overlay?.addEventListener('click', closeSidebar);

    // ✅ kalau pindah ke desktop, pastikan overlay tidak nyangkut
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            overlay.classList.add('hidden');
            overlay.classList.add('pointer-events-none');
        }
    });
</script>

@stack('scripts')
</body>
</html>
