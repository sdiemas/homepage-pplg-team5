@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Galeri - Jurusan PPLG')

@section('content')
<div class="min-h-screen">

    {{-- Header Section --}}
    <div class="max-w-7xl mx-auto px-6 py-2">
        <h1 class="text-4xl font-bold text-gray-900 mb-3" style="animation: slideUp 0.6s ease-out;">Galeri Jurusan PPLG</h1>
        <p class="text-gray-600 text-lg mb-8" style="animation: slideUp 0.6s ease-out 0.1s both;">
            Jelajahi galeri Jurusan PPLG untuk melihat momen dan kegiatan siswa.
        </p>

        {{-- Tab Kategori --}}
        <div class="flex gap-3 mb-10" style="animation: slideUp 0.6s ease-out 0.2s both;">
            <a href="{{ route('gallery', ['category' => 'kegiatan']) }}"
               class="px-6 py-2.5 rounded-lg font-medium transition-all duration-300 hover:scale-105 hover:shadow-lg {{ $category == 'kegiatan' ? 'bg-teal-700 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                Kegiatan
            </a>
            <a href="{{ route('gallery', ['category' => 'prestasi']) }}"
               class="px-6 py-2.5 rounded-lg font-medium transition-all duration-300 hover:scale-105 hover:shadow-lg {{ $category == 'prestasi' ? 'bg-teal-700 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                Prestasi
            </a>
        </div>

        {{-- Gallery Grid --}}
        @if($galleries->isEmpty())
            <div class="text-center py-16">
                <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 text-lg">Belum ada foto di kategori {{ ucfirst($category) }}</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($galleries as $item)
                    @php
                        $imgUrl = Str::startsWith($item->image, ['http://', 'https://'])
                            ? $item->image
                            : Storage::url($item->image);
                    @endphp

                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-md hover:shadow-2xl transition-all duration-500 cursor-pointer hover:-translate-y-2 hover:scale-105"
                         onclick="openLightbox({{ $item->id }})"
                         style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.1 }}s both;">
                        <div class="aspect-video relative overflow-hidden">
                            <img src="{{ $imgUrl }}"
                                 alt="{{ $item->title }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                            {{-- Overlay on hover --}}
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-300 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 transition-all duration-300 group-hover:from-black/90">
                            <p class="text-white text-sm font-medium transition-transform duration-300 group-hover:translate-x-1">{{ $item->title }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($galleries->hasPages())
                @php
                    $current = $galleries->currentPage();
                    $last    = $galleries->lastPage();
                    $range   = 1;
                @endphp

                <div class="flex justify-center items-center mt-12 gap-2">

                    {{-- Previous Button --}}
                    @if ($galleries->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400 cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $galleries->previousPageUrl() }}"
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
                        <a href="{{ $galleries->url(1) }}"
                           class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                            1
                        </a>

                        @if ($start > 2)
                            @php $middlePageLeft = floor(($start + 1) / 2); @endphp
                            <a href="{{ $galleries->url($middlePageLeft) }}"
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
                            <a href="{{ $galleries->url($page) }}"
                               class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    {{-- Halaman terakhir --}}
                    @if ($end < $last)
                        @if ($end < $last - 1)
                            @php $middlePageRight = ceil(($end + $last) / 2); @endphp
                            <a href="{{ $galleries->url($middlePageRight) }}"
                               class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-teal-700 hover:bg-gray-50 rounded-lg transition-all duration-300 hover:scale-110"
                               title="Halaman {{ $middlePageRight }}">
                                ...
                            </a>
                        @endif

                        <a href="{{ $galleries->url($last) }}"
                           class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-all duration-300 border border-gray-200 hover:scale-110 hover:shadow-md">
                            {{ $last }}
                        </a>
                    @endif

                    {{-- Next Button --}}
                    @if ($galleries->hasMorePages())
                        <a href="{{ $galleries->nextPageUrl() }}"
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
        @endif

    </div>

</div>

{{-- Lightbox Modal (Popup) --}}
<div id="lightbox"
     class="fixed inset-0 z-50 flex items-center justify-center p-4
            bg-black/40 backdrop-blur-sm
            opacity-0 pointer-events-none
            transition-opacity duration-300">

    {{-- Close Button --}}
    <button onclick="closeLightbox()"
            class="absolute top-4 right-4 text-white hover:text-gray-200 transition-all duration-300 z-10 w-10 h-10 flex items-center justify-center bg-black/50 rounded-full hover:bg-black/70 hover:scale-110 hover:rotate-90">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    {{-- Main Content --}}
    <div id="lightbox-panel"
         class="max-w-lg md:max-w-3xl w-full relative
                bg-white rounded-2xl overflow-hidden shadow-2xl border border-gray-200
                transform scale-90 opacity-0
                transition-all duration-300">
        <div id="lightbox-content">
            {{-- content diisi via JS --}}
        </div>
    </div>
</div>

<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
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

{{-- JavaScript --}}
<script>
    const galleries = @json($galleries->items());

    function openLightbox(id) {
        const item = galleries.find(g => g.id === id);
        if (!item) return;

        const overlay = document.getElementById('lightbox');
        const panel   = document.getElementById('lightbox-panel');
        const content = document.getElementById('lightbox-content');

        const categoryBadge = item.category === 'kegiatan'
            ? '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-700">Kegiatan</span>'
            : '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Prestasi</span>';

        const createdAt = item.created_at
            ? new Date(item.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })
            : '';

        const imgSrc = (item.image && (item.image.startsWith('http://') || item.image.startsWith('https://')))
            ? item.image
            : `{{ asset('storage') }}/${item.image}`;

        content.innerHTML = `
            <div class="relative">
                <img src="${imgSrc}"
                     class="w-full max-h-[60vh] object-contain bg-gray-100"
                     alt="${item.title}">
            </div>
            <div class="p-6">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-3">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 flex-1">${item.title}</h3>
                    ${categoryBadge}
                </div>
                <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                    ${item.description || 'Tidak ada deskripsi'}
                </p>
                ${createdAt ? `
                <p class="text-xs md:text-sm text-gray-400 mt-4">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    ${createdAt}
                </p>` : ''}
            </div>
        `;

        overlay.classList.remove('pointer-events-none', 'opacity-0');
        overlay.classList.add('opacity-100');

        requestAnimationFrame(() => {
            panel.classList.remove('scale-90', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        });

        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const overlay = document.getElementById('lightbox');
        const panel   = document.getElementById('lightbox-panel');

        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-90', 'opacity-0');

        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');

        setTimeout(() => {
            overlay.classList.add('pointer-events-none');
        }, 300);

        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });

    document.getElementById('lightbox').addEventListener('click', function(e) {
        const panel = document.getElementById('lightbox-panel');
        if (!panel.contains(e.target)) closeLightbox();
    });
</script>
@endsection
