@extends('admin.layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">


    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Data Pengguna</h1>
        <p class="text-sm text-gray-500 mt-1">
            Kelola akun Siswa & Admin
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('import_errors'))
        <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
            <div class="font-semibold mb-2">Beberapa data tidak diimport (diskip):</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach(session('import_errors') as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $activeRole   = request('role', 'siswa');
        $activeKelas  = request('kelas', '');
        $activeSearch = request('search', '');
        $colspan = $activeRole === 'siswa' ? 6 : 5;
    @endphp

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-teal-700">Pengguna Tersedia</h2>

            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                {{-- Tabs --}}
                <div class="flex gap-2 w-full md:w-auto">
                    <a href="{{ route('admin.users.index', ['role' => 'siswa', 'kelas' => $activeKelas, 'search' => $activeSearch]) }}"
                       class="px-5 py-2.5 rounded-lg text-sm font-medium transition-colors text-center
                              {{ $activeRole == 'siswa' ? 'bg-teal-600 hover:bg-teal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                        Siswa
                    </a>

                    <a href="{{ route('admin.users.index', ['role' => 'admin', 'kelas' => $activeKelas, 'search' => $activeSearch]) }}"
                       class="px-5 py-2.5 rounded-lg text-sm font-medium transition-colors text-center
                              {{ $activeRole == 'admin' ? 'bg-teal-600 hover:bg-teal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                        Admin
                    </a>
                </div>

                {{-- Excel buttons --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full md:w-auto md:justify-end">
                    <a href="{{ route('admin.users.export', ['role' => $activeRole, 'kelas' => $activeKelas, 'search' => $activeSearch]) }}"
                       class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                        Export Excel
                    </a>

                    <form id="importForm" action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="w-full sm:w-auto">
                        @csrf
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="kelas" value="{{ $activeKelas }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">
                        <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv" class="hidden">

                        <button type="button"
                                onclick="document.getElementById('fileInput').click()"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                            Import Excel
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- FILTER ROW --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 items-start">

                {{-- SEARCH --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="relative col-span-1">
                    <input type="hidden" name="role" value="{{ $activeRole }}">
                    <input type="hidden" name="kelas" value="{{ $activeKelas }}">

                    <input
                        type="text"
                        name="search"
                        value="{{ $activeSearch }}"
                        placeholder="Cari nama / username / kelas"
                        autocomplete="off"
                        class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-500"
                    >

                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                    </svg>
                </form>

                {{-- FILTER KELAS --}}
                @if($activeRole === 'siswa')
                <form method="GET" action="{{ route('admin.users.index') }}" id="kelasFilterForm" class="col-span-1">
                    <input type="hidden" name="role" value="{{ $activeRole }}">
                    <input type="hidden" name="search" value="{{ $activeSearch }}">

                    <select name="kelas" id="kelasSelect" class="hidden">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->nama }}" {{ $activeKelas == $kelas->nama ? 'selected' : '' }}>
                                {{ $kelas->nama }}
                            </option>
                        @endforeach
                    </select>

                    <div class="relative" id="kelasDropdown">
                        <button type="button"
                                id="kelasBtn"
                                class="w-full bg-white border border-gray-300 rounded-lg pl-4 pr-10 py-2 text-sm leading-5 text-left transition-all duration-200
                                       focus:outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-500 hover:border-gray-400">
                            <span id="kelasBtnText" class="block truncate text-gray-700">
                                {{ $activeKelas !== '' ? $activeKelas : 'Semua Kelas' }}
                            </span>
                        </button>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg id="kelasChevron" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>

                        <div id="kelasMenu" class="absolute z-30 mt-2 w-full bg-white border border-gray-200 rounded-lg shadow-lg hidden overflow-hidden">
                            <div class="p-3 border-b border-gray-100 bg-gray-50">
                                <div class="relative">
                                    <input type="text"
                                           id="kelasSearch"
                                           placeholder="Cari kelas..."
                                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-500 transition-colors">
                                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400 pointer-events-none"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="relative">
                                <button type="button" id="scrollUpBtn"
                                    class="absolute top-0 left-0 right-0 z-10 h-8 bg-gradient-to-b from-white to-transparent flex items-center justify-center text-gray-400 hover:text-teal-600 transition-all opacity-0 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                </button>

                                <div id="kelasList" class="max-h-72 overflow-y-auto py-1 scroll-smooth">
                                    <button type="button"
                                            class="kelas-item w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition-colors duration-150 focus:outline-none focus:bg-teal-50 focus:text-teal-700"
                                            data-value=""
                                            data-label="semua kelas">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                            </svg>
                                            <span class="truncate">Semua Kelas</span>
                                        </span>
                                    </button>

                                    @foreach($kelasList as $kelas)
                                        <button type="button"
                                                class="kelas-item w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition-colors duration-150 focus:outline-none focus:bg-teal-50 focus:text-teal-700 {{ $activeKelas == $kelas->nama ? 'bg-teal-50 text-teal-700 font-medium' : '' }}"
                                                data-value="{{ $kelas->nama }}"
                                                data-label="{{ strtolower($kelas->nama) }}">
                                            <span class="flex items-center gap-2">
                                                @if($activeKelas == $kelas->nama)
                                                    <svg class="w-4 h-4 text-teal-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                    </svg>
                                                @endif
                                                <span class="truncate">{{ $kelas->nama }}</span>
                                            </span>
                                        </button>
                                    @endforeach
                                </div>

                                <button type="button" id="scrollDownBtn"
                                    class="absolute bottom-0 left-0 right-0 z-10 h-8 bg-gradient-to-t from-white to-transparent flex items-center justify-center text-gray-400 hover:text-teal-600 transition-all opacity-0 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </div>

                            <div id="kelasEmpty" class="px-4 py-6 text-sm text-center text-gray-500 hidden">
                                <svg class="mx-auto w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p>Kelas tidak ditemukan</p>
                            </div>
                        </div>
                    </div>
                </form>
                @else
                    <div class="hidden lg:block"></div>
                @endif

                {{-- Tombol kanan sejajar search --}}
                <div class="flex flex-col sm:flex-row gap-3 lg:justify-end col-span-1">
                    <a href="{{ route('admin.kelas.index') }}"
                       class="px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                        Kelola Kelas
                    </a>

                    <a href="{{ route('admin.users.create') }}?role={{ $activeRole }}"
                       class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>

        {{-- Mobile hint --}}
        <div class="px-6 py-3 bg-teal-50 border-b border-teal-100 sm:hidden">
            <div class="flex items-center gap-2 text-teal-700">
                <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                </svg>
                <span class="text-xs font-medium">Geser tabel ke samping untuk melihat semua kolom</span>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto" id="usersTableWrapper" style="-webkit-overflow-scrolling: touch;">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">No</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama</th>
                        @if($activeRole === 'siswa')
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Kelas</th>
                        @endif
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Username</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Password</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">
                    @php $no = ($users->currentPage() - 1) * $users->perPage() + 1; @endphp

                    @forelse($users as $user)
                        @if($user->role !== $activeRole)
                            @continue
                        @endif

                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $no++ }}</td>

                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                {{ $user->nama }}
                            </td>

                            @if($activeRole === 'siswa')
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->kelas ?? '-' }}</td>
                            @endif

                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->username }}</td>

                            <td class="px-6 py-4 text-sm text-gray-400 tracking-widest">••••••••</td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="w-9 h-9 flex items-center justify-center bg-green-100 hover:bg-green-200 rounded-lg transition-colors"
                                       title="Edit">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- ✅ DELETE (open modal) --}}
                                    <button type="button"
                                            class="w-9 h-9 flex items-center justify-center bg-red-100 hover:bg-red-200 rounded-lg transition-colors btn-open-delete-modal"
                                            title="Hapus"
                                            data-action="{{ route('admin.users.destroy', $user) }}"
                                            data-name="{{ $user->nama }}">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colspan }}" class="px-6 py-10 text-center text-gray-500">
                                Tidak ada data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            @php
                $qs = request()->except('page');

                $current = $users->currentPage();
                $last    = $users->lastPage();
                $range   = 2;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <div class="flex items-center gap-1">

                    {{-- Prev --}}
                    @if($users->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">‹</span>
                    @else
                        <a href="{{ $users->appends($qs)->previousPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">‹</a>
                    @endif

                    {{-- First --}}
                    @if($start > 1)
                        <a href="{{ $users->appends($qs)->url(1) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">1</a>
                        @if($start > 2)
                            <span class="px-2 text-gray-500">...</span>
                        @endif
                    @endif

                    {{-- Range --}}
                    @for($page = $start; $page <= $end; $page++)
                        @if($page == $current)
                            <span class="w-9 h-9 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $users->appends($qs)->url($page) }}"
                               class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $page }}</a>
                        @endif
                    @endfor

                    {{-- Last --}}
                    @if($end < $last)
                        @if($end < $last - 1)
                            <span class="px-2 text-gray-500">...</span>
                        @endif
                        <a href="{{ $users->appends($qs)->url($last) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $last }}</a>
                    @endif

                    {{-- Next --}}
                    @if($users->hasMorePages())
                        <a href="{{ $users->appends($qs)->nextPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors">›</a>
                    @else
                        <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">›</span>
                    @endif

                </div>
            </div>
        @endif

    </div>
</div>

{{-- =========================
     ✅ Tailwind Modal Delete
     - UI tidak berubah
     - X fix
========================= --}}
<div id="deleteUserModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-delete-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-900">Konfirmasi Hapus</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition"
                    aria-label="Close"
                    data-close-delete-modal>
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
                        Kamu yakin mau hapus user:
                        <span class="font-semibold text-gray-900" id="deleteUserName">-</span>?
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
                    data-close-delete-modal>
                Batal
            </button>

            <form id="deleteUserForm" action="#" method="POST" class="w-full sm:w-auto">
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

<style>
    /* scrollbar dropdown kelas */
    #kelasList::-webkit-scrollbar{width:6px}
    #kelasList::-webkit-scrollbar-thumb{background:#cbd5e0;border-radius:3px}
    #kelasList::-webkit-scrollbar-thumb:hover{background:#a0aec0}
    #kelasList{scrollbar-width:thin;scrollbar-color:#cbd5e0 #f7fafc}

    /* tabel tetap bisa geser kanan-kiri di HP,
       tapi scroll halaman ke atas/bawah tidak ketahan */
    #usersTableWrapper{
        overflow-x: auto !important;
        overflow-y: hidden !important;
        max-width: 100%;
        width: 100%;
        display: block;
        -webkit-overflow-scrolling: touch;

        touch-action: pan-y;
        overscroll-behavior-x: contain;
    }

    @media (max-width: 639px){
        #usersTableWrapper table{
            min-width: 860px !important;
        }
    }
</style>

<script>
document.getElementById('fileInput')?.addEventListener('change', () => {
    document.getElementById('importForm')?.submit();
});

/**
 * ✅ Tailwind Modal Delete
 * FIX FINAL: close pakai closest() biar klik svg/path juga work
 */
(() => {
  const modal = document.getElementById('deleteUserModal');
  const form = document.getElementById('deleteUserForm');
  const nameEl = document.getElementById('deleteUserName');

  if (!modal || !form || !nameEl) return;

  const openModal = ({ action, name }) => {
    form.setAttribute('action', action || '#');
    nameEl.textContent = name || '-';

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.style.overflow = 'hidden';
  };

  const closeModal = () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    form.setAttribute('action', '#');
    nameEl.textContent = '-';

    document.body.style.overflow = '';
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-open-delete-modal');
    if (!btn) return;

    openModal({
      action: btn.getAttribute('data-action'),
      name: btn.getAttribute('data-name'),
    });
  });

  // ✅ FIX: ini yang bikin tombol X hidup
  modal.addEventListener('click', (e) => {
    if (e.target.closest('[data-close-delete-modal]')) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
      e.preventDefault();
      closeModal();
    }
  });
})();

(() => {
  const form = document.getElementById('kelasFilterForm');
  const select = document.getElementById('kelasSelect');
  const dd = document.getElementById('kelasDropdown');
  const btn = document.getElementById('kelasBtn');
  const btnText = document.getElementById('kelasBtnText');
  const menu = document.getElementById('kelasMenu');
  const search = document.getElementById('kelasSearch');
  const list = document.getElementById('kelasList');
  const empty = document.getElementById('kelasEmpty');
  const chevron = document.getElementById('kelasChevron');
  const scrollUpBtn = document.getElementById('scrollUpBtn');
  const scrollDownBtn = document.getElementById('scrollDownBtn');

  if (!form || !select || !dd || !btn || !btnText || !menu || !search || !list || !empty || !chevron) return;

  let focusedIndex = -1;

  const visibleItems = () => Array.from(list.querySelectorAll('.kelas-item:not(.hidden)'));

  const updateScrollButtons = () => {
    const { scrollTop, scrollHeight, clientHeight } = list;
    if (!scrollUpBtn || !scrollDownBtn) return;

    if (scrollHeight > clientHeight + 5) {
      scrollUpBtn.style.opacity = scrollTop > 10 ? '1' : '0';
      scrollUpBtn.style.pointerEvents = scrollTop > 10 ? 'auto' : 'none';

      scrollDownBtn.style.opacity = scrollTop < (scrollHeight - clientHeight - 10) ? '1' : '0';
      scrollDownBtn.style.pointerEvents = scrollTop < (scrollHeight - clientHeight - 10) ? 'auto' : 'none';
    } else {
      scrollUpBtn.style.opacity = '0';
      scrollUpBtn.style.pointerEvents = 'none';
      scrollDownBtn.style.opacity = '0';
      scrollDownBtn.style.pointerEvents = 'none';
    }
  };

  list.addEventListener('scroll', updateScrollButtons);
  scrollUpBtn?.addEventListener('click', () => list.scrollBy({ top: -120, behavior: 'smooth' }));
  scrollDownBtn?.addEventListener('click', () => list.scrollBy({ top: 120, behavior: 'smooth' }));

  const filter = (q) => {
    const query = (q || '').toLowerCase().trim();
    let shown = 0;

    list.querySelectorAll('.kelas-item').forEach((item) => {
      const label = (item.getAttribute('data-label') || '').toLowerCase();
      const ok = label.includes(query);
      item.classList.toggle('hidden', !ok);
      if (ok) shown++;
    });

    empty.classList.toggle('hidden', shown !== 0);
    focusedIndex = -1;

    setTimeout(updateScrollButtons, 30);
  };

  const openMenu = () => {
    menu.classList.remove('hidden');
    chevron.style.transform = 'rotate(180deg)';
    search.value = '';
    filter('');
    setTimeout(() => {
      search.focus();
      updateScrollButtons();
    }, 0);
  };

  const closeMenu = () => {
    menu.classList.add('hidden');
    chevron.style.transform = 'rotate(0deg)';
    focusedIndex = -1;
  };

  const isOpen = () => !menu.classList.contains('hidden');

  btn.addEventListener('click', () => {
    isOpen() ? closeMenu() : openMenu();
  });

  search.addEventListener('input', (e) => filter(e.target.value));

  list.addEventListener('click', (e) => {
    const item = e.target.closest('.kelas-item');
    if (!item) return;

    const value = item.getAttribute('data-value') ?? '';
    select.value = value;
    btnText.textContent = value !== '' ? value : 'Semua Kelas';

    closeMenu();
    form.submit();
  });

  document.addEventListener('click', (e) => {
    if (isOpen() && !dd.contains(e.target)) closeMenu();
  });

  document.addEventListener('keydown', (e) => {
    if (!isOpen()) return;
    if (e.key === 'Escape') {
      e.preventDefault();
      closeMenu();
      btn.focus();
    }
  });

  search.addEventListener('keydown', (e) => {
    const items = visibleItems();
    if (items.length === 0) return;

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      focusedIndex = (focusedIndex + 1) % items.length;
      items[focusedIndex].focus();
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      focusedIndex = focusedIndex <= 0 ? items.length - 1 : focusedIndex - 1;
      items[focusedIndex].focus();
    } else if (e.key === 'Enter' && focusedIndex >= 0) {
      e.preventDefault();
      items[focusedIndex].click();
    }
  });

  list.addEventListener('keydown', (e) => {
    const items = visibleItems();
    const currentIndex = items.indexOf(document.activeElement);

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      const next = (currentIndex + 1) % items.length;
      items[next]?.focus();
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      if (currentIndex <= 0) {
        search.focus();
      } else {
        items[currentIndex - 1]?.focus();
      }
    } else if (e.key === 'Enter') {
      e.preventDefault();
      document.activeElement?.click();
    }
  });
})();
</script>
@endsection
