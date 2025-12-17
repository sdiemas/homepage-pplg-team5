@extends('layouts.siswa')

@section('title', 'Edit Proyek - PPLG')

@push('styles')
<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor {
        min-height: 200px;
        max-height: 400px;
        overflow-y: auto;
    }
    .ql-container {
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui data proyek aplikasi / website kamu.
            </p>
        </div>

        <a href="{{ route('siswa.proyek.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <div class="font-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
        <form action="{{ route('siswa.proyek.update', $proyek->slug ?? $proyek->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="proyekForm">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Proyek <span class="text-red-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('judul', $proyek->judul) }}" required>
            </div>

            {{-- Nama Siswa --}}
            <div>
                <label for="nama_siswa" class="block text-sm font-semibold text-gray-700 mb-1">
                    Nama Siswa <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_siswa" name="nama_siswa"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('nama_siswa', $proyek->nama_siswa) }}" required>
            </div>

            {{-- Grid: Kelas & NIS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-1">
                        Kelas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="kelas" name="kelas"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('kelas', $proyek->kelas) }}" required>
                </div>

                <div>
                    <label for="nis" class="block text-sm font-semibold text-gray-700 mb-1">
                        NIS <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nis" name="nis"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('nis', $proyek->nis) }}" required>
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi Singkat
                </label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}">
                <p class="text-xs text-gray-400 mt-1">Ditampilkan di card proyek dan hero detail (jika diisi).</p>
            </div>

            {{-- Deskripsi Lengkap dengan Quill Editor --}}
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi Lengkap
                </label>
                <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea id="deskripsi" name="deskripsi" class="hidden">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Jelaskan detail proyek, fitur-fitur, teknologi yang digunakan, dsb.</p>
            </div>

            {{-- Link Demo --}}
            <div>
                <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">
                    Link Demo
                </label>
                <input type="url" id="link_demo" name="link_demo"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('link_demo', $proyek->link_demo) }}">
            </div>

            {{-- Thumbnail --}}
            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-1">
                    Thumbnail Proyek
                </label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                       class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                @if($proyek->thumbnail)
                    <p class="text-xs text-gray-400 mt-1">
                        Thumbnail saat ini:
                        <a href="{{ Storage::url($proyek->thumbnail) }}" target="_blank" class="text-teal-600 underline">
                            Lihat Gambar
                        </a>
                    </p>
                @endif
                <p class="text-xs text-gray-400 mt-1">
                    Disarankan rasio 16:9, maksimal 2MB.
                </p>
            </div>

            {{-- Status publish --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_published" name="is_published" value="1"
                       class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500"
                       {{ old('is_published', $proyek->is_published) ? 'checked' : '' }}>
                <label for="is_published" class="text-sm text-gray-700">
                    Tampilkan proyek ini di halaman publik (Online)
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('siswa.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Update Proyek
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
    [{ 'indent': '-1'}, { 'indent': '+1' }],
    [{ 'align': [] }],
    ['link', 'image'],
    [{ 'color': [] }, { 'background': [] }],
    ['clean']
];

// Inisialisasi Quill Editor
const quillDeskripsi = new Quill('#editorDeskripsi', {
    theme: 'snow',
    modules: { toolbar: toolbarOptions },
    placeholder: 'Jelaskan detail proyek, fitur-fitur, teknologi yang digunakan, dsb.'
});

// Load value awal dari textarea
const oldDeskripsi = document.getElementById('deskripsi').value;
if (oldDeskripsi) {
    quillDeskripsi.root.innerHTML = oldDeskripsi;
}

// Sinkronisasi konten Quill ke textarea sebelum submit
document.getElementById('proyekForm').onsubmit = function() {
    document.getElementById('deskripsi').value = quillDeskripsi.root.innerHTML;
};
</script>
@endpush
@endsection
