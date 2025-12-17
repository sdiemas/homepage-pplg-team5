@extends('admin.layouts.app')

@section('title', 'Data Guru - PPLG')

@section('content')
<div class="p-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data guru / staf pengajar jurusan PPLG</p>
        </div>

        <div class="flex items-center gap-3">
            {{-- Search Desktop --}}
            <form method="GET"
                  action="{{ route('admin.staffs.index') }}"
                  class="hidden sm:flex items-center bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm min-w-[260px]"
                  data-staff-search-form
                  id="staffSearchFormDesktop">
                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                </svg>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       class="w-full border-0 focus:ring-0 text-sm text-gray-700"
                       placeholder="Search..."
                       data-staff-search-input
                       id="staffSearchInputDesktop">
            </form>

            {{-- Tambah Data --}}
            <a href="{{ route('admin.staffs.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4" />
                </svg>
                Tambah Data
            </a>
        </div>
    </div>

    {{-- Search Mobile --}}
    <form method="GET"
          action="{{ route('admin.staffs.index') }}"
          class="sm:hidden mb-4"
          data-staff-search-form
          id="staffSearchFormMobile">
        <div class="flex items-center bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
            </svg>
            <input type="text"
                   name="q"
                   value="{{ $search ?? '' }}"
                   class="w-full border-0 focus:ring-0 text-sm text-gray-700"
                   placeholder="Search..."
                   data-staff-search-input
                   id="staffSearchInputMobile">
        </div>
    </form>

    {{-- Session Alert --}}
    @if(session('success'))
        <div class="mb-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Grid Cards --}}
    @if($staffs->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-gray-300 py-12 flex items-center justify-center">
            <p class="text-sm text-gray-500">
                Belum ada data guru. Klik <b>Tambah Data</b> untuk membuat data baru.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 mb-10">
            @foreach($staffs as $staff)
                @php
                    $hasPhoto = !empty($staff->photo);
                    $photo = $hasPhoto ? Storage::url($staff->photo) : null;

                    $nameParts = preg_split('/\s+/', trim($staff->name));
                    $initials = collect($nameParts)->filter()->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('');
                @endphp

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col w-[250px] mx-auto">
                    <div class="bg-gray-100 w-full aspect-[4/3] flex items-center justify-center overflow-hidden">
                        @if($hasPhoto)
                            <img src="{{ $photo }}"
                                 alt="{{ $staff->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-emerald-600 flex items-center justify-center text-white">
                                <span class="text-3xl font-bold">{{ $initials }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 flex flex-col flex-1">
                        <div class="mb-3">
                            <p class="font-semibold text-[15px] text-gray-900">{{ $staff->name }}</p>
                            <p class="text-[13px] text-gray-500">{{ $staff->position }}</p>
                        </div>

                        <div class="mt-auto flex items-center gap-2">
                            <a href="{{ route('admin.staffs.edit', $staff->id) }}"
                               class="w-8 h-8 flex items-center justify-center rounded-md bg-emerald-100 hover:bg-emerald-200 text-emerald-700 transition"
                               title="Edit">
                                ✏️
                            </a>

                            <form action="{{ route('admin.staffs.destroy', $staff->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center rounded-md bg-red-100 hover:bg-red-200 text-red-600 transition"
                                        title="Hapus">
                                    🗑
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            {{ $staffs->links() }}
        </div>
    @endif
</div>

{{-- ✅ ENTER untuk cari, ESC untuk reset (tanpa auto submit) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('[data-staff-search-form]');

    forms.forEach(function (form) {
        const input = form.querySelector('[data-staff-search-input]');
        if (!input) return;

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                form.submit();
            }

            if (e.key === 'Escape') {
                e.preventDefault();
                input.value = '';
                window.location.href = form.action; // reset ke index tanpa query
            }
        });
    });
});
</script>

@endsection
