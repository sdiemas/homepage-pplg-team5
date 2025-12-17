@extends('admin.layouts.app')

@section('title', 'Tambah Data Berita')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 150px; max-height: 300px; overflow-y: auto; }
    .ql-container { font-size: 14px; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Data Berita</h1>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6">
        <a href="{{ route('admin.berita.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <form action="{{ route('admin.berita.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="beritaForm">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Judul</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-colors"
                       placeholder="Masukkan judul berita..."
                       required>
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi 1 (WAJIB) --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi 1 (paragraf pembuka)</label>
                <div id="editor1" class="bg-white rounded-lg border border-gray-300"></div>

                {{-- ❌ jangan required di hidden textarea --}}
                <textarea name="description_1" id="description_1" class="hidden" aria-hidden="true">{{ old('description_1') }}</textarea>

                @error('description_1')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror

                <p id="desc1ClientError" class="hidden text-xs text-red-500 mt-1">Deskripsi 1 wajib diisi.</p>
            </div>

            {{-- Deskripsi 2 --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi 2 (paragraf tengah, opsional)</label>
                <div id="editor2" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description_2" id="description_2" class="hidden" aria-hidden="true">{{ old('description_2') }}</textarea>
                @error('description_2')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi 3 --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi 3 (paragraf penutup, opsional)</label>
                <div id="editor3" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description_3" id="description_3" class="hidden" aria-hidden="true">{{ old('description_3') }}</textarea>
                @error('description_3')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Foto --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Foto 1 [Landscape]</label>
                    <div class="relative">
                        <input type="file"
                               name="photo_landscape"
                               id="photoLandscape"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this, 'previewLandscape')">
                        <label for="photoLandscape"
                               class="flex flex-col items-center justify-center w-full h-48 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewLandscape" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-sm text-gray-500">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Landscape</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_landscape')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Foto 2 [Square]</label>
                    <div class="relative">
                        <input type="file"
                               name="photo_square"
                               id="photoSquare"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this, 'previewSquare')">
                        <label for="photoSquare"
                               class="flex flex-col items-center justify-center w-full h-48 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewSquare" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-sm text-gray-500">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Square</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_square')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Featured --}}
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-start gap-3">
                    <input type="checkbox"
                           name="featured"
                           value="1"
                           id="featured"
                           {{ $featuredCount >= 3 ? 'disabled' : '' }}
                           class="mt-1 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <div class="flex-1">
                        <label for="featured" class="text-sm font-medium text-gray-700 cursor-pointer">
                            Tampilkan di halaman utama
                        </label>
                        <p class="text-xs text-gray-500 mt-1">
                            Berita yang ditampilkan:
                            <span class="font-semibold {{ $featuredCount >= 3 ? 'text-red-600' : 'text-teal-600' }}">
                                {{ $featuredCount }}/3
                            </span>
                        </p>
                        @if($featuredCount >= 3)
                            <p class="text-xs text-red-600 mt-1">
                                Maksimal 3 berita sudah tercapai. Nonaktifkan berita lain terlebih dahulu.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3.5 bg-teal-700 text-white text-sm font-semibold rounded-lg hover:bg-teal-800 transition-colors shadow-sm">
                    Tambah Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
const toolbarOptions = [
  [{ 'header': [1, 2, 3, false] }],
  ['bold', 'italic', 'underline', 'strike'],
  [{ 'list': 'ordered'}, { 'list': 'bullet' }],
  [{ 'align': [] }],
  ['link'],
  ['clean']
];

const quill1 = new Quill('#editor1', { theme: 'snow', modules: { toolbar: toolbarOptions }, placeholder: 'Masukkan deskripsi pertama...' });
const quill2 = new Quill('#editor2', { theme: 'snow', modules: { toolbar: toolbarOptions }, placeholder: 'Masukkan deskripsi kedua...' });
const quill3 = new Quill('#editor3', { theme: 'snow', modules: { toolbar: toolbarOptions }, placeholder: 'Masukkan deskripsi penutup...' });

// load old
const oldDesc1 = document.getElementById('description_1').value;
const oldDesc2 = document.getElementById('description_2').value;
const oldDesc3 = document.getElementById('description_3').value;
if (oldDesc1) quill1.root.innerHTML = oldDesc1;
if (oldDesc2) quill2.root.innerHTML = oldDesc2;
if (oldDesc3) quill3.root.innerHTML = oldDesc3;

function isQuillEmpty(quill) {
  return quill.getText().trim().length === 0;
}

document.getElementById('beritaForm').addEventListener('submit', function(e) {
  // sync dulu
  document.getElementById('description_1').value = quill1.root.innerHTML;
  document.getElementById('description_2').value = quill2.root.innerHTML;
  document.getElementById('description_3').value = quill3.root.innerHTML;

  // validate desc1 wajib
  const err = document.getElementById('desc1ClientError');
  if (isQuillEmpty(quill1)) {
    e.preventDefault();
    err.classList.remove('hidden');
    quill1.focus();
    return;
  }
  err.classList.add('hidden');
});

function previewImage(input, previewId) {
  const preview = document.getElementById(previewId);
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg" alt="Preview">`;
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
@endsection
