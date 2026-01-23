@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://']) ? $v : Storage::url($v);
    };
@endphp

@extends('layouts.app')

@section('title', ($proyek->judul ?? 'Detail Proyek') . ' - Jurusan PPLG')

@section('content')
<div class="min-h-screen">

    {{-- HERO SECTION --}}
    <section class="pt-2 md:pt-4">
        <div class="hero-container relative w-full rounded-lg md:rounded-xl lg:rounded-2xl overflow-hidden bg-gradient-to-b from-gray-900 via-gray-700 to-gray-500 shadow-lg group"
             style="animation: fadeIn 0.8s ease-out;">

            @php $heroImage = $proyek->thumbnail; @endphp

            @if($heroImage)
                <img src="{{ $imgUrl($heroImage) }}"
                     class="w-full h-full object-cover opacity-30 transition-all duration-700 group-hover:opacity-40 group-hover:scale-105"
                     alt="{{ $proyek->judul }}">
            @endif

            <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-black/75"></div>

            <div class="absolute inset-0 flex items-end">
                <div class="w-full px-4 sm:px-6 md:px-8 pb-5 md:pb-8">
                    <h1 class="hero-title text-2xl sm:text-3xl md:text-4xl font-bold text-white leading-tight drop-shadow-2xl transition-transform duration-500 group-hover:translate-x-2"
                        style="animation: slideUp 0.8s ease-out 0.2s both;">
                        {{ $proyek->judul ?? '-' }}
                    </h1>

                    <p class="text-gray-100 mt-2 md:mt-3 text-sm md:text-base transition-all duration-500 group-hover:translate-x-2"
                       style="animation: slideUp 0.8s ease-out 0.3s both;">
                        {{ $proyek->nama_siswa ?? '-' }}
                        @if(!empty($proyek->kelas))
                            <span class="text-white/70"> • {{ $proyek->kelas }}</span>
                        @endif
                        @if(!empty($proyek->nis))
                            <span class="text-white/70"> • NIS {{ $proyek->nis }}</span>
                        @endif
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- DETAIL CARD --}}
    <section class="pt-8 md:pt-10 pb-8 md:pb-10">
        <div class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-sm p-4 sm:p-6 md:p-8"
             style="animation: fadeInUp 0.8s ease-out 0.4s both;">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-4 mb-5 md:mb-6">
                <div>
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900">Detail Proyek</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Informasi lengkap proyek siswa.</p>
                </div>
            </div>

            <div class="space-y-4 md:space-y-5 text-sm text-gray-700">
                <div class="prose prose-sm sm:prose max-w-none leading-relaxed">
                    {!! $proyek->deskripsi ?: '<p class="text-gray-400">Deskripsi belum tersedia.</p>' !!}
                </div>

                @if(!empty($proyek->link_demo))
                    <div class="pt-3 md:pt-4 border-t border-gray-100">
                        <p class="text-gray-500 font-medium mb-1.5 text-xs sm:text-sm">Link Demo</p>
                        <a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 text-xs sm:text-sm font-medium transition-colors group">
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span class="break-all">{{ Str::limit($proyek->link_demo, 60) }}</span>
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-6 md:mt-8 pt-5 md:pt-6 border-t border-gray-100">
                <a href="{{ route('proyek.index') }}"
                   class="inline-flex items-center gap-2 px-4 md:px-5 py-2 md:py-2.5 rounded-lg md:rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs sm:text-sm font-medium transition-all duration-300 hover:shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </section>

    {{-- PROYEK LAINNYA: SAMAKAN DENGAN CARD DESKRIPSI (CARD PUTIH YANG SAMA) --}}
    @if(isset($relatedProyeks) && $relatedProyeks->count())
        <section class="pb-10 md:pb-12">
            <div class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-sm p-4 sm:p-6 md:p-8"
                 style="animation: fadeInUp 0.8s ease-out 0.55s both;">

                <div class="mb-5 md:mb-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900">
                        {{ $relatedTitle ?? 'Proyek Lainnya' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Rekomendasi proyek lain yang mungkin kamu suka.
                    </p>
                </div>

                {{-- GRID CARD: tetap style index --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                    @foreach ($relatedProyeks as $item)
                        <a href="{{ route('proyek.show', $item) }}"
                           class="group no-underline"
                           style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.08 }}s both;">
                            <div class="bg-white rounded-lg md:rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 md:hover:-translate-y-3 hover:border-teal-400 border border-transparent h-full">

                                @if($imgUrl($item->thumbnail))
                                    <div class="w-full h-40 sm:h-44 md:h-48 bg-gray-200 overflow-hidden">
                                        <img src="{{ $imgUrl($item->thumbnail) }}"
                                             alt="{{ $item->judul }}"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    </div>
                                @else
                                    <div class="w-full h-40 sm:h-44 md:h-48 bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center">
                                        <svg class="w-12 h-12 sm:w-14 sm:h-14 text-white opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                @endif

                                <div class="p-4 md:p-5 transition-colors duration-300 group-hover:bg-gray-50">
                                    <h3 class="text-gray-900 font-semibold text-base md:text-lg mb-1 group-hover:text-orange-accent transition-colors duration-300 line-clamp-2">
                                        {{ $item->judul ?? '-' }}
                                    </h3>

                                    <p class="text-gray-700 text-xs md:text-sm">
                                        {{ $item->nama_siswa ?? '-' }}
                                        @if(!empty($item->kelas))
                                            <span class="text-gray-400 text-xs"> • {{ $item->kelas }}</span>
                                        @endif
                                    </p>

                                    @if(!empty($item->deskripsi_singkat))
                                        <p class="text-gray-500 text-xs mt-2 line-clamp-2">
                                            {{ $item->deskripsi_singkat }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>
    @endif

</div>

<style>
    /* Prose styling */
    .prose p { margin: 0 0 1rem 0; }
    .prose strong { font-weight: 700; }
    .prose em { font-style: italic; }
    .prose ul, .prose ol { padding-left: 1.25rem; margin: 0 0 1rem 0; }
    .prose li { margin: 0.25rem 0; }
    .prose a { color: #0d9488; text-decoration: underline; }
    .prose a:hover { color: #0f766e; }

    /* Hero height */
    .hero-container { height: 280px; }

    /* Animations */
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    /* Clamp */
    .line-clamp-2{
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 640px){
        .hero-container { height: 220px; }
        .hero-title { font-size: 1.25rem; line-height: 1.75rem; }
    }

    @media (min-width: 1025px){
        .hero-container { height: 370px; }
    }
</style>
@endsection
