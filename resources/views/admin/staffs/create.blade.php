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

    <form action="{{ route('admin.staffs.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5"
          id="staffCreateForm"
          novalidate>
        @csrf

        {{-- ✅ NIP --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">NIP</label>
            <input type="text"
                   name="nip"
                   id="staffNipInput"
                   value="{{ old('nip') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Masukkan NIP">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   id="staffNameInput"
                   value="{{ old('name') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Nama guru">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
            <input type="text"
                   name="position"
                   id="staffPositionInput"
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

{{-- =========================
     ✅ MODAL VALIDASI FORM (Tailwind)
     - UI selaras admin panel
     - no native popup
========================= --}}
<div id="staffInvalidModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-staff-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-900">Form belum lengkap</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition"
                    aria-label="Close"
                    data-close-staff-modal>
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19H18.93c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>

                <div class="min-w-0 w-full">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Ada beberapa field yang wajib diisi sebelum submit:
                    </p>

                    <ul id="staffInvalidList" class="mt-3 space-y-2 text-sm text-gray-700">
                        {{-- diisi via JS --}}
                    </ul>

                    <p class="text-xs text-gray-500 mt-4">
                        Isi dulu datanya, baru klik tombol <span class="font-semibold">Simpan</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end">
            <button type="button"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-900 hover:bg-gray-800 text-white transition-colors"
                    data-close-staff-modal>
                Oke
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('staffCreateForm');
    const modal = document.getElementById('staffInvalidModal');
    const list = document.getElementById('staffInvalidList');

    const nipInput = document.getElementById('staffNipInput');
    const nameInput = document.getElementById('staffNameInput');
    const positionInput = document.getElementById('staffPositionInput');

    if (!form || !modal || !list) return;

    const openModal = (missing) => {
        list.innerHTML = '';
        missing.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2';
            li.innerHTML = `
                <span class="mt-0.5 w-5 h-5 rounded-full bg-yellow-100 text-yellow-700 flex items-center justify-center text-xs font-bold">!</span>
                <span>${item}</span>
            `;
            list.appendChild(li);
        });

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-staff-modal]')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            closeModal();
        }
    });

    form.addEventListener('submit', function (e) {
        const missing = [];

        const nip = (nipInput?.value || '').trim();
        const name = (nameInput?.value || '').trim();
        const position = (positionInput?.value || '').trim();

        // wajib: nip + name + position
        if (!nip) missing.push('NIP wajib diisi.');
        if (!name) missing.push('Nama Lengkap wajib diisi.');
        if (!position) missing.push('Jabatan wajib diisi.');

        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);

            // auto focus ke field kosong pertama
            if (!nip) nipInput?.focus();
            else if (!name) nameInput?.focus();
            else if (!position) positionInput?.focus();

            return false;
        }
    });
})();
</script>
@endsection
