@extends('layouts.app')

@section('title', $proyek->judul . ' - Jurusan PPLG')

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

        {{-- Deskripsi singkat = PLAIN TEXT --}}
        @if($proyek->deskripsi_singkat)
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
            @if($proyek->deskripsi)
                {{-- Deskripsi lengkap = HTML dari Quill --}}
                <div class="prose max-w-none">
                    {!! $proyek->deskripsi !!}
                </div>
            @else
                <p>Belum ada deskripsi lengkap yang ditambahkan untuk proyek ini.</p>
            @endif

            @if($proyek->link_demo)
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

<div class="mb-8" style="animation: fadeInUp 0.8s ease-out 0.6s both;">
    <a href="{{ route('proyek.index') }}"
       class="inline-flex items-center gap-2 bg-teal-custom hover:bg-teal-hover text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 no-underline hover:shadow-lg hover:-translate-y-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Proyek
    </a>
</div>

<style>
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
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

@endsection@extends('layouts.app')

@section('title', $proyek->judul . ' - Jurusan PPLG')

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

        {{-- Deskripsi singkat = PLAIN TEXT --}}
        @if($proyek->deskripsi_singkat)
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
            @if($proyek->deskripsi)
                {{-- Deskripsi lengkap = HTML dari Quill --}}
                <div class="prose max-w-none">
                    {!! $proyek->deskripsi !!}
                </div>
            @else
                <p>Belum ada deskripsi lengkap yang ditambahkan untuk proyek ini.</p>
            @endif

            @if($proyek->link_demo)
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

<div class="mb-8" style="animation: fadeInUp 0.8s ease-out 0.6s both;">
    <a href="{{ route('proyek.index') }}"
       class="inline-flex items-center gap-2 bg-teal-custom hover:bg-teal-hover text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 no-underline hover:shadow-lg hover:-translate-y-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Proyek
    </a>
</div>

<style>
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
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