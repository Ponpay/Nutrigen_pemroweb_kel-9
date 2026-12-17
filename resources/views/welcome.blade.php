@extends('layouts.public')

@section('title', 'NutriGen | Platform Monitoring Gizi Balita')

@push('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<style>
    body, .nutrigen-page { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Elegant Gradients & Shapes */
    .hero-gradient-blob { background: radial-gradient(circle at 70% 30%, rgba(16,185,129,0.08) 0%, rgba(6,182,212,0.04) 50%, transparent 70%); }
    .hero-shape-right {
        background: linear-gradient(135deg, #10b981 0%, #0d9488 50%, #06b6d4 100%);
        border-radius: 50% 0 0 50% / 50% 0 0 50%;
    }

    /* Pro SaaS Card Hover with Multi-layered Shadows */
    .card-saas {
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
    }
    .card-saas:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1), 0 8px 10px -6px rgba(16, 185, 129, 0.05);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .gradient-text { background: linear-gradient(135deg, #10b981, #0d9488, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    
    /* Sleek Button */
    .btn-primary-saas {
        background: linear-gradient(135deg, #10b981, #06b6d4);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.3);
    }
    .btn-primary-saas:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .eyebrow-badge { background: rgba(16, 185, 129, 0.05); backdrop-filter: blur(10px); }

    /* Icon Wraps */
    .icon-bg-1 { background: linear-gradient(135deg, #d1fae5, #ecfdf5); }
    .icon-bg-2 { background: linear-gradient(135deg, #fef3c7, #fffbeb); }
    .icon-bg-3 { background: linear-gradient(135deg, #dbeafe, #eff6ff); }
    .icon-bg-4 { background: linear-gradient(135deg, #fce7f3, #fdf2f8); }

    .about-img-card { background: linear-gradient(135deg, #10b981, #06b6d4); }
    
    /* Floating Animations */
    @keyframes floatY { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
    .float-anim { animation: floatY 6s ease-in-out infinite; }
    .float-anim-2 { animation: floatY 7s ease-in-out infinite; animation-delay: -2s; }

</style>
@endpush

@section('content')
<div class="nutrigen-page bg-white text-slate-800 overflow-x-hidden selection:bg-emerald-200 selection:text-emerald-900">

    {{-- =============================================
         SECTION 1: HERO
    ============================================== --}}
    <section class="relative min-h-[90vh] flex items-center pt-24 pb-16 overflow-hidden hero-gradient-blob">
        <div class="absolute right-0 top-0 bottom-0 w-[42%] hero-shape-right opacity-[0.85] -z-0 hidden lg:block"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#94a3b8_1px,transparent_1px)] [background-size:24px_24px] opacity-10 -z-10"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">

            {{-- Left: Text --}}
            <div class="lg:col-span-7" x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-700 delay-100" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                     class="inline-flex items-center gap-2 eyebrow-badge border border-emerald-100 text-emerald-700 font-semibold text-xs px-4 py-2 rounded-full mb-6 tracking-wide">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Sistem Pemantauan Terintegrasi v2.0
                </div>

                <h1 x-show="shown" x-transition:enter="transition duration-700 delay-200" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.15] tracking-tight text-slate-800 mb-6">
                    Digitalisasi Posyandu.<br>
                    <span class="gradient-text">Deteksi Presisi dalam Detik</span>
                </h1>

                <p x-show="shown" x-transition:enter="transition duration-700 delay-300" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                   class="text-lg text-slate-500 leading-relaxed mb-10 max-w-xl font-medium">
                    Pendamping pintar pelengkap Buku KIA. Hubungkan Dinas Kesehatan, Puskesmas, Kader, dan Orang Tua dalam satu ekosistem cerdas dengan perhitungan Z-Score WHO 2006 otomatis dan validasi klinis berjenjang.
                </p>

                <div x-show="shown" x-transition:enter="transition duration-700 delay-400" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                     class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <a href="{{ route('login') }}" class="btn-primary-saas text-white font-bold px-8 py-4 rounded-xl text-base inline-flex items-center gap-2.5">
                        Mulai Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#features" class="inline-flex items-center gap-2 text-slate-600 font-semibold px-6 py-4 rounded-xl hover:bg-slate-50 transition-colors duration-300 text-base group">
                        Lihat Fitur
                        <svg class="w-4 h-4 text-slate-400 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                    </a>
                </div>
            </div>

            {{-- Right: Illustration Cards --}}
            <div class="lg:col-span-5 relative hidden lg:flex flex-col justify-center h-[500px] z-10 w-full pl-8">
                {{-- Main dashboard card --}}
                <div class="float-anim bg-white/95 backdrop-blur-md rounded-2xl p-6 w-full max-w-[380px] shadow-[0_20px_40px_-15px_rgba(16,185,129,0.15)] border border-white/40 ml-auto mr-12 relative z-20">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mb-1">Status Validasi</p>
                            <p class="text-3xl font-black text-slate-800">247 <span class="text-sm font-medium text-slate-500">Data</span></p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    {{-- Mini bar chart --}}
                    <div class="flex items-end gap-2 h-16 mb-4">
                        @foreach([30, 55, 40, 75, 45, 85, 60, 95] as $h)
                        <div class="flex-1 rounded-sm bg-gradient-to-t from-emerald-500 to-teal-400 opacity-{{ $h > 70 ? '100' : '40' }} transition-all hover:opacity-100 cursor-pointer" style="height: {{ $h }}%;"></div>
                        @endforeach
                    </div>
                    <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full w-3/4"></div>
                    </div>
                </div>

                {{-- Floating badge: Super Admin --}}
                <div class="float-anim-2 absolute top-12 -left-4 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl shadow-blue-500/10 px-5 py-4 border border-white flex items-center gap-3 z-30">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shadow-inner">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-0.5">Agregat Dinkes</p>
                        <p class="text-sm font-extrabold text-slate-800">Laporan Wilayah</p>
                    </div>
                </div>

                {{-- Floating badge: Alert --}}
                <div class="float-anim absolute -bottom-2 right-4 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl shadow-rose-500/10 px-5 py-4 border border-white flex items-center gap-3 z-30">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-400 to-orange-400 flex items-center justify-center shadow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-0.5">Peringatan Klinis</p>
                        <p class="text-sm font-extrabold text-rose-600">3 Indikasi Stunting</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 2: SERVICES (4-column ecosystem)
    ============================================== --}}
    <section id="features" class="py-24 bg-white border-y border-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16" x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-600" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="text-sm font-bold uppercase tracking-[0.15em] text-emerald-600 mb-3">Satu Platform, 4 Pilar</div>
                <h2 x-show="shown" x-transition:enter="transition duration-700 delay-100" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-3xl sm:text-4xl font-extrabold text-slate-800 leading-tight tracking-tight max-w-3xl mx-auto">
                    Alur Kerja yang Terstruktur & Teraudit
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">
                {{-- Decorative connecting line --}}
                <div class="absolute top-1/2 left-0 w-full h-[1px] bg-slate-100 -translate-y-1/2 hidden lg:block z-0"></div>

                @foreach([
                    ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'role' => '1. Kader Posyandu', 'title' => 'Input Lapangan', 'desc' => 'Mencatat TB/BB balita di posyandu dengan sistem validasi eror otomatis.', 'color' => 'from-emerald-400 to-teal-500', 'bg' => 'icon-bg-1'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'role' => '2. Puskesmas', 'title' => 'Validasi Klinis', 'desc' => 'Ahli gizi memverifikasi data yang memiliki indikasi gizi buruk/stunting.', 'color' => 'from-teal-400 to-cyan-500', 'bg' => 'icon-bg-3'],
                    ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'role' => '3. Dinas Kesehatan', 'title' => 'Manajemen Agregat', 'desc' => 'Memantau data seluruh puskesmas, mengekspor laporan PDF terformat.', 'color' => 'from-cyan-400 to-blue-500', 'bg' => 'icon-bg-2'],
                    ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'role' => '4. Orang Tua', 'title' => 'Edukasi B2C', 'desc' => 'Akses Magic Link via WA untuk melihat kurva pertumbuhan anak tanpa install aplikasi.', 'color' => 'from-indigo-400 to-purple-500', 'bg' => 'icon-bg-4'],
                ] as $i => $s)
                <div class="bg-white rounded-2xl p-6 border border-emerald-50 card-saas flex flex-col relative z-10" x-data="{shown:false}" x-intersect="shown=true">
                    <div x-show="shown" x-transition:enter="transition duration-700 delay-{{ $i * 100 }}" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">{{ $s['role'] }}</p>
                        <div class="w-14 h-14 {{ $s['bg'] }} rounded-xl flex items-center justify-center mb-6 border border-white">
                            <div class="w-8 h-8 bg-gradient-to-br {{ $s['color'] }} rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"></path></svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $s['title'] }}</h3>
                        <p class="text-slate-500 leading-relaxed text-sm flex-grow mb-6">{{ $s['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 3: ABOUT / PROBLEM (Light Colors Only)
    ============================================== --}}
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:24px_24px] opacity-[0.03] -z-10"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Left: Stacked image cards --}}
            <div class="relative flex justify-center items-center" x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-900 delay-100" x-transition:enter-start="opacity-0 -translate-x-8" x-transition:enter-end="opacity-100 translate-x-0"
                     class="relative w-full max-w-sm">
                    {{-- Main card - Softened Gradient --}}
                    <div class="bg-gradient-to-br from-teal-400 to-emerald-500 rounded-3xl p-6 sm:p-10 text-white shadow-[0_20px_50px_-12px_rgba(16,185,129,0.25)] relative z-20">
                        <div class="absolute top-0 right-0 p-6 opacity-20">
                            <svg class="w-20 h-20 sm:w-24 sm:h-24 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.2L18.8 19H5.2L12 6.2zM11 11v4h2v-4h-2zm0 5v2h2v-2h-2z"/></svg>
                        </div>
                        <div class="text-[10px] sm:text-xs font-bold text-emerald-50 uppercase tracking-[0.2em] mb-4">Statistik SSGI</div>
                        <div class="text-5xl sm:text-7xl font-black mb-1 font-mono tracking-tighter text-white">19.8<span class="text-3xl sm:text-4xl font-bold text-teal-100">%</span></div>
                        <div class="text-sm sm:text-base font-semibold text-emerald-50 mb-4 sm:mb-6 border-b border-emerald-300/50 pb-4 sm:pb-6">Angka Stunting Nasional</div>
                        <p class="text-sm text-emerald-50 leading-relaxed font-medium pr-0 sm:pr-24">Pemerintah menargetkan penurunan signifikan. NutriGen memangkas birokrasi agar intervensi lebih cepat.</p>
                    </div>

                    {{-- Floating overlay badge --}}
                    <div class="absolute -bottom-2 right-0 sm:-bottom-6 sm:-right-6 w-16 h-16 sm:w-32 sm:h-32 bg-white rounded-2xl flex flex-col items-center justify-center text-slate-800 shadow-xl shadow-emerald-500/10 border border-emerald-50 z-30 float-anim">
                        <div class="text-xl sm:text-4xl font-black text-emerald-500 mb-0 sm:mb-1">0</div>
                        <div class="text-[6px] sm:text-[11px] font-bold text-center text-slate-500 uppercase tracking-wider leading-tight">Toleransi<br>Error Data</div>
                    </div>
                </div>
            </div>

            {{-- Right: Text and checkpoints --}}
            <div x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-700 delay-100" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                    <div class="text-sm font-bold uppercase tracking-[0.15em] text-emerald-600 mb-3">Tantangan Lapangan</div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-800 leading-[1.15] tracking-tight mb-6">
                        Keterlambatan Rekap <br>Memperlambat Intervensi
                    </h2>
                    <p class="text-slate-500 text-lg leading-relaxed mb-10 font-medium">
                        Risiko hilangnya catatan fisik, kesalahan pembacaan, serta rekap berjenjang yang memakan waktu berminggu-minggu membuat penanganan gizi rawan terlambat. NutriGen hadir sebagai <strong class="font-black text-emerald-600">pencadangan (backup) digital</strong> <em class="italic font-bold text-emerald-500">real-time</em>.
                    </p>

                    <div class="space-y-6">
                        @foreach([
                            ['c' => 'from-emerald-400 to-teal-400', 'title' => 'Algoritma Validasi Z-Score', 'desc' => 'Sistem menolak otomatis input BB/TB yang tidak masuk akal secara medis.'],
                            ['c' => 'from-teal-400 to-cyan-400', 'title' => 'Monitoring Hierarkis', 'desc' => 'Data mengalir bersih dari Kader -> Puskesmas -> Dinas Kesehatan.'],
                            ['c' => 'from-cyan-400 to-blue-400', 'title' => 'Distribusi Otomatis via WhatsApp', 'desc' => 'Orang tua menerima update status gizi anak tanpa birokrasi rumit.'],
                        ] as $c)
                        <div class="flex items-start gap-5">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br {{ $c['c'] }} flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 mb-1.5 text-base">{{ $c['title'] }}</p>
                                <p class="text-slate-500 text-sm leading-relaxed">{{ $c['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- =============================================
         SECTION 4: STATS (Vibrant Light Mode)
    ============================================== --}}
    <section class="py-16 bg-gradient-to-r from-emerald-500 to-teal-500 relative overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.15)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.15)_1px,transparent_1px)] bg-[size:3rem_3rem]"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 text-center divide-x divide-white/20" x-data="{shown:false}" x-intersect="shown=true">
                @foreach([
                    ['num' => '100%', 'label' => 'Paperless', 'sub' => 'Digitalisasi total'],
                    ['num' => '< 3s', 'label' => 'Hitung Z-Score', 'sub' => 'Otomatis presisi'],
                    ['num' => '4', 'label' => 'Aktor Sistem', 'sub' => 'Dinkes s/d Orang Tua'],
                    ['num' => 'WHO', 'label' => 'Standar Gizi', 'sub' => 'Kurva 2006'],
                ] as $i => $s)
                <div x-show="shown" x-transition:enter="transition duration-700 delay-{{ $i * 100 }}" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="px-4 text-white">
                    <div class="text-3xl sm:text-4xl font-black mb-2">{{ $s['num'] }}</div>
                    <div class="font-bold text-sm mb-1 uppercase tracking-wide">{{ $s['label'] }}</div>
                    <div class="text-emerald-50 text-xs font-medium">{{ $s['sub'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 5: EDITORIAL INTERACTIVE CLINICAL WORKSPACE
    ============================================== --}}
    <section id="video-demo" class="py-24 sm:py-32 bg-white border-t border-slate-100"
             x-data="{
                tab: 'kader',
                usia: 18,
                berat: 10.2,
                tinggi: 80.5,
                signOff: 'pending',
                visitIdx: 4,
                auditFilter: 'all',
                copied: false,
                visits: [
                    { bln: 'Bln 6', bb: '7.6 kg', tb: '67.2 cm', z: '+0.12 SD', ket: 'ASI Eksklusif tuntas' },
                    { bln: 'Bln 8', bb: '8.3 kg', tb: '70.1 cm', z: '+0.18 SD', ket: 'MP-ASI adekuat' },
                    { bln: 'Bln 10', bb: '9.0 kg', tb: '73.0 cm', z: '+0.21 SD', ket: 'Kenaikan sesuai jalur' },
                    { bln: 'Bln 12', bb: '9.6 kg', tb: '75.8 cm', z: '+0.19 SD', ket: 'Imunisasi lengkap' },
                    { bln: 'Bln 14', bb: '10.1 kg', tb: '78.2 cm', z: '+0.24 SD', ket: 'Gizi Baik & Normal' }
                ],
                audits: [
                    { type: 'update', msg: 'Update ambang batas prevalensi stunting nasional', actor: 'Super Admin', time: '2 mnt lalu' },
                    { type: 'create', msg: 'Tambah unit Posyandu Melati Sejahtera', actor: 'Puskesmas Kuta Alam', time: '14 mnt lalu' },
                    { type: 'update', msg: 'Validasi klinis sesi Posyandu Bunga Tanjung VII', actor: 'dr. Cut Nyak Sarah', time: '28 mnt lalu' },
                    { type: 'create', msg: 'Registrasi balita baru — Muhammad Al-Fatih', actor: 'Kader Lampulo', time: '1 jam lalu' }
                ],
                zScoreTbu() {
                    const expectedHeight = 65 + (this.usia * 0.92);
                    const sd = 3.1;
                    return ((this.tinggi - expectedHeight) / sd).toFixed(2);
                },
                zScoreBbu() {
                    const expectedWeight = 6.8 + (this.usia * 0.21);
                    const sd = 1.15;
                    return ((this.berat - expectedWeight) / sd).toFixed(2);
                },
                statusGizi() {
                    const zt = parseFloat(this.zScoreTbu());
                    const zb = parseFloat(this.zScoreBbu());
                    if (zt < -2.0) return { label: 'Indikasi Stunting', tone: 'rose', note: 'TB/U di bawah -2 SD, perlu validasi Puskesmas.' };
                    if (zt < -1.0 || zb < -1.5) return { label: 'Perlu Pemantauan', tone: 'amber', note: 'Mendekati ambang risiko, jadwalkan PMT.' };
                    return { label: 'Pertumbuhan Normal', tone: 'emerald', note: 'Berada pada rentang kurva normal WHO 2006.' };
                },
                rulerPct() {
                    const z = parseFloat(this.zScoreTbu());
                    const clamped = Math.max(-3.5, Math.min(2.5, z));
                    return ((clamped + 3.5) / 6.0) * 100;
                },
                demoEmail() {
                    return this.tab === 'kader' ? 'kader@nutrigen.com'
                        : this.tab === 'puskesmas' ? 'puskesmas@nutrigen.com'
                        : this.tab === 'ibu' ? 'ibu1@nutrigen.com'
                        : 'kemenkes@nutrigen.go.id';
                },
                copyEmail() {
                    if (navigator.clipboard) navigator.clipboard.writeText(this.demoEmail());
                    this.copied = true;
                    setTimeout(() => this.copied = false, 1800);
                }
             }">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                {{-- Left Editorial Rail --}}
                <div class="lg:col-span-5">
                    <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-[-0.03em] leading-[1.12] mb-5">
                        Empat peran. Satu alur klinis yang saling mengunci.
                    </h2>
                    <p class="text-slate-500 text-base leading-relaxed mb-10 max-w-md">
                        Uji langsung mekanisme kerja tiap portal sebelum masuk ke sistem — mulai dari kalkulasi Z-Score hingga penandatanganan tautan Buku KIA.
                    </p>

                    {{-- Clean Hairline Role Switcher --}}
                    <div class="divide-y divide-slate-200 border-y border-slate-200">
                        <button type="button" @click="tab = 'kader'"
                                class="w-full py-4 text-left flex items-start justify-between gap-4 transition-colors group">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full transition-colors" :class="tab === 'kader' ? 'bg-emerald-600' : 'bg-slate-300 group-hover:bg-slate-400'"></span>
                                    <span class="text-base font-bold transition-colors" :class="tab === 'kader' ? 'text-slate-900' : 'text-slate-500 group-hover:text-slate-800'">Kader Posyandu</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-1 pl-4.5" x-show="tab === 'kader'">Simulasi input antropometri &amp; perhitungan Z-Score WHO real-time.</p>
                            </div>
                            <span class="text-xs font-mono tabular-nums pt-1" :class="tab === 'kader' ? 'text-emerald-700 font-bold' : 'text-slate-400'">/kader</span>
                        </button>

                        <button type="button" @click="tab = 'puskesmas'"
                                class="w-full py-4 text-left flex items-start justify-between gap-4 transition-colors group">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full transition-colors" :class="tab === 'puskesmas' ? 'bg-emerald-600' : 'bg-slate-300 group-hover:bg-slate-400'"></span>
                                    <span class="text-base font-bold transition-colors" :class="tab === 'puskesmas' ? 'text-slate-900' : 'text-slate-500 group-hover:text-slate-800'">Ahli Gizi Puskesmas</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-1 pl-4.5" x-show="tab === 'puskesmas'">Tinjau hasil timbang kader, setujui atau minta pengukuran ulang.</p>
                            </div>
                            <span class="text-xs font-mono tabular-nums pt-1" :class="tab === 'puskesmas' ? 'text-emerald-700 font-bold' : 'text-slate-400'">/puskesmas</span>
                        </button>

                        <button type="button" @click="tab = 'ibu'"
                                class="w-full py-4 text-left flex items-start justify-between gap-4 transition-colors group">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full transition-colors" :class="tab === 'ibu' ? 'bg-emerald-600' : 'bg-slate-300 group-hover:bg-slate-400'"></span>
                                    <span class="text-base font-bold transition-colors" :class="tab === 'ibu' ? 'text-slate-900' : 'text-slate-500 group-hover:text-slate-800'">Orang Tua (Buku KIA Digital)</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-1 pl-4.5" x-show="tab === 'ibu'">Pantau kurva pertumbuhan anak melalui tautan bertanda tangan digital.</p>
                            </div>
                            <span class="text-xs font-mono tabular-nums pt-1" :class="tab === 'ibu' ? 'text-emerald-700 font-bold' : 'text-slate-400'">/portal-ibu</span>
                        </button>

                        <button type="button" @click="tab = 'admin'"
                                class="w-full py-4 text-left flex items-start justify-between gap-4 transition-colors group">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full transition-colors" :class="tab === 'admin' ? 'bg-emerald-600' : 'bg-slate-300 group-hover:bg-slate-400'"></span>
                                    <span class="text-base font-bold transition-colors" :class="tab === 'admin' ? 'text-slate-900' : 'text-slate-500 group-hover:text-slate-800'">Super Admin Dinkes</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-1 pl-4.5" x-show="tab === 'admin'">Rekap prevalensi lintas kecamatan &amp; jejak audit aktivitas sistem.</p>
                            </div>
                            <span class="text-xs font-mono tabular-nums pt-1" :class="tab === 'admin' ? 'text-emerald-700 font-bold' : 'text-slate-400'">/super-admin</span>
                        </button>
                    </div>

                    {{-- Direct Action & Demo Account Bar --}}
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-sm font-bold transition-colors">
                            Masuk ke Aplikasi
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <button type="button" @click="copyEmail()"
                                class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono transition-colors">
                            <span x-text="copied ? 'Tersalin: ' + demoEmail() : demoEmail()"></span>
                        </button>
                    </div>
                </div>

                {{-- Right Interactive Clinical Stage --}}
                <div class="lg:col-span-7">
                    <div class="bg-[#0B1120] text-white rounded-3xl p-6 sm:p-9 shadow-[0_28px_60px_-15px_rgba(15,23,42,0.28)]">

                        {{-- STAGE 1: KADER LIVE Z-SCORE SIMULATOR --}}
                        <div x-show="tab === 'kader'" class="space-y-8">
                            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-white/10 pb-5">
                                <div>
                                    <p class="text-xs font-mono text-emerald-400">SIMULATOR ANTROPOMETRI WHO 2006</p>
                                    <h3 class="text-xl font-bold text-white mt-1">Hitung Z-Score Saat Penimbangan</h3>
                                </div>
                                <span class="text-xs font-mono text-slate-400" x-text="'Pass: password'"></span>
                            </div>

                            {{-- Big Live Z-Score Readout --}}
                            <div class="flex flex-wrap items-end justify-between gap-6">
                                <div>
                                    <p class="text-xs text-slate-400 mb-1">Estimasi Z-Score TB/U</p>
                                    <div class="flex items-baseline gap-3">
                                        <span class="text-5xl sm:text-6xl font-black tracking-tight tabular-nums"
                                              :class="statusGizi().tone === 'rose' ? 'text-rose-400' : statusGizi().tone === 'amber' ? 'text-amber-300' : 'text-emerald-400'"
                                              x-text="(parseFloat(zScoreTbu()) > 0 ? '+' : '') + zScoreTbu()"></span>
                                        <span class="text-lg font-bold text-slate-400">SD</span>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold"
                                          :class="statusGizi().tone === 'rose' ? 'bg-rose-500/20 text-rose-300' : statusGizi().tone === 'amber' ? 'bg-amber-500/20 text-amber-200' : 'bg-emerald-500/20 text-emerald-300'"
                                          x-text="statusGizi().label"></span>
                                    <p class="text-xs text-slate-400 mt-2 max-w-xs" x-text="statusGizi().note"></p>
                                </div>
                            </div>

                            {{-- WHO SD Ruler --}}
                            <div>
                                <div class="relative h-3 rounded-full bg-white/10 overflow-hidden">
                                    <div class="absolute inset-y-0 left-0 w-[25%] bg-rose-500/40"></div>
                                    <div class="absolute inset-y-0 left-[25%] w-[16%] bg-amber-400/35"></div>
                                    <div class="absolute inset-y-0 left-[41%] right-0 bg-emerald-500/35"></div>
                                    <div class="absolute top-0 bottom-0 w-1.5 rounded-full bg-white shadow transition-all duration-150"
                                         :style="'left: calc(' + rulerPct() + '% - 3px)'"></div>
                                </div>
                                <div class="flex justify-between text-[11px] font-mono text-slate-400 tabular-nums mt-2">
                                    <span>-3 SD</span>
                                    <span>-2 SD (Batas Stunting)</span>
                                    <span>0 SD (Median)</span>
                                    <span>+2 SD</span>
                                </div>
                            </div>

                            {{-- Interactive Sliders --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2 border-t border-white/10">
                                <div>
                                    <div class="flex justify-between text-xs mb-2">
                                        <span class="text-slate-400">Usia Anak</span>
                                        <span class="font-mono font-bold tabular-nums text-white" x-text="usia + ' bln'"></span>
                                    </div>
                                    <input type="range" min="6" max="36" step="1" x-model="usia" class="w-full accent-emerald-400 cursor-pointer">
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs mb-2">
                                        <span class="text-slate-400">Tinggi / Panjang</span>
                                        <span class="font-mono font-bold tabular-nums text-white" x-text="parseFloat(tinggi).toFixed(1) + ' cm'"></span>
                                    </div>
                                    <input type="range" min="62" max="102" step="0.5" x-model="tinggi" class="w-full accent-emerald-400 cursor-pointer">
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs mb-2">
                                        <span class="text-slate-400">Berat Badan</span>
                                        <span class="font-mono font-bold tabular-nums text-white" x-text="parseFloat(berat).toFixed(1) + ' kg'"></span>
                                    </div>
                                    <input type="range" min="6" max="16" step="0.1" x-model="berat" class="w-full accent-emerald-400 cursor-pointer">
                                </div>
                            </div>
                        </div>

                        {{-- STAGE 2: PUSKESMAS CLINICAL SIGN-OFF LEDGER --}}
                        <div x-show="tab === 'puskesmas'" style="display: none;" class="space-y-7">
                            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-white/10 pb-5">
                                <div>
                                    <p class="text-xs font-mono text-teal-300">LEMBAR VALIDASI KLINIS PUSKESMAS</p>
                                    <h3 class="text-xl font-bold text-white mt-1">Khadijah Azzahra · Posyandu Bunga Tanjung VII</h3>
                                </div>
                                <span class="text-xs font-mono px-2.5 py-1 rounded-md"
                                      :class="signOff === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : signOff === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-200'"
                                      x-text="signOff === 'approved' ? 'APPROVED' : signOff === 'rejected' ? 'PERLU UKUR ULANG' : 'MENUNGGU VALIDASI'"></span>
                            </div>

                            <div class="grid grid-cols-3 gap-6 py-2">
                                <div>
                                    <p class="text-xs text-slate-400">Berat Badan</p>
                                    <p class="text-2xl font-bold tabular-nums mt-1">8.4 <span class="text-sm font-normal text-slate-400">kg</span></p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Tinggi Badan</p>
                                    <p class="text-2xl font-bold tabular-nums mt-1">73.5 <span class="text-sm font-normal text-slate-400">cm</span></p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Z-Score TB/U</p>
                                    <p class="text-2xl font-bold tabular-nums text-rose-400 mt-1">-2.34 <span class="text-sm font-normal text-slate-400">SD</span></p>
                                </div>
                            </div>

                            <div class="border-t border-white/10 pt-5 space-y-4">
                                <p class="text-xs font-mono text-slate-400"
                                   x-text="signOff === 'approved'
                                        ? 'Divalidasi oleh dr. Cut Nyak Sarah, S.Gz — Tautan Buku KIA otomatis tercatat ke notification_logs.'
                                        : signOff === 'rejected'
                                        ? 'Dikembalikan ke Kader — Permintaan pengukuran ulang tinggi badan anak dikirim.'
                                        : 'Pilih keputusan klinis di bawah untuk menguji alur persetujuan berjenjang:'"></p>

                                <div class="flex flex-wrap gap-3">
                                    <button type="button" @click="signOff = 'approved'"
                                            class="px-5 py-2.5 rounded-xl text-xs font-bold transition-colors"
                                            :class="signOff === 'approved' ? 'bg-emerald-500 text-slate-950' : 'bg-white/10 hover:bg-emerald-500 hover:text-slate-950 text-white'">
                                        Setujui &amp; Terbitkan KIA
                                    </button>
                                    <button type="button" @click="signOff = 'rejected'"
                                            class="px-5 py-2.5 rounded-xl text-xs font-bold transition-colors"
                                            :class="signOff === 'rejected' ? 'bg-rose-500 text-white' : 'bg-white/10 hover:bg-rose-500 text-white'">
                                        Minta Ukur Ulang
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- STAGE 3: DIGITAL BUKU KIA PAPER ARTIFACT --}}
                        <div x-show="tab === 'ibu'" style="display: none;" class="space-y-6">
                            <div class="flex flex-wrap items-baseline justify-between gap-3">
                                <div>
                                    <p class="text-xs font-mono text-cyan-300">PORTAL IBU · SIGNED URL</p>
                                    <h3 class="text-xl font-bold text-white mt-1">Rapor Pertumbuhan Anak</h3>
                                </div>
                                <span class="text-[11px] font-mono text-slate-400">?balita=15&amp;signature=f13ca3...</span>
                            </div>

                            {{-- Tactile Cream Paper KIA Card --}}
                            <div class="bg-[#FAFBF9] text-slate-900 rounded-2xl p-5 sm:p-6 space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
                                    <div>
                                        <p class="text-sm font-extrabold text-slate-900">Muhammad Al-Fatih Pratama</p>
                                        <p class="text-xs text-slate-500" x-text="visits[visitIdx].bln + ' · ' + visits[visitIdx].ket"></p>
                                    </div>
                                    <div class="text-right font-mono tabular-nums">
                                        <span class="text-sm font-bold text-emerald-700" x-text="visits[visitIdx].bb + ' / ' + visits[visitIdx].tb"></span>
                                        <p class="text-[11px] text-slate-500" x-text="'BB/U ' + visits[visitIdx].z"></p>
                                    </div>
                                </div>

                                {{-- Interactive Growth Curve Points --}}
                                <div>
                                    <svg viewBox="0 0 360 110" class="w-full h-28 overflow-visible">
                                        <rect x="0" y="20" width="360" height="58" rx="4" fill="#ECFDF5" />
                                        <line x1="0" y1="49" x2="360" y2="49" stroke="#A7F3D0" stroke-dasharray="4 4" stroke-width="1.2" />
                                        <polyline fill="none" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                  points="28,82 104,70 180,58 256,47 332,34" />
                                        <template x-for="(pt, i) in [[28,82],[104,70],[180,58],[256,47],[332,34]]" :key="i">
                                            <g class="cursor-pointer" @click="visitIdx = i" @mouseenter="visitIdx = i">
                                                <circle :cx="pt[0]" :cy="pt[1]" r="12" fill="transparent" />
                                                <circle :cx="pt[0]" :cy="pt[1]" :r="visitIdx === i ? 6 : 4"
                                                        :fill="visitIdx === i ? '#10B981' : '#0F766E'"
                                                        stroke="#FAFBF9" stroke-width="2" />
                                            </g>
                                        </template>
                                    </svg>
                                    <div class="flex justify-between text-[11px] font-mono text-slate-500 px-3 mt-1">
                                        <template x-for="(v, i) in visits" :key="i">
                                            <button type="button" @click="visitIdx = i"
                                                    :class="visitIdx === i ? 'text-emerald-700 font-bold underline underline-offset-4' : 'hover:text-slate-800'"
                                                    x-text="v.bln"></button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- STAGE 4: SUPER ADMIN COVERAGE & AUDIT LEDGER --}}
                        <div x-show="tab === 'admin'" style="display: none;" class="space-y-7">
                            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-white/10 pb-5">
                                <div>
                                    <p class="text-xs font-mono text-emerald-400">DINAS KESEHATAN · KONTROL NASIONAL</p>
                                    <h3 class="text-xl font-bold text-white mt-1">Cakupan Wilayah &amp; Audit Log</h3>
                                </div>
                                <div class="flex gap-1.5 text-[11px] font-mono">
                                    <button type="button" @click="auditFilter = 'all'" :class="auditFilter === 'all' ? 'bg-white text-slate-950 font-bold' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md">SEMUA</button>
                                    <button type="button" @click="auditFilter = 'create'" :class="auditFilter === 'create' ? 'bg-white text-slate-950 font-bold' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md">CREATE</button>
                                    <button type="button" @click="auditFilter = 'update'" :class="auditFilter === 'update' ? 'bg-white text-slate-950 font-bold' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md">UPDATE</button>
                                </div>
                            </div>

                            {{-- Coverage Strip --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                                <div>
                                    <div class="flex justify-between mb-1.5"><span class="text-slate-300">Bunga Tanjung VII</span><span class="font-mono tabular-nums text-emerald-400">92%</span></div>
                                    <div class="h-1.5 bg-white/10 rounded-full"><div class="h-full bg-emerald-400 rounded-full w-[92%]"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1.5"><span class="text-slate-300">Melati Sejahtera</span><span class="font-mono tabular-nums text-teal-300">85%</span></div>
                                    <div class="h-1.5 bg-white/10 rounded-full"><div class="h-full bg-teal-400 rounded-full w-[85%]"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1.5"><span class="text-slate-300">Cempaka Harapan</span><span class="font-mono tabular-nums text-cyan-300">78%</span></div>
                                    <div class="h-1.5 bg-white/10 rounded-full"><div class="h-full bg-cyan-400 rounded-full w-[78%]"></div></div>
                                </div>
                            </div>

                            {{-- Hairline Audit Log Feed --}}
                            <div class="divide-y divide-white/10 border-t border-white/10 text-xs">
                                <template x-for="(item, idx) in audits.filter(a => auditFilter === 'all' || a.type === auditFilter)" :key="idx">
                                    <div class="py-3 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p class="font-semibold text-white" x-text="item.msg"></p>
                                            <p class="text-[11px] text-slate-400" x-text="item.actor + ' · ' + item.time"></p>
                                        </div>
                                        <span class="font-mono text-[11px] uppercase px-2 py-0.5 rounded bg-white/10 text-emerald-300" x-text="item.type"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 5.5: FAQ (Pertanyaan Umum)
    ============================================== --}}
    <section id="faq" class="py-24 bg-slate-50/50 border-t border-slate-100 relative">
        <div class="absolute inset-0 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:24px_24px] opacity-[0.02] -z-10"></div>
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16" x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-600" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="text-sm font-bold uppercase tracking-[0.15em] text-emerald-600 mb-3">FAQ</div>
                <h2 x-show="shown" x-transition:enter="transition duration-700 delay-100" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-3xl sm:text-4xl font-extrabold text-slate-800 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-4" x-data="{active: null, shown: false}" x-intersect="shown=true">
                @foreach([
                    ['q' => 'Apakah saya harus mengunduh aplikasi untuk melihat grafik pertumbuhan anak?', 'a' => 'Tidak. NutriGen menggunakan sistem Magic Link via WhatsApp sehingga Orang Tua bisa langsung melihat data kurva pertumbuhan (Z-Score WHO) melalui browser smartphone tanpa perlu menginstal aplikasi tambahan.'],
                    ['q' => 'Siapa saja yang bisa melakukan validasi stunting?', 'a' => 'Validasi klinis dan penetapan status gizi (Normal/Stunting/Gizi Buruk) hanya bisa dilakukan oleh Ahli Gizi atau petugas terlatih di Puskesmas. Kader di lapangan hanya bertugas menginput data mentah TB/BB.'],
                    ['q' => 'Apakah data balita terjamin keamanannya?', 'a' => 'Sangat terjamin. Kami mematuhi standar privasi data rekam medis. Akses berlapis diterapkan dari level Kader, Puskesmas, hingga Dinas Kesehatan (Super Admin) dengan autentikasi enkripsi standar industri.'],
                    ['q' => 'Bagaimana cara Puskesmas wilayah kami bergabung dengan NutriGen?', 'a' => 'Pendaftaran instansi Puskesmas baru dan wilayah kerjanya dikelola langsung oleh administrator tingkat Dinas Kesehatan (Super Admin). Silakan hubungi perwakilan Dinkes wilayah Anda.'],
                ] as $i => $faq)
                <div x-show="shown" x-transition:enter="transition duration-500 delay-{{ $i * 100 }}" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm transition-all duration-300 hover:border-emerald-200"
                     :class="{'ring-2 ring-emerald-50 border-emerald-200 shadow-md': active === {{ $i }}}">
                    <button @click="active !== {{ $i }} ? active = {{ $i }} : active = null" 
                            class="w-full px-6 py-5 text-left flex items-center justify-between focus:outline-none">
                        <span class="font-bold text-slate-800 text-base sm:text-lg pr-4" :class="{'text-emerald-700': active === {{ $i }}}">{{ $faq['q'] }}</span>
                        <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center transition-colors duration-300"
                             :class="active === {{ $i }} ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400'">
                            <svg class="w-5 h-5 transform transition-transform duration-300" :class="{'rotate-180': active === {{ $i }}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </button>
                    <div x-show="active === {{ $i }}" x-collapse>
                        <div class="px-6 pb-6 text-slate-500 leading-relaxed font-medium text-sm sm:text-base">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 6: MEET THE TEAM
    ============================================== --}}
    <section class="py-24 relative overflow-hidden">
        {{-- Vibrant Background Layer --}}
        <div class="absolute inset-0 bg-slate-50 -z-30"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:24px_24px] opacity-[0.03] -z-20"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] bg-gradient-to-r from-emerald-200/40 to-teal-200/40 blur-[80px] rounded-full -z-10 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-white border border-emerald-200 text-emerald-700 font-bold text-[11px] px-4 py-1.5 rounded-full mb-6 tracking-widest uppercase shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Tim Pengembang
            </div>
            
            <div class="bg-white rounded-[2.5rem] p-10 md:p-14 shadow-[0_8px_30px_rgba(0,0,0,0.06)] border border-slate-200 relative transition-all duration-300 hover:shadow-[0_20px_50px_-12px_rgba(16,185,129,0.15)] group overflow-hidden">
                {{-- Decorative Card Elements --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-50 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none transition-transform duration-700 group-hover:scale-110"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-teal-50 rounded-full blur-3xl -ml-20 -mb-20 pointer-events-none transition-transform duration-700 group-hover:scale-110"></div>

                <div class="relative z-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight mb-6">Built by <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Kelompok 5 Mahasiswa</span></h2>
                    <p class="text-slate-600 leading-relaxed font-medium mb-8 max-w-2xl mx-auto">
                        NutriGen dikembangkan oleh kelompok berisi 5 mahasiswa UIN Ar-Raniry Banda Aceh dalam Project Akhir Praktikum Laravel (UAS Pemrograman Web) untuk menghadirkan solusi digital pemantauan gizi balita dan penanganan stunting berbasis Posyandu.
                    </p>
                    
                    <div class="flex flex-wrap justify-center gap-3 mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 shadow-sm"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> UIN Ar-Raniry Banda Aceh</span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 shadow-sm"><span class="w-2 h-2 rounded-full bg-teal-500"></span> Prodi Teknologi Informasi</span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200 shadow-sm"><span class="w-2 h-2 rounded-full bg-cyan-500"></span> 5 Anggota Kelompok</span>
                    </div>

                    <a href="{{ route('team') }}" class="bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-900 hover:to-black text-white font-bold py-3.5 px-8 rounded-full transition-all duration-300 inline-flex items-center gap-2 text-sm shadow-[0_8px_20px_rgba(15,23,42,0.2)] hover:shadow-[0_8px_25px_rgba(16,185,129,0.25)] hover:-translate-y-0.5">
                        Kenali Tim Kami Lebih Dekat <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- =============================================
         SECTION 7: CTA SECTION
    ============================================== --}}
    <section class="bg-white text-slate-800 relative overflow-hidden border-t border-slate-100">
        {{-- Decorative Background Elements --}}
        <div class="absolute inset-0 bg-gradient-to-b from-white via-emerald-50/30 to-teal-50/50 -z-20"></div>
        
        {{-- Soft Glow Blobs --}}
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-emerald-200/30 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2 -z-10 pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-teal-200/20 rounded-full blur-[100px] translate-x-1/3 translate-y-1/3 -z-10 pointer-events-none"></div>

        <div class="py-28 text-center relative z-10" x-data="{shown:false}" x-intersect="shown=true">
            {{-- Floating Decorative Icons --}}
            <div class="absolute top-20 left-[15%] text-emerald-300/40 float-anim hidden md:block">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </div>
            <div class="absolute bottom-32 right-[15%] text-teal-300/40 float-anim-2 hidden md:block">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>

            <div x-show="shown" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0" class="relative">
                <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur border border-emerald-200 text-emerald-700 font-bold text-[11px] px-4 py-1.5 rounded-full mb-8 tracking-widest uppercase shadow-sm">
                    Mulai Digunakan Hari Ini
                </div>
                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-6">
                    Beralih ke <span class="gradient-text">NutriGen</span> Sekarang
                </h2>
                <p class="text-slate-500 max-w-lg mx-auto leading-relaxed mb-10 text-base font-medium">Bergabunglah dengan ekosistem kesehatan modern. Akses sistem pelaporan dan validasi klinis stunting terintegrasi untuk wilayah Anda dengan sekali klik.</p>
                <div class="flex justify-center w-full px-4 sm:px-0">
                    <a href="{{ route('login') }}" class="btn-primary-saas text-white font-bold px-6 py-4 sm:px-12 sm:py-5 w-full sm:w-auto rounded-2xl text-center text-sm sm:text-lg inline-flex items-center justify-center gap-2 sm:gap-3 shadow-[0_8px_30px_rgb(16,185,129,0.3)] hover:shadow-[0_8px_30px_rgb(16,185,129,0.45)] ring-4 ring-emerald-50">
                        Login ke Dashboard Utama
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.public-footer')

</div>
@endsection
