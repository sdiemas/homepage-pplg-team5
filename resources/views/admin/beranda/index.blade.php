@extends('admin.layouts.app')

@section('title', 'Kelola Beranda - PPLG')

@section('content')
<div class="p-8">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Beranda</h1>
        <p class="text-sm text-gray-500 mt-1">Atur konten halaman beranda website</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex-1">
            <div class="text-xs font-semibold text-emerald-700 bg-emerald-50 inline-flex items-center px-3 py-1 rounded-full mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                Konten Beranda Aktif
            </div>

            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                {{ $beranda->hero_title ?? 'Selamat Datang di Jurusan Pengembangan Perangkat Lunak dan Gim' }}
            </h2>
            <p class="text-sm text-gray-600 mb-3">
                {{ \Illuminate\Support\Str::limit($beranda->hero_subtitle ?? 'Membentuk masa depan teknologi melalui inovasi, dan pendidikan berkualitas.', 140) }}
            </p>

            <div class="text-xs text-gray-500">
                <div><span class="font-medium">Terakhir diperbarui:</span> {{ optional($beranda->updated_at)->format('d M Y H:i') }}</div>
                <div class="mt-1">
                    <span class="font-medium">Status:</span>
                    @if($beranda->is_active)
                        <span class="inline-flex px-2 py-0.5 text-[11px] font-semibold text-green-700 bg-green-100 rounded-full ml-1">Aktif</span>
                    @else
                        <span class="inline-flex px-2 py-0.5 text-[11px] font-semibold text-gray-700 bg-gray-100 rounded-full ml-1">Tidak Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="w-full md:w-auto flex flex-col items-start md:items-end gap-3">
            @if($beranda->hero_image)
                <div class="mb-2">
                    <div class="text-xs text-gray-500 mb-1 text-right md:text-left">Preview Hero</div>
                    <img src="{{ Storage::url($beranda->hero_image) }}" alt="hero" class="h-24 w-40 object-cover rounded-md border">
                </div>
            @endif

            <a href="{{ route('admin.beranda.edit', $beranda->id) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#295A60] text-white rounded-lg hover:bg-[#1f454a] transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Konten Beranda</span>
            </a>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="fixed top-20 right-8 z-50 animate-fade-in">
            <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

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
