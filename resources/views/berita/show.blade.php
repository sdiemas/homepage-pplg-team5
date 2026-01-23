@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    // SMART URL: link langsung OR storage path
    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    // =========================
    // 1) Ambil HTML asli dari DB
    // =========================
    $rawHtml = $post->description ?: $post->content ?: '';

    // =========================
    // 2) Ambil paragraf <p>...</p> lalu buang paragraf kosong (<p><br></p>)
    // =========================
    $paragraphs = [];
    if (is_string($rawHtml) && trim($rawHtml) !== '') {
        preg_match_all('/<p\b[^>]*>.*?<\/p>/is', $rawHtml, $m);
        $paragraphs = $m[0] ?? [];

        $paragraphs = array_values(array_filter($paragraphs, function ($p) {
            $plain = trim(strip_tags(str_replace('&nbsp;', ' ', $p)));
            $onlyBr = preg_replace('/\s+/', '', strtolower($p));
            $onlyBr = ($onlyBr === '<p><br></p>' || $onlyBr === '<p><br/></p>' || $onlyBr === '<p><br></br></p>');
            return $plain !== '' && !$onlyBr;
        }));
    }

    // =========================
    // 3) Mapping bagian: atas / tengah / bawah (biar mirip layout screenshot)
    // =========================
    $pTop  = $paragraphs[0] ?? '';
    $pMid  = ($paragraphs[1] ?? '') . ($paragraphs[2] ?? '');
    $pRest = count($paragraphs) > 3 ? implode('', array_slice($paragraphs, 3)) : '';

    // HERO image: prioritas landscape -> thumbnail
    $heroImage = $post->photo_landscape ?: $post->thumbnail;

    // Side image: prioritas square -> thumbnail -> landscape
    $sideImage = $post->photo_square ?: $post->thumbnail ?: $post->photo_landscape;
@endphp

@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="min-h-screen bg-[#F7F8FB]">

    {{-- HERO (SAMA KAYAK SCREENSHOT) --}}
    <div class="max-w-6xl mx-auto px-6 pt-10">
        <div class="relative w-full h-[320px] md:h-[360px] rounded-2xl overflow-hidden shadow-lg">

            @if($heroImage)
                <img src="{{ $imgUrl($heroImage) }}"
                     class="absolute inset-0 w-full h-full object-cover"
                     alt="{{ $post->title }}">
                <div class="absolute inset-0 bg-black/35"></div>
            @else
                {{-- kalau gak ada gambar: gradient abu --}}
                <div class="absolute inset-0 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-500"></div>
                <div class="absolute inset-0 bg-black/10"></div>
            @endif

            <div class="relative z-10 h-full flex flex-col justify-end px-8 pb-8">
                <h1 class="text-white text-2xl md:text-4xl font-extrabold leading-tight drop-shadow">
                    {{ $post->title }}
                </h1>
                <p class="text-white/90 mt-2 text-sm md:text-base">
                    {{ $post->created_at->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="max-w-6xl mx-auto px-6 pt-10 pb-10">

        {{-- Paragraf atas full --}}
        <div class="content-prose text-gray-900 leading-relaxed text-justify">
            {!! $pTop ?: '<p class="text-gray-500">Konten belum tersedia.</p>' !!}
        </div>

        {{-- Tengah: kiri teks + kanan gambar (SAMA KAYAK SCREENSHOT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-10 items-start">

            <div class="content-prose text-gray-900 leading-relaxed text-justify">
                {!! $pMid !!}
            </div>

            <div class="rounded-2xl overflow-hidden bg-white shadow-md border border-gray-100">
                @if($sideImage)
                    <img src="{{ $imgUrl($sideImage) }}"
                         class="w-full h-[360px] object-cover"
                         alt="{{ $post->title }}">
                @else
                    <div class="w-full h-[360px] bg-gray-200"></div>
                @endif
            </div>

        </div>

        {{-- Bawah full --}}
        @if(trim($pRest) !== '')
            <div class="content-prose text-gray-900 leading-relaxed text-justify mt-10">
                {!! $pRest !!}
            </div>
        @endif

    </div>

    {{-- BERITA LAINNYA (3 CARD KAYAK SCREENSHOT) --}}
    <div class="pb-16">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-8">
                Berita lainnya
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($relatedPosts as $item)
                    @php
                        $thumb = $item->photo_landscape ?: $item->thumbnail;
                    @endphp

                    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
                        <a href="{{ route('berita.show', $item->slug) }}" class="block overflow-hidden">
                            @if($thumb)
                                <img src="{{ $imgUrl($thumb) }}"
                                     class="w-full h-44 object-cover"
                                     alt="{{ $item->title }}">
                            @else
                                <div class="w-full h-44 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400"></div>
                            @endif
                        </a>

                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm leading-snug">
                                <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-teal-700">
                                    {{ Str::limit($item->title, 80) }}
                                </a>
                            </h3>

                            <p class="text-xs text-gray-500 mt-2">
                                {{ $item->created_at->translatedFormat('d F Y') }}
                            </p>

                            <a href="{{ route('berita.show', $item->slug) }}"
                               class="text-orange-500 text-sm font-semibold mt-3 inline-block hover:text-orange-600">
                                Baca selengkapnya...
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>

</div>

<style>
    /* TYPOGRAPHY KONTEN */
    .content-prose p { margin: 0 0 18px 0; }
    .content-prose strong { font-weight: 700; }
    .content-prose em { font-style: italic; }
    .content-prose ul, .content-prose ol { padding-left: 1.25rem; margin: 0 0 18px 0; }
    .content-prose li { margin: 6px 0; }
</style>
@endsection
