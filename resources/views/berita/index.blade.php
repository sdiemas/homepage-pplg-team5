@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://']) ? $v : Storage::url($v);
    };
@endphp

@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-3">

    <form method="GET" action="{{ route('berita.index') }}" class="mb-8" style="animation: slideDown 0.6s ease-out;">
        <div class="flex items-center bg-gray-100 border border-gray-300 rounded-xl px-4 py-3 shadow-sm gap-3 transition-all duration-300 hover:shadow-md hover:border-teal-400">

            <!-- BUTTON SEARCH (AKTIF) DI KIRI -->
            <button
                type="submit"
                class="flex-shrink-0 w-9 h-9 rounded-full text-gray-600 flex items-center justify-center transition-all duration-300 hover:scale-110"
                aria-label="Cari"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                </svg>
            </button>

            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari berita atau kegiatan..."
                class="w-full border-0 bg-transparent text-gray-600 placeholder-gray-400
                    focus:outline-none focus:ring-0
                    focus-visible:outline-none focus-visible:ring-0"
                autocomplete="off"
                inputmode="search"
            />

        </div>

    </form>

    @if ($posts->isEmpty())
        <p class="text-center text-gray-500 text-sm py-8">
            @if(request('q'))
                Tidak ada berita yang cocok dengan pencarian "{{ request('q') }}".
            @else
                Belum ada berita yang tersedia.
            @endif
        </p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <div class="news-card d-flex flex-column"
                     style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.1 }}s both;">

                    @if($post->thumbnail)
                        <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                            <img
                                src="{{ $imgUrl($post->thumbnail) }}"
                                class="news-thumb"
                                alt="{{ $post->title }}"
                            >
                        </a>
                    @else
                        <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                            <div class="news-thumb bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                        </a>
                    @endif

                    <div class="news-body d-flex flex-column flex-grow-1">
                        <a href="{{ route('berita.show', $post->slug) }}" class="no-underline">
                            <h3 class="news-title">
                                {{ Str::limit($post->title, 80) }}
                            </h3>
                        </a>

                        <p class="news-date">
                            {{ $post->created_at->translatedFormat('d F Y') }}
                        </p>

                        <a href="{{ route('berita.show', $post->slug) }}" class="news-link mt-auto">
                            Baca selengkapnya...
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($posts->hasPages())
            @php
                $current = $posts->currentPage();
                $last    = $posts->lastPage();
                $range   = 1;
            @endphp

            <div class="flex justify-center items-center mt-12 gap-2 flex-wrap">
                {{-- Previous Button --}}
                @if ($posts->onFirstPage())
                    <span class="pagination-btn pagination-disabled">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="pagination-btn pagination-arrow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                @endif

                @php
                    $start = max(1, $current - $range);
                    $end   = min($last, $current + $range);
                @endphp

                {{-- First Page --}}
                @if ($start > 1)
                    <a href="{{ $posts->url(1) }}" class="pagination-btn pagination-number">
                        1
                    </a>

                    @if ($start > 2)
                        @php $middlePageLeft = floor(($start + 1) / 2); @endphp
                        <a href="{{ $posts->url($middlePageLeft) }}" 
                           class="pagination-btn pagination-dots"
                           title="Halaman {{ $middlePageLeft }}">
                            ...
                        </a>
                    @endif
                @endif

                {{-- Page Numbers --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-btn pagination-active">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $posts->url($page) }}" class="pagination-btn pagination-number">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                {{-- Last Page --}}
                @if ($end < $last)
                    @if ($end < $last - 1)
                        @php $middlePageRight = ceil(($end + $last) / 2); @endphp
                        <a href="{{ $posts->url($middlePageRight) }}"
                           class="pagination-btn pagination-dots"
                           title="Halaman {{ $middlePageRight }}">
                            ...
                        </a>
                    @endif

                    <a href="{{ $posts->url($last) }}" class="pagination-btn pagination-number">
                        {{ $last }}
                    </a>
                @endif

                {{-- Next Button --}}
                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" class="pagination-btn pagination-arrow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <span class="pagination-btn pagination-disabled">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                @endif
            </div>
        @endif
    @endif

</div>

<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px) scale(0.95); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* News Card Styles */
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
        box-shadow: 0 16px 40px rgba(0,0,0,.10);
        border-color: #e5e7eb;
    }

    .news-thumb {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
        transition: transform .7s ease;
    }
    .news-card:hover .news-thumb {
        transform: scale(1.08);
    }

    .news-body {
        padding: 16px 18px;
        transition: background .25s ease;
    }
    .news-card:hover .news-body {
        background: #f9fafb;
    }

    .news-title {
        margin: 0 0 6px;
        font-size: .95rem;
        font-weight: 700;
        line-height: 1.35rem;
        color: #111827;
        transition: color .2s ease;
    }
    .news-card:hover .news-title {
        color: #f97316;
    }

    .news-date {
        margin: 0 0 10px;
        font-size: .75rem;
        color: #9ca3af;
    }

    .news-link {
        font-size: .85rem;
        font-weight: 700;
        color: #f97316;
        transition: 0.2s ease;
        display: inline-block;
    }
    .news-link:hover {
        color: #ea580c;
        transform: translateX(2px);
    }

    /* Pagination Styles */
    .pagination-btn {
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .pagination-arrow {
        color: #4b5563;
    }
    .pagination-arrow:hover {
        color: #0f766e;
        transform: scale(1.1);
    }

    .pagination-number {
        background: #fff;
        color: #374151;
        border: 1px solid #e5e7eb;
    }
    .pagination-number:hover {
        background: #f3f4f6;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .pagination-active {
        background: #0f766e;
        color: #fff;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(15,118,110,.25);
        transform: scale(1.1);
    }

    .pagination-dots {
        color: #6b7280;
    }
    .pagination-dots:hover {
        color: #0f766e;
        background: #f3f4f6;
        transform: scale(1.1);
    }

    .pagination-disabled {
        color: #d1d5db;
        cursor: not-allowed;
    }

    /* Mobile Responsive */
    @media (max-width: 640px) {
        .news-thumb {
            height: 180px;
        }
        
        .news-title {
            font-size: .9rem;
            line-height: 1.3rem;
        }
        
        .news-date {
            font-size: .7rem;
        }
        
        .news-link {
            font-size: .8rem;
        }
        
        .pagination-btn {
            width: 2.25rem;
            height: 2.25rem;
            font-size: 0.875rem;
        }
    }
</style>
@endsection