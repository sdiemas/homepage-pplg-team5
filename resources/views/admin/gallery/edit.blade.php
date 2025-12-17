@extends('admin.layouts.app')

@section('title', 'Edit Foto Galeri - PPLG')

@section('content')
<div class="p-6 flex justify-center">
    <div class="w-full max-w-4xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Data Galeri Kegiatan</h1>
        </div>

        <div class="mb-6">
            <a href="{{ route('admin.gallery.index') }}"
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
            <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Gambar --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Foto 1 [Landscape]</label>
                    
                    <div class="border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-center overflow-hidden" style="height: 400px;">
                        <input type="file" name="image" accept="image/*" id="imageInput"
                               class="hidden">
                        <label for="imageInput" class="cursor-pointer h-full flex items-center justify-center">
                            <div id="uploadPlaceholder" class="hidden">
                                <div class="text-gray-400 mb-2">
                                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-sm">Klik untuk upload foto</p>
                            </div>
                            <div id="imagePreview" class="h-full w-full">
                                <img src="{{ Storage::url($gallery->image) }}" alt="Preview" class="h-full w-full object-cover">
                            </div>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        Kosongkan jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                    </p>
                </div>

                {{-- Judul --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                           placeholder="Masukkan judul foto"
                           required>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Deskripsi (opsional)</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                              placeholder="Masukkan deskripsi">{{ old('description', $gallery->description) }}</textarea>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Kategori</label>
                    <select name="category"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                            required>
                        <option value="kegiatan" {{ old('category', $gallery->category) == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="prestasi" {{ old('category', $gallery->category) == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full py-3 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
                        Update Data
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');
            const img = preview.querySelector('img');
            img.src = e.target.result;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection