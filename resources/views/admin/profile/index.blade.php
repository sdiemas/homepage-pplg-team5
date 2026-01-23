@extends('admin.layouts.app')

@section('title', 'Kelola Profil Jurusan - PPLG')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    {{-- Flash message --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Profil Jurusan</h1>
            <p class="text-sm text-gray-600 mt-1">
                Atur konten yang tampil di halaman /profile
            </p>
        </div>
        <a href="{{ route('admin.profile.edit') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-sm rounded-lg hover:bg-[#1f454a] transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Profil
        </a>
    </div>

    {{-- Petunjuk singkat --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Panduan Singkat</h2>
        <p class="text-sm text-gray-700 leading-relaxed">
            Halaman ini dibuat lebih ringkas. Untuk mengubah konten halaman <span class="font-semibold">/profile</span>,
            silakan klik tombol <span class="font-semibold">Edit Profil</span>.
        </p>

        <div class="grid md:grid-cols-3 gap-4 text-sm">
            <div class="border border-gray-200 rounded-xl p-4">
                <p class="font-semibold text-gray-800 mb-1">Yang bisa diubah</p>
                <ul class="text-gray-700 list-disc list-inside space-y-1">
                    <li>Deskripsi profil</li>
                    <li>Hero image</li>
                    <li>Visi, misi, tujuan</li>
                    <li>Judul & subjudul section</li>
                </ul>
            </div>

            <div class="border border-gray-200 rounded-xl p-4">
                <p class="font-semibold text-gray-800 mb-1">Kelola staf</p>
                <p class="text-gray-700 leading-relaxed">
                    Data staf dikelola lewat menu <span class="font-semibold">Staff</span> atau tombol di bawah.
                </p>
                <div class="mt-3">
                    <a href="{{ route('admin.staffs.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-xs rounded-lg hover:bg-[#1f454a] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Staf
                    </a>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4">
                <p class="font-semibold text-gray-800 mb-1">Cek hasil di public</p>
                <p class="text-gray-700 leading-relaxed">
                    Setelah update, cek tampilan public di halaman <span class="font-semibold">/profile</span>.
                </p>
                <div class="mt-3">
                    <a href="{{ route('profile') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 text-gray-700 text-xs rounded-lg hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M14 3h7v7m0-7L10 14m-4 7h12a2 2 0 002-2V9" />
                        </svg>
                        Lihat Halaman Public
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Status ringkas (tanpa tampilkan konten panjang) --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Status Konten</h2>

        @php
            $hasAbout   = (bool) optional($profile)->about;
            $hasHero    = (bool) optional($profile)->hero_image;
            $hasVision  = (bool) optional($profile)->vision;
            $hasMission = (bool) optional($profile)->mission;
            $hasGoal    = (bool) optional($profile)->goal;

            $staffCount = $staffs->count();
        @endphp

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="border border-gray-200 rounded-xl p-4 space-y-2">
                <p class="font-semibold text-gray-800">Profil</p>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Deskripsi</span>
                    <span class="text-xs px-2.5 py-1 rounded-full {{ $hasAbout ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                        {{ $hasAbout ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Hero Image</span>
                    <span class="text-xs px-2.5 py-1 rounded-full {{ $hasHero ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                        {{ $hasHero ? 'Sudah ada' : 'Belum ada' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Visi</span>
                    <span class="text-xs px-2.5 py-1 rounded-full {{ $hasVision ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                        {{ $hasVision ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Misi</span>
                    <span class="text-xs px-2.5 py-1 rounded-full {{ $hasMission ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                        {{ $hasMission ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tujuan</span>
                    <span class="text-xs px-2.5 py-1 rounded-full {{ $hasGoal ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                        {{ $hasGoal ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4 space-y-2">
                <p class="font-semibold text-gray-800">Staf</p>

                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Total staf terdaftar</span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-gray-50 text-gray-700 border border-gray-200">
                        {{ $staffCount }} orang
                    </span>
                </div>

                <p class="text-xs text-gray-500 leading-relaxed">
                    Untuk edit/hapus staf, gunakan menu <span class="font-semibold">Staff</span> atau tombol “Tambah Staf”.
                </p>

                <div class="flex items-center gap-3 pt-2">
                    <a href="{{ route('admin.staffs.index') }}"
                       class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 text-xs rounded-lg hover:bg-gray-50 transition-all">
                        Kelola Staf
                    </a>
                    <a href="{{ route('admin.staffs.create') }}"
                       class="px-4 py-2.5 bg-[#295A60] text-white text-xs rounded-lg hover:bg-[#1f454a] transition-all">
                        Tambah Staf
                    </a>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-2">
            <p class="text-xs text-gray-500">
                Ringkasannya hanya status. Detail konten bisa diedit di halaman Edit.
            </p>
            <a href="{{ route('admin.profile.edit') }}"
               class="px-6 py-2.5 bg-[#295A60] text-white text-sm rounded-lg hover:bg-[#1f454a] transition-all">
                Edit Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
