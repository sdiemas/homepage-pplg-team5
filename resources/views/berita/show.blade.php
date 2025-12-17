@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-gray-50 min-h-screen">
    
    {{-- Hero Section dengan Photo Landscape --}}
    <div class="max-w-6xl mx-auto px-6 pt-8 pb-10">
        <div class="relative w-full h-[370px] rounded-[10px] overflow-hidden bg-gradient-to-b from-gray-900 via-gray-700 to-gray-500 shadow-lg transition-all duration-500 hover:shadow-2xl group"
             style="animation: fadeIn 0.8s ease-out;">
            @if($post->photo_landscape)
                <img src="{{ Storage::url($post->photo_landscape) }}"
                     class="w-full h-full object-cover opacity-30 transition-all duration-700 group-hover:opacity-40 group-hover:scale-105"
                     alt="{{ $post->title }}">
            @elseif($post->thumbnail)
                <img src="{{ Storage::url($post->thumbnail) }}"
                     class="w-full h-full object-cover opacity-30 transition-all duration-700 group-hover:opacity-40 group-hover:scale-105"
                     alt="{{ $post->title }}">
            @endif
            
            <div class="absolute inset-0 flex items-end">
                <div class="w-full px-8 pb-8">
                    <h1 class="text-4xl font-bold text-white leading-tight drop-shadow-2xl transition-transform duration-500 group-hover:translate-x-2"
                        style="animation: slideUp 0.8s ease-out 0.2s both;">
                        {{ $post->title }}
                    </h1>
                    <p class="text-gray-100 mt-3 text-base transition-all duration-500 group-hover:translate-x-2"
                       style="animation: slideUp 0.8s ease-out 0.3s both;">
                        {{ $post->created_at->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Content Area --}}
    <div class="max-w-6xl mx-auto px-6 pb-16">

        @php
            $hasDescriptions = $post->description_1 || $post->description_2 || $post->description_3;
        @endphp

        @if($hasDescriptions)
            {{-- Paragraf Atas (Deskripsi 1) --}}
            @if($post->description_1)
                <div class="text-gray-800 text-justify leading-relaxed mb-6"
                     style="animation: fadeInUp 0.8s ease-out 0.4s both;">
                    <p>{!! $post->description_1 !!}</p>
                </div>
            @endif

            {{-- Layout dengan Text & Gambar --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                {{-- Kolom Kiri: Deskripsi 2 --}}
                <div class="text-gray-800 text-justify leading-relaxed flex flex-col justify-start"
                     style="animation: fadeInLeft 0.8s ease-out 0.5s both;">
                    @if($post->description_2)
                        <p>{!!$post->description_2 !!}</p>
                    @endif
                </div>

                {{-- Kolom Kanan: Photo Square atau Thumbnail --}}
                <div class="rounded-lg overflow-hidden shadow-lg h-[350px] transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
                     style="animation: fadeInRight 0.8s ease-out 0.5s both;">
                    @if($post->photo_square)
                        <img src="{{ Storage::url($post->photo_square) }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="{{ $post->title }}">
                    @elseif($post->thumbnail)
                        <img src="{{ Storage::url($post->thumbnail) }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="{{ $post->title }}">
                    @endif
                </div>

            </div>

            {{-- Paragraf Akhir (Deskripsi 3) --}}
            @if($post->description_3)
                <div class="text-gray-800 text-justify leading-relaxed"
                     style="animation: fadeInUp 0.8s ease-out 0.6s both;">
                    <p>{!! $post->description_3 !!}</p>
                </div>
            @endif

        @else
            {{-- Fallback: content penuh kalau tidak ada description_1/2/3 --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 text-gray-800 text-justify leading-relaxed"
                     style="animation: fadeInLeft 0.8s ease-out 0.4s both;">
                    {!! nl2br(e($post->content)) !!}
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg h-[350px] transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group"
                     style="animation: fadeInRight 0.8s ease-out 0.4s both;">
                    @if($post->photo_square)
                        <img src="{{ Storage::url($post->photo_square) }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="{{ $post->title }}">
                    @elseif($post->photo_landscape)
                        <img src="{{ Storage::url($post->photo_landscape) }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="{{ $post->title }}">
                    @elseif($post->thumbnail)
                        <img src="{{ Storage::url($post->thumbnail) }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="{{ $post->title }}">
                    @endif
                </div>
            </div>
        @endif

    </div>

    {{-- Separator Line --}}
    <div class="max-w-6xl mx-auto px-6 mb-12">
        <div class="border-t-2 border-gray-300"></div>
    </div>

    {{-- BERITA LAINNYA --}}
    <div class="bg-white py-12">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-8"
                style="animation: fadeInUp 0.6s ease-out;">
                Berita lainnya
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($relatedPosts as $item)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:border-teal-400 group"
                     style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.1 }}s both;">

                    <a href="{{ route('berita.show', $item->slug) }}" class="block overflow-hidden">
                        @if($item->photo_landscape)
                            <img src="{{ Storage::url($item->photo_landscape) }}"
                                 class="w-full h-48 object-cover transition-transform duration-700 group-hover:scale-110"
                                 alt="{{ $item->title }}">
                        @elseif($item->thumbnail)
                            <img src="{{ Storage::url($item->thumbnail) }}"
                                 class="w-full h-48 object-cover transition-transform duration-700 group-hover:scale-110"
                                 alt="{{ $item->title }}">
                        @endif
                    </a>

                    <div class="p-5 transition-colors duration-300 group-hover:bg-gray-50">
                        <a href="{{ route('berita.show', $item->slug) }}">
                            <h3 class="font-semibold text-gray-900 text-base leading-tight hover:text-teal-700 transition-colors duration-300">
                                {{ Str::limit($item->title, 80) }}
                            </h3>
                        </a>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $item->created_at->translatedFormat('d F Y') }}
                        </p>

                        <a href="{{ route('berita.show', $item->slug) }}"
                           class="text-orange-500 text-sm font-semibold mt-3 inline-block hover:text-orange-600 transition-all duration-300 group-hover:translate-x-2">
                            Baca selengkapnya...
                        </a>
                    </div>

                </div>
                @endforeach

            </div>
        </div>
    </div>

</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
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

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
@endsection