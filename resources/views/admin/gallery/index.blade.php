@extends('admin.layouts.app')

@section('title', 'Data Galeri')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Data Galeri {{ ucfirst($category) }}</h1>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">

        {{-- Top Section --}}
        <div class="px-6 py-5 flex items-center justify-between">
            {{-- Tab Kategori --}}
            <div class="flex gap-3">
                <a href="{{ route('admin.gallery.index', ['category' => 'kegiatan']) }}"
                   class="px-5 py-2.5 rounded-lg font-medium transition-colors {{ $category == 'kegiatan' ? 'bg-teal-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Kegiatan
                </a>
                <a href="{{ route('admin.gallery.index', ['category' => 'prestasi']) }}"
                   class="px-5 py-2.5 rounded-lg font-medium transition-colors {{ $category == 'prestasi' ? 'bg-teal-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Prestasi
                </a>
            </div>

            <div class="flex items-center gap-3">
                {{-- Search --}}
                <form method="GET" action="{{ route('admin.gallery.index') }}" class="relative" id="gallerySearchForm">
                    <input type="hidden" name="category" value="{{ $category }}">
                    <input type="text"
                           id="gallerySearchInput"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search"
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-500 w-64">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                    </svg>
                </form>

                {{-- Button Tambah --}}
                <a href="{{ route('admin.gallery.create') }}"
                   class="px-5 py-2.5 bg-teal-500 hover:bg-teal-600 text-white text-sm font-medium rounded-lg transition-colors">
                    Tambah Data
                </a>
            </div>
        </div>

    </div>

    {{-- Gallery Grid --}}
    @if($galleries->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="text-gray-500 text-lg">Belum ada data galeri {{ $category }}</p>
            <p class="text-gray-400 text-sm mt-1">Klik "Tambah Data" untuk menambahkan foto baru</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galleries as $gallery)
            <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow">
                {{-- Image --}}
                <div class="aspect-video relative bg-gray-100">
                    <img src="{{ Storage::url($gallery->image) }}"
                         alt="{{ $gallery->title }}"
                         class="w-full h-full object-cover">
                </div>

                {{-- Content --}}
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 text-base mb-3 line-clamp-2">
                        {{ $gallery->title }}
                    </h3>

                    {{-- Action Buttons --}}
                    <div class="flex items-center gap-2">
                        {{-- Edit Button --}}
                        <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                           class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-green-100 hover:bg-green-200 text-green-700 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>

                        {{-- Delete Button --}}
                        <form action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="flex items-center justify-center gap-2 px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination (hanya tampil jika > 12 data) --}}
        @if($galleries->hasPages())
            @php
                $current = $galleries->currentPage();
                $last    = $galleries->lastPage();
                $range   = 1;
            @endphp

            <div class="flex justify-end items-center mt-10 gap-1">

                {{-- Previous Button --}}
                @if ($galleries->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                        ‹
                    </span>
                @else
                    <a href="{{ $galleries->appends(request()->except('page'))->previousPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">
                        ‹
                    </a>
                @endif

                {{-- Page Numbers --}}
                @php
                    $start = max(1, $current - $range);
                    $end   = min($last, $current + $range);
                @endphp

                {{-- First Page --}}
                @if ($start > 1)
                    <a href="{{ $galleries->appends(request()->except('page'))->url(1) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">
                        1
                    </a>

                    @if ($start > 2)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif
                @endif

                {{-- Middle Range --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="w-10 h-10 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $galleries->appends(request()->except('page'))->url($page) }}"
                           class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                {{-- Last Page --}}
                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif

                    <a href="{{ $galleries->appends(request()->except('page'))->url($last) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">
                        {{ $last }}
                    </a>
                @endif

                {{-- Next Button --}}
                @if ($galleries->hasMorePages())
                    <a href="{{ $galleries->appends(request()->except('page'))->nextPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">
                        ›
                    </a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                        ›
                    </span>
                @endif

            </div>
        @endif
    @endif

</div>

{{-- ✅ Enter untuk cari, ESC untuk reset (category tetap) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('gallerySearchInput');
    const form  = document.getElementById('gallerySearchForm');

    if (!input || !form) return;

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            form.submit();
        }

        if (e.key === 'Escape') {
            e.preventDefault();
            input.value = '';

            const url = new URL(form.action, window.location.origin);
            const category = form.querySelector('input[name="category"]')?.value;
            if (category) url.searchParams.set('category', category);

            window.location.href = url.toString();
        }
    });
});
</script>
@endsection
