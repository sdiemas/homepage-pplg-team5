@extends('admin.layouts.app')

@section('title', 'Tambah Data Guru - PPLG')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Isi formulir di bawah untuk menambahkan guru baru</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
            <h3 class="text-sm font-semibold text-red-800 mb-1">Terdapat beberapa kesalahan:</h3>
            <ul class="text-sm text-red-700 list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.staffs.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Nama guru">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
            <input type="text"
                   name="position"
                   value="{{ old('position') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Misal: Kepala Jurusan, Wali Kelas, dll">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto</label>
            <input type="file"
                   name="photo"
                   accept="image/*"
                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a]">
            <p class="text-xs text-gray-500 mt-1">Opsional. Maksimal 2MB.</p>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.staffs.index') }}"
               class="px-5 py-2.5 text-sm border-2 border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 text-sm rounded-lg bg-[#295A60] text-white font-medium hover:bg-[#1f454a]">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
