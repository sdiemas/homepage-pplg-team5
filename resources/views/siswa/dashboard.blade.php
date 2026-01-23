@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')

@php
    $activeStatus = $activeStatus ?? request('status', 'pending');

    $titleMap = [
        'all'      => 'Semua Postingan',
        'pending'  => 'Postingan Menunggu Konfirmasi',
        'diterima' => 'Postingan Sudah Dikonfirmasi',
        'ditolak'  => 'Postingan Ditolak',
    ];

    $tableTitle = $titleMap[$activeStatus] ?? 'Postingan Menunggu Konfirmasi';

    $cardBase   = "bg-white rounded-2xl p-6 shadow-sm transition-all duration-200 hover:shadow-md";
    $cardActive = "ring-2 ring-[#295A60]";
@endphp

{{-- HEADER + JAM (SEJAJAR DI HP) --}}
<div class="flex items-center justify-between gap-3 mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 flex-1 min-w-0 truncate">
        Hallo {{ Auth::user()->nama ?? 'Siswa' }} 👋
    </h1>

    {{-- JAM REALTIME --}}
    <div class="shrink-0 bg-white rounded-2xl px-4 py-2 shadow-sm border border-gray-100 flex items-center gap-3">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100 flex items-center justify-center">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="text-right leading-tight">
            <div class="text-[11px] text-gray-500 whitespace-nowrap" id="siswaDate">-</div>
            <div class="text-base sm:text-lg font-bold text-gray-900 tracking-wide whitespace-nowrap" id="siswaClock">--:--:--</div>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

    {{-- Jumlah Proyek (All) --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'all']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'all' ? $cardActive : '' }}">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                          clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Jumlah Proyek</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalProyek ?? 0 }}</p>
            </div>
        </div>
    </a>

    {{-- Menunggu --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'pending']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'pending' ? $cardActive : '' }}">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                          clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Menunggu</p>
                <p class="text-3xl font-bold text-gray-800">{{ $menunggu ?? 0 }}</p>
            </div>
        </div>
    </a>

    {{-- Dikonfirmasi --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'diterima']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'diterima' ? $cardActive : '' }}">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                          clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Dikonfirmasi</p>
                <p class="text-3xl font-bold text-gray-800">{{ $disetujui ?? 0 }}</p>
            </div>
        </div>
    </a>

    {{-- Ditolak --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'ditolak']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'ditolak' ? $cardActive : '' }}">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                          clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Ditolak</p>
                <p class="text-3xl font-bold text-gray-800">{{ $ditolak ?? 0 }}</p>
            </div>
        </div>
    </a>

</div>

{{-- TABLE SECTION --}}
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">{{ $tableTitle }}</h2>

        {{-- Quick reset --}}
        @if($activeStatus !== 'pending')
            <a href="{{ route('siswa.dashboard', ['status' => 'pending']) }}"
               class="text-sm font-medium text-[#295A60] hover:underline">
                Lihat pending
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-600">No</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-600">Nama</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-600">Kelas</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-600">NIS</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-600">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($proyeks as $proyek)
                    @php
                        $status = $proyek->status ?? 'pending';

                        $statusConfig = [
                            'diterima' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'check-circle-fill'],
                            'ditolak'  => ['bg' => 'bg-red-100',     'text' => 'text-red-700',     'icon' => 'x-circle-fill'],
                            'pending'  => ['bg' => 'bg-yellow-100',  'text' => 'text-yellow-700',  'icon' => 'clock-fill'],
                        ];

                        $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    @endphp

                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-gray-800 font-medium">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4">
                            <div class="inline-flex items-center justify-center w-10 h-10 {{ $config['bg'] }} rounded-xl">
                                <i class="bi bi-{{ $config['icon'] }} {{ $config['text'] }} text-lg"></i>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-400 font-medium mb-1">Data kosong untuk filter ini</p>
                                <p class="text-sm text-gray-400">Coba pilih status lain.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($proyeks->hasPages())
        <div class="flex justify-center items-center gap-2 mt-6">
            {!! $proyeks->onEachSide(1)->links() !!}
        </div>
    @endif
</div>

{{-- SCRIPT JAM --}}
<script>
(function () {
    const clockEl = document.getElementById('siswaClock');
    const dateEl  = document.getElementById('siswaDate');
    if (!clockEl || !dateEl) return;

    const pad = (n) => String(n).padStart(2, '0');

    function render() {
        const now = new Date();
        clockEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        dateEl.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    render();
    setInterval(render, 1000);
})();
</script>

@endsection
