@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - PPLG')

@section('content')

{{-- Header: Hallo Admin + Logout --}}
<div class="flex items-center justify-between mb-8" style="animation: slideDown 0.6s ease-out;">
    <div class="flex items-center gap-3">
        <div class="h-8 w-1 rounded-full bg-[#295A60]"></div>
        <h1 class="text-2xl md:text-3xl font-semibold text-gray-900">
            Hallo, Admin <span class="align-middle">👋🏻</span>
        </h1>
    </div>

    {{-- Logout desktop --}}
    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
        @csrf
        <button
            type="submit"
            class="text-red-500 font-semibold text-sm px-5 py-2.5 rounded-lg hover:bg-red-50 transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
            Logout
        </button>
    </form>
</div>

{{-- Logout mobile --}}
<form method="POST" action="{{ route('logout') }}" class="md:hidden mb-4" style="animation: slideDown 0.6s ease-out 0.1s both;">
    @csrf
    <button
        type="submit"
        class="w-full text-center text-red-500 font-semibold text-sm px-4 py-2.5 rounded-lg bg-white hover:bg-red-50 transition-all duration-300 hover:shadow-md">
        Logout
    </button>
</form>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    {{-- Jumlah Pengguna --}}
    <div class="bg-white rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-8 py-7 flex items-center gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
         style="animation: fadeInUp 0.6s ease-out 0.1s both;">
        <div class="w-16 h-16 rounded-full bg-[#DFF3EA] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12">
            <svg class="w-8 h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z">
                </path>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-500 mb-1">Jumlah Pengguna</p>
            <p class="text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">{{ $totalUsers ?? 0 }}</p>
        </div>
    </div>

    {{-- Jumlah Berita --}}
    <div class="bg-white rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-8 py-7 flex items-center gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
         style="animation: fadeInUp 0.6s ease-out 0.2s both;">
        <div class="w-16 h-16 rounded-full bg-[#E6F0FF] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12">
            <svg class="w-8 h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z"
                      clip-rule="evenodd"></path>
                <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z"></path>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-500 mb-1">Jumlah Berita</p>
            <p class="text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">{{ $totalNews ?? 0 }}</p>
        </div>
    </div>

    {{-- Jumlah Proyek --}}
    <div class="bg-white rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] px-8 py-7 flex items-center gap-6 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
         style="animation: fadeInUp 0.6s ease-out 0.3s both;">
        <div class="w-16 h-16 rounded-full bg-[#E2F7F2] flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-12">
            <svg class="w-8 h-8 text-[#295A60]" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                      clip-rule="evenodd"></path>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-500 mb-1">Jumlah Proyek</p>
            <p class="text-3xl font-bold text-gray-900 transition-colors duration-300 group-hover:text-[#295A60]">{{ $totalProjects ?? 0 }}</p>
        </div>
    </div>
</div>

{{-- Judul tabel --}}
<h2 class="text-xl font-semibold text-gray-900 mb-4" style="animation: fadeInUp 0.6s ease-out 0.4s both;">
    Postingan Menunggu Konfirmasi
</h2>

{{-- Tabel Postingan --}}
<div class="bg-white rounded-[26px] shadow-[0_20px_45px_rgba(15,23,42,0.06)] overflow-hidden transition-all duration-500 hover:shadow-2xl"
     style="animation: fadeInUp 0.6s ease-out 0.5s both;">
    @if(isset($pendingProjects) && $pendingProjects->count())
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-500">
                    <th class="text-left px-8 py-4 w-16">No</th>
                    <th class="text-left py-4">Nama</th>
                    <th class="text-left py-4">Kelas</th>
                    <th class="text-left py-4">NIS</th>
                    <th class="text-left py-4 pr-8 w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingProjects as $proyek)
                    <tr class="border-t border-gray-100 hover:bg-gray-50/60 transition-all duration-300">
                        <td class="px-8 py-4 text-gray-700">
                            {{ $loop->iteration }}
                        </td>
                        <td class="py-4 text-gray-800">
                            {{ $proyek->nama_siswa }}
                        </td>
                        <td class="py-4 text-gray-600">
                            {{ $proyek->kelas }}
                        </td>
                        <td class="py-4 text-gray-600">
                            {{ $proyek->nis }}
                        </td>
                        <td class="py-3 pr-8">
                            <div class="flex items-center gap-2">

                                {{-- Lihat: ke route publik memakai slug --}}
                                <a href="{{ route('proyek.show', $proyek->slug) }}"
                                   class="w-8 h-8 rounded-lg bg-[#FFC94A] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 3C5 3 1.73 7.11.46 9.58a1 1 0 000 .84C1.73 12.89 5 17 10 17s8.27-4.11 9.54-6.58a1 1 0 000-.84C18.27 7.11 15 3 10 3zm0 10a3 3 0 110-6 3 3 0 010 6z"></path>
                                    </svg>
                                </a>

                                {{-- Setujui --}}
                                <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="w-8 h-8 rounded-lg bg-[#22C55E] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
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
                                            class="w-8 h-8 rounded-lg bg-[#EF4444] flex items-center justify-center text-white text-xs transition-all duration-300 hover:scale-110 hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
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
    @else
        <div class="py-16 flex flex-col items-center justify-center">
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4 transition-transform duration-500 hover:scale-110">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293L18 8v11a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-800 mb-1">Tidak Ada Postingan</h3>
            <p class="text-sm text-gray-500">Tidak ada postingan yang menunggu konfirmasi saat ini.</p>
        </div>
    @endif
</div>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

@endsection