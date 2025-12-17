@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'Beranda - PPLG')

@section('content')

{{-- ===================== --}}
{{-- HERO SECTION --}}
{{-- ===================== --}}
<section id="hero-section" class="relative rounded-2xl overflow-hidden mb-16" style="height: 549px;">
    @php 
        $heroImage = ($beranda && $beranda->hero_image) 
            ? Storage::url($beranda->hero_image) 
            : asset('image/heroimage.png'); 
    @endphp

    <img src="{{ $heroImage }}" class="w-full h-full object-cover block" alt="Hero Image" 
         style="animation: kenBurns 20s ease-in-out infinite alternate;">

    <div class="hero-gradient absolute inset-0 flex flex-col justify-center px-8 md:px-14 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4 max-w-3xl" 
            style="text-shadow: 0 2px 8px rgba(0,0,0,0.3); animation: slideUp 0.8s ease-out;">
            {{ $beranda->hero_title ?? 'Selamat Datang di Jurusan Pengembangan Perangkat Lunak dan Gim' }}
        </h1>
        <p class="text-base md:text-lg leading-relaxed max-w-2xl opacity-95"
           style="animation: slideUp 0.8s ease-out 0.2s both;">
            {{ $beranda->hero_subtitle ?? 'Membentuk masa depan teknologi melalui inovasi dan pendidikan berkualitas.' }}
        </p>
    </div>
</section>



{{-- ===================== --}}
{{-- TENTANG --}}
{{-- ===================== --}}
<section id="tentang" class="mb-16 scroll-animate">
    <div class="bg-white rounded-xl p-6 md:p-8 border border-gray-200 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-orange-300">
        <h2 class="text-2xl md:text-3xl font-bold mb-4 text-gray-800">Tentang Kami</h2>

        <div class="mt-3 text-gray-600 text-justify">
            @if($beranda && $beranda->about)
                {!! $beranda->about !!}
            @else
                Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan ilmu komputer dengan kreativitas industri
                digital untuk mencetak solusi teknologi yang relevan, inovatif, dan berdaya saing tinggi.
            @endif
        </div>
    </div>
</section>



{{-- ===================== --}}
{{-- BERITA TERBARU --}}
{{-- ===================== --}}
<section class="mb-16 scroll-animate">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl md:text-3xl font-bold">Berita Terbaru</h2>

        <a href="{{ route('berita.index') }}" 
           class="text-gray-600 text-sm hover:text-orange-accent transition-all duration-300 hover:translate-x-2">
            Lihat semua →
        </a>
    </div>

    @if($news->isEmpty())
        <p class="text-sm text-gray-500">Belum ada berita yang dipublikasikan.</p>
    @else
        <div class="row g-4 mb-12">
            @foreach($news as $item)
                @php
                    $hasThumbnail = !empty($item->thumbnail);
                @endphp

                <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                    <article class="news-card bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm d-flex flex-column h-100 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:scale-105 group">

                        {{-- Thumbnail: hanya tampil kalau ada --}}
                        @if($hasThumbnail)
                            <div class="overflow-hidden">
                                <img src="{{ Storage::url($item->thumbnail) }}" 
                                     class="w-full h-52 object-cover transition-transform duration-700 group-hover:scale-110 group-hover:rotate-2" 
                                     alt="{{ $item->title }}">
                            </div>
                        @endif

                        {{-- Body --}}
                        <div class="p-5 d-flex flex-column flex-grow-1">
                            <h3 class="text-lg font-semibold mb-2 leading-snug">
                                <a href="{{ route('berita.show', $item->slug) }}"
                                   class="text-gray-800 no-underline hover:text-orange-accent transition-colors duration-300">
                                    {{ $item->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-gray-600 mb-2">
                                {{ $item->created_at->format('d F Y') }}
                            </p>

                            <p class="text-sm text-gray-700 flex-grow-1 mb-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 110) }}
                            </p>

                            <a href="{{ route('berita.show', $item->slug) }}"
                               class="mt-auto text-teal-custom no-underline font-semibold text-sm hover:text-teal-hover transition-all duration-300 group-hover:translate-x-2">
                                baca selengkapnya...
                            </a>
                        </div>
                    </article>
                </div>

            @endforeach
        </div>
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

    .scroll-animate {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }

    .scroll-animate.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const animateElements = document.querySelectorAll('.scroll-animate');

        function checkVisibility() {
            animateElements.forEach(element => {
                const rect = element.getBoundingClientRect();
                const windowHeight = window.innerHeight || document.documentElement.clientHeight;

                if (rect.top <= windowHeight * 0.85 && rect.bottom >= 0) {
                    element.classList.add('visible');
                }
            });
        }

        window.addEventListener('scroll', checkVisibility);
        checkVisibility();
    });
</script>

@endsection