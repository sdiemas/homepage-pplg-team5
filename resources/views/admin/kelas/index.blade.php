@extends('admin.layouts.app')
@section('title','Data Kelas')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Kelas</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola list kelas untuk filter Data Pengguna</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-50 border border-green-200 text-sm text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        {{-- Search + Add Button --}}
        <div class="px-6 py-4 border-b bg-gray-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                {{-- Search --}}
                <form method="GET" action="{{ route('admin.kelas.index') }}" class="relative">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari kelas..."
                           class="border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 w-full sm:w-80">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>

                {{-- Add Button --}}
                <a href="{{ route('admin.kelas.create') }}"
                   class="px-5 py-2 bg-teal-500 hover:bg-teal-600 text-white text-sm rounded-lg transition w-full sm:w-auto text-center">
                    Tambah Kelas
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($kelas as $i => $k)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $kelas->firstItem() + $i }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $k->nama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.kelas.edit', $k->id) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST"
                                      class="inline-block" onsubmit="return confirm('Yakin hapus kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                            Belum ada data kelas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($kelas->total() > 10)
        <div class="px-6 py-4 border-t">
            <div class="flex items-center justify-center gap-2">
                @if($kelas->onFirstPage())
                    <button disabled class="px-3 py-1 bg-gray-300 text-gray-500 text-sm rounded cursor-not-allowed">&lt;</button>
                @else
                    <a href="{{ $kelas->appends(['search' => $search])->previousPageUrl() }}"
                       class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700 transition">&lt;</a>
                @endif

                @foreach(range(1, min($kelas->lastPage(), 5)) as $page)
                    @if($page == $kelas->currentPage())
                        <button class="px-3 py-1 bg-teal-600 text-white text-sm rounded">{{ $page }}</button>
                    @else
                        <a href="{{ $kelas->appends(['search' => $search])->url($page) }}"
                           class="px-3 py-1 bg-white border text-gray-700 text-sm rounded hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if($kelas->lastPage() > 5)
                    <span class="px-2 text-gray-500">...</span>
                    <a href="{{ $kelas->appends(['search' => $search])->url($kelas->lastPage()) }}"
                       class="px-3 py-1 bg-white border text-gray-700 text-sm rounded hover:bg-gray-50 transition">{{ $kelas->lastPage() }}</a>
                @endif

                @if($kelas->hasMorePages())
                    <a href="{{ $kelas->appends(['search' => $search])->nextPageUrl() }}"
                       class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700 transition">&gt;</a>
                @else
                    <button disabled class="px-3 py-1 bg-gray-300 text-gray-500 text-sm rounded cursor-not-allowed">&gt;</button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection