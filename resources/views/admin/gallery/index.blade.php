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
        <div class="px-6 py-5 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-xl font-semibold text-teal-700">Galeri Tersedia</h2>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full md:w-auto">

                {{-- Tabs Kategori --}}
                <div class="flex gap-2 w-full sm:w-auto">
                    <a href="{{ route('admin.gallery.index', ['category' => 'kegiatan', 'search' => request('search')]) }}"
                       class="px-5 py-2.5 rounded-lg text-sm font-medium transition-colors text-center w-full sm:w-auto
                              {{ $category == 'kegiatan' ? 'bg-teal-600 hover:bg-teal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                        Kegiatan
                    </a>

                    <a href="{{ route('admin.gallery.index', ['category' => 'prestasi', 'search' => request('search')]) }}"
                       class="px-5 py-2.5 rounded-lg text-sm font-medium transition-colors text-center w-full sm:w-auto
                              {{ $category == 'prestasi' ? 'bg-teal-600 hover:bg-teal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                        Prestasi
                    </a>
                </div>

                {{-- Search + Tambah --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto">
                    <form method="GET" action="{{ route('admin.gallery.index') }}"
                          class="relative w-full sm:w-80" id="gallerySearchForm">
                        <input type="hidden" name="category" value="{{ $category }}">

                        <input
                            type="text"
                            id="gallerySearchInput"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari Kegiatan..."
                            autocomplete="off"
                            class="pl-10 pr-10 py-2 border border-gray-300 rounded-lg text-sm
                                   focus:ring-2 focus:ring-teal-200 focus:border-teal-500 w-full"
                        >

                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                        </svg>

                        {{-- Clear (X) --}}
                        <button type="button" id="galleryClearBtn"
                                class="hidden absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 transition"
                                aria-label="Clear search">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>

                    <a href="{{ route('admin.gallery.create') }}"
                       class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                        Tambah Data
                    </a>
                </div>

            </div>
        </div>

        {{-- Info bar kecil kalau lagi search --}}
        @if(request('search'))
            <div class="px-6 py-3 bg-teal-50 border-b border-teal-100">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-teal-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                        </svg>
                        <span class="text-sm font-medium">
                            Hasil pencarian: <span class="font-semibold">"{{ request('search') }}"</span>
                        </span>
                    </div>

                    <a href="{{ route('admin.gallery.index', ['category' => $category]) }}"
                       class="text-sm font-medium text-teal-700 hover:text-teal-900 transition">
                        Reset
                    </a>
                </div>
            </div>
        @endif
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
                @php
                    $imgValue = $gallery->image ?? null;
                    $img = null;

                    if (!empty($imgValue)) {
                        $img = \Illuminate\Support\Str::startsWith($imgValue, ['http://', 'https://'])
                            ? $imgValue
                            : \Illuminate\Support\Facades\Storage::url($imgValue);
                    }

                    $hasImg = !empty($img);
                    $fallbackText = mb_substr((string) ($gallery->title ?? 'G'), 0, 1);
                @endphp

                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="aspect-video relative bg-gray-100 overflow-hidden">
                        @if($hasImg)
                            <img src="{{ $img }}"
                                 alt="{{ $gallery->title }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.closest('.aspect-video').innerHTML=
                                   `<div class='w-full h-full flex items-center justify-center bg-teal-700 text-white'>
                                        <span class='text-5xl font-bold'>{{ $fallbackText }}</span>
                                    </div>`;">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-teal-700 text-white">
                                <span class="text-5xl font-bold">{{ $fallbackText }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 text-base mb-3 line-clamp-2">
                            {{ $gallery->title }}
                        </h3>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                               class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-green-100 hover:bg-green-200 text-green-700 rounded-lg transition-colors"
                               title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>

                            {{-- ✅ DELETE (open modal) --}}
                            <button type="button"
                                    class="flex items-center justify-center gap-2 px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors btn-open-delete-gallery-modal"
                                    title="Hapus"
                                    data-action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                                    data-title="{{ $gallery->title }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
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
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="flex justify-end items-center mt-10 gap-1">

                @if ($galleries->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $galleries->appends(request()->except('page'))->previousPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">‹</a>
                @endif

                @if ($start > 1)
                    <a href="{{ $galleries->appends(request()->except('page'))->url(1) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">1</a>
                    @if ($start > 2)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="w-10 h-10 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $galleries->appends(request()->except('page'))->url($page) }}"
                           class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $page }}</a>
                    @endif
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif
                    <a href="{{ $galleries->appends(request()->except('page'))->url($last) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $last }}</a>
                @endif

                @if ($galleries->hasMorePages())
                    <a href="{{ $galleries->appends(request()->except('page'))->nextPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">›</a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">›</span>
                @endif

            </div>
        @endif
    @endif

</div>

{{-- =========================
     ✅ Modal Delete Galeri (UI sama persis)
========================= --}}
<div id="deleteGalleryModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-delete-gallery-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-900">Konfirmasi Hapus</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition"
                    aria-label="Close"
                    data-close-delete-gallery-modal>
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19H18.93c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Kamu yakin mau hapus galeri:
                        <span class="font-semibold text-gray-900" id="deleteGalleryTitle">-</span>?
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        Aksi ini <span class="font-semibold">tidak bisa dibatalkan</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-100 hover:bg-gray-200 text-gray-800 transition-colors"
                    data-close-delete-gallery-modal>
                Batal
            </button>

            <form id="deleteGalleryForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-red-600 hover:bg-red-700 text-white transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ✅ Search UX: Enter submit, Esc reset, tombol X clear --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('gallerySearchInput');
    const form  = document.getElementById('gallerySearchForm');
    const clear = document.getElementById('galleryClearBtn');

    if (!input || !form) return;

    const toggleClear = () => {
        if (!clear) return;
        clear.classList.toggle('hidden', !(input.value || '').trim());
    };

    toggleClear();
    input.addEventListener('input', toggleClear);

    clear?.addEventListener('click', () => {
        input.value = '';
        toggleClear();

        const url = new URL(form.action, window.location.origin);
        const category = form.querySelector('input[name="category"]')?.value;
        if (category) url.searchParams.set('category', category);

        window.location.href = url.toString();
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            form.submit();
        }

        if (e.key === 'Escape') {
            e.preventDefault();
            input.value = '';
            toggleClear();

            const url = new URL(form.action, window.location.origin);
            const category = form.querySelector('input[name="category"]')?.value;
            if (category) url.searchParams.set('category', category);

            window.location.href = url.toString();
        }
    });
});

/**
 * ✅ Modal Delete Galeri (UI sama)
 * - tombol X fix (closest)
 */
(() => {
  const modal = document.getElementById('deleteGalleryModal');
  const form = document.getElementById('deleteGalleryForm');
  const titleEl = document.getElementById('deleteGalleryTitle');

  if (!modal || !form || !titleEl) return;

  const openModal = ({ action, title }) => {
    form.setAttribute('action', action || '#');
    titleEl.textContent = title || '-';

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.style.overflow = 'hidden';
  };

  const closeModal = () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    form.setAttribute('action', '#');
    titleEl.textContent = '-';

    document.body.style.overflow = '';
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-open-delete-gallery-modal');
    if (!btn) return;

    openModal({
      action: btn.getAttribute('data-action'),
      title: btn.getAttribute('data-title'),
    });
  });

  // ✅ FIX utama
  modal.addEventListener('click', (e) => {
    if (e.target.closest('[data-close-delete-gallery-modal]')) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
      e.preventDefault();
      closeModal();
    }
  });
})();
</script>
@endsection
