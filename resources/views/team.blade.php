@extends('layouts.public')

@section('title', 'Meet Our Team | NutriGen')

@push('styles')
<style>
    @keyframes float {
        0% { transform: translateY(0px) translateX(0px); }
        50% { transform: translateY(-20px) translateX(10px); }
        100% { transform: translateY(0px) translateX(0px); }
    }
    .float-anim {
        animation: float 6s ease-in-out infinite;
    }
    .float-anim-delayed {
        animation: float 8s ease-in-out infinite;
        animation-delay: 2s;
    }
</style>
@endpush

@section('content')

    {{-- SECTION 1: HERO (Clean, airy, with massive vibrant gradient shape like the reference) --}}
    <section class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden bg-white">
        {{-- Subtle dot pattern --}}
        <div class="absolute inset-0 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:24px_24px] opacity-50 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 flex flex-col lg:flex-row items-center">
            
            {{-- Left Content --}}
            <div class="w-full lg:w-1/2 max-w-2xl lg:pr-12">
                <div class="inline-flex items-center gap-2 px-5 py-2 bg-white/80 backdrop-blur-md border border-slate-200/60 rounded-full text-slate-700 text-sm font-bold shadow-sm mb-8" data-aos="fade-up">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Project Akhir Praktikum Laravel • UAS Pemrograman Web
                </div>
                
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-slate-900 tracking-tight leading-[1.1] mb-6" data-aos="fade-up" data-aos-delay="100">
                    New Generation Of <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-cyan-500">Healthcare Builders</span>
                </h1>
                
                <p class="text-lg text-slate-500 font-medium leading-relaxed mb-10 max-w-xl" data-aos="fade-up" data-aos-delay="200">
                    Lima mahasiswa Program Studi Teknologi Informasi UIN Ar-Raniry Banda Aceh, berkolaborasi dalam Project Akhir Praktikum Laravel (UAS Pemrograman Web) untuk membangun sistem pemantauan gizi balita berbasis Posyandu.
                </p>
                
                <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="#team" class="px-8 py-4 bg-slate-900 hover:bg-emerald-600 text-white text-sm font-bold rounded-full shadow-[0_8px_20px_rgba(15,23,42,0.15)] hover:shadow-[0_8px_20px_rgba(16,185,129,0.3)] transition-all duration-300 hover:-translate-y-1">
                        Meet The Team
                    </a>
                    <a href="{{ url('/') }}" class="px-8 py-4 bg-white text-slate-700 hover:text-emerald-600 text-sm font-bold rounded-full border border-slate-200 shadow-sm hover:border-emerald-200 hover:bg-emerald-50 transition-all duration-300">
                        Back to Home
                    </a>
                </div>
            </div>

            {{-- Right Content (Clean Info Card without Photo) --}}
            <div class="w-full lg:w-1/2 mt-12 lg:mt-0 relative" data-aos="fade-left" data-aos-delay="400">
                <div class="relative w-full max-w-[440px] ml-auto rounded-[2rem] lg:rounded-[3rem] overflow-hidden shadow-[0_20px_50px_rgba(16,185,129,0.15)] border-4 lg:border-8 border-white bg-gradient-to-br from-slate-900 via-emerald-950 to-teal-900 p-8 lg:p-10 text-white">
                    <div class="absolute top-0 right-0 w-56 h-56 bg-emerald-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-56 h-56 bg-cyan-400/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3 pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col justify-between min-h-[320px] lg:min-h-[380px]">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-11 h-11 object-contain bg-white rounded-xl p-1.5 shadow-md" alt="UIN Ar-Raniry">
                                <div>
                                    <p class="text-xs font-bold text-emerald-300 uppercase tracking-wider">UIN Ar-Raniry</p>
                                    <p class="text-[11px] text-slate-300 font-medium">Teknologi Informasi</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-white/10 border border-white/20 rounded-full text-[11px] font-bold text-emerald-200">5 Mahasiswa</span>
                        </div>

                        <div class="my-8">
                            <div class="text-emerald-300 font-bold text-xs uppercase tracking-widest mb-2">Project Akhir Praktikum Laravel</div>
                            <h3 class="text-white font-black text-3xl lg:text-4xl leading-tight tracking-tight mb-3">
                                Kelompok <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">NutriGen</span>
                            </h3>
                            <p class="text-slate-300 text-sm leading-relaxed">
                                Aplikasi web pemantauan status gizi balita berbasis Laravel MVC, autentikasi multi-role, operasi CRUD lengkap, dan database relasional MySQL.
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-5 border-t border-white/10">
                            <span class="inline-flex items-center gap-2 text-xs font-bold text-white">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                UAS Pemrograman Web
                            </span>
                            <span class="text-xs font-semibold text-emerald-300">Laravel 10 • MySQL</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2: VALUES (Reference 1 "Services" style) --}}
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-emerald-600 font-bold tracking-widest uppercase text-xs mb-2 block">Our Focus</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Feel The Power Of<br>Modern Healthcare Tech</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                {{-- Value 1 --}}
                <div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-slate-100 text-center hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(16,185,129,0.08)] transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-emerald-100 to-teal-50 rounded-2xl flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full shadow-lg flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Human-Centered</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed">
                        We provide the best software service for any type of Posyandu operation, focusing on ease of use.
                    </p>
                </div>

                {{-- Value 2 --}}
                <div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-slate-100 text-center hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(6,182,212,0.08)] transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-cyan-100 to-sky-50 rounded-2xl flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full shadow-lg flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <svg class="w-10 h-10 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Data Reliability</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed">
                        Ensuring every child's growth data is synced securely and calculated accurately against WHO standards.
                    </p>
                </div>

                {{-- Value 3 --}}
                <div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-slate-100 text-center hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(139,92,246,0.08)] transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-violet-100 to-purple-50 rounded-2xl flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-violet-400 to-violet-600 rounded-full shadow-lg flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <svg class="w-10 h-10 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Fast Integration</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed">
                        Seamless integration from Posyandu mobile input to Puskesmas dashboard in real-time.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION 3: THE TEAM (Soft, floating cards with centered avatars) --}}
    <section id="team" class="py-24 bg-white relative overflow-hidden">
        {{-- Soft abstract background shapes --}}
        <div class="float-anim absolute top-1/4 right-0 w-[500px] h-[500px] bg-gradient-to-br from-emerald-50 to-teal-50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="float-anim-delayed absolute bottom-0 left-0 w-[600px] h-[600px] bg-gradient-to-tr from-cyan-50 to-sky-50 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-emerald-600 font-bold tracking-widest uppercase text-xs mb-2 block">Our Team</span>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-6">We're Best In Software<br>Development</h2>
                <p class="text-slate-500 font-medium max-w-2xl mx-auto leading-relaxed">
                    Scale your healthcare operations through a custom engineering team. Meet the makers behind NutriGen's core technologies.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-8">

                {{-- Member 1 --}}
                <div class="w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 hover:shadow-[0_40px_80px_rgba(16,185,129,0.12)] hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-black text-2xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/20 group-hover:scale-110 transition-transform duration-300">
                        01
                    </div>
                    <div class="inline-flex px-4 py-1.5 bg-emerald-50 text-emerald-600 font-bold text-[10px] uppercase tracking-widest rounded-full mb-4">Frontend Developer</div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 leading-tight">Muhammad Naufal<br>Alifaturafif</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8 flex-grow">
                        Merancang antarmuka Blade & Tailwind CSS yang responsif, modern, dan mudah digunakan di seluruh portal.
                    </p>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100 w-full justify-center">
                        <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-8 h-8 object-contain transition-all duration-500" alt="UIN Ar-Raniry">
                        <div class="text-left">
                            <p class="text-slate-900 font-bold text-xs">UIN Ar-Raniry</p>
                            <p class="text-slate-400 text-[10px]">Teknologi Informasi</p>
                        </div>
                    </div>
                </div>

                {{-- Member 2 --}}
                <div class="w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 hover:shadow-[0_40px_80px_rgba(6,182,212,0.12)] hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-cyan-500 to-sky-500 text-white font-black text-2xl flex items-center justify-center mb-6 shadow-lg shadow-cyan-500/20 group-hover:scale-110 transition-transform duration-300">
                        02
                    </div>
                    <div class="inline-flex px-4 py-1.5 bg-cyan-50 text-cyan-600 font-bold text-[10px] uppercase tracking-widest rounded-full mb-4">Backend & MVC</div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 leading-tight">Imam<br>Alkhalish</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8 flex-grow">
                        Mengembangkan controller, routing, validasi input, dan operasi CRUD pada portal Kader & Puskesmas.
                    </p>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100 w-full justify-center">
                        <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-8 h-8 object-contain transition-all duration-500" alt="UIN Ar-Raniry">
                        <div class="text-left">
                            <p class="text-slate-900 font-bold text-xs">UIN Ar-Raniry</p>
                            <p class="text-slate-400 text-[10px]">Teknologi Informasi</p>
                        </div>
                    </div>
                </div>

                {{-- Member 3 --}}
                <div class="w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 hover:shadow-[0_40px_80px_rgba(139,92,246,0.12)] hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-500 text-white font-black text-2xl flex items-center justify-center mb-6 shadow-lg shadow-violet-500/20 group-hover:scale-110 transition-transform duration-300">
                        03
                    </div>
                    <div class="inline-flex px-4 py-1.5 bg-violet-50 text-violet-600 font-bold text-[10px] uppercase tracking-widest rounded-full mb-4">Database & ERD</div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 leading-tight">Ulwais<br>Alkarni</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8 flex-grow">
                        Merancang skema relasi database (ERD), migration, seeder demo, serta relasi antar model Eloquent.
                    </p>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100 w-full justify-center">
                        <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-8 h-8 object-contain transition-all duration-500" alt="UIN Ar-Raniry">
                        <div class="text-left">
                            <p class="text-slate-900 font-bold text-xs">UIN Ar-Raniry</p>
                            <p class="text-slate-400 text-[10px]">Teknologi Informasi</p>
                        </div>
                    </div>
                </div>

                {{-- Member 4 --}}
                <div class="w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 hover:shadow-[0_40px_80px_rgba(245,158,11,0.12)] hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="250">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white font-black text-2xl flex items-center justify-center mb-6 shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform duration-300">
                        04
                    </div>
                    <div class="inline-flex px-4 py-1.5 bg-amber-50 text-amber-600 font-bold text-[10px] uppercase tracking-widest rounded-full mb-4">System Analyst & QA</div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 leading-tight">Al<br>Muttaqin</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8 flex-grow">
                        Menganalisis kebutuhan fungsional sistem, standar WHO 2006, serta pengujian fitur aplikasi.
                    </p>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100 w-full justify-center">
                        <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-8 h-8 object-contain transition-all duration-500" alt="UIN Ar-Raniry">
                        <div class="text-left">
                            <p class="text-slate-900 font-bold text-xs">UIN Ar-Raniry</p>
                            <p class="text-slate-400 text-[10px]">Teknologi Informasi</p>
                        </div>
                    </div>
                </div>

                {{-- Member 5 --}}
                <div class="w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 hover:shadow-[0_40px_80px_rgba(16,185,129,0.12)] hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white font-black text-2xl flex items-center justify-center mb-6 shadow-lg shadow-teal-500/20 group-hover:scale-110 transition-transform duration-300">
                        05
                    </div>
                    <div class="inline-flex px-4 py-1.5 bg-teal-50 text-teal-600 font-bold text-[10px] uppercase tracking-widest rounded-full mb-4">Project Lead & UI/UX</div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 leading-tight">Riyan Arya<br>Syahputra</h3>
                    <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8 flex-grow">
                        Mengatur alur sistem dan merancang pengalaman pengguna (UX) untuk Kader, Puskesmas, dan Orang Tua.
                    </p>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100 w-full justify-center">
                        <img src="{{ asset('images/universities/uin-arraniry.svg') }}" class="w-8 h-8 object-contain transition-all duration-500" alt="UIN Ar-Raniry">
                        <div class="text-left">
                            <p class="text-slate-900 font-bold text-xs">UIN Ar-Raniry</p>
                            <p class="text-slate-400 text-[10px]">Teknologi Informasi</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    {{-- SECTION 4: STATS (Floating Cards) --}}
    <section class="py-24 bg-slate-50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 text-center hover:shadow-md hover:-translate-y-1 hover:border-emerald-200 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-emerald-100 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h4 class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-cyan-500 mb-2">5</h4>
                    <p class="text-slate-500 font-bold text-sm">Anggota Kelompok</p>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 text-center hover:shadow-md hover:-translate-y-1 hover:border-sky-200 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-sky-50 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-sky-100 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h4 class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-600 to-blue-500 mb-2">UIN</h4>
                    <p class="text-slate-500 font-bold text-sm">Ar-Raniry Banda Aceh</p>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 text-center hover:shadow-md hover:-translate-y-1 hover:border-violet-200 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-violet-50 text-violet-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-violet-100 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-fuchsia-500 mb-2">1</h4>
                    <p class="text-slate-500 font-bold text-sm">Shared Mission</p>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 text-center hover:shadow-md hover:-translate-y-1 hover:border-amber-200 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:bg-amber-100 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-orange-500 mb-2">100%</h4>
                    <p class="text-slate-500 font-bold text-sm">Commitment</p>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION 5: CTA (Massive anchor box) --}}
    <section class="py-24 bg-white relative">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[3rem] p-8 sm:p-12 lg:p-20 text-center relative overflow-hidden shadow-2xl" data-aos="zoom-in">
                
                {{-- Decorative Glows inside the CTA --}}
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/20 rounded-full blur-[80px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-500/20 rounded-full blur-[80px] translate-y-1/2 -translate-x-1/3 pointer-events-none"></div>
                
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm border border-white/10 rounded-full text-emerald-300 font-bold tracking-widest uppercase text-xs mb-8">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Ready To Start?
                    </span>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-8 tracking-tight">
                        Experience The Future Of<br>Posyandu Management
                    </h2>
                    
                    <p class="text-slate-300 font-medium text-lg lg:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
                        Bergabunglah bersama kami dalam misi membangun sistem kesehatan digital yang merata dan berdampak untuk seluruh Indonesia.
                    </p>
                    
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-3 px-8 py-4 sm:px-10 sm:py-5 w-full sm:w-auto bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-bold text-base sm:text-lg rounded-full shadow-[0_10px_30px_rgba(16,185,129,0.3)] hover:shadow-[0_15px_40px_rgba(16,185,129,0.5)] hover:-translate-y-1 transition-all duration-300 group">
                        Akses Portal Sekarang
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.public-footer')

@endsection
