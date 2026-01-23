@extends('layouts.siswa')

@section('title', 'Detail Proyek')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-4">
        Detail Proyek: {{ $proyek->judul ?? '-' }}
    </h1>

    <div class="bg-white rounded-2xl soft-shadow p-6 space-y-3 text-sm text-slate-700">
        <p><span class="fw-semibold">Nama Siswa:</span> {{ $proyek->nama_siswa ?? '-' }}</p>
        <p><span class="fw-semibold">Kelas:</span> {{ $proyek->kelas ?? '-' }}</p>
        <p><span class="fw-semibold">NIS:</span> {{ $proyek->nis ?? '-' }}</p>
        <p><span class="fw-semibold">Status:</span> {{ ucfirst($proyek->status ?? 'pending') }}</p>

        <p class="mt-3"><span class="fw-semibold">Deskripsi:</span></p>
        <p class="whitespace-pre-line">{{ $proyek->deskripsi ?: '-' }}</p>

        @if(!empty($proyek->link_demo))
            <p class="mt-2 break-words">
                <span class="fw-semibold">Link Demo:</span>
                <a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer"
                   class="text-emerald-600 hover:text-emerald-700 underline">
                    {{ $proyek->link_demo }}
                </a>
            </p>
        @endif

        <a href="{{ route('siswa.proyek.index') }}" class="btn btn-secondary mt-3">
            Kembali
        </a>
    </div>
@endsection
