@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- SEARCH - submit lewat Enter / tombol search --}}
    <form method="GET" action="{{ route('berita.index') }}" class="mb-8" style="animation: slideDown 0.6s ease-out;">
        <div class="flex items-center bg-gray-100 border border-gray-300 rounded-full px-5 py-3 shadow-sm gap-3 transition-all duration-300 hover:shadow-md hover:border-teal-400">
            {{-- Icon search kiri --}}
            <svg class="w-5 h-5 text-gray-400 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
            </svg>

            {{-- Input pencarian --}}
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari berita atau kegiatan..."
                class="w-full border-0 focus:ring-0 text-gray-600 bg-transparent placeholder-gray-400"
                autocomplete="off"
                inputmode="search"
            >

            {{-- Tombol submit (enak buat user HP) --}}
            <button
                type="submit"
                class="flex-shrink-0 w-9 h-9 rounded-full bg-teal-600 text-white flex items-center justify-center hover:bg-teal-700 transition-all duration-300 hover:scale-110"
                aria-label="Cari"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                </svg>
            </button>
        </div>
    </form>

    {{-- JIKA KOSONG --}}
    @if ($posts->isEmpty())
        <p class="text-center text-gray-500 text-sm">
            @if(request('q'))
                Tidak ada berita yang cocok dengan pencarian "{{ request('q') }}".
            @else
                Belum ada berita yang tersedia.
            @endif
        </p>
    @endif

    {{-- GRID BERITA --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($posts as $post)
            <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:border-teal-400 group"
                 style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.1 }}s both;">

                {{-- Thumbnail --}}
                @if($post->thumbnail)
                    <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                        <img
                            src="{{ Storage::url($post->thumbnail) }}"
                            class="w-full h-48 object-cover transition-transform duration-700 group-hover:scale-110"
                            alt="{{ $post->title }}"
                        >
                    </a>
                @endif

                {{-- Info --}}
                <div class="p-5 transition-colors duration-300 group-hover:bg-gray-50">
                    <a href="{{ route('berita.show', $post->slug) }}">
                        <h3 class="font-semibold text-gray-900 text-base leading-tight hover:text-teal-700 transition-colors duration-300">
                            {{ Str::limit($post->title, 80) }}
                        </h3>
                    </a>

                    <p class="text-sm text-gray-500 mt-2">
                        {{ $post->created_at->translatedFormat('d F Y') }}
                    </p>

                    <a href="{{ route('berita.show', $post->slug) }}"
                       class="text-orange-500 text-sm font-semibold mt-3 inline-block hover:text-orange-600 transition-all duration-300 group-hover:translate-x-2">
                        Baca selengkapnya...
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- CUSTOM PAGINATION --}}
    @if ($posts->hasPages())
        @php
            $current = $posts->currentPage();
            $last    = $posts->lastPage();
            $range   = 1;
        @endphp

        <div class="flex justify-center items-center mt-12 gap-2">

            {{-- Previous Button --}}
            @if ($posts->onFirstPage())
                <span class="w-10 h-10 flex items-center justify-center text-gray-400 cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </span>
            @else
                <a href="{{ $posts->previousPageUrl() }}"
                   class="w-10 h-10 flex items-center justify-center text-gray-600 hover:text-teal-700 transition-all duration-300 hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            @php
                $start = max(1, $current - $range);
                $end   = min($last, $current + $range);
            @endphp

            {{-- Halaman 1 --}}
            @if ($start > 1)
                <a href="{{ $posts->url(1) }}"
                   class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                    1
                </a>

                @if ($start > 2)
                    @php
                        $middlePageLeft = floor(($start + 1) / 2);
                    @endphp
                    <a href="{{ $posts->url($middlePageLeft) }}"
                       class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-teal-700 hover:bg-gray-50 rounded-lg transition-all duration-300 hover:scale-110"
                       title="Halaman {{ $middlePageLeft }}">
                        ...
                    </a>
                @endif
            @endif

            {{-- Range tengah --}}
            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $current)
                    <span class="w-10 h-10 flex items-center justify-center bg-teal-700 text-white rounded-lg font-semibold shadow-md scale-110">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $posts->url($page) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            {{-- Halaman terakhir --}}
            @if ($end < $last)
                @if ($end < $last - 1)
                    @php
                        $middlePageRight = ceil(($end + $last) / 2);
                    @endphp
                    <a href="{{ $posts->url($middlePageRight) }}"
                       class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-teal-700 hover:bg-gray-50 rounded-lg transition-all duration-300 hover:scale-110"
                       title="Halaman {{ $middlePageRight }}">
                        ...
                    </a>
                @endif

                <a href="{{ $posts->url($last) }}"
                   class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                    {{ $last }}
                </a>
            @endif

            {{-- Next Button --}}
            @if ($posts->hasMorePages())
                <a href="{{ $posts->nextPageUrl() }}"
                   class="w-10 h-10 flex items-center justify-center text-gray-600 hover:text-teal-700 transition-all duration-300 hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <span class="w-10 h-10 flex items-center justify-center text-gray-400 cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            @endif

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
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style>
@endsection