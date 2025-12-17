@extends('admin.layouts.app')

@section('title', 'Edit Staf - PPLG')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-900">Edit Staf</h1>
        <a href="{{ route('admin.profile.index') }}"
           class="text-sm text-gray-600 hover:underline">Kembali ke Profil</a>
    </div>

    <form action="{{ route('admin.staffs.update', $staff) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
            <input type="text" name="name" value="{{ old('name', $staff->name) }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
            <input type="text" name="position" value="{{ old('position', $staff->position) }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
            @error('position') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid md:grid-cols-2 gap-4 items-start">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Baru (Opsional)</label>
                <input type="file" name="photo"
                       class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#295A60] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a]">
                <p class="text-xs text-gray-500 mt-1">
                    Jika tidak diganti, biarkan kosong.
                </p>
                @error('photo') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <p class="block text-sm font-semibold text-gray-700 mb-2">Foto Saat Ini</p>
                <div class="w-full h-36 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 flex items-center justify-center">
                    @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-4xl font-bold text-gray-500">
                            {{ strtoupper(substr($staff->name, 0, 1)) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.profile.index') }}"
               class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 bg-[#295A60] text-white rounded-lg text-sm font-medium hover:bg-[#1f454a]">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
