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
                      d="M11 5h2m-1-1v2m-6 8h10M4 7h16a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V9a2 2 0 012-2z" />
            </svg>
            Edit Profil
        </a>
    </div>

    {{-- Ringkasan Profil --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Ringkasan Profil</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-1">Deskripsi</h3>
                <div class="text-sm text-gray-700 leading-relaxed">
                    @if($profile && $profile->about)
                        {!! Str::limit($profile->about, 250) !!}
                    @else
                        <span class="italic text-gray-400">Belum ada deskripsi.</span>
                    @endif
                </div>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-1">Hero Image</h3>
                @php
                    $hero = $profile && $profile->hero_image
                        ? Storage::url($profile->hero_image)
                        : 'https://images.unsplash.com/photo-1562774053-701939374585?w=600&q=80&auto=format&fit=crop';
                @endphp
                <img src="{{ $hero }}" alt="Hero Image" class="rounded-lg shadow-sm w-full h-40 object-cover">
            </div>
        </div>
    </div>

    {{-- Visi Misi --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Visi, Misi & Tujuan</h2>
        <div class="grid md:grid-cols-3 gap-4 text-sm text-gray-700">
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Visi</h3>
                <p class="leading-relaxed">
                    {{ $profile->vision ?? 'Belum diisi.' }}
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Misi</h3>
                <p class="leading-relaxed">
                    {{ $profile->mission ?? 'Belum diisi.' }}
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Tujuan</h3>
                <p class="leading-relaxed">
                    {{ $profile->goal ?? 'Belum diisi.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Staf Pengajar & Tenaga Kependidikan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ $profile->staff_title ?? 'Staf Pengajar & Tenaga Kependidikan' }}
                </h2>
                <p class="text-xs text-gray-500">
                    {{ $profile->staff_subtitle ?? 'Kenali tim yang berdedikasi di Jurusan PPLG' }}
                </p>
            </div>
            <a href="{{ route('admin.staffs.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-xs rounded-lg hover:bg-[#1f454a] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4" />
                </svg>
                Tambah Staf
            </a>
        </div>

        @if($staffs->count())
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($staffs as $staff)
                    <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                        <div class="h-36 bg-gray-100">
                            @if($staff->photo)
                                <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-400 to-teal-600">
                                    <span class="text-white text-4xl font-bold">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4 space-y-1">
                            <h3 class="text-sm font-semibold text-gray-800">{{ $staff->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $staff->position ?? 'Tenaga Pendidik' }}</p>
                            <div class="flex items-center justify-end gap-2 pt-2">
                                <a href="{{ route('admin.staffs.edit', $staff) }}"
                                   class="text-xs px-2.5 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                    Edit
                                </a>
                                <form action="{{ route('admin.staffs.destroy', $staff) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus staf ini?')" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs px-2.5 py-1.5 rounded-lg border border-red-300 text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500 italic">
                Belum ada data staf. Tambahkan melalui tombol "Tambah Staf".
            </p>
        @endif
    </div>
</div>
@endsection
