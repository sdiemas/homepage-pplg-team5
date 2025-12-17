@extends('admin.layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Pengguna</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola akun siswa & admin (login menggunakan username/NIS)</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-50 border border-green-200 text-sm text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @php
        $activeRole  = request('role', 'siswa');
        $activeKelas = request('kelas', '');
    @endphp

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        {{-- Top Section --}}
        <div class="px-6 py-5 border-b">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                {{-- Tab Role --}}
                <div class="flex gap-3">
                    <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}"
                       class="px-5 py-2.5 rounded-lg font-medium transition-colors {{ $activeRole == 'siswa' ? 'bg-teal-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Siswa
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
                       class="px-5 py-2.5 rounded-lg font-medium transition-colors {{ $activeRole == 'admin' ? 'bg-teal-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Admin
                    </a>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.users.export', ['role' => $activeRole, 'kelas' => $activeKelas]) }}"
                       class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition">
                        Export Excel
                    </a>

                    <form id="importForm" action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" id="fileInput" accept=".xlsx,.xls" class="hidden">
                        <button type="button" onclick="document.getElementById('fileInput').click()"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg transition">
                            Import Excel
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Search + Filter + Add --}}
        <div class="px-6 py-4 border-b bg-gray-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    {{-- Search (Enter = submit, Esc = reset) --}}
                    <form id="userSearchForm" method="GET" action="{{ route('admin.users.index') }}" class="relative">
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="kelas" value="{{ $activeKelas }}">

                        <input id="userSearchInput" type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / username / kelas (Enter untuk cari, Esc untuk reset)"
                               autocomplete="off"
                               class="border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 w-full sm:w-80">

                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </form>

                    {{-- Filter Kelas (Siswa only) --}}
                    @if($activeRole == 'siswa')
                    <form method="GET" action="{{ route('admin.users.index') }}" id="kelasFilterForm">
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <select name="kelas"
                                onchange="document.getElementById('kelasFilterForm').submit()"
                                class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 w-full sm:w-auto">
                            <option value="">Semua Kelas</option>

                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->nama }}" {{ $activeKelas == $kelas->nama ? 'selected' : '' }}>
                                    {{ $kelas->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    @endif
                </div>

                {{-- tombol kanan --}}
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    @if($activeRole == 'siswa')
                        <a href="{{ route('admin.kelas.create') }}"
                           class="px-5 py-2 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm rounded-lg transition w-full sm:w-auto text-center">
                            Tambah Kelas
                        </a>
                    @endif

                    <a href="{{ route('admin.users.create') }}?role={{ $activeRole }}"
                       class="px-5 py-2 bg-teal-500 hover:bg-teal-600 text-white text-sm rounded-lg transition w-full sm:w-auto text-center">
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            @if($activeRole == 'siswa')
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username (NIS)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $filteredUsers = $users->where('role', 'siswa');
                            $no = ($users->currentPage() - 1) * $users->perPage() + 1;
                        @endphp

                        @forelse($filteredUsers as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $no++ }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->kelas ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->username }}</td>

                                {{-- Password disamarkan --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="text-gray-400 tracking-widest select-none">••••••••</span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              class="inline-block" onsubmit="return confirm('Yakin hapus user ini?')">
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
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada data siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $filteredUsers = $users->where('role', 'admin');
                            $no = ($users->currentPage() - 1) * $users->perPage() + 1;
                        @endphp

                        @forelse($filteredUsers as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $no++ }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->username }}</td>

                                {{-- Password disamarkan --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="text-gray-400 tracking-widest select-none">••••••••</span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              class="inline-block" onsubmit="return confirm('Yakin hapus user ini?')">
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
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada data admin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Pagination --}}
        @if($users->total() > 10)
        <div class="px-6 py-4 border-t">
            <div class="flex items-center justify-center gap-2">
                @if($users->onFirstPage())
                    <button disabled class="px-3 py-1 bg-gray-300 text-gray-500 text-sm rounded cursor-not-allowed">&lt;</button>
                @else
                    <a href="{{ $users->appends(['role' => $activeRole, 'kelas' => $activeKelas, 'search' => request('search')])->previousPageUrl() }}"
                       class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700 transition">&lt;</a>
                @endif

                @foreach(range(1, min($users->lastPage(), 5)) as $page)
                    @if($page == $users->currentPage())
                        <button class="px-3 py-1 bg-teal-600 text-white text-sm rounded">{{ $page }}</button>
                    @else
                        <a href="{{ $users->appends(['role' => $activeRole, 'kelas' => $activeKelas, 'search' => request('search')])->url($page) }}"
                           class="px-3 py-1 bg-white border text-gray-700 text-sm rounded hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if($users->lastPage() > 5)
                    <span class="px-2 text-gray-500">...</span>
                    <a href="{{ $users->appends(['role' => $activeRole, 'kelas' => $activeKelas, 'search' => request('search')])->url($users->lastPage()) }}"
                       class="px-3 py-1 bg-white border text-gray-700 text-sm rounded hover:bg-gray-50 transition">{{ $users->lastPage() }}</a>
                @endif

                @if($users->hasMorePages())
                    <a href="{{ $users->appends(['role' => $activeRole, 'kelas' => $activeKelas, 'search' => request('search')])->nextPageUrl() }}"
                       class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700 transition">&gt;</a>
                @else
                    <button disabled class="px-3 py-1 bg-gray-300 text-gray-500 text-sm rounded cursor-not-allowed">&gt;</button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.getElementById('fileInput')?.addEventListener('change', function() {
    if (this.files.length > 0) document.getElementById('importForm').submit();
});

(() => {
    const form  = document.getElementById('userSearchForm');
    const input = document.getElementById('userSearchInput');
    if (!form || !input) return;

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            form.submit();
        }

        if (e.key === 'Escape') {
            e.preventDefault();
            input.value = '';

            const url = new URL(window.location.href);
            url.searchParams.delete('search');
            url.searchParams.set('role', @json($activeRole));

            @if($activeRole == 'siswa')
                url.searchParams.set('kelas', @json($activeKelas));
            @else
                url.searchParams.delete('kelas');
            @endif

            window.location.href = url.toString();
        }
    });
})();
</script>
@endsection
