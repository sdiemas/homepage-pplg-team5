@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data proyek aplikasi / website siswa PPLG.</p>
        </div>

        <a href="{{ route('admin.proyek.index') }}"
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
        <form action="{{ route('admin.proyek.update', $proyek->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="proyekForm">
            @csrf
            @method('PUT')

            {{-- =========================
                 SECTION: DATA SISWA (LOCKED)
               ========================= --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-5 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Data Siswa</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Data siswa dikunci dan tidak bisa diubah saat edit.</p>
                    </div>
                   
                </div>

                {{-- TAMPILAN READONLY --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">Nama</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('nama_siswa', $proyek->nama_siswa) }}"
                               readonly>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">Kelas</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('kelas', $proyek->kelas) }}"
                               readonly>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">NIS</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('nis', $proyek->nis) }}"
                               readonly>
                    </div>
                </div>

                {{-- Hidden fields (yang dikirim ke controller) --}}
                {{-- NOTE: karena ini edit, datanya harus tetap dari $proyek (locked) --}}
                <input type="hidden" name="siswa_id" value="{{ old('siswa_id', $proyek->siswa_id ?? '') }}">
                <input type="hidden" name="nama_siswa" value="{{ old('nama_siswa', $proyek->nama_siswa) }}">
                <input type="hidden" name="kelas" value="{{ old('kelas', $proyek->kelas) }}">
                <input type="hidden" name="nis" value="{{ old('nis', $proyek->nis) }}">

                <div class="text-xs text-gray-400">
                    Untuk mengganti siswa, lakukan dari fitur khusus (bukan di halaman edit ini).
                </div>
            </div>

            {{-- =========================
                 SECTION: DETAIL PROYEK (STEP 2)
               ========================= --}}
            <div class="rounded-xl border border-gray-200 p-5 space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Detail Proyek</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi proyek di bawah ini.</p>
                    </div>
                    
                </div>

                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                        Judul Proyek <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('judul', $proyek->judul) }}" required>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Singkat
                    </label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}"
                           placeholder="Ringkas (tanpa HTML)">
                    <p class="text-xs text-gray-400 mt-1">Plain text (tanpa tag HTML).</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Lengkap
                    </label>

                    <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                    <textarea id="deskripsi" name="deskripsi" class="hidden">{!! old('deskripsi', $proyek->deskripsi) !!}</textarea>
                </div>

                <div class="grid md:grid-cols-[1fr,auto] gap-4 items-start">
                    <div>
                        <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">
                            Link Demo
                        </label>
                        <input type="url" id="link_demo" name="link_demo"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               value="{{ old('link_demo', $proyek->link_demo) }}">
                    </div>

                    <div>
                        <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-1">
                            Thumbnail Proyek
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                        <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah thumbnail.</p>
                    </div>

                    @if($proyek->thumbnail)
                        <div class="md:col-span-2">
                            <span class="block text-xs font-semibold text-gray-500 mb-1">Thumbnail saat ini:</span>
                            <img src="{{ Storage::url($proyek->thumbnail) }}"
                                 alt="{{ $proyek->judul }}"
                                 class="w-32 h-32 rounded-lg object-cover border border-gray-200">
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quill = new Quill('#editorDeskripsi', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        },
        placeholder: 'Jelaskan detail proyek...'
    });

    const textarea = document.getElementById('deskripsi');

    if (textarea.value && textarea.value.trim() !== '') {
        quill.root.innerHTML = textarea.value;
    }

    quill.on('text-change', function () {
        textarea.value = quill.root.innerHTML;
    });

    document.getElementById('proyekForm').addEventListener('submit', function () {
        textarea.value = quill.root.innerHTML;
    });
});
</script>
@endpush
