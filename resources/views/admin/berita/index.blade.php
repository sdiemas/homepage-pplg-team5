@extends('admin.layouts.app')

@section('title', 'Data Berita')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Data Berita</h1>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Info Featured Count --}}
    <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 rounded-lg">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-medium">Berita yang ditampilkan di halaman utama: {{ $featuredCount }}/3</span>
        </div>
    </div>

    {{-- Card Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Header Card --}}
        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-teal-700">Berita Tersedia</h2>

            <div class="flex items-center gap-4">
                {{-- Search (Enter submit, Esc reset) --}}
                <form id="beritaSearchForm" method="GET" action="{{ route('admin.berita.index') }}" class="relative">
                    <input
                        type="text"
                        id="searchInput"
                        name="search"
                        placeholder="Cari berita (Enter untuk cari, Esc untuk reset)"
                        value="{{ request('search') }}"
                        autocomplete="off"
                        class="pl-10 pr-10 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-500 w-64"
                    >

                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                    </svg>

                    {{-- Loading Indicator --}}
                    <div id="searchLoading" class="hidden absolute right-3 top-2.5">
                        <svg class="animate-spin h-5 w-5 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </form>

                {{-- Button Tambah --}}
                <a href="{{ route('admin.berita.create') }}"
                   class="px-5 py-2.5 bg-teal-500 hover:bg-teal-600 text-white text-sm font-medium rounded-lg transition-colors">
                    Tambah Data
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">No</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">Ditampilkan</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white" id="beritaTableBody">
                    @forelse($beritas as $berita)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $loop->iteration + ($beritas->currentPage() - 1) * $beritas->perPage() }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                {{ Str::limit($berita->title, 70) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $berita->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.berita.toggleFeatured', $berita->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-colors {{ $berita->featured ? 'bg-teal-100 text-teal-700 hover:bg-teal-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        @if($berita->featured)
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            Ya
                                        @else
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Tidak
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Show --}}
                                    <a href="{{ route('berita.show', $berita->slug) }}"
                                       target="_blank"
                                       class="w-9 h-9 flex items-center justify-center bg-yellow-100 hover:bg-yellow-200 rounded-lg transition-colors"
                                       title="Lihat">
                                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}"
                                       class="w-9 h-9 flex items-center justify-center bg-green-100 hover:bg-green-200 rounded-lg transition-colors"
                                       title="Edit">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.berita.destroy', $berita->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-9 h-9 flex items-center justify-center bg-red-100 hover:bg-red-200 rounded-lg transition-colors"
                                                title="Hapus">
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data berita. Klik <strong>"Tambah Data"</strong> untuk membuat berita baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div id="paginationContainer">
            @if($beritas->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                    <div class="flex items-center gap-1">
                        {{-- Previous --}}
                        @if($beritas->onFirstPage())
                            <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">‹</span>
                        @else
                            <a href="{{ $beritas->previousPageUrl() }}"
                               class="w-9 h-9 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">‹</a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach(range(1, min(5, $beritas->lastPage())) as $page)
                            @if($page == $beritas->currentPage())
                                <span class="w-9 h-9 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                            @else
                                <a href="{{ $beritas->url($page) }}"
                                   class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($beritas->lastPage() > 5)
                            <span class="px-2 text-gray-500">...</span>
                            <a href="{{ $beritas->url($beritas->lastPage()) }}"
                               class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $beritas->lastPage() }}</a>
                        @endif

                        {{-- Next --}}
                        @if($beritas->hasMorePages())
                            <a href="{{ $beritas->nextPageUrl() }}"
                               class="w-9 h-9 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">›</a>
                        @else
                            <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">›</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('beritaSearchForm');
    const searchInput = document.getElementById('searchInput');
    const searchLoading = document.getElementById('searchLoading');
    const tableBody = document.getElementById('beritaTableBody');
    const paginationContainer = document.getElementById('paginationContainer');

    if (!form || !searchInput || !tableBody || !paginationContainer) return;

    function setLoading(isLoading) {
        if (!searchLoading) return;
        if (isLoading) searchLoading.classList.remove('hidden');
        else searchLoading.classList.add('hidden');
    }

    async function fetchAndSwap(url) {
        try {
            setLoading(true);

            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) throw new Error('Network response was not ok');

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newTableBody = doc.getElementById('beritaTableBody');
            if (newTableBody) tableBody.innerHTML = newTableBody.innerHTML;

            const newPagination = doc.getElementById('paginationContainer');
            if (newPagination) paginationContainer.innerHTML = newPagination.innerHTML;

        } catch (e) {
            console.error('AJAX error:', e);
        } finally {
            setLoading(false);
        }
    }

    function buildAjaxUrl(baseHref) {
        const url = new URL(baseHref || window.location.href);
        const q = (searchInput.value || '').trim();

        if (q) url.searchParams.set('search', q);
        else url.searchParams.delete('search');

        url.searchParams.set('ajax', '1');
        return url.toString();
    }

    // Enter = search (AJAX)
    // Esc   = reset (AJAX)
    searchInput.addEventListener('keydown', async (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const ajaxUrl = buildAjaxUrl(window.location.href);

            await fetchAndSwap(ajaxUrl);

            // update address bar tanpa ajax=1
            const cleanUrl = new URL(window.location.href);
            const q = (searchInput.value || '').trim();
            if (q) cleanUrl.searchParams.set('search', q);
            else cleanUrl.searchParams.delete('search');
            window.history.pushState({}, '', cleanUrl.toString());
        }

        if (e.key === 'Escape') {
            e.preventDefault();
            searchInput.value = '';

            const ajaxUrl = buildAjaxUrl(window.location.href);
            await fetchAndSwap(ajaxUrl);

            const cleanUrl = new URL(window.location.href);
            cleanUrl.searchParams.delete('search');
            window.history.pushState({}, '', cleanUrl.toString());
        }
    });

    // Optional: kalau user klik icon search / submit form, tetap jalan
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const ajaxUrl = buildAjaxUrl(window.location.href);
        await fetchAndSwap(ajaxUrl);

        const cleanUrl = new URL(window.location.href);
        const q = (searchInput.value || '').trim();
        if (q) cleanUrl.searchParams.set('search', q);
        else cleanUrl.searchParams.delete('search');
        window.history.pushState({}, '', cleanUrl.toString());
    });

    // Pagination clicks (AJAX) — tetap bawa search
    document.addEventListener('click', async (e) => {
        const link = e.target.closest('#paginationContainer a');
        if (!link) return;

        e.preventDefault();
        const ajaxUrl = buildAjaxUrl(link.href);
        await fetchAndSwap(ajaxUrl);

        // update URL clean (tanpa ajax=1)
        const cleanUrl = new URL(link.href);
        const q = (searchInput.value || '').trim();
        if (q) cleanUrl.searchParams.set('search', q);
        else cleanUrl.searchParams.delete('search');
        window.history.pushState({}, '', cleanUrl.toString());

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>
@endpush
@endsection
