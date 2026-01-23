@extends('layouts.siswa')

@section('title', 'Data Proyek Saya')

@section('content')
{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Data Postingan</h1>
        <p class="text-sm text-gray-500">Daftar proyek yang kamu kirim ke jurusan PPLG.</p>
    </div>

    <a href="{{ route('siswa.proyek.create') }}"
       class="inline-flex items-center gap-2 bg-[#48c9b0] hover:bg-[#3db89f] text-white font-medium px-5 py-2.5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path>
        </svg>
        <span>Tambah Data</span>
    </a>
</div>

{{-- FLASH --}}
@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
        {{ session('error') }}
    </div>
@endif

{{-- CARD TABEL --}}
<div class="bg-white rounded-2xl shadow-sm p-6">

    {{-- Info & Search --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="text-sm text-gray-500">
            @if($proyeks->total())
                Menampilkan
                <span class="font-semibold text-gray-700">{{ $proyeks->firstItem() }}–{{ $proyeks->lastItem() }}</span>
                dari
                <span class="font-semibold text-gray-700">{{ $proyeks->total() }}</span>
                data.
            @else
                Tidak ada data.
            @endif
        </div>

        {{-- penting: data-no-drag biar klik input & tombol cari aman --}}
        <form class="flex gap-2" method="GET" action="{{ route('siswa.proyek.index') }}" data-no-drag>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Cari nama / kelas / NIS / judul">
            <button type="submit"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-medium transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- Mobile hint --}}
    <div class="mb-3 px-4 py-2 bg-teal-50 border border-teal-100 rounded-xl sm:hidden">
        <div class="flex items-center gap-2 text-teal-700">
            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
            </svg>
            <span class="text-xs font-medium">Geser tabel ke samping untuk melihat semua kolom</span>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto" id="proyekTableWrapper" style="-webkit-overflow-scrolling: touch;">
        <table class="w-full" id="proyekTable">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Nama</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Kelas</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">NIS</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Judul</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="text-center py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($proyeks as $proyek)
                    @php
                        $status = $proyek->status ?? 'pending';

                        $statusConfig = [
                            'diterima' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'label' => 'Diterima'],
                            'ditolak'  => ['bg' => 'bg-rose-50',    'text' => 'text-rose-700',    'label' => 'Ditolak'],
                            'pending'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'label' => 'Pending'],
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];

                        // route siswa pakai {idOrSlug}
                        $key = $proyek->slug ?: $proyek->id;

                        // tombol mata: public slug
                        $canViewPublic = ($status === 'diterima') && (bool)($proyek->is_published ?? false) && !empty($proyek->slug);

                        $editWarn = ($status === 'diterima')
                            ? 'Jika kamu edit, proyek akan kembali PENDING dan perlu verifikasi ulang admin. Lanjut edit?'
                            : 'Lanjut edit proyek ini?';

                        $deleteWarn = 'Yakin ingin menghapus proyek ini? Data akan hilang permanen.';
                    @endphp

                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-gray-800 font-medium whitespace-nowrap">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->judul }}</td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['bg'] }} {{ $config['text'] }}">
                                {{ $config['label'] }}
                            </span>
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            {{-- penting: data-no-drag biar klik tombol aksi aman --}}
                            <div class="flex items-center justify-center gap-2" data-no-drag>

                                {{-- 👁 LIHAT PUBLIK --}}
                                @if($canViewPublic)
                                    <a href="{{ route('proyek.show', $proyek->slug) }}"
                                       class="w-10 h-10 flex items-center justify-center bg-amber-400 hover:bg-amber-500 rounded-xl transition-all duration-200 hover:scale-105"
                                       title="Lihat di Halaman Publik"
                                       target="_blank" rel="noopener">
                                        <i class="bi bi-eye text-white text-base"></i>
                                    </a>
                                @else
                                    <button type="button"
                                            class="w-10 h-10 flex items-center justify-center bg-gray-200 rounded-xl cursor-not-allowed"
                                            title="Belum dipublikasikan / belum diterima admin">
                                        <i class="bi bi-eye-slash text-gray-500 text-base"></i>
                                    </button>
                                @endif

                                {{-- ✏️ EDIT --}}
                                <a href="{{ route('siswa.proyek.edit', $key) }}"
                                   onclick="return confirm(@js($editWarn))"
                                   class="w-10 h-10 flex items-center justify-center bg-emerald-500 hover:bg-emerald-600 rounded-xl transition-all duration-200 hover:scale-105"
                                   title="Edit">
                                    <i class="bi bi-pencil text-white text-base"></i>
                                </a>

                                {{-- 🗑 HAPUS --}}
                                <form action="{{ route('siswa.proyek.destroy', $key) }}"
                                      method="POST"
                                      onsubmit="return confirm(@js($deleteWarn))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-10 h-10 flex items-center justify-center bg-rose-500 hover:bg-rose-600 rounded-xl transition-all duration-200 hover:scale-105"
                                            title="Hapus">
                                        <i class="bi bi-trash text-white text-base"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400">
                            Belum ada proyek yang kamu kirim.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($proyeks->hasPages())
        <div class="flex justify-end items-center gap-2 mt-6">
            {{ $proyeks->links() }}
        </div>
    @endif
</div>

<style>
    @media (max-width: 768px){
        #proyekTable{ min-width: 980px !important; }
    }

    #proyekTableWrapper{
        overflow-x: auto !important;
        overflow-y: hidden !important;
        max-width: 100%;
        width: 100%;
        display: block;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-y;
        overscroll-behavior-x: contain;
        cursor: grab;
    }
    #proyekTableWrapper:active{ cursor: grabbing; }

    #proyekTableWrapper::-webkit-scrollbar { height: 6px; }
    #proyekTableWrapper::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    #proyekTableWrapper::-webkit-scrollbar-thumb { background: #295A60; border-radius: 10px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrap = document.getElementById('proyekTableWrapper');
    if (!wrap) return;

    let isDown = false;
    let startX = 0, startY = 0;
    let startScrollLeft = 0;
    let locked = null;
    let pointerId = null;

    const isInteractiveTarget = (el) => {
        if (!el) return false;
        return !!el.closest(
            '[data-no-drag], a, button, input, textarea, select, option, label, form'
        );
    };

    wrap.addEventListener('pointerdown', (e) => {
        // kalau klik elemen interaktif, JANGAN mulai drag
        if (isInteractiveTarget(e.target)) return;

        if (e.isPrimary === false) return;
        isDown = true;
        locked = null;
        pointerId = e.pointerId;
        startX = e.clientX;
        startY = e.clientY;
        startScrollLeft = wrap.scrollLeft;

        try { wrap.setPointerCapture(pointerId); } catch (err) {}
    });

    wrap.addEventListener('pointermove', (e) => {
        if (!isDown) return;

        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        if (!locked) {
            // threshold biar klik biasa tidak dianggap drag
            if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
            locked = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
        }

        if (locked === 'x') {
            e.preventDefault();
            wrap.scrollLeft = startScrollLeft - dx;
        }
    }, { passive: false });

    const end = () => {
        if (!isDown) return;
        isDown = false;
        locked = null;
        try {
            if (pointerId !== null) wrap.releasePointerCapture(pointerId);
        } catch (err) {}
        pointerId = null;
    };

    wrap.addEventListener('pointerup', end);
    wrap.addEventListener('pointercancel', end);
    wrap.addEventListener('pointerleave', end);
});
</script>
@endsection
