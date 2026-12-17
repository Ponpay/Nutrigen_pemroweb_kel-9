<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | NutriGen - Sistem Pemantauan Gizi & Stunting</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-nutrigen.png') }}">

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #f0fdf9;
            background-image:
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.14) 0px, transparent 52%),
                radial-gradient(at 100% 100%, rgba(8, 145, 178, 0.14) 0px, transparent 50%),
                radial-gradient(at 80% 10%, rgba(45, 212, 191, 0.10) 0px, transparent 42%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .bg-grid-subtle {
            background-image: radial-gradient(rgba(13, 148, 136, 0.12) 1px, transparent 1px);
            background-size: 26px 26px;
        }

        .brand-showcase {
            background: linear-gradient(145deg, #10b981 0%, #0d9488 52%, #0891b2 100%);
            position: relative;
            overflow: hidden;
        }

        .showcase-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.18) 1.25px, transparent 1.25px);
            background-size: 22px 22px;
        }

        @keyframes revealFrame {
            0% { opacity: 0; transform: translateY(24px) scale(0.985); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes staggerUp {
            0% { opacity: 0; transform: translateY(14px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatGentle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @keyframes spinOrbit {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes drawWave {
            0% { stroke-dashoffset: 260; }
            100% { stroke-dashoffset: 0; }
        }

        .animate-reveal {
            opacity: 0;
            animation: revealFrame 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .stagger-item {
            opacity: 0;
            animation: staggerUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-float-gentle {
            animation: floatGentle 6s ease-in-out infinite;
        }

        .animate-orbit {
            animation: spinOrbit 28s linear infinite;
        }

        .animate-wave-path {
            stroke-dasharray: 260;
            stroke-dashoffset: 260;
            animation: drawWave 1.8s cubic-bezier(0.22, 1, 0.36, 1) 0.25s forwards;
        }

        .modern-input {
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
        }

        .modern-input:hover {
            border-color: #cbd5e1;
        }

        .modern-input:focus {
            background: #ffffff;
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.14);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-reveal,
            .stagger-item,
            .animate-float-gentle,
            .animate-orbit,
            .animate-wave-path {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                stroke-dashoffset: 0 !important;
            }
        }
    </style>
</head>
<body class="antialiased text-slate-800 relative flex items-center justify-center min-h-screen lg:p-6">

    <!-- Subtle Ambient Mesh Grid -->
    <div class="fixed inset-0 bg-grid-subtle pointer-events-none opacity-60"></div>

    <!-- Floating Ambient Blobs (Soft Luminous) -->
    <div class="fixed -top-32 -left-24 w-96 h-96 rounded-full bg-emerald-300/20 blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-32 -right-24 w-[28rem] h-[28rem] rounded-full bg-cyan-300/20 blur-3xl pointer-events-none"></div>

    <!-- Main Architectural Card -->
    <div class="w-full min-h-screen lg:min-h-[600px] lg:max-w-[1040px] bg-white lg:rounded-[2rem] lg:shadow-[0_32px_90px_-20px_rgba(13,148,136,0.22)] lg:border lg:border-white/90 flex flex-col lg:flex-row relative z-10 lg:overflow-hidden animate-reveal">

        <!-- Left Brand & Kinetic Telemetry Panel -->
        <div class="brand-showcase lg:w-[47%] text-white flex flex-col justify-between p-7 sm:p-10 lg:p-11 min-h-[260px] lg:min-h-0">
            <div class="absolute inset-0 showcase-dots opacity-45 pointer-events-none"></div>
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-20 w-72 h-72 rounded-full bg-cyan-300/20 blur-2xl pointer-events-none"></div>

            <!-- Top Row: Brand Logo Badge + Back Home -->
            <div class="relative z-10 flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                    <span class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-teal-900/15 flex items-center justify-center p-2 transition-transform duration-300 group-hover:scale-105">
                        <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="Logo NutriGen" class="w-full h-full object-contain">
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-white leading-none">NutriGen</span>
                        <span class="block text-[11px] font-medium text-emerald-50/85 mt-1">Platform Gizi &amp; Stunting</span>
                    </div>
                </a>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-xs font-semibold text-white transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Beranda
                </a>
            </div>

            <!-- Centerpiece Creative Visual (Desktop) -->
            <div class="relative z-10 my-8 hidden lg:block">
                <div class="rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 p-5 shadow-xl shadow-teal-950/10 animate-float-gentle">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="relative w-12 h-12 flex items-center justify-center">
                                <svg class="w-12 h-12 animate-orbit text-white/35" viewBox="0 0 48 48" fill="none">
                                    <circle cx="24" cy="24" r="21" stroke="currentColor" stroke-width="1.5" stroke-dasharray="5 4"/>
                                </svg>
                                <div class="absolute inset-1.5 rounded-full bg-white text-teal-700 flex items-center justify-center font-extrabold text-xs tabular-nums shadow-sm">
                                    WHO
                                </div>
                            </div>
                            <div>
                                <p class="text-[11px] uppercase tracking-wider font-semibold text-emerald-50/80">Kalibrasi Z-Score Otomatis</p>
                                <p class="text-base font-bold text-white leading-tight">Standar Antropometri 2006</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 text-[11px] font-semibold text-white">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-200 animate-pulse"></span>
                            Aktif
                        </span>
                    </div>

                    <!-- Animated Growth Curve SVG -->
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3">
                        <svg viewBox="0 0 260 66" class="w-full h-14 overflow-visible" fill="none">
                            <defs>
                                <linearGradient id="curveFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.35"/>
                                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <line x1="0" y1="54" x2="260" y2="54" stroke="rgba(255,255,255,0.18)" stroke-dasharray="3 3"/>
                            <line x1="0" y1="28" x2="260" y2="28" stroke="rgba(255,255,255,0.12)" stroke-dasharray="3 3"/>
                            <path d="M6 50 C 48 48, 72 37, 114 33 C 154 29, 182 18, 254 10 L 254 62 L 6 62 Z" fill="url(#curveFill)"/>
                            <path d="M6 50 C 48 48, 72 37, 114 33 C 154 29, 182 18, 254 10" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" class="animate-wave-path"/>
                            <circle cx="114" cy="33" r="4" fill="#ffffff" fill-opacity="0.35"/>
                            <circle cx="114" cy="33" r="2.2" fill="#ffffff"/>
                            <circle cx="254" cy="10" r="5" fill="#ffffff" fill-opacity="0.35"/>
                            <circle cx="254" cy="10" r="2.5" fill="#ffffff"/>
                        </svg>
                        <div class="mt-2 flex items-center justify-between text-[11px] text-emerald-50/90 font-medium tabular-nums">
                            <span>BB/U &amp; TB/U Real-time</span>
                            <span>4 Portal Terkoneksi</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h2 class="text-2xl font-extrabold tracking-tight text-white leading-snug">
                        Satu portal aman untuk seluruh alur Posyandu.
                    </h2>
                    <p class="mt-2 text-sm text-emerald-50/90 leading-relaxed">
                        Masuk menggunakan akun Anda; sistem otomatis mengarahkan ke workspace Kader, Puskesmas, atau Dinkes.
                    </p>
                </div>
            </div>

            <!-- Mobile Short Tagline -->
            <div class="relative z-10 mt-5 mb-4 lg:hidden">
                <h2 class="text-xl font-extrabold tracking-tight text-white">Satu Portal Terintegrasi</h2>
                <p class="text-xs text-emerald-50/90 mt-1">Pemantauan gizi balita &amp; validasi Z-Score WHO real-time.</p>
            </div>

            <!-- Bottom Role Ecosystem Strip -->
            <div class="relative z-10 flex flex-wrap items-center gap-2 pt-2 lg:pt-4 lg:border-t lg:border-white/20">
                <span class="px-2.5 py-1 rounded-lg bg-white/15 border border-white/20 text-[11px] font-semibold text-white">Kader Posyandu</span>
                <span class="px-2.5 py-1 rounded-lg bg-white/15 border border-white/20 text-[11px] font-semibold text-white">Ahli Gizi Puskesmas</span>
                <span class="px-2.5 py-1 rounded-lg bg-white/15 border border-white/20 text-[11px] font-semibold text-white">Super Admin</span>
            </div>
        </div>

        <!-- Right Form Container -->
        <div class="lg:w-[53%] flex-1 flex flex-col justify-center px-6 py-9 sm:px-12 lg:px-14 lg:py-12 bg-white relative z-10 rounded-t-[2rem] lg:rounded-none -mt-6 lg:mt-0 shadow-[0_-16px_40px_rgba(15,118,110,0.10)] lg:shadow-none">
            <div class="w-full max-w-[390px] mx-auto">
                {{ $slot }}
            </div>
        </div>

    </div>

</body>
</html>
