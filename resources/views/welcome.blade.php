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
         SECTION 5: INTERACTIVE APP-SHELL SHOWCASE
    ============================================== --}}
    <section id="video-demo" class="py-24 bg-gradient-to-b from-white via-emerald-50/35 to-white relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[900px] h-[520px] bg-gradient-to-r from-emerald-200/30 via-teal-100/30 to-cyan-200/30 blur-[110px] rounded-full -z-10 pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center mb-12" x-data="{shown:false}" x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-600" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-[0.15em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Interactive Preview
                </div>
                <h2 x-show="shown" x-transition:enter="transition duration-700 delay-100" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-tight mb-4 leading-tight">
                    Jelajahi <span class="gradient-text">4 Portal Terintegrasi</span> Secara Langsung
                </h2>
                <p class="text-slate-500 text-sm sm:text-base font-medium max-w-2xl mx-auto leading-relaxed">
                    Pilih peran di bawah untuk mencoba simulasi alur kerja Kader, Puskesmas, Buku KIA Orang Tua, hingga Super Admin Dinas Kesehatan.
                </p>
            </div>

            <div class="relative rounded-[1.75rem] overflow-hidden shadow-[0_32px_70px_-18px_rgba(15,23,42,0.16)] border border-slate-200/80 bg-white ring-1 ring-emerald-500/10"
                 x-data="{
                    tab: 'kader',
                    shown: false,
                    copied: false,
                    selectedChild: 0,
                    puskStatus: 'pending',
                    children: [
                        { name: 'Muhammad Al-Fatih', age: '14 bln', bb: '10.1 kg', tb: '78.2 cm', bbu: '+0.24 SD', tbu: '-0.18 SD', bbt: '+0.42 SD', status: 'Normal', tone: 'emerald' },
                        { name: 'Khadijah Azzahra', age: '18 bln', bb: '8.4 kg', tb: '73.5 cm', bbu: '-1.92 SD', tbu: '-2.34 SD', bbt: '-0.85 SD', status: 'Stunting', tone: 'rose' },
                        { name: 'Safiyya Salsabila', age: '15 bln', bb: '8.9 kg', tb: '74.8 cm', bbu: '-1.15 SD', tbu: '-1.48 SD', bbt: '-0.40 SD', status: 'Risiko', tone: 'amber' }
                    ],
                    demoEmail() {
                        return this.tab === 'kader' ? 'kader@nutrigen.com'
                            : this.tab === 'puskesmas' ? 'puskesmas@nutrigen.com'
                            : this.tab === 'ibu' ? 'ibu1@nutrigen.com'
                            : 'kemenkes@nutrigen.go.id';
                    },
                    copyEmail() {
                        if (navigator.clipboard) {
                            navigator.clipboard.writeText(this.demoEmail());
                        }
                        this.copied = true;
                        setTimeout(() => this.copied = false, 1800);
                    }
                 }"
                 x-intersect="shown=true">
                <div x-show="shown" x-transition:enter="transition duration-700 delay-150" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">

                    {{-- Browser Chrome Top Bar --}}
                    <div class="bg-slate-100/90 backdrop-blur px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        </div>

                        <div class="flex-1 min-w-[210px] max-w-xl bg-white rounded-xl px-3.5 py-1.5 text-xs text-slate-600 font-medium shadow-sm border border-slate-200/70 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 truncate">
                                <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span class="truncate font-mono text-[11px]" x-text="'127.0.0.1:8000/' + (tab === 'kader' ? 'kader/dashboard' : tab === 'puskesmas' ? 'puskesmas/validasi' : tab === 'ibu' ? 'portal-ibu/dashboard?signed=valid' : 'super-admin/dashboard')"></span>
                            </div>
                            <span class="hidden md:inline-flex text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">HTTP 200</span>
                        </div>

                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition-colors shadow-sm">
                            Buka Aplikasi
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>

                    {{-- Portal Role Selector Bar --}}
                    <div class="px-4 sm:px-6 py-3.5 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="tab = 'kader'"
                                    :class="tab === 'kader' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/20 border-emerald-600' : 'bg-slate-50 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border-slate-200'"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border transition-all duration-200">
                                <span class="w-2 h-2 rounded-full" :class="tab === 'kader' ? 'bg-white' : 'bg-emerald-500'"></span>
                                1. Portal Kader
                            </button>
                            <button type="button" @click="tab = 'puskesmas'"
                                    :class="tab === 'puskesmas' ? 'bg-teal-600 text-white shadow-md shadow-teal-500/20 border-teal-600' : 'bg-slate-50 text-slate-600 hover:bg-teal-50 hover:text-teal-700 border-slate-200'"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border transition-all duration-200">
                                <span class="w-2 h-2 rounded-full" :class="tab === 'puskesmas' ? 'bg-white' : 'bg-teal-500'"></span>
                                2. Portal Puskesmas
                            </button>
                            <button type="button" @click="tab = 'ibu'"
                                    :class="tab === 'ibu' ? 'bg-cyan-600 text-white shadow-md shadow-cyan-500/20 border-cyan-600' : 'bg-slate-50 text-slate-600 hover:bg-cyan-50 hover:text-cyan-700 border-slate-200'"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border transition-all duration-200">
                                <span class="w-2 h-2 rounded-full" :class="tab === 'ibu' ? 'bg-white' : 'bg-cyan-500'"></span>
                                3. Portal Ibu (E-KIA)
                            </button>
                            <button type="button" @click="tab = 'admin'"
                                    :class="tab === 'admin' ? 'bg-slate-900 text-white shadow-md border-slate-900' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border-slate-200'"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border transition-all duration-200">
                                <span class="w-2 h-2 rounded-full" :class="tab === 'admin' ? 'bg-emerald-400' : 'bg-slate-500'"></span>
                                4. Super Admin
                            </button>
                        </div>

                        <div class="text-[11px] font-semibold text-slate-400 hidden lg:flex items-center gap-1.5">
                            <span>Role Middleware:</span>
                            <code class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono" x-text="tab === 'admin' ? 'role:super_admin' : tab === 'ibu' ? 'signed + anti-IDOR' : 'role:' + tab"></code>
                        </div>
                    </div>

                    {{-- App Shell Body (Sidebar + Interactive Workspace) --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[420px]">

                        {{-- Dark Slate Mini App Sidebar --}}
                        <div class="lg:col-span-3 bg-slate-900 text-white p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2.5 pb-4 mb-5 border-b border-slate-800">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center font-black text-slate-900 text-sm">N</div>
                                    <div>
                                        <p class="text-sm font-extrabold leading-none">NutriGen</p>
                                        <p class="text-[10px] text-emerald-400 font-semibold mt-1 uppercase tracking-wider"
                                           x-text="tab === 'kader' ? 'Portal Kader' : tab === 'puskesmas' ? 'Portal Puskesmas' : tab === 'ibu' ? 'Buku KIA Digital' : 'Dinkes Pusat'"></p>
                                    </div>
                                </div>

                                {{-- Role-specific Menu Preview --}}
                                <div class="space-y-1.5 text-xs font-semibold">
                                    <template x-if="tab === 'kader'">
                                        <div class="space-y-1.5">
                                            <div class="px-3 py-2 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Dashboard &amp; KPI</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400 bg-slate-800/40">Data Balita (CRUD)</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Ukur &amp; Z-Score WHO</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Jadwal &amp; Notif WA</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Laporan PDF / Excel</div>
                                        </div>
                                    </template>
                                    <template x-if="tab === 'puskesmas'">
                                        <div class="space-y-1.5">
                                            <div class="px-3 py-2 rounded-lg bg-teal-500/20 text-teal-300 border border-teal-500/30">Antrean Validasi</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400 bg-slate-800/40">Direktori Balita</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Kelola Posyandu &amp; Kader</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Rekap &amp; Cetak Wilayah</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Pengaturan Institusi</div>
                                        </div>
                                    </template>
                                    <template x-if="tab === 'ibu'">
                                        <div class="space-y-1.5">
                                            <div class="px-3 py-2 rounded-lg bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">Rapor Gizi Anak</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400 bg-slate-800/40">Kurva Pertumbuhan WHO</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Riwayat Penimbangan</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Profil Posyandu &amp; Kader</div>
                                        </div>
                                    </template>
                                    <template x-if="tab === 'admin'">
                                        <div class="space-y-1.5">
                                            <div class="px-3 py-2 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Dashboard Nasional</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400 bg-slate-800/40">Master Puskesmas (CRUD)</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Laporan Prevalensi</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Audit Log Aktivitas</div>
                                            <div class="px-3 py-2 rounded-lg text-slate-400">Pengaturan Sistem</div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Demo Credential Box inside Sidebar --}}
                            <div class="mt-6 pt-4 border-t border-slate-800 space-y-2.5">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Akun Demo Siap Uji</div>
                                <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/80">
                                    <p class="text-[11px] font-mono text-emerald-300 truncate" x-text="demoEmail()"></p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Pass: <span class="text-white font-semibold" x-text="tab === 'admin' ? 'Kemenkes2026!' : 'password'"></span></p>
                                </div>
                                <button type="button" @click="copyEmail()"
                                        class="w-full py-2 px-3 rounded-lg bg-slate-800 hover:bg-emerald-600 text-slate-200 hover:text-white text-[11px] font-bold transition-colors border border-slate-700">
                                    <span x-text="copied ? 'Email Tersalin!' : 'Salin Email Demo'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Right Interactive Canvas --}}
                        <div class="lg:col-span-9 p-5 sm:p-7 bg-slate-50/70">

                            {{-- TAB 1: KADER WORKSPACE --}}
                            <div x-show="tab === 'kader'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Posyandu Bunga Tanjung VII • Operasi CRUD &amp; Antropometri</p>
                                        <h3 class="text-xl font-extrabold text-slate-900">Penimbangan Balita &amp; Kalkulasi Z-Score WHO</h3>
                                    </div>
                                    <div class="flex gap-2">
                                        <span class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm">80 Balita</span>
                                        <span class="px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700">68 Normal</span>
                                        <span class="px-3 py-1 rounded-lg bg-amber-50 border border-amber-200 text-xs font-bold text-amber-700">12 Pantau</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
                                    {{-- Clickable Measurement Table --}}
                                    <div class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                                            <span class="text-xs font-bold text-slate-700">Klik baris balita untuk cek Z-Score WHO:</span>
                                            <span class="text-[10px] font-semibold text-slate-400">Simulasi Interaktif</span>
                                        </div>
                                        <div class="divide-y divide-slate-100">
                                            <template x-for="(child, idx) in children" :key="idx">
                                                <button type="button" @click="selectedChild = idx"
                                                        :class="selectedChild === idx ? 'bg-emerald-50/70' : 'hover:bg-slate-50'"
                                                        class="w-full px-4 py-3.5 text-left flex items-center justify-between gap-3 transition-colors">
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-800" x-text="child.name"></p>
                                                        <p class="text-xs text-slate-500" x-text="child.age + ' • BB ' + child.bb + ' • TB ' + child.tb"></p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                                                          :class="child.tone === 'emerald' ? 'bg-emerald-100 text-emerald-700' : child.tone === 'rose' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'"
                                                          x-text="child.status"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Live Z-Score Inspector Card --}}
                                    <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex flex-col justify-between space-y-4">
                                        <div>
                                            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                                <div>
                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Hasil WHO 2006 (LMS)</p>
                                                    <p class="text-sm font-extrabold text-slate-800" x-text="children[selectedChild].name"></p>
                                                </div>
                                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold"
                                                      :class="children[selectedChild].tone === 'emerald' ? 'bg-emerald-100 text-emerald-700' : children[selectedChild].tone === 'rose' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'"
                                                      x-text="children[selectedChild].status"></span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                                    <p class="text-[10px] font-bold text-slate-400">BB / U</p>
                                                    <p class="text-xs font-black text-slate-800 mt-1" x-text="children[selectedChild].bbu"></p>
                                                </div>
                                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                                    <p class="text-[10px] font-bold text-slate-400">TB / U</p>
                                                    <p class="text-xs font-black text-slate-800 mt-1" x-text="children[selectedChild].tbu"></p>
                                                </div>
                                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                                    <p class="text-[10px] font-bold text-slate-400">BB / TB</p>
                                                    <p class="text-xs font-black text-slate-800 mt-1" x-text="children[selectedChild].bbt"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                            <span class="text-slate-500 font-medium">Siap kirim sesi ke Puskesmas</span>
                                            <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700">Login Kader &rarr;</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 2: PUSKESMAS WORKSPACE --}}
                            <div x-show="tab === 'puskesmas'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Puskesmas Kuta Alam • Validasi Klinis Berjenjang</p>
                                        <h3 class="text-xl font-extrabold text-slate-900">Antrean Persetujuan Pengukuran Posyandu</h3>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold"
                                          :class="puskStatus === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                                          x-text="puskStatus === 'approved' ? 'Status: Approved & Notif Terkirim' : 'Status: Menunggu Validasi'"></span>
                                </div>

                                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                        <div>
                                            <p class="text-sm font-extrabold text-slate-800">Khadijah Azzahra (18 Bulan) — Posyandu Bunga Tanjung VII</p>
                                            <p class="text-xs text-slate-500 mt-0.5">BB: 8.4 kg • TB: 73.5 cm • Z-Score TB/U: <strong class="text-rose-600">-2.34 SD (Stunting)</strong></p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="puskStatus = puskStatus === 'approved' ? 'pending' : 'approved'"
                                                    :class="puskStatus === 'approved' ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-teal-600 text-white hover:bg-teal-700 shadow-sm'"
                                                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all">
                                                <span x-text="puskStatus === 'approved' ? 'Reset Simulasi' : 'Simulasi Setujui Validasi'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                            <p class="text-slate-400 font-bold uppercase text-[10px]">Validator Tercatat</p>
                                            <p class="font-bold text-slate-800 mt-1">dr. Cut Nyak Sarah, S.Gz</p>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                            <p class="text-slate-400 font-bold uppercase text-[10px]">Log Notifikasi WA</p>
                                            <p class="font-bold mt-1" :class="puskStatus === 'approved' ? 'text-emerald-600' : 'text-slate-600'"
                                               x-text="puskStatus === 'approved' ? 'Tercatat di notification_logs' : 'Menunggu approval'"></p>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                            <p class="text-slate-400 font-bold uppercase text-[10px]">Ekspor Laporan</p>
                                            <p class="font-bold text-slate-800 mt-1">PDF Resmi, Excel &amp; CSV</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 3: PORTAL IBU WORKSPACE --}}
                            <div x-show="tab === 'ibu'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-cyan-600">Buku KIA Digital • Signed URL Anti-IDOR</p>
                                        <h3 class="text-xl font-extrabold text-slate-900">Rapor Pertumbuhan &amp; Kurva WHO Anak</h3>
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">Gizi Normal</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                    <div class="md:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <p class="text-xs font-bold text-slate-700">Kurva Pertumbuhan Berat Badan (BB/U)</p>
                                            <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Rentang Normal WHO</span>
                                        </div>
                                        <svg viewBox="0 0 320 120" class="w-full h-32">
                                            <rect x="0" y="22" width="320" height="58" rx="6" fill="#ecfdf5" />
                                            <line x1="0" y1="51" x2="320" y2="51" stroke="#a7f3d0" stroke-dasharray="4 4" stroke-width="1.5" />
                                            <polyline fill="none" stroke="#0891b2" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" points="18,86 78,74 138,63 198,53 258,43 302,35" />
                                            <circle cx="18" cy="86" r="4" fill="#0891b2" />
                                            <circle cx="78" cy="74" r="4" fill="#0891b2" />
                                            <circle cx="138" cy="63" r="4" fill="#0891b2" />
                                            <circle cx="198" cy="53" r="4" fill="#0891b2" />
                                            <circle cx="258" cy="43" r="4" fill="#0891b2" />
                                            <circle cx="302" cy="35" r="5" fill="#10b981" stroke="#ffffff" stroke-width="2" />
                                        </svg>
                                        <div class="flex justify-between text-[10px] text-slate-400 font-semibold mt-1">
                                            <span>Bln 9</span><span>Bln 10</span><span>Bln 11</span><span>Bln 12</span><span>Bln 13</span><span>Bln 14</span>
                                        </div>
                                    </div>

                                    <div class="md:col-span-5 space-y-3">
                                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Anak Terhubung</p>
                                            <p class="text-sm font-extrabold text-slate-800 mt-1">Muhammad Al-Fatih (14 Bln)</p>
                                            <p class="text-xs text-slate-500 mt-1">Indeks BB/U: Normal • TB/U: Sesuai Usia</p>
                                        </div>
                                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Proteksi Akses</p>
                                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">Hanya membuka data anak milik orang tua bersangkutan lewat <code class="px-1 bg-slate-100 rounded text-[11px]">signed</code> URL.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 4: SUPER ADMIN WORKSPACE --}}
                            <div x-show="tab === 'admin'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kementerian / Dinkes • Kontrol Sistem Nasional</p>
                                        <h3 class="text-xl font-extrabold text-slate-900">Monitoring Lintas Wilayah &amp; Audit Log</h3>
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-slate-900 text-white text-xs font-bold">12 Tabel Relasional</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                    <div class="md:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-3">
                                        <p class="text-xs font-bold text-slate-700">Cakupan Penimbangan Posyandu</p>
                                        <div class="space-y-2.5 text-xs">
                                            <div>
                                                <div class="flex justify-between font-semibold text-slate-700 mb-1"><span>Posyandu Bunga Tanjung VII</span><span>92%</span></div>
                                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-emerald-500 rounded-full w-[92%]"></div></div>
                                            </div>
                                            <div>
                                                <div class="flex justify-between font-semibold text-slate-700 mb-1"><span>Posyandu Melati Sejahtera</span><span>85%</span></div>
                                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-teal-500 rounded-full w-[85%]"></div></div>
                                            </div>
                                            <div>
                                                <div class="flex justify-between font-semibold text-slate-700 mb-1"><span>Posyandu Cempaka Harapan</span><span>78%</span></div>
                                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-cyan-500 rounded-full w-[78%]"></div></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="md:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-2.5">
                                        <p class="text-xs font-bold text-slate-700">Audit Log Aktivitas Terbaru</p>
                                        <div class="space-y-2 text-[11px]">
                                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex justify-between">
                                                <span class="font-semibold text-slate-700">Update pengaturan ambang stunting</span>
                                                <span class="text-emerald-600 font-bold">update</span>
                                            </div>
                                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex justify-between">
                                                <span class="font-semibold text-slate-700">Tambah data Puskesmas wilayah</span>
                                                <span class="text-cyan-600 font-bold">create</span>
                                            </div>
                                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex justify-between">
                                                <span class="font-semibold text-slate-700">Login operator Puskesmas</span>
                                                <span class="text-slate-500 font-bold">login</span>
                                            </div>
                                        </div>
                                    </div>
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
