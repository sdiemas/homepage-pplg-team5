@extends('admin.layouts.app')

@section('title', 'Data Guru - PPLG')

@section('content')
<div class="p-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data guru / staf pengajar jurusan PPLG</p>

            {{-- ✅ Excel buttons (di bawah teks header) --}}
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3 w-full md:w-auto">
                <a href="{{ route('admin.staffs.export', ['q' => $search ?? '' ]) }}"
                   class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                    Export Excel
                </a>

                <form id="importStaffForm" action="{{ route('admin.staffs.import') }}" method="POST" enctype="multipart/form-data" class="w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="q" value="{{ $search ?? '' }}">
                    <input type="file" name="file" id="staffFileInput" accept=".xlsx,.xls" class="hidden">

                    <button type="button"
                            onclick="document.getElementById('staffFileInput').click()"
                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors text-center w-full sm:w-auto">
                        Import Excel
                    </button>
                </form>
            </div>
        </div>

        <div class="flex items-center gap-3">
            {{-- Search Desktop --}}
            <form method="GET"
                  action="{{ route('admin.staffs.index') }}"
                  class="hidden sm:flex items-center bg-white border border-gray-200 rounded-xl px-3 py-1.5 shadow-sm min-w-[260px]"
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

    {{-- ✅ Success Alert --}}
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

    {{-- ✅ Import duplicates alert (MERAH - ringkas) --}}
@if(session('import_duplicates_count'))
    @php
        $dupCount = session('import_duplicates_count');
        $examples = session('import_duplicates_examples', []);
    @endphp

    <div class="mb-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
            <div class="font-semibold">
                Terdapat {{ $dupCount }} data duplikat (NIP sama) — otomatis diupdate.
            </div>

            @if(!empty($examples))
                <div class="mt-1 text-xs text-red-700">
                    Contoh NIP: {{ implode(', ', $examples) }}{{ $dupCount > count($examples) ? ', ...' : '' }}
                </div>
            @endif
        </div>
    </div>
@endif

    @if(session('import_errors'))
    <div class="mb-4">
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm">
            Beberapa data tidak diimport (diskip): {{ count(session('import_errors')) }} baris.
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
                    $nameParts = preg_split('/\s+/', trim((string) $staff->name));
                    $initials = collect($nameParts)
                        ->filter()
                        ->take(2)
                        ->map(fn($p) => mb_substr($p, 0, 1))
                        ->implode('');
                    $initials = $initials ?: '??';

                    $photoValue = $staff->photo ?? null;
                    $photo = null;

                    if (!empty($photoValue)) {
                        $photo = \Illuminate\Support\Str::startsWith($photoValue, ['http://', 'https://'])
                            ? $photoValue
                            : \Illuminate\Support\Facades\Storage::url($photoValue);
                    }

                    $hasPhoto = !empty($photo);
                @endphp

                {{-- CARD --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                    {{-- Thumbnail --}}
                    <div class="bg-gray-100 w-full h-40 flex items-center justify-center overflow-hidden">
                        @if($hasPhoto)
                            <img src="{{ $photo }}"
                                 alt="{{ $staff->name }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.closest('.bg-gray-100').innerHTML=
                                   `<div class='w-full h-full bg-emerald-600 flex items-center justify-center text-white'>
                                        <span class='text-3xl font-bold'>{{ $initials }}</span>
                                    </div>`;">
                        @else
                            <div class="w-full h-full bg-emerald-600 flex items-center justify-center text-white">
                                <span class="text-3xl font-bold">{{ $initials }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="p-4 flex flex-col flex-1">
                        <div class="mb-3">
                            <p class="font-semibold text-[15px] text-gray-900 leading-snug line-clamp-2">
                                {{ $staff->name }}
                            </p>
                            <p class="text-[13px] text-gray-500 leading-snug line-clamp-2">
                                {{ $staff->position }}
                            </p>

                            {{-- (opsional) tampil nip kecil --}}
                            <p class="text-[12px] text-gray-400 mt-1 truncate">
                                NIP: {{ $staff->nip ?? '-' }}
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-auto flex items-center gap-2">
                            <a href="{{ route('admin.staffs.edit', $staff->id) }}"
                               class="w-8 h-8 flex items-center justify-center rounded-md bg-emerald-100 hover:bg-emerald-200 text-emerald-700 transition"
                               title="Edit">
                                ✏️
                            </a>

                            {{-- DELETE --}}
                            <button type="button"
                                    class="w-8 h-8 flex items-center justify-center rounded-md bg-red-100 hover:bg-red-200 text-red-600 transition btn-open-delete-staff-modal"
                                    title="Hapus"
                                    data-action="{{ route('admin.staffs.destroy', $staff->id) }}"
                                    data-name="{{ $staff->name }}">
                                🗑
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ✅ Pagination style kayak users --}}
        @if($staffs->hasPages())
            @php
                $qs = request()->except('page');

                $current = $staffs->currentPage();
                $last    = $staffs->lastPage();
                $range   = 2;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="flex justify-end">
                <div class="flex items-center gap-1">

                    {{-- Prev --}}
                    @if($staffs->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">‹</span>
                    @else
                        <a href="{{ $staffs->appends($qs)->previousPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">‹</a>
                    @endif

                    {{-- First --}}
                    @if($start > 1)
                        <a href="{{ $staffs->appends($qs)->url(1) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">1</a>
                        @if($start > 2)
                            <span class="px-2 text-gray-500">...</span>
                        @endif
                    @endif

                    {{-- Range --}}
                    @for($page = $start; $page <= $end; $page++)
                        @if($page == $current)
                            <span class="w-9 h-9 flex items-center justify-center bg-emerald-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $staffs->appends($qs)->url($page) }}"
                               class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $page }}</a>
                        @endif
                    @endfor

                    {{-- Last --}}
                    @if($end < $last)
                        @if($end < $last - 1)
                            <span class="px-2 text-gray-500">...</span>
                        @endif
                        <a href="{{ $staffs->appends($qs)->url($last) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors">{{ $last }}</a>
                    @endif

                    {{-- Next --}}
                    @if($staffs->hasMorePages())
                        <a href="{{ $staffs->appends($qs)->nextPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">›</a>
                    @else
                        <span class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">›</span>
                    @endif

                </div>
            </div>
        @endif
    @endif
</div>

{{-- =========================
     ✅ Modal Delete Staff (UI sama persis)
========================= --}}
<div id="deleteStaffModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-delete-staff-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-900">Konfirmasi Hapus</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition"
                    aria-label="Close"
                    data-close-delete-staff-modal>
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19H18.93c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Kamu yakin mau hapus data guru:
                        <span class="font-semibold text-gray-900" id="deleteStaffName">-</span>?
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        Aksi ini <span class="font-semibold">tidak bisa dibatalkan</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-100 hover:bg-gray-200 text-gray-800 transition-colors"
                    data-close-delete-staff-modal>
                Batal
            </button>

            <form id="deleteStaffForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-red-600 hover:bg-red-700 text-white transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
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
                window.location.href = form.action;
            }
        });
    });
});

// auto submit import saat file dipilih
document.getElementById('staffFileInput')?.addEventListener('change', () => {
    document.getElementById('importStaffForm')?.submit();
});

/**
 * ✅ Modal Delete Staff
 * close pakai closest() biar klik svg/path juga work
 */
(() => {
  const modal = document.getElementById('deleteStaffModal');
  const form = document.getElementById('deleteStaffForm');
  const nameEl = document.getElementById('deleteStaffName');

  if (!modal || !form || !nameEl) return;

  const openModal = ({ action, name }) => {
    form.setAttribute('action', action || '#');
    nameEl.textContent = name || '-';

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.style.overflow = 'hidden';
  };

  const closeModal = () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    form.setAttribute('action', '#');
    nameEl.textContent = '-';

    document.body.style.overflow = '';
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-open-delete-staff-modal');
    if (!btn) return;

    openModal({
      action: btn.getAttribute('data-action'),
      name: btn.getAttribute('data-name'),
    });
  });

  modal.addEventListener('click', (e) => {
    if (e.target.closest('[data-close-delete-staff-modal]')) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
      e.preventDefault();
      closeModal();
    }
  });
})();
</script>

@endsection
