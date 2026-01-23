@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Profil Jurusan - PPLG')

@section('content')
<div class="p-6 max-w-6xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Profil Jurusan</h1>
            <p class="text-sm text-gray-600 mt-1">Perbarui informasi profil yang tampil di halaman /profile</p>
        </div>
        <a href="{{ route('admin.profile.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Error --}}
    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M18 10A8 8 0 11.001 9.999 8 8 0 0118 10zM9 7a1 1 0 112 0v4a1 1 0 11-2 0V7zm1 8a1.25 1.25 0 100-2.5A1.25 1.25 0 0010 15z"
                          clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- ============================
         FORM UPDATE PROFIL (SINGLE)
         ============================ --}}
    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Tentang Jurusan + Hero Image --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Tentang Jurusan & Hero Image</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi Profil
                        </label>

                        <textarea
                            id="about-textarea"
                            name="about"
                            rows="9"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                            placeholder="Masukkan deskripsi profil jurusan...">{{ old('about', optional($profile)->about) }}</textarea>

                        <p class="text-xs text-gray-500 mt-1">
                            Tips: tekan Enter untuk pindah baris. Enter ganda untuk paragraf baru.
                        </p>
                        <p class="text-[11px] text-gray-400 mt-1">
                            Catatan: agar tampil di halaman /profile ikut paragraf, pastikan di halaman public memakai nl2br atau whitespace-pre-line.
                        </p>
                    </div>

                    {{-- Preview realtime paragraf --}}
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-4 py-2.5 bg-gray-50 border-b flex items-center justify-between">
                            <p class="text-xs font-semibold text-gray-700">Preview Paragraf</p>
                            <span class="text-[11px] text-gray-500">Realtime</span>
                        </div>
                        <div id="about-preview" class="p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ old('about', optional($profile)->about) }}
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Hero Image (Gambar di samping deskripsi)
                        </label>
                        <input type="file" name="hero_image"
                               class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#295A60] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a]">
                        <p class="text-xs text-gray-500 mt-1">
                            Format: JPG/PNG, maks 2MB.
                        </p>
                    </div>

                    <div>
                        <p class="block text-sm font-semibold text-gray-700 mb-2">
                            Preview Hero Image Saat Ini
                        </p>
                        @php
                            $hero = ($profile && $profile->hero_image)
                                ? Storage::url($profile->hero_image)
                                : 'https://images.unsplash.com/photo-1562774053-701939374585?w=600&q=80&auto=format&fit=crop';
                        @endphp
                        <img src="{{ $hero }}" alt="Hero Image" class="rounded-lg shadow-sm w-full h-44 object-cover">
                    </div>
                </div>
            </div>
        </div>

        {{-- Visi, Misi, Tujuan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Visi, Misi, & Tujuan</h2>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Visi</label>
                    <textarea name="vision" rows="3"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                              placeholder="Masukkan visi jurusan...">{{ old('vision', optional($profile)->vision) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Misi</label>
                    <textarea name="mission" rows="4"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                              placeholder="Masukkan misi jurusan...">{{ old('mission', optional($profile)->mission) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan</label>
                    <textarea name="goal" rows="4"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                              placeholder="Masukkan tujuan jurusan...">{{ old('goal', optional($profile)->goal) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Prospek Lulusan - Judul & Subjudul --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Prospek Lulusan (Judul Section)</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section</label>
                    <input type="text" name="prospects_title"
                           value="{{ old('prospects_title', optional($profile)->prospects_title ?? 'Prospek Lulusan') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Subjudul</label>
                    <input type="text" name="prospects_subtitle"
                           value="{{ old('prospects_subtitle', optional($profile)->prospects_subtitle ?? 'Lulusan PPLG memiliki prospek karir beragam di berbagai bidang industri teknologi terdepan.') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                </div>
            </div>
        </div>

        {{-- Staf - Judul & Subjudul (DI FORM) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">Staf Pengajar & Tenaga Kependidikan</h2>
                    <p class="text-xs text-teal-100 mt-1">
                        Judul & subjudul ini muncul di halaman /profile
                    </p>
                </div>

                <a href="{{ route('admin.staffs.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#295A60] text-xs rounded-lg hover:bg-gray-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Staf
                </a>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section</label>
                        <input type="text" name="staff_title"
                               value="{{ old('staff_title', optional($profile)->staff_title ?? 'Staf Pengajar & Tenaga Kependidikan') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subjudul</label>
                        <input type="text" name="staff_subtitle"
                               value="{{ old('staff_subtitle', optional($profile)->staff_subtitle ?? 'Kenali tim yang berdedikasi di Jurusan PPLG') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>
                </div>

                <div class="text-xs text-gray-500">
                    Data staf dikelola di bawah (di luar form ini), jadi tombol Simpan Perubahan hanya menyimpan profil.
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-xs text-gray-500">
                Pastikan isi profil jelas dan mudah dipahami calon siswa & orang tua.
            </p>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profile.index') }}"
                   class="px-6 py-2.5 border-2 border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-2.5 bg-[#295A60] text-white rounded-lg font-medium hover:bg-[#1f454a] transition-colors shadow-sm hover:shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- ============================
         LIST STAFF (DI LUAR FORM!)
         ============================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Staf Saat Ini</h3>
                <p class="text-xs text-gray-500 mt-1">Edit/Hapus staf tidak akan mengganggu tombol Simpan Perubahan.</p>
            </div>

            <a href="{{ route('admin.staffs.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-xs rounded-lg hover:bg-[#1f454a] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4" />
                </svg>
                Tambah Staf
            </a>
        </div>

        <div class="p-6">
            @if($staffs->count())
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach($staffs as $staff)
                        <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                            <div class="h-28 bg-gray-100">
                                @if($staff->photo)
                                    <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-400 to-teal-600">
                                        <span class="text-white text-3xl font-bold">
                                            {{ strtoupper(substr($staff->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 space-y-1">
                                <h4 class="text-sm font-semibold text-gray-800">{{ $staff->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $staff->position ?? 'Tenaga Pendidik' }}</p>

                                <div class="flex items-center justify-end gap-2 pt-1">
                                    <a href="{{ route('admin.staffs.edit', $staff) }}"
                                       class="text-xs px-2.5 py-1 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.staffs.destroy', $staff) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus staf ini?')" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs px-2.5 py-1 rounded-lg border border-red-300 text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-gray-500 mb-3">
                    Belum ada data staf. Di bawah ini adalah contoh dummy yang tampil di halaman profil jika data belum ada.
                </p>

                <div class="grid md:grid-cols-3 gap-4 opacity-70">
                    @foreach($defaultStaff as $s)
                        <div class="border border-dashed border-gray-300 rounded-xl overflow-hidden">
                            <div class="w-full h-28 flex items-center justify-center bg-gradient-to-br from-slate-300 to-slate-400">
                                <span class="text-white text-3xl font-bold">
                                    {{ strtoupper(substr($s['name'], 0, 1)) }}
                                </span>
                            </div>
                            <div class="p-3 text-center">
                                <h4 class="text-sm font-semibold text-gray-700">{{ $s['name'] }}</h4>
                                <p class="text-xs text-gray-500">{{ $s['position'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Preview realtime script --}}
<script>
    (function () {
        const ta = document.getElementById('about-textarea');
        const pv = document.getElementById('about-preview');
        if (!ta || !pv) return;

        const sync = () => { pv.textContent = ta.value || ''; };
        ta.addEventListener('input', sync);
        ta.addEventListener('change', sync);
        sync();
    })();
</script>

@endsection
