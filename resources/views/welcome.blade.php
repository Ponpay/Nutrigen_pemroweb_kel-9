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
    
    /* Floating & Showcase Visual Animations */
    @keyframes floatY { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
    @keyframes drawCurve { from { stroke-dashoffset: 420; } to { stroke-dashoffset: 0; } }
    @keyframes gaugeSweep { from { stroke-dashoffset: 330; } to { stroke-dashoffset: 72; } }
    @keyframes barGrow { from { transform: scaleY(0); } to { transform: scaleY(1); } }
    @keyframes pulseTravel { 0% { offset-distance: 0%; opacity: 0; } 20% { opacity: 1; } 80% { opacity: 1; } 100% { offset-distance: 100%; opacity: 0; } }
    .float-anim { animation: floatY 6s ease-in-out infinite; }
    .float-anim-2 { animation: floatY 7s ease-in-out infinite; animation-delay: -2s; }
    .anim-draw-curve { stroke-dasharray: 420; animation: drawCurve 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    .anim-gauge { stroke-dasharray: 330; animation: gaugeSweep 1.1s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    .anim-bar { transform-origin: bottom; animation: barGrow 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards; }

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
         SECTION 5: SIMPLE ANIMATED PORTAL SHOWCASE
    ============================================== --}}
    <section id="video-demo" class="py-24 sm:py-32 bg-white border-t border-slate-100" x-data="{ tab: 'kader' }">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">

            {{-- Clean Centered Heading --}}
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-[-0.03em] leading-tight mb-3">
                    Satu Alur. Empat Peran.
                </h2>
                <p class="text-slate-500 text-base sm:text-lg font-medium">
                    Pilih peran di bawah untuk melihat bagaimana NutriGen bekerja.
                </p>
            </div>

            {{-- Minimal Pill Switcher --}}
            <div class="flex flex-wrap justify-center gap-2.5 mb-10">
                @foreach([
                    ['id' => 'kader', 'label' => 'Kader Posyandu'],
                    ['id' => 'puskesmas', 'label' => 'Puskesmas'],
                    ['id' => 'ibu', 'label' => 'Orang Tua'],
                    ['id' => 'admin', 'label' => 'Super Admin'],
                ] as $item)
                <button type="button" @click="tab = '{{ $item['id'] }}'"
                        :class="tab === '{{ $item['id'] }}'
                            ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/15 -translate-y-0.5'
                            : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                        class="px-5 py-2.5 rounded-full text-sm font-bold transition-all duration-300">
                    {{ $item['label'] }}
                </button>
                @endforeach
            </div>

            {{-- Single Spacious Visual Stage --}}
            <div class="relative rounded-[2.25rem] bg-gradient-to-br from-slate-50 via-white to-emerald-50/50 border border-slate-200/80 p-8 sm:p-12 lg:p-14 shadow-[0_28px_70px_-24px_rgba(16,185,129,0.22)] overflow-hidden">

                {{-- TAB 1: KADER --}}
                <div x-show="tab === 'kader'"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">01 · Kader Posyandu</span>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Catat timbang dalam hitungan detik
                        </h3>
                        <p class="text-slate-500 text-base leading-relaxed">
                            Input berat dan tinggi badan balita langsung terhitung otomatis ke standar Z-Score WHO 2006.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg shadow-emerald-500/25 hover:-translate-y-0.5 transition-all duration-300">
                                Coba Portal Kader
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex items-center justify-center relative min-h-[260px]">
                        {{-- Floating Weight Chip --}}
                        <div class="float-anim absolute top-2 left-4 sm:left-10 bg-white px-4 py-2.5 rounded-2xl shadow-lg shadow-slate-200/70 border border-slate-100 z-20">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Berat Badan</p>
                            <p class="text-lg font-black text-slate-900 tabular-nums">10.1 kg</p>
                        </div>

                        {{-- Animated Radial Z-Score Gauge --}}
                        <div class="relative w-56 h-56 flex items-center justify-center">
                            <svg viewBox="0 0 140 140" class="w-full h-full -rotate-90">
                                <circle cx="70" cy="70" r="52" fill="none" stroke="#e2e8f0" stroke-width="12" />
                                <circle cx="70" cy="70" r="52" fill="none" stroke="url(#kaderGrad)" stroke-width="12" stroke-linecap="round"
                                        :class="tab === 'kader' ? 'anim-gauge' : ''" />
                                <defs>
                                    <linearGradient id="kaderGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#10b981" />
                                        <stop offset="100%" stop-color="#06b6d4" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-3xl font-black text-slate-900 tabular-nums">+0.24</span>
                                <span class="text-xs font-bold text-emerald-600 mt-0.5">Z-Score Normal</span>
                            </div>
                        </div>

                        {{-- Floating Height Chip --}}
                        <div class="float-anim-2 absolute bottom-2 right-4 sm:right-10 bg-white px-4 py-2.5 rounded-2xl shadow-lg shadow-slate-200/70 border border-slate-100 z-20">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tinggi Badan</p>
                            <p class="text-lg font-black text-slate-900 tabular-nums">78.2 cm</p>
                        </div>
                    </div>
                </div>

                {{-- TAB 2: PUSKESMAS --}}
                <div x-show="tab === 'puskesmas'" style="display: none;"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-teal-600">02 · Puskesmas</span>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Validasi klinis yang presisi &amp; cepat
                        </h3>
                        <p class="text-slate-500 text-base leading-relaxed">
                            Ahli gizi meninjau sesi Posyandu dan menyetujui status gizi anak sebelum rapor dikirim ke orang tua.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold shadow-lg shadow-teal-500/25 hover:-translate-y-0.5 transition-all duration-300">
                                Coba Portal Puskesmas
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex items-center justify-center min-h-[260px]">
                        <div class="flex flex-col sm:flex-row items-center gap-6 sm:gap-8">
                            <div class="float-anim bg-white px-6 py-5 rounded-3xl shadow-md border border-slate-100 text-center w-44">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 font-black text-sm">1</div>
                                <p class="text-sm font-extrabold text-slate-800">Data Kader</p>
                                <p class="text-xs text-slate-400 mt-0.5">Menunggu Review</p>
                            </div>

                            <div class="flex items-center gap-1.5 text-emerald-500">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>

                            <div class="float-anim-2 bg-slate-900 text-white px-6 py-5 rounded-3xl shadow-xl text-center w-44 relative">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <p class="text-sm font-extrabold">Tervalidasi</p>
                                <p class="text-xs text-emerald-300 mt-0.5">Rapor KIA Terbit</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 3: ORANG TUA --}}
                <div x-show="tab === 'ibu'" style="display: none;"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-cyan-600">03 · Orang Tua (E-KIA)</span>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Pantau kurva anak dari WhatsApp
                        </h3>
                        <p class="text-slate-500 text-base leading-relaxed">
                            Orang tua membuka tautan unik bertanda tangan digital untuk melihat grafik pertumbuhan WHO secara aman.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-bold shadow-lg shadow-cyan-500/25 hover:-translate-y-0.5 transition-all duration-300">
                                Coba Portal Ibu
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex items-center justify-center min-h-[260px]">
                        <div class="w-full max-w-md bg-white rounded-3xl p-6 shadow-xl shadow-cyan-500/10 border border-slate-100">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-bold text-slate-500">Kurva Pertumbuhan WHO</span>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Normal</span>
                            </div>
                            <svg viewBox="0 0 320 120" class="w-full h-36 overflow-visible">
                                <rect x="0" y="22" width="320" height="62" rx="10" fill="#ecfdf5" />
                                <path d="M 16 92 C 80 78, 160 58, 300 28" fill="none" stroke="url(#curveGrad)" stroke-width="4" stroke-linecap="round"
                                      :class="tab === 'ibu' ? 'anim-draw-curve' : ''" />
                                <circle cx="300" cy="28" r="6" fill="#10b981" stroke="#ffffff" stroke-width="2.5" />
                                <circle cx="300" cy="28" r="11" fill="#10b981" opacity="0.25" class="animate-ping" />
                                <defs>
                                    <linearGradient id="curveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#06b6d4" />
                                        <stop offset="100%" stop-color="#10b981" />
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- TAB 4: SUPER ADMIN --}}
                <div x-show="tab === 'admin'" style="display: none;"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-500">04 · Super Admin</span>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Kendali penuh lintas wilayah
                        </h3>
                        <p class="text-slate-500 text-base leading-relaxed">
                            Pantau capaian penimbangan seluruh Puskesmas, kelola master data, dan awasi log aktivitas sistem.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-900 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg shadow-slate-900/20 hover:-translate-y-0.5 transition-all duration-300">
                                Coba Super Admin
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex items-center justify-center min-h-[260px]">
                        <div class="w-full max-w-md bg-white rounded-3xl p-7 shadow-xl shadow-slate-200/70 border border-slate-100">
                            <div class="flex items-end justify-center gap-6 h-40">
                                <div class="flex flex-col items-center gap-2 h-full justify-end">
                                    <span class="text-xs font-black text-emerald-600 tabular-nums">92%</span>
                                    <div class="w-12 rounded-2xl bg-gradient-to-t from-emerald-500 to-teal-400 h-[85%]" :class="tab === 'admin' ? 'anim-bar' : ''"></div>
                                    <span class="text-[11px] font-bold text-slate-400">Lampulo</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 h-full justify-end">
                                    <span class="text-xs font-black text-teal-600 tabular-nums">85%</span>
                                    <div class="w-12 rounded-2xl bg-gradient-to-t from-teal-500 to-cyan-400 h-[72%]" :class="tab === 'admin' ? 'anim-bar' : ''"></div>
                                    <span class="text-[11px] font-bold text-slate-400">Peunayong</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 h-full justify-end">
                                    <span class="text-xs font-black text-cyan-600 tabular-nums">78%</span>
                                    <div class="w-12 rounded-2xl bg-gradient-to-t from-cyan-500 to-sky-400 h-[62%]" :class="tab === 'admin' ? 'anim-bar' : ''"></div>
                                    <span class="text-[11px] font-bold text-slate-400">Bandar Baru</span>
                                </div>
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
