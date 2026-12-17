<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk | NutriGen — Pemantauan Gizi &amp; Stunting</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-nutrigen.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif;
            background-color: #d8f5ea;
            background-image:
                radial-gradient(at 8% 12%, rgba(52, 211, 153, 0.34) 0px, transparent 48%),
                radial-gradient(at 92% 15%, rgba(45, 212, 191, 0.30) 0px, transparent 46%),
                radial-gradient(at 85% 88%, rgba(56, 189, 248, 0.24) 0px, transparent 48%),
                radial-gradient(at 15% 85%, rgba(16, 185, 129, 0.22) 0px, transparent 48%),
                linear-gradient(135deg, #ecfdf5 0%, #d1fae5 50%, #ccfbf1 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        .bg-dot-matrix {
            background-image: radial-gradient(rgba(5, 150, 105, 0.14) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            50% { transform: translateY(-14px) translateX(6px) rotate(4deg); }
        }

        @keyframes floatOrbReverse {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            50% { transform: translateY(14px) translateX(-8px) rotate(-4deg); }
        }

        @keyframes pulseRing {
            0%, 100% { transform: scale(1); opacity: 0.45; }
            50% { transform: scale(1.06); opacity: 0.8; }
        }

        .animate-float-orb {
            animation: floatOrb 9s ease-in-out infinite;
        }

        .animate-float-orb-reverse {
            animation: floatOrbReverse 11s ease-in-out infinite;
        }

        .animate-pulse-ring {
            animation: pulseRing 7s ease-in-out infinite;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow:
                0 28px 65px -16px rgba(6, 95, 70, 0.22),
                0 10px 25px -10px rgba(13, 148, 136, 0.12);
            position: relative;
            overflow: hidden;
            width: 850px;
            max-width: 100%;
            min-height: 520px;
        }

        .auth-input {
            background-color: #f2f8f6;
            border: 1.5px solid #e1efe9;
            padding: 11px 15px;
            font-size: 13px;
            border-radius: 10px;
            width: 100%;
            outline: none;
            color: #0f2922;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-input:hover {
            border-color: #bfe0d3;
        }

        .auth-input:focus {
            background-color: #ffffff;
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.14);
        }

        .auth-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 55%, #0d9488 100%);
            color: #ffffff;
            font-size: 12px;
            padding: 12px 46px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 10px 22px -8px rgba(5, 150, 105, 0.55);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .auth-btn:hover {
            filter: brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.62);
        }

        .auth-btn:active {
            transform: translateY(0) scale(0.98);
        }

        .auth-btn-outline {
            background-color: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            font-size: 12px;
            padding: 10px 34px;
            border-radius: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .auth-btn-outline:hover {
            background-color: rgba(255, 255, 255, 0.24);
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.16);
        }

        .auth-btn-outline:active {
            transform: scale(0.98);
        }

        /* Desktop Sliding Curved Panel Mechanics */
        @media (min-width: 768px) {
            .form-pane {
                position: absolute;
                top: 0;
                height: 100%;
                width: 50%;
                transition: all 0.6s ease-in-out;
            }

            .sign-in-pane {
                left: 0;
                z-index: 2;
            }

            .auth-card.active .sign-in-pane {
                transform: translateX(100%);
                opacity: 0;
                pointer-events: none;
            }

            .ibu-info-pane {
                left: 0;
                opacity: 0;
                z-index: 1;
                pointer-events: none;
            }

            .auth-card.active .ibu-info-pane {
                transform: translateX(100%);
                opacity: 1;
                z-index: 5;
                pointer-events: auto;
                animation: showPane 0.6s;
            }

            @keyframes showPane {
                0%, 49.99% {
                    opacity: 0;
                    z-index: 1;
                }
                50%, 100% {
                    opacity: 1;
                    z-index: 5;
                }
            }

            .toggle-container {
                position: absolute;
                top: 0;
                left: 50%;
                width: 50%;
                height: 100%;
                overflow: hidden;
                transition: all 0.6s ease-in-out;
                border-radius: 150px 0 0 100px;
                z-index: 20;
            }

            .auth-card.active .toggle-container {
                transform: translateX(-100%);
                border-radius: 0 150px 100px 0;
            }

            .toggle-gradient {
                background-color: #059669;
                background: linear-gradient(135deg, #10b981 0%, #059669 48%, #0d9488 80%, #0891b2 100%);
                color: #ffffff;
                position: relative;
                left: -100%;
                height: 100%;
                width: 200%;
                transform: translateX(0);
                transition: all 0.6s ease-in-out;
            }

            .auth-card.active .toggle-gradient {
                transform: translateX(50%);
            }

            .toggle-panel {
                position: absolute;
                width: 50%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                padding: 0 38px;
                text-align: center;
                top: 0;
                transform: translateX(0);
                transition: all 0.6s ease-in-out;
            }

            .toggle-left {
                transform: translateX(-200%);
            }

            .auth-card.active .toggle-left {
                transform: translateX(0);
            }

            .toggle-right {
                right: 0;
                transform: translateX(0);
            }

            .auth-card.active .toggle-right {
                transform: translateX(200%);
            }
        }

        @media (max-width: 767px) {
            .auth-card.active .sign-in-pane,
            .auth-card.active .toggle-right {
                display: none;
            }
            .auth-card.active .ibu-info-pane,
            .auth-card.active .toggle-left {
                display: flex;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-float-orb,
            .animate-float-orb-reverse,
            .animate-pulse-ring {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="antialiased relative flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Outer Decorative Layer (Harmonious Botanical & Geometric Ornaments) -->
    <div class="fixed inset-0 bg-dot-matrix pointer-events-none opacity-80"></div>

    <!-- Top-Left Soft Ring & Orb -->
    <div class="fixed -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-300/30 blur-3xl pointer-events-none animate-float-orb"></div>
    <div class="fixed top-12 left-10 w-36 h-36 rounded-full border border-emerald-400/25 pointer-events-none hidden lg:block animate-pulse-ring"></div>
    <div class="fixed top-20 left-16 w-20 h-20 rounded-full border border-teal-500/20 pointer-events-none hidden lg:block animate-float-orb"></div>

    <!-- Bottom-Right Soft Ring & Orb -->
    <div class="fixed -bottom-28 -right-24 w-[28rem] h-[28rem] rounded-full bg-teal-300/30 blur-3xl pointer-events-none animate-float-orb-reverse"></div>
    <div class="fixed bottom-12 right-12 w-44 h-44 rounded-full border border-teal-400/25 pointer-events-none hidden lg:block animate-pulse-ring"></div>

    <!-- Floating Subtle Medical/Leaf Geometric Accents on Outer Viewport -->
    <div class="fixed top-1/4 right-14 hidden xl:flex items-center justify-center w-11 h-11 rounded-2xl bg-white/55 backdrop-blur-md border border-white/80 shadow-lg shadow-emerald-900/5 text-emerald-600 pointer-events-none animate-float-orb">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
        </svg>
    </div>
    <div class="fixed bottom-1/4 left-12 hidden xl:flex items-center justify-center w-12 h-12 rounded-2xl bg-white/55 backdrop-blur-md border border-white/80 shadow-lg shadow-teal-900/5 text-teal-600 pointer-events-none animate-float-orb-reverse">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
        </svg>
    </div>

    <!-- Top Navigation Bar Above Card -->
    <div class="relative z-10 w-full max-w-[850px] flex items-center justify-between mb-4 px-1">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/75 backdrop-blur-md border border-emerald-200/70 shadow-sm text-xs font-bold text-slate-800 hover:bg-white transition-all">
            <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-5 h-5 object-contain">
            <span>NutriGen</span>
        </a>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/75 backdrop-blur-md border border-emerald-200/70 shadow-sm text-xs font-semibold text-emerald-800 hover:bg-white transition-all">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <!-- Main Curved Split Card -->
    <div class="auth-card relative z-10" id="authCard">

        <!-- Left Primary Form Pane -->
        <div class="form-pane sign-in-pane bg-white flex flex-col items-center justify-center px-8 py-10 md:px-10 relative">
            <!-- Faint Corner Accent Inside White Pane -->
            <div class="absolute top-0 left-0 w-24 h-24 bg-gradient-to-br from-emerald-50 to-transparent pointer-events-none"></div>
            <div class="w-full max-w-[320px] relative z-10">
                {{ $slot }}
            </div>
        </div>

        @if (isset($secondaryPane))
            <!-- Secondary Sliding Info Pane (Portal Ibu / Buku KIA) -->
            <div class="form-pane ibu-info-pane hidden md:flex flex-col items-center justify-center bg-white px-10 py-10 text-center">
                <div class="w-full max-w-[320px]">
                    {{ $secondaryPane }}
                </div>
            </div>
        @endif

        <!-- Signature Curved Emerald-Teal-Cyan Overlay Panel -->
        <div class="toggle-container md:block">
            <div class="toggle-gradient text-white py-10 px-7 md:p-0">
                <!-- Decorative Ornaments Inside Curved Gradient Panel -->
                <div class="absolute inset-0 pointer-events-none opacity-25" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
                <div class="absolute -top-16 -right-12 w-56 h-56 rounded-full bg-white/15 blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-16 left-1/3 w-64 h-64 rounded-full bg-cyan-300/20 blur-2xl pointer-events-none"></div>
                <div class="absolute top-8 right-10 w-24 h-24 rounded-full border border-white/20 pointer-events-none hidden md:block"></div>
                <div class="absolute bottom-10 right-12 w-14 h-14 rounded-full border border-white/20 pointer-events-none hidden md:block"></div>

                @if (isset($secondaryPane))
                    <!-- Slid-Left Overlay (Shown when Portal Ibu Info is Active) -->
                    <div class="toggle-panel toggle-left hidden md:flex flex-col items-center justify-center text-center">
                        <!-- Mini Vector Visual for Staff Login -->
                        <div class="mb-5 p-3.5 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 shadow-lg">
                            <svg class="w-11 h-11 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </div>
                        <h2 class="text-[26px] font-extrabold tracking-tight text-white mb-2.5">
                            Halo, Petugas!
                        </h2>
                        <p class="text-[13px] leading-relaxed text-emerald-50/95 mb-6 max-w-[265px]">
                            Kembali ke formulir login untuk mengakses workspace Kader Posyandu, Puskesmas, maupun Dinkes.
                        </p>
                        <button type="button" class="auth-btn-outline" id="showLoginBtn">
                            Masuk Petugas
                        </button>
                    </div>
                @endif

                <!-- Default Right Curved Panel with Modern Visual Preview -->
                <div class="toggle-panel toggle-right flex flex-col items-center justify-center text-center">
                    <!-- Modern Mini Interactive Visual Card Inside Curved Panel -->
                    <div class="w-full max-w-[255px] rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 p-4 mb-5 shadow-xl shadow-teal-950/15 text-left">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-white p-1 flex items-center justify-center shadow-sm">
                                    <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-full h-full object-contain">
                                </span>
                                <span class="text-xs font-bold text-white tracking-tight">Z-Score WHO</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-semibold text-white">Real-time</span>
                        </div>
                        <!-- Sleek Animated Mini Growth Curve -->
                        <svg viewBox="0 0 210 48" class="w-full h-11 overflow-visible" fill="none">
                            <defs>
                                <linearGradient id="miniArea" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.35"/>
                                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <line x1="0" y1="40" x2="210" y2="40" stroke="rgba(255,255,255,0.22)" stroke-dasharray="3 3"/>
                            <path d="M 4 38 C 46 35, 76 24, 118 22 C 152 20, 178 12, 204 7 L 204 44 L 4 44 Z" fill="url(#miniArea)"/>
                            <path d="M 4 38 C 46 35, 76 24, 118 22 C 152 20, 178 12, 204 7" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="118" cy="22" r="3" fill="#ffffff"/>
                            <circle cx="204" cy="7" r="5" fill="#ffffff" fill-opacity="0.35"/>
                            <circle cx="204" cy="7" r="2.8" fill="#ffffff"/>
                        </svg>
                        <div class="mt-2 flex items-center justify-between text-[10px] text-emerald-50/90 font-semibold">
                            <span>Posyandu · Puskesmas</span>
                            <span>Buku KIA</span>
                        </div>
                    </div>

                    <h2 class="text-[25px] font-extrabold tracking-tight text-white mb-2">
                        Halo, Sahabat Gizi!
                    </h2>
                    <p class="text-[12.5px] leading-relaxed text-emerald-50/95 mb-5 max-w-[265px]">
                        @if (isset($secondaryPane))
                            Pantau tumbuh kembang balita lebih mudah. Orang tua dapat mengakses Buku KIA lewat tautan WhatsApp tanpa kata sandi.
                        @else
                            Sistem pemantauan gizi balita terintegrasi standar antropometri WHO untuk Posyandu &amp; Puskesmas.
                        @endif
                    </p>
                    @if (isset($secondaryPane))
                        <button type="button" class="auth-btn-outline" id="showIbuInfoBtn">
                            Info Portal Ibu
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="auth-btn-outline inline-block">
                            Halaman Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script>
        (function () {
            const authCard = document.getElementById('authCard');
            const showIbuInfoBtn = document.getElementById('showIbuInfoBtn');
            const showLoginBtn = document.getElementById('showLoginBtn');

            if (authCard && showIbuInfoBtn && showLoginBtn) {
                showIbuInfoBtn.addEventListener('click', function () {
                    authCard.classList.add('active');
                });
                showLoginBtn.addEventListener('click', function () {
                    authCard.classList.remove('active');
                });
            }
        })();
    </script>
</body>
</html>
