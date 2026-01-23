@extends('admin.layouts.app')
@section('title','Edit Kelas')

@section('content')
<div class="p-6 max-w-3xl mx-auto">

    {{-- Header + Back --}}
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Kelas</h1>
            <p class="text-sm text-gray-500">Perbarui data kelas untuk sistem</p>
        </div>

        <a href="{{ route('admin.kelas.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200
                  text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Card --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kelas.update', $kelas->id) }}">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kelas</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $kelas->nama) }}"
                       placeholder="Masukkan nama kelas..."
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2 bg-teal-500 hover:bg-teal-600 text-white
                               text-sm font-medium rounded-lg transition">
                    Update
                </button>

                <a href="{{ route('admin.kelas.index') }}"
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700
                          text-sm font-medium rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
