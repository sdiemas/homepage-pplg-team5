@extends('layouts.app')

@section('title', ($proyek->judul ?? 'Preview Proyek') . ' - Preview Admin')

@section('content')

{{-- HERO SECTION --}}
<section id="hero-section" class="relative w-full h-[400px] rounded-2xl overflow-hidden mb-12">

    @if($proyek->thumbnail)
        <div class="absolute inset-0">
            <img src="{{ Storage::url($proyek->thumbnail) }}"
                 alt="{{ $proyek->judul }}"
                 class="w-full h-full object-cover"
                 style="animation: kenBurns 20s ease-in-out infinite alternate;">
        </div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-gray-400 via-gray-500 to-gray-600"></div>
    @endif

    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-8 md:px-12">
        <h1 class="text-white text-4xl md:text-5xl font-bold mb-3"
            style="text-shadow: 0 2px 8px rgba(0,0,0,0.3); animation: slideUp 0.8s ease-out;">
            {{ $proyek->judul }}
        </h1>

        <p class="text-white text-base md:text-lg font-medium opacity-95"
           style="animation: slideUp 0.8s ease-out 0.2s both;">
            Pembuat : {{ $proyek->nama_siswa }}
        </p>

        <p class="text-gray-100 text-sm mt-2"
           style="animation: slideUp 0.8s ease-out 0.3s both;">
            Kelas: {{ $proyek->kelas ?? '-' }} • NIS: {{ $proyek->nis ?? '-' }}
        </p>

        {{-- Badge status admin --}}
        <div class="mt-4" style="animation: slideUp 0.8s ease-out 0.35s both;">
            @php
                $status = $proyek->status ?? '-';
                $isPub  = (bool) ($proyek->is_published ?? false);
                $badge =
                    $status === 'pending'  ? 'bg-yellow-500/90' :
                    ($status === 'diterima' ? 'bg-green-600/90' :
                    ($status === 'ditolak'  ? 'bg-red-600/90' : 'bg-gray-600/90'));
            @endphp

            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold text-white {{ $badge }}">
                Status: {{ strtoupper($status) }}
                <span class="opacity-80">•</span>
                Publik: {{ $isPub ? 'YA' : 'BELUM' }}
            </span>
        </div>

        {{-- Deskripsi singkat = PLAIN TEXT --}}
        @if(!empty($proyek->deskripsi_singkat))
            <p class="text-gray-100 text-base mt-3 max-w-2xl"
               style="animation: slideUp 0.8s ease-out 0.4s both;">
                {{ $proyek->deskripsi_singkat }}
            </p>
        @endif
    </div>
</section>

{{-- DESCRIPTION SECTION --}}
<section class="mb-12" style="animation: fadeInUp 0.8s ease-out 0.5s both;">
    <div class="bg-white rounded-xl p-8 md:p-10 shadow-sm transition-all duration-500 hover:shadow-xl hover:-translate-y-1">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
            Deskripsi Lengkap
        </h2>

        <div class="space-y-4 text-gray-700 text-base leading-relaxed">
            @if(!empty($proyek->deskripsi))
                {{-- Deskripsi lengkap = HTML dari Quill --}}
                <div class="prose max-w-none">
                    {!! $proyek->deskripsi !!}
                </div>
            @else
                <p>Belum ada deskripsi lengkap yang ditambahkan untuk proyek ini.</p>
            @endif

            @if(!empty($proyek->link_demo))
                <p class="italic text-gray-600">
                    Link Demo :
                    <a href="{{ $proyek->link_demo }}" target="_blank"
                       class="text-orange-accent hover:underline font-medium transition-colors duration-300">
                        {{ $proyek->link_demo }}
                    </a>
                </p>
            @endif
        </div>
    </div>
</section>

{{-- ADMIN ACTIONS --}}
<section class="mb-10" style="animation: fadeInUp 0.8s ease-out 0.58s both;">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Aksi Admin</h3>
            <p class="text-sm text-gray-600">Approve / Reject proyek ini tanpa perlu publish dulu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#22C55E] hover:bg-[#16a34a] text-white px-5 py-2.5 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    <span>Approve</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.435a1 1 0 111.414-1.414l3.05 3.05 6.657-6.657a1 1 0 011.414 0z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </form>

            <form action="{{ route('admin.proyek.reject', $proyek) }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#EF4444] hover:bg-[#dc2626] text-white px-5 py-2.5 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    <span>Reject</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </form>

            {{-- kalau sudah publish, kasih quick link ke publik --}}
            @if(($proyek->status ?? null) === 'diterima' && !empty($proyek->slug) && !empty($proyek->is_published))
                <a href="{{ route('proyek.show', $proyek->slug) }}" target="_blank"
                   class="inline-flex items-center gap-2 bg-[#FFC94A] hover:bg-[#fbbf24] text-white px-5 py-2.5 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    Lihat Publik
                    <span>↗</span>
                </a>
            @endif
        </div>
    </div>
</section>

{{-- BACK BUTTON --}}
<div class="mb-8" style="animation: fadeInUp 0.8s ease-out 0.65s both;">
    <a href="{{ route('admin.dashboard') }}"
       class="inline-flex items-center gap-2 bg-teal-custom hover:bg-teal-hover text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 no-underline hover:shadow-lg hover:-translate-y-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Dashboard Admin
    </a>
</div>

<style>
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

@endsection
