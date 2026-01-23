@extends('admin.layouts.app')

@section('title', 'Tambah Foto Galeri - PPLG')

@section('content')
@php
    $isEdit = false;
    $pageTitle = 'Tambah Data Galeri';
    $submitText = 'Tambah Data';
    $formAction = route('admin.gallery.store');
    $methodSpoof = null; // no PUT
    $oldImageUrl = null;

    // default category jika kamu mau: kegiatan
    $defaultCategory = old('category', 'kegiatan');

    $inputId = 'galleryImageInputCreate';
    $previewId = 'galleryImagePreviewCreate';
    $placeholderId = 'galleryUploadPlaceholderCreate';
@endphp

<div class="p-6 flex justify-center">
    <div class="w-full max-w-4xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">{{ $pageTitle }}</h1>
        </div>

        <div class="mb-6">
            <a href="{{ route('admin.gallery.index', ['category' => $defaultCategory]) }}"
               class="inline-flex items-center px-4 py-2 text-sm text-white bg-teal-600 rounded-lg hover:bg-teal-700">
                Kembali
            </a>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg p-8">
            <form action="{{ $formAction }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6"
                  id="galleryFormCreate"
                  novalidate>
                @csrf

                {{-- Gambar --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Foto 1 [Landscape]</label>

                    <div class="border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-center overflow-hidden" style="height: 400px;">
                        <input type="file"
                               name="image"
                               accept="image/*"
                               id="{{ $inputId }}"
                               class="hidden">

                        <label for="{{ $inputId }}" class="cursor-pointer h-full flex items-center justify-center">
                            <div id="{{ $placeholderId }}">
                                <div class="text-gray-400 mb-2">
                                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-sm">Klik untuk upload foto</p>
                            </div>

                            <div id="{{ $previewId }}" class="hidden h-full w-full">
                                <img src="" alt="Preview" class="h-full w-full object-cover">
                            </div>
                        </label>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                    </p>
                </div>

                {{-- Judul --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Judul</label>
                    <input type="text"
                           name="title"
                           id="galleryTitleInput"
                           value="{{ old('title') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                           placeholder="Masukkan judul foto">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Deskripsi (opsional)</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                              placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Kategori</label>
                    <select name="category"
                            id="galleryCategorySelect"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        <option value="kegiatan" {{ $defaultCategory == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="prestasi" {{ $defaultCategory == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full py-3 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
                        {{ $submitText }}
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

{{-- =========================
     ✅ MODAL VALIDASI FORM (Tailwind)
     - UI selaras admin panel
     - blok native browser popup
========================= --}}
<div id="galleryInvalidModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-gallery-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-900">Form belum lengkap</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition"
                    aria-label="Close"
                    data-close-gallery-modal>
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

                    <ul id="galleryInvalidList" class="mt-3 space-y-2 text-sm text-gray-700">
                        {{-- diisi via JS --}}
                    </ul>

                    <p class="text-xs text-gray-500 mt-4">
                        Isi dulu datanya, baru klik tombol <span class="font-semibold">Tambah Data</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end">
            <button type="button"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-900 hover:bg-gray-800 text-white transition-colors"
                    data-close-gallery-modal>
                Oke
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    // =============================
    // Preview Image (tetap sama)
    // =============================
    const input = document.getElementById(@json($inputId));
    const preview = document.getElementById(@json($previewId));
    const placeholder = document.getElementById(@json($placeholderId));

    if (input && preview && placeholder) {
        input.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                const img = preview.querySelector('img');
                img.src = evt.target.result;

                placeholder.classList.add('hidden');
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    // =============================
    // Modal Validation
    // =============================
    const form = document.getElementById('galleryFormCreate');
    const modal = document.getElementById('galleryInvalidModal');
    const list = document.getElementById('galleryInvalidList');

    const titleInput = document.getElementById('galleryTitleInput');
    const categorySelect = document.getElementById('galleryCategorySelect');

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
        if (e.target.matches('[data-close-gallery-modal]')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            closeModal();
        }
    });

    form.addEventListener('submit', function (e) {
        // validasi manual (native HTML validation dimatikan pakai novalidate)
        const missing = [];

        const file = input?.files?.[0] ?? null;
        const title = (titleInput?.value || '').trim();
        const category = (categorySelect?.value || '').trim();

        if (!file) missing.push('Foto wajib diupload.');
        if (!title) missing.push('Judul wajib diisi.');
        if (!category) missing.push('Kategori wajib dipilih.');

        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);

            // auto focus field pertama kosong
            if (!file) input?.focus();
            else if (!title) titleInput?.focus();
            else if (!category) categorySelect?.focus();

            return false;
        }
    });
})();
</script>
@endsection
