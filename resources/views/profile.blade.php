@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'Profil Jurusan - PPLG')

@section('content')

<style>
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .scroll-animate {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }

    .scroll-animate.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

{{-- PROFIL JURUSAN SECTION WITH IMAGE --}}
<section class="mb-16 scroll-animate">
    <h1 class="text-3xl md:text-4xl font-bold text-center mb-8 text-gray-800">Profil Jurusan</h1>

    <div class="rounded-3 p-4 p-lg-5 transition-all duration-500 hover:shadow-2xl" style="background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="h-100 d-flex align-items-center">
                    @if($profile && $profile->about)
                        <div class="text-gray-800 text-justify" style="font-size: 15px; line-height: 1.8;">
                            {!! $profile->about !!}
                        </div>
                    @else
                        <p class="text-gray-800 text-justify mb-0" style="font-size: 15px; line-height: 1.8;">
                            Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan disiplin ilmu komputer dengan
                            kreativitas industri kreatif untuk mencetak solusi digital yang inovatif dan relevan dengan
                            kebutuhan dunia kerja masa kini.
                        </p>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                @php
                    $profileImage = ($profile && $profile->hero_image)
                        ? Storage::url($profile->hero_image)
                        : 'https://images.unsplash.com/photo-1562774053-701939374585?w=800&q=80&auto=format&fit=crop';
                @endphp
                <img src="{{ $profileImage }}" alt="Profile Image" 
                     class="w-100 rounded-3 shadow-lg h-100 transition-all duration-700 hover:scale-105 hover:shadow-2xl" 
                     style="object-fit: cover; min-height: 350px;">
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI TUJUAN --}}
<section class="mb-16 scroll-animate">
    <div class="rounded-2xl p-6 md:p-10" style="background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);">
        <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-gray-800">Visi, Misi, & Tujuan</h2>

        <div class="row g-4">
            {{-- VISI --}}
            <div class="col-lg-4">
                <div class="border-l-4 border-orange-accent bg-gray-50 rounded-lg p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 m-0">Visi</h3>
                    </div>
                    <p class="text-gray-700 text-sm leading-relaxed m-0">
                        {{ $profile?->vision ?? 'Menjadi jurusan unggulan dalam pengembangan perangkat lunak dan gim yang berkarakter, kompeten, dan berdaya saing global.' }}
                    </p>
                </div>
            </div>

            {{-- MISI --}}
            <div class="col-lg-4">
                <div class="border-l-4 border-orange-accent bg-gray-50 rounded-lg p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 m-0">Misi</h3>
                    </div>
                    <p class="text-gray-700 text-sm leading-relaxed m-0">
                        {{ $profile?->mission ?? 'Menyelenggarakan pendidikan berkualitas, membangun budaya riset terapan, serta menjalin kerja sama dengan industri untuk menghasilkan lulusan yang siap kerja dan berjiwa wirausaha.' }}
                    </p>
                </div>
            </div>

            {{-- TUJUAN --}}
            <div class="col-lg-4">
                <div class="border-l-4 border-orange-accent bg-gray-50 rounded-lg p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 m-0">Tujuan</h3>
                    </div>
                    <p class="text-gray-700 text-sm leading-relaxed m-0">
                        {{ $profile?->goal ?? 'Menghasilkan lulusan yang berintegritas, adaptif terhadap perkembangan teknologi, dan mampu berkontribusi nyata di dunia industri maupun masyarakat.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROJECT SISWA BANNER (LINK KE HOME#proyek) --}}
<section class="mb-16 scroll-animate">
    <a href="{{ route('home') }}#proyek" class="no-underline">
        @php
            $bgProject = ($profile && $profile->project_background_image)
                ? Storage::url($profile->project_background_image)
                : 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1200&q=60&auto=format&fit=crop';
        @endphp
        <div class="rounded-2xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:scale-105 group" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); position: relative; min-height: 200px;">
            <div class="p-8 md:p-12 text-center text-white relative z-10">
                <h2 class="text-3xl md:text-4xl font-extrabold m-0 transition-all duration-500 group-hover:scale-110" style="text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                    {{ $profile?->project_title ?? 'PROJECT SISWA' }}
                </h2>
                @if($profile && $profile->project_subtitle)
                    <p class="mt-3 text-sm md:text-base text-gray-100 m-0 transition-all duration-500 group-hover:translate-y-1">
                        {{ $profile->project_subtitle }}
                    </p>
                @else
                    <p class="mt-3 text-sm md:text-base text-gray-100 m-0 transition-all duration-500 group-hover:translate-y-1">
                        Jelajahi berbagai karya inovatif yang dikembangkan oleh peserta didik PPLG.
                    </p>
                @endif
            </div>
            <div class="transition-all duration-700 group-hover:opacity-25" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0;
                        background: url('{{ $bgProject }}') center/cover;
                        opacity: 0.15;">
            </div>
        </div>
    </a>
</section>

{{-- PROSPEK LULUSAN --}}
<section class="mb-16 scroll-animate">
    <div class="text-center mb-6">
        <h2 class="text-2xl md:text-3xl font-bold mb-3 text-gray-800">
            {{ $profile?->prospects_title ?? 'Prospek Lulusan' }}
        </h2>
        <p class="text-gray-600 m-0">
            {{ $profile?->prospects_subtitle ?? 'Lulusan PPLG memiliki prospek karir beragam di berbagai bidang industri teknologi terdepan.' }}
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        @foreach(($prospects ?? []) as $index => $item)
            <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="d-flex align-items-stretch rounded-4 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-xl group" style="overflow: hidden; height: 70px;">
                    <div class="d-flex align-items-center justify-content-center transition-all duration-500 group-hover:scale-110" style="background: linear-gradient(135deg, #FB923C 0%, #F97316 100%); width: 70px; flex-shrink: 0;">
                        <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="d-flex align-items-center px-4 text-white fw-semibold flex-grow-1 transition-all duration-500 group-hover:px-5" style="background: linear-gradient(135deg, #295A60 0%, #0F766E 100%);">
                        {{ $item }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- STAF PENGAJAR --}}
<section class="mb-16 scroll-animate">
    <div class="text-center mb-8">
        <h2 class="text-2xl md:text-3xl font-bold mb-2 text-gray-800">
            {{ $profile?->staff_title ?? 'Staf Pengajar & Tenaga Kependidikan' }}
        </h2>
        <p class="text-gray-600 m-0">
            {{ $profile?->staff_subtitle ?? 'Kenali tim yang berdedikasi di Jurusan PPLG.' }}
        </p>
    </div>

    <div class="row g-4">
        @forelse($staffs ?? [] as $index => $staff)
            <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $index * 0.1 }}s;">
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-200 transition-all duration-500 hover:shadow-2xl hover:-translate-y-3 hover:border-teal-400 group">
                    @if($staff->photo)
                        <div class="overflow-hidden">
                            <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" 
                                 class="w-full transition-transform duration-700 group-hover:scale-110" 
                                 style="height: 300px; object-fit: cover;">
                        </div>
                    @else
                        <div class="w-full bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center transition-all duration-500 group-hover:from-teal-500 group-hover:to-teal-700" style="height: 300px;">
                            <span class="text-white text-6xl font-bold transition-transform duration-500 group-hover:scale-125 group-hover:rotate-12">{{ substr($staff->name, 0, 1) }}</span>
                        </div>
                    @endif

                    <div class="p-5 text-center transition-all duration-300 group-hover:bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-800 m-0 mb-1 transition-colors duration-300 group-hover:text-teal-600">{{ $staff->name }}</h3>
                        <p class="text-sm text-gray-600 m-0">{{ $staff->position ?? 'Guru' }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12 text-center text-gray-500">
                Belum ada data staf. Silakan tambahkan dari halaman admin.
            </div>
        @endforelse
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const animateElements = document.querySelectorAll('.scroll-animate');

        function checkVisibility() {
            animateElements.forEach(element => {
                const rect = element.getBoundingClientRect();
                const windowHeight = window.innerHeight || document.documentElement.clientHeight;

                if (rect.top <= windowHeight * 0.85 && rect.bottom >= 0) {
                    element.classList.add('visible');
                }
            });
        }

        window.addEventListener('scroll', checkVisibility);
        checkVisibility();
    });
</script>

@endsection