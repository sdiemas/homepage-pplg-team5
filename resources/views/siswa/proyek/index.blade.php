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

        <form class="flex gap-2" method="GET" action="{{ route('siswa.proyek.index') }}">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Cari nama / kelas / NIS / judul">
            <button type="submit"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-medium transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">NIS</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-center py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($proyeks as $proyek)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-gray-800 font-medium">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyek->judul }}</td>

                        {{-- ✅ STATUS FIX: enum DB pending|diterima|ditolak --}}
                        <td class="py-4 px-4">
                            @php
                                $status = $proyek->status ?? 'pending';

                                $statusConfig = [
                                    'diterima' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'label' => 'Diterima'],
                                    'ditolak'  => ['bg' => 'bg-rose-50',    'text' => 'text-rose-700',    'label' => 'Ditolak'],
                                    'pending'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'label' => 'Pending'],
                                ];

                                $config = $statusConfig[$status] ?? $statusConfig['pending'];
                            @endphp

                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['bg'] }} {{ $config['text'] }}">
                                {{ $config['label'] }}
                            </span>
                        </td>

                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">

                                {{-- ✅ LIHAT: hanya boleh kalau sudah diterima & publish --}}
                                @if(($proyek->status ?? 'pending') === 'diterima' && (bool) $proyek->is_published)
                                    <a href="{{ route('proyek.show', $proyek->slug) }}"
                                       class="w-9 h-9 flex items-center justify-center bg-amber-400 hover:bg-amber-500 rounded-lg transition-all duration-200 hover:scale-105"
                                       title="Lihat di Halaman Publik" target="_blank">
                                        <i class="bi bi-eye text-white text-base"></i>
                                    </a>
                                @else
                                    <button type="button"
                                            class="w-9 h-9 flex items-center justify-center bg-gray-200 rounded-lg cursor-not-allowed"
                                            title="Belum dipublikasikan (menunggu/ditolak)">
                                        <i class="bi bi-eye-slash text-gray-500 text-base"></i>
                                    </button>
                                @endif

                                {{-- Edit --}}
                                <a href="{{ route('siswa.proyek.edit', $proyek->slug ?? $proyek->id) }}"
                                   class="w-9 h-9 flex items-center justify-center bg-emerald-500 hover:bg-emerald-600 rounded-lg transition-all duration-200 hover:scale-105"
                                   title="Edit">
                                    <i class="bi bi-pencil text-white text-base"></i>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('siswa.proyek.destroy', $proyek->slug ?? $proyek->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-9 h-9 flex items-center justify-center bg-rose-500 hover:bg-rose-600 rounded-lg transition-all duration-200 hover:scale-105"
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
        {{-- Previous Button --}}
        @if ($proyeks->onFirstPage())
            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed">
                &lt;
            </span>
        @else
            <a href="{{ $proyeks->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#295A60] text-white text-sm font-medium hover:bg-[#1e4442] transition-colors">
                &lt;
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($proyeks->links()->elements as $element)
            @if (is_string($element))
                <span class="text-gray-500 text-sm">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $proyeks->currentPage())
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#295A60] text-white text-sm font-medium">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Button --}}
        @if ($proyeks->hasMorePages())
            <a href="{{ $proyeks->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#295A60] text-white text-sm font-medium hover:bg-[#1e4442] transition-colors">
                &gt;
            </a>
        @else
            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed">
                &gt;
            </span>
        @endif
    </div>
    @endif
</div>
@endsection
