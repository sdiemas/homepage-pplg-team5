@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - PPLG')

@section('content')

{{-- Header: Hallo Admin + Jam (SEJAJAR) --}}
<div class="flex items-center justify-between mb-6 sm:mb-8 gap-3 flex-nowrap" style="animation: slideDown 0.6s ease-out;">
    <div class="flex items-center gap-3 min-w-0">
        <div class="h-8 w-1 rounded-full bg-[#295A60]"></div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-semibold text-gray-900 truncate">
            Hallo, Admin <span class="align-middle">👋🏻</span>
        </h1>
    </div>

    {{-- JAM REALTIME --}}
    <div class="bg-white rounded-[20px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-4 sm:px-5 py-3 border border-gray-100 flex items-center gap-3 flex-shrink-0">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#DFF3EA] flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#295A60]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="text-right leading-tight flex-1">
            <div class="text-[10px] sm:text-[11px] text-gray-500" id="adminDate">-</div>
            <div class="text-base sm:text-lg font-bold text-gray-900 tracking-wide" id="adminClock">--:--:--</div>
        </div>
    </div>
</div>


{{-- Stats Cards (RESPONSIF) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-8 sm:mb-10">
    {{-- Jumlah Pengguna --}}
    <div class="bg-white rounded-[20px] sm:rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-6 sm:px-8 py-5 sm:py-7 flex items-center gap-4 sm:gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
         style="animation: fadeInUp 0.6s ease-out 0.1s both;">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#DFF3EA] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12 flex-shrink-0">
            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z">
                </path>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Jumlah Pengguna</p>
            <p class="text-2xl sm:text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">
                {{ $totalUsers ?? 0 }}
            </p>
        </div>
    </div>

    {{-- Jumlah Berita --}}
    <div class="bg-white rounded-[20px] sm:rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-6 sm:px-8 py-5 sm:py-7 flex items-center gap-4 sm:gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
         style="animation: fadeInUp 0.6s ease-out 0.2s both;">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#DFF3EA] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12 flex-shrink-0">
            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z"
                      clip-rule="evenodd"></path>
                <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z"></path>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Jumlah Berita</p>
            <p class="text-2xl sm:text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">
                {{ $totalNews ?? 0 }}
            </p>
        </div>
    </div>

    {{-- Jumlah Proyek --}}
    <div class="bg-white rounded-[20px] sm:rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-6 sm:px-8 py-5 sm:py-7 flex items-center gap-4 sm:gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group sm:col-span-2 md:col-span-1"
         style="animation: fadeInUp 0.6s ease-out 0.3s both;">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#E2F7F2] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12 flex-shrink-0">
            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                      clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Jumlah Proyek</p>
            <p class="text-2xl sm:text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">
                {{ $totalProjects ?? 0 }}
            </p>
        </div>
    </div>
</div>

{{-- Judul tabel --}}
<h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4" style="animation: fadeInUp 0.6s ease-out 0.4s both;">
    Postingan Menunggu Konfirmasi
</h2>

{{-- Tabel Postingan (RESPONSIF + BISA DIGESER) --}}
<div class="bg-white rounded-[20px] sm:rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] transition-all duration-500 hover:shadow-2xl"
     style="animation: fadeInUp 0.6s ease-out 0.5s both;">

    @if(isset($pendingProjects) && $pendingProjects->count())

        {{-- ✅ WRAPPER SCROLL: INI YANG BIKIN TABEL BISA DIGESER --}}
        <div class="w-full overflow-x-auto rounded-[20px] sm:rounded-[26px]" style="-webkit-overflow-scrolling: touch;">
            {{-- ✅ min-width dipaksa biar ada konten yg bisa di-scroll di HP --}}
            <table class="min-w-[700px] w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500">
                        <th class="text-left px-4 sm:px-8 py-3 sm:py-4 w-12 sm:w-16 whitespace-nowrap text-xs sm:text-sm">No</th>
                        <th class="text-left py-3 sm:py-4 px-2 whitespace-nowrap text-xs sm:text-sm">Nama</th>
                        <th class="text-left py-3 sm:py-4 px-2 whitespace-nowrap text-xs sm:text-sm">Kelas</th>
                        <th class="text-left py-3 sm:py-4 px-2 whitespace-nowrap text-xs sm:text-sm">NIS</th>
                        <th class="text-left py-3 sm:py-4 pr-4 sm:pr-8 px-2 w-32 sm:w-40 whitespace-nowrap text-xs sm:text-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingProjects as $proyek)
                        <tr class="border-t border-gray-100 hover:bg-gray-50/60 transition-all duration-300">
                            <td class="px-4 sm:px-8 py-3 sm:py-4 text-gray-700 whitespace-nowrap text-xs sm:text-sm">
                                {{ $loop->iteration }}
                            </td>

                            <td class="py-3 sm:py-4 px-2 text-gray-800 text-xs sm:text-sm">
                                <div class="max-w-[200px] sm:max-w-[360px] truncate" title="{{ $proyek->nama_siswa }}">
                                    {{ $proyek->nama_siswa }}
                                </div>
                            </td>

                            <td class="py-3 sm:py-4 px-2 text-gray-600 whitespace-nowrap text-xs sm:text-sm">
                                {{ $proyek->kelas }}
                            </td>

                            <td class="py-3 sm:py-4 px-2 text-gray-600 whitespace-nowrap text-xs sm:text-sm">
                                {{ $proyek->nis }}
                            </td>

                            <td class="py-3 pr-4 sm:pr-8 px-2 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 sm:gap-2">

                                    {{-- ✅ Lihat: PREVIEW ADMIN (bukan route publik) --}}
                                    <a href="{{ route('admin.proyek.preview', $proyek) }}"
                                       class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-[#FFC94A] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                       title="Preview Proyek">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 3C5 3 1.73 7.11.46 9.58a1 1 0 000 .84C1.73 12.89 5 17 10 17s8.27-4.11 9.54-6.58a1 1 0 000-.84C18.27 7.11 15 3 10 3zm0 10a3 3 0 110-6 3 3 0 010 6z"></path>
                                        </svg>
                                    </a>

                                    {{-- Setujui --}}
                                    <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-[#22C55E] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                                title="Approve">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.435a1 1 0 111.414-1.414l3.05 3.05 6.657-6.657a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </form>

                                    {{-- Tolak --}}
                                    <form action="{{ route('admin.proyek.reject', $proyek) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-[#EF4444] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                                title="Reject">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="py-12 sm:py-16 flex flex-col items-center justify-center px-4">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4 transition-transform duration-500 hover:scale-110">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293L18 8v11a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-sm sm:text-base font-semibold text-gray-800 mb-1 text-center">Tidak Ada Postingan</h3>
            <p class="text-xs sm:text-sm text-gray-500 text-center">Tidak ada postingan yang menunggu konfirmasi saat ini.</p>
        </div>
    @endif
</div>

<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Custom scrollbar untuk tabel */
    @media (min-width: 640px) {
        .overflow-x-auto::-webkit-scrollbar {
            height: 8px;
        }
        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #295A60;
            border-radius: 10px;
        }
        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #1d4347;
        }
    }
</style>

{{-- SCRIPT JAM REALTIME --}}
<script>
(function () {
    const clockEl = document.getElementById('adminClock');
    const dateEl  = document.getElementById('adminDate');
    if (!clockEl || !dateEl) return;

    const pad = (n) => String(n).padStart(2, '0');

    function render() {
        const now = new Date();

        // HH:mm:ss
        clockEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;

        // Hari, dd Mon yyyy (Indonesia)
        dateEl.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    render();
    setInterval(render, 1000);
})();
</script>

@endsection