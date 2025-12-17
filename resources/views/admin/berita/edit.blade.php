@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Data Berita')

@push('styles')
<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor {
        min-height: 150px;
        max-height: 300px;
        overflow-y: auto;
    }
    .ql-container {
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Data Berita</h1>
    </div>

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Button Kembali --}}
    <div class="mb-6">
        <a href="{{ route('admin.berita.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
            Kembali
        </a>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <form action="{{ route('admin.berita.update', $berita) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="beritaEditForm">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    Judul
                </label>
                <input type="text" 
                       name="title" 
                       value="{{ old('title', $berita->title) }}"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-colors"
                       required>
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi 1 (Wajib) --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    Deskripsi 1 (paragraf pembuka)
                </label>
                <div id="editorEdit1" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description_1" 
                          id="description_1" 
                          class="hidden"
                          required>{{ old('description_1', $berita->description_1) }}</textarea>
                @error('description_1')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi 2 (Opsional) --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    Deskripsi 2 (paragraf tengah, opsional)
                </label>
                <div id="editorEdit2" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description_2" 
                          id="description_2" 
                          class="hidden">{{ old('description_2', $berita->description_2) }}</textarea>
                @error('description_2')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi 3 (Opsional) --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    Deskripsi 3 (paragraf penutup, opsional)
                </label>
                <div id="editorEdit3" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description_3" 
                          id="description_3" 
                          class="hidden">{{ old('description_3', $berita->description_3) }}</textarea>
                @error('description_3')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Foto Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                {{-- Foto 1 (Landscape) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">
                        Foto 1 [Landscape]
                    </label>
                    
                    {{-- Preview Current Image --}}
                    @if($berita->photo_landscape)
                        <div class="mb-3">
                            <img src="{{ Storage::url($berita->photo_landscape) }}" 
                                 class="w-full h-32 object-cover rounded-lg border border-gray-200"
                                 alt="Current Landscape">
                            <p class="text-xs text-gray-500 mt-1">Foto landscape saat ini</p>
                        </div>
                    @endif

                    <div class="relative">
                        <input type="file" 
                               name="photo_landscape" 
                               id="photoLandscapeEdit"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this, 'previewLandscapeEdit')">
                        <label for="photoLandscapeEdit" 
                               class="flex flex-col items-center justify-center w-full h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewLandscapeEdit" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-10 h-10 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs text-gray-500">Klik untuk ganti foto</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_landscape')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto 2 (Square) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">
                        Foto 2 [Square]
                    </label>
                    
                    {{-- Preview Current Image --}}
                    @if($berita->photo_square)
                        <div class="mb-3">
                            <img src="{{ Storage::url($berita->photo_square) }}" 
                                 class="w-full h-32 object-cover rounded-lg border border-gray-200"
                                 alt="Current Square">
                            <p class="text-xs text-gray-500 mt-1">Foto square saat ini</p>
                        </div>
                    @endif

                    <div class="relative">
                        <input type="file" 
                               name="photo_square" 
                               id="photoSquareEdit"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this, 'previewSquareEdit')">
                        <label for="photoSquareEdit" 
                               class="flex flex-col items-center justify-center w-full h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewSquareEdit" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-10 h-10 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs text-gray-500">Klik untuk ganti foto</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_square')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Checkbox Featured --}}
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-start gap-3">
                    <input type="checkbox" 
                           name="featured" 
                           value="1"
                           id="featured"
                           {{ old('featured', $berita->featured) ? 'checked' : '' }}
                           {{ (!$berita->featured && $featuredCount >= 3) ? 'disabled' : '' }}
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
                        @if(!$berita->featured && $featuredCount >= 3)
                            <p class="text-xs text-red-600 mt-1">
                                Maksimal 3 berita sudah tercapai. Nonaktifkan berita lain terlebih dahulu.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3.5 bg-teal-700 text-white text-sm font-semibold rounded-lg hover:bg-teal-800 transition-colors shadow-sm">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<!-- Quill Editor JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
// Konfigurasi toolbar Quill
const toolbarOptions = [
    [{ 'header': [1, 2, 3, false] }],
    ['bold', 'italic', 'underline', 'strike'],
    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
    [{ 'align': [] }],
    ['link'],
    ['clean']
];

// Inisialisasi Quill Editor untuk setiap textarea
const quillEdit1 = new Quill('#editorEdit1', {
    theme: 'snow',
    modules: {
        toolbar: toolbarOptions
    },
    placeholder: 'Masukkan deskripsi pertama...'
});

const quillEdit2 = new Quill('#editorEdit2', {
    theme: 'snow',
    modules: {
        toolbar: toolbarOptions
    },
    placeholder: 'Masukkan deskripsi kedua...'
});

const quillEdit3 = new Quill('#editorEdit3', {
    theme: 'snow',
    modules: {
        toolbar: toolbarOptions
    },
    placeholder: 'Masukkan deskripsi penutup...'
});

// Load existing data dari database atau old values
const desc1Value = document.getElementById('description_1').value;
const desc2Value = document.getElementById('description_2').value;
const desc3Value = document.getElementById('description_3').value;

if (desc1Value) quillEdit1.root.innerHTML = desc1Value;
if (desc2Value) quillEdit2.root.innerHTML = desc2Value;
if (desc3Value) quillEdit3.root.innerHTML = desc3Value;

// Sinkronisasi konten Quill ke textarea sebelum submit
document.getElementById('beritaEditForm').onsubmit = function() {
    document.getElementById('description_1').value = quillEdit1.root.innerHTML;
    document.getElementById('description_2').value = quillEdit2.root.innerHTML;
    document.getElementById('description_3').value = quillEdit3.root.innerHTML;
};

// Preview Image Function
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" 
                     class="w-full h-full object-cover rounded-lg" 
                     alt="Preview">
            `;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection