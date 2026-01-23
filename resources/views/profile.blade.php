@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Profil Jurusan - PPLG')

@section('content')

<style>
    @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    @keyframes slideInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }

    .scroll-animate {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .scroll-animate.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .staff-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        display: block;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .staff-img {
            height: 250px;
        }
        
        .vmt-card {
            padding: 1.25rem !important;
        }
        
        .vmt-icon-wrapper {
            width: 2.5rem !important;
            height: 2.5rem !important;
        }
        
        .vmt-icon-wrapper svg {
            width: 1.25rem !important;
            height: 1.25rem !important;
        }
        
        .profile-image {
            min-height: 250px !important;
            max-height: 300px !important;
        }
        
        .project-section {
            height: 250px !important;
            padding: 2rem 1.5rem !important;
        }
        
        .project-title {
            font-size: 1.5rem !important;
        }
        
        .project-subtitle {
            font-size: 0.875rem !important;
        }
    }

    @media (max-width: 576px) {
        .staff-img {
            height: 220px;
        }
        
        .profile-image {
            min-height: 200px !important;
        }
        
        .project-section {
            height: 220px !important;
            padding: 1.5rem 1rem !important;
        }
        
        .project-title {
            font-size: 1.25rem !important;
        }
    }
</style>

{{-- Profil --}}
<section class="mb-16 scroll-animate">
    <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-center mb-6 md:mb-8 text-gray-800">Profil Jurusan</h1>

    <div class="p-0">
        <div class="row g-3 g-md-4 align-items-stretch">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="h-100 d-flex align-items-center">
                    @if($profile && $profile->about)
                        @php
                            $about = (string) $profile->about;
                            $hasHtml = $about !== strip_tags($about);
                        @endphp

                        <div class="text-gray-800 text-justify" style="font-size: 14px; line-height: 1.7;">
                            @if($hasHtml)
                                {!! $about !!}
                            @else
                                {!! nl2br(e($about)) !!}
                            @endif
                        </div>
                    @else
                        <p class="text-gray-800 text-justify mb-0" style="font-size: 14px; line-height: 1.7;">
                            Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan disiplin ilmu komputer dengan
                            kreativitas industri kreatif untuk mencetak solusi digital yang inovatif dan relevan dengan
                            kebutuhan dunia kerja masa kini.
                        </p>
                    @endif
                </div>
            </div>

            <div class="col-lg-6 order-1 order-lg-2">
                @php
                    $profileImage = ($profile && $profile->hero_image)
                        ? (Str::startsWith($profile->hero_image, ['http://', 'https://'])
                            ? $profile->hero_image
                            : Storage::url($profile->hero_image))
                        : 'https://images.unsplash.com/photo-1562774053-701939374585?w=800&q=80&auto=format&fit=crop';
                @endphp

                <img src="{{ $profileImage }}" alt="Profile Image"
                     class="profile-image w-100 rounded-3 shadow-lg h-100 transition-all duration-700 hover:scale-105 hover:shadow-2xl"
                     style="object-fit: cover; min-height: 350px;">
            </div>
        </div>
    </div>
</section>

{{-- Visi Misi Tujuan --}}
<section class="mb-16 scroll-animate">
    <div class="rounded-2xl p-4 p-md-6 p-lg-10" style="background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);">
        <h2 class="text-xl md:text-2xl lg:text-3xl font-bold text-center mb-6 md:mb-8 text-gray-800">Visi, Misi, & Tujuan</h2>

        <div class="row g-3 g-md-4">
            <div class="col-lg-4">
                <div class="vmt-card border-l-4 border-orange-accent bg-gray-50 rounded-lg p-4 md:p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-2 gap-md-3 mb-3 mb-md-4">
                        <div class="vmt-icon-wrapper w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 m-0">Visi</h3>
                    </div>
                    <p class="text-gray-700 text-xs md:text-sm leading-relaxed m-0">
                        {{ $profile?->vision ?? 'Menjadi jurusan unggulan dalam pengembangan perangkat lunak dan gim yang berkarakter, kompeten, dan berdaya saing global.' }}
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="vmt-card border-l-4 border-orange-accent bg-gray-50 rounded-lg p-4 md:p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-2 gap-md-3 mb-3 mb-md-4">
                        <div class="vmt-icon-wrapper w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 m-0">Misi</h3>
                    </div>
                    <p class="text-gray-700 text-xs md:text-sm leading-relaxed m-0">
                        {{ $profile?->mission ?? 'Menyelenggarakan pendidikan berkualitas, membangun budaya riset terapan, serta menjalin kerja sama dengan industri untuk menghasilkan lulusan yang siap kerja dan berjiwa wirausaha.' }}
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="vmt-card border-l-4 border-orange-accent bg-gray-50 rounded-lg p-4 md:p-5 h-full transition-all duration-500 hover:shadow-xl hover:-translate-y-2 hover:bg-white group">
                    <div class="flex items-center gap-2 gap-md-3 mb-3 mb-md-4">
                        <div class="vmt-icon-wrapper w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center shadow-sm transition-all duration-500 group-hover:scale-110 group-hover:rotate-12" style="background: #155B625C;">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 m-0">Tujuan</h3>
                    </div>
                    <p class="text-gray-700 text-xs md:text-sm leading-relaxed m-0">
                        {{ $profile?->goal ?? 'Menghasilkan lulusan yang berintegritas, adaptif terhadap perkembangan teknologi, dan mampu berkontribusi nyata di dunia industri maupun masyarakat.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Proyek --}}
<section class="mb-16 scroll-animate">
    <a href="{{ route('proyek.index') }}" class="no-underline">
        @php
            $bgProject = ($profile && $profile->project_background_image)
                ? (Str::startsWith($profile->project_background_image, ['http://', 'https://'])
                    ? $profile->project_background_image
                    : Storage::url($profile->project_background_image))
                : 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1200&q=60&auto=format&fit=crop';
        @endphp

        <div class="project-section overflow-hidden transition-all duration-500 hover:shadow-2xl hover:scale-[1.01] group"
             style="
                width: 100%;
                height: 321px;
                border-radius: 10px;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                position: relative;
             ">

            <div class="p-6 p-md-8 p-lg-12 text-center text-white relative z-10 h-100 d-flex flex-column justify-content-center">
                <h2 class="project-title text-2xl md:text-3xl lg:text-4xl font-extrabold m-0 transition-all duration-500 group-hover:scale-110"
                    style="text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                    {{ $profile?->project_title ?? 'PROYEK SISWA' }}
                </h2>

                @if($profile && $profile->project_subtitle)
                    <p class="project-subtitle mt-2 mt-md-3 text-xs md:text-sm lg:text-base text-gray-100 m-0 transition-all duration-500 group-hover:translate-y-1">
                        {{ $profile->project_subtitle }}
                    </p>
                @else
                    <p class="project-subtitle mt-2 mt-md-3 text-xs md:text-sm lg:text-base text-gray-100 m-0 transition-all duration-500 group-hover:translate-y-1">
                        Jelajahi berbagai karya inovatif yang dikembangkan oleh peserta didik PPLG.
                    </p>
                @endif
            </div>

            <div class="transition-all duration-700 group-hover:opacity-25"
                 style="
                    position:absolute;
                    inset:0;
                    background:url('{{ $bgProject }}') center/cover;
                    opacity:0.25;
                 "></div>

            <div style="position:absolute; inset:0; background: rgba(0,0,0,0.45);"></div>
        </div>
    </a>
</section>

{{-- Prospek --}}
<section class="mb-16 scroll-animate">
    <div class="text-center mb-5 mb-md-6">
        <h2 class="text-xl md:text-2xl lg:text-3xl font-bold mb-2 mb-md-3 text-gray-800">
            {{ $profile?->prospects_title ?? 'Prospek Lulusan' }}
        </h2>
        <p class="text-gray-600 m-0 text-sm md:text-base px-3">
            {{ $profile?->prospects_subtitle ?? 'Lulusan PPLG memiliki prospek karir beragam di berbagai bidang industri teknologi terdepan.' }}
        </p>
    </div>

    <div class="row g-3 g-md-4 justify-content-center">
        @foreach(($prospects ?? []) as $index => $item)
            @php
                $label = strtolower(trim($item));
                $icon = 'default';

                if (str_contains($label, 'software')) $icon = 'code';
                elseif (str_contains($label, 'game')) $icon = 'game';
                elseif (str_contains($label, 'ui') || str_contains($label, 'ux') || str_contains($label, 'designer')) $icon = 'design';
                elseif (str_contains($label, 'data')) $icon = 'chart';
                elseif (str_contains($label, 'cyber') || str_contains($label, 'security')) $icon = 'shield';
                elseif (str_contains($label, 'consultant')) $icon = 'consultant';
            @endphp

            <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="d-flex align-items-stretch rounded-4 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-xl group"
                     style="overflow: hidden; height: 70px;">
                    <div class="d-flex align-items-center justify-content-center transition-all duration-500 group-hover:scale-110"
                         style="background: linear-gradient(135deg, #FB923C 0%, #F97316 100%); width: 70px; flex-shrink: 0;">
                        @if($icon === 'code')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 9l-4 3 4 3"/><path d="M16 9l4 3-4 3"/><path d="M14 7l-4 10"/>
                            </svg>
                        @elseif($icon === 'game')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 9h10a4 4 0 0 1 4 4l1 4a2 2 0 0 1-2 2h-2l-2-2H10l-2 2H6a2 2 0 0 1-2-2l1-4a4 4 0 0 1 4-4z"/>
                                <path d="M8 13h3"/><path d="M9.5 11.5v3"/><path d="M16.5 12h0"/><path d="M18 13.5h0"/>
                            </svg>
                        @elseif($icon === 'design')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3a9 9 0 1 0 0 18h1.2a2.3 2.3 0 0 0 0-4.6H12a2 2 0 0 1 0-4h2.2A4.8 4.8 0 0 0 12 3z"/>
                                <path d="M7.5 10.5h0"/><path d="M10 8.5h0"/><path d="M14 8.5h0"/><path d="M16.5 10.5h0"/>
                            </svg>
                        @elseif($icon === 'chart')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 17V11"/><path d="M12 17V7"/><path d="M16 17v-4"/>
                            </svg>
                        @elseif($icon === 'shield')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l7 4v6c0 5-3.5 8.5-7 9-3.5-.5-7-4-7-9V7l7-4z"/><path d="M9 12l2 2 4-5"/>
                            </svg>
                        @elseif($icon === 'consultant')
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4z"/><path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                        @else
                            <svg class="text-white transition-transform duration-500 group-hover:rotate-12" width="28" height="28" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        @endif
                    </div>

                    <div class="d-flex align-items-center px-4 text-white fw-semibold flex-grow-1 transition-all duration-500 group-hover:px-5"
                         style="background: linear-gradient(135deg, #295A60 0%, #0F766E 100%);">
                        {{ $item }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Staf --}}
<section class="mb-16 scroll-animate">
    <div class="text-center mb-6 mb-md-8">
        <h2 class="text-xl md:text-2xl lg:text-3xl font-bold mb-2 text-gray-800">
            {{ $profile?->staff_title ?? 'Staf Pengajar & Tenaga Kependidikan' }}
        </h2>
        <p class="text-gray-600 m-0 text-sm md:text-base px-3">
            {{ $profile?->staff_subtitle ?? 'Kenali tim yang berdedikasi di Jurusan PPLG.' }}
        </p>
    </div>

    <div class="row g-3 g-md-4">
        @forelse($staffs ?? [] as $index => $staff)
            <div class="col-lg-4 col-md-6 scroll-animate" style="animation-delay: {{ $index * 0.1 }}s;">
                <article class="transition-all duration-500 hover:-translate-y-3 group">
                    @if($staff->photo)
                        <div class="rounded-2xl overflow-hidden shadow-sm transition-all duration-500 group-hover:shadow-2xl">
                            <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}"
                                 class="staff-img transition-transform duration-700 group-hover:scale-110">
                        </div>
                    @else
                        <div class="rounded-2xl overflow-hidden shadow-sm transition-all duration-500 group-hover:shadow-2xl d-flex align-items-center justify-content-center"
                             style="height:300px; background: linear-gradient(135deg, #34d399 0%, #0f766e 100%);">
                            <span class="text-white font-bold transition-transform duration-500 group-hover:scale-125 group-hover:rotate-12"
                                  style="font-size: 3rem;">
                                {{ substr($staff->name, 0, 1) }}
                            </span>
                        </div>
                    @endif

                    <div class="pt-3 px-1">
                        <h3 class="text-sm md:text-base font-bold text-gray-800 m-0 mb-1 transition-colors duration-300 group-hover:text-teal-600">
                            {{ $staff->name }}
                        </h3>
                        <p class="text-xs md:text-sm text-gray-600 m-0">{{ $staff->position ?? 'Guru' }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12 text-center text-gray-500 text-sm">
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