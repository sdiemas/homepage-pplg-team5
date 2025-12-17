@extends('admin.layouts.app')

@section('title', 'Pengaturan Hero Proyek - PPLG')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengaturan Hero Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">
                Atur judul, subjudul, dan gambar hero untuk halaman daftar proyek.
            </p>
        </div>

        <a href="{{ route('admin.proyek.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <div class="font-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
        <form action="{{ route('admin.proyek.pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="hero_judul" class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Hero <span class="text-red-500">*</span>
                </label>
                <input type="text" id="hero_judul" name="hero_judul"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('hero_judul', $pengaturan->hero_judul) }}" required>
            </div>

            <div>
                <label for="hero_subjudul" class="block text-sm font-semibold text-gray-700 mb-1">
                    Subjudul Hero
                </label>
                <textarea id="hero_subjudul" name="hero_subjudul" rows="3"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                          placeholder="Deskripsi singkat tentang tujuan halaman proyek.">{{ old('hero_subjudul', $pengaturan->hero_subjudul) }}</textarea>
            </div>

            <div class="grid md:grid-cols-[1fr,auto] gap-4 items-start">
                <div>
                    <label for="hero_background" class="block text-sm font-semibold text-gray-700 mb-1">
                        Gambar Background Hero
                    </label>
                    <input type="file" id="hero_background" name="hero_background" accept="image/*"
                           class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                    <p class="text-xs text-gray-400 mt-1">
                        Opsional. Kosongkan jika tidak ingin mengubah. Disarankan rasio 16:9, maksimal 2MB.
                    </p>
                </div>

                @if($pengaturan->hero_background)
                    <div class="mt-2 md:mt-0">
                        <span class="block text-xs font-semibold text-gray-500 mb-1">Preview saat ini:</span>
                        <img src="{{ Storage::url($pengaturan->hero_background) }}"
                             alt="Hero Proyek"
                             class="w-48 h-28 md:w-64 md:h-36 rounded-lg object-cover border border-gray-200">
                    </div>
                @endif
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
