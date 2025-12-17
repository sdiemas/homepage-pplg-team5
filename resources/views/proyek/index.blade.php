@extends('layouts.app')

@section('title', 'Proyek - Jurusan PPLG')

@section('content')

{{-- HERO SECTION --}}
<section id="hero-section" class="relative w-full h-[400px] rounded-2xl overflow-hidden mb-12">

    @if(isset($pengaturan) && $pengaturan && $pengaturan->hero_background)
        <div class="absolute inset-0">
            <img src="{{ Storage::url($pengaturan->hero_background) }}"
                 alt="Hero Proyek"
                 class="w-full h-full object-cover"
                 style="animation: kenBurns 20s ease-in-out infinite alternate;">
        </div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-teal-600 via-blue-700 to-slate-800">
            <div class="absolute inset-0"
                 style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;">
            </div>
        </div>
    @endif

    <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-8 md:px-12">
        <h1 class="text-white text-4xl md:text-5xl font-bold mb-3"
            style="text-shadow: 0 2px 8px rgba(0,0,0,0.3); animation: slideUp 0.8s ease-out;">
            {{ $pengaturan->hero_judul ?? 'Proyek Pembuatan Aplikasi dan Website Siswa PPLG SMKN 1 Kawali' }}
        </h1>
        <p class="text-white text-base md:text-lg max-w-3xl font-medium opacity-95"
           style="animation: slideUp 0.8s ease-out 0.2s both;">
            {{ $pengaturan->hero_subjudul ?? 'Proyek ini bertujuan mengembangkan aplikasi dan website sebagai implementasi kompetensi siswa PPLG SMKN 1 Kawali dalam bidang teknologi.' }}
        </p>
    </div>
</section>

{{-- PROJECT GRID --}}
<section class="mb-12">
    @if($proyeks->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($proyeks as $proyek)
                <a href="{{ route('proyek.show', $proyek) }}" class="group no-underline"
                   style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.1 }}s both;">
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 hover:border-teal-400 border border-transparent">
                        
                        @if($proyek->thumbnail)
                            <div class="w-full h-48 bg-gray-200 overflow-hidden">
                                <img src="{{ Storage::url($proyek->thumbnail) }}"
                                     alt="{{ $proyek->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-gray-300 to-gray-400"></div>
                        @endif
                        
                        <div class="p-5 transition-colors duration-300 group-hover:bg-gray-50">
                            <h3 class="text-gray-900 font-semibold text-lg mb-1 group-hover:text-orange-accent transition-colors duration-300">
                                {{ $proyek->judul }}
                            </h3>
                            <p class="text-gray-700 text-sm">
                                {{ $proyek->nama_siswa }}
                                @if($proyek->kelas)
                                    <span class="text-gray-400 text-xs"> • {{ $proyek->kelas }}</span>
                                @endif
                            </p>

                            @if($proyek->deskripsi_singkat)
                                <p class="text-gray-500 text-xs mt-2 line-clamp-2">
                                    {{ $proyek->deskripsi_singkat }}
                                </p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $proyeks->links() }}
        </div>
    @else
        <p class="text-center text-gray-500 text-sm">
            Belum ada proyek yang dipublikasikan.
        </p>
    @endif
</section>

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
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style>

@endsection