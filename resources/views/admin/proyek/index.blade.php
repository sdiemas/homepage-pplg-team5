@extends('admin.layouts.app')

@section('title', 'Data Proyek')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data proyek aplikasi dan website siswa PPLG.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.proyek.pengaturan.edit') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Pengaturan Hero Proyek</span>
            </a>

            <a href="{{ route('admin.proyek.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Proyek</span>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Header Card --}}
        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-teal-700">Proyek Siswa</h2>

            <form method="GET" action="{{ route('admin.proyek.index') }}" class="relative" id="proyekSearchForm">
                {{-- ✅ jaga query lain tetap kebawa (misal status kalau nanti kamu pakai) --}}
                @if(request()->filled('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <input type="text"
                       id="proyekSearchInput"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search"
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-500 w-64">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                </svg>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">No</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Kelas</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">NIS</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($proyeks as $index => $proyek)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $proyeks->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                {{ $proyek->nama_siswa }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $proyek->kelas ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $proyek->nis ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($proyek->is_published)
                                    <div class="w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg mx-auto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-700 rounded-lg mx-auto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- View --}}
                                    <a href="{{ route('proyek.show', $proyek) }}"
                                       target="_blank"
                                       class="w-10 h-10 flex items-center justify-center bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-lg transition-colors"
                                       title="Lihat">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.proyek.edit', $proyek->id) }}"
                                       class="w-10 h-10 flex items-center justify-center bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition-colors"
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.proyek.destroy', $proyek->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-10 h-10 flex items-center justify-center bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors"
                                                title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data proyek. Klik <strong>"Tambah Proyek"</strong> untuk menambahkan proyek baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination custom (punyamu tadi) --}}
        @if($proyeks instanceof \Illuminate\Pagination\LengthAwarePaginator && $proyeks->hasPages())
            @php
                $current = $proyeks->currentPage();
                $last    = $proyeks->lastPage();
                $range   = 1;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end items-center gap-1">
                {{-- Prev --}}
                @if ($proyeks->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $proyeks->appends(request()->except('page'))->previousPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">‹</a>
                @endif

                {{-- First --}}
                @if ($start > 1)
                    <a href="{{ $proyeks->appends(request()->except('page'))->url(1) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">1</a>
                    @if ($start > 2)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif
                @endif

                {{-- Pages --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="w-10 h-10 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $proyeks->appends(request()->except('page'))->url($page) }}"
                           class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $page }}</a>
                    @endif
                @endfor

                {{-- Last --}}
                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
                    @endif
                    <a href="{{ $proyeks->appends(request()->except('page'))->url($last) }}"
                       class="w-10 h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $last }}</a>
                @endif

                {{-- Next --}}
                @if ($proyeks->hasMorePages())
                    <a href="{{ $proyeks->appends(request()->except('page'))->nextPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">›</a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">›</span>
                @endif
            </div>
        @endif

    </div>
</div>

{{-- ✅ Enter untuk cari, Esc untuk reset --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('proyekSearchInput');
    const form  = document.getElementById('proyekSearchForm');

    if (!input || !form) return;

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            form.submit();
        }

        if (e.key === 'Escape') {
            e.preventDefault();
            input.value = '';
            window.location.href = form.action;
        }
    });
});
</script>
@endsection
