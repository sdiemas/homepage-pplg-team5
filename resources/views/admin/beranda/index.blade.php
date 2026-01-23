@extends('admin.layouts.app')

@section('title', 'Kelola Beranda - PPLG')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Flash message (simple seperti profile index) --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Header (samakan gaya dengan admin profile index) --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Beranda</h1>
            <p class="text-sm text-gray-600 mt-1">
                Atur konten yang tampil di halaman beranda website
            </p>
        </div>

        <a href="{{ route('admin.beranda.edit', $beranda->id) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-sm rounded-lg hover:bg-[#1f454a] transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Beranda
        </a>
    </div>

    {{-- Card: Petunjuk singkat --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Panduan Singkat</h2>
        <p class="text-sm text-gray-700 leading-relaxed">
            Halaman ini dibuat lebih ringkas. Untuk mengubah konten yang tampil di beranda
            (judul, subjudul, dan gambar hero), silakan klik tombol <span class="font-semibold">Edit Beranda</span>.
        </p>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Yang bisa diubah</div>
                <div class="text-sm text-gray-700 leading-relaxed">
                    Hero Title, Hero Subtitle, dan Hero Image.
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Cek tampilan public</div>
                <div class="text-sm text-gray-700 leading-relaxed">
                    Setelah update, cek hasilnya di halaman beranda public.
                </div>
                <div class="mt-3">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg text-xs text-gray-700 hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M14 3h7v7m0-7L10 14m-4 7h12a2 2 0 002-2V9" />
                        </svg>
                        Lihat Beranda Public
                    </a>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Catatan</div>
                <div class="text-sm text-gray-700 leading-relaxed">
                    Ringkasan di bawah hanya informasi singkat untuk memastikan konten sudah terisi.
                </div>
            </div>
        </div>
    </div>

    {{-- Card: Ringkasan konten (tanpa status) --}}
    @php
        $title = $beranda->hero_title ?? null;
        $subtitle = $beranda->hero_subtitle ?? null;
        $hasHeroImage = (bool) ($beranda->hero_image ?? null);
        $updatedAt = optional($beranda->updated_at);
    @endphp

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Ringkasan Beranda</h2>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Hero Title</div>
                <div class="text-sm font-semibold text-gray-800">
                    {{ $title ? \Illuminate\Support\Str::limit($title, 60) : 'Belum diisi' }}
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Hero Subtitle</div>
                <div class="text-sm text-gray-700">
                    {{ $subtitle ? \Illuminate\Support\Str::limit($subtitle, 80) : 'Belum diisi' }}
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs text-gray-500 mb-1">Hero Image</div>
                    <div class="text-sm font-semibold text-gray-800">
                        {{ $hasHeroImage ? 'Sudah ada' : 'Belum ada' }}
                    </div>
                    <div class="text-xs text-gray-500 mt-2">
                        <span class="font-medium">Terakhir diperbarui:</span>
                        {{ $updatedAt ? $updatedAt->format('d M Y H:i') : '-' }}
                    </div>
                </div>

                @if($hasHeroImage)
                    <img src="{{ Storage::url($beranda->hero_image) }}"
                         alt="hero"
                         class="h-16 w-24 object-cover rounded-md border">
                @endif
            </div>
        </div>

        <div class="flex items-center justify-between pt-2">
            <p class="text-xs text-gray-500">
                Untuk detail lengkap, silakan buka halaman edit.
            </p>

            <a href="{{ route('admin.beranda.edit', $beranda->id) }}"
               class="px-6 py-2.5 bg-[#295A60] text-white text-sm rounded-lg hover:bg-[#1f454a] transition-all">
                Edit Sekarang
            </a>
        </div>
    </div>

    {{-- Alert overlay (tetap kamu punya, kalau ada yang masih pakai) --}}
    @if(session('error'))
        <div class="fixed top-20 right-8 z-50 animate-fade-in">
            <div class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.3s ease; }
</style>
@endpush

@push('scripts')
<script>
    setTimeout(() => {
        document.querySelectorAll('.animate-fade-in').forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>
@endpush
