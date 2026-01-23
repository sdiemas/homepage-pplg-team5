@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'Beranda - PPLG')

@section('content')

{{-- Hero --}}
<section id="hero-section" class="relative rounded-2xl overflow-hidden mb-16" style="height: 350px; min-height: 350px;">
    @php
        $heroImage = ($beranda && $beranda->hero_image)
            ? Storage::url($beranda->hero_image)
            : asset('image/heroimage.png');
    @endphp

    <img src="{{ $heroImage }}"
         class="w-full h-full object-cover"
         alt="Hero Image"
         style="animation: kenBurns 20s ease-in-out infinite alternate; object-position: center;">

    <div class="hero-gradient absolute inset-0 flex flex-col justify-center px-6 md:px-14 text-white">
        <h1 class="text-xl md:text-5xl font-extrabold leading-tight mb-3 max-w-3xl"
            style="text-shadow: 0 2px 8px rgba(0,0,0,0.3); animation: slideUp 0.8s ease-out;">
            {{ $beranda->hero_title ?? 'Selamat Datang di Jurusan Pengembangan Perangkat Lunak dan Gim' }}
        </h1>

        <p class="text-sm md:text-lg leading-relaxed max-w-2xl opacity-95"
           style="animation: slideUp 0.8s ease-out 0.2s both;">
            {{ $beranda->hero_subtitle ?? 'Membentuk masa depan teknologi melalui inovasi dan pendidikan berkualitas.' }}
        </p>
    </div>
</section>

{{-- Tentang --}}
<section id="tentang" class="mb-16 scroll-animate">
    <div class="about-plain">
        <h2 class="text-2xl md:text-3xl font-bold mb-4 text-gray-900">Tentang Kami</h2>

        <div class="text-gray-700 text-justify leading-relaxed">
            @if($beranda && $beranda->about)
                {!! $beranda->about !!}
            @else
                Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan ilmu komputer dengan kreativitas industri
                digital untuk mencetak solusi teknologi yang relevan dan inovatif.
            @endif
        </div>
    </div>
</section>

{{-- Berita --}}
<section class="mb-16 scroll-animate">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Berita Terbaru</h2>

        <a href="{{ route('berita.index') }}"
           class="text-sm text-gray-600 hover:text-orange-accent transition hover:translate-x-1">
            Lihat semua →
        </a>
    </div>

    @if($news->isEmpty())
        <p class="text-sm text-gray-500">Belum ada berita yang dipublikasikan.</p>
    @else
        <div class="row g-4">
            @foreach($news as $item)
                @php
                    // ambil gambar: kalau ada field lain (photo_landscape) kamu bisa tambah di depan
                    $thumb = $item->thumbnail ?? null;

                    // support URL langsung atau storage path
                    $thumbUrl = null;
                    if ($thumb) {
                        $thumbUrl = Str::startsWith($thumb, ['http://', 'https://', '//'])
                            ? $thumb
                            : Storage::url($thumb);
                    }
                @endphp

                <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                    <article class="news-card h-100 d-flex flex-column">

                        {{-- THUMBNAIL (FIX) --}}
                        @if($thumbUrl)
                            <img src="{{ $thumbUrl }}"
                                 class="w-full h-52 object-cover"
                                 alt="{{ $item->title }}">
                        @else
                            <div class="w-full h-52 bg-gray-200"></div>
                        @endif

                        <div class="news-body d-flex flex-column flex-grow-1">
                            <h3 class="news-title">
                                <a href="{{ route('berita.show', $item->slug) }}" class="no-underline">
                                    {{ $item->title }}
                                </a>
                            </h3>

                            <span class="news-date">
                                {{ $item->created_at->format('d F Y') }}
                            </span>

                            <p class="news-excerpt flex-grow-1">
                                {{ Str::limit(strip_tags($item->content), 110) }}
                            </p>

                            <a href="{{ route('berita.show', $item->slug) }}" class="news-link mt-auto">
                                Baca selengkapnya...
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
    from { transform: scale(1); }
    to { transform: scale(1.1); }
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.scroll-animate {
    opacity: 0;
    transform: translateY(40px);
    transition: 0.6s ease;
}
.scroll-animate.visible {
    opacity: 1;
    transform: translateY(0);
}

.about-plain {
    background: transparent;
    padding: 0;
}

.news-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #eef2f7;
    box-shadow: 0 8px 24px rgba(0,0,0,.06);
    transition: 0.25s ease;
}
.news-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0,0,0,.1);
}

.news-body {
    padding: 16px 18px;
}

.news-title {
    font-size: .95rem;
    font-weight: 700;
    line-height: 1.35rem;
    margin-bottom: 4px;
}
.news-title a {
    color: #111827;
}
.news-title a:hover {
    color: #f97316;
}

.news-date {
    font-size: .75rem;
    color: #9ca3af;
    margin-bottom: 8px;
}

.news-excerpt {
    font-size: .85rem;
    color: #4b5563;
    line-height: 1.35rem;
    margin-bottom: 10px;
}

.news-link {
    font-size: .85rem;
    font-weight: 700;
    color: #f97316;
}
.news-link:hover {
    color: #ea580c;
}

/* Responsive styles untuk mobile */
@media (max-width: 768px) {
    #hero-section {
        height: 350px !important;
        border-radius: 12px;
    }
    
    .hero-gradient h1 {
        font-size: 1.25rem;
        line-height: 1.75rem;
    }
    
    .hero-gradient p {
        font-size: 0.875rem;
    }
}

@media (min-width: 769px) {
    #hero-section {
        height: 549px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const els = document.querySelectorAll('.scroll-animate');

    const onScroll = () => {
        els.forEach(el => {
            const r = el.getBoundingClientRect();
            if (r.top <= window.innerHeight * 0.85) {
                el.classList.add('visible');
            }
        });
    };

    window.addEventListener('scroll', onScroll);
    onScroll();
});
</script>

@endsection