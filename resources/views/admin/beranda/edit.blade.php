@extends('admin.layouts.app')

@section('title', 'Edit Beranda - PPLG')

@section('content')
<div class="p-6 max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Beranda</h1>
            <p class="text-sm text-gray-600 mt-1">Perbarui konten halaman beranda</p>
        </div>
        <a href="{{ route('admin.beranda.index') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.beranda.update', $beranda->id) }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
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

        <!-- Basic Information Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Informasi Dasar</h2>
            </div>
            <div class="p-6 space-y-5">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Judul Singkat
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all" 
                           value="{{ old('title', $beranda->title ?? '') }}" 
                           placeholder="Jurusan Pengembangan Perangkat Lunak dan Gim">
                    <p class="text-xs text-gray-500 mt-1.5">
                        Judul singkat yang tampil di <strong>navbar (teks di samping logo)</strong>.
                    </p>
                </div>

                <!-- Active Status -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', $beranda->is_active ?? false) ? 'checked' : '' }} 
                               class="h-5 w-5 text-[#295A60] rounded focus:ring-2 focus:ring-[#295A60]">
                        <div>
                            <span class="text-sm font-medium text-gray-900">Tandai sebagai konten beranda aktif</span>
                            <p class="text-xs text-gray-500">Konten ini akan ditampilkan di halaman utama</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Hero Section Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Hero Section</h2>
            </div>
            <div class="p-6 space-y-5">
                <!-- Hero Title & Subtitle -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hero Title</label>
                        <input type="text" 
                               name="hero_title" 
                               value="{{ old('hero_title', $beranda->hero_title ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                               placeholder="Masukkan judul hero">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hero Subtitle</label>
                        <input type="text" 
                               name="hero_subtitle" 
                               value="{{ old('hero_subtitle', $beranda->hero_subtitle ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                               placeholder="Masukkan subjudul hero">
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="border-t pt-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Hero Image</label>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-[#295A60] transition-colors">
                                <input type="file" 
                                       name="hero_image" 
                                       accept="image/*" 
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a] file:cursor-pointer cursor-pointer">
                                <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF (Maksimal 5MB)</p>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="text-xs font-medium text-gray-700 mb-2">Preview</div>
                            @if($beranda->hero_image)
                                <img id="heroPreview" 
                                     src="{{ Storage::url($beranda->hero_image) }}" 
                                     alt="hero preview" 
                                     class="h-32 w-56 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                            @else
                                <img id="heroPreview" 
                                     src="{{ asset('image/heroimage.png') }}" 
                                     alt="hero preview" 
                                     class="h-32 w-56 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Section Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Tentang Kami</h2>
            </div>
            <div class="p-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="about" 
                          rows="8" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all font-mono text-sm"
                          placeholder="Masukkan deskripsi tentang jurusan...">{{ old('about', $beranda->about ?? '') }}</textarea>
                <p class="text-xs text-gray-500 mt-2">HTML diperbolehkan. Server-side sanitasi direkomendasikan untuk keamanan.</p>
            </div>
        </div>

        <!-- Footer Information Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Informasi Footer</h2>
            </div>
            <div class="p-6 space-y-5">
                <!-- Contact Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <textarea name="footer_address" 
                                  rows="3" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all resize-none"
                                  placeholder="Jl. Contoh No. 123">{{ old('footer_address', $beranda->footer_address ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="footer_email" 
                               value="{{ old('footer_email', $beranda->footer_email ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                               placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
                        <input type="text" 
                               name="footer_phone" 
                               value="{{ old('footer_phone', $beranda->footer_phone ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                               placeholder="(021) 1234-5678">
                    </div>
                </div>

                <!-- Social Media -->
                <div class="border-t pt-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Media Sosial</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                                Instagram
                            </label>
                            <input type="text" 
                                   name="socials[instagram]" 
                                   value="{{ old('socials.instagram', $beranda->socials['instagram'] ?? '') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                                   placeholder="@username">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/>
                                </svg>
                                TikTok
                            </label>
                            <input type="text" 
                                   name="socials[tiktok]" 
                                   value="{{ old('socials.tiktok', $beranda->socials['tiktok'] ?? '') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                                   placeholder="@username">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                                YouTube
                            </label>
                            <input type="text" 
                                   name="socials[youtube]" 
                                   value="{{ old('socials.youtube', $beranda->socials['youtube'] ?? '') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all"
                                   placeholder="channel name">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logos Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Logo & Branding</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Logo Navbar -->
                    <div class="border border-gray-200 rounded-lg p-5 bg-gray-50">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Logo Navbar</label>
                        <input type="file" 
                               name="logo_navbar" 
                               accept="image/*" 
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a] file:cursor-pointer cursor-pointer">
                        @if($beranda->logo_navbar)
                            <div class="mt-4 p-4 bg-white rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-500 mb-2">Preview saat ini:</p>
                                <img src="{{ Storage::url($beranda->logo_navbar) }}" 
                                     alt="logo navbar" 
                                     class="h-16 object-contain">
                            </div>
                        @endif
                    </div>

                    <!-- Logo Footer -->
                    <div class="border border-gray-200 rounded-lg p-5 bg-gray-50">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Logo Footer</label>
                        <input type="file" 
                               name="logo_footer" 
                               accept="image/*" 
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a] file:cursor-pointer cursor-pointer">
                        @if($beranda->logo_footer)
                            <div class="mt-4 p-4 bg-white rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-500 mb-2">Preview saat ini:</p>
                                <img src="{{ Storage::url($beranda->logo_footer) }}" 
                                     alt="logo footer" 
                                     class="h-20 object-contain">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">
                <span class="text-red-500">*</span> Wajib diisi
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.beranda.index') }}" 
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
</div>
@endsection

@push('scripts')
<script>
    // Preview hero image
    const heroInput = document.querySelector('input[name="hero_image"]');
    const heroPreview = document.getElementById('heroPreview');
    
    if (heroInput && heroPreview) {
        heroInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar!');
                return;
            }
            
            // Check file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB!');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(ev) {
                heroPreview.src = ev.target.result;
                heroPreview.classList.add('ring-2', 'ring-[#295A60]');
            }
            reader.readAsDataURL(file);
        });
    }
</script>
@endpush
